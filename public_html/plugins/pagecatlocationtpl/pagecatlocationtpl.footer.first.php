<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=footer.first
[END_COT_EXT]
==================== */

/**
 * Page Category Location Templates for CMF Cotonti Siena v.0.9.26+, PHP v.8.5+
 *
 * Filename: pagecatlocationtpl.footer.first.php
 * Purpose:  Хук footer.first: выбирает footer.page.{cat}[.pagehasid].tpl для модуля Page
 *           и возвращает исходный location, если своего подвала нет.
 * Path:     plugins/pagecatlocationtpl/pagecatlocationtpl.footer.first.php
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

pagecatlocationtpl_apply('footer');
