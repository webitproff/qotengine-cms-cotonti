<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=page.tags
Tags=page.tpl:{PAGE_READ_TIME},{PAGE_URL},{PAGE_AUTHOR},{RELATED_PAGES},{RELATED_ROW_URL},{RELATED_ROW_TITLE},{RELATED_ROW_DESC},{RELATED_ROW_LINK_MAIN_IMAGE},{RELATED_ROW_AUTHOR}
[END_COT_EXT]
==================== */

/**
 * Seo Page Pro plug for CMF Cotonti v.1.0+, PHP v.8.5+, MySQL v.8.4
 * Purpose: теги для page.tpl: время чтения, абсолютный URL, автор, связанные страницы (с картинкой из pageimages).
 * Notes: Page module. Собственных .tpl плагин не создаёт, поэтому используется $t - это сейчас page.tpl.
 *        Если делать отдельный шаблон плагина, нужен свой объект (например $tt), а не $t.
 * Filename: seopagepro.page.tags.php
 * @package SeoPagePro
 * @version 3.3.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// === Секция 1: зависимости ===
global $pag, $t, $db_pages, $db_users, $db_i18n_pages;
require_once cot_incfile('seopagepro', 'plug');
require_once cot_langfile('seopagepro', 'plug');

// === Секция 2: теги текущей страницы ===
if (isset($pag, $t) && is_array($pag)) {
    $seopagepro_data = seopagepro_page_data($pag);
    $seopagepro_author = $seopagepro_data['author']['name'] !== ''
        ? $seopagepro_data['author']['name']
        : Cot::$L['seopagepro_unknown_author'];

    /** @var cotpl_block $t */
    $t->assign([
        // абсолютный канонический URL страницы (собирается одним помощником, без потери слеша после домена)
        'PAGE_URL' => seopagepro_e($seopagepro_data['url']),
        'PAGE_AUTHOR' => seopagepro_e($seopagepro_author),
        'PAGE_READ_TIME' => $seopagepro_data['read_time'] . ' ' . Cot::$L['seopagepro_read_time'],
    ]);

    // === Секция 3: связанные страницы той же категории (0 в настройках - не показывать) ===
    $seopagepro_max = max(0, min(20, (int) seopagepro_cfg('maxrelated', '3')));
    $seopagepro_current = (int) ($pag['page_id'] ?? 0);
    $seopagepro_related = [];
    if ($seopagepro_max > 0 && !empty($pag['page_cat']) && $seopagepro_current > 0) {
        $seopagepro_now = (int) (Cot::$sys['now'] ?? time());
        // Только опубликованные, не будущие и не просроченные (как в самом модуле page). Текст режем в SQL:
        // для описания хватает начала, а страницы могут быть очень большими. LIMIT - целое число из настройки.
        $seopagepro_related = Cot::$db->query(
            "SELECT page_id, page_alias, page_cat, page_title, page_desc, page_parser, page_ownerid, page_date,
                    SUBSTRING(page_text, 1, 3000) AS page_text
             FROM $db_pages
             WHERE page_cat = ? AND page_id != ? AND page_state = 0
               AND page_begin <= ? AND (page_expire = 0 OR page_expire > ?)
             ORDER BY page_date DESC LIMIT " . $seopagepro_max,
            [(string) $pag['page_cat'], $seopagepro_current, $seopagepro_now, $seopagepro_now]
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    if ($seopagepro_related) {
        $seopagepro_ids = array_map(static fn(array $r): int => (int) $r['page_id'], $seopagepro_related);
        $seopagepro_locale = seopagepro_locale_code();

        // Переводы i18n всех связанных страниц одним запросом
        $seopagepro_tr = [];
        if ($seopagepro_locale !== (string) Cot::$cfg['defaultlang'] && !empty($db_i18n_pages) && cot_plugin_active('i18n')) {
            $seopagepro_in = implode(',', $seopagepro_ids); // только целые числа
            foreach (Cot::$db->query(
                "SELECT ipage_id, ipage_title, ipage_desc, SUBSTRING(ipage_text, 1, 3000) AS ipage_text
                 FROM $db_i18n_pages WHERE ipage_locale = ? AND ipage_id IN ($seopagepro_in)",
                [$seopagepro_locale]
            )->fetchAll(PDO::FETCH_ASSOC) as $seopagepro_trrow) {
                $seopagepro_tr[(int) $seopagepro_trrow['ipage_id']] = $seopagepro_trrow;
            }
        }

        // Авторы одним запросом (как в исходном плагине: имя + фамилия, иначе логин)
        $seopagepro_owner_ids = array_values(array_unique(array_filter(
            array_map(static fn(array $r): int => (int) $r['page_ownerid'], $seopagepro_related),
            static fn(int $i): bool => $i > 0
        )));
        $seopagepro_authors = [];
        if ($seopagepro_owner_ids) {
            $seopagepro_in = implode(',', $seopagepro_owner_ids); // только целые числа
            foreach (Cot::$db->query("SELECT * FROM $db_users WHERE user_id IN ($seopagepro_in)")->fetchAll(PDO::FETCH_ASSOC) as $seopagepro_u) {
                $seopagepro_full = trim((string) ($seopagepro_u['user_firstname'] ?? '') . ' ' . (string) ($seopagepro_u['user_lastname'] ?? ''));
                $seopagepro_authors[(int) $seopagepro_u['user_id']] = $seopagepro_full !== '' && !empty($seopagepro_u['user_firstname']) && !empty($seopagepro_u['user_lastname'])
                    ? $seopagepro_full
                    : (string) ($seopagepro_u['user_name'] ?? '');
            }
        }

        // Картинки (pageimages) одним запросом
        seopagepro_images_prefetch($seopagepro_ids);

        $t->assign('RELATED_PAGES', true);
        foreach ($seopagepro_related as $seopagepro_rp) {
            $seopagepro_rid = (int) $seopagepro_rp['page_id'];
            if (isset($seopagepro_tr[$seopagepro_rid])) {
                $seopagepro_x = $seopagepro_tr[$seopagepro_rid];
                if (!empty($seopagepro_x['ipage_title'])) {
                    $seopagepro_rp['page_title'] = $seopagepro_x['ipage_title'];
                }
                $seopagepro_rp['page_desc'] = (string) ($seopagepro_x['ipage_desc'] ?? '');
                if (!empty($seopagepro_x['ipage_text'])) {
                    $seopagepro_rp['page_text'] = $seopagepro_x['ipage_text'];
                }
            }
            $seopagepro_bb = !in_array(strtolower((string) $seopagepro_rp['page_parser']), ['', 'html', 'none'], true);
            $seopagepro_desc = seopagepro_text((string) $seopagepro_rp['page_desc']);
            if ($seopagepro_desc === '') {
                $seopagepro_desc = seopagepro_text((string) $seopagepro_rp['page_text'], $seopagepro_bb);
            }
            // cot_url() с bypass=true не экранирует &; экранируем один раз при выводе (раньше было &amp;amp;)
            $seopagepro_rurl = (string) cot_url(
                'page',
                $seopagepro_rp['page_alias'] !== ''
                    ? ['c' => $seopagepro_rp['page_cat'], 'al' => $seopagepro_rp['page_alias']]
                    : ['c' => $seopagepro_rp['page_cat'], 'id' => $seopagepro_rid],
                '',
                true
            );
            $seopagepro_owner = (int) $seopagepro_rp['page_ownerid'];
            $seopagepro_aname = $seopagepro_authors[$seopagepro_owner] ?? '';

            $t->assign([
                'RELATED_ROW_URL' => seopagepro_e($seopagepro_rurl),
                'RELATED_ROW_TITLE' => seopagepro_e(seopagepro_text((string) $seopagepro_rp['page_title'])),
                'RELATED_ROW_DESC' => seopagepro_e(seopagepro_truncate($seopagepro_desc, 170)),
                // картинка типа image_type из pageimages (абсолютный URL) или картинка по умолчанию
                'RELATED_ROW_LINK_MAIN_IMAGE' => seopagepro_e(seopagepro_page_image($seopagepro_rid)['url']),
                'RELATED_ROW_AUTHOR' => seopagepro_e($seopagepro_aname !== '' ? $seopagepro_aname : Cot::$L['seopagepro_unknown_author']),
            ]);
            $t->parse('MAIN.RELATED_PAGES.RELATED_ROW');
        }
        $t->parse('MAIN.RELATED_PAGES');
    }
}
