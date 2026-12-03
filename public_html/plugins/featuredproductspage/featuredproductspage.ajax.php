<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=ajax
 * [END_COT_EXT]
 */
/**
 * featuredproductspage.ajax.php - AJAX search for featured products in page.edit.tpl
 *
 * featuredproductspage plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductspage.ajax.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductspage
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

header('Content-Type: application/json; charset=UTF-8');

$q = cot_import('q', 'G', 'TXT');
$q = trim($q);

if (mb_strlen($q) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$max_select_itemslist_page_fpp = (int)($cfg['plugin']['featuredproductspage']['max_select_itemslist_page_fpp'] ?? 50);

// Получаем параметры фильтрации из GET-запроса
$current_product_id = cot_import('current_product_id', 'G', 'INT');
$current_user_id = cot_import('current_user_id', 'G', 'INT');

global $db, $db_market;

$like = '%' . mb_strtolower($q) . '%';

// Базовые условия
$where = "fieldmrkt_state = 0 AND LOWER(fieldmrkt_title) LIKE ?";
$params = [$like];


// 2. Исключаем саму редактируемую страницу
if ($current_product_id > 0) {
    $where .= " AND fieldmrkt_id != ?";
    $params[] = $current_product_id;
}

// 2.1. Только страницы текущего автора, если это не администратор
if ($current_user_id > 0 && !Cot::$usr['isadmin']) {
    $where .= " AND fieldmrkt_ownerid = ?";
    $params[] = $current_user_id;
}

$rows = $db->query(
    "SELECT fieldmrkt_id AS id, fieldmrkt_title AS text
     FROM $db_market
     WHERE $where
     ORDER BY fieldmrkt_date DESC
     LIMIT $max_select_itemslist_page_fpp",
    $params
)->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as &$row) {
    $row['id'] = (int)$row['id'];
    $row['text'] = (string)$row['text'];
}

echo json_encode(
    ['results' => $rows],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

exit;