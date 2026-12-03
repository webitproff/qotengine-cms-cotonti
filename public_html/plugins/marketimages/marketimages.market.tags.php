<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.tags
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.market.tags.php
 *
 * Path:     plugins/marketimages/marketimages.market.tags.php
 * Purpose:  Hook market.tags of modules/market/market.php (item card): gives the image tags without a prefix to the card
 *           template: {IMAGES_COVER_BLOCK}, {IMAGES_PHOTO_GALLERY}, {IMAGES_MAIN_SRC} ... The tags with the prefix
 *           ({MARKET_IMAGES_...}) are given by the hook markettags.main.
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 * @var XTemplate $t Template of the card
 * @var array<string, mixed> $item Row of the item
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

if (!empty($item['fieldmrkt_id']) && isset($t) && $t instanceof XTemplate) {
    $t->assign(cot_marketimages_tags($item));
}
