<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.tags
Tags=page.tpl:{PAGE_READ_TIME},{PAGE_URL},{PAGE_AUTHOR},{RELATED_PAGES},{RELATED_ROW_URL},{RELATED_ROW_TITLE},{RELATED_ROW_DESC},{RELATED_ROW_LINK_MAIN_IMAGE},{RELATED_ROW_AUTHOR}
[END_COT_EXT]
==================== */
/**
 * Seo Page Pro plug for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Purpose: Обработка тегов для шаблона page.tpl, включая время чтения, URL, автора, связанные страницы, их авторов и пользовательские теги.
 * Notes: Page module.
 * Filename: seopagepro.page.tags.php
 * @package SeoPagePro
 * @version 3.0.3
 * @copyright (c) webitproff 2025 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 */
// === Секция 1: hooks, meta, tags, etc ===
defined('COT_CODE') or die('Wrong URL');
// === Секция 2: Подключение зависимостей ===
global $db, $db_pages, $db_users, $db_i18n_pages; // добавлено $db_i18n_pages для поддержки переводов i18n
require_once cot_incfile('seopagepro', 'plug');
// если я тупанул - прерываем
if (!function_exists('cot_estimate_read_time_pagepro') || !function_exists('cot_string_truncate') || !function_exists('get_seopagepro_main_first_image')) {
    return;
}
require_once cot_langfile('seopagepro', 'plug');
// === Секция 3: Инициализация переменных ===
$page_id = 0;
$page_read_time = 1;
$page_owner_name = '';
$page_url = '';
// === Секция 4: Формирование данных для тегов текущей страницы ===
if (isset($pag) && is_array($pag)) {
    $page_id = isset($pag['page_id']) ? (int)$pag['page_id'] : 0;

    // === Поддержка i18n для текущей страницы ===
    $current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];
    if (cot_plugin_active('i18n') && $current_locale !== Cot::$cfg['defaultlang'] && $page_id > 0) {
        $translation = $db->query(
            "SELECT ipage_title, ipage_desc, ipage_text 
             FROM $db_i18n_pages 
             WHERE ipage_id = ? AND ipage_locale = ?",
            [$page_id, $current_locale]
        )->fetch(PDO::FETCH_ASSOC);

        if ($translation) {
            if (!empty($translation['ipage_title'])) $pag['page_title'] = $translation['ipage_title'];
            if (!empty($translation['ipage_desc']))  $pag['page_desc']  = $translation['ipage_desc'];
            if (!empty($translation['ipage_text']))  $pag['page_text']  = $translation['ipage_text'];
        }
    }

    if (isset($pag['page_text']) && !empty($pag['page_text'])) {
        $page_read_time = cot_estimate_read_time_pagepro($pag['page_text']);
        $page_read_time = max(1, $page_read_time);
    }
    if (isset($pag['page_ownerid']) && $pag['page_ownerid'] > 0) {
        $owner_id = (int)$pag['page_ownerid'];
        $author_data = $db->query("SELECT * FROM $db_users WHERE user_id = ?", [$owner_id])->fetch(PDO::FETCH_ASSOC);
        if ($author_data) {
            if (!empty($author_data['user_firstname']) && !empty($author_data['user_lastname'])) {
                $page_owner_name = htmlspecialchars($author_data['user_firstname'] . ' ' . $author_data['user_lastname'], ENT_QUOTES, 'UTF-8');
            } elseif (!empty($author_data['user_name'])) {
                $page_owner_name = htmlspecialchars($author_data['user_name'], ENT_QUOTES, 'UTF-8');
            } else {
                $page_owner_name = Cot::$L['seopagepro_unknown_author'];
            }
        } else {
            $page_owner_name = Cot::$L['seopagepro_unknown_author'];
        }
    } else {
        $page_owner_name = Cot::$L['seopagepro_unknown_author'];
    }
    global $out;
    $page_url = (isset($out['canonical_uri']) && !empty($out['canonical_uri']))
        ? COT_ABSOLUTE_URL . $out['canonical_uri']
        : cot_url('page', 'id=' . $page_id);
}
// === Секция 5: Назначение тегов именно для текущей страницы статьи в шаблоне page.tpl ===
// шаблоны .tpl именно в плагине мы не создаем, поэтому используем именно $t который сейчас = page.tpl
// если бы создавали свой шаблон типа seopagepro.related.page.tpl чтобы встроить его в page.tpl - тогда $t использовать нельзя и писали бы $t1, $tt1 и в таком духе.
/** @var cotpl_block $t */
$t->assign([
    'PAGE_URL' => htmlspecialchars($page_url, ENT_QUOTES, 'UTF-8'),
    'PAGE_AUTHOR' => $page_owner_name,
    'PAGE_READ_TIME' => $page_read_time . ' ' . Cot::$L['seopagepro_read_time'],
]);
// === Секция 6: Обработка связанных страниц или товаров ===
// работаем на странице текущего статьи со страницами, которые хотим здесь показать, в том же page.tpl, но выводим уже в другом блоке.
// берем максимальное количество из настроек плагина и берем наши страницы из БД сортируя по дате, новые выше в списке
$max_related = max((int)Cot::$cfg['plugin']['seopagepro']['maxrelated'], 1);
$related_pages = [];
if (isset($pag['page_cat']) && !empty($pag['page_cat'])) {
    $related_pages = $db->query(
        "SELECT * FROM $db_pages WHERE page_cat = ? AND page_id != ? AND page_state = 0 ORDER BY page_date DESC LIMIT ?",
        [$pag['page_cat'], $page_id, $max_related])->fetchAll();
}
// переходим к циклу. список связаных
if (!empty($related_pages)) {
    $t->assign('RELATED_PAGES', true);
    static $author_cache = [];
    foreach ($related_pages as $related_page) {
        // === Поддержка i18n для каждой связанной страницы ===
        $related_id = (int)($related_page['page_id'] ?? 0);
        if (cot_plugin_active('i18n') && $current_locale !== Cot::$cfg['defaultlang'] && $related_id > 0) {
            $rel_translation = $db->query(
                "SELECT ipage_title, ipage_desc, ipage_text 
                 FROM $db_i18n_pages 
                 WHERE ipage_id = ? AND ipage_locale = ?",
                [$related_id, $current_locale]
            )->fetch(PDO::FETCH_ASSOC);

            if ($rel_translation) {
                if (!empty($rel_translation['ipage_title'])) $related_page['page_title'] = $rel_translation['ipage_title'];
                if (!empty($rel_translation['ipage_desc']))  $related_page['page_desc']  = $rel_translation['ipage_desc'];
                if (!empty($rel_translation['ipage_text']))  $related_page['page_text']  = $rel_translation['ipage_text'];
            }
        }

        $related_url = (isset($related_page['page_alias']) && !empty($related_page['page_alias']))
            ? cot_url('page', 'c=' . $related_page['page_cat'] . '&al=' . $related_page['page_alias'])
            : cot_url('page', 'id=' . ($related_page['page_id'] ?? 0));
        $related_image = get_seopagepro_main_first_image($related_page['page_id'] ?? 0);
        $related_author_name = '';
        if (isset($related_page['page_ownerid']) && $related_page['page_ownerid'] > 0) {
            $related_owner_id = (int)$related_page['page_ownerid'];
            if (isset($author_cache[$related_owner_id])) {
                $related_author_data = $author_cache[$related_owner_id];
            } else {
                $related_author_data = $db->query(
                    "SELECT * FROM $db_users WHERE user_id = ?",
                    [$related_owner_id]
                )->fetch(PDO::FETCH_ASSOC);
                $author_cache[$related_owner_id] = $related_author_data ?: [];
            }
            if ($related_author_data) {
                if (!empty($related_author_data['user_firstname']) && !empty($related_author_data['user_lastname'])) {
                    $related_author_name = htmlspecialchars(
                        $related_author_data['user_firstname'] . ' ' . $related_author_data['user_lastname'],
                        ENT_QUOTES,
                        'UTF-8'
                    );
                } elseif (!empty($related_author_data['user_name'])) {
                    $related_author_name = htmlspecialchars($related_author_data['user_name'], ENT_QUOTES, 'UTF-8');
                } else {
                    $related_author_name = Cot::$L['seopagepro_unknown_author'];
                }
            } else {
                $related_author_name = Cot::$L['seopagepro_unknown_author'];
            }
        } else {
            $related_author_name = Cot::$L['seopagepro_unknown_author'];
        }
        $t->assign([
            'RELATED_ROW_URL' => htmlspecialchars($related_url, ENT_QUOTES, 'UTF-8'),
            'RELATED_ROW_TITLE' => htmlspecialchars($related_page['page_title'] ?? '', ENT_QUOTES, 'UTF-8'),
            'RELATED_ROW_DESC' => htmlspecialchars(
                cot_string_truncate(strip_tags($related_page['page_text'] ?? ''), 170, true, false),
                ENT_QUOTES,
                'UTF-8'
            ),
            'RELATED_ROW_LINK_MAIN_IMAGE' => htmlspecialchars($related_image, ENT_QUOTES, 'UTF-8'),
            'RELATED_ROW_AUTHOR' => $related_author_name,
        ]);
        $t->parse('MAIN.RELATED_PAGES.RELATED_ROW');
    }
    $t->parse('MAIN.RELATED_PAGES');
}