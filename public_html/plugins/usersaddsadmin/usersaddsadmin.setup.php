<?php
/* ====================
[BEGIN_COT_EXT]
Code=usersaddsadmin
Name=User Adds Admin
Category=administration
Description=Manual creation of a new user with all standard and extra fields from admin panel
Version=1.0.0
Date=2026-08-22
Author=webitproff
Copyright=(c) webitproff 2026 https://github.com/webitproff
Notes=Requires users module
Auth_guests=R
Lock_guests=W12345A
Auth_members=RW
Lock_members=12345
Requires_modules=users
Recommends_plugins=usercategories
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
perpage=01:string::20:Items per page in user list
[END_COT_EXT_CONFIG]
==================== */

defined('COT_CODE') or die('Wrong URL');

/**
 * User Adds Admin setup & config file
 * File: plugins/usersaddsadmin/usersaddsadmin.setup.php
 *
 * usersaddsadmin plugin for CMF Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 23Th, 2026
 * @package usersaddsadmin
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersaddsadmin-cotonti
 * @license BSD
 */


