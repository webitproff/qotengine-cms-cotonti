<?php
/**
 * payordersmarket.order.php File for the Plugin Pay Orders in Market
 * 
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.order.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');
$id = cot_import('id', 'G', 'INT');
$key = cot_import('key', 'G', 'TXT');
$a = cot_import('a', 'G', 'ALP'); // обязательно, используется в claim
list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'payordersmarket');
cot_block($usr['auth_read']);
if ($id > 0) {
    $sql = $db->query("SELECT * FROM $db_payordersmarket AS o
                       WHERE " . (!$cfg['plugin']['payordersmarket']['showneworderswithoutpayment'] ? "order_status!='new' AND " : "") . " order_id = ? LIMIT 1",
                       [$id]);
}
if (!$id || !$sql || $sql->rowCount() == 0) {
    cot_die_message(404, TRUE);
}
$payOrder = $sql->fetch();
cot_block($usr['isadmin'] || $usr['id'] == $payOrder['order_userid'] || $usr['id'] == $payOrder['order_seller'] || (!empty($key) && $usr['id'] == 0));
if ($usr['id'] == 0) {
    $hash = sha1($payOrder['order_email'] . '&' . $payOrder['order_id']);
    cot_block($key == $hash);
}
/* === Hook === */
foreach (cot_getextplugins('payordersmarket.order.first') as $pl) {
    include $pl;
}
/* ===== */
$out['subtitle'] = $L['payordersmarket_title'];
$out['head'] .= $R['code_noindex'];
// присваиваем шаблону имя части или локации расширения
$tpl_PartExt = 'order';
// Загружаем шаблон для админки плагина payordersmarket
$mskin = cot_tplfile(['payordersmarket', $tpl_PartExt], 'plug');
// объект шаблона создаем после загрузки всего, что "прицепилось" на "main"
/* === Hook === */
foreach (cot_getextplugins('payordersmarket.order.main') as $pl) {
    include $pl;
}
/* ===== */
// Создаём объект шаблона XTemplate с указанным файлом шаблона в $mskin выше
$t = new XTemplate($mskin);
$catpatharray = [];
$catpatharray[] = [cot_url('market'), $L['market_title_general']];
$catpatharray[] = ['', $L['payordersmarket_title']];
$catpath = cot_breadcrumbs($catpatharray, $cfg['homebreadcrumb'], true);
$t->assign([
    'BREADCRUMBS' => $catpath,
]);
cot_display_messages($t);
$t->assign(cot_generate_usertags($payOrder['order_seller'], 'ORDER_SELLER_'));
$t->assign(cot_generate_usertags($payOrder['order_userid'], 'ORDER_CUSTOMER_'));
$t->assign([
    'ORDER_ID' => $payOrder['order_id'],
    'ORDER_COUNT' => $payOrder['order_count'],
    'ORDER_COST' => $payOrder['order_cost'],
    'ORDER_COMMENT' => $payOrder['order_text'],
    'ORDER_EMAIL' => $payOrder['order_email'],
    'ORDER_PAID' => $payOrder['order_paid'],
    'ORDER_DONE' => $payOrder['order_done'],
    'ORDER_STATUS' => $payOrder['order_status'],
    'ORDER_LOCALSTATUS' => $L['payordersmarket_status_' . $payOrder['order_status']],
    'ORDER_WARRANTYDATE'=> $payOrder['order_paid'] + $cfg['plugin']['payordersmarket']['warranty'] * 60 * 60 * 24,
]);
// Товары в заказе
$items_sql = $db->query("SELECT oi.*, m.fieldmrkt_id, m.fieldmrkt_title, m.fieldmrkt_alias, m.fieldmrkt_paidfile
                         FROM $db_payordersmarket_order_items AS oi
                         LEFT JOIN $db_market AS m ON m.fieldmrkt_id = oi.order_item_productid
                         WHERE oi.order_item_orderid = ?", [$payOrder['order_id']]);

// === Добавлена поддержка мультиязычности для товаров в странице заказа (i18n4marketpro) ===
$current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];

$has_download = false;
while ($item = $items_sql->fetch()) {
    // Применяем перевод названия товара (и desc/text для полноты)
    if (cot_plugin_active('i18n4marketpro') && $current_locale !== Cot::$cfg['defaultlang'] && !empty($item['fieldmrkt_id'])) {
        global $db_i18n4marketpro_pages;

        $translation = Cot::$db->query(
            "SELECT ipage_title, ipage_desc, ipage_text
             FROM $db_i18n4marketpro_pages
             WHERE ipage_id = ? AND ipage_locale = ? LIMIT 1",
            [$item['fieldmrkt_id'], $current_locale]
        )->fetch();

        if ($translation) {
            if (!empty($translation['ipage_title'])) {
                $item['fieldmrkt_title'] = $translation['ipage_title'];
            }
            if (!empty($translation['ipage_desc'])) {
                $item['fieldmrkt_desc'] = $translation['ipage_desc'];
            }
            if (!empty($translation['ipage_text'])) {
                $item['fieldmrkt_text'] = $translation['ipage_text'];
            }
        }
    }

    // Получаем ПОЛНЫЕ данные товара для cot_generate_markettags
    $item_data = $db->query(
        "SELECT * FROM $db_market WHERE fieldmrkt_id = ? LIMIT 1",
        [$item['order_item_productid']]
    )->fetch();

    // Если товар найден — генерируем теги (с уже переведёнными полями)
    if ($item_data) {
        // Применяем переведённые значения к полному массиву товара
        if (isset($item['fieldmrkt_title'])) {
            $item_data['fieldmrkt_title'] = $item['fieldmrkt_title'];
        }
        if (isset($item['fieldmrkt_desc'])) {
            $item_data['fieldmrkt_desc'] = $item['fieldmrkt_desc'];
        }
        if (isset($item['fieldmrkt_text'])) {
            $item_data['fieldmrkt_text'] = $item['fieldmrkt_text'];
        }

        $t->assign(cot_generate_markettags(
            $item_data,
            'ITEM_ORDER_MARKET_',
            100,
            $usr['isadmin'],
            false
        ));
    }

    $t->assign([
        'ITEM_ROW_ID' => $item['order_item_productid'],
        'ITEM_ROW_QTY' => $item['order_item_qty'],
        'ITEM_ROW_PRICE' => $item['order_item_price'],
        'ITEM_ROW_SUBTOTAL' => $item['order_item_subtotal'],
    ]);
    $payOrderWithItem = $payOrder;
    $payOrderWithItem['order_item_id'] = $item['order_item_id'];
    $payOrderWithItem['fieldmrkt_paidfile'] = $item['fieldmrkt_paidfile'];
    $download_url = payordersmarket_generate_download_link(
        $payOrderWithItem,
        $usr,
        $cfg,
        $db_market
    );
    if ($download_url !== '') {
        $has_download = true;
        $t->assign('ITEM_ROW_DOWNLOAD', $download_url);
        $t->parse('MAIN.ITEM_ROW.DOWNLOAD');
    }
    $t->parse('MAIN.ITEM_ROW');
}
// === Конец добавления мультиязычности ===
if ($has_download) {
    $t->parse('MAIN.DOWNLOAD_SECTION');
}
// Claim-блок 
if ($payOrder['order_status'] == 'claim') {
    $t->assign([
        'CLAIM_DATE' => $payOrder['order_claim'],
        'CLAIM_TEXT' => $payOrder['order_claimtext'],
    ]);
    foreach (cot_getextplugins('payordersmarket.order.claim') as $pl) {
        include $pl;
    }
    if ($usr['isadmin']) {
        if ($a == 'acceptclaim') {
            $rorder = [
                'order_cancel' => $sys['now'],
                'order_status' => 'cancel'
            ];
            if ($db->update($db_payordersmarket, $rorder, 'order_id=' . $id)) {
                if ($payOrder['order_userid'] > 0) {
                    $items_sql = $db->query("SELECT order_item_title FROM $db_payordersmarket_order_items WHERE order_item_orderid = ?", [$id]);
                    $titles = [];
                    while ($item = $items_sql->fetch()) {
                        $titles[] = $item['order_item_title'];
                    }
                    $product_title = implode(', ', $titles);
                    $payinfo = [
                        'pay_userid' => $payOrder['order_userid'],
                        'pay_area' => 'balance',
                        'pay_code' => 'market:' . $payOrder['order_id'],
                        'pay_summ' => $payOrder['order_cost'],
                        'pay_cdate' => $sys['now'],
                        'pay_pdate' => $sys['now'],
                        'pay_adate' => $sys['now'],
                        'pay_status' => 'done',
                        'pay_desc' => cot_rc($L['payordersmarket_claim_payments_customer_desc'], [
                            'product_title' => $product_title,
                            'order_id' => $payOrder['order_id']
                        ])
                    ];
                    $db->insert($db_payments, $payinfo);
                }
                $seller = $db->query("SELECT * FROM $db_users WHERE user_id = ?", [$payOrder['order_seller']])->fetch();
                if ($payOrder['order_userid'] > 0) {
                    $customer = $db->query("SELECT * FROM $db_users WHERE user_id = ?", [$payOrder['order_userid']])->fetch();
                } else {
                    $customer = ['user_name' => $payOrder['order_email'], 'user_email' => $payOrder['order_email']];
                }
                $items_sql = $db->query("SELECT order_item_productid, order_item_title FROM $db_payordersmarket_order_items WHERE order_item_orderid = ?", [$id]);
                $product_info = [];
                while ($item = $items_sql->fetch()) {
                    $product_info[] = '[ID ' . $item['order_item_productid'] . '] ' . $item['order_item_title'];
                }
                $product_titles = implode(', ', $product_info);
                $rsubject = cot_rc($L['payordersmarket_acceptclaim_mail_toseller_header'], ['order_id' => $payOrder['order_id'], 'product_title' => $product_titles]);
                $rbody = cot_rc($L['payordersmarket_acceptclaim_mail_toseller_body'], [
                    'product_id' => '',
                    'product_title' => $product_titles,
                    'order_id' => $payOrder['order_id'],
                    'sitename' => $cfg['maintitle'],
                    'link' => COT_ABSOLUTE_URL . cot_url('payordersmarket', "id=" . $payOrder['order_id'], '', true)
                ]);
                cot_mail($seller['user_email'], $rsubject, $rbody);
                $rsubject = cot_rc($L['payordersmarket_acceptclaim_mail_tocustomer_header'], ['order_id' => $payOrder['order_id'], 'product_title' => $product_titles]);
                $rbody = cot_rc($L['payordersmarket_acceptclaim_mail_tocustomer_body'], [
                    'product_id' => '',
                    'product_title' => $product_titles,
                    'order_id' => $payOrder['order_id'],
                    'sitename' => $cfg['maintitle'],
                    'link' => COT_ABSOLUTE_URL . cot_url('payordersmarket', "id=" . $payOrder['order_id'], '', true)
                ]);
                foreach (cot_getextplugins('payordersmarket.order.acceptclaim.done') as $pl) {
                    include $pl;
                }
                cot_mail($customer['user_email'], $rsubject, $rbody);
                cot_redirect(cot_url('payordersmarket', 'm=order&id=' . $id, '', true));
                exit;
            }
            cot_redirect(cot_url('payordersmarket', 'm=order&id=' . $id, '', true));
            exit;
        }
        if ($a == 'cancelclaim') {
            $rorder = [
                'order_claim' => 0,
                'order_status' => 'paid'
            ];
            if ($db->update($db_payordersmarket, $rorder, 'order_id=' . $id)) {
                $customer = $db->query("SELECT * FROM $db_users WHERE user_id = ?", [$payOrder['order_userid']])->fetch();
                $items_sql = $db->query("SELECT order_item_title FROM $db_payordersmarket_order_items WHERE order_item_orderid = ?", [$id]);
                $titles = [];
                while ($item = $items_sql->fetch()) {
                    $titles[] = $item['order_item_title'];
                }
                $product_title = implode(', ', $titles);
                $rsubject = cot_rc($L['payordersmarket_cancelclaim_mail_tocustomer_header'], ['order_id' => $payOrder['order_id'], 'product_title' => $product_title]);
                $rbody = cot_rc($L['payordersmarket_cancelclaim_mail_tocustomer_body'], [
                    'product_title' => $product_title,
                    'order_id' => $payOrder['order_id'],
                    'sitename' => $cfg['maintitle'],
                    'link' => COT_ABSOLUTE_URL . cot_url('payordersmarket', "id=" . $payOrder['order_id'], '', true)
                ]);
                foreach (cot_getextplugins('payordersmarket.order.cancelclaim.done') as $pl) {
                    include $pl;
                }
                cot_mail($customer['user_email'], $rsubject, $rbody);
            }
            cot_redirect(cot_url('payordersmarket', 'm=order&id=' . $id, '', true));
            exit;
        }
        $t->parse('MAIN.CLAIM.ADMINCLAIM');
    }
    $t->parse('MAIN.CLAIM');
}
/* === Hook === */
foreach (cot_getextplugins('payordersmarket.order.tags') as $pl) {
    include $pl;
}
/* ===== */