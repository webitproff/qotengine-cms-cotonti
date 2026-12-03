<?php
/* ====================
[BEGIN_COT_EXT]
Code=seopagepro
Name=Seo Page Pro
Category=content-seo
Description=SEO enhancements for the Page module Cotonti
Version=3.1.3
Date=Dec 1th, 2026
Author=webitproff
Copyright=Copyright (c) webitproff 2025 https://github.com/webitproff
Notes=PHP 8.5+, MySQL 8.4+, Cotonti CMF v.1.0+.
Auth_guests=R
Lock_guests=12345A
Auth_members=RW
Lock_members=
Requires_modules=page,users
Recommends_modules=
Requires_plugins=
Recommends_plugins=i18n
[END_COT_EXT]
[BEGIN_COT_EXT_CONFIG]
nonlogo=01:string::plugins/seopagepro/img/logo.webp:Logo path plugins/seopagepro/img/logo.webp (no domain)
nonimage=02:string::plugins/seopagepro/img/image.webp:Default image path plugins/seopagepro/img/image.webp (no domain)
maxrelated=03:select:0,1,2,3,5,7:3:Maximum related posts per page
seopagepro_type_og=10:select:article,product:article:
seopagepro_type_ldjson=11:select:BlogPosting,article,product:BlogPosting:
[END_COT_EXT_CONFIG]
==================== */

/**
 * Seo Page Pro plugin
 * Filename: seopagepro.setup.php
 * @package SeoPagePro
 * @version 3.1.3
 * @copyright (c) webitproff 2026 https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');