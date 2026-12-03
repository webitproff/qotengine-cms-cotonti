<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.home.mainpanel
[END_COT_EXT]
==================== */

/**
 * payordersmarket.admin.home.php Admin HOME Page File for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.admin.home.php
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('payordersmarket', 'plug');

// присваиваем шаблону имя части или локации расширения
$tpl_PartExt = 'admin'; // area
$tpl_PartExtSecond = 'home'; // location

// Загружаем шаблон для админки плагина payordersmarket
$mskin = cot_tplfile(['payordersmarket', $tpl_PartExt, $tpl_PartExtSecond], 'plug', true);

// Создаём объект шаблона XTemplate с указанным файлом шаблона в $mskin выше
$tt = new XTemplate($mskin);

$payordersmarketcount = $db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE 1");
$payordersmarketcount = $payordersmarketcount->fetchColumn();

$payordersmarketclaims = $db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE order_status='claim'");
$payordersmarketclaims = $payordersmarketclaims->fetchColumn();

$payordersmarketdone = $db->query("SELECT COUNT(*) FROM $db_payordersmarket WHERE order_status='done'");
$payordersmarketdone = $payordersmarketdone->fetchColumn();

$tt->assign(array(
	'ADMIN_HOME_ORDERS_URL' => cot_url('admin', 'm=other&p=payordersmarket'),
	'ADMIN_HOME_ORDERS_COUNT' => $payordersmarketcount,
	'ADMIN_HOME_CLAIMS_URL' => cot_url('admin', 'm=other&p=payordersmarket&status=claim'),
	'ADMIN_HOME_CLAIMS_COUNT' => $payordersmarketclaims,
	'ADMIN_HOME_DONE_URL' => cot_url('admin', 'm=other&p=payordersmarket&status=done'),
	'ADMIN_HOME_DONE_COUNT' => $payordersmarketdone,
));

$tt->parse('MAIN');

$line = $tt->text('MAIN');
