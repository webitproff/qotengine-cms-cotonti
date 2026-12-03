<?php
/**
 * tgm4market.uk.lang.php - Ukrainian language File
 *
 * tgm4market plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4market.uk.lang.php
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

$L['info_name'] = 'Телеграм та Маркет';
$L['info_desc'] = 'Пост у Telegram-канал, офіційний віджет обговорення, оновлення та видалення при редагуванні товару';
$L['info_notes'] = 'Потрібен PHP cURL. Налаштуйте параметри в адмінці: admin.php?m=other&p=tgm4market';

$L['tgm4market_title'] = $L['info_name'];
$L['tgm4market_desc']  = $L['info_desc'];

$L['tgm4market_discussion_title'] = 'Обговорення товару в Telegram';
$L['tgm4market_no_messages'] = 'Поки що немає повідомлень.';
$L['tgm4market_edit_action_label'] = 'Дія з постом у Telegram:';
$L['tgm4market_action_none'] = 'Нічого не робити';
$L['tgm4market_action_new'] = 'Опублікувати як новий';
$L['tgm4market_action_edit'] = 'Оновити існуючий';
$L['tgm4market_new_product_prefix'] = '🔊 У нас новий товар:';

$L['tgm4market_admin_title'] = 'Налаштування конфігурації';
$L['tgm4market_chat_id_market'] = 'Ім\'я користувача каналу (без @, для віджету)';
$L['tgm4market_chat_id_edit'] = '@Ім\'я користувача каналу (для надсилання повідомлень)';
$L['tgm4market_bot_token'] = 'Токен бота';
$L['tgm4market_save_success'] = 'Налаштування збережено';