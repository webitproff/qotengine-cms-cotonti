<?php
/**
 * File: messenger.update.1.2.0.php
 * Path: plugins/messenger/setup/messenger.update.1.2.0.php
 *
 * Update 1.0.0 / 1.1.0 -> 1.2.0: adds what is missing (reply columns, access-password table), removes everything of the
 * end-to-end encryption of 1.1.0 (encrypted chats cannot be read without the browser keys, so they are deleted; the
 * encryption columns are dropped). The migration is idempotent, so it is safe to run twice.
 * If the update is done by copying files only, the admin page (Admin -> Other -> Messenger) offers the same migration with a button.
 */
defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('messenger', 'plug');
msgr_migrate();
