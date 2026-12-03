<?php
/**
 * English Language File for xtradbrowpage Plugin
 *
 * Date: Aug 10Th, 2026
 * @package xtradbrowpage
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/xtradbrowpage-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');
// use the global variable $db_x, which is defined in datas/config.php
// and is always available, even before any plugins are loaded
// $db_x is not an outdated global variable, but a little-known,
// key variable for tasks such as this one, for correct link generation.
// it is set in the datas/config.php config and passed through
// Cot::init() in system/common.php using the Cot class from Cot.php.
// It works both before and after plugin installation.
// In Cotonti there are no other reliable ways to get the table prefix at the language file loading stage.
// Cot::$db_x and Cot::$db->tablePrefix are not part of the public API and do not guarantee availability at the required moment.
// The $db_x variable, defined in datas/config.php and available via global, is the only correct and documented way.
// Therefore, the expression with $db_x is correct and the only valid one for this situation.

global $db_x;

$main_url = rtrim(Cot::$cfg['mainurl'], '/');
$url = $main_url . '/' . cot_url('admin', 'm=extrafields&n=' . $db_x . 'xtradbrowpage', '', true);

// set the key and define the variable before it is used in the link in $L['info_notes']!
$L['xtradbrowpage'] = 'Extrafields Pages Custom'; 



// Plugin configuration


/**
 * Plugin Info
 */
$L['info_name'] = 'Extrafields Pages Custom';

$L['info_desc'] = 'The plugin adds extrafields for the <code>page</code> module into its own DB table. Read the README.md file first of all!';

$L['info_notes'] = 
    'Read the <a href="https://github.com/webitproff/xtradbrowpage-cotonti/blob/main/README.md" target="_blank"><strong>README.md</strong></a> file first of all! <br>' .
    'For beginners, ' .
    '<a href="https://abuyfile.com/ru/forums/cotonti/original/extrafields" target="_blank">' .
    '<abbr title="Introduction. Description and principles of extrafields in Cotonti" class="initialism">' .
    '<strong>be sure to read the forum section about the ExtraFields API</strong></abbr></a>. <br>' . 
    'After installing the plugin, open the plugin extrafields ' .
    '<a href="' . $url . '" target="_blank">' .
    '<strong> ' . $L['xtradbrowpage'] . ' </strong></a>.';


// Plugin settings
$L['cfg_xtradbrowpage_i18n_use'] = 'Enable and use multilingual fields';
$L['cfg_xtradbrowpage_i18n_lang_code_default'] = 'Main site language code';
$L['cfg_xtradbrowpage_i18n_lang_code_first'] = 'First additional language code';
$L['cfg_xtradbrowpage_i18n_lang_code_first_use'] = 'Use first additional language';
$L['cfg_xtradbrowpage_i18n_lang_code_second'] = 'Second additional language code';
$L['cfg_xtradbrowpage_i18n_lang_code_second_use'] = 'Use second additional language';
$L['cfg_perpage'] = 'Items per page';
$L['cfg_xtradbrowpage_showallitems'] = 'Show all pages (even without extrafields)';

// Admin interface
$L['xtradbrowpage_name'] = 'Extrafields Pages Custom';
$L['xtradbrowpage_tab_stats'] = 'Statistics';
$L['xtradbrowpage_tab_edit'] = 'Edit';
$L['xtradbrowpage_tab_i18n'] = 'Edit + Translations';
$L['xtradbrowpage_stats_total_pages'] = 'Total pages';
$L['xtradbrowpage_stats_xtra_rows'] = 'Records in xtradbrowpage';
$L['xtradbrowpage_stats_filled'] = 'Filled records';
$L['xtradbrowpage_extrafields_info'] = 'Extrafields parameters';
$L['xtradbrowpage_field_name'] = 'Field name';
$L['xtradbrowpage_field_type'] = 'Type';
$L['xtradbrowpage_field_description'] = 'Description';
$L['xtradbrowpage_field_variants'] = 'Variants';
$L['xtradbrowpage_field_params'] = 'Parameters';
$L['xtradbrowpage_field_default'] = 'Default';
$L['xtradbrowpage_field_required'] = 'Required';
$L['xtradbrowpage_field_enabled'] = 'Enabled';
$L['xtradbrowpage_no_extrafields'] = 'No registered extrafields';
$L['xtradbrowpage_search_sq'] = 'Search by text';
$L['xtradbrowpage_filter_id'] = 'Page ID';
$L['xtradbrowpage_search_cat'] = 'Category';
$L['xtradbrowpage_search_in_title'] = 'Title';
$L['xtradbrowpage_search_in_desc'] = 'Description';
$L['xtradbrowpage_search_in_alias'] = 'Alias';
$L['xtradbrowpage_search_btn'] = 'Filter';
$L['xtradbrowpage_search_reset'] = 'Reset';
$L['xtradbrowpage_page_title'] = 'Page title';
$L['xtradbrowpage_no_records'] = 'No pages';
$L['xtradbrowpage_i18n_active'] = 'Multilingual mode enabled';
$L['xtradbrowpage_i18n_disabled'] = 'Multilingual mode disabled';
$L['xtradbrowpage_updated'] = 'Records updated: %d';
$L['xtradbrowpage_search_result_msg'] = 'Found %s for query %s';
$L['xtradbrowpage_search_result_none'] = 'Nothing found for query %s';
$L['xtradbrowpage_search_declen'] = 'records,record,records';

// Custom localization file for Cotonti using via function cot_langfile_custom() in system/functions.custom.php
// include File from Path: plugins/xtradbrowpage/lang/xtradbrowpage.custom.ru.lang.php
// How is works:  https://github.com/webitproff/functions.custom.php-cotonti
// How is works:  https://abuyfile.com/ru/cotonti/reading/rukovodstvo-po-polzovatelskim-funkciyam-cotonti
if (function_exists('cot_langfile_custom')) {
    cot_langfile_custom('xtradbrowpage', 'plug');
}
