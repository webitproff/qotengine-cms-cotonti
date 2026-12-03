<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.admin.php
 *
 * Path:     plugins/pageimages/pageimages.admin.php
 * Purpose:  Hook for $hook = 'tools' (admin.php?m=other&p=pageimages), shown as thematic tabs: overview (statistics,
 *           server capabilities), image types CRUD, formats, import of images from the "attacher" plugin
 *           (progress is driven by js/pageimages.admin.js through the AJAX actions attacher_scan / attacher_run),
 *           maintenance (orphans, drafts), latest uploads moderation.
 *
 * Source and updates   https://github.com/webitproff/pageimages-cotonti
 *
 * Date: Dec 2, 2026
 *
 * @package pageimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

(defined('COT_CODE') && defined('COT_ADMIN')) or die('Wrong URL.');

cot_block(cot_auth('plug', 'pageimages', 'A'));

require_once cot_incfile('pageimages', 'plug');
require_once cot_incfile('pageimages', 'plug', 'resources');
require_once cot_langfile('pageimages', 'plug');

$adminHelp = Cot::$L['pageimages_help'];
$adminTitle = Cot::$L['pageimages_title'];

cot_pageimages_assets(false);
cot_pageimages_seed_types();

// Tabs are server-side (the "tab" GET parameter, plain links), the same way as in the other admin plugins
$pimTabs = ['overview', 'types', 'formats', 'import', 'maint', 'recent'];
$tab = (string) cot_import('tab', 'G', 'ALP');
if (!in_array($tab, $pimTabs, true)) {
    $tab = (int) cot_import('pid', 'G', 'INT') > 0 ? 'recent' : 'overview';
}
$pimTabUrl = static fn(string $name, string $extra = ''): string => cot_url('admin', 'm=other&p=pageimages&tab=' . $name . $extra);
$pimSelf = cot_url('admin', 'm=other&p=pageimages&tab=' . $tab, '', true);
$pimAct = (string) cot_import('a', 'G', 'ALP');

/* === Hook === */
foreach (cot_getextplugins('pageimages.admin.first') as $pl) {
    include $pl;
}
/* ===== */

if ($pimAct !== '' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    cot_check_xp();

    $pimForm = static fn(): array => [
        'code' => (string) cot_import('pit_code', 'P', 'TXT'),
        'title' => (string) cot_import('pit_title', 'P', 'TXT'),
        'width' => (int) cot_import('pit_width', 'P', 'INT'),
        'height' => (int) cot_import('pit_height', 'P', 'INT'),
        'ratio' => (string) cot_import('pit_ratio', 'P', 'TXT'),
        'max_items' => (int) cot_import('pit_max_items', 'P', 'INT'),
        'shape' => (string) cot_import('pit_shape', 'P', 'TXT'),
        'view' => (string) cot_import('pit_view', 'P', 'TXT'),
        'minpx' => (int) cot_import('pit_minpx', 'P', 'INT'),
        'sort' => (int) cot_import('pit_sort', 'P', 'INT'),
        'enabled' => (int) cot_import('pit_enabled', 'P', 'INT'),
    ];

    switch ($pimAct) {
        case 'type_add':
        case 'type_edit':
            $pimErr = cot_pageimages_type_save($pimForm(), $pimAct === 'type_add');
            $pimErr === '' ? cot_message('pageimages_saved') : cot_error(cot_pageimages_msg($pimErr));
            break;

        case 'type_remove':
            $pimRemoved = cot_pageimages_type_remove(strtolower((string) cot_import('pit_code', 'P', 'TXT')));
            cot_message(sprintf(Cot::$L['pageimages_removed_n'], $pimRemoved), 'default', 'ok');
            break;

        case 'delete_image':
            $pimErr = cot_pageimages_delete((int) cot_import('pim_id', 'P', 'INT'));
            $pimErr === '' ? cot_message('pageimages_saved') : cot_error(cot_pageimages_msg($pimErr));
            break;

        case 'cleanup':
            cot_message(sprintf(Cot::$L['pageimages_removed_n'], cot_pageimages_cleanup_orphans()), 'default', 'ok');
            break;

        case 'cleanup_drafts':
            cot_message(sprintf(Cot::$L['pageimages_removed_n'], cot_pageimages_cleanup_drafts(3600, 500)), 'default', 'ok');
            break;
    }
    $pimBack = ['type_add' => 'types', 'type_edit' => 'types', 'type_remove' => 'types', 'delete_image' => 'recent',
                'cleanup' => 'maint', 'cleanup_drafts' => 'maint'][$pimAct] ?? $tab;
    cot_redirect(cot_url('admin', 'm=other&p=pageimages&tab=' . $pimBack, '', true));
}

$pimTt = new XTemplate(cot_tplfile('pageimages.admin', 'plug', true));
foreach ($pimTabs as $pimTabName) {
    $pimTt->assign([
        'TAB_' . strtoupper($pimTabName) . '_ACTIVE' => $tab === $pimTabName ? 'active' : '',
        'URL_' . strtoupper($pimTabName) => $pimTabUrl($pimTabName),
    ]);
}

$pimOptions = static function (array $values, string $current, ?callable $label = null): string {
    $html = '';
    foreach ($values as $v) {
        $html .= '<option value="' . htmlspecialchars($v, ENT_QUOTES) . '"' . ($v === $current ? ' selected' : '') . '>'
            . htmlspecialchars($label ? $label($v) : $v, ENT_QUOTES) . '</option>';
    }
    return $html;
};
$pimShapes = ['circle', 'rounded', 'rect'];
$pimViewLabel = static fn(string $v): string => Cot::$L['pageimages_view_' . $v] ?? $v;
$pimShapeLabel = static fn(string $s): string => Cot::$L['pageimages_shape_' . $s] ?? $s;
$pimRatioLabel = static fn(string $r): string => $r === 'free' ? (Cot::$L['pageimages_ratio_free'] ?? 'free') : $r;

$pimFilterPage = (int) cot_import('pid', 'G', 'INT');

if ($tab === 'types') {
    foreach (cot_pageimages_types(true, true) as $pimCode => $pimType) {
        $pimTt->assign([
            'T_CODE' => htmlspecialchars($pimCode, ENT_QUOTES),
            'T_TITLE' => htmlspecialchars((string) $pimType['pit_title'], ENT_QUOTES),
            'T_WIDTH' => (int) $pimType['pit_width'],
            'T_HEIGHT' => (int) $pimType['pit_height'],
            'T_MAX' => (int) $pimType['pit_max_items'],
            'T_MINPX' => (int) $pimType['pit_minpx'],
            'T_SORT' => (int) $pimType['pit_sort'],
            'T_ENABLED_CHECKED' => (int) $pimType['pit_enabled'] === 1 ? ' checked' : '',
            'T_RATIO_OPTIONS' => $pimOptions(cot_pageimages_ratios(), (string) $pimType['pit_ratio'], $pimRatioLabel),
            'T_SHAPE_OPTIONS' => $pimOptions($pimShapes, (string) $pimType['pit_shape'], $pimShapeLabel),
            'T_VIEW_OPTIONS' => $pimOptions(cot_pageimages_views(), (string) $pimType['pit_view'], $pimViewLabel),
            'T_COUNT' => (int) Cot::$db->query(
                'SELECT COUNT(*) FROM ' . Cot::$db->pageimages . ' WHERE pim_type = ?',
                [$pimCode]
            )->fetchColumn(),
            'T_ACTION' => cot_url('admin', 'm=other&p=pageimages&a=type_edit'),
            'T_REMOVE_ACTION' => cot_url('admin', 'm=other&p=pageimages&a=type_remove'),
    ]);
        $pimTt->parse('MAIN.TYPE');
    }
}

if ($tab === 'overview') {
    // Statistics
    $pimStat = Cot::$db->query(
        'SELECT COUNT(*) AS n, COALESCE(SUM(pim_size), 0) AS bytes, COALESCE(SUM(pim_origsize), 0) AS orig, COUNT(DISTINCT NULLIF(pim_pageid, 0)) AS users, SUM(pim_pageid = 0) AS drafts FROM '
        . Cot::$db->pageimages
    )->fetch();
    $pimSaved = $pimStat['orig'] > 0 ? max(0, (int) round(100 - $pimStat['bytes'] / $pimStat['orig'] * 100)) : 0;
    $pimMb = static fn($b): string => number_format($b / 1048576, 2, '.', ' ');

    $pimTt->assign([
        'STAT_COUNT' => (int) $pimStat['n'],
        'STAT_PAGES' => (int) $pimStat['users'],
        'STAT_DRAFTS' => (int) $pimStat['drafts'],
        'STAT_MB' => $pimMb((int) $pimStat['bytes']),
        'STAT_SAVED' => $pimSaved,
    ]);

    // Server capabilities
    $pimGd = function_exists('gd_info') ? gd_info() : [];
    $pimCaps = [
        ['GD + WebP', cot_pageimages_webp_supported(), (string) ($pimGd['GD Version'] ?? '-'), true],
        ['GD AVIF', function_exists('imagecreatefromavif'), '', false],
        ['Imagick (HEIC/HEIF)', cot_pageimages_imagick_ok('heic'), '', false],
        ['Imagick (AVIF/TIFF)', cot_pageimages_imagick_ok('avif') || cot_pageimages_imagick_ok('tiff'), '', false],
        ['EXIF (orientation)', function_exists('exif_read_data'), '', false],
        ['upload_max_filesize', cot_pageimages_ini_bytes(ini_get('upload_max_filesize')) < 0 || cot_pageimages_ini_bytes(ini_get('upload_max_filesize')) >= cot_pageimages_max_bytes(), (string) ini_get('upload_max_filesize'), true],
        ['post_max_size', cot_pageimages_ini_bytes(ini_get('post_max_size')) < 0 || cot_pageimages_ini_bytes(ini_get('post_max_size')) >= cot_pageimages_max_bytes(), (string) ini_get('post_max_size'), true],
        ['memory_limit', true, (string) ini_get('memory_limit'), false],
        [cot_pageimages_dir() . '/ writable', cot_pageimages_ensure_dir() && is_writable(cot_pageimages_root() . cot_pageimages_dir()), '', true],
    ];
    foreach ($pimCaps as $pimCap) {
        $pimTt->assign([
            'CAP_LABEL' => htmlspecialchars($pimCap[0], ENT_QUOTES),
            'CAP_BADGE' => $pimCap[1]
                ? '<span class="badge text-bg-success">OK</span>'
                : ($pimCap[3]
                    ? '<span class="badge text-bg-danger">' . htmlspecialchars(Cot::$L['pageimages_cap_fail'], ENT_QUOTES) . '</span>'
                    : '<span class="badge text-bg-secondary">' . htmlspecialchars(Cot::$L['pageimages_cap_none'], ENT_QUOTES) . '</span>'),
            'CAP_VALUE' => htmlspecialchars($pimCap[2], ENT_QUOTES),
    ]);
        $pimTt->parse('MAIN.CAP');
    }
}

if ($tab === 'recent') {
    // Latest uploads
    $pimWhere = $pimFilterPage > 0 ? ' WHERE a.pim_pageid = ' . $pimFilterPage : '';
    $pimRecent = Cot::$db->query(
        'SELECT a.*, p.page_title, p.page_cat, p.page_alias, u.user_name FROM ' . Cot::$db->pageimages . ' a LEFT JOIN ' . Cot::$db->pages
        . ' p ON p.page_id = a.pim_pageid LEFT JOIN ' . Cot::$db->users . ' u ON u.user_id = a.pim_userid'
        . $pimWhere . ' ORDER BY a.pim_id DESC LIMIT 40'
    )->fetchAll();
    foreach ($pimRecent as $pimRow) {
        $pimPageId = (int) $pimRow['pim_pageid'];
        $pimTt->assign([
            'R_ID' => (int) $pimRow['pim_id'],
            'R_THUMB' => htmlspecialchars(cot_pageimages_url((string) ($pimRow['pim_thumb'] !== '' ? $pimRow['pim_thumb'] : $pimRow['pim_file'])), ENT_QUOTES),
            'R_URL' => htmlspecialchars(cot_pageimages_url((string) $pimRow['pim_file']), ENT_QUOTES),
            'R_PAGE_ID' => $pimPageId,
            'R_PAGE_TITLE' => $pimPageId > 0
                ? htmlspecialchars((string) ($pimRow['page_title'] ?? '-'), ENT_QUOTES)
                : htmlspecialchars((string) Cot::$L['pageimages_draft'], ENT_QUOTES),
            'R_PAGE_URL' => $pimPageId > 0 && $pimRow['page_title'] !== null
                ? cot_page_url(['page_id' => $pimPageId, 'page_cat' => $pimRow['page_cat'], 'page_alias' => $pimRow['page_alias']])
                : '',
            'R_FILTER_URL' => cot_url('admin', 'm=other&p=pageimages&tab=recent&pid=' . $pimPageId),
            'R_USER' => htmlspecialchars((string) ($pimRow['user_name'] ?? '-'), ENT_QUOTES),
            'R_TYPE' => htmlspecialchars((string) $pimRow['pim_type'], ENT_QUOTES),
            'R_DIM' => (int) $pimRow['pim_width'] . '×' . (int) $pimRow['pim_height'],
            'R_KB' => number_format($pimRow['pim_size'] / 1024, 1, '.', ''),
            'R_ORIG_KB' => number_format($pimRow['pim_origsize'] / 1024, 0, '.', ''),
            'R_FMT' => htmlspecialchars((string) $pimRow['pim_origfmt'], ENT_QUOTES),
            'R_DATE' => cot_date('datetime_short', (int) $pimRow['pim_created']),
            'R_IP' => htmlspecialchars((string) $pimRow['pim_ip'], ENT_QUOTES),
            'R_ACTIVE' => (int) $pimRow['pim_active'],
            'R_ACTION' => cot_url('admin', 'm=other&p=pageimages&a=delete_image'),
    ]);
        $pimTt->parse('MAIN.RECENT');
    }
}

if ($tab === 'import') {
    cot_pageimages_link((Cot::$cfg['plugins_dir'] ?? 'plugins') . '/pageimages/js/pageimages.admin.js', false);
    // Import from "attacher"
    $pimImpOk = cot_pageimages_attacher_available();
    $pimScan = $pimImpOk ? cot_pageimages_attacher_scan() : ['images' => 0, 'pages' => 0, 'orphans' => 0, 'not_images' => 0, 'imported' => 0];
    $pimImpTypes = '';
    foreach (cot_pageimages_types() as $pimCode => $pimType) {
        $pimImpTypes .= '<option value="' . htmlspecialchars($pimCode, ENT_QUOTES) . '">'
            . htmlspecialchars((string) $pimType['pit_title'] . ' (' . $pimCode . ', max ' . (int) $pimType['pit_max_items'] . ')', ENT_QUOTES) . '</option>';
    }
    $pimImpI18n = [];
    foreach (['start', 'resume', 'running', 'paused', 'finished', 'scanned', 'error', 'more', 'no_type', 'confirm_reset', 'resume_hint', 'paused_hint'] as $pimKey) {
        $pimImpI18n[$pimKey] = (string) (Cot::$L['pageimages_imp_js_' . $pimKey] ?? $pimKey);
    }
    $pimTt->assign([
            'IMP_CONFIG' => htmlspecialchars((string) json_encode([
            'endpoint' => cot_url('index', ['r' => 'pageimages'], '', true),
            'token' => (string) Cot::$sys['xk'],
            'total' => (int) $pimScan['images'],
            'i18n' => $pimImpI18n,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES),
        'IMP_SCAN_IMAGES' => (int) $pimScan['images'],
        'IMP_SCAN_PAGES' => (int) $pimScan['pages'],
        'IMP_SCAN_IMPORTED' => (int) $pimScan['imported'],
        'IMP_SCAN_ORPHANS' => (int) $pimScan['orphans'],
        'IMP_SCAN_NOTIMG' => (int) $pimScan['not_images'],
        'IMP_TYPE_OPTIONS' => $pimImpTypes,
    ]);
    $pimTt->parse($pimImpOk ? 'MAIN.IMP_ON' : 'MAIN.IMP_OFF');
}

$pimTt->assign([
    'FORM_ADD_ACTION' => cot_url('admin', 'm=other&p=pageimages&a=type_add'),
    'FORM_CLEANUP_ACTION' => cot_url('admin', 'm=other&p=pageimages&a=cleanup'),
    'FORM_DRAFTS_ACTION' => cot_url('admin', 'm=other&p=pageimages&a=cleanup_drafts'),
    'NEW_RATIO_OPTIONS' => $pimOptions(cot_pageimages_ratios(), '1:1', $pimRatioLabel),
    'NEW_SHAPE_OPTIONS' => $pimOptions($pimShapes, 'rounded', $pimShapeLabel),
    'NEW_VIEW_OPTIONS' => $pimOptions(cot_pageimages_views(), 'tiles', $pimViewLabel),
    'FILTER_PID' => $pimFilterPage > 0 ? $pimFilterPage : '',
    'FILTER_RESET_URL' => $pimSelf,
    'WHITELIST' => htmlspecialchars(implode(', ', array_keys(cot_pageimages_formats()['whitelist'])), ENT_QUOTES),
    'BLACKLIST' => htmlspecialchars(implode(', ', cot_pageimages_formats()['blacklist']), ENT_QUOTES),
    'MAX_MB' => (int) round(cot_pageimages_max_bytes() / 1048576),
    'XP' => cot_xp(),
]);

cot_display_messages($pimTt);

/* === Hook === */
foreach (cot_getextplugins('pageimages.admin.tags') as $pl) {
    include $pl;
}
/* ===== */

$pimTt->parse('MAIN');
$pluginBody = $pimTt->text('MAIN');
