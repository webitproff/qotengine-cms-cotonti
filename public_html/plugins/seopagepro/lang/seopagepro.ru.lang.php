<?php
/**
 * Russian Language File for SeoPagePro plugin for CMF Cotonti v.1.0+, PHP v.8.5+, MySQL v.8.4
 * Filename: seopagepro.ru.lang.php
 * Purpose: Russian localization. Defines strings.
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
$L['cfg_seopagepro_type_og'] = 'Тип контента для Open Graph';
$L['cfg_seopagepro_type_og_hint'] = 'только для показа в разметке Open Graph (og:type)';

$L['cfg_seopagepro_type_ldjson'] = 'Тип контента для Schema.org';
$L['cfg_seopagepro_type_ldjson_hint'] = 'только для показа в разметке JSON-LD (@type)';

$L['cfg_nonlogo'] = 'Логотип сайта (publisher.logo)';
$L['cfg_nonlogo_hint'] = 'путь без домена, например plugins/seopagepro/img/logo.webp';

$L['cfg_nonimage'] = 'Картинка по умолчанию';
$L['cfg_nonimage_hint'] = 'путь без домена. Используется, если у страницы нет картинки нужного типа в pageimages';

$L['cfg_maxrelated'] = 'Максимум связанных публикаций';
$L['cfg_maxrelated_hint'] = 'в карточке страницы будут показаны другие страницы этой же категории, 0 = не показывать';

$L['cfg_image_type'] = 'Тип картинки из pageimages';
$L['cfg_image_type_hint'] = 'код типа (по умолчанию cover). Берётся для og:image, twitter:image и JSON-LD';

$L['cfg_ldjson_desc_max'] = 'Длина description в JSON-LD';
$L['cfg_ldjson_desc_max_hint'] = 'символов; описание режется по границе слова';

$L['cfg_catimage_latest'] = 'Категории: картинка из последней страницы';
$L['cfg_catimage_latest_hint'] = 'включено - og:image списка категории берётся из cover самой свежей страницы категории (после файла inc/seopagepro.categories.php)';

$L['cfg_catimage'] = 'Картинка для списков категорий';
$L['cfg_catimage_hint'] = 'путь без домена; пусто = картинка по умолчанию';

/**
 * Plugin Info
 */
$L['info_name'] = 'Seo Page Pro';
$L['info_desc'] = 'SEO-возможности модуля Page: мета-описание, Open Graph, Twitter Card, JSON-LD Schema.org (BlogPosting и BreadcrumbList), время чтения и связанные публикации. Картинки берутся из плагина pageimages.';
$L['info_notes'] = '';

$L['seopagepro_related'] = 'Связанные публикации';
$L['seopagepro_read_time'] = 'минут чтения';
$L['seopagepro_unknown_author'] = 'Неизвестный автор';
