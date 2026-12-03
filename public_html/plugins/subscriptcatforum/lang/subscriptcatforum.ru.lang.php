<?php
/**
 * Плагин подписки на категории форумов для Cotonti 0.9.26, PHP 8.4+
 * Русские строки значений для локализации плагина SubscriptCatForum
 * Filename: plugins/subscriptcatforum/lang/subscriptcatforum.ru.lang.php
 *
 * Дата: 12 марта 2026
 * @package subscriptcatforum
 * @version 2.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff?tab=repositories
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

/**
 * Информация о плагине
 */
$L['info_name'] = 'Подписка на обновления форума';
$L['info_desc'] = 'Плагин для подписки на уведомления по электронной почте о новых событиях (новая тема, сообщение в теме, тема перемещена) в категориях форума.';
$L['info_notes'] = '<a href="https://github.com/webitproff/cot-subscriptcatforum" target="_blank">
<abbr title="Актуальная версия плагина и документация" class="initialism"><strong>(Исходный код на GitHub)</strong></abbr>
</a>';

/**
 * Строки панели администратора
 */
$L['subscriptcatforum_title'] = $L['info_name']; // Название плагина в админ-панели
$L['subscriptcatforum_desc'] = $L['info_desc'];   // Описание плагина в админ-панели
$L['subscriptcatforum_admin'] = 'Подписки форума. Администрирование';

/**
 * Строки фронтенда (публичная часть сайта)
 */
$L['subscriptcatforum_title_link'] = 'Подписка на обновления форума'; 

$L['subscriptcatforum_choose_forums'] = 'Выберите разделы форума, на которые вы хотите подписаться';
$L['subscriptcatforum_update'] = 'Обновить подписку';
$L['subscriptcatforum_updated'] = 'Подписка успешно обновлена.';
$L['subscriptcatforum_no_forums_selected'] = 'Не выбрано ни одного раздела форума.';