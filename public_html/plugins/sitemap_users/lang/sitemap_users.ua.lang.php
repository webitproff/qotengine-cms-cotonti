<?php
/**
 * Ukrainian Language File for Sitemap Users Plugin
 *
 * All text strings used by the plugin in the Cotonti interface:
 * - plugin info (info_name, info_desc)
 * - admin panel settings (cfg_…)
 * - field hints (cfg_…_hint)
 * - dropdown values (cfg_…_params)
 *
 * Filename: plugins/sitemap_users/lang/sitemap_users.ua.lang.php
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
// ІНФОРМАЦІЯ ПРО ПЛАГІН (АДМІНКА)
// ========================
$L['info_name']  = 'Sitemap Users (карта профілів)';
$L['info_desc']  = 'Генерує XML-карту сайту тільки для публічних сторінок користувачів (профілів).';
$L['info_notes'] = 'Після встановлення додайте/перевірте правила в .htaccess і robots.txt. <strong>Подробиці <a target="_blank" href="https://github.com/webitproff/sitemap-users-xml-cotonti/blob/main/README.md">у документації README.md</a></strong>.';

// ========================
// ЗАГОЛОВКИ ТА ОПИСИ (ті самі значення, підтягуються іншими ключами)
// ========================
$L['sitemap_users_title']       = $L['info_name'];
$L['sitemap_users_desc']        = $L['info_desc'];

// ========================
// ЧАСТОТИ ОНОВЛЕННЯ (ЗАГАЛЬНІ)
// ========================
$sitemap_users_freqs = [
    'default' => 'За замовчуванням',
    'always'  => 'Завжди',
    'hourly'  => 'Щогодини',
    'daily'   => 'Щодня',
    'weekly'  => 'Щотижня',
    'monthly' => 'Щомісяця',
    'yearly'  => 'Щороку',
    'never'   => 'Ніколи',
];

// ========================
// НАЛАШТУВАННЯ ПЛАГІНА (АДМІНКА)
// ========================

// --- Кеш і частота за замовчуванням ---
$L['cfg_cache_ttl']          = 'Час життя кешу (секунд)';
$L['cfg_cache_ttl_hint']     = 'Через скільки секунд карту буде перезгенеровано при зверненні.';
$L['cfg_freq']               = 'Частота змін за замовчуванням';
$L['cfg_freq_params']        = $sitemap_users_freqs;
$L['cfg_prio']               = 'Пріоритет за замовчуванням';

// --- Максимальна кількість посилань в одному файлі ---
$L['cfg_perpage']            = 'Макс. посилань на частину карти';
$L['cfg_perpage_hint']       = 'Якщо користувачів більше, карта розбивається на декілька файлів (sitemap index).';

// --- ЧПУ (зрозумілі URL) ---
$L['cfg_use_pretty_urls']    = 'Використовувати зрозумілі URL для карти сайту';
$L['cfg_use_pretty_urls_hint'] = 'Якщо увімкнено, адреси карт матимуть вигляд /sitemap-users.xml та /sitemap-users-index.xml. Інакше – прямі посилання з index.php.';

// --- Налаштування для користувачів ---
$L['cfg_usersSep']           = 'Користувачі';
$L['cfg_users']              = 'Увімкнути профілі користувачів';
$L['cfg_users_hint']         = 'Додавати посилання на публічні сторінки користувачів до карти сайту.';
$L['cfg_users_freq']         = 'Частота змін профілів';
$L['cfg_users_freq_params']  = $sitemap_users_freqs;
$L['cfg_users_prio']         = 'Пріоритет сторінок користувачів';