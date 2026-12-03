<?php
/**
 * featuredproductspage.en.lang.php - English language file for the Plugin Featured Products from Market PRO in Page Module
 *
 * featuredproductspage plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: plugins/featuredproductspage/lang/featuredproductspage.en.lang.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductspage
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

/**
 * Plugin Config
 */
$L['cfg_maxitems_page_fpp'] = 'Number of recommended products';
$L['cfg_maxitems_page_fpp_hint'] = 'Maximum number of products that can be set as "Recommended Products". Visible in the article edit form and on its public page.';

$L['cfg_max_select_itemslist_page_fpp'] = 'Products in dropdown list';
$L['cfg_max_select_itemslist_page_fpp_hint'] = 'Number of items displayed in the dropdown selector for choosing recommended products and services.';

$L['cfg_desc_length_page_fpp'] = 'Description text length';
$L['cfg_desc_length_page_fpp_hint'] = 'Maximum number of characters for the description text shown in lists of recommended products.';

$L['cfg_nonimage_page_fpp'] = 'Placeholder image';
$L['cfg_nonimage_page_fpp_hint'] = 'Image used when a product has no picture. <br>Default path example: <code>plugins/featuredproductspage/img/image.webp</code> <br>(relative path, no domain or leading slashes)';

/**
 * Plugin Info
 */
$L['info_name'] = 'Recommended Products in Articles';
$L['info_desc'] = 'Displays recommended products and services on the article page — items manually assigned in the edit form of that article.';

$L['info_notes'] = 'Requires Cotonti 0.9.26+ with <code>Resources::SELECT2</code>. <br>Works only with Market PRO module v.5+<br>
<a href="https://github.com/webitproff/marketpro-cotonti" target="_blank">
<abbr title="Free latest version of the online market/store module" class="initialism"><strong>(Download free from GitHub)</strong></abbr>
</a>';

/**
 * Admin panel strings (used in plugin setup)
 */
$L['featuredproductspage_title'] = $L['info_name']; // Plugin name in admin
$L['featuredproductspage_desc'] = $L['info_desc'];   // Plugin description in admin

/**
 * Frontend strings (public site)
 */
$L['featuredproductspage_market_title'] = 'Recommended Products and Services';
$L['featuredproductspage_edit_title'] = 'Recommended Products and Services for This Article';
$L['featuredproductspage_add'] = 'Add More';
$L['featuredproductspage_maxreached'] = 'Maximum number of recommended products reached';
$L['featuredproductspage_item_number'] = 'Recommended product for this article #';
$L['featuredproductspage_selectpage_hint'] = 'Start typing product name';
$L['featuredproductspage_min_search'] = 'Enter at least 2 characters to search products';