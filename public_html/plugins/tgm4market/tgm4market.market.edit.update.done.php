<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=market.edit.update.done
 * [END_COT_EXT]
 */
/**
 * tgm4market.market.edit.update.done.php - // Tag hook (we put our code on 'market.edit.update.done' in the file 
 * market/inc/market.functions.php inside cot_market_update): adding our code to the Product Update Completion Handler
 *
 * tgm4market plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4market.market.edit.update.done.php
 *
 * Source: https://github.com/webitproff/telegram-market-cotonti/
 * Demo: https://abuyfile.com/ru/market/cotonti 
 *
 * @package tgm4market
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('tgm4market', 'plug');

$item_id = (int)$id;
if (!$item_id) return;

$action = cot_import('telegram_action', 'P', 'ALP') ?: 'none';
if ($action === 'none') return;

$config = tgm4market_get_cfg();
$chat_id = trim($config['chat_id_edit']);
if (empty($chat_id)) return;

$item = $db->query(
    "SELECT * FROM $db_market WHERE fieldmrkt_id = ? AND fieldmrkt_state = 0",
    [$item_id]
)->fetch();
if (!$item) return;

$prefix = Cot::$L['tgm4market_new_product_prefix'] ?? '🆕 Новый товар:';
$title = $item['fieldmrkt_title'];
$cost = $item['fieldmrkt_costdflt'] ?? 'уточняйте';
$price_label = Cot::$L['market_price_short'] ?? 'Цена:';
$currency = Cot::$cfg['market']['market_currency'] ?? 'грн.';
$url = $cfg['mainurl'] . '/' . cot_market_url($item, [], '', false);
$text = $prefix . "\n" . $title . "\n" . $price_label . ' ' . $cost . ' ' . $currency . "\n" . $url;

$existing = $db->query(
    "SELECT message_id FROM {$db_x}tgm4market WHERE item_id = ?",
    [$item_id]
)->fetch();

if ($action === 'new') {
    $new_message_id = tgm4market_send_message($chat_id, $text);
    if ($new_message_id) {
        if ($existing) {
            $db->update($db_x . 'tgm4market', ['message_id' => $new_message_id], "item_id = ?", [$item_id]);
        } else {
            $db->insert($db_x . 'tgm4market', ['item_id' => $item_id, 'message_id' => $new_message_id]);
        }
    }
} elseif ($action === 'edit' && $existing) {
    tgm4market_edit_message($chat_id, $existing['message_id'], $text);
}


/* 
  о лимитах Telegram: для sendMessage лимит 4096 символов, для editMessageText — 4096 символов, для сообщений с медиа — 1024. 
 */
/* 
В будущем, когда вы добавите часть описания товара в $text, это будет выглядеть примерно так:
// Извлекаем описание и очищаем от HTML-тегов
$description = strip_tags($item['fieldmrkt_text']);
// Обрезаем до 200–300 символов, чтобы не загромождать сообщение
$short_desc = mb_strlen($description) > 250 ? mb_substr($description, 0, 250) . '…' : $description;

$prefix = Cot::$L['tgm4market_new_product_prefix'] ?? '🆕 Новый товар:';
$title = $item['fieldmrkt_title'];
$cost = $item['fieldmrkt_costdflt'] ?? 'уточняйте';
$price_label = Cot::$L['market_price_short'] ?? 'Цена:';
$currency = Cot::$cfg['market']['market_currency'] ?? 'грн.';
$url = $cfg['mainurl'] . '/' . cot_market_url($item, [], '', false);

// Формируем текст с описанием
$text = $prefix . "\n" .
        $title . "\n" .
        $short_desc . "\n" .
        $price_label . ' ' . $cost . ' ' . $currency . "\n" .
        $url;

// На всякий случай проверяем общую длину (Telegram-лимит 4096 символов)
if (mb_strlen($text) > 4000) {
    $text = mb_substr($text, 0, 4000);
}

$message_id = tgm4market_send_message($chat_id, $text);

Что здесь происходит:

    strip_tags() убирает HTML-теги из описания (если они есть).

    Описание обрезается до 250 символов, чтобы сообщение оставалось читабельным.

    В конец добавляется многоточие …, если описание было длиннее.

    Перед отправкой проверяется общая длина $text и при необходимости обрезается до 4000 символов (запас 96 символов на всякий случай).

Где это менять:

    В файле tgm4market.market.add.add.done.php — для новых товаров.

    В файле tgm4market.market.edit.update.done.php — для редактируемых товаров.

Длина сообщения останется в безопасных пределах, а покупатели получат чуть больше информации о товаре прямо в Telegram.
 */