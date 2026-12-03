<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=ajax
[END_COT_EXT]
==================== */

defined('COT_CODE') or die('Wrong URL');

// Очистка вывода
if (ob_get_level()) ob_clean();
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once cot_incfile('sitemap_users', 'plug');

// Заголовок сразу после старта буфера
header('Content-Type: application/xml; charset=utf-8');

// Параметры
$d = cot_import('d', 'G', 'INT') ?? 0;
$a = cot_import('a', 'G', 'ALP') ?? '';

$cfgPlug = Cot::$cfg['plugin']['sitemap_users'] ?? [];
$perpage = (int) ($cfgPlug['perpage'] ?? 50000);
$cache_ttl = (int) ($cfgPlug['cache_ttl'] ?? 3600);

$cacheDir = rtrim(Cot::$cfg['cache_dir'] ?? 'datas/cache', '/') . '/sitemap_users';
if (!file_exists($cacheDir)) {
    mkdir($cacheDir, 0755, true);
}

// ========================
// ИНДЕКСНЫЙ ФАЙЛ
// ========================
if ($a === 'index') {
    $indexFile = $cacheDir . '/sitemap_users_index.xml';
    $needRegen = true;
    if (file_exists($indexFile) && (Cot::$sys['now'] - filemtime($indexFile)) < $cache_ttl) {
        $needRegen = false;
    }

    if ($needRegen) {
        // Читаем количество элементов
        $countFile = $cacheDir . '/sitemap.count';
        $items = 0;
        if (file_exists($countFile)) {
            $items = (int) file_get_contents($countFile);
        }

        $t = new XTemplate(cot_tplfile('sitemap_users.index', 'plug'));
        $pages = max(1, (int) ceil($items / $perpage));

        $usePretty = (bool) ($cfgPlug['use_pretty_urls'] ?? false);
        for ($pg = 0; $pg < $pages; $pg++) {
            if ($usePretty) {
                $url = Cot::$cfg['mainurl'] . '/sitemap-users.xml';
                if ($pg > 0) $url .= '?d=' . $pg;
            } else {
                $dParam = $pg > 0 ? "&d={$pg}" : '';
                $url = Cot::$cfg['mainurl'] . '/index.php?r=sitemap_users' . $dParam;
            }
            $t->assign([
                'SITEMAP_ROW_URL'  => $url,
                'SITEMAP_ROW_DATE' => sitemap_users_date(time()),
            ]);
            $t->parse('MAIN.SITEMAP_ROW');
        }
        $t->parse('MAIN');

        $indexXml = $t->text();
        $indexXml = preg_replace('/^[\s\xEF\xBB\xBF]+/', '', $indexXml);
        $indexXml = preg_replace('/^<\?xml.*?\?>\s*/', '', $indexXml);
        $indexXml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $indexXml;

        file_put_contents($indexFile, $indexXml);
    }

    header('Content-Type: application/xml; charset=utf-8');
    echo file_get_contents($indexFile);
    ob_end_flush();
    exit;
}

// ========================
// ОСНОВНАЯ КАРТА
// ========================
$countFile = $cacheDir . '/sitemap.count';
$needRegen = true;
$items = 0;

if (file_exists($countFile) && filesize($countFile) > 0) {
    $mtime = filemtime($countFile);
    if ($mtime !== false && (Cot::$sys['now'] - $mtime) < $cache_ttl) {
        $needRegen = false;
        $items = (int) file_get_contents($countFile);
    }
}

if ($needRegen) {
    $t = new XTemplate(cot_tplfile('sitemap_users', 'plug'));
    $items = 0;

    if (($cfgPlug['users'] ?? true) && cot_module_active('users') && cot_auth('users', 'a', 'R')) {
        require_once cot_incfile('users', 'module');

        $sitemap_join_columns = '';
        $sitemap_join_tables  = '';
        $sitemap_where = [];

        /* === Hook for query modification === */
        foreach (cot_getextplugins('sitemap_users.query') as $pl) {
            include $pl;
        }

        $whereSQL = !empty($sitemap_where) ? 'WHERE ' . implode(' AND ', $sitemap_where) : '';

        $res = Cot::$db->query(
            "SELECT u.user_id, u.user_name {$sitemap_join_columns}
             FROM " . Cot::$db->users . " AS u {$sitemap_join_tables}
             {$whereSQL}
             ORDER BY u.user_id"
        );

        while ($row = $res->fetch()) {
            sitemap_users_parse($t, $items, [
                'url'  => cot_url('users', [
                    'm' => 'details',
                    'id' => $row['user_id'] ?? 0,
                    'u' => $row['user_name'] ?? ''
                ]),
                'date' => 0,
                'freq' => $cfgPlug['users_freq'] ?? 'daily',
                'prio' => $cfgPlug['users_prio'] ?? '0.5',
            ]);
            unset($row);
        }
        $res->closeCursor();
    }

    /* === Hook for custom modules === */
    foreach (cot_getextplugins('sitemap_users.main') as $pl) {
        include $pl;
    }

    // Сохраняем последнюю страницу и счётчик
    $t->parse();
    sitemap_users_save($t->text(), (int) ceil($items / $perpage) - 1);
    file_put_contents($countFile, $items);
}

// Отдача готового файла
$cacheFile = $d > 0 ? $cacheDir . "/sitemap.{$d}.xml" : $cacheDir . '/sitemap.xml';
header('Content-Type: application/xml; charset=utf-8');
if (file_exists($cacheFile)) {
    $xml = file_get_contents($cacheFile);
    $xml = preg_replace('/^[\s\xEF\xBB\xBF]+/', '', $xml);
    $xml = preg_replace('/^<\?xml.*?\?>\s*/', '', $xml);
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . $xml;
} else {
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
       . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>';
}

ob_end_flush();
exit;