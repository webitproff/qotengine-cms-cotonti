<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.edit.tags
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.page.edit.tags.php
 *
 * Path:     plugins/pageimages/pageimages.page.edit.tags.php
 * Purpose:  Hook for cot_getextplugins('page.edit.tags') in modules/page/inc/page.edit.php: puts the upload widget into {PAGEEDIT_FORM_IMAGES}.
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
 * @var array<string, mixed> $pag Page row
 */

require_once cot_incfile('pageimages', 'plug');

$t->assign('PAGEEDIT_FORM_IMAGES', cot_pageimages_widget((int) $pag['page_id']));
