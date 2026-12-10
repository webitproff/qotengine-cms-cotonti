<?php
/**
 * Page Category Location Templates - русский язык
 *
 * Filename: pagecatlocationtpl.ru.lang.php
 * Path:     plugins/pagecatlocationtpl/lang/pagecatlocationtpl.ru.lang.php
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

$L['info_name'] = 'Page Category Location Templates';
$L['info_desc'] = 'Пользовательские шаблоны шапки и подвала (header/footer.page.{cat}[.pagehasid].tpl) для списков страниц и страниц выбранной категории модуля Page';

$L['cfg_enable_header'] = ['Подменять шапку', 'header.page.{cat}.tpl (список категории) и header.page.{cat}.pagehasid.tpl (страница)'];
$L['cfg_enable_footer'] = ['Подменять подвал', 'footer.page.{cat}.tpl (список категории) и footer.page.{cat}.pagehasid.tpl (страница)'];
$L['cfg_page_fallback'] = ['Страница использует шаблон категории, если нет .pagehasid', 'Если шаблона .pagehasid нет, для страницы берётся header/footer.page.{cat}.tpl'];
$L['cfg_inherit_parents'] = ['Наследовать шаблоны родительских категорий', 'Если у категории нет своего шаблона, искать его у родительских категорий (от ближайшей)'];
$L['cfg_footer_reset_ext'] = ['Сбрасывать Cot::$env[\'ext\'] при подмене подвала', 'Тот же приём, что в модуле Market; отключайте, только если от ext зависят другие плагины в подвале'];
