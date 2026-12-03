<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.admin.php
 *
 * Path:     plugins/marketimages/marketimages.admin.php
 * Purpose:  Hook for $hook = 'tools' (admin.php?m=other&p=marketimages), shown as thematic tabs: overview (statistics,
 *           server capabilities), image types CRUD, formats, import of images from the "attacher" plugin
 *           (progress is driven by js/marketimages.admin.js through the AJAX actions attacher_scan / attacher_run),
 *           maintenance (orphans, drafts), latest uploads moderation.
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

(defined('COT_CODE') && defined('COT_ADMIN')) or die('Wrong URL.');

cot_block(cot_auth('plug', 'marketimages', 'A'));

require_once cot_incfile('marketimages', 'plug');
require_once cot_incfile('marketimages', 'plug', 'resources');
require_once cot_langfile('marketimages', 'plug');

$adminHelp = Cot::$L['marketimages_help'];
$adminTitle = Cot::$L['marketimages_title'];

cot_marketimages_assets(false);
cot_marketimages_seed_types();

// Tabs are server-side (the "tab" GET parameter, plain links), the same way as in the other admin plugins
$mimTabs = ['overview', 'types', 'formats', 'import', 'maint', 'recent'];
$tab = (string) cot_import('tab', 'G', 'ALP');
if (!in_array($tab, $mimTabs, true)) {
    $tab = (int) cot_import('iid', 'G', 'INT') > 0 ? 'recent' : 'overview';
}
$mimTabUrl = static fn(string $name, string $extra = ''): string => cot_url('admin', 'm=other&p=marketimages&tab=' . $name . $extra);
$mimSelf = cot_url('admin', 'm=other&p=marketimages&tab=' . $tab, '', true);
$mimAct = (string) cot_import('a', 'G', 'ALP');

/* === Hook === */
foreach (cot_getextplugins('marketimages.admin.first') as $pl) {
    include $pl;
}
/* ===== */

if ($mimAct !== '' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    cot_check_xp();

    $mimForm = static fn(): array => [
        'code' => (string) cot_import('mit_code', 'P', 'TXT'),
        'title' => (string) cot_import('mit_title', 'P', 'TXT'),
        'width' => (int) cot_import('mit_width', 'P', 'INT'),
        'height' => (int) cot_import('mit_height', 'P', 'INT'),
        'ratio' => (string) cot_import('mit_ratio', 'P', 'TXT'),
        'max_items' => (int) cot_import('mit_max_items', 'P', 'INT'),
        'shape' => (string) cot_import('mit_shape', 'P', 'TXT'),
        'view' => (string) cot_import('mit_view', 'P', 'TXT'),
        'minpx' => (int) cot_import('mit_minpx', 'P', 'INT'),
        'sort' => (int) cot_import('mit_sort', 'P', 'INT'),
        'enabled' => (int) cot_import('mit_enabled', 'P', 'INT'),
    ];

    switch ($mimAct) {
        case 'type_add':
        case 'type_edit':
            $mimErr = cot_marketimages_type_save($mimForm(), $mimAct === 'type_add');
            $mimErr === '' ? cot_message('marketimages_saved') : cot_error(cot_marketimages_msg($mimErr));
            break;

        case 'type_remove':
            $mimRemoved = cot_marketimages_type_remove(strtolower((string) cot_import('mit_code', 'P', 'TXT')));
            cot_message(sprintf(Cot::$L['marketimages_removed_n'], $mimRemoved), 'default', 'ok');
            break;

        case 'delete_image':
            $mimErr = cot_marketimages_delete((int) cot_import('mim_id', 'P', 'INT'));
            $mimErr === '' ? cot_message('marketimages_saved') : cot_error(cot_marketimages_msg($mimErr));
            break;

        case 'cleanup':
            cot_message(sprintf(Cot::$L['marketimages_removed_n'], cot_marketimages_cleanup_orphans()), 'default', 'ok');
            break;

        case 'cleanup_drafts':
            cot_message(sprintf(Cot::$L['marketimages_removed_n'], cot_marketimages_cleanup_drafts(3600, 500)), 'default', 'ok');
            break;
    }
    $mimBack = ['type_add' => 'types', 'type_edit' => 'types', 'type_remove' => 'types', 'delete_image' => 'recent',
                'cleanup' => 'maint', 'cleanup_drafts' => 'maint'][$mimAct] ?? $tab;
    cot_redirect(cot_url('admin', 'm=other&p=marketimages&tab=' . $mimBack, '', true));
}

$mimTt = new XTemplate(cot_tplfile('marketimages.admin', 'plug', true));
foreach ($mimTabs as $mimTabName) {
    $mimTt->assign([
        'TAB_' . strtoupper($mimTabName) . '_ACTIVE' => $tab === $mimTabName ? 'active' : '',
        'URL_' . strtoupper($mimTabName) => $mimTabUrl($mimTabName),
    ]);
}

$mimOptions = static function (array $values, string $current, ?callable $label = null): string {
    $html = '';
    foreach ($values as $v) {
        $html .= '<option value="' . htmlspecialchars($v, ENT_QUOTES) . '"' . ($v === $current ? ' selected' : '') . '>'
            . htmlspecialchars($label ? $label($v) : $v, ENT_QUOTES) . '</option>';
    }
    return $html;
};
$mimShapes = ['circle', 'rounded', 'rect'];
$mimViewLabel = static fn(string $v): string => Cot::$L['marketimages_view_' . $v] ?? $v;
$mimShapeLabel = static fn(string $s): string => Cot::$L['marketimages_shape_' . $s] ?? $s;
$mimRatioLabel = static fn(string $r): string => $r === 'free' ? (Cot::$L['marketimages_ratio_free'] ?? 'free') : $r;

$mimFilterItem = (int) cot_import('iid', 'G', 'INT');

if ($tab === 'types') {
    foreach (cot_marketimages_types(true, true) as $mimCode => $mimType) {
        $mimTt->assign([
            'T_CODE' => htmlspecialchars($mimCode, ENT_QUOTES),
            'T_TITLE' => htmlspecialchars((string) $mimType['mit_title'], ENT_QUOTES),
            'T_WIDTH' => (int) $mimType['mit_width'],
            'T_HEIGHT' => (int) $mimType['mit_height'],
            'T_MAX' => (int) $mimType['mit_max_items'],
            'T_MINPX' => (int) $mimType['mit_minpx'],
            'T_SORT' => (int) $mimType['mit_sort'],
            'T_ENABLED_CHECKED' => (int) $mimType['mit_enabled'] === 1 ? ' checked' : '',
            'T_RATIO_OPTIONS' => $mimOptions(cot_marketimages_ratios(), (string) $mimType['mit_ratio'], $mimRatioLabel),
            'T_SHAPE_OPTIONS' => $mimOptions($mimShapes, (string) $mimType['mit_shape'], $mimShapeLabel),
            'T_VIEW_OPTIONS' => $mimOptions(cot_marketimages_views(), (string) $mimType['mit_view'], $mimViewLabel),
            'T_COUNT' => (int) Cot::$db->query(
                'SELECT COUNT(*) FROM ' . Cot::$db->marketimages . ' WHERE mim_type = ?',
                [$mimCode]
            )->fetchColumn(),
            'T_ACTION' => cot_url('admin', 'm=other&p=marketimages&a=type_edit'),
            'T_REMOVE_ACTION' => cot_url('admin', 'm=other&p=marketimages&a=type_remove'),
    ]);
        $mimTt->parse('MAIN.TYPE');
    }
}

if ($tab === 'overview') {
    // Statistics
    $mimStat = Cot::$db->query(
        'SELECT COUNT(*) AS n, COUNT(DISTINCT NULLIF(mim_itemid, 0)) AS items, COALESCE(SUM(mim_itemid = 0), 0) AS drafts FROM '
        . Cot::$db->marketimages
    )->fetch();

    $mimTt->assign([
        'STAT_COUNT' => (int) $mimStat['n'],
        'STAT_ITEMS' => (int) $mimStat['items'],
        'STAT_DRAFTS' => (int) $mimStat['drafts'],
    ]);

    // Server capabilities
    $mimGd = function_exists('gd_info') ? gd_info() : [];
    $mimCaps = [
        ['GD + WebP', cot_marketimages_webp_supported(), (string) ($mimGd['GD Version'] ?? '-'), true],
        ['GD AVIF', function_exists('imagecreatefromavif'), '', false],
        ['Imagick (HEIC/HEIF)', cot_marketimages_imagick_ok('heic'), '', false],
        ['Imagick (AVIF/TIFF)', cot_marketimages_imagick_ok('avif') || cot_marketimages_imagick_ok('tiff'), '', false],
        ['EXIF (orientation)', function_exists('exif_read_data'), '', false],
        ['upload_max_filesize', cot_marketimages_ini_bytes(ini_get('upload_max_filesize')) < 0 || cot_marketimages_ini_bytes(ini_get('upload_max_filesize')) >= cot_marketimages_max_bytes(), (string) ini_get('upload_max_filesize'), true],
        ['post_max_size', cot_marketimages_ini_bytes(ini_get('post_max_size')) < 0 || cot_marketimages_ini_bytes(ini_get('post_max_size')) >= cot_marketimages_max_bytes(), (string) ini_get('post_max_size'), true],
        ['memory_limit', true, (string) ini_get('memory_limit'), false],
        [cot_marketimages_dir() . '/ writable', cot_marketimages_ensure_dir() && is_writable(cot_marketimages_root() . cot_marketimages_dir()), '', true],
    ];
    foreach ($mimCaps as $mimCap) {
        $mimTt->assign([
            'CAP_LABEL' => htmlspecialchars($mimCap[0], ENT_QUOTES),
            'CAP_BADGE' => $mimCap[1]
                ? '<span class="badge text-bg-success">OK</span>'
                : ($mimCap[3]
                    ? '<span class="badge text-bg-danger">' . htmlspecialchars(Cot::$L['marketimages_cap_fail'], ENT_QUOTES) . '</span>'
                    : '<span class="badge text-bg-secondary">' . htmlspecialchars(Cot::$L['marketimages_cap_none'], ENT_QUOTES) . '</span>'),
            'CAP_VALUE' => htmlspecialchars($mimCap[2], ENT_QUOTES),
    ]);
        $mimTt->parse('MAIN.CAP');
    }
}

if ($tab === 'recent') {
    // Latest uploads
    $mimWhere = $mimFilterItem > 0 ? ' WHERE a.mim_itemid = ' . $mimFilterItem : '';
    $mimRecent = Cot::$db->query(
        'SELECT a.mim_id, a.mim_itemid, a.mim_type, a.mim_file, a.mim_width, a.mim_height, a.mim_active, m.fieldmrkt_id, m.fieldmrkt_title, m.fieldmrkt_cat, m.fieldmrkt_alias FROM '
        . Cot::$db->marketimages . ' a LEFT JOIN ' . Cot::$db->market . ' m ON m.fieldmrkt_id = a.mim_itemid'
        . $mimWhere . ' ORDER BY a.mim_id DESC LIMIT 40'
    )->fetchAll();
    foreach ($mimRecent as $mimRow) {
        $mimItemId = (int) $mimRow['mim_itemid'];
        $mimTt->assign([
            'R_ID' => (int) $mimRow['mim_id'],
            'R_THUMB' => htmlspecialchars(cot_marketimages_url(cot_marketimages_thumb_rel((string) $mimRow['mim_file'])), ENT_QUOTES),
            'R_URL' => htmlspecialchars(cot_marketimages_url((string) $mimRow['mim_file']), ENT_QUOTES),
            'R_ITEM_ID' => $mimItemId,
            'R_ITEM_TITLE' => $mimItemId > 0
                ? htmlspecialchars((string) ($mimRow['fieldmrkt_title'] ?? '-'), ENT_QUOTES)
                : htmlspecialchars((string) Cot::$L['marketimages_draft'], ENT_QUOTES),
            'R_ITEM_URL' => $mimItemId > 0 && $mimRow['fieldmrkt_title'] !== null
                ? cot_market_url(['fieldmrkt_id' => $mimItemId, 'fieldmrkt_cat' => $mimRow['fieldmrkt_cat'], 'fieldmrkt_alias' => $mimRow['fieldmrkt_alias']])
                : '',
            'R_FILTER_URL' => cot_url('admin', 'm=other&p=marketimages&tab=recent&iid=' . $mimItemId),
            'R_TYPE' => htmlspecialchars((string) $mimRow['mim_type'], ENT_QUOTES),
            'R_DIM' => (int) $mimRow['mim_width'] . '×' . (int) $mimRow['mim_height'],
            'R_ACTIVE' => (int) $mimRow['mim_active'],
            'R_ACTION' => cot_url('admin', 'm=other&p=marketimages&a=delete_image'),
        ]);
        $mimTt->parse('MAIN.RECENT');
    }
}

if ($tab === 'import') {
    cot_marketimages_link((Cot::$cfg['plugins_dir'] ?? 'plugins') . '/marketimages/js/marketimages.admin.js', false);
    // Import from "attacher"
    $mimImpOk = cot_marketimages_attacher_available();
    $mimScan = $mimImpOk ? cot_marketimages_attacher_scan() : ['images' => 0, 'items' => 0, 'orphans' => 0, 'not_images' => 0, 'imported' => 0];
    $mimImpTypes = '';
    foreach (cot_marketimages_types() as $mimCode => $mimType) {
        $mimImpTypes .= '<option value="' . htmlspecialchars($mimCode, ENT_QUOTES) . '">'
            . htmlspecialchars((string) $mimType['mit_title'] . ' (' . $mimCode . ', max ' . (int) $mimType['mit_max_items'] . ')', ENT_QUOTES) . '</option>';
    }
    $mimImpI18n = [];
    foreach (['start', 'resume', 'running', 'paused', 'finished', 'scanned', 'error', 'more', 'no_type', 'confirm_reset', 'resume_hint', 'paused_hint'] as $mimKey) {
        $mimImpI18n[$mimKey] = (string) (Cot::$L['marketimages_imp_js_' . $mimKey] ?? $mimKey);
    }
    $mimTt->assign([
            'IMP_CONFIG' => htmlspecialchars((string) json_encode([
            'endpoint' => cot_url('index', ['r' => 'marketimages'], '', true),
            'token' => (string) Cot::$sys['xk'],
            'total' => (int) $mimScan['images'],
            'i18n' => $mimImpI18n,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES),
        'IMP_SCAN_IMAGES' => (int) $mimScan['images'],
        'IMP_SCAN_ITEMS' => (int) $mimScan['items'],
        'IMP_SCAN_IMPORTED' => (int) $mimScan['imported'],
        'IMP_SCAN_ORPHANS' => (int) $mimScan['orphans'],
        'IMP_SCAN_NOTIMG' => (int) $mimScan['not_images'],
        'IMP_TYPE_OPTIONS' => $mimImpTypes,
    ]);
    $mimTt->parse($mimImpOk ? 'MAIN.IMP_ON' : 'MAIN.IMP_OFF');
}

$mimTt->assign([
    'FORM_ADD_ACTION' => cot_url('admin', 'm=other&p=marketimages&a=type_add'),
    'FORM_CLEANUP_ACTION' => cot_url('admin', 'm=other&p=marketimages&a=cleanup'),
    'FORM_DRAFTS_ACTION' => cot_url('admin', 'm=other&p=marketimages&a=cleanup_drafts'),
    'NEW_RATIO_OPTIONS' => $mimOptions(cot_marketimages_ratios(), '1:1', $mimRatioLabel),
    'NEW_SHAPE_OPTIONS' => $mimOptions($mimShapes, 'rounded', $mimShapeLabel),
    'NEW_VIEW_OPTIONS' => $mimOptions(cot_marketimages_views(), 'tiles', $mimViewLabel),
    'FILTER_IID' => $mimFilterItem > 0 ? $mimFilterItem : '',
    'FILTER_RESET_URL' => $mimSelf,
    'WHITELIST' => htmlspecialchars(implode(', ', array_keys(cot_marketimages_formats()['whitelist'])), ENT_QUOTES),
    'BLACKLIST' => htmlspecialchars(implode(', ', cot_marketimages_formats()['blacklist']), ENT_QUOTES),
    'MAX_MB' => (int) round(cot_marketimages_max_bytes() / 1048576),
    'XP' => cot_xp(),
]);

cot_display_messages($mimTt);

/* === Hook === */
foreach (cot_getextplugins('marketimages.admin.tags') as $pl) {
    include $pl;
}
/* ===== */

$mimTt->parse('MAIN');
$pluginBody = $mimTt->text('MAIN');
