<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=markettags.main
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.markettags.php
 *
 * Path:     plugins/marketimages/marketimages.markettags.php
 * Purpose:  Hook markettags.main inside cot_generate_markettags() (modules/market/inc/market.functions.php): adds the image tags
 *           to the tag set built for every item: the list rows ({LIST_ROW_IMAGES_...}), the item card ({MARKET_IMAGES_...})
 *           and every other place that calls cot_generate_markettags(). The prefix is added by the caller.
 *           Tags (T = code of the image type in upper case: COVER, PHOTO, SLIDER or your own):
 *             IMAGES_T, IMAGES_T_SRC, IMAGES_T_THUMB_SRC, IMAGES_T_HAS, IMAGES_T_COUNT, IMAGES_T_GALLERY,
 *             IMAGES_T_GALLERY_TILES|CAROUSEL|AMAZON (types with many images), IMAGES_COVER_BLOCK, IMAGES_TOTAL,
 *             IMAGES_MAIN, IMAGES_MAIN_SRC, IMAGES_MAIN_THUMB_SRC, IMAGES_MAIN_HAS.
 *           On the item card the same tags without a prefix are given by the hook market.tags (marketimages.market.tags.php).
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
 * @see cot_generate_markettags()
 * The hook file is included inside cot_generate_markettags(), so $item_data and $temp_array are local variables of that function.
 * @var array<string, mixed> $item_data Row of the item
 * @var array<string, mixed> $temp_array Tags of the item (without the prefix)
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

if (!empty($item_data['fieldmrkt_id']) && isset($temp_array) && is_array($temp_array)) {
    foreach (cot_marketimages_tags($item_data) as $mimTag => $mimValue) {
        $temp_array[$mimTag] = $mimValue;
    }
}
