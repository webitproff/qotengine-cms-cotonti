<?php
/* ====================
[BEGIN_COT_EXT]
Code=pagemassedit
Name=Page Mass Edit
Category=administration
Description=Mass editing of page items (title, alias, meta, category, state, extrafields)
Version=2.0.0
Date=2026-08-10
Author=webitproff
Copyright=(c) webitproff 2026 | https://github.com/webitproff
Notes=Requires page module
Auth_guests=R
Lock_guests=W12345A
Auth_members=RW
Lock_members=12345
Requires_modules=page
Recommends_plugins=xtradbrowpage
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
perpage=01:string::20:Items per page in mass edit list
show_id=02:radio::1:Show ID column
show_title=03:radio::1:Show Title column
show_alias=04:radio::1:Show Alias column
show_metatitle=05:radio::1:Show Meta Title column
show_metadesc=06:radio::1:Show Meta Description column
show_keywords=07:radio::1:Show Keywords column
show_author=08:radio::1:Show Author column
show_cat=09:radio::1:Show Category column
show_state=10:radio::1:Show Status column
show_begin=11:radio::1:Show Begin Date column
show_expire=12:radio::1:Show Expire Date column
show_file=13:radio::1:Show File column
show_url=14:radio::1:Show URL column
show_parser=15:radio::1:Show Parser column
show_updated=16:radio::1:Show Last Modified column
show_delete=17:radio::1:Show Delete column
show_extrafields=18:radio::1:Show Extra fields columns
blacklist_cats=19:string:::Category codes (comma-separated) to hide from dropdown
[END_COT_EXT_CONFIG]
==================== */

/**
 * Page Mass Edit setup & config file
 * File: plugins/pagemassedit/pagemassedit.setup.php
 *
 * pagemassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 10Th, 2026
 * @package pagemassedit
 * @version 2.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/pagemassedit-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');
