<?php
/**
 * Russian Language File for Sitemap Market Plugin
 *
 * Все текстовые строки, используемые плагином в интерфейсе Cotonti:
 * - название и описание плагина (info_name, info_desc)
 * - настройки в админ-панели (cfg_…)
 * - подсказки к полям (cfg_…_hint)
 * - значения для выпадающих списков (cfg_…_params)
 *
 * Filename: plugins/sitemap_market/lang/sitemap_market.ru.lang.php
 *
 * Plugin URI:  https://abuyfile.com/ru/market/cotonti/plugs/sitemap-market-xml-i18n
 * Source:      https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 *
 * Date: Aug 5, 2026
 * @package sitemap_market
 * @version 1.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА)
// ========================
$L['info_name']  = 'Sitemap Market (мультиязычная карта товаров)';
$L['info_desc']  = 'Генерирует XML-карту сайта только для товаров модуля Market с поддержкой разных языков.';
$L['info_notes'] = 'After installation, add/check the rules in .htaccess and robots.txt. <strong>Details <a target="_blank" href="https://github.com/webitproff/sitemap-market-xml-i18n-cotonti/blob/main/README.md">in the README.md documentation</a></strong>.';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['sitemap_market_title']       = $L['info_name'];
$L['sitemap_market_desc']        = $L['info_desc'];


// ========================
// ЧАСТОТЫ ОБНОВЛЕНИЯ (ОБЩИЕ)
// ========================
$sitemap_freqs = [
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
$L['cfg_freq_params']        = $sitemap_freqs;
$L['cfg_prio']               = 'Приоритет по умолчанию';

// --- Максимальное количество ссылок в одном файле ---
$L['cfg_perpage']            = 'Макс. ссылок на часть карты';
$L['cfg_perpage_hint']       = 'Если товаров больше, карта разбивается на несколько файлов.';

// --- Языки ---
$L['cfg_languages']          = 'Языки (через запятую)';
$L['cfg_languages_hint']     = 'Например: en,ru,pl,ua. Оставьте пустым – используются все активные языки из конфигурации сайта.';
$L['cfg_default_lang']       = 'Язык по умолчанию (без префикса)';
$L['cfg_default_lang_hint']  = 'Для этого языка карта будет доступна по адресу /sitemap-market.xml без указания языкового префикса.';

// --- Красивые URL ---
$L['cfg_use_pretty_urls']    = 'Использовать красивые URL для карт сайта';
$L['cfg_use_pretty_urls_hint'] = 'Если включено, адреса карт будут вида /sitemap-market.xml и /en/sitemap-market.xml. Иначе – прямые ссылки с index.php.';

// --- Настройки для товаров ---
$L['cfg_marketCategoryPagination']     = 'Включить пагинацию категорий';
$L['cfg_marketCategoryPagination_hint'] = 'Добавлять в карту страницы категорий с параметром ?d=2, ?d=3 и т.д.';
$L['cfg_market_freq']                  = 'Частота изменения товаров';
$L['cfg_market_freq_params']           = $sitemap_freqs;
$L['cfg_market_prio']                  = 'Приоритет товаров';