<?php
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.functions.php
 *
 * Path:     plugins/marketimages/inc/marketimages.functions.php
 * Purpose:  Core plugin functions: settings, image types, DB access (tables cot_marketimages and cot_marketimages_types),
 *           drafts of unsaved items, upload / delete / reorder / primary / caption services, access control by the
 *           market module rights, rate limiting, AJAX dispatcher, HTML builders and template tags.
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

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug', 'image');
require_once cot_incfile('marketimages', 'plug', 'remote');

Cot::$db->registerTable('market');
Cot::$db->registerTable('marketimages');
Cot::$db->registerTable('marketimages_types');

/* ============================================================================
 * Settings and helpers
 * ========================================================================== */

/**
 * Plugin setting with a default value.
 *
 * @param mixed $default
 * @return mixed
 */
function cot_marketimages_cfg(string $key, $default = null)
{
    return Cot::$cfg['plugin']['marketimages'][$key] ?? $default;
}

/**
 * Maximum accepted upload size in bytes.
 */
function cot_marketimages_max_bytes(): int
{
    return max(1, (int) cot_marketimages_cfg('max_upload_mb', 12)) * 1024 * 1024;
}

/**
 * The effective PHP upload limit in bytes (min of upload_max_filesize and post_max_size), -1 if unlimited.
 */
function cot_marketimages_php_limit(): int
{
    $a = cot_marketimages_ini_bytes(ini_get('upload_max_filesize'));
    $b = cot_marketimages_ini_bytes(ini_get('post_max_size'));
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
function cot_marketimages_dir(): string
{
    $dir = (string) cot_marketimages_cfg('upload_dir', 'attach_market');
    $dir = trim(preg_replace('#[^a-zA-Z0-9_/\-]#', '', $dir), '/');
    $dir = preg_replace('#/{2,}#', '/', $dir);
    if ($dir === '' || str_contains($dir, '..')) {
        $dir = 'attach_market';
    }
    return $dir;
}

/**
 * Absolute path of the site root (with a trailing slash).
 */
function cot_marketimages_root(): string
{
    $root = Cot::$sys['baseDir'] ?? '';
    return $root !== '' ? rtrim((string) $root, '/\\') . '/' : '';
}

/**
 * Creates the upload directory and protects it (no script execution, no directory listing).
 */
function cot_marketimages_ensure_dir(): bool
{
    $abs = cot_marketimages_root() . cot_marketimages_dir();
    if (!is_dir($abs) && !@mkdir($abs, (int) (Cot::$cfg['dir_perms'] ?? 0755), true) && !is_dir($abs)) {
        return false;
    }
    $htaccess = $abs . '/.htaccess';
    $current = is_file($htaccess) ? (string) @file_get_contents($htaccess) : '';
    // write when missing or when it is our own older version (a customised file is never touched)
    if ($current === '' || (str_contains($current, 'marketimages: only static WebP') && !str_contains($current, 'marketimages-htaccess v2'))) {
        $rules = "# marketimages-htaccess v2: only static WebP images are served from here\n"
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
function cot_marketimages_safe_rel(string $path): bool
{
    return $path !== ''
        && !str_contains($path, '..')
        && !str_contains($path, "\0")
        && preg_match('#^[a-zA-Z0-9_/\-]+\.webp$#', $path) === 1
        && str_starts_with($path, cot_marketimages_dir() . '/');
}

/**
 * Relative directory (with a trailing slash) of the images of an item: <upload_dir>/<item id>/
 * e.g. attach_market/125/. Drafts of an item that is not saved yet live in <upload_dir>/0/ until the item gets its id.
 * The folder name is the item id only, so an item folder holds the files of this item (tens, not thousands).
 */
function cot_marketimages_item_dir(int $itemId): string
{
    return cot_marketimages_dir() . '/' . max(0, $itemId) . '/';
}

/**
 * Deletes a stored file by its relative path (only if the path is safe) and removes the item folder when it became
 * empty (rmdir fails silently while it still contains files; the upload root itself is never removed).
 */
function cot_marketimages_unlink(string $rel): void
{
    if ($rel === '' || !cot_marketimages_safe_rel($rel)) {
        return;
    }
    $root = cot_marketimages_root();
    $abs = $root . $rel;
    if (is_file($abs)) {
        @unlink($abs);
    }
    $dir = dirname($rel);
    if ($dir !== cot_marketimages_dir() && preg_match('/^\d+$/', basename($dir))) {
        @rmdir($root . $dir);
    }
}

/**
 * Public URL of a stored file.
 */
function cot_marketimages_url(string $rel): string
{
    return $rel === '' ? '' : (defined('COT_SITE_URI') ? COT_SITE_URI : '/') . $rel;
}

/**
 * Path of the thumbnail of an image. The thumbnail is not stored in the table: it always lies next to the main file
 * and has the suffix "-t" (<name>.webp -> <name>-t.webp); it is always created together with the main file.
 */
function cot_marketimages_thumb_rel(string $file): string
{
    return $file === '' ? '' : (preg_replace('/\.webp$/', '', $file) ?? $file) . '-t.webp';
}

/**
 * Localised message for an error / info code. Extra arguments are passed to sprintf().
 */
function cot_marketimages_msg(string $code, array $args = []): string
{
    $key = 'marketimages_err_' . $code;
    $text = Cot::$L[$key] ?? (Cot::$L['marketimages_err_unknown'] ?? 'Error');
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
function cot_marketimages_ratios(): array
{
    return ['free', '1:1', '4:5', '3:4', '2:3', '5:4', '4:3', '3:2', '16:10', '16:9', '2:1', '3:1', '16:5', '21:9'];
}

/**
 * Gallery templates (tpl/marketimages.gallery.<name>.tpl).
 *
 * @return string[]
 */
function cot_marketimages_views(): array
{
    return ['tiles', 'carousel', 'amazon'];
}

/**
 * Inserts the default types when the types table is empty.
 */
function cot_marketimages_seed_types(): void
{
    $count = (int) Cot::$db->query('SELECT COUNT(*) FROM ' . Cot::$db->marketimages_types)->fetchColumn();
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
        Cot::$db->insert(Cot::$db->marketimages_types, [
            'mit_code' => $d[0], 'mit_title' => $d[1], 'mit_width' => $d[2], 'mit_height' => $d[3],
            'mit_ratio' => $d[4], 'mit_max_items' => $d[5], 'mit_shape' => $d[6], 'mit_view' => $d[7],
            'mit_minpx' => $d[8], 'mit_sort' => $d[9], 'mit_enabled' => 1,
        ]);
    }
}

/**
 * Image types keyed by code.
 *
 * @return array<string, array<string, mixed>>
 */
function cot_marketimages_types(bool $all = false, bool $refresh = false): array
{
    static $cache = [];
    $k = $all ? 'all' : 'on';
    if (isset($cache[$k]) && !$refresh) {
        return $cache[$k];
    }
    $sql = 'SELECT * FROM ' . Cot::$db->marketimages_types . ($all ? '' : ' WHERE mit_enabled = 1')
        . ' ORDER BY mit_sort ASC, mit_code ASC';
    $types = [];
    try {
        foreach (Cot::$db->query($sql)->fetchAll() as $row) {
            $types[$row['mit_code']] = $row;
        }
    } catch (Throwable $e) {
        $types = [];
    }

    return $cache[$k] = $types;
}

/**
 * Human title of a type: localised if the language file has "marketimages_type_<code>", otherwise from the DB.
 */
function cot_marketimages_type_title(array $type): string
{
    return Cot::$L['marketimages_type_' . $type['mit_code']] ?? (string) $type['mit_title'];
}

/**
 * Effective maximum number of images of a type. A single-image type (cover) stays 1. For types with many images
 * the plugin settings "max_tiles" (views tiles / amazon) and "max_slider" (view carousel) win when they are > 0;
 * 0 means "use the number set in the type itself" (admin, tab "Image types"). Imports ignore this limit.
 *
 * @param array<string, mixed> $type
 */
function cot_marketimages_type_max(array $type): int
{
    $own = max(1, (int) ($type['mit_max_items'] ?? 1));
    if ($own <= 1) {
        return 1;
    }
    $key = (($type['mit_view'] ?? 'tiles') === 'carousel') ? 'max_slider' : 'max_tiles';
    $cfg = (int) cot_marketimages_cfg($key, 0);

    return $cfg > 0 ? max(2, min(500, $cfg)) : $own;
}

/**
 * Validates and saves an image type from admin form data.
 *
 * @param array<string, mixed> $d
 * @return string '' on success or an error code
 */
function cot_marketimages_type_save(array $d, bool $isNew): string
{
    $code = strtolower((string) ($d['code'] ?? ''));
    if (!preg_match('/^[a-z][a-z0-9_]{1,31}$/', $code)) {
        return 'type_code';
    }
    $ratio = (string) ($d['ratio'] ?? 'free');
    if (!in_array($ratio, cot_marketimages_ratios(), true)) {
        return 'type_ratio';
    }
    $shape = in_array($d['shape'] ?? '', ['circle', 'rounded', 'rect'], true) ? $d['shape'] : 'rounded';
    $view = in_array($d['view'] ?? '', cot_marketimages_views(), true) ? $d['view'] : 'tiles';
    $title = trim(mb_substr(strip_tags((string) ($d['title'] ?? '')), 0, 64));
    $row = [
        'mit_title' => $title !== '' ? $title : $code,
        'mit_width' => max(32, min(4096, (int) ($d['width'] ?? 1600))),
        'mit_height' => max(32, min(4096, (int) ($d['height'] ?? 1600))),
        'mit_ratio' => $ratio,
        'mit_max_items' => max(1, min(100, (int) ($d['max_items'] ?? 1))),
        'mit_shape' => $shape,
        'mit_view' => $view,
        'mit_minpx' => max(16, min(2048, (int) ($d['minpx'] ?? 64))),
        'mit_sort' => max(-999, min(999, (int) ($d['sort'] ?? 0))),
        'mit_enabled' => !empty($d['enabled']) ? 1 : 0,
    ];

    $exists = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->marketimages_types . ' WHERE mit_code = ?',
        [$code]
    )->fetchColumn() > 0;

    if ($isNew) {
        if ($exists) {
            return 'type_exists';
        }
        $row['mit_code'] = $code;
        Cot::$db->insert(Cot::$db->marketimages_types, $row);
    } else {
        if (!$exists) {
            return 'bad_type';
        }
        Cot::$db->update(Cot::$db->marketimages_types, $row, 'mit_code = ?', [$code]);
    }
    cot_marketimages_types(true, true);
    cot_marketimages_types(false, true);

    return '';
}

/**
 * Removes a type together with ALL its images (files and rows).
 */
function cot_marketimages_type_remove(string $code): int
{
    $removed = 0;
    $rows = Cot::$db->query(
        'SELECT * FROM ' . Cot::$db->marketimages . ' WHERE mim_type = ?',
        [$code]
    )->fetchAll();
    foreach ($rows as $row) {
        cot_marketimages_unlink((string) $row['mim_file']);
        cot_marketimages_unlink(cot_marketimages_thumb_rel((string) $row['mim_file']));
        $removed++;
    }
    Cot::$db->delete(Cot::$db->marketimages, 'mim_type = ?', [$code]);
    Cot::$db->delete(Cot::$db->marketimages_types, 'mit_code = ?', [$code]);
    cot_marketimages_cache(null, null, true);
    cot_marketimages_types(true, true);
    cot_marketimages_types(false, true);

    return $removed;
}

/* ============================================================================
 * Images in DB (saved items)
 * ========================================================================== */

/**
 * Request-level cache of all image rows per item.
 *
 * @param int|null $itemId
 * @param array<int, array<string, mixed>>|null $set
 * @return array<int, array<int, array<string, mixed>>>|array<int, array<string, mixed>>
 */
function cot_marketimages_cache(?int $itemId = null, ?array $set = null, bool $forget = false): array
{
    static $cache = [];
    if ($itemId === null && $forget) {
        $cache = [];
        return [];
    }
    if ($itemId !== null && $forget) {
        unset($cache[$itemId]);
    }
    if ($itemId !== null && $set !== null) {
        $cache[$itemId] = $set;
    }
    return $itemId === null ? $cache : ($cache[$itemId] ?? []);
}

/**
 * All image rows of a saved item, ordered: primary first, then by sort. One query per item per request.
 *
 * @return array<int, array<string, mixed>>
 */
function cot_marketimages_item_rows(int $itemId): array
{
    if ($itemId < 1) {
        return [];
    }
    $all = cot_marketimages_cache();
    if (isset($all[$itemId])) {
        return $all[$itemId];
    }
    $rows = Cot::$db->query(
        'SELECT * FROM ' . Cot::$db->marketimages
        . " WHERE mim_itemid = ? AND mim_token = '' ORDER BY mim_type ASC, mim_active DESC, mim_sort ASC, mim_id ASC",
        [$itemId]
    )->fetchAll();
    cot_marketimages_cache($itemId, $rows);

    return $rows;
}

/**
 * Loads rows for many items with ONE query (call it before rendering a list to avoid one query per item).
 *
 * @param int[] $ids
 */
function cot_marketimages_prefetch(array $ids): void
{
    $cached = cot_marketimages_cache();
    $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $i): bool => $i > 0 && !isset($cached[$i]))));
    if (!$ids) {
        return;
    }
    foreach (array_chunk($ids, 500) as $chunk) {
        $in = implode(',', $chunk);
        $by = array_fill_keys($chunk, []);
        $sql = 'SELECT * FROM ' . Cot::$db->marketimages . " WHERE mim_itemid IN ($in) AND mim_token = ''"
            . ' ORDER BY mim_itemid ASC, mim_type ASC, mim_active DESC, mim_sort ASC, mim_id ASC';
        foreach (Cot::$db->query($sql)->fetchAll() as $row) {
            $by[(int) $row['mim_itemid']][] = $row;
        }
        foreach ($by as $iid => $rows) {
            cot_marketimages_cache((int) $iid, $rows);
        }
    }
}

/**
 * Rows of one type for a saved item.
 *
 * @return array<int, array<string, mixed>>
 */
function cot_marketimages_rows_of(int $itemId, string $type): array
{
    return array_values(array_filter(
        cot_marketimages_item_rows($itemId),
        static fn(array $r): bool => $r['mim_type'] === $type
    ));
}

/**
 * The primary (active) image per type for an item.
 *
 * @return array<string, array<string, mixed>>
 */
function cot_marketimages_active(int $itemId): array
{
    $out = [];
    foreach (cot_marketimages_item_rows($itemId) as $row) {
        if ((int) $row['mim_active'] === 1 && !isset($out[$row['mim_type']])) {
            $out[$row['mim_type']] = $row;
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
function cot_marketimages_public(array $r): array
{
    return [
        'id' => (int) $r['mim_id'],
        'type' => (string) $r['mim_type'],
        'url' => cot_marketimages_url((string) $r['mim_file']),
        'thumb' => cot_marketimages_url(cot_marketimages_thumb_rel((string) $r['mim_file'])),
        'w' => (int) $r['mim_width'],
        'h' => (int) $r['mim_height'],
        // weight of the FINAL image in bytes: read from the file (the table stores no sizes)
        'size' => (int) @filesize(cot_marketimages_root() . (string) $r['mim_file']),
        'alt' => (string) $r['mim_alt'],
        'active' => (int) $r['mim_active'] === 1,
    ];
}

/**
 * Rows of a scope: a saved item, or a draft (item id 0 + token + uploader).
 *
 * @return array<int, array<string, mixed>>
 */
function cot_marketimages_scope_rows(int $itemId, string $token = ''): array
{
    if ($itemId > 0) {
        return cot_marketimages_item_rows($itemId);
    }
    if (!cot_marketimages_token_valid($token)) {
        return [];
    }
    return Cot::$db->query(
        'SELECT * FROM ' . Cot::$db->marketimages
        . ' WHERE mim_itemid = 0 AND mim_token = ? AND mim_userid = ? ORDER BY mim_type ASC, mim_active DESC, mim_sort ASC, mim_id ASC',
        [$token, (int) (Cot::$usr['id'] ?? 0)]
    )->fetchAll();
}

/* ============================================================================
 * Drafts (images of an item that is not saved yet)
 * ========================================================================== */

/**
 * Is the string shaped like a draft token (32 lowercase hex characters)?
 */
function cot_marketimages_token_valid(string $token): bool
{
    return preg_match('/^[a-f0-9]{32}$/', $token) === 1;
}

/**
 * Was this draft token issued to the current session?
 */
function cot_marketimages_draft_ok(string $token): bool
{
    return cot_marketimages_token_valid($token) && isset($_SESSION['mim_drafts'][$token]);
}

/**
 * Returns the draft token of the "add item" form: the one posted by the form (if it belongs to this session)
 * or a new one. The session keeps the 10 newest tokens.
 */
function cot_marketimages_draft_token(): string
{
    $posted = (string) cot_import('mimg_draft', 'P', 'ALP');
    if (cot_marketimages_draft_ok($posted)) {
        return $posted;
    }
    $drafts = (array) ($_SESSION['mim_drafts'] ?? []);
    $token = bin2hex(random_bytes(16));
    $drafts[$token] = (int) Cot::$sys['now'];
    if (count($drafts) > 10) {
        asort($drafts);
        $drafts = array_slice($drafts, -10, null, true);
    }
    $_SESSION['mim_drafts'] = $drafts;

    return $token;
}

/**
 * Attaches the draft images to a freshly created item: moves the files from <upload_dir>/0/ to
 * <upload_dir>/<item id>/ and updates the rows. A row is changed only after its files were moved;
 * on any problem the files of that row are moved back and the row stays a draft (cleaned later).
 *
 * @return int number of attached images
 */
function cot_marketimages_bind_draft(string $token, int $itemId): int
{
    $me = (int) (Cot::$usr['id'] ?? 0);
    if ($itemId < 1 || $me < 1 || !cot_marketimages_draft_ok($token)) {
        return 0;
    }
    $lock = 'mim_bind_' . substr($token, 0, 16);
    if (!(bool) Cot::$db->query('SELECT GET_LOCK(?, 8)', [$lock])->fetchColumn()) {
        return 0;
    }
    $bound = 0;
    try {
        $rows = Cot::$db->query(
            'SELECT * FROM ' . Cot::$db->marketimages . ' WHERE mim_itemid = 0 AND mim_token = ? AND mim_userid = ? ORDER BY mim_id ASC',
            [$token, $me]
        )->fetchAll();
        $root = cot_marketimages_root();
        $want = cot_marketimages_item_dir($itemId);
        $dir = $root . $want;
        if ($rows && !is_dir($dir) && !@mkdir($dir, (int) (Cot::$cfg['dir_perms'] ?? 0755), true) && !is_dir($dir)) {
            return 0;
        }
        foreach ($rows as $row) {
            $plan = [];
            $ok = true;
            foreach (['mim_file', 'thumb'] as $col) {
                $old = $col === 'thumb' ? cot_marketimages_thumb_rel((string) $row['mim_file']) : (string) $row['mim_file'];
                if ($old === '') {
                    continue;
                }
                $target = $want . basename($old);
                if (!cot_marketimages_safe_rel($old) || !is_file($root . $old) || !cot_marketimages_safe_rel($target) || file_exists($root . $target)) {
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
            $data = ['mim_itemid' => $itemId, 'mim_token' => ''];
            if (isset($done['mim_file'])) {
                $data['mim_file'] = $done['mim_file'][1];
            }
            try {
                if ($failed) {
                    throw new RuntimeException('rename failed');
                }
                Cot::$db->update(Cot::$db->marketimages, $data, 'mim_id = ?', [(int) $row['mim_id']]);
                $bound++;
                // the shared draft folder is removed once the last draft has left it (rmdir fails while it has files)
                @rmdir($root . cot_marketimages_dir() . '/0');
            } catch (Throwable $e) {
                foreach ($done as [$old, $target]) {
                    @rename($root . $target, $root . $old);
                }
            }
        }
    } finally {
        Cot::$db->query('SELECT RELEASE_LOCK(?)', [$lock]);
    }
    unset($_SESSION['mim_drafts'][$token]);
    cot_marketimages_cache($itemId, null, true);

    return $bound;
}

/**
 * Removes drafts older than $olderThan seconds (items that were never saved).
 *
 * @return int number of removed images
 */
function cot_marketimages_cleanup_drafts(int $olderThan = 86400, int $limit = 200): int
{
    // the table has no date column: the age of a draft is the age of its file
    $rows = Cot::$db->query(
        'SELECT mim_id, mim_file FROM ' . Cot::$db->marketimages . ' WHERE mim_itemid = 0 ORDER BY mim_id ASC LIMIT ' . max(1, $limit * 5)
    )->fetchAll();
    $before = (int) Cot::$sys['now'] - max(60, $olderThan);
    $root = cot_marketimages_root();
    $n = 0;
    foreach ($rows as $r) {
        if ($n >= $limit) {
            break;
        }
        $file = (string) $r['mim_file'];
        $mtime = $file !== '' && cot_marketimages_safe_rel($file) && is_file($root . $file) ? (int) filemtime($root . $file) : 0;
        if ($mtime < $before && cot_marketimages_delete((int) $r['mim_id'], true) === '') {
            $n++;
        }
    }
    return $n;
}

/* ============================================================================
 * Rights
 * ========================================================================== */

/**
 * Owner and category of a saved item (one query per item per request), or null.
 *
 * @return array{cat:string,owner:int}|null
 */
function cot_marketimages_item_info(int $itemId): ?array
{
    static $cache = [];
    if ($itemId < 1) {
        return null;
    }
    if (!array_key_exists($itemId, $cache)) {
        $r = Cot::$db->query(
            'SELECT fieldmrkt_cat, fieldmrkt_ownerid FROM ' . cot_marketimages_market_table() . ' WHERE fieldmrkt_id = ?',
            [$itemId]
        )->fetch();
        $cache[$itemId] = $r ? ['cat' => (string) $r['fieldmrkt_cat'], 'owner' => (int) $r['fieldmrkt_ownerid']] : null;
    }
    return $cache[$itemId];
}

/**
 * Is the current user allowed to manage images of an item? Same rule as the item edit form:
 * an administrator of the item category, or the owner who has the write right in it (cot_auth('market', cat, 'RWA')).
 * $itemId = 0 means the draft of the "add item" form: needs the write right in some category and a token of this session.
 */
function cot_marketimages_can_manage(int $itemId, string $token = ''): bool
{
    $me = (int) (Cot::$usr['id'] ?? 0);
    if ($me < 1 || !cot_auth('plug', 'marketimages', 'W')) {
        return false;
    }
    if ($itemId === 0) {
        return cot_marketimages_draft_ok($token) && cot_auth('market', 'any', 'W');
    }
    $item = cot_marketimages_item_info($itemId);
    if ($item === null) {
        return false;
    }
    [, $write, $admin] = cot_auth('market', $item['cat'], 'RWA');

    return (bool) $admin || ((bool) $write && $item['owner'] === $me);
}

/**
 * Is the current user allowed to change this image row (a draft row needs its own session token)?
 *
 * @param array<string, mixed> $row
 */
function cot_marketimages_can_row(array $row): bool
{
    if ((int) $row['mim_itemid'] > 0) {
        return cot_marketimages_can_manage((int) $row['mim_itemid']);
    }
    $me = (int) (Cot::$usr['id'] ?? 0);

    return $me > 0
        && (int) $row['mim_userid'] === $me
        && cot_marketimages_can_manage(0, (string) $row['mim_token']);
}

/**
 * Drops the static page cache of an item (item page, its category list, the index) the way the core does it after
 * an item change (Cot::$cache->static->clearByUri), so visitors do not see an old gallery. Only if the core cache is
 * enabled for the module ("cache_market", "cache_index"). Drafts (id 0) have no public page. Once per request and item.
 */
function cot_marketimages_purge_cache(int $itemId): void
{
    static $done = [];
    if ($itemId < 1 || isset($done[$itemId]) || empty(Cot::$cache) || empty(Cot::$cache->static)) {
        return;
    }
    $done[$itemId] = true;
    $byItem = !empty(Cot::$cfg['cache_market']);
    $byIndex = !empty(Cot::$cfg['cache_index']);
    if (!$byItem && !$byIndex) {
        return;
    }
    try {
        if ($byItem && function_exists('cot_market_url')) {
            $r = Cot::$db->query('SELECT fieldmrkt_id, fieldmrkt_cat, fieldmrkt_alias FROM ' . cot_marketimages_market_table() . ' WHERE fieldmrkt_id = ?', [$itemId])->fetch();
            if ($r) {
                Cot::$cache->static->clearByUri(cot_market_url($r));
                Cot::$cache->static->clearByUri(cot_url('market', ['c' => $r['fieldmrkt_cat']]));
            }
        }
        if ($byIndex) {
            Cot::$cache->static->clear('index');
        }
    } catch (Throwable $e) {
        error_log('marketimages purge cache: ' . $e->getMessage());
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
function cot_marketimages_delete(int $id, bool $skipRights = false): string
{
    $row = Cot::$db->query('SELECT * FROM ' . Cot::$db->marketimages . ' WHERE mim_id = ?', [$id])->fetch();
    if (!$row) {
        return 'not_found';
    }
    if (!$skipRights && !cot_marketimages_can_row($row)) {
        return 'forbidden';
    }
    $itemId = (int) $row['mim_itemid'];

    cot_marketimages_unlink((string) $row['mim_file']);
    cot_marketimages_unlink(cot_marketimages_thumb_rel((string) $row['mim_file']));
    Cot::$db->delete(Cot::$db->marketimages, 'mim_id = ?', [$id]);

    if ((int) $row['mim_active'] === 1) {
        $next = Cot::$db->query(
            'SELECT mim_id FROM ' . Cot::$db->marketimages
            . ' WHERE mim_itemid = ? AND mim_token = ? AND mim_userid = ? AND mim_type = ? ORDER BY mim_sort ASC, mim_id ASC LIMIT 1',
            [$itemId, (string) $row['mim_token'], (int) $row['mim_userid'], $row['mim_type']]
        )->fetchColumn();
        if ($next) {
            Cot::$db->update(Cot::$db->marketimages, ['mim_active' => 1], 'mim_id = ?', [(int) $next]);
        }
    }
    cot_marketimages_cache($itemId, null, true);
    cot_marketimages_purge_cache($itemId);

    /* === Hook === */
    foreach (cot_getextplugins('marketimages.delete.done') as $pl) {
        include $pl;
    }
    /* ===== */

    return '';
}

/**
 * Deletes all images of an item that is being deleted. The rows go away at once (inside the item delete
 * transaction); the files are removed at the end of the request, and only if the rows are really gone
 * (the transaction may be rolled back).
 *
 * @return int number of images
 */
function cot_marketimages_delete_item(int $itemId): int
{
    if ($itemId < 1) {
        return 0;
    }
    $rows = Cot::$db->query('SELECT mim_id, mim_file FROM ' . Cot::$db->marketimages . ' WHERE mim_itemid = ?', [$itemId])->fetchAll();
    if (!$rows) {
        return 0;
    }
    $ids = array_map(static fn(array $r): int => (int) $r['mim_id'], $rows);
    $files = [];
    foreach ($rows as $r) {
        $files[] = (string) $r['mim_file'];
        $files[] = cot_marketimages_thumb_rel((string) $r['mim_file']);
    }
    Cot::$db->delete(Cot::$db->marketimages, 'mim_itemid = ?', [$itemId]);
    cot_marketimages_cache($itemId, null, true);

    register_shutdown_function(static function () use ($ids, $files): void {
        try {
            $left = (int) Cot::$db->query(
                'SELECT COUNT(*) FROM ' . Cot::$db->marketimages . ' WHERE mim_id IN (' . implode(',', $ids) . ')'
            )->fetchColumn();
        } catch (Throwable $e) {
            return;
        }
        if ($left === 0) {
            foreach ($files as $rel) {
                cot_marketimages_unlink($rel);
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
function cot_marketimages_set_primary(int $id): string
{
    $row = Cot::$db->query('SELECT * FROM ' . Cot::$db->marketimages . ' WHERE mim_id = ?', [$id])->fetch();
    if (!$row) {
        return 'not_found';
    }
    if (!cot_marketimages_can_row($row)) {
        return 'forbidden';
    }
    $where = 'mim_itemid = ? AND mim_token = ? AND mim_userid = ? AND mim_type = ?';
    $args = [(int) $row['mim_itemid'], (string) $row['mim_token'], (int) $row['mim_userid'], $row['mim_type']];
    Cot::$db->update(Cot::$db->marketimages, ['mim_active' => 0], $where, $args);
    Cot::$db->update(Cot::$db->marketimages, ['mim_active' => 1], 'mim_id = ?', [$id]);
    cot_marketimages_cache((int) $row['mim_itemid'], null, true);
    cot_marketimages_purge_cache((int) $row['mim_itemid']);

    return '';
}

/**
 * Saves a new order of the images of one type. All ids must belong to the scope and the type.
 *
 * @param int[] $ids
 * @return string '' on success or an error code
 */
function cot_marketimages_reorder(int $itemId, string $token, string $type, array $ids): string
{
    if (!cot_marketimages_can_manage($itemId, $token)) {
        return 'forbidden';
    }
    $ids = array_values(array_unique(array_map('intval', $ids)));
    $own = [];
    foreach (cot_marketimages_scope_rows($itemId, $token) as $r) {
        if ($r['mim_type'] === $type) {
            $own[] = (int) $r['mim_id'];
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
        'UPDATE ' . Cot::$db->marketimages . ' SET mim_sort = CASE mim_id' . $case . ' END WHERE mim_id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')',
        array_merge($args, $ids)
    );
    cot_marketimages_cache($itemId, null, true);
    cot_marketimages_purge_cache($itemId);

    return '';
}

/**
 * Saves a caption (alt text) of an image.
 *
 * @return string '' on success or an error code
 */
function cot_marketimages_set_caption(int $id, string $alt): string
{
    $row = Cot::$db->query('SELECT * FROM ' . Cot::$db->marketimages . ' WHERE mim_id = ?', [$id])->fetch();
    if (!$row) {
        return 'not_found';
    }
    if (!cot_marketimages_can_row($row)) {
        return 'forbidden';
    }
    $alt = preg_replace('/[\x00-\x1F\x7F]/u', '', strip_tags($alt)) ?? '';
    $alt = trim(mb_substr($alt, 0, 160));
    Cot::$db->update(Cot::$db->marketimages, ['mim_alt' => $alt], 'mim_id = ?', [$id]);
    cot_marketimages_cache((int) $row['mim_itemid'], null, true);
    cot_marketimages_purge_cache((int) $row['mim_itemid']);

    return '';
}

/* ============================================================================
 * Upload
 * ========================================================================== */

/**
 * Rate limit of uploads: a window of the last hour kept in the session (the table has no date and no IP columns on
 * purpose). It stops accidental floods and simple scripts; it is not a protection against a determined attacker
 * who opens new sessions - for that use the limits of the web server.
 */
function cot_marketimages_rate_ok(int $userId): bool
{
    $limit = (int) cot_marketimages_cfg('uploads_per_hour', 60);
    if ($limit <= 0) {
        return true;
    }
    $now = (int) Cot::$sys['now'];
    $win = array_filter((array) ($_SESSION['mim_uploads'] ?? []), static fn($t): bool => (int) $t > $now - 3600);
    if (count($win) >= $limit) {
        $_SESSION['mim_uploads'] = array_values($win);
        return false;
    }
    $win[] = $now;
    $_SESSION['mim_uploads'] = array_values($win);

    return true;
}

/**
 * Processes a file that is already on disk: validates, decodes, crops, converts to WebP, stores, inserts the row.
 * The caller is responsible for rights and the CSRF token. The source file is never stored.
 * File name: <upload_dir>/<item id>/<image id>-<16 random hex>.webp (+ "-t.webp" thumbnail).
 *
 * @param array{crop?:array,check_rate?:bool,token?:string,userid?:int,src?:string,alt?:string,unlimited?:bool} $opts
 *        token: draft token issued to this session (only for $itemId = 0); userid: uploader (default: current user);
 *        src: origin marker of an imported image, e.g. "attacher:1417" (needs the mim_src column, see
 *        cot_marketimages_ensure_schema()); alt: caption to store with the image
 * @return array{ok:bool,error?:string,args?:array,row?:array,duplicate?:bool}
 */
function cot_marketimages_ingest(int $itemId, string $typeCode, string $path, string $origName, array $opts = []): array
{
    $opts += ['crop' => [], 'check_rate' => true, 'token' => '', 'userid' => (int) (Cot::$usr['id'] ?? 0), 'src' => '', 'alt' => '', 'unlimited' => false, 'purge' => true];
    $fail = static fn(string $e, array $a = []): array => ['ok' => false, 'error' => $e, 'args' => $a];

    $userId = (int) $opts['userid'];
    $token = $itemId > 0 ? '' : (string) $opts['token'];
    if ($itemId < 0 || ($itemId === 0 && !cot_marketimages_draft_ok($token))) {
        return $fail('forbidden');
    }

    $types = cot_marketimages_types();
    if (!isset($types[$typeCode])) {
        return $fail('bad_type');
    }
    $type = $types[$typeCode];

    $size = (int) @filesize($path);
    if ($size <= 0) {
        return $fail('no_file');
    }
    $maxBytes = cot_marketimages_max_bytes();
    if ($size > $maxBytes) {
        return $fail('too_large_cfg', [(int) round($maxBytes / 1048576)]);
    }
    $nameError = cot_marketimages_validate_name($origName);
    if ($nameError !== '') {
        return $fail($nameError);
    }
    $fmt = cot_marketimages_sniff($path);
    if ($fmt === '' || !in_array($fmt, cot_marketimages_allowed_formats(), true)) {
        return $fail('bad_format');
    }
    if (!cot_marketimages_webp_supported()) {
        return $fail('no_webp');
    }
    if ($fmt === 'heic' && !cot_marketimages_imagick_ok('heic')) {
        return $fail('heic_unsupported');
    }
    if (!cot_marketimages_ensure_dir()) {
        return $fail('save_failed');
    }

    $lock = 'mim_' . $itemId . '_' . substr($token, 0, 16);
    $locked = (bool) Cot::$db->query('SELECT GET_LOCK(?, 8)', [$lock])->fetchColumn();
    if (!$locked) {
        return $fail('busy');
    }
    $written = [];
    $insertedId = 0;
    try {
        if ($opts['check_rate'] && !cot_marketimages_rate_ok($userId)) {
            return $fail('rate');
        }
        if ($itemId === 0 && $opts['check_rate']) {
            // a cap that does not depend on the session: a user cannot pile up drafts with new sessions
            $drafts = (int) Cot::$db->query(
                'SELECT COUNT(*) FROM ' . Cot::$db->marketimages . ' WHERE mim_itemid = 0 AND mim_userid = ?',
                [$userId]
            )->fetchColumn();
            if ($drafts >= 100) {
                return $fail('drafts');
            }
        }

        $single = cot_marketimages_type_max($type) <= 1;
        cot_marketimages_cache($itemId, null, true);
        if ($itemId > 0) {
            // images of a saved item may come from different editors: the scope is the item, not the uploader
            $existing = (array) Cot::$db->query(
                'SELECT * FROM ' . Cot::$db->marketimages
                . " WHERE mim_itemid = ? AND mim_token = '' AND mim_type = ? ORDER BY mim_active DESC, mim_sort ASC",
                [$itemId, $typeCode]
            )->fetchAll();
        } else {
            $existing = (array) Cot::$db->query(
                'SELECT * FROM ' . Cot::$db->marketimages
                . ' WHERE mim_itemid = 0 AND mim_token = ? AND mim_userid = ? AND mim_type = ? ORDER BY mim_active DESC, mim_sort ASC',
                [$token, $userId, $typeCode]
            )->fetchAll();
        }
        if (!$single && empty($opts['unlimited']) && count($existing) >= cot_marketimages_type_max($type)) {
            return $fail('quota', [cot_marketimages_type_max($type)]);
        }

        $dim = cot_marketimages_probe($path, $fmt);
        if ($dim === null) {
            return $fail('corrupt');
        }
        $maxPx = (int) cot_marketimages_cfg('max_megapixels', 64) * 1000000;
        if ($dim[0] * $dim[1] > $maxPx) {
            return $fail('too_many_pixels', [(int) cot_marketimages_cfg('max_megapixels', 64)]);
        }
        // the minimum applies to the LONGEST side: a 16:5 cover is only 600 px tall after cropping
        if (max($dim) < (int) $type['mit_minpx']) {
            return $fail('too_small', [(int) $type['mit_minpx']]);
        }
        if (!cot_marketimages_ensure_memory($dim[0], $dim[1])) {
            return $fail('too_many_pixels', [(int) cot_marketimages_cfg('max_megapixels', 64)]);
        }

        $src = cot_marketimages_load($path, $fmt);
        if ($src === null) {
            return $fail('corrupt');
        }
        $crop = [];
        foreach (['x', 'y', 'w', 'h'] as $k) {
            $crop[$k] = (int) ($opts['crop'][$k] ?? 0);
        }
        $main = cot_marketimages_fit($src, $type, $crop);
        unset($src);

        $quality = (int) cot_marketimages_cfg('webp_quality', 82);
        $maxKb = max(50, (int) cot_marketimages_cfg('max_output_kb', 600));
        $bin = cot_marketimages_encode($main, $quality, $maxKb * 1024);
        if ($bin === '') {
            return $fail('save_failed');
        }
        $hash = sha1($bin);

        foreach ($existing as $e) {
            if (hash_equals((string) $e['mim_hash'], $hash)) {
                return ['ok' => true, 'duplicate' => true, 'row' => $e];
            }
        }

        $sortMax = 0;
        foreach ($existing as $e) {
            $sortMax = max($sortMax, (int) $e['mim_sort']);
        }

        // the row first: its id is part of the file name
        $data = [
            'mim_itemid' => $itemId,
            'mim_token' => $token,
            'mim_userid' => $userId,
            'mim_type' => $typeCode,
            'mim_file' => '',
            'mim_width' => imagesx($main),
            'mim_height' => imagesy($main),
            'mim_hash' => $hash,
            'mim_alt' => trim(mb_substr(preg_replace('/[\x00-\x1F\x7F]/u', '', strip_tags((string) $opts['alt'])) ?? '', 0, 160)),
            'mim_active' => ($single || !$existing) ? 1 : 0,
            'mim_sort' => $sortMax + 10,
        ];
        if ((string) $opts['src'] !== '') {
            $data['mim_src'] = mb_substr((string) $opts['src'], 0, 40);
        }
        Cot::$db->insert(Cot::$db->marketimages, $data);
        $insertedId = (int) Cot::$db->lastInsertId();
        $data['mim_id'] = $insertedId;

        $stem = cot_marketimages_item_dir($itemId) . $insertedId . '-' . bin2hex(random_bytes(8));
        $relMain = $stem . '.webp';
        if (!cot_marketimages_write(cot_marketimages_root() . $relMain, $bin)) {
            return $fail('save_failed');
        }
        $written[] = $relMain;

        // the thumbnail is not stored in the table (see cot_marketimages_thumb_rel()), so it always has to exist;
        // an image that is already small gets its own bytes as the thumbnail
        $relThumb = $stem . '-t.webp';
        $thumb = cot_marketimages_thumb($main, max(64, (int) cot_marketimages_cfg('thumb_size', 320)));
        $tbin = $thumb !== null ? cot_marketimages_encode($thumb, max(60, $quality - 4), 150 * 1024) : $bin;
        if ($tbin === '' || !cot_marketimages_write(cot_marketimages_root() . $relThumb, $tbin)) {
            return $fail('save_failed');
        }
        $written[] = $relThumb;

        Cot::$db->update(Cot::$db->marketimages, ['mim_file' => $relMain], 'mim_id = ?', [$insertedId]);
        $data['mim_file'] = $relMain;
        $written = [];
        $insertedId = 0;

        if ($single) {
            foreach ($existing as $old) {
                cot_marketimages_unlink((string) $old['mim_file']);
                cot_marketimages_unlink(cot_marketimages_thumb_rel((string) $old['mim_file']));
                Cot::$db->delete(Cot::$db->marketimages, 'mim_id = ?', [(int) $old['mim_id']]);
            }
        }
        cot_marketimages_cache($itemId, null, true);
        if ($opts['purge']) {
            cot_marketimages_purge_cache($itemId);
        }

        $row = $data;
        /* === Hook === */
        foreach (cot_getextplugins('marketimages.upload.done') as $pl) {
            include $pl;
        }
        /* ===== */

        return ['ok' => true, 'row' => $data];
    } catch (Throwable $e) {
        error_log('marketimages ingest: ' . $e->getMessage());
        return $fail('save_failed');
    } finally {
        foreach ($written as $rel) {
            cot_marketimages_unlink($rel);
        }
        if ($insertedId > 0) {
            Cot::$db->delete(Cot::$db->marketimages, 'mim_id = ?', [$insertedId]);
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
function cot_marketimages_handle_upload(int $itemId, string $token, string $typeCode, array $file, array $crop = []): array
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

    return cot_marketimages_ingest($itemId, $typeCode, $tmp, (string) ($file['name'] ?? ''), ['crop' => $crop, 'token' => $token]);
}

/* ============================================================================
 * AJAX
 * ========================================================================== */

/**
 * Sends a JSON response and stops the script.
 *
 * @param array<string, mixed> $data
 */
function cot_marketimages_json(array $data, int $status = 200): never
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
function cot_marketimages_json_error(string $code, int $status = 400, array $args = []): never
{
    cot_marketimages_json(['ok' => false, 'error' => $code, 'message' => cot_marketimages_msg($code, $args)], $status);
}

/**
 * CSRF check for AJAX POST requests (the token is the Cotonti "x" token: $sys['xk'], the previous one is accepted too).
 */
function cot_marketimages_token_ok(): bool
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
function cot_marketimages_items_json(int $itemId, string $token = ''): array
{
    $out = [];
    foreach (cot_marketimages_types() as $code => $type) {
        $out[$code] = [];
    }
    foreach (cot_marketimages_scope_rows($itemId, $token) as $row) {
        if (isset($out[$row['mim_type']])) {
            $out[$row['mim_type']][] = cot_marketimages_public($row);
        }
    }
    return $out;
}

/**
 * Name of the "market" table with the prefix.
 * Cot::$db->market exists only after the market module functions file has been loaded (it calls registerTable('market')).
 * The AJAX route (index.php?r=marketimages) does not load that file, so without this helper the property is empty and the
 * query becomes "SELECT ... FROM  WHERE ..." (SQL error 1064 -> HTTP 500).
 */
function cot_marketimages_market_table(): string
{
    static $table = '';
    if ($table !== '') {
        return $table;
    }
    // plain property read (works for a real property and for __get); "@" hides the warning for an unregistered table
    $table = (string) @Cot::$db->market;
    if ($table === '') {
        require_once cot_incfile('market', 'module');
        $table = (string) @Cot::$db->market;
    }
    if ($table === '') {
        global $db_x; // last resort: the table prefix from config.php
        $table = ((string) ($db_x ?? 'cot_')) . 'market';
    }

    return $table;
}

/**
 * URL of the AJAX endpoint: always the real entry script, root-relative (works with any URL rewriting,
 * with or without <base href>, in a subfolder, www / non-www). Built by hand on purpose: cot_url('index', ...)
 * depends on urls.dat and can drop "index.php", after which a relative "?r=..." is resolved against the
 * current page URL and the upload request never reaches the router (the JS then shows "Network error").
 */
function cot_marketimages_endpoint(): string
{
    return (defined('COT_SITE_URI') ? COT_SITE_URI : '/') . 'index.php?r=marketimages';
}

/**
 * AJAX dispatcher, called from the "ajax" hook: index.php?r=marketimages&a=<action>
 * Actions: list (GET); upload, delete, primary, sort, caption (POST + CSRF token).
 * Scope: "iid" = item id, or iid=0 plus "draft" = token of the "add item" form.
 */
function cot_marketimages_ajax(): never
{
    // Safety net: any exception or fatal error becomes a JSON answer (and a line in the PHP error log) instead of a
    // blank HTTP 500, so the widget shows the reason. Technical details are shown to administrators only.
    register_shutdown_function(static function (): void {
        $e = error_get_last();
        if ($e === null || !in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_RECOVERABLE_ERROR], true) || headers_sent()) {
            return;
        }
        error_log('marketimages fatal: ' . $e['message'] . ' in ' . $e['file'] . ':' . $e['line']);
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        $detail = !empty(Cot::$usr['isadmin']) ? ' [' . $e['message'] . ' in ' . basename((string) $e['file']) . ':' . $e['line'] . ']' : '';
        echo json_encode(['ok' => false, 'error' => 'internal', 'message' => cot_marketimages_msg('internal') . $detail], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    });
    try {
        cot_marketimages_ajax_run();
    } catch (Throwable $e) {
        error_log('marketimages ajax: ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        $detail = !empty(Cot::$usr['isadmin']) ? ' [' . get_class($e) . ': ' . $e->getMessage() . ' in ' . basename($e->getFile()) . ':' . $e->getLine() . ']' : '';
        cot_marketimages_json(['ok' => false, 'error' => 'internal', 'message' => cot_marketimages_msg('internal') . $detail], 500);
    }
}

/**
 * The AJAX dispatcher itself (see cot_marketimages_ajax()).
 */
function cot_marketimages_ajax_run(): never
{
    $act = (string) cot_import('a', 'G', 'ALP');
    $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    $actor = (int) (Cot::$usr['id'] ?? 0);

    if ($actor < 1) {
        cot_marketimages_json_error('auth', 401);
    }
    if (str_starts_with($act, 'attacher')) {
        cot_marketimages_ajax_attacher($act, $method);
    }
    if (!cot_auth('plug', 'marketimages', 'W')) {
        cot_marketimages_json_error('forbidden', 403);
    }

    if ($method === 'POST' && empty($_POST) && empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        // post_max_size exceeded: PHP discarded the whole request
        cot_marketimages_json_error('too_large_php', 413);
    }

    $src = $method === 'POST' ? 'P' : 'G';
    $itemId = max(0, (int) cot_import('iid', $src, 'INT'));
    $draft = strtolower((string) cot_import('draft', $src, 'ALP'));

    if ($act === 'list') {
        if ($method !== 'GET' || !cot_marketimages_can_manage($itemId, $draft)) {
            cot_marketimages_json_error('forbidden', 403);
        }
        cot_marketimages_json(['ok' => true, 'items' => cot_marketimages_items_json($itemId, $draft)]);
    }

    if ($method !== 'POST') {
        cot_marketimages_json_error('method', 405);
    }
    if (!cot_marketimages_token_ok()) {
        cot_marketimages_json_error('token', 403);
    }

    switch ($act) {
        case 'upload':
            if (!cot_marketimages_can_manage($itemId, $draft)) {
                cot_marketimages_json_error('forbidden', 403);
            }
            $type = strtolower((string) cot_import('type', 'P', 'ALP'));
            $crop = [
                'x' => (int) cot_import('cx', 'P', 'INT'),
                'y' => (int) cot_import('cy', 'P', 'INT'),
                'w' => (int) cot_import('cw', 'P', 'INT'),
                'h' => (int) cot_import('ch', 'P', 'INT'),
            ];
            $res = cot_marketimages_handle_upload($itemId, $draft, $type, (array) ($_FILES['file'] ?? []), $crop);
            if (!$res['ok']) {
                $status = in_array($res['error'], ['rate'], true) ? 429 : (in_array($res['error'], ['too_large_php', 'too_large_cfg'], true) ? 413 : 400);
                cot_marketimages_json_error($res['error'], $status, $res['args'] ?? []);
            }
            cot_marketimages_json([
                'ok' => true,
                'duplicate' => !empty($res['duplicate']),
                'item' => cot_marketimages_public($res['row']),
                'items' => cot_marketimages_items_json($itemId, $draft),
            ]);

        case 'upload_url':
            // only the EDIT form of an existing item (never the add form / draft)
            if ($itemId < 1 || !cot_marketimages_can_manage($itemId, '')) {
                cot_marketimages_json_error($itemId < 1 ? 'url_edit_only' : 'forbidden', $itemId < 1 ? 400 : 403);
            }
            $res = cot_marketimages_handle_url(
                $itemId,
                strtolower((string) cot_import('type', 'P', 'ALP')),
                (string) ($_POST['url'] ?? '')
            );
            if (!$res['ok']) {
                $status = $res['error'] === 'rate' ? 429 : ($res['error'] === 'too_large_cfg' ? 413 : 400);
                cot_marketimages_json_error($res['error'], $status, $res['args'] ?? []);
            }
            cot_marketimages_json([
                'ok' => true,
                'duplicate' => !empty($res['duplicate']),
                'item' => cot_marketimages_public($res['row']),
                'items' => cot_marketimages_items_json($itemId, ''),
            ]);

        case 'delete':
        case 'primary':
        case 'caption':
            $id = (int) cot_import('id', 'P', 'INT');
            if ($id < 1) {
                cot_marketimages_json_error('not_found', 404);
            }
            $owner = Cot::$db->query(
                'SELECT mim_itemid, mim_token FROM ' . Cot::$db->marketimages . ' WHERE mim_id = ?',
                [$id]
            )->fetch();
            if (!$owner) {
                cot_marketimages_json_error('not_found', 404);
            }
            $e = match ($act) {
                'delete' => cot_marketimages_delete($id),
                'primary' => cot_marketimages_set_primary($id),
                default => cot_marketimages_set_caption($id, (string) cot_import('alt', 'P', 'TXT')),
            };
            if ($e !== '') {
                cot_marketimages_json_error($e, $e === 'forbidden' ? 403 : 404);
            }
            cot_marketimages_json(['ok' => true, 'items' => cot_marketimages_items_json((int) $owner['mim_itemid'], (string) $owner['mim_token'])]);

        case 'sort':
            $type = strtolower((string) cot_import('type', 'P', 'ALP'));
            $ids = array_filter(explode(',', (string) cot_import('ids', 'P', 'TXT')), 'strlen');
            $e = cot_marketimages_reorder($itemId, $draft, $type, $ids);
            if ($e !== '') {
                cot_marketimages_json_error($e, $e === 'forbidden' ? 403 : 400);
            }
            cot_marketimages_json(['ok' => true, 'items' => cot_marketimages_items_json($itemId, $draft)]);
    }

    cot_marketimages_json_error('method', 404);
}

/**
 * AJAX of the admin import from "attacher": attacher_scan, attacher_run. Needs the administration right of the plugin,
 * the POST method and the CSRF token.
 */
function cot_marketimages_ajax_attacher(string $act, string $method): never
{
    if (!cot_auth('plug', 'marketimages', 'A')) {
        cot_marketimages_json_error('forbidden', 403);
    }
    if ($method !== 'POST') {
        cot_marketimages_json_error('method', 405);
    }
    if (!cot_marketimages_token_ok()) {
        cot_marketimages_json_error('token', 403);
    }
    if (!cot_marketimages_attacher_available()) {
        cot_marketimages_json_error('attacher_missing', 404);
    }
    if ($act === 'attacher_scan') {
        cot_marketimages_json(['ok' => true] + cot_marketimages_attacher_scan());
    }
    if ($act === 'attacher_run') {
        $res = cot_marketimages_attacher_run(
            strtolower((string) cot_import('type', 'P', 'ALP')),
            [
                'item' => (int) cot_import('citem', 'P', 'INT'),
                'order' => (int) cot_import('corder', 'P', 'INT'),
                'id' => (int) cot_import('cid', 'P', 'INT'),
            ]
        );
        if (empty($res['ok'])) {
            cot_marketimages_json_error((string) $res['error'], 400);
        }
        cot_marketimages_json($res);
    }
    cot_marketimages_json_error('method', 404);
}

/* ============================================================================
 * Rendering
 * ========================================================================== */

/**
 * Links a CSS/JS file (path relative to the site root) to the page, once.
 */
function cot_marketimages_link(string $rel, bool $isCss, bool $versioned = true): void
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
    $url = COT_SITE_URI . $rel . ($versioned ? '?v=' . (int) @filemtime(cot_marketimages_root() . $rel) : '');
    $tag = $isCss
        ? '<link rel="stylesheet" href="' . $url . '">'
        : '<script src="' . $url . '" defer></script>';
    Cot::$out['head'] = (Cot::$out['head'] ?? '') . $tag;
}

/**
 * Adds the plugin CSS (and JS for the upload widget) to the page.
 */
function cot_marketimages_assets(bool $withJs = false): void
{
    $base = (Cot::$cfg['plugins_dir'] ?? 'plugins') . '/marketimages/';
    cot_marketimages_link($base . 'css/marketimages.css', true);
    if ($withJs) {
        cot_marketimages_link($base . 'js/marketimages.js', false);
    }
}

/**
 * Adds the gallery assets: the plugin CSS and the gallery script (carousel, product gallery, Fancybox binding).
 * Fancybox itself (lib/fancybox/css/fancybox.css, lib/fancybox/js/fancybox.umd.js) is NOT linked here:
 * the theme must load it (see docs/INTEGRATION.ru.md).
 */
function cot_marketimages_gallery_assets(): void
{
    cot_marketimages_assets(false);
    $base = (Cot::$cfg['plugins_dir'] ?? 'plugins') . '/marketimages/';
    cot_marketimages_link($base . 'js/marketimages.gallery.js', false);
}

/**
 * Builds the <img> of a stored image ('' when there is no row).
 *
 * @param array<string, mixed>|null $row DB row or null
 * @param array<string, mixed> $type
 */
function cot_marketimages_img(?array $row, array $type, string $title = '', bool $thumb = false): string
{
    if (!$row) {
        return '';
    }
    $rel = $thumb ? cot_marketimages_thumb_rel((string) $row['mim_file']) : (string) $row['mim_file'];
    $alt = $row['mim_alt'] !== '' ? $row['mim_alt'] : ($title !== '' ? $title : cot_marketimages_type_title($type));

    return cot_rc('marketimages_img', [
        'src' => htmlspecialchars(cot_marketimages_url((string) $rel), ENT_QUOTES),
        'alt' => htmlspecialchars((string) $alt, ENT_QUOTES, 'UTF-8', false),
        'code' => htmlspecialchars((string) $type['mit_code'], ENT_QUOTES),
        'shape' => htmlspecialchars((string) $type['mit_shape'], ENT_QUOTES),
        'dim' => $thumb
            ? ''
            : ' width="' . (int) $row['mim_width'] . '" height="' . (int) $row['mim_height'] . '"',
    ]);
}

/**
 * <img> of the primary image of a type for an item ('' if none): {MARKET_ID|cot_marketimages_image($this, 'cover')}
 */
function cot_marketimages_image(int|string|float|null $itemId, string $type = 'cover', string $title = '', bool $thumb = false): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $itemId = (int) $itemId;
    $type = strtolower($type);
    $types = cot_marketimages_types();
    $row = isset($types[$type]) && $itemId > 0 ? (cot_marketimages_active($itemId)[$type] ?? null) : null;

    return $row ? cot_marketimages_img($row, $types[$type], $title, $thumb) : '';
}

/**
 * URL of the primary image of a type for an item ('' if none): {MARKET_ID|cot_marketimages_src($this, 'cover')}
 */
function cot_marketimages_src(int|string|float|null $itemId, string $type = 'cover', bool $thumb = false): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $itemId = (int) $itemId;
    $type = strtolower($type);
    $row = $itemId > 0 ? (cot_marketimages_active($itemId)[$type] ?? null) : null;
    if (!$row) {
        return '';
    }
    return cot_marketimages_url((string) ($thumb ? cot_marketimages_thumb_rel((string) $row['mim_file']) : $row['mim_file']));
}

/**
 * Number of images of an item: of one type, or of all types when $type is ''.
 */
function cot_marketimages_count(int|string|float|null $itemId, string $type = ''): int
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $itemId = (int) $itemId;
    $type = strtolower($type);
    $rows = cot_marketimages_item_rows($itemId);
    if ($type === '') {
        return count($rows);
    }
    return count(array_filter($rows, static fn(array $r): bool => $r['mim_type'] === $type));
}

/**
 * Cover banner block ('' if the item has no image of the type): {MARKET_ID|cot_marketimages_cover($this, 'cover', $this)}
 */
function cot_marketimages_cover(int|string|float|null $itemId, string $type = 'cover', string $title = ''): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $itemId = (int) $itemId;
    $type = strtolower($type);
    $img = cot_marketimages_image($itemId, $type, $title);

    return $img === '' ? '' : cot_rc('marketimages_cover', ['img' => $img]);
}

/**
 * Gallery HTML of a multi-image type. Three templates (theme-overridable tpl files):
 *  - tiles    : marketimages.gallery.tiles.tpl    - grid of thumbnails
 *  - carousel : marketimages.gallery.carousel.tpl - one big image and a thumbnail strip below
 *  - amazon   : marketimages.gallery.amazon.tpl   - "product page": vertical thumbnails, big image with hover zoom
 * All of them open the images in the Fancybox lightbox (swipe / arrows) when the theme loads Fancybox.
 *
 * @param string|null $mode 'tiles' | 'carousel' | 'amazon' | null = the "view" of the type
 */
function cot_marketimages_gallery(int|string|float|null $itemId, string $typeCode, ?string $mode = null, string $title = ''): string
{
    // called from templates: an empty or non-numeric tag value must give "no images", never a TypeError
    $itemId = (int) $itemId;
    $typeCode = strtolower($typeCode);
    $types = cot_marketimages_types();
    if (!isset($types[$typeCode]) || $itemId < 1) {
        return '';
    }
    $rows = cot_marketimages_rows_of($itemId, $typeCode);
    if (!$rows) {
        return '';
    }
    if (!in_array($mode, cot_marketimages_views(), true)) {
        $mode = (string) $types[$typeCode]['mit_view'];
        if (!in_array($mode, cot_marketimages_views(), true)) {
            $mode = 'tiles';
        }
    }
    cot_marketimages_gallery_assets();

    $esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8', false);
    $id = 'mim-' . $itemId . '-' . $typeCode . '-' . $mode;

    $tt = new XTemplate(cot_tplfile('marketimages.gallery.' . $mode, 'plug'));
    $tt->assign([
        'GAL_ID' => $esc($id),
        'GAL_CODE' => $esc($typeCode),
        'GAL_COUNT' => count($rows),
        'GAL_BIND' => (int) cot_marketimages_cfg('fancybox', 1) === 1 ? 1 : 0,
        'GAL_PREV' => $esc((string) (Cot::$L['marketimages_gallery_prev'] ?? 'Previous')),
        'GAL_NEXT' => $esc((string) (Cot::$L['marketimages_gallery_next'] ?? 'Next')),
        'GAL_HINT' => $esc((string) (Cot::$L['marketimages_gallery_hint'] ?? '')),
    ]);
    foreach (array_values($rows) as $i => $row) {
        $thumbRel = cot_marketimages_thumb_rel((string) $row['mim_file']);
        $caption = (string) $row['mim_alt'];
        $tt->assign([
            'ITEM_INDEX' => $i,
            'ITEM_NUM' => $i + 1,
            'ITEM_ACTIVE' => $i === 0 ? ' is-active' : '',
            'ITEM_SRC' => $esc(cot_marketimages_url((string) $row['mim_file'])),
            'ITEM_THUMB' => $esc(cot_marketimages_url($thumbRel)),
            'ITEM_W' => (int) $row['mim_width'],
            'ITEM_H' => (int) $row['mim_height'],
            'ITEM_CAPTION' => $esc($caption),
            'ITEM_ALT' => $esc($caption !== '' ? $caption : $title),
            'ITEM_IMG' => cot_marketimages_img($row, $types[$typeCode], $title, true),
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
 * Builds the upload widget for the item add / edit forms.
 * $itemId = 0: the "add item" form; the widget carries a draft token (a hidden field "mimg_draft").
 */
function cot_marketimages_widget(int $itemId, string $draftToken = ''): string
{
    if (!cot_marketimages_can_manage($itemId, $draftToken)) {
        return '';
    }
    $types = cot_marketimages_types();
    if (!$types) {
        return '';
    }
    cot_marketimages_assets(true);

    $i18n = [];
    foreach (Cot::$L as $key => $value) {
        if (is_string($value) && str_starts_with((string) $key, 'marketimages_js_')) {
            $i18n[substr((string) $key, strlen('marketimages_js_'))] = $value;
        }
    }

    $items = cot_marketimages_items_json($itemId, $draftToken);
    $cfgTypes = [];
    foreach ($types as $code => $type) {
        $cfgTypes[] = [
            'code' => $code,
            'title' => cot_marketimages_type_title($type),
            'width' => (int) $type['mit_width'],
            'height' => (int) $type['mit_height'],
            'ratio' => (string) $type['mit_ratio'],
            'max' => cot_marketimages_type_max($type),
            'shape' => (string) $type['mit_shape'],
            'minpx' => (int) $type['mit_minpx'],
            'items' => $items[$code] ?? [],
        ];
    }

    $exts = array_keys(cot_marketimages_formats()['whitelist']);
    $config = [
        'endpoint' => cot_marketimages_endpoint(),
        'token' => (string) Cot::$sys['xk'],
        'iid' => $itemId,
        'draft' => $itemId === 0 ? $draftToken : '',
        'urlUpload' => $itemId > 0 && cot_marketimages_remote_enabled(),
        'maxBytes' => cot_marketimages_max_bytes(),
        'quality' => max(0.5, min(0.95, (int) cot_marketimages_cfg('webp_quality', 82) / 100)),
        'accept' => 'image/*,.' . implode(',.', $exts),
        'types' => $cfgTypes,
        'i18n' => $i18n,
    ];

    $tt = new XTemplate(cot_tplfile('marketimages.widget', 'plug'));
    $tt->assign([
        'MIM_CONFIG' => htmlspecialchars(
            (string) json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE),
            ENT_QUOTES
        ),
        'MIM_MAX_MB' => (int) round(cot_marketimages_max_bytes() / 1048576),
        'MIM_ACCEPT' => htmlspecialchars($config['accept'], ENT_QUOTES),
        'MIM_DRAFT' => $itemId === 0 ? htmlspecialchars($draftToken, ENT_QUOTES) : '',
        'MIM_URL_ON' => $itemId > 0 && cot_marketimages_remote_enabled() ? 1 : 0,
    ]);
    foreach ($types as $code => $type) {
        $tt->assign([
            'TYPE_CODE' => htmlspecialchars($code, ENT_QUOTES),
            'TYPE_TITLE' => htmlspecialchars(cot_marketimages_type_title($type), ENT_QUOTES),
            'TYPE_WIDTH' => (int) $type['mit_width'],
            'TYPE_HEIGHT' => (int) $type['mit_height'],
            'TYPE_RATIO' => htmlspecialchars((string) $type['mit_ratio'], ENT_QUOTES),
            'TYPE_MAX' => cot_marketimages_type_max($type),
            'TYPE_SINGLE' => cot_marketimages_type_max($type) <= 1 ? 1 : 0,
            'TYPE_SHAPE' => htmlspecialchars((string) $type['mit_shape'], ENT_QUOTES),
        ]);
        $tt->parse('MAIN.TYPE');
    }
    $tt->parse('MAIN');

    return $tt->text('MAIN');
}

/* ============================================================================
 * Template tags of the market module (hook markettags.main)
 * ========================================================================== */

/**
 * Is this item the one requested by the current URL (market.php?id=..&c=.. or the alias)?
 * Used to build the heavy gallery tags only for the item being shown, not for related-item widgets.
 *
 * @param array<string, mixed> $item
 */
function cot_marketimages_is_current_item(array $item): bool
{
    if ((Cot::$env['ext'] ?? '') !== 'market') {
        return false;
    }
    if (in_array((string) cot_import('m', 'G', 'ALP'), ['add', 'edit', 'counter'], true)) {
        return false;
    }
    $id = (int) cot_import('id', 'G', 'INT');
    if ($id > 0) {
        return $id === (int) $item['fieldmrkt_id'];
    }
    $al = (string) cot_import('al', 'G', 'TXT');

    return $al !== '' && $al === (string) ($item['fieldmrkt_alias'] ?? '');
}

/**
 * Tags for cot_generate_markettags(): the keys get the caller's prefix (MARKET_, LIST_ROW_ ...).
 * For every type (T = code in upper case): IMAGES_T, IMAGES_T_SRC, IMAGES_T_THUMB_SRC, IMAGES_T_HAS, IMAGES_T_COUNT;
 * for types with many images also IMAGES_T_GALLERY, _GALLERY_TILES, _GALLERY_CAROUSEL, _GALLERY_AMAZON
 * (see the "gallery_tags" setting); IMAGES_COVER_BLOCK for the type "cover"; IMAGES_TOTAL; IMAGES_MAIN, IMAGES_MAIN_SRC,
 * IMAGES_MAIN_THUMB_SRC, IMAGES_MAIN_HAS (the cover, else the first image of any type).
 * T is a placeholder: the real tag uses the type code in upper case, e.g. IMAGES_PHOTO_THUMB_SRC.
 *
 * @param array<string, mixed> $item
 * @return array<string, mixed>
 */
function cot_marketimages_tags(array $item): array
{
    static $memo = [];
    $itemId = (int) ($item['fieldmrkt_id'] ?? 0);
    $title = (string) ($item['fieldmrkt_title'] ?? '');
    $types = cot_marketimages_types();
    $rows = $itemId > 0 && $types ? cot_marketimages_item_rows($itemId) : [];

    // the same tags are asked twice on the item card itself (market.tags and markettags.main): build them once, but only
    // while the images, the types and the settings are the same
    $memoKey = $itemId . '|' . (cot_marketimages_is_current_item($item) ? 1 : 0) . '|' . cot_marketimages_cfg('gallery_tags', 'detail')
        . '|' . md5(json_encode([$title, $rows, $types, cot_marketimages_cfg('max_tiles'), cot_marketimages_cfg('max_slider')]));
    if ($itemId > 0 && isset($memo[$memoKey])) {
        return $memo[$memoKey];
    }

    $by = [];
    foreach ($rows as $r) {
        $by[$r['mim_type']][] = $r;
    }
    $galleryMode = (string) cot_marketimages_cfg('gallery_tags', 'detail');
    $galleries = $galleryMode === 'always' || ($galleryMode === 'detail' && cot_marketimages_is_current_item($item));

    $out = ['IMAGES_TOTAL' => count($rows)];
    foreach ($types as $code => $type) {
        $T = strtoupper($code);
        $list = $by[$code] ?? [];
        $multi = cot_marketimages_type_max($type) > 1;
        $main = $list[0] ?? null;
        foreach ($list as $r) {
            if ((int) $r['mim_active'] === 1) {
                $main = $r;
                break;
            }
        }
        $out["IMAGES_$T"] = $main ? cot_marketimages_img($main, $type, $title, $multi) : '';
        $out["IMAGES_{$T}_SRC"] = $main ? cot_marketimages_url((string) $main['mim_file']) : '';
        $out["IMAGES_{$T}_THUMB_SRC"] = $main ? cot_marketimages_url(cot_marketimages_thumb_rel((string) $main['mim_file'])) : '';
        $out["IMAGES_{$T}_HAS"] = $main ? 1 : 0;
        $out["IMAGES_{$T}_COUNT"] = count($list);
        if ($code === 'cover') {
            $coverImg = $out["IMAGES_$T"];
            if ($coverImg !== '' && cot_marketimages_is_current_item($item)) {
                // the banner of the item being shown is above the fold: do not lazy-load it
                $coverImg = str_replace(' loading="lazy"', ' loading="eager" fetchpriority="high"', $coverImg);
            }
            $out['IMAGES_COVER_BLOCK'] = $coverImg !== '' ? cot_rc('marketimages_cover', ['img' => $coverImg]) : '';
        }
        if ($multi) {
            $on = $galleries && $list;
            $out["IMAGES_{$T}_GALLERY"] = $on ? cot_marketimages_gallery($itemId, $code, null, $title) : '';
            foreach (cot_marketimages_views() as $view) {
                $out["IMAGES_{$T}_GALLERY_" . strtoupper($view)] = $on ? cot_marketimages_gallery($itemId, $code, $view, $title) : '';
            }
        }
    }
    if (!isset($types['cover'])) {
        $out['IMAGES_COVER_BLOCK'] = '';
    }

    // IMAGES_MAIN*: one image of the item whatever the type is - the cover if there is one, else the first image
    // of the first type (in the order of types) that has images. Handy for cards in lists.
    $mainRow = null;
    $mainType = null;
    foreach (array_merge(isset($types['cover']) ? ['cover' => $types['cover']] : [], $types) as $code => $type) {
        if (!empty($by[$code])) {
            $mainRow = $by[$code][0];
            foreach ($by[$code] as $r) {
                if ((int) $r['mim_active'] === 1) {
                    $mainRow = $r;
                    break;
                }
            }
            $mainType = $type;
            break;
        }
    }
    $out['IMAGES_MAIN_HAS'] = $mainRow ? 1 : 0;
    $out['IMAGES_MAIN'] = $mainRow ? cot_marketimages_img($mainRow, $mainType, $title, (int) $mainType['mit_max_items'] > 1) : '';
    $out['IMAGES_MAIN_SRC'] = $mainRow ? cot_marketimages_url((string) $mainRow['mim_file']) : '';
    $out['IMAGES_MAIN_THUMB_SRC'] = $mainRow
        ? cot_marketimages_url(cot_marketimages_thumb_rel((string) $mainRow['mim_file']))
        : '';

    if ($itemId > 0) {
        $memo[$memoKey] = $out;
    }

    return $out;
}

/* ============================================================================
 * Maintenance (admin)
 * ========================================================================== */

/**
 * Removes images whose item no longer exists (an item deleted by a path that does not call the hook).
 *
 * @return int number of removed images
 */
function cot_marketimages_cleanup_orphans(int $limit = 500): int
{
    $rows = Cot::$db->query(
        'SELECT a.mim_id FROM ' . Cot::$db->marketimages . ' a LEFT JOIN ' . cot_marketimages_market_table()
        . ' p ON p.fieldmrkt_id = a.mim_itemid WHERE a.mim_itemid > 0 AND p.fieldmrkt_id IS NULL LIMIT ' . max(1, $limit)
    )->fetchAll(PDO::FETCH_COLUMN);
    $n = 0;
    foreach ($rows as $id) {
        if (cot_marketimages_delete((int) $id, true) === '') {
            $n++;
        }
    }
    return $n;
}

/* ============================================================================
 * Import from the "attacher" plugin
 * ========================================================================== */

/**
 * Makes sure the table has the mim_src column (origin marker of imported images). Fresh installs have it, an update
 * from 1.0.0 gets it from setup/marketimages.update.1.1.0.php; this call repairs the case when the update step was skipped.
 * Only the import calls it, ordinary uploads do not depend on the column.
 */
function cot_marketimages_ensure_schema(): bool
{
    try {
        Cot::$db->query('SELECT mim_src FROM ' . Cot::$db->marketimages . ' LIMIT 0');
        return true;
    } catch (Throwable $e) {
        // missing column: add it below
    }
    try {
        Cot::$db->query('ALTER TABLE ' . Cot::$db->marketimages . " ADD COLUMN mim_src varchar(40) NOT NULL DEFAULT ''");
        Cot::$db->query('CREATE INDEX mim_src ON ' . Cot::$db->marketimages . ' (mim_src)');
        return true;
    } catch (Throwable $e) {
        error_log('marketimages schema: ' . $e->getMessage());
        return false;
    }
}

/**
 * Is the table of the "attacher" plugin present?
 */
function cot_marketimages_attacher_available(): bool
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
 * What can be imported: images of market items (att_area = 'market', att_img = 1) whose item still exists.
 *
 * @return array{images:int,items:int,orphans:int,not_images:int,imported:int}
 */
function cot_marketimages_attacher_scan(): array
{
    $a = Cot::$db->attacher;
    $row = Cot::$db->query(
        "SELECT COUNT(*) AS n, COUNT(DISTINCT x.att_item) AS p FROM $a x INNER JOIN " . cot_marketimages_market_table()
        . " pg ON pg.fieldmrkt_id = x.att_item WHERE x.att_area = 'market' AND x.att_img = 1"
    )->fetch();
    $all = (int) Cot::$db->query("SELECT COUNT(*) FROM $a WHERE att_area = 'market' AND att_img = 1")->fetchColumn();
    $notImages = (int) Cot::$db->query("SELECT COUNT(*) FROM $a WHERE att_area = 'market' AND (att_img = 0 OR att_img IS NULL)")->fetchColumn();
    $done = 0;
    if (cot_marketimages_ensure_schema()) {
        $done = (int) Cot::$db->query(
            'SELECT COUNT(*) FROM ' . Cot::$db->marketimages . " WHERE mim_src LIKE 'attacher:%'"
        )->fetchColumn();
    }

    return [
        'images' => (int) $row['n'],
        'items' => (int) $row['p'],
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
function cot_marketimages_attacher_import_one(array $att, array $type): string
{
    $itemId = (int) $att['att_item'];
    $code = (string) $type['mit_code'];
    $src = 'attacher:' . (int) $att['att_id'];

    $have = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->marketimages . ' WHERE mim_src = ? AND mim_type = ?',
        [$src, $code]
    )->fetchColumn();
    if ($have > 0) {
        return 'exists';
    }
    $count = (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->marketimages . " WHERE mim_itemid = ? AND mim_token = '' AND mim_type = ?",
        [$itemId, $code]
    )->fetchColumn();
    if (cot_marketimages_type_max($type) <= 1 && $count >= 1) {
        return 'quota'; // a single-image type is never replaced by an import: the first image wins
    }

    $rel = ltrim(str_replace('\\', '/', (string) $att['att_path']), '/');
    if ($rel === '' || str_contains($rel, '..') || str_contains($rel, "\0") || !preg_match('#^[A-Za-z0-9_./\-]+$#', $rel)) {
        return 'missing';
    }
    $root = realpath(cot_marketimages_root());
    $abs = $root !== false ? realpath($root . '/' . $rel) : false;
    if ($abs === false || !is_file($abs) || !str_starts_with($abs, $root . DIRECTORY_SEPARATOR)) {
        return 'missing';
    }
    $own = realpath($root . '/' . cot_marketimages_dir());
    if ($own !== false && str_starts_with($abs, $own . DIRECTORY_SEPARATOR)) {
        return 'missing'; // never "import" our own files
    }

    $res = cot_marketimages_ingest($itemId, $code, $abs, basename($rel), [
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
 * The walk goes through the images ordered by item, then by the attacher order, then by id; the cursor is the last
 * processed (item, order, id) triple, so an interrupted import resumes exactly where it stopped, and repeating a
 * step is harmless (images already imported are recognised by mim_src).
 *
 * @param array{item?:int,order?:int,id?:int} $cursor
 * @return array<string, mixed>
 */
function cot_marketimages_attacher_run(string $typeCode, array $cursor, int $budgetSeconds = 12, int $limit = 25): array
{
    $types = cot_marketimages_types();
    if (!isset($types[$typeCode])) {
        return ['ok' => false, 'error' => 'bad_type'];
    }
    if (!cot_marketimages_attacher_available()) {
        return ['ok' => false, 'error' => 'attacher_missing'];
    }
    if (!cot_marketimages_ensure_schema()) {
        return ['ok' => false, 'error' => 'save_failed'];
    }
    @set_time_limit(max(60, $budgetSeconds * 5));
    $started = microtime(true);

    $cp = (int) ($cursor['item'] ?? 0);
    $co = (int) ($cursor['order'] ?? 0);
    $ci = (int) ($cursor['id'] ?? 0);
    $a = Cot::$db->attacher;
    $rows = Cot::$db->query(
        "SELECT x.* FROM $a x INNER JOIN " . cot_marketimages_market_table() . " pg ON pg.fieldmrkt_id = x.att_item
         WHERE x.att_area = 'market' AND x.att_img = 1 AND (x.att_item > ? OR (x.att_item = ? AND (COALESCE(x.att_order, 0) > ?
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
        $r = cot_marketimages_attacher_import_one($att, $types[$typeCode]);
        $out['processed']++;
        $key = str_starts_with($r, 'failed') ? 'failed' : $r;
        $out[$key]++;
        if (in_array($key, ['missing', 'small', 'failed'], true)) {
            $why = str_starts_with($r, 'failed:') ? substr($r, 7) : ($r === 'small' ? 'too_small' : 'file_missing');
            $out['problems'][] = [
                'att_id' => (int) $att['att_id'], 'item' => (int) $att['att_item'],
                'file' => (string) $att['att_path'], 'code' => $why,
                'message' => cot_marketimages_msg($why, $why === 'too_small' ? [(int) $types[$typeCode]['mit_minpx']] : []),
            ];
        }
        $out['cursor'] = ['item' => (int) $att['att_item'], 'order' => (int) ($att['att_order'] ?? 0), 'id' => (int) $att['att_id']];
    }
    $out['done'] = $out['processed'] >= count($rows) && count($rows) < max(1, min(100, $limit));

    return $out;
}
