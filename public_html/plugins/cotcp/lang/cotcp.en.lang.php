<?php
/**
 * CotCP - Admin Control Panel (plugin)
 * 
 * File: cotcp.en.lang.php
 * Placement: /plugins/cotcp/lang/cotcp.en.lang.php
 * Description: English localization file of the "CotCP" plugin.
 * 		 Auxiliary component for the CotCP admin theme.
 * 		 Contains the plugin's user-facing strings.
 * 		 String prefix: cotcp_plug_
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
 * FILE STRUCTURE
 * ======================================================================
 * 1. INFO — plugin meta information (info_name, info_desc)
 * 2. EXTRAFIELDS — strings for admin.extrafields.tags
 * 3. DASHBOARD:
 *    3.1 PANEL ENVIRONMENT — "Environment info" section
 *    3.2 PANEL DATABASE    — "Database" section
 *    3.3 PANEL CACHE       — "Caching" section
 *    3.4 PANEL MODES       — "Modes" section
 * ======================================================================
 */

defined('COT_CODE') or die('Wrong URL');

/* ============================================================
 * 1. INFO — plugin meta information
 * ============================================================ */

$L['info_name'] = 'CotCP — Control Panel';
$L['info_desc'] = 'Extended plugin for the CotCP admin theme: information blocks, tags and dashboard panels.';


$L['cfg_tplpathenableview'] = 'Template paths on pages';


$L['cfg_tplpathenableview_hint'] = ''
    . 'Shows the "Current template path". Works if the file <code>/system/functions.custom.php</code> contains the function <code>cot_debug_tpl_url()</code>.<br>'
    . 'For more details, see <a href="https://github.com/webitproff/functions.custom.php-cotonti" target="_blank" rel="noopener noreferrer"><strong>the documentation</strong></a>.';
	
/* ============================================================
 * 2. EXTRAFIELDS — strings for admin.extrafields.tags
 * ============================================================ */

$L['cotcp_plug_extrafields_current_table']     = 'Table in database';
$L['cotcp_plug_extrafields_current_extension'] = 'Extension name';
$L['cotcp_plug_extrafields_current_type']      = 'Type';
$L['cotcp_plug_extrafields_current_ext_code']  = 'Extension code';
$L['cotcp_plug_extrafields_current_caption']   = 'Caption/description';
$L['cotcp_plug_extrafields_current_count']     = 'Number of fields';


/* ============================================================
 * 3. DASHBOARD
 * ============================================================ */

/* ------------------------------------------------------------
 * 3.1 PANEL ENVIRONMENT — section "Environment Information"
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_title']       = 'Environment Information';
$L['cotcp_plug_php_version']       = 'PHP version';
$L['cotcp_plug_cotonti_version']   = 'Cotonti version';
$L['cotcp_plug_db_prefix']         = 'DB table prefix';
$L['cotcp_plug_theme']             = 'Site theme';
$L['cotcp_plug_admintheme']        = 'Admin theme';
$L['cotcp_plug_defaultlang']       = 'Default language';


/* ------------------------------------------------------------
 * 3.2 PANEL DATABASE — section "Database"
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_db_title']    = 'Database';
$L['cotcp_plug_mysqlcharset']      = 'Character set';
$L['cotcp_plug_mysqlcollate']      = 'Collation';


/* ------------------------------------------------------------
 * 3.3 PANEL CACHE — section "Caching"
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_cache_title'] = 'Caching';
$L['cotcp_plug_cache']             = 'Main cache';
$L['cotcp_plug_xtpl_cache']        = 'Template cache';
$L['cotcp_plug_cache_index']       = 'Index cache';
$L['cotcp_plug_cache_page']        = 'Page cache';
$L['cotcp_plug_cache_forums']      = 'Forum cache';
$L['cotcp_plug_cache_market']      = 'Market cache';


/* ------------------------------------------------------------
 * 3.4 PANEL MODES — section "Modes"
 * ------------------------------------------------------------ */

$L['cotcp_plug_panel_modes_title'] = 'Modes';
$L['cotcp_plug_debug_mode']        = 'Debug mode';
$L['cotcp_plug_multihost']         = 'Multihost';
$L['cotcp_plug_force_https']       = 'Force HTTPS';
$L['cotcp_plug_legacy_mode']       = 'Compatibility mode';
$L['cotcp_plug_html_cleanup']      = 'HTML cleanup';
$L['cotcp_plug_display_errors']    = 'Display errors';
$L['cotcp_plug_check_updates']     = 'Check for updates';
$L['cotcp_plug_ipcheck']           = 'IP check';
$L['cotcp_plug_authcache']         = 'Access rights cache';
$L['cotcp_plug_customfuncs']       = 'Custom functions';

/* ------------------------------------------------------------
 * admin.config.tpl
 * ------------------------------------------------------------ */
$L['cotcp_plug_admin_config_footnote'] = ''
    . 'Settings are applied immediately after saving. '
    . 'Always make a backup of the database before any changes '
    . '<code>' . Cot::$cfg['mysqldb'] . '</code>';
	
/* ============================================================
 * CONFIG / ADMINISTRATION — tabs (Core / Modules / Plugins)
 * ============================================================ */

// Core
$L['cotcp_plug_config_core_intab_title']           = 'Core settings';
$L['cotcp_plug_config_core_intab_title_hint']      = ''
    . 'View and edit system core configuration settings.';
$L['cotcp_plug_config_core_intab_extended_info'] = ''
    . 'Here are listed all Cotonti CMF core parameters available for configuration '
    . 'via the interface.<br>'
    . 'Some specific settings are set in the site configuration file '
    . '<a href="https://github.com/Cotonti/Cotonti/blob/master/datas/config-sample.php" '
    . 'target="_blank"><strong>config.php</strong></a>.<br>'
    . 'Sometimes, to see changes, you need to clear '
    . '<a href="' . cot_url('admin', ['m' => 'cache', 's' => 'disk']) . '" '
    . 'title="' . htmlspecialchars(
        !empty(Cot::$L['adm_diskcache_desc']) ? Cot::$L['adm_diskcache_desc'] : 'site file cache'
    ) . '">'
    . '<strong>' . htmlspecialchars(
        !empty(Cot::$L['adm_diskcache']) ? Cot::$L['adm_diskcache'] : 'site cache'
    ) . '</strong></a>.<br>'
    . 'Values are applied immediately after saving.';

// Modules
$L['cotcp_plug_config_module_intab_title']         = 'Module settings';
$L['cotcp_plug_config_module_intab_title_hint']    = ''
    . 'Modules are functional and independent parts of scaling the site architecture, '
    . 'which are further extended by their own plugins.<br>'
    . 'Each module resides in a separate directory modules/{code}/, has its own tables in the database, '
    . 'to which you can add extra fields — '
    . '<a href="' . cot_url('admin', ['m' => 'extrafields']) . '">'
    . '<strong>' . htmlspecialchars(
        !empty(Cot::$L['Extrafields']) ? Cot::$L['Extrafields'] : 'Extrafields'
    ) . '</strong></a>.<br>'
    . 'Modules are enabled and disabled via the page '
    . '<a href="' . cot_url('admin', ['m' => 'extensions', 'a' => 'details', 'mod' => 'page']) . '">'
    . '<strong>"Extension details card"</strong></a>, as an example.<br>'
    . 'Most modules have their own '
    . '<a href="' . cot_url('admin', ['m' => 'structure']) . '">'
    . '<strong>category structure</strong></a>.';

$L['cotcp_plug_config_module_intab_extended_info'] = ''
    . 'The list contains only modules that have settings intended for modification '
    . 'by the administrator. Only installed and active modules are shown '
    . 'that have at least one editable configuration parameter.';

// Plugins
$L['cotcp_plug_config_plug_intab_title']           = 'Plugin settings';
$L['cotcp_plug_config_plug_intab_title_hint']      = ''
    . 'View and edit plugin configuration settings.';
$L['cotcp_plug_config_plug_intab_extended_info']   = ''
    . 'This list contains only plugins that have settings '
    . 'intended for modification or assignment by a user — the administrator.';
	
$L['cotcp_plug_extensions_details_confirm_delete'] = ''
    . 'Are you sure you want to delete this extension? <br>'
    . 'Deletion will clear everything related to this extension from the database, but the plugin/module files will remain.';
	

// Plugins
// Hook admin.config.edit.tags

$L['cotcp_plug_config_adminconfig_extensions_details_title']           = 'Extension card';
$L['cotcp_plug_config_adminconfig_extensions_details_title_hint']      = ''
    . 'Extension details page and state management';
	
$L['cotcp_plug_config_adminconfig_extensions_admin_title']      = 'Extension admin';
$L['cotcp_plug_config_adminconfig_extensions_admin_title_hint'] = 'Go to the administrative part of the module/plugin';