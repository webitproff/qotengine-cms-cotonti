<?php
/**
 * tgm4page.ru.lang.php - Russian language File
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.ru.lang.php
 *
 * Source: https://github.com/webitproff/telegram-page-cotonti/
 * Demo: https://abuyfile.com/
 *
 * @package tgm4page
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
 
defined('COT_CODE') or die('Wrong URL');


$L['info_name'] = 'Телеграм и Страницы';
$L['info_desc'] = 'Пост в Telegram-канал при добавлении/редактировании страниц, официальный виджет обсуждения';
$L['info_notes'] = 'Требуется PHP cURL. Настройте параметры в админке: admin.php?m=other&p=tgm4page';

$L['tgm4page_title'] = $L['info_name'];
$L['tgm4page_desc']  = $L['info_desc'];

$L['m2t_discussion_title'] = 'Обсуждение страницы в Telegram';
$L['m2t_no_messages'] = 'Пока нет сообщений.';
$L['m2t_edit_action_label'] = 'Действие с постом в Telegram:';
$L['m2t_action_none'] = 'Ничего не делать';
$L['m2t_action_new'] = 'Опубликовать как новый';
$L['m2t_action_edit'] = 'Обновить существующий';
$L['m2t_new_product_prefix'] = '🆕 Новая страница:';

$L['tgm4page_admin_title'] = 'Настройки конфигурации';
$L['tgm4page_chat_id_page'] = 'Username канала (без @, для виджета)';
$L['tgm4page_chat_id_edit'] = '@Username канала (для отправки сообщений)';
$L['tgm4page_bot_token'] = 'Токен бота';
$L['tgm4page_save_success'] = 'Настройки сохранены';