<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * Page Mass Edit admin panel – tabs: mainlist (view/search) and massedit (mass editing)
 *
 * Filename: plugins/pagemassedit/pagemassedit.admin.php
 * pagemassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 10Th, 2026
 * @package pagemassedit
 * @version 2.0.0
 * @author webitproff
 * @copyright (c) webitproff 2026 | https://github.com/webitproff/pagemassedit-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

use cot\modules\page\inc\PageDictionary;
use cot\modules\page\inc\PageControlService;

require_once cot_incfile('pagemassedit', 'plug');  

$tab = cot_import('tab', 'G', 'ALP') ?: 'mainlist';
$a   = cot_import('a',   'G', 'ALP');

$t = new XTemplate(cot_tplfile('pagemassedit.admin', 'plug', true));

$t->assign([
    'TAB_MAINLIST_ACTIVE' => $tab === 'mainlist' ? 'active' : '',
    'TAB_MASSEDIT_ACTIVE' => $tab === 'massedit' ? 'active' : '',
    'URL_MAINLIST'        => cot_url('admin', ['m'=>'other','p'=>'pagemassedit','tab'=>'mainlist']),
    'URL_MASSEDIT'        => cot_url('admin', ['m'=>'other','p'=>'pagemassedit','tab'=>'massedit']),
]);

/* ========== Вкладка: Список страниц ========== */
if ($tab === 'mainlist') {
    $perPage = (int) Cot::$cfg['plugin']['pagemassedit']['perpage'] ?: 20;
    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);

    // Параметры поиска
    $sq = cot_import('sq', 'G', 'TXT');
    $sq = ($sq !== null) ? trim($sq) : '';
    $c  = cot_import('c', 'G', 'TXT');
    $search_in = cot_import('search_in', 'G', 'ALP', 8);
    if (!in_array($search_in, ['title', 'full', 'desc'])) {
        $search_in = 'title';
    }
    $filter_id = cot_import('filter_id', 'G', 'INT');

    $highlight_words = [];
    if (!empty($sq)) {
        $highlight_words = preg_split('/\s+/', $sq, -1, PREG_SPLIT_NO_EMPTY);
    }

    $urlParams = ['m'=>'other', 'p'=>'pagemassedit', 'tab'=>'mainlist'];
    if (!empty($sq)) $urlParams['sq'] = $sq;
    if (!empty($c))  $urlParams['c']  = $c;
    if ($search_in != 'title') $urlParams['search_in'] = $search_in;
    if (!empty($filter_id)) $urlParams['filter_id'] = $filter_id;

    $sqlwhere = "page_title IS NOT NULL AND page_title != ''";
    $params = [];

    if (!empty($sq)) {
        $sq_escaped = "%$sq%";
        if ($search_in == 'title') {
            $sqlwhere .= " AND page_title LIKE :sq";
        } elseif ($search_in == 'full') {
            $sqlwhere .= " AND (page_title LIKE :sq OR page_text LIKE :sq)";
        } elseif ($search_in == 'desc') {
            $sqlwhere .= " AND page_desc LIKE :sq";
        }
        $params['sq'] = $sq_escaped;
    }

    if (!empty($filter_id)) {
        $sqlwhere .= " AND page_id = :fid";
        $params['fid'] = $filter_id;
    }

    if (!empty($c)) {
        $catsub = cot_structure_children('page', $c);
        if (!empty($catsub)) {
            $sqlwhere .= " AND page_cat IN ('" . implode("','", $catsub) . "')";
        }
    }

    $total = Cot::$db->query(
        "SELECT COUNT(*) FROM $db_pages WHERE $sqlwhere", $params
    )->fetchColumn();

	// ================= ЗАЩИТА ОТ ОТСУТСТВУЮЩИХ КОЛОНОК =================
	// Мы не знаем, какие колонки реально есть в таблице $db_pages.
	// Например, поле page_author могло быть удалено, и тогда SQL-запрос с ним вызовет ошибку.
	// Чтобы избежать этого, мы:
	//   1) задаём список всех полей, которые нам нужны,
	//   2) запрашиваем у MySQL реальный список колонок таблицы,
	//   3) оставляем только те поля, которые действительно существуют,
	//   4) собираем итоговую строку SQL.

	// 1) Список полей, которые мы хотим выбрать (все, что используются в шаблоне)
	$selectFields = [
		'page_id',
		'page_title',
		'page_cat',
		'page_author',
		'page_state',
		'page_begin',
		'page_expire'
	];

	// 2) Получаем массив реальных колонок таблицы $db_pages
	$realColumns = Cot::$db->query("SHOW COLUMNS FROM $db_pages")
							->fetchAll(PDO::FETCH_COLUMN);

	// 3) Оставляем только те поля из $selectFields, которые реально есть в таблице
	$selectFields = array_intersect($selectFields, $realColumns);

	// 4) Собираем строку для SQL (например, "page_id, page_title, page_cat, page_author, page_state")
	$sqlFields = implode(', ', $selectFields);

	// Теперь выполняем запрос, используя безопасный список полей
	$items = Cot::$db->query(
		"SELECT $sqlFields FROM $db_pages WHERE $sqlwhere
		 ORDER BY page_id DESC
		 LIMIT $d, $perPage",
		$params
	)->fetchAll();

    $searchMsg = '';
    if (!empty($sq) || !empty($filter_id)) {
        $totalFound = (int)$total;
        $currentPageCount = count($items);
        $queryDesc = [];
        if (!empty($sq)) $queryDesc[] = '«'.htmlspecialchars($sq).'»';
        if (!empty($filter_id)) $queryDesc[] = 'ID '.$filter_id;
        if ($totalFound > 0) {
            $totalStr = cot_declension($totalFound, Cot::$L['pagemassedit_search_declen']);
            $currentStr = cot_declension($currentPageCount, Cot::$L['pagemassedit_search_declen']);
            $searchMsg = sprintf(Cot::$L['pagemassedit_search_result_msg'], $totalStr, $currentStr, implode(', ', $queryDesc));
        } else {
            $searchMsg = sprintf(Cot::$L['pagemassedit_search_result_none'], implode(', ', $queryDesc));
        }
    }

    $t->assign([
        'SEARCH_ACTION_URL'  => cot_url('admin'),
        'SEARCH_SQ'          => cot_inputbox('text', 'sq', !empty($sq) ? htmlspecialchars($sq) : '', 'class="form-control" autofocus'),
        'SEARCH_CAT_SELECT2' => cot_pagemassedit_selectcat_select2($c, 'c'),
        'SEARCH_FILTER_ID'   => cot_inputbox('number', 'filter_id', !empty($filter_id) ? $filter_id : '', 'class="form-control" placeholder="ID"'),
        'SEARCH_RESULT_MSG'  => $searchMsg,
        'SEARCH_IN_TITLE_CHECKED' => ($search_in == 'title') ? 'checked="checked"' : '',
        'SEARCH_IN_FULL_CHECKED'  => ($search_in == 'full')  ? 'checked="checked"' : '',
        'SEARCH_IN_DESC_CHECKED'  => ($search_in == 'desc')  ? 'checked="checked"' : '',
    ]);

    if (!empty($items)) {
        foreach ($items as $row) {
            $catTitle = Cot::$structure['page'][$row['page_cat']]['title'] ?? $row['page_cat'];
            $itemUrl  = cot_url('page', ['c' => $row['page_cat'], 'id' => $row['page_id']]);
            $t->assign([
                'LIST_ROW_ID'        => $row['page_id'],
                'LIST_ROW_TITLE'     => htmlspecialchars($row['page_title']),
                'LIST_ROW_TITLE_URL' => $itemUrl,
                'LIST_ROW_CAT'       => htmlspecialchars($catTitle),
                'LIST_ROW_AUTHOR'    => htmlspecialchars($row['page_author'] ?? ''),
                'LIST_ROW_STATE'     => cot_page_status($row['page_state'], $row['page_begin'] ?? 0, $row['page_expire'] ?? 0),
            ]);
            $t->parse('MAIN.MAINLIST_ROW');
        }
    } else {
        $t->parse('MAIN.MAINLIST_EMPTY');
    }

    $pagenav = cot_pagenav('admin', $urlParams, $d, $total, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));

    $t->assign([
        'HIGHLIGHT_WORDS'  => json_encode($highlight_words, JSON_UNESCAPED_UNICODE),
        'HIGHLIGHT_ACTIVE' => !empty($sq),
        'HIGHLIGHT_SCOPE'  => '#mainlist-items-table',
    ]);
}

/* ========== Вкладка: Массовое редактирование ========== */
if ($tab === 'massedit') {
    // Гарантируем, что массив экстраполей для pages существует
    if (!isset($cot_extrafields[$db_pages]) || !is_array($cot_extrafields[$db_pages])) {
        $cot_extrafields[$db_pages] = [];
    }
    $perPage = (int) Cot::$cfg['plugin']['pagemassedit']['perpage'] ?: 20;
    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sq        = cot_import('sq', 'P', 'TXT');
        $c         = cot_import('c', 'P', 'TXT');
        $search_in = cot_import('search_in', 'P', 'ALP');
        $filter_id = cot_import('filter_id', 'P', 'INT');
        $filter    = cot_import('filter', 'P', 'ALP');
    } else {
        $sq        = cot_import('sq', 'G', 'TXT');
        $c         = cot_import('c', 'G', 'TXT');
        $search_in = cot_import('search_in', 'G', 'ALP', 8);
        $filter_id = cot_import('filter_id', 'G', 'INT');
        $filter    = cot_import('filter', 'G', 'ALP');
    }
    $sq = ($sq !== null) ? trim($sq) : '';
    if (!in_array($search_in, ['title', 'full', 'desc'])) {
        $search_in = 'title';
    }
    $filter = empty($filter) ? 'all' : $filter;
    $c = $c ?? '';
    $search_in = $search_in ?? '';
    $filter_id = $filter_id ?? '';

    $urlParams = ['m'=>'other', 'p'=>'pagemassedit', 'tab'=>'massedit'];
    if (!empty($sq)) $urlParams['sq'] = $sq;
    if (!empty($c))  $urlParams['c']  = $c;
    if (!empty($filter_id)) $urlParams['filter_id'] = $filter_id;
    $urlParams['search_in'] = $search_in;
    $urlParams['filter'] = $filter;

    // Сохранение изменений
    if ($a === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $ids = isset($_POST['ids']) ? array_map('intval', $_POST['ids']) : [];
        $titles     = $_POST['title']     ?? [];
        $aliases    = $_POST['alias']     ?? [];
        $metatitles = $_POST['metatitle'] ?? [];
        $metadescs  = $_POST['metadesc']  ?? [];
        $keywords   = $_POST['keywords']  ?? [];
        $authors    = $_POST['author']    ?? [];
        $cats       = $_POST['cat']       ?? [];
        $states     = $_POST['state']     ?? [];
        $begins     = $_POST['begin']     ?? [];
        $expires    = $_POST['expire']    ?? [];
        $files      = $_POST['file']      ?? [];
        $urls       = $_POST['url']       ?? [];
        $parsers    = $_POST['parser']    ?? [];
        $deletes    = $_POST['delete']    ?? [];

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $currentData = Cot::$db->query(
            "SELECT * FROM $db_pages WHERE page_id IN ($placeholders)", $ids
        )->fetchAll(PDO::FETCH_ASSOC | PDO::FETCH_UNIQUE);

        $updatedCount = 0;
        $deletedCount = 0;

        foreach ($ids as $id) {
            $id = (int)$id;
            $current = $currentData[$id] ?? null;
            if (!$current) continue;

            if (isset($deletes[$id]) && $deletes[$id] == 1) {
                $pageService = PageControlService::getInstance();
                if ($pageService->delete($id, $current) !== false) {
                    $deletedCount++;
                }
                continue;
            }

            $update = [];
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_title']) && isset($titles[$id]) && trim($titles[$id]) !== $current['page_title'])
                $update['page_title'] = trim($titles[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_alias']) && isset($aliases[$id]) && trim($aliases[$id]) !== $current['page_alias'])
                $update['page_alias'] = trim($aliases[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_metatitle']) && isset($metatitles[$id]) && trim($metatitles[$id]) !== $current['page_metatitle'])
                $update['page_metatitle'] = trim($metatitles[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_metadesc']) && isset($metadescs[$id]) && trim($metadescs[$id]) !== $current['page_metadesc'])
                $update['page_metadesc'] = trim($metadescs[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_keywords']) && isset($keywords[$id]) && trim($keywords[$id]) !== $current['page_keywords'])
                $update['page_keywords'] = trim($keywords[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_author']) && isset($authors[$id]) && trim($authors[$id]) !== $current['page_author'])
                $update['page_author'] = trim($authors[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_cat']) && isset($cats[$id]) && trim($cats[$id]) !== $current['page_cat'])
                $update['page_cat'] = trim($cats[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_state']) && isset($states[$id]) && (int)$states[$id] !== (int)$current['page_state'])
                $update['page_state'] = (int)$states[$id];
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_begin']) && isset($begins[$id])) {
                $newBegin = cot_import_date('begin['.$id.']', true, false, 'P');
                if ($newBegin != $current['page_begin']) $update['page_begin'] = $newBegin;
            }
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_expire']) && isset($expires[$id])) {
                $newExpire = cot_import_date('expire['.$id.']', true, false, 'P');
                if ($newExpire != $current['page_expire']) $update['page_expire'] = $newExpire;
            }
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_file']) && isset($files[$id]) && (int)$files[$id] !== (int)$current['page_file'])
                $update['page_file'] = (int)$files[$id];
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_url']) && isset($urls[$id]) && trim($urls[$id]) !== $current['page_url'])
                $update['page_url'] = trim($urls[$id]);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_parser']) && isset($parsers[$id]) && trim($parsers[$id]) !== $current['page_parser'])
                $update['page_parser'] = trim($parsers[$id]);

            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_extrafields']) && !empty($cot_extrafields[$db_pages])) {
                foreach ($cot_extrafields[$db_pages] as $exfld) {
                    $fname = $exfld['field_name'];
                    if (isset($_POST['extra_'.$fname][$id])) {
                        $newVal = $_POST['extra_'.$fname][$id];
                        $oldVal = $current['page_'.$fname] ?? null;
                        if ($newVal != $oldVal) $update['page_'.$fname] = $newVal;
                    }
                }
            }

            if (!empty($update)) {
                $update['page_updated'] = Cot::$sys['now'];
                Cot::$db->update($db_pages, $update, "page_id = $id");
                $updatedCount++;
            }
        }

        // Хук для сохранения данных других плагинов (например, xtradbrowpage)
        /* === Hook === */
        foreach (cot_getextplugins('pagemassedit.massedit.save') as $pl) {
            include $pl;
        }
        /* ===== */

        $msg = '';
        if ($updatedCount > 0) $msg .= sprintf(Cot::$L['pagemassedit_updated'], $updatedCount) . ' ';
        if ($deletedCount > 0) $msg .= sprintf(Cot::$L['pagemassedit_deleted'], $deletedCount);
        if (!empty($msg)) cot_message($msg);

        $backUrl = cot_url('admin', array_merge($urlParams, ['d'=>$durl]));
        $backUrl = str_replace('&amp;', '&', $backUrl);
        cot_redirect($backUrl);
    }

    // SQL-запрос с учётом фильтра по статусу
    $sqlwhere = "page_title IS NOT NULL AND page_title != ''";
    if ($filter == 'valqueue') {
        $sqlwhere .= ' AND page_state = ' . PageDictionary::STATE_PENDING;
    } elseif ($filter == 'validated') {
        $sqlwhere .= ' AND page_state = ' . PageDictionary::STATE_PUBLISHED;
    } elseif ($filter == 'drafts') {
        $sqlwhere .= ' AND page_state = ' . PageDictionary::STATE_DRAFT;
    } elseif ($filter == 'expired') {
        $sqlwhere .= ' AND page_expire > 0 AND page_expire < ' . (int) Cot::$sys['now'];
    }

    $params = [];

    if (!empty($sq)) {
        $sq_escaped = "%$sq%";
        if ($search_in == 'title') {
            $sqlwhere .= " AND page_title LIKE :sq";
        } elseif ($search_in == 'full') {
            $sqlwhere .= " AND (page_title LIKE :sq OR page_text LIKE :sq)";
        } elseif ($search_in == 'desc') {
            $sqlwhere .= " AND page_desc LIKE :sq";
        }
        $params['sq'] = $sq_escaped;
    }
    if (!empty($filter_id)) {
        $sqlwhere .= " AND page_id = :fid";
        $params['fid'] = $filter_id;
    }
    if (!empty($c)) {
        $catsub = cot_structure_children('page', $c);
        if (!empty($catsub)) {
            $sqlwhere .= " AND page_cat IN ('" . implode("','", $catsub) . "')";
        }
    }

    $total = Cot::$db->query("SELECT COUNT(*) FROM $db_pages WHERE $sqlwhere", $params)->fetchColumn();

    // Динамический набор полей на основе настроек
    $selectFields = ['page_id', 'page_alias', 'page_cat']; // id, alias, cat нужны всегда для ссылки
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_title']))     $selectFields[] = 'page_title';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_alias']))     $selectFields[] = 'page_alias';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_metatitle'])) $selectFields[] = 'page_metatitle';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_metadesc']))  $selectFields[] = 'page_metadesc';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_keywords']))  $selectFields[] = 'page_keywords';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_author']))    $selectFields[] = 'page_author';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_cat']))       $selectFields[] = 'page_cat';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_state']))     $selectFields[] = 'page_state';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_begin']))     $selectFields[] = 'page_begin';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_expire']))    $selectFields[] = 'page_expire';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_file']))      $selectFields[] = 'page_file';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_url']))       $selectFields[] = 'page_url';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_parser']))    $selectFields[] = 'page_parser';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_updated']))   $selectFields[] = 'page_updated';
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_extrafields']) && !empty($cot_extrafields[$db_pages])) {
        foreach ($cot_extrafields[$db_pages] as $exfld) {
            $selectFields[] = 'page_' . $exfld['field_name'];
        }
    }
	
	/* Строка $selectFields = array_unique($selectFields); удаляет возможные дубликаты имён колонок, 
	// которые могли попасть в массив при формировании списка полей для SQL-запроса. 
	// Она работает только с полями основной таблицы cot_pages и её экстраполей, 
	// потому что выполняется до вызова хука sql.fields, 
	// который добавляет колонки из других таблиц (например, cot_xtradbrowpage). 
	*/

    $selectFields = array_unique($selectFields);
    $needXtraJoin = false;
    /* === Hook === */
    foreach (cot_getextplugins('pagemassedit.massedit.sql.fields') as $pl) {
        include $pl;
    }
    /* ===== */

    // Разделяем поля: свои ($pageFields) и добавленные другими плагинами ($joinFields)
    $pageFields = [];
    $joinFields = [];
    foreach ($selectFields as $field) {
        if (strpos($field, '.') !== false) {
            $joinFields[] = $field;
        } else {
            $pageFields[] = $field;
        }
    }

    // Защита от отсутствующих колонок – только для полей таблицы $db_pages
    $realColumns = Cot::$db->query("SHOW COLUMNS FROM $db_pages")->fetchAll(PDO::FETCH_COLUMN);
    $pageFields = array_intersect($pageFields, $realColumns);

    // Объединяем обратно
    $selectFields = array_merge($pageFields, $joinFields);
    $sqlFields = implode(', ', $selectFields);

    if ($needXtraJoin) {
        $items = Cot::$db->query(
            "SELECT $sqlFields FROM $db_pages
             LEFT JOIN $needXtraJoin ON $db_pages.page_id = $needXtraJoin.itempagid
             WHERE $sqlwhere ORDER BY page_id DESC LIMIT $d, $perPage",
            $params
        )->fetchAll();
    } else {
        $items = Cot::$db->query(
            "SELECT $sqlFields FROM $db_pages WHERE $sqlwhere ORDER BY page_id DESC LIMIT $d, $perPage",
            $params
        )->fetchAll();
    }

    $searchMsg = '';
    if (!empty($sq) || !empty($filter_id)) {
        $totalFound = (int)$total;
        $currentPageCount = count($items);
        $queryDesc = [];
        if (!empty($sq)) $queryDesc[] = '«'.htmlspecialchars($sq).'»';
        if (!empty($filter_id)) $queryDesc[] = 'ID '.$filter_id;
        if ($totalFound > 0) {
            $totalStr = cot_declension($totalFound, Cot::$L['pagemassedit_search_declen']);
            $currentStr = cot_declension($currentPageCount, Cot::$L['pagemassedit_search_declen']);
            $searchMsg = sprintf(Cot::$L['pagemassedit_search_result_msg'], $totalStr, $currentStr, implode(', ', $queryDesc));
        } else {
            $searchMsg = sprintf(Cot::$L['pagemassedit_search_result_none'], implode(', ', $queryDesc));
        }
    }

    $t->assign([
        'SEARCH_ACTION_URL'  => cot_url('admin'),
        'FILTER_STATE_SELECT' => cot_selectbox($filter, 'filter',
            ['all', 'valqueue', 'validated', 'drafts'],
            [Cot::$L['All'], Cot::$L['page_queue'] ?? Cot::$L['adm_valqueue'], Cot::$L['page_published'] ?? Cot::$L['adm_validated'], Cot::$L['page_drafts']],
            false),
        'SEARCH_SQ'          => cot_inputbox('text', 'sq', !empty($sq) ? htmlspecialchars($sq) : '', 'class="form-control" autofocus'),
        'SEARCH_CAT_SELECT2' => cot_pagemassedit_selectcat_select2($c, 'c'),
        'SEARCH_FILTER_ID'   => cot_inputbox('number', 'filter_id', !empty($filter_id) ? $filter_id : '', 'class="form-control" placeholder="ID"'),
        'SEARCH_RESULT_MSG'  => $searchMsg,
        'SEARCH_IN_TITLE_CHECKED' => ($search_in == 'title') ? 'checked="checked"' : '',
        'SEARCH_IN_FULL_CHECKED'  => ($search_in == 'full')  ? 'checked="checked"' : '',
        'SEARCH_IN_DESC_CHECKED'  => ($search_in == 'desc')  ? 'checked="checked"' : '',
        'SEARCH_SQ_VALUE'        => htmlspecialchars($sq ?? ''),
        'SEARCH_C_VALUE'         => htmlspecialchars($c ?? ''),
        'SEARCH_IN_VALUE'        => htmlspecialchars($search_in ?? ''),
        'SEARCH_FILTER_ID_VALUE' => htmlspecialchars($filter_id ?? ''),
        'FILTER_VALUE'           => htmlspecialchars($filter),
    ]);

    // Флаги видимости колонок
    $t->assign([
        'SHOW_ID'          => !empty(Cot::$cfg['plugin']['pagemassedit']['show_id']),
        'SHOW_TITLE'       => !empty(Cot::$cfg['plugin']['pagemassedit']['show_title']),
        'SHOW_ALIAS'       => !empty(Cot::$cfg['plugin']['pagemassedit']['show_alias']),
        'SHOW_METATITLE'   => !empty(Cot::$cfg['plugin']['pagemassedit']['show_metatitle']),
        'SHOW_METADESC'    => !empty(Cot::$cfg['plugin']['pagemassedit']['show_metadesc']),
        'SHOW_KEYWORDS'    => !empty(Cot::$cfg['plugin']['pagemassedit']['show_keywords']),
        'SHOW_AUTHOR'      => !empty(Cot::$cfg['plugin']['pagemassedit']['show_author']),
        'SHOW_CAT'         => !empty(Cot::$cfg['plugin']['pagemassedit']['show_cat']),
        'SHOW_STATE'       => !empty(Cot::$cfg['plugin']['pagemassedit']['show_state']),
        'SHOW_BEGIN'       => !empty(Cot::$cfg['plugin']['pagemassedit']['show_begin']),
        'SHOW_EXPIRE'      => !empty(Cot::$cfg['plugin']['pagemassedit']['show_expire']),
        'SHOW_FILE'        => !empty(Cot::$cfg['plugin']['pagemassedit']['show_file']),
        'SHOW_URL'         => !empty(Cot::$cfg['plugin']['pagemassedit']['show_url']),
        'SHOW_PARSER'      => !empty(Cot::$cfg['plugin']['pagemassedit']['show_parser']),
        'SHOW_UPDATED'     => !empty(Cot::$cfg['plugin']['pagemassedit']['show_updated']),
        'SHOW_DELETE'      => !empty(Cot::$cfg['plugin']['pagemassedit']['show_delete']),
        'SHOW_EXTRAFIELDS' => !empty(Cot::$cfg['plugin']['pagemassedit']['show_extrafields']),
    ]);
    // Хук для добавления дополнительных флагов видимости (например, SHOW_XTRA)
    /* === Hook === */
    foreach (cot_getextplugins('pagemassedit.massedit.flags') as $pl) {
        include $pl;
    }
    /* ===== */
    // Заголовки экстраполей
    if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_extrafields']) && !empty($cot_extrafields[$db_pages])) {
        foreach ($cot_extrafields[$db_pages] as $exfld) {
            $t->assign('EXTRA_HEADER_TITLE', htmlspecialchars(cot_extrafield_title($exfld, 'page_')));
            $t->parse('MAIN.EXTRA_HEADER');
        }
    }
    // Хук для дополнительных заголовков таблицы (например, xtradbrowpage)
    /* === Hook === */
    foreach (cot_getextplugins('pagemassedit.massedit.headers') as $pl) {
        include $pl;
    }
    /* ===== */
    // Строки таблицы
    if (!empty($items)) {
        foreach ($items as $row) {
            $id = $row['page_id'];
            $itemUrl = cot_url('page', !empty($row['page_alias'])
                ? ['c' => $row['page_cat'], 'al' => $row['page_alias']]
                : ['c' => $row['page_cat'], 'id' => $row['page_id']]
            );

            $assign = [];
            $assign['MANAGE_ID']   = $id;
            $assign['MANAGE_URL']  = $itemUrl;

            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_title']))     $assign['MANAGE_TITLE']     = htmlspecialchars($row['page_title'] ?? '');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_alias']))     $assign['MANAGE_ALIAS']     = htmlspecialchars($row['page_alias'] ?? '');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_metatitle'])) $assign['MANAGE_METATITLE'] = htmlspecialchars($row['page_metatitle'] ?? '');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_metadesc']))  $assign['MANAGE_METADESC']  = htmlspecialchars($row['page_metadesc'] ?? '');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_keywords']))  $assign['MANAGE_KEYWORDS']  = htmlspecialchars($row['page_keywords'] ?? '');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_author']))    $assign['MANAGE_AUTHOR']    = htmlspecialchars($row['page_author'] ?? '');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_cat']))       $assign['MANAGE_CAT']       = cot_pagemassedit_selectcat_select2($row['page_cat'], 'cat['.$id.']');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_state']))     $assign['MANAGE_STATE']     = cot_selectbox($row['page_state'], 'state['.$id.']', [0,1,2],
                [Cot::$L['page_status_published'], Cot::$L['page_status_pending'], Cot::$L['page_status_draft']], false);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_begin']))     $assign['MANAGE_BEGIN']     = cot_selectbox_date($row['page_begin'], 'short', 'begin['.$id.']');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_expire']))    $assign['MANAGE_EXPIRE']    = cot_selectbox_date($row['page_expire'], 'short', 'expire['.$id.']');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_file']))      $assign['MANAGE_FILE']      = cot_selectbox($row['page_file'], 'file['.$id.']', range(0,2), [Cot::$L['No'], Cot::$L['Yes'], Cot::$L['Members_only']], false);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_url']))       $assign['MANAGE_URL_FIELD'] = htmlspecialchars($row['page_url'] ?? '');
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_parser']))    $assign['MANAGE_PARSER']    = cot_selectbox($row['page_parser'], 'parser['.$id.']', cot_get_parsers(), cot_get_parsers(), false);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_updated']))   $assign['MANAGE_UPDATED']   = cot_date('datetime_medium', $row['page_updated']);
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_delete']))    $assign['MANAGE_DELETE']    = cot_radiobox(0, 'delete['.$id.']', [1, 0], [Cot::$L['Yes'], Cot::$L['No']]);

            $t->assign($assign);
            // Хук для добавления дополнительных колонок (например, xtradbrowpage)
            /* === Hook === */
            foreach (cot_getextplugins('pagemassedit.massedit.loop') as $pl) {
                include $pl;
            }
            /* ===== */
            if (!empty(Cot::$cfg['plugin']['pagemassedit']['show_extrafields']) && !empty($cot_extrafields[$db_pages])) {
                foreach ($cot_extrafields[$db_pages] as $exfld) {
                    $fname = $exfld['field_name'];
                    $value = $row['page_'.$fname] ?? '';
                    $inputName = 'extra_'.$fname.'['.$id.']';
                    $fieldHtml = cot_build_extrafields($inputName, $exfld, $value);
                    $t->assign('EXTRA_COLUMN_HTML', $fieldHtml);
                    $t->parse('MAIN.MANAGE_ROW.EXTRA_COLUMN');
                }
            }
            $t->parse('MAIN.MANAGE_ROW');
        }
    } else {
        $t->parse('MAIN.MANAGE_EMPTY');
    }

    $pagenav = cot_pagenav('admin', $urlParams, $d, $total, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));
    $t->assign('MANAGE_FORM_URL', cot_url('admin', ['m'=>'other','p'=>'pagemassedit','tab'=>'massedit','a'=>'update','d'=>$durl]));
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');
