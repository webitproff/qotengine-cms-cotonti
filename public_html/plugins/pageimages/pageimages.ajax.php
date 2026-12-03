<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=ajax
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.ajax.php
 *
 * Path:     plugins/pageimages/pageimages.ajax.php
 * Purpose:  Hook for $hook = 'ajax' in system/router/Router.php: index.php?r=pageimages&a=<action>. Delegates to cot_pageimages_ajax() (auth, rights, CSRF, JSON).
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

cot_pageimages_ajax();
