<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=ajax
 * [END_COT_EXT]
 */
/**
 * payordersmarket.ajax.php AJAX-handler File for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.ajax.php
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('market', 'module');
require_once cot_incfile('payordersmarket', 'plug');

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'payordersmarket', 'RWA');
cot_block($usr['auth_read']);

$m = cot_import('m', 'G', 'ALP');           // Режим (count или download)
$id = cot_import('id', 'G', 'INT');         // ID заказа
$itemid = cot_import('itemid', 'G', 'INT'); // ID позиции в заказе (order_item_id)
$key = cot_import('key', 'G', 'TXT');       // Ключ для гостевого доступа
$a = cot_import('a', 'G', 'ALP');           // Действие (если нужно)

global $db_payordersmarket, $db_payordersmarket_order_items, $db_market, $cfg;

// Для счётчика товаров в корзине
if ($a == 'count') {
    $identifier = get_cart_identifier();
    $total = (int)$db->query("SELECT SUM(cart_qty) FROM $db_payordersmarket_cart WHERE cart_userid = ? OR cart_session = ?", [$usr['id'], $identifier])->fetchColumn();
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'total_qty' => $total]);
    exit;
}

// Скачивание файла
if ($m == 'download') {
    // Проверяем наличие ID заказа и позиции
    if ($id <= 0 || $itemid <= 0) {
        cot_die_message(404, TRUE);
    }

    // Получаем данные заказа, позиции и товара с paidfile
    $sql = $db->query("
        SELECT o.*, oi.*, m.fieldmrkt_paidfile
        FROM $db_payordersmarket AS o
        INNER JOIN $db_payordersmarket_order_items AS oi ON oi.order_item_orderid = o.order_id AND oi.order_item_id = ?
        LEFT JOIN $db_market AS m ON m.fieldmrkt_id = oi.order_item_productid
        WHERE o.order_id = ?
        LIMIT 1
    ", [$itemid, $id]);

    if ($sql->rowCount() == 0) {
        cot_die_message(404, TRUE);
    }

    $payOrder = $sql->fetch();

    // Проверка прав доступа
    cot_block($usr['isadmin'] || $usr['id'] == $payOrder['order_userid'] || $usr['id'] == $payOrder['order_seller'] || (!empty($key) && $usr['id'] == 0));

    // Для гостя проверяем ключ
    if ($usr['id'] == 0) {
        $hash = sha1($payOrder['order_email'] . '&' . $payOrder['order_id']);
        cot_block($key == $hash);
    }

    // Формируем путь к файлу
    $file = $cfg['plugin']['payordersmarket']['filepath'] . '/' . $payOrder['fieldmrkt_paidfile'];

    // Проверка существования файла и статуса заказа
    $allowed_status = ['paid', 'done'];
    if (file_exists($file) && (in_array($payOrder['order_status'], $allowed_status) || $usr['isadmin'] || $usr['id'] == $payOrder['order_seller'])) {
	
		// Увеличиваем счётчик загрузок товара
		$db->query("UPDATE $db_market 
					SET fieldmrkt_download_count = fieldmrkt_download_count + 1 
					WHERE fieldmrkt_id = ?", [$payOrder['order_item_productid']]);

		// Скачиваем файл
		payordersmarket_file_download($file, 'application/octet-stream');

		//payordersmarket_file_download($file_path, 'application/octet-stream');
		exit;

    } else {
        cot_block(FALSE); // Доступ запрещён или файл не найден
    }
}

