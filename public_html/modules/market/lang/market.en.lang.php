<?php
/**
 * English Language File for the Market PRO Module for CMF Cotonti, PHP v.8.5+, MySQL v.8.4
 *
 * All text strings used by the Market PRO module in the Cotonti interface:
 * - module name and description (info_name, info_desc, info_notes)
 * - settings in the admin panel (cfg_…)
 * - hints for fields (cfg_…_hint)
 * - user and administrator interface strings
 * - plural forms ($Ls)
 *
 * Filename: modules/market/lang/market.en.lang.php
 *
 * Source and updates   https://github.com/webitproff/marketpro-cotonti
 * ReadMeMore:          https://abuyfile.com/ru/market/cotonti/plugs/marketpro
 * Support:             https://abuyfile.com/ru/forums/cotonti/custom/marketpro
 *
 * Date: Oct 28, 2026
 *
 * @package market
 * @version 5.7.9
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/marketpro-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');


// ========================
// ИНФОРМАЦИЯ О МОДУЛЕ (АДМИНКА)
// ========================
$L['info_name']  = 'Market PRO';
$L['info_desc']  = 'Online store module that can work with a single seller or as a marketplace with vendor showcases.';
$L['info_notes'] = 'Learn more: <a href="https://abuyfile.com/ru/market/cotonti/plugs/marketpro" target="_blank">documentation and links to it</a>.';

$L['market_title']       = $L['info_name']; // backwards compatibility for old extentions
$L['market_desc']        = $L['info_desc']; // backwards compatibility for old extentions

$L['Market']       = $L['info_name']; // backwards compatibility for old extentions
$L['market']       = $L['info_name']; // backwards compatibility for old extentions


/* 
 * ======================================================
 * ► НАЧАЛО ◄
 * ------------------------------------------------------
 * НАСТРОЙКИ МОДУЛЯ (КОНФИГУРАЦИЯ)
 * ======================================================
*/
// =========================================
// BEGIN COT EXT CONFIG
// =========================================
$L['cfg_marketlist_default_title'] = 'Default store title';
$L['cfg_marketlist_default_title_hint'] = 'Store title shown when no category or product is selected';

$L['cfg_marketlist_default_desc'] = 'Default store description';
$L['cfg_marketlist_default_desc_hint'] = 'Store description shown when no category or product is selected';

// --- Валюта и курсы ---
$L['cfg_market_currency'] = '<strong>Base currency</strong> - Default value unit';
$L['cfg_market_currency_hint'] = 'Usually this is the national currency of your country. The name of such local currency can be written in full or abbreviated. Affects only the public visibility of the product price in the specified unit of value. Values of such price (integer) are entered in the field <code>fieldmrkt_costdflt</code> of the module table.';

$L['cfg_market_for_rate_base_currency_cost_usd'] = 'Hard currency for rate calculation (e.g. USD)';
$L['cfg_market_for_rate_base_currency_cost_usd_hint'] = 'International currency used to calculate the product price in the base currency. Suppose you sell a product in local currency, but the supplier ships the product only against payment in US dollars';

$L['cfg_market_rate_value_fieldmrkt_costdflt_to_cost_usd'] = 'Base currency rate to hard currency';
$L['cfg_market_rate_value_fieldmrkt_costdflt_to_cost_usd_hint'] = 'The rate value of your local currency to the international one. For example, the local currency is bitcoin (BTC) and we calculate how much local currency is needed to buy 1 US dollar. Currently this is about 0.000012, but as a separator we use a dot, not a comma (0.000012). <br><a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=EUR" target="_blank"><strong>Current world currency rates</strong></a>. Insert the value of your currency';

// --- Код валюты Schema.org ---
$L['cfg_market_currency_schema_org']        = 'Schema.org currency code';
$L['cfg_market_currency_schema_org_hint']   = 'ISO 4217 currency code for Schema.org microdata.';
$L['cfg_market_currency_schema_org_params'] = [
    'USD' => 'USD — US Dollar',
    'EUR' => 'EUR — Euro',
    'RUB' => 'RUB — Russian Ruble',
    'UAH' => 'UAH — Ukrainian Hryvnia',
    'KZT' => 'KZT — Kazakhstani Tenge',
    'BYN' => 'BYN — Belarusian Ruble',
    'UZS' => 'UZS — Uzbek Sum',
    'KGS' => 'KGS — Kyrgyzstani Som',
    'TJS' => 'TJS — Tajikistani Somoni',
    'TMT' => 'TMT — Turkmenistani Manat',
    'AZN' => 'AZN — Azerbaijani Manat',
    'AMD' => 'AMD — Armenian Dram',
    'MDL' => 'MDL — Moldovan Leu',
    'JPY' => 'JPY — Japanese Yen',
    'CNY' => 'CNY — Chinese Yuan',
    'BTC' => 'BTC — Bitcoin',
];

// --- Категории и отображение ---
$L['cfg_marketmaxlistsperpage'] = 'Max categories per page';
$L['cfg_marketmaxlistsperpage_hint'] = 'Number of categories displayed on one list page';

$L['cfg_marketmaxlistsperpageadmin'] = 'Max items per page in admin panel';
$L['cfg_marketmaxlistsperpageadmin_hint'] = 'Number of records on a product list page in the administrative panel';

$L['cfg_marketblacktreecatspage'] = 'Category blacklist';
$L['cfg_marketblacktreecatspage_hint'] = 'Category codes excluded from the category tree on pages (e.g.: system, unvalidated)';

// --- Сортировка и структура ---
$L['cfg_market_main_order'] = 'Main sorting (home page)';
$L['cfg_market_main_order_hint'] = 'Field and direction of product sorting on the store home page';

// --- Основные настройки ---
$L['cfg_marketmarkup'] = 'Enable markup in description';
$L['cfg_marketmarkup_hint'] = 'Whether to use the visual text editor in the product description. For example: HTML or BBCode';

$L['cfg_marketparser'] = 'Description parser';
$L['cfg_marketparser_hint'] = 'Choose the parser for processing the product description (e.g. BBCode, HTML, etc.). If HTML is available — select it.';

$L['cfg_marketcount_admin'] = 'Count administrator visits';
$L['cfg_marketcount_admin_hint'] = 'Include administrator visits in site visit statistics';

$L['cfg_marketautovalidate'] = 'Automatic product approval';
$L['cfg_marketautovalidate_hint'] = 'Automatically approve publication of products created by a user with section administration rights';

$L['cfg_market_tree_custom_css'] = 'Include category tree styles from the Market module';
$L['cfg_market_tree_custom_css_hint'] = 'Includes the file <strong>modules/market/css/marketTreeStyles.css</strong> which contains the primary styles for displaying module structure categories in various locations. For customization it is recommended to copy the styles and move them to your theme stylesheet and disable this option.';

$L['cfg_market_select2_custom_css'] = 'Include custom Select2 styles from the Market module';
$L['cfg_market_select2_custom_css_hint'] = 'Includes the file <strong>modules/market/css/marketSelect2CustomStyles.css</strong> which contains styles for customizing the Select2 library used to output categories in various locations. It is recommended to move the styles to the theme stylesheet and disable this option.';

$L['cfg_market_select2_custom_js'] = 'Include custom Select2 scripts from the Market module';
$L['cfg_market_select2_custom_js_hint'] = 'Includes the file <strong>modules/market/js/marketSelect2CustomJS.js</strong> which contains scripts for customizing the Select2 library used to output categories in various locations. It is recommended to move these scripts to a separate scripts file in your theme folder and disable this option.';
// =========================================
// END COT EXT CONFIG
// =========================================

// =========================================
// BEGIN COT EXT CONFIG STRUCTURE
// =========================================
$L['cfg_marketorder'] = 'Sorting field';
$L['cfg_marketorder_hint'] = 'Field by which products are sorted in a category';
$L['cfg_marketorder_params'] = [];

$L['cfg_marketway'] = 'Sorting direction';
$L['cfg_marketway_hint'] = 'Sorting direction: ascending or descending';
$L['cfg_marketway_params'] = [$L['Ascending'], $L['Descending']];

$L['cfg_maxrowsperpage'] = 'Max items per list page';
$L['cfg_maxrowsperpage_hint'] = 'Number of products displayed on one list page';

$L['cfg_markettruncatetext'] = 'Limit text size in product lists';
$L['cfg_markettruncatetext_hint'] = '0 to disable';

$L['cfg_marketallowemptytext'] = 'Allow empty product description';
$L['cfg_marketallowemptytext_hint'] = 'Allow publishing products without description';

// --- SEO по умолчанию ---
$L['cfg_marketmetatitle'] = 'Meta title';
$L['cfg_marketmetatitle_hint'] = 'Default title meta tag for store pages';

$L['cfg_marketmetadesc'] = 'Meta description';
$L['cfg_marketmetadesc_hint'] = 'Default description meta tag for store pages';

// --- Настройки в категориях (STRUCTURE) ---
$L['cfg_marketmaxlistsperpageincat'] = 'Max subcategories per category page';
$L['cfg_marketmaxlistsperpageincat_hint'] = 'Number of subcategories displayed on a page inside a category';

$L['cfg_marketkeywords'] = 'Keywords';
$L['cfg_marketkeywords_hint'] = 'Default keywords meta tag for store pages';

// --- Дубликат настройки, необходимый для категорий ---
$L['cfg_marketmaxlistsperpage'] = 'Max categories per page'; // duplicated in STRUCTURE section market.setup.php. It necessary for categories
// =========================================
// END COT EXT CONFIG STRUCTURE
// =========================================

/* 
 * ======================================================
 * НАСТРОЙКИ МОДУЛЯ (КОНФИГУРАЦИЯ)
 * ------------------------------------------------------
 * ► КОНЕЦ ◄
 * ======================================================
*/

// ========================
// ОСНОВНЫЕ СТРОКИ ИНТЕРФЕЙСА
// ========================
$L['market_title_general'] = 'Market';
$L['market_title_in_links'] = 'Market showcases';
$L['market_seller_vendors_title'] = 'Showcases and Vendors';
$L['market_categories'] = 'Market categories';


// ========================
// АДМИН-ПАНЕЛЬ MARKET: ЛОКАЛИЗАЦИЯ ШАБЛОНА market.admin.tpl
// ========================
$L['adm_market_admin_title'] = '' . $L['market_title'] . ' - administration';
$L['adm_market_admin_title_hint'] = 'Product management: quick view, delete, approve and other moderation functions. Search helps to quickly find a product by code (SKU) or keyword. Filter by category and publication status, sorting by various directions, including module extrafields.';

$L['adm_market_configuration'] = 'Configuration';
$L['adm_market_configuration_title_hint'] = 'Module settings ' . $L['market_title'] . '';

$L['adm_market_categories'] = 'Categories';
$L['adm_market_categories_title_hint'] = 'Edit product category structure';

$L['adm_market_extrafields'] = 'Extrafields';
$L['adm_market_extrafields_title_hint'] = 'Extrafields — add forms for your own data';

$L['adm_market_search'] = 'Search';
$L['adm_market_category'] = 'Category';
$L['adm_market_select_filter_options'] = 'Filter options';
$L['adm_market_select_status_publication'] = 'Select publication status';
$L['adm_market_sort'] = 'Sort';
$L['adm_market_select_filter_sorting_direction'] = 'Sorting direction';
$L['adm_market_filter'] = 'Filter';
$L['adm_market_prune'] = 'Reset';
$L['adm_market_id'] = 'ID';
$L['adm_market_status'] = 'Status';
$L['adm_market_title'] = 'Title';
$L['adm_market_action'] = 'Action';
$L['adm_market_validate'] = 'Approve';
$L['adm_market_delete'] = 'Delete';
$L['adm_market_open'] = 'Open';
$L['adm_market_edit'] = 'Edit';
$L['adm_market_none'] = 'None';
$L['adm_market_total'] = 'Total';
$L['adm_market_onpage'] = 'On page';
$L['adm_market_text'] = 'Text';

// ========================
// АДМИН-ПАНЕЛЬ: СТАТУСЫ, СПРАВКА, ФАЙЛЫ
// ========================
$L['adm_lang_market_valqueue'] = 'In the approval queue';
$L['adm_lang_market_validated'] = 'Approved';
$L['adm_lang_market_expired'] = 'Expired';
$L['adm_lang_market_structure'] = 'Product structure (categories)';
$L['adm_lang_market_sort'] = 'Sort';
$L['adm_lang_market_sortingorder'] = 'Default sorting order in a category';
$L['adm_lang_market_showall'] = 'Show all';
$L['adm_lang_market_help_market'] = 'Help and support line from the localization file and global for admin panel in admin.main.php <code>\'ADMIN_HELP\' => $adminHelp </code> Products of the «system» category are not shown in lists and are standalone records';
$L['adm_lang_market_fileyesno'] = 'File (yes/no)';
$L['adm_lang_market_fileurl'] = 'File URL';
$L['adm_lang_market_filecount'] = 'Download count';
$L['adm_lang_market_filesize'] = 'File size';

// ========================
// ВИДЖЕТ СТАТИСТИКИ (главная админки)
// ========================
$L['market_stats_activity'] = 'Activity';
$L['market_stats_today']    = 'Today';
$L['market_stats_week']     = 'Last 7 days';
$L['market_stats_month']    = 'Last 30 days';
$L['market_stats_latest']   = 'Latest products';
$L['market_stats_top_cats'] = 'Top categories';
$L['market_stats_top_viewed'] = 'Top viewed';

// ========================
// МАССОВЫЕ ДЕЙСТВИЯ И AJAX-ЗАГРУЗКА
// ========================
$L['market_adm_select_all'] = 'Select all';
$L['market_adm_deselect_all'] = 'Deselect all';

// ========================
// ФОРМЫ: ДОБАВЛЕНИЕ И РЕДАКТИРОВАНИЕ ТОВАРА
// ========================
$L['market_form_add_item_title'] = 'Creating a product card';
$L['market_form_add_item_subtitle'] = 'Fill in at least the required &#128681; fields and save the form data. When editing the product you will be able to fill in the rest.';
$L['market_form_item_edit_title'] = 'Editing product properties';
$L['market_form_item_edit_subtitle'] = 'Change and fill in the required fields and save the form data';
$L['market_form_parser'] = 'Markup (parser)';
$L['market_form_parser_hint'] = 'Visual text editor, if configured. If <code>HTML</code> is available for selection — always select it';
$L['market_form_text_full'] = 'Product description';
$L['market_form_text_full_hint'] = 'No links, spam or junk';
$L['market_form_date_now'] = 'Update product date';
$L['market_form_meta_title'] = 'Meta title';
$L['market_form_meta_title_hint'] = 'Title in the browser tab. Up to 70 characters.';
$L['market_form_meta_desc'] = 'Meta description';
$L['market_form_meta_desc_hint'] = 'Explain to search engines what this product is. Up to 155 characters.';
$L['market_form_category'] = 'Product category';
$L['market_form_category_hint'] = 'Select the showcase structure section that best matches your product by its characteristics, qualities and properties';
$L['market_form_meta_h1'] = 'SEO heading H1';
$L['market_form_meta_h1_hint'] = 'Main and user-visible page heading. Used to display on the product card page instead of the regular heading/title';
$L['market_form_owner'] = 'Product owner';
$L['market_form_owner_hint'] = 'Also the seller. Acts as the publication author and owner of the product card page on the site';
$L['market_form_item_title'] = 'Product title';
$L['market_form_item_title_hint'] = 'Regular product title visible in lists, orders, etc.';
$L['market_form_item_desc'] = 'Introductory description';
$L['market_form_item_desc_hint'] = 'Short introductory product description visible in lists under the product name';
$L['market_form_item_alias'] = 'SEF alias';
$L['market_form_item_alias_hint'] = 'Unique alias as part of the overall product link. Enter in Latin letters and without special characters.';
$L['market_form_item_cost_usd'] = 'Price in USD';
$L['market_form_item_cost_usd_hint'] = 'Optional. Needed if prices in price lists are in dollars. Enter the price in USD, it is automatically converted and shows the price in the site currency at the current rate. Copy this value and paste it into the product price field in the local (base) currency of your showcase.';
$L['market_form_item_fieldmrkt_costdflt']  = 'Price/value in base currency';
$L['market_form_item_price_base_after_rate']          = 'Price at current rate';

$L['market_form_item_pcod']               = 'Code/SKU';
$L['market_form_item_pcod_hint']          = 'Your product code for quick site search. Usually used when filling products based on your suppliers\' price lists';
$L['market_form_extrafield']               = 'Extrafields.';
$L['market_form_extrafield_not_found']     = 'Extrafields for the Market module have not been created yet.';
$L['market_form_extrafield_link'] = 
    'Edit' .
    '<a href="' . Cot::$cfg['mainurl'] . '/' . cot_url('admin', 'm=extrafields&n=' . Cot::$db_x . 'market', '', true) . '" target="_blank">' .
    '<strong> ' . $L['Extrafields'] . ' </strong></a>.';

$L['market_form_extrafield_hint']          = 'Extrafields are your additional custom fields for your product, allowing you to enter and display any information of various types. If there are more than a few, it is recommended to use a separate <a href="https://github.com/webitproff/xtradbrowmarket-cotonti" target="_blank">Extrafields Market Custom i18n</a> plugin.';

$L['market_goto_add_new_item_title'] = 'Add product';
$L['market_goto_add_new_item_title_hint'] = 'Page with the new product creation form';

$L['market_goto_edit_item_title'] = 'Edit product';
$L['market_goto_edit_item_title_hint'] = 'Explanation about Edit product (placeholder)';
// Заголовки вкладок формы редактирования товара Market
$L['market_marketForm_tab_main_required_title'] = 'Главное и обязательное';
$L['market_marketForm_tab_meta_seo_title']      = 'Meta & SEO';
$L['market_marketForm_tab_price_title']         = 'Цена';
$L['market_marketForm_tab_pictures_title']      = 'Изображения и файлы';
$L['market_marketForm_tab_filter_title']        = 'Фильтр';
$L['market_marketForm_tab_extra_title']         = 'Экстраполя';
$L['market_marketForm_tab_dates_title']         = 'Даты и автор';
$L['market_marketForm_tab_featured_title']      = 'Рекомендуемые';
$L['market_marketForm_tab_other_title']         = 'Другое';

// ========================
// ОШИБКИ, ПОДТВЕРЖДЕНИЯ И УВЕДОМЛЕНИЯ
// ========================
$L['market_aliascharacters'] = 'Use of characters "+", "/", "?", "%", "#", "&" in aliases is not allowed';
$L['market_catmissing'] = 'Category code is missing';
$L['market_clone'] = 'Clone product';
$L['market_confirm_delete'] = 'Are you sure you want to delete this product?';
$L['market_confirm_validate'] = 'Do you want to approve this product?';
$L['market_confirm_unvalidate'] = 'Are you sure you want to move this product to the approval queue?';

$L['market_deleted'] = 'Product deleted';
$L['market_deletedToTrash'] = 'Product moved to trash';
$L['market_drafts'] = 'Drafts';
$L['market_drafts_desc'] = 'Products saved as drafts';
$L['market_notavailable'] = 'Product will be published in';
$L['market_textmissing'] = 'Product description must not be empty';
$L['market_titletooshort'] = 'Title is too short or missing';
$L['market_validation'] = 'Awaiting approval';
$L['market_validation_desc'] = 'Your products that have not yet been approved by the administrator';
$L['market_savedasdraft'] = 'Product saved as draft';
$L['market_formhint'] = 'After filling out the form the product will be placed in the approval queue and will be hidden until approved by the administrator.';
$L['market_form_delete_only_by_admin'] = 'Некоторые товары могут быть основанием для уже созданных сущностей, например заказ, покупка, задание исполнителю. Поэтому для удаления товара безвозвратно нужно написать администратору или в поддержку.';
// Текст ошибки: попытка изменить/удалить товар администратора не-админом
$L['market_action_forbidden_owner_admin'] = 'You are not allowed to perform this action on an administrator\'s product';

// ========================
// УПРАВЛЕНИЕ ТОВАРОМ (ДЕЙСТВИЯ)
// ========================
$L['market_pageid'] = 'Product ID';
$L['market_deletepage'] = 'Delete product';

$L['market_preview'] = 'Preview';
$L['market_preview_notice'] = 'This is a preview. Changes are saved as a draft.';
$L['market_publish'] = 'Publish';
$L['market_edit'] = 'Edit';

// ========================
// СТАТУСЫ ТОВАРОВ
// ========================
$L['market_status_draft'] = 'Draft';
$L['market_status_pending'] = 'Pending review';
$L['market_status_approved'] = 'Approved';
$L['market_status_published'] = 'Published';
$L['market_status_expired'] = 'Outdated';

// ========================
// СПИСКИ И ОБЩЕЕ
// ========================
$L['market_linesperpage'] = 'Records per page';
$L['market_linesinthissection'] = 'Records in section';
$L['market_date_published'] = 'Date published';
$L['market_latest_update'] = 'Updated';
$L['market_all_items'] = 'All products';
$L['market_all_items_desc'] = 'All available store products';
$L['market_contentAuthor'] = 'Product posted by';
$L['market_seller'] = 'Product seller';
$L['market_seller_profile_page'] = 'Public profile';
$L['market_seller_profile_page_hint'] = 'Open the public page of the user who is the seller of this product or provider of the service';
$L['market_catalog'] = 'Catalog';
$L['market_price'] = 'Price';
$L['market_price_international'] = 'Price in international currency (for conversion)';
$L['market_price_base']          = 'Price/value in base currency';
$L['market_price_converted_label'] = $L['market_price_base'];
$L['market_go_to_catalog'] = 'Go to products';
$L['market_no_products'] = 'No products';
$L['market_catEmpty'] = 'No products in the category yet';

// ========================
// СКЛОНЕНИЯ (МНОЖЕСТВЕННЫЕ ФОРМЫ)
// ========================
$Ls['pages'] = "product,products,products";
$Ls['unvalidated_market'] = "unapproved product,unapproved products,unapproved products";
$Ls['market_in_drafts'] = "draft product,draft products,draft products";

// ========================
// ЛИЧНЫЙ КАБИНЕТ И КАТАЛОГ
// ========================
$L['market_myproducts'] = 'My products';

// ========================
// ПУБЛИЧНЫЙ ПРОФИЛЬ И ТОВАРЫ ПОЛЬЗОВАТЕЛЯ
// --- Строки из market.userdetails.php ---
// ========================
$L['market_users_products'] = 'User products';
$L['market_load_more'] = 'Load more (page %d of %d)';
$L['market_loading'] = '<i class="fa fa-spinner fa-spin"></i> Loading...';
$L['market_load_error'] = 'Loading error. Please try again.';

// ========================
// ФАЙЛЫ И ЗАГРУЗКИ
// ========================
$L['File'] = 'File';
$L['extf_onserver'] = 'on the server';
$L['extf_replacefile'] = 'Replace file';
$L['extf_choosefile'] = 'Choose file';
$L['extf_deletefile'] = 'Delete current file';
$L['extf_deletehint'] = 'check the box and apply changes';

// ========================
// РЕЗУЛЬТАТЫ ПОИСКА
// ========================
$Ls['market_declen_items_sq_found'] = "product,products,products";
$L['market_search_found'] = 'Total found <span class="badge rounded-pill bg-primary bg-opacity-10 text-dark"> %1$s </span>, on this page: %2$s for query: <span class="badge rounded-pill bg-success"> %3$s </span>';
$L['market_search_none'] = 'Nothing found for query %1$s';
$L['market_search_in_title']              = 'Search only in titles';
$L['market_search_in_title_and_descr']    = 'Search in titles and descriptions';
$L['market_search_in_pcod']               = 'Search by product code';


$L['market_searchResetFilter'] = 'Reset filter';
$L['market_searchStartSearch'] = 'Start search';

// ========================
// MAKET.MAIN | КАРТОЧКА ТОВАРА
// ========================
$L['market_get_by_id_as_recommend'] = 'Customers often order together with this product';

// ========================
// ПРОЧИЕ ЭЛЕМЕНТЫ ИНТЕРФЕЙСА
// ========================
$L['market_read_more'] = 'Read more';
$L['market_collapse']  = 'Collapse';

// ========================
// VENDOR
// ========================
$L['market_vendors_title'] = 'Vendors';
$L['market_vendors_total'] = 'Total vendors';
$L['market_vendors_sort_title'] = 'Sort by';
$L['market_vendors_sort_last_item'] = 'By latest product';
$L['market_vendors_sort_items_count'] = 'By product count';
$L['market_vendors_sort_username'] = 'By name';
$L['market_vendors_sort_regdate'] = 'By registration date';
$L['market_vendors_sort_last_seen'] = 'By last activity';
$L['market_vendors_items'] = 'products';
$L['market_vendors_categories'] = 'categories';
$L['market_vendors_registered'] = 'Registered';
$L['market_vendors_goto_showcase'] = 'Showcase';
$L['market_vendors_profile'] = 'Profile';
$L['market_vendors_empty'] = 'No vendors found yet';
$L['market_vendor_page_title'] = 'Vendor showcase %s';
$L['market_vendor_page_title_h1'] = 'vendor showcase on the site';
$L['market_vendor_products'] = 'Products';
$L['market_vendor_categories'] = 'Categories';
$L['market_vendor_registered'] = 'Registration date';
$L['market_vendor_categories_of'] = 'Vendor categories';
$L['market_vendor_no_categories'] = 'The vendor has no categories yet';
$L['market_vendor_empty'] = 'The vendor has no products yet';
$L['market_vendor_profile_link'] = 'profile';
$L['market_owner_vendor_link'] = 'Vendor showcase';
$L['market_vendors_search_username'] = 'Enter vendor username';

// Custom localization file for Cotonti using via function cot_langfile_custom() in system/functions.custom.php
// include File from Path: modules/market/lang/market.custom.ru.lang.php
// How it works:  https://github.com/webitproff/functions.custom.php-cotonti
// How it works:  https://abuyfile.com/ru/cotonti/reading/rukovodstvo-po-polzovatelskim-funkciyam-cotonti
if (function_exists('cot_langfile_custom')) {
    cot_langfile_custom('market', 'module');
}