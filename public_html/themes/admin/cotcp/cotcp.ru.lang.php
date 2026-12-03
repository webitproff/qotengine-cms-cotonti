<?php
/**
 * CotCP - Admin Theme for Cotonti
 * 
 * File: cotcp.ru.lang.php
 * Placement: /themes/admin/cotcp/cotcp.ru.lang.php
 * Description: Файл русской локализации темы. "CotCP" - Admin Theme for CMF Cotonti Control Panel
 * 		 Содержит все пользовательские строки 
 * 		 Префикс строк темы: cotcp_
 * Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
 * Dependencies:
 * 		 Bootstrap 5.3.+ (https://getbootstrap.com/);
 * 		 Font Awesome Free 7.3 (https://fontawesome.com/)
 * Theme: CotCP
 * Version: 3.3.27
 * Created: 01 May 2025
 * Updated: 30 Oct 2026
 * Copyright (c) 2026 webitproff | https://github.com/webitproff
 * Source: . . . . . . . . . https://github.com/webitproff/cotcp/
 * Page in Marcetplace : . . https://abuyfile.com/en/market/cotonti/themes/cotcp
 * YouTube : 
 * Help and support: . . . . https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
 *
 * 
 * @package cotcp
 * @version 3.3.27  
 * @author webitproff 
 * @copyright (c) 2026 webitproff | https://github.com/webitproff 
 * @license BSD (Free distribution with saving Copyright (c) 2026 webitproff)   
 */ 
 
/**
 * ======================================================================
 * СПРАВКА: ПОРЯДОК ЗАГРУЗКИ ЯЗЫКОВЫХ СТРОК В COTONTI
 * ======================================================================
 *
 * Файл themes/admin/cotcp/cotcp.ru.lang.php (и .en.lang.php)
 * подключается в system/common.php **ДО** хука `global`.
 *
 * Последовательность в common.php (упрощённо):
 *
 *   1. Cot::init()                         — инициализация фасада Cot
 *   2. cot_langfile('main'/'users'/'admin') — языки ядра
 *   3. require_once $usr['theme_lang']     — ← ЗДЕСЬ загружается этот файл themes/admin/cotcp/cotcp.ru.lang.php
 *      $usr['theme_lang'] = "{$cfg['themes_dir']}/admin/{$cfg['admintheme']}/{$cfg['admintheme']}.{$usr['lang']}.lang.php";
 *   4. ресурсы, иконки, anti-XSS и т.д.
 *   5. хук `global`                        — только здесь модули
 *                                            (market.global.php →
 *                                             cot_incfile('market') →
 *                                             cot_langfile('market'))
 *
 * Следствие:
 *   На момент выполнения строк этого файла
 *   ключи модуля Market (и любых других модулей/плагинов)
 *   в массиве Cot::$L ещё могут отсутствовать.
 *
 * Правило:
 *   Обращаемся к Cot::$L['Ключ_строки_локализации'] напрямую если он достоверно существует в файлах локализации системы,
 *   например /lang/ru/main.ru.lang.php
 *   В остальных случаях никогда не обращайтесь напрямую к Cot::$L['Ключ_строки_локализации']
 *   без проверки. Используйте isset() или оператор ?? с запасным значением.
 *   например:
 *   1. $market_title = isset(Cot::$L['Market']) ? Cot::$L['Market'] : 'Market PRO'; // как бы еще по старому
 *   или 
 *   1. $market_title = Cot::$L['comments_title'] ?? 'Market PRO'; // оператор объединения с null (??)
 *   «Присвоить переменной $market_title значение Cot::$L['Market'], а если его нет или оно равно null — то строку 'Market PRO'»
 *   только после этого обращаемся:
 *   2. $L['cotcp_market_title'] = 'Модуль ' . $market_title . ', таблица ' . Cot::$db_x . 'market ';
 *
 * Рекомендуемый запасной текст:
 *   'Market PRO' — соответствует $L['info_name'] / $L['Market']
 *   в modules/market/lang/market.ru.lang.php
 *
 * ======================================================================
 */

defined('COT_CODE') or die('Wrong URL.');

/**
 * ============================================================================
 * ОГЛАВЛЕНИЕ ФАЙЛА (порядок секций)
 * ----------------------------------------------------------------------------
 *   1. ЯДРО (СИСТЕМА)              — сводка о среде/БД, конфигурация ядра,
 *                                     структура, права групп, extrafields,
 *                                     детали расширений, логирование.
 *   2. МОДУЛИ                       — Pages, Forums, Users, Market, PFS, и т.д
 *                                     Comments: их конфиг, админки, сайдбары.
 *   3. ПЛАГИНЫ                      — Contact, Comments, Extrafields i18n и т.д
 *   4. УВЕДОМЛЕНИЯ И ПРЕДУПРЕЖДЕНИЯ — алерты, модалки, нотификации.
 *   5. ТЕКСТЫ СПРАВОК               — длинные help-блоки (admhelp_*,
 *                                     help_field_*, *_hint_html), а также
 *                                     переопределения help-ключей ядра.  и т.д
 *   6. ЭЛЕМЕНТЫ ИНТЕРФЕЙСА          — мега-меню (aside, колонки, кнопки),
 *                                     шапка/подвал, утилиты, заглушки.
 *   7. ВСЁ ОСТАЛЬНОЕ                — переопределения ресурсов Cotonti
 *                                     ($L['Home'], $L['News'], $Ls['Hits']
 *                                     и т.п.), разрозненные служебные ключи.
 * ============================================================================
 */


/* ============================================================================
 * ============================================================================
 * СЕКЦИЯ 1. ЯДРО (СИСТЕМА)
 * ============================================================================
 * ============================================================================ */

// Раннее объявление ключа: на него ссылаются три extrafields-блока ниже
// ($L['cotcp_extrafields_db_xtradbrow*_config_edit_title']).
// Полное объявление (с _hint) — в секции 3 (плагины).
$L['cotcp_config_edit_plug_title'] = 'Настройки плагина';


/* ============================================================
 * ADMIN HOME — инфо о среде и БД (cot_generate_infotags)
 * ============================================================ */


$L['cotcp_home_cotonti_version'] = 'Версия Cotonti';
$L['cotcp_home_db_version']      = 'Версия БД';
$L['cotcp_home_db_total_rows']   = 'Всего строк в БД';
$L['cotcp_home_db_datassize']    = 'Размер данных';
$L['cotcp_home_db_indexsize']    = 'Размер индексов';
$L['cotcp_home_db_totalsize']    = 'Общий размер БД';
$L['cotcp_home_totalplugins']    = 'Плагинов установлено';
$L['cotcp_home_totalhooks']      = 'Хуков зарегистрировано';


/* ============================================================
 * CONFIG / ADMINISTRATION
 * (часть про ядро; части про модули и плагины — в секциях 2 и 3)
 * ============================================================ */

$L['cotcp_config_edit_core_title']           = 'Настройки системы';
$L['cotcp_config_edit_core_title_hint']      = ''
    . 'Просмотр и редактирование установок конфигурации системы '
    . 'или отдельных частей ядра';


/* ============================================================
 * CONFIG / ADMINISTRATION — администрирование / разработчики
 * (часть про ядро; части про модули и плагины — в секциях 2 и 3)
 * ============================================================ */

$L['cotcp_development_element_title']         = ''
    . 'Элементы, кнопки и ссылки с информацией для разработчика.';
$L['adm_hooks_in_file']                       = 'Заголовок хука в файле';
$L['adm_hooks_installed']                     = 'Хуки в БД';


/* ============================================================
 * EXTENSIONS DETAILS — блок DETAILS (admin/extensions)
 * ============================================================ */

$L['cotcp_title_extention']                   = 'Название расширения';
$L['cotcp_alert_extention']                   = ''
    . 'Совместная установка «коробочных» и сторонних расширений, '
    . 'в той или иной конфигурации может вызывать конфликты!<br /> '
    . '<b>Перед установкой всегда делайте резервную копию «БД» - базы данных.</b>';
$L['cotcp_details_title_extention']           = 'Детальная информация о расширении';
$L['cotcp_details_link_extention']            = 'Детальная информация';

$L['cotcp_extentions_details_developers_title'] = 'Для продвинутых администраторов и разработчиков';
$L['cotcp_extentions_details_open_hint']        = 'Открыть публичную страницу расширения на сайте';
$L['cotcp_extentions_details_admin_hint']       = 'Открыть страницу администрирования расширения';
$L['cotcp_extentions_details_config_hint']      = 'Открыть настройки конфигурации расширения';
$L['cotcp_extentions_details_rights_hint']      = 'Права доступа групп пользователей к расширению';
$L['cotcp_extentions_details_structure_hint']   = 'Управление структурой (категориями) расширения';

$L['cotcp_extentions_details_code_hint']        = ''
    . 'Уникальный код расширения (используется в URL и файлах)';
$L['cotcp_extentions_details_description_hint'] = 'Описание расширения из setup-файла';
$L['cotcp_extentions_details_version_hint']     = ''
    . 'Версия расширения в файле и установленная версия';
$L['cotcp_extentions_details_date_hint']        = 'Дата последнего обновления расширения';
$L['cotcp_extentions_details_category_hint']    = ''
    . 'Категория, к которой отнесено расширение';
$L['cotcp_extentions_details_author_hint']      = 'Автор расширения';
$L['cotcp_extentions_details_copyright_hint']   = 'Копирайт и условия распространения';
$L['cotcp_extentions_details_notes_hint']       = ''
    . 'Дополнительные заметки и предупреждения автора';

$L['cotcp_extentions_details_guests_hint']  = ''
    . 'Права доступа для гостей и неактивированных пользователей. '
    . 'Auth — разрешённые права (маска). '
    . 'Lock — заблокированные права (замок). '
    . 'Символы маски: R — чтение, W — запись, 1–5 — пользовательские уровни 1–5, '
    . 'A — администрирование, 0 — нет прав. '
    . 'A: / L: — числовые значения масок Auth / Lock '
    . '(R=1, W=2, 1=4, 2=8, 3=16, 4=32, 5=64, A=128).';

$L['cotcp_extentions_details_members_hint'] = ''
    . 'Права доступа для зарегистрированных участников. '
    . 'Auth — разрешённые права (маска). '
    . 'Lock — заблокированные права (замок). '
    . 'Символы маски: R — чтение, W — запись, 1–5 — пользовательские уровни 1–5, '
    . 'A — администрирование, 0 — нет прав. '
    . 'A: / L: — числовые значения масок Auth / Lock '
    . '(R=1, W=2, 1=4, 2=8, 3=16, 4=32, 5=64, A=128).';

$L['cotcp_extentions_details_guests_modal_title']  = 'Права доступа: Гости';
$L['cotcp_extentions_details_members_modal_title'] = 'Права доступа: Участники';
$L['cotcp_extentions_details_rights_modal_close']  = 'Закрыть';

$L['cotcp_extentions_details_dependencies_hint']        = ''
    . 'Модули и плагины, от которых зависит расширение';
$L['cotcp_extentions_details_dep_row_hint']             = ''
    . 'Зависимость: тип, код и название требуемого расширения';

$L['cotcp_extentions_details_install_hint']             = ''
    . 'Установить расширение и зарегистрировать его компоненты';
$L['cotcp_extentions_details_update_hint']              = ''
    . 'Обновить конфигурацию и данные расширения';
$L['cotcp_extentions_details_uninstall_hint']           = ''
    . 'Удалить расширение, не трогая файлы на диске';
$L['cotcp_extentions_details_pauseall_hint']            = ''
    . 'Приостановить выполнение всех компонентов расширения';
$L['cotcp_extentions_details_unpauseall_hint']          = ''
    . 'Возобновить выполнение всех компонентов расширения';

$L['cotcp_extentions_details_parts_hint']               = ''
    . 'Компоненты расширения: файлы и зарегистрированные хуки';
$L['cotcp_extentions_details_parts_col_part_hint']      = 'Имя части расширения';
$L['cotcp_extentions_details_parts_col_file_hint']      = 'Файл, реализующий часть';
$L['cotcp_extentions_details_parts_col_hooks_hint']     = ''
    . 'Хуки, объявленные в файле и зарегистрированные в БД';
$L['cotcp_extentions_details_parts_col_order_hint']     = ''
    . 'Порядок выполнения (установленный / объявленный)';
$L['cotcp_extentions_details_parts_col_status_hint']    = ''
    . 'Статус части: запущен / приостановлен / не установлен';
$L['cotcp_extentions_details_parts_col_action_hint']    = ''
    . 'Действия: приостановить / возобновить';

$L['cotcp_extentions_details_tags_hint']                = ''
    . 'Шаблоны и теги, объявленные в расширении';
$L['cotcp_extentions_details_tags_col_part_hint']       = 'Имя части расширения';
$L['cotcp_extentions_details_tags_col_files_tags_hint'] = ''
    . 'Файлы шаблонов и теги, которые они используют';


/* ============================================================
 * STRUCTURE MANAGEMENT
 * ============================================================ */
$L['cotcp_sect_core_structure_panel_item_subtitle'] = ''
    . 'Структура - это рубрики, группы публикаций, '
	. 'категории в модулях и плагинах, - тематический органайзер контента в расширениях.';
	
$L['cotcp_sect_core_structure_page_title'] = 'Структура и категории в модулях и плагинах';

$L['cotcp_structure_title']               = ''
    . 'списки категорий в модулях и плагинах';
$L['cotcp_structure_management']          = ''
    . 'Управление структурой расширения';
$L['cotcp_structure_list_subtitle']       = ''
    . 'Структура - это некий органайзер, она может быть у модуля и у плагина - '
    . 'запомнить важно то, что у каждого расширения структура категорий своя собственная. '
    . 'Структура категорий — это иерархический список разделов, где материалы, '
    . 'при размещении публикуются, в соответствии с созданными вами тематическим разделам. '
    . 'Эти категории делятся по наследию на родительские, дочерние, внучатые и т.д.';
$L['cotcp_structure_add_new']             = 'Создать категорию';
$L['cotcp_structure_edit_additional_options'] = ''
    . 'Дополнительные параметры не являются обязательными. '
    . 'Заполняйте, если точно понимаете, что делаете.';


/* ============================================================
 * ADMIN MISC HELPERS
 * (часть про ядро; части про модули, плагины и UI — в секциях 2, 3, 6)
 * ============================================================ */

$L['cotcp_Cache']                       = 'Кэш';
$L['cotcp_Cache_title_adm']             = ''
    . 'Очистить веб-сервер от неактуальных данных сохранненных веб-страниц '
    . 'для их повторной загрузки и обновления';
$L['cotcp_Security']                    = 'Безопасность';
$L['cotcp_mainurl']                     = 'Основной URL сайта';


/* ============================================================
 * MEGA MENU — пункты меню (title + hint)
 * (часть про ядро; части про модули, плагины, aside — в секциях 2, 3, 6)
 * ============================================================ */

// Расширения
$L['cotcp_mega_extensions_link'] = 'Расширения';
$L['cotcp_mega_extensions_hint'] = 'Управление установленными модулями и плагинами';

// Кэш (дисковый)
$L['cotcp_mega_cache_link'] = 'Кэш';
$L['cotcp_mega_cache_hint'] = 'Управление дисковым кэшем';

// Логирование
$L['cotcp_mega_log_link'] = 'Логирование';
$L['cotcp_mega_log_hint'] = 'Системный протокол активности';

// Экстраполя
$L['cotcp_mega_extrafields_link'] = 'Экстраполя';
$L['cotcp_mega_extrafields_hint'] = 'Дополнительные поля расширений';

// Структура (категории/разделы)
$L['cotcp_mega_structure_link'] = 'Структура';
$L['cotcp_mega_structure_hint'] = 'Управление категориями и разделами расширений';

// Конфигурация
$L['cotcp_mega_config_link'] = 'Конфигурация';
$L['cotcp_mega_config_hint'] = 'Настройки ядра, модулей и плагинов';


/* ============================================================
 * FOOTER.TPL — Сайдбар: панель EXTRAFIELDS (навигация по таблицам БД)
 * ============================================================ */

$L['cotcp_extrafields_current_table']     = 'Таблица';
$L['cotcp_extrafields_current_extension'] = 'Расширение';
$L['cotcp_extrafields_current_type']      = 'Тип';
$L['cotcp_extrafields_current_caption']   = 'Подпись';

$L['cotcp_extrafields_panel_title']      = 'Экстраполя (EXTRAFIELDS)';
$L['cotcp_extrafields_panel_title_hint'] = ''
    . 'Главный раздел «Экстраполя» - допольнительные пользовательские поля '
    . 'кастомизации для расширения функционала сайта под свои задачи.';
	
	
$L['cotcp_sect_core_extrafields_panel_item_subtitle'] = ''
    . '«Экстраполя» - это допольнительные пользовательские поля, '
	. 'которые вы можете добавлять в формы и заполнять их нужными данными, '
	. 'при создании и редактирования контента.';

$L['cotcp_extrafields_db_structure_title']      = 'Категории/Структура';
$L['cotcp_extrafields_db_structure_title_hint'] = ''
    . 'Ядро системы, таблица ' . Cot::$db_x . 'structure — '
    . 'создаем и используем дополнительные поля для категорий, '
    . 'в расширениях, которые могут иметь свою структуру категорий';

$L['cotcp_extrafields_db_pages_title']      = 'Страницы и статьи';
$L['cotcp_extrafields_db_pages_title_hint'] = ''
    . 'Модуль ' . Cot::$L['Pages'] . ', таблица ' . Cot::$db_x . 'pages — '
    . 'создаем и используем дополнительные поля для публикаций '
    . 'в статьях, новостях, блогах и т.д.';

$L['cotcp_extrafields_db_com_title']      = 'Комментарии к статьям';
$L['cotcp_extrafields_db_com_title_hint'] = ''
    . 'Плагин &quot;Комментарии к статьям&quot;, таблица ' . Cot::$db_x . 'com — '
    . 'создаем и используем дополнительные поля для комментариев '
    . 'к статьям, новостям, блогам и т.д.';

$L['cotcp_extrafields_db_users_title']      = 'Профили пользователей';
$L['cotcp_extrafields_db_users_title_hint'] = ''
    . 'Модуль ' . Cot::$L['Users'] . ', таблица ' . Cot::$db_x . 'users — '
    . 'создаем и используем дополнительные поля для расширения профилей пользователей, '
    . '— Имя, Фамилия, Отчество, телефон и т.д.';

$L['cotcp_extrafields_db_forum_topics_title']      = 'Темы/Топики Форумов';
$L['cotcp_extrafields_db_forum_topics_title_hint'] = ''
    . 'Модуль ' . Cot::$L['Forums'] . ', таблица ' . Cot::$db_x . 'forum_topics — '
    . 'создаем и используем дополнительные поля для тем/топиков форума';

$L['cotcp_extrafields_db_forum_posts_title']      = 'Посты, ответы на форумах';
$L['cotcp_extrafields_db_forum_posts_title_hint'] = ''
    . 'Модуль ' . Cot::$L['Forums'] . ', таблица ' . Cot::$db_x . 'forum_posts — '
    . 'создаем и используем дополнительные поля для постов и ответов на форуме';

$L['cotcp_extrafields_db_market_title']      = 'Товары. Market PRO';
$L['cotcp_extrafields_db_market_title_hint'] = ''
    . 'Модуль &quot;Market PRO&quot;, используется основная таблица модуля — '
    . Cot::$db_x . 'market. Удобно, если у вас несколько полей всего. '
    . 'Создаем и используем дополнительные поля для расширения информации о товарах.';

$L['cotcp_fields_title']      = 'Поля (колонки таблицы)';
$L['cotcp_fields_title_hint'] = ''
    . 'Создание и редактирование экстраполей (Extrafields) '
    . 'для таблицы базы данных нужного расширения.';

$L['cotcp_extrafields_db_xtradbrowmarket_title']      = 'Market Custom i18n';
$L['cotcp_extrafields_db_xtradbrowmarket_title_hint'] = ''
    . 'Плагин «Extrafields Market Custom i18n», таблица ' . Cot::$db_x . 'xtradbrowmarket. '
    . 'Это отдельный и мощный инструмент, добавляет экстраполя для модуля &quot;Market PRO&quot; '
    . 'в свои собственные таблицы плагина с поддержкой мультиязычности.';
$L['cotcp_extrafields_db_xtradbrowmarket_config_edit_title']      = $L['cotcp_config_edit_plug_title'];
$L['cotcp_extrafields_db_xtradbrowmarket_config_edit_title_hint'] = ''
    . 'Управление настройками конфигурации плагина «Extrafields Market Custom i18n», '
    . '- добавляет экстраполя для модуля &quot;Market PRO&quot; '
    . 'в свои собственные таблицы плагина с поддержкой мультиязычности.';
$L['cotcp_extrafields_db_xtradbrowmarket_admin_edit_title']      = 'Данные в полях товаров';
$L['cotcp_extrafields_db_xtradbrowmarket_admin_edit_title_hint'] = ''
    . 'Массовое редактирование данных в полях таблицы '
    . Cot::$db_x . 'xtradbrowmarket плагина «Extrafields Market Custom i18n»';

$L['cotcp_extrafields_db_xtradbrowpage_title']      = 'Pages Custom i18n';
$L['cotcp_extrafields_db_xtradbrowpage_title_hint'] = ''
    . 'Плагин «Extrafields Pages Custom», таблица ' . Cot::$db_x . 'xtradbrowpage. '
    . 'Это отдельный и мощный инструмент, добавляет экстраполя для модуля &quot;Pages&quot; '
    . 'в свои собственные таблицы плагина с поддержкой мультиязычности.';
$L['cotcp_extrafields_db_xtradbrowpage_config_edit_title']      = $L['cotcp_config_edit_plug_title'];
$L['cotcp_extrafields_db_xtradbrowpage_config_edit_title_hint'] = ''
    . 'Управление настройками конфигурации плагина «Extrafields Pages Custom i18n», '
    . '- добавляет экстраполя для модуля &quot;Pages&quot; '
    . 'в свои собственные таблицы плагина с поддержкой мультиязычности.';
$L['cotcp_extrafields_db_xtradbrowpage_admin_edit_title']      = 'Данные в полях страниц';
$L['cotcp_extrafields_db_xtradbrowpage_admin_edit_title_hint'] = ''
    . 'Массовое редактирование данных в полях таблицы '
    . Cot::$db_x . 'xtradbrowpage плагина «Extrafields Pages Custom i18n»';

$L['cotcp_extrafields_db_xtradbrowusers_title']      = 'Users Custom i18n';
$L['cotcp_extrafields_db_xtradbrowusers_title_hint'] = ''
    . 'Плагин «Extrafields Users Custom», таблица ' . Cot::$db_x . 'xtradbrowusers. '
    . 'Это отдельный и мощный инструмент, добавляет экстраполя для модуля &quot;Users&quot; '
    . 'в свои собственные таблицы плагина с поддержкой мультиязычности.';
$L['cotcp_extrafields_db_xtradbrowusers_config_edit_title']      = $L['cotcp_config_edit_plug_title'];
$L['cotcp_extrafields_db_xtradbrowusers_config_edit_title_hint'] = ''
    . 'Управление настройками конфигурации плагина «Extrafields Users Custom i18n», '
    . '- добавляет экстраполя для модуля &quot;Users&quot; '
    . 'в свои собственные таблицы плагина с поддержкой мультиязычности.';
$L['cotcp_extrafields_db_xtradbrowusers_admin_edit_title']      = 'Данные в полях';
$L['cotcp_extrafields_db_xtradbrowusers_admin_edit_title_hint'] = ''
    . 'Массовое редактирование данных в полях таблицы '
    . Cot::$db_x . 'xtradbrowusers плагина «Extrafields Users Custom i18n»';


/* ============================================================
 * USERS SECTION
 * ============================================================ */

$L['cotcp_rights_page_title']    = 'Права выбранной группы по объектам';
$L['cotcp_rights_page_desc']     = ''
    . 'Здесь выполняется настройка прав <strong>ОДНОЙ ГРУППЫ</strong> пользователей по <strong>МНОЖЕСТВУ</strong> объектов в разделах сайта. <br>'
    . '<span class="text-warning fw-bold">Видим: одна ГРУППА, много объектов (строки = объекты).</span> <br>'
    . 'Как правило, уже всё настроено из коробки и дополнительных действий со стороны администратора не требуется. <br>'
    . 'Иногда, в рамках кастомизации, такие права нужно дать или их отключить, но прежде всего сделайте резервную копию базы данных.';
	
$L['cotcp_rightsbyitem_page_title']    = 'Права на выбранный объект по каждой группе пользователей';
$L['cotcp_rightsbyitem_page_desc']     = ''
    . 'Здесь выполняется настройка прав на <strong>ОДИН ОБЪЕКТ</strong> сайта по <strong>СПИСКУ ВСЕХ ГРУПП</strong> пользователей сайта. <br>'
    . '<span class="text-success fw-bold">Видим: один ОБЪЕКТ, много групп (строки = группы).</span> <br>'
    . 'Как правило, уже всё настроено из коробки и дополнительных действий со стороны администратора не требуется. <br>'
    . 'Иногда, в рамках кастомизации, такие права нужно дать или их отключить, но прежде всего сделайте резервную копию базы данных.';


$L['cotcp_rights_advanced_mode']    = 'Расширенный режим';
$L['cotcp_rights_advanced_mode']     = 'Расширенный режим';
$L['cotcp_rights_advanced_mode_hint'] = 'Продвинутый уровень настройки прав группы по объектам';

$L['cotcp_rights_group_level']      = 'Уровень группы';
$L['cotcp_rights_group_users']      = 'Участников';
$L['cotcp_rights_group_auth_count'] = 'Прав/Строк';
$L['cotcp_rights_group_last_user']  = 'Права правил';

$L['cotcp_rights_copy_title'] = 'Скопировать права из другой группы';
$L['cotcp_rights_copy_desc']  = 'Полностью заменяет все текущие права этой группы правами выбранной группы-донора. Действие необратимо: перед копированием удаляются все строки auth текущей группы. Доступно только для пользовательских групп (ID > 5) — для встроенных групп 1–5 (Guests, Inactive, Banned, Members, Superadmins) копирование отключено.';

$L['cotcp_rights_locked_on']  = 'Имеет права. Право зафиксировано и включено. Изменение через веб-интерфейс невозможно — замок (auth_rights_lock) установлен при установке расширения, снимается только правкой БД.';
$L['cotcp_rights_locked_off'] = 'Нет прав для этого действия! Зафиксировано и выключено при установке расширения. Изменение через веб-интерфейс невозможно!';

$L['cotcp_rights_toggle_on']  = 'Выключено. Клик включает права. Изменения вступят в силу после жима кнопки «Обновить».';
$L['cotcp_rights_toggle_off'] = 'Право сейчас включено. Клик отключает его; изменение применится после кнопки «Обновить».';

$L['cotcp_users_rights_group']  = 'Права группы';

	
// Подписи таблицы карточки сведений об обьекте
$L['cotcp_rightsbyitem_lbl_type']         = 'Тип объекта';
$L['cotcp_rightsbyitem_lbl_code']         = 'Код (auth_code)';
$L['cotcp_rightsbyitem_lbl_option']       = 'Категория (auth_option)';
$L['cotcp_rightsbyitem_lbl_tpath']        = 'Путь категории';
$L['cotcp_rightsbyitem_lbl_desc']         = 'Описание';
$L['cotcp_rightsbyitem_lbl_groups']       = 'Групп с записью';
$L['cotcp_rightsbyitem_lbl_groups_rwa']   = 'Групп с правами R / W / A';
$L['cotcp_rightsbyitem_lbl_locked']       = 'Групп с замком (заморожено, изменить невозможно) на право изменения <code>«A»</code> — администрирование объекта';
$L['cotcp_rightsbyitem_last_user']        = 'Права правил (установил)';

/* ============================================================
 * EXTRAFIELDS (admin page)
 * (служебные ключи формы; help-тексты — в секции 5, UI-ссылка — в секции 6)
 * ============================================================ */

$L['cotcp_extrafield_title']       = ''
    . 'дополнительные поля в расширениях, как правило для ввода, '
    . 'храненния в БД и использования данных';
$L['cotcp_edit_extrafield_title']  = 'Редактирование extraполя';
$L['cotcp_extrafield_forms']       = 'Экстраполя в формах';

$L['cotcp_title_field_variants'] = 'Значения и варианты';

$L['cotcp_extrafields_table_tablename_title'] = 'Название таблицы в базе данных';
$L['cotcp_extrafields_table_itemname_title']  = 'Название расширения или части ядра';
$L['cotcp_extrafields_table_itemtype_title']  = 'Тип расширения или системы ядра';

$L['cotcp_extrafields_not_registered_title'] = ''
    . 'Экстраполя для этого расширения не зарегистрированы';
$L['cotcp_extrafields_not_registered_text']  = ''
    . 'Для текущего расширения пока не реализован механизм работы с экстраполями. '
    . 'Форма добавления и редактирования полей скрыта.';

$L['cotcp_sect_core_structure_extrafields_title'] = 'Экстраполя категорий';
$L['cotcp_sect_core_structure_extrafields_title_hint'] = ''
    . 'Дополнительные поля для показа в категории со списками вашего контента';

/* ============================================================
 * ADMIN LOGGING
 * ============================================================ */

$L['adm_log']         = 'Логирование. Системный протокол';
$L['adm_log_desc']    = ''
    . 'Информация об активности пользователей на сайте и не только. '
    . 'Подробнее можно узнать из '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/cot-log">'
    . '<strong>Документации по ссылке</strong></a>';
$L['adm_log_db_rows'] = ''
    . 'SQL строк в таблице <code>' . Cot::$db_x . 'logger</code>';


/* ============================================================================
 * ============================================================================
 * СЕКЦИЯ 2. МОДУЛИ
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * CONFIG / ADMINISTRATION
 * (часть про модули; часть про ядро — в секции 1, про плагины — в секции 3)
 * ============================================================ */

$L['cotcp_config_edit_module_title']         = 'Настройки модуля';
$L['cotcp_config_edit_module_title_hint']    = ''
    . 'Просмотр и редактирование установок конфигурации модуля';


/* ============================================================
 * CONFIG / ADMINISTRATION — администрирование / разработчики
 * (часть про модули; часть про ядро — в секции 1, про плагины — в секции 3)
 * ============================================================ */

$L['cotcp_administration_module_title']       = 'Администрирование модуля';
$L['cotcp_administration_module_title_hint']  = ''
    . 'Управление данными, который были созданы в результате использования модуля';


/* ============================================================
 * ADMIN MISC HELPERS
 * (часть про модули; часть про ядро — в секции 1, про плагины — в секции 3,
 *  про UI — в секции 6)
 * ============================================================ */

$L['cotcp_pfs_module_title_adm']        = ''
    . 'Модуль «PFS» - Хранилище личных файлов '
    . 'для прикрепления к статьям или к сообщениям на форуме';


/* ============================================================
 * MEGA MENU — пункты меню (title + hint)
 * (часть про модули; часть про ядро — в секции 1, про плагины — в секции 3,
 *  aside — в секции 6)
 * ============================================================ */

// Market PRO
$L['cotcp_mega_market_link'] = 'Market PRO';
$L['cotcp_mega_market_hint'] = 'Управление товарами модуля Market PRO';

// Страницы
$L['cotcp_mega_pages_link'] = 'Страницы, статьи и новости';
$L['cotcp_mega_pages_hint'] = 'Управление страницами и публикациями';

// Форумы
$L['cotcp_mega_forums_link'] = 'Форумы';
$L['cotcp_mega_forums_hint'] = 'Управление сообщениями форума';

// Личные сообщения
$L['cotcp_mega_pm_link'] = 'Личные сообщения';
$L['cotcp_mega_pm_hint'] = 'Личные сообщения пользователей';


/* ============================================================
 * FOOTER.TPL — Сайдбар: панель Pages
 * ============================================================ */

$L['cotcp_pageSearch']        = 'Поиск по статьям';
$L['cotcp_pageStructureCats'] = 'Категории и рубрики';
$L['cotcp_pageConfigModule']  = 'Конфигурация модуля Pages';
$L['cotcp_pageExtrafields']   = 'Экстраполя модуля Pages';
$L['cotcp_pageAdminModule']   = 'Админ-ние модуля';
$L['cotcp_pageModerate']      = 'Модерация страниц';


/* ============================================================
 * FOOTER.TPL — Сайдбар: панель Forums
 * ============================================================ */

$L['cotcp_forumSearch']           = 'Поиск по форумам';
$L['cotcp_forumStructureCats']    = 'Структура разделов';
$L['cotcp_forumConfigModule']     = 'Конфигурация модуля Forums';
$L['cotcp_forumTopicExtrafields'] = 'Экстраполя топиков';
$L['cotcp_forumPostExtrafields']  = 'Экстраполя постов';
$L['cotcp_forumAdminModule']      = 'Админ-ние модуля';
$L['cotcp_forumLastTopics']       = 'Последние топики';


/* ============================================================
 * FOOTER.TPL — Сайдбар: панель Users
 * ============================================================ */

$L['cotcp_userConfigModule'] = 'Конфигурация модуля Users';
$L['cotcp_userExtrafields']  = 'Экстраполя модуля Users';
$L['cotcp_userGrpRights']    = 'Конфигурация групп и прав';
$L['cotcp_userAdminModule']  = 'Админ-ние модуля';


/* ============================================================
 * FOOTER.TPL — Сайдбар: панель MARKET
 * ============================================================ */



/* ============================================================
 * FOOTER.TPL — Сайдбар: панель Plugins
 * (ключ модуля PFS хранится в этом блоке в оригинале)
 * ============================================================ */

$L['cotcp_PFS_myFiles_Title'] = 'Менеджер моих файлов';


/* ============================================================
 * АДМИН-ПАНЕЛЬ PAGES: ЛОКАЛИЗАЦИЯ ШАБЛОНА page.admin.tpl
 * ============================================================ */
$L['cotcp_admin_page_admin_title'] = 'Страницы и статьи - администрирование';
$L['cotcp_admin_page_admin_title_hint'] = 'Управление публикациями модуля Pages: быстрый просмотр, удаление, утверждение и другие функции модерации. Поиск позволяет быстро найти ключевому по слову. Фильтр по категориям и статусу публикации, сортировка по разным направлениям, включая экстраполя модуля.';

$L['cotcp_admin_page_configuration'] = 'Конфигурация';
$L['cotcp_admin_page_configuration_title_hint'] = 'Настройки модуля Pages';

$L['cotcp_admin_page_categories'] = 'Категориии рубрики';
$L['cotcp_admin_page_categories_title_hint'] = 'Редактирование структуры категорий статей';

$L['cotcp_admin_page_extrafields'] = 'Дополнительные поля';
$L['cotcp_admin_page_extrafields_title_hint'] = 'Экстраполя - добавляем формы для своих данных';

$L['cotcp_admin_page_goto_add_new_title'] = 'Добавить страницу';
$L['cotcp_admin_page_goto_add_new_title_hint'] = 'Страница с формой создания статьи';

$L['cotcp_admin_page_goto_edit_title'] = 'Редактировать страницу';
$L['cotcp_admin_page_goto_edit_title_hint'] = 'Внести изменения в текущую страницу';

$L['cotcp_admin_page_select_all'] = 'Выбрать все';
$L['cotcp_admin_page_deselect_all'] = 'Снять все отметки';


/* ============================================================
 * USER PROFILE
 * ============================================================ */

$L['cotcp_public_profile_page']     = 'Публичный профиль на сайте';
$L['cotcp_public_profile_set_data'] = 'Настройки профиля и данные';


/* ============================================================================
 * ============================================================================
 * СЕКЦИЯ 3. ПЛАГИНЫ
 * ============================================================================
 * ============================================================================ */

$L['cotcp_sect_pl_plugin_not_installed'] = 'Плагин не установлен.';

$L['cotcp_sect_pl_plugin_boxed_not_installed_hint']      = ''
    . 'Это штатное расширение CMF Cotonti и поставляется как говорится - из коробки. '
	. 'Плагин должен быть в вашем каталоге расширений, '
	. 'и если нужно, - тогда установите его.';
	
$L['cotcp_sect_pl_plugin_not_installed_hint']      = ''
    . 'Расширение, возможно, просто приостановлено и стоит на паузе или не установленно. '
	. 'Если плагин отстутствует в вашем каталоге, - тогда по ссылке здесь, '
	. 'скачайте его актуальных исходный код из репозитория GitHub';

$L['cotcp_sect_pl_commerce_plugin_not_installed_hint']      = ''
    . 'Это коммерческая разработка. '
	. 'Если плагин отстутствует в вашем каталоге, - тогда по ссылке здесь, '
	. 'скачайте его после оплаты или закажите напрямую у разработчика.';

/* ============================================================
 * CONFIG / ADMINISTRATION
 * (часть про плагины; часть про ядро — в секции 1, про модули — в секции 2)
 * ============================================================ */

$L['cotcp_config_edit_plug_title']           = 'Настройки плагина';
$L['cotcp_config_edit_plug_title_hint']      = ''
    . 'Просмотр и редактирование установок конфигурации плагина';


/* ============================================================
 * CONFIG / ADMINISTRATION — администрирование / разработчики
 * (часть про плагины; часть про ядро — в секции 1, про модули — в секции 2)
 * ============================================================ */

$L['cotcp_administration_plug_title']         = 'Администрирование плагина';
$L['cotcp_administration_plug_title_hint']    = ''
    . 'Управление данными, который были созданы в результате использования данного расширения';


/* ============================================================
 * ADMIN MISC HELPERS
 * (часть про плагины; часть про ядро — в секции 1, про модули — в секции 2,
 *  про UI — в секции 6)
 * ============================================================ */

$L['cotcp_contact_title_adm']           = 'Управление полученными сообщениями';
$L['cotcp_comments_title_adm']          = 'Управление комментариями на сайте';


/* ============================================================
 * MEGA MENU — пункты меню (title + hint)
 * (часть про плагины; часть про ядро — в секции 1, про модули — в секции 2,
 *  aside — в секции 6)
 * ============================================================ */

// Комментарии
$L['cotcp_mega_comments_link'] = 'Комментарии';
$L['cotcp_mega_comments_hint'] = 'Модерация комментариев пользователей';

// Обратная связь
$L['cotcp_mega_contact_link'] = 'Сообщения из формы обратной связи';
$L['cotcp_mega_contact_hint'] = 'Сообщения, полученные через форму обратной связи';
$L['cotcp_nav_pl_contact']    = 'Сообщения из формы обратной связи';
$L['cotcp_Contacts_form_feedback']  = 'Сообщения из формы обратной связи';

$L['cotcp_marketmassedit_title']  = 'Групповое редактирование';
$L['cotcp_marketmassedit_title_hint']  = 'Массовые правки товаров: заголовки, алиасы, мета-теги, цены, категории, статусы и экстраполя.';

$L['cotcp_sect_pl_pagemassedit_title']  = 'Групповое редактирование';
$L['cotcp_sect_pl_pagemassedit_title_hint']  = 'Массовые правки статей: заголовки, алиасы, мета-теги, цены, категории, статусы и экстраполя.';

$L['cotcp_sect_pl_aliaspagepro_title']  = 'Alias Page PRO';
$L['cotcp_sect_pl_aliaspagepro_title_hint']  = 'Управление алиасами страниц. Автоматическое создание и групповые правки';

$L['cotcp_sect_pl_pageimportcvsexcel_title']  = 'Импорт из CSV/Excel ';
$L['cotcp_sect_pl_pageimportcvsexcel_title_hint']  = 'Инструмент для импорта статей из табличных документов CSV/Excel';

$L['cotcp_sect_pl_attacher_title']  = 'Картинки и файлы';
$L['cotcp_sect_pl_pagextools_title']  = 'Page XTools';
$L['cotcp_sect_pl_cotcp_title']  = 'Plug CotCP for this theme';

$L['cotcp_sect_pl_marketreviews_title']  = 'Отзывы к товарам';
$L['cotcp_sect_pl_marketreviewst_title_hint']  = ''
	. 'Позволяет не только оставлять отзывы к товарам и услугам, '
	. 'а также формировать рейтинг со звездами, отвечать на отзыв, создавая цепочки.';
	
$L['cotcp_sect_pl_dragstructure_title']  = 'Drag & Drop';
$L['cotcp_sect_pl_dragstructure_title_hint']  = ''
	. 'Визуальный редактор иерархии категорий';
	
$L['cotcp_sect_pl_extensionfilter_title']  = 'Фильтр расширений';
$L['cotcp_sect_pl_extensionfilter_title_hint']  = ''
	. 'Быстрый поиск модулей и плагинов по различным параметрам ';

$L['cotcp_sect_pl_extensionfilter_modules_title']  = 'Модули';
$L['cotcp_sect_pl_extensionfilter_plugins_title']  = 'Плагины';



/* ============================================================================
 * ============================================================================
 * СЕКЦИЯ 4. УВЕДОМЛЕНИЯ И ПРЕДУПРЕЖДЕНИЯ
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * WARNING STRINGS CUSTOM
 * ============================================================ */

$L['cotcp_submit_update_btn_warning_hint'] = 'Я точно знаю, что я делаю! Резервная копия базы данных у меня уже есть на случай, если что-то пойдет не так.!';


/* ============================================================
 * FOOTER.TPL — Уведомления
 * ============================================================ */

$L['cotcp_noticesLinkTitle'] = 'Уведомления системы';

$L['cotcp_modalbox_jqmWindow_message_01'] = ''
    . 'Прежде, чем выполнить действие, в котором не уверенны - '
    . 'лучше сделайте бекап БД.';

$L['cotcp_modalbox_jqmWindow_message_02'] = ''
    . 'Если вы чувствуете, что сомневаетесь - '
    . '<a target="_blank" href="https://abuyfile.com/ru/forums/cotonti/original">'
    . '<strong>просто задайте вопрос на форуме или воспользуйтесь поиском</strong></a>';


/* ============================================================================
 * ============================================================================
 * СЕКЦИЯ 5. ТЕКСТЫ СПРАВОК
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * EXTENSIONS DETAILS — HTML-модалки с описанием прав
 * ============================================================ */

$L['cotcp_extentions_details_guests_hint_html'] = ''
    . '<p class="mb-2">Права доступа для <b>гостей</b> и <b>неактивированных пользователей</b> '
    . '(группы <code>COT_GROUP_GUESTS</code> = 1 и <code>COT_GROUP_INACTIVE</code> = 2) '
    . 'на это расширение.</p>'

    . '<p class="mb-2"><b>Auth</b> — разрешённые права, битовая маска <code>auth_rights</code>. '
    . 'Показывает, что группа может делать сейчас.</p>'

    . '<p class="mb-2"><b>Lock</b> — замороженные права, маска <code>auth_rights_lock</code>. '
    . 'Установленный здесь бит нельзя изменить через управление правами групп; '
    . 'изменить может только суперадмин.</p>'

    . '<p class="mb-2"><b>Символы маски:</b></p>'
    . '<ul class="mb-2">'
    . '<li><code>R</code> — чтение (бит 1)</li>'
    . '<li><code>W</code> — запись (бит 2)</li>'
    . '<li><code>1</code> — уровень 1 (бит 4)</li>'
    . '<li><code>2</code> — уровень 2 (бит 8)</li>'
    . '<li><code>3</code> — уровень 3 (бит 16)</li>'
    . '<li><code>4</code> — уровень 4 (бит 32)</li>'
    . '<li><code>5</code> — уровень 5 (бит 64)</li>'
    . '<li><code>A</code> — администрирование (бит 128)</li>'
    . '<li><code>0</code> — нет прав (бит 0)</li>'
    . '</ul>'

    . '<p class="mb-2"><b>A:</b> — <code>Auth</code> в символьном виде, '
    . '<b>L:</b> — <code>Lock</code> в символьном виде. '
    . 'Обе строки формирует функция <code>cot_auth_getmask()</code> из <code>system/auth.php</code>.</p>'

    . '<p class="mb-2"><b>Пример.</b> <code>Auth: 1 / Lock: 252</code> = '
    . '<code>A: R / L: 12345A</code> означает: гостям разрешено только чтение (1 = R), '
    . 'а права <code>1,2,3,4,5,A</code> (4+8+16+32+64+128 = 252) заморожены. '
    . 'Свободно менять можно только <code>R</code> и <code>W</code>.</p>'

    . '<p class="mb-0"><b>Особенность.</b> При установке расширения Cotonti '
    . 'принудительно снимает бит <code>A</code> у гостей и неактивированных: '
    . 'если в setup-файле <code>Auth_guests</code> содержит <code>A</code> или '
    . '<code>Lock_guests</code> не содержит <code>A</code>, '
    . 'то <code>A</code> вырезается из <code>Auth</code>, а в <code>Lock</code> выставляется бит <code>A</code> '
    . '(см. <code>cot_extension_install()</code> в <code>system/extensions.php</code>).</p>';

$L['cotcp_extentions_details_members_hint_html'] = ''
    . '<p class="mb-2">Права доступа для <b>зарегистрированных участников</b> '
    . '(<code>COT_GROUP_MEMBERS</code> = 4) и произвольных групп на это расширение.</p>'

    . '<p class="mb-2"><b>Auth</b> — разрешённые права, битовая маска <code>auth_rights</code>.</p>'

    . '<p class="mb-2"><b>Lock</b> — замороженные права, маска <code>auth_rights_lock</code>. '
    . 'Установленный бит нельзя изменить через управление правами групп; '
    . 'изменить может только суперадмин.</p>'

    . '<p class="mb-2"><b>Символы маски:</b></p>'
    . '<ul class="mb-2">'
    . '<li><code>R</code> — чтение (бит 1)</li>'
    . '<li><code>W</code> — запись (бит 2)</li>'
    . '<li><code>1</code> — уровень 1 (бит 4)</li>'
    . '<li><code>2</code> — уровень 2 (бит 8)</li>'
    . '<li><code>3</code> — уровень 3 (бит 16)</li>'
    . '<li><code>4</code> — уровень 4 (бит 32)</li>'
    . '<li><code>5</code> — уровень 5 (бит 64)</li>'
    . '<li><code>A</code> — администрирование (бит 128)</li>'
    . '<li><code>0</code> — нет прав (бит 0)</li>'
    . '</ul>'

    . '<p class="mb-2"><b>A:</b> — <code>Auth</code> в символьном виде, '
    . '<b>L:</b> — <code>Lock</code> в символьном виде (<code>cot_auth_getmask()</code>).</p>'

    . '<p class="mb-2"><b>Пример.</b> <code>Auth: 3 / Lock: 0</code> = '
    . '<code>A: RW / L:</code> означает: участникам разрешены чтение и запись (1+2 = 3), '
    . 'ничего не заморожено.</p>'

    . '<p class="mb-0"><b>Исключения.</b> '
    . 'Группа <code>COT_GROUP_BANNED</code> (3) при установке всегда получает '
    . '<code>Auth = 0</code>, <code>Lock = 255</code>; '
    . 'группа <code>COT_GROUP_SUPERADMINS</code> (5) — <code>Auth = 255</code>, <code>Lock = 255</code>; '
    . 'группы с флагом <code>skiprights</code> пропускаются '
    . '(см. <code>cot_extension_install()</code> в <code>system/extensions.php</code>). '
    . 'При обновлении расширения обновляются только <code>Lock</code>-значения, '
    . '<code>Auth</code> не трогается.</p>';


/* ============================================================
 * EXTRAFIELDS (admin page) — help-подсказки к полям
 * ============================================================ */

$L['cotcp_help_field_name']        = ''
    . 'Введите название поля латинским шрифтом в нижнем регистре, '
    . 'например - <code>name_company</code>';
$L['cotcp_help_field_type']        = '';

$L['cotcp_help_field_html']        = ''
    . 'По умолчанию заполняется автоматически. <br>'
    . 'Если не уверенны, то точно ничего не прописываем при создании нового поля. <br> '
    . 'Система самостоятельно внесет соответсвующий типу экстраполя HTML-код, '
    . 'который затем вы сможете отредактировать под свои нужды.';

$L['cotcp_help_field_variants']    = ''
    . 'Значения для «Тип поля» select, radio, checklistbox (через запятую). <br>'
    . 'Наглядный пример - <code>весна,лето,осень,зима</code>.<br> '
    . 'Если же «Тип поля» выбрали file, - прописываем нужные вам допустимые расширения файлов '
    . '<code>jpg,png,pdf,zip</code><br>'
    . 'Для остальных <a data-toggle="modal" href="#help_Type" uk-toggle>'
    . '<span class="text-warning fw-bold">«Тип поля»</span></a> '
    . 'в этой форме для вариантов и значений, - не прописывается вообще ничего - '
    . '<span class="text-danger fw-bold">форма должна быть пуста</span>.';

$L['cotcp_help_field_params']      = '';

$L['cotcp_help_field_description'] = ''
    . 'Введите описание, оно же будет заголовок поля , '
    . 'например - <code>Название компании</code>';

$L['cotcp_help_field_default']     = ''
    . 'Если в форме выше <a data-toggle="modal" role="button" href="#help_variants" uk-toggle>'
    . '<span class="text-warning fw-bold"> «Значения и варианты»</span></a>, '
    . 'мы к примеру заполнили 4 значения на выбор - <b>весна,лето,осень,зима</b> '
    . 'то здесь прописываем любой один вариант, который будет подставляться автоматически, '
    . 'пусть это будет - <code>весна</code>';

$L['cotcp_help_field_required']    = '';
$L['cotcp_help_field_parse']       = '';
$L['cotcp_help_field_noalter']     = '';
$L['cotcp_help_field_enabled']     = '';

$L['cotcp_help_field_type_input']    = ''
    . 'Text (текстовое поле) Текстовое поле - это простейший и наиболее популярный вид поля. '
    . 'Оно отображает поле ввода текста.';
$L['cotcp_help_field_type_textarea'] = ''
    . 'Textarea (область текста). Поле <code>textarea</code> представляет собой элемент формы '
    . 'для создания области, в которую можно вводить <b>несколько строк текста</b>.';
$L['cotcp_help_field_type_datetime'] = ''
    . '{мин_год},{макс_год},{формат_даты}. '
    . 'Если не указан {формат_даты}, выводится stamp. '
    . 'Если выбран  то значения через запятую заполняются в форме '
    . '<a data-toggle="modal" href="#help_params" role="button" uk-toggle>'
    . '<span class="text-warning fw-bold">«Параметры поля»</span></a>.';


/* ============================================================
 * EXTRAFIELDS — описание механизма (из блока EXTRAFIELDS (admin page))
 * ============================================================ */

$L['cotcp_extrafields_description'] = ''
    . 'Экстраполя в Cotonti — это дополнительные пользовательские поля в таблицах, '
    . 'где можно хранить данные нужного типа. '
    . 'Например, для товаров можно добавить колонки «Цена в закупке», «Артикул», '
    . '«Производитель», «Дата поставки», «Страна производства», «Ссылка на инструкцию» и т.д.';


/* ============================================================
 * 🔻 КОНТЕКСТНАЯ СПРАВКА ДЛЯ АДМИНКИ (по m и s)
 * ------------------------------------------------------------
 * НАЧАЛО
 * ------------------------------------------------------------
 * смотреть themes/admin/cotcp/cotcp.php  
 * ПЕРЕХВАТ ВЫВОДА СПРАВКИ 
 * ============================================================ 
 */

// Строка-заголовок блока. Используется как h5 внутри alert.
$L['cotcp_help_initial_information'] = 'Справочная исходная информация';

// Справка по умолчанию — выводится, если ни один ключ не подошёл.
$L['cotcp_admhelp_default']    = '' 
    . 'Для данного раздела справка еще не создана. '
    . 'Но если у вас возникли вопросы, - вы всегда можете использовать: <br >'
    . '1. <a target="_blank" href="https://abuyfile.com/ru/forums/cotonti">'
    . '<strong>Форум частного разработчика по Cotonti</strong></a><br >'
    . '2. <a target="_blank" href="https://abuyfile.com/ru/users/webitproff">'
    . '<strong>Написать приватно разработчику темы админки «CotCP»</strong></a><br >'
    . '3. Обратиться на <a target="_blank" href="https://www.cotonti.com/forums">'
    . '<strong>Официальный форум</strong></a>';

// Справка по модулю кэша (m=cache). Используется, если нет s.
$L['cotcp_admhelp_cache']      = 'Справка по модулю кэша.';

// Справка для дискового кэша: m=cache, s=disk. Приоритетнее ключа выше.
$L['cotcp_admhelp_cache_disk'] = ''
    . 'Кеш — сохранённая копия того, что сайт уже один раз посчитал или сгенерировал. <br >'
    . 'Вы можете очистить веб-сервер от неактуальных данных сохранненных веб-страниц '
    . 'для их повторной загрузки и обновления. <br >'
    . 'Что это и зачем? Как работает кеширование файлов в cotonti? <br > '
    . 'Управление дисковым кешем в админке, - подробнее можно узнать из '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/cot-cache-disk">'
    . '<strong>Документации по ссылке</strong></a>';

// Справка по разделу extrafields (m=extrafields).
$L['cotcp_admhelp_extrafields'] = ''
    . 'Экстраполя - это дополнительные поля для модулей и плагинов или частей ядра системы. '
    . 'Вы можете создавать эти поля и хранить там данные разных типов. '
    . '<hr>Подробнее можно узнать из '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/extrafields-manual">'
    . '<strong>Документации по ссылке</strong></a>';

// Памятка: структура категорий (модальное окно в admin.structure.tpl)
$L['cotcp_admhelp_structure_title'] = 'Памятка: структура категорий Cotonti';
$L['cotcp_admhelp_structure'] = ''
    . '<strong>1. Сначала выберите расширение.</strong> '
    . 'Pages и Forums — разные области (<code>page</code>, <code>forums</code>); '
    . 'категории не смешиваются.<br>'
    . '<strong>2. Обязательны</strong> путь, код, заголовок. '
    . 'Описание, иконка, шаблон, блокировка — по необходимости.<br>'
    . '<strong>3. Путь задаёт иерархию:</strong> корень <code>100</code> (без точки), '
    . 'ребёнок <code>100.100</code>, внук <code>100.400.100</code>. '
    . 'Правило: путь ребёнка = путь родителя + точка + новый сегмент. '
    . 'Путь уникален. Не путайте с кодом родителя, не используйте дефис вместо точки.<br>'
    . '<strong>4. Код — уникальное имя</strong> внутри расширения: '
    . 'латиница, цифры, дефис; без пробелов, точек, слэшей; не <code>all</code>. '
    . 'Примеры: <code>electronics</code>, <code>smartphones</code>, <code>cases</code>. '
    . 'Код участвует в адресах и привязке материалов.<br>'
    . '<strong>5. Заголовок — для посетителя,</strong> менять безопасно. '
    . 'Шаблон без необходимости не трогайте. '
    . 'Блокировка в Pages запрещает сохранять материалы.<br>'
    . '<strong>6. Порядок:</strong> Расширения → нужное → Структура; '
    . 'проверьте заголовок расширения; заполните путь, код, заголовок; '
    . 'сохраните; проверьте список и хлебные крошки.<br>'
    . '<strong>7. Подкатегория:</strong> сначала посмотрите путь родителя. '
    . 'Пример: родитель <code>100</code> → ребёнок <code>100.100</code>, '
    . 'а не <code>100</code> и не <code>001</code>.<br>'
    . '<strong>8. Смена кода</strong> меняет адрес и привязку — старые ссылки могут сломаться. '
    . '<strong>Смена пути</strong> перемещает категорию; дети автоматически не переезжают — '
    . 'после смены пути родителя они «теряют» родителя. Меняйте всю ветку вручную.<br>'
    . '<strong>9. Удаление</strong> — только если счётчик = 0 и нет детей. '
    . 'Перед удалением запустите Resync. Старые ссылки могут дать 404. '
    . 'Важное — резервная копия.<br>'
    . '<strong>10. Счётчик</strong> — число материалов, не подкатегорий. '
    . 'После импорта/переноса запускайте пересинхронизацию.<br>'
    . '<strong>11. Права и блокировка — разное:</strong> '
    . 'права решают «кто», блокировка — «можно ли сохранять вообще».<br>'
    . '<strong>12. Для форумов</strong> не копируйте каталог страниц 1:1; '
    . 'служебные разделы (правила, объявления, помощь) — отдельно.<br>'
    . '<strong>Главное:</strong> уникальный путь, уникальный код, '
    . 'путь ребёнка начинается с пути родителя и точки. '
    . 'Перед рискованными изменениями — резервная копия.'
    . '<hr><div class="text-bg-warning p-3">'
    . 'Подробнее можно узнать из '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/structure-manual">'
    . '<strong>Документации по ссылке</strong></a></div>';

$L['cotcp_admhelp_close'] = 'Закрыть';

$L['adm_help_structure'] = ''
    . 'Страницы категории &laquo;system&raquo; не отображаются в списках страниц '
    . 'и являются отдельными, самостоятельными страницами.'
    . '<hr>Подробнее можно узнать из '
    . '<a target="_blank" href="https://abuyfile.com/ru/cotonti/reading/structure-manual">'
    . '<strong>Документации по ссылке</strong></a>';

/* ============================================================
 * CONTEXT HELP — ЯДРО (m=config, o=core)
 * ============================================================ */

$L['cotcp_admhelp_config_core_locale'] = ''
    . '<strong>Локализация</strong> — язык и часовой пояс по умолчанию. '
    . 'Значения применяются к гостям и новым пользователям; '
    . 'у зарегистрированных действует их личный выбор из профиля, '
    . 'если только не включён принудительный режим для языка.<br><br>'

    . '<strong>1. Принудительная установка языка по умолчанию для всех пользователей '
    . '(forcedefaultlang).</strong> '
    . '<code>Да</code> — язык интерфейса для всех пользователей принудительно '
    . 'берётся из глобальной настройки <code>$cfg[\'defaultlang\']</code>, '
    . 'личный выбор в профиле игнорируется. '
    . '<code>Нет</code> — каждый авторизованный видит интерфейс на своём языке '
    . 'из профиля; для гостей и при регистрации используется <code>$cfg[\'defaultlang\']</code>. '
    . 'Работает по тому же принципу, что <code>forcedefaulttheme</code> для темы — '
    . 'см. <code>system/common.php</code>: '
    . '<code>$usr[\'theme\'] = $cfg[\'forcedefaulttheme\'] ? $cfg[\'defaulttheme\'] : $row[\'user_theme\'];</code> '
    . '<code>$usr[\'lang\'] = $cfg[\'forcedefaultlang\'] ? $cfg[\'defaultlang\'] : $row[\'user_lang\'];</code><br>'
    . '<span class="text-danger">Смена языка не переводит уже сохранённые материалы, '
    . 'комментарии и сообщения</span> — они остаются на языке, на котором были записаны. '
    . 'Переводится только интерфейс.<br>'

    . '<strong>2. Часовой пояс по умолчанию (defaulttimezone).</strong> '
    . 'Используется для гостей и как значение по умолчанию при регистрации. '
    . 'У зарегистрированных всегда применяется их личный часовой пояс из профиля '
    . '(принудительного переключателя для часового пояса нет — '
    . 'см. <code>system/common.php</code>: '
    . '<code>$usr[\'timezone\'] = cot_timezone_offset($row[\'user_timezone\'], true);</code>). '
    . 'В выпадающем списке — <b>идентификаторы IANA</b> '
    . '(<code>Europe/Moscow</code>, <code>America/New_York</code>, <code>Asia/Tokyo</code>) '
    . 'с подписями «UTC+HH:MM Название». '
    . '<span class="text-danger">В БД хранится именно идентификатор</span>, '
    . 'а не числовое смещение — поэтому корректно работают '
    . 'переходы на летнее/зимнее время в соответствующих регионах. '
    . 'Если сохранить числовое смещение — эти переходы перестанут учитываться.<br><br>'

    . '<strong>Проверка после смены</strong> — откройте фронтенд в приватном окне: '
    . 'гость увидит выбранный язык и часовой пояс. '
    . 'В админке (тема cotcp) все сообщения должны отображаться без ключей вида '
    . '<code>cotcp_…</code> — если видите ключи, значит, языковой файл отсутствует '
    . 'или путь к нему неверен. '
    . '<span class="text-danger">Перед правками — резервная копия БД.</span>';

$L['cotcp_admhelp_config_core_main'] = ''
    . '<strong>Настройки сайта</strong> — глобальные параметры ядра: контактный e-mail, '
    . 'серверные настройки, парсер разметки, лимиты списков, логирование. '
    . 'Значения применяются сразу после сохранения.<br><br>'

    . '<strong>1. E-mail администратора сайта (adminemail).</strong> '
    . 'Адрес, на который уходят системные письма: восстановление пароля, '
    . 'уведомления, ошибки. <span class="text-danger">Обязательно держите рабочим</span> — '
    . 'если адрес битый, пользователи не смогут восстановить пароль.<br>'

    . '<strong>2. Кластер серверов (clustermode).</strong> '
    . '<code>Да</code> — включает режим для конфигурации с балансировщиком нагрузки '
    . 'и несколькими серверами приложений: Cotonti корректно определяет реальный IP '
    . 'клиента из заголовков <code>X-Forwarded-For</code> / <code>X-Real-IP</code> '
    . 'и синхронизирует кэш между нодами. '
    . '<code>Нет</code> — обычный одиночный сервер. '
    . '<span class="text-danger">Не включайте без реального балансировщика</span> — '
    . 'IP-адреса посетителей начнут определяться неверно, сломаются бан-листы и анти-хаммер.<br>'

    . '<strong>3. IP-адрес сервера (hostip).</strong> '
    . 'Опциональное поле. Используется в редких случаях, когда сервер за NAT/прокси '
    . 'и нужно явно указать его IP для внутренних проверок. '
    . '<span class="text-danger">Обычно оставляйте пустым.</span> '
    . 'Значение <code>999.999.999.999</code> — заглушка-пример, к работе не относится.<br>'

    . '<strong>4. Парсер разметки (parser).</strong> '
    . 'Как обрабатывается пользовательский текст в материалах, комментариях, форуме:<br>'
    . '• <code>html</code> — HTML как есть (значение по умолчанию). '
    . 'Фильтры XSS ядра при этом продолжают работать. '
    . '<span class="text-danger">Подходит для доверенных авторов.</span><br>'
    . '• <code>parsedown</code> — Markdown (стандарт Parsedown). '
    . 'Удобно для статей и блогов; HTML-теги в тексте не работают, только разметка Markdown.<br>'
    . '• <code>none</code> — без обработки, текст выводится как plain text '
    . '(переносы строк — через <code>nl2br</code>).<br>'
    . '<span class="text-danger">Смена парсера не переобрабатывает уже сохранённые '
    . 'материалы</span> — они остаются в том виде, в каком были записаны.<br>'

    . '<strong>5. Макс. элементов на странице списка (maxrowsperpage).</strong> '
    . 'Сколько записей выводится на одной странице в списках '
    . '(страницы, товары Market, пользователи, комментарии, форум — у каждого модуля '
    . 'свой дефолт, но этот параметр — общий фолбэк, если модуль не задал свой). '
    . 'Значение по умолчанию — <code>10</code>. '
    . '<span class="text-danger">Слишком большое значение замедляет тяжёлые страницы</span>, '
    . 'слишком маленькое — раздражает пользователей частыми кликами по пагинации.<br>'

    . '<strong>6. Дружественная паджинация (easypagenav).</strong> '
    . '<code>Да</code> — ссылки пагинации формируются как <code>?pg=2</code>, '
    . '<code>?pg=3</code> (номера страниц). '
    . '<code>Нет</code> — как <code>?d=10</code>, <code>?d=20</code> (смещения в БД). '
    . 'Влияет только на формат URL пагинации, не на саму выборку. '
    . '<span class="text-danger">После смены значения старые проиндексированные ссылки '
    . 'на «страницу 2» могут дать другой контент</span> — учитывайте при смене на живом сайте.<br>'

    . '<strong>7. Подтверждать потенциально опасные действия (confirmlinks).</strong> '
    . '<code>Да</code> — при клике на удаление, очистку, сброс конфигурации и подобных '
    . 'необратимых действиях Cotonti показывает подтверждение (или проверяет '
    . 'CSRF-токен через AJAX, если <code>turnajax</code> включён). '
    . '<span class="text-danger">Держите включённым</span> — отключать только '
    . 'на время отладки, иначе легко снести данные одним случайным кликом.<br>'

    . '<strong>8. Уровень протоколирования (loggerlevel).</strong> '
    . 'Какие события писать в таблицу <code>' . Cot::$db_x . 'logger</code>.<br>'
    . '• <code>Отключено</code> (none) — протокол полностью выключен.<br>'
    . '• <code>Безопасность</code> (sec) — входы/выходы, неудачные авторизации, баны.<br>'
    . '• <code>Администрирование</code> (adm) — действия админов в админке.<br>'
    . '• <code>Расширения</code> (ext) — действия модулей и плагинов, у которых есть '
    . 'своё логирование.<br>'
    . '• Комбинированные (<code>sec+adm</code>, <code>sec+ext</code>, '
    . '<code>adm+ext</code>, <code>sec+adm+ext</code>) — выбрать несколько категорий '
    . 'одновременно.<br>'
    . '• <code>All</code> — всё без исключения. '
    . '<span class="text-danger">При выборе «Отключено» или «All» индивидуальные настройки '
    . 'расширений игнорируются</span> — эта настройка их перекрывает.<br>'

    . '<strong>9. Показывать только установленные расширения по умолчанию '
    . '(default_show_installed).</strong> '
    . '<code>Да</code> — на странице «Расширения» (<code>m=extensions</code>) '
    . 'по умолчанию показываются только установленные модули и плагины. '
    . '<code>Нет</code> — показываются все найденные в файловой системе, '
    . 'включая неустановленные. '
    . '<span class="text-danger">Это только фильтр отображения</span> — '
    . 'на установку, обновление и работу расширений параметр не влияет.<br><br>'

    . '<strong>После смены параметров</strong> — сохраните форму, очистите кэш '
    . '(<code>Админка → Кэш</code>) и проверьте работу сайта. '
    . '<span class="text-danger">Перед правками — резервная копия БД.</span>';

$L['cotcp_admhelp_config_core_menus'] = ''
    . '<strong>Слоты для меню</strong> — это текстовые поля в конфигурации ядра, '
    . 'куда вписывается HTML-код, выводимый затем тегом в шаблоне.<br>'

    . '<strong>1. Где найти:</strong> Админка → Конфигурация → Слоты для меню '
    . '(<code>admin.php?m=config&n=edit&o=core&p=menus</code>).<br>'

    . '<strong>2. Стандартные слоты ядра и куда они выводятся</strong> '
    . '(по коду <code>system/header.php</code> и <code>system/footer.php</code>):<br>'
    . '• <code>topline</code> — «Верхняя строка», выводится тегом '
    . '<code>{HEADER_TOPLINE}</code> в <code>header.tpl</code>.<br>'
    . '• <code>banner</code> — «Баннер», выводится тегом '
    . '<code>{HEADER_BANNER}</code> в <code>header.tpl</code>.<br>'
    . '• <code>bottomline</code> — «Нижняя строка», выводится тегом '
    . '<code>{FOOTER_BOTTOMLINE}</code> в <code>footer.tpl</code>.<br>'
    . '• <code>menu1</code>, <code>menu2</code>, <code>menu3</code> — дополнительные слоты, '
    . 'выводятся в шаблоне тегом <code>{PHP.cfg.menuN}</code> '
    . '(например, <code>{PHP.cfg.menu1}</code>), вставляются в любом TPL-файле вручную.<br>'

    . '<strong>3. Как это работает:</strong> в поле слота пишется готовый HTML '
    . '(ссылки, картинки, разметка). Это <b>не</b> конструктор меню — пункты '
    . 'прописываются вручную. При выводе HTML вставляется в шаблон как есть.<br>'

    . '<strong>4. Особенность:</strong> механизм унаследован от ранних версий Cotonti. '
    . 'Для современных проектов <b>удобнее и правильнее</b> решать меню и блоки '
    . 'непосредственно в нужных TPL-файлах (правкой шаблона) или подключать '
    . 'отдельный TPL через <code>{FILE "skins/ваша_тема/menu.tpl"}</code>. '
    . 'Тогда меню версионируется вместе с шаблоном и не зависит от БД.<br>'

    . '<strong>5. Проверка:</strong> после сохранения HTML-кода в слоте откройте фронтенд. '
    . 'Если блок не появился — проверьте, что в используемом шаблоне (<code>header.tpl</code>/'
    . '<code>footer.tpl</code> или свой) есть соответствующий тег '
    . '(<code>{HEADER_TOPLINE}</code>, <code>{HEADER_BANNER}</code>, '
    . '<code>{FOOTER_BOTTOMLINE}</code>, <code>{PHP.cfg.menuN}</code>). '
    . 'Если тега нет — слот никуда не выводится, даже если заполнен.';

$L['cotcp_admhelp_config_core_performance'] = ''
    . '<strong>Производительность</strong> — сжатие HTML, объединение и минификация '
    . 'JS/CSS, подключение jQuery и AJAX. Параметры влияют только на отдачу страниц, '
    . 'на данные не влияют.<br><br>'

    . '<strong>1. Gzip (gzip).</strong> '
    . '<code>Да</code> — Cotonti сжимает готовый HTML через <code>ob_gzhandler</code>. '
    . '<span class="text-danger">Не включайте, если сервер уже сжимает страницы</span> — '
    . 'двойное сжатие даёт битый ответ. '
    . 'Сжимает только HTML, CSS/JS-файлы не трогает (их сжатие — на уровне сервера).<br>'

    . '<strong>2. Объединять ресурсы header/footer, JS/CSS (headrc_consolidate).</strong> '
    . '<code>Да</code> — подключённые через API ресурсы собираются в один файл на каждую группу. '
    . 'Меньше HTTP-запросов, быстрее загрузка; при отладке сложнее найти источник кода — '
    . 'на этапе разработки выключайте. '
    . '<span class="text-danger">После смены значения очистите кэш</span> '
    . '(<code>Админка → Кэш</code>).<br>'

    . '<strong>3. Минифицировать объединённые JS/CSS (headrc_minify).</strong> '
    . 'Работает только при п. 2 = <code>Да</code>. <code>Да</code> — из объединённых '
    . 'файлов удаляются пробелы и комментарии: файл меньше, но нечитаем. '
    . '<span class="text-danger">Не включайте одновременно с отладкой JS</span> — '
    . 'номера строк в консоли теряют смысл.<br>'

    . '<strong>4. Использовать jQuery из CDN по этой ссылке (jquery_cdn).</strong> '
    . 'Полный URL к файлу jQuery, например '
    . '<code>https://code.jquery.com/jquery-3.7.1.min.js</code> (официальный CDN) '
    . 'или <code>https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js</code> '
    . '(Google Hosted Libraries). '
    . 'Работает по условию из <code>system/header.php</code>: '
    . '<code>if (Cot::$cfg[\'jquery\'] &amp;&amp; Cot::$cfg[\'jquery_cdn\'])</code> — '
    . 'то есть подключается только если п. 5 = <code>Да</code> и поле не пустое. '
    . 'Пустое поле = CDN не используется, jQuery грузится локально. '
    . 'Ошибкой это не считается.<br>'

    . '<strong>5. Включить jQuery (jquery).</strong> '
    . '<code>Да</code> — jQuery подключается на всех страницах (локально или с CDN по п. 4). '
    . '<code>Нет</code> — jQuery не подключается. '
    . '<span class="text-danger">Отключение ломает AJAX-навигацию админки, редакторы, '
    . 'часть модулей и плагинов, рассчитанных на jQuery.</span><br>'

    . '<strong>6. Включить Ajax (turnajax).</strong> '
    . '<code>Да</code> — ссылки с классом <code>ajax</code> обрабатываются без полной '
    . 'перезагрузки: подменяется содержимое <code>#ajaxBlock</code>, URL меняется на '
    . '<code>#get;n=edit&amp;o=core&amp;p=…</code>. Именно так работает админка. '
    . '<code>Нет</code> — каждый клик = полная перезагрузка. '
    . '<span class="text-danger">Работает только при п. 5 = Да</span> '
    . '(это указано в подсказке к самому полю в форме).<br><br>'

    . '<strong>После любой смены</strong> — сохраните форму, очистите кэш '
    . '(<code>Админка → Кэш</code>), обновите страницу с <code>Ctrl+Shift+R</code>.';

$L['cotcp_admhelp_config_core_security'] = ''
    . '<strong>Безопасность</strong> — защита от спама и хаммеринга, CAPTCHA, '
    . 'проверка referer, хеширование паролей, режимы отладки и обслуживания.<br><br>'

    . '<strong>1. Включить защиту (shieldenabled).</strong> '
    . 'Главный переключатель встроенного «щита» Cotonti против спама и хаммеринга. '
    . 'Включает анти-хаммер (см. п. 3) и задержки на повторные запросы с одного IP '
    . '(см. п. 2). <span class="text-danger">На живом сайте держите включённым</span> — '
    . 'без него открыты двери спам-ботам.<br>'

    . '<strong>2. Настройка таймеров защиты, % (shieldtadjust).</strong> '
    . 'Множитель всех внутренних задержек: <code>100</code> — стандарт, '
    . '<code>50</code> — вдвое мягче, <code>200</code> — вдвое строже. '
    . 'Выше — сильнее защита, но заметнее задержки для живых пользователей. '
    . 'Начинать с <code>100</code>, поднимать только при реальных атаках.<br>'

    . '<strong>3. Анти-хаммер после N хитов (shieldzhammer).</strong> '
    . 'Порог: при N запросах с одного IP за короткое окно IP временно блокируется. '
    . 'Меньше число — агрессивнее (легче заблокировать живого пользователя), '
    . 'больше — терпимее. <code>40</code> — разумный баланс для большинства проектов.<br>'

    . '<strong>4. Captcha по умолчанию (captchamain).</strong> '
    . 'Какой из установленных CAPTCHA-плагинов подставлять в формы '
    . '(регистрация, обратная связь, комментарии и т.д.). '
    . 'В выпадающем списке только активные CAPTCHA-плагины. '
    . '<span class="text-danger">Если удалить выбранный плагин — формы останутся без CAPTCHA.</span><br>'

    . '<strong>5. Случайный выбор captcha (captcharandom).</strong> '
    . '<code>Да</code> — при каждой форме случайно выбирается одна из активных CAPTCHA, '
    . 'что затрудняет автоматический разбор. <code>Нет</code> — всегда используется '
    . '<code>captchamain</code>. Смысл есть только при двух и более активных плагинах.<br>'

    . '<strong>6. Проверка referer для форм (referercheck).</strong> '
    . 'Отбрасывает POST-отправки, если HTTP-заголовок <code>Referer</code> '
    . 'не совпадает с доменом сайта — защита от межсайтового постинга. '
    . '<span class="text-danger">Держите включённой.</span> '
    . 'Отключать только если у пользователей массово ломаются формы '
    . '(например, из-за строгих настроек приватности браузера или прокси, отрезающих Referer).<br>'

    . '<strong>7. Функция хеширования по умолчанию (hashfunc).</strong> '
    . 'Алгоритм хеширования паролей: <code>md5</code>, <code>sha1</code>, '
    . '<code>sha256</code>. <span class="text-danger">Не меняйте без причины.</span> '
    . 'Пароли существующих пользователей уже захэшированы старым алгоритмом — '
    . 'смена сделает невозможным их вход. Менять имеет смысл только на пустом сайте '
    . 'или с планом принудительного сброса паролей всем пользователям.<br>'

    . '<strong>8. Режим отладки (devmode).</strong> '
    . 'Выводит в подвале каждой страницы таблицу SQL-запросов: время, стек вызовов, '
    . 'сам запрос — <b>только для администраторов</b>. Помогает искать медленные запросы. '
    . '<span class="text-danger">На действующем сайте отключите:</span> лишний расход '
    . 'ресурсов и раскрытие структуры БД. Это не тот же переключатель, что '
    . '<code>debug_mode</code> (он отвечает за вывод отладочной информации в админке).<br>'

    . '<strong>9. Режим обслуживания (maintenance).</strong> '
    . '<code>Да</code> — сайт доступен только авторизованным пользователям с нужными правами, '
    . 'остальные видят страницу-заглушку. Используется при обновлениях, миграциях БД, '
    . 'крупных правках шаблонов. <span class="text-danger">После работ обязательно верните '
    . '<code>Нет</code>.</span><br>'

    . '<strong>10. Причина режима обслуживания (maintenancereason).</strong> '
    . 'Необязательный текст для посетителей на странице-заглушке. '
    . 'Пример: «Обновляем сайт, вернёмся через час». '
    . 'Если поле пустое — показывается стандартное сообщение движка.<br><br>'

    . '<strong>После любых изменений</strong> сохраните форму, очистите кэш '
    . '(<code>Админка → Кэш</code>) и проверьте регистрацию и обратную связь. '
    . '<span class="text-danger">Перед правками — резервная копия БД.</span>';

$L['cotcp_admhelp_config_core_sessions'] = ''
    . '<strong>Сессии</strong> — параметры cookies и поведение при авторизации/выходе. '
    . 'Все значения влияют на то, как долго пользователь остаётся залогиненным '
    . 'и куда его возвращает после входа/выхода.<br><br>'

    . '<strong>1. Домен для cookies (cookiedomain).</strong> '
    . 'По умолчанию пусто — cookie привязывается к текущему домену автоматически. '
    . 'Заполнять нужно, если на одном сайте несколько поддоменов '
    . '(<code>www.site.ru</code>, <code>forum.site.ru</code>) и вы хотите '
    . 'общую авторизацию — тогда <code>.site.ru</code> (с точкой в начале). '
    . '<span class="text-danger">На обычном однодоменном сайте оставляйте пустым.</span><br>'

    . '<strong>2. Путь для cookies (cookiepath).</strong> '
    . 'По умолчанию пусто — браузер подставит путь к текущему каталогу. '
    . 'Для работы на всём сайте ставят <code>/</code>. '
    . 'Если сайт живёт в подкаталоге (<code>site.ru/cms/</code>) и вы хотите '
    . 'cookie только для него — <code>/cms/</code>. '
    . '<span class="text-danger">Пустое поле = cookie действует только в текущем каталоге</span>, '
    . 'что может давать «выкидывает из админки при переходе в другой раздел».<br>'

    . '<strong>3. Срок действия cookies (cookielifetime).</strong> '
    . 'Время в секундах, на которое сохраняется сессионная cookie. '
    . 'Значения в списке: от <code>1800</code> (30 минут) до <code>5184000</code> (60 дней). '
    . 'Чем больше — тем реже пользователю нужно логиниться заново, '
    . 'но и тем дольше угнанная cookie остаётся рабочей. '
    . '<span class="text-danger">Параметр не влияет на галочку «Запомнить меня»</span> — '
    . 'она задаёт отдельную, долгоживущую cookie.<br>'

    . '<strong>4. Зафиксировать «запомнить меня» (forcerememberme).</strong> '
    . '<code>Да</code> — галочка «Запомнить меня» на форме входа принудительно включена, '
    . 'пользователь не может её снять. <code>Нет</code> — пользователь решает сам. '
    . 'Включение полезно на мультидоменных сайтах (общий логин на поддоменах) '
    . 'и при жалобах на «выкидывает из системы» — как указано в подсказке к полю.<br>'

    . '<strong>5. Задержка ожидания в секундах (timedout).</strong> '
    . 'Через сколько секунд бездействия пользователь считается покинувшим сайт. '
    . 'Список: от <code>30</code> до <code>3600</code> (1 час). Влияет на: '
    . '• вывод «кто онлайн» (гость vs пользователь); '
    . '• подсчёт «пользователей за сутки»; '
    . '• работу анти-хаммера. '
    . '<span class="text-danger">На длительность авторизации не влияет</span> — '
    . 'это только отметка активности.<br>'

    . '<strong>6. Возврат после авторизации (redirbkonlogin).</strong> '
    . '<code>Да</code> — после успешного входа пользователь возвращается на страницу, '
    . 'с которой его перекинуло на форму логина (например, при попытке открыть '
    . 'закрытый раздел). <code>Нет</code> — всегда попадает на главную. '
    . '<span class="text-danger">Рекомендуется <code>Да</code></span> — иначе '
    . 'пользователь теряет контекст и не понимает, куда его вело.<br>'

    . '<strong>7. Возврат после выхода (redirbkonlogout).</strong> '
    . '<code>Да</code> — после нажатия «Выход» пользователь остаётся на той же странице '
    . '(где была кнопка). <code>Нет</code> — перенаправляется на главную. '
    . 'С точки зрения безопасности <span class="text-danger">безопаснее <code>Нет</code></span>: '
    . 'после разлогина пользователь не видит страниц, которые ему показывались как участнику. '
    . 'По умолчанию стоит <code>Нет</code> — это правильный выбор.<br><br>'

    . '<strong>После смены любых параметров</strong> — сохраните форму и очистите кэш '
    . '(<code>Админка → Кэш</code>). При смене п. 1–3 текущие пользователи могут '
    . 'быть разлогинены — это нормально, cookie не совпадут с новыми настройками. '
    . '<span class="text-danger">Перед правками — резервная копия БД.</span>';

$L['cotcp_admhelp_config_core_theme'] = ''
    . '<strong>Темы</strong> — внешний вид, навигационная цепочка и служебная информация в подвале. '
    . 'Параметры действуют глобально; часть из них (шаблоны, CSS) затрагивает только вывод, '
    . 'не данные.<br><br>'

    . '<strong>1. Принудительная установка темы по умолчанию для всех пользователей '
    . '(forcedefaulttheme).</strong><br>'

    . '<em>Как работает.</em> '
    . 'При каждом запросе в <code>system/common.php</code> выполняется: '
    . '<code>$usr[\'theme\'] = $cfg[\'forcedefaulttheme\'] ? $cfg[\'defaulttheme\'] : $row[\'user_theme\'];</code> '
    . 'и такая же логика для цветовой схемы '
    . '(<code>$usr[\'scheme\'] = $cfg[\'forcedefaulttheme\'] ? $cfg[\'defaultscheme\'] : $row[\'user_scheme\'];</code>). '
    . 'То есть флаг перекрывает <b>и тему, и схему</b> из профиля. '
    . '<span class="text-danger">Значения в БД не стираются</span>: '
    . 'личный выбор пользователя продолжает храниться в <code>user_theme</code> и '
    . '<code>user_scheme</code> — при выключении флага он снова начнёт действовать.<br>'

    . '<em>Что не отменяется флагом.</em> '
    . 'Независимо от него работает фолбэк в том же <code>common.php</code>: '
    . 'если файла <code>{$cfg[\'themes_dir\']}/{$usr[\'theme\']}/header.tpl</code> нет — '
    . 'пользователю всё равно покажется <code>$cfg[\'defaulttheme\']</code>, '
    . 'а в очередь уведомлений попадёт <code>$L[\'com_themefail\']</code>. '
    . 'Так что удаление темы с диска ломает пользовательский выбор даже при выключенном флаге.<br>'

    . '<em>Когда <b>стоит</b> включать.</em><br>'
    . '• Единый брендинг: дизайн должен быть одинаковым для всех, '
    . 'разные темы в проекте не предусмотрены.<br>'
    . '• Одна установленная тема или тема с уникальной вёрсткой, '
    . 'на которую заточены плагины, блоки, JS.<br>'
    . '• Пользователи регулярно «ломают» себе вид, выбрав несовместимую схему — '
    . 'принудительно возвращаем их на рабочую конфигурацию.<br>'
    . '• Приёмочное тестирование новой темы: сначала включаем флаг у себя, '
    . 'проверяем все страницы, потом показываем пользователям.<br>'

    . '<em>Когда <b>не стоит</b> включать.</em><br>'
    . '• В проекте несколько тем, и выбор — часть UX (например, светлая/тёмная схема)'
    . ' и при этом <strong>каждая имеет собственное имя</strong>.<br>'
    . '• Есть пользователи с особенностями восприятия — им нужен свой вариант '
    . 'контрастности/размера шрифта.<br>'
    . '• Идёт активная разработка темы: принудительный режим маскирует проблемы, '
    . 'которые пользователи увидели бы на своей конфигурации. '
    . 'Отладку ведите с выключенным флагом и переключением через профиль.<br>'

    . '<em>Практика.</em> '
    . 'Прежде чем включать, убедитесь, что <code>$cfg[\'defaulttheme\']</code> — '
    . 'полностью рабочая тема (все шаблоны на месте, все схемы в комплекте). '
    . 'При включении пользователи мгновенно увидят смену оформления — '
    . 'предупредите их заранее, если сайт публичный. '
    . 'При выключении они вернутся к своей сохранённой теме и схеме — '
    . 'проверьте, что старые темы не удалены с диска.<br>'
	
    . '<blockquote><span class="text-danger">Для новых сайтов и тема одна — лучше всегда '
    . 'тему ставить принудительно всем с уcтановкой «ДА»!</span></blockquote><br>'

    . '<strong>2. Ссылка на главную страницу в навигационной цепочке (homebreadcrumb).</strong> '
    . '<code>Да</code> — «Главная» принудительно добавляется в начало каждой хлебной крошки '
    . '(breadcrumb). <code>Нет</code> — крошка начинается с текущего раздела. '
    . 'Влияет только на визуальный вывод, на SEO — косвенно (через внутренние ссылки).<br>'

    . '<strong>3. Разделитель (separator).</strong> '
    . 'Символ-разделитель между сегментами навигационной цепочки и в других местах. '
    . 'По умолчанию <code>&gt;</code>. Можно поставить <code>/</code>, <code>»</code>, '
    . '<code>→</code> и т.п. Работает как есть — в шаблоне выводится без экранирования, '
    . 'поэтому HTML-сущности вроде <code>&amp;gt;</code> нужно писать явно.<br>'

    . '<strong>4. Отключить время создания страницы (disablesysinfos).</strong> '
    . '<code>Да</code> — в подвале не выводится строка «Страница создана за N секунд» '
    . '(тег <code>{FOOTER_CREATIONTIME}</code> в <code>footer.tpl</code>). '
    . '<code>Нет</code> — время выводится. Обычно отключают на живом проекте: '
    . 'посетителю эта цифра не нужна, а мелкие доли секунды выглядят как «сайт тормозит». '
    . '<span class="text-danger">На процесс генерации страницы не влияет</span> — '
    . 'только на отображение.<br>'

    . '<strong>5. Добавить копирайт в тэг {FOOTER_BOTTOMLINE} (keepcrbottom).</strong> '
    . '<code>Да</code> — к тексту «Нижняя строка» (слот <code>bottomline</code>) '
    . 'автоматически добавляется копирайт сайта (<code>site_copyright</code>). '
    . '<code>Нет</code> — выводится только то, что вписано в слот <code>bottomline</code>. '
    . '<span class="text-danger">Если слот пуст, а копирайт включён — в подвале будет '
    . 'только копирайт.</span><br>'

    . '<strong>6. Показывать статистику SQL-запросов (showsqlstats).</strong> '
    . '<code>Да</code> — в подвале выводится строка вида «SQL: 0.012s — 42 запроса — …» '
    . '(тег <code>{FOOTER_SQLSTATISTICS}</code>). Предназначено для отладки, '
    . '<span class="text-danger">на живом сайте отключайте</span>: пользователю это не нужно, '
    . 'и раскрывается внутреннее устройство запросов.<br>'

    . '<strong>7. Показывать сообщения отдельно для каждого источника (msg_separate).</strong> '
    . '<code>Да</code> — системные сообщения (<code>cot_message()</code>) группируются '
    . 'по источнику (модуль/плагин/ядро) и выводятся раздельными блоками. '
    . '<code>Нет</code> — все сообщения сливаются в один общий список. '
    . 'Удобно оставить <code>Да</code>, если на сайте много расширений: проще понять, '
    . 'откуда пришла ошибка.';
	
$L['cotcp_admhelp_config_core_title'] = ''
    . '<strong>Заголовки и мета-теги</strong> — глобальные шаблоны title и мета, '
    . 'а также подписи исходящих писем. Здесь 8 параметров: три — прямое содержимое '
    . 'мета-тегов, три — шаблоны <code>&lt;title&gt;</code>, два — шапка и тело писем.<br><br>'

    . '<strong>1. Название сайта (maintitle).</strong> '
    . '<span class="text-danger">Обязательное.</span> '
    . 'Из него подставляется тег <code>{MAINTITLE}</code> в шаблоны заголовков '
    . 'и <code>{SITE_TITLE}</code> в письма. '
    . 'Используется в шапке сайта, в письмах восстановления пароля и уведомлений. '
    . 'Один-два слова, обычно — название бренда.<br>'

    . '<strong>2. Описание сайта (subtitle).</strong> '
    . 'Необязательное. Из него подставляется тег <code>{DESCRIPTION}</code> '
    . 'в шаблоны заголовков и <code>{SITE_DESCRIPTION}</code> в письма. '
    . '<span class="text-danger">Если страница не задала своё описание (тег в шаблоне модуля), '
    . 'это значение идёт в <code>&lt;meta name="description"&gt;</code></span> — '
    . 'см. <code>system/header.php</code>: '
    . '<code>$out[\'meta_desc\'] = empty($out[\'desc\']) ? $cfg[\'subtitle\'] : $out[\'desc\'];</code>. '
    . 'Поэтому пишите осмысленно: 1–2 предложения, до 160 символов — стандарт для поисковиков.<br>'

    . '<strong>3. Ключевые слова (metakeywords).</strong> '
    . 'Необязательное. Список через запятую. Выводится в '
    . '<code>&lt;meta name="keywords"&gt;</code> — '
    . 'по тому же принципу: если страница не задала свои ключевые слова, '
    . 'берутся эти (<code>$out[\'meta_keywords\'] = empty($out[\'keywords\']) ? $cfg[\'metakeywords\'] : $out[\'keywords\'];</code>). '
    . '<span class="text-danger">Современные поисковики (Google, Яндекс) keywords игнорируют</span> — '
    . 'на ранжирование это поле не влияет. Оставьте осмысленный набор для совместимости и внутреннего поиска.<br>'

    . '<strong>4. Заголовок страницы с информацией о пользователе (title_users_details).</strong> '
    . 'Шаблон <code>&lt;title&gt;</code> для страницы профиля. '
    . 'Доступные теги: <code>{USER}</code> — имя пользователя, <code>{NAME}</code> — '
    . 'отображаемое имя. '
    . 'Порядок и текст — на ваше усмотрение, например: '
    . '<code>{USER} — профиль на {MAINTITLE}</code>. '
    . '<span class="text-danger">В этом шаблоне тег <code>{MAINTITLE}</code> не подставляется</span> — '
    . 'это отдельный контекст, здесь только <code>{USER}</code> и <code>{NAME}</code>.<br>'

    . '<strong>5. Основной заголовок (title_header).</strong> '
    . 'Шаблон <code>&lt;title&gt;</code> для всех внутренних страниц '
    . '(кроме главной и профиля пользователя). '
    . 'Доступные теги: <code>{MAINTITLE}</code>, <code>{DESCRIPTION}</code>, '
    . '<code>{SUBTITLE}</code> — последний содержит заголовок конкретной страницы '
    . '(например, «Настройки сайта», название статьи, имя категории). '
    . 'Собирается в <code>system/header.php</code>: '
    . '<code>$out[\'fulltitle\'] = cot_title(\'title_header\', $title_params);</code>. '
    . 'Стандартная схема — <code>{SUBTITLE} — {MAINTITLE}</code>. '
    . '<span class="text-danger">Если поменять порядок, поменяется вид title на всех '
    . 'страницах сайта разом.</span> Проверяйте результат через <code>Ctrl+U</code> '
    . 'на любой внутренней странице.<br>'

    . '<strong>6. Заголовок главной страницы (title_header_index).</strong> '
    . 'Отдельный шаблон <code>&lt;title&gt;</code> только для главной. '
    . 'Те же теги: <code>{MAINTITLE}</code>, <code>{DESCRIPTION}</code>, '
    . '<code>{SUBTITLE}</code> — но <code>{SUBTITLE}</code> на главной обычно пуст, '
    . 'поэтому на практике используют только первые два. '
    . 'Собирается в <code>system/header.php</code>: '
    . '<code>$out[\'fulltitle\'] = cot_title(\'title_header_index\', $title_params);</code>. '
    . 'Стандартная схема — <code>{MAINTITLE}</code> (просто название бренда). '
    . 'На главной обычно хотят добавить ключевое слово — например, '
    . '<code>{MAINTITLE} — {DESCRIPTION}</code>.<br>'

    . '<strong>7. Заголовок email (subject_mail).</strong> '
    . 'Шаблон темы (subject) исходящих писем от системы: восстановление пароля, '
    . 'регистрация, уведомления. '
    . 'Доступные теги: <code>{SITE_TITLE}</code> — название сайта, '
    . '<code>{SITE_DESCRIPTION}</code> — описание сайта, '
    . '<code>{MAIL_SUBJECT}</code> — тема конкретного письма, которую задаёт модуль. '
    . 'Стандарт — <code>{SITE_TITLE} - {MAIL_SUBJECT}</code>. '
    . '<span class="text-danger">Слишком длинная тема обрезается почтовыми клиентами</span> — '
    . 'держите итоговый текст в пределах 60–70 символов.<br>'

    . '<strong>8. Текст email (body_mail).</strong> '
    . 'Общая «подпись» письма: текст-обёртка, который добавляется в конец каждого '
    . 'системного письма (обычно — со ссылкой на сайт и описанием). '
    . 'Доступные теги: <code>{SITE_TITLE}</code>, <code>{SITE_DESCRIPTION}</code>, '
    . '<code>{SITE_URL}</code>, <code>{ADMIN_EMAIL}</code>, '
    . '<code>{MAIL_BODY}</code> — тело конкретного письма, '
    . '<code>{MAIL_SUBJECT}</code> — его тема. '
    . 'В стандартном значении строка <code>{MAIL_BODY}</code> стоит отдельно, '
    . 'а под ней — «подпись» из названия, ссылки на сайт и описания. '
    . '<span class="text-danger">Если случайно удалить <code>{MAIL_BODY}</code> — '
    . 'письма будут приходить пустыми</span> (только с подписью, без полезного текста). '
    . 'Это критично: восстановление пароля станет невозможным.<br><br>'

    . '<strong>Проверка после смены.</strong> '
    . 'Откройте главную и любую внутреннюю страницу — <code>Ctrl+U</code>, '
    . 'посмотрите <code>&lt;title&gt;</code>, <code>&lt;meta name="description"&gt;</code>, '
    . '<code>&lt;meta name="keywords"&gt;</code>. '
    . 'Для писем — попросите тестовое восстановление пароля и убедитесь, что тема '
    . 'и текст письма выглядят как задумано. '
    . '<span class="text-danger">Перед правками — резервная копия БД.</span>';
	
/* ============================================================
 * СТРАНИЦА «ИНФОРМАЦИЯ» (m=infos) — переопределение справки ядра
 * ============================================================
 * ПЕРЕОПРЕДЕЛЕНИЕ $L['adm_help_versions'] из lang/ru/admin.ru.lang.php
 * ------------------------------------------------------------
 * Страница system/admin/admin.infos.php делает:
 *     $adminHelp = Cot::$L['adm_help_versions'];
 * и шаблон admin.tpl выводит его в блоке IF {ADMIN_HELP}.
 *
 * Файл локализации темы грузится ПОСЛЕ языков ядра
 * (см. system/common.php), поэтому наш текст перекрывает
 * стандартный. Ядро, шаблоны и плагины не трогаем.
 *
 * Акцент — на четыре таймера #1–#4, потому что в стандартной
 * справке Cotonti их описание неточное и устаревшее
 * (написано, когда система работала в локальной таймзоне сервера).
 * ============================================================ */

$L['adm_help_versions'] = ''
    . '<strong>«Информация»</strong> — сводка о Cotonti, БД и среде сервера. '
    . 'Страница только для чтения: здесь ничего не настраивается, '
    . 'все значения собираются из конфигурации и служебных запросов. '
    . 'Используется для диагностики (быстро посмотреть версии, объём БД, '
    . 'параметры PHP) и для проверки, что ваш часовой пояс настроен правильно.<br><br>'

    . '<strong>БЛОК «ИНФОРМАЦИЯ О COTOnTI»</strong><br>'
    . '• <b>Версия</b> — версия ядра Cotonti (<code>$cfg[\'version\']</code>), '
    . 'из <code>datas/config.php</code>.<br>'
    . '• <b>База данных</b> — <b>ревизия схемы БД</b>, а не версия Cotonti. '
    . 'Хранится в таблице <code>' . Cot::$db_x . 'updates</code> '
    . 'в поле <code>upd_value</code> для <code>upd_param = \'revision\'</code>. '
    . '<span class="text-danger">Не должна отставать от версии ядра</span> — '
    . 'если БД «старее» ядра, значит, установка или обновление не завершены, '
    . 'и это причина странных ошибок.<br>'
    . '• <b>БД SQL, строк</b> — суммарное количество строк по всем таблицам '
    . 'из <code>SHOW TABLE STATUS</code>. Оценочная цифра: у InnoDB она '
    . 'может быть неточной, для тяжёлых диагностик используйте '
    . '<code>SELECT COUNT(*)</code> по конкретной таблице.<br>'
    . '• <b>БД SQL, размер индекса / данных / общий (KB)</b> — суммарные '
    . '<code>Index_length</code>, <code>Data_length</code> и их сумма по всем '
    . 'таблицам, поделённые на 1024. Показывает «вес» сайта на диске.<br>'
    . '• <b>Плагины</b> — количество <b>уникальных</b> кодов расширений '
    . 'в таблице <code>' . Cot::$db_x . 'plugins</code> '
    . '(<code>SELECT DISTINCT(pl_code)</code>). Это не «число установленных плагинов», '
    . 'а именно число разных расширений, у которых есть активные хуки.<br>'
    . '• <b>Хуки</b> — общее число записей в той же таблице: '
    . 'одно расширение может давать десятки хуков. '
    . 'Именно эта цифра важнее для понимания «насколько система тяжёлая».<br><br>'

    . '<strong>БЛОК «ИНФОРМАЦИЯ О СЕРВЕРЕ»</strong><br>'
    . '• <b>Версия PHP</b> — <code>phpversion()</code>.<br>'
    . '• <b>Версия Zend</b> — <code>zend_version()</code>, движок PHP.<br>'
    . '• <b>Интерфейс веб-сервер / PHP (SAPI)</b> — <code>php_sapi_name()</code>: '
    . '<code>apache2handler</code>, <code>fpm-fcgi</code>, <code>cgi-fcgi</code> и т.п. '
    . 'Полезно при отладке: от SAPI зависит, работают ли <code>.htaccess</code>, '
    . 'передача заголовков, keep-alive.<br>'
    . '• <b>Драйверы кеша</b> — какие бэкенды дискового/серверного кеша видит Cotonti '
    . '(<code>$cot_cache_drivers</code>). Пусто = используется только файловый кеш '
    . 'или кеш выключен в настройках.<br>'
    . '• <b>Операционная система</b> — <code>php_uname()</code>: ядро, хост, архитектура.<br><br>'

    . '<strong>ТАЙМЕРЫ #1–#4</strong> — четыре варианта текущего времени. '
    . 'Это <b>не настройки</b>, а индикаторы: по ним проверяют, '
    . 'что время выводится так, как ожидается.<br><br>'

    . '<b>#1 «Чистое время сервера»</b> — <code>cot_date(\'datetime_medium\', $sys[\'now\'], false)</code>. '
    . 'Формируется в <code>system/header.php</code> → <code>$usr[\'gmttime\']</code>. '
    . 'Второй аргумент <code>false</code> = не применять сдвиг пользователя, '
    . 'а <code>date_default_timezone_set(\'UTC\')</code> в <code>system/common.php</code> '
    . 'жёстко ставит PHP в UTC. '
    . '<span class="text-danger">Поэтому это НЕ «время сервера» в смысле ОС</span>, '
    . 'а всегда <b>UTC</b>. Изменение таймзоны на сервере или в <code>php.ini</code> '
    . 'на эту цифру не влияет.<br><br>'

    . '<b>#2 «Время относительно GMT, возвращаемое сервером»</b> — '
    . '<code>gmdate(\'Y-m-d H:i\')</code>. <code>gmdate()</code> по определению '
    . 'возвращает GMT вне зависимости от <code>date_default_timezone_set()</code>. '
    . '<span class="text-danger">По значению совпадает с #1</span> — '
    . 'отличается только формат (<code>Y-m-d H:i</code> вместо <code>d.m.Y H:i</code>).<br><br>'

    . '<b>#3 «Время относительно GMT + сдвиг сервера (Cotonti reference)»</b> — '
    . 'это тот же <code>$usr[\'gmttime\']</code>, что и #1, плюс суффикс <code> GMT</code>. '
    . '<span class="text-danger">Значение #3 идентично #1 и #2</span> '
    . '(то есть всегда UTC), отличается только суффиксом для явности. '
    . 'Стандартная справка Cotonti советует «изменить часовой пояс сервера для #3» — '
    . 'это <b>устаревшая инструкция</b> от версий, когда ядро работало '
    . 'в локальной зоне сервера. В текущей Cotonti 1.0 таймзона PHP принудительно UTC '
    . '(см. <code>date_default_timezone_set(\'UTC\')</code> в <code>system/common.php</code>), '
    . 'поэтому #3 показывает UTC всегда, и менять ради него что-либо на сервере не нужно.<br><br>'

    . '<b>#4 «Ваше местное время из личных установок»</b> — '
    . '<code>Cot::$usr[\'localtime\']</code> = <code>cot_date(\'datetime_medium\', $sys[\'now\'])</code>. '
    . 'Единственный из четырёх, который применяет сдвиг часового пояса: '
    . 'у авторизованного — его личный <code>user_timezone</code>, '
    . 'у гостя — <code>$cfg[\'defaulttimezone\']</code> из «Конфигурация → Локализация». '
    . '<span class="text-danger">Это таймер, по которому имеет смысл проверять корректность '
    . 'настройки</span>: если #4 не совпадает с вашим реальным временем — '
    . 'проблема в личном профиле или в <code>defaulttimezone</code>, '
    . 'а не на сервере.<br><br>'

    . '<strong>Практический вывод.</strong> '
    . 'Если нужно, чтобы время на сайте было «правильным» для посетителей, — '
    . 'настраивайте <b>только #4</b>: '
    . '«Конфигурация → Локализация → Часовой пояс по умолчанию» '
    . 'и личный часовой пояс в профиле. '
    . 'Таймзона сервера и <code>date.timezone</code> в <code>php.ini</code> '
    . 'на вывод времени в Cotonti 1.0 не влияют. '
    . 'Если #4 показывает неверное время при верной настройке — '
    . 'проверьте, не устарел ли <code>user_timezone</code> в вашем профиле '
    . '(бывает после обновления сайта).<br>'
    . '<span class="text-danger">Перед правками в конфигурации — резервная копия БД.</span>';


$L['cotcp_admhelp_users'] = ''
    . '<strong>Пользователи → Группы</strong> — управление группами пользователей. '
    . 'Группа — это набор участников с общими правами доступа к модулям, '
    . 'плагинам и структуре сайта. Каждый пользователь обязательно входит '
    . 'в одну <b>основную</b> группу (<code>user_maingrp</code>) и может дополнительно '
    . 'входить в несколько вторичных. Итоговые права — объединение прав всех групп, '
    . 'в которых он состоит.<br><br>'

    . '<strong>СИСТЕМНЫЕ ГРУППЫ 1–5</strong> — создаются при установке, '
    . 'их нельзя удалить (<code>grp_id ≤ 5</code>):<br>'
    . '• <code>1</code> — <b>Гости</b> (COT_GROUP_GUESTS): все, кто не авторизован.<br>'
    . '• <code>2</code> — <b>Неактивные</b> (COT_GROUP_INACTIVE): зарегистрированные, '
    . 'но не подтверждённые.<br>'
    . '• <code>3</code> — <b>Забаненные</b> (COT_GROUP_BANNED): у них принудительно '
    . '<code>auth_rights = 0</code>.<br>'
    . '• <code>4</code> — <b>Участники</b> (COT_GROUP_MEMBERS): основная масса '
    . 'зарегистрированных.<br>'
    . '• <code>5</code> — <b>Администраторы</b> (COT_GROUP_SUPERADMINS): полный доступ, '
    . 'права не ограничены.<br>'
    . '<span class="text-danger">Удалить можно только группы с id &gt; 5</span> — '
    . 'кнопка «Удалить» появится в форме редактирования только для них.<br><br>'

    . '<strong>ПОЛЯ ФОРМЫ ДОБАВЛЕНИЯ/РЕДАКТИРОВАНИЯ</strong><br>'

    . '<b>Имя (rname).</b> Обязательное. Уникальное системное имя группы латиницей, '
    . 'без пробелов. Используется в коде, шаблонах и адресах. '
    . 'Примеры: <code>moderators</code>, <code>sellers</code>, <code>vip</code>. '
    . '<span class="text-danger">После создания менять не рекомендуется</span> — '
    . 'может сломать кастомные проверки в шаблонах.<br>'

    . '<b>Заголовок (rtitle).</b> Обязательное. Отображаемое название — то, что '
    . 'видят пользователи. Например «Модераторы», «Продавцы». '
    . 'Можно менять свободно.<br>'

    . '<b>Описание (rdesc).</b> Свободный текст. Показывается под именем группы '
    . 'в списке и на публичной странице групп (<code>users?g=…</code>).<br>'

    . '<b>Иконка (ricon).</b> Имя файла иконки группы из папки иконок '
    . 'или URL. Используется в списках пользователей и в подписи под аватаром.<br>'

    . '<b>Алиас (ralias).</b> Необязательный короткий код группы. Может '
    . 'использоваться в шаблонах и тегах вида <code>{PHP.grp_alias}</code>. '
    . 'Не путайте с именем: имя — служебное, алиас — для вывода. '
    . 'Обычно совпадает с именем или короче.<br>'

    . '<b>Копировать права из (rcopyrightsfrom).</b> Только в форме добавления. '
    . 'При создании новой группы её права один-в-один копируются из выбранной '
    . 'группы-донора (по умолчанию — «Участники»). '
    . '<span class="text-danger">Работает только при выключенном «Пропускать права»</span> '
    . '(см. ниже). Если «Пропускать права» = Да, права не копируются — '
    . 'группа будет управляться только по уровню.<br>'

    . '<b>Пропускать права (rskiprights).</b> Ключевой переключатель:<br>'
    . '• <code>Нет</code> — группа имеет детальные права на каждый модуль, плагин '
    . 'и каждую категорию. Их можно настроить через кнопку «Права» в форме '
    . 'редактирования (<code>admin?m=rights&g=N</code>). В списке групп у такой '
    . 'группы видна кнопка «Права».<br>'
    . '• <code>Да</code> — детальных прав нет, доступ регулируется только через '
    . '<b>уровень</b> (см. ниже). Обычно так делают для «простых» групп без '
    . 'индивидуальных ограничений. Кнопка «Права» для такой группы скрыта.<br>'
    . '<span class="text-danger">Переключение с «Да» на «Нет» автоматически '
    . 'копирует права из группы «Участники»</span> '
    . '(см. <code>admin.users.php</code>: <code>cot_auth_add_group($grp_id, COT_GROUP_MEMBERS)</code>). '
    . 'Обратное переключение удаляет все детальные права группы '
    . '(<code>cot_auth_remove_group</code>) — <b>необратимо</b>, '
    . 'понадобится настроить права заново.<br>'

    . '<b>Уровень (rlevel).</b> Число от 0 до 99. Используется в проверках '
    . '<code>cot_auth()</code> для «уровневых» прав (когда доступ разрешён «уровень N и выше»). '
    . 'Чем выше число — тем больше прав. Шкала ядра: '
    . 'гости 0, неактивные 1, забаненные 2, участники 50, админы 99. '
    . '<span class="text-danger">Уровень не даёт доступа к модулю сам по себе</span> — '
    . 'он работает только в связке с настройками прав категорий/модулей. '
    . 'Например, «просмотр темы форума с уровнем 50» откроется только участникам с '
    . '<code>grp_level ≥ 50</code>.<br>'

    . '<b>Отключена (rdisabled).</b> <code>Да</code> — группа «заморожена»: '
    . 'её участники теряют права, определяемые этой группой, но сами пользователи '
    . 'не удаляются и не блокируются. Удобно для временного отключения роли. '
    . '<span class="text-danger">Для групп 1–5 поле заменено на «Нет»</span> — '
    . 'системные группы отключить нельзя.<br>'

    . '<b>Доступ в режиме обслуживания (rmtmode).</b> '
    . '<code>Да</code> — участники этой группы могут заходить на сайт, когда включён '
    . '«Режим обслуживания» (см. «Конфигурация → Безопасность»). '
    . '<code>Нет</code> — во время обслуживания их перенаправляет на страницу входа. '
    . 'Обычно <code>Да</code> только у админов и модераторов.<br>'

    . '<b>Скрытая (rgrp_hidden).</b> Если поле присутствует в форме — '
    . '<code>Да</code> скрывает группу из публичных списков '
    . '(<code>users?g=…</code>, счётчики), но не мешает участникам пользоваться правами. '
    . 'Полезно для служебных групп вроде «техподдержка», «редакция».<br><br>'

    . '<strong>УДАЛЕНИЕ ГРУППЫ (n=edit&a=delete)</strong><br>'
    . 'Доступно только для <code>grp_id &gt; 5</code>. При удалении из БД '
    . 'стираются записи из <code>' . Cot::$db_x . 'groups</code> и '
    . '<code>' . Cot::$db_x . 'groups_users</code>, а также все детальные права '
    . '(<code>cot_auth_remove_group</code>). '
    . '<span class="text-danger">Пользователи не удаляются</span>, но теряют '
    . 'принадлежность к группе. Если кто-то был <b>только</b> в этой группе и она была '
    . 'для него основной — он останется без основной группы и получит гостевые права. '
    . 'Перед удалением переведите таких пользователей в другую группу.<br><br>'

    . '<strong>СВЯЗАННЫЕ ДЕЙСТВИЯ</strong><br>'
    . '• <b>Права</b> — открывает детальную матрицу прав группы на модули, '
    . 'плагины и категории (<code>admin?m=rights&g=N</code>). Доступна только при '
    . '«Пропускать права» = Нет.<br>'
    . '• <b>Открыть</b> — переход на публичную страницу группы '
    . '(<code>users?g=N</code>) со списком её участников.<br>'
    . '• <b>Участники</b> в форме редактирования — ссылка на публичный список '
    . 'участников этой группы.<br>'
    . '• <b>Удалить</b> в форме редактирования — с подтверждением через CSRF-ссылку '
    . '(<code>cot_confirm_url</code>).<br><br>'

    . '<strong>Практика.</strong> '
    . 'Создавайте отдельную группу под каждую роль: модераторы, продавцы, VIP, '
    . 'редакторы. Не давайте одну группу «на всё» — потом трудно настраивать '
    . 'исключения. Уровни удобно разносить с шагом 10 (участники 50, модераторы 60, '
    . 'редакторы 70, админы 99), чтобы был запас для промежуточных ролей. '
    . '<span class="text-danger">После любых правок прав/групп очищайте кэш</span> '
    . '(<code>Админка → Кэш</code>) — иначе изменения не подхватятся. '
    . 'Перед удалением или сменой «Пропускать права» — резервная копия БД.';
	
$L['cotcp_admhelp_rights'] = ''
    . '<strong>Права группы</strong> — матрица доступа: что участники этой группы '
    . 'могут делать в каждом модуле, плагине и каждой категории сайта.<br><br>'

    . '<strong>КАК ЧИТАТЬ МАТРИЦУ</strong><br>'
    . 'Строка = объект (модуль / плагин / категория структуры).<br>'
    . 'Столбцы = отдельные права (R, W, 1–5, A). Каждое — независимый бит.<br>'
    . '<b>Галочка</b> = право включено, пусто = выключено. '
    . '<b>Замок</b> (иконка вместо чекбокса) = право зафиксировано: '
    . 'его нельзя снять/поставить из формы, только суперадмин через SQL '
    . 'или установку расширения. Это <code>auth_rights_lock</code>.<br><br>'

    . '<strong>БИТЫ ПРАВ (маска auth_rights)</strong><br>'
    . '<code>R</code> = 1 — чтение<br>'
    . '<code>W</code> = 2 — запись/создание<br>'
    . '<code>1</code> = 4 — пользовательский уровень 1<br>'
    . '<code>2</code> = 8 — уровень 2 (только в «Расширенном» режиме)<br>'
    . '<code>3</code> = 16 — уровень 3 (расширенный)<br>'
    . '<code>4</code> = 32 — уровень 4 (расширенный)<br>'
    . '<code>5</code> = 64 — уровень 5 (расширенный)<br>'
    . '<code>A</code> = 128 — администрирование объекта<br>'
    . 'Маски складываются: R+W+A = 1+2+128 = <code>131</code>. '
    . 'Именно это число хранится в БД (<code>' . Cot::$db_x . 'auth</code>).<br><br>'

    . '<strong>ЧТО ЗНАЧИТ КАЖДОЕ ПРАВО</strong><br>'
    . '<b>R (Read)</b> — можно открыть и читать содержимое объекта. '
    . 'Без R пользователь не увидит модуль даже в списках.<br>'
    . '<b>W (Write)</b> — можно создавать/изменять. Для страниц — добавлять статьи, '
    . 'для комментариев — писать комментарии, для PFS — загружать файлы. '
    . 'Обычно выдаётся вместе с R (нельзя писать туда, куда не можешь зайти).<br>'
    . '<b>Уровни 1–5</b> — пользовательские права, смысл задаёт само расширение. '
    . 'Например, у Pages «уровень 1» = доступ к скрытым/приватным категориям, '
    . 'у Market «уровень 1» = возможность публиковать товары. '
    . 'Конкретика прописывается в <code>cot_auth()</code> вызовах внутри расширения. '
    . 'В стандартном режиме показан только <b>1</b>; чтобы увидеть 2–5, '
    . 'нажмите кнопку <b>«Подробнее»</b> внизу формы.<br>'
    . '<b>A (Admin)</b> — право администрировать объект: удалять чужие записи, '
    . 'модерировать, менять настройки, входить в админ-модуль. '
    . '<span class="text-danger">Давать только модераторам и админам</span> — '
    . 'A открывает в том числе потенциально разрушительные операции.<br><br>'

    . '<strong>ПРЕДУСТАНОВЛЕННЫЕ ГРУППЫ И «ЗАМОРОЗКА»</strong><br>'
    . 'При установке ядро жёстко фиксирует часть прав через <code>auth_rights_lock</code>:<br>'
    . '• группа <b>Гости (1)</b> — R=да, W/A=нет. Снять R у гостей нельзя.<br>'
    . '• группа <b>Забаненные (3)</b> — всё зафиксировано в 0, изменить нельзя.<br>'
    . '• группа <b>Администраторы (5)</b> — все права зафиксированы в 1 (255). '
    . 'Их нельзя снять даже у себя — защита от случайной потери доступа.<br>'
    . 'Замки снимаются только правкой БД вручную, и делать это стоит '
    . 'с полным пониманием.<br><br>'

    . '<strong>«СКОПИРОВАТЬ ПРАВА ИЗ» (вверху формы)</strong><br>'
    . 'Работает только для групп с <code>id &gt; 5</code>. '
    . 'Поставьте галочку, выберите группу-донор, нажмите «Обновить» — '
    . 'все текущие права <b>удаляются</b> и заменяются правами донора. '
    . '<span class="text-danger">Необратимо.</span> '
    . 'Перед операцией сохраните текущий набор прав скриншотом или '
    . 'резервной копией БД — восстановить ручной набор потом долго.<br><br>'

    . '<strong>«ПОДРОБНЕЕ» / РАСШИРЕННЫЙ РЕЖИМ</strong><br>'
    . 'Кнопка внизу переключает показ уровней 2–5. Сами права не меняются, '
    . 'меняется только то, что видно в матрице. '
    . 'Если уровни 2–5 были выставлены и вы сохраняете форму в обычном режиме — '
    . 'они <b>не потеряются</b>: движок сохраняет их через скрытые поля '
    . '(<code>ADMIN_RIGHTS_ROW_PRESERVE</code> в шаблоне).<br><br>'

    . '<strong>ССЫЛКИ «ПРАВА» И «ОТКРЫТЬ» В СТРОКЕ</strong><br>'
    . '• <b>Права</b> — детальный редактор прав на конкретный объект '
    . '(<code>admin?m=rightsbyitem&ic=…&io=…</code>): показывает маски всех групп '
    . 'по этому объекту сразу, позволяет сравнивать.<br>'
    . '• <b>Открыть</b> — переход в редактирование самого объекта '
    . '(модуля, плагина или категории), к которому относятся права.<br><br>'

    . '<strong>ПРАКТИКА</strong><br>'
    . '• Сначала настройте права на <b>категории структуры</b> (нижние блоки), '
    . 'потом на модуль целиком (верхний блок). Права на категорию приоритетнее.<br>'
    . '• Гостям — только R и только там, где действительно открытый контент. '
    . 'W и A гостям не давайте никогда.<br>'
    . '• Забаненные — всё в 0. Если забаненный видит хоть что-то, '
    . 'это баг в конкретном расширении, а не в правах.<br>'
    . '• Пользовательские уровни (1–5) выдавайте не «на всякий случай», '
    . 'а с конкретной целью — иначе ими будут пользоваться неожиданные расширения.<br>'
    . '• <span class="text-danger">После любого изменения — очистите кэш</span> '
    . '(<code>Админка → Кэш</code>): права кэшируются в <code>cot_auth</code>, '
    . 'без сброса изменения не подхватятся.<br>'
    . '• Проверяйте изменения от лица реального пользователя группы '
    . '(через отладку или отдельного тестового аккаунта) — '
    . 'матрица показывает задуманное, а не фактическое поведение расширения.<br>'
    . '<span class="text-danger">Перед массовыми правками прав — резервная копия БД.</span>';


$L['cotcp_admhelp_rightsbyitem'] = ''
    . '<strong>Права по объекту</strong> — матрица доступа к <b>одному</b> объекту '
    . '(ядро, модуль, плагин или категория структуры) сразу для всех '
    . 'пользовательских групп с <code>grp_skiprights = 0</code>. '
    . 'В отличие от <code>admin?m=rights&g=N</code> (там одна группа и много объектов), '
    . 'здесь — один объект и много групп. Так удобно сверять, кто что видит и делает '
    . 'в конкретном модуле или категории.<br><br>'

    . '<strong>ЗАГОЛОВОК И КАРТОЧКА</strong><br>'
    . 'Заголовок страницы — <code>{ADMIN_RIGHTSBYITEM_TITLE}</code>. '
    . 'Он собирается из типа объекта:<br>'
    . '• <b>Core</b> — <code>admin</code>, <code>message</code>, <code>structure</code>. '
    . 'Ссылка «Редактировать» ведёт на корень соответствующего раздела.<br>'
    . '• <b>Module</b> (io=<code>a</code>) — верхнеуровневые права модуля целиком.<br>'
    . '• <b>Structure</b> (io=<code>&lt;код категории&gt;</code>) — права именно на эту '
    . 'категорию; такие права приоритетнее прав модуля целиком.<br>'
    . '• <b>Plugin</b> (ic=<code>plug</code>) — права плагина; io — код плагина.<br>'
    . 'Карточка под заголовком (если размещена в шаблоне) показывает '
    . '<code>{ADMIN_RIGHTSBYITEM_OBJECT_TYPE_LABEL}</code>, код объекта, '
    . 'путь категории (<code>tpath</code>), описание, число групп с записью, '
    . 'с правом R / W / A, зафиксированных, и последнего изменившего.<br><br>'

    . '<strong>КАК ЧИТАТЬ МАТРИЦУ</strong><br>'
    . 'Строка = группа пользователей.<br>'
    . 'Столбцы = отдельные права (R, W, 1–5, A), каждое — независимый бит маски.<br>'
    . '<b>Чекбокс</b> — право можно менять. '
    . '<b>Замок</b> — право зафиксировано (<code>auth_rights_lock</code>): '
    . 'чекбокса нет, значение меняется только SQL-правкой или переустановкой '
    . 'расширения.<br><br>'

    . '<strong>БИТЫ ПРАВ</strong><br>'
    . '<code>R</code> = 1 — чтение<br>'
    . '<code>W</code> = 2 — запись<br>'
    . '<code>1</code> = 4 — пользовательский уровень 1<br>'
    . '<code>2</code> = 8 — уровень 2 (расширенный режим)<br>'
    . '<code>3</code> = 16 — уровень 3 (расширенный)<br>'
    . '<code>4</code> = 32 — уровень 4 (расширенный)<br>'
    . '<code>5</code> = 64 — уровень 5 (расширенный)<br>'
    . '<code>A</code> = 128 — администрирование объекта<br>'
    . 'Маска складывается: R+W+A = <code>131</code>. Именно число хранится '
    . 'в <code>' . Cot::$db_x . 'auth.auth_rights</code>.<br><br>'

    . '<strong>ЧТО ЗНАЧИТ КАЖДОЕ ПРАВО</strong><br>'
    . '<b>R</b> — можно открыть и читать. Без R пользователь не увидит объект '
    . 'даже в списках.<br>'
    . '<b>W</b> — можно создавать/изменять. Обычно парой с R.<br>'
    . '<b>Уровни 1–5</b> — смысл задаёт само расширение. У Pages уровень 1 = '
    . '«Download» (скачивание вложений), у Market уровень 1 = публикация товаров. '
    . 'В обычном режиме видно только <b>1</b>, остальные — по кнопке '
    . '«Расширенный режим».<br>'
    . '<b>A</b> — администрирование: удаление чужих записей, модерирование, '
    . 'настройки, вход в админ-модуль. <span class="text-danger">Давать только '
    . 'модераторам и админам.</span><br><br>'

    . '<strong>ОСОБЕННОСТЬ СТРАНИЦЫ PAGES (ic=page)</strong><br>'
    . 'У модуля Pages бит <b>1</b> подписан «Download» (скачивание вложений) и '
    . 'показывается <b>всегда</b>, даже без «Расширенного режима» — '
    . 'потому что это ключевая часть логики модуля. У всех остальных '
    . 'модулей бит 1 остаётся «пользовательским уровнем 1» и виден только '
    . 'в расширенном режиме.<br><br>'

    . '<strong>СИСТЕМНЫЕ ГРУППЫ И ЗАМКИ</strong><br>'
    . 'Часть прав для групп 1–5 (Гости, Неактивные, Забаненные, Участники, '
    . 'Администраторы) зафиксирована при установке:<br>'
    . '• Гости: R=да, W/A=нет — снять R нельзя.<br>'
    . '• Забаненные: всё в 0, изменения невозможны.<br>'
    . '• Администраторы: все права в 1 (255), снять нельзя.<br>'
    . 'Такие значения помечены «замком» и правятся только вручную в БД.<br><br>'

    . '<strong>«РАСШИРЕННЫЙ РЕЖИМ»</strong><br>'
    . 'Ссылка внизу формы переключает показ битов 2–5. Сами права при этом '
    . 'не меняются — меняется только видимость. Если уровни 2–5 были '
    . 'выставлены и вы сохраняете в обычном режиме, они <b>не теряются</b> — '
    . 'движок сохраняет их через скрытые поля '
    . '(<code>ADMIN_RIGHTSBYITEM_ROW_PRESERVE</code>).<br><br>'

    . '<strong>КНОПКИ «ОТКРЫТЬ» И «ПРАВА» В СТРОКЕ</strong><br>'
    . '• <b>Открыть</b> — публичная страница группы '
    . '(<code>users?g=&lt;id&gt;</code>) со списком её участников.<br>'
    . '• <b>Права</b> — переход в общий редактор прав этой группы '
    . '(<code>admin?m=rights&g=&lt;id&gt;</code>), где можно править '
    . 'все объекты сразу, а не только текущий.<br><br>'

    . '<strong>СОХРАНЕНИЕ</strong><br>'
    . 'Изменения в форме применяются только после кнопки <b>«Обновить»</b> '
    . 'внизу страницы. Переключение галочек в матрице — ещё не сохранение. '
    . 'После успешного сохранения PHP:<br>'
    . '• пересобирает таблицу <code>auth</code> (<code>cot_auth_reorder</code>);<br>'
    . '• сбрасывает кэш прав всех пользователей (<code>cot_auth_clear</code>);<br>'
    . '• пишет запись в лог (<code>cot_log</code>).<br>'
    . '<span class="text-danger">Если после сохранения изменения «не видны» на сайте — '
    . 'очистите кэш в «Админка → Кэш».</span><br><br>'

    . '<strong>ПРАКТИКА</strong><br>'
    . '• Настраивайте права на <b>категорию</b>, если нужны исключения для '
    . 'нескольких страниц внутри модуля, и на <b>модуль целиком</b> (io=a) — '
    . 'для общих правил.<br>'
    . '• Гостям — только R.<br>'
    . '• Перед массовыми правками — резервная копия БД и скриншот матрицы.<br>'
    . '• Проверяйте итог от лица тестового пользователя — матрица показывает '
    . 'задумку, а фактическое поведение зависит от того, как расширение '
    . 'вызывает <code>cot_auth()</code>.';
	

/* ============================================================
 * 🔺 КОНТЕКСТНАЯ СПРАВКА ДЛЯ АДМИНКИ (по m и s)
 * ------------------------------------------------------------
 * КОНЕЦ
 * ПЕРЕХВАТ ВЫВОДА СПРАВКИ 
 * ============================================================ */
 

$L['cotcp_admhelp_config_module_market']     = ''
    . 'Справка по модулю «Market PRO» вынесена в отдельные страницы: <br>'
    . 'Подробнее можно узнать из ссылок в статье '
    . '<a target="_blank" href="https://abuyfile.com/ru/usersblog/market-pro-obzor">'
    . '<strong>Документация и обзор модуля</strong></a>';


/* ============================================================================
 * ============================================================================
 * СЕКЦИЯ 6. ЭЛЕМЕНТЫ ИНТЕРФЕЙСА
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * ADMIN MISC HELPERS
 * (часть про UI; часть про ядро — в секции 1, про модули — в секции 2,
 *  про плагины — в секции 3)
 * ============================================================ */

$L['cotcp_apply_changes_tooltip']       = 'Применить внесенные правки';
$L['cotcp_apply_changes_title']         = 'Применить';
$L['cotcp_config_title']                = ''
    . 'Настроки ядра системы, модулей и плагинов';
$L['cotcp_ext_title']                   = ''
    . 'Инструменты расширения функционала сайта. '
    . 'Управление модулями и плагинами';

$L['cotcp_magic_menu']                  = '«Волшебное» меню';
$L['cotcp_Activityfor']                 = 'Активность за';
$L['cotcp_Ask_Engine_community_forum']  = 'Задать вопрос на форуме сообщества';
$L['cotcp_helpme_title_adm']            = 'Мне нужна помощь';


/* ============================================================
 * HEADER.TPL — Мега-меню «Ещё»
 * ============================================================ */
$L['cotcp_nav_more_btn'] = '«Ещё»';


/* ============================================================
 * MEGA MENU — заголовки колонок
 * ============================================================ */

$L['cotcp_mega_col_frequent_title'] = 'Часто используемое';
$L['cotcp_mega_col_content_title']  = 'Управление контентом';
$L['cotcp_mega_col_tools_title']    = 'Дополнительные инструменты';


/* ============================================================
 * MEGA MENU — aside (из блока MEGA MENU — пункты меню)
 * ============================================================ */

$L['cotcp_aside_badge'] = '«Рекомендуем» — плашка';
$L['cotcp_aside_title'] = '«Популярное прямо сейчас»';
$L['cotcp_aside_text']  = ''
    . 'Короткий текст-приглашение — 1–2 строки про раздел, '
    . 'на который ведёт кнопка ниже.';
$L['cotcp_aside_btn']   = 'Открыть';


/* ============================================================
 * HEADER.TPL — Служебные строки интерфейса
 * (часть про UI; прочие ключи — в секции 3)
 * ============================================================ */

$L['cotcp_darkMode']  = 'Ночной режим';
$L['cotcp_lightMode'] = 'Светлый режим';

$L['cotcp_select_filter_options']           = 'Выбрать фильтр';
$L['cotcp_select_filter_sorting_direction'] = 'Направление';

$L['cotcp_path_current_tpl']  = 'Путь текущего шаблона';
$L['cotcp_out_notice_title']  = 'Уведомления системы';

$L['cotcp_check_update']       = 'Проверить обновления';
$L['cotcp_bag_report']         = 'Ошибки и вопросы';
$L['cotcp_info_and_support']   = 'Справка и поддержка';
$L['cotcp_official_resources'] = 'Cotonti: официальные ресурсы';

$L['cotcp_go_to_frontend']    = ''
    . 'Перейти на фронтед, в пользовательскую часть сайта';
$L['cotcp_maincontrol_title'] = ''
    . 'Главная страница панели управления и администрирования - закрытой части сайта';


/* ============================================================
 * FOOTER.TPL — Сайдбар: селектор панелей
 * ============================================================ */

$L['cotcp_tabPages']    = 'Страницы, статьи и новости';
$L['cotcp_tabPlgTolls'] = 'Инструменты и плагины';


/* ============================================================
 * FOOTER.TPL — Заглушка-модалка и «наверх»
 * ============================================================ */

$L['cotcp_blank_temporary_example_title'] = ''
    . '<i class="fa-regular fa-star fa-lg me-2"></i>'
    . 'Заготовка заголовок';

$L['cotcp_blank_temporary_example_desc'] = ''
    . '<i class="fa-solid fa-info-circle fa-xl me-3"></i>'
    . 'Описание как <span class="text-danger fw-semibold"> пример заготовки</span>. '
    . '<span class="text-primary fw-semibold">Пример</span> текстового контента '
    . '<span class="text-success fw-semibold">для дальнейшей </span> '
    . '<span class="text-warning fw-semibold">кастомизации</span> шаблона '
    . '<a href="https://github.com/webitproff/index36-cotonti-theme" target="_blank" '
    . 'title="Скачать шаблон Cotonti CMF бесплатно"><strong>"Index36"</strong></a>.'
    . '<hr class="my-2"> '
    . '<p><i class="fa-solid fa-edit fa-xl me-3"></i> '
    . 'Редактировать шаблон вы можете на свое усмотрение и как вам угодно. '
    . 'Если у вас на это нет времени или недостаточно знаний - '
    . 'вы всегда можете заказать адаптацию шаблона сайта написав мне по контактам на '
    . '<a href="https://github.com/webitproff" target="_blank" class="fw-bold" '
    . 'title="контакты разработчика на GitHub">GitHub</a> или '
    . '<a href="https://abuyfile.com/ru/users/webitproff" class="fw-bold link-success" '
    . 'title="контакты разработчика">в личные сообщения на публичной странице</a> '
    . 'сайта маркетплейса цифровых товаров</p>';

$L['cotcp_BackToTop'] = 'Вернуться наверх';


/* ============================================================
 * FOOTER.TPL — Подвал: информация о движке
 * ============================================================ */

$L['cotcp_footer_engine']              = 'Движок сайта';
$L['cotcp_footer_cotonti']             = 'Cotonti';
$L['cotcp_footer_cotonti_tooltip']     = ''
    . 'Cotonti - это современный PHP Фреймворк для веб-разработки гибких CMS, '
    . 'от визиток до порталов.';
$L['cotcp_footer_core_version']        = 'Версия ядра';
$L['cotcp_footer_db_version']          = 'Версия БД';
$L['cotcp_footer_php_version']         = 'Версия PHP';
$L['cotcp_footer_legacy_mode']         = 'Режим совместимости "legacyMode"';
$L['cotcp_footer_download_index36']    = ''
    . 'Шаблон сайта <strong>«Index36»</strong> скачать бесплатно';
$L['cotcp_footer_download_index36_title'] = 'Шаблон сайта «Index36» скачать бесплатно';


/* ============================================================
 * EXTRAFIELDS — ссылка на внешнюю справку (из блока EXTRAFIELDS (admin page))
 * ============================================================ */

$L['cotcp_external_help_link']      = 'Справка';
$L['cotcp_external_help_link_hint'] = ''
    . 'Документация по внешней ссылке. откроется в новой вкладке';


/* ============================================================
 * ADDITIONAL / MISC / INFO
 * (часть про UI; часть про плагины — в секции 3, спец-ключи — в секции 7)
 * ============================================================ */

$L['cotcp_Addition_Other']          = 'Дополнительно';
$L['cotcp_Info']                    = 'Информация';
$L['cotcp_Engine']                  = 'Cotonti';


/* ============================================================
 * COTONTI: ОФИЦИАЛЬНЫЕ РЕСУРСЫ
 * (переопределения ядра и навигации мега-меню)
 * ============================================================ */

$L['cotcp_Find_out_more']    = 'Узнать больше на официальном сайте';
$L['cotcp_source_on_GitHub'] = 'Исходный код на GitHub';
$L['cotcp_more_on_cotonti']  = 'Больше расширений на официальном сайте';


/* ============================================================================
 * ============================================================================
 * СЕКЦИЯ 7. ВСЁ ОСТАЛЬНОЕ
 * ============================================================================
 * ============================================================================ */


/* ============================================================
 * ADDITIONAL / MISC / INFO — спец-ключи и счётчики
 * ============================================================ */

$Ls['Hits']                         = 'просмотр,просмотра,просмотров';


/* ============================================================
 * COTONTI: ОФИЦИАЛЬНЫЕ РЕСУРСЫ
 * (переопределения ядра и навигации мега-меню)
 * ============================================================ */

$L['Home']                       = 'Главная';
$L['news_and_events']            = 'Главная: Новости и события';
$L['News']                       = 'Новости';
$L['Benefits']                   = 'Преимущества';
$L['Credits']                    = 'Благодарности';
$L['files_updates_settings']     = 'Файлы: Обновления и настройка';
$L['Main_files']                 = 'Основные файлы';
$L['Extensions']                 = 'Расширения';
$L['Themes']                     = 'Темы';
$L['Locales']                    = 'Локализации';
$L['Addons']                     = 'Дополнения';
$L['community_and_contributors'] = 'Сообщество и Участники';
$L['Forums']                     = 'Форумы';
$L['Facebook']                   = 'Facebook';
$L['Twitter']                    = 'Twitter';
$L['Active_contributors']        = 'Активные участники';
$L['Showcase']                   = 'Витрина';
$L['code_frontier']              = 'Код На передовой';
$L['Roadmap']                    = 'Дорожная карта';
$L['Commits']                    = 'Изменения';
$L['Issues']                     = 'Заявки';
$L['Source_code']                = 'Исходный код';
$L['Contributors']               = 'Разработчики';
$L['TPL_tags']                   = 'TPL Tags';
$L['Code_reference']             = 'Code reference';