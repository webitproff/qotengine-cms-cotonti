<?php
	// plugins/toc_autotitles_page/lang/toc_autotitles_page.ru.lang.php
defined('COT_CODE') or die('Wrong URL.');


// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА)
// ========================
$L['info_name']  = 'TOC AutoTitles Page';
$L['info_desc']  = 'Modern table of contents: scroll-spy, smooth scroll, reading progress, collapsible sections, sticky sidebar, dark mode. Own template, own CSS, own JS.';
$L['info_notes'] = 'Актуальная версия <a target="_blank" href="https://github.com/webitproff/toc_autotitles_page-cotonti"><strong>по ссылке на GitHub</strong></a>';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['toc_autotitles_page_title'] = $L['info_name'];
$L['toc_autotitles_page_desc']  = $L['info_desc'];
$L['toc_autotitles_page_name']  = $L['info_name'];
$L['toc_autotitles_page_subtitle'] = 'Modern table of contents with AutoTitles Page';

// ========================
// Plugin config
// ========================
$L['cfg_toc_elements']                 = 'HTML-теги заголовков для оглавления';
$L['cfg_toc_elements_hint']            = 'Например: h2,h3,h4';
$L['cfg_toc_position']                 = 'Расположение оглавления';
$L['cfg_toc_position_hint']            = 'Сверху, в сайдбаре или оба';
$L['cfg_toc_position_params']          = ['Сверху', 'В сайдбаре', 'Оба'];
$L['cfg_toc_numbering']                = 'Иерархическая нумерация';
$L['cfg_toc_numbering_hint']           = 'Нумерация вида 1, 1.1, 1.1.1';
$L['cfg_toc_smooth_scroll']            = 'Плавная прокрутка';
$L['cfg_toc_smooth_scroll_hint']       = 'Анимация при переходе по ссылкам';
$L['cfg_toc_scroll_offset']            = 'Отступ прокрутки (px)';
$L['cfg_toc_scroll_offset_hint']       = 'Высота фиксированной шапки';
$L['cfg_toc_sticky']                   = 'Липкое оглавление в сайдбаре';
$L['cfg_toc_sticky_hint']              = 'Остаётся видимым при прокрутке';
$L['cfg_toc_collapsible']              = 'Сворачиваемые секции';
$L['cfg_toc_collapsible_hint']         = 'Разрешить сворачивать подразделы';
$L['cfg_toc_collapsed_default']        = 'Свёрнуто по умолчанию';
$L['cfg_toc_collapsed_default_hint']   = 'Оглавление изначально свёрнуто';
$L['cfg_toc_show_progress']            = 'Индикатор прогресса чтения';
$L['cfg_toc_show_progress_hint']       = 'Полоса прогресса чтения';
$L['cfg_toc_show_scrolltop']           = 'Кнопка «Наверх»';
$L['cfg_toc_show_scrolltop_hint']      = 'Плавающая кнопка возврата наверх';
$L['cfg_toc_dark_mode']                = 'Поддержка тёмной темы';
$L['cfg_toc_dark_mode_hint']           = 'Автоопределение тёмной темы';
$L['cfg_toc_max_depth']                = 'Максимальная глубина';
$L['cfg_toc_max_depth_hint']           = 'Максимальный уровень вложенности';
$L['cfg_toc_max_depth_params']         = ['2', '3', '4', '5'];
$L['cfg_toc_exclude_headings']         = 'Исключить заголовки по ID';
$L['cfg_toc_exclude_headings_hint']    = 'ID через запятую';

$L['toc_autotitles_page_contens_title']      = 'Содержание';
$L['toc_autotitles_page_scroll_top'] = 'Наверх';