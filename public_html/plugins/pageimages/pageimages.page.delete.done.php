<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.delete.done
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.page.delete.done.php
 *
 * Path:     plugins/pageimages/pageimages.page.delete.done.php
 * Purpose:  Hook for cot_getextplugins('page.delete.done') in PageControlService / PageService::delete(): removes the images of the
 *           deleted page (rows at once, files at the end of the request if the delete transaction was committed).
 *           The admin tool can also clean orphans left by other deletion paths.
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
 * @var int $id Deleted page id
 */

require_once cot_incfile('pageimages', 'plug');

if (!empty($id) && (int) $id > 0) {
    cot_pageimages_delete_page((int) $id);
}
