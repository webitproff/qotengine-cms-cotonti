<?php
/**
 * Russian Language File for Sitemap Users Plugin
 *
 * Все текстовые строки, используемые плагином в интерфейсе Cotonti:
 * - название и описание плагина (info_name, info_desc)
 * - настройки в админ-панели (cfg_…)
 * - подсказки к полям (cfg_…_hint)
 * - значения для выпадающих списков (cfg_…_params)
 *
 * Filename: plugins/sitemap_users/lang/sitemap_users.ru.lang.php
 *
 * Plugin URI:  https://abuyfile.com/ru/market/cotonti/plugs/sitemap-users-xml
 * Support:     https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:      https://github.com/webitproff/sitemap-users-xml-cotonti
 *
 * Date: Aug 5, 2026
 * @package sitemap_users
 * @version 1.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/sitemap-users-xml-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА)
// ========================
$L['info_name']  = 'Sitemap Users (карта профилей)';
$L['info_desc']  = 'Генерирует XML-карту сайта только для публичных страниц пользователей (профилей).';
$L['info_notes'] = 'После установки добавить/проверить правила в .htaccess и robots.txt. <strong>Подробности <a target="_blank" href="https://github.com/webitproff/sitemap-users-xml-cotonti/blob/main/README.md"> в документации README.md</a></strong>.';

// ========================
// ЗАГОЛОВКИ И ОПИСАНИЯ (где те же значения, вытягиваются другими ключами)
// ========================
$L['sitemap_users_title']       = $L['info_name'];
$L['sitemap_users_desc']        = $L['info_desc'];

// ========================
// ЧАСТОТЫ ОБНОВЛЕНИЯ (ОБЩИЕ)
// ========================
$sitemap_users_freqs = [
    'default' => 'По умолчанию',
    'always'  => 'Всегда',
    'hourly'  => 'Ежечасно',
    'daily'   => 'Ежедневно',
    'weekly'  => 'Еженедельно',
    'monthly' => 'Ежемесячно',
    'yearly'  => 'Ежегодно',
    'never'   => 'Никогда',
];

// ========================
// НАСТРОЙКИ ПЛАГИНА (АДМИНКА)
// ========================

// --- Кеш и частота по умолчанию ---
$L['cfg_cache_ttl']          = 'Время жизни кеша (секунд)';
$L['cfg_cache_ttl_hint']     = 'Через сколько секунд карта будет пересоздана при обращении.';
$L['cfg_freq']               = 'Частота изменения по умолчанию';
$L['cfg_freq_params']        = $sitemap_users_freqs;
$L['cfg_prio']               = 'Приоритет по умолчанию';

// --- Максимальное количество ссылок в одном файле ---
$L['cfg_perpage']            = 'Макс. ссылок на часть карты';
$L['cfg_perpage_hint']       = 'Если пользователей больше, карта разбивается на несколько файлов (sitemap index).';

// --- Красивые URL ---
$L['cfg_use_pretty_urls']    = 'Использовать красивые URL для карты сайта';
$L['cfg_use_pretty_urls_hint'] = 'Если включено, адреса карт будут вида /sitemap-users.xml и /sitemap-users-index.xml. Иначе – прямые ссылки с index.php.';

// --- Настройки для пользователей ---
$L['cfg_usersSep']           = 'Пользователи';
$L['cfg_users']              = 'Включить профили пользователей';
$L['cfg_users_hint']         = 'Добавлять ссылки на публичные страницы пользователей в карту сайта.';
$L['cfg_users_freq']         = 'Частота изменения профилей';
$L['cfg_users_freq_params']  = $sitemap_users_freqs;
$L['cfg_users_prio']         = 'Приоритет страниц пользователей';