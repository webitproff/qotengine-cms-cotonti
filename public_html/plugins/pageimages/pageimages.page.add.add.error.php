<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.add.add.error
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.page.add.add.error.php
 *
 * Path:     plugins/pageimages/pageimages.page.add.add.error.php
 * Purpose:  Hook for cot_getextplugins('page.add.add.error') in modules/page/inc/page.add.php: when the form has errors the
 *           page redirects back to an empty form; the draft token is kept in the session so that the images that were
 *           already uploaded are shown again.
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

require_once cot_incfile('pageimages', 'plug');

if (cot_error_found()) {
    $pimPosted = (string) cot_import('pimg_draft', 'P', 'ALP');
    if (cot_pageimages_draft_ok($pimPosted)) {
        $_SESSION['pim_resume'] = $pimPosted;
    }
}
