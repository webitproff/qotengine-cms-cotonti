<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.list.before_loop
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.page.list.before_loop.php
 *
 * Path:     plugins/pageimages/pageimages.page.list.before_loop.php
 * Purpose:  Hook for cot_getextplugins('page.list.before_loop') in modules/page/inc/page.list.php: loads the images of all pages of the
 *           list with ONE query instead of one query per row.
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
 */

defined('COT_CODE') or die('Wrong URL');

/**
 * @var array<int, array<string, mixed>> $sqllist_rowset Rows of the list
 */

require_once cot_incfile('pageimages', 'plug');

if (!empty($sqllist_rowset) && is_array($sqllist_rowset)) {
    cot_pageimages_prefetch(array_column($sqllist_rowset, 'page_id'));
}
