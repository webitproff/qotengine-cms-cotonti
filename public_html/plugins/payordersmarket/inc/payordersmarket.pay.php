<?php

/**
 * payordersmarket.pay.php File for the Plugin Pay Orders in Market
 * 
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.pay.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');


// Извлекаем параметр 'id' из глобального массива $_GET и преобразуем в целое число
$id = cot_import('id', 'G', 'INT'); 
// Проверка прав доступа пользователя на плагин payordersmarket
list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'payordersmarket'); 

cot_block($usr['auth_read']); // Блокируем выполнение, если у пользователя нет прав на чтение

// Если id больше нуля, выполняем запрос
if ($id > 0) 
{
    $sql = $db->query("SELECT * FROM $db_payordersmarket WHERE order_id=".$id." LIMIT 1"); // Выполняем SQL-запрос для получения данных о заказе
}
if (!$id || !$sql || $sql->rowCount() == 0) // Если id не задано, запрос не выполнен или ничего не найдено
{
    cot_die_message(404, TRUE); // Завершаем выполнение и выводим ошибку 404
}

// Извлекаем данные о заказе из результата запроса
$payOrder = $sql->fetch(); 


// Проверяем, что заказ новый, стоимость больше нуля и принадлежит текущему пользователю
cot_block($payOrder['order_cost'] > 0 && $payOrder['order_status'] == 'new' && $payOrder['order_userid'] == $usr['id']); 
$orderid = $payOrder['order_id']; // Сохраняем order_id из данных заказа

// Получаем ID товаров из заказа для формирования описания
$items_sql = $db->query(
    "SELECT oi.order_item_productid
     FROM {$db_payordersmarket_order_items} AS oi
     WHERE oi.order_item_orderid = ?",
    [$orderid]
);

$iditems = []; // Массив для хранения ID товаров
while ($item = $items_sql->fetch()) {
    $iditems[] = (int)$item['order_item_productid']; // Приводим к int для безопасности
}

$listiditems = implode(', ', $iditems);

// Формируем описание платежа в нужном формате
$desc = $L['payordersmarket_payment_desc_order'] . ' ' . $orderid;

if (!empty($iditems)) {
    $desc .= '. ' . $L['payordersmarket_payment_desc_products'] . $listiditems . '.';
}

$desc .= ' ' . $L['payordersmarket_payment_desc_details'];

// Параметры для создания платёжного заказа
$options['code'] = $orderid;              // Уникальный код (ID заказа)
$options['desc'] = $desc;                 // Описание платежа

// Проверяем, есть ли в таблице платежей поле pay_redirect
if ($db->fieldExists($db_payments, 'pay_redirect')) {
    $redirect_params = 'id=' . $orderid; // Параметры для URL

    // Формируем полный URL редиректа после оплаты
    $options['redirect'] = $cfg['mainurl'] . '/' . cot_url('payordersmarket', $redirect_params, '', true);
}

cot_payments_create_order('payordersmarket', $payOrder['order_cost'], $options);

exit;


