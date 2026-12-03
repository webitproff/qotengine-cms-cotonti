<?php
/**
 * payordersmarket.checkout.php File for the Plugin Pay Orders in Market
 * 
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.checkout.php
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 

defined('COT_CODE') && defined('COT_PLUG') or die('Wrong URL.');  // Проверка, что файл вызван в правильном контексте Cotonti

require_once cot_incfile('market', 'module');       // Подключаем модуль market
require_once cot_incfile('users', 'module');        // Подключаем модуль users
require_once cot_incfile('payments', 'module');     // Подключаем модуль payments
require_once cot_incfile('payordersmarket', 'plug'); // Подключаем основной файл плагина payordersmarket

Cot::$db->registerTable('payordersmarket_cart');    // Регистрация таблицы корзины
Cot::$db->registerTable('payordersmarket_order_items'); // Регистрация таблицы позиций заказов
Cot::$db->registerTable('payordersmarket');         // Регистрация основной таблицы заказов

// Обязательно авторизован — если пользователь не авторизован, блокируем доступ
cot_block($usr['id'] > 0);

$identifier = get_cart_identifier(); // Получаем идентификатор корзины (ID пользователя или сессия)

// Получаем все товары из корзины текущего пользователя/сессии
$cart_items = $db->query("
    SELECT
        c.cart_id,
        c.cart_itemid,
        c.cart_qty,
        m.*,
        u.user_name AS seller_name
    FROM $db_payordersmarket_cart AS c
    JOIN $db_market AS m ON m.fieldmrkt_id = c.cart_itemid
    LEFT JOIN $db_users AS u ON u.user_id = m.fieldmrkt_ownerid
    WHERE (c.cart_userid = ? OR c.cart_session = ?)
    ORDER BY m.fieldmrkt_ownerid, c.cart_date DESC
", [$usr['id'], $identifier])->fetchAll();

// Если корзина пуста — редирект в корзину
if (empty($cart_items)) {
    cot_redirect(cot_url('plug', 'e=payordersmarket&m=cart'));
}

// === поддержка мультиязычности (i18n4marketpro) ===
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


// Группируем товары по продавцам для создания отдельных заказов
$orders_by_seller = [];
foreach ($cart_items as $item) {
    $seller_id = $item['fieldmrkt_ownerid']; // ID продавца
    if (!isset($orders_by_seller[$seller_id])) {
        $orders_by_seller[$seller_id] = [
            'items' => [],  // Товары от этого продавца
            'total' => 0.0, // Общая сумма
            'count' => 0    // Общее количество товаров
        ];
    }
    $subtotal = (float)$item['fieldmrkt_costdflt'] * (int)$item['cart_qty']; // Подсчёт подытога
    $orders_by_seller[$seller_id]['items'][] = $item; // Добавляем товар
    $orders_by_seller[$seller_id]['total'] += $subtotal; // Суммируем сумму
    $orders_by_seller[$seller_id]['count'] += (int)$item['cart_qty']; // Суммируем количество
}

// Обработка POST — создание заказов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $created_orders = []; // Массив ID созданных заказов
    foreach ($orders_by_seller as $seller_id => $data) {
        // Собираем ID товаров для order_pid (JSON массив)
        $product_ids = [];
        foreach ($data['items'] as $item) {
            $product_ids[] = (int)$item['fieldmrkt_id'];
        }
        $product_ids = array_unique($product_ids); // Убираем дубли

        // Надёжное получение сообщения от покупателя
        $order_text = '';
        if (isset($_POST['order_text'][$seller_id])) {
            $order_text = cot_import($_POST['order_text'][$seller_id], 'D', 'HTM');
        }

        // Массив данных для вставки заказа
        $rorder = [
            'order_pid' => json_encode($product_ids), // ID товаров в JSON
            'order_userid' => $usr['id'], // ID покупателя
            'order_seller' => $seller_id, // ID продавца
            'order_date' => $sys['now'], // Текущая дата
            'order_paid' => 0, // Не оплачен
            'order_done' => 0, // Не завершён
            'order_cancel' => 0, // Не отменён
            'order_claim' => 0, // Нет претензии
            'order_cost' => $data['total'], // Общая сумма
            'order_count' => $data['count'], // Количество товаров
            'order_email' => $usr['profile']['user_email'] ?? '', // Email покупателя
            'order_status' => 'new', // Статус "новый"
            'order_claimtext' => '', // Текст претензии (пусто)
            'order_text' => $order_text, // Сообщение покупателя
            'order_note' => '' // Заметка (пусто)
        ];

        $db->insert($db_payordersmarket, $rorder); // Вставка заказа
        $order_id = $db->lastInsertId(); // Получаем ID нового заказа

        // Добавляем позиции в заказ (детали товаров)
        foreach ($data['items'] as $item) {
            $db->insert($db_payordersmarket_order_items, [
                'order_item_orderid' => $order_id, // ID заказа
                'order_item_productid' => $item['fieldmrkt_id'], // ID товара
                'order_item_title' => $item['fieldmrkt_title'], // Название товара
                'order_item_price' => (float)$item['fieldmrkt_costdflt'], // Цена
                'order_item_qty' => (int)$item['cart_qty'], // Количество
                'order_item_subtotal' => (float)$item['fieldmrkt_costdflt'] * (int)$item['cart_qty'] // Подытог
            ]);
        }

        $created_orders[] = $order_id; // Добавляем ID заказа в массив
    }

    // Очищаем корзину после создания заказов
    $db->delete($db_payordersmarket_cart, "(cart_userid = {$usr['id']} OR cart_session = ?)", [$identifier]);
	
	
	// Редирект в зависимости от количества заказов
	if (count($created_orders) === 1) {

		$order_id = $created_orders[0];

		// Получаем стоимость заказа
		$order_cost = (float) $db->query(
			"SELECT order_cost FROM $db_payordersmarket WHERE order_id = ? LIMIT 1",
			[$order_id]
		)->fetchColumn();

		// Если цена = 0 — сразу на страницу заказа
		if ($order_cost <= 0) {
			cot_redirect(cot_url('payordersmarket', 'm=order&id=' . $order_id));
		}

		// Иначе — стандартно на оплату
		cot_redirect(cot_url('payordersmarket', 'm=pay&id=' . $order_id));

	} else {
		cot_message('Создано заказов: ' . count($created_orders));
		cot_redirect(cot_url('plug', 'e=payordersmarket&m=purchases'));
	}
// пока не трогаем
    // Редирект в зависимости от количества заказов
/*     if (count($created_orders) == 1) {
        cot_redirect(cot_url('payordersmarket', 'm=pay&id=' . $created_orders[0])); // Один заказ — на оплату
    } else {
        cot_message('Создано заказов: ' . count($created_orders)); // Сообщение о нескольких заказах
        cot_redirect(cot_url('plug', 'e=payordersmarket&m=purchases')); // В список покупок
    } */
// пока не трогаем
} else {
	// присваиваем шаблону имя части или локации расширения
	$tpl_PartExt = 'checkout';

	// Загружаем шаблон для админки плагина payordersmarket
	$mskin = cot_tplfile(['payordersmarket', $tpl_PartExt], 'plug');

	// объект шаблона создаем после загрузки всего, что "прицепилось" на "main"
	
    // GET — отображение страницы подтверждения
    foreach (cot_getextplugins('payordersmarket.checkout.main') as $pl) {
        include $pl; // Хуки перед основной логикой
    }

    
	// Создаём объект шаблона XTemplate с указанным файлом шаблона в $mskin выше
	$t = new XTemplate($mskin);
	
    $grouped = []; // Группировка для шаблона
    $total_sum = $total_items = $sellers_count = 0; // Счётчики

    foreach ($cart_items as $cart_row) {
        $prd_tags = cot_generate_markettags($cart_row, 'CHECKOUT_PRD_', 100, $usr['isadmin'], false); // Генерация тегов товара

        $prd_tags['CHECKOUT_PRD_CART_ID'] = $cart_row['cart_id']; // ID записи в корзине
        $prd_tags['CHECKOUT_PRD_QTY'] = $cart_row['cart_qty']; // Количество
        $price = (float)$cart_row['fieldmrkt_costdflt']; // Цена товара
        $subtotal = $price * (int)$cart_row['cart_qty']; // Подытог
        $prd_tags['CHECKOUT_PRD_PRICE'] = number_format($price, 2, '.', ' '); // Форматированная цена
        $prd_tags['CHECKOUT_PRD_SUBTOTAL'] = number_format($subtotal, 2, '.', ' '); // Форматированный подытог

        $t->assign($prd_tags); // Присваиваем теги в шаблон

        $seller_id = $cart_row['fieldmrkt_ownerid']; // ID продавца
        $seller_name = $cart_row['seller_name'] ?: $L['Unknown']; // Имя продавца или "Неизвестно"

        if (!isset($grouped[$seller_id])) {
            $grouped[$seller_id] = [
                'name' => $seller_name,
                'total' => 0,
                'rows' => []
            ];
            $sellers_count++; // Счётчик продавцов
        }

        $total_sum += $subtotal; // Общая сумма
        $total_items += (int)$cart_row['cart_qty']; // Общее количество товаров
        $grouped[$seller_id]['total'] += $subtotal; // Сумма по продавцу
        $grouped[$seller_id]['rows'][] = $prd_tags; // Строки товаров по продавцу
    }

    foreach ($grouped as $seller_id => $group) {
        $seller_data = Cot::$db->query("SELECT * FROM " . Cot::$db->users . " WHERE user_id = ?", [$seller_id])->fetch(); // Полные данные продавца
        if ($seller_data) {
            $t->assign(cot_generate_usertags($seller_data, 'SELLER_')); // Теги пользователя-продавца
        } else {
            $t->assign(cot_generate_usertags(0, 'SELLER_', $L['Deleted'])); // Если удалён
        }

        $t->assign([
            'SELLER_GROUP_ID' => $seller_id, // ID группы (продавца)
            'SELLER_GROUP_PROFILE_NAME' => $group['name'], // Имя продавца
            'SELLER_GROUP_PROFILE_URL' => cot_url('users', ['m' => 'details', 'id' => $seller_id, 'u' => $group['name']]), // URL профиля
            'SELLER_GROUP_TOTAL' => number_format($group['total'], 2, '.', ' ') // Итого по продавцу
        ]);

        foreach ($group['rows'] as $row_tags) {
            $t->assign($row_tags); // Присваиваем теги строки товара
            $t->parse('MAIN.SELLER_GROUP.ROW'); // Парсим строку товара
        }

        $t->parse('MAIN.SELLER_GROUP'); // Парсим блок продавца
    }
	// НАЧАЛО БЛОКА: формирование тегов покупателя через функцию cot_generate_usertags.
	$buyer_id = $usr['id'];
	$buyer_data = Cot::$db->query("SELECT * FROM " . Cot::$db->users . " WHERE user_id = ?", [$buyer_id])->fetch(); // Полные данные покупателя
	if ($buyer_data) {
		$t->assign(cot_generate_usertags($buyer_data, 'CUSTOMER_')); // Теги пользователя-покупателя
	} else {
		$t->assign(cot_generate_usertags(0, 'CUSTOMER_', $L['Deleted'])); // Если удалён
	}
    // Конец БЛОКА: формирование тегов покупателя через функцию cot_generate_usertags.

    $t->assign([
        'CHECKOUT_TOTAL_SUM' => number_format($total_sum, 2, '.', ' '), // Общая сумма
        'CHECKOUT_TOTAL_ITEMS' => $total_items, // Общее количество товаров
        'CHECKOUT_SELLERS_COUNT' => $sellers_count, // Количество продавцов
        'CHECKOUT_FORM_ACTION' => cot_url('plug', 'e=payordersmarket&m=checkout'), // URL формы
        'CHECKOUT_FORM_METHOD' => 'post' // Метод формы
    ]);

    $breadcrumb = cot_breadcrumbs([
        [cot_url('plug', 'e=payordersmarket&m=cart'), $L['payordersmarket_cart_title'] ?? 'Корзина'],
        ['', $L['payordersmarket_checkout_breadcrumb'] ?? 'Подтверждение заказа']
    ], true); // Хлебные крошки
    $t->assign('PAGE_CHECKOUT_BREADCRUMBS', $breadcrumb);

    foreach (cot_getextplugins('payordersmarket.checkout.tags') as $pl) {
        include $pl; // Хуки для дополнительных тегов
    }

    cot_display_messages($t); // Вывод сообщений (ошибок, уведомлений)
}