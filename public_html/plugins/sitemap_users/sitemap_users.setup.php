<?php
/* ====================
[BEGIN_COT_EXT]
Code=sitemap_users
Name=Users Sitemap
Category=seo
Description=XML sitemap for users only
Version=1.1.1
Date=2026-08-05
Author=webitproff
Copyright=Copyright (c) webitproff 2026 https://github.com/webitproff
Notes=BSD License
Auth_guests=R
Lock_guests=W12345A
Auth_members=R
Lock_members=W12345A
Requires_modules=users
Requires_plugins=
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
cache_ttl=01:string::3600:Cache TTL in seconds
perpage=10:string::50000:Max items per sitemap page
freq=20:select:default,always,hourly,daily,weekly,monthly,yearly,never:default:Default change frequency
prio=30:select:0.0,0.1,0.2,0.3,0.4,0.5,0.6,0.7,0.8,0.9,1.0:0.5:Default priority
usersSep=40:separator:::Users
users=43:radio::1:Include users
users_freq=46:select:default,always,hourly,daily,weekly,monthly,yearly,never:daily:Users change frequency
users_prio=49:select:0.0,0.1,0.2,0.3,0.4,0.5,0.6,0.7,0.8,0.9,1.0:0.5:Users priority
use_pretty_urls=52:radio::1:Use pretty URLs for sitemap (e.g. sitemap-users.xml)
[END_COT_EXT_CONFIG]
==================== */

defined('COT_CODE') or die('Wrong URL');

/**
 * sitemap_users.setup.php - Register data in $db_core and $db_config. Setup & Config File for the Plugin sitemap_users
 * Filename: sitemap_users.setup.php
 *
 * sitemap_users plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * ReadMeMore:       https://abuyfile.com/ru/market/cotonti/plugs/sitemap-users-xml
 * Support:          https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:           https://github.com/webitproff/sitemap-users-xml-cotonti
 * 
 * Date: Aug 5Th, 2026
 * @package sitemap_users
 * @version 1.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/sitemap-users-xml-cotonti
 * @license BSD
 */