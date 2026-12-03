<?php
/**
 * featuredproductstopic.en.lang.php - English language file for the Plugin Featured Products from Market PRO in Topic of Forums Module
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: plugins/featuredproductstopic/lang/featuredproductstopic.en.lang.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductstopic
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

/**
 * Plugin Config
 */
$L['cfg_maxitems_topic_fpft'] = 'Number of recommended products';
$L['cfg_maxitems_topic_fpft_hint'] = 'Maximum number of products that can be attached to a forum topic as recommended. Displayed in the first post edit form and on the topic posts page.';

$L['cfg_max_select_itemslist_topic_fpft'] = 'Products in dropdown list';
$L['cfg_max_select_itemslist_topic_fpft_hint'] = 'Number of items shown in the dropdown search list when selecting recommended products in the topic edit form.';

$L['cfg_desc_length_topic_fpft'] = 'Description text length';
$L['cfg_desc_length_topic_fpft_hint'] = 'Maximum number of characters for product description shown in the recommended products list on the topic page.';

$L['cfg_nonimage_topic_fpft'] = 'Placeholder image';
$L['cfg_nonimage_topic_fpft_hint'] = 'Image used when a product has no picture. <br>Default path example: <code>plugins/featuredproductstopic/img/image.webp</code> <br>(relative path, no domain or leading slashes)';

/**
 * Plugin Info
 */
$L['info_name'] = 'Recommended Products in Forum Topics';
$L['info_desc'] = 'Allows attaching recommended products to a forum topic (via the first post) and displaying them on the topic posts page.';
$L['info_notes'] = 'Requires Cotonti 0.9.26+ with <code>Resources::SELECT2</code>. <br>Works only with Market PRO module v.5+<br>
<a href="https://github.com/webitproff/marketpro-cotonti" target="_blank">
<abbr title="Free latest version of the online market/store module" class="initialism"><strong>(Download free from GitHub)</strong></abbr>
</a>';

/**
 * Admin panel strings (used in plugin setup)
 */
$L['featuredproductstopic_title'] = $L['info_name']; // Plugin name in admin
$L['featuredproductstopic_desc'] = $L['info_desc'];   // Plugin description in admin

/**
 * Frontend strings (public site)
 */
$L['featuredproductstopic_market_title'] = 'Recommended Products in This Topic';
$L['featuredproductstopic_edit_title'] = 'Recommended Products for This Forum Topic';
$L['featuredproductstopic_add'] = 'Add Another Product';
$L['featuredproductstopic_maxreached'] = 'Maximum number of recommended products reached';
$L['featuredproductstopic_item_number'] = 'Recommended Product #';
$L['featuredproductstopic_selectpage_hint'] = 'Start typing product name or code';
$L['featuredproductstopic_min_search'] = 'Enter at least 2 characters to search products';