<?php
/**
 * Russian language file for plugin Page Mass Edit
 * File: plugins/pagemassedit/lang/pagemassedit.ru.lang.php
 *
 * Все текстовые строки, используемые плагином в интерфейсе Cotonti:
 * - название и описание плагина (info_name, info_desc)
 * - подписи к полям, фильтрам и кнопкам
 *
 * pagemassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 9Th, 2026
 * @package pagemassedit
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/pagemassedit-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА) – системные ключи
// ========================
$L['info_name']  = 'Page Mass Edit';
$L['info_desc']  = 'Массовое редактирование страниц: заголовки, алиасы, мета-теги, ключевые слова, автор, категория, статус, даты начала/окончания, файл, URL, парсер и экстраполя.';
$L['info_notes'] = 'Позволяет одновременно изменять заголовки, алиасы, мета-теги, ключевые слова, категории, статусы и любые дополнительные поля страниц.';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['pagemassedit_title'] = $L['info_name'];
$L['pagemassedit_desc']  = $L['info_desc'];
$L['pagemassedit_name']  = $L['info_name'];

// ========================
// ВКЛАДКИ
// ========================
$L['pagemassedit_tab_mainlist'] = 'Список страниц';
$L['pagemassedit_tab_massedit'] = 'Массовое редактирование';

// ========================
// СООБЩЕНИЯ
// ========================
$L['pagemassedit_updated']           = 'Обновлено страниц: %d';
$L['pagemassedit_nothing_selected']  = 'Не выбраны страницы или не отмечены поля для изменения.';
$L['pagemassedit_deleted']           = 'Удалено страниц: %d';

// ========================
// ФИЛЬТРЫ И КНОПКИ
// ========================
$L['pagemassedit_filter_cat']       = 'Категория';
$L['pagemassedit_filter_title']     = 'Название содержит';
$L['pagemassedit_filter_id_from']   = 'ID от';
$L['pagemassedit_filter_id_to']     = 'до';
$L['pagemassedit_filter_submit']    = 'Применить фильтр';
$L['pagemassedit_filter_id']        = 'ID страницы';
$L['pagemassedit_save']             = 'Сохранить изменения';
$L['pagemassedit_no_items']         = 'Нет страниц, удовлетворяющих условиям фильтра.';
$L['pagemassedit_filter_state']     = 'Статус';

// ========================
// ПОИСК
// ========================
$L['pagemassedit_search_sq']          = 'Поиск';
$L['pagemassedit_search_cat']         = 'Категория';
$L['pagemassedit_search_btn']         = 'Фильтр';
$L['pagemassedit_search_reset']       = 'Сбросить';
$L['pagemassedit_search_in_title']    = 'Название';
$L['pagemassedit_search_in_full']     = 'Название и текст';
$L['pagemassedit_search_in_desc']     = 'Описание';
$L['pagemassedit_search_result_msg']  = 'Найдено %s (показано %s) по запросу: <strong>%s</strong>';
$L['pagemassedit_search_result_none'] = 'По запросу <strong>%s</strong> ничего не найдено';
$L['pagemassedit_search_declen']      = ['страница', 'страницы', 'страниц'];

// ========================
// НАЗВАНИЯ КОЛОНОК ТАБЛИЦЫ
// ========================
$L['pagemassedit_col_id']        = 'ID';
$L['pagemassedit_col_title']     = 'Заголовок';
$L['pagemassedit_col_alias']     = 'Алиас';
$L['pagemassedit_col_metatitle'] = 'Meta Title';
$L['pagemassedit_col_metadesc']  = 'Meta Description';
$L['pagemassedit_col_keywords']  = 'Ключевые слова';
$L['pagemassedit_col_author']    = 'Автор';
$L['pagemassedit_col_cat']       = 'Категория';
$L['pagemassedit_col_state']     = 'Статус';
$L['pagemassedit_col_begin']     = 'Начало публикации';
$L['pagemassedit_col_expire']    = 'Окончание публикации';
$L['pagemassedit_col_file']      = 'Файл';
$L['pagemassedit_col_url']       = 'URL';
$L['pagemassedit_col_parser']    = 'Парсер';
$L['pagemassedit_col_updated']   = 'Изменён';
$L['pagemassedit_col_delete']    = 'Удалить';

// ========================
// НАСТРОЙКИ ПЛАГИНА (АДМИНКА)
// ========================
$L['cfg_perpage']              = 'Страниц в списке/таблице';
$L['cfg_perpage_hint']         = 'Элементы на странице в списке массового редактирования';
$L['cfg_show_id']              = 'Показывать колонку ID';
$L['cfg_show_id_hint']         = 'Установка скрывает или показывает поле ID страницы';
$L['cfg_show_title']           = 'Показывать колонку Заголовок';
$L['cfg_show_title_hint']      = 'Установка скрывает или показывает поле Заголовок';
$L['cfg_show_alias']           = 'Показывать колонку Алиас';
$L['cfg_show_alias_hint']      = 'Установка скрывает или показывает поле Алиас';
$L['cfg_show_metatitle']       = 'Показывать колонку Meta Title';
$L['cfg_show_metatitle_hint']  = 'Установка скрывает или показывает поле Meta Title';
$L['cfg_show_metadesc']        = 'Показывать колонку Meta Description';
$L['cfg_show_metadesc_hint']   = 'Установка скрывает или показывает поле Meta Description';
$L['cfg_show_keywords']        = 'Показывать колонку Ключевые слова';
$L['cfg_show_keywords_hint']   = 'Установка скрывает или показывает поле Ключевые слова';
$L['cfg_show_author']          = 'Показывать колонку Автор';
$L['cfg_show_author_hint']     = 'Установка скрывает или показывает поле Автор';
$L['cfg_show_cat']             = 'Показывать колонку Категория';
$L['cfg_show_cat_hint']        = 'Установка скрывает или показывает поле Категория';
$L['cfg_show_state']           = 'Показывать колонку Статус';
$L['cfg_show_state_hint']      = 'Установка скрывает или показывает поле Статус';
$L['cfg_show_begin']           = 'Показывать колонку Начало публикации';
$L['cfg_show_begin_hint']      = 'Установка скрывает или показывает поле Начало публикации';
$L['cfg_show_expire']          = 'Показывать колонку Окончание публикации';
$L['cfg_show_expire_hint']     = 'Установка скрывает или показывает поле Окончание публикации';
$L['cfg_show_file']            = 'Показывать колонку Файл';
$L['cfg_show_file_hint']       = 'Установка скрывает или показывает поле Файл';
$L['cfg_show_url']             = 'Показывать колонку URL';
$L['cfg_show_url_hint']        = 'Установка скрывает или показывает поле URL';
$L['cfg_show_parser']          = 'Показывать колонку Парсер';
$L['cfg_show_parser_hint']     = 'Установка скрывает или показывает поле Парсер';
$L['cfg_show_updated']         = 'Показывать колонку Изменён';
$L['cfg_show_updated_hint']    = 'Установка скрывает или показывает поле Изменён';
$L['cfg_show_delete']          = 'Показывать колонку Удалить';
$L['cfg_show_delete_hint']     = 'Установка скрывает или показывает поле Удалить';
$L['cfg_show_extrafields']     = 'Показывать экстраполя';
$L['cfg_show_extrafields_hint']= 'Установка скрывает или показывает дополнительные поля (экстраполя)';
$L['cfg_blacklist_cats']      = 'Чёрный список категорий';
$L['cfg_blacklist_cats_hint'] = 'Коды категорий через запятую, которые будут скрыты в выпадающих списках выбора категорий';