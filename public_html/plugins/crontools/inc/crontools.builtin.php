<?php
/**
 * File: crontools.builtin.php
 * Path: plugins/crontools/inc/crontools.builtin.php
 *
 * Cron Tools - built-in handlers (an example of the registration API too).
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

function crontools_register_builtin(): void
{
    crontools_register('crontools.cleanup', [
        'title'    => 'Cron Tools: journal cleanup',
        'callback' => 'crontools_builtin_cleanup',
        'schedule' => ['type' => 'cron', 'value' => '17 4 * * *'],
        'timeout'  => 60,
    ]);
}

function crontools_builtin_cleanup(array $args, array $ctx): string
{
    $days = (int) crontools_cfg('log_days', 30);
    if ($days <= 0) {
        return 'retention disabled';
    }
    $st = Cot::$db->query('DELETE FROM ' . crontools_t('log') . ' WHERE log_started_ts < ?', [crontools_now() - $days * 86400]);
    return 'deleted rows: ' . $st->rowCount();
}
