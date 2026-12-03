<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.list.before_loop
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.market.list.before_loop.php
 *
 * Path:     plugins/marketimages/marketimages.market.list.before_loop.php
 * Purpose:  Hook market.list.before_loop of modules/market/inc/market.list.php: loads the images of all items of the list with ONE
 *           query instead of one query per row.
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
 * @var array<int, array<string, mixed>> $sqllist_rowset Rows of the list
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

if (!empty($sqllist_rowset) && is_array($sqllist_rowset)) {
    cot_marketimages_prefetch(array_column($sqllist_rowset, 'fieldmrkt_id'));
}
