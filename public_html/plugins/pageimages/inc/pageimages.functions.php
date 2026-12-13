<?php
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.functions.php
 *
 * Path:     plugins/pageimages/inc/pageimages.functions.php
 * Purpose:  Core plugin functions: settings, image types, DB access (tables cot_pageimages and cot_pageimages_types),
 *           drafts of unsaved pages, upload / delete / reorder / primary / caption services, access control by the
 *           page module rights, rate limiting, AJAX dispatcher, HTML builders and template tags.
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

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('pageimages', 'plug', 'image');
require_once cot_incfile('pageimages', 'plug', 'remote');

Cot::$db->registerTable('pageimages');
Cot::$db->registerTable('pageimages_types');

/* ============================================================================
 * Settings and helpers
 * ========================================================================== */

/**
 * Plugin setting with a default value.
 *
 * @param mixed $default
 * @return mixed
 */
function cot_pageimages_cfg(string $key, $default = null)
{
    return Cot::$cfg['plugin']['pageimages'][$key] ?? $default;
}

/**
 * Maximum accepted upload size in bytes.
 */
function cot_pageimages_max_bytes(): int
{
    return max(1, (int) cot_pageimages_cfg('max_upload_mb', 12)) * 1024 * 1024;
}

/**
 * The effective PHP upload limit in bytes (min of upload_max_filesize and post_max_size), -1 if unlimited.
 */
function cot_pageimages_php_limit(): int
{
    $a = cot_pageimages_ini_bytes(ini_get('upload_max_filesize'));
    $b = cot_pageimages_ini_bytes(ini_get('post_max_size'));
    if ($a < 0) {
        return $b;
    }
    if ($b < 0) {
        return $a;
    }
    return min($a, $b);
}

/**
 * Relative upload directory without a trailing slash (sanitised: letters, digits, "_", "-", "/").
 */
function cot_pageimages_dir(): string
{
    $dir = (string) cot_pageimages_cfg('upload_dir', 'attach_pages');
    $dir = trim(preg_replace('#[^a-zA-Z0-9_/\-]#', '', $dir), '/');
    $dir = preg_replace('#/{2,}#', '/', $dir);
    if ($dir === '' || str_contains($dir, '..')) {
        $dir = 'attach_pages';
    }
    return $dir;
}

/**
 * Absolute path of the site root (with a trailing slash).
 */
function cot_pageimages_root(): string
{
    $root = Cot::$sys['baseDir'] ?? '';
    return $root !== '' ? rtrim((string) $root, '/\\') . '/' : '';
}

/**
 * Creates the upload directory and protects it (no script execution, no directory listing).
 */
function cot_pageimages_ensure_dir(): bool
{
    $abs = cot_pageimages_root() . cot_pageimages_dir();
    if (!is_dir($abs) && !@mkdir($abs, (int) (Cot::$cfg['dir_perms'] ?? 0755), true) && !is_dir($abs)) {
        return false;
    }
    $htaccess = $abs . '/.htaccess';
    $current = is_file($htaccess) ? (string) @file_get_contents($htaccess) : '';
    // write when missing or when it is our own older version (a customised file is never touched)
    if ($current === '' || (str_contains($current, 'pageimages: only static WebP') && !str_contains($current, 'pageimages-htaccess v2'))) {
        $rules = "# pageimages-htaccess v2: only static WebP images are served from here\n"
            . "Options -Indexes -ExecCGI -MultiViews\n"
            . "<IfModule mod_php.c>\n  php_flag engine off\n</IfModule>\n"
            . "<IfModule mod_php7.c>\n  php_flag engine off\n</IfModule>\n"
            . "RemoveHandler .php .phtml .php3 .php4 .php5 .php7 .php8 .phar\n"
            . "# deny everything, then allow only <name>.webp\n"
            . "<FilesMatch \".*\">\n"
            . "  <IfModule mod_authz_core.c>\n    Require all denied\n  </IfModule>\n"
            . "  <IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n  </IfModule>\n"
            . "</FilesMatch>\n"
            . "<FilesMatch \"(?i)^[a-z0-9_\\-]+\\.webp$\">\n"
            . "  <IfModule mod_authz_core.c>\n    Require all granted\n  </IfModule>\n"
            . "  <IfModule !mod_authz_core.c>\n    Order allow,deny\n    Allow from all\n  </IfModule>\n"
            . "</FilesMatch>\n"
            . "<IfModule mod_headers.c>\n  Header set X-Content-Type-Options \"nosniff\"\n"
            . "  Header set Content-Security-Policy \"default-src 'none'; img-src 'self'; sandbox\"\n"
            . "  Header set Cache-Control \"public, max-age=31536000, immutable\"\n</IfModule>\n";
        @file_put_contents($htaccess, $rules);
    }
    if (!is_file($abs . '/index.html')) {
        @file_put_contents($abs . '/index.html', '<!DOCTYPE html><title>403</title>');
    }
    return true;
}

/**
 * Checks that a stored relative path is a WebP inside the upload directory (protects unlink() from tampered data).
 */
function cot_pageimages_safe_rel(string $path): bool
{
    return $path !== ''
        && !str_contains($path, '..')
        && !str_contains($path, "\0")
        && preg_match('#^[a-zA-Z0-9_/\-]+\.webp$#', $path) === 1
        && str_starts_with($path, cot_pageimages_dir() . '/');
}

/**
 * Relative directory (with a trailing slash) of the images of a page: <upload_dir>/<page id>/
 * e.g. attach_pages/125/. Drafts of a page that is not saved yet live in <upload_dir>/0/ until the page gets its id.
 * The folder name is the page id only, so a page folder holds the files of this page (tens, not thousands).
 */
function cot_pageimages_page_dir(int $pageId): string
{
    return cot_pageimages_dir() . '/' . max(0, $pageId) . '/';
}

/**
 * Deletes a stored file by its relative path (only if the path is safe) and removes the page folder when it became
 * empty (rmdir fails silently while it still contains files; the upload root itself is never removed).
 */
function cot_pageimages_unlink(string $rel): void
{
    if ($rel === '' || !cot_pageimages_safe_rel($rel)) {
        return;
    }
    $root = cot_pageimages_root();
    $abs = $root . $rel;
    if (is_file($abs)) {
        @unlink($abs);
    }
    $dir = dirname($rel);
    if ($dir !== cot_pageimages_dir() && preg_match('/^\d+$/', basename($dir))) {
        @rmdir($root . $dir);
    }
}

/**
 * Public URL of a stored file.
 */
function cot_pageimages_url(string $rel): string
{
    return $rel === '' ? '' : (defined('COT_SITE_URI') ? COT_SITE_URI : '/') . $rel;
}

/**
 * Localised message for an error / info code. Extra arguments are passed to sprintf().
 */
function cot_pageimages_msg(string $code, array $args = []): string
{
    $key = 'pageimages_err_' . $code;
    $text = Cot::$L[$key] ?? (Cot::$L['pageimages_err_unknown'] ?? 'Error');
    return $args ? vsprintf($text, $args) : $text;
}

/* ============================================================================
 * Image types
 * ========================================================================== */

/**
 * Allowed aspect ratios in the admin panel and in the crop dialog.
 *
 * @return string[]
 */
function cot_pageimages_ratios(): array
{
    return ['free', '1:1', '4:5', '3:4', '2:3', '5:4', '4:3', '3:2', '16:10', '16:9', '2:1', '3:1', '16:5', '21:9'];
}

/**
 * Gallery templates (tpl/pageimages.gallery.<name>.tpl).
 *
 * @return string[]
 */
function cot_pageimages_views(): array
{
    return ['tiles', 'carousel', 'amazon'];
}

/**
 * Inserts the default types when the types table is empty.
 */
function cot_pageimages_seed_types(): void
{
    $count = (int) Cot::$db->query('SELECT COUNT(*) FROM ' . Cot::$db->pageimages_types)->fetchColumn();
    if ($count > 0) {
        return;
    }
    // code, title, width, height, ratio, max items, shape, view, min longest side, sort
    $defaults = [
        ['cover', 'Cover', 1920, 600, '16:5', 1, 'rect', 'tiles', 800, 10],
        ['photo', 'Photo tiles', 1600, 1600, 'free', 24, 'rounded', 'tiles', 100, 20],
        ['slider', 'Slider', 1600, 1600, 'free', 12, 'rounded', 'carousel', 300, 30],
    ];
    foreach ($defaults as $d) {
        Cot::$db->insert(Cot::$db->pageimages_types, [
            'pit_code' => $d[0], 'pit_title' => $d[1], 'pit_width' => $d[2], 'pit_height' => $d[3],
            'pit_ratio' => $d[4], 'pit_max_items' => $d[5], 'pit_shape' => $d[6], 'pit_view' => $d[7],
            'pit_minpx' => $d[8], 'pit_sort' => $d[9], 'pit_enabled' => 1,
        ]);
    }
}

/**
 * Image types keyed by code.
 *
 * @return array<string, array<string, mixed>>
 */
function cot_pageimages_types(bool $all = false, bool $refresh = false): array
{
    static $cache = [];
    $k = $all ? 'all' : 'on';
    if (isset($cache[$k]) && !$refresh) {
        return $cache[$k];
    }
    $sql = 'SELECT * FROM ' . Cot::$db->pageimages_types . ($all ? '' : ' WHERE pit_enabled = 1')
        . ' ORDER BY pit_sort ASC, pit_code ASC';
    $types = [];
    try {
        foreach (Cot::$db->query($sql)->fetchAll() as $row) {
            $types[$row['pit_code']] = $row;
        }
    } catch (Throwable $e) {
        $types = [];
    }

    return $cache[$k] = $types;
}

/**
 * Human title of a type: localised if the language file has "pageimages_type_<code>", otherwise from the DB.
 */
function cot_pageimages_type_title(array $type): string
{
    return Cot::$L['pageimages_type_' . $type['pit_code']] ?? (string) $type['pit_title'];
}

/**
 * Effective maximum number of images of a type. A single-image type (cover) stays 1. For types with many images
 * the plugin settings "max_tiles" (views tiles / amazon) and "max_slider" (view carousel) win when they are > 0;
 * 0 means "use the number set in the type itself" (admin, tab "Image types"). Imports ignore this limit.
 *
 * @param array<string, mixed> $type
 */
function cot_pageimages_type_max(array $type): int
{
    $own = max(1, (int) ($type['pit_max_items'] ?? 1));
    if ($own <= 1) {
        return 1;
    }
    $key = (($type['pit_view'] ?? 'tiles') === 'carousel') ? 'max_slider' : 'max_tiles';
    $cfg = (int) cot_pageimages_cfg($key, 0);

    return $cfg > 0 ? max(2, min(500, $cfg)) : $own;
}

/**
 * Validates and saves an image type from admin form data.
 *
 * @param array<string, mixed> $d
 * @return string '' on success or an error code
 */
function cot_pageimages_type_save(array $d, bool $isNew): string
{
    $code = strtolower((string) ($d['code'] ?? ''));
    if (!preg_match('/^[a-z][a-z0-9_]{1,31}$/', $code)) {
        return 'type_code';
    }
    $ratio = (string) ($d['ratio'] ?? 'free');
    if (!in_array($ratio, cot_pageimages_ratios(), true)) {
        return 'type_ratio';
    }
    $shape = in_array($d['shape'] ?? '', ['circle', 'rounded', 'rect'], true) ? $d['shape'] : 'rounded';
    $view = in_array($d['view'] ?? '', cot_pageimages_views(), true) ? $d['view'] : 'tiles';
    $title = trim(mb_substr(strip_tags((string) ($d['title'] ?? '')), 0, 64));
    $row = [
        'pit_title' => $title !== '' ? $title : $code,
        'pit_width' => max(32, min(4096, (int) ($d['width'] ?? 1600))),
        'pit_height' => max(32, min(4096, (int) ($d['height'] ?? 1600))),
        'pit_ratio' => $ratio,
        'pit_max_items' => max(1, min(100, (int) ($d['max_items'] ?? 1))),
        'pit_shape' => $shape,
        'pit_view' => $view,
        'pit_minpx' => max(16, min(2048, (int) ($d['minpx'] ?? 64))),
        'pit_sort' => max(-999, min(999, (int) ($d['sort'] ?? 0))),
        'pit_enabled' => !empty($d['enabled']) ? 1 : 0,
    ];

    $exists = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->pageimages_types . ' WHERE pit_code = ?',
        [$code]
    )->fetchColumn() > 0;

    if ($isNew) {
        if ($exists) {
            return 'type_exists';
        }
        $row['pit_code'] = $code;
        Cot::$db->insert(Cot::$db->pageimages_types, $row);
    } else {
        if (!$exists) {
            return 'bad_type';
        }
        Cot::$db->update(Cot::$db->pageimages_types, $row, 'pit_code = ?', [$code]);
    }
    cot_pageimages_types(true, true);
    cot_pageimages_types(false, true);

    return '';
}

/**
 * Removes a type together with ALL its images (files and rows).
 */
function cot_pageimages_type_remove(string $code): int
{
    $removed = 0;
    $rows = Cot::$db->query(
        'SELECT * FROM ' . Cot::$db->pageimages . ' WHERE pim_type = ?',
        [$code]
    )->fetchAll();
    foreach ($rows as $row) {
        cot_pageimages_unlink((string) $row['pim_file']);
        cot_pageimages_unlink((string) $row['pim_thumb']);
        $removed++;
    }
    Cot::$db->delete(Cot::$db->pageimages, 'pim_type = ?', [$code]);
    Cot::$db->delete(Cot::$db->pageimages_types, 'pit_code = ?', [$code]);
    cot_pageimages_cache(null, null, true);
    cot_pageimages_types(true, true);
    cot_pageimages_types(false, true);

    return $removed;
}

/* ============================================================================
 * Images in DB (saved pages)
 * ========================================================================== */

/**
 * Request-level cache of all image rows per page.
 *
 * @param int|null $pageId
 * @param array<int, array<string, mixed>>|null $set
 * @return array<int, array<int, array<string, mixed>>>|array<int, array<string, mixed>>
 */
function cot_pageimages_cache(?int $pageId = null, ?array $set = null, bool $forget = false): array
{
    static $cache = [];
    if ($pageId === null && $forget) {
        $cache = [];
        return [];
    }
    if ($pageId !== null && $forget) {
        unset($cache[$pageId]);
    }
    if ($pageId !== null && $set !== null) {
        $cache[$pageId] = $set;
    }
    return $pageId === null ? $cache : ($cache[$pageId] ?? []);
}

/**
 * All image rows of a saved page, ordered: primary first, then by sort. One query per page per request.
 *
 * @return array<int, array<string, mixed>>
 */
function cot_pageimages_page_rows(int $pageId): array
{
    if ($pageId < 1) {
        return [];
    }
    $all = cot_pageimages_cache();
    if (isset($all[$pageId])) {
        return $all[$pageId];
    }
    $rows = Cot::$db->query(
        'SELECT * FROM ' . Cot::$db->pageimages
        . " WHERE pim_pageid = ? AND pim_token = '' ORDER BY pim_type ASC, pim_active DESC, pim_sort ASC, pim_id ASC",
        [$pageId]
    )->fetchAll();
    cot_pageimages_cache($pageId, $rows);

    return $rows;
}

/**
 * Loads rows for many pages with ONE query (call it before rendering a list to avoid one query per page).
 *
 * @param int[] $ids
 */
function cot_pageimages_prefetch(array $ids): void
{
    $cached = cot_pageimages_cache();
    $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $i): bool => $i > 0 && !isset($cached[$i]))));
    if (!$ids) {
        return;
    }
    foreach (array_chunk($ids, 500) as $chunk) {
        $in = implode(',', $chunk);
        $by = array_fill_keys($chunk, []);
        $sql = 'SELECT * FROM ' . Cot::$db->pageimages . " WHERE pim_pageid IN ($in) AND pim_token = ''"
            . ' ORDER BY pim_pageid ASC, pim_type ASC, pim_active DESC, pim_sort ASC, pim_id ASC';
        foreach (Cot::$db->query($sql)->fetchAll() as $row) {
            $by[(int) $row['pim_pageid']][] = $row;
        }
        foreach ($by as $pid => $rows) {
            cot_pageimages_cache((int) $pid, $rows);
        }
    }
}

/**
 * Rows of one type for a saved page.
 *
 * @return array<int, array<string, mixed>>
 */
function cot_pageimages_rows_of(int $pageId, string $type): array
{
    return array_values(array_filter(
        cot_pageimages_page_rows($pageId),
        static fn(array $r): bool => $r['pim_type'] === $type
    ));
}

/**
 * The primary (active) image per type for a page.
 *
 * @return array<string, array<string, mixed>>
 */
function cot_pageimages_active(int $pageId): array
{
    $out = [];
    foreach (cot_pageimages_page_rows($pageId) as $row) {
        if ((int) $row['pim_active'] === 1 && !isset($out[$row['pim_type']])) {
            $out[$row['pim_type']] = $row;
        }
    }
    return $out;
}

/**
 * Row -> array for JSON and templates.
 *
 * @param array<string, mixed> $r
 * @return array<string, mixed>
 */
function cot_pageimages_public(array $r): array
{
    return [
        'id' => (int) $r['pim_id'],
        'type' => (string) $r['pim_type'],
        'url' => cot_pageimages_url((string) $r['pim_file']),
        'thumb' => cot_pageimages_url((string) ($r['pim_thumb'] !== '' ? $r['pim_thumb'] : $r['pim_file'])),
        'w' => (int) $r['pim_width'],
        'h' => (int) $r['pim_height'],
        'size' => (int) $r['pim_size'],
        'orig' => (int) $r['pim_origsize'],
        'alt' => (string) $r['pim_alt'],
        'active' => (int) $r['pim_active'] === 1,
        'created' => (int) $r['pim_created'],
    ];
}

/**
 * Rows of a scope: a saved page, or a draft (page id 0 + token + uploader).
 *
 * @return array<int, array<string, mixed>>
 */
function cot_pageimages_scope_rows(int $pageId, string $token = ''): array
{
    if ($pageId > 0) {
        return cot_pageimages_page_rows($pageId);
    }
    if (!cot_pageimages_token_valid($token)) {
        return [];
    }
    return Cot::$db->query(
        'SELECT * FROM ' . Cot::$db->pageimages
        . ' WHERE pim_pageid = 0 AND pim_token = ? AND pim_userid = ? ORDER BY pim_type ASC, pim_active DESC, pim_sort ASC, pim_id ASC',
        [$token, (int) (Cot::$usr['id'] ?? 0)]
    )->fetchAll();
}

/* ============================================================================
 * Drafts (images of a page that is not saved yet)
 * ========================================================================== */

/**
 * Is the string shaped like a draft token (32 lowercase hex characters)?
 */
function cot_pageimages_token_valid(string $token): bool
{
    return preg_match('/^[a-f0-9]{32}$/', $token) === 1;
}

/**
 * Was this draft token issued to the current session?
 */
function cot_pageimages_draft_ok(string $token): bool
{
    return cot_pageimages_token_valid($token) && isset($_SESSION['pim_drafts'][$token]);
}

/**
 * Returns the draft token of the "add page" form: the one posted by the form (if it belongs to this session)
 * or a new one. The session keeps the 10 newest tokens.
 */
function cot_pageimages_draft_token(): string
{
    $posted = (string) cot_import('pimg_draft', 'P', 'ALP');
    if (cot_pageimages_draft_ok($posted)) {
        return $posted;
    }
    $drafts = (array) ($_SESSION['pim_drafts'] ?? []);
    $token = bin2hex(random_bytes(16));
    $drafts[$token] = (int) Cot::$sys['now'];
    if (count($drafts) > 10) {
        asort($drafts);
        $drafts = array_slice($drafts, -10, null, true);
    }
    $_SESSION['pim_drafts'] = $drafts;

    return $token;
}

/**
 * Attaches the draft images to a freshly created page: moves the files from <upload_dir>/0/ to
 * <upload_dir>/<page id>/ and updates the rows. A row is changed only after its files were moved;
 * on any problem the files of that row are moved back and the row stays a draft (cleaned later).
 *
 * @return int number of attached images
 */
function cot_pageimages_bind_draft(string $token, int $pageId): int
{
    $me = (int) (Cot::$usr['id'] ?? 0);
    if ($pageId < 1 || $me < 1 || !cot_pageimages_draft_ok($token)) {
        return 0;
    }
    $lock = 'pim_bind_' . substr($token, 0, 16);
    if (!(bool) Cot::$db->query('SELECT GET_LOCK(?, 8)', [$lock])->fetchColumn()) {
        return 0;
    }
    $bound = 0;
    try {
        $rows = Cot::$db->query(
            'SELECT * FROM ' . Cot::$db->pageimages . ' WHERE pim_pageid = 0 AND pim_token = ? AND pim_userid = ? ORDER BY pim_id ASC',
            [$token, $me]
        )->fetchAll();
        $root = cot_pageimages_root();
        $want = cot_pageimages_page_dir($pageId);
        $dir = $root . $want;
        if ($rows && !is_dir($dir) && !@mkdir($dir, (int) (Cot::$cfg['dir_perms'] ?? 0755), true) && !is_dir($dir)) {
            return 0;
        }
        foreach ($rows as $row) {
            $plan = [];
            $ok = true;
            foreach (['pim_file', 'pim_thumb'] as $col) {
                $old = (string) $row[$col];
                if ($old === '') {
                    continue;
                }
                $target = $want . basename($old);
                if (!cot_pageimages_safe_rel($old) || !is_file($root . $old) || !cot_pageimages_safe_rel($target) || file_exists($root . $target)) {
                    $ok = false;
                    break;
                }
                $plan[$col] = [$old, $target];
            }
            if (!$ok || !$plan) {
                continue;
            }
            $done = [];
            $failed = false;
            foreach ($plan as $col => [$old, $target]) {
                if (!@rename($root . $old, $root . $target)) {
                    $failed = true;
                    break;
                }
                $done[$col] = [$old, $target];
            }
            $data = ['pim_pageid' => $pageId, 'pim_token' => '', 'pim_updated' => (int) Cot::$sys['now']];
            foreach ($done as $col => [, $target]) {
                $data[$col] = $target;
            }
            try {
                if ($failed) {
                    throw new RuntimeException('rename failed');
                }
                Cot::$db->update(Cot::$db->pageimages, $data, 'pim_id = ?', [(int) $row['pim_id']]);
                $bound++;
                // the shared draft folder is removed once the last draft has left it (rmdir fails while it has files)
                @rmdir($root . cot_pageimages_dir() . '/0');
            } catch (Throwable $e) {
                foreach ($done as [$old, $target]) {
                    @rename($root . $target, $root . $old);
                }
            }
        }
    } finally {
        Cot::$db->query('SELECT RELEASE_LOCK(?)', [$lock]);
    }
    unset($_SESSION['pim_drafts'][$token]);
    cot_pageimages_cache($pageId, null, true);

    return $bound;
}

/**
 * Removes drafts older than $olderThan seconds (pages that were never saved).
 *
 * @return int number of removed images
 */
function cot_pageimages_cleanup_drafts(int $olderThan = 86400, int $limit = 200): int
{
    $ids = Cot::$db->query(
        'SELECT pim_id FROM ' . Cot::$db->pageimages
        . ' WHERE pim_pageid = 0 AND pim_created < ? ORDER BY pim_id ASC LIMIT ' . max(1, $limit),
        [(int) Cot::$sys['now'] - max(60, $olderThan)]
    )->fetchAll(PDO::FETCH_COLUMN);
    $n = 0;
    foreach ($ids as $id) {
        if (cot_pageimages_delete((int) $id, true) === '') {
            $n++;
        }
    }
    return $n;
}

/* ============================================================================
 * Rights
 * ========================================================================== */

/**
 * Owner and category of a saved page (one query per page per request), or null.
 *
 * @return array{cat:string,owner:int}|null
 */
function cot_pageimages_page_info(int $pageId): ?array
{
    static $cache = [];
    if ($pageId < 1) {
        return null;
    }
    if (!array_key_exists($pageId, $cache)) {
        $r = Cot::$db->query(
            'SELECT page_cat, page_ownerid FROM ' . cot_pageimages_pages_table() . ' WHERE page_id = ?',
            [$pageId]
        )->fetch();
        $cache[$pageId] = $r ? ['cat' => (string) $r['page_cat'], 'owner' => (int) $r['page_ownerid']] : null;
    }
    return $cache[$pageId];
}

/**
 * Is the current user allowed to manage images of a page? Same rule as the page edit form:
 * an administrator of the page category, or the owner who has the write right in it.
 * $pageId = 0 means the draft of the "add page" form: needs the write right in some category and a token of this session.
 */
function cot_pageimages_can_manage(int $pageId, string $token = ''): bool
{
    $me = (int) (Cot::$usr['id'] ?? 0);
    if ($me < 1 || !cot_auth('plug', 'pageimages', 'W')) {
        return false;
    }
    if ($pageId === 0) {
        return cot_pageimages_draft_ok($token) && cot_auth('page', 'any', 'W');
    }
    $page = cot_pageimages_page_info($pageId);
    if ($page === null) {
        return false;
    }
    [, $write, $admin] = cot_auth('page', $page['cat'], 'RWA');

    return (bool) $admin || ((bool) $write && $page['owner'] === $me);
}

/**
 * Is the current user allowed to change this image row (a draft row needs its own session token)?
 *
 * @param array<string, mixed> $row
 */
function cot_pageimages_can_row(array $row): bool
{
    if ((int) $row['pim_pageid'] > 0) {
        return cot_pageimages_can_manage((int) $row['pim_pageid']);
    }
    $me = (int) (Cot::$usr['id'] ?? 0);

    return $me > 0
        && (int) $row['pim_userid'] === $me
        && cot_pageimages_can_manage(0, (string) $row['pim_token']);
}

/**
 * Drops the static page cache of an item (item page, its category list, the index) the way the core does it after
 * an item change (Cot::$cache->static->clearByUri), so visitors do not see an old gallery. Only if the core cache is
 * enabled for the module ("cache_page", "cache_index"). Drafts (id 0) have no public page. Once per request and item.
 */
function cot_pageimages_purge_cache(int $pageId): void
{
    static $done = [];
    if ($pageId < 1 || isset($done[$pageId]) || empty(Cot::$cache) || empty(Cot::$cache->static)) {
        return;
    }
    $done[$pageId] = true;
    $byItem = !empty(Cot::$cfg['cache_page']);
    $byIndex = !empty(Cot::$cfg['cache_index']);
    if (!$byItem && !$byIndex) {
        return;
    }
    try {
        if ($byItem && function_exists('cot_page_url')) {
            $r = Cot::$db->query('SELECT page_id, page_cat, page_alias FROM ' . cot_pageimages_pages_table() . ' WHERE page_id = ?', [$pageId])->fetch();
            if ($r) {
                Cot::$cache->static->clearByUri(cot_page_url($r));
                Cot::$cache->static->clearByUri(cot_url('page', ['c' => $r['page_cat']]));
            }
        }
        if ($byIndex) {
            Cot::$cache->static->clear('index');
        }
    } catch (Throwable $e) {
        error_log('pageimages purge cache: ' . $e->getMessage());
    }
}

/* ============================================================================
 * Changes: delete, primary, order, caption
 * ========================================================================== */

/**
 * Deletes one image (files + row) and promotes another image to primary if needed. Rights are checked.
 *
 * @return string '' on success or an error code
 */
function cot_pageimages_delete(int $id, bool $skipRights = false): string
{
    $row = Cot::$db->query('SELECT * FROM ' . Cot::$db->pageimages . ' WHERE pim_id = ?', [$id])->fetch();
    if (!$row) {
        return 'not_found';
    }
    if (!$skipRights && !cot_pageimages_can_row($row)) {
        return 'forbidden';
    }
    $pageId = (int) $row['pim_pageid'];

    cot_pageimages_unlink((string) $row['pim_file']);
    cot_pageimages_unlink((string) $row['pim_thumb']);
    Cot::$db->delete(Cot::$db->pageimages, 'pim_id = ?', [$id]);

    if ((int) $row['pim_active'] === 1) {
        $next = Cot::$db->query(
            'SELECT pim_id FROM ' . Cot::$db->pageimages
            . ' WHERE pim_pageid = ? AND pim_token = ? AND pim_userid = ? AND pim_type = ? ORDER BY pim_sort ASC, pim_id ASC LIMIT 1',
            [$pageId, (string) $row['pim_token'], (int) $row['pim_userid'], $row['pim_type']]
        )->fetchColumn();
        if ($next) {
            Cot::$db->update(Cot::$db->pageimages, ['pim_active' => 1], 'pim_id = ?', [(int) $next]);
        }
    }
    cot_pageimages_cache($pageId, null, true);
    cot_pageimages_purge_cache($pageId);

    /* === Hook === */
    foreach (cot_getextplugins('pageimages.delete.done') as $pl) {
        include $pl;
    }
    /* ===== */

    return '';
}

/**
 * Deletes all images of a page that is being deleted. The rows go away at once (inside the page delete
 * transaction); the files are removed at the end of the request, and only if the rows are really gone
 * (the transaction may be rolled back).
 *
 * @return int number of images
 */
function cot_pageimages_delete_page(int $pageId): int
{
    if ($pageId < 1) {
        return 0;
    }
    $rows = Cot::$db->query('SELECT pim_id, pim_file, pim_thumb FROM ' . Cot::$db->pageimages . ' WHERE pim_pageid = ?', [$pageId])->fetchAll();
    if (!$rows) {
        return 0;
    }
    $ids = array_map(static fn(array $r): int => (int) $r['pim_id'], $rows);
    $files = [];
    foreach ($rows as $r) {
        $files[] = (string) $r['pim_file'];
        $files[] = (string) $r['pim_thumb'];
    }
    Cot::$db->delete(Cot::$db->pageimages, 'pim_pageid = ?', [$pageId]);
    cot_pageimages_cache($pageId, null, true);

    register_shutdown_function(static function () use ($ids, $files): void {
        try {
            $left = (int) Cot::$db->query(
                'SELECT COUNT(*) FROM ' . Cot::$db->pageimages . ' WHERE pim_id IN (' . implode(',', $ids) . ')'
            )->fetchColumn();
        } catch (Throwable $e) {
            return;
        }
        if ($left === 0) {
            foreach ($files as $rel) {
                cot_pageimages_unlink($rel);
            }
        }
    });

    return count($rows);
}

/**
 * Makes an image the primary one of its type (cover of a list, first slide).
 *
 * @return string '' on success or an error code
 */
function cot_pageimages_set_primary(int $id): string
{
    $row = Cot::$db->query('SELECT * FROM ' . Cot::$db->pageimages . ' WHERE pim_id = ?', [$id])->fetch();
    if (!$row) {
        return 'not_found';
    }
    if (!cot_pageimages_can_row($row)) {
        return 'forbidden';
    }
    $where = 'pim_pageid = ? AND pim_token = ? AND pim_userid = ? AND pim_type = ?';
    $args = [(int) $row['pim_pageid'], (string) $row['pim_token'], (int) $row['pim_userid'], $row['pim_type']];
    Cot::$db->update(Cot::$db->pageimages, ['pim_active' => 0], $where, $args);
    Cot::$db->update(Cot::$db->pageimages, ['pim_active' => 1, 'pim_updated' => (int) Cot::$sys['now']], 'pim_id = ?', [$id]);
    cot_pageimages_cache((int) $row['pim_pageid'], null, true);
    cot_pageimages_purge_cache((int) $row['pim_pageid']);

    return '';
}

/**
 * Saves a new order of the images of one type. All ids must belong to the scope and the type.
 *
 * @param int[] $ids
 * @return string '' on success or an error code
 */
function cot_pageimages_reorder(int $pageId, string $token, string $type, array $ids): string
{
    if (!cot_pageimages_can_manage($pageId, $token)) {
        return 'forbidden';
    }
    $ids = array_values(array_unique(array_map('intval', $ids)));
    $own = [];
    foreach (cot_pageimages_scope_rows($pageId, $token) as $r) {
        if ($r['pim_type'] === $type) {
            $own[] = (int) $r['pim_id'];
        }
    }
    sort($own);
    $check = $ids;
    sort($check);
    if (!$ids || $own !== $check) {
        return 'bad_order';
    }
    // one atomic statement instead of one UPDATE per image
    $case = '';
    $args = [];
    foreach ($ids as $i => $id) {
        $case .= ' WHEN ? THEN ?';
        $args[] = $id;
        $args[] = ($i + 1) * 10;
    }
    Cot::$db->query(
        'UPDATE ' . Cot::$db->pageimages . ' SET pim_sort = CASE pim_id' . $case . ' END WHERE pim_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')',
        array_merge($args, $ids)
    );
    cot_pageimages_cache($pageId, null, true);
    cot_pageimages_purge_cache($pageId);

    return '';
}

/**
 * Saves a caption (alt text) of an image.
 *
 * @return string '' on success or an error code
 */
function cot_pageimages_set_caption(int $id, string $alt): string
{
    $row = Cot::$db->query('SELECT * FROM ' . Cot::$db->pageimages . ' WHERE pim_id = ?', [$id])->fetch();
    if (!$row) {
        return 'not_found';
    }
    if (!cot_pageimages_can_row($row)) {
        return 'forbidden';
    }
    $alt = preg_replace('/[\x00-\x1F\x7F]/u', '', strip_tags($alt)) ?? '';
    $alt = trim(mb_substr($alt, 0, 160));
    Cot::$db->update(Cot::$db->pageimages, ['pim_alt' => $alt, 'pim_updated' => (int) Cot::$sys['now']], 'pim_id = ?', [$id]);
    cot_pageimages_cache((int) $row['pim_pageid'], null, true);
    cot_pageimages_purge_cache((int) $row['pim_pageid']);

    return '';
}

/* ============================================================================
 * Upload
 * ========================================================================== */

/**
 * Per-user rate limit: DB rows of the last hour + a session window (the DB part alone could be bypassed
 * by upload/delete loops, the session part alone by new sessions).
 */
function cot_pageimages_rate_ok(int $userId): bool
{
    $limit = (int) cot_pageimages_cfg('uploads_per_hour', 60);
    if ($limit <= 0) {
        return true;
    }
    $now = (int) Cot::$sys['now'];
    $db = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->pageimages . ' WHERE pim_userid = ? AND pim_created > ?',
        [$userId, $now - 3600]
    )->fetchColumn();
    if ($db >= $limit) {
        return false;
    }
    $win = array_filter((array) ($_SESSION['pim_uploads'] ?? []), static fn($t): bool => (int) $t > $now - 3600);
    if (count($win) >= $limit) {
        $_SESSION['pim_uploads'] = array_values($win);
        return false;
    }
    $win[] = $now;
    $_SESSION['pim_uploads'] = array_values($win);

    return true;
}

/**
 * Processes a file that is already on disk: validates, decodes, crops, converts to WebP, stores, inserts the row.
 * The caller is responsible for rights and the CSRF token. The source file is never stored.
 * File name: <upload_dir>/<page id>/<image id>-<16 random hex>.webp (+ "-t.webp" thumbnail).
 *
 * @param array{crop?:array,check_rate?:bool,token?:string,userid?:int,src?:string,alt?:string,unlimited?:bool} $opts
 *        token: draft token issued to this session (only for $pageId = 0); userid: uploader (default: current user);
 *        src: origin marker of an imported image, e.g. "attacher:1417" (needs the pim_src column, see
 *        cot_pageimages_ensure_schema()); alt: caption to store with the image
 * @return array{ok:bool,error?:string,args?:array,row?:array,duplicate?:bool}
 */
function cot_pageimages_ingest(int $pageId, string $typeCode, string $path, string $origName, array $opts = []): array
{
    $opts += ['crop' => [], 'check_rate' => true, 'token' => '', 'userid' => (int) (Cot::$usr['id'] ?? 0), 'src' => '', 'alt' => '', 'unlimited' => false, 'purge' => true];
    $fail = static fn(string $e, array $a = []): array => ['ok' => false, 'error' => $e, 'args' => $a];

    $userId = (int) $opts['userid'];
    $token = $pageId > 0 ? '' : (string) $opts['token'];
    if ($pageId < 0 || ($pageId === 0 && !cot_pageimages_draft_ok($token))) {
        return $fail('forbidden');
    }

    $types = cot_pageimages_types();
    if (!isset($types[$typeCode])) {
        return $fail('bad_type');
    }
    $type = $types[$typeCode];

    $size = (int) @filesize($path);
    if ($size <= 0) {
        return $fail('no_file');
    }
    $maxBytes = cot_pageimages_max_bytes();
    if ($size > $maxBytes) {
        return $fail('too_large_cfg', [(int) round($maxBytes / 1048576)]);
    }
    $nameError = cot_pageimages_validate_name($origName);
    if ($nameError !== '') {
        return $fail($nameError);
    }
    $fmt = cot_pageimages_sniff($path);
    if ($fmt === '' || !in_array($fmt, cot_pageimages_allowed_formats(), true)) {
        return $fail('bad_format');
    }
    if (!cot_pageimages_webp_supported()) {
        return $fail('no_webp');
    }
    if ($fmt === 'heic' && !cot_pageimages_imagick_ok('heic')) {
        return $fail('heic_unsupported');
    }
    if (!cot_pageimages_ensure_dir()) {
        return $fail('save_failed');
    }

    $lock = 'pim_' . $pageId . '_' . substr($token, 0, 16);
    $locked = (bool) Cot::$db->query('SELECT GET_LOCK(?, 8)', [$lock])->fetchColumn();
    if (!$locked) {
        return $fail('busy');
    }
    $written = [];
    $insertedId = 0;
    try {
        if ($opts['check_rate'] && !cot_pageimages_rate_ok($userId)) {
            return $fail('rate');
        }
        if ($pageId === 0 && $opts['check_rate']) {
            // a cap that does not depend on the session: a user cannot pile up drafts with new sessions
            $drafts = (int) Cot::$db->query(
                'SELECT COUNT(*) FROM ' . Cot::$db->pageimages . ' WHERE pim_pageid = 0 AND pim_userid = ?',
                [$userId]
            )->fetchColumn();
            if ($drafts >= 100) {
                return $fail('drafts');
            }
        }

        $single = cot_pageimages_type_max($type) <= 1;
        cot_pageimages_cache($pageId, null, true);
        if ($pageId > 0) {
            // images of a saved page may come from different editors: the scope is the page, not the uploader
            $existing = (array) Cot::$db->query(
                'SELECT * FROM ' . Cot::$db->pageimages
                . " WHERE pim_pageid = ? AND pim_token = '' AND pim_type = ? ORDER BY pim_active DESC, pim_sort ASC",
                [$pageId, $typeCode]
            )->fetchAll();
        } else {
            $existing = (array) Cot::$db->query(
                'SELECT * FROM ' . Cot::$db->pageimages
                . ' WHERE pim_pageid = 0 AND pim_token = ? AND pim_userid = ? AND pim_type = ? ORDER BY pim_active DESC, pim_sort ASC',
                [$token, $userId, $typeCode]
            )->fetchAll();
        }
        if (!$single && empty($opts['unlimited']) && count($existing) >= cot_pageimages_type_max($type)) {
            return $fail('quota', [cot_pageimages_type_max($type)]);
        }

        $dim = cot_pageimages_probe($path, $fmt);
        if ($dim === null) {
            return $fail('corrupt');
        }
        $maxPx = (int) cot_pageimages_cfg('max_megapixels', 64) * 1000000;
        if ($dim[0] * $dim[1] > $maxPx) {
            return $fail('too_many_pixels', [(int) cot_pageimages_cfg('max_megapixels', 64)]);
        }
        // the minimum applies to the LONGEST side: a 16:5 cover is only 600 px tall after cropping
        if (max($dim) < (int) $type['pit_minpx']) {
            return $fail('too_small', [(int) $type['pit_minpx']]);
        }
        if (!cot_pageimages_ensure_memory($dim[0], $dim[1])) {
            return $fail('too_many_pixels', [(int) cot_pageimages_cfg('max_megapixels', 64)]);
        }

        $src = cot_pageimages_load($path, $fmt);
        if ($src === null) {
            return $fail('corrupt');
        }
        $crop = [];
        foreach (['x', 'y', 'w', 'h'] as $k) {
            $crop[$k] = (int) ($opts['crop'][$k] ?? 0);
        }
        $main = cot_pageimages_fit($src, $type, $crop);
        unset($src);

        $quality = (int) cot_pageimages_cfg('webp_quality', 82);
        $maxKb = max(50, (int) cot_pageimages_cfg('max_output_kb', 600));
        $bin = cot_pageimages_encode($main, $quality, $maxKb * 1024);
        if ($bin === '') {
            return $fail('save_failed');
        }
        $hash = sha1($bin);

        foreach ($existing as $e) {
            if (hash_equals((string) $e['pim_hash'], $hash)) {
                return ['ok' => true, 'duplicate' => true, 'row' => $e];
            }
        }

        $now = (int) Cot::$sys['now'];
        $sortMax = 0;
        foreach ($existing as $e) {
            $sortMax = max($sortMax, (int) $e['pim_sort']);
        }

        // the row first: its id is part of the file name
        $data = [
            'pim_pageid' => $pageId,
            'pim_token' => $token,
            'pim_userid' => $userId,
            'pim_type' => $typeCode,
            'pim_file' => '',
            'pim_thumb' => '',
            'pim_width' => imagesx($main),
            'pim_height' => imagesy($main),
            'pim_size' => strlen($bin),
            'pim_origsize' => $size,
            'pim_origfmt' => $fmt,
            'pim_hash' => $hash,
            'pim_alt' => trim(mb_substr(preg_replace('/[\x00-\x1F\x7F]/u', '', strip_tags((string) $opts['alt'])) ?? '', 0, 160)),
            'pim_active' => ($single || !$existing) ? 1 : 0,
            'pim_sort' => $sortMax + 10,
            'pim_ip' => mb_substr((string) (Cot::$usr['ip'] ?? ''), 0, 45),
            'pim_created' => $now,
            'pim_updated' => $now,
        ];
        if ((string) $opts['src'] !== '') {
            $data['pim_src'] = mb_substr((string) $opts['src'], 0, 40);
        }
        Cot::$db->insert(Cot::$db->pageimages, $data);
        $insertedId = (int) Cot::$db->lastInsertId();
        $data['pim_id'] = $insertedId;

        $stem = cot_pageimages_page_dir($pageId) . $insertedId . '-' . bin2hex(random_bytes(8));
        $relMain = $stem . '.webp';
        $relThumb = '';
        if (!cot_pageimages_write(cot_pageimages_root() . $relMain, $bin)) {
            return $fail('save_failed');
        }
        $written[] = $relMain;

        $thumb = cot_pageimages_thumb($main, (int) cot_pageimages_cfg('thumb_size', 320));
        if ($thumb !== null) {
            $tbin = cot_pageimages_encode($thumb, max(60, $quality - 4), 150 * 1024);
            if ($tbin !== '' && cot_pageimages_write(cot_pageimages_root() . $stem . '-t.webp', $tbin)) {
                $relThumb = $stem . '-t.webp';
                $written[] = $relThumb;
            }
        }

        Cot::$db->update(Cot::$db->pageimages, ['pim_file' => $relMain, 'pim_thumb' => $relThumb], 'pim_id = ?', [$insertedId]);
        $data['pim_file'] = $relMain;
        $data['pim_thumb'] = $relThumb;
        $written = [];
        $insertedId = 0;

        if ($single) {
            foreach ($existing as $old) {
                cot_pageimages_unlink((string) $old['pim_file']);
                cot_pageimages_unlink((string) $old['pim_thumb']);
                Cot::$db->delete(Cot::$db->pageimages, 'pim_id = ?', [(int) $old['pim_id']]);
            }
        }
        cot_pageimages_cache($pageId, null, true);
        if ($opts['purge']) {
            cot_pageimages_purge_cache($pageId);
        }

        $row = $data;
        /* === Hook === */
        foreach (cot_getextplugins('pageimages.upload.done') as $pl) {
            include $pl;
        }
        /* ===== */

        return ['ok' => true, 'row' => $data];
    } catch (Throwable $e) {
        error_log('pageimages ingest: ' . $e->getMessage());
        return $fail('save_failed');
    } finally {
        foreach ($written as $rel) {
            cot_pageimages_unlink($rel);
        }
        if ($insertedId > 0) {
            Cot::$db->delete(Cot::$db->pageimages, 'pim_id = ?', [$insertedId]);
        }
        if ($locked) {
            Cot::$db->query('SELECT RELEASE_LOCK(?)', [$lock]);
        }
    }
}

/**
 * Handles an uploaded $_FILES entry.
 *
 * @param array<string, mixed> $file
 * @param array<string, mixed> $crop
 * @return array{ok:bool,error?:string,args?:array,row?:array,duplicate?:bool}
 */
function cot_pageimages_handle_upload(int $pageId, string $token, string $typeCode, array $file, array $crop = []): array
{
    $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err !== UPLOAD_ERR_OK) {
        $map = [
            UPLOAD_ERR_INI_SIZE => 'too_large_php', UPLOAD_ERR_FORM_SIZE => 'too_large_php',
            UPLOAD_ERR_PARTIAL => 'partial', UPLOAD_ERR_NO_FILE => 'no_file',
        ];
        return ['ok' => false, 'error' => $map[$err] ?? 'save_failed'];
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return ['ok' => false, 'error' => 'no_file'];
    }

    return cot_pageimages_ingest($pageId, $typeCode, $tmp, (string) ($file['name'] ?? ''), ['crop' => $crop, 'token' => $token]);
}

/* ============================================================================
 * AJAX
 * ========================================================================== */

/**
 * Sends a JSON response and stops the script.
 *
 * @param array<string, mixed> $data
 */
function cot_pageimages_json(array $data, int $status = 200): never
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

/**
 * Sends an error response with a localised message.
 *
 * @param array<int|string, mixed> $args
 */
function cot_pageimages_json_error(string $code, int $status = 400, array $args = []): never
{
    cot_pageimages_json(['ok' => false, 'error' => $code, 'message' => cot_pageimages_msg($code, $args)], $status);
}

/**
 * CSRF check for AJAX POST requests (the token is the Cotonti "x" token: $sys['xk'], the previous one is accepted too).
 */
function cot_pageimages_token_ok(): bool
{
    // a request that a browser marks as cross-site is never ours (our scripts use same-origin fetch)
    $site = strtolower((string) ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? ''));
    if ($site !== '' && !in_array($site, ['same-origin', 'none'], true)) {
        return false;
    }
    $x = $_POST['x'] ?? '';
    if (!is_string($x) || $x === '') {
        return false;
    }
    $cur = (string) (Cot::$sys['xk'] ?? '');
    $prev = (string) (Cot::$sys['xk_prev'] ?? '');
    return ($cur !== '' && hash_equals($cur, $x)) || ($prev !== '' && hash_equals($prev, $x));
}

/**
 * All images of a scope for JSON: type => [items].
 *
 * @return array<string, array<int, array<string, mixed>>>
 */
function cot_pageimages_items_json(int $pageId, string $token = ''): array
{
    $out = [];
    foreach (cot_pageimages_types() as $code => $type) {
        $out[$code] = [];
    }
    foreach (cot_pageimages_scope_rows($pageId, $token) as $row) {
        if (isset($out[$row['pim_type']])) {
            $out[$row['pim_type']][] = cot_pageimages_public($row);
        }
    }
    return $out;
}

/**
 * Name of the "pages" table with the prefix.
 * Cot::$db->pages exists only after the page module functions file has been loaded (it calls registerTable('pages')).
 * The AJAX route (index.php?r=pageimages) does not load that file, so without this helper the property is empty and the
 * query becomes "SELECT ... FROM  WHERE ..." (SQL error 1064 -> HTTP 500).
 */
function cot_pageimages_pages_table(): string
{
    static $table = '';
    if ($table !== '') {
        return $table;
    }
    // plain property read (works for a real property and for __get); "@" hides the warning for an unregistered table
    $table = (string) @Cot::$db->pages;
    if ($table === '') {
        require_once cot_incfile('page', 'module');
        $table = (string) @Cot::$db->pages;
    }
    if ($table === '') {
        global $db_x; // last resort: the table prefix from config.php
        $table = ((string) ($db_x ?? 'cot_')) . 'pages';
    }

    return $table;
}

/**
 * URL of the AJAX endpoint: always the real entry script, root-relative (works with any URL rewriting,
 * with or without <base href>, in a subfolder, www / non-www). Built by hand on purpose: cot_url('index', ...)
 * depends on urls.dat and can drop "index.php", after which a relative "?r=..." is resolved against the
 * current page URL and the upload request never reaches the router (the JS then shows "Network error").
 */
function cot_pageimages_endpoint(): string
{
    return (defined('COT_SITE_URI') ? COT_SITE_URI : '/') . 'index.php?r=pageimages';
}

/**
 * AJAX dispatcher, called from the "ajax" hook: index.php?r=pageimages&a=<action>
 * Actions: list (GET); upload, delete, primary, sort, caption (POST + CSRF token).
 * Scope: "pid" = page id, or pid=0 plus "draft" = token of the "add page" form.
 */
function cot_pageimages_ajax(): never
{
    // Safety net: any exception or fatal error becomes a JSON answer (and a line in the PHP error log) instead of a
    // blank HTTP 500, so the widget shows the reason. Technical details are shown to administrators only.
    register_shutdown_function(static function (): void {
        $e = error_get_last();
        if ($e === null || !in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_RECOVERABLE_ERROR], true) || headers_sent()) {
            return;
        }
        error_log('pageimages fatal: ' . $e['message'] . ' in ' . $e['file'] . ':' . $e['line']);
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        $detail = !empty(Cot::$usr['isadmin']) ? ' [' . $e['message'] . ' in ' . basename((string) $e['file']) . ':' . $e['line'] . ']' : '';
        echo json_encode(['ok' => false, 'error' => 'internal', 'message' => cot_pageimages_msg('internal') . $detail], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    });
    try {
        cot_pageimages_ajax_run();
    } catch (Throwable $e) {
        error_log('pageimages ajax: ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        $detail = !empty(Cot::$usr['isadmin']) ? ' [' . get_class($e) . ': ' . $e->getMessage() . ' in ' . basename($e->getFile()) . ':' . $e->getLine() . ']' : '';
        cot_pageimages_json(['ok' => false, 'error' => 'internal', 'message' => cot_pageimages_msg('internal') . $detail], 500);
    }
}

/**
 * The AJAX dispatcher itself (see cot_pageimages_ajax()).
 */
function cot_pageimages_ajax_run(): never
{
    $act = (string) cot_import('a', 'G', 'ALP');
    $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    $actor = (int) (Cot::$usr['id'] ?? 0);

    if ($actor < 1) {
        cot_pageimages_json_error('auth', 401);
    }
    if (str_starts_with($act, 'attacher')) {
        cot_pageimages_ajax_attacher($act, $method);
    }
    if (!cot_auth('plug', 'pageimages', 'W')) {
        cot_pageimages_json_error('forbidden', 403);
    }

    if ($method === 'POST' && empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        // post_max_size exceeded: PHP discarded the whole request
        cot_pageimages_json_error('too_large_php', 413);
    }

    $src = $method === 'POST' ? 'P' : 'G';
    $pageId = max(0, (int) cot_import('pid', $src, 'INT'));
    $draft = strtolower((string) cot_import('draft', $src, 'ALP'));

    if ($act === 'list') {
        if ($method !== 'GET' || !cot_pageimages_can_manage($pageId, $draft)) {
            cot_pageimages_json_error('forbidden', 403);
        }
        cot_pageimages_json(['ok' => true, 'items' => cot_pageimages_items_json($pageId, $draft)]);
    }

    if ($method !== 'POST') {
        cot_pageimages_json_error('method', 405);
    }
    if (!cot_pageimages_token_ok()) {
        cot_pageimages_json_error('token', 403);
    }

    switch ($act) {
        case 'upload':
            if (!cot_pageimages_can_manage($pageId, $draft)) {
                cot_pageimages_json_error('forbidden', 403);
            }
            $type = strtolower((string) cot_import('type', 'P', 'ALP'));
            $crop = [
                'x' => (int) cot_import('cx', 'P', 'INT'),
                'y' => (int) cot_import('cy', 'P', 'INT'),
                'w' => (int) cot_import('cw', 'P', 'INT'),
                'h' => (int) cot_import('ch', 'P', 'INT'),
            ];
            $res = cot_pageimages_handle_upload($pageId, $draft, $type, (array) ($_FILES['file'] ?? []), $crop);
            if (!$res['ok']) {
                $status = in_array($res['error'], ['rate'], true) ? 429 : (in_array($res['error'], ['too_large_php', 'too_large_cfg'], true) ? 413 : 400);
                cot_pageimages_json_error($res['error'], $status, $res['args'] ?? []);
            }
            cot_pageimages_json([
                'ok' => true,
                'duplicate' => !empty($res['duplicate']),
                'item' => cot_pageimages_public($res['row']),
                'items' => cot_pageimages_items_json($pageId, $draft),
            ]);

        case 'upload_url':
            // only the EDIT form of an existing page (never the add form / draft)
            if ($pageId < 1 || !cot_pageimages_can_manage($pageId, '')) {
                cot_pageimages_json_error($pageId < 1 ? 'url_edit_only' : 'forbidden', $pageId < 1 ? 400 : 403);
            }
            $res = cot_pageimages_handle_url(
                $pageId,
                strtolower((string) cot_import('type', 'P', 'ALP')),
                (string) ($_POST['url'] ?? '')
            );
            if (!$res['ok']) {
                $status = $res['error'] === 'rate' ? 429 : ($res['error'] === 'too_large_cfg' ? 413 : 400);
                cot_pageimages_json_error($res['error'], $status, $res['args'] ?? []);
            }
            cot_pageimages_json([
                'ok' => true,
                'duplicate' => !empty($res['duplicate']),
                'item' => cot_pageimages_public($res['row']),
                'items' => cot_pageimages_items_json($pageId, ''),
            ]);

        case 'delete':
        case 'primary':
        case 'caption':
            $id = (int) cot_import('id', 'P', 'INT');
            if ($id < 1) {
                cot_pageimages_json_error('not_found', 404);
            }
            $owner = Cot::$db->query(
                'SELECT pim_pageid, pim_token FROM ' . Cot::$db->pageimages . ' WHERE pim_id = ?',
                [$id]
            )->fetch();
            if (!$owner) {
                cot_pageimages_json_error('not_found', 404);
            }
            $e = match ($act) {
                'delete' => cot_pageimages_delete($id),
                'primary' => cot_pageimages_set_primary($id),
                default => cot_pageimages_set_caption($id, (string) cot_import('alt', 'P', 'TXT')),
            };
            if ($e !== '') {
                cot_pageimages_json_error($e, $e === 'forbidden' ? 403 : 404);
            }
            cot_pageimages_json(['ok' => true, 'items' => cot_pageimages_items_json((int) $owner['pim_pageid'], (string) $owner['pim_token'])]);

        case 'sort':
            $type = strtolower((string) cot_import('type', 'P', 'ALP'));
            $ids = array_filter(explode(',', (string) cot_import('ids', 'P', 'TXT')), 'strlen');
            $e = cot_pageimages_reorder($pageId, $draft, $type, $ids);
            if ($e !== '') {
                cot_pageimages_json_error($e, $e === 'forbidden' ? 403 : 400);
            }
            cot_pageimages_json(['ok' => true, 'items' => cot_pageimages_items_json($pageId, $draft)]);
    }

    cot_pageimages_json_error('method', 404);
}

/**
 * AJAX of the admin import from "attacher": attacher_scan, attacher_run. Needs the administration right of the plugin,
 * the POST method and the CSRF token.
 */
function cot_pageimages_ajax_attacher(string $act, string $method): never
{
    if (!cot_auth('plug', 'pageimages', 'A')) {
        cot_pageimages_json_error('forbidden', 403);
    }
    if ($method !== 'POST') {
        cot_pageimages_json_error('method', 405);
    }
    if (!cot_pageimages_token_ok()) {
        cot_pageimages_json_error('token', 403);
    }
    if (!cot_pageimages_attacher_available()) {
        cot_pageimages_json_error('attacher_missing', 404);
    }
    if ($act === 'attacher_scan') {
        cot_pageimages_json(['ok' => true] + cot_pageimages_attacher_scan());
    }
    if ($act === 'attacher_run') {
        $res = cot_pageimages_attacher_run(
            strtolower((string) cot_import('type', 'P', 'ALP')),
            [
                'page' => (int) cot_import('cpage', 'P', 'INT'),
                'order' => (int) cot_import('corder', 'P', 'INT'),
                'id' => (int) cot_import('cid', 'P', 'INT'),
            ]
        );
        if (empty($res['ok'])) {
            cot_pageimages_json_error((string) $res['error'], 400);
        }
        cot_pageimages_json($res);
    }
    cot_pageimages_json_error('method', 404);
}

/* ============================================================================
 * Rendering
 * ========================================================================== */

/**
 * Links a CSS/JS file (path relative to the site root) to the page, once.
 */
function cot_pageimages_link(string $rel, bool $isCss, bool $versioned = true): void
{
    static $done = [];
    if (isset($done[$rel])) {
        return;
    }
    $done[$rel] = true;

    try {
        if (class_exists('Resources')) {
            $isCss ? Resources::linkFile($rel) : Resources::linkFileFooter($rel);
            return;
        }
    } catch (Throwable $e) {
        // fall through to the manual tag
    }
    $url = COT_SITE_URI . $rel . ($versioned ? '?v=' . (int) @filemtime(cot_pageimages_root() . $rel) : '');
    $tag = $isCss
        ? '<link rel="stylesheet" href="' . $url . '">'
        : '<script src="' . $url . '" defer></script>';
    Cot::$out['head'] = (Cot::$out['head'] ?? '') . $tag;
}

/**
 * Adds the plugin CSS (and JS for the upload widget) to the page.
 */
function cot_pageimages_assets(bool $withJs = false): void
{
    $base = (Cot::$cfg['plugins_dir'] ?? 'plugins') . '/pageimages/';
    cot_pageimages_link($base . 'css/pageimages.css', true);
    if ($withJs) {
        cot_pageimages_link($base . 'js/pageimages.js', false);
    }
}

/**
 * Adds the gallery assets: the plugin CSS and the gallery script (carousel, product gallery, Fancybox binding).
 * Fancybox itself (lib/fancybox/css/fancybox.css, lib/fancybox/js/fancybox.umd.js) is NOT linked here:
 * the theme must load it (see docs/INTEGRATION.ru.md).
 */
function cot_pageimages_gallery_assets(): void
{
    cot_pageimages_assets(false);
    $base = (Cot::$cfg['plugins_dir'] ?? 'plugins') . '/pageimages/';
    cot_pageimages_link($base . 'js/pageimages.gallery.js', false);
}

/**
 * Builds the <img> of a stored image ('' when there is no row).
 *
 * @param array<string, mixed>|null $row DB row or null
 * @param array<string, mixed> $type
 */
function cot_pageimages_img(?array $row, array $type, string $title = '', bool $thumb = false): string
{
    if (!$row) {
        return '';
    }
    $rel = $thumb && $row['pim_thumb'] !== '' ? $row['pim_thumb'] : $row['pim_file'];
    $alt = $row['pim_alt'] !== '' ? $row['pim_alt'] : ($title !== '' ? $title : cot_pageimages_type_title($type));

    return cot_rc('pageimages_img', [
        'src' => htmlspecialchars(cot_pageimages_url((string) $rel), ENT_QUOTES),
        'alt' => htmlspecialchars((string) $alt, ENT_QUOTES, 'UTF-8', false),
        'code' => htmlspecialchars((string) $type['pit_code'], ENT_QUOTES),
        'shape' => htmlspecialchars((string) $type['pit_shape'], ENT_QUOTES),
        'dim' => $thumb && $row['pim_thumb'] !== ''
            ? ''
            : ' width="' . (int) $row['pim_width'] . '" height="' . (int) $row['pim_height'] . '"',
    ]);
}

/**
 * <img> of the primary image of a type for a page ('' if none): {PAGE_ID|cot_pageimages_image($this, 'cover')}
 */
function cot_pageimages_image(int|string|float|null $pageId, string $type = 'cover', string $title = '', bool $thumb = false): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $pageId = (int) $pageId;
    $type = strtolower($type);
    $types = cot_pageimages_types();
    $row = isset($types[$type]) && $pageId > 0 ? (cot_pageimages_active($pageId)[$type] ?? null) : null;

    return $row ? cot_pageimages_img($row, $types[$type], $title, $thumb) : '';
}

/**
 * URL of the primary image of a type for a page ('' if none): {PAGE_ID|cot_pageimages_src($this, 'cover')}
 */
function cot_pageimages_src(int|string|float|null $pageId, string $type = 'cover', bool $thumb = false): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $pageId = (int) $pageId;
    $type = strtolower($type);
    $row = $pageId > 0 ? (cot_pageimages_active($pageId)[$type] ?? null) : null;
    if (!$row) {
        return '';
    }
    return cot_pageimages_url((string) ($thumb && $row['pim_thumb'] !== '' ? $row['pim_thumb'] : $row['pim_file']));
}

/**
 * Number of images of a page: of one type, or of all types when $type is ''.
 */
function cot_pageimages_count(int|string|float|null $pageId, string $type = ''): int
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $pageId = (int) $pageId;
    $type = strtolower($type);
    $rows = cot_pageimages_page_rows($pageId);
    if ($type === '') {
        return count($rows);
    }
    return count(array_filter($rows, static fn(array $r): bool => $r['pim_type'] === $type));
}

/**
 * Cover banner block ('' if the page has no image of the type): {PAGE_ID|cot_pageimages_cover($this, 'cover', $this)}
 */
function cot_pageimages_cover(int|string|float|null $pageId, string $type = 'cover', string $title = ''): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $pageId = (int) $pageId;
    $type = strtolower($type);
    $img = cot_pageimages_image($pageId, $type, $title);

    return $img === '' ? '' : cot_rc('pageimages_cover', ['img' => $img]);
}

/**
 * Gallery HTML of a multi-image type. Three templates (theme-overridable tpl files):
 *  - tiles    : pageimages.gallery.tiles.tpl    - grid of thumbnails
 *  - carousel : pageimages.gallery.carousel.tpl - one big image and a thumbnail strip below
 *  - amazon   : pageimages.gallery.amazon.tpl   - "product page": vertical thumbnails, big image with hover zoom
 * All of them open the images in the Fancybox lightbox (swipe / arrows) when the theme loads Fancybox.
 *
 * @param string|null $mode 'tiles' | 'carousel' | 'amazon' | null = the "view" of the type
 */
function cot_pageimages_gallery(int|string|float|null $pageId, string $typeCode, ?string $mode = null, string $title = ''): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $pageId = (int) $pageId;
    $typeCode = strtolower($typeCode);
    $types = cot_pageimages_types();
    if (!isset($types[$typeCode]) || $pageId < 1) {
        return '';
    }
    $rows = cot_pageimages_rows_of($pageId, $typeCode);
    if (!$rows) {
        return '';
    }
    if (!in_array($mode, cot_pageimages_views(), true)) {
        $mode = (string) $types[$typeCode]['pit_view'];
        if (!in_array($mode, cot_pageimages_views(), true)) {
            $mode = 'tiles';
        }
    }
    cot_pageimages_gallery_assets();

    $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8', false);
    $id = 'pim-' . $pageId . '-' . $typeCode . '-' . $mode;

    $tt = new XTemplate(cot_tplfile('pageimages.gallery.' . $mode, 'plug'));
    $tt->assign([
        'GAL_ID' => $esc($id),
        'GAL_CODE' => $esc($typeCode),
        'GAL_COUNT' => count($rows),
        'GAL_BIND' => (int) cot_pageimages_cfg('fancybox', 1) === 1 ? 1 : 0,
        'GAL_PREV' => $esc((string) (Cot::$L['pageimages_gallery_prev'] ?? 'Previous')),
        'GAL_NEXT' => $esc((string) (Cot::$L['pageimages_gallery_next'] ?? 'Next')),
        'GAL_HINT' => $esc((string) (Cot::$L['pageimages_gallery_hint'] ?? '')),
    ]);
    foreach (array_values($rows) as $i => $row) {
        $thumbRel = (string) ($row['pim_thumb'] !== '' ? $row['pim_thumb'] : $row['pim_file']);
        $caption = (string) $row['pim_alt'];
        $tt->assign([
            'ITEM_INDEX' => $i,
            'ITEM_NUM' => $i + 1,
            'ITEM_ACTIVE' => $i === 0 ? ' is-active' : '',
            'ITEM_SRC' => $esc(cot_pageimages_url((string) $row['pim_file'])),
            'ITEM_THUMB' => $esc(cot_pageimages_url($thumbRel)),
            'ITEM_W' => (int) $row['pim_width'],
            'ITEM_H' => (int) $row['pim_height'],
            'ITEM_CAPTION' => $esc($caption),
            'ITEM_ALT' => $esc($caption !== '' ? $caption : $title),
            'ITEM_IMG' => cot_pageimages_img($row, $types[$typeCode], $title, true),
        ]);
        if ($mode === 'tiles') {
            $tt->parse('MAIN.ITEM');
        } else {
            $tt->parse('MAIN.SLIDE');
            $tt->parse('MAIN.THUMB');
        }
    }
    $tt->parse('MAIN');

    return $tt->text('MAIN');
}

/**
 * Builds the upload widget for the page add / edit forms.
 * $pageId = 0: the "add page" form; the widget carries a draft token (a hidden field "pimg_draft").
 */
function cot_pageimages_widget(int $pageId, string $draftToken = ''): string
{
    if (!cot_pageimages_can_manage($pageId, $draftToken)) {
        return '';
    }
    $types = cot_pageimages_types();
    if (!$types) {
        return '';
    }
    cot_pageimages_assets(true);

    $i18n = [];
    foreach (Cot::$L as $key => $value) {
        if (is_string($value) && str_starts_with((string) $key, 'pageimages_js_')) {
            $i18n[substr((string) $key, strlen('pageimages_js_'))] = $value;
        }
    }

    $items = cot_pageimages_items_json($pageId, $draftToken);
    $cfgTypes = [];
    foreach ($types as $code => $type) {
        $cfgTypes[] = [
            'code' => $code,
            'title' => cot_pageimages_type_title($type),
            'width' => (int) $type['pit_width'],
            'height' => (int) $type['pit_height'],
            'ratio' => (string) $type['pit_ratio'],
            'max' => cot_pageimages_type_max($type),
            'shape' => (string) $type['pit_shape'],
            'minpx' => (int) $type['pit_minpx'],
            'items' => $items[$code] ?? [],
        ];
    }

    $exts = array_keys(cot_pageimages_formats()['whitelist']);
    $config = [
        'endpoint' => cot_pageimages_endpoint(),
        'token' => (string) Cot::$sys['xk'],
        'pid' => $pageId,
        'draft' => $pageId === 0 ? $draftToken : '',
        'urlUpload' => $pageId > 0 && cot_pageimages_remote_enabled(),
        'maxBytes' => cot_pageimages_max_bytes(),
        'quality' => max(0.5, min(0.95, (int) cot_pageimages_cfg('webp_quality', 82) / 100)),
        'accept' => 'image/*,.' . implode(',.', $exts),
        'types' => $cfgTypes,
        'i18n' => $i18n,
    ];

    $tt = new XTemplate(cot_tplfile('pageimages.widget', 'plug'));
    $tt->assign([
        'PIM_CONFIG' => htmlspecialchars(
            (string) json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE),
            ENT_QUOTES
        ),
        'PIM_MAX_MB' => (int) round(cot_pageimages_max_bytes() / 1048576),
        'PIM_ACCEPT' => htmlspecialchars($config['accept'], ENT_QUOTES),
        'PIM_DRAFT' => $pageId === 0 ? htmlspecialchars($draftToken, ENT_QUOTES) : '',
        'PIM_URL_ON' => $pageId > 0 && cot_pageimages_remote_enabled() ? 1 : 0,
    ]);
    foreach ($types as $code => $type) {
        $tt->assign([
            'TYPE_CODE' => htmlspecialchars($code, ENT_QUOTES),
            'TYPE_TITLE' => htmlspecialchars(cot_pageimages_type_title($type), ENT_QUOTES),
            'TYPE_WIDTH' => (int) $type['pit_width'],
            'TYPE_HEIGHT' => (int) $type['pit_height'],
            'TYPE_RATIO' => htmlspecialchars((string) $type['pit_ratio'], ENT_QUOTES),
            'TYPE_MAX' => cot_pageimages_type_max($type),
            'TYPE_SINGLE' => cot_pageimages_type_max($type) <= 1 ? 1 : 0,
            'TYPE_SHAPE' => htmlspecialchars((string) $type['pit_shape'], ENT_QUOTES),
        ]);
        $tt->parse('MAIN.TYPE');
    }
    $tt->parse('MAIN');

    return $tt->text('MAIN');
}

/* ============================================================================
 * Template tags of the page module (hook pagetags.main)
 * ========================================================================== */

/**
 * Is this page the one requested by the current URL (page.php?id=..&c=.. or the alias)?
 * Used to build the heavy gallery tags only for the page being shown, not for related-page widgets.
 *
 * @param array<string, mixed> $page
 */
function cot_pageimages_is_current_page(array $page): bool
{
    if ((Cot::$env['ext'] ?? '') !== 'page') {
        return false;
    }
    if (in_array((string) cot_import('m', 'G', 'ALP'), ['add', 'edit', 'counter'], true)) {
        return false;
    }
    $id = (int) cot_import('id', 'G', 'INT');
    if ($id > 0) {
        return $id === (int) $page['page_id'];
    }
    $al = (string) cot_import('al', 'G', 'TXT');

    return $al !== '' && $al === (string) ($page['page_alias'] ?? '');
}

/**
 * Tags for cot_generate_pagetags(): the keys get the caller's prefix (PAGE_, LIST_ROW_ ...).
 * For every type (T = code in upper case): IMAGES_T, IMAGES_T_SRC, IMAGES_T_THUMB_SRC, IMAGES_T_HAS, IMAGES_T_COUNT;
 * for types with many images also IMAGES_T_GALLERY, _GALLERY_TILES, _GALLERY_CAROUSEL, _GALLERY_AMAZON
 * (see the "gallery_tags" setting); IMAGES_COVER_BLOCK for the type "cover"; IMAGES_TOTAL; IMAGES_MAIN, IMAGES_MAIN_SRC,
 * IMAGES_MAIN_THUMB_SRC, IMAGES_MAIN_HAS (the cover, else the first image of any type).
 * T is a placeholder: the real tag uses the type code in upper case, e.g. IMAGES_PHOTO_THUMB_SRC.
 *
 * @param array<string, mixed> $page
 * @return array<string, mixed>
 */
function cot_pageimages_tags(array $page): array
{
    static $memo = [];
    $pageId = (int) ($page['page_id'] ?? 0);
    $title = (string) ($page['page_title'] ?? '');
    $types = cot_pageimages_types();
    $rows = $pageId > 0 && $types ? cot_pageimages_page_rows($pageId) : [];

    // the same tags are asked twice on the page itself (page.tags and pagetags.main): build them once, but only
    // while the images, the types and the settings are the same
    $memoKey = $pageId . '|' . (cot_pageimages_is_current_page($page) ? 1 : 0) . '|' . cot_pageimages_cfg('gallery_tags', 'detail')
        . '|' . md5(json_encode([$title, $rows, $types, cot_pageimages_cfg('max_tiles'), cot_pageimages_cfg('max_slider')]));
    if ($pageId > 0 && isset($memo[$memoKey])) {
        return $memo[$memoKey];
    }

    $by = [];
    foreach ($rows as $r) {
        $by[$r['pim_type']][] = $r;
    }
    $galleryMode = (string) cot_pageimages_cfg('gallery_tags', 'detail');
    $galleries = $galleryMode === 'always' || ($galleryMode === 'detail' && cot_pageimages_is_current_page($page));

    $out = ['IMAGES_TOTAL' => count($rows)];
    foreach ($types as $code => $type) {
        $T = strtoupper($code);
        $list = $by[$code] ?? [];
        $multi = cot_pageimages_type_max($type) > 1;
        $main = $list[0] ?? null;
        foreach ($list as $r) {
            if ((int) $r['pim_active'] === 1) {
                $main = $r;
                break;
            }
        }
        $out["IMAGES_$T"] = $main ? cot_pageimages_img($main, $type, $title, $multi) : '';
        $out["IMAGES_{$T}_SRC"] = $main ? cot_pageimages_url((string) $main['pim_file']) : '';
        $out["IMAGES_{$T}_THUMB_SRC"] = $main ? cot_pageimages_url((string) ($main['pim_thumb'] !== '' ? $main['pim_thumb'] : $main['pim_file'])) : '';
        $out["IMAGES_{$T}_HAS"] = $main ? 1 : 0;
        $out["IMAGES_{$T}_COUNT"] = count($list);
        if ($code === 'cover') {
            $coverImg = $out["IMAGES_$T"];
            if ($coverImg !== '' && cot_pageimages_is_current_page($page)) {
                // the banner of the page being shown is above the fold: do not lazy-load it
                $coverImg = str_replace(' loading="lazy"', ' loading="eager" fetchpriority="high"', $coverImg);
            }
            $out['IMAGES_COVER_BLOCK'] = $coverImg !== '' ? cot_rc('pageimages_cover', ['img' => $coverImg]) : '';
        }
        if ($multi) {
            $on = $galleries && $list;
            $out["IMAGES_{$T}_GALLERY"] = $on ? cot_pageimages_gallery($pageId, $code, null, $title) : '';
            foreach (cot_pageimages_views() as $view) {
                $out["IMAGES_{$T}_GALLERY_" . strtoupper($view)] = $on ? cot_pageimages_gallery($pageId, $code, $view, $title) : '';
            }
        }
    }
    if (!isset($types['cover'])) {
        $out['IMAGES_COVER_BLOCK'] = '';
    }

    // IMAGES_MAIN*: one image of the page whatever the type is - the cover if there is one, else the first image
    // of the first type (in the order of types) that has images. Handy for cards in lists.
    $mainRow = null;
    $mainType = null;
    foreach (array_merge(isset($types['cover']) ? ['cover' => $types['cover']] : [], $types) as $code => $type) {
        if (!empty($by[$code])) {
            $mainRow = $by[$code][0];
            foreach ($by[$code] as $r) {
                if ((int) $r['pim_active'] === 1) {
                    $mainRow = $r;
                    break;
                }
            }
            $mainType = $type;
            break;
        }
    }
    $out['IMAGES_MAIN_HAS'] = $mainRow ? 1 : 0;
    $out['IMAGES_MAIN'] = $mainRow ? cot_pageimages_img($mainRow, $mainType, $title, (int) $mainType['pit_max_items'] > 1) : '';
    $out['IMAGES_MAIN_SRC'] = $mainRow ? cot_pageimages_url((string) $mainRow['pim_file']) : '';
    $out['IMAGES_MAIN_THUMB_SRC'] = $mainRow
        ? cot_pageimages_url((string) ($mainRow['pim_thumb'] !== '' ? $mainRow['pim_thumb'] : $mainRow['pim_file']))
        : '';

    if ($pageId > 0) {
        $memo[$memoKey] = $out;
    }

    return $out;
}

/* ============================================================================
 * Maintenance (admin)
 * ========================================================================== */

/**
 * Removes images whose page no longer exists (a page deleted by a path that does not call the hook).
 *
 * @return int number of removed images
 */
function cot_pageimages_cleanup_orphans(int $limit = 500): int
{
    $rows = Cot::$db->query(
        'SELECT a.pim_id FROM ' . Cot::$db->pageimages . ' a LEFT JOIN ' . cot_pageimages_pages_table()
        . ' p ON p.page_id = a.pim_pageid WHERE a.pim_pageid > 0 AND p.page_id IS NULL LIMIT ' . max(1, $limit)
    )->fetchAll(PDO::FETCH_COLUMN);
    $n = 0;
    foreach ($rows as $id) {
        if (cot_pageimages_delete((int) $id, true) === '') {
            $n++;
        }
    }
    return $n;
}

/* ============================================================================
 * Import from the "attacher" plugin
 * ========================================================================== */

/**
 * Makes sure the table has the pim_src column (origin marker of imported images). Fresh installs have it, an update
 * from 1.0.0 gets it from setup/pageimages.update.1.1.0.php; this call repairs the case when the update step was skipped.
 * Only the import calls it, ordinary uploads do not depend on the column.
 */
function cot_pageimages_ensure_schema(): bool
{
    try {
        Cot::$db->query('SELECT pim_src FROM ' . Cot::$db->pageimages . ' LIMIT 0');
        return true;
    } catch (Throwable $e) {
        // missing column: add it below
    }
    try {
        Cot::$db->query('ALTER TABLE ' . Cot::$db->pageimages . " ADD COLUMN pim_src varchar(40) NOT NULL DEFAULT ''");
        Cot::$db->query('CREATE INDEX pim_src ON ' . Cot::$db->pageimages . ' (pim_src)');
        return true;
    } catch (Throwable $e) {
        error_log('pageimages schema: ' . $e->getMessage());
        return false;
    }
}

/**
 * Is the table of the "attacher" plugin present?
 */
function cot_pageimages_attacher_available(): bool
{
    Cot::$db->registerTable('attacher');
    try {
        Cot::$db->query('SELECT att_id FROM ' . Cot::$db->attacher . ' LIMIT 0');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * What can be imported: images of pages (att_area = 'page', att_img = 1) whose page still exists.
 *
 * @return array{images:int,pages:int,orphans:int,not_images:int,imported:int}
 */
function cot_pageimages_attacher_scan(): array
{
    $a = Cot::$db->attacher;
    $row = Cot::$db->query(
        "SELECT COUNT(*) AS n, COUNT(DISTINCT x.att_item) AS p FROM $a x INNER JOIN " . cot_pageimages_pages_table()
        . " pg ON pg.page_id = x.att_item WHERE x.att_area = 'page' AND x.att_img = 1"
    )->fetch();
    $all = (int) Cot::$db->query("SELECT COUNT(*) FROM $a WHERE att_area = 'page' AND att_img = 1")->fetchColumn();
    $notImages = (int) Cot::$db->query("SELECT COUNT(*) FROM $a WHERE att_area = 'page' AND (att_img = 0 OR att_img IS NULL)")->fetchColumn();
    $done = 0;
    if (cot_pageimages_ensure_schema()) {
        $done = (int) Cot::$db->query(
            'SELECT COUNT(*) FROM ' . Cot::$db->pageimages . " WHERE pim_src LIKE 'attacher:%'"
        )->fetchColumn();
    }

    return [
        'images' => (int) $row['n'],
        'pages' => (int) $row['p'],
        'orphans' => max(0, $all - (int) $row['n']),
        'not_images' => $notImages,
        'imported' => $done,
    ];
}

/**
 * Imports ONE attacher row into the type. The attacher file is only read, never changed or deleted.
 *
 * @param array<string, mixed> $att Row of the attacher table
 * @param array<string, mixed> $type
 * @return string imported | exists | quota | missing | small | failed:<code>
 */
function cot_pageimages_attacher_import_one(array $att, array $type): string
{
    $pageId = (int) $att['att_item'];
    $code = (string) $type['pit_code'];
    $src = 'attacher:' . (int) $att['att_id'];

    $have = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->pageimages . ' WHERE pim_src = ? AND pim_type = ?',
        [$src, $code]
    )->fetchColumn();
    if ($have > 0) {
        return 'exists';
    }
    $count = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->pageimages . " WHERE pim_pageid = ? AND pim_token = '' AND pim_type = ?",
        [$pageId, $code]
    )->fetchColumn();
    if (cot_pageimages_type_max($type) <= 1 && $count >= 1) {
        return 'quota'; // a single-image type is never replaced by an import: the first image wins
    }

    $rel = ltrim(str_replace('\\', '/', (string) $att['att_path']), '/');
    if ($rel === '' || str_contains($rel, '..') || str_contains($rel, "\0") || !preg_match('#^[A-Za-z0-9_./\-]+$#', $rel)) {
        return 'missing';
    }
    $root = realpath(cot_pageimages_root());
    $abs = $root !== false ? realpath($root . '/' . $rel) : false;
    if ($abs === false || !is_file($abs) || !str_starts_with($abs, $root . DIRECTORY_SEPARATOR)) {
        return 'missing';
    }
    $own = realpath($root . '/' . cot_pageimages_dir());
    if ($own !== false && str_starts_with($abs, $own . DIRECTORY_SEPARATOR)) {
        return 'missing'; // never "import" our own files
    }

    $res = cot_pageimages_ingest($pageId, $code, $abs, basename($rel), [
        'check_rate' => false,
        'userid' => (int) $att['att_user'],
        'src' => $src,
        'alt' => (string) ($att['att_title'] ?? ''),
        'purge' => false, // one big import: clear the static cache once from the admin panel
        'unlimited' => true, // the import is not limited by the number of images of a multi-image type
    ]);
    if (!empty($res['ok'])) {
        return !empty($res['duplicate']) ? 'exists' : 'imported';
    }
    $err = (string) ($res['error'] ?? 'unknown');

    return match ($err) {
        'quota' => 'quota',
        'too_small' => 'small',
        default => 'failed:' . $err,
    };
}

/**
 * Imports the next images of the attacher table into a type (one AJAX step of the admin import).
 * The walk goes through the images ordered by page, then by the attacher order, then by id; the cursor is the last
 * processed (page, order, id) triple, so an interrupted import resumes exactly where it stopped, and repeating a
 * step is harmless (images already imported are recognised by pim_src).
 *
 * @param array{page?:int,order?:int,id?:int} $cursor
 * @return array<string, mixed>
 */
function cot_pageimages_attacher_run(string $typeCode, array $cursor, int $budgetSeconds = 12, int $limit = 25): array
{
    $types = cot_pageimages_types();
    if (!isset($types[$typeCode])) {
        return ['ok' => false, 'error' => 'bad_type'];
    }
    if (!cot_pageimages_attacher_available()) {
        return ['ok' => false, 'error' => 'attacher_missing'];
    }
    if (!cot_pageimages_ensure_schema()) {
        return ['ok' => false, 'error' => 'save_failed'];
    }
    @set_time_limit(max(60, $budgetSeconds * 5));
    $started = microtime(true);

    $cp = (int) ($cursor['page'] ?? 0);
    $co = (int) ($cursor['order'] ?? 0);
    $ci = (int) ($cursor['id'] ?? 0);
    $a = Cot::$db->attacher;
    $rows = Cot::$db->query(
        "SELECT x.* FROM $a x INNER JOIN " . cot_pageimages_pages_table() . " pg ON pg.page_id = x.att_item
         WHERE x.att_area = 'page' AND x.att_img = 1 AND (x.att_item > ? OR (x.att_item = ? AND (COALESCE(x.att_order, 0) > ?
               OR (COALESCE(x.att_order, 0) = ? AND x.att_id > ?))))
         ORDER BY x.att_item ASC, COALESCE(x.att_order, 0) ASC, x.att_id ASC LIMIT " . max(1, min(100, $limit)),
        [$cp, $cp, $co, $co, $ci]
    )->fetchAll();

    $out = ['ok' => true, 'imported' => 0, 'exists' => 0, 'quota' => 0, 'missing' => 0, 'small' => 0, 'failed' => 0,
            'processed' => 0, 'problems' => [], 'cursor' => $cursor, 'done' => false];
    foreach ($rows as $att) {
        if ($out['processed'] > 0 && microtime(true) - $started > $budgetSeconds) {
            break;
        }
        $r = cot_pageimages_attacher_import_one($att, $types[$typeCode]);
        $out['processed']++;
        $key = str_starts_with($r, 'failed') ? 'failed' : $r;
        $out[$key]++;
        if (in_array($key, ['missing', 'small', 'failed'], true)) {
            $why = str_starts_with($r, 'failed:') ? substr($r, 7) : ($r === 'small' ? 'too_small' : 'file_missing');
            $out['problems'][] = [
                'att_id' => (int) $att['att_id'], 'page' => (int) $att['att_item'],
                'file' => (string) $att['att_path'], 'code' => $why,
                'message' => cot_pageimages_msg($why, $why === 'too_small' ? [(int) $types[$typeCode]['pit_minpx']] : []),
            ];
        }
        $out['cursor'] = ['page' => (int) $att['att_item'], 'order' => (int) ($att['att_order'] ?? 0), 'id' => (int) $att['att_id']];
    }
    $out['done'] = $out['processed'] >= count($rows) && count($rows) < max(1, min(100, $limit));

    return $out;
}
