<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=ajax
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.ajax.php
 *
 * Path:     plugins/marketimages/marketimages.ajax.php
 * Purpose:  Hook for $hook = 'ajax' in system/router/Router.php: index.php?r=marketimages&a=<action>. Delegates to cot_marketimages_ajax() (auth, rights, CSRF, JSON).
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

cot_marketimages_ajax();
