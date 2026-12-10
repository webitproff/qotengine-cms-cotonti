<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=header.first
[END_COT_EXT]
==================== */

/**
 * Page Category Location Templates for CMF Cotonti Siena v.0.9.26+, PHP v.8.5+
 *
 * Filename: pagecatlocationtpl.header.first.php
 * Purpose:  Хук header.first: выбирает header.page.{cat}[.pagehasid].tpl для модуля Page.
 * Path:     plugins/pagecatlocationtpl/pagecatlocationtpl.header.first.php
 *
 * Date: Nov 25, 2026
 *
 * @package pagecatlocationtpl
 * @version 1.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

// Работаем только в модуле Page
if ((string)(Cot::$env['ext'] ?? '') !== 'page') {
    return;
}

require_once cot_incfile('pagecatlocationtpl', 'plug');

pagecatlocationtpl_apply('header');
