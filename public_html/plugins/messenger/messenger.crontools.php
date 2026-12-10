<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=crontools.register
Order=50
[END_COT_EXT]
==================== */

/**
 * File: messenger.crontools.php
 * Path: plugins/messenger/messenger.crontools.php
 * Integration with the plugin "crontools": registers the task "messenger.mail" (e-mail notifications about unread
 * messages: the administrator gets one mail per sender dialog with the first and the last message, every other user
 * one digest mail, never repeated until read). Schedule, retries and the run log are managed in crontools
 * (Administration -> Other -> crontools). While crontools is active the built-in visit-driven run of messenger is off.
 * Also registers the task "messenger.purge": once a day it deletes messages older than 90 days (the number of days is the
 * argument "days" of the task and can be changed in crontools: task -> Edit -> Arguments, for example {"days": 180}).
 * After copying the plugin press "Update" in Administration -> Extensions so this hook is registered.
 */
defined('COT_CODE') or die('Wrong URL.');

if (function_exists('crontools_register')) {
	require_once cot_incfile('messenger', 'plug', 'notify');
	crontools_register('messenger.mail', [
		'title'    => 'Messenger: e-mail notifications about unread messages',
		'callback' => 'msgr_crontools_job',
		'schedule' => ['type' => 'cron', 'value' => '*/5 * * * *'],
		'timeout'  => 120,
		'retry'    => 2,
	]);

	crontools_register('messenger.purge', [
		'title'    => 'Messenger: delete messages older than 90 days',
		'callback' => 'msgr_crontools_purge',
		'schedule' => ['type' => 'cron', 'value' => '30 3 * * *'],
		'timeout'  => 300,
		'retry'    => 2,
		'args'     => ['days' => 90],
	]);
}
