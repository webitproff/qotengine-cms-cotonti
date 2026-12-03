<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=forums.editpost.update.done
 * [END_COT_EXT]
 */
/**
 * featuredproductstopic.forums.editpost.update.done.php - Registration of hooks in the system core to connect the logic of our file to the declared hook or hooks. File for the Plugin Featured Products from Market PRO in Topic of Forums Module
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductstopic.forums.editpost.update.done.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductstopic
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

global $db, $db_market, $db_x, $cfg, $q;

$topic_id = (int)$q;
if ($topic_id <= 0) {
    return;
}

$max_page = (int)($cfg['plugin']['featuredproductstopic']['maxitems_topic_fpft'] ?? 5);
if ($max_page < 1) $max_page = 5;

$db_featured_prds_topic = $db_x . 'featured_prds_topic';

// Удаляем старые записи
$db->delete($db_featured_prds_topic, "fpft_from_id = ?", [$topic_id]);

// Импорт массива из формы — имя поля featured_product_id[0], featured_product_id[1]...
$featured_product_ids = cot_import('featured_product_id', 'P', 'ARR');

if (!is_array($featured_product_ids) || empty($featured_product_ids)) {
    return;
}

$used = [];
$order = 0;

foreach ($featured_product_ids as $index => $val) {
    $rel_id = (int)trim($val);
    if ($rel_id < 1 || $rel_id == $topic_id || in_array($rel_id, $used)) {
        continue;
    }

    // Проверяем существование товара
    $exists = $db->query(
        "SELECT 1 FROM $db_market WHERE fieldmrkt_id = ? AND fieldmrkt_state = 0",
        [$rel_id]
    )->fetchColumn();

    if (!$exists) continue;

    // Вставляем
    $db->insert($db_featured_prds_topic, [
        'fpft_from_id' => $topic_id,
        'fpft_to_id'   => $rel_id,
        'fpft_order'   => $order++
    ]);

    $used[] = $rel_id;

    if ($order >= $max_page) break;
}