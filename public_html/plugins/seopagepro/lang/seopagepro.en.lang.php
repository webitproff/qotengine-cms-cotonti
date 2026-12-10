<?php
/**
 * English Language File for SeoPagePro plugin for CMF Cotonti v.1.0+, PHP v.8.5+, MySQL v.8.4
 * Filename: seopagepro.en.lang.php
 * Purpose: English localization. Defines strings.
 * Date: Dec 8th, 2026
 * @package SeoPagePro
 * @version 3.3.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

/**
 * Plugin Config
 */
$L['cfg_seopagepro_type_og'] = 'Content type for Open Graph';
$L['cfg_seopagepro_type_og_hint'] = 'used only in the Open Graph markup (og:type)';

$L['cfg_seopagepro_type_ldjson'] = 'Content type for Schema.org';
$L['cfg_seopagepro_type_ldjson_hint'] = 'used only in the JSON-LD markup (@type)';

$L['cfg_nonlogo'] = 'Site logo (publisher.logo)';
$L['cfg_nonlogo_hint'] = 'path without domain, e.g. plugins/seopagepro/img/logo.webp';

$L['cfg_nonimage'] = 'Default image';
$L['cfg_nonimage_hint'] = 'path without domain. Used when the page has no image of the chosen type in pageimages';

$L['cfg_maxrelated'] = 'Maximum related posts per page';
$L['cfg_maxrelated_hint'] = 'other pages of the same category are shown on the page, 0 = do not show';

$L['cfg_image_type'] = 'pageimages image type';
$L['cfg_image_type_hint'] = 'type code (cover by default). Used for og:image, twitter:image and JSON-LD';

$L['cfg_ldjson_desc_max'] = 'Description length in JSON-LD';
$L['cfg_ldjson_desc_max_hint'] = 'characters; the text is cut at a word boundary';

$L['cfg_catimage_latest'] = 'Categories: image of the newest page';
$L['cfg_catimage_latest_hint'] = 'on - og:image of a category list is the cover of the newest page of the category (after inc/seopagepro.categories.php)';

$L['cfg_catimage'] = 'Default image for category lists';
$L['cfg_catimage_hint'] = 'path without domain; empty = default image';

/**
 * Plugin Info
 */
$L['info_name'] = 'Seo Page Pro';
$L['info_desc'] = 'SEO features for the Page module: meta description, Open Graph, Twitter Card, JSON-LD Schema.org (BlogPosting and BreadcrumbList), reading time and related posts. Images come from the pageimages plugin.';
$L['info_notes'] = '';

$L['seopagepro_related'] = 'Related posts';
$L['seopagepro_read_time'] = 'min read';
$L['seopagepro_unknown_author'] = 'Unknown author';
