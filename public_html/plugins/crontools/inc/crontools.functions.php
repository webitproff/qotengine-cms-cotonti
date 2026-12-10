<?php
/**
 * File: crontools.functions.php
 * Path: plugins/crontools/inc/crontools.functions.php
 *
 * Cron Tools - helpers, task storage, schedule calculation, handler registry and the public API for other extensions.
 *
 * Public API (stable, use it from other plugins):
 *   crontools_register(string $code, array $definition): bool      register a handler (from a file with Hooks=crontools.register)
 *   crontools_task_add(array $data): int                           create a task (throws InvalidArgumentException)
 *   crontools_task_update(int $id, array $data): void
 *   crontools_task_remove(string|int $codeOrId): bool
 *   crontools_task_remove_realm(string $realm): int                remove all tasks of an extension (call it from your uninstall code)
 *   crontools_run_task_by_code(string $code, string $trigger = 'manual'): array
 *   crontools_next_runs(string $type, string $schedule, int $count = 5): list<int>
 * Hooks: crontools.register, crontools.run.before, crontools.run.after, crontools.task.failed (see README.md).
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

const CRONTOOLS_VERSION      = '1.0.1';
const CRONTOOLS_MIN_INTERVAL = 60;
const CRONTOOLS_MAX_INTERVAL = 31536000;
const CRONTOOLS_CODE_RE      = '/^[a-z0-9][a-z0-9_.\-]{1,63}$/';

require_once __DIR__ . '/crontools.expression.php';

/* ---------------------------------------------------------------- basics */

function crontools_t(string $name): string
{
    return Cot::$db_x . 'crontools_' . $name;
}

/** Plugin setting with a fallback for an empty value. */
function crontools_cfg(string $key, mixed $default = null): mixed
{
    $v = Cot::$cfg['plugin']['crontools'][$key] ?? null;
    return ($v === null || $v === '') ? $default : $v;
}

function crontools_now(): int
{
    return (int) (Cot::$sys['now'] ?? time());
}

function crontools_lang_load(): void
{
    if (!isset(Cot::$L['crontools_title'])) {
        $L = [];
        require cot_langfile('crontools', 'plug');
        Cot::$L = array_merge(Cot::$L, $L);
    }
}

function crontools_msg(string $key): string
{
    return Cot::$L['crontools_' . $key] ?? $key;
}

/** Writes to the system log (admin -> other -> system log). Never throws. */
function crontools_syslog(string $text): void
{
    try {
        if (function_exists('cot_log')) {
            cot_log($text, 'crontools', 'run', 'error');
        } else {
            error_log('[crontools] ' . $text);
        }
    } catch (Throwable) {
        error_log('[crontools] ' . $text);
    }
}

/**
 * Time zone of cron expressions: setting "timezone", else the site time zone (Cotonti setting "defaulttimezone"), else UTC.
 * (Cotonti itself keeps PHP in UTC and converts for the user, so date_default_timezone_get() is not used.)
 */
function crontools_tz(): DateTimeZone
{
    static $tz = null;
    if ($tz === null) {
        $candidates = [(string) crontools_cfg('timezone', ''), (string) (Cot::$cfg['defaulttimezone'] ?? ''), 'UTC'];
        foreach ($candidates as $candidate) {
            if ($candidate === '') {
                continue;
            }
            try {
                $tz = new DateTimeZone($candidate);
                break;
            } catch (Throwable) {
                continue;
            }
        }
    }
    return $tz;
}

/** A time stamp for the administrator: in the time zone of the current user (cot_getUserTimeZone) or, without it, of the schedule. */
function crontools_fmt_ts(int $ts): string
{
    if ($ts <= 0) {
        return '—';
    }
    try {
        $zone = function_exists('cot_getUserTimeZone') ? cot_getUserTimeZone() : crontools_tz();
    } catch (Throwable) {
        $zone = crontools_tz();
    }
    return (new DateTimeImmutable('@' . $ts))->setTimezone($zone)->format('Y-m-d H:i:s');
}

/** One clean line: no control characters, at most $n characters. */
function crontools_line(string $s, int $n): string
{
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '';
    $s = trim($s);
    return mb_strlen($s) > $n ? rtrim(mb_substr($s, 0, $n - 1)) . '…' : $s;
}

/* ---------------------------------------------------------------- state table (locks, token hash) */

/** The service rows (they are inserted by the install script; the admin page restores them when somebody deleted them). */
const CRONTOOLS_STATE_KEYS = ['tick', 'external', 'housekeeping', 'cli', 'token'];

function crontools_state_ensure(string ...$keys): void
{
    foreach ($keys ?: CRONTOOLS_STATE_KEYS as $key) {
        Cot::$db->query('INSERT IGNORE INTO ' . crontools_t('state') . ' (state_key, state_val, state_ts) VALUES (?, ?, 0)', [$key, '']);
    }
}

/** One run per $gap seconds for the whole site: ONE atomic UPDATE of a seeded row decides who wins (no INSERT on the hot path). */
function crontools_lock(string $key, int $gap): bool
{
    $now = crontools_now();
    $st  = Cot::$db->query('UPDATE ' . crontools_t('state') . ' SET state_ts = ? WHERE state_key = ? AND state_ts <= ?', [$now, $key, $now - $gap]);
    return $st->rowCount() > 0;
}

function crontools_state_get(string $key): ?string
{
    $v = Cot::$db->query('SELECT state_val FROM ' . crontools_t('state') . ' WHERE state_key = ?', [$key])->fetchColumn();
    return $v === false ? null : (string) $v;
}

function crontools_state_ts(string $key): int
{
    return (int) Cot::$db->query('SELECT state_ts FROM ' . crontools_t('state') . ' WHERE state_key = ?', [$key])->fetchColumn();
}

function crontools_state_set(string $key, string $val): void
{
    crontools_state_ensure($key);
    Cot::$db->query('UPDATE ' . crontools_t('state') . ' SET state_val = ? WHERE state_key = ?', [$val, $key]);
}

/* ---------------------------------------------------------------- schedule */

/** Returns an error key (suffix of $L['crontools_err_...']) or null when the schedule is valid. */
function crontools_validate_schedule(string $type, string $value): ?string
{
    if ($type === 'interval') {
        if (!ctype_digit($value) || (int) $value < CRONTOOLS_MIN_INTERVAL || (int) $value > CRONTOOLS_MAX_INTERVAL) {
            return 'interval';
        }
        return null;
    }
    if ($type === 'cron') {
        return CronToolsExpression::isValid($value) ? null : 'cron';
    }
    return 'sched_type';
}

/**
 * The next run time after $from, or null when the schedule has none (an expression that never matches).
 * interval/normal: $from + seconds; interval/strict: the grid anchored at first_ts; cron: next matching minute.
 * @param array<string,mixed> $task
 */
function crontools_next(array $task, int $from): ?int
{
    $type  = (string) ($task['task_sched_type'] ?? '');
    $value = (string) ($task['task_sched'] ?? '');
    if (crontools_validate_schedule($type, $value) !== null) {
        return null;
    }
    if ($type === 'cron') {
        return CronToolsExpression::parse($value)->nextAfter($from, crontools_tz());
    }
    $sec = (int) $value;
    if (($task['task_mode'] ?? 'normal') === 'strict') {
        $anchor = (int) ($task['task_first_ts'] ?? 0);
        if ($anchor <= 0) {
            $anchor = (int) ($task['task_created_ts'] ?? 0) ?: $from;
        }
        return $from < $anchor ? $anchor : $anchor + (intdiv($from - $anchor, $sec) + 1) * $sec;
    }
    return $from + $sec;
}

/** First run time of a new or re-enabled task: the chosen first run when it is in the future, otherwise the next regular time. */
function crontools_initial_next(array $task, int $now): ?int
{
    if (($task['task_sched_type'] ?? '') === 'interval' && (int) ($task['task_first_ts'] ?? 0) > $now) {
        return (int) $task['task_first_ts'];
    }
    return crontools_next($task, $now);
}

/** @return list<int> the next $count run times of a schedule (for the preview in the admin form) */
function crontools_next_runs(string $type, string $schedule, int $count = 5): array
{
    $now = crontools_now();
    if (crontools_validate_schedule($type, $schedule) !== null) {
        return [];
    }
    if ($type === 'cron') {
        return CronToolsExpression::parse($schedule)->nextRuns($now, crontools_tz(), $count);
    }
    $out = [];
    $at  = $now;
    for ($i = 0; $i < $count; $i++) {
        $at    += (int) $schedule;
        $out[] = $at;
    }
    return $out;
}

/* ---------------------------------------------------------------- scripts */

/**
 * Absolute path of a script task: a relative "plugins/..." path to an existing .php file that really lies under the plugins directory
 * (symbolic links and ".." cannot leave it). Returns null when the path is not acceptable.
 */
function crontools_script_path(string $relative): ?string
{
    $relative = trim($relative);
    if ($relative === '' || strlen($relative) > 255 || !preg_match('#^[A-Za-z0-9_./\-]+\.php$#', $relative)
        || str_contains($relative, '..') || str_starts_with($relative, '/')) {
        return null;
    }
    $pluginsDir = realpath(dirname(__DIR__, 2));            // .../plugins
    $siteRoot   = $pluginsDir !== false ? dirname($pluginsDir) : false;
    if ($pluginsDir === false || $siteRoot === false) {
        return null;
    }
    $full = realpath($siteRoot . DIRECTORY_SEPARATOR . $relative);
    if ($full === false || !is_file($full) || !str_starts_with($full, $pluginsDir . DIRECTORY_SEPARATOR)) {
        return null;
    }
    return $full;
}

/* ---------------------------------------------------------------- handler registry */

/** @return array<string,array<string,mixed>> */
function &crontools_registry_store(): array
{
    static $store = [];
    return $store;
}

/**
 * Registers a handler. Call it from a file of your extension with "Hooks=crontools.register".
 *
 * $definition: title (string, required), callback (callable: function name, "Class::method", closure ... required),
 * schedule (optional default ['type' => 'cron'|'interval', 'value' => '0 3 * * *'|3600]), timeout (seconds), enabled (bool, default true),
 * args (array, passed to the callback), retry (0..10 repeats after a failure), misfire (once|skip|all). The callback receives ($args, $context) and may return a string (message), an array (logged as JSON),
 * false (= failure) or nothing. An exception means failure.
 * On the first call after the handler appears, a task with the same code is created from the defaults (the administrator may change it later).
 */
function crontools_register(string $code, array $definition): bool
{
    $store = &crontools_registry_store();
    if (!preg_match(CRONTOOLS_CODE_RE, $code)) {
        return false;
    }
    $title = crontools_line((string) ($definition['title'] ?? ''), 120);
    $cb    = $definition['callback'] ?? null;
    if ($title === '' || !is_callable($cb)) {
        return false;
    }
    $sched = $definition['schedule'] ?? ['type' => 'interval', 'value' => 3600];
    $type  = (string) ($sched['type'] ?? 'interval');
    $value = (string) ($sched['value'] ?? '3600');
    if (crontools_validate_schedule($type, $value) !== null) {
        return false;
    }
    $store[$code] = [
        'code'     => $code,
        'title'    => $title,
        'callback' => $cb,
        'type'     => $type,
        'value'    => $value,
        'timeout'  => max(5, min(3600, (int) ($definition['timeout'] ?? crontools_cfg('default_timeout', 120)))),
        'enabled'  => array_key_exists('enabled', $definition) ? (bool) $definition['enabled'] : true,
        'args'     => is_array($definition['args'] ?? null) ? $definition['args'] : [],
        'retry'    => max(0, min(10, (int) ($definition['retry'] ?? 0))),
        'misfire'  => in_array($definition['misfire'] ?? 'once', ['once', 'skip', 'all'], true) ? $definition['misfire'] ?? 'once' : 'once',
    ];
    return true;
}

/**
 * Hook files of a crontools hook. cot_getextplugins() skips the files of plugins the CURRENT user may not read, and the external trigger
 * and the command line work as guests, so for these internal hooks the rights are lifted to a super administrator for the moment of the lookup.
 * @return list<string>
 */
function crontools_hook_files(string $hook): array
{
    $saved = Cot::$usr['auth'] ?? null;
    try {
        if (function_exists('cot_auth_build') && defined('COT_GROUP_SUPERADMINS')) {
            Cot::$usr['auth'] = cot_auth_build(1, COT_GROUP_SUPERADMINS);
        }
        return cot_getextplugins($hook);
    } finally {
        Cot::$usr['auth'] = $saved;
    }
}

/** All registered handlers (built-in ones plus those of the hook "crontools.register"), loaded once per request. @return array<string,array<string,mixed>> */
function crontools_handlers(): array
{
    static $loaded = false;
    if (!$loaded) {
        $loaded = true;
        require_once __DIR__ . '/crontools.builtin.php';
        crontools_register_builtin();
        try {
            /* === Hook === */
            foreach (crontools_hook_files('crontools.register') as $pl) {
                include $pl;
            }
            /* ===== */
        } catch (Throwable $e) {
            crontools_syslog('hook crontools.register: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        }
    }
    return crontools_registry_store();
}

/** Creates a task for every registered handler that has none yet. Returns the number of created tasks. */
function crontools_sync_registry(): int
{
    $db      = Cot::$db;
    $now     = crontools_now();
    $created = 0;
    $have    = $db->query('SELECT task_code FROM ' . crontools_t('tasks'))->fetchAll(PDO::FETCH_COLUMN);
    $have    = array_flip(array_map('strval', $have));
    foreach (crontools_handlers() as $code => $h) {
        if (isset($have[$code])) {
            continue;
        }
        $row = [
            'task_code'       => $code,
            'task_realm'      => explode('.', $code)[0],
            'task_title'      => $h['title'],
            'task_type'       => 'handler',
            'task_target'     => $code,
            'task_args'       => $h['args'] ? json_encode($h['args'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '',
            'task_sched_type' => $h['type'],
            'task_sched'      => $h['value'],
            'task_mode'       => 'normal',
            'task_enabled'    => $h['enabled'] ? 1 : 0,
            'task_timeout'    => $h['timeout'],
            'task_retry_max'  => $h['retry'],
            'task_misfire'    => $h['misfire'],
            'task_first_ts'   => 0,
            'task_created_ts' => $now,
            'task_updated_ts' => $now,
        ];
        $row['task_next_ts'] = (int) crontools_initial_next($row, $now);
        $db->insert(crontools_t('tasks'), $row);
        $created++;
    }
    return $created;
}

/* ---------------------------------------------------------------- tasks: read */

/** @return array<string,mixed>|null */
function crontools_task_get(int $id): ?array
{
    $r = Cot::$db->query('SELECT * FROM ' . crontools_t('tasks') . ' WHERE task_id = ?', [$id])->fetch();
    return $r ?: null;
}

/** @return array<string,mixed>|null */
function crontools_task_by_code(string $code): ?array
{
    $r = Cot::$db->query('SELECT * FROM ' . crontools_t('tasks') . ' WHERE task_code = ?', [$code])->fetch();
    return $r ?: null;
}

/** @return list<array<string,mixed>> */
function crontools_tasks(): array
{
    return Cot::$db->query('SELECT * FROM ' . crontools_t('tasks') . ' ORDER BY task_realm, task_title, task_id')->fetchAll();
}

/* ---------------------------------------------------------------- tasks: write */

/**
 * Checks and normalises the fields of a task. $current is the stored task when editing.
 * @param array<string,mixed> $in
 * @param array<string,mixed>|null $current
 * @return array<string,mixed> database columns
 * @throws InvalidArgumentException the message is the suffix of the language key crontools_err_*
 */
function crontools_task_normalize(array $in, ?array $current = null): array
{
    $isNew = $current === null;
    $out   = [];

    $code = $isNew ? strtolower(trim((string) ($in['code'] ?? ''))) : (string) $current['task_code'];
    if (!preg_match(CRONTOOLS_CODE_RE, $code)) {
        throw new InvalidArgumentException('code');
    }
    if ($isNew && crontools_task_by_code($code) !== null) {
        throw new InvalidArgumentException('code_taken');
    }
    $out['task_code'] = $code;

    $title = crontools_line((string) ($in['title'] ?? ($current['task_title'] ?? '')), 120);
    if (mb_strlen($title) < 2) {
        throw new InvalidArgumentException('title');
    }
    $out['task_title'] = $title;

    $type = (string) ($in['type'] ?? ($current['task_type'] ?? 'handler'));
    if (!in_array($type, ['handler', 'script'], true)) {
        throw new InvalidArgumentException('type');
    }
    $target = trim((string) ($in['target'] ?? ($current['task_target'] ?? '')));
    if ($type === 'handler') {
        if (!isset(crontools_handlers()[$target])) {
            throw new InvalidArgumentException('handler');
        }
    } elseif (crontools_script_path($target) === null) {
        throw new InvalidArgumentException('script');
    }
    $out['task_type']   = $type;
    $out['task_target'] = $target;

    $args = trim((string) ($in['args'] ?? ($current['task_args'] ?? '')));
    if ($args === '') {
        $out['task_args'] = '';
    } else {
        $decoded = json_decode($args, true);
        if (!is_array($decoded) || strlen($args) > 2000) {
            throw new InvalidArgumentException('args');
        }
        $out['task_args'] = json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    $stype = (string) ($in['sched_type'] ?? ($current['task_sched_type'] ?? 'interval'));
    $sval  = trim((string) ($in['sched'] ?? ($current['task_sched'] ?? '')));
    if ($stype === 'cron') {
        $sval = trim(preg_replace('/\s+/', ' ', $sval) ?? '');
    }
    $err = crontools_validate_schedule($stype, $sval);
    if ($err !== null) {
        throw new InvalidArgumentException($err);
    }
    $out['task_sched_type'] = $stype;
    $out['task_sched']      = $sval;

    $mode = (string) ($in['mode'] ?? ($current['task_mode'] ?? 'normal'));
    $out['task_mode'] = ($stype === 'interval' && $mode === 'strict') ? 'strict' : 'normal';

    $timeout = (int) ($in['timeout'] ?? ($current['task_timeout'] ?? 0));
    if ($timeout === 0) {
        $timeout = (int) crontools_cfg('default_timeout', 120);
    }
    if ($timeout < 5 || $timeout > 3600) {
        throw new InvalidArgumentException('timeout');
    }
    $out['task_timeout'] = $timeout;

    $retryMax = (int) ($in['retry_max'] ?? ($current['task_retry_max'] ?? 0));
    $retryBase = (int) ($in['retry_base'] ?? ($current['task_retry_base'] ?? 60));
    if ($retryMax < 0 || $retryMax > 10) {
        throw new InvalidArgumentException('retry_max');
    }
    if ($retryBase < 10 || $retryBase > 86400) {
        throw new InvalidArgumentException('retry_base');
    }
    $out['task_retry_max']  = $retryMax;
    $out['task_retry_base'] = $retryBase;

    $misfire = (string) ($in['misfire'] ?? ($current['task_misfire'] ?? 'once'));
    if (!in_array($misfire, ['once', 'skip', 'all'], true)) {
        throw new InvalidArgumentException('misfire');
    }
    $grace = (int) ($in['misfire_grace'] ?? ($current['task_misfire_grace'] ?? 300));
    if ($grace < 0 || $grace > 604800) {
        throw new InvalidArgumentException('misfire_grace');
    }
    $out['task_misfire']       = $misfire;
    $out['task_misfire_grace'] = $grace;

    $deps = crontools_depends_parse((string) ($in['depends'] ?? ($current['task_depends'] ?? '')));
    if ($deps === null || in_array($code, $deps, true)) {
        throw new InvalidArgumentException('depends');
    }
    $out['task_depends'] = implode(',', $deps);
    $out['task_notify']  = array_key_exists('notify', $in) ? ((int) (bool) $in['notify']) : (int) ($current['task_notify'] ?? 1);

    $out['task_enabled'] = array_key_exists('enabled', $in) ? ((int) (bool) $in['enabled']) : (int) ($current['task_enabled'] ?? 1);
    $out['task_first_ts'] = array_key_exists('first_ts', $in) ? max(0, (int) $in['first_ts']) : (int) ($current['task_first_ts'] ?? 0);
    $out['task_realm']    = $isNew ? (preg_match('/^[a-z0-9_\-]{1,32}$/', (string) ($in['realm'] ?? 'user')) ? (string) ($in['realm'] ?? 'user') : 'user') : (string) $current['task_realm'];
    return $out;
}

/** @return list<string>|null codes from "a, b,c" (unique, valid), null when something is not a valid code or there are more than 10 */
function crontools_depends_parse(string $text): ?array
{
    $out = [];
    foreach (preg_split('/[\s,;]+/', strtolower(trim($text)), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $c) {
        if (!preg_match(CRONTOOLS_CODE_RE, $c)) {
            return null;
        }
        $out[$c] = $c;
    }
    return count($out) > 10 ? null : array_values($out);
}

/**
 * Checks the dependencies of a task against stored tasks: every code must exist and there must be no cycle.
 * @param list<string> $deps
 * @throws InvalidArgumentException 'depends_missing' | 'depends_cycle'
 */
function crontools_depends_check(string $code, array $deps): void
{
    if ($deps === []) {
        return;
    }
    $graph = [];
    foreach (Cot::$db->query('SELECT task_code, task_depends FROM ' . crontools_t('tasks'))->fetchAll() as $r) {
        $graph[$r['task_code']] = $r['task_depends'] === '' ? [] : explode(',', (string) $r['task_depends']);
    }
    foreach ($deps as $d) {
        if (!isset($graph[$d])) {
            throw new InvalidArgumentException('depends_missing');
        }
    }
    $graph[$code] = $deps;
    $seen  = [];
    $stack = $deps;
    while ($stack) {
        $n = array_pop($stack);
        if ($n === $code) {
            throw new InvalidArgumentException('depends_cycle');
        }
        if (isset($seen[$n])) {
            continue;
        }
        $seen[$n] = true;
        foreach ($graph[$n] ?? [] as $m) {
            $stack[] = $m;
        }
    }
}

/**
 * Creates a task. Returns its id.
 * @param array<string,mixed> $data keys: code, title, type (handler|script), target, args (JSON text), sched_type (interval|cron), sched, mode, timeout, enabled, first_ts, realm
 * @throws InvalidArgumentException
 */
function crontools_task_add(array $data): int
{
    $now = crontools_now();
    $row = crontools_task_normalize($data, null);
    $row['task_created_ts'] = $now;
    $row['task_updated_ts'] = $now;
    $next = crontools_initial_next($row, $now);
    if ($next === null) {
        throw new InvalidArgumentException('cron_never');
    }
    $row['task_next_ts'] = $next;
    crontools_depends_check($row['task_code'], $row['task_depends'] === '' ? [] : explode(',', $row['task_depends']));
    Cot::$db->insert(crontools_t('tasks'), $row);
    return (int) Cot::$db->lastInsertId();
}

/**
 * Changes a task. A changed schedule, mode, first run or a re-enabled task gets a new next run time.
 * @param array<string,mixed> $data same keys as crontools_task_add() (code and realm cannot be changed)
 * @throws InvalidArgumentException
 */
function crontools_task_update(int $id, array $data): void
{
    $cur = crontools_task_get($id);
    if ($cur === null) {
        throw new InvalidArgumentException('missing');
    }
    $now = crontools_now();
    $row = crontools_task_normalize($data, $cur);
    crontools_depends_check((string) $cur['task_code'], $row['task_depends'] === '' ? [] : explode(',', $row['task_depends']));
    unset($row['task_code'], $row['task_realm']);
    $merged = array_merge($cur, $row);
    $changed = $row['task_sched_type'] !== $cur['task_sched_type'] || $row['task_sched'] !== $cur['task_sched']
        || $row['task_mode'] !== $cur['task_mode'] || (int) $row['task_first_ts'] !== (int) $cur['task_first_ts']
        || ((int) $row['task_enabled'] === 1 && (int) $cur['task_enabled'] === 0);
    if ($changed) {
        $next = crontools_initial_next($merged, $now);
        if ($next === null) {
            throw new InvalidArgumentException('cron_never');
        }
        $row['task_next_ts'] = $next;
        $row['task_retry_count'] = 0;
        if ((int) $row['task_enabled'] === 1 && (int) $cur['task_enabled'] === 0) {
            $row['task_fail_count'] = 0;
        }
    }
    $row['task_updated_ts'] = $now;
    Cot::$db->update(crontools_t('tasks'), $row, 'task_id = ?', [$id]);
}

function crontools_task_set_enabled(int $id, bool $enabled): void
{
    $cur = crontools_task_get($id);
    if ($cur === null) {
        return;
    }
    $row = ['task_enabled' => $enabled ? 1 : 0, 'task_updated_ts' => crontools_now()];
    if ($enabled && (int) $cur['task_enabled'] === 0) {
        $row['task_fail_count'] = 0;
        $row['task_retry_count'] = 0;
        $row['task_next_ts']    = (int) crontools_initial_next($cur, crontools_now());
    }
    Cot::$db->update(crontools_t('tasks'), $row, 'task_id = ?', [$id]);
}

/** Removes a task (by code or id). A running task cannot be removed. */
function crontools_task_remove(string|int $codeOrId): bool
{
    $task = is_int($codeOrId) || ctype_digit((string) $codeOrId) ? crontools_task_get((int) $codeOrId) : crontools_task_by_code((string) $codeOrId);
    if ($task === null || (int) $task['task_lock_until'] > crontools_now()) {
        return false;
    }
    return Cot::$db->delete(crontools_t('tasks'), 'task_id = ?', [(int) $task['task_id']]) > 0;
}

/** Removes every task of an extension (its realm is the first part of the handler code). Returns the number of removed tasks. */
function crontools_task_remove_realm(string $realm): int
{
    return (int) Cot::$db->delete(crontools_t('tasks'), 'task_realm = ? AND task_lock_until <= ?', [$realm, crontools_now()]);
}

/* ---------------------------------------------------------------- external trigger: token and address */

function crontools_token_exists(): bool
{
    return (string) crontools_state_get('token') !== '';
}

/** Creates a new token, stores only its hash and returns the token (show it once). */
function crontools_token_issue(): string
{
    $token = bin2hex(random_bytes(24));
    crontools_state_set('token', hash('sha256', $token));
    return $token;
}

function crontools_token_revoke(): void
{
    crontools_state_set('token', '');
}

function crontools_token_ok(string $token): bool
{
    $stored = (string) crontools_state_get('token');
    if ($stored === '' || $token === '' || strlen($token) > 128) {
        return false;
    }
    return hash_equals($stored, hash('sha256', $token));
}

/** Is $ip inside the list of addresses / CIDR ranges (comma separated)? An empty list allows everything. */
function crontools_ip_allowed(string $ip, string $list): bool
{
    $list = trim($list);
    if ($list === '') {
        return true;
    }
    $bin = @inet_pton($ip);
    if ($bin === false) {
        return false;
    }
    foreach (explode(',', $list) as $item) {
        $item = trim($item);
        if ($item === '') {
            continue;
        }
        [$net, $bits] = array_pad(explode('/', $item, 2), 2, null);
        $nbin = @inet_pton((string) $net);
        if ($nbin === false || strlen($nbin) !== strlen($bin)) {
            continue;
        }
        $max  = strlen($bin) * 8;
        $bits = $bits === null ? $max : (int) $bits;
        if ($bits < 0 || $bits > $max) {
            continue;
        }
        $bytes = intdiv($bits, 8);
        $rest  = $bits % 8;
        if ($bytes > 0 && substr($bin, 0, $bytes) !== substr($nbin, 0, $bytes)) {
            continue;
        }
        if ($rest > 0) {
            $mask = chr((0xFF << (8 - $rest)) & 0xFF);
            if ((ord($bin[$bytes]) & ord($mask)) !== (ord($nbin[$bytes]) & ord($mask))) {
                continue;
            }
        }
        return true;
    }
    return false;
}

require_once __DIR__ . '/crontools.runner.php';
