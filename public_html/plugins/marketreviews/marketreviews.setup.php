<?php
/* ====================
[BEGIN_COT_EXT]
Code=marketreviews
Name=Market PRO Reviews
Description=Отзывы c ответами к товарам в модуле Market PRO
Version=1.0.2
Date=Jan 28th, 2026
Author=webitprof
Copyright=Copyright (c) webitproff 2026 | https://github.com/webitproff
Notes=Requires Cotonti Siena v0.9.26 and PHP 8.4
Auth_guests=R
Lock_guests=W12345A
Auth_members=RW
Lock_members=12345A
Requires_modules=market,users
Recommends_modules=
Recommends_plugins=
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
pageall=01:radio::1:Show all reviews on page market details
reviews_per_page=02:string::10:Number of reviews per page on the reviews list
blacklistcattree=03:string::system,unvalidated,info:Черный список категорий через запятую
metatitletext=10:string::meta title text:meta title text
metadescrtext=11:string::meta descr text:meta name=description
[END_COT_EXT_CONFIG]
==================== */

/**
 * Market PRO Reviews plugin
 * Filename: marketreviews.setup.php
 * @package marketreviews
 * @version 1.0.2
 * @author webitprof
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 
defined('COT_CODE') or die('Wrong URL.');
