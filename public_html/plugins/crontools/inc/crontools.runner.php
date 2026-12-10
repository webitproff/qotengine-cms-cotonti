<?php
/**
 * File: crontools.runner.php
 * Path: plugins/crontools/inc/crontools.runner.php
 *
 * Cron Tools - task execution: claiming, locks, retries with exponential back-off, missed-run policy, dependencies, timeouts, journal.
 *
 * Guarantees: a task is claimed by one atomic UPDATE (lock_until/lock_token), so two requests never run it at the same time;
 * next_ts is moved forward BEFORE the run (at-most-once, a crashing task cannot loop).
 * Hook files of the hooks crontools.run.before / run.after / task.failed see: $task, $ctx, and (after) $status, $message, $ms.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

const CRONTOOLS_CATCHUP_MAX = 10;     // misfire "all": at most this many missed slots are caught up
const CRONTOOLS_RETRY_CAP   = 86400;  // the longest pause before a retry (seconds)
const CRONTOOLS_BUDGET_SEC  = 55;     // one pass does not start new tasks after this time

/** @return array<string,mixed>|null the run that is in progress in this process (used by the shutdown guard) */
function &crontools_current_run(): ?array
{
    static $run = null;
    return $run;
}

/**
 * Next regular time for a due task, by the missed-run policy.
 * "all" walks the schedule slot by slot from the missed slot (so every missed slot is run), but not more than CRONTOOLS_CATCHUP_MAX of them.
 * @param array<string,mixed> $task
 */
function crontools_claim_next(array $task, int $now): ?int
{
    if (($task['task_misfire'] ?? 'once') !== 'all') {
        return crontools_next($task, $now);
    }
    $slot = (int) $task['task_next_ts'];
    $n    = crontools_next($task, $slot > 0 ? $slot : $now);
    if ($n !== null && $n <= $now) {
        $probe = $n;
        for ($i = 0; $i < CRONTOOLS_CATCHUP_MAX && $probe !== null && $probe <= $now; $i++) {
            $probe = crontools_next($task, $probe);
        }
        if ($probe !== null && $probe <= $now) {
            return crontools_next($task, $now);   // too far behind: drop the rest
        }
    }
    return $n;
}

/**
 * Atomically takes a task. $due = true: only when enabled and due, and next_ts is advanced; $due = false: manual run, schedule untouched.
 * @param array<string,mixed> $task
 * @return array{token:string,next:int}|null null when somebody else holds the task or it is not due any more
 */
function crontools_claim(array $task, bool $due, int $now): ?array
{
    $token = bin2hex(random_bytes(16));
    $set   = 'task_lock_until = ?, task_lock_token = ?, task_last_status = ?';
    $args  = [$now + (int) $task['task_timeout'] + 30, $token, 'running'];
    $where = 'task_id = ? AND task_lock_until <= ?';
    $wargs = [(int) $task['task_id'], $now];
    $next  = (int) $task['task_next_ts'];
    if ($due) {
        $next   = (int) crontools_claim_next($task, $now);
        $set   .= ', task_next_ts = ?';
        $args[] = $next;
        $where .= ' AND task_enabled = 1 AND task_next_ts > 0 AND task_next_ts <= ?';
        $wargs[] = $now;
    }
    $st = Cot::$db->query('UPDATE ' . crontools_t('tasks') . ' SET ' . $set . ' WHERE ' . $where, array_merge($args, $wargs));
    return $st->rowCount() > 0 ? ['token' => $token, 'next' => $next] : null;
}

/** @return string|null the reason why the dependencies are not satisfied (text), or null when all are ok */
function crontools_deps_block(array $task): ?string
{
    if ((string) $task['task_depends'] === '') {
        return null;
    }
    foreach (explode(',', (string) $task['task_depends']) as $code) {
        $d = crontools_task_by_code($code);
        if ($d === null) {
            return 'dependency ' . $code . ': missing';
        }
        if ($d['task_last_status'] !== 'ok' || (int) $d['task_lock_until'] > crontools_now()) {
            return 'dependency ' . $code . ': ' . ((int) $d['task_lock_until'] > crontools_now() ? 'running' : $d['task_last_status']);
        }
    }
    return null;
}

/** Releases a claimed task without running it and writes a "skipped" row to the journal. */
function crontools_release_skipped(array $task, string $token, string $trigger, int $late, string $reason, bool $countMissed): array
{
    $db  = Cot::$db;
    $now = crontools_now();
    $db->insert(crontools_t('log'), [
        'log_task_id' => (int) $task['task_id'], 'log_task_code' => $task['task_code'], 'log_trigger' => $trigger, 'log_started_ts' => $now,
        'log_status' => 'skipped', 'log_message' => crontools_line($reason, 500), 'log_attempt' => 1, 'log_late_s' => $late,
    ]);
    $row = ['task_lock_until' => 0, 'task_lock_token' => '', 'task_last_status' => (string) $task['task_last_status']];
    if ($countMissed) {
        $row['task_missed'] = (int) $task['task_missed'] + 1;
    }
    $db->update(crontools_t('tasks'), $row, 'task_id = ? AND task_lock_token = ?', [(int) $task['task_id'], $token]);
    return ['status' => 'skipped', 'message' => $reason, 'ms' => 0, 'log_id' => 0];
}

/** Runs the body of a task and returns [status, message]. Never throws. @return array{0:string,1:string} */
function crontools_invoke(array $task, array $ctx): array
{
    $args = [];
    if (!empty($task['task_args'])) {
        $d = json_decode((string) $task['task_args'], true);
        $args = is_array($d) ? $d : [];
    }
    try {
        if ($task['task_type'] === 'handler') {
            $h = crontools_handlers()[$task['task_target']] ?? null;
            if ($h === null) {
                return ['missing', 'handler not registered: ' . $task['task_target']];
            }
            $res = call_user_func($h['callback'], $args, $ctx);
        } else {
            $path = crontools_script_path((string) $task['task_target']);
            if ($path === null) {
                return ['missing', 'script not found or not allowed: ' . $task['task_target']];
            }
            $res = (static function (string $__file, array $args, array $ctx) {
                return include $__file;
            })($path, $args, $ctx);
            if ($res === 1) {
                $res = null; // include without return
            }
        }
    } catch (Throwable $e) {
        return ['error', get_class($e) . ': ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine()];
    }
    if ($res === false) {
        return ['error', 'callback returned false'];
    }
    if (is_array($res)) {
        $res = json_encode($res, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
    }
    return ['ok', is_scalar($res) ? (string) $res : ''];
}

/**
 * Runs one task now (claim -> checks -> journal -> body -> result). $due = true for scheduled runs.
 * @param array<string,mixed> $task
 * @return array{status:string,message:string,ms:int,log_id:int}
 */
function crontools_execute(array $task, string $trigger, bool $due): array
{
    $db  = Cot::$db;
    $now = crontools_now();

    $claim = crontools_claim($task, $due, $now);
    if ($claim === null) {
        return ['status' => 'skipped', 'message' => 'locked or not due', 'ms' => 0, 'log_id' => 0];
    }
    $token = $claim['token'];
    $late  = $due ? max(0, $now - (int) $task['task_next_ts']) : 0;

    if ($due) {
        if (crontools_next($task, $now) === null) {
            $db->update(crontools_t('tasks'), ['task_enabled' => 0, 'task_next_ts' => 0], 'task_id = ?', [(int) $task['task_id']]);
        }
        if ($task['task_misfire'] === 'skip' && $late > (int) $task['task_misfire_grace']) {
            return crontools_release_skipped($task, $token, $trigger, $late, 'missed: late by ' . $late . ' s (policy: skip)', true);
        }
        $block = crontools_deps_block($task);
        if ($block !== null) {
            return crontools_release_skipped($task, $token, $trigger, $late, $block, false);
        }
    }
    $attempt = (int) $task['task_retry_count'] + 1;

    $db->insert(crontools_t('log'), [
        'log_task_id' => (int) $task['task_id'], 'log_task_code' => $task['task_code'], 'log_trigger' => $trigger,
        'log_started_ts' => $now, 'log_duration_ms' => 0, 'log_status' => 'running', 'log_message' => '',
        'log_attempt' => min(255, $attempt), 'log_late_s' => $late,
    ]);
    $logId = (int) $db->lastInsertId();

    $run = &crontools_current_run();
    $run = ['task' => $task, 'token' => $token, 'log_id' => $logId, 'started' => microtime(true), 'due' => $due, 'next' => $claim['next']];

    @ignore_user_abort(true);
    @set_time_limit((int) $task['task_timeout']);
    $ctx = ['task' => $task['task_code'], 'trigger' => $trigger, 'started' => $now, 'timeout' => (int) $task['task_timeout'], 'attempt' => $attempt, 'late' => $late];

    try {
        /* === Hook === */
        foreach (crontools_hook_files('crontools.run.before') as $pl) {
            include $pl;
        }
        /* ===== */
    } catch (Throwable $e) {
        crontools_syslog('hook crontools.run.before: ' . $e->getMessage());
    }

    $obLevel = ob_get_level();
    ob_start();
    [$status, $message] = crontools_invoke($task, $ctx);
    $output = '';
    while (ob_get_level() > $obLevel) {          // a task that opened buffers and did not close them
        $output = (string) ob_get_clean() . $output;
    }

    $ms = (int) round((microtime(true) - $run['started']) * 1000);
    if ($status === 'ok' && $ms > (int) $task['task_timeout'] * 1000) {
        $status  = 'timeout';
        $message = trim('exceeded ' . $task['task_timeout'] . ' s. ' . $message);
    }
    $message = crontools_finish($task, $token, $logId, $status, $message, $output, $ms, $due, $claim['next']);
    $run = null;

    $res = ['status' => $status, 'message' => $message, 'ms' => $ms, 'log_id' => $logId];
    try {
        /* === Hook === */
        foreach (crontools_hook_files('crontools.run.after') as $pl) {
            include $pl;
        }
        if ($status !== 'ok') {
            foreach (crontools_hook_files('crontools.task.failed') as $pl) {
                include $pl;
            }
        }
        /* ===== */
    } catch (Throwable $e) {
        crontools_syslog('hook after: ' . $e->getMessage());
    }
    return $res;
}

/** Pause before retry number $retryNo (0 = the first retry): base * 2^n, at most a day, plus up to 10 % jitter. */
function crontools_retry_delay(int $base, int $retryNo): int
{
    $delay = (int) min(CRONTOOLS_RETRY_CAP, $base * (2 ** min(20, $retryNo)));
    return $delay + random_int(0, intdiv($delay, 10));
}

/**
 * Writes the result: journal row, task counters, retry or auto-disable, mails.
 * @return string the message written to the journal (it may carry the retry note)
 */
function crontools_finish(array $task, string $token, int $logId, string $status, string $message, string $output, int $ms, bool $due = false, int $regularNext = 0): string
{
    $db  = Cot::$db;
    $now = crontools_now();
    $msg = crontools_line($message, 440);
    $row = [
        'task_lock_until' => 0, 'task_lock_token' => '', 'task_last_ts' => $now, 'task_last_status' => $status,
        'task_last_ms' => $ms, 'task_runs' => (int) $task['task_runs'] + 1,
    ];
    $notify = null; // [kind, text]

    if ($status === 'ok') {
        $row['task_fail_count']  = 0;
        $row['task_retry_count'] = 0;
        if ((int) $task['task_notified_ts'] > 0) {
            $row['task_notified_ts'] = 0;
            if ((string) crontools_cfg('notify_mode', 'fail') === 'fail_recover') {
                $notify = ['recovered', $msg];
            }
        }
    } else {
        $retryNo = (int) $task['task_retry_count'];
        if ($due && $retryNo < (int) $task['task_retry_max'] && (int) $task['task_enabled'] === 1) {
            $delay = crontools_retry_delay((int) $task['task_retry_base'], $retryNo);
            $retryAt = $now + $delay;
            $row['task_retry_count'] = $retryNo + 1;
            $row['task_next_ts']     = $regularNext > 0 ? min($regularNext, $retryAt) : $retryAt;
            $msg = crontools_line($msg . ' | retry ' . ($retryNo + 1) . '/' . $task['task_retry_max'] . ' in ' . $delay . ' s', 500);
        } else {
            $fail = (int) $task['task_fail_count'] + 1;
            $row['task_fail_count']  = $fail;
            $row['task_retry_count'] = 0;
            $disabled = false;
            $max = (int) crontools_cfg('max_fail', 5);
            if ($max > 0 && $fail >= $max) {
                $row['task_enabled'] = 0;
                $disabled = true;
                crontools_syslog('task ' . $task['task_code'] . ' disabled after ' . $fail . ' failures');
            }
            $mode = (string) crontools_cfg('notify_mode', 'fail');
            if ($mode !== 'off' && (int) $task['task_notify'] === 1) {
                $after = max(1, (int) crontools_cfg('notify_after', 1));
                $gap   = (int) crontools_cfg('notify_gap', 3600);
                if ($disabled || ($fail >= $after && $now - (int) $task['task_notified_ts'] >= $gap)) {
                    $row['task_notified_ts'] = $now;
                    $notify = [$disabled ? 'disabled' : 'failed', $msg];
                }
            }
        }
    }
    $row['task_last_msg'] = $msg;

    $logRow = ['log_duration_ms' => $ms, 'log_status' => $status, 'log_message' => $msg];
    if ((int) crontools_cfg('log_output', 1) === 1 && trim($output) !== '') {
        $logRow['log_output'] = mb_substr($output, 0, 4000);
    }
    $db->update(crontools_t('log'), $logRow, 'log_id = ?', [$logId]);
    $db->update(crontools_t('tasks'), $row, 'task_id = ? AND task_lock_token = ?', [(int) $task['task_id'], $token]);

    if ($notify !== null) {
        try {
            require_once __DIR__ . '/crontools.notify.php';
            crontools_notify_send(array_merge($task, ['task_fail_count' => $row['task_fail_count'] ?? 0]), $notify[0], $notify[1]);
        } catch (Throwable $e) {
            crontools_syslog('mail: ' . $e->getMessage());
        }
    }
    return $msg;
}

/** Shutdown safety net: a fatal error or the hard time limit leaves a "running" row; close it. */
function crontools_shutdown_guard(): void
{
    $run = &crontools_current_run();
    if ($run === null) {
        return;
    }
    $err = error_get_last();
    $msg = $err ? 'fatal: ' . crontools_line((string) $err['message'], 300) : 'aborted';
    $ms  = (int) round((microtime(true) - $run['started']) * 1000);
    $st  = ($err && stripos((string) $err['message'], 'Maximum execution time') !== false) ? 'timeout' : 'error';
    try {
        if (Cot::$db !== null) {
            crontools_finish($run['task'], $run['token'], $run['log_id'], $st, $msg, '', $ms, (bool) $run['due'], (int) $run['next']);
        }
    } catch (Throwable) {
    }
    $run = null;
}

/**
 * Runs due tasks (up to $limit). Used by the passive tick, the external endpoint and the command line.
 * @return array{ran:int,failed:int,skipped:int,results:list<array<string,mixed>>}
 */
function crontools_run_due(string $trigger, int $limit): array
{
    static $guard = false;
    if (!$guard) {
        register_shutdown_function('crontools_shutdown_guard');
        $guard = true;
    }
    crontools_sync_registry_once();
    $out   = ['ran' => 0, 'failed' => 0, 'skipped' => 0, 'results' => []];
    $now   = crontools_now();
    $start = microtime(true);
    $rows  = Cot::$db->query(
        'SELECT * FROM ' . crontools_t('tasks') . ' WHERE task_enabled = 1 AND task_next_ts > 0 AND task_next_ts <= ? AND task_lock_until <= ?'
        . " ORDER BY (task_depends <> '') ASC, task_next_ts ASC, task_id ASC LIMIT " . max(1, $limit),
        [$now, $now]
    )->fetchAll();
    foreach ($rows as $task) {
        if (microtime(true) - $start > CRONTOOLS_BUDGET_SEC) {
            break;
        }
        $task = crontools_task_get((int) $task['task_id']) ?? $task;   // fresh copy: an earlier task of this pass may have changed it
        $r = crontools_execute($task, $trigger, true);
        if ($r['status'] === 'skipped') {
            $out['skipped']++;
            if ($r['message'] === 'locked or not due') {
                continue;
            }
        } else {
            $out['ran']++;
            if ($r['status'] !== 'ok') {
                $out['failed']++;
            }
        }
        $out['results'][] = ['code' => $task['task_code']] + $r;
    }
    crontools_housekeeping();
    return $out;
}

/** Registers handlers of other extensions once per request (cheap: only when new codes appear). */
function crontools_sync_registry_once(): void
{
    static $done = false;
    if (!$done) {
        $done = true;
        crontools_sync_registry();
    }
}

/** Runs one task by code regardless of schedule (button "run now", API). Dependencies and retries do not apply to manual runs. */
function crontools_run_task_by_code(string $code, string $trigger = 'manual'): array
{
    $task = crontools_task_by_code($code);
    if ($task === null) {
        return ['status' => 'missing', 'message' => 'no such task', 'ms' => 0, 'log_id' => 0];
    }
    crontools_handlers();
    register_shutdown_function('crontools_shutdown_guard');
    return crontools_execute($task, $trigger, false);
}

/** Frees stale locks, closes stale "running" rows and deletes old journal rows (at most once per 10 minutes). */
function crontools_housekeeping(): void
{
    if (!crontools_lock('housekeeping', 600)) {
        return;
    }
    $db  = Cot::$db;
    $now = crontools_now();
    $db->query('UPDATE ' . crontools_t('tasks') . " SET task_lock_until = 0, task_lock_token = '', task_last_status = 'error', task_last_msg = 'lock expired (process died)' WHERE task_lock_until > 0 AND task_lock_until < ?", [$now]);
    $db->query('UPDATE ' . crontools_t('log') . " SET log_status = 'error', log_message = 'process died' WHERE log_status = 'running' AND log_started_ts < ?", [$now - 3700]);
    $days = (int) crontools_cfg('log_days', 30);
    if ($days > 0) {
        $db->query('DELETE FROM ' . crontools_t('log') . ' WHERE log_started_ts < ?', [$now - $days * 86400]);
    }
}

/**
 * Passive scheduler, step 2: runs after the response has been sent to the visitor (called from the hook "shutdown", i.e. BEFORE Cotonti
 * closes the database in cot_shutdown). The decision to run was made in crontools.global.php with a single UPDATE.
 */
function crontools_tick_run(): void
{
    try {
        @chdir(dirname(__DIR__, 3));                 // see crontools.shutdown.php: the working directory may not be the site root here
        @ignore_user_abort(true);
        while (ob_get_level() > 0) {
            @ob_end_flush();
        }
        @flush();
        if (function_exists('session_status') && session_status() === PHP_SESSION_ACTIVE) {
            @session_write_close();
        }
        if (function_exists('fastcgi_finish_request')) {
            @fastcgi_finish_request();
        }
        crontools_run_due('passive', (int) crontools_cfg('max_per_run', 3));
    } catch (Throwable $e) {
        crontools_syslog('tick: ' . $e->getMessage());
    }
}
