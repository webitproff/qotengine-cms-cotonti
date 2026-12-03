<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.edit.delete.done
 * [END_COT_EXT]
 */
/**
 * tgm4page.page.edit.delete.done.php - // Tag hook (we put our code on 'page.edit.delete.done' in the file 
 * /public_html/modules/page/inc/PageControlService.php ): adding our code to the Product Deletion Handler
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.page.edit.delete.done.php
 *
 * Source: https://github.com/webitproff/telegram-page-cotonti/
 * Demo: https://abuyfile.com/ru/page/cotonti 
 *
 * @package tgm4page
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');

$item_id = (int)$id;
if ($item_id > 0) {
    Cot::$db->delete(Cot::$db->tgm4page, "item_id = ?", [$item_id]);
}