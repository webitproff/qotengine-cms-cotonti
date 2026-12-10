<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.list.main
[END_COT_EXT]
==================== */

/**
 * Seo Page Pro plug for CMF Cotonti v.1.0+, PHP v.8.5+, MySQL v.8.4
 * Purpose: Open Graph, Twitter Card и JSON-LD (CollectionPage + BreadcrumbList) для СПИСКА страниц категории.
 * Notes: Page module, modules/page/page.list.php. Хук page.list.main выполняется ДО header.php, когда уже известны
 *        $c (код категории), $cat (запись структуры), $catpatharray (путь категории), Cot::$out['desc'],
 *        Cot::$out['subtitle'] и Cot::$out['canonical_uri'] (с номером страницы пагинации). Строки списка к этому
 *        моменту ещё не выбраны ($sqllist_rowset заполняется позже), поэтому картинку категории плагин
 *        получает собственным запросом (см. seopagepro_category_image()).
 *        Служебные списки all / system / unvalidated / saved_drafts пропускаются (это не публичные страницы).
 * Filename: seopagepro.page.list.main.php
 * @package SeoPagePro
 * @version 3.3.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 */

// === Секция 1: защита от прямого доступа ===
defined('COT_CODE') or die('Wrong URL');

// === Секция 2: зависимости ===
require_once cot_incfile('seopagepro', 'plug');

global $c, $cat, $catpatharray;

// === Секция 3: только публичная категория, существующая в структуре page ===
if (
    is_string($c ?? null)
    && $c !== ''
    && !in_array($c, ['all', 'system', 'unvalidated', 'saved_drafts'], true)
    && isset(Cot::$structure['page'][$c])
    && isset($cat) && is_array($cat)
) {
    // Заголовок (с учётом i18n), описание, канонический URL, крошки, картинка категории
    $seopagepro_cd = seopagepro_category_data($c, $cat, $catpatharray ?? null);
    $seopagepro_base = seopagepro_base_url();
    $seopagepro_img = $seopagepro_cd['image'];
    $seopagepro_site = seopagepro_text((string) (Cot::$cfg['maintitle'] ?? ''));

    // === Секция 4: description для <meta name="description"> ===
    // page.list.php сам кладёт Cot::$out['desc'] в шапку; приводим его к чистому тексту до 160 символов.
    // По правилу ядра значение уже должно быть экранировано, поэтому экранируем один раз здесь.
    Cot::$out['desc'] = seopagepro_e($seopagepro_cd['description']);

    // === Секция 5: Open Graph и Twitter Card ===
    $seopagepro_meta = '';
    $seopagepro_meta .= seopagepro_meta('property', 'og:title', $seopagepro_cd['title']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:description', $seopagepro_cd['description']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:type', 'website');
    $seopagepro_meta .= seopagepro_meta('property', 'og:url', $seopagepro_cd['url']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:image', $seopagepro_img['url']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:type', $seopagepro_img['mime']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:width', $seopagepro_img['w'] > 0 ? (string) $seopagepro_img['w'] : '');
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:height', $seopagepro_img['h'] > 0 ? (string) $seopagepro_img['h'] : '');
    $seopagepro_alt = $seopagepro_img['alt'] !== '' ? $seopagepro_img['alt'] : $seopagepro_cd['title'];
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:alt', $seopagepro_alt);
    $seopagepro_meta .= seopagepro_meta('property', 'og:site_name', $seopagepro_site);
    $seopagepro_meta .= seopagepro_meta('property', 'og:locale', $seopagepro_cd['locale_og']);
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:card', 'summary_large_image');
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:title', $seopagepro_cd['title']);
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:description', $seopagepro_cd['description']);
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:image', $seopagepro_img['url']);
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:image:alt', $seopagepro_alt);

    // === Секция 6: JSON-LD BreadcrumbList: Главная -> (родительские категории) -> категория ===
    $seopagepro_items = [[
        '@type' => 'ListItem',
        'position' => 1,
        'name' => seopagepro_text((string) (Cot::$L['Home'] ?? 'Home')),
        'item' => $seopagepro_base,
    ]];
    foreach ($seopagepro_cd['crumbs'] as $seopagepro_crumb) {
        $seopagepro_items[] = [
            '@type' => 'ListItem',
            'position' => count($seopagepro_items) + 1,
            'name' => $seopagepro_crumb['name'],
            'item' => $seopagepro_crumb['url'],
        ];
    }
    $seopagepro_ld = seopagepro_ldjson_script([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $seopagepro_items,
    ]);

    // === Секция 7: JSON-LD CollectionPage (страница-подборка статей категории) ===
    $seopagepro_image_ld = ['@type' => 'ImageObject', 'url' => $seopagepro_img['url']];
    if ($seopagepro_img['w'] > 0 && $seopagepro_img['h'] > 0) {
        $seopagepro_image_ld['width'] = $seopagepro_img['w'];
        $seopagepro_image_ld['height'] = $seopagepro_img['h'];
    }
    $seopagepro_collection = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => $seopagepro_cd['title'],
        'description' => $seopagepro_cd['description'],
        'url' => $seopagepro_cd['url'],
        'inLanguage' => $seopagepro_cd['locale_lang'],
        'primaryImageOfPage' => $seopagepro_image_ld,
        'isPartOf' => ['@type' => 'WebSite', 'name' => $seopagepro_site, 'url' => $seopagepro_base],
    ];
    $seopagepro_collection = array_filter(
        $seopagepro_collection,
        static fn($v): bool => !($v === '' || $v === [] || $v === null)
    );
    $seopagepro_ld .= seopagepro_ldjson_script($seopagepro_collection);

    // === Секция 8: вывод в шапку (header.tpl выводит Cot::$out['meta'] и Cot::$out['head']) ===
    Cot::$out['meta'] = (string) (Cot::$out['meta'] ?? '') . $seopagepro_meta;
    Cot::$out['head'] = (string) (Cot::$out['head'] ?? '') . $seopagepro_ld;
}
