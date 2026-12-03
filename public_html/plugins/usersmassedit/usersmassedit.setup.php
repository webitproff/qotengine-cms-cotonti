<?php
/* ====================
[BEGIN_COT_EXT]
Code=usersmassedit
Name=User Mass Edit
Category=administration
Description=Mass editing of user accounts (name, email, password, group, dates, country, gender, theme, language, extrafields)
Version=1.1.27
Date=2026-08-22
Author=webitproff
Copyright=(c) webitproff 2026 https://github.com/webitproff
Notes=Requires users module
Auth_guests=R
Lock_guests=W12345A
Auth_members=RW
Lock_members=12345
Requires_modules=users
Recommends_plugins=xtradbrowusers,usercategories
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
perpage=01:string::20:Items per page in mass edit list
show_name=02:radio::1:Show Name column
show_email=03:radio::1:Show Email column
show_password=04:radio::1:Show Password column
show_maingrp=05:radio::1:Show Main Group column
show_banexpire=06:radio::1:Show Ban Expire column
show_country=07:radio::1:Show Country column
show_timezone=08:radio::1:Show Timezone column
show_text=09:radio::1:Show Text column
show_birthdate=10:radio::1:Show Birthdate column
show_gender=11:radio::1:Show Gender column
show_hideemail=12:radio::1:Show Hide Email column
show_theme=13:radio::1:Show Theme column
show_lang=14:radio::1:Show Language column
show_regdate=15:radio::1:Show Registration Date column
show_lastlog=16:radio::1:Show Last Login column
show_lastvisit=17:radio::1:Show Last Visit column
show_lastip=18:radio::1:Show Last IP column
show_logcount=19:radio::1:Show Login Count column
show_delete=20:radio::1:Show Delete column
show_extrafields=21:radio::1:Show Extra fields columns
[END_COT_EXT_CONFIG]
==================== */
defined('COT_CODE') or die('Wrong URL');


/**
 * User Mass Edit setup & config file
 * File: plugins/usersmassedit/usersmassedit.setup.php
 *
 * usersmassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 22Th, 2026
 * @package usersmassedit
 * @version 1.1.27
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersmassedit-cotonti
 * @license BSD
 */
