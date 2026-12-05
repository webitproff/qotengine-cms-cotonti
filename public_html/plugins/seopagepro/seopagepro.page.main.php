<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.main
[END_COT_EXT]
==================== */

/**
 * Seo Page Pro plug for CMF Cotonti v.1.0+, PHP v.8.5+, MySQL v.8.4
 * Purpose: Open Graph, Twitter Card и JSON-LD Schema.org (BreadcrumbList + BlogPosting) для страницы.
 * Notes: Page module. Хук выполняется в page.php ДО подключения header.php, поэтому разметка кладётся в
 *        Cot::$out['meta'] (мета-теги) и Cot::$out['head'] (скрипты JSON-LD), которые выводит header.tpl.
 *        Картинки только из плагина pageimages.
 * Filename: seopagepro.page.main.php
 * @package SeoPagePro
 * @version 3.2.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 */

// === Секция 1: защита от прямого доступа ===
defined('COT_CODE') or die('Wrong URL');

// === Секция 2: зависимости ===
require_once cot_incfile('seopagepro', 'plug');
require_once cot_langfile('seopagepro', 'plug');

global $pag;

// === Секция 3: разметка строится только если страница загружена ===
if (isset($pag) && is_array($pag) && !empty($pag['page_id'])) {
    // Все данные: перевод i18n, очищенные тексты, URL, картинка, автор, даты (считаются один раз за запрос)
    $seopagepro_d = seopagepro_page_data($pag);
    $seopagepro_base = seopagepro_base_url();
    $seopagepro_img = $seopagepro_d['image'];
    $seopagepro_og_type = seopagepro_og_type();
    $seopagepro_site = seopagepro_text((string) (Cot::$cfg['maintitle'] ?? ''));

    // === Секция 4: мета-теги Open Graph и Twitter Card ===
    $seopagepro_meta = '';
    $seopagepro_meta .= seopagepro_meta('property', 'og:title', $seopagepro_d['title']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:description', $seopagepro_d['description']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:type', $seopagepro_og_type);
    // og:url - абсолютный канонический адрес (домен + "/" + путь собирает один помощник)
    $seopagepro_meta .= seopagepro_meta('property', 'og:url', $seopagepro_d['url']);
    // og:image - cover из pageimages (иначе картинка по умолчанию), всегда абсолютный URL
    $seopagepro_meta .= seopagepro_meta('property', 'og:image', $seopagepro_img['url']);
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:type', $seopagepro_img['mime']);
    // размеры выводятся только если они реально известны (у pageimages они сохранены при загрузке)
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:width', $seopagepro_img['w'] > 0 ? (string) $seopagepro_img['w'] : '');
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:height', $seopagepro_img['h'] > 0 ? (string) $seopagepro_img['h'] : '');
    $seopagepro_alt = $seopagepro_img['alt'] !== '' ? $seopagepro_img['alt'] : $seopagepro_d['title'];
    $seopagepro_meta .= seopagepro_meta('property', 'og:image:alt', $seopagepro_alt);
    $seopagepro_meta .= seopagepro_meta('property', 'og:site_name', $seopagepro_site);
    // og:locale в формате язык_ТЕРРИТОРИЯ (ru_RU, uk_UA), а не код Cotonti 'ru' / 'ua'
    $seopagepro_meta .= seopagepro_meta('property', 'og:locale', $seopagepro_d['locale_og']);
    if ($seopagepro_og_type === 'article') {
        $seopagepro_meta .= seopagepro_meta('property', 'article:published_time', gmdate('c', $seopagepro_d['published']));
        $seopagepro_meta .= seopagepro_meta('property', 'article:modified_time', gmdate('c', $seopagepro_d['modified']));
        $seopagepro_meta .= seopagepro_meta('property', 'article:section', $seopagepro_d['cat_title']);
        $seopagepro_meta .= seopagepro_meta('property', 'article:author', $seopagepro_d['author']['url']);
    }
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:card', 'summary_large_image');
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:title', $seopagepro_d['title']);
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:description', $seopagepro_d['description']);
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:image', $seopagepro_img['url']);
    $seopagepro_meta .= seopagepro_meta('name', 'twitter:image:alt', $seopagepro_alt);

    // === Секция 5: JSON-LD BreadcrumbList ===
    // Главная -> категория -> статья. Все URL абсолютные и собраны через seopagepro_abs_url():
    // "ru/prom" превращается в "https://domain.com/ru/prom", а не в "https://domain.comru/prom".
    $seopagepro_crumbs = [[
        '@type' => 'ListItem',
        'position' => 1,
        'name' => seopagepro_text((string) (Cot::$L['Home'] ?? 'Home')),
        'item' => $seopagepro_base,
    ]];
    if ($seopagepro_d['cat'] !== '' && $seopagepro_d['cat_title'] !== '') {
        $seopagepro_crumbs[] = [
            '@type' => 'ListItem',
            'position' => count($seopagepro_crumbs) + 1,
            'name' => $seopagepro_d['cat_title'],
            'item' => seopagepro_category_abs_url($seopagepro_d['cat']),
        ];
    }
    $seopagepro_crumbs[] = [
        '@type' => 'ListItem',
        'position' => count($seopagepro_crumbs) + 1,
        'name' => $seopagepro_d['title'],
        'item' => $seopagepro_d['url'],
    ];
    $seopagepro_ld_html = seopagepro_ldjson_script([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $seopagepro_crumbs,
    ]);

    // === Секция 6: JSON-LD BlogPosting (тип из настроек) ===
    // description - чистый текст без слипшихся слов (блочные теги заменяются пробелом перед strip_tags)
    $seopagepro_image_ld = ['@type' => 'ImageObject', 'url' => $seopagepro_img['url']];
    if ($seopagepro_img['w'] > 0 && $seopagepro_img['h'] > 0) {
        $seopagepro_image_ld['width'] = $seopagepro_img['w'];
        $seopagepro_image_ld['height'] = $seopagepro_img['h'];
    }
    // автор: Person; если у страницы нет владельца - сам сайт как Organization (а не выдуманное имя)
    if ($seopagepro_d['author']['name'] !== '') {
        $seopagepro_author_ld = ['@type' => 'Person', 'name' => $seopagepro_d['author']['name']];
        if ($seopagepro_d['author']['url'] !== '') {
            $seopagepro_author_ld['url'] = $seopagepro_d['author']['url'];
        }
    } else {
        $seopagepro_author_ld = ['@type' => 'Organization', 'name' => $seopagepro_site, 'url' => $seopagepro_base];
    }
    $seopagepro_article = [
        '@context' => 'https://schema.org',
        '@type' => seopagepro_ld_type(),
        'headline' => $seopagepro_d['title'],
        'description' => $seopagepro_d['ld_description'],
        'url' => $seopagepro_d['url'],
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $seopagepro_d['url']],
        'image' => $seopagepro_image_ld,
        'author' => $seopagepro_author_ld,
        'publisher' => [
            '@type' => 'Organization',
            'name' => $seopagepro_site,
            'url' => $seopagepro_base,
            'logo' => ['@type' => 'ImageObject', 'url' => seopagepro_logo_url()],
        ],
        'datePublished' => gmdate('c', $seopagepro_d['published']),
        // dateModified из page_updated (не раньше datePublished), а не page_begin = 1970-01-01
        'dateModified' => gmdate('c', $seopagepro_d['modified']),
        'inLanguage' => $seopagepro_d['locale_lang'],
        'wordCount' => $seopagepro_d['words'],
    ];
    if ($seopagepro_d['cat_title'] !== '') {
        $seopagepro_article['articleSection'] = $seopagepro_d['cat_title'];
    }
    // пустые значения в разметку не попадают
    $seopagepro_article = array_filter(
        $seopagepro_article,
        static fn($v): bool => !($v === '' || $v === [] || $v === null)
    );
    $seopagepro_ld_html .= seopagepro_ldjson_script($seopagepro_article);

    // === Секция 7: вывод в шапку ===
    // мета-теги -> $out['meta'], скрипты JSON-LD -> $out['head'] (оба поля выводит header.tpl)
    Cot::$out['meta'] = (string) (Cot::$out['meta'] ?? '') . $seopagepro_meta;
    Cot::$out['head'] = (string) (Cot::$out['head'] ?? '') . $seopagepro_ld_html;
}
