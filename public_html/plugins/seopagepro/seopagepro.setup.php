<?php
/* ====================
[BEGIN_COT_EXT]
Code=seopagepro
Name=Seo Page Pro
Category=content-seo
Description=SEO enhancements for the Page module Cotonti
Version=3.3.0
Date=Dec 8th, 2026
Author=webitproff
Copyright=Copyright (c) webitproff 2026 https://github.com/webitproff
Notes=PHP 8.5+, MySQL 8.4+, Cotonti CMF v.1.0+. Images are taken only from the pageimages plugin.
Auth_guests=R
Lock_guests=12345A
Auth_members=RW
Lock_members=
Requires_modules=page,users
Recommends_modules=
Requires_plugins=
Recommends_plugins=i18n,pageimages
[END_COT_EXT]
[BEGIN_COT_EXT_CONFIG]
nonlogo=01:string::plugins/seopagepro/img/logo.webp:Logo path plugins/seopagepro/img/logo.webp (no domain)
nonimage=02:string::plugins/seopagepro/img/image.webp:Default image path plugins/seopagepro/img/image.webp (no domain)
maxrelated=03:select:0,1,2,3,5,7:3:Maximum related posts per page (0 = off)
image_type=04:string::cover:Code of the pageimages image type used for og:image and JSON-LD
ldjson_desc_max=05:select:160,300,500,1000,2500:2500:Max length of the description in JSON-LD
catimage_latest=06:radio:0,1:1:Category list - use the cover of the newest page of the category as og:image
catimage=07:string:::Default image for category lists (path without domain), empty = default image
seopagepro_type_og=10:select:article,product:article:
seopagepro_type_ldjson=11:select:BlogPosting,Article,NewsArticle,TechArticle:BlogPosting:
[END_COT_EXT_CONFIG]
==================== */

/**
 * Seo Page Pro plugin
 * Filename: seopagepro.setup.php
 *
 * 3.3.0: добавлена разметка для списка страниц категории (хук page.list.main), см. seopagepro.page.list.main.php.
 *
 * Что изменилось в 3.2.0 (кратко, подробности в README.md):
 *  - картинки берутся ТОЛЬКО из плагина pageimages (тип 'cover' по умолчанию, настройка image_type),
 *    запасная картинка - настройка nonimage; никакой связи с другими плагинами/модулями файлов;
 *  - исправлена склейка домена и кода локали в JSON-LD (https://domain.comru/prom -> https://domain.com/ru/prom);
 *  - description в JSON-LD / OG / Twitter / meta очищается так, чтобы слова не слипались;
 *  - dateModified берётся из page_updated (раньше из page_begin -> 1970-01-01);
 *  - новые настройки: image_type, ldjson_desc_max.
 *
 * @package SeoPagePro
 * @version 3.3.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');
