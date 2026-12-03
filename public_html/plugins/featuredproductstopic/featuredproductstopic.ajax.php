<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=ajax
 * [END_COT_EXT]
 */
/**
 * featuredproductstopic.ajax.php - AJAX search for featured products in forums.editpost.tpl
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductstopic.ajax.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductstopic
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

header('Content-Type: application/json; charset=UTF-8');

$qp = cot_import('qp', 'G', 'TXT');
$qp = trim($qp);

if (mb_strlen($qp) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$max_select_itemslist_topic_fpft = (int)($cfg['plugin']['featuredproductstopic']['max_select_itemslist_topic_fpft'] ?? 50);

// Получаем параметры фильтрации из GET-запроса
$current_product_id = cot_import('current_product_id', 'G', 'INT');
$current_user_id = cot_import('current_user_id', 'G', 'INT');

global $db, $db_market;

$like = '%' . mb_strtolower($qp) . '%';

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
     LIMIT $max_select_itemslist_topic_fpft",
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