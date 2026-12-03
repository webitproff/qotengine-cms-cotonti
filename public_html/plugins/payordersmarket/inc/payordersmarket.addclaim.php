<?php

/**
 * claim form File for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.addclaim.php
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// Извлекаем параметр 'id' из GET-запроса, ожидая целое число
$id = cot_import('id', 'G', 'INT');
// Извлекаем параметр 'a' — обязательно, без него форма не работает
$a = cot_import('a', 'G', 'ALP');

// Проверяем права доступа пользователя для плагина payordersmarket (чтение, запись, админ)
list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'payordersmarket');
// Блокируем выполнение, если нет прав на чтение
cot_block($usr['auth_read']);

// Проверяем, указан ли ID заказа
if ($id > 0)
{
    // Выполняем SQL-запрос для получения данных о заказе (без JOIN на market)
    $sql = $db->query("SELECT * FROM $db_payordersmarket WHERE order_id = ? LIMIT 1", [$id]);
}

// Проверяем, корректен ли ID, существует ли запрос и есть ли результат
if (!$id || !$sql || $sql->rowCount() == 0)
{
    // Выводим ошибку 404, если заказ не найден
    cot_die_message(404, TRUE);
}

// Извлекаем данные о заказе из результата запроса
$payOrder = $sql->fetch();

// Проверяем, что заказ имеет статус 'paid' и принадлежит текущему пользователю
cot_block($payOrder['order_status'] == 'paid' && $payOrder['order_userid'] == $usr['id']);

/* === Hook === */
// Получаем список плагинов для хука 'payordersmarket.addclaim.first'
$extp = cot_getextplugins('payordersmarket.addclaim.first');
// Подключаем каждый плагин из хука
foreach ($extp as $pl)
{
    // Включаем файл плагина
    include $pl;
}
/* ===== */

// Проверяем, отправлена ли форма (параметр a=add)
if ($a == 'add')
{
    // Защищаем от CSRF-атак
    cot_shield_protect();
  
    /* === Hook === */
    foreach (cot_getextplugins('payordersmarket.addclaim.add.first') as $pl)
    {
        include $pl;
    }
    /* ===== */
  
    // Извлекаем текст жалобы из POST-запроса
    $rorder['order_claimtext'] = cot_import('rclaimtext', 'P', 'TXT');
  
    /* === Hook === */
    foreach (cot_getextplugins('payordersmarket.addclaim.add.import') as $pl)
    {
        include $pl;
    }
    /* ===== */
    // Проверяем, заполнен ли текст жалобы, и выдаём ошибку, если пусто
    cot_check(empty($rorder['order_claimtext']), 'payordersmarket_order_error_claimtext', 'rclaimtext');
  
    /* === Hook === */
    foreach (cot_getextplugins('payordersmarket.addclaim.add.error') as $pl)
    {
        include $pl;
    }
    /* ===== */
    // Проверяем, нет ли ошибок валидации
    if (!cot_error_found())
    {
        // Устанавливаем время подачи жалобы
        $rorder['order_claim'] = $sys['now'];
        // Устанавливаем статус заказа на 'claim'
        $rorder['order_status'] = 'claim';
      
        // Обновляем запись в таблице заказов
        $db->update($db_payordersmarket, $rorder, 'order_id = ' . $id);
      
        // Получаем данные о продавце
        $seller = $db->query("SELECT * FROM $db_users WHERE user_id = ?", [$payOrder['order_seller']])->fetch();

        // Собираем список товаров из order_items для письма
        $items_sql = $db->query("SELECT order_item_productid, order_item_title FROM $db_payordersmarket_order_items WHERE order_item_orderid = ?", [$id]);
        $product_titles = [];
        while ($item = $items_sql->fetch()) {
            $product_titles[] = '[ID ' . $item['order_item_productid'] . '] ' . $item['order_item_title'];
        }
        $product_title_str = implode(', ', $product_titles);

        // Формируем заголовок письма для продавца о жалобе
        $rsubject = cot_rc($L['payordersmarket_addclaim_mail_toseller_header'], ['order_id' => $payOrder['order_id'], 'product_title' => $product_title_str]);
        // Формируем тело письма для продавца
        $rbody = cot_rc($L['payordersmarket_addclaim_mail_toseller_body'], [
            'product_title' => $product_title_str,
            'order_id' => $payOrder['order_id'],
            'sitename' => $cfg['maintitle'],
            'link' => COT_ABSOLUTE_URL . cot_url('payordersmarket', 'm=order&id=' . $payOrder['order_id'], '', true)
        ]);
        // Отправляем письмо продавцу
        cot_mail($seller['user_email'], $rsubject, $rbody);
      
        // Формируем заголовок письма для админа о жалобе
        $rsubject = cot_rc($L['payordersmarket_addclaim_mail_toadmin_header'], ['order_id' => $payOrder['order_id'], 'product_title' => $product_title_str]);
        // Формируем тело письма для админа
        $rbody = cot_rc($L['payordersmarket_addclaim_mail_toadmin_body'], [
            'product_title' => $product_title_str,
            'order_id' => $payOrder['order_id'],
            'sitename' => $cfg['maintitle'],
            'link' => COT_ABSOLUTE_URL . cot_url('payordersmarket', 'm=order&id=' . $payOrder['order_id'], '', true)
        ]);
        /* === Hook === */
        foreach (cot_getextplugins('payordersmarket.addclaim.done') as $pl)
        {
            include $pl;
        }
        /* ===== */
        // Отправляем письмо админу
        cot_mail($cfg['adminemail'], $rsubject, $rbody);

        // Перенаправляем на страницу просмотра заказа (m=order)
        cot_redirect(cot_url('payordersmarket', 'm=order&id=' . $id, '', true));
        exit;
    }
  
    // Если есть ошибки — обратно на форму жалобы
    cot_redirect(cot_url('payordersmarket', 'm=addclaim&id=' . $id, '', true));
    exit;
}

// Устанавливаем правильный заголовок страницы
$out['subtitle'] = $L['payordersmarket_addclaim_title'];
// Добавляем мета-тег noindex в заголовок страницы
$out['head'] .= $R['code_noindex'];

// присваиваем шаблону имя части или локации расширения
$tpl_PartExt = 'addclaim';

// Загружаем шаблон для админки плагина payordersmarket
$mskin = cot_tplfile(['payordersmarket', $tpl_PartExt], 'plug');

// объект шаблона создаем после загрузки всего, что "прицепилось" на "main"

/* === Hook === */
foreach (cot_getextplugins('payordersmarket.addclaim.main') as $pl)
{
    include $pl;
}
/* ===== */


// Создаём объект шаблона XTemplate с указанным файлом шаблона в $mskin выше
$t = new XTemplate($mskin);

// Формируем массив для хлебных крошек
$catpatharray[] = [cot_url('market'), $L['market_title_general']];
$catpatharray[] = ['', $L['payordersmarket_addclaim_title']];

// Создаём строку хлебных крошек
$catpath = cot_breadcrumbs($catpatharray, $cfg['homebreadcrumb'], true);

// Передаём данные в шаблон
$t->assign([
    "BREADCRUMBS" => $catpath,
]);

// Обрабатываем ошибки и сообщения
cot_display_messages($t);

// Передаём данные формы в шаблон
$t->assign([
    "CLAIM_FORM_SEND" => cot_url('payordersmarket', 'm=addclaim&id=' . $id . '&a=add'),
    "CLAIM_FORM_TEXT" => cot_textarea('rclaimtext', '', 5, 60),
]);

/* === Hook === */
foreach (cot_getextplugins('payordersmarket.addclaim.tags') as $pl)
{
    include $pl;
}
/* ===== */