<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=markettags.main
 * [END_COT_EXT]
 */

/**
 * payordersmarket.markettags.php File for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.markettags.php
 * 
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');
global $db, $db_payordersmarket, $db_payordersmarket_cart, $db_payordersmarket_order_items, $db_market, $usr, $cfg, $L;




// Дефолтные значения только для наших тегов
$order_tags = [
    'ORDER_ID' => 0,
    'ORDER_URL' => '',
    // Добавляем новые теги для последнего заказа
    'ORDER_ORDER_LAST_ID' => 0,
    'ORDER_ORDER_LAST_URL' => '',
    'ORDER_COUNT' => 0,
    'ORDER_COST' => 0.0,
    'ORDER_COMMENT' => '',
    'ORDER_EMAIL' => '',
    'ORDER_PAID' => 0,
    'ORDER_DONE' => 0,
    'ORDER_STATUS' => '',
    'ORDER_LOCALSTATUS' => '',
    'ORDER_WARRANTYDATE' => 0,
    'ORDER_DOWNLOAD' => '',
    'ORDER_IN_CART' => false,
    'ORDER_FILE_LOCALSTATUS' => '', // Новый тег: статус наличия файла
    'ORDER_FILE_NAME' => '',
    'ORDER_DOWNLOAD_COUNT' => (int) ($item_data['fieldmrkt_download_count'] ?? 0),
];
$itemid = (int)($item_data['fieldmrkt_id'] ?? 0);
if ($usr['id'] > 0 && $itemid > 0) {
    $inCart = (bool)$db->query(
        "SELECT 1 FROM $db_payordersmarket_cart WHERE cart_userid=? AND cart_itemid=? LIMIT 1",
        [$usr['id'], $itemid]
    )->fetchColumn();
    $order_tags['ORDER_IN_CART'] = $inCart;
}


// Статус физического наличия файла (независимо от заказа)
$order_tags['ORDER_FILE_LOCALSTATUS'] = $L['payordersmarket_product_no_file_is_attached_to_this product'];
	
	
	
// Имя файла (показываем только если есть)
$order_tags['ORDER_FILE_NAME'] = '';
if (!empty($item_data['fieldmrkt_paidfile'])) {
    // Берём только имя файла, без путей
    $file_name = basename($item_data['fieldmrkt_paidfile']);
    $file_path = rtrim($cfg['plugin']['payordersmarket']['filepath'], '/')
        . '/' . $item_data['fieldmrkt_paidfile'];
    if (file_exists($file_path) && is_readable($file_path)) {
        $order_tags['ORDER_FILE_LOCALSTATUS'] = $L['payordersmarket_product_file_is_attached_to_this product']
            ?? $L['payordersmarket_product_file_is_on_server'];
        $order_tags['ORDER_FILE_NAME'] = $file_name;
    }
}


// Поиск оплаченного/завершённого заказа текущего пользователя
$payOrder = $db->query("
    SELECT
        o.*,
        oi.order_item_id,
        m.fieldmrkt_paidfile
    FROM $db_payordersmarket AS o
    INNER JOIN $db_payordersmarket_order_items AS oi
        ON oi.order_item_orderid = o.order_id
    LEFT JOIN $db_market AS m
        ON m.fieldmrkt_id = oi.order_item_productid
    WHERE oi.order_item_productid = ?
      AND o.order_status != 'new'
      AND o.order_userid = ?
    LIMIT 1
", [
    (int) $item_data['fieldmrkt_id'],
    (int) $usr['id']
])->fetch();


if ($payOrder) {
    $order_tags['ORDER_ID'] = (int) $payOrder['order_id'];
    $order_tags['ORDER_URL'] = cot_url('payordersmarket', 'id=' . $payOrder['order_id']);
    $order_tags['ORDER_COUNT'] = (int) $payOrder['order_count'];
    $order_tags['ORDER_COST'] = (float) $payOrder['order_cost'];
    $order_tags['ORDER_COMMENT'] = htmlspecialchars(strip_tags($payOrder['order_text'] ?? ''));
    $order_tags['ORDER_EMAIL'] = $payOrder['order_email'] ?? '';
    $order_tags['ORDER_PAID'] = (int) $payOrder['order_paid'];
    $order_tags['ORDER_DONE'] = (int) $payOrder['order_done'];
    $order_tags['ORDER_STATUS'] = $payOrder['order_status'] ?? '';
    $order_tags['ORDER_LOCALSTATUS'] = $L['payordersmarket_status_' . $payOrder['order_status']]
        ?? $payOrder['order_status']
        ?? '';
    // Дата окончания гарантии
    $warranty_days = (int) ($cfg['plugin']['payordersmarket']['warranty'] ?? 0);
    $order_tags['ORDER_WARRANTYDATE'] = $payOrder['order_paid'] + ($warranty_days * 86400);
    // Обработка файла и ссылки на скачивание
	$order_tags['ORDER_DOWNLOAD'] = payordersmarket_generate_download_link($payOrder, $usr, $cfg, $db_market);

}


// Поиск последнего оплаченного/завершённого заказа текущего пользователя для товара
// Ищем последний заказ пользователя для текущего товара
$lastPayOrder = $db->query("
    SELECT
        o.*,
        oi.order_item_id,
        m.fieldmrkt_paidfile
    FROM $db_payordersmarket AS o
    INNER JOIN $db_payordersmarket_order_items AS oi
        ON oi.order_item_orderid = o.order_id
    LEFT JOIN $db_market AS m
        ON m.fieldmrkt_id = oi.order_item_productid
    WHERE oi.order_item_productid = ? 
      AND o.order_status != 'new' 
      AND o.order_userid = ? 
    ORDER BY o.order_date DESC 
    LIMIT 1
", [
    (int) $item_data['fieldmrkt_id'], 
    (int) $usr['id']  
])->fetch();

 
// Добавляем информацию о последнем заказе
if ($lastPayOrder) {
    // Устанавливаем теги для последнего заказа
    $order_tags['ORDER_ORDER_LAST_ID'] = (int) $lastPayOrder['order_id'];  // ID последнего заказа
    $order_tags['ORDER_ORDER_LAST_URL'] = cot_url('payordersmarket', 'id=' . $lastPayOrder['order_id']);  // Ссылка на последний заказ
}

// Добавляем только наши теги — не трогаем стандартные теги товара
foreach ($order_tags as $key => $value) {
    $temp_array[$key] = $value;
}