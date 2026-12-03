<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.edit.tags
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.market.edit.tags.php
 *
 * Path:     plugins/marketimages/marketimages.market.edit.tags.php
 * Purpose:  Hook market.edit.tags of modules/market/inc/market.edit.php: puts the upload widget into {MARKETEDIT_FORM_IMAGES}.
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
 * @var XTemplate $t Template of the form
 * @var array<string, mixed> $row_item Row of the edited item (as loaded from the database)
 * @var array<string, mixed>|null $item Working copy of the row
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

// $row_item is the row loaded from the database at the top of market.edit.php (confirmed on the live site);
// $item is its working copy and is used only as a fallback
$mimItemId = (int) ($row_item['fieldmrkt_id'] ?? $item['fieldmrkt_id'] ?? 0);

if ($mimItemId > 0 && isset($t) && $t instanceof XTemplate) {
    $t->assign('MARKETEDIT_FORM_IMAGES', cot_marketimages_widget($mimItemId));
}
