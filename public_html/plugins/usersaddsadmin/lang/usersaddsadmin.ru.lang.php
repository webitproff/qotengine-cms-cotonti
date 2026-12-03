<?php
/**
 * Russian language file for Users Adds Admin
 *
 * File: plugins/usersaddsadmin/lang/usersaddsadmin.ru.lang.php
 *
 * usersaddsadmin plugin for CMF Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 23Th, 2026
 * @package usersaddsadmin
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersaddsadmin-cotonti
 * @license BSD
 */
 
defined('COT_CODE') or die('Wrong URL.');

$L['info_name']  = 'Users Adds Admin';
$L['info_desc']  = 'Ручное создание нового пользователя со всеми стандартными и дополнительными полями из админ-панели';
$L['info_notes'] = '';

$L['usersaddsadmin_title'] = 'Users Adds Admin';
$L['usersaddsadmin_desc']  = $L['info_desc'];

$L['usersaddsadmin_tab_list']   = 'Список пользователей';
$L['usersaddsadmin_tab_create'] = 'Создание пользователя';

$L['usersaddsadmin_save']   = 'Создать пользователя';
$L['usersaddsadmin_created'] = 'Пользователь успешно создан';
$L['usersaddsadmin_create_failed'] = 'Не удалось создать пользователя';
$L['usersaddsadmin_no_items'] = 'Нет пользователей, удовлетворяющих условиям фильтра.';

$L['usersaddsadmin_filter_id']   = 'ID пользователя';
$L['usersaddsadmin_filter_grp']  = 'Группа';
$L['usersaddsadmin_filter_cat']  = 'Категория';
$L['usersaddsadmin_search_sq']   = 'Поиск';
$L['usersaddsadmin_search_btn']  = 'Фильтр';
$L['usersaddsadmin_search_reset'] = 'Сбросить';
$L['usersaddsadmin_search_in_name']  = 'Имя';
$L['usersaddsadmin_search_in_email'] = 'Email';
$L['usersaddsadmin_search_in_both']  = 'Имя и Email';
$L['usersaddsadmin_search_result_msg'] = 'Найдено %s (показано %s) по запросу: <strong>%s</strong>';
$L['usersaddsadmin_search_result_none'] = 'По запросу <strong>%s</strong> ничего не найдено';
$L['usersaddsadmin_search_declen'] = ['пользователь', 'пользователя', 'пользователей'];
$L['usersaddsadmin_all_categories'] = 'Все категории';

$L['usersaddsadmin_stats_title'] = 'Статистика';
$L['usersaddsadmin_stats_total'] = 'Всего пользователей';

$L['usersaddsadmin_col_id']        = 'ID';
$L['usersaddsadmin_col_name']      = 'Имя';
$L['usersaddsadmin_col_email']     = 'Email';
$L['usersaddsadmin_col_password']  = 'Пароль';
$L['usersaddsadmin_col_password_repeat'] = 'Повторите пароль';
$L['usersaddsadmin_col_maingrp']   = 'Основная группа';
$L['usersaddsadmin_col_banexpire'] = 'Бан до';
$L['usersaddsadmin_col_country']   = 'Страна';
$L['usersaddsadmin_col_timezone']  = 'Часовой пояс';
$L['usersaddsadmin_col_text']      = 'О себе';
$L['usersaddsadmin_col_birthdate'] = 'Дата рождения';
$L['usersaddsadmin_col_gender']    = 'Пол';
$L['usersaddsadmin_col_hideemail'] = 'Скрыть email';
$L['usersaddsadmin_col_theme']     = 'Тема';
$L['usersaddsadmin_col_lang']      = 'Язык';
$L['usersaddsadmin_col_regdate']   = 'Дата регистрации';
$L['usersaddsadmin_col_lastlog']   = 'Последний вход';
$L['usersaddsadmin_col_lastvisit'] = 'Последний визит';
$L['usersaddsadmin_col_lastip']    = 'Последний IP';
$L['usersaddsadmin_col_logcount']  = 'Счётчик входов';
$L['usersaddsadmin_col_delete']    = 'Удалить';
$L['usersaddsadmin_col_groups']    = 'Дополнительные группы';

$L['cfg_perpage']       = 'Пользователей на странице';
$L['cfg_perpage_hint']  = 'Количество записей на страницу в списке пользователей';