<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.add.add.done
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.page.add.add.done.php
 *
 * Path:     plugins/pageimages/pageimages.page.add.add.done.php
 * Purpose:  Hook for cot_getextplugins('page.add.add.done') in cot_page_add() (modules/page/inc/page.functions.php): the page got
 *           its id, so the draft images (uploaded before the page existed) are moved to <upload_dir>/<page id>/.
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
 * @var int|null $id Id of the new page
 */

require_once cot_incfile('pageimages', 'plug');

if (!empty($id) && (int) $id > 0) {
    $pimPosted = (string) cot_import('pimg_draft', 'P', 'ALP');
    if ($pimPosted !== '') {
        cot_pageimages_bind_draft($pimPosted, (int) $id);
    }
}
