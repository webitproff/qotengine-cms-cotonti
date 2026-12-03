<?php
/**
 * English language file for plugin Page Mass Edit
 * File: plugins/pagemassedit/lang/pagemassedit.en.lang.php
 *
 * All text strings used by the plugin in the Cotonti interface.
 *
 * pagemassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 9Th, 2026
 * @package pagemassedit
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/pagemassedit-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

// ========================
// PLUGIN INFO (ADMIN) – system keys
// ========================
$L['info_name']  = 'Page Mass Edit';
$L['info_desc']  = 'Mass editing of pages: titles, aliases, meta tags, keywords, author, category, status, begin/expire dates, file, URL, parser and extra fields.';
$L['info_notes'] = 'Allows simultaneous editing of titles, aliases, meta tags, keywords, categories, statuses and any extra fields of pages.';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['pagemassedit_title'] = $L['info_name'];
$L['pagemassedit_desc']  = $L['info_desc'];
$L['pagemassedit_name']  = $L['info_name'];

// ========================
// TABS
// ========================
$L['pagemassedit_tab_mainlist'] = 'Page list';
$L['pagemassedit_tab_massedit'] = 'Mass editing';

// ========================
// MESSAGES
// ========================
$L['pagemassedit_updated']           = 'Pages updated: %d';
$L['pagemassedit_nothing_selected']  = 'No pages selected or no fields marked for change.';
$L['pagemassedit_deleted']           = 'Pages deleted: %d';

// ========================
// FILTERS AND BUTTONS
// ========================
$L['pagemassedit_filter_cat']       = 'Category';
$L['pagemassedit_filter_title']     = 'Title contains';
$L['pagemassedit_filter_id_from']   = 'ID from';
$L['pagemassedit_filter_id_to']     = 'to';
$L['pagemassedit_filter_submit']    = 'Apply filter';
$L['pagemassedit_filter_id']        = 'Page ID';
$L['pagemassedit_save']             = 'Save changes';
$L['pagemassedit_no_items']         = 'No pages match the filter criteria.';
$L['pagemassedit_filter_state']     = 'Status';

// ========================
// SEARCH
// ========================
$L['pagemassedit_search_sq']          = 'Search';
$L['pagemassedit_search_cat']         = 'Category';
$L['pagemassedit_search_btn']         = 'Filter';
$L['pagemassedit_search_reset']       = 'Reset';
$L['pagemassedit_search_in_title']    = 'Title';
$L['pagemassedit_search_in_full']     = 'Title and text';
$L['pagemassedit_search_in_desc']     = 'Description';
$L['pagemassedit_search_result_msg']  = 'Found %s (showing %s) for: <strong>%s</strong>';
$L['pagemassedit_search_result_none'] = 'Nothing found for <strong>%s</strong>';
$L['pagemassedit_search_declen']      = ['page', 'pages', 'pages'];

// ========================
// TABLE COLUMN HEADINGS
// ========================
$L['pagemassedit_col_id']        = 'ID';
$L['pagemassedit_col_title']     = 'Title';
$L['pagemassedit_col_alias']     = 'Alias';
$L['pagemassedit_col_metatitle'] = 'Meta Title';
$L['pagemassedit_col_metadesc']  = 'Meta Description';
$L['pagemassedit_col_keywords']  = 'Keywords';
$L['pagemassedit_col_author']    = 'Author';
$L['pagemassedit_col_cat']       = 'Category';
$L['pagemassedit_col_state']     = 'Status';
$L['pagemassedit_col_begin']     = 'Begin date';
$L['pagemassedit_col_expire']    = 'Expire date';
$L['pagemassedit_col_file']      = 'File';
$L['pagemassedit_col_url']       = 'URL';
$L['pagemassedit_col_parser']    = 'Parser';
$L['pagemassedit_col_updated']   = 'Modified';
$L['pagemassedit_col_delete']    = 'Delete';

// ========================
// PLUGIN SETTINGS (ADMIN)
// ========================
$L['cfg_perpage']              = 'Pages per page/list';
$L['cfg_perpage_hint']         = 'Number of items per page in mass edit list';
$L['cfg_show_id']              = 'Show ID column';
$L['cfg_show_id_hint']         = 'Toggles visibility of the page ID column';
$L['cfg_show_title']           = 'Show Title column';
$L['cfg_show_title_hint']      = 'Toggles visibility of the Title column';
$L['cfg_show_alias']           = 'Show Alias column';
$L['cfg_show_alias_hint']      = 'Toggles visibility of the Alias column';
$L['cfg_show_metatitle']       = 'Show Meta Title column';
$L['cfg_show_metatitle_hint']  = 'Toggles visibility of the Meta Title column';
$L['cfg_show_metadesc']        = 'Show Meta Description column';
$L['cfg_show_metadesc_hint']   = 'Toggles visibility of the Meta Description column';
$L['cfg_show_keywords']        = 'Show Keywords column';
$L['cfg_show_keywords_hint']   = 'Toggles visibility of the Keywords column';
$L['cfg_show_author']          = 'Show Author column';
$L['cfg_show_author_hint']     = 'Toggles visibility of the Author column';
$L['cfg_show_cat']             = 'Show Category column';
$L['cfg_show_cat_hint']        = 'Toggles visibility of the Category column';
$L['cfg_show_state']           = 'Show Status column';
$L['cfg_show_state_hint']      = 'Toggles visibility of the Status column';
$L['cfg_show_begin']           = 'Show Begin Date column';
$L['cfg_show_begin_hint']      = 'Toggles visibility of the Begin Date column';
$L['cfg_show_expire']          = 'Show Expire Date column';
$L['cfg_show_expire_hint']     = 'Toggles visibility of the Expire Date column';
$L['cfg_show_file']            = 'Show File column';
$L['cfg_show_file_hint']       = 'Toggles visibility of the File column';
$L['cfg_show_url']             = 'Show URL column';
$L['cfg_show_url_hint']        = 'Toggles visibility of the URL column';
$L['cfg_show_parser']          = 'Show Parser column';
$L['cfg_show_parser_hint']     = 'Toggles visibility of the Parser column';
$L['cfg_show_updated']         = 'Show Modified column';
$L['cfg_show_updated_hint']    = 'Toggles visibility of the Modified column';
$L['cfg_show_delete']          = 'Show Delete column';
$L['cfg_show_delete_hint']     = 'Toggles visibility of the Delete column';
$L['cfg_show_extrafields']     = 'Show extra fields';
$L['cfg_show_extrafields_hint']= 'Toggles visibility of extra fields columns';
$L['cfg_blacklist_cats']      = 'Category blacklist';
$L['cfg_blacklist_cats_hint'] = 'Comma-separated category codes to hide from category selection dropdowns';
