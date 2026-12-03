<?php
/**
 * English Language File for Sitemap Users Plugin
 *
 * All text strings used by the plugin in the Cotonti interface:
 * - plugin name and description (info_name, info_desc)
 * - admin settings (cfg_…)
 * - field hints (cfg_…_hint)
 * - dropdown values (cfg_…_params)
 *
 * Filename: plugins/sitemap_users/lang/sitemap_users.en.lang.php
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
// PLUGIN INFO (ADMIN PANEL)
// ========================
$L['info_name']  = 'Sitemap Users (profile map)';
$L['info_desc']  = 'Generates an XML sitemap only for public user pages (profiles).';
$L['info_notes'] = 'After installation, add/check the rules in .htaccess and robots.txt. <strong>Details <a target="_blank" href="https://github.com/webitproff/sitemap-users-xml-cotonti/blob/main/README.md">in the README.md documentation</a></strong>.';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['sitemap_users_title']       = $L['info_name'];
$L['sitemap_users_desc']        = $L['info_desc'];

// ========================
// CHANGE FREQUENCIES (COMMON)
// ========================
$sitemap_users_freqs = [
    'default' => 'Default',
    'always'  => 'Always',
    'hourly'  => 'Hourly',
    'daily'   => 'Daily',
    'weekly'  => 'Weekly',
    'monthly' => 'Monthly',
    'yearly'  => 'Yearly',
    'never'   => 'Never',
];

// ========================
// PLUGIN SETTINGS (ADMIN PANEL)
// ========================

// --- Cache and default frequency ---
$L['cfg_cache_ttl']          = 'Cache lifetime (seconds)';
$L['cfg_cache_ttl_hint']     = 'After how many seconds the sitemap will be regenerated upon request.';
$L['cfg_freq']               = 'Default change frequency';
$L['cfg_freq_params']        = $sitemap_users_freqs;
$L['cfg_prio']               = 'Default priority';

// --- Maximum number of links per file ---
$L['cfg_perpage']            = 'Max items per sitemap page';
$L['cfg_perpage_hint']       = 'If there are more users, the sitemap is split into multiple files (sitemap index).';

// --- Clean URLs ---
$L['cfg_use_pretty_urls']    = 'Use clean URLs for the sitemap';
$L['cfg_use_pretty_urls_hint'] = 'If enabled, sitemap addresses will look like /sitemap-users.xml and /sitemap-users-index.xml. Otherwise, direct links with index.php are used.';

// --- User settings ---
$L['cfg_usersSep']           = 'Users';
$L['cfg_users']              = 'Include user profiles';
$L['cfg_users_hint']         = 'Add links to public user pages in the sitemap.';
$L['cfg_users_freq']         = 'Profile change frequency';
$L['cfg_users_freq_params']  = $sitemap_users_freqs;
$L['cfg_users_prio']         = 'User page priority';