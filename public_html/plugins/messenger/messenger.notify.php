<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=messenger.new.add.done
Order=50
[END_COT_EXT]
==================== */

/**
 * File: messenger.notify.php
 * Path: plugins/messenger/messenger.notify.php
 * Sample of a reaction to the hook "messenger.new.add.done" (a text message was stored). Variable $msgrEvent (chat_id, from_id, msg_id, text, ts)
 * describes the new message. The e-mail notifications of the plugin do NOT live here any more: msgr_notify_event() (inc/messenger.notify.php)
 * is called by the plugin itself, so they work without any hook registration. To add your own reaction, copy this file under another name
 * (messenger.myreaction.php) and put your code below the guard.
 */
defined('COT_CODE') or die('Wrong URL.');
