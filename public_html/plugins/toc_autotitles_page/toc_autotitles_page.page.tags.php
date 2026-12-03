<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.tags
[END_COT_EXT]
==================== */
// plugins/toc_autotitles_page/toc_autotitles_page.page.tags.php
defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('toc_autotitles_page');
require_once cot_incfile('toc_autotitles_page', 'plug');

$toc_raw_text = (string) $t->vars['PAGE_TEXT'];

// Прерывание при наличии якорей id=
if (toc_autotitles_page_has_anchors($toc_raw_text)) {
    return;
}

$toc_cfg      = Cot::$cfg['plugin']['toc_autotitles_page'];
$toc_elements = array_filter(array_map('trim', explode(',', (string) $toc_cfg['toc_elements'])));

if (empty($toc_elements)) {
    return;
}

$toc_text = $toc_raw_text;
$toc_tree = toc_autotitles_page_get_toc($toc_text, $toc_elements);

if (empty($toc_tree)) {
    return;
}

$toc_html = toc_autotitles_page_render($toc_text, $toc_tree);

if ($toc_html !== '') {
    $t->assign('PAGE_TOC', $toc_html);
    $t->assign('PAGE_TEXT', $toc_text);
}