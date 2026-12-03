<?php
/* ====================
[BEGIN_COT_EXT]
Code=usradmintools
Name=usradmintools
Category=utilities-tools
Description=Admin tools for users managment - create, edit, etc
Version=3.0.0
Date=16 Apr 2026
Author=cotonti
Copyright=&copy; webitproff 2026 | https://github.com/webitproff
Notes=
Auth_guests=R
Lock_guests=12345AW
Auth_members=R
Lock_members=
Requires_plugins=
Requires_modules=users
Recommends_plugins=
Recommends_modules=
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
usradmintools_options=01:separator:::
usradmintools_defaultname=02:string::userfake:
usradmintools_defaultemail=03:string::userfake@email.mainurl.com:
usradmintools_defaultlogcount=04:string::17:
usradmintools_defaultpass=10:string::1111:
usradmintools_defaultlevel=11:string::4:
usradmintools_defaultsign=12:text::Default sign:
usradmintools_tilltimeoptions=13:separator:::
usradmintools_tilltime_defaultlgroup=14:string::4:
usradmintools_tilltime_accessgroup=14:string::4:
[END_COT_EXT_CONFIG]
==================== */


/**
 * usradmintools.setup.php - Register data in $db_core and $db_config. Setup & Config File for the Plugin usradmintools
 *
 * usradmintools plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: usradmintools.setup.php
 *
 * Date: Apr 16Th, 2026
 * @package usradmintools
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/
 * @license BSD
 */



