<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=pagetags.main
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.pagetags.php
 *
 * Path:     plugins/pageimages/pageimages.pagetags.php
 * Purpose:  Hook pagetags.main, called inside cot_generate_pagetags() (modules/page/inc/page.functions.php): adds the
 *           image tags to the tag set that function builds for every page: lists of pages in a category (page.list.tpl,
 *           tags {LIST_ROW_IMAGES_...}), the page itself ({PAGE_IMAGES_...}) and the lists of other plugins that
 *           use cot_generate_pagetags(). The tag prefix is added by Cotonti. In the page.tpl of the page itself the
 *           same tags without a prefix ({IMAGES_...}) are given by the hook page.tags (pageimages.page.tags.php).
 *
 *           Tags (T = code of the image type in upper case: COVER, PHOTO, SLIDER or your own):
 *             {..IMAGES_T}, {..IMAGES_T_SRC}, {..IMAGES_T_THUMB_SRC}, {..IMAGES_T_HAS}, {..IMAGES_T_COUNT},
 *             {..IMAGES_T_GALLERY}, {..IMAGES_T_GALLERY_TILES|CAROUSEL|AMAZON} (types with many images),
 *             {..IMAGES_COVER_BLOCK}, {..IMAGES_TOTAL}, {..IMAGES_MAIN}, {..IMAGES_MAIN_SRC},
 *             {..IMAGES_MAIN_THUMB_SRC}, {..IMAGES_MAIN_HAS}.
 *           Example for a card in page.list.tpl:
 *             <!-- IF {LIST_ROW_IMAGES_MAIN_HAS} --><img src="{LIST_ROW_IMAGES_MAIN_THUMB_SRC}" alt="{LIST_ROW_TITLE}"><!-- ENDIF -->
 *
 * Source and updates   https://github.com/webitproff/pageimages-cotonti
 *
 * Date: Dec 2, 2026
 *
 * @package pageimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 * @see cot_generate_pagetags()
 * The hook file is included inside cot_generate_pagetags(), so $page_data and $temp_array are the local variables
 * of that function and can be used directly.
 * @var array<string, mixed> $page_data Row of the page
 * @var array<string, mixed> $temp_array Tags of the page (without the prefix)
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('pageimages', 'plug');

if (!empty($page_data['page_id']) && isset($temp_array) && is_array($temp_array)) {
    foreach (cot_pageimages_tags($page_data) as $pimTag => $pimValue) {
        $temp_array[$pimTag] = $pimValue;
    }
}
