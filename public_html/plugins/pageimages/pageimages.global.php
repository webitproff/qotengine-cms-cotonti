<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=global
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.global.php
 *
 * Path:     plugins/pageimages/pageimages.global.php
 * Purpose:  Global hook (system/common.php): loads the language file and HTML resources, adds the plugin CSS to public pages.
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

require_once cot_langfile('pageimages', 'plug');
require_once cot_incfile('pageimages', 'plug');
require_once cot_incfile('pageimages', 'plug', 'resources');

if (!defined('COT_ADMIN') && !COT_AJAX && (int) cot_pageimages_cfg('load_css', 1) === 1) {
    cot_pageimages_assets(false);
}
