<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.delete.done
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.market.delete.done.php
 *
 * Path:     plugins/marketimages/marketimages.market.delete.done.php
 * Purpose:  Hook market.delete.done of MarketControlService::delete() (modules/market/inc/MarketControlService.php): removes the images of the deleted item.
 *           The hook runs inside the method, in the open DB transaction; $id and $itemData are the method arguments.
 *           Rows are deleted at once (a rollback takes them back), files only at the end of the request and only if the rows are really gone.
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 * @var int $id Deleted item id
 * @var array<string, mixed> $itemData Data of the deleted item
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

if (!empty($id) && (int) $id > 0) {
    cot_marketimages_delete_item((int) $id);
}
