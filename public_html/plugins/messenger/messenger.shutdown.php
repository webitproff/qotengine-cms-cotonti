<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=shutdown
Order=60
[END_COT_EXT]
==================== */

/**
 * File: messenger.shutdown.php
 * Path: plugins/messenger/messenger.shutdown.php
 * Runs the e-mail notification run that was claimed during the request (only when crontools is not active; with crontools the task
 * "messenger.mail" does the work). Executed by cot_shutdown() before the database is closed.
 * After copying the plugin press "Update" in Administration -> Extensions so this hook is registered.
 */
defined('COT_CODE') or die('Wrong URL.');

if (!empty(Cot::$sys['msgr_mail_due'])) {
	try {
		require_once __DIR__ . '/inc/messenger.notify.php';
		msgr_notify_deferred();
	} catch (Throwable $e) {
		error_log('[messenger] shutdown: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
	}
}
