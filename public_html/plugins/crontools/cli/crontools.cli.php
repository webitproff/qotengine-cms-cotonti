<?php
/**
 * File: crontools.cli.php
 * Path: plugins/crontools/cli/crontools.cli.php
 *
 * Cron Tools - command line runner, a separate way to start the scheduler from the system cron without HTTP, a web server or a visitor:
 *   php plugins/crontools/cli/crontools.cli.php run              run all due tasks
 *   php plugins/crontools/cli/crontools.cli.php list             list tasks
 *   php plugins/crontools/cli/crontools.cli.php run-task CODE    run one task now
 * crontab:  * * * * * cd /path/to/site && php plugins/crontools/cli/crontools.cli.php run >/dev/null 2>&1
 * It does not start the whole site (no session, cookies, output): it connects to the database, loads the settings and the hook table like
 * system/common.php does and then uses the same engine as the web trigger. The file is not a hook part and is not registered by the installer.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

const COT_CODE = true;
const COT_CORE = true;
const COT_CRONTOOLS_CLI = true;

$ctRoot = dirname(__DIR__, 3);
chdir($ctRoot);

/** @var array $cfg */
$cfg = [];
require_once $ctRoot . '/datas/config.php';
require_once $ctRoot . '/' . $cfg['system_dir'] . '/functions.php';
if (is_file($ctRoot . '/lib/vendor/autoload.php')) {
    require_once $ctRoot . '/lib/vendor/autoload.php';
}
foreach (['Cot' => '/Cot.php', 'CotDB' => '/database.php'] as $ctClass => $ctFile) {
    if (!class_exists($ctClass, true) && is_file($ctRoot . '/' . $cfg['system_dir'] . $ctFile)) {
        require_once $ctRoot . '/' . $cfg['system_dir'] . $ctFile;
    }
}

date_default_timezone_set('UTC');
$sys['now']     = time();
$sys['baseDir'] = $ctRoot;
$ctUrl          = parse_url((string) $cfg['mainurl']);
$sys['host']    = $sys['domain'] = (string) ($ctUrl['host'] ?? 'localhost');
$sys['uri_curr'] = 'cli:crontools';
$sys['xk']      = '';
$_SERVER['SERVER_NAME'] = $sys['host'];
$_SERVER['HTTP_HOST']   = $sys['host'];

try {
    $db = new CotDB([
        'host' => $cfg['mysqlhost'], 'port' => !empty($cfg['mysqlport']) ? $cfg['mysqlport'] : null, 'tablePrefix' => $db_x,
        'user' => $cfg['mysqluser'], 'password' => $cfg['mysqlpassword'], 'dbName' => $cfg['mysqldb'],
        'charset' => !empty($cfg['mysqlcharset']) ? $cfg['mysqlcharset'] : null, 'collate' => !empty($cfg['mysqlcollate']) ? $cfg['mysqlcollate'] : null,
    ]);
} catch (PDOException $e) {
    fwrite(STDERR, 'Database connection failed: ' . $e->getMessage() . PHP_EOL);
    exit(3);
}
Cot::init();

// Settings (the same query as in system/common.php)
foreach (Cot::$db->query('SELECT * FROM ' . Cot::$db->config)->fetchAll() as $row) {
    if ($row['config_owner'] === 'core') {
        $cfg[$row['config_name']] = $row['config_value'];
    } elseif ($row['config_owner'] === 'plug') {
        $cfg['plugin'][$row['config_cat']][$row['config_name']] = $row['config_value'];
    }
}
// Hook table: the extensions that register handlers through "crontools.register"
$cot_plugins = [];
foreach (Cot::$db->query('SELECT pl_code, pl_file, pl_hook, pl_module, pl_title FROM ' . Cot::$db->plugins . ' WHERE pl_active = 1 ORDER BY pl_hook ASC, pl_order ASC')->fetchAll() as $row) {
    $cot_plugins[$row['pl_hook']][] = $row;
}
// The command line works as a super administrator, so every hook file is allowed
$lang = $cfg['defaultlang'];
$usr  = ['id' => 1, 'name' => 'cron', 'ip' => '127.0.0.1', 'timezone' => 0, 'timezonename' => $cfg['defaulttimezone'] ?? 'UTC', 'lang' => $lang,
         'auth' => cot_auth_build(1, COT_GROUP_SUPERADMINS), 'isadmin' => true, 'maingrp' => COT_GROUP_SUPERADMINS];

require_once cot_incfile('crontools', 'plug');
crontools_lang_load();

$ctCmd = $argv[1] ?? 'help';
$ctOut = static function (string $s): void {
    fwrite(STDOUT, $s . PHP_EOL);
};
switch ($ctCmd) {
    case 'run':
        Cot::$db->query('UPDATE ' . crontools_t('state') . ' SET state_ts = ? WHERE state_key = ?', [crontools_now(), 'cli']);
        $res = crontools_run_due('cli', 100);
        $ctOut(sprintf('ran %d, failed %d, skipped %d', $res['ran'], $res['failed'], $res['skipped']));
        foreach ($res['results'] as $r) {
            $ctOut(sprintf('  %-32s %-8s %5d ms  %s', $r['code'], $r['status'], $r['ms'], crontools_line((string) $r['message'], 120)));
        }
        exit($res['failed'] > 0 ? 2 : 0);

    case 'list':
        crontools_handlers();
        crontools_sync_registry();
        foreach (crontools_tasks() as $t) {
            $ctOut(sprintf(
                '%-32s %-3s %-8s next %-19s %s',
                $t['task_code'], (int) $t['task_enabled'] ? 'on' : 'off', $t['task_last_status'],
                (int) $t['task_next_ts'] > 0 ? gmdate('Y-m-d H:i:s', (int) $t['task_next_ts']) . 'Z' : '-', crontools_line((string) $t['task_title'], 60)
            ));
        }
        exit(0);

    case 'run-task':
        $code = (string) ($argv[2] ?? '');
        if ($code === '') {
            $ctOut('usage: run-task CODE');
            exit(1);
        }
        $r = crontools_run_task_by_code($code, 'cli');
        $ctOut(sprintf('%s %d ms %s', $r['status'], $r['ms'], crontools_line((string) $r['message'], 200)));
        exit($r['status'] === 'ok' ? 0 : 2);

    default:
        $ctOut("Cron Tools " . CRONTOOLS_VERSION . "\n  run              run due tasks\n  list             list tasks\n  run-task CODE    run one task now");
        exit(0);
}
