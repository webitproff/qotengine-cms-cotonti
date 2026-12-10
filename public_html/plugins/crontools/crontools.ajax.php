<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=ajax
Order=10
[END_COT_EXT]
==================== */

/**
 * File: crontools.ajax.php
 * Path: plugins/crontools/crontools.ajax.php
 *
 * Cron Tools - external trigger for a real system cron: index.php?r=crontools
 * Token: header "X-Cron-Token" (preferred) or parameter "token". Optional address allowlist (setting "allow_ips").
 * Crontab: * * * * * curl -fsS -H "X-Cron-Token: TOKEN" "https://example.com/index.php?r=crontools" >/dev/null
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('crontools', 'plug');

$ctReply = static function (int $code, array $data): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
};

if ((string) crontools_cfg('mode', 'both') === 'passive') {
    $ctReply(403, ['ok' => false, 'error' => 'external trigger disabled']);
}
if (!crontools_ip_allowed((string) ($_SERVER['REMOTE_ADDR'] ?? ''), (string) crontools_cfg('allow_ips', ''))) {
    $ctReply(403, ['ok' => false, 'error' => 'forbidden']);
}
$ctToken = (string) ($_SERVER['HTTP_X_CRON_TOKEN'] ?? ($_GET['token'] ?? $_POST['token'] ?? ''));
if (!crontools_token_ok($ctToken)) {
    usleep(300000); // slows down guessing
    $ctReply(403, ['ok' => false, 'error' => 'forbidden']);
}
if (!crontools_lock('external', 10)) {
    $ctReply(429, ['ok' => false, 'error' => 'too frequent']);
}

@ignore_user_abort(true);
$ctRes = crontools_run_due('external', max(1, (int) crontools_cfg('max_per_run', 3)) * 3);
$ctReply(200, ['ok' => true, 'ran' => $ctRes['ran'], 'failed' => $ctRes['failed'], 'skipped' => $ctRes['skipped'], 'tasks' => $ctRes['results']]);
