<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.add.tags
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.page.add.tags.php
 *
 * Path:     plugins/pageimages/pageimages.page.add.tags.php
 * Purpose:  Hook for cot_getextplugins('page.add.tags') in modules/page/inc/page.add.php: puts the upload widget into
 *           {PAGEADD_FORM_IMAGES}. The page has no id yet: uploads go to a draft identified by a token (hidden field
 *           pimg_draft); the draft is attached to the page by pageimages.page.add.done.php.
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
 * @var XTemplate $t
 */

require_once cot_incfile('pageimages', 'plug');

// opportunistic cleanup of abandoned drafts (about one request in 20 pays one cheap query)
if (random_int(1, 20) === 1) {
    cot_pageimages_cleanup_drafts();
}

// after a validation error page.add redirects back: continue with the draft the user already filled
$pimResume = (string) ($_SESSION['pim_resume'] ?? '');
unset($_SESSION['pim_resume']);
$pimDraft = cot_pageimages_draft_ok($pimResume) ? $pimResume : cot_pageimages_draft_token();

$t->assign('PAGEADD_FORM_IMAGES', cot_pageimages_widget(0, $pimDraft));
