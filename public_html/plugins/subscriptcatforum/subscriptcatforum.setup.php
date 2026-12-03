<?php
/* ====================
[BEGIN_COT_EXT]
Code=subscriptcatforum
Name=SubscriptCatForum
Category=community-social
Description=Plugin for subscribing to notifications about new events (new topic, post in a topic, topic moved) in forum categories.
Version=2.0.0
Date=March 12Th, 2026
Author=webitproff
Copyright=(c) webitproff 2026 | https://github.com/webitproff
Notes=
Auth_guests=
Lock_guests=12345A
Auth_members=RW
Lock_members=12345A
Recommends_modules=
Recommends_plugins=phpmailer
Requires_modules=forums
Requires_plugins=
[END_COT_EXT]

==================== */

defined('COT_CODE') or die('Wrong URL');

/**
 * Subscriptions Categories Forums
 *
 * subscriptcatforum plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: subscriptcatforum.setup.php
 * Purpose: Setup & Config File. Registers data in $db_core, $db_auth and $db_config for the Plugin subscriptcatforum
 *
 * Date: March 12Th, 2026
 * @package subscriptcatforum
 * @version 2.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff?tab=repositories
 * @license BSD
 */