<?php
/**
 * Файл для отображения продаж пользователя в плагине Pay Orders в Market (payordersmarket.sales.php)
 *
 * Плагин payordersmarket для Cotonti 0.9.26, PHP 8.4+
 * Файл: payordersmarket.sales.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

// Проверка на прямой доступ к файлу
defined('COT_CODE') or die('Wrong URL');

// Импорт статуса из GET-параметров
$status = cot_import('status', 'G', 'ALP');

// Получение прав доступа для текущего пользователя
list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'payordersmarket');

// Блокировка страницы, если пользователь не авторизован или не имеет прав на чтение
cot_block($usr['id'] > 0 && $usr['auth_read']);

// Настройка пагинации, если указано количество заказов на страницу в конфигурации
if ($cfg['plugin']['payordersmarket']['ordersperpage'] > 0) {
    list($pn, $d, $d_url) = cot_import_pagenav('d', $cfg['plugin']['payordersmarket']['ordersperpage']);
}

/* === Хук на начало страницы === */
// Подключение внешних плагинов для начала страницы
$extp = cot_getextplugins('payordersmarket.sales.first');
foreach ($extp as $pl) {
    include $pl;
}
/* ===== */

// Установка заголовка страницы и мета-тегов
$out['subtitle'] = $L['payordersmarket_sales_title'];
$out['head'] .= $R['code_noindex']; // Добавление мета-тега noindex для запрета индексации

// Присвоение имени части шаблона для расширения
$tpl_PartExt = 'sales';

// Загрузка файла шаблона для плагина
$mskin = cot_tplfile(['payordersmarket', $tpl_PartExt], 'plug');

/* === Хук для загрузки главной части страницы === */
// Подключение внешних плагинов для основной части
foreach (cot_getextplugins('payordersmarket.sales.main') as $pl) {
    include $pl;
}
/* ===== */

// Создание объекта шаблона XTemplate с указанным файлом
$t = new XTemplate($mskin);

// Базовое условие для выборки заказов по продавцу
$base_where = "order_seller = {$usr['id']}";

// Расчет счетчиков заказов для каждой вкладки
$all_count = Cot::$db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE $base_where AND order_status != 'new'")->fetchColumn();
$new_count = Cot::$db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE $base_where AND order_status = 'new'")->fetchColumn();
$paid_count = Cot::$db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE $base_where AND order_status = 'paid'")->fetchColumn();
$done_count = Cot::$db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE $base_where AND order_status = 'done'")->fetchColumn();
$claim_count = Cot::$db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE $base_where AND order_status = 'claim'")->fetchColumn();
$cancel_count = Cot::$db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE $base_where AND order_status = 'cancel'")->fetchColumn();

// Присвоение счетчиков в шаблон
$t->assign([
    'ALL_COUNT' => $all_count,
    'NEW_COUNT' => $new_count,
    'PAID_COUNT' => $paid_count,
    'DONE_COUNT' => $done_count,
    'CLAIM_COUNT' => $claim_count,
    'CANCEL_COUNT' => $cancel_count,
]);

// Формирование условий для SQL-запроса в зависимости от выбранного статуса
$where = [];
$where['userid'] = "order_seller = {$usr['id']}"; // Условие по ID продавца

switch ($status) {
    case 'new':
        $where['order_status'] = "order_status = 'new'";
        break;
    case 'paid':
        $where['order_status'] = "order_status = 'paid'";
        break;
    case 'done':
        $where['order_status'] = "order_status = 'done'";
        break;
    case 'claim':
        $where['order_status'] = "order_status = 'claim'";
        break;
    case 'cancel':
        $where['order_status'] = "order_status = 'cancel'";
        break;
    default:
        $where['order_status'] = "order_status != 'new'"; // По умолчанию все заказы кроме новых
        break;
}

$order = [];
$order['date'] = 'order_date DESC'; // Сортировка по дате заказа в обратном порядке

/* === Хук для формирования запроса === */
// Подключение внешних плагинов для модификации запроса
foreach (cot_getextplugins('payordersmarket.sales.query') as $pl) {
    include $pl;
}
/* ===== */

// Сборка строки WHERE и ORDER для SQL-запроса
$where_sql = (!empty($where)) ? 'WHERE ' . implode(' AND ', $where) : '';
$order_sql = (!empty($order)) ? 'ORDER BY ' . implode(', ', $order) : '';

// Формирование лимита для пагинации
$query_limit = ($cfg['plugin']['payordersmarket']['ordersperpage'] > 0) ? "LIMIT $d, " . $cfg['plugin']['payordersmarket']['ordersperpage'] : '';

// Подсчет общего количества заказов для текущего статуса
$totalitems = Cot::$db->query("SELECT COUNT(*) FROM $db_payordersmarket AS o $where_sql")->fetchColumn();

// Основной запрос для выборки заказов (только данные заказа, без JOIN для избежания дубликатов)
$sql = Cot::$db->query("SELECT * FROM $db_payordersmarket AS o $where_sql $order_sql $query_limit");

// Формирование пагинации
$pagenav = cot_pagenav('payordersmarket', 'm=sales&status=' . $status, $d, $totalitems, $cfg['plugin']['payordersmarket']['ordersperpage']);

// Присвоение переменных пагинации в шаблон
$t->assign([
    "PAGENAV_COUNT" => $totalitems,
    "PAGENAV_PAGES" => $pagenav['main'],
    "PAGENAV_PREV" => $pagenav['prev'],
    "PAGENAV_NEXT" => $pagenav['next'],
]);

// Формирование хлебных крошек
$catpatharray = [];
$catpatharray[] = [cot_url('market'), $L['market_title_general']];
$catpatharray[] = ['', $L['payordersmarket_sales_title']];
$catpath = cot_breadcrumbs($catpatharray, $cfg['homebreadcrumb'], true);

// Присвоение хлебных крошек в шаблон
$t->assign([
    "BREADCRUMBS" => $catpath,
]);

/* === Хук для вывода заказов === */
// Подключение внешних плагинов для цикла вывода заказов
$extp = cot_getextplugins('payordersmarket.sales.loop');
/* ===== */

// Получение текущей локали для поддержки мультиязычности
$current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];

// Цикл по результатам запроса для вывода каждого заказа
while ($payOrder = $sql->fetch()) {
    // Генерация тегов для покупателя, если ID пользователя указан
    if ($payOrder['order_userid'] > 0) {
        $t->assign(cot_generate_usertags($payOrder['order_userid'], 'ORDER_ROW_CUSTOMER_'));
    }

    // Присвоение общих данных заказа в шаблон
    $t->assign([
        "ORDER_ROW_ID" => $payOrder['order_id'],
        "ORDER_ROW_URL" => cot_url('payordersmarket', 'm=order&id=' . $payOrder['order_id']),
        "ORDER_ROW_COUNT" => $payOrder['order_count'],
        "ORDER_ROW_COST" => $payOrder['order_cost'],
        "ORDER_ROW_COMMENT" => $payOrder['order_text'],
        "ORDER_ROW_EMAIL" => $payOrder['order_email'],
        "ORDER_ROW_DATE" => $payOrder['order_date'],
        "ORDER_ROW_PAID" => $payOrder['order_paid'],
        "ORDER_ROW_STATUS" => $payOrder['order_status'],
        "ORDER_ROW_LOCALSTATUS" => $L['payordersmarket_status_' . $payOrder['order_status']],
        "ORDER_ROW_WARRANTYDATE" => $payOrder['order_paid'] + $cfg['plugin']['payordersmarket']['warranty'] * 86400, // Расчет даты окончания гарантии (86400 секунд в сутках)
    ]);

    // Запрос для получения позиций заказа (товаров) с JOIN на таблицу товаров
    $items_sql = Cot::$db->query(
        "SELECT oi.*, m.*
         FROM $db_payordersmarket_order_items AS oi
         LEFT JOIN $db_market AS m ON oi.order_item_productid = m.fieldmrkt_id
         WHERE oi.order_item_orderid = ?",
        [$payOrder['order_id']]
    );

    // Флаг для проверки наличия товаров
    $has_items = false;

    // Цикл по позициям заказа для поддержки нескольких товаров
    while ($item = $items_sql->fetch()) {
        $has_items = true;

        // Поддержка мультиязычности для названий товаров (если плагин i18n4marketpro активен)
        if (
            cot_plugin_active('i18n4marketpro')
            && $current_locale !== Cot::$cfg['defaultlang']
            && !empty($item['fieldmrkt_id'])
        ) {
            global $db_i18n4marketpro_pages;
            $translated_title = Cot::$db->query(
                "SELECT ipage_title
                 FROM $db_i18n4marketpro_pages
                 WHERE ipage_id = ? AND ipage_locale = ? LIMIT 1",
                [$item['fieldmrkt_id'], $current_locale]
            )->fetchColumn();

            // Если перевод найден, заменяем оригинальное название
            if ($translated_title) {
                $item['fieldmrkt_title'] = $translated_title;
            }
        }

        // Генерация тегов для товара
        $prd_tags = cot_generate_markettags($item, 'ITEM_ROW_', 100, $usr['isadmin'], false);

        // Дополнительные теги для позиции заказа
        $prd_tags['ITEM_ROW_ID'] = $item['order_item_productid'];
        $prd_tags['ITEM_ROW_QTY'] = $item['order_item_qty'];
        $prd_tags['ITEM_ROW_PRICE'] = $item['order_item_price'];
        $prd_tags['ITEM_ROW_SUBTOTAL'] = $item['order_item_subtotal'];

        // Присвоение тегов товара в шаблон
        $t->assign($prd_tags);

        // Парсинг блока для позиции товара
        $t->parse("MAIN.ORDER_ROW.ITEM_ROW");
    }

    // Если товаров нет, присваиваем заглушку для удаленного товара
    if (!$has_items) {
        $t->assign([
            'ITEM_ROW_TITLE' => $L['Deleted'],
            'ITEM_ROW_URL' => '#'
        ]);
        $t->parse("MAIN.ORDER_ROW.ITEM_ROW");
    }

    /* === Хук - обработка данных после отображения заказа === */
    // Подключение внешних плагинов внутри цикла
    foreach ($extp as $pl) {
        include $pl;
    }
    /* ===== */

    // Парсинг строки заказа в шаблоне
    $t->parse("MAIN.ORDER_ROW");
}

/* === Хук для вывода меток на странице === */
// Подключение внешних плагинов для тегов страницы
foreach (cot_getextplugins('payordersmarket.sales.tags') as $pl) {
    include $pl;
}
/* ===== */
