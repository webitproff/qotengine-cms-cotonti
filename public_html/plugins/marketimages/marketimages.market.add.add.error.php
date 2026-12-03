<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.add.add.error
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.market.add.add.error.php
 *
 * Path:     plugins/marketimages/marketimages.market.add.add.error.php
 * Purpose:  Hook market.add.add.error of modules/market/inc/market.add.php (runs after validation, on every submit; acts only when there are errors): the draft token is
 *           kept in the session so that after the redirect back the images already uploaded are shown again.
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
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

if (cot_error_found()) {
    $mimPosted = (string) cot_import('mimg_draft', 'P', 'ALP');
    if (cot_marketimages_draft_ok($mimPosted)) {
        $_SESSION['mim_resume'] = $mimPosted;
    }
}
