<?php
/**
 * Ukrainian Language File for SeoPagePro plugin for CMF Cotonti v.1.0+, PHP v.8.5+, MySQL v.8.4
 * Filename: seopagepro.ua.lang.php
 * Purpose: Ukrainian localization. Defines strings.
 * Date: Dec 8th, 2026
 * @package SeoPagePro
 * @version 3.3.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

/**
 * Plugin Config
 */
$L['cfg_seopagepro_type_og'] = 'Тип контенту для Open Graph';
$L['cfg_seopagepro_type_og_hint'] = 'лише для розмітки Open Graph (og:type)';

$L['cfg_seopagepro_type_ldjson'] = 'Тип контенту для Schema.org';
$L['cfg_seopagepro_type_ldjson_hint'] = 'лише для розмітки JSON-LD (@type)';

$L['cfg_nonlogo'] = 'Логотип сайту (publisher.logo)';
$L['cfg_nonlogo_hint'] = 'шлях без домену, наприклад plugins/seopagepro/img/logo.webp';

$L['cfg_nonimage'] = 'Зображення за замовчуванням';
$L['cfg_nonimage_hint'] = 'шлях без домену. Використовується, якщо в сторінки немає зображення потрібного типу в pageimages';

$L['cfg_maxrelated'] = 'Максимум пов’язаних публікацій';
$L['cfg_maxrelated_hint'] = 'на сторінці показуються інші сторінки цієї ж категорії, 0 = не показувати';

$L['cfg_image_type'] = 'Тип зображення з pageimages';
$L['cfg_image_type_hint'] = 'код типу (за замовчуванням cover). Береться для og:image, twitter:image та JSON-LD';

$L['cfg_ldjson_desc_max'] = 'Довжина description у JSON-LD';
$L['cfg_ldjson_desc_max_hint'] = 'символів; опис обрізається по межі слова';

$L['cfg_catimage_latest'] = 'Категорії: зображення з останньої сторінки';
$L['cfg_catimage_latest_hint'] = 'увімкнено - og:image списку категорії береться з cover найсвіжішої сторінки категорії (після файла inc/seopagepro.categories.php)';

$L['cfg_catimage'] = 'Зображення для списків категорій';
$L['cfg_catimage_hint'] = 'шлях без домену; порожньо = зображення за замовчуванням';

/**
 * Plugin Info
 */
$L['info_name'] = 'Seo Page Pro';
$L['info_desc'] = 'SEO-можливості модуля Page: мета-опис, Open Graph, Twitter Card, JSON-LD Schema.org (BlogPosting та BreadcrumbList), час читання та пов’язані публікації. Зображення беруться з плагіна pageimages.';
$L['info_notes'] = '';

$L['seopagepro_related'] = 'Пов’язані публікації';
$L['seopagepro_read_time'] = 'хв читання';
$L['seopagepro_unknown_author'] = 'Невідомий автор';
