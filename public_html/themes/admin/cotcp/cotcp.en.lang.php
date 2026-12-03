<?php
/**
 * CotCP - Admin Theme for Cotonti
 * 
 * File: cotcp.en.lang.php
 * Placement: /themes/admin/cotcp/cotcp.en.lang.php
 * Description: English localization file of the theme. "CotCP" - Admin Theme for CMF Cotonti Control Panel
 * 		 Contains all user strings 
 * 		 Theme string prefix: cotcp_
 * Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
 * Dependencies:
 * 		 Bootstrap 5.3.+ (https://getbootstrap.com/);
 * 		 Font Awesome Free 7.3 (https://fontawesome.com/)
 * Theme: CotCP
 * Version: 3.3.27
 * Created: 01 May 2025
 * Updated: 30 Oct 2026
 * Copyright (c) 2026 webitproff | https://github.com/webitproff
 * Source: . . . . . . . . . https://github.com/webitproff/cotcp/
 * Page in Marcetplace : . . https://abuyfile.com/en/market/cotonti/themes/cotcp
 * YouTube : 
 * Help and support: . . . . https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
 *
 * 
 * @package cotcp
 * @version 3.3.27  
 * @author webitproff 
 * @copyright (c) 2026 webitproff | https://github.com/webitproff 
 * @license BSD (Free distribution with saving Copyright (c) 2026 webitproff)   
 */ 
 
/**
 * ======================================================================
 * REFERENCE: ORDER OF LOADING LANGUAGE STRINGS IN COTONTI
 * ======================================================================
 *
 * File themes/admin/cotcp/cotcp.ru.lang.php (and .en.lang.php)
 * is included in system/common.php **BEFORE** the `global` hook.
 *
 * Sequence in common.php (simplified):
 *
 *   1. Cot::init()                         — Cot facade initialization
 *   2. cot_langfile('main'/'users'/'admin') — core languages
 *   3. require_once $usr['theme_lang']     — ← THIS is where this file themes/admin/cotcp/cotcp.ru.lang.php is loaded
 *      $usr['theme_lang'] = "{$cfg['themes_dir']}/admin/{$cfg['admintheme']}/{$cfg['admintheme']}.{$usr['lang']}.lang.php";
 *   4. resources, icons, anti-XSS, etc.
 *   5. hook `global`                        — only here do modules
 *                                            (market.global.php →
 *                                             cot_incfile('market') →
 *                                             cot_langfile('market'))
 *
 * Consequence:
 *   At the time the strings of this file are executed,
 *   the keys of the Market module (and any other modules/plugins)
 *   may still be absent from the Cot::$L array.
 *
 * Rule:
 *   Access Cot::$L['Localization_string_key'] directly only if it reliably exists in the system localization files,
 *   for example /lang/ru/main.ru.lang.php
 *   In other cases never access Cot::$L['Localization_string_key'] directly
 *   without a check. Use isset() or the ?? operator with a fallback value.
 *   for example:
 *   1. $market_title = isset(Cot::$L['Market']) ? Cot::$L['Market'] : 'Market PRO'; // the old way
 *   or 
 *   1. $market_title = Cot::$L['comments_title'] ?? 'Market PRO'; // null coalescing operator (??)
 *   "Assign to the variable $market_title the value of Cot::$L['Market'], or if it is absent or null — the string 'Market PRO'"
 *   only after that do we access:
 *   2. $L['cotcp_market_title'] = 'Module ' . $market_title . ', table ' . Cot::$db_x . 'market ';
 *
 * Recommended fallback text:
 *   'Market PRO' — matches $L['info_name'] / $L['Market']
 *   in modules/market/lang/market.ru.lang.php
 *
 * ======================================================================
 */

defined('COT_CODE') or die('Wrong URL.');

/**
 * ============================================================================
 * FILE TABLE OF CONTENTS (order of sections)
 * ----------------------------------------------------------------------------
 *   1. CORE (SYSTEM)               — environment/DB summary, core configuration,
 *                                     structure, group rights, extrafields,
 *                                     extension details, logging.
 *   2. MODULES                      — Pages, Forums, Users, Market, PFS, etc.
 *                                     Comments: their config, admins, sidebars.
 *   3. PLUGINS                      — Contact, Comments, Extrafields i18n, etc.
 *   4. NOTICES AND WARNINGS         — alerts, modals, notifications.
 *   5. HELP TEXTS                   — long help blocks (admhelp_*,
 *                                     help_field_*, *_hint_html), as well as
 *                                     overrides of core help keys. etc.
 *   6. INTERFACE ELEMENTS           — mega menu (aside, columns, buttons),
 *                                     header/footer, utilities, placeholders.
 *   7. EVERYTHING ELSE              — overrides of Cotonti resources
 *                                     ($L['Home'], $L['News'], $Ls['Hits']
 *                                     etc.), miscellaneous service keys.
 * ============================================================================
 */


/* ============================================================================
 * ============================================================================
 * SECTION 1. CORE (SYSTEM)
 * ============================================================================
 * ============================================================================ */

// Early declaration of the key: three extrafields blocks below reference it
// ($L['cotcp_extrafields_db_xtradbrow*_config_edit_title']).
// Full declaration (with _hint) — in section 3 (plugins).
$L['cotcp_config_edit_plug_title'] = 'Plugin settings';


/* ============================================================
 * ADMIN HOME — environment and DB info (cot_generate_infotags)
 * ============================================================ */


$L['cotcp_home_cotonti_version'] = 'Cotonti version';
$L['cotcp_home_db_version']      = 'DB version';
$L['cotcp_home_db_total_rows']   = 'Total DB rows';
$L['cotcp_home_db_datassize']    = 'Data size';
$L['cotcp_home_db_indexsize']    = 'Index size';
$L['cotcp_home_db_totalsize']    = 'Total DB size';
$L['cotcp_home_totalplugins']    = 'Plugins installed';
$L['cotcp_home_totalhooks']      = 'Hooks registered';


/* ============================================================
 * CONFIG / ADMINISTRATION
 * (core part; module and plugin parts — in sections 2 and 3)
 * ============================================================ */

$L['cotcp_config_edit_core_title']           = 'System settings';
$L['cotcp_config_edit_core_title_hint']      = ''
    . 'View and edit system configuration settings '
    . 'or individual core parts';


/* ============================================================
 * CONFIG / ADMINISTRATION — administration / developers
 * (core part; module and plugin parts — in sections 2 and 3)
 * ============================================================ */

$L['cotcp_development_element_title']         = ''
    . 'Elements, buttons and links with information for the developer.';
$L['adm_hooks_in_file']                       = 'Hook title in file';
$L['adm_hooks_installed']                     = 'Hooks in DB';


/* ============================================================
 * EXTENSIONS DETAILS — DETAILS block (admin/extensions)
 * ============================================================ */

$L['cotcp_title_extention']                   = 'Extension name';
$L['cotcp_alert_extention']                   = ''
    . 'Joint installation of "boxed" and third-party extensions, '
    . 'in one configuration or another, may cause conflicts!<br /> '
    . '<b>Always make a backup of the "DB" - database before installation.</b>';
$L['cotcp_details_title_extention']           = 'Detailed information about the extension';
$L['cotcp_details_link_extention']            = 'Detailed information';

$L['cotcp_extentions_details_developers_title'] = 'For advanced administrators and developers';
$L['cotcp_extentions_details_open_hint']        = 'Open the public extension page on the site';
$L['cotcp_extentions_details_admin_hint']       = 'Open the extension administration page';
$L['cotcp_extentions_details_config_hint']      = 'Open the extension configuration settings';
$L['cotcp_extentions_details_rights_hint']      = 'User group access rights to the extension';
$L['cotcp_extentions_details_structure_hint']   = 'Manage the extension structure (categories)';

$L['cotcp_extentions_details_code_hint']        = ''
    . 'Unique extension code (used in URLs and files)';
$L['cotcp_extentions_details_description_hint'] = 'Extension description from the setup file';
$L['cotcp_extentions_details_version_hint']     = ''
    . 'Extension version in the file and the installed version';
$L['cotcp_extentions_details_date_hint']        = 'Date of the last extension update';
$L['cotcp_extentions_details_category_hint']    = ''
    . 'Category the extension belongs to';
$L['cotcp_extentions_details_author_hint']      = 'Extension author';
$L['cotcp_extentions_details_copyright_hint']   = 'Copyright and distribution terms';
$L['cotcp_extentions_details_notes_hint']       = ''
    . 'Additional notes and warnings from the author';

$L['cotcp_extentions_details_guests_hint']  = ''
    . 'Access rights for guests and inactive users. '
    . 'Auth — allowed rights (mask). '
    . 'Lock — locked rights (lock). '
    . 'Mask characters: R — read, W — write, 1–5 — user levels 1–5, '
    . 'A — administration, 0 — no rights. '
    . 'A: / L: — numeric values of Auth / Lock masks '
    . '(R=1, W=2, 1=4, 2=8, 3=16, 4=32, 5=64, A=128).';

$L['cotcp_extentions_details_members_hint'] = ''
    . 'Access rights for registered members. '
    . 'Auth — allowed rights (mask). '
    . 'Lock — locked rights (lock). '
    . 'Mask characters: R — read, W — write, 1–5 — user levels 1–5, '
    . 'A — administration, 0 — no rights. '
    . 'A: / L: — numeric values of Auth / Lock masks '
    . '(R=1, W=2, 1=4, 2=8, 3=16, 4=32, 5=64, A=128).';

$L['cotcp_extentions_details_guests_modal_title']  = 'Access rights: Guests';
$L['cotcp_extentions_details_members_modal_title'] = 'Access rights: Members';
$L['cotcp_extentions_details_rights_modal_close']  = 'Close';

$L['cotcp_extentions_details_dependencies_hint']        = ''
    . 'Modules and plugins the extension depends on';
$L['cotcp_extentions_details_dep_row_hint']             = ''
    . 'Dependency: type, code and name of the required extension';

$L['cotcp_extentions_details_install_hint']             = ''
    . 'Install the extension and register its components';
$L['cotcp_extentions_details_update_hint']              = ''
    . 'Update the extension configuration and data';
$L['cotcp_extentions_details_uninstall_hint']           = ''
    . 'Remove the extension without touching files on disk';
$L['cotcp_extentions_details_pauseall_hint']            = ''
    . 'Pause the execution of all extension components';
$L['cotcp_extentions_details_unpauseall_hint']          = ''
    . 'Resume the execution of all extension components';

$L['cotcp_extentions_details_parts_hint']               = ''
    . 'Extension components: files and registered hooks';
$L['cotcp_extentions_details_parts_col_part_hint']      = 'Extension part name';
$L['cotcp_extentions_details_parts_col_file_hint']      = 'File implementing the part';
$L['cotcp_extentions_details_parts_col_hooks_hint']     = ''
    . 'Hooks declared in the file and registered in the DB';
$L['cotcp_extentions_details_parts_col_order_hint']     = ''
    . 'Execution order (installed / declared)';
$L['cotcp_extentions_details_parts_col_status_hint']    = ''
    . 'Part status: running / paused / not installed';
$L['cotcp_extentions_details_parts_col_action_hint']    = ''
    . 'Actions: pause / resume';

$L['cotcp_extentions_details_tags_hint']                = ''
    . 'Templates and tags declared in the extension';
$L['cotcp_extentions_details_tags_col_part_hint']       = 'Extension part name';
$L['cotcp_extentions_details_tags_col_files_tags_hint'] = ''
    . 'Template files and the tags they use';


/* ============================================================
 * STRUCTURE MANAGEMENT
 * ============================================================ */
$L['cotcp_sect_core_structure_panel_item_subtitle'] = ''
    . 'Structure - these are rubrics, groups of publications, '
	. 'categories in modules and plugins - a thematic organizer of content in extensions.';
	
$L['cotcp_sect_core_structure_page_title'] = 'Structure and categories in modules and plugins';

$L['cotcp_structure_title']               = ''
    . 'lists of categories in modules and plugins';
$L['cotcp_structure_management']          = ''
    . 'Extension structure management';
$L['cotcp_structure_list_subtitle']       = ''
    . 'Structure is a kind of organizer; it can belong to a module or a plugin - '
    . 'important to remember that each extension has its own category structure. '
    . 'A category structure is a hierarchical list of sections where materials '
    . 'are published when placed, according to the thematic sections you have created. '
    . 'These categories are divided by inheritance into parent, child, grandchild, etc.';
$L['cotcp_structure_add_new']             = 'Create category';
$L['cotcp_structure_edit_additional_options'] = ''
    . 'Additional parameters are optional. '
    . 'Fill in if you know exactly what you are doing.';


/* ============================================================
 * ADMIN MISC HELPERS
 * (core part; module, plugin and UI parts — in sections 2, 3, 6)
 * ============================================================ */

$L['cotcp_Cache']                       = 'Cache';
$L['cotcp_Cache_title_adm']             = ''
    . 'Clear the web server of outdated saved web page data '
    . 'for re-loading and updating';
$L['cotcp_Security']                    = 'Security';
$L['cotcp_mainurl']                     = 'Main site URL';


/* ============================================================
 * MEGA MENU — menu items (title + hint)
 * (core part; module, plugin and aside parts — in sections 2, 3, 6)
 * ============================================================ */

// Extensions
$L['cotcp_mega_extensions_link'] = 'Extensions';
$L['cotcp_mega_extensions_hint'] = 'Manage installed modules and plugins';

// Cache (disk)
$L['cotcp_mega_cache_link'] = 'Cache';
$L['cotcp_mega_cache_hint'] = 'Manage the disk cache';

// Logging
$L['cotcp_mega_log_link'] = 'Logging';
$L['cotcp_mega_log_hint'] = 'System activity log';

// Extrafields
$L['cotcp_mega_extrafields_link'] = 'Extrafields';
$L['cotcp_mega_extrafields_hint'] = 'Additional extension fields';

// Structure (categories/sections)
$L['cotcp_mega_structure_link'] = 'Structure';
$L['cotcp_mega_structure_hint'] = 'Manage categories and sections of extensions';

// Configuration
$L['cotcp_mega_config_link'] = 'Configuration';
$L['cotcp_mega_config_hint'] = 'Settings for core, modules and plugins';


/* ============================================================
 * FOOTER.TPL — Sidebar: EXTRAFIELDS panel (navigation across DB tables)
 * ============================================================ */

$L['cotcp_extrafields_current_table']     = 'Table';
$L['cotcp_extrafields_current_extension'] = 'Extension';
$L['cotcp_extrafields_current_type']      = 'Type';
$L['cotcp_extrafields_current_caption']   = 'Caption';

$L['cotcp_extrafields_panel_title']      = 'Extrafields (EXTRAFIELDS)';
$L['cotcp_extrafields_panel_title_hint'] = ''
    . 'The main section "Extrafields" - additional user customization fields '
    . 'to extend site functionality for your needs.';
	
	
$L['cotcp_sect_core_extrafields_panel_item_subtitle'] = ''
    . '"Extrafields" are additional user fields '
	. 'that you can add to forms and fill with the necessary data '
	. 'when creating and editing content.';

$L['cotcp_extrafields_db_structure_title']      = 'Categories/Structure';
$L['cotcp_extrafields_db_structure_title_hint'] = ''
    . 'System core, table ' . Cot::$db_x . 'structure — '
    . 'create and use additional fields for categories '
    . 'in extensions that may have their own category structure';

$L['cotcp_extrafields_db_pages_title']      = 'Pages and articles';
$L['cotcp_extrafields_db_pages_title_hint'] = ''
    . 'Module ' . Cot::$L['Pages'] . ', table ' . Cot::$db_x . 'pages — '
    . 'create and use additional fields for publications '
    . 'in articles, news, blogs, etc.';

$L['cotcp_extrafields_db_com_title']      = 'Comments on articles';
$L['cotcp_extrafields_db_com_title_hint'] = ''
    . 'Plugin &quot;Comments on articles&quot;, table ' . Cot::$db_x . 'com — '
    . 'create and use additional fields for comments '
    . 'on articles, news, blogs, etc.';

$L['cotcp_extrafields_db_users_title']      = 'User profiles';
$L['cotcp_extrafields_db_users_title_hint'] = ''
    . 'Module ' . Cot::$L['Users'] . ', table ' . Cot::$db_x . 'users — '
    . 'create and use additional fields to extend user profiles, '
    . '— First name, Last name, Middle name, phone, etc.';

$L['cotcp_extrafields_db_forum_topics_title']      = 'Forum topics/threads';
$L['cotcp_extrafields_db_forum_topics_title_hint'] = ''
    . 'Module ' . Cot::$L['Forums'] . ', table ' . Cot::$db_x . 'forum_topics — '
    . 'create and use additional fields for forum topics/threads';

$L['cotcp_extrafields_db_forum_posts_title']      = 'Posts, forum replies';
$L['cotcp_extrafields_db_forum_posts_title_hint'] = ''
    . 'Module ' . Cot::$L['Forums'] . ', table ' . Cot::$db_x . 'forum_posts — '
    . 'create and use additional fields for forum posts and replies';

$L['cotcp_extrafields_db_market_title']      = 'Products. Market PRO';
$L['cotcp_extrafields_db_market_title_hint'] = ''
    . 'Module &quot;Market PRO&quot;, the main module table is used — '
    . Cot::$db_x . 'market. Convenient if you have only a few fields. '
    . 'Create and use additional fields to extend product information.';

$L['cotcp_fields_title']      = 'Fields (table columns)';
$L['cotcp_fields_title_hint'] = ''
    . 'Create and edit extrafields '
    . 'for the database table of the required extension.';

$L['cotcp_extrafields_db_xtradbrowmarket_title']      = 'Market Custom i18n';
$L['cotcp_extrafields_db_xtradbrowmarket_title_hint'] = ''
    . 'Plugin "Extrafields Market Custom i18n", table ' . Cot::$db_x . 'xtradbrowmarket. '
    . 'This is a separate and powerful tool that adds extrafields for the &quot;Market PRO&quot; module '
    . 'into its own plugin tables with multilingual support.';
$L['cotcp_extrafields_db_xtradbrowmarket_config_edit_title']      = $L['cotcp_config_edit_plug_title'];
$L['cotcp_extrafields_db_xtradbrowmarket_config_edit_title_hint'] = ''
    . 'Manage configuration settings of the plugin "Extrafields Market Custom i18n", '
    . '- adds extrafields for the &quot;Market PRO&quot; module '
    . 'into its own plugin tables with multilingual support.';
$L['cotcp_extrafields_db_xtradbrowmarket_admin_edit_title']      = 'Data in product fields';
$L['cotcp_extrafields_db_xtradbrowmarket_admin_edit_title_hint'] = ''
    . 'Bulk editing of data in the fields of table '
    . Cot::$db_x . 'xtradbrowmarket of the plugin "Extrafields Market Custom i18n"';

$L['cotcp_extrafields_db_xtradbrowpage_title']      = 'Pages Custom i18n';
$L['cotcp_extrafields_db_xtradbrowpage_title_hint'] = ''
    . 'Plugin "Extrafields Pages Custom", table ' . Cot::$db_x . 'xtradbrowpage. '
    . 'This is a separate and powerful tool that adds extrafields for the &quot;Pages&quot; module '
    . 'into its own plugin tables with multilingual support.';
$L['cotcp_extrafields_db_xtradbrowpage_config_edit_title']      = $L['cotcp_config_edit_plug_title'];
$L['cotcp_extrafields_db_xtradbrowpage_config_edit_title_hint'] = ''
    . 'Manage configuration settings of the plugin "Extrafields Pages Custom i18n", '
    . '- adds extrafields for the &quot;Pages&quot; module '
    . 'into its own plugin tables with multilingual support.';
$L['cotcp_extrafields_db_xtradbrowpage_admin_edit_title']      = 'Data in page fields';
$L['cotcp_extrafields_db_xtradbrowpage_admin_edit_title_hint'] = ''
    . 'Bulk editing of data in the fields of table '
    . Cot::$db_x . 'xtradbrowpage of the plugin "Extrafields Pages Custom i18n"';

$L['cotcp_extrafields_db_xtradbrowusers_title']      = 'Users Custom i18n';
$L['cotcp_extrafields_db_xtradbrowusers_title_hint'] = ''
    . 'Plugin "Extrafields Users Custom", table ' . Cot::$db_x . 'xtradbrowusers. '
    . 'This is a separate and powerful tool that adds extrafields for the &quot;Users&quot; module '
    . 'into its own plugin tables with multilingual support.';
$L['cotcp_extrafields_db_xtradbrowusers_config_edit_title']      = $L['cotcp_config_edit_plug_title'];
$L['cotcp_extrafields_db_xtradbrowusers_config_edit_title_hint'] = ''
    . 'Manage configuration settings of the plugin "Extrafields Users Custom i18n", '
    . '- adds extrafields for the &quot;Users&quot; module '
    . 'into its own plugin tables with multilingual support.';
$L['cotcp_extrafields_db_xtradbrowusers_admin_edit_title']      = 'Data in fields';
$L['cotcp_extrafields_db_xtradbrowusers_admin_edit_title_hint'] = ''
    . 'Bulk editing of data in the fields of table '
    . Cot::$db_x . 'xtradbrowusers of the plugin "Extrafields Users Custom i18n"';


/* ============================================================
 * USERS SECTION
 * ============================================================ */

$L['cotcp_rights_page_title']    = 'Rights of the selected group by objects';
$L['cotcp_rights_page_desc']     = ''
    . 'Here you configure the rights of <strong>ONE GROUP</strong> of users across <strong>MULTIPLE</strong> objects in the site sections. <br>'
    . '<span class="text-warning fw-bold">Visible: one GROUP, many objects (rows = objects).</span> <br>'
    . 'As a rule, everything is already configured out of the box and no additional actions on the part of the administrator are required. <br>'
    . 'Sometimes, as part of customization, such rights need to be granted or disabled, but first of all make a backup of the database.';
	
$L['cotcp_rightsbyitem_page_title']    = 'Rights for the selected object for each user group';
$L['cotcp_rightsbyitem_page_desc']     = ''
    . 'Here you configure rights for <strong>ONE OBJECT</strong> of the site across the <strong>LIST OF ALL</strong> site user groups. <br>'
    . '<span class="text-success fw-bold">Visible: one OBJECT, many groups (rows = groups).</span> <br>'
    . 'As a rule, everything is already configured out of the box and no additional actions on the part of the administrator are required. <br>'
    . 'Sometimes, as part of customization, such rights need to be granted or disabled, but first of all make a backup of the database.';


$L['cotcp_rights_advanced_mode']    = 'Advanced mode';
$L['cotcp_rights_advanced_mode']     = 'Advanced mode';
$L['cotcp_rights_advanced_mode_hint'] = 'Advanced level of configuring group rights by objects';

$L['cotcp_rights_group_level']      = 'Group level';
$L['cotcp_rights_group_users']      = 'Members';
$L['cotcp_rights_group_auth_count'] = 'Rights/Rows';
$L['cotcp_rights_group_last_user']  = 'Rights rules';

$L['cotcp_rights_copy_title'] = 'Copy rights from another group';
$L['cotcp_rights_copy_desc']  = 'Completely replaces all current rights of this group with the rights of the selected donor group. The action is irreversible: before copying, all auth rows of the current group are deleted. Available only for user groups (ID > 5) — for built-in groups 1–5 (Guests, Inactive, Banned, Members, Superadmins) copying is disabled.';

$L['cotcp_rights_locked_on']  = 'Has rights. The right is fixed and enabled. Changing via the web interface is impossible — the lock (auth_rights_lock) is set when the extension is installed, and can only be removed by editing the DB.';
$L['cotcp_rights_locked_off'] = 'No rights for this action! Fixed and disabled at extension installation. Changing via the web interface is impossible!';

$L['cotcp_rights_toggle_on']  = 'Disabled. Click enables the rights. Changes take effect after clicking the "Update" button.';
$L['cotcp_rights_toggle_off'] = 'Right is currently enabled. Click disables it; the change applies after the "Update" button.';

$L['cotcp_users_rights_group']  = 'Group rights';

	
// Labels of the info card of the object
$L['cotcp_rightsbyitem_lbl_type']         = 'Object type';
$L['cotcp_rightsbyitem_lbl_code']         = 'Code (auth_code)';
$L['cotcp_rightsbyitem_lbl_option']       = 'Category (auth_option)';
$L['cotcp_rightsbyitem_lbl_tpath']        = 'Category path';
$L['cotcp_rightsbyitem_lbl_desc']         = 'Description';
$L['cotcp_rightsbyitem_lbl_groups']       = 'Groups with record';
$L['cotcp_rightsbyitem_lbl_groups_rwa']   = 'Groups with R / W / A rights';
$L['cotcp_rightsbyitem_lbl_locked']       = 'Groups with lock (frozen, cannot be changed) on the right to modify <code>"A"</code> — object administration';
$L['cotcp_rightsbyitem_last_user']        = 'Rights rules (installed by)';

/* ============================================================
 * EXTRAFIELDS (admin page)
 * (service form keys; help texts — in section 5, UI link — in section 6)
 * ============================================================ */

$L['cotcp_extrafield_title']       = ''
    . 'additional fields in extensions, usually for input, '
    . 'storage in the DB, and data usage';
$L['cotcp_edit_extrafield_title']  = 'Editing extrafield';
$L['cotcp_extrafield_forms']       = 'Extrafields in forms';

$L['cotcp_title_field_variants'] = 'Values and variants';

$L['cotcp_extrafields_table_tablename_title'] = 'Table name in database';
$L['cotcp_extrafields_table_itemname_title']  = 'Name of the extension or core part';
$L['cotcp_extrafields_table_itemtype_title']  = 'Type of the extension or system core';

$L['cotcp_extrafields_not_registered_title'] = ''
    . 'Extrafields for this extension are not registered';
$L['cotcp_extrafields_not_registered_text']  = ''
    . 'The mechanism for working with extrafields is not yet implemented for the current extension. '
    . 'The form for adding and editing fields is hidden.';

$L['cotcp_sect_core_structure_extrafields_title'] = 'Category extrafields';
$L['cotcp_sect_core_structure_extrafields_title_hint'] = ''
    . 'Additional fields to display in a category with lists of your content';

/* ============================================================
 * ADMIN LOGGING
 * ============================================================ */

$L['adm_log']         = 'Logging. System log';
$L['adm_log_desc']    = ''
    . 'Information about user activity on the site and beyond. '
    . 'More details can be found in the '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/cot-log">'
    . '<strong>Documentation at the link</strong></a>';
$L['adm_log_db_rows'] = ''
    . 'SQL rows in the table <code>' . Cot::$db_x . 'logger</code>';


/* ============================================================================
 * ============================================================================
 * SECTION 2. MODULES
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * CONFIG / ADMINISTRATION
 * (module part; core part — in section 1, plugins — in section 3)
 * ============================================================ */

$L['cotcp_config_edit_module_title']         = 'Module settings';
$L['cotcp_config_edit_module_title_hint']    = ''
    . 'View and edit module configuration settings';


/* ============================================================
 * CONFIG / ADMINISTRATION — administration / developers
 * (module part; core part — in section 1, plugins — in section 3)
 * ============================================================ */

$L['cotcp_administration_module_title']       = 'Module administration';
$L['cotcp_administration_module_title_hint']  = ''
    . 'Manage data created as a result of using the module';


/* ============================================================
 * ADMIN MISC HELPERS
 * (module part; core part — in section 1, plugins — in section 3,
 *  UI — in section 6)
 * ============================================================ */

$L['cotcp_pfs_module_title_adm']        = ''
    . 'The "PFS" module - Personal File Storage '
    . 'for attaching to articles or forum messages';


/* ============================================================
 * MEGA MENU — menu items (title + hint)
 * (module part; core part — in section 1, plugins — in section 3,
 *  aside — in section 6)
 * ============================================================ */

// Market PRO
$L['cotcp_mega_market_link'] = 'Market PRO';
$L['cotcp_mega_market_hint'] = 'Manage Market PRO products';

// Pages
$L['cotcp_mega_pages_link'] = 'Pages, articles and news';
$L['cotcp_mega_pages_hint'] = 'Manage pages and publications';

// Forums
$L['cotcp_mega_forums_link'] = 'Forums';
$L['cotcp_mega_forums_hint'] = 'Manage forum messages';

// Private messages
$L['cotcp_mega_pm_link'] = 'Private messages';
$L['cotcp_mega_pm_hint'] = 'User private messages';


/* ============================================================
 * FOOTER.TPL — Sidebar: Pages panel
 * ============================================================ */

$L['cotcp_pageSearch']        = 'Search articles';
$L['cotcp_pageStructureCats'] = 'Categories and rubrics';
$L['cotcp_pageConfigModule']  = 'Pages module configuration';
$L['cotcp_pageExtrafields']   = 'Pages module extrafields';
$L['cotcp_pageAdminModule']   = 'Module admin';
$L['cotcp_pageModerate']      = 'Page moderation';


/* ============================================================
 * FOOTER.TPL — Sidebar: Forums panel
 * ============================================================ */

$L['cotcp_forumSearch']           = 'Search forums';
$L['cotcp_forumStructureCats']    = 'Section structure';
$L['cotcp_forumConfigModule']     = 'Forums module configuration';
$L['cotcp_forumTopicExtrafields'] = 'Topic extrafields';
$L['cotcp_forumPostExtrafields']  = 'Post extrafields';
$L['cotcp_forumAdminModule']      = 'Module admin';
$L['cotcp_forumLastTopics']       = 'Latest topics';


/* ============================================================
 * FOOTER.TPL — Sidebar: Users panel
 * ============================================================ */

$L['cotcp_userConfigModule'] = 'Users module configuration';
$L['cotcp_userExtrafields']  = 'Users module extrafields';
$L['cotcp_userGrpRights']    = 'Groups and rights configuration';
$L['cotcp_userAdminModule']  = 'Module admin';


/* ============================================================
 * FOOTER.TPL — Sidebar: MARKET panel
 * ============================================================ */



/* ============================================================
 * FOOTER.TPL — Sidebar: Plugins panel
 * (the PFS module key is stored in this block in the original)
 * ============================================================ */

$L['cotcp_PFS_myFiles_Title'] = 'My files manager';


/* ============================================================
 * PAGES ADMIN PANEL: LOCALIZATION OF TEMPLATE page.admin.tpl
 * ============================================================ */
$L['cotcp_admin_page_admin_title'] = 'Pages and articles - administration';
$L['cotcp_admin_page_admin_title_hint'] = 'Manage Pages module publications: quick view, delete, approve and other moderation functions. Search allows you to quickly find by keyword. Filter by categories and publication status, sort by different directions, including module extrafields.';

$L['cotcp_admin_page_configuration'] = 'Configuration';
$L['cotcp_admin_page_configuration_title_hint'] = 'Pages module settings';

$L['cotcp_admin_page_categories'] = 'Categories and rubrics';
$L['cotcp_admin_page_categories_title_hint'] = 'Editing the article category structure';

$L['cotcp_admin_page_extrafields'] = 'Additional fields';
$L['cotcp_admin_page_extrafields_title_hint'] = 'Extrafields - adding forms for your data';

$L['cotcp_admin_page_goto_add_new_title'] = 'Add page';
$L['cotcp_admin_page_goto_add_new_title_hint'] = 'Page with an article creation form';

$L['cotcp_admin_page_goto_edit_title'] = 'Edit page';
$L['cotcp_admin_page_goto_edit_title_hint'] = 'Make changes to the current page';

$L['cotcp_admin_page_select_all'] = 'Select all';
$L['cotcp_admin_page_deselect_all'] = 'Deselect all';


/* ============================================================
 * USER PROFILE
 * ============================================================ */

$L['cotcp_public_profile_page']     = 'Public profile on the site';
$L['cotcp_public_profile_set_data'] = 'Profile settings and data';


/* ============================================================================
 * ============================================================================
 * SECTION 3. PLUGINS
 * ============================================================================
 * ============================================================================ */

$L['cotcp_sect_pl_plugin_not_installed'] = 'Plugin is not installed.';

$L['cotcp_sect_pl_plugin_boxed_not_installed_hint']      = ''
    . 'This is a standard CMF Cotonti extension and comes, as they say, out of the box. '
	. 'The plugin should be in your extensions directory, '
	. 'and if needed - install it.';
	
$L['cotcp_sect_pl_plugin_not_installed_hint']      = ''
    . 'The extension may simply be paused or not installed. '
	. 'If the plugin is not in your directory, then follow the link here '
	. 'to download its current source code from the GitHub repository';

$L['cotcp_sect_pl_commerce_plugin_not_installed_hint']      = ''
    . 'This is a commercial development. '
	. 'If the plugin is not in your directory, then follow the link here '
	. 'to download it after payment or order directly from the developer.';

/* ============================================================
 * CONFIG / ADMINISTRATION
 * (plugin part; core part — in section 1, modules — in section 2)
 * ============================================================ */

$L['cotcp_config_edit_plug_title']           = 'Plugin settings';
$L['cotcp_config_edit_plug_title_hint']      = ''
    . 'View and edit plugin configuration settings';


/* ============================================================
 * CONFIG / ADMINISTRATION — administration / developers
 * (plugin part; core part — in section 1, modules — in section 2)
 * ============================================================ */

$L['cotcp_administration_plug_title']         = 'Plugin administration';
$L['cotcp_administration_plug_title_hint']    = ''
    . 'Manage data created as a result of using this extension';


/* ============================================================
 * ADMIN MISC HELPERS
 * (plugin part; core part — in section 1, modules — in section 2,
 *  UI — in section 6)
 * ============================================================ */

$L['cotcp_contact_title_adm']           = 'Manage received messages';
$L['cotcp_comments_title_adm']          = 'Manage site comments';


/* ============================================================
 * MEGA MENU — menu items (title + hint)
 * (plugin part; core part — in section 1, modules — in section 2,
 *  aside — in section 6)
 * ============================================================ */

// Comments
$L['cotcp_mega_comments_link'] = 'Comments';
$L['cotcp_mega_comments_hint'] = 'Moderate user comments';

// Contact form
$L['cotcp_mega_contact_link'] = 'Messages from the contact form';
$L['cotcp_mega_contact_hint'] = 'Messages received via the contact form';
$L['cotcp_nav_pl_contact']    = 'Messages from the contact form';
$L['cotcp_Contacts_form_feedback']  = 'Messages from the contact form';

$L['cotcp_marketmassedit_title']  = 'Bulk editing';
$L['cotcp_marketmassedit_title_hint']  = 'Bulk product edits: titles, aliases, meta tags, prices, categories, statuses and extrafields.';

$L['cotcp_sect_pl_pagemassedit_title']  = 'Bulk editing';
$L['cotcp_sect_pl_pagemassedit_title_hint']  = 'Bulk article edits: titles, aliases, meta tags, prices, categories, statuses and extrafields.';

$L['cotcp_sect_pl_aliaspagepro_title']  = 'Alias Page PRO';
$L['cotcp_sect_pl_aliaspagepro_title_hint']  = 'Manage page aliases. Automatic creation and bulk edits';

$L['cotcp_sect_pl_pageimportcvsexcel_title']  = 'Import from CSV/Excel';
$L['cotcp_sect_pl_pageimportcvsexcel_title_hint']  = 'Tool for importing articles from tabular CSV/Excel documents';

$L['cotcp_sect_pl_attacher_title']  = 'Images and files';
$L['cotcp_sect_pl_pagextools_title']  = 'Page XTools';
$L['cotcp_sect_pl_cotcp_title']  = 'Plug CotCP for this theme';

$L['cotcp_sect_pl_marketreviews_title']  = 'Product reviews';
$L['cotcp_sect_pl_marketreviewst_title_hint']  = ''
	. 'Allows not only to leave reviews for goods and services, '
	. 'but also to generate a star rating, reply to a review, creating chains.';
	
$L['cotcp_sect_pl_dragstructure_title']  = 'Drag & Drop';
$L['cotcp_sect_pl_dragstructure_title_hint']  = ''
	. 'Visual category hierarchy editor';
	
$L['cotcp_sect_pl_extensionfilter_title']  = 'Extension filter';
$L['cotcp_sect_pl_extensionfilter_title_hint']  = ''
	. 'Quick search of modules and plugins by various parameters ';

$L['cotcp_sect_pl_extensionfilter_modules_title']  = 'Modules';
$L['cotcp_sect_pl_extensionfilter_plugins_title']  = 'Plugins';



/* ============================================================================
 * ============================================================================
 * SECTION 4. NOTICES AND WARNINGS
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * WARNING STRINGS CUSTOM
 * ============================================================ */

$L['cotcp_submit_update_btn_warning_hint'] = 'I know exactly what I am doing! I already have a backup of the database in case something goes wrong.!';


/* ============================================================
 * FOOTER.TPL — Notices
 * ============================================================ */

$L['cotcp_noticesLinkTitle'] = 'System notifications';

$L['cotcp_modalbox_jqmWindow_message_01'] = ''
    . 'Before performing an action you are not sure about - '
    . 'it is better to make a DB backup.';

$L['cotcp_modalbox_jqmWindow_message_02'] = ''
    . 'If you feel uncertain - '
    . '<a target="_blank" href="https://abuyfile.com/ru/forums/cotonti/original">'
    . '<strong>just ask a question on the forum or use search</strong></a>';


/* ============================================================================
 * ============================================================================
 * SECTION 5. HELP TEXTS
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * EXTENSIONS DETAILS — HTML modals with rights descriptions
 * ============================================================ */

$L['cotcp_extentions_details_guests_hint_html'] = ''
    . '<p class="mb-2">Access rights for <b>guests</b> and <b>inactive users</b> '
    . '(groups <code>COT_GROUP_GUESTS</code> = 1 and <code>COT_GROUP_INACTIVE</code> = 2) '
    . 'for this extension.</p>'

    . '<p class="mb-2"><b>Auth</b> — allowed rights, bitmask <code>auth_rights</code>. '
    . 'Shows what the group can do now.</p>'

    . '<p class="mb-2"><b>Lock</b> — frozen rights, mask <code>auth_rights_lock</code>. '
    . 'The bit set here cannot be changed via group rights management; '
    . 'only the superadmin can change it.</p>'

    . '<p class="mb-2"><b>Mask characters:</b></p>'
    . '<ul class="mb-2">'
    . '<li><code>R</code> — read (bit 1)</li>'
    . '<li><code>W</code> — write (bit 2)</li>'
    . '<li><code>1</code> — level 1 (bit 4)</li>'
    . '<li><code>2</code> — level 2 (bit 8)</li>'
    . '<li><code>3</code> — level 3 (bit 16)</li>'
    . '<li><code>4</code> — level 4 (bit 32)</li>'
    . '<li><code>5</code> — level 5 (bit 64)</li>'
    . '<li><code>A</code> — administration (bit 128)</li>'
    . '<li><code>0</code> — no rights (bit 0)</li>'
    . '</ul>'

    . '<p class="mb-2"><b>A:</b> — <code>Auth</code> in symbolic form, '
    . '<b>L:</b> — <code>Lock</code> in symbolic form. '
    . 'Both strings are generated by the function <code>cot_auth_getmask()</code> from <code>system/auth.php</code>.</p>'

    . '<p class="mb-2"><b>Example.</b> <code>Auth: 1 / Lock: 252</code> = '
    . '<code>A: R / L: 12345A</code> means: guests are allowed only to read (1 = R), '
    . 'and the rights <code>1,2,3,4,5,A</code> (4+8+16+32+64+128 = 252) are frozen. '
    . 'Only <code>R</code> and <code>W</code> can be freely changed.</p>'

    . '<p class="mb-0"><b>Feature.</b> When installing an extension, Cotonti '
    . 'forcibly removes the <code>A</code> bit from guests and inactive users: '
    . 'if in the setup file <code>Auth_guests</code> contains <code>A</code> or '
    . '<code>Lock_guests</code> does not contain <code>A</code>, '
    . 'then <code>A</code> is cut from <code>Auth</code>, and the <code>A</code> bit is set in <code>Lock</code> '
    . '(see <code>cot_extension_install()</code> in <code>system/extensions.php</code>).</p>';

$L['cotcp_extentions_details_members_hint_html'] = ''
    . '<p class="mb-2">Access rights for <b>registered members</b> '
    . '(<code>COT_GROUP_MEMBERS</code> = 4) and arbitrary groups for this extension.</p>'

    . '<p class="mb-2"><b>Auth</b> — allowed rights, bitmask <code>auth_rights</code>.</p>'

    . '<p class="mb-2"><b>Lock</b> — frozen rights, mask <code>auth_rights_lock</code>. '
    . 'The set bit cannot be changed via group rights management; '
    . 'only the superadmin can change it.</p>'

    . '<p class="mb-2"><b>Mask characters:</b></p>'
    . '<ul class="mb-2">'
    . '<li><code>R</code> — read (bit 1)</li>'
    . '<li><code>W</code> — write (bit 2)</li>'
    . '<li><code>1</code> — level 1 (bit 4)</li>'
    . '<li><code>2</code> — level 2 (bit 8)</li>'
    . '<li><code>3</code> — level 3 (bit 16)</li>'
    . '<li><code>4</code> — level 4 (bit 32)</li>'
    . '<li><code>5</code> — level 5 (bit 64)</li>'
    . '<li><code>A</code> — administration (bit 128)</li>'
    . '<li><code>0</code> — no rights (bit 0)</li>'
    . '</ul>'

    . '<p class="mb-2"><b>A:</b> — <code>Auth</code> in symbolic form, '
    . '<b>L:</b> — <code>Lock</code> in symbolic form (<code>cot_auth_getmask()</code>).</p>'

    . '<p class="mb-2"><b>Example.</b> <code>Auth: 3 / Lock: 0</code> = '
    . '<code>A: RW / L:</code> means: members are allowed read and write (1+2 = 3), '
    . 'nothing is frozen.</p>'

    . '<p class="mb-0"><b>Exceptions.</b> '
    . 'Group <code>COT_GROUP_BANNED</code> (3) always receives '
    . '<code>Auth = 0</code>, <code>Lock = 255</code> during installation; '
    . 'group <code>COT_GROUP_SUPERADMINS</code> (5) — <code>Auth = 255</code>, <code>Lock = 255</code>; '
    . 'groups with the <code>skiprights</code> flag are skipped '
    . '(see <code>cot_extension_install()</code> in <code>system/extensions.php</code>). '
    . 'When the extension is updated, only <code>Lock</code> values are updated, '
    . '<code>Auth</code> is not touched.</p>';


/* ============================================================
 * EXTRAFIELDS (admin page) — help hints for fields
 * ============================================================ */

$L['cotcp_help_field_name']        = ''
    . 'Enter the field name in Latin lowercase letters, '
    . 'for example - <code>name_company</code>';
$L['cotcp_help_field_type']        = '';

$L['cotcp_help_field_html']        = ''
    . 'Filled in automatically by default. <br>'
    . 'If you are unsure, then write nothing when creating a new field. <br> '
    . 'The system will automatically insert the HTML code corresponding to the extrafield type, '
    . 'which you can then edit to your needs.';

$L['cotcp_help_field_variants']    = ''
    . 'Values for "Field type" select, radio, checklistbox (comma-separated). <br>'
    . 'A clear example - <code>spring,summer,autumn,winter</code>.<br> '
    . 'If "Field type" is file - write the allowed file extensions you need '
    . '<code>jpg,png,pdf,zip</code><br>'
    . 'For the remaining <a data-toggle="modal" href="#help_Type" uk-toggle>'
    . '<span class="text-warning fw-bold">"Field type"</span></a> '
    . 'in this form for variants and values - nothing is written at all - '
    . '<span class="text-danger fw-bold">the form must be empty</span>.';

$L['cotcp_help_field_params']      = '';

$L['cotcp_help_field_description'] = ''
    . 'Enter a description, it will also be the field title, '
    . 'for example - <code>Company name</code>';

$L['cotcp_help_field_default']     = ''
    . 'If in the form above <a data-toggle="modal" role="button" href="#help_variants" uk-toggle>'
    . '<span class="text-warning fw-bold"> "Values and variants"</span></a>, '
    . 'we for example filled in 4 values to choose from - <b>spring,summer,autumn,winter</b> '
    . 'then here write any one variant that will be substituted automatically, '
    . 'let it be - <code>spring</code>';

$L['cotcp_help_field_required']    = '';
$L['cotcp_help_field_parse']       = '';
$L['cotcp_help_field_noalter']     = '';
$L['cotcp_help_field_enabled']     = '';

$L['cotcp_help_field_type_input']    = ''
    . 'Text (text field) A text field is the simplest and most popular type of field. '
    . 'It displays a text input field.';
$L['cotcp_help_field_type_textarea'] = ''
    . 'Textarea (text area). The <code>textarea</code> field is a form element '
    . 'for creating an area where you can enter <b>multiple lines of text</b>.';
$L['cotcp_help_field_type_datetime'] = ''
    . '{min_year},{max_year},{date_format}. '
    . 'If {date_format} is not specified, stamp is displayed. '
    . 'If selected, then the values are filled comma-separated in the form '
    . '<a data-toggle="modal" href="#help_params" role="button" uk-toggle>'
    . '<span class="text-warning fw-bold">"Field parameters"</span></a>.';


/* ============================================================
 * EXTRAFIELDS — mechanism description (from the EXTRAFIELDS block (admin page))
 * ============================================================ */

$L['cotcp_extrafields_description'] = ''
    . 'Extrafields in Cotonti are additional user fields in tables '
    . 'where data of the required type can be stored. '
    . 'For example, for products you can add columns "Purchase price", "SKU", '
    . '"Manufacturer", "Delivery date", "Country of origin", "Link to instructions", etc.';


/* ============================================================
 * 🔻 CONTEXT HELP FOR THE ADMIN PANEL (by m and s)
 * ------------------------------------------------------------
 * BEGIN
 * ------------------------------------------------------------
 * see themes/admin/cotcp/cotcp.php  
 * OUTPUT CAPTURE OF HELP 
 * ============================================================ */

// Block title string. Used as h5 inside alert.
$L['cotcp_help_initial_information'] = 'Reference initial information';

// Default help — displayed if no key matched.
$L['cotcp_admhelp_default']    = '' 
    . 'Help for this section has not been created yet. '
    . 'But if you have questions, you can always use: <br >'
    . '1. <a target="_blank" href="https://abuyfile.com/ru/forums/cotonti">'
    . '<strong>Private developer forum about Cotonti</strong></a><br >'
    . '2. <a target="_blank" href="https://abuyfile.com/ru/users/webitproff">'
    . '<strong>Write privately to the developer of the "CotCP" admin theme</strong></a><br >'
    . '3. Contact the <a target="_blank" href="https://www.cotonti.com/forums">'
    . '<strong>Official forum</strong></a>';

// Help for the cache module (m=cache). Used if there is no s.
$L['cotcp_admhelp_cache']      = 'Help for the cache module.';

// Help for the disk cache: m=cache, s=disk. Takes priority over the key above.
$L['cotcp_admhelp_cache_disk'] = ''
    . 'Cache is a saved copy of what the site has already counted or generated once. <br >'
    . 'You can clear the web server of outdated saved web page data '
    . 'for re-loading and updating. <br >'
    . 'What is it and why? How does file caching work in Cotonti? <br > '
    . 'Disk cache management in the admin panel - more details can be found in the '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/cot-cache-disk">'
    . '<strong>Documentation at the link</strong></a>';

// Help for the extrafields section (m=extrafields).
$L['cotcp_admhelp_extrafields'] = ''
    . 'Extrafields are additional fields for modules and plugins or parts of the system core. '
    . 'You can create these fields and store data of various types there. '
    . '<hr>More details can be found in the '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/extrafields-manual">'
    . '<strong>Documentation at the link</strong></a>';

// Memo: category structure (modal in admin.structure.tpl)
$L['cotcp_admhelp_structure_title'] = 'Memo: Cotonti category structure';
$L['cotcp_admhelp_structure'] = ''
    . '<strong>1. First select the extension.</strong> '
    . 'Pages and Forums are different areas (<code>page</code>, <code>forums</code>); '
    . 'categories do not mix.<br>'
    . '<strong>2. Required:</strong> path, code, title. '
    . 'Description, icon, template, lock — as needed.<br>'
    . '<strong>3. The path defines the hierarchy:</strong> root <code>100</code> (no dot), '
    . 'child <code>100.100</code>, grandchild <code>100.400.100</code>. '
    . 'Rule: child path = parent path + dot + new segment. '
    . 'The path is unique. Do not confuse it with the parent code, do not use a hyphen instead of a dot.<br>'
    . '<strong>4. Code — unique name</strong> inside the extension: '
    . 'Latin letters, digits, hyphen; no spaces, dots, slashes; not <code>all</code>. '
    . 'Examples: <code>electronics</code>, <code>smartphones</code>, <code>cases</code>. '
    . 'The code participates in URLs and material binding.<br>'
    . '<strong>5. Title — for the visitor,</strong> safe to change. '
    . 'Do not touch the template unless necessary. '
    . 'Lock in Pages prevents saving materials.<br>'
    . '<strong>6. Order:</strong> Extensions → required one → Structure; '
    . 'check the extension title; fill in path, code, title; '
    . 'save; check the list and breadcrumbs.<br>'
    . '<strong>7. Subcategory:</strong> first look at the parent path. '
    . 'Example: parent <code>100</code> → child <code>100.100</code>, '
    . 'not <code>100</code> and not <code>001</code>.<br>'
    . '<strong>8. Changing the code</strong> changes the URL and binding — old links may break. '
    . '<strong>Changing the path</strong> moves the category; children do not move automatically — '
    . 'after changing the parent path they "lose" the parent. Change the whole branch manually.<br>'
    . '<strong>9. Deletion</strong> — only if the counter = 0 and there are no children. '
    . 'Run Resync before deletion. Old links may return 404. '
    . 'Important — make a backup.<br>'
    . '<strong>10. Counter</strong> — the number of materials, not subcategories. '
    . 'After import/transfer, run resynchronization.<br>'
    . '<strong>11. Rights and lock are different:</strong> '
    . 'rights decide "who", lock — "can they save at all".<br>'
    . '<strong>12. For forums</strong> do not copy the pages catalog 1:1; '
    . 'service sections (rules, announcements, help) — separately.<br>'
    . '<strong>Main thing:</strong> unique path, unique code, '
    . 'child path starts with the parent path and a dot. '
    . 'Before risky changes — make a backup.'
    . '<hr><div class="text-bg-warning p-3">'
    . 'More details can be found in the '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/structure-manual">'
    . '<strong>Documentation at the link</strong></a></div>';

$L['cotcp_admhelp_close'] = 'Close';

$L['adm_help_structure'] = ''
    . 'Pages of the &laquo;system&raquo; category are not displayed in page lists '
    . 'and are separate, standalone pages.'
    . '<hr>More details can be found in the '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/structure-manual">'
    . '<strong>Documentation at the link</strong></a>';
	


/* ============================================================
 * CONTEXT HELP — CORE (m=config, o=core)
 * ============================================================ */

$L['cotcp_admhelp_config_core_locale'] = ''
    . '<strong>Localization</strong> — default language and time zone. '
    . 'Values apply to guests and new users; '
    . 'registered users use their personal choice from the profile, '
    . 'unless forced mode for the language is enabled.<br><br>'

    . '<strong>1. Force the default language for all users '
    . '(forcedefaultlang).</strong> '
    . '<code>Yes</code> — the interface language for all users is forcibly '
    . 'taken from the global setting <code>$cfg[\'defaultlang\']</code>, '
    . 'the personal choice in the profile is ignored. '
    . '<code>No</code> — each authorized user sees the interface in their own language '
    . 'from the profile; for guests and during registration <code>$cfg[\'defaultlang\']</code> is used. '
    . 'Works on the same principle as <code>forcedefaulttheme</code> for the theme — '
    . 'see <code>system/common.php</code>: '
    . '<code>$usr[\'theme\'] = $cfg[\'forcedefaulttheme\'] ? $cfg[\'defaulttheme\'] : $row[\'user_theme\'];</code> '
    . '<code>$usr[\'lang\'] = $cfg[\'forcedefaultlang\'] ? $cfg[\'defaultlang\'] : $row[\'user_lang\'];</code><br>'
    . '<span class="text-danger">Changing the language does not translate already saved materials, '
    . 'comments and messages</span> — they remain in the language in which they were recorded. '
    . 'Only the interface is translated.<br>'

    . '<strong>2. Default time zone (defaulttimezone).</strong> '
    . 'Used for guests and as the default value during registration. '
    . 'Registered users always use their personal time zone from the profile '
    . '(there is no forced switch for the time zone — '
    . 'see <code>system/common.php</code>: '
    . '<code>$usr[\'timezone\'] = cot_timezone_offset($row[\'user_timezone\'], true);</code>). '
    . 'In the dropdown — <b>IANA identifiers</b> '
    . '(<code>Europe/Moscow</code>, <code>America/New_York</code>, <code>Asia/Tokyo</code>) '
    . 'with labels "UTC+HH:MM Name". '
    . '<span class="text-danger">The database stores the identifier itself</span>, '
    . 'not a numeric offset — that is why '
    . 'daylight saving time transitions in the corresponding regions work correctly. '
    . 'If you save a numeric offset, these transitions will stop being taken into account.<br><br>'

    . '<strong>Check after the change</strong> — open the frontend in a private window: '
    . 'the guest will see the selected language and time zone. '
    . 'In the admin panel (cotcp theme) all messages should be displayed without keys like '
    . '<code>cotcp_…</code> — if you see keys, it means the language file is missing '
    . 'or the path to it is incorrect. '
    . '<span class="text-danger">Before any changes — make a DB backup.</span>';

$L['cotcp_admhelp_config_core_main'] = ''
    . '<strong>Site settings</strong> — global core parameters: contact e-mail, '
    . 'server settings, markup parser, list limits, logging. '
    . 'Values are applied immediately after saving.<br><br>'

    . '<strong>1. Site administrator e-mail (adminemail).</strong> '
    . 'The address to which system emails are sent: password recovery, '
    . 'notifications, errors. <span class="text-danger">Always keep it working</span> — '
    . 'if the address is broken, users will not be able to recover their password.<br>'

    . '<strong>2. Server cluster (clustermode).</strong> '
    . '<code>Yes</code> — enables mode for a configuration with a load balancer '
    . 'and several application servers: Cotonti correctly determines the real client IP '
    . 'from the <code>X-Forwarded-For</code> / <code>X-Real-IP</code> headers '
    . 'and synchronizes the cache between nodes. '
    . '<code>No</code> — a regular single server. '
    . '<span class="text-danger">Do not enable without a real load balancer</span> — '
    . 'visitor IP addresses will start being determined incorrectly, ban lists and anti-hammer will break.<br>'

    . '<strong>3. Server IP address (hostip).</strong> '
    . 'Optional field. Used in rare cases when the server is behind NAT/proxy '
    . 'and you need to explicitly specify its IP for internal checks. '
    . '<span class="text-danger">Usually leave empty.</span> '
    . 'The value <code>999.999.999.999</code> is a placeholder example and is not used in operation.<br>'

    . '<strong>4. Markup parser (parser).</strong> '
    . 'How user text is processed in materials, comments, forum:<br>'
    . '• <code>html</code> — HTML as is (default value). '
    . 'Core XSS filters continue to work in this case. '
    . '<span class="text-danger">Suitable for trusted authors.</span><br>'
    . '• <code>parsedown</code> — Markdown (Parsedown standard). '
    . 'Convenient for articles and blogs; HTML tags in the text do not work, only Markdown markup.<br>'
    . '• <code>none</code> — no processing, text is output as plain text '
    . '(line breaks — via <code>nl2br</code>).<br>'
    . '<span class="text-danger">Changing the parser does not reprocess already saved '
    . 'materials</span> — they remain in the form in which they were recorded.<br>'

    . '<strong>5. Max items per list page (maxrowsperpage).</strong> '
    . 'How many records are displayed on one page in lists '
    . '(pages, Market products, users, comments, forum — each module '
    . 'has its own default, but this parameter is the common fallback if the module has not set its own). '
    . 'Default value — <code>10</code>. '
    . '<span class="text-danger">Too large a value slows down heavy pages</span>, '
    . 'too small — annoys users with frequent pagination clicks.<br>'

    . '<strong>6. Friendly pagination (easypagenav).</strong> '
    . '<code>Yes</code> — pagination links are formed as <code>?pg=2</code>, '
    . '<code>?pg=3</code> (page numbers). '
    . '<code>No</code> — as <code>?d=10</code>, <code>?d=20</code> (DB offsets). '
    . 'Affects only the pagination URL format, not the selection itself. '
    . '<span class="text-danger">After changing the value, old indexed links '
    . 'to "page 2" may give different content</span> — keep this in mind when changing on a live site.<br>'

    . '<strong>7. Confirm potentially dangerous actions (confirmlinks).</strong> '
    . '<code>Yes</code> — when clicking on delete, clear, configuration reset and similar '
    . 'irreversible actions, Cotonti shows a confirmation (or checks '
    . 'the CSRF token via AJAX if <code>turnajax</code> is enabled). '
    . '<span class="text-danger">Keep it enabled</span> — disable only '
    . 'during debugging, otherwise it is easy to wipe out data with one accidental click.<br>'

    . '<strong>8. Logging level (loggerlevel).</strong> '
    . 'Which events to write to the table <code>' . Cot::$db_x . 'logger</code>.<br>'
    . '• <code>Disabled</code> (none) — the log is completely off.<br>'
    . '• <code>Security</code> (sec) — logins/logouts, failed authorizations, bans.<br>'
    . '• <code>Administration</code> (adm) — admin actions in the admin panel.<br>'
    . '• <code>Extensions</code> (ext) — actions of modules and plugins that have '
    . 'their own logging.<br>'
    . '• Combined (<code>sec+adm</code>, <code>sec+ext</code>, '
    . '<code>adm+ext</code>, <code>sec+adm+ext</code>) — select several categories '
    . 'at the same time.<br>'
    . '• <code>All</code> — everything without exception. '
    . '<span class="text-danger">When "Disabled" or "All" is selected, individual extension settings '
    . 'are ignored</span> — this setting overrides them.<br>'

    . '<strong>9. Show only installed extensions by default '
    . '(default_show_installed).</strong> '
    . '<code>Yes</code> — on the "Extensions" page (<code>m=extensions</code>) '
    . 'only installed modules and plugins are shown by default. '
    . '<code>No</code> — all found in the file system are shown, '
    . 'including those not installed. '
    . '<span class="text-danger">This is only a display filter</span> — '
    . 'it does not affect installation, update and operation of extensions.<br><br>'

    . '<strong>After changing parameters</strong> — save the form, clear the cache '
    . '(<code>Admin → Cache</code>) and check that the site works. '
    . '<span class="text-danger">Before any changes — make a DB backup.</span>';

$L['cotcp_admhelp_config_core_menus'] = ''
    . '<strong>Menu slots</strong> — these are text fields in the core configuration '
    . 'where HTML code is entered, which is then output by a tag in the template.<br>'

    . '<strong>1. Where to find:</strong> Admin → Configuration → Menu slots '
    . '(<code>admin.php?m=config&n=edit&o=core&p=menus</code>).<br>'

    . '<strong>2. Standard core slots and where they are output</strong> '
    . '(according to the code in <code>system/header.php</code> and <code>system/footer.php</code>):<br>'
    . '• <code>topline</code> — "Top line", output by the tag '
    . '<code>{HEADER_TOPLINE}</code> in <code>header.tpl</code>.<br>'
    . '• <code>banner</code> — "Banner", output by the tag '
    . '<code>{HEADER_BANNER}</code> in <code>header.tpl</code>.<br>'
    . '• <code>bottomline</code> — "Bottom line", output by the tag '
    . '<code>{FOOTER_BOTTOMLINE}</code> in <code>footer.tpl</code>.<br>'
    . '• <code>menu1</code>, <code>menu2</code>, <code>menu3</code> — additional slots, '
    . 'output in the template by the tag <code>{PHP.cfg.menuN}</code> '
    . '(for example, <code>{PHP.cfg.menu1}</code>), inserted in any TPL file manually.<br>'

    . '<strong>3. How it works:</strong> ready HTML is written into the slot field '
    . '(links, images, markup). This is <b>not</b> a menu builder — items '
    . 'are written manually. When output, the HTML is inserted into the template as is.<br>'

    . '<strong>4. Feature:</strong> the mechanism is inherited from early Cotonti versions. '
    . 'For modern projects it is <b>more convenient and correct</b> to handle menus and blocks '
    . 'directly in the required TPL files (by editing the template) or to include '
    . 'a separate TPL via <code>{FILE "skins/your_theme/menu.tpl"}</code>. '
    . 'Then the menu is versioned together with the template and does not depend on the DB.<br>'

    . '<strong>5. Check:</strong> after saving the HTML code in the slot, open the frontend. '
    . 'If the block did not appear — check that the template in use (<code>header.tpl</code>/'
    . '<code>footer.tpl</code> or your own) contains the corresponding tag '
    . '(<code>{HEADER_TOPLINE}</code>, <code>{HEADER_BANNER}</code>, '
    . '<code>{FOOTER_BOTTOMLINE}</code>, <code>{PHP.cfg.menuN}</code>). '
    . 'If there is no tag — the slot is not output anywhere, even if it is filled in.';

$L['cotcp_admhelp_config_core_performance'] = ''
    . '<strong>Performance</strong> — HTML compression, combining and minification of '
    . 'JS/CSS, connecting jQuery and AJAX. Parameters affect only page delivery, '
    . 'they do not affect data.<br><br>'

    . '<strong>1. Gzip (gzip).</strong> '
    . '<code>Yes</code> — Cotonti compresses the ready HTML via <code>ob_gzhandler</code>. '
    . '<span class="text-danger">Do not enable if the server already compresses pages</span> — '
    . 'double compression produces a broken response. '
    . 'Compresses only HTML, does not touch CSS/JS files (their compression is at the server level).<br>'

    . '<strong>2. Combine header/footer, JS/CSS resources (headrc_consolidate).</strong> '
    . '<code>Yes</code> — resources connected via the API are collected into one file per group. '
    . 'Fewer HTTP requests, faster loading; during debugging it is harder to find the source of the code — '
    . 'disable during development. '
    . '<span class="text-danger">After changing the value, clear the cache</span> '
    . '(<code>Admin → Cache</code>).<br>'

    . '<strong>3. Minify combined JS/CSS (headrc_minify).</strong> '
    . 'Works only if item 2 = <code>Yes</code>. <code>Yes</code> — spaces and comments '
    . 'are removed from the combined files: the file is smaller but unreadable. '
    . '<span class="text-danger">Do not enable simultaneously with JS debugging</span> — '
    . 'line numbers in the console lose their meaning.<br>'

    . '<strong>4. Use jQuery from CDN at this link (jquery_cdn).</strong> '
    . 'Full URL to the jQuery file, for example '
    . '<code>https://code.jquery.com/jquery-3.7.1.min.js</code> (official CDN) '
    . 'or <code>https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js</code> '
    . '(Google Hosted Libraries). '
    . 'Works according to the condition from <code>system/header.php</code>: '
    . '<code>if (Cot::$cfg[\'jquery\'] &amp;&amp; Cot::$cfg[\'jquery_cdn\'])</code> — '
    . 'that is, it is connected only if item 5 = <code>Yes</code> and the field is not empty. '
    . 'Empty field = CDN is not used, jQuery is loaded locally. '
    . 'This is not considered an error.<br>'

    . '<strong>5. Enable jQuery (jquery).</strong> '
    . '<code>Yes</code> — jQuery is connected on all pages (locally or from CDN per item 4). '
    . '<code>No</code> — jQuery is not connected. '
    . '<span class="text-danger">Disabling breaks AJAX navigation of the admin panel, editors, '
    . 'some modules and plugins designed for jQuery.</span><br>'

    . '<strong>6. Enable Ajax (turnajax).</strong> '
    . '<code>Yes</code> — links with the <code>ajax</code> class are processed without a full '
    . 'reload: the content of <code>#ajaxBlock</code> is replaced, the URL changes to '
    . '<code>#get;n=edit&amp;o=core&amp;p=…</code>. This is exactly how the admin panel works. '
    . '<code>No</code> — each click = full reload. '
    . '<span class="text-danger">Works only if item 5 = Yes</span> '
    . '(this is stated in the hint for the field itself in the form).<br><br>'

    . '<strong>After any change</strong> — save the form, clear the cache '
    . '(<code>Admin → Cache</code>), refresh the page with <code>Ctrl+Shift+R</code>.';

$L['cotcp_admhelp_config_core_security'] = ''
    . '<strong>Security</strong> — protection against spam and hammering, CAPTCHA, '
    . 'referer check, password hashing, debug and maintenance modes.<br><br>'

    . '<strong>1. Enable protection (shieldenabled).</strong> '
    . 'The main switch of Cotonti\'s built-in "shield" against spam and hammering. '
    . 'Enables anti-hammer (see item 3) and delays on repeated requests from one IP '
    . '(see item 2). <span class="text-danger">Keep it enabled on a live site</span> — '
    . 'without it the doors are open to spam bots.<br>'

    . '<strong>2. Protection timers adjustment, % (shieldtadjust).</strong> '
    . 'Multiplier of all internal delays: <code>100</code> — standard, '
    . '<code>50</code> — twice softer, <code>200</code> — twice stricter. '
    . 'Higher — stronger protection, but more noticeable delays for live users. '
    . 'Start with <code>100</code>, raise only during real attacks.<br>'

    . '<strong>3. Anti-hammer after N hits (shieldzhammer).</strong> '
    . 'Threshold: at N requests from one IP within a short window, the IP is temporarily blocked. '
    . 'Lower number — more aggressive (easier to block a live user), '
    . 'higher — more tolerant. <code>40</code> — a reasonable balance for most projects.<br>'

    . '<strong>4. Default captcha (captchamain).</strong> '
    . 'Which of the installed CAPTCHA plugins to substitute in forms '
    . '(registration, contact, comments, etc.). '
    . 'The dropdown lists only active CAPTCHA plugins. '
    . '<span class="text-danger">If you delete the selected plugin — forms will remain without CAPTCHA.</span><br>'

    . '<strong>5. Random captcha selection (captcharandom).</strong> '
    . '<code>Yes</code> — for each form one of the active CAPTCHAs is chosen at random, '
    . 'which makes automatic parsing harder. <code>No</code> — <code>captchamain</code> is always used. '
    . 'It only makes sense with two or more active plugins.<br>'

    . '<strong>6. Referer check for forms (referercheck).</strong> '
    . 'Discards POST submissions if the HTTP header <code>Referer</code> '
    . 'does not match the site domain — protection against cross-site posting. '
    . '<span class="text-danger">Keep it enabled.</span> '
    . 'Disable only if users massively experience broken forms '
    . '(for example, due to strict browser privacy settings or a proxy that cuts the Referer).<br>'

    . '<strong>7. Default hashing function (hashfunc).</strong> '
    . 'Password hashing algorithm: <code>md5</code>, <code>sha1</code>, '
    . '<code>sha256</code>. <span class="text-danger">Do not change without reason.</span> '
    . 'Existing users\' passwords are already hashed with the old algorithm — '
    . 'changing it will make their login impossible. It makes sense to change only on an empty site '
    . 'or with a plan to force-reset passwords for all users.<br>'

    . '<strong>8. Debug mode (devmode).</strong> '
    . 'Outputs a table of SQL queries in the footer of each page: time, call stack, '
    . 'the query itself — <b>only for administrators</b>. Helps find slow queries. '
    . '<span class="text-danger">Disable on a live site:</span> extra consumption '
    . 'of resources and disclosure of the DB structure. This is not the same switch as '
    . '<code>debug_mode</code> (which is responsible for outputting debug information in the admin panel).<br>'

    . '<strong>9. Maintenance mode (maintenance).</strong> '
    . '<code>Yes</code> — the site is accessible only to authorized users with the required rights, '
    . 'others see a placeholder page. Used during updates, DB migrations, '
    . 'large template edits. <span class="text-danger">After the work, be sure to set it back to '
    . '<code>No</code>.</span><br>'

    . '<strong>10. Maintenance mode reason (maintenancereason).</strong> '
    . 'Optional text for visitors on the placeholder page. '
    . 'Example: "Updating the site, we will be back in an hour". '
    . 'If the field is empty — the default engine message is shown.<br><br>'

    . '<strong>After any changes</strong> save the form, clear the cache '
    . '(<code>Admin → Cache</code>) and check registration and contact. '
    . '<span class="text-danger">Before any changes — make a DB backup.</span>';

$L['cotcp_admhelp_config_core_sessions'] = ''
    . '<strong>Sessions</strong> — cookie parameters and behavior on login/logout. '
    . 'All values affect how long the user stays logged in '
    . 'and where they are returned after login/logout.<br><br>'

    . '<strong>1. Cookie domain (cookiedomain).</strong> '
    . 'Empty by default — the cookie is bound to the current domain automatically. '
    . 'Fill it in if there are several subdomains on one site '
    . '(<code>www.site.ru</code>, <code>forum.site.ru</code>) and you want '
    . 'shared authorization — then <code>.site.ru</code> (with a dot at the beginning). '
    . '<span class="text-danger">On a regular single-domain site, leave it empty.</span><br>'

    . '<strong>2. Cookie path (cookiepath).</strong> '
    . 'Empty by default — the browser substitutes the path to the current directory. '
    . 'To work across the whole site, set <code>/</code>. '
    . 'If the site lives in a subdirectory (<code>site.ru/cms/</code>) and you want '
    . 'the cookie only for it — <code>/cms/</code>. '
    . '<span class="text-danger">Empty field = cookie is only valid in the current directory</span>, '
    . 'which can lead to "getting logged out of the admin panel when navigating to another section".<br>'

    . '<strong>3. Cookie lifetime (cookielifetime).</strong> '
    . 'Time in seconds for which the session cookie is stored. '
    . 'Values in the list: from <code>1800</code> (30 minutes) to <code>5184000</code> (60 days). '
    . 'The larger — the less often the user needs to log in again, '
    . 'but the longer a stolen cookie remains valid. '
    . '<span class="text-danger">The parameter does not affect the "Remember me" checkbox</span> — '
    . 'it sets a separate, long-lived cookie.<br>'

    . '<strong>4. Force "remember me" (forcerememberme).</strong> '
    . '<code>Yes</code> — the "Remember me" checkbox on the login form is forcibly enabled, '
    . 'the user cannot uncheck it. <code>No</code> — the user decides. '
    . 'Enabling is useful on multi-domain sites (shared login on subdomains) '
    . 'and for complaints about "getting logged out of the system" — as stated in the field hint.<br>'

    . '<strong>5. Timeout in seconds (timedout).</strong> '
    . 'After how many seconds of inactivity the user is considered to have left the site. '
    . 'List: from <code>30</code> to <code>3600</code> (1 hour). Affects: '
    . '• output of "who is online" (guest vs user); '
    . '• counting of "users in 24 hours"; '
    . '• operation of anti-hammer. '
    . '<span class="text-danger">Does not affect the duration of authorization</span> — '
    . 'this is only an activity marker.<br>'

    . '<strong>6. Return after login (redirbkonlogin).</strong> '
    . '<code>Yes</code> — after successful login the user returns to the page '
    . 'from which they were redirected to the login form (for example, when trying to open '
    . 'a closed section). <code>No</code> — always lands on the main page. '
    . '<span class="text-danger"><code>Yes</code> is recommended</span> — otherwise '
    . 'the user loses context and does not understand where they were going.<br>'

    . '<strong>7. Return after logout (redirbkonlogout).</strong> '
    . '<code>Yes</code> — after clicking "Logout" the user stays on the same page '
    . '(where the button was). <code>No</code> — redirected to the main page. '
    . 'From a security standpoint <span class="text-danger"><code>No</code> is safer</span>: '
    . 'after logging out the user does not see pages that were shown to them as a member. '
    . 'The default is <code>No</code> — this is the right choice.<br><br>'

    . '<strong>After changing any parameters</strong> — save the form and clear the cache '
    . '(<code>Admin → Cache</code>). When changing items 1–3, current users may '
    . 'be logged out — this is normal, cookies will not match the new settings. '
    . '<span class="text-danger">Before any changes — make a DB backup.</span>';

$L['cotcp_admhelp_config_core_theme'] = ''
    . '<strong>Themes</strong> — appearance, breadcrumb navigation and service information in the footer. '
    . 'Parameters act globally; some of them (templates, CSS) affect only output, '
    . 'not data.<br><br>'

    . '<strong>1. Force the default theme for all users '
    . '(forcedefaulttheme).</strong><br>'

    . '<em>How it works.</em> '
    . 'On each request <code>system/common.php</code> executes: '
    . '<code>$usr[\'theme\'] = $cfg[\'forcedefaulttheme\'] ? $cfg[\'defaulttheme\'] : $row[\'user_theme\'];</code> '
    . 'and the same logic for the color scheme '
    . '(<code>$usr[\'scheme\'] = $cfg[\'forcedefaulttheme\'] ? $cfg[\'defaultscheme\'] : $row[\'user_scheme\'];</code>). '
    . 'That is, the flag overrides <b>both the theme and the scheme</b> from the profile. '
    . '<span class="text-danger">Values in the DB are not erased</span>: '
    . 'the user\'s personal choice continues to be stored in <code>user_theme</code> and '
    . '<code>user_scheme</code> — when the flag is disabled it will take effect again.<br>'

    . '<em>What the flag does not cancel.</em> '
    . 'Regardless of it, the fallback in the same <code>common.php</code> works: '
    . 'if the file <code>{$cfg[\'themes_dir\']}/{$usr[\'theme\']}/header.tpl</code> is missing — '
    . 'the user will still be shown <code>$cfg[\'defaulttheme\']</code>, '
    . 'and <code>$L[\'com_themefail\']</code> will be added to the notifications queue. '
    . 'So deleting a theme from disk breaks the user\'s choice even with the flag disabled.<br>'

    . '<em>When it is <b>worth</b> enabling.</em><br>'
    . '• Single branding: the design must be the same for everyone, '
    . 'multiple themes are not provided for in the project.<br>'
    . '• One installed theme or a theme with unique markup '
    . 'on which plugins, blocks, JS are tuned.<br>'
    . '• Users regularly "break" their appearance by choosing an incompatible scheme — '
    . 'forcibly return them to a working configuration.<br>'
    . '• Acceptance testing of a new theme: first enable the flag for yourself, '
    . 'check all pages, then show it to users.<br>'

    . '<em>When it is <b>not</b> worth enabling.</em><br>'
    . '• The project has several themes and the choice is part of UX (for example, light/dark scheme)'
    . ' and at the same time <strong>each has its own name</strong>.<br>'
    . '• There are users with special perceptual needs — they need their own version of '
    . 'contrast/font size.<br>'
    . '• Active theme development is underway: forced mode masks problems '
    . 'that users would see in their own configuration. '
    . 'Debug with the flag disabled and switching via the profile.<br>'

    . '<em>Practice.</em> '
    . 'Before enabling, make sure that <code>$cfg[\'defaulttheme\']</code> is '
    . 'a fully working theme (all templates in place, all schemes complete). '
    . 'When enabled, users will instantly see the appearance change — '
    . 'warn them in advance if the site is public. '
    . 'When disabled, they will return to their saved theme and scheme — '
    . 'check that the old themes are not deleted from disk.<br>'
	
    . '<blockquote><span class="text-danger">For new sites with only one theme — it is better to always '
    . 'set the theme forcibly for everyone with the "YES" setting!</span></blockquote><br>'

    . '<strong>2. Link to the home page in the navigation chain (homebreadcrumb).</strong> '
    . '<code>Yes</code> — "Home" is forcibly added to the beginning of each breadcrumb. '
    . '<code>No</code> — the crumb starts with the current section. '
    . 'Affects only visual output, indirectly affects SEO (via internal links).<br>'

    . '<strong>3. Separator (separator).</strong> '
    . 'Separator character between segments of the navigation chain and in other places. '
    . 'Default is <code>&gt;</code>. You can set <code>/</code>, <code>»</code>, '
    . '<code>→</code>, etc. Works as is — output in the template without escaping, '
    . 'so HTML entities like <code>&amp;gt;</code> must be written explicitly.<br>'

    . '<strong>4. Disable page creation time (disablesysinfos).</strong> '
    . '<code>Yes</code> — the footer does not show the line "Page created in N seconds" '
    . '(tag <code>{FOOTER_CREATIONTIME}</code> in <code>footer.tpl</code>). '
    . '<code>No</code> — the time is displayed. Usually disabled on a live project: '
    . 'the visitor does not need this figure, and small fractions of a second look like "the site is slow". '
    . '<span class="text-danger">Does not affect the page generation process</span> — '
    . 'only the display.<br>'

    . '<strong>5. Add copyright to the {FOOTER_BOTTOMLINE} tag (keepcrbottom).</strong> '
    . '<code>Yes</code> — the site copyright (<code>site_copyright</code>) is automatically added '
    . 'to the "Bottom line" text (slot <code>bottomline</code>). '
    . '<code>No</code> — only what is written in the <code>bottomline</code> slot is output. '
    . '<span class="text-danger">If the slot is empty and the copyright is enabled — the footer will contain '
    . 'only the copyright.</span><br>'

    . '<strong>6. Show SQL query statistics (showsqlstats).</strong> '
    . '<code>Yes</code> — the footer shows a line like "SQL: 0.012s — 42 queries — …" '
    . '(tag <code>{FOOTER_SQLSTATISTICS}</code>). Intended for debugging, '
    . '<span class="text-danger">disable on a live site</span>: the user does not need this, '
    . 'and the internal structure of queries is disclosed.<br>'

    . '<strong>7. Show messages separately for each source (msg_separate).</strong> '
    . '<code>Yes</code> — system messages (<code>cot_message()</code>) are grouped '
    . 'by source (module/plugin/core) and output in separate blocks. '
    . '<code>No</code> — all messages are merged into one common list. '
    . 'It is convenient to leave <code>Yes</code> if the site has many extensions: it is easier to understand '
    . 'where the error came from.';
	
$L['cotcp_admhelp_config_core_title'] = ''
    . '<strong>Titles and meta tags</strong> — global title and meta templates, '
    . 'as well as signatures of outgoing emails. Here there are 8 parameters: three — direct content '
    . 'of meta tags, three — <code>&lt;title&gt;</code> templates, two — header and body of emails.<br><br>'

    . '<strong>1. Site name (maintitle).</strong> '
    . '<span class="text-danger">Required.</span> '
    . 'The tag <code>{MAINTITLE}</code> is substituted from it into the title templates '
    . 'and <code>{SITE_TITLE}</code> into emails. '
    . 'Used in the site header, in password recovery and notification emails. '
    . 'One or two words, usually a brand name.<br>'

    . '<strong>2. Site description (subtitle).</strong> '
    . 'Optional. The tag <code>{DESCRIPTION}</code> is substituted from it '
    . 'into the title templates and <code>{SITE_DESCRIPTION}</code> into emails. '
    . '<span class="text-danger">If the page has not set its own description (tag in the module template), '
    . 'this value goes into <code>&lt;meta name="description"&gt;</code></span> — '
    . 'see <code>system/header.php</code>: '
    . '<code>$out[\'meta_desc\'] = empty($out[\'desc\']) ? $cfg[\'subtitle\'] : $out[\'desc\'];</code>. '
    . 'So write it meaningfully: 1–2 sentences, up to 160 characters — the standard for search engines.<br>'

    . '<strong>3. Keywords (metakeywords).</strong> '
    . 'Optional. Comma-separated list. Output in '
    . '<code>&lt;meta name="keywords"&gt;</code> — '
    . 'by the same principle: if the page has not set its own keywords, '
    . 'these are taken (<code>$out[\'meta_keywords\'] = empty($out[\'keywords\']) ? $cfg[\'metakeywords\'] : $out[\'keywords\'];</code>). '
    . '<span class="text-danger">Modern search engines (Google, Yandex) ignore keywords</span> — '
    . 'this field does not affect ranking. Leave a meaningful set for compatibility and internal search.<br>'

    . '<strong>4. Page title with user information (title_users_details).</strong> '
    . '<code>&lt;title&gt;</code> template for the profile page. '
    . 'Available tags: <code>{USER}</code> — username, <code>{NAME}</code> — '
    . 'display name. '
    . 'Order and text are up to you, for example: '
    . '<code>{USER} — profile on {MAINTITLE}</code>. '
    . '<span class="text-danger">In this template the <code>{MAINTITLE}</code> tag is not substituted</span> — '
    . 'this is a separate context, here only <code>{USER}</code> and <code>{NAME}</code>.<br>'

    . '<strong>5. Main title (title_header).</strong> '
    . '<code>&lt;title&gt;</code> template for all internal pages '
    . '(except the main page and the user profile). '
    . 'Available tags: <code>{MAINTITLE}</code>, <code>{DESCRIPTION}</code>, '
    . '<code>{SUBTITLE}</code> — the last contains the title of the specific page '
    . '(for example, "Site settings", article title, category name). '
    . 'Assembled in <code>system/header.php</code>: '
    . '<code>$out[\'fulltitle\'] = cot_title(\'title_header\', $title_params);</code>. '
    . 'Standard scheme — <code>{SUBTITLE} — {MAINTITLE}</code>. '
    . '<span class="text-danger">If you change the order, the title on all '
    . 'pages of the site changes at once.</span> Check the result via <code>Ctrl+U</code> '
    . 'on any internal page.<br>'

    . '<strong>6. Main page title (title_header_index).</strong> '
    . 'Separate <code>&lt;title&gt;</code> template only for the main page. '
    . 'Same tags: <code>{MAINTITLE}</code>, <code>{DESCRIPTION}</code>, '
    . '<code>{SUBTITLE}</code> — but <code>{SUBTITLE}</code> on the main page is usually empty, '
    . 'so in practice only the first two are used. '
    . 'Assembled in <code>system/header.php</code>: '
    . '<code>$out[\'fulltitle\'] = cot_title(\'title_header_index\', $title_params);</code>. '
    . 'Standard scheme — <code>{MAINTITLE}</code> (just the brand name). '
    . 'On the main page you usually want to add a keyword — for example, '
    . '<code>{MAINTITLE} — {DESCRIPTION}</code>.<br>'

    . '<strong>7. Email subject (subject_mail).</strong> '
    . 'Subject template for outgoing system emails: password recovery, '
    . 'registration, notifications. '
    . 'Available tags: <code>{SITE_TITLE}</code> — site name, '
    . '<code>{SITE_DESCRIPTION}</code> — site description, '
    . '<code>{MAIL_SUBJECT}</code> — subject of the specific email set by the module. '
    . 'Standard — <code>{SITE_TITLE} - {MAIL_SUBJECT}</code>. '
    . '<span class="text-danger">Too long a subject is truncated by mail clients</span> — '
    . 'keep the resulting text within 60–70 characters.<br>'

    . '<strong>8. Email text (body_mail).</strong> '
    . 'Common email "signature": the wrapper text that is added to the end of each '
    . 'system email (usually with a link to the site and a description). '
    . 'Available tags: <code>{SITE_TITLE}</code>, <code>{SITE_DESCRIPTION}</code>, '
    . '<code>{SITE_URL}</code>, <code>{ADMIN_EMAIL}</code>, '
    . '<code>{MAIL_BODY}</code> — the body of the specific email, '
    . '<code>{MAIL_SUBJECT}</code> — its subject. '
    . 'In the standard value, the <code>{MAIL_BODY}</code> line stands separately, '
    . 'and below it — the "signature" of the name, site link and description. '
    . '<span class="text-danger">If you accidentally delete <code>{MAIL_BODY}</code> — '
    . 'emails will arrive empty</span> (only with the signature, without useful text). '
    . 'This is critical: password recovery will become impossible.<br><br>'

    . '<strong>Check after the change.</strong> '
    . 'Open the main and any internal page — <code>Ctrl+U</code>, '
    . 'look at <code>&lt;title&gt;</code>, <code>&lt;meta name="description"&gt;</code>, '
    . '<code>&lt;meta name="keywords"&gt;</code>. '
    . 'For emails — request a test password recovery and make sure the subject '
    . 'and email text look as intended. '
    . '<span class="text-danger">Before any changes — make a DB backup.</span>';
	
/* ============================================================
 * "INFORMATION" PAGE (m=infos) — core help override
 * ============================================================
 * OVERRIDE of $L['adm_help_versions'] from lang/ru/admin.ru.lang.php
 * ------------------------------------------------------------
 * The page system/admin/admin.infos.php does:
 *     $adminHelp = Cot::$L['adm_help_versions'];
 * and the admin.tpl template outputs it in the IF {ADMIN_HELP} block.
 *
 * The theme localization file is loaded AFTER the core languages
 * (see system/common.php), so our text overrides the
 * standard one. We do not touch the core, templates or plugins.
 *
 * Emphasis — on the four timers #1–#4, because in the standard
 * Cotonti help their description is inaccurate and outdated
 * (written when the system worked in the local server time zone).
 * ============================================================ */

$L['adm_help_versions'] = ''
    . '<strong>"Information"</strong> — a summary of Cotonti, the DB and the server environment. '
    . 'Read-only page: nothing is configured here, '
    . 'all values are collected from the configuration and service queries. '
    . 'Used for diagnostics (quickly see versions, DB size, '
    . 'PHP parameters) and to verify that your time zone is configured correctly.<br><br>'

    . '<strong>"COTONTI INFORMATION" BLOCK</strong><br>'
    . '• <b>Version</b> — Cotonti core version (<code>$cfg[\'version\']</code>), '
    . 'from <code>datas/config.php</code>.<br>'
    . '• <b>Database</b> — <b>DB schema revision</b>, not the Cotonti version. '
    . 'Stored in the table <code>' . Cot::$db_x . 'updates</code> '
    . 'in the field <code>upd_value</code> for <code>upd_param = \'revision\'</code>. '
    . '<span class="text-danger">It must not lag behind the core version</span> — '
    . 'if the DB is "older" than the core, it means the installation or update is not complete, '
    . 'and this is the cause of strange errors.<br>'
    . '• <b>DB SQL, rows</b> — the total number of rows across all tables '
    . 'from <code>SHOW TABLE STATUS</code>. An estimated figure: for InnoDB it '
    . 'may be inaccurate, for heavy diagnostics use '
    . '<code>SELECT COUNT(*)</code> on a specific table.<br>'
    . '• <b>DB SQL, index size / data / total (KB)</b> — total '
    . '<code>Index_length</code>, <code>Data_length</code> and their sum across all '
    . 'tables, divided by 1024. Shows the "weight" of the site on disk.<br>'
    . '• <b>Plugins</b> — the number of <b>unique</b> extension codes '
    . 'in the table <code>' . Cot::$db_x . 'plugins</code> '
    . '(<code>SELECT DISTINCT(pl_code)</code>). This is not "the number of installed plugins", '
    . 'but the number of different extensions that have active hooks.<br>'
    . '• <b>Hooks</b> — the total number of records in the same table: '
    . 'one extension can produce dozens of hooks. '
    . 'This figure is more important for understanding "how heavy the system is".<br><br>'

    . '<strong>"SERVER INFORMATION" BLOCK</strong><br>'
    . '• <b>PHP version</b> — <code>phpversion()</code>.<br>'
    . '• <b>Zend version</b> — <code>zend_version()</code>, the PHP engine.<br>'
    . '• <b>Web server / PHP interface (SAPI)</b> — <code>php_sapi_name()</code>: '
    . '<code>apache2handler</code>, <code>fpm-fcgi</code>, <code>cgi-fcgi</code>, etc. '
    . 'Useful for debugging: whether <code>.htaccess</code> works, '
    . 'header passing, keep-alive depend on the SAPI.<br>'
    . '• <b>Cache drivers</b> — which disk/server cache backends Cotonti sees '
    . '(<code>$cot_cache_drivers</code>). Empty = only file cache is used '
    . 'or cache is disabled in the settings.<br>'
    . '• <b>Operating system</b> — <code>php_uname()</code>: kernel, host, architecture.<br><br>'

    . '<strong>TIMERS #1–#4</strong> — four variants of the current time. '
    . 'These are <b>not settings</b>, but indicators: they are used to check '
    . 'that the time is output as expected.<br><br>'

    . '<b>#1 "Pure server time"</b> — <code>cot_date(\'datetime_medium\', $sys[\'now\'], false)</code>. '
    . 'Formed in <code>system/header.php</code> → <code>$usr[\'gmttime\']</code>. '
    . 'The second argument <code>false</code> = do not apply the user offset, '
    . 'and <code>date_default_timezone_set(\'UTC\')</code> in <code>system/common.php</code> '
    . 'hard-sets PHP to UTC. '
    . '<span class="text-danger">Therefore this is NOT "server time" in the OS sense</span>, '
    . 'but always <b>UTC</b>. Changing the time zone on the server or in <code>php.ini</code> '
    . 'does not affect this figure.<br><br>'

    . '<b>#2 "Time relative to GMT, returned by the server"</b> — '
    . '<code>gmdate(\'Y-m-d H:i\')</code>. <code>gmdate()</code> by definition '
    . 'returns GMT regardless of <code>date_default_timezone_set()</code>. '
    . '<span class="text-danger">In value it matches #1</span> — '
    . 'only the format differs (<code>Y-m-d H:i</code> instead of <code>d.m.Y H:i</code>).<br><br>'

    . '<b>#3 "Time relative to GMT + server offset (Cotonti reference)"</b> — '
    . 'this is the same <code>$usr[\'gmttime\']</code> as #1, plus the <code> GMT</code> suffix. '
    . '<span class="text-danger">The value of #3 is identical to #1 and #2</span> '
    . '(that is, always UTC), only the suffix differs for clarity. '
    . 'The standard Cotonti help advises "changing the server time zone for #3" — '
    . 'this is an <b>outdated instruction</b> from versions when the core worked '
    . 'in the local server zone. In the current Cotonti 1.0 the PHP time zone is forcibly UTC '
    . '(see <code>date_default_timezone_set(\'UTC\')</code> in <code>system/common.php</code>), '
    . 'so #3 always shows UTC, and there is no need to change anything on the server for it.<br><br>'

    . '<b>#4 "Your local time from personal settings"</b> — '
    . '<code>Cot::$usr[\'localtime\']</code> = <code>cot_date(\'datetime_medium\', $sys[\'now\'])</code>. '
    . 'The only one of the four that applies the time zone offset: '
    . 'for an authorized user — their personal <code>user_timezone</code>, '
    . 'for a guest — <code>$cfg[\'defaulttimezone\']</code> from "Configuration → Localization". '
    . '<span class="text-danger">This is the timer by which it makes sense to check the correctness '
    . 'of the setting</span>: if #4 does not match your real time — '
    . 'the problem is in the personal profile or in <code>defaulttimezone</code>, '
    . 'not on the server.<br><br>'

    . '<strong>Practical conclusion.</strong> '
    . 'If you need the time on the site to be "correct" for visitors — '
    . 'configure <b>only #4</b>: '
    . '"Configuration → Localization → Default time zone" '
    . 'and the personal time zone in the profile. '
    . 'The server time zone and <code>date.timezone</code> in <code>php.ini</code> '
    . 'do not affect the output of time in Cotonti 1.0. '
    . 'If #4 shows the wrong time with the correct setting — '
    . 'check whether <code>user_timezone</code> in your profile is outdated '
    . '(this happens after a site update).<br>'
    . '<span class="text-danger">Before any changes in the configuration — make a DB backup.</span>';


$L['cotcp_admhelp_users'] = ''
    . '<strong>Users → Groups</strong> — user group management. '
    . 'A group is a set of members with common access rights to modules, '
    . 'plugins and the site structure. Each user is necessarily a member '
    . 'of one <b>main</b> group (<code>user_maingrp</code>) and may additionally '
    . 'belong to several secondary groups. The resulting rights are the union of the rights of all groups '
    . 'the user belongs to.<br><br>'

    . '<strong>SYSTEM GROUPS 1–5</strong> — created during installation, '
    . 'they cannot be deleted (<code>grp_id ≤ 5</code>):<br>'
    . '• <code>1</code> — <b>Guests</b> (COT_GROUP_GUESTS): everyone who is not authorized.<br>'
    . '• <code>2</code> — <b>Inactive</b> (COT_GROUP_INACTIVE): registered, '
    . 'but not confirmed.<br>'
    . '• <code>3</code> — <b>Banned</b> (COT_GROUP_BANNED): they are forcibly given '
    . '<code>auth_rights = 0</code>.<br>'
    . '• <code>4</code> — <b>Members</b> (COT_GROUP_MEMBERS): the bulk of '
    . 'registered users.<br>'
    . '• <code>5</code> — <b>Administrators</b> (COT_GROUP_SUPERADMINS): full access, '
    . 'rights are not limited.<br>'
    . '<span class="text-danger">Only groups with id &gt; 5 can be deleted</span> — '
    . 'the "Delete" button appears in the edit form only for them.<br><br>'

    . '<strong>ADD/EDIT FORM FIELDS</strong><br>'

    . '<b>Name (rname).</b> Required. Unique system group name in Latin, '
    . 'no spaces. Used in code, templates and URLs. '
    . 'Examples: <code>moderators</code>, <code>sellers</code>, <code>vip</code>. '
    . '<span class="text-danger">It is not recommended to change it after creation</span> — '
    . 'it may break custom checks in templates.<br>'

    . '<b>Title (rtitle).</b> Required. The display name — what '
    . 'users see. For example "Moderators", "Sellers". '
    . 'Can be changed freely.<br>'

    . '<b>Description (rdesc).</b> Free text. Displayed under the group name '
    . 'in the list and on the public groups page (<code>users?g=…</code>).<br>'

    . '<b>Icon (ricon).</b> The name of the group icon file from the icons folder '
    . 'or a URL. Used in user lists and in the signature under the avatar.<br>'

    . '<b>Alias (ralias).</b> Optional short group code. Can '
    . 'be used in templates and tags like <code>{PHP.grp_alias}</code>. '
    . 'Do not confuse it with the name: the name is service, the alias is for output. '
    . 'Usually matches the name or is shorter.<br>'

    . '<b>Copy rights from (rcopyrightsfrom).</b> Only in the add form. '
    . 'When creating a new group its rights are copied one-to-one from the selected '
    . 'donor group (by default — "Members"). '
    . '<span class="text-danger">Works only when "Skip rights" is off</span> '
    . '(see below). If "Skip rights" = Yes, rights are not copied — '
    . 'the group will be managed only by level.<br>'

    . '<b>Skip rights (rskiprights).</b> Key switch:<br>'
    . '• <code>No</code> — the group has detailed rights for each module, plugin '
    . 'and each category. They can be configured via the "Rights" button in the edit '
    . 'form (<code>admin?m=rights&g=N</code>). In the group list, such a '
    . 'group shows a "Rights" button.<br>'
    . '• <code>Yes</code> — there are no detailed rights, access is regulated only via '
    . '<b>level</b> (see below). This is usually done for "simple" groups without '
    . 'individual restrictions. The "Rights" button for such a group is hidden.<br>'
    . '<span class="text-danger">Switching from "Yes" to "No" automatically '
    . 'copies rights from the "Members" group</span> '
    . '(see <code>admin.users.php</code>: <code>cot_auth_add_group($grp_id, COT_GROUP_MEMBERS)</code>). '
    . 'The reverse switch deletes all detailed group rights '
    . '(<code>cot_auth_remove_group</code>) — <b>irreversible</b>, '
    . 'rights will need to be configured again.<br>'

    . '<b>Level (rlevel).</b> A number from 0 to 99. Used in checks '
    . '<code>cot_auth()</code> for "level" rights (when access is allowed "level N and above"). '
    . 'The higher the number — the more rights. Core scale: '
    . 'guests 0, inactive 1, banned 2, members 50, admins 99. '
    . '<span class="text-danger">Level does not grant access to a module by itself</span> — '
    . 'it works only in combination with the settings of rights of categories/modules. '
    . 'For example, "viewing a forum topic with level 50" will open only to members with '
    . '<code>grp_level ≥ 50</code>.<br>'

    . '<b>Disabled (rdisabled).</b> <code>Yes</code> — the group is "frozen": '
    . 'its members lose the rights determined by this group, but the users themselves '
    . 'are not deleted or blocked. Convenient for temporarily disabling a role. '
    . '<span class="text-danger">For groups 1–5 the field is replaced with "No"</span> — '
    . 'system groups cannot be disabled.<br>'

    . '<b>Access in maintenance mode (rmtmode).</b> '
    . '<code>Yes</code> — members of this group can access the site when '
    . '"Maintenance mode" is enabled (see "Configuration → Security"). '
    . '<code>No</code> — during maintenance they are redirected to the login page. '
    . 'Usually <code>Yes</code> only for admins and moderators.<br>'

    . '<b>Hidden (rgrp_hidden).</b> If the field is present in the form — '
    . '<code>Yes</code> hides the group from public lists '
    . '(<code>users?g=…</code>, counters), but does not prevent members from using rights. '
    . 'Useful for service groups like "tech support", "editorial".<br><br>'

    . '<strong>DELETING A GROUP (n=edit&a=delete)</strong><br>'
    . 'Available only for <code>grp_id &gt; 5</code>. When deleted from the DB '
    . 'records from <code>' . Cot::$db_x . 'groups</code> and '
    . '<code>' . Cot::$db_x . 'groups_users</code> are erased, as well as all detailed rights '
    . '(<code>cot_auth_remove_group</code>). '
    . '<span class="text-danger">Users are not deleted</span>, but they lose '
    . 'membership in the group. If someone was <b>only</b> in this group and it was '
    . 'their main group — they will be left without a main group and will get guest rights. '
    . 'Before deleting, move such users to another group.<br><br>'

    . '<strong>RELATED ACTIONS</strong><br>'
    . '• <b>Rights</b> — opens the detailed matrix of group rights for modules, '
    . 'plugins and categories (<code>admin?m=rights&g=N</code>). Available only when '
    . '"Skip rights" = No.<br>'
    . '• <b>Open</b> — go to the public group page '
    . '(<code>users?g=N</code>) with the list of its members.<br>'
    . '• <b>Members</b> in the edit form — link to the public list '
    . 'of members of this group.<br>'
    . '• <b>Delete</b> in the edit form — with confirmation via a CSRF link '
    . '(<code>cot_confirm_url</code>).<br><br>'

    . '<strong>Practice.</strong> '
    . 'Create a separate group for each role: moderators, sellers, VIP, '
    . 'editors. Do not give one group "everything" — later it is difficult to configure '
    . 'exceptions. It is convenient to spread levels with a step of 10 (members 50, moderators 60, '
    . 'editors 70, admins 99) so that there is a reserve for intermediate roles. '
    . '<span class="text-danger">After any changes to rights/groups, clear the cache</span> '
    . '(<code>Admin → Cache</code>) — otherwise the changes will not be picked up. '
    . 'Before deleting or changing "Skip rights" — make a DB backup.';
	
$L['cotcp_admhelp_rights'] = ''
    . '<strong>Group rights</strong> — the access matrix: what members of this group '
    . 'can do in each module, plugin and each category of the site.<br><br>'

    . '<strong>HOW TO READ THE MATRIX</strong><br>'
    . 'Row = object (module / plugin / structure category).<br>'
    . 'Columns = individual rights (R, W, 1–5, A). Each is an independent bit.<br>'
    . '<b>Checkbox</b> = right is enabled, empty = disabled. '
    . '<b>Lock</b> (icon instead of a checkbox) = the right is fixed: '
    . 'it cannot be removed/set from the form, only a superadmin via SQL '
    . 'or extension installation. This is <code>auth_rights_lock</code>.<br><br>'

    . '<strong>RIGHTS BITS (auth_rights mask)</strong><br>'
    . '<code>R</code> = 1 — read<br>'
    . '<code>W</code> = 2 — write/create<br>'
    . '<code>1</code> = 4 — user level 1<br>'
    . '<code>2</code> = 8 — level 2 (only in "Advanced" mode)<br>'
    . '<code>3</code> = 16 — level 3 (advanced)<br>'
    . '<code>4</code> = 32 — level 4 (advanced)<br>'
    . '<code>5</code> = 64 — level 5 (advanced)<br>'
    . '<code>A</code> = 128 — administration of the object<br>'
    . 'Masks add up: R+W+A = 1+2+128 = <code>131</code>. '
    . 'This is the number stored in the DB (<code>' . Cot::$db_x . 'auth</code>).<br><br>'

    . '<strong>WHAT EACH RIGHT MEANS</strong><br>'
    . '<b>R (Read)</b> — can open and read the content of the object. '
    . 'Without R the user will not see the module even in lists.<br>'
    . '<b>W (Write)</b> — can create/modify. For pages — add articles, '
    . 'for comments — write comments, for PFS — upload files. '
    . 'Usually granted together with R (cannot write where you cannot enter).<br>'
    . '<b>Levels 1–5</b> — user rights, the meaning is defined by the extension itself. '
    . 'For example, in Pages "level 1" = access to hidden/private categories, '
    . 'in Market "level 1" = ability to publish products. '
    . 'The specifics are prescribed in <code>cot_auth()</code> calls inside the extension. '
    . 'In standard mode only <b>1</b> is shown; to see 2–5, '
    . 'click the <b>"More"</b> button at the bottom of the form.<br>'
    . '<b>A (Admin)</b> — the right to administer the object: delete others\' records, '
    . 'moderate, change settings, enter the admin module. '
    . '<span class="text-danger">Give only to moderators and admins</span> — '
    . 'A opens up potentially destructive operations as well.<br><br>'

    . '<strong>PREINSTALLED GROUPS AND "FREEZING"</strong><br>'
    . 'During installation the core hard-fixes some rights via <code>auth_rights_lock</code>:<br>'
    . '• group <b>Guests (1)</b> — R=yes, W/A=no. R cannot be removed from guests.<br>'
    . '• group <b>Banned (3)</b> — everything fixed at 0, cannot be changed.<br>'
    . '• group <b>Administrators (5)</b> — all rights fixed at 1 (255). '
    . 'They cannot be removed even from yourself — protection against accidental loss of access.<br>'
    . 'Locks are removed only by editing the DB manually, and it is worth doing so '
    . 'with full understanding.<br><br>'

    . '<strong>"COPY RIGHTS FROM" (at the top of the form)</strong><br>'
    . 'Works only for groups with <code>id &gt; 5</code>. '
    . 'Check the box, select the donor group, click "Update" — '
    . 'all current rights are <b>deleted</b> and replaced with the donor\'s rights. '
    . '<span class="text-danger">Irreversible.</span> '
    . 'Before the operation, save the current set of rights with a screenshot or '
    . 'a DB backup — restoring a manual set later takes a long time.<br><br>'

    . '<strong>"MORE" / ADVANCED MODE</strong><br>'
    . 'The button at the bottom toggles the display of levels 2–5. The rights themselves do not change, '
    . 'only what is visible in the matrix changes. '
    . 'If levels 2–5 were set and you save the form in normal mode — '
    . 'they are <b>not lost</b>: the engine preserves them via hidden fields '
    . '(<code>ADMIN_RIGHTS_ROW_PRESERVE</code> in the template).<br><br>'

    . '<strong>"RIGHTS" AND "OPEN" LINKS IN THE ROW</strong><br>'
    . '• <b>Rights</b> — detailed rights editor for a specific object '
    . '(<code>admin?m=rightsbyitem&ic=…&io=…</code>): shows the masks of all groups '
    . 'for this object at once, allows comparison.<br>'
    . '• <b>Open</b> — go to editing the object itself '
    . '(module, plugin or category) to which the rights belong.<br><br>'

    . '<strong>PRACTICE</strong><br>'
    . '• First configure rights for <b>structure categories</b> (lower blocks), '
    . 'then for the module as a whole (upper block). Rights for a category take priority.<br>'
    . '• For guests — only R and only where there is truly open content. '
    . 'Never give W and A to guests.<br>'
    . '• Banned — everything at 0. If a banned user sees anything, '
    . 'this is a bug in a specific extension, not in the rights.<br>'
    . '• Grant user levels (1–5) not "just in case", '
    . 'but for a specific purpose — otherwise unexpected extensions will use them.<br>'
    . '• <span class="text-danger">After any change — clear the cache</span> '
    . '(<code>Admin → Cache</code>): rights are cached in <code>cot_auth</code>, '
    . 'without a reset the changes will not be picked up.<br>'
    . '• Verify changes from the perspective of a real user of the group '
    . '(via debugging or a separate test account) — '
    . 'the matrix shows what was intended, not the actual behavior of the extension.<br>'
    . '<span class="text-danger">Before mass changes to rights — make a DB backup.</span>';
	
$L['cotcp_admhelp_rightsbyitem'] = ''
    . '<strong>Rights by object</strong> — the access matrix for <b>one</b> object '
    . '(core, module, plugin or structure category) for all '
    . 'user groups with <code>grp_skiprights = 0</code> at once. '
    . 'Unlike <code>admin?m=rights&g=N</code> (there one group and many objects), '
    . 'here — one object and many groups. This makes it convenient to cross-check who sees and does what '
    . 'in a specific module or category.<br><br>'

    . '<strong>TITLE AND CARD</strong><br>'
    . 'The page title is <code>{ADMIN_RIGHTSBYITEM_TITLE}</code>. '
    . 'It is assembled from the object type:<br>'
    . '• <b>Core</b> — <code>admin</code>, <code>message</code>, <code>structure</code>. '
    . 'The "Edit" link goes to the root of the corresponding section.<br>'
    . '• <b>Module</b> (io=<code>a</code>) — top-level rights of the module as a whole.<br>'
    . '• <b>Structure</b> (io=<code>&lt;category code&gt;</code>) — rights specifically for this '
    . 'category; such rights take priority over the rights of the module as a whole.<br>'
    . '• <b>Plugin</b> (ic=<code>plug</code>) — plugin rights; io — the plugin code.<br>'
    . 'The card under the title (if placed in the template) shows '
    . '<code>{ADMIN_RIGHTSBYITEM_OBJECT_TYPE_LABEL}</code>, object code, '
    . 'category path (<code>tpath</code>), description, number of groups with a record, '
    . 'with R / W / A rights, fixed ones, and the last modifier.<br><br>'

    . '<strong>HOW TO READ THE MATRIX</strong><br>'
    . 'Row = user group.<br>'
    . 'Columns = individual rights (R, W, 1–5, A), each an independent mask bit.<br>'
    . '<b>Checkbox</b> — the right can be changed. '
    . '<b>Lock</b> — the right is fixed (<code>auth_rights_lock</code>): '
    . 'there is no checkbox, the value changes only via SQL editing or reinstallation '
    . 'of the extension.<br><br>'

    . '<strong>RIGHTS BITS</strong><br>'
    . '<code>R</code> = 1 — read<br>'
    . '<code>W</code> = 2 — write<br>'
    . '<code>1</code> = 4 — user level 1<br>'
    . '<code>2</code> = 8 — level 2 (advanced mode)<br>'
    . '<code>3</code> = 16 — level 3 (advanced)<br>'
    . '<code>4</code> = 32 — level 4 (advanced)<br>'
    . '<code>5</code> = 64 — level 5 (advanced)<br>'
    . '<code>A</code> = 128 — object administration<br>'
    . 'The mask adds up: R+W+A = <code>131</code>. This is the number stored '
    . 'in <code>' . Cot::$db_x . 'auth.auth_rights</code>.<br><br>'

    . '<strong>WHAT EACH RIGHT MEANS</strong><br>'
    . '<b>R</b> — can open and read. Without R the user will not see the object '
    . 'even in lists.<br>'
    . '<b>W</b> — can create/modify. Usually paired with R.<br>'
    . '<b>Levels 1–5</b> — the meaning is defined by the extension itself. In Pages level 1 = '
    . '"Download" (downloading attachments), in Market level 1 = publishing products. '
    . 'In normal mode only <b>1</b> is visible, the rest — via the '
    . '"Advanced mode" button.<br>'
    . '<b>A</b> — administration: deleting others\' records, moderation, '
    . 'settings, entering the admin module. <span class="text-danger">Give only to '
    . 'moderators and admins.</span><br><br>'

    . '<strong>FEATURE OF THE PAGES PAGE (ic=page)</strong><br>'
    . 'In the Pages module the <b>1</b> bit is labeled "Download" (downloading attachments) and '
    . 'is shown <b>always</b>, even without "Advanced mode" — '
    . 'because it is a key part of the module logic. For all other '
    . 'modules bit 1 remains "user level 1" and is visible only '
    . 'in advanced mode.<br><br>'

    . '<strong>SYSTEM GROUPS AND LOCKS</strong><br>'
    . 'Some rights for groups 1–5 (Guests, Inactive, Banned, Members, '
    . 'Administrators) are fixed during installation:<br>'
    . '• Guests: R=yes, W/A=no — R cannot be removed.<br>'
    . '• Banned: everything at 0, changes are impossible.<br>'
    . '• Administrators: all rights at 1 (255), cannot be removed.<br>'
    . 'Such values are marked with a "lock" and are edited only manually in the DB.<br><br>'

    . '<strong>"ADVANCED MODE"</strong><br>'
    . 'The link at the bottom of the form toggles the display of bits 2–5. The rights themselves do not change — '
    . 'only the visibility changes. If levels 2–5 were '
    . 'set and you save in normal mode, they are <b>not lost</b> — '
    . 'the engine preserves them via hidden fields '
    . '(<code>ADMIN_RIGHTSBYITEM_ROW_PRESERVE</code>).<br><br>'

    . '<strong>"OPEN" AND "RIGHTS" BUTTONS IN THE ROW</strong><br>'
    . '• <b>Open</b> — the public group page '
    . '(<code>users?g=&lt;id&gt;</code>) with the list of its members.<br>'
    . '• <b>Rights</b> — go to the general rights editor of this group '
    . '(<code>admin?m=rights&g=&lt;id&gt;</code>), where you can edit '
    . 'all objects at once, not just the current one.<br><br>'

    . '<strong>SAVING</strong><br>'
    . 'Changes in the form are applied only after the <b>"Update"</b> button '
    . 'at the bottom of the page. Toggling checkboxes in the matrix is not yet saving. '
    . 'After successful saving PHP:<br>'
    . '• rebuilds the <code>auth</code> table (<code>cot_auth_reorder</code>);<br>'
    . '• clears the rights cache of all users (<code>cot_auth_clear</code>);<br>'
    . '• writes a record to the log (<code>cot_log</code>).<br>'
    . '<span class="text-danger">If after saving the changes are "not visible" on the site — '
    . 'clear the cache in "Admin → Cache".</span><br><br>'

    . '<strong>PRACTICE</strong><br>'
    . '• Configure rights for a <b>category</b> if you need exceptions for '
    . 'several pages inside a module, and for the <b>module as a whole</b> (io=a) — '
    . 'for general rules.<br>'
    . '• For guests — only R.<br>'
    . '• Before mass changes — make a DB backup and a screenshot of the matrix.<br>'
    . '• Verify the result from the perspective of a test user — the matrix shows '
    . 'the intent, while the actual behavior depends on how the extension '
    . 'calls <code>cot_auth()</code>.';
	

/* ============================================================
 * 🔺 CONTEXT HELP FOR THE ADMIN PANEL (by m and s)
 * ------------------------------------------------------------
 * END
 * OUTPUT CAPTURE OF HELP 
 * ============================================================ */
 

$L['cotcp_admhelp_config_module_market']     = ''
    . 'Help for the "Market PRO" module has been moved to separate pages: <br>'
    . 'More details can be found in the links in the article '
    . '<a target="_blank" href="https://abuyfile.com/ru/usersblog/market-pro-obzor">'
    . '<strong>Documentation and module overview</strong></a>';


/* ============================================================================
 * ============================================================================
 * SECTION 6. INTERFACE ELEMENTS
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * ADMIN MISC HELPERS
 * (UI part; core part — in section 1, modules — in section 2,
 *  plugins — in section 3)
 * ============================================================ */

$L['cotcp_apply_changes_tooltip']       = 'Apply the changes made';
$L['cotcp_apply_changes_title']         = 'Apply';
$L['cotcp_config_title']                = ''
    . 'Settings of the system core, modules and plugins';
$L['cotcp_ext_title']                   = ''
    . 'Tools for extending site functionality. '
    . 'Manage modules and plugins';

$L['cotcp_magic_menu']                  = '"Magic" menu';
$L['cotcp_Activityfor']                 = 'Activity for';
$L['cotcp_Ask_Engine_community_forum']  = 'Ask a question on the community forum';
$L['cotcp_helpme_title_adm']            = 'I need help';


/* ============================================================
 * HEADER.TPL — Mega menu "More"
 * ============================================================ */
$L['cotcp_nav_more_btn'] = '"More"';


/* ============================================================
 * MEGA MENU — column headers
 * ============================================================ */

$L['cotcp_mega_col_frequent_title'] = 'Frequently used';
$L['cotcp_mega_col_content_title']  = 'Content management';
$L['cotcp_mega_col_tools_title']    = 'Additional tools';


/* ============================================================
 * MEGA MENU — aside (from the MEGA MENU block — menu items)
 * ============================================================ */

$L['cotcp_aside_badge'] = '"Recommended" — badge';
$L['cotcp_aside_title'] = '"Popular right now"';
$L['cotcp_aside_text']  = ''
    . 'Short invitation text — 1–2 lines about the section '
    . 'the button below leads to.';
$L['cotcp_aside_btn']   = 'Open';


/* ============================================================
 * HEADER.TPL — Service interface strings
 * (UI part; other keys — in section 3)
 * ============================================================ */

$L['cotcp_darkMode']  = 'Dark mode';
$L['cotcp_lightMode'] = 'Light mode';

$L['cotcp_select_filter_options']           = 'Select filter';
$L['cotcp_select_filter_sorting_direction'] = 'Direction';

$L['cotcp_path_current_tpl']  = 'Current template path';
$L['cotcp_out_notice_title']  = 'System notifications';

$L['cotcp_check_update']       = 'Check for updates';
$L['cotcp_bag_report']         = 'Errors and questions';
$L['cotcp_info_and_support']   = 'Help and support';
$L['cotcp_official_resources'] = 'Cotonti: official resources';

$L['cotcp_go_to_frontend']    = ''
    . 'Go to the frontend, the user-facing part of the site';
$L['cotcp_maincontrol_title'] = ''
    . 'Main page of the control and administration panel - the closed part of the site';


/* ============================================================
 * FOOTER.TPL — Sidebar: panel selector
 * ============================================================ */

$L['cotcp_tabPages']    = 'Pages, articles and news';
$L['cotcp_tabPlgTolls'] = 'Tools and plugins';


/* ============================================================
 * FOOTER.TPL — Placeholder modal and "back to top"
 * ============================================================ */

$L['cotcp_blank_temporary_example_title'] = ''
    . '<i class="fa-regular fa-star fa-lg me-2"></i>'
    . 'Placeholder title';

$L['cotcp_blank_temporary_example_desc'] = ''
    . '<i class="fa-solid fa-info-circle fa-xl me-3"></i>'
    . 'Description as <span class="text-danger fw-semibold"> a placeholder example</span>. '
    . '<span class="text-primary fw-semibold">Example</span> of text content '
    . '<span class="text-success fw-semibold">for further </span> '
    . '<span class="text-warning fw-semibold">customization</span> of the template '
    . '<a href="https://github.com/webitproff/index36-cotonti-theme" target="_blank" '
    . 'title="Download the Cotonti CMF template for free"><strong>"Index36"</strong></a>.'
    . '<hr class="my-2"> '
    . '<p><i class="fa-solid fa-edit fa-xl me-3"></i> '
    . 'You can edit the template at your own discretion and however you like. '
    . 'If you do not have time for this or lack the knowledge - '
    . 'you can always order adaptation of the site template by writing to me using the contacts on '
    . '<a href="https://github.com/webitproff" target="_blank" class="fw-bold" '
    . 'title="developer contacts on GitHub">GitHub</a> or '
    . '<a href="https://abuyfile.com/ru/users/webitproff" class="fw-bold link-success" '
    . 'title="developer contacts">via private message on the public page</a> '
    . 'of the digital goods marketplace site</p>';

$L['cotcp_BackToTop'] = 'Back to top';


/* ============================================================
 * FOOTER.TPL — Footer: engine information
 * ============================================================ */

$L['cotcp_footer_engine']              = 'Site engine';
$L['cotcp_footer_cotonti']             = 'Cotonti';
$L['cotcp_footer_cotonti_tooltip']     = ''
    . 'Cotonti is a modern PHP framework for web development of flexible CMS, '
    . 'from business cards to portals.';
$L['cotcp_footer_core_version']        = 'Core version';
$L['cotcp_footer_db_version']          = 'DB version';
$L['cotcp_footer_php_version']         = 'PHP version';
$L['cotcp_footer_legacy_mode']         = 'Compatibility mode "legacyMode"';
$L['cotcp_footer_download_index36']    = ''
    . 'Site template <strong>"Index36"</strong> download for free';
$L['cotcp_footer_download_index36_title'] = 'Site template "Index36" download for free';


/* ============================================================
 * EXTRAFIELDS — external help link (from the EXTRAFIELDS block (admin page))
 * ============================================================ */

$L['cotcp_external_help_link']      = 'Help';
$L['cotcp_external_help_link_hint'] = ''
    . 'Documentation via external link, opens in a new tab';


/* ============================================================
 * ADDITIONAL / MISC / INFO
 * (UI part; plugins part — in section 3, special keys — in section 7)
 * ============================================================ */

$L['cotcp_Addition_Other']          = 'Additional';
$L['cotcp_Info']                    = 'Information';
$L['cotcp_Engine']                  = 'Cotonti';


/* ============================================================
 * COTONTI: OFFICIAL RESOURCES
 * (core overrides and mega menu navigation)
 * ============================================================ */

$L['cotcp_Find_out_more']    = 'Learn more on the official site';
$L['cotcp_source_on_GitHub'] = 'Source code on GitHub';
$L['cotcp_more_on_cotonti']  = 'More extensions on the official site';


/* ============================================================================
 * ============================================================================
 * SECTION 7. EVERYTHING ELSE
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * ADDITIONAL / MISC / INFO — special keys and counters
 * ============================================================ */

$Ls['Hits']                         = 'view,views,views';


/* ============================================================
 * COTONTI: OFFICIAL RESOURCES
 * (core overrides and mega menu navigation)
 * ============================================================ */

$L['Home']                       = 'Home';
$L['news_and_events']            = 'Home: News and events';
$L['News']                       = 'News';
$L['Benefits']                   = 'Benefits';
$L['Credits']                    = 'Credits';
$L['files_updates_settings']     = 'Files: Updates and settings';
$L['Main_files']                 = 'Main files';
$L['Extensions']                 = 'Extensions';
$L['Themes']                     = 'Themes';
$L['Locales']                    = 'Localizations';
$L['Addons']                     = 'Addons';
$L['community_and_contributors'] = 'Community and Contributors';
$L['Forums']                     = 'Forums';
$L['Facebook']                   = 'Facebook';
$L['Twitter']                    = 'Twitter';
$L['Active_contributors']        = 'Active contributors';
$L['Showcase']                   = 'Showcase';
$L['code_frontier']              = 'Code on the Frontier';
$L['Roadmap']                    = 'Roadmap';
$L['Commits']                    = 'Commits';
$L['Issues']                     = 'Issues';
$L['Source_code']                = 'Source code';
$L['Contributors']               = 'Contributors';
$L['TPL_tags']                   = 'TPL Tags';
$L['Code_reference']             = 'Code reference';
