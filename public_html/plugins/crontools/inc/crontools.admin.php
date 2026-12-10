<?php
/**
 * File: crontools.admin.php
 * Path: plugins/crontools/inc/crontools.admin.php
 *
 * Cron Tools - the administration page (admin -> Other -> Cron Tools), built as ONE function so that no variable of the page leaks into
 * the scope of admin.other.php that includes the hook file "tools". Dangerous actions are GET links protected by cot_check_xg();
 * forms are protected by the core (every POST must carry the token "x", the core adds it to forms itself).
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

require_once __DIR__ . '/crontools.stats.php';
require_once __DIR__ . '/crontools.transfer.php';

function crontools_h(mixed $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Sends a file and ends the request. */
function crontools_send_download(string $name, string $mime, string $body): never
{
    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    header('Content-Type: ' . $mime . '; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $name . '"');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');
    echo $body;
    exit;
}

/** @return string HTML for $pluginBody */
function crontools_admin_page(): string
{
    crontools_lang_load();
    crontools_handlers();
    crontools_state_ensure();
    crontools_sync_registry();
    crontools_housekeeping();

    $h     = 'crontools_h';
    $act   = (string) cot_import('a', 'G', 'ALP');
    $id    = (int) cot_import('id', 'G', 'INT');
    $tab   = (string) cot_import('tab', 'G', 'ALP');
    $base  = cot_url('admin', 'm=other&p=crontools', '', true);
    $xg    = cot_xg();
    $newToken = '';
    $form  = null;
    $goto  = static function (string $extra = '') use ($base): never {
        cot_redirect($base . ($extra !== '' ? '&' . $extra : ''));
    };
    $err = static fn(string $key): string => 'crontools_err_' . $key;

    /* ---------------------------------------------- actions */
    if ($act === 'toggle' && $id > 0) {
        cot_check_xg();
        $t = crontools_task_get($id);
        if ($t) {
            crontools_task_set_enabled($id, (int) $t['task_enabled'] === 0);
        }
        $goto('tab=tasks');
    } elseif ($act === 'run' && $id > 0) {
        cot_check_xg();
        $t = crontools_task_get($id);
        if ($t) {
            $r = crontools_run_task_by_code((string) $t['task_code'], 'manual');
            if ($r['status'] === 'ok') {
                cot_message(sprintf(crontools_msg('run_ok'), $h($t['task_code']), $r['ms']));
            } else {
                cot_error($h($t['task_code']) . ': ' . $h($r['status'] . ' ' . $r['message']));
            }
        }
        $goto('tab=tasks');
    } elseif ($act === 'delete' && $id > 0) {
        cot_check_xg();
        $t = crontools_task_get($id);
        if ($t) {
            $managedAlive = $t['task_realm'] !== 'user' && $t['task_type'] === 'handler' && isset(crontools_handlers()[$t['task_target']]);
            if ($managedAlive) {
                cot_error('crontools_err_managed');
            } elseif (crontools_task_remove($id)) {
                cot_message('crontools_deleted');
            } else {
                cot_error('crontools_err_running');
            }
        }
        $goto('tab=tasks');
    } elseif ($act === 'token_issue') {
        cot_check_xg();
        $newToken = crontools_token_issue();
        cot_message('crontools_token_issued');
        $tab = 'connect';
    } elseif ($act === 'token_revoke') {
        cot_check_xg();
        crontools_token_revoke();
        cot_message('crontools_token_revoked');
        $goto('tab=connect');
    } elseif ($act === 'clear_log') {
        cot_check_xg();
        Cot::$db->query('DELETE FROM ' . crontools_t('log') . " WHERE log_status <> 'running'");
        cot_message('crontools_log_cleared');
        $goto('tab=log');
    } elseif ($act === 'test_mail') {
        cot_check_xg();
        require_once __DIR__ . '/crontools.notify.php';
        $n = crontools_notify_send(['task_title' => 'Test', 'task_code' => 'test', 'task_fail_count' => 1], 'failed', 'This is a test message');
        $n > 0 ? cot_message(sprintf(crontools_msg('mail_test_ok'), $n)) : cot_error('crontools_err_mail');
        $goto('tab=connect');
    } elseif ($act === 'export') {
        cot_check_xg();
        $format = (string) cot_import('f', 'G', 'ALP');
        $stamp = gmdate('Ymd-His', crontools_now());
        if ($format === 'csv') {
            crontools_send_download('crontools-' . $stamp . '.csv', 'text/csv', "\xEF\xBB\xBF" . crontools_export_csv());
        }
        crontools_send_download('crontools-' . $stamp . '.json', 'application/json', crontools_export_json());
    } elseif ($act === 'import' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $text = '';
        if (!empty($_FILES['file']['tmp_name']) && is_uploaded_file((string) $_FILES['file']['tmp_name']) && (int) $_FILES['file']['error'] === UPLOAD_ERR_OK) {
            if ((int) $_FILES['file']['size'] > CRONTOOLS_IMPORT_MAX_BYTES) {
                cot_error('crontools_err_import_size');
            } else {
                $text = (string) file_get_contents((string) $_FILES['file']['tmp_name']);
            }
        } else {
            $text = (string) ($_POST['text'] ?? '');
        }
        if ($text !== '') {
            try {
                $res = crontools_import_apply($text, (string) cot_import('mode', 'P', 'ALP') === 'update' ? 'update' : 'skip');
                cot_message(sprintf(crontools_msg('import_done'), $res['created'], $res['updated'], $res['skipped'], count($res['errors'])));
                foreach (array_slice($res['errors'], 0, 20) as $e) {
                    cot_error($h($e));
                }
            } catch (InvalidArgumentException $e) {
                cot_error($err($e->getMessage()));
            }
        } elseif (!cot_error_found()) {
            cot_error('crontools_err_import_empty');
        }
        $goto('tab=transfer');
    } elseif ($act === 'add' || ($act === 'edit' && $id > 0)) {
        $cur = $act === 'edit' ? crontools_task_get($id) : null;
        if ($act === 'edit' && !$cur) {
            $goto();
        }
        $form = [
            'code' => $cur['task_code'] ?? '', 'title' => $cur['task_title'] ?? '', 'type' => $cur['task_type'] ?? 'script',
            'target' => $cur['task_target'] ?? '', 'args' => $cur['task_args'] ?? '', 'sched_type' => $cur['task_sched_type'] ?? 'cron',
            'sched' => $cur['task_sched'] ?? '*/15 * * * *', 'mode' => $cur['task_mode'] ?? 'normal',
            'timeout' => (int) ($cur['task_timeout'] ?? crontools_cfg('default_timeout', 120)), 'enabled' => (int) ($cur['task_enabled'] ?? 1),
            'retry_max' => (int) ($cur['task_retry_max'] ?? 0), 'retry_base' => (int) ($cur['task_retry_base'] ?? 60),
            'misfire' => $cur['task_misfire'] ?? 'once', 'misfire_grace' => (int) ($cur['task_misfire_grace'] ?? 300),
            'depends' => $cur['task_depends'] ?? '', 'notify' => (int) ($cur['task_notify'] ?? 1),
            'first' => ($cur['task_first_ts'] ?? 0) > 0 ? (new DateTimeImmutable('@' . (int) $cur['task_first_ts']))->setTimezone(crontools_tz())->format('Y-m-d\TH:i') : '',
            'edit_id' => (int) ($cur['task_id'] ?? 0),
        ];
    } elseif ($act === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $editId = (int) cot_import('edit_id', 'P', 'INT');
        $in = [
            'code' => (string) cot_import('code', 'P', 'TXT'), 'title' => (string) cot_import('title', 'P', 'TXT'),
            'type' => (string) cot_import('type', 'P', 'ALP'), 'target' => (string) cot_import('target', 'P', 'TXT'),
            'args' => (string) cot_import('args', 'P', 'TXT'), 'sched_type' => (string) cot_import('sched_type', 'P', 'ALP'),
            'sched' => (string) cot_import('sched', 'P', 'TXT'), 'mode' => (string) cot_import('mode', 'P', 'ALP'),
            'timeout' => (int) cot_import('timeout', 'P', 'INT'), 'enabled' => (int) (bool) cot_import('enabled', 'P', 'BOL'),
            'retry_max' => (int) cot_import('retry_max', 'P', 'INT'), 'retry_base' => (int) cot_import('retry_base', 'P', 'INT'),
            'misfire' => (string) cot_import('misfire', 'P', 'ALP'), 'misfire_grace' => (int) cot_import('misfire_grace', 'P', 'INT'),
            'depends' => (string) cot_import('depends', 'P', 'TXT'), 'notify' => (int) (bool) cot_import('notify', 'P', 'BOL'),
        ];
        $first = (string) cot_import('first', 'P', 'TXT');
        $in['first_ts'] = 0;
        if ($first !== '') {
            try {
                $in['first_ts'] = (new DateTimeImmutable($first, crontools_tz()))->getTimestamp();
            } catch (Throwable) {
                $in['first_ts'] = 0;
            }
        }
        try {
            if ($editId > 0) {
                crontools_task_update($editId, $in);
            } else {
                $in['realm'] = 'user';
                crontools_task_add($in);
            }
            cot_message('crontools_saved');
            $goto('tab=tasks');
        } catch (InvalidArgumentException $e) {
            cot_error($err($e->getMessage()));
            $form = $in + ['first' => $first, 'edit_id' => $editId];
        }
    }

    /* ---------------------------------------------- view */
    $t   = new XTemplate(cot_tplfile('crontools.tools', 'plug', true));
    $now = crontools_now();
    $tabs = ['dash', 'tasks', 'log', 'transfer', 'connect', 'help'];
    $tab  = in_array($tab, $tabs, true) ? $tab : 'dash';
    if ($form !== null) {
        $tab = 'tasks';
    }
    $cls = ['ok' => 'success', 'running' => 'primary', 'error' => 'danger', 'timeout' => 'warning', 'missing' => 'danger', 'skipped' => 'secondary', 'never' => 'secondary'];

    /* tasks */
    $handlers = crontools_handlers();
    $tasks    = crontools_tasks();
    foreach ($tasks as $r) {
        $st      = (string) $r['task_last_status'];
        $miss    = $r['task_type'] === 'handler' && !isset($handlers[$r['task_target']]);
        $running = (int) $r['task_lock_until'] > $now;
        $managed = $r['task_realm'] !== 'user' && $r['task_type'] === 'handler' && !$miss;
        $sched   = $r['task_sched_type'] === 'cron' ? $r['task_sched'] : sprintf(crontools_msg('every_n'), $r['task_sched']) . ($r['task_mode'] === 'strict' ? ' (strict)' : '');
        $t->assign([
            'ROW_ID' => (int) $r['task_id'], 'ROW_CODE' => $h($r['task_code']), 'ROW_REALM' => $h($r['task_realm']), 'ROW_TITLE' => $h($r['task_title']),
            'ROW_TYPE' => $h($r['task_type']), 'ROW_TARGET' => $h($r['task_target']), 'ROW_SCHED' => $h($sched),
            'ROW_NEXT' => (int) $r['task_enabled'] && (int) $r['task_next_ts'] > 0 ? $h(crontools_fmt_ts((int) $r['task_next_ts'])) : '—',
            'ROW_LAST' => $h(crontools_fmt_ts((int) $r['task_last_ts'])), 'ROW_LAST_MS' => (int) $r['task_last_ms'],
            'ROW_STATUS' => $h($running ? 'running' : $st), 'ROW_STATUS_CLASS' => $cls[$running ? 'running' : $st] ?? 'secondary',
            'ROW_MSG' => $h($r['task_last_msg']), 'ROW_RUNS' => (int) $r['task_runs'], 'ROW_FAILS' => (int) $r['task_fail_count'],
            'ROW_RETRY' => (int) $r['task_retry_count'] . '/' . (int) $r['task_retry_max'], 'ROW_MISSED' => (int) $r['task_missed'],
            'ROW_DEPENDS' => $h(str_replace(',', ', ', (string) $r['task_depends'])),
            'ROW_URL_TOGGLE' => $h($base . '&a=toggle&id=' . $r['task_id'] . '&' . $xg), 'ROW_URL_RUN' => $h($base . '&a=run&id=' . $r['task_id'] . '&' . $xg),
            'ROW_URL_EDIT' => $h($base . '&a=edit&id=' . $r['task_id']), 'ROW_URL_DELETE' => $h($base . '&a=delete&id=' . $r['task_id'] . '&' . $xg),
            'ROW_URL_LOG' => $h($base . '&tab=log&task=' . $r['task_id']),
        ]);
        $managed ? $t->parse('MAIN.TASKS.ROW.MANAGED') : $t->parse('MAIN.TASKS.ROW.DELETE');
        $running ? null : $t->parse('MAIN.TASKS.ROW.RUNBTN');
        $t->parse((int) $r['task_enabled'] ? 'MAIN.TASKS.ROW.ON' : 'MAIN.TASKS.ROW.OFF');
        if ((int) $r['task_retry_count'] > 0) {
            $t->parse('MAIN.TASKS.ROW.RETRYING');
        }
        if ((int) $r['task_missed'] > 0) {
            $t->parse('MAIN.TASKS.ROW.MISSED');
        }
        if ((string) $r['task_depends'] !== '') {
            $t->parse('MAIN.TASKS.ROW.DEPS');
        }
        $t->parse('MAIN.TASKS.ROW');
    }
    $tasks ? $t->parse('MAIN.TASKS') : $t->parse('MAIN.NOTASKS');

    /* form */
    if ($form !== null) {
        $f = $form;
        $opts = '';
        foreach ($handlers as $code => $hd) {
            $opts .= '<option value="' . $h($code) . '">' . $h($hd['title']) . '</option>';
        }
        $sel = static fn(bool $c): string => $c ? 'selected' : '';
        $t->assign([
            'F_ACTION' => $h($base . '&a=save'), 'F_EDIT_ID' => (int) $f['edit_id'], 'F_CODE' => $h($f['code']), 'F_CODE_RO' => $f['edit_id'] ? 'readonly' : '',
            'F_TITLE' => $h($f['title']), 'F_TARGET' => $h($f['target']), 'F_HANDLER_OPTS' => $opts, 'F_ARGS' => $h($f['args']), 'F_SCHED' => $h($f['sched']),
            'F_TIMEOUT' => (int) $f['timeout'], 'F_FIRST' => $h($f['first']), 'F_ENABLED_CHK' => $f['enabled'] ? 'checked' : '', 'F_NOTIFY_CHK' => $f['notify'] ? 'checked' : '',
            'F_TYPE_HANDLER' => $sel($f['type'] === 'handler'), 'F_TYPE_SCRIPT' => $sel($f['type'] === 'script'),
            'F_ST_CRON' => $sel($f['sched_type'] === 'cron'), 'F_ST_INTERVAL' => $sel($f['sched_type'] === 'interval'),
            'F_MODE_NORMAL' => $sel($f['mode'] !== 'strict'), 'F_MODE_STRICT' => $sel($f['mode'] === 'strict'),
            'F_RETRY_MAX' => (int) $f['retry_max'], 'F_RETRY_BASE' => (int) $f['retry_base'], 'F_GRACE' => (int) $f['misfire_grace'], 'F_DEPENDS' => $h($f['depends']),
            'F_MF_ONCE' => $sel($f['misfire'] === 'once'), 'F_MF_SKIP' => $sel($f['misfire'] === 'skip'), 'F_MF_ALL' => $sel($f['misfire'] === 'all'),
            'F_TITLE_H' => $f['edit_id'] ? crontools_msg('edit_task') : crontools_msg('add_task'), 'F_CANCEL' => $h($base . '&tab=tasks'),
            'F_TZ' => $h(crontools_tz()->getName()),
        ]);
        foreach (crontools_next_runs((string) $f['sched_type'], (string) $f['sched'], 5) as $ts) {
            $t->assign('PREV_TIME', $h(crontools_fmt_ts($ts)));
            $t->parse('MAIN.FORM.PREV');
        }
        $t->parse('MAIN.FORM');
    }

    /* dashboard */
    if ($tab === 'dash') {
        $s = crontools_stats(14);
        foreach ($s['days'] as $d) {
            $t->assign([
                'DAY_LABEL' => $h($d['label']), 'DAY_OK' => $d['ok'], 'DAY_FAIL' => $d['fail'], 'DAY_SKIP' => $d['skipped'], 'DAY_TOTAL' => $d['total'],
                'DAY_H_OK' => $d['h_ok'], 'DAY_H_FAIL' => $d['h_fail'], 'DAY_H_SKIP' => $d['h_skip'],
            ]);
            $t->parse('MAIN.DASH.DAY');
        }
        foreach ($s['slow'] as $r) {
            $t->assign(['SLOW_CODE' => $h($r['code']), 'SLOW_MS' => $r['avg_ms'], 'SLOW_RUNS' => $r['runs']]);
            $t->parse('MAIN.DASH.SLOWBOX.SLOW');
        }
        foreach ($s['failing'] as $r) {
            $t->assign(['FAIL_CODE' => $h($r['code']), 'FAIL_TITLE' => $h($r['title']), 'FAIL_N' => $r['fails'], 'FAIL_MSG' => $h($r['msg'])]);
            $t->parse('MAIN.DASH.FAILBOX.FAILING');
        }
        $mode = (string) crontools_cfg('mode', 'both');
        $warn = [];
        if ($s['overdue'] > 0) {
            $warn[] = sprintf(crontools_msg('warn_overdue'), $s['overdue']);
        }
        if ($mode !== 'external' && $s['last_tick'] > 0 && $now - $s['last_tick'] > 3600) {
            $warn[] = crontools_msg('warn_no_tick');
        }
        if ($mode === 'external' && ($s['last_ext'] === 0 || $now - $s['last_ext'] > 600)) {
            $warn[] = crontools_msg('warn_no_external');
        }
        foreach ($warn as $w) {
            $t->assign('WARN_TEXT', $h($w));
            $t->parse('MAIN.DASH.WARN');
        }
        $t->assign([
            'S_OK' => $s['day24']['ok'], 'S_FAIL' => $s['day24']['fail'], 'S_SKIP' => $s['day24']['skipped'], 'S_RATE' => $s['day24']['rate'],
            'S_AVG' => $s['day24']['avg_ms'], 'S_TASKS' => $s['tasks'], 'S_ENABLED' => $s['enabled'],
            'S_RATE_CLASS' => $s['day24']['rate'] >= 95 ? 'success' : ($s['day24']['rate'] >= 80 ? 'warning' : 'danger'),
        ]);
        $s['slow'] ? $t->parse('MAIN.DASH.SLOWBOX') : null;
        $s['failing'] ? $t->parse('MAIN.DASH.FAILBOX') : null;
        $t->parse('MAIN.DASH');
    }

    /* journal */
    if ($tab === 'log') {
        $task = (int) cot_import('task', 'G', 'INT');
        $per  = 30;
        [$pn, $off, $dUrl] = cot_import_pagenav('d', $per);
        $where = $task > 0 ? 'WHERE log_task_id = ' . $task : '';
        $total = (int) Cot::$db->query('SELECT COUNT(*) FROM ' . crontools_t('log') . ' ' . $where)->fetchColumn();
        $rows  = Cot::$db->query('SELECT * FROM ' . crontools_t('log') . ' ' . $where . ' ORDER BY log_id DESC LIMIT ' . (int) $off . ', ' . $per)->fetchAll();
        foreach ($rows as $r) {
            $t->assign([
                'LOG_ID' => (int) $r['log_id'], 'LOG_CODE' => $h($r['log_task_code']), 'LOG_TRIGGER' => $h($r['log_trigger']),
                'LOG_TIME' => $h(crontools_fmt_ts((int) $r['log_started_ts'])), 'LOG_MS' => (int) $r['log_duration_ms'],
                'LOG_STATUS' => $h($r['log_status']), 'LOG_CLASS' => $cls[$r['log_status']] ?? 'secondary', 'LOG_ATTEMPT' => (int) $r['log_attempt'],
                'LOG_LATE' => (int) $r['log_late_s'], 'LOG_MSG' => $h($r['log_message']), 'LOG_OUTPUT' => $h($r['log_output'] ?? ''),
            ]);
            if ((string) ($r['log_output'] ?? '') !== '') {
                $t->parse('MAIN.LOG.ROW.OUT');
            }
            $t->parse('MAIN.LOG.ROW');
        }
        $pag = cot_pagenav('admin', 'm=other&p=crontools&tab=log' . ($task > 0 ? '&task=' . $task : ''), $off, $total, $per);
        $t->assign([
            'LOG_PAGES' => ($pag['prev'] ?? '') . ' ' . ($pag['main'] ?? '') . ' ' . ($pag['next'] ?? ''), 'LOG_TOTAL' => $total,
            'LOG_URL_CLEAR' => $h($base . '&a=clear_log&' . $xg),
        ]);
        $t->parse('MAIN.LOG');
    }

    /* connect */
    $site = rtrim((string) Cot::$cfg['mainurl'], '/');
    $endpoint = $site . '/index.php?r=crontools';
    $shownToken = $newToken !== '' ? $newToken : 'YOUR_TOKEN';
    $root = dirname(__DIR__, 3);
    $t->assign([
        'C_ENDPOINT' => $h($endpoint),
        'C_CRON_LINE' => $h('* * * * * curl -fsS -H "X-Cron-Token: ' . $shownToken . '" "' . $endpoint . '" >/dev/null 2>&1'),
        'C_CLI_LINE' => $h('* * * * * cd ' . $root . ' && php plugins/crontools/cli/crontools.cli.php run >/dev/null 2>&1'),
        'C_TOKEN' => $h($newToken), 'C_URL_ISSUE' => $h($base . '&a=token_issue&' . $xg), 'C_URL_REVOKE' => $h($base . '&a=token_revoke&' . $xg),
        'C_URL_MAIL' => $h($base . '&a=test_mail&' . $xg),
        'C_MODE' => $h(crontools_cfg('mode', 'both')), 'C_TZ' => $h(crontools_tz()->getName()), 'C_NOW' => $h(crontools_fmt_ts($now)),
        'C_LAST_TICK' => $h(crontools_fmt_ts(crontools_state_ts('tick'))), 'C_LAST_EXT' => $h(crontools_fmt_ts(crontools_state_ts('external'))),
        'C_LAST_CLI' => $h(crontools_fmt_ts(crontools_state_ts('cli'))), 'C_VERSION' => CRONTOOLS_VERSION,
        'C_MAIL_TO' => $h(implode(', ', (static function (): array {
            require_once __DIR__ . '/crontools.notify.php';
            return crontools_notify_recipients();
        })())),
        'C_NOTIFY_MODE' => $h(crontools_cfg('notify_mode', 'fail')),
        'X_URL_JSON' => $h($base . '&a=export&f=json&' . $xg), 'X_URL_CSV' => $h($base . '&a=export&f=csv&' . $xg), 'X_ACTION' => $h($base . '&a=import'),
        'X_MAX_KB' => (int) (CRONTOOLS_IMPORT_MAX_BYTES / 1024),
    ]);
    $newToken !== '' ? $t->parse('MAIN.TOKEN_NEW') : null;
    crontools_token_exists() ? $t->parse('MAIN.TOKEN_SET') : $t->parse('MAIN.TOKEN_UNSET');

    foreach ($tabs as $tn) {
        $t->assign('TAB_' . strtoupper($tn) . '_ACTIVE', $tn === $tab ? 'active' : '');
        $t->assign('PANE_' . strtoupper($tn) . '_ACTIVE', $tn === $tab ? 'show active' : '');
        $t->assign('URL_' . strtoupper($tn), $h($base . '&tab=' . $tn));
    }
    $t->assign(['URL_ADD' => $h($base . '&a=add'), 'C_VERSION' => CRONTOOLS_VERSION]);
    cot_display_messages($t);
    $t->parse('MAIN');
    return $t->text('MAIN');
}
