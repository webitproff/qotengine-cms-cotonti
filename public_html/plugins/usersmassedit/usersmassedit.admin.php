<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * User Mass Edit admin panel – tabs: mainlist (view/search) and massedit (mass editing)
 *
 * Filename: plugins/usersmassedit/usersmassedit.admin.php
 * usersmassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 22Th, 2026
 * @package usersmassedit
 * @version 1.1.27
 * @author webitproff
 * @copyright (c) webitproff 2026 https://github.com/webitproff/usersmassedit-cotonti
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

use cot\modules\users\inc\UsersControlService;

require_once cot_langfile('usersmassedit', 'plug');
require_once cot_langfile('users', 'module');
require_once cot_incfile('usersmassedit', 'plug');

$tab = cot_import('tab', 'G', 'ALP') ?: 'mainlist';
$a   = cot_import('a',   'G', 'ALP');

$t = new XTemplate(cot_tplfile('usersmassedit.admin', 'plug', true));

$t->assign([
    'TAB_MAINLIST_ACTIVE' => $tab === 'mainlist' ? 'active' : '',
    'TAB_MASSEDIT_ACTIVE' => $tab === 'massedit' ? 'active' : '',
    'URL_MAINLIST'        => cot_url('admin', ['m'=>'other','p'=>'usersmassedit','tab'=>'mainlist']),
    'URL_MASSEDIT'        => cot_url('admin', ['m'=>'other','p'=>'usersmassedit','tab'=>'massedit']),
]);

/* ========== Вкладка: Список пользователей ========== */
if ($tab === 'mainlist') {
    $perPage = (int) Cot::$cfg['plugin']['usersmassedit']['perpage'] ?: 20;
    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);

    $sq = cot_import('sq', 'G', 'TXT');
    $sq = ($sq !== null) ? trim($sq) : '';
    $c  = cot_import('c', 'G', 'TXT');
    $search_in = cot_import('search_in', 'G', 'ALP', 8);
    if (!in_array($search_in, ['name', 'email', 'both'])) {
        $search_in = 'name';
    }
    $filter_id = cot_import('filter_id', 'G', 'INT');
    $filter_grp = cot_import('filter_grp', 'G', 'INT');

    $urlParams = ['m'=>'other', 'p'=>'usersmassedit', 'tab'=>'mainlist'];
    if (!empty($sq)) $urlParams['sq'] = $sq;
    if (!empty($c))  $urlParams['c']  = $c;
    if ($search_in != 'name') $urlParams['search_in'] = $search_in;
    if (!empty($filter_id)) $urlParams['filter_id'] = $filter_id;
    if (!empty($filter_grp)) $urlParams['filter_grp'] = $filter_grp;

    $sqlwhere = "u.user_id > 0";
    $params = [];

    if (!empty($sq)) {
        $sq_escaped = "%$sq%";
        if ($search_in == 'name') {
            $sqlwhere .= " AND u.user_name LIKE :sq";
        } elseif ($search_in == 'email') {
            $sqlwhere .= " AND u.user_email LIKE :sq";
        } else {
            $sqlwhere .= " AND (u.user_name LIKE :sq OR u.user_email LIKE :sq)";
        }
        $params['sq'] = $sq_escaped;
    }

    if (!empty($filter_id)) {
        $sqlwhere .= " AND u.user_id = :fid";
        $params['fid'] = $filter_id;
    }

    if (!empty($filter_grp)) {
        $sqlwhere .= " AND u.user_maingrp = :grp";
        $params['grp'] = $filter_grp;
    }

    if (!empty($c) && !empty(Cot::$structure['usercategories'])) {
        $cats = cot_structure_children('usercategories', $c);
        $cats[] = $c;
        $catConditions = [];
        foreach ($cats as $cat) {
            $catConditions[] = "FIND_IN_SET('" . Cot::$db->prep($cat) . "', u.user_cats)";
        }
        if (!empty($catConditions)) {
            $sqlwhere .= " AND (" . implode(" OR ", $catConditions) . ")";
        }
    }

    $total = Cot::$db->query(
        "SELECT COUNT(*) FROM " . Cot::$db->users . " AS u WHERE $sqlwhere", $params
    )->fetchColumn();

    $items = Cot::$db->query(
        "SELECT u.user_id, u.user_name, u.user_email, u.user_maingrp, u.user_regdate, u.user_banexpire
         FROM " . Cot::$db->users . " AS u WHERE $sqlwhere
         ORDER BY u.user_id DESC
         LIMIT $d, $perPage",
        $params
    )->fetchAll();

    // Статистика по пользователям
    $totalUsers = Cot::$db->query("SELECT COUNT(*) FROM " . Cot::$db->users)->fetchColumn();
    $groupStats = Cot::$db->query(
        "SELECT g.grp_title, COUNT(u.user_id) AS cnt
         FROM " . Cot::$db->groups . " g
         LEFT JOIN " . Cot::$db->users . " u ON u.user_maingrp = g.grp_id
         GROUP BY g.grp_id
         ORDER BY g.grp_id"
    )->fetchAll();

    $statsHtml = '';
    foreach ($groupStats as $stat) {
        $statsHtml .= '<div class="col-md-3 col-sm-6 mb-2"><div class="border p-2">' .
                      htmlspecialchars($stat['grp_title']) . ': ' . (int)$stat['cnt'] . '</div></div>';
    }
    $t->assign([
        'STATS_TOTAL_USERS' => $totalUsers,
        'STATS_GROUP_ROWS'  => $statsHtml,
    ]);

    $searchMsg = '';
    if (!empty($sq) || !empty($filter_id) || !empty($c) || !empty($filter_grp)) {
        $totalFound = (int)$total;
        $currentPageCount = count($items);
        $queryDesc = [];
        if (!empty($sq)) $queryDesc[] = '«'.htmlspecialchars($sq).'»';
        if (!empty($filter_id)) $queryDesc[] = 'ID '.$filter_id;
        if (!empty($c)) $queryDesc[] = Cot::$structure['usercategories'][$c]['title'] ?? $c;
        if (!empty($filter_grp)) $queryDesc[] = $cot_groups[$filter_grp]['name'] ?? $filter_grp;
        if ($totalFound > 0) {
            $totalStr = cot_declension($totalFound, Cot::$L['usersmassedit_search_declen']);
            $currentStr = cot_declension($currentPageCount, Cot::$L['usersmassedit_search_declen']);
            $searchMsg = sprintf(Cot::$L['usersmassedit_search_result_msg'], $totalStr, $currentStr, implode(', ', $queryDesc));
        } else {
            $searchMsg = sprintf(Cot::$L['usersmassedit_search_result_none'], implode(', ', $queryDesc));
        }
    }

    $groups = [];
    $grpRes = Cot::$db->query("SELECT grp_id, grp_title FROM " . Cot::$db->groups . " ORDER BY grp_id")->fetchAll();
    foreach ($grpRes as $grp) {
        $groups[$grp['grp_id']] = $grp['grp_title'];
    }

    $t->assign([
        'SEARCH_ACTION_URL'  => cot_url('admin'),
        'SEARCH_SQ'          => cot_inputbox('text', 'sq', !empty($sq) ? htmlspecialchars($sq) : '', 'class="form-control" autofocus'),
        'SEARCH_FILTER_ID'   => cot_inputbox('number', 'filter_id', !empty($filter_id) ? $filter_id : '', 'class="form-control" placeholder="ID"'),
        'FILTER_GROUP_SELECT'=> cot_selectbox($filter_grp, 'filter_grp', array_merge(['0'], array_keys($groups)), array_merge([Cot::$L['All']], array_values($groups)), false),
        'SEARCH_CAT_SELECT2' => (cot_plugin_active('usercategories')) ? cot_usersmassedit_usercategories_select2($c, 'c') : '',
        'SEARCH_RESULT_MSG'  => $searchMsg,
        'SEARCH_IN_NAME_CHECKED'  => ($search_in == 'name') ? 'checked="checked"' : '',
        'SEARCH_IN_EMAIL_CHECKED' => ($search_in == 'email')? 'checked="checked"' : '',
        'SEARCH_IN_BOTH_CHECKED'  => ($search_in == 'both') ? 'checked="checked"' : '',
    ]);

    if (!empty($items)) {
        foreach ($items as $row) {
            $groupName = $cot_groups[$row['user_maingrp']]['name'] ?? $row['user_maingrp'];
            $itemUrl = cot_url('users', ['m' => 'details', 'id' => $row['user_id']]);
            $t->assign([
                'LIST_ROW_ID'        => $row['user_id'],
                'LIST_ROW_NAME'      => htmlspecialchars($row['user_name']),
                'LIST_ROW_URL'       => $itemUrl,
                'LIST_ROW_EMAIL'     => htmlspecialchars($row['user_email']),
                'LIST_ROW_GROUP'     => htmlspecialchars($groupName),
                'LIST_ROW_REGDATE'   => cot_date('datetime_medium', $row['user_regdate']),
                'LIST_ROW_BANNED'    => ($row['user_banexpire'] > Cot::$sys['now']) ? Cot::$L['Yes'] : Cot::$L['No'],
            ]);
            $t->parse('MAIN.MAINLIST_ROW');
        }
    } else {
        $t->parse('MAIN.MAINLIST_EMPTY');
    }

    $pagenav = cot_pagenav('admin', $urlParams, $d, $total, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));
}

/* ========== Вкладка: Массовое редактирование ========== */
if ($tab === 'massedit') {
    if (!isset(Cot::$extrafields[Cot::$db->users]) || !is_array(Cot::$extrafields[Cot::$db->users])) {
        Cot::$extrafields[Cot::$db->users] = [];
    }
    $perPage = (int) Cot::$cfg['plugin']['usersmassedit']['perpage'] ?: 20;
    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sq         = cot_import('sq', 'P', 'TXT');
        $c          = cot_import('c', 'P', 'TXT');
        $search_in  = cot_import('search_in', 'P', 'ALP');
        $filter_id  = cot_import('filter_id', 'P', 'INT');
        $filter_grp = cot_import('filter_grp', 'P', 'INT');
    } else {
        $sq         = cot_import('sq', 'G', 'TXT');
        $c          = cot_import('c', 'G', 'TXT');
        $search_in  = cot_import('search_in', 'G', 'ALP', 8);
        $filter_id  = cot_import('filter_id', 'G', 'INT');
        $filter_grp = cot_import('filter_grp', 'G', 'INT');
    }
    $sq = ($sq !== null) ? trim($sq) : '';
    if (!in_array($search_in, ['name', 'email', 'both'])) {
        $search_in = 'name';
    }
    $c = $c ?? '';
    $search_in = $search_in ?? '';
    $filter_id = $filter_id ?? '';
    $filter_grp = $filter_grp ?? 0;

    $urlParams = [
        'm'          => 'other',
        'p'          => 'usersmassedit',
        'tab'        => 'massedit',
        'sq'         => $sq,
        'c'          => $c,
        'search_in'  => $search_in,
        'filter_id'  => $filter_id,
        'filter_grp' => $filter_grp,
    ];

    if ($a === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $ids = isset($_POST['ids']) ? array_map('intval', $_POST['ids']) : [];

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $currentData = Cot::$db->query(
            "SELECT * FROM " . Cot::$db->users . " WHERE user_id IN ($placeholders)", $ids
        )->fetchAll(PDO::FETCH_ASSOC | PDO::FETCH_UNIQUE);

        $updatedCount = 0;
        $deletedCount = 0;

        foreach ($ids as $id) {
            $id = (int)$id;
            $current = $currentData[$id] ?? null;
            if (!$current) continue;

            if (isset($_POST['delete'][$id]) && $_POST['delete'][$id] == 1) {
                if (UsersControlService::getInstance()->delete($id, true, $current)) {
                    $deletedCount++;
                }
                continue;
            }

            $update = [];

            // Текстовые поля (без sid, lostpass, theme, scheme, lang)
            $textFields = [
                'user_name' => 'name',
                'user_email' => 'email',
                'user_country' => 'country',
                'user_timezone' => 'timezone',
                'user_text' => 'text',
                'user_gender' => 'gender',
                'user_lastip' => 'lastip',
            ];
            foreach ($textFields as $dbField => $postKey) {
                if (array_key_exists($dbField, $current) && isset($_POST[$postKey][$id])) {
                    $newVal = trim($_POST[$postKey][$id]);
                    $oldVal = (string)($current[$dbField] ?? '');

                    // Нормализация пустых эквивалентов
                    switch ($dbField) {
                        case 'user_country':
                            if ($newVal === '00') $newVal = '';
                            if ($oldVal === '00') $oldVal = '';
                            break;
                        case 'user_gender':
                            if ($newVal === 'U') $newVal = '';
                            if ($oldVal === 'U') $oldVal = '';
                            break;
                        case 'user_timezone':
                            if ($oldVal === '' && $newVal === 'UTC') $newVal = '';
                            break;
                    }

                    if ($newVal !== $oldVal) {
                        $update[$dbField] = $newVal;
                    }
                }
            }

            // Отдельная обработка темы и схемы (составное поле theme)
            if (array_key_exists('user_theme', $current) && isset($_POST['theme'][$id])) {
                $themeScheme = trim($_POST['theme'][$id]);
                if ($themeScheme === '') {
                    $newTheme = '';
                    $newScheme = '';
                } else {
                    $parts = explode(':', $themeScheme, 2);
                    $newTheme = $parts[0];
                    $newScheme = $parts[1] ?? '';
                }
                $oldTheme = (string)($current['user_theme'] ?? '');
                $oldScheme = (string)($current['user_scheme'] ?? '');
                // Нормализация пустых тем
                if ($oldTheme === '' && $oldScheme === '') {
                    $oldThemeScheme = '';
                } else {
                    $oldThemeScheme = $oldTheme . ':' . $oldScheme;
                }
                if ($themeScheme !== $oldThemeScheme) {
                    $update['user_theme'] = $newTheme;
                    $update['user_scheme'] = $newScheme;
                }
            }

            // Отдельная обработка языка
            if (array_key_exists('user_lang', $current) && isset($_POST['lang'][$id])) {
                $newLang = trim($_POST['lang'][$id]);
                $oldLang = (string)($current['user_lang'] ?? '');
                // Нормализация пустого языка
                if ($newLang === '' && $oldLang === '') {
                    // ничего не делаем
                } elseif ($newLang !== $oldLang) {
                    $update['user_lang'] = $newLang;
                }
            }

            // Целочисленные поля (кроме дат)
            $intFields = [
                'user_maingrp' => 'maingrp',
                'user_hideemail' => 'hideemail',
                'user_logcount' => 'logcount',
            ];
            foreach ($intFields as $dbField => $postKey) {
                if (array_key_exists($dbField, $current) && isset($_POST[$postKey][$id])) {
                    $newVal = (int)$_POST[$postKey][$id];
                    if ($newVal !== (int)$current[$dbField]) {
                        $update[$dbField] = $newVal;
                    }
                }
            }

            // Пароль
            if (isset($_POST['password'][$id]) && trim($_POST['password'][$id]) !== '') {
                $newPass = trim($_POST['password'][$id]);
                if (strlen($newPass) >= 4) {
                    $salt = cot_unique(16);
                    $hashFunc = Cot::$cfg['hashfunc'] ?? 'sha256';
                    $update['user_passsalt'] = $salt;
                    $update['user_passfunc'] = $hashFunc;
                    $update['user_password'] = cot_hash($newPass, $salt, $hashFunc);
                }
            }

            // Timestamp-поля
            $dateFields = [
                'user_banexpire' => 'banexpire',
                'user_regdate'   => 'regdate',
                'user_lastlog'   => 'lastlog',
                'user_lastvisit' => 'lastvisit',
            ];
            foreach ($dateFields as $dbField => $postKey) {
                if (array_key_exists($dbField, $current) && isset($_POST[$postKey][$id])) {
                    $newVal = cot_import_date($postKey.'['.$id.']', true, true, 'P');
                    if ($newVal !== null) {
                        $newVal = (int)$newVal;
                        $oldVal = (int)$current[$dbField];
                        if (date('Y-m-d H:i', $newVal) !== date('Y-m-d H:i', $oldVal)) {
                            $update[$dbField] = $newVal;
                        }
                    }
                }
            }

            // Дата рождения (DATE)
            if (array_key_exists('user_birthdate', $current) && isset($_POST['birthdate'][$id])) {
                $newBirth = cot_import_date('birthdate['.$id.']', true, true, 'P');
                if ($newBirth === null || (int)$newBirth === 0) {
                    $newBirthDate = null;
                } else {
                    $newBirthDate = cot_stamp2date($newBirth);
                }
                $oldBirthDate = ($current['user_birthdate'] === '0000-00-00') ? null : $current['user_birthdate'];
                if ($newBirthDate !== $oldBirthDate) {
                    $update['user_birthdate'] = $newBirthDate;
                }
            }

            // Экстраполя (штатные)
            if (!empty(Cot::$cfg['plugin']['usersmassedit']['show_extrafields']) && !empty(Cot::$extrafields[Cot::$db->users])) {
                foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
                    $fname = $exfld['field_name'];
                    $postKey = 'extra_' . $fname;
                    $oldVal = $current['user_' . $fname] ?? '';

                    // Обработка файлов
                    if ($exfld['field_type'] == 'file') {
                        $deleteRequested = isset($_POST['rdel_' . $postKey][$id]) && $_POST['rdel_' . $postKey][$id] == 1;
                        $hasNewFile = isset($_FILES[$postKey]['name'][$id]) && $_FILES[$postKey]['error'][$id] !== UPLOAD_ERR_NO_FILE;
                        if ($deleteRequested && !empty($oldVal)) {
                            cot_extrafield_unlinkfiles($oldVal, $exfld);
                            $update['user_' . $fname] = '';
                        }
                        if ($hasNewFile) {
                            $tmpName = $postKey . '_' . $id . '_tmp';
                            $singleFile = [
                                'name'     => $_FILES[$postKey]['name'][$id],
                                'type'     => $_FILES[$postKey]['type'][$id],
                                'tmp_name' => $_FILES[$postKey]['tmp_name'][$id],
                                'error'    => $_FILES[$postKey]['error'][$id],
                                'size'     => $_FILES[$postKey]['size'][$id],
                            ];
                            $oldFiles = $_FILES;
                            $_FILES[$tmpName] = $singleFile;
                            $newFileValue = cot_import_extrafields($tmpName, $exfld, 'P', $oldVal, 'user_');
                            $_FILES = $oldFiles;
                            if (!cot_error_found() && $newFileValue !== null && $newFileValue !== '') {
                                if (!empty($oldVal)) {
                                    cot_extrafield_unlinkfiles($oldVal, $exfld);
                                }
                                $update['user_' . $fname] = $newFileValue;
                            }
                        }
                        continue;
                    }

                    $newVal = $oldVal;
                    $isPosted = isset($_POST[$postKey][$id]);

                    if ($exfld['field_type'] == 'checkbox') {
                        $newVal = $isPosted ? 1 : 0;
                        // если старое значение NULL или пустая строка, приводим к 0
                        if ($oldVal === null || $oldVal === '') $oldVal = 0;
                        if ((int)$newVal !== (int)$oldVal) $update['user_' . $fname] = $newVal;
                    } elseif ($exfld['field_type'] == 'checklistbox') {
                        if ($isPosted && is_array($_POST[$postKey][$id])) {
                            $raw = $_POST[$postKey][$id];
                            unset($raw['nullval']);
                            $filtered = array_filter($raw, 'strlen');
                            sort($filtered);
                            $newVal = implode(',', $filtered);
                        } else {
                            $newVal = '';
                        }
                        // нормализация старого значения
                        $oldVal = is_array($oldVal) ? implode(',', $oldVal) : (string)$oldVal;
                        $oldArr = array_filter(explode(',', $oldVal), 'strlen');
                        sort($oldArr);
                        $oldVal = implode(',', $oldArr);
                        if ($newVal !== $oldVal) $update['user_' . $fname] = $newVal;
                    } elseif ($exfld['field_type'] == 'datetime') {
                        if ($isPosted && is_array($_POST[$postKey][$id])) {
                            $raw = $_POST[$postKey][$id];
                            $year   = isset($raw['year'])   ? (int)$raw['year']   : 0;
                            $month  = isset($raw['month'])  ? (int)$raw['month']  : 0;
                            $day    = isset($raw['day'])    ? (int)$raw['day']    : 0;
                            $hour   = isset($raw['hour'])   ? (int)$raw['hour']   : 0;
                            $minute = isset($raw['minute']) ? (int)$raw['minute'] : 0;
                            if ($year && $month && $day) {
                                $newVal = mktime($hour, $minute, 0, $month, $day, $year);
                            } else {
                                $newVal = 0;
                            }
                        } elseif ($isPosted) {
                            $newVal = (int)$_POST[$postKey][$id];
                        }
                        $oldVal = is_numeric($oldVal) ? (int)$oldVal : 0;
                        if ($newVal != $oldVal) $update['user_' . $fname] = $newVal;
                    } else {
                        if ($isPosted) {
                            $raw = $_POST[$postKey][$id];
                            $newVal = is_array($raw) ? implode(',', $raw) : trim($raw);
                        }
                        if ($newVal != $oldVal) $update['user_' . $fname] = $newVal;
                    }
                }
                cot_extrafield_movefiles();
            }

            // Хук для дополнительных полей (xtradbrowusers)
            $hookUpdate = [];
            /* === Hook === */
            foreach (cot_getextplugins('usersmassedit.massedit.save') as $pl) {
                include $pl;
            }
            /* ===== */
            if (!empty($hookUpdate)) {
                $update = array_merge($update, $hookUpdate);
            }

            if (!empty($update)) {
                Cot::$db->update(Cot::$db->users, $update, "user_id = ?", [$id]);
                $updatedCount++;
            }
        }

        /* === Hook === */
        foreach (cot_getextplugins('usersmassedit.massedit.saved') as $pl) {
            include $pl;
        }
        /* ===== */

        $msg = '';
        if ($updatedCount > 0) $msg .= sprintf(Cot::$L['usersmassedit_updated'], $updatedCount) . ' ';
        if ($deletedCount > 0) $msg .= sprintf(Cot::$L['usersmassedit_deleted'], $deletedCount);
        if (!empty($msg)) cot_message($msg);

        $backUrl = cot_url('admin', array_merge($urlParams, ['d'=>$durl]));
        $backUrl = str_replace('&amp;', '&', $backUrl);
        cot_redirect($backUrl);
    }

    // SQL-условия
    $sqlwhere = "u.user_id > 0";
    $params = [];

    if (!empty($sq)) {
        $sq_escaped = "%$sq%";
        if ($search_in == 'name') {
            $sqlwhere .= " AND u.user_name LIKE :sq";
        } elseif ($search_in == 'email') {
            $sqlwhere .= " AND u.user_email LIKE :sq";
        } else {
            $sqlwhere .= " AND (u.user_name LIKE :sq OR u.user_email LIKE :sq)";
        }
        $params['sq'] = $sq_escaped;
    }

    if (!empty($filter_id)) {
        $sqlwhere .= " AND u.user_id = :fid";
        $params['fid'] = $filter_id;
    }

    if (!empty($filter_grp)) {
        $sqlwhere .= " AND u.user_maingrp = :grp";
        $params['grp'] = $filter_grp;
    }

    if (!empty($c) && !empty(Cot::$structure['usercategories'])) {
        $cats = cot_structure_children('usercategories', $c);
        $cats[] = $c;
        $catConditions = [];
        foreach ($cats as $cat) {
            $catConditions[] = "FIND_IN_SET('" . Cot::$db->prep($cat) . "', u.user_cats)";
        }
        if (!empty($catConditions)) {
            $sqlwhere .= " AND (" . implode(" OR ", $catConditions) . ")";
        }
    }

    $total = Cot::$db->query(
        "SELECT COUNT(*) FROM " . Cot::$db->users . " AS u WHERE $sqlwhere", $params
    )->fetchColumn();

    // Динамический набор полей
    $selectFields = ['u.user_id'];
    $showFlags = [];
    $showFlags['name'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_name']);
    $showFlags['email'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_email']);
    $showFlags['password'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_password']);
    $showFlags['maingrp'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_maingrp']);
    $showFlags['banexpire'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_banexpire']);
    $showFlags['country'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_country']);
    $showFlags['timezone'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_timezone']);
    $showFlags['text'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_text']);
    $showFlags['birthdate'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_birthdate']);
    $showFlags['gender'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_gender']);
    $showFlags['hideemail'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_hideemail']);
    $showFlags['theme'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_theme']);
    $showFlags['lang'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_lang']);
    $showFlags['regdate'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_regdate']);
    $showFlags['lastlog'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_lastlog']);
    $showFlags['lastvisit'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_lastvisit']);
    $showFlags['lastip'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_lastip']);
    $showFlags['logcount'] = !empty(Cot::$cfg['plugin']['usersmassedit']['show_logcount']);

    $flagToField = [
        'name' => 'user_name',
        'email' => 'user_email',
        'password' => 'user_password',
        'maingrp' => 'user_maingrp',
        'banexpire' => 'user_banexpire',
        'country' => 'user_country',
        'timezone' => 'user_timezone',
        'text' => 'user_text',
        'birthdate' => 'user_birthdate',
        'gender' => 'user_gender',
        'hideemail' => 'user_hideemail',
        'theme' => 'user_theme',
        'lang' => 'user_lang',
        'regdate' => 'user_regdate',
        'lastlog' => 'user_lastlog',
        'lastvisit' => 'user_lastvisit',
        'lastip' => 'user_lastip',
        'logcount' => 'user_logcount',
    ];

    foreach ($flagToField as $flag => $field) {
        if (!empty($showFlags[$flag])) {
            $selectFields[] = 'u.' . $field;
        }
    }

    if (!empty($showFlags['theme'])) {
        $selectFields[] = 'u.user_scheme';
    }

    if (!empty(Cot::$cfg['plugin']['usersmassedit']['show_extrafields']) && !empty(Cot::$extrafields[Cot::$db->users])) {
        foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
            $selectFields[] = 'u.user_' . $exfld['field_name'];
        }
    }

    $selectFields = array_unique($selectFields);
    $needXtraJoin = false;

    /* === Hook === */
    foreach (cot_getextplugins('usersmassedit.massedit.sql.fields') as $pl) {
        include $pl;
    }
    /* ===== */

    $userFields = [];
    $joinFields = [];
    foreach ($selectFields as $field) {
        if (strpos($field, '.') !== false) {
            $joinFields[] = $field;
        } else {
            $userFields[] = $field;
        }
    }

    $realColumns = Cot::$db->query("SHOW COLUMNS FROM " . Cot::$db->users)->fetchAll(PDO::FETCH_COLUMN);
    $userFields = array_intersect($userFields, $realColumns);
    $selectFields = array_merge($userFields, $joinFields);
    $sqlFields = implode(', ', $selectFields);

    if ($needXtraJoin) {
        $items = Cot::$db->query(
            "SELECT $sqlFields FROM " . Cot::$db->users . " u
             LEFT JOIN $needXtraJoin ON u.user_id = $needXtraJoin.itemid
             WHERE $sqlwhere ORDER BY u.user_id DESC LIMIT $d, $perPage",
            $params
        )->fetchAll();
    } else {
        $items = Cot::$db->query(
            "SELECT $sqlFields FROM " . Cot::$db->users . " u WHERE $sqlwhere ORDER BY u.user_id DESC LIMIT $d, $perPage",
            $params
        )->fetchAll();
    }

    $searchMsg = '';
    if (!empty($sq) || !empty($filter_id) || !empty($c) || !empty($filter_grp)) {
        $totalFound = (int)$total;
        $currentPageCount = count($items);
        $queryDesc = [];
        if (!empty($sq)) $queryDesc[] = '«'.htmlspecialchars($sq).'»';
        if (!empty($filter_id)) $queryDesc[] = 'ID '.$filter_id;
        if (!empty($c)) $queryDesc[] = Cot::$structure['usercategories'][$c]['title'] ?? $c;
        if (!empty($filter_grp)) $queryDesc[] = $cot_groups[$filter_grp]['name'] ?? $filter_grp;
        if ($totalFound > 0) {
            $totalStr = cot_declension($totalFound, Cot::$L['usersmassedit_search_declen']);
            $currentStr = cot_declension($currentPageCount, Cot::$L['usersmassedit_search_declen']);
            $searchMsg = sprintf(Cot::$L['usersmassedit_search_result_msg'], $totalStr, $currentStr, implode(', ', $queryDesc));
        } else {
            $searchMsg = sprintf(Cot::$L['usersmassedit_search_result_none'], implode(', ', $queryDesc));
        }
    }

    $groups = [];
    $grpRes = Cot::$db->query("SELECT grp_id, grp_title FROM " . Cot::$db->groups . " ORDER BY grp_id")->fetchAll();
    foreach ($grpRes as $grp) {
        $groups[$grp['grp_id']] = $grp['grp_title'];
    }

    $t->assign([
        'SEARCH_ACTION_URL'   => cot_url('admin'),
        'FILTER_GROUP_SELECT' => cot_selectbox($filter_grp, 'filter_grp', array_merge(['0'], array_keys($groups)), array_merge([Cot::$L['All']], array_values($groups)), false),
        'SEARCH_SQ'           => cot_inputbox('text', 'sq', !empty($sq) ? htmlspecialchars($sq) : '', 'class="form-control" autofocus'),
        'SEARCH_FILTER_ID'    => cot_inputbox('number', 'filter_id', !empty($filter_id) ? $filter_id : '', 'class="form-control" placeholder="ID"'),
        'SEARCH_CAT_SELECT2'  => (cot_plugin_active('usercategories')) ? cot_usersmassedit_usercategories_select2($c, 'c') : '',
        'SEARCH_RESULT_MSG'   => $searchMsg,
        'SEARCH_IN_NAME_CHECKED'  => ($search_in == 'name') ? 'checked="checked"' : '',
        'SEARCH_IN_EMAIL_CHECKED' => ($search_in == 'email')? 'checked="checked"' : '',
        'SEARCH_IN_BOTH_CHECKED'  => ($search_in == 'both') ? 'checked="checked"' : '',
        'SEARCH_SQ_VALUE'     => htmlspecialchars($sq ?? ''),
        'SEARCH_C_VALUE'      => htmlspecialchars($c ?? ''),
        'SEARCH_IN_VALUE'     => htmlspecialchars($search_in ?? ''),
        'SEARCH_FILTER_ID_VALUE' => htmlspecialchars($filter_id ?? ''),
        'FILTER_GROUP_VALUE'  => htmlspecialchars($filter_grp ?? ''),
    ]);

    $t->assign([
        'SHOW_ID'         => true,
        'SHOW_NAME'       => $showFlags['name'],
        'SHOW_EMAIL'      => $showFlags['email'],
        'SHOW_PASSWORD'   => $showFlags['password'],
        'SHOW_MAINGRP'    => $showFlags['maingrp'],
        'SHOW_BANEXPIRE'  => $showFlags['banexpire'],
        'SHOW_COUNTRY'    => $showFlags['country'],
        'SHOW_TIMEZONE'   => $showFlags['timezone'],
        'SHOW_TEXT'       => $showFlags['text'],
        'SHOW_BIRTHDATE'  => $showFlags['birthdate'],
        'SHOW_GENDER'     => $showFlags['gender'],
        'SHOW_HIDEEMAIL'  => $showFlags['hideemail'],
        'SHOW_THEME'      => $showFlags['theme'],
        'SHOW_LANG'       => $showFlags['lang'],
        'SHOW_REGDATE'    => $showFlags['regdate'],
        'SHOW_LASTLOG'    => $showFlags['lastlog'],
        'SHOW_LASTVISIT'  => $showFlags['lastvisit'],
        'SHOW_LASTIP'     => $showFlags['lastip'],
        'SHOW_LOGCOUNT'   => $showFlags['logcount'],
        'SHOW_DELETE'     => !empty(Cot::$cfg['plugin']['usersmassedit']['show_delete']),
        'SHOW_EXTRAFIELDS'=> !empty(Cot::$cfg['plugin']['usersmassedit']['show_extrafields']),
    ]);

    /* === Hook === */
    foreach (cot_getextplugins('usersmassedit.massedit.flags') as $pl) {
        include $pl;
    }
    /* ===== */

    if (!empty(Cot::$cfg['plugin']['usersmassedit']['show_extrafields']) && !empty(Cot::$extrafields[Cot::$db->users])) {
        foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
            $t->assign('EXTRA_HEADER_TITLE', htmlspecialchars(cot_extrafield_title($exfld, 'user_')));
            $t->parse('MAIN.EXTRA_HEADER');
        }
    }
    /* === Hook === */
    foreach (cot_getextplugins('usersmassedit.massedit.headers') as $pl) {
        include $pl;
    }
    /* ===== */

	if (!empty($items)) {
		foreach ($items as $row) {
			$id = $row['user_id'];
			$itemUrl = cot_url('users', ['m' => 'details', 'id' => $id]);

			$assign = [];
			$assign['MANAGE_ID'] = $id;
			$assign['MANAGE_URL'] = $itemUrl;

			$maxYear      = (int)date('Y') + 10;
			$minYear      = 1970;
			$birthMaxYear = (int)date('Y');
			$birthMinYear = 1900;

			if (!empty($showFlags['name']))       $assign['MANAGE_NAME'] = htmlspecialchars($row['user_name'] ?? '');
			if (!empty($showFlags['email']))      $assign['MANAGE_EMAIL'] = htmlspecialchars($row['user_email'] ?? '');
			if (!empty($showFlags['password']))   $assign['MANAGE_PASSWORD'] = '';
			if (!empty($showFlags['maingrp']))    $assign['MANAGE_MAINGRP'] = cot_selectbox($row['user_maingrp'], 'maingrp['.$id.']', array_keys($groups), array_values($groups), false);
			if (!empty($showFlags['banexpire']))  $assign['MANAGE_BANEXPIRE'] = cot_selectbox_date($row['user_banexpire'], 'datetime', 'banexpire['.$id.']', $maxYear, $minYear, true);
			if (!empty($showFlags['country']))    $assign['MANAGE_COUNTRY'] = cot_selectbox_countries($row['user_country'], 'country['.$id.']');
			if (!empty($showFlags['timezone']))   $assign['MANAGE_TIMEZONE'] = cot_selectbox_timezone($row['user_timezone'], 'timezone['.$id.']');
			if (!empty($showFlags['text']))       $assign['MANAGE_TEXT'] = cot_textarea('text['.$id.']', $row['user_text'], 4, 50);
			if (!empty($showFlags['birthdate']))  $assign['MANAGE_BIRTHDATE'] = cot_selectbox_date(cot_date2stamp($row['user_birthdate'] ?? ''), 'short', 'birthdate['.$id.']', $birthMaxYear, $birthMinYear, true);
			if (!empty($showFlags['gender']))     $assign['MANAGE_GENDER'] = cot_selectbox_gender($row['user_gender'], 'gender['.$id.']');
			if (!empty($showFlags['hideemail']))  $assign['MANAGE_HIDEEMAIL'] = cot_radiobox($row['user_hideemail'], 'hideemail['.$id.']', [1, 0], [Cot::$L['Yes'], Cot::$L['No']]);
			if (!empty($showFlags['theme'])) $assign['MANAGE_THEME'] = cot_selectbox_theme($row['user_theme'] ?? '', $row['user_scheme'] ?? '', 'theme['.$id.']', true);
			if (!empty($showFlags['lang'])) {
				$langSelected = (string)($row['user_lang'] ?? '');
				$assign['MANAGE_LANG'] = cot_selectbox_lang($langSelected, 'lang['.$id.']', true);
			}
			if (!empty($showFlags['regdate']))    $assign['MANAGE_REGDATE'] = cot_selectbox_date($row['user_regdate'], 'datetime', 'regdate['.$id.']', $maxYear, $minYear, true);
			if (!empty($showFlags['lastlog']))    $assign['MANAGE_LASTLOG'] = cot_selectbox_date($row['user_lastlog'], 'datetime', 'lastlog['.$id.']', $maxYear, $minYear, true);
			if (!empty($showFlags['lastvisit']))  $assign['MANAGE_LASTVISIT'] = cot_selectbox_date($row['user_lastvisit'], 'datetime', 'lastvisit['.$id.']', $maxYear, $minYear, true);
			if (!empty($showFlags['lastip']))     $assign['MANAGE_LASTIP'] = htmlspecialchars($row['user_lastip'] ?? '');
			if (!empty($showFlags['logcount']))   $assign['MANAGE_LOGCOUNT'] = $row['user_logcount'];
			if (!empty(Cot::$cfg['plugin']['usersmassedit']['show_delete'])) $assign['MANAGE_DELETE'] = cot_radiobox(0, 'delete['.$id.']', [1, 0], [Cot::$L['Yes'], Cot::$L['No']]);

			$t->assign($assign);

			/* === Hook === */
			foreach (cot_getextplugins('usersmassedit.massedit.loop') as $pl) {
				include $pl;
			}
			/* ===== */

			if (!empty(Cot::$cfg['plugin']['usersmassedit']['show_extrafields']) && !empty(Cot::$extrafields[Cot::$db->users])) {
				foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
					$fname = $exfld['field_name'];
					$value = $row['user_'.$fname] ?? '';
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
    $t->assign('MANAGE_FORM_URL', cot_url('admin', ['m'=>'other','p'=>'usersmassedit','tab'=>'massedit','a'=>'update','d'=>$durl]));
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');