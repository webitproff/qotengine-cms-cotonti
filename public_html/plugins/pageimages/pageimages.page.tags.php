<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.tags
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.page.tags.php
 *
 * Path:     plugins/pageimages/pageimages.page.tags.php
 * Purpose:  Hook page.tags of modules/page/page.php: the page opened by its own link (page.tpl). Gives the image tags
 *           without a prefix: {IMAGES_COVER_BLOCK}, {IMAGES_COVER_SRC}, {IMAGES_PHOTO_GALLERY}, {IMAGES_MAIN_SRC} ...
 *           (the full list is in pageimages.pagetags.php). The tags with the prefix ({PAGE_IMAGES_...}) are given
 *           by the hook pagetags.main (pageimages.pagetags.php).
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
 * @var XTemplate $t Template of page.tpl
 * @var array<string, mixed> $pag Row of the page
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('pageimages', 'plug');

// $t and $pag exist only in modules/page/page.php; the guard also keeps the file harmless if the hook list of an
// older installation (before the file was renamed) still points here
if (!empty($pag['page_id']) && isset($t) && $t instanceof XTemplate) {
    $t->assign(cot_pageimages_tags($pag));
}
