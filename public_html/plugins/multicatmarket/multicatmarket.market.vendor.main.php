<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=market.vendor.main
[END_COT_EXT]
==================== */

/**
 * Multicat Market plugin for CMF Cotonti
 *
 * Filename: plugins/multicatmarket/multicatmarket.market.vendor.main.php
 *
 * Назначение:
 *   Хук market.vendor.main — добавляет в список категорий продавца
 *   те категории, которые привязаны через мультикатегории (таблица
 *   cot_market_multicats), но не попали в стандартную выборку модуля
 *   Market (потому что для этих товаров они не являются основными).
 *
 *   Дерево категорий строит сам модуль Market — плагин лишь
 *   докидывает к его списку $sql_vendor_cats недостающие строки.
 *   Формат строки, который ожидает модуль:
 *       ['fieldmrkt_cat' => 'код_категории', 'items_count' => N]
 *
 * Date: Sep 13, 2026
 * @package multicatmarket
 * @version 1.3.1
 * @author webitproff
 * @license BSD
 */

use cot\modules\market\inc\MarketDictionary;

defined('COT_CODE') or die('Wrong URL');

Cot::$db->registerTable('market_multicats');

if (empty($vendor_user_id)) {
    return;
}

$db             = Cot::$db;
$vendorId       = (int) $vendor_user_id;
$statePublished = (int) MarketDictionary::STATE_PUBLISHED;

// Для каждой категории, привязанной через мультикатегории,
// считаем, сколько уникальных опубликованных товаров продавца
// в ней видно.
$multiCats = $db->query(
    "SELECT s.structure_code AS code,
            COUNT(DISTINCT p.fieldmrkt_id) AS items_count
     FROM " . $db->market . " AS p
     INNER JOIN " . $db->market_multicats . " AS mc
             ON mc.pcat_page_id = p.fieldmrkt_id
     INNER JOIN " . $db->structure . " AS s
             ON s.structure_id = mc.pcat_cat_id
            AND s.structure_area = 'market'
     WHERE p.fieldmrkt_ownerid = ?
       AND p.fieldmrkt_state = ?
     GROUP BY s.structure_code",
    [$vendorId, $statePublished]
)->fetchAll();

// Докидываем к списку модуля. Если код уже есть в $sql_vendor_cats —
// модуль при построении дерева возьмёт максимальный счётчик из двух,
// так что дубликат не сломает вывод.
foreach ($multiCats as $row) {
    $sql_vendor_cats[] = [
        'fieldmrkt_cat' => (string) $row['code'],
        'items_count'   => (int) $row['items_count'],
    ];
}