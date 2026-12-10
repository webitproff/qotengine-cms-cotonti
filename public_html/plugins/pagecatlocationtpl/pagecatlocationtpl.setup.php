<?php
/* ====================
[BEGIN_COT_EXT]
Code=pagecatlocationtpl
Name=Page Category Location Templates
Category=other
Description=Пользовательские шаблоны шапки и подвала (header/footer.page.{cat}[.pagehasid].tpl) для списков страниц и страниц конкретной категории модуля Page
Version=1.0.1
Date=2026-12-08
Author=webitproff
Copyright=Copyright (c) webitproff 2026
Notes=Требует модуль page и включённую настройку enablecustomhf. Заменяет плагин pagemycatheader
Auth_guests=R
Lock_guests=W12345A
Auth_members=R
Lock_members=W12345A
Requires_modules=page
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
enable_header=01:radio::1:Подменять шапку (header.page.{cat}[.pagehasid].tpl)
enable_footer=02:radio::1:Подменять подвал (footer.page.{cat}[.pagehasid].tpl)
page_fallback=03:radio::1:Если для страницы нет шаблона .pagehasid, использовать шаблон категории
inherit_parents=04:radio::0:Если у категории нет своего шаблона, искать шаблон у родительских категорий
footer_reset_ext=05:radio::1:При подмене подвала сбрасывать Cot::$env['ext'] (как в модуле Market)
[END_COT_EXT_CONFIG]
==================== */

/**
 * Page Category Location Templates for CMF Cotonti Siena v.0.9.26+, PHP v.8.5+, MySQL v.8.4
 *
 * Filename: pagecatlocationtpl.setup.php
 * Purpose:  Метаданные и настройки плагина pagecatlocationtpl в админ-панели Cotonti.
 * Path:     plugins/pagecatlocationtpl/pagecatlocationtpl.setup.php
 *
 * Date: Nov 25, 2026
 *
 * @package pagecatlocationtpl
 * @version 1.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');
