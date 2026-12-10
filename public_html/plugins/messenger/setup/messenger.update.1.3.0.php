<?php
/**
 * File: messenger.update.1.3.0.php
 * Path: plugins/messenger/setup/messenger.update.1.3.0.php
 *
 * Update 1.0.0 / 1.1.0 / 1.2.0 -> 1.3.0: adds members.mail_msg and the table msgr_meta (e-mail notifications) and marks all existing
 * messages as announced, so that nobody receives a flood of old notifications. The migration is idempotent (safe to run twice).
 * If the update is done by copying files only, the admin page (Admin -> Other -> Messenger) offers the same migration with a button.
 */
defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('messenger', 'plug');
msgr_migrate();
