<?php

/**
 * cart for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.cart.php
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 
 
defined('COT_CODE') && defined('COT_PLUG') or die('Wrong URL.');
require_once cot_incfile('market', 'module');
require_once cot_incfile('users', 'module');
require_once cot_incfile('payordersmarket', 'plug');
// Регистрируем таблицы
Cot::$db->registerTable('payordersmarket_cart');
Cot::$db->registerTable('payordersmarket_order_items');
Cot::$db->registerTable('payordersmarket');

// =============================================
// Получаем параметры
// =============================================
$identifier = get_cart_identifier();
$a = cot_import('a', 'G', 'ALP');
$id = cot_import('id','G','TXT');

// =============================================
// Обработка действий (только для m=cart)
// =============================================
// 1. AJAX: текущее количество товаров в корзине
if ($a == 'count') {
    $cond = is_int($identifier) ? "cart_userid=?" : "cart_session=?";
    // общее количество
    $total_qty = (int)$db->query(
        "SELECT SUM(cart_qty) FROM $db_payordersmarket_cart WHERE $cond",
        [$identifier]
    )->fetchColumn();
    // товары в корзине (id => true)
    $items = [];
    $rows = $db->query(
        "SELECT cart_itemid FROM $db_payordersmarket_cart WHERE $cond",
        [$identifier]
    )->fetchAll(PDO::FETCH_COLUMN);
    foreach ($rows as $itemid) {
        $items[(int)$itemid] = true;
    }
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'total_qty' => $total_qty,
        'items_in_cart' => $items
    ]);
    exit;
}
// 2. Добавление товара в корзину
if ($a == 'add') {
    $id = cot_import('id','G','INT');
    if ($id > 0) {
        $item = $db->query("SELECT fieldmrkt_id, fieldmrkt_costdflt FROM $db_market WHERE fieldmrkt_id=?", [$id])->fetch();
        if ($item) {
            $acceptZero = (int)($cfg['plugin']['payordersmarket']['acceptzerocostorders'] ?? 0);
            // разрешаем добавление товара, если цена > 0 или включена настройка acceptZero
            if ($item['fieldmrkt_costdflt'] > 0 || $acceptZero === 1) {
                $cond = is_int($identifier) ? "cart_userid=? AND cart_itemid=?" : "cart_session=? AND cart_itemid=?";
                $exists = $db->query("SELECT cart_id, cart_qty FROM $db_payordersmarket_cart WHERE $cond", [$identifier, $id])->fetch();
                if ($exists) {
                    $db->update($db_payordersmarket_cart, ['cart_qty'=>$exists['cart_qty']+1], "cart_id=".(int)$exists['cart_id']);
                } else {
                    $db->insert($db_payordersmarket_cart, [
                        'cart_userid' => is_int($identifier)?$identifier:0,
                        'cart_session'=> is_int($identifier)?'':$identifier,
                        'cart_itemid' => $id,
                        'cart_qty' => 1,
                        'cart_date'=> $sys['now']
                    ]);
                }
                // Новое количество для ответа
                $total_qty = (int)$db->query(
                    "SELECT SUM(cart_qty) AS total FROM $db_payordersmarket_cart WHERE ".(is_int($identifier)?"cart_userid=?":"cart_session=?"),
                    [$identifier]
                )->fetchColumn();
                header('Content-Type: application/json');
                echo json_encode(['success'=>true,'total_qty'=>$total_qty]);
                exit;
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success'=>false, 'error' => 'Товар с нулевой ценой не может быть добавлен']);
                exit;
            }
        }
    }
    // если товар не подошёл
    header('Content-Type: application/json');
    echo json_encode(['success'=>false, 'error' => 'Ошибка добавления в корзину']);
    exit;
}

// 3. Удаление товара
if ($a == 'remove') {
    $id = cot_import('id','G','INT');
    if ($id>0) {
        $cond = is_int($identifier) ? "cart_userid=? AND cart_itemid=?" : "cart_session=? AND cart_itemid=?";
        $db->delete($db_payordersmarket_cart, $cond, [$identifier,$id]);
    }
	cot_message('Корзина успешно обновлена, товар удален');
    cot_redirect(cot_url('plug', 'e=payordersmarket&m=cart'));

}

// 4. Обновление количества (POST)
if ($a == 'update' && $_SERVER['REQUEST_METHOD']==='POST') {
    if (!empty($_POST['qty']) && is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $cart_id => $qty) {
            $cart_id = (int)$cart_id;
            $qty = (int)$qty;
            if ($qty>0) {
                $db->update($db_payordersmarket_cart,['cart_qty'=>$qty], "cart_id=$cart_id AND ".(is_int($identifier)?"cart_userid=$identifier":"cart_session='".$db->prep($identifier)."'"));
            } else {
                $db->delete($db_payordersmarket_cart,"cart_id=$cart_id AND ".(is_int($identifier)?"cart_userid=$identifier":"cart_session='".$db->prep($identifier)."'"));
            }
        }
    }
	cot_message('Корзина успешно обновлена!', 'success');
    cot_redirect(cot_url('plug', 'e=payordersmarket&m=cart'));

}


// =============================================
// Отображение корзины
// =============================================

// Сначала получаем все элементы корзины с полными данными товаров
$cart_items = $db->query(
    "SELECT 
        c.*,
        m.*,
        u.user_name AS seller_name
     FROM $db_payordersmarket_cart AS c
     JOIN $db_market AS m ON m.fieldmrkt_id = c.cart_itemid
     LEFT JOIN $db_users AS u ON u.user_id = m.fieldmrkt_ownerid
     WHERE " . (is_int($identifier) ? "c.cart_userid=?" : "c.cart_session=?") . "
     ORDER BY m.fieldmrkt_ownerid, c.cart_date DESC",
    [$identifier]
)->fetchAll();


// === Добавлена поддержка мультиязычности (i18n4marketpro) ===
$current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];

foreach ($cart_items as &$cart_row) {
    if (cot_plugin_active('i18n4marketpro') && $current_locale !== Cot::$cfg['defaultlang'] && !empty($cart_row['fieldmrkt_id'])) {
        global $db_i18n4marketpro_pages;

        $translation = Cot::$db->query(
            "SELECT ipage_title, ipage_desc, ipage_text
             FROM $db_i18n4marketpro_pages
             WHERE ipage_id = ? AND ipage_locale = ? LIMIT 1",
            [$cart_row['fieldmrkt_id'], $current_locale]
        )->fetch();

        if ($translation) {
            if (!empty($translation['ipage_title'])) {
                $cart_row['fieldmrkt_title'] = $translation['ipage_title'];
            }
            if (!empty($translation['ipage_desc'])) {
                $cart_row['fieldmrkt_desc'] = $translation['ipage_desc'];
            }
            if (!empty($translation['ipage_text'])) {
                $cart_row['fieldmrkt_text'] = $translation['ipage_text'];
            }
        }
    }
}
unset($cart_row);


// присваиваем шаблону имя части или локации расширения
$tpl_PartExt = 'cart';

// Загружаем шаблон для админки плагина payordersmarket
$mskin = cot_tplfile(['payordersmarket', $tpl_PartExt], 'plug');

// объект шаблона создаем после загрузки всего, что "прицепилось" на "main"

/* === Hook === */
foreach (cot_getextplugins('payordersmarket.cart.main') as $pl) {
    include $pl;
}
/* ===== */
// Создаём объект шаблона XTemplate с указанным файлом шаблона в $mskin выше
$t = new XTemplate($mskin);


$grouped = [];
$total_sum = $total_items = $sellers_count = 0;
foreach ($cart_items as $cart_row) {
    $item_data = $cart_row;

    // Генерируем теги товара
    $prd_tags = cot_generate_markettags(
        $item_data,
        'CART_PRD_',
        100,                   // обрезка текста
        $usr['isadmin'],
        false
    );

    // Дополнительные теги для корзины
    $prd_tags['CART_PRD_CART_ID'] = $cart_row['cart_id'];
    $prd_tags['CART_PRD_QTY'] = $cart_row['cart_qty'];

	// вариант №1
	// Форматируем сразу как строку с пробелами-разделителями
	$price = (float)$cart_row['fieldmrkt_costdflt'];
	$subtotal = $price * $prd_tags['CART_PRD_QTY'];
    $prd_tags['CART_PRD_PRICE']    = number_format($price, 2, '.', ' ');
    $prd_tags['CART_PRD_SUBTOTAL'] = number_format($subtotal, 2, '.', ' ');
	
	//Вариант №2
    //$prd_tags['CART_PRD_PRICE'] = (float)$cart_row['fieldmrkt_costdflt'];
    //$prd_tags['CART_PRD_SUBTOTAL'] = $prd_tags['CART_PRD_PRICE'] * (int)$cart_row['cart_qty'];
	
    $prd_tags['CART_PRD_REMOVE_URL'] = cot_url('plug', [
        'e' => 'payordersmarket',
        'm' => 'cart',
        'a' => 'remove',
        'id' => $cart_row['cart_itemid']
    ]);



    $t->assign($prd_tags);

    // Продавец = владелец товара
    $seller_id = $cart_row['fieldmrkt_ownerid'];
	$seller_name = $cart_row['seller_name'] ?: $L['Unknown']; // используем seller_name из SQL-запроса

    //$seller_name = $prd_tags['CART_PRD_OWNER_NAME'] ?: $L['Unknown'];

if (!isset($grouped[$seller_id])) {
    $grouped[$seller_id] = [
        'name'  => $seller_name,
        'total' => 0,
        'rows'  => []
    ];
    $sellers_count++;
}

    $subtotal = $prd_tags['CART_PRD_SUBTOTAL'];
    $total_sum += $subtotal;
    $total_items += (int)$cart_row['cart_qty'];
    $grouped[$seller_id]['total'] += $subtotal;
    $grouped[$seller_id]['rows'][] = $prd_tags;

    $t->parse('MAIN.ROW');
}

// Если вы хотите использовать группировку по продавцам в шаблоне:
foreach ($grouped as $seller_id => $group) {
    $t->assign([
        'SELLER_GROUP_ID'   => $seller_id,
        'SELLER_GROUP_PROFILE_NAME' => $group['name'],
		'SELLER_GROUP_PROFILE_URL' => cot_url(
			'users',
			['m' => 'details', 'id' => $seller_id, 'u' => $seller_name]
		),

        // ПРЕДОТВРАЩЕНИЕ ОШИБОК: проверка правильности формата
        'SELLER_GROUP_TOTAL'=> number_format($group['total'], 2, '.', ' ') // корректный формат числа для отображения
    ]);

    // Парсим все товары данного продавца
    foreach ($group['rows'] as $row_tags) {
        $t->assign($row_tags);
        $t->parse('MAIN.SELLER_GROUP.ROW');
    }

    // Парсим группу продавца
    $t->parse('MAIN.SELLER_GROUP');
}

// Общие теги корзины
$t->assign([
    'CART_TOTAL_SUM'     => number_format($total_sum, 2, '.', ' '), // форматируем общую сумму
    'CART_TOTAL_ITEMS'   => $total_items,
    'CART_SELLERS_COUNT' => $sellers_count,
    'CART_UPDATE_URL'    => cot_url('plug', ['e' => 'payordersmarket', 'm' => 'cart', 'a' => 'update']),
    'CART_CHECKOUT_URL'  => cot_url('plug', ['e' => 'payordersmarket', 'm' => 'checkout']),
]);



// Хлебные крошки на странице корзины
$breadcrumb = cot_breadcrumbs([
    [cot_url('plug', 'e=payordersmarket&m=cart'), $L['payordersmarket_cart_breadcrumb'] ?? 'Cart']
], true);
$t->assign('PAGE_CART_BREADCRUMBS', $breadcrumb);



/* === Hook === */
foreach (cot_getextplugins('payordersmarket.cart.tags') as $pl) {
    include $pl;
}
/* ===== */
// Error handling
cot_display_messages($t);


















/* 
// =============================================
// Отображение корзины
// =============================================
$cart_items = $db->query(
    "SELECT c.*, m.fieldmrkt_title, m.fieldmrkt_costdflt, m.fieldmrkt_ownerid AS seller_id, u.user_name AS seller_name
     FROM $db_payordersmarket_cart AS c
     JOIN $db_market AS m ON m.fieldmrkt_id = c.cart_itemid
     LEFT JOIN $db_users AS u ON u.user_id = m.fieldmrkt_ownerid
     WHERE ".(is_int($identifier)?"c.cart_userid=?":"c.cart_session=?")."
     ORDER BY m.fieldmrkt_ownerid, c.cart_date DESC",
    [$identifier]
)->fetchAll();

$grouped = [];
$total_sum = $total_items = $sellers_count = 0;

foreach ($cart_items as $item) {
    $seller_id = $item['seller_id'];
    if (!isset($grouped[$seller_id])) {
        $grouped[$seller_id] = ['name'=>$item['seller_name'] ?: 'Неизвестный продавец','total'=>0,'rows'=>[]];
        $sellers_count++;
    }
    $subtotal = $item['fieldmrkt_costdflt'] * $item['cart_qty'];
    $total_sum += $subtotal;
    $total_items += $item['cart_qty'];
    $grouped[$seller_id]['total'] += $subtotal;
    $grouped[$seller_id]['rows'][] = [
        'CART_ID'=>$item['cart_id'],
        'PRD_URL'=>cot_url('market','id='.$item['cart_itemid']),
        'PRD_TITLE'=>htmlspecialchars($item['fieldmrkt_title']),
        'PRICE'=>$item['fieldmrkt_costdflt'],
        'QTY'=>$item['cart_qty'],
        'SUBTOTAL'=>$subtotal,
        'REMOVE_URL'=>cot_url('plug',['e'=>'payordersmarket','m'=>'cart','a'=>'remove','id'=>$item['cart_itemid']])
    ];
}

$t = new XTemplate(cot_tplfile('payordersmarket.cart','plug'));

foreach ($grouped as $group) {
    $t->assign([
        'SELLER_GROUP_NAME'=>$group['name'],
        'SELLER_GROUP_TOTAL'=>$group['total']
    ]);
    foreach ($group['rows'] as $row) {
        $t->assign([
            'SELLER_GROUP_ROW_CART_ID'=>$row['CART_ID'],
            'SELLER_GROUP_ROW_PRD_URL'=>$row['PRD_URL'],
            'SELLER_GROUP_ROW_PRD_TITLE'=>$row['PRD_TITLE'],
            'SELLER_GROUP_ROW_PRICE'=>$row['PRICE'],
            'SELLER_GROUP_ROW_QTY'=>$row['QTY'],
            'SELLER_GROUP_ROW_SUBTOTAL'=>$row['SUBTOTAL'],
            'SELLER_GROUP_ROW_REMOVE_URL'=>$row['REMOVE_URL']
        ]);
        $t->parse('MAIN.SELLER_GROUP.ROW');
    }
    $t->parse('MAIN.SELLER_GROUP');
}

$t->assign([
    'CART_TOTAL_SUM'=>$total_sum,
    'CART_TOTAL_ITEMS'=>$total_items,
    'CART_SELLERS_COUNT'=>$sellers_count,
    'CART_UPDATE_URL'=>cot_url('plug',['e'=>'payordersmarket','m'=>'cart','a'=>'update']),
    'CART_CHECKOUT_URL'=>cot_url('plug',['e'=>'payordersmarket','m'=>'checkout']),
    'BREADCRUMBS'=>cot_breadcrumbs([cot_url('plug','e=payordersmarket&m=cart')=>'Корзина'], true)
]);
 */