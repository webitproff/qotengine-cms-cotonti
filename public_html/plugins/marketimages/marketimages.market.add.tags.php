<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.add.tags
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.market.add.tags.php
 *
 * Path:     plugins/marketimages/marketimages.market.add.tags.php
 * Purpose:  Hook market.add.tags of modules/market/inc/market.add.php: puts the upload widget into {MARKETADD_FORM_IMAGES}.
 *           The item has no id yet: uploads go to a draft identified by a token (hidden field mimg_draft); the draft is
 *           attached to the item by marketimages.market.add.add.done.php.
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
 * @var XTemplate $t Template of the form
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

if (!isset($t) || !($t instanceof XTemplate)) {
    return;
}

// opportunistic cleanup (about one request in 20 pays a couple of cheap queries): abandoned drafts, and images of items
// that disappeared without market.delete.done (direct SQL, other code); normal deletion is handled by the delete hook
if (random_int(1, 20) === 1) {
    cot_marketimages_cleanup_drafts();
    cot_marketimages_cleanup_orphans(50);
}

// after a validation error market.add redirects back: continue with the draft the user already filled
$mimResume = (string) ($_SESSION['mim_resume'] ?? '');
unset($_SESSION['mim_resume']);
$mimDraft = cot_marketimages_draft_ok($mimResume) ? $mimResume : cot_marketimages_draft_token();

$t->assign('MARKETADD_FORM_IMAGES', cot_marketimages_widget(0, $mimDraft));
