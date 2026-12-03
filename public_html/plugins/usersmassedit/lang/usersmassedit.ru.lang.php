<?php
/**
 * Russian language file for plugin User Mass Edit
 * File: plugins/usersmassedit/lang/usersmassedit.ru.lang.php
 *
 * Все текстовые строки, используемые плагином в интерфейсе Cotonti:
 * - название и описание плагина (info_name, info_desc)
 * - подписи к полям, фильтрам и кнопкам
 *
 * usersmassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 22Th, 2026
 * @package usersmassedit
 * @version 1.1.27
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersmassedit-cotonti
 * @license BSD
 */	
	
defined('COT_CODE') or die('Wrong URL.');

$L['info_name']  = 'User Mass Edit';
$L['info_desc']  = 'Массовое редактирование пользователей: имя, email, пароль, группа, даты, страна, пол, тема, язык и экстраполя.';
$L['info_notes'] = 'Позволяет одновременно изменять все штатные поля пользователей и дополнительные поля.';

$L['usersmassedit_title'] = 'User Mass Edit';
$L['usersmassedit_desc']  = $L['info_desc'];
$L['usersmassedit_name']  = $L['info_name'];

$L['usersmassedit_tab_mainlist'] = 'Список пользователей';
$L['usersmassedit_tab_massedit'] = 'Массовое редактирование';

$L['usersmassedit_save']   = 'Обновить';

$L['usersmassedit_updated']   = 'Обновлено пользователей: %d';
$L['usersmassedit_deleted']   = 'Удалено пользователей: %d';
$L['usersmassedit_no_items']  = 'Нет пользователей, удовлетворяющих условиям фильтра.';

$L['usersmassedit_filter_id']   = 'ID пользователя';
$L['usersmassedit_filter_grp']  = 'Группа';
$L['usersmassedit_filter_cat']  = 'Категория';
$L['usersmassedit_search_sq']   = 'Поиск';
$L['usersmassedit_search_btn']  = 'Фильтр';
$L['usersmassedit_search_reset']= 'Сбросить';
$L['usersmassedit_search_in_name']  = 'Имя';
$L['usersmassedit_search_in_email'] = 'Email';
$L['usersmassedit_search_in_both']  = 'Имя и Email';
$L['usersmassedit_search_result_msg'] = 'Найдено %s (показано %s) по запросу: <strong>%s</strong>';
$L['usersmassedit_search_result_none'] = 'По запросу <strong>%s</strong> ничего не найдено';
$L['usersmassedit_search_declen'] = ['пользователь', 'пользователя', 'пользователей'];

$L['usersmassedit_stats_title'] = 'Статистика';
$L['usersmassedit_stats_total'] = 'Всего пользователей';

$L['usersmassedit_col_id']        = 'ID';
$L['usersmassedit_col_name']      = 'Имя';
$L['usersmassedit_col_email']     = 'Email';
$L['usersmassedit_col_password']  = 'Новый пароль';
$L['usersmassedit_col_maingrp']   = 'Основная группа';
$L['usersmassedit_col_banexpire'] = 'Бан до';
$L['usersmassedit_col_country']   = 'Страна';
$L['usersmassedit_col_timezone']  = 'Часовой пояс';
$L['usersmassedit_col_text']      = 'О себе';
$L['usersmassedit_col_birthdate'] = 'Дата рождения';
$L['usersmassedit_col_gender']    = 'Пол';
$L['usersmassedit_col_hideemail'] = 'Скрыть email';
$L['usersmassedit_col_theme']     = 'Тема';
$L['usersmassedit_col_lang']      = 'Язык';
$L['usersmassedit_col_regdate']   = 'Дата регистрации';
$L['usersmassedit_col_lastlog']   = 'Последний вход';
$L['usersmassedit_col_lastvisit'] = 'Последний визит';
$L['usersmassedit_col_lastip']    = 'Последний IP';
$L['usersmassedit_col_logcount']  = 'Счётчик входов';
$L['usersmassedit_col_delete']    = 'Удалить';

$L['usersmassedit_all_categories'] = 'Все категории';

$L['cfg_perpage']          = 'Пользователей на странице';
$L['cfg_perpage_hint']     = 'Количество записей на страницу';
$L['cfg_show_name']        = 'Показывать колонку Имя';
$L['cfg_show_email']       = 'Показывать колонку Email';
$L['cfg_show_password']    = 'Показывать колонку Пароль';
$L['cfg_show_maingrp']     = 'Показывать колонку Группа';
$L['cfg_show_banexpire']   = 'Показывать колонку Бан до';
$L['cfg_show_country']     = 'Показывать колонку Страна';
$L['cfg_show_timezone']    = 'Показывать колонку Часовой пояс';
$L['cfg_show_text']        = 'Показывать колонку О себе';
$L['cfg_show_birthdate']   = 'Показывать колонку Дата рождения';
$L['cfg_show_gender']      = 'Показывать колонку Пол';
$L['cfg_show_hideemail']   = 'Показывать колонку Скрыть email';
$L['cfg_show_theme']       = 'Показывать колонку Тема';
$L['cfg_show_lang']        = 'Показывать колонку Язык';
$L['cfg_show_regdate']     = 'Показывать колонку Дата регистрации';
$L['cfg_show_lastlog']     = 'Показывать колонку Последний вход';
$L['cfg_show_lastvisit']   = 'Показывать колонку Последний визит';
$L['cfg_show_lastip']      = 'Показывать колонку Последний IP';
$L['cfg_show_logcount']    = 'Показывать колонку Счётчик входов';
$L['cfg_show_delete']      = 'Показывать колонку Удалить';
$L['cfg_show_extrafields'] = 'Показывать экстраполя';