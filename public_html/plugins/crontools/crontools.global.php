<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=global
Order=90
[END_COT_EXT]
==================== */

/**
 * File: crontools.global.php
 * Path: plugins/crontools/crontools.global.php
 *
 * Cron Tools - passive scheduler, step 1. Runs on EVERY request, so it is deliberately tiny: one atomic UPDATE of one seeded row,
 * no files of the plugin are loaded. The request that wins the UPDATE only sets a flag; the work itself is done by
 * crontools.shutdown.php after the page has been sent to the visitor.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

if (
    PHP_SAPI !== 'cli'
    && !defined('COT_INSTALL')
    && (Cot::$cfg['plugin']['crontools']['mode'] ?? 'both') !== 'external'
    && cot_import('r', 'G', 'ALP') !== 'crontools'
) {
    try {
        $ctGap = max(10, (int) (Cot::$cfg['plugin']['crontools']['tick_seconds'] ?? 60));
        $ctNow = (int) Cot::$sys['now'];
        $ctSt  = Cot::$db->query(
            'UPDATE ' . Cot::$db_x . 'crontools_state SET state_ts = ? WHERE state_key = ? AND state_ts <= ?',
            [$ctNow, 'tick', $ctNow - $ctGap]
        );
        if ($ctSt->rowCount() > 0) {
            Cot::$sys['crontools_tick'] = true;
        }
        unset($ctGap, $ctNow, $ctSt);
    } catch (Throwable $e) {
        error_log('[crontools] tick: ' . $e->getMessage());
    }
}
