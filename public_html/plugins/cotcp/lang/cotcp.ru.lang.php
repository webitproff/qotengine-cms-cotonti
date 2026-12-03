<?php
/**
 * CotCP - Admin Control Panel (plugin)
 * 
 * File: cotcp.ru.lang.php
 * Placement: /plugins/cotcp/lang/cotcp.ru.lang.php
 * Description: Файл русской локализации плагина "CotCP".
 * 		 Вспомогательный компонент для админ-темы CotCP.
 * 		 Содержит пользовательские строки плагина.
 * 		 Префикс строк: cotcp_plug_
 * Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
 * Plugin: cotcp
 * Version: 3.3.27
 * Created: 01 May 2025
 * Updated: 01 Nov 2026
 * Copyright (c) 2026 webitproff | https://github.com/webitproff
 * Source: . . . . . . . . . https://github.com/webitproff/cotcp/
 * Page in Marketplace : . . https://abuyfile.com/en/market/cotonti/themes/cotcp
 * Help and support: . . . . https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
 *
 * @package cotcp
 * @version 3.3.27
 * @author webitproff
 * @copyright (c) 2026 webitproff | https://github.com/webitproff
 * @license BSD (Free distribution with saving Copyright (c) 2026 webitproff)
 */

/**
 * ======================================================================
 * СТРУКТУРА ФАЙЛА
 * ======================================================================
 * 1. INFO — мета-информация плагина (info_name, info_desc)
 * 2. EXTRAFIELDS — строки для admin.extrafields.tags
 * 3. DASHBOARD:
 *    3.1 PANEL ENVIRONMENT — секция «Информация о среде»
 *    3.2 PANEL DATABASE    — секция «База данных»
 *    3.3 PANEL CACHE       — секция «Кэширование»
 *    3.4 PANEL MODES       — секция «Режимы»
 * ======================================================================
 */

defined('COT_CODE') or die('Wrong URL');


/* ============================================================
 * 1. INFO — мета-информация плагина
 * ============================================================ */

$L['info_name'] = 'CotCP — панель управления';
$L['info_desc'] = 'Расширенный плагин для админ-темы CotCP: информационные блоки, теги и панели дашборда.';


$L['cfg_tplpathenableview'] = 'Пути шаблонов на страницах';

$L['cfg_tplpathenableview_hint'] = ''
    . 'Показывает «Путь текущего шаблона». Работает, если в файле <code>/system/functions.custom.php</code> есть функция <code>cot_debug_tpl_url()</code>.<br>'
    . 'Подробнее — <a href="https://github.com/webitproff/functions.custom.php-cotonti" target="_blank" rel="noopener noreferrer"><strong>в документации</strong></a>.';
	
/* ============================================================
 * 2. EXTRAFIELDS — строки для admin.extrafields.tags
 * ============================================================ */

$L['cotcp_plug_extrafields_current_table']     = 'Таблица в базе данных';
$L['cotcp_plug_extrafields_current_extension'] = 'Имя расширения';
$L['cotcp_plug_extrafields_current_type']      = 'Тип';
$L['cotcp_plug_extrafields_current_ext_code']  = 'Код расширения';
$L['cotcp_plug_extrafields_current_caption']   = 'Подпись/описание';
$L['cotcp_plug_extrafields_current_count']     = 'Количество полей';


/* ============================================================
 * 3. DASHBOARD
 * ============================================================ */

/* ------------------------------------------------------------
 * 3.1 PANEL ENVIRONMENT — секция «Информация о среде»
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_title']       = 'Информация о среде';
$L['cotcp_plug_php_version']       = 'Версия PHP';
$L['cotcp_plug_cotonti_version']   = 'Версия Cotonti';
$L['cotcp_plug_db_prefix']         = 'Префикс таблиц БД';
$L['cotcp_plug_theme']             = 'Тема сайта';
$L['cotcp_plug_admintheme']        = 'Админ-тема';
$L['cotcp_plug_defaultlang']       = 'Язык по умолчанию';


/* ------------------------------------------------------------
 * 3.2 PANEL DATABASE — секция «База данных»
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_db_title']    = 'База данных';
$L['cotcp_plug_mysqlcharset']      = 'Кодировка';
$L['cotcp_plug_mysqlcollate']      = 'Сравнение';


/* ------------------------------------------------------------
 * 3.3 PANEL CACHE — секция «Кэширование»
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_cache_title'] = 'Кэширование';
$L['cotcp_plug_cache']             = 'Основной кэш';
$L['cotcp_plug_xtpl_cache']        = 'Кэш шаблонов';
$L['cotcp_plug_cache_index']       = 'Кэш главной';
$L['cotcp_plug_cache_page']        = 'Кэш страниц';
$L['cotcp_plug_cache_forums']      = 'Кэш форумов';
$L['cotcp_plug_cache_market']      = 'Кэш Market';


/* ------------------------------------------------------------
 * 3.4 PANEL MODES — секция «Режимы»
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_modes_title'] = 'Режимы';
$L['cotcp_plug_debug_mode']        = 'Режим отладки';
$L['cotcp_plug_multihost']         = 'Мультихост';
$L['cotcp_plug_force_https']       = 'Принудительный HTTPS';
$L['cotcp_plug_legacy_mode']       = 'Режим совместимости';
$L['cotcp_plug_html_cleanup']      = 'Очистка HTML';
$L['cotcp_plug_display_errors']    = 'Показ ошибок';
$L['cotcp_plug_check_updates']     = 'Проверка обновлений';
$L['cotcp_plug_ipcheck']           = 'Проверка IP';
$L['cotcp_plug_authcache']         = 'Кэш прав доступа';
$L['cotcp_plug_customfuncs']       = 'Пользовательские функции';

/* ------------------------------------------------------------
 * admin.config.tpl
 * ------------------------------------------------------------ */
$L['cotcp_plug_admin_config_footnote'] = ''
    . 'Настройки применяются сразу после сохранения. '
    . 'Перед любыми правками всегда делать резервную копию базы данных '
    . '<code>' . Cot::$cfg['mysqldb'] . '</code>';
	
/* ============================================================
 * CONFIG / ADMINISTRATION — вкладки (Core / Modules / Plugins)
 * ============================================================ */

// Core
$L['cotcp_plug_config_core_intab_title']           = 'Настройки ядра';
$L['cotcp_plug_config_core_intab_title_hint']      = ''
    . 'Просмотр и редактирование установок конфигурации ядра системы.';
$L['cotcp_plug_config_core_intab_extended_info'] = ''
    . 'Здесь перечислены все параметры ядра CMF Cotonti, доступные для настройки '
    . 'средствами интерфейса.<br>'
    . 'Некоторые специфические настройки устанавливаются в файле конфигурации сайта '
    . '<a href="https://github.com/Cotonti/Cotonti/blob/master/datas/config-sample.php" '
    . 'target="_blank"><strong>config.php</strong></a>.<br>'
    . 'Иногда, чтобы увидеть изменения, нужно очистить '
    . '<a href="' . cot_url('admin', ['m' => 'cache', 's' => 'disk']) . '" '
    . 'title="' . htmlspecialchars(
        !empty(Cot::$L['adm_diskcache_desc']) ? Cot::$L['adm_diskcache_desc'] : 'файловый кеш сайта'
    ) . '">'
    . '<strong>' . htmlspecialchars(
        !empty(Cot::$L['adm_diskcache']) ? Cot::$L['adm_diskcache'] : 'кеш сайта'
    ) . '</strong></a>.<br>'
    . 'Значения применяются сразу после сохранения.';

// Modules
$L['cotcp_plug_config_module_intab_title']         = 'Настройки модулей';
$L['cotcp_plug_config_module_intab_title_hint']    = ''
    . 'Модули — функциональные и самостоятельные части масштабирования архитектуры сайта, '
    . 'которые дальше расширяются за счёт собственных плагинов.<br>'
    . 'Каждый модуль лежит в отдельном каталоге modules/{код}/, имеет собственные таблицы в БД, '
    . 'в которые можно добавлять дополнительные поля — '
    . '<a href="' . cot_url('admin', ['m' => 'extrafields']) . '">'
    . '<strong>' . htmlspecialchars(
        !empty(Cot::$L['Extrafields']) ? Cot::$L['Extrafields'] : 'Extrafields'
    ) . '</strong></a>.<br>'
    . 'Модули включаются и отключаются через страницу '
    . '<a href="' . cot_url('admin', ['m' => 'extensions', 'a' => 'details', 'mod' => 'page']) . '">'
    . '<strong>«Детальная карточка расширения»</strong></a>, как пример.<br>'
    . 'У большинства модулей есть своя '
    . '<a href="' . cot_url('admin', ['m' => 'structure']) . '">'
    . '<strong>структура категорий</strong></a>.';

$L['cotcp_plug_config_module_intab_extended_info'] = ''
    . 'В списке только те модули, которые имеют настройки, предусмотренные для изменения '
    . 'администратором. Показываются лишь установленные и активные модули, '
    . 'у которых есть хотя бы один редактируемый параметр конфигурации.';

// Plugins
$L['cotcp_plug_config_plug_intab_title']           = 'Настройки плагинов';
$L['cotcp_plug_config_plug_intab_title_hint']      = ''
    . 'Просмотр и редактирование установок конфигурации плагинов.';
$L['cotcp_plug_config_plug_intab_extended_info']   = ''
    . 'В этом списке только те плагины, которые имеют настройки, '
    . 'предусмотренные для изменения или назначения пользователем, — администратором.';
	
$L['cotcp_plug_extensions_details_confirm_delete'] = ''
    . 'Вы действительно хотите удалить это расширение? <br>'
    . 'Удаление очистит из БД всё, что связано с этим расширением, но файлы плагина/модуля останутся.';
	

// Plugins
// Hook admin.config.edit.tags

$L['cotcp_plug_config_adminconfig_extensions_details_title']           = 'Карточка расширения';
$L['cotcp_plug_config_adminconfig_extensions_details_title_hint']      = ''
    . 'Страница деталей расширения и управление его состоянием';
	
$L['cotcp_plug_config_adminconfig_extensions_admin_title']      = 'Админка расширения';
$L['cotcp_plug_config_adminconfig_extensions_admin_title_hint'] = 'Перейти в административную часть модуля/плагина';

