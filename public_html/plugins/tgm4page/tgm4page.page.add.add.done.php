<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.add.add.done
 * [END_COT_EXT]
 */

/**
 * tgm4page.page.add.add.done.php - // Tag hook (we put our code on 'page.add.add.done' in the file 
 * page/inc/page.functions.php inside cot_page_add): adding our code to The Handler for completing the product addition
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.page.add.add.done.php
 *
 * Source: https://github.com/webitproff/telegram-page-cotonti/
 * Demo: https://abuyfile.com/ru/page/cotonti 
 *
 * @package tgm4page
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('tgm4page', 'plug');

$item_id = (int)$id;
if (!$item_id) return;

// Читаем выбранное действие из формы (по умолчанию 'none', чтобы случайно не отправить)
$action = cot_import('telegram_action', 'P', 'ALP') ?: 'none';
if ($action !== 'new') return;   // Отправляем только если явно выбрано «Опубликовать как новый»

$config = tgm4page_get_cfg();
$chat_id = trim($config['chat_id_edit']);
if (empty($chat_id)) return;

$page = Cot::$db->query(
    "SELECT * FROM " . Cot::$db->pages . " WHERE page_id = ? AND page_state = 0",
    [$item_id]
)->fetch();
if (!$page) return;

$prefix = Cot::$L['m2t_new_product_prefix'] ?? '🆕 Новая страница:';
$title = $page['page_title'];
$url = Cot::$cfg['mainurl'] . '/' . cot_page_url($page, [], '', false);
$text = $prefix . ' ' . $title . "\n" . $url;

$message_id = tgm4page_send_message($chat_id, $text);
if ($message_id) {
    Cot::$db->insert(Cot::$db->tgm4page, [
        'item_id' => $item_id,
        'message_id' => $message_id
    ]);
}