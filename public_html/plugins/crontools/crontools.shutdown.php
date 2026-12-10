<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=shutdown
Order=90
[END_COT_EXT]
==================== */

/**
 * File: crontools.shutdown.php
 * Path: plugins/crontools/crontools.shutdown.php
 *
 * Cron Tools - passive scheduler, step 2. cot_shutdown() calls this hook BEFORE it closes the database connection, so the tasks can use
 * the database. The page is flushed to the visitor first (fastcgi_finish_request where PHP-FPM is used), then the due tasks are run.
 * Without PHP-FPM the visitor may wait for the end of the tasks: use the external trigger (real cron) there.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

if (!empty(Cot::$sys['crontools_tick'])) {
    Cot::$sys['crontools_tick'] = false;
    // cot_shutdown() runs after the request has ended: with Apache (and some other servers) PHP's working directory is no longer the
    // site root then, and every relative path ("plugins/...", the one cot_incfile() returns) stops working. Go back to the site root first.
    @chdir(dirname(__DIR__, 2));
    try {
        require_once __DIR__ . '/inc/crontools.functions.php';
        crontools_tick_run();
    } catch (Throwable $e) {
        error_log('[crontools] shutdown: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    }
}
