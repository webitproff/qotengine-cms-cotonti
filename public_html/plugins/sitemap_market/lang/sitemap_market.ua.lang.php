<?php
/**
 * Ukrainian Language File for Sitemap Market Plugin
 *
 * Всі текстові рядки, що використовуються плагіном в інтерфейсі Cotonti:
 * - назва та опис плагіна (info_name, info_desc)
 * - налаштування в адмін-панелі (cfg_…)
 * - підказки до полів (cfg_…_hint)
 * - значення для випадаючих списків (cfg_…_params)
 *
 * Filename: plugins/sitemap_market/lang/sitemap_market.ua.lang.php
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
// ІНФОРМАЦІЯ ПРО ПЛАГІН (АДМІНКА)
// ========================
$L['info_name']  = 'Sitemap Market (мультимовна карта товарів)';
$L['info_desc']  = 'Генерує XML-карту сайту лише для товарів модуля Market з підтримкою різних мов.';
$L['info_notes'] = 'After installation, add/check the rules in .htaccess and robots.txt. <strong>Details <a target="_blank" href="https://github.com/webitproff/sitemap-market-xml-i18n-cotonti/blob/main/README.md">in the README.md documentation</a></strong>.';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['sitemap_market_title']       = $L['info_name'];
$L['sitemap_market_desc']        = $L['info_desc'];

// ========================
// ЧАСТОТИ ОНОВЛЕННЯ (ЗАГАЛЬНІ)
// ========================
$sitemap_freqs = [
    'default' => 'За замовчуванням',
    'always'  => 'Завжди',
    'hourly'  => 'Щогодини',
    'daily'   => 'Щоденно',
    'weekly'  => 'Щотижня',
    'monthly' => 'Щомісяця',
    'yearly'  => 'Щороку',
    'never'   => 'Ніколи',
];

// ========================
// НАЛАШТУВАННЯ ПЛАГІНА (АДМІНКА)
// ========================

// --- Кеш та частота за замовчуванням ---
$L['cfg_cache_ttl']          = 'Час життя кешу (секунд)';
$L['cfg_cache_ttl_hint']     = 'Через скільки секунд карта буде перестворена при зверненні.';
$L['cfg_freq']               = 'Частота зміни за замовчуванням';
$L['cfg_freq_params']        = $sitemap_freqs;
$L['cfg_prio']               = 'Пріоритет за замовчуванням';

// --- Максимальна кількість посилань в одному файлі ---
$L['cfg_perpage']            = 'Макс. посилань на частину карти';
$L['cfg_perpage_hint']       = 'Якщо товарів більше, карта розбивається на кілька файлів.';

// --- Мови ---
$L['cfg_languages']          = 'Мови (через кому)';
$L['cfg_languages_hint']     = 'Наприклад: en,ru,pl,ua. Залиште порожнім – використовуються всі активні мови з конфігурації сайту.';
$L['cfg_default_lang']       = 'Мова за замовчуванням (без префікса)';
$L['cfg_default_lang_hint']  = 'Для цієї мови карта буде доступна за адресою /sitemap-market.xml без вказівки мовного префікса.';

// --- Гарні URL ---
$L['cfg_use_pretty_urls']    = 'Використовувати гарні URL для карт сайту';
$L['cfg_use_pretty_urls_hint'] = 'Якщо увімкнено, адреси карт будуть виду /sitemap-market.xml та /en/sitemap-market.xml. Інакше – прямі посилання з index.php.';

// --- Налаштування для товарів ---
$L['cfg_marketCategoryPagination']     = 'Включити пагінацію категорій';
$L['cfg_marketCategoryPagination_hint'] = 'Додавати до карти сторінки категорій з параметром ?d=2, ?d=3 тощо.';
$L['cfg_market_freq']                  = 'Частота зміни товарів';
$L['cfg_market_freq_params']           = $sitemap_freqs;
$L['cfg_market_prio']                  = 'Пріоритет товарів';