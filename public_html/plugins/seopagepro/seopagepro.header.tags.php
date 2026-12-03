<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=header.tags
[END_COT_EXT]
==================== */

/**
 * Seo Page Pro plug for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0 
 * Purpose: Переопределение мета-тегов HEADER_META_DESCRIPTION и HEADER_META_KEYWORDS для шаблона header.tpl.
 * Notes: Page module.
 * Filename: seopagepro.header.tags.php
 * @package SeoPagePro
 * @version 3.0.3
 * @copyright (c) webitproff 2025 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 */



defined('COT_CODE') or die('Wrong URL');
// ----------------------------------------------------------------------------
// Подключение функций плагина
// ----------------------------------------------------------------------------
require_once cot_incfile('seopagepro', 'plug');




// ----------------------------------------------------------------------------
// Формирование описания страницы ($page_description) для meta name="description"
// ----------------------------------------------------------------------------
// Приоритет:
// 1. page_desc (краткое описание) — если заполнено
// 2. page_metadesc (мета-описание) — если page_desc пустой
// 3. page_text (полный текст) — если оба предыдущих пустые (он не может быть пустым)
// ----------------------------------------------------------------------------
$page_description = '';

if (isset($pag) && is_array($pag)) {

    // 1. Если заполнено page_desc — берём его
    if (!empty($pag['page_desc'])) {
        $page_description = $pag['page_desc'];

    // 2. Если page_desc пустой, но есть page_metadesc — берём его
    } elseif (!empty($pag['page_metadesc'])) {
        $page_description = $pag['page_metadesc'];

    // 3. Если оба пустые — берём из page_text
    } else {
        $page_description = $pag['page_text'];
    }
}

// Теперь $descriptionText используем для мета-тега description и OG
$descriptionText = $page_description;
$page_description = cot_string_truncate(seopagepro_descriptionText_cleaning($descriptionText), 150, true, false);


// ----------------------------------------------------------------------------
// Формирование ключевых слов ($page_keywords)
// ----------------------------------------------------------------------------
$page_keywords = '';
if (isset($item) && is_array($item)) {
    $page_keywords = !empty($pag['page_keywords'])
        ? cot_string_truncate($pag['page_keywords'], 255)
        : cot_extract_keywords_seopagepro($pag['page_text'] ?? '', 10);
}

// ----------------------------------------------------------------------------
// Присваивание мета-тегов page_metatitle в шаблон
// ----------------------------------------------------------------------------
// ----------------------------------------------------------------------------
$page_title = '';
if (isset($pag) && is_array($pag)) {
    $page_title = !empty($pag['page_metatitle'])
        ? $pag['page_metatitle']
        : strip_tags(html_entity_decode($pag['page_title'] ?? ''));
}
// ----------------------------------------------------------------------------
// Присваивание мета-тегов в шаблон
// ВНИМАНИЕ! переопредяелям то, что ложится в шаблон из штатного page.main.php 
// ----------------------------------------------------------------------------
global $env, $m;
if ($env['location'] === 'pages' && ($m ?? 'main') === 'main') {
    $safe_title = htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8');
    $safe_description = htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8');
    $safe_keywords = htmlspecialchars($page_keywords, ENT_QUOTES, 'UTF-8');
    /** @var cotpl_block $t */
    $t->assign([
		'HEADER_TITLE' => $safe_title, 
        'HEADER_META_DESCRIPTION' => $safe_description,
        'HEADER_META_KEYWORDS' => $safe_keywords
    ]);
}