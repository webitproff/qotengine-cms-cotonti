<?php
/**
 * Файл для отображения покупок пользователя в плагине Pay Orders в Market (payordersmarket.purchases.php)
 * 
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.purchases.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('market', 'module');
require_once cot_incfile('users', 'module');
require_once cot_incfile('payordersmarket', 'plug');

Cot::$db->registerTable('payordersmarket');
Cot::$db->registerTable('payordersmarket_order_items');

$id     = cot_import('id', 'G', 'INT');
$status = cot_import('status', 'G', 'ALP');

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'payordersmarket');
cot_block($usr['id'] > 0 && $usr['auth_read']);

if ($cfg['plugin']['payordersmarket']['ordersperpage'] > 0)
{
    list($pn, $d, $d_url) = cot_import_pagenav('d', $cfg['plugin']['payordersmarket']['ordersperpage']);
}

/* === Hook === */
$extp = cot_getextplugins('payordersmarket.purchases.first');
foreach ($extp as $pl)
{
    include $pl;
}
/* ===== */

$out['subtitle'] = $L['payordersmarket_purchases_title'];
$out['head'] .= $R['code_noindex'];

// присваиваем шаблону имя части или локации расширения
$tpl_PartExt = 'purchases';

// Загружаем шаблон для админки плагина payordersmarket
$mskin = cot_tplfile(['payordersmarket', $tpl_PartExt], 'plug');

/* === Hook === */
foreach (cot_getextplugins('payordersmarket.purchases.main') as $pl)
{
    include $pl;
}
/* ===== */

// Создаём объект шаблона XTemplate с указанным файлом шаблона
$t = new XTemplate($mskin);

$where = [];
$order = [];

// показываем только покупки текущего пользователя
$where[] = "o.order_userid = " . (int)$usr['id'];

switch ($status)
{
    case 'paid':
    case 'done':
    case 'claim':
    case 'cancel':
        $where[] = "o.order_status = " . $db->quote($status);
        break;

    case 'new':
        if ($cfg['plugin']['payordersmarket']['showneworderswithoutpayment'])
        {
            $where[] = "o.order_status = 'new'";
        }
        else
        {
            $where[] = "o.order_status != 'new'";
        }
        break;

    default:
        if (!$cfg['plugin']['payordersmarket']['showneworderswithoutpayment'])
        {
            $where[] = "o.order_status != 'new'";
        }
        break;
}

$order[] = 'o.order_date DESC';

/* === Hook === */
foreach (cot_getextplugins('payordersmarket.purchases.query') as $pl)
{
    include $pl;
}
/* ===== */

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$order_sql = $order ? 'ORDER BY ' . implode(', ', $order) : '';
$limit_sql = ($cfg['plugin']['payordersmarket']['ordersperpage'] > 0)
    ? "LIMIT $d, " . (int)$cfg['plugin']['payordersmarket']['ordersperpage']
    : '';

$totalitems = (int)$db->query(
    "SELECT COUNT(*) FROM $db_payordersmarket AS o $where_sql"
)->fetchColumn();

$sql = $db->query(
    "SELECT * FROM $db_payordersmarket AS o $where_sql $order_sql $limit_sql"
);

$pagenav = cot_pagenav(
    'payordersmarket',
    'm=purchases&status=' . $status,
    $d,
    $totalitems,
    $cfg['plugin']['payordersmarket']['ordersperpage']
);

$t->assign([
    "PAGENAV_COUNT" => $totalitems,
    "PAGENAV_PAGES" => $pagenav['main'],
    "PAGENAV_PREV"  => $pagenav['prev'],
    "PAGENAV_NEXT"  => $pagenav['next'],
]);

$catpatharray[] = [cot_url('market'), $L['market_title_general']];
$catpatharray[] = ['', $L['payordersmarket_purchases_title']];
$catpath = cot_breadcrumbs($catpatharray, $cfg['homebreadcrumb'], true);

$t->assign([
    "BREADCRUMBS" => $catpath,
]);

/* === Hook === */
$extp = cot_getextplugins('payordersmarket.purchases.loop');
/* ===== */

// === Добавлена поддержка мультиязычности для товаров в покупках ===
$current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];

while ($payOrder = $sql->fetch())
{
    $t->assign(cot_generate_usertags($payOrder['order_seller'], 'ORDER_ROW_SELLER_'));

    $t->assign([
        "ORDER_ROW_ID"           => $payOrder['order_id'],
        "ORDER_ROW_URL"          => cot_url('payordersmarket','m=order&id='.$payOrder['order_id']),
        "ORDER_ROW_COUNT"        => $payOrder['order_count'],
        "ORDER_ROW_COST"         => $payOrder['order_cost'],
        "ORDER_ROW_COMMENT"      => $payOrder['order_text'],
        "ORDER_ROW_EMAIL"        => $payOrder['order_email'],
        "ORDER_ROW_DATE"         => $payOrder['order_date'],
        "ORDER_ROW_PAID"         => $payOrder['order_paid'],
        "ORDER_ROW_STATUS"       => $payOrder['order_status'],
        "ORDER_ROW_LOCALSTATUS"  => $L['payordersmarket_status_'.$payOrder['order_status']],
        "ORDER_ROW_WARRANTYDATE" => $payOrder['order_paid'] + $cfg['plugin']['payordersmarket']['warranty'] * 86400,
        "ORDER_ROW_PAY_URL"      => cot_url('payordersmarket', 'm=pay&id='.$payOrder['order_id']),
    ]);

    // Fetch order items
    $items_sql = $db->query(
        "SELECT oi.*, m.*
         FROM $db_payordersmarket_order_items AS oi
         LEFT JOIN $db_market AS m ON oi.order_item_productid = m.fieldmrkt_id
         WHERE oi.order_item_orderid = ?",
        [$payOrder['order_id']]
    );

    // === Добавлена поддержка мультиязычности для названий товаров в списке покупок (i18n4marketpro) ===
    while ($item = $items_sql->fetch())
    {
        if (
            cot_plugin_active('i18n4marketpro')
            && $current_locale !== Cot::$cfg['defaultlang']
            && !empty($item['fieldmrkt_id'])
        )
        {
            global $db_i18n4marketpro_pages;
            $translated_title = Cot::$db->query(
                "SELECT ipage_title
                 FROM $db_i18n4marketpro_pages
                 WHERE ipage_id = ? AND ipage_locale = ? LIMIT 1",
                [$item['fieldmrkt_id'], $current_locale]
            )->fetchColumn();

            // Если перевод найден — используем его вместо оригинального названия
            if ($translated_title)
            {
                $item['fieldmrkt_title'] = $translated_title;
            }
        }

        // === ВАЖНО: нормальная генерация тегов товара через cot_generate_markettags ===
        if (!empty($item['fieldmrkt_id']))
        {
            $prd_tags = cot_generate_markettags($item, 'ITEM_ROW_', 100, $usr['isadmin'], false);
        }
        else
        {
            // товар удалён
            $prd_tags = [];
            $prd_tags['ITEM_ROW_TITLE'] = $L['Deleted'];
            $prd_tags['ITEM_ROW_URL']   = '#';
        }

        // дополнительные теги позиции заказа
        $prd_tags['ITEM_ROW_ID']       = $item['order_item_productid'];
        $prd_tags['ITEM_ROW_QTY']      = $item['order_item_qty'];
        $prd_tags['ITEM_ROW_PRICE']    = $item['order_item_price'];
        $prd_tags['ITEM_ROW_SUBTOTAL'] = $item['order_item_subtotal'];

        $t->assign($prd_tags);
        $t->parse("MAIN.ORDER_ROW.ITEM_ROW");
    }
    // === Конец добавления мультиязычности ===

    /* === Hook - Part2 : Include === */
    foreach ($extp as $pl)
    {
        include $pl;
    }
    /* ===== */

    $t->parse("MAIN.ORDER_ROW");
}

/* === Hook === */
foreach (cot_getextplugins('payordersmarket.purchases.tags') as $pl)
{
    include $pl;
}
/* ===== */

cot_display_messages($t);
