<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.extrafields.tags
[END_COT_EXT]
==================== */

/**
 * Filename: xtradbrowusers.admin.extrafields.tags.php
 *
 * Purpose:  добавляем свои строки справки для своего расширения 
 *           в универсальный тег соглашения разработчика с другими расширениями 
 *           {ADMIN_EXTRAFIELDS_DEV_HELP_INFO} в themes/admin/cotcp/admin.extrafields.tpl 
 *           внутри Cotpl_block: TABLE
 *
 * Path:     plugins/xtradbrowusers/xtradbrowusers.admin.extrafields.tags.php
 *
 * Extrafields Users Custom i18n plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Source and updates   https://github.com/webitproff/xtradbrowusers-cotonti
 * ReadMeMore:          https://abuyfile.com/ru/market/cotonti/plugs/extrafields-users-custom
 * Support:             https://abuyfile.com/ru/forums/cotonti/original/extrafields
 * API Extrafields:     https://github.com/Cotonti/Cotonti/blob/master/system/extrafields.php
 *
 * Date: Oct 23, 2026
 *
 * @package xtradbrowusers
 * @version 1.2.9
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');
require_once cot_incfile('xtradbrowusers', 'plug'); 

if ($n === Cot::$db_x . 'xtradbrowusers') {
    $lastKey = array_key_last($adminPath);
    $adminPath[$lastKey] = [
        cot_url('admin', 'm=extrafields&n=' . $n),
        $L['xtradbrowusers_title_in_breadcrumbs'],
    ];
}

// Своя справка — только для таблицы этого плагина
if ($n === Cot::$db->xtradbrowusers || $n === Cot::$db_x . 'xtradbrowusers') {
    $t->assign('ADMIN_EXTRAFIELDS_DEV_HELP_INFO', $L['xtradbrowusers_setup_help_text'] ?? '');
}
