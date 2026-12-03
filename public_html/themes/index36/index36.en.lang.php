<?php
/** 
 * Index36 - Theme for Cotonti
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4 
 * File: index36.en.lang.php 
 * Placement: /themes/index36/index36.en.lang.php 
 * Description: Languages Skin Strings - User localization file of the theme for the English interface 
 * Created: 01 Feb 2026  
 * Updated: 30 Nov 2026 
 * Source code: https://github.com/webitproff/index36-cotonti-theme
 * Support & Help: https://abuyfile.com/ru/forums/cotonti/original/skins/index36
 * 
 * @package index36 
 * @version 2.2.1  
 * @author webitproff 
 * @copyright (c) 2026 webitproff | https://github.com/webitproff 
 * @license BSD (Free using and distribution with saving copyrights)   
 */ 


defined('COT_CODE') or die('Wrong URL.');

/**
 * override the configuration setup of what we have in the admin panel
 * Site Management / Configuration / Titles and meta tags 
*/
// global $cfg;
$useCfgFromLang = true; // use configuration values from the localization file
if ($useCfgFromLang === true) {
    // Title (Site name)
    Cot::$cfg['maintitle'] = 'Site title from index36.en.lang.php';
    // Subtitle (Site description)
    Cot::$cfg['subtitle'] = 'Site description from index36.en.lang.php';
	// $cfg['market']['title'] = '';
	// $cfg['market']['description'] = '';
}


// USERS groups localization title
if (isset($cot_groups['7']['name']) && is_array($cot_groups)) {
	$cot_groups['7']['name'] = 'Customers and members';
}

if (isset($cot_groups['4']['name']) && is_array($cot_groups)) {
	$cot_groups['4']['name'] = 'Specialists';
}
// PAGE structure localization title
if (isset($structure['page']['news']) && is_array($structure['page']['news'])) {
    $structure['page']['news']['title'] = 'Project news';
    $structure['page']['news']['desc'] = 'This is the description of the news category for the English site localization in the theme file';
}
if (isset($structure['page']['articles']) && is_array($structure['page']['articles'])) {
    $structure['page']['articles']['title'] = 'Project articles';
    $structure['page']['articles']['desc'] = 'This is the description of the articles category for the English site localization in the theme file';
}

// Load strings ONLY on the main page (index)
// The main page is defined as: ?e=index  OR absence of the e parameter
// $ext = $_GET['e'] ?? 'index'; or $ext = Cot::$env['ext'] ?? 'index';
$ext = Cot::$env['ext'] ?? 'index';
if ($ext === 'index') {
    $L['Index36_indexWeCanHelp'] = 'How can we help you?';
    $L['Index36_indexPopularSearched'] = 'Popular searches';
	
    /* Popular queries for the search area selector.
       Five per area: market / page / forums / comments. */

    // Market
    $L['Index36_indexPopularMarketRQ1']   = 'Freelance';
    $L['Index36_indexPopularMarketRQ2']   = 'HybridAuth';
    $L['Index36_indexPopularMarketRQ3']   = 'Filter';
    $L['Index36_indexPopularMarketRQ4']   = 'Theme';
    $L['Index36_indexPopularMarketRQ5']   = 'services';

    // Articles and pages
    $L['Index36_indexPopularPageRQ1']     = 'Guide';
    $L['Index36_indexPopularPageRQ2']     = 'Hook';
    $L['Index36_indexPopularPageRQ3']     = 'TPL';
    $L['Index36_indexPopularPageRQ4']     = 'Cotonti';
    $L['Index36_indexPopularPageRQ5']     = 'Templates';

    // Forums
    $L['Index36_indexPopularForumsRQ1']   = 'Cotonti';
    $L['Index36_indexPopularForumsRQ2']   = 'PHP 8.5';
    $L['Index36_indexPopularForumsRQ3']   = 'Tags';
    $L['Index36_indexPopularForumsRQ4']   = 'Need help';
    $L['Index36_indexPopularForumsRQ5']   = 'Error';

    // Comments
    $L['Index36_indexPopularCommentsRQ1'] = 'Thanks';
    $L['Index36_indexPopularCommentsRQ2'] = 'Question';
    $L['Index36_indexPopularCommentsRQ3'] = 'Bug';
    $L['Index36_indexPopularCommentsRQ4'] = 'Solution';
    $L['Index36_indexPopularCommentsRQ5'] = 'Please advise';
	
    // Product reviews
    $L['Index36_indexPopularReviewsRQ1'] = 'Thanks';
    $L['Index36_indexPopularReviewsRQ2'] = 'Recommend';
    $L['Index36_indexPopularReviewsRQ3'] = 'Deception';
    $L['Index36_indexPopularReviewsRQ4'] = 'Does not work';
    $L['Index36_indexPopularReviewsRQ5'] = 'Defect';
	
    $L['Index36_indexGetStart'] = 'First introduction to Cotonti';
    $L['Index36_indexGtStQ1'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  What is Cotonti?';
    $L['Index36_indexGtStA1'] = 'It is the foundation on which a developer can build various CMS, from a business card site to a social network';
    $L['Index36_indexGtStQ2'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  What can Cotonti do?';
    $L['Index36_indexGtStA2'] = '<p>To illustrate, imagine a tuned, upgraded car rolling out of a garage after reconstruction and modernization, and this is your car.</p>
    <p>And a couple of months ago, you drove the car straight off the assembly line, or even a pile of scrap metal. </p>';
    $L['Index36_indexGtStQ3'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  Who is Cotonti for?';
    $L['Index36_indexGtStA3'] = '<p>If we look at the development stage - then primarily for PHP website developers. </p><p>If we look at the administration stage, as a ready-made site - anyone who can master a smartphone will figure it out.</p>';
    $L['Index36_indexGtStQ4'] = '<i class="fa-regular fa-star fa-xl me-3"></i>  What if I am a newbie?';
    $L['Index36_indexGtStA4'] = '<p>There is an entry threshold, at least in the form of the ability to read the simplest code of a few lines.</p><p>You can learn quite quickly and independently, using the documentation and asking questions on the forum.</p>';

    $L['Index36_indexDownApp'] = 'Cotonti - download applications';
    $L['Index36_indexDwnApQ1'] = '<i class="fa-solid fa-compact-disc fa-xl me-3"></i> Installation package on GitHub';
    $L['Index36_indexDwnApA1'] = '<p>The current Cotonti source code is always <a href="https://github.com/Cotonti/Cotonti" target="_blank" class="badge rounded border bg-warning border-dark fw-bold text-dark link-light" title="Download the Cotonti CMS/CMF installation archive">available at the link</a></p>';
    $L['Index36_indexDwnApQ2'] = '<i class="fa-solid fa-puzzle-piece fa-xl me-3"></i> Download modules and plugins';
    $L['Index36_indexDwnApA2'] = '<p>Visit the <a href="https://abuyfile.com/ru/market" target="_blank" class="fw-bold" title="marketplace of extensions and theme templates for Cotonti CMS/CMF">marketplace of extensions and theme templates</a> of the site for CMF Cotonti.</p>
    <p>You can get acquainted with each one, download for free or order paid rework of the application specifically for your needs.</p>';
    $L['Index36_indexDwnApQ3'] = '<i class="fa-solid fa-battery-three-quarters fa-xl me-3"></i> Repository of free developments';
    $L['Index36_indexDwnApA3'] = 'Plugins and modules, site templates and their current source code are collected in repositories on <a href="https://github.com/webitproff?tab=repositories" target="_blank" class="fw-bold" title="Download plugins and modules, templates and scripts for Cotonti CMF">GitHub</a></p>';
    $L['Index36_indexDwnApQ4'] = '<i class="fa-solid fa-headset fa-xl me-3"></i> Cotonti user support';
    $L['Index36_indexDwnApA4'] = '<p>They will definitely help you, and for free. You just need to take the trouble to compose a substantive and thorough question in order to ask it  <a href="https://abuyfile.com/ru/forums/cotonti" target="_blank" class="fw-bold" title="user support forum and help with Cotonti">on the community forum on our site!</a></p>';
    $L['Index36_indexDwnApQ5'] = '<i class="fa-solid fa-book-atlas fa-xl me-3"></i> User guide and documentation for Cotonti CMF';
    $L['Index36_indexDwnApA5'] = '<p><i class="fa-solid fa-building-circle-arrow-right fa-xl me-3 text-success"></i>User-maintained up-to-date documentation <a href="https://abuyfile.com/ru/cotonti" target="_blank" class="fw-bold" title="Cotonti documentation"> on the site of private developers and enthusiasts who actively support Cotonti!</a></p><hr><i class="fa-solid fa-building-flag fa-xl me-3"></i><p>Official documentation <a href="https://www.cotonti.com/docs/" target="_blank" class="fw-bold" title="forum and documentation of the official Cotonti"> on the official site from the first developers</a>, who are in no way connected with the current team!</p>';
}
$L['Index36_BackToTop'] = 'Back to top';
/* Mega menu in header.tpl */

$L['Index36_nav_more_btn'] = '"More"';

$L['Index36_mega_col_tools_title']    = 'Quick access';
$L['Index36_item_search_title']       = 'Search';
$L['Index36_item_search_desc']        = 'Search by keywords in site sections';
$L['Index36_item_market_title']       = 'Market';
$L['Index36_item_market_desc']        = 'Products, showcases, sellers';
$L['Index36_item_market_title']       = 'Market';
$L['Index36_item_market_desc']        = 'Products, showcases, sellers';
$L['Index36_item_forums_title']       = 'Forums';
$L['Index36_item_forums_desc']        = 'Popular and current discussion topics';


$L['Index36_title_buyers'] = '"For buyers"';
$L['Index36_item_discounts_title'] = 'Discounts and promotions';
$L['Index36_item_discounts_desc'] = 'Special offers';
$L['Index36_item_delivery_title'] = 'Delivery and payment';
$L['Index36_item_delivery_desc'] = 'Methods and terms';
$L['Index36_item_guarantees_title'] = 'Guarantees';
$L['Index36_item_guarantees_desc'] = 'Returns and quality';

$L['Index36_title_company'] = '"Company"';
$L['Index36_item_about_title'] = 'About us';
$L['Index36_item_about_desc'] = 'Our history';
$L['Index36_item_blog_title'] = 'Blog';
$L['Index36_item_blog_desc'] = 'News and articles';
$L['Index36_item_partners_title'] = 'For partners';
$L['Index36_item_partners_desc'] = 'Cooperation';

$L['Index36_aside_badge'] = '"Recommended" — badge';
$L['Index36_aside_title'] = '"Popular right now"';
$L['Index36_aside_text'] = 'Short invitation text — 1–2 lines about the section the button below leads to.';
$L['Index36_aside_btn'] = 'Open';

$L['Index36_Username'] = 'User nickname';  
$L['Index36_Account'] = 'Account';
$L['Index36_passkey'] = 'User password';
$L['Index36_passCurrent'] = 'Current password';
$L['Index36_passNew'] = 'New password';
$L['Index36_passNewRepeat'] = 'New password again';
$L['Index36_emailCurrentOnly'] = 'Email (for confirmation)';
$L['Index36_emailCurrentRecover'] = 'Email (valid only)';
$L['Index36_captchaVerify'] = 'Arithmetic for non-bots';
$L['Index36_captchaAnswer'] = 'Enter the result';
$L['Index36_public_profile_page'] = 'Public profile on the site';
$L['Index36_public_profile_set_data'] = 'Profile settings and data';
$L['Index36_noticesLinkTitle'] = 'System notifications';

$L['Index36_footer_php_version'] = 'PHP version';
$L['Index36_footer_legacy_mode'] = 'Compatibility mode "legacyMode"';
$L['Index36_footer_legacy_mode_on'] = '<span class="text-bg-danger fw-semibold"> Enabled. There may be problems </span>';
$L['Index36_footer_legacy_mode_off'] = '<span class="text-bg-success fw-semibold"> Disabled! This is good! </span>';
$L['Index36_footer_engine'] = 'Site engine';
$L['Index36_footer_cotonti'] = 'Cotonti';
$L['Index36_footer_cotonti_tooltip'] = 'Cotonti is a modern PHP framework for web development of flexible CMS, from business cards to portals.';
$L['Index36_footer_core_version'] = 'Core version';
$L['Index36_footer_db_version'] = 'DB version';
$L['Index36_footer_creation_time'] = 'Generation time';
$L['Index36_footer_hooks_fired'] = 'Hooks fired';
$L['Index36_footer_sql_statistics'] = 'SQL statistics';
$L['Index36_footer_download_index36'] = 'Site template <strong>"Index36"</strong> download for free';
$L['Index36_footer_download_index36_title'] = 'Site template "Index36" download for free';


$L['Index36_pageInformation'] = 'Page information';
$L['Index36_pageDateCreated'] = 'Page created';
$L['Index36_pageDescriptionShort'] = 'Short description';
$L['Index36_pageDescriptionFullContent'] = 'Full content description';

$L['Index36_page_owner_profile_page'] = 'Public profile';
$L['Index36_page_owner_profile_page_hint'] = 'Open the public page of the user who is the author of this material';

$L['Index36_pageFormNoticeTitle'] = 'Article edit form';
$L['Index36_pageFormNoticeContent'] = 'Edit and fill in the form fields with the page data. After that you can publish the material, send it for moderation or save it as a draft.';
$L['Index36_PFS_hint'] = 'for inserting into the text (full article description)';
$L['Index36_PFS_myFiles_Title'] = 'My files manager';
$L['Index36_pageFiles'] = 'Files. Attachment, insertion.';
$L['Index36_pageSeoMeta'] = 'SEO, Meta';
$L['Index36_pageLocalFileByURL'] = 'Attach a local file by link';
$L['Index36_pageDateTerms'] = 'Dates and terms';
$L['Index36_pageAnotherData'] = 'Other data';
$L['Index36_pageKeyControlPoints'] = 'Key control points';

$L['Index36_pageSearch'] = 'Search articles';
$L['Index36_pageStructureCats'] = 'Categories and rubrics';
$L['Index36_pageStructureCatsAdmin'] = 'Edit categories and rubrics';
$L['Index36_pageConfigModule'] = 'Pages module configuration';
$L['Index36_pageConfigModuleAdmin'] = 'Edit Pages module configuration';
$L['Index36_pageExtrafields'] = 'Pages module extrafields';
$L['Index36_pageExtrafieldsAdmin'] = 'Edit Pages module extrafields';
$L['Index36_pageAdminModule'] = 'Module admin';
$L['Index36_pageModerate'] = 'Page moderation';

$L['Index36_forumSearch'] = 'Search forums';
$L['Index36_forumStructureCats'] = 'Section structure';
$L['Index36_forumStructureCatsAdmin'] = 'Edit forum categories and rubrics';
$L['Index36_forumConfigModule'] = 'Forums module configuration';
$L['Index36_forumConfigModuleAdmin'] = 'Edit Forums module configuration';
$L['Index36_forumTopicExtrafields'] = 'Topic extrafields';
$L['Index36_forumTopicExtrafieldsAdmin'] = 'Edit Forums module topic extrafields';
$L['Index36_forumPostExtrafields'] = 'Post extrafields';
$L['Index36_forumPostExtrafieldsAdmin'] = 'Edit Forums module post extrafields';
$L['Index36_forumAdminModule'] = 'Module admin';
$L['Index36_forumLastTopics'] = 'Latest topics';

$L['Index36_userConfigModule'] = 'Users module configuration';
$L['Index36_userConfigModuleAdmin'] = 'Edit Users module configuration';
$L['Index36_userExtrafields'] = 'Users module extrafields';
$L['Index36_userExtrafieldsAdmin'] = 'Edit Users module extrafields';
$L['Index36_userGrpRights'] = 'Groups and rights configuration';
$L['Index36_userAdminModule'] = 'Module admin';
$L['Index36_usersProfile'] = 'Profile';
$L['Index36_usersSendPM'] = 'Message';
$L['Index36_usersPostCount'] = 'Forum posts';
$L['Index36_usersLogCount'] = 'Site logins';
$L['Index36_usersProfileBG'] = 'Background Profile';
$L['Index36_usersJoined'] = 'With us since';


$L['Index36_pageListIconHelp'] = 'Help and reference';
$L['Index36_pageListIconHelpContent'] = 'Text of your help for users. Edit the string with the key <code>pageListIconHelpContent</code> in the localization file of the <strong>"Index36"</strong> theme';

$L['Index36_mainContent'] = 'Main content';
$L['Index36_basicInfo'] = 'Basic information';
$L['Index36_pageContent'] = 'Page content';
$L['Index36_parametersPageSyst'] = 'Page SEO parameters and system settings';
$L['Index36_publMangmt'] = 'Publication and management';
$L['Index36_pageByEachContent'] = 'Page-by-page article content';

$L['Index36_page_moderator'] = 'Section moderator';


$L['Index36_period']       = 'Period';
$L['Index36_periodStart']  = 'Starting from';
$L['Index36_periodEnd']    = 'Inclusive until';
$L['Index36_searchFilters'] = 'Filters';
$L['Index36_searchReserFilter'] = 'Reset filter';
$L['Index36_searchStartSearch'] = 'Start search';



// SIDEBAR TABS
$L['Index36_tabPages'] = 'Pages, articles and news';
$L['Index36_tabPlgTolls'] = 'Tools and plugins';

$L['Index36_blank_temporary_example_title'] = '<i class="fa-regular fa-star fa-lg me-2"></i>Placeholder title';
$L['Index36_blank_temporary_example_desc'] = ''
    . '<i class="fa-solid fa-info-circle fa-xl me-3"></i>'
    . 'Description as <span class="text-danger fw-semibold">a fill-in example</span>. '
    . '<span class="text-primary fw-semibold">Example</span> of text content '
    . '<span class="text-success fw-semibold">for further </span> '
    . '<span class="text-warning fw-semibold">customization</span> of the template '
    . '<a href="https://github.com/webitproff/index36-cotonti-theme" target="_blank" '
    . 'title="Download the Cotonti CMF template for free"><strong>"Index36"</strong></a>.'
    . '<hr class="my-2"> '
    . '<p><i class="fa-solid fa-edit fa-xl me-3"></i> '
    . 'You can edit the template at your own discretion and however you like. '
    . 'If you do not have time for this or lack the necessary knowledge — '
    . 'you can always order adaptation of the site template '
    . 'by writing to me using the contacts on '
    . '<a href="https://github.com/webitproff" target="_blank" class="fw-bold" '
    . 'title="Developer contacts on GitHub">GitHub</a> or '
    . '<a href="https://abuyfile.com/ru/users/webitproff" class="fw-bold link-success" '
    . 'title="Developer contacts">via private message on the public page</a> '
    . 'of the digital goods marketplace site</p>';

$L['msg404_title'] = 'Oops. Page not found. (404)';
$L['msg404_body'] = 'The page you are looking for is probably outdated and no longer available. Please return to the main page or use search';
$L['Index36_BackToHome'] = 'Back to Home';


$L['Index36_debug_tpl_note_1'] = 'Function from file';
$L['Index36_debug_tpl_note_2'] = 'outputs the absolute template address and shows this message <strong>only to super administrators.</strong>';
$L['Index36_debug_tpl_note_3'] = 'This helps avoid confusion when editing templates.';
$L['Index36_path_current_tpl'] = 'Path of the current template (tpl file)';
$L['cotcp_path_current_tpl']   = $L['Index36_path_current_tpl'];
// ====================================================
// if the plugin does not have a file like plugincode.global.php
// so as not to hook the localization files/strings of the
// plugin itself to global - write them here,
// in order to display, for example, in menu links
// ----------------------------------------------------
$L['Index36_games'] = 'Play online';

$L['battleship_title'] = 'Battleship';
$L['battleship_subtitle'] = 'Against the computer and PvP between authorized users. Arrange the fleet, find the opponent\'s ships and sink them first';

$L['chess_title'] = 'Chess';
$L['chess_subtitle'] = 'Chess - a game with the computer or between registered players, clocks, chat, sounds, help and rules';

$L['checkers_title']    = 'Russian checkers';
$L['checkers_subtitle'] = 'Classic Russian checkers — against the computer or a registered player';