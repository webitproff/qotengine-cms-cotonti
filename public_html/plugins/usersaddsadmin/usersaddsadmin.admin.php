<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * Users Adds Admin – admin panel
 * File: plugins/usersaddsadmin/usersaddsadmin.admin.php
 *
 * usersaddsadmin plugin for CMF Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 23Th, 2026
 * @package usersaddsadmin
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersaddsadmin-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('usersaddsadmin', 'plug');
require_once cot_langfile('users', 'module');
require_once cot_incfile('forms');
require_once cot_incfile('uploads');
require_once cot_incfile('usersaddsadmin', 'plug', 'functions');

$tab = cot_import('tab', 'G', 'ALP') ?: 'list';
$a   = cot_import('a', 'G', 'ALP');

$t = new XTemplate(cot_tplfile('usersaddsadmin.admin', 'plug', true));

$t->assign([
    'TAB_LIST_ACTIVE'   => $tab === 'list' ? 'active' : '',
    'TAB_CREATE_ACTIVE' => $tab === 'create' ? 'active' : '',
    'URL_LIST'          => cot_url('admin', ['m' => 'other', 'p' => 'usersaddsadmin', 'tab' => 'list']),
    'URL_CREATE'        => cot_url('admin', ['m' => 'other', 'p' => 'usersaddsadmin', 'tab' => 'create']),
]);

/* ========== Вкладка: Список пользователей ========== */
if ($tab === 'list') {
    $perPage = (int) Cot::$cfg['plugin']['usersaddsadmin']['perpage'] ?: 20;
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

    $urlParams = ['m' => 'other', 'p' => 'usersaddsadmin', 'tab' => 'list'];
    if (!empty($sq)) $urlParams['sq'] = $sq;
    if (!empty($c))  $urlParams['c']  = $c;
    if ($search_in != 'name') $urlParams['search_in'] = $search_in;
    if (!empty($filter_id)) $urlParams['filter_id'] = $filter_id;
    if (!empty($filter_grp)) $urlParams['filter_grp'] = $filter_grp;

    $sqlwhere = "u.user_id > 0";
    $params = [];

    if (!empty($sq)) {
        $sqEscaped = "%$sq%";
        if ($search_in == 'name') {
            $sqlwhere .= " AND u.user_name LIKE :sq";
        } elseif ($search_in == 'email') {
            $sqlwhere .= " AND u.user_email LIKE :sq";
        } else {
            $sqlwhere .= " AND (u.user_name LIKE :sq OR u.user_email LIKE :sq)";
        }
        $params['sq'] = $sqEscaped;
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
        "SELECT COUNT(*) FROM " . Cot::$db->users . " AS u WHERE $sqlwhere",
        $params
    )->fetchColumn();

    $items = Cot::$db->query(
        "SELECT u.user_id, u.user_name, u.user_email, u.user_maingrp, u.user_regdate, u.user_banexpire
         FROM " . Cot::$db->users . " AS u
         WHERE $sqlwhere
         ORDER BY u.user_id DESC
         LIMIT $d, $perPage",
        $params
    )->fetchAll();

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
        if (!empty($sq)) $queryDesc[] = '«' . htmlspecialchars($sq) . '»';
        if (!empty($filter_id)) $queryDesc[] = 'ID ' . $filter_id;
        if (!empty($c)) $queryDesc[] = Cot::$structure['usercategories'][$c]['title'] ?? $c;
        if (!empty($filter_grp)) $queryDesc[] = $cot_groups[$filter_grp]['name'] ?? $filter_grp;

        if ($totalFound > 0) {
            $totalStr = cot_declension($totalFound, Cot::$L['usersaddsadmin_search_declen']);
            $currentStr = cot_declension($currentPageCount, Cot::$L['usersaddsadmin_search_declen']);
            $searchMsg = sprintf(Cot::$L['usersaddsadmin_search_result_msg'], $totalStr, $currentStr, implode(', ', $queryDesc));
        } else {
            $searchMsg = sprintf(Cot::$L['usersaddsadmin_search_result_none'], implode(', ', $queryDesc));
        }
    }

    $groups = [];
    $grpRes = Cot::$db->query("SELECT grp_id, grp_title FROM " . Cot::$db->groups . " ORDER BY grp_id")->fetchAll();
    foreach ($grpRes as $grp) {
        $groups[$grp['grp_id']] = $grp['grp_title'];
    }

    $t->assign([
        'SEARCH_ACTION_URL'   => cot_url('admin'),
        'SEARCH_SQ'           => cot_inputbox('text', 'sq', !empty($sq) ? htmlspecialchars($sq) : '', 'class="form-control" autofocus'),
        'SEARCH_FILTER_ID'    => cot_inputbox('number', 'filter_id', !empty($filter_id) ? $filter_id : '', 'class="form-control" placeholder="ID"'),
        'FILTER_GROUP_SELECT' => cot_selectbox($filter_grp, 'filter_grp', array_merge(['0'], array_keys($groups)), array_merge([Cot::$L['All']], array_values($groups)), false),
        'SEARCH_CAT_SELECT'   => (cot_plugin_active('usercategories')) ? cot_usersaddsadmin_usercategories_select($c, 'c') : '',
        'SEARCH_RESULT_MSG'   => $searchMsg,
        'SEARCH_IN_NAME_CHECKED'  => ($search_in == 'name') ? 'checked="checked"' : '',
        'SEARCH_IN_EMAIL_CHECKED' => ($search_in == 'email') ? 'checked="checked"' : '',
        'SEARCH_IN_BOTH_CHECKED'  => ($search_in == 'both') ? 'checked="checked"' : '',
    ]);

    if (!empty($items)) {
        foreach ($items as $row) {
            $groupName = $cot_groups[$row['user_maingrp']]['name'] ?? $row['user_maingrp'];
            $itemUrl = cot_url('users', ['m' => 'details', 'id' => $row['user_id']]);
            $t->assign([
                'LIST_ROW_ID'      => $row['user_id'],
                'LIST_ROW_NAME'    => htmlspecialchars($row['user_name']),
                'LIST_ROW_URL'     => $itemUrl,
                'LIST_ROW_EMAIL'   => htmlspecialchars($row['user_email']),
                'LIST_ROW_GROUP'   => htmlspecialchars($groupName),
                'LIST_ROW_REGDATE' => cot_date('datetime_medium', $row['user_regdate']),
                'LIST_ROW_BANNED'  => ($row['user_banexpire'] > Cot::$sys['now']) ? Cot::$L['Yes'] : Cot::$L['No'],
            ]);
            $t->parse('MAIN.LIST_ROW');
        }
    } else {
        $t->parse('MAIN.LIST_EMPTY');
    }

    $pagenav = cot_pagenav('admin', $urlParams, $d, $total, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));
}

/* ========== Вкладка: Создание пользователя ========== */
if ($tab === 'create') {
    $ruser = [
        'user_name'      => '',
        'user_email'     => '',
        'user_country'   => '',
        'user_timezone'  => Cot::$cfg['defaulttimezone'] ?? 'UTC',
        'user_gender'    => 'U',
        'user_hideemail' => 1,
        'user_theme'     => Cot::$cfg['defaulttheme'] ?? '',
        'user_scheme'    => Cot::$cfg['defaultscheme'] ?? '',
        'user_lang'      => Cot::$cfg['defaultlang'] ?? '',
        'user_maingrp'   => COT_GROUP_MEMBERS,
        'user_banexpire' => 0,
        'user_birthdate' => null,
    ];

    $rusergroupsms = [];
    $rpassword1 = '';
    $rpassword2 = '';

    if ($a === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        cot_shield_protect();

        $ruser['user_name'] = cot_import('rusername', 'P', 'TXT', 100, TRUE);
        $ruser['user_email'] = cot_import('ruseremail', 'P', 'TXT', 64, TRUE);
        $rpassword1 = (string) cot_import('rpassword1', 'P', 'NOC', 32);
        $rpassword2 = (string) cot_import('rpassword2', 'P', 'NOC', 32);
        $ruser['user_country'] = cot_import('rcountry', 'P', 'TXT');
        $ruser['user_timezone'] = cot_import('rusertimezone', 'P', 'TXT');
        if (empty($ruser['user_timezone'])) {
            $ruser['user_timezone'] = Cot::$cfg['defaulttimezone'] ?? 'UTC';
        }
        $ruser['user_gender'] = cot_import('rusergender', 'P', 'TXT');
        $ruser['user_email'] = mb_strtolower($ruser['user_email']);

        $ruser['user_hideemail'] = (int) cot_import('rhideemail', 'P', 'BOL');
        $ruser['user_maingrp'] = (int) cot_import('rmaingrp', 'P', 'INT');
        $rusergroupsms = cot_import('rusergroupsms', 'P', 'ARR');
        $banExpire = cot_import_date('rbanexpire', true, true, 'P');
        $ruser['user_banexpire'] = ($banExpire === null || (int)$banExpire === 0) ? 0 : (int)$banExpire;

        $themeScheme = cot_import('rtheme', 'P', 'TXT');
        if ($themeScheme === '') {
            $ruser['user_theme'] = '';
            $ruser['user_scheme'] = '';
        } else {
            $parts = explode(':', $themeScheme, 2);
            $ruser['user_theme'] = $parts[0];
            $ruser['user_scheme'] = $parts[1] ?? '';
        }

        $ruser['user_lang'] = cot_import('rlang', 'P', 'TXT');

        $birthStamp = cot_import_date('ruserbirthdate', false);
        if (!is_null($birthStamp) && $birthStamp > Cot::$sys['now']) {
            cot_error('pro_invalidbirthdate', 'ruserbirthdate');
        }
        $ruser['user_birthdate'] = $birthStamp;

        // Extra fields
        if (!empty(Cot::$extrafields[Cot::$db->users])) {
            foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
                $ruser['user_' . $exfld['field_name']] = cot_import_extrafields(
                    'ruser' . $exfld['field_name'],
                    $exfld,
                    'P',
                    '',
                    'user_'
                );
            }
        }

        $userExists = (bool) Cot::$db->query(
            "SELECT user_id FROM " . Cot::$db->users . " WHERE user_name = ? LIMIT 1",
            [$ruser['user_name']]
        )->fetch();

        $emailExists = (bool) Cot::$db->query(
            "SELECT user_id FROM " . Cot::$db->users . " WHERE user_email = ? LIMIT 1",
            [$ruser['user_email']]
        )->fetch();

        if (preg_match('/&#\d+;/', $ruser['user_name']) || preg_match('/[<>#\'"\/]/', $ruser['user_name'])) {
            cot_error('aut_invalidloginchars', 'rusername');
        }
        if (mb_strlen($ruser['user_name']) < 2) {
            cot_error('aut_usernametooshort', 'rusername');
        }
        if (mb_strlen($rpassword1) < 4) {
            cot_error('aut_passwordtooshort', 'rpassword1');
        }
        if (!cot_check_email($ruser['user_email'])) {
            cot_error('aut_emailtooshort', 'ruseremail');
        }
        if ($userExists) {
            cot_error('aut_usernamealreadyindb', 'rusername');
        }
        if ($emailExists && !Cot::$cfg['useremailduplicate']) {
            cot_error('aut_emailalreadyindb', 'ruseremail');
        }
        if ($rpassword1 !== $rpassword2) {
            cot_error('aut_passwordmismatch', 'rpassword2');
        }

        /* === Hook === */
        foreach (cot_getextplugins('usersaddsadmin.add.validate') as $pl) {
            include $pl;
        }
        /* ===== */

        if (!cot_error_found()) {
            $ruser['user_password'] = $rpassword1;
            $userid = cot_add_user($ruser, null, null, null, $ruser['user_maingrp'], false);

            if ($userid) {
                // Additional group memberships
                if (!empty($rusergroupsms)) {
                    foreach ($rusergroupsms as $grpId => $val) {
                        $grpId = (int) $grpId;
                        if ($grpId > 0 && $grpId != $ruser['user_maingrp']) {
                            Cot::$db->insert(
                                Cot::$db->groups_users,
                                ['gru_userid' => (int)$userid, 'gru_groupid' => $grpId]
                            );
                        }
                    }
                }

                cot_extrafield_movefiles();

                /* === Hook === */
                foreach (cot_getextplugins('usersaddsadmin.add.done') as $pl) {
                    include $pl;
                }
                /* ===== */

                cot_message(Cot::$L['usersaddsadmin_created']);
                cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'usersaddsadmin', 'tab' => 'list'], '', true));
            } else {
                cot_error('usersaddsadmin_create_failed');
            }
        }

        // Restore extrafields values on error
        if (!empty(Cot::$extrafields[Cot::$db->users])) {
            foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
                $ruser['user_' . $exfld['field_name']] = cot_import_extrafields(
                    'ruser' . $exfld['field_name'],
                    $exfld,
                    'P',
                    $ruser['user_' . $exfld['field_name']] ?? '',
                    'user_'
                );
            }
        }
    }

    // Build group selects
    $allGroups = Cot::$db->query(
        "SELECT grp_id, grp_title FROM " . Cot::$db->groups . "
         WHERE grp_id NOT IN (1, 2, 3)
         ORDER BY grp_id"
    )->fetchAll();

    $mainGroupSelect = cot_selectbox(
        $ruser['user_maingrp'],
        'rmaingrp',
        array_column($allGroups, 'grp_id'),
        array_column($allGroups, 'grp_title'),
        false
    );

    $groupsHtml = '';
    foreach ($allGroups as $grp) {
        $checked = isset($rusergroupsms[$grp['grp_id']]) ? 'checked="checked"' : '';
        $groupsHtml .= '<div class="form-check">';
        $groupsHtml .= '<input class="form-check-input" type="checkbox" name="rusergroupsms[' . $grp['grp_id'] . ']" value="1" ' . $checked . '>';
        $groupsHtml .= '<label class="form-check-label">' . htmlspecialchars($grp['grp_title']) . '</label>';
        $groupsHtml .= '</div>';
    }

    $t->assign([
        'CREATE_FORM_URL'       => cot_url('admin', ['m' => 'other', 'p' => 'usersaddsadmin', 'tab' => 'create', 'a' => 'add']),
        'CREATE_NAME'           => cot_inputbox('text', 'rusername', htmlspecialchars($ruser['user_name']), 'class="form-control"'),
        'CREATE_EMAIL'          => cot_inputbox('text', 'ruseremail', htmlspecialchars($ruser['user_email']), 'class="form-control"'),
        'CREATE_PASSWORD1'      => cot_inputbox('password', 'rpassword1', '', 'class="form-control"'),
        'CREATE_PASSWORD2'      => cot_inputbox('password', 'rpassword2', '', 'class="form-control"'),
        'CREATE_COUNTRY'        => cot_selectbox_countries($ruser['user_country'], 'rcountry'),
        'CREATE_TIMEZONE'       => cot_selectbox_timezone($ruser['user_timezone'], 'rusertimezone'),
        'CREATE_GENDER'         => cot_selectbox_gender($ruser['user_gender'], 'rusergender'),
        'CREATE_HIDEEMAIL'      => cot_radiobox($ruser['user_hideemail'], 'rhideemail', [1, 0], [Cot::$L['Yes'], Cot::$L['No']]),
        'CREATE_MAINGRP'        => $mainGroupSelect,
        'CREATE_GROUPS_HTML'    => $groupsHtml,
        'CREATE_BIRTHDATE'      => cot_selectbox_date(
            $ruser['user_birthdate'] ?? 0,
            'short',
            'ruserbirthdate',
            (int)date('Y'),
            (int)date('Y') - 100,
            true
        ),
        'CREATE_BANEXPIRE'      => cot_selectbox_date(
            $ruser['user_banexpire'],
            'datetime',
            'rbanexpire',
            (int)date('Y') + 10,
            1970,
            true
        ),
        'CREATE_THEME'          => cot_selectbox_theme(
            $ruser['user_theme'],
            $ruser['user_scheme'],
            'rtheme',
            true
        ),
        'CREATE_LANG'           => cot_selectbox_lang($ruser['user_lang'], 'rlang', true),
    ]);

    // Extra fields
    if (!empty(Cot::$extrafields[Cot::$db->users])) {
        foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
            $fieldName = $exfld['field_name'];
            $value = $ruser['user_' . $fieldName] ?? $exfld['field_default'] ?? '';
            $inputName = 'ruser' . $fieldName;

            $t->assign([
                'CREATE_EXTRAFLD'        => cot_build_extrafields($inputName, $exfld, $value),
                'CREATE_EXTRAFLD_TITLE'  => cot_extrafield_title($exfld, 'user_'),
            ]);
            $t->parse('MAIN.CREATE_EXTRAFLD');
        }
    }

    /* === Hook === */
    foreach (cot_getextplugins('usersaddsadmin.tags') as $pl) {
        include $pl;
    }
    /* ===== */
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');