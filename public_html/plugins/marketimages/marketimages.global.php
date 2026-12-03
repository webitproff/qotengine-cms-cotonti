<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=global
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.global.php
 *
 * Path:     plugins/marketimages/marketimages.global.php
 * Purpose:  Global hook (system/common.php): loads the language file and HTML resources, adds the plugin CSS to public pages.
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

require_once cot_langfile('marketimages', 'plug');
require_once cot_incfile('marketimages', 'plug');
require_once cot_incfile('marketimages', 'plug', 'resources');

if (!defined('COT_ADMIN') && !COT_AJAX && (int) cot_marketimages_cfg('load_css', 1) === 1) {
    cot_marketimages_assets(false);
}
