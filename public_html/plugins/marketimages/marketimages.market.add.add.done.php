<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.add.add.done
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.market.add.add.done.php
 *
 * Path:     plugins/marketimages/marketimages.market.add.add.done.php
 * Purpose:  Hook market.add.add.done in cot_market_add(): the item got its id, so the
 *           draft images (uploaded before the item existed) are moved to <upload_dir>/<item id>/.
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
 * @var int|null $id Id of the new item
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

if (!empty($id) && (int) $id > 0) {
    $mimPosted = (string) cot_import('mimg_draft', 'P', 'ALP');
    if ($mimPosted !== '') {
        cot_marketimages_bind_draft($mimPosted, (int) $id);
    }
}
