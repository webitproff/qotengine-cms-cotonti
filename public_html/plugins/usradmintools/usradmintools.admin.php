<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * usradmintools.admin.php - Плагин usradmintools для Cotonti Siena 0.9.26, PHP 8.4+ & MySQL 8.0+
 *
 * Управление пользователями из админ-панели: просмотр, поиск, фильтрация,
 * создание, редактирование, удаление, управление временным доступом.
 *
 * @package usradmintools
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/
 * @license BSD
 */

// -----------------------------------------------------------------------------
// Секция 1: Инициализация окружения и проверка прав доступа
// -----------------------------------------------------------------------------

defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('users', 'module');
require_once cot_langfile('users', 'module');
require_once cot_langfile('countries', 'core');
require_once cot_incfile('forms');

list(Cot::$usr['auth_read'], Cot::$usr['auth_write'], Cot::$usr['isadmin']) = cot_auth('users', 'a');
cot_block(Cot::$usr['isadmin']);

if (cot_module_active('pm')) {
    require_once cot_incfile('pm', 'module');
}

require_once cot_langfile('usradmintools', 'plug');
require_once cot_incfile('usradmintools', 'plug');
require_once cot_incfile('usradmintools', 'plug', 'resources');

$temp = new XTemplate(cot_tplfile('usradmintools.admin', 'plug', true));

// -----------------------------------------------------------------------------
// Секция 2: Обработка входящих параметров запроса
// -----------------------------------------------------------------------------

$id      = cot_import('id',     'G', 'INT');
$sort    = cot_import('sort',   'G', 'ALP', 16);  // Переименовано с $s на $sort, параметр 'sort'
$w       = cot_import('w',      'G', 'ALP', 4);
$a       = cot_import('a',      'G', 'ALP');
$g       = cot_import('g',      'G', 'INT');
$gm      = cot_import('gm',     'G', 'INT');
$sq      = cot_import('sq',     'G', 'TXT', 16);
$country = cot_import('country','G', 'ALP', 2);
if (!empty($country)) {
    $country = mb_strtolower($country);
}

list($pg, $d, $durl) = cot_import_pagenav('d', Cot::$cfg['users']['maxusersperpage']);

// -----------------------------------------------------------------------------
// Секция 3: Ветвление по действиям (подключение дополнительных файлов)
// -----------------------------------------------------------------------------

if ($a === 'edit') {
    require_once cot_incfile('usradmintools', 'plug', 'edit');
    return;
} elseif ($a === 'access') {
    require_once cot_incfile('usradmintools', 'plug', 'access');
    return;
} elseif ($a === 'create') {
    require_once cot_incfile('usradmintools', 'plug', 'create');
    return;
} elseif ($a === 'profile') {
    require_once cot_incfile('usradmintools', 'plug', 'profile');
    return;
} elseif ($a === 'delete' || $a === 'silent_delete' || $a === 'delete_selected') {
    if ($a === 'delete') {
        include cot_incfile('usradmintools', 'plug', 'delete');
    } elseif ($a === 'silent_delete') {
        include cot_incfile('usradmintools', 'plug', 'delete');
        cot_redirect(cot_url('admin', 'm=other&p=usradmintools', '', true));
    } elseif ($a === 'delete_selected' && is_array($_POST['s'])) {
        cot_check_xp();
        $s = cot_import('s', 'P', 'ARR');
        foreach ($s as $id => $v) {
            include cot_incfile('usradmintools', 'plug', 'delete');
        }
        cot_redirect(cot_url('admin', 'm=other&p=usradmintools', '', true));
    }
    return;
}

// -----------------------------------------------------------------------------
// Секция 4: Основной режим – отображение списка пользователей
// -----------------------------------------------------------------------------

// 4.1 Настройки сортировки по умолчанию
$defaultSortField = 'regdate';
$defaultSortWay   = 'desc';
$usersSortFieldsBlacklist = [];

// 4.2 Определение доступных полей сортировки
$users_sort_tags = [
    'id'          => ['UM_TOP_USERID',      $L['Userid']],
    'name'        => ['UM_TOP_NAME',        $L['Username']],
    'maingrp'     => ['UM_TOP_MAINGRP',     $L['Maingroup']],
    'country'     => ['UM_TOP_COUNTRY',     $L['Country']],
    'occupation'  => ['UM_TOP_OCCUPATION',  $L['usradmintools_occupation'] ?? 'Occupation'],
    'location'    => ['UM_TOP_LOCATION',    $L['Location']],
    'timezone'    => ['UM_TOP_TIMEZONE',    $L['Timezone']],
    'birthdate'   => ['UM_TOP_BIRTHDATE',   $L['Birthdate']],
    'gender'      => ['UM_TOP_GENDER',      $L['Gender']],
    'regdate'     => ['UM_TOP_REGDATE',     $L['Registered']],
    'lastlog'     => ['UM_TOP_LASTLOGGED',  $L['Lastlogged']],
    'logcount'    => ['UM_TOP_LOGCOUNT',    $L['Count']],
    'postcount'   => ['UM_TOP_POSTCOUNT',   $L['usradmintools_posts'] ?? 'Posts'],
    'grplevel'    => ['UM_TOP_GRPLEVEL',    $L['Level']],
    'grpname'     => ['UM_TOP_GRPTITLE',    $L['Maingroup']],
];

// 4.3 Параметры URL для сохранения состояния
$users_url_path = [
    'm' => 'other',
    'p' => 'usradmintools',
];
$where = [];
$params = [];
$joinCondition = [];
$filterOrSortActive = false;

if (empty($d)) {
    $d = 0;
}

$activeFiltersList = [];
$metaTitle = [];

// 4.4 Обработка JOIN для групп
if ($sort === 'grplevel' || $sort === 'grpname' || $gm > 1) {
    $joinCondition['mainGroup'] = "LEFT JOIN $db_groups AS g ON g.grp_id = u.user_maingrp";
}

// 4.5 Поиск
if (!empty($sq)) {
    $titleString = $L['Search'] . " '{$sq}'";
    $activeFiltersList[] = htmlspecialchars($titleString);
    $metaTitle[] = $titleString;

    if (preg_match('|.*@.*\..*|', $sq)) {
        $where['email'] = "user_email LIKE :search";
        $params['search'] = "%{$sq}%";
    } else {
        $where['namelike'] = "(user_name LIKE :search)";
        $params['search'] = "%{$sq}%";
        if (!empty(Cot::$extrafields[$db_users])) {
            $searchFields = ['first_name', 'last_name', 'middle_name'];
            $searchConditions = [];
            foreach ($searchFields as $field) {
                if (isset(Cot::$extrafields[$db_users][$field])) {
                    $searchConditions[] = "user_{$field} LIKE :search";
                }
            }
            if (!empty($searchConditions)) {
                $where['namelike'] = '(' . implode(' OR ', $searchConditions) . ' OR user_name LIKE :search)';
            }
        }
    }
    $users_url_path['sq'] = $sq;
    $filterOrSortActive = true;
}

// 4.6 Фильтр по основной группе
if ($gm > 1) {
    $grpTitle = $L['Maingroup'] . ": '" . cot_build_group($gm) . "'";
    $activeFiltersList[] = $grpTitle;
    $metaTitle[] = strip_tags($grpTitle);
    $where['mainGroup'] = "user_maingrp = " . (int)$gm;
    $users_url_path['gm'] = $gm;
    $filterOrSortActive = true;
}

// 4.7 Фильтр по любой группе
if ($g > 1) {
    $grpTitle = $L['Group'] . ": '" . cot_build_group($g) . "'";
    $activeFiltersList[] = $grpTitle;
    $metaTitle[] = strip_tags($grpTitle);
    $joinCondition['groupsUsers'] = "LEFT JOIN $db_groups_users AS m ON m.gru_userid = u.user_id";
    $where['group'] = "m.gru_groupid = " . (int)$g;
    $users_url_path['g'] = $g;
    $filterOrSortActive = true;
}

// 4.8 Фильтр по стране
if ($country !== null && $country !== '') {
    if ($country !== '00' && !isset($cot_countries[$country])) {
        cot_die_message(404);
    }
    $titleString = $L['Country'] . ": '" . ($country === '00' ? $L['None'] : $cot_countries[$country]) . "'";
    $activeFiltersList[] = htmlspecialchars($titleString);
    $metaTitle[] = $titleString;
    $where['country'] = "user_country = :country";
    $params['country'] = $country;
    $users_url_path['country'] = $country;
    $filterOrSortActive = true;
}

// 4.9 Сортировка (переменная $sort)
if (empty($sort)) {
    $sort = $defaultSortField;
} elseif (
    in_array(mb_strtolower($sort), $usersSortFieldsBlacklist)
    || (!isset($users_sort_tags[$sort]) && !$db->fieldExists($db_users, "user_$sort"))
) {
    $sort = $defaultSortField;
}
if ($sort !== $defaultSortField) {
    $users_url_path['sort'] = $sort;
    $filterOrSortActive = true;
}
if (!in_array($w, ['asc', 'desc'])) {
    $w = $defaultSortWay;
} elseif ($w !== $defaultSortWay) {
    $users_url_path['w'] = $w;
    $filterOrSortActive = true;
}

switch ($sort) {
    case 'grplevel':
        $sqlorder = "g.grp_level $w";
        break;
    case 'grpname':
        $sqlorder = "g.grp_name $w";
        break;
    default:
        $sqlorder = "user_$sort $w";
        break;
}

// 4.10 Сборка JOIN и WHERE
$join_condition = '';
if (!empty($joinCondition)) {
    $join_condition = implode("\n", $joinCondition);
}

$sqlWhere = '';
if (!empty($where)) {
    $sqlWhere = ' WHERE ' . implode(' AND ', $where);
}

// 4.11 Подсчёт общего количества
$totalusers = $db->query(
    "SELECT COUNT(*) FROM $db_users AS u $join_condition $sqlWhere",
    $params
)->fetchColumn();

if ($totalusers > 0 && $d > $totalusers) {
    cot_die_message(404);
}

// 4.12 Выборка данных
$sqlusers = $db->query(
    "SELECT u.* FROM $db_users AS u $join_condition $sqlWhere
    ORDER BY $sqlorder LIMIT $d, " . Cot::$cfg['users']['maxusersperpage'],
    $params
)->fetchAll();

// 4.13 Пагинация
$pagenav = cot_pagenav('admin', $users_url_path, $d, $totalusers, Cot::$cfg['users']['maxusersperpage'], 'd', '', true);

// 4.14 Заголовок страницы
$title = [cot_url('admin'), $L['Users']];
if (!empty($activeFiltersList)) {
    $titleAddon = implode(', ', $activeFiltersList);
    $title[] = $titleAddon;
}
$breadcrumbs = cot_breadcrumbs($title, Cot::$cfg['homebreadcrumb']);

// -----------------------------------------------------------------------------
// Секция 5: Подготовка фильтров и сортировки для шаблона
// -----------------------------------------------------------------------------

// 5.1 Страна
$filtersCountryTitles = [
    $R['users_sel_def_l'] . $L['Country'] . $R['users_sel_def_r'],
    $L['None'],
];
$filtersCountryValues = ['', '00'];
foreach ($cot_countries as $id => $countryRow) {
    $filtersCountryTitles[] = cot_cutstring($countryRow, 23);
    $filtersCountryValues[] = $id;
}
$filtersFormCountry = cot_selectbox(
    $country,
    'country',
    $filtersCountryValues,
    $filtersCountryTitles,
    false,
    ['class' => 'form-select filter-submit']
);

// 5.2 Основная группа
$filtersGroupTitles = [$R['users_sel_def_l'] . $L['Maingroup'] . $R['users_sel_def_r']];
$filtersGroupValues = [''];
foreach ($cot_groups as $filterGroupRow) {
    if (($filterGroupRow['hidden'] || $filterGroupRow['disabled']) && !Cot::$usr['isadmin']) {
        continue;
    }
    $filtersGroupTitles[] = $filterGroupRow['name'];
    $filtersGroupValues[] = $filterGroupRow['id'];
}
$filtersFormMainGroup = cot_selectbox(
    $gm,
    'gm',
    $filtersGroupValues,
    $filtersGroupTitles,
    false,
    ['class' => 'form-select filter-submit']
);

// 5.3 Любая группа
$filtersGroupTitles[0] = $R['users_sel_def_l'] . $L['Group'] . $R['users_sel_def_r'];
$filtersFormGroup = cot_selectbox(
    $g,
    'g',
    $filtersGroupValues,
    $filtersGroupTitles,
    false,
    ['class' => 'form-select filter-submit']
);

// 5.4 Поле сортировки (параметр 'sort')
$usersSortFields = [];
foreach ($users_sort_tags as $k => $x) {
    if ($k === $defaultSortField) {
        $usersSortFields[''] = $x[1];
    } else {
        $usersSortFields[$k] = $x[1];
    }
}
foreach (Cot::$extrafields[$db_users] as $exfld) {
    $fieldTitle = $L['user_' . $exfld['field_name'] . '_title'] ?? $exfld['field_description'];
    if ($exfld['field_name'] === $defaultSortField) {
        $usersSortFields[''] = $fieldTitle;
    } else {
        $usersSortFields[$exfld['field_name']] = $fieldTitle;
    }
}
$filtersFormSort = cot_selectbox(
    $sort !== $defaultSortField ? $sort : '',
    'sort',  // Изменено имя поля на 'sort'
    array_keys($usersSortFields),
    array_values($usersSortFields),
    false,
    ['class' => 'form-select filter-submit']
);

// 5.5 Направление сортировки (ссылка с иконкой)
$sortWayParams = $users_url_path;
if ($sort !== $defaultSortField) {
    $sortWayParams['sort'] = $sort;
} else {
    unset($sortWayParams['sort']);
}

// Определяем текущее направление (по умолчанию 'desc')
$currentWay = $w ?? $defaultSortWay;
if ($currentWay === 'asc') {
    $sortWayParams['w'] = 'desc';
    $sortWayIcon = Cot::$R['icon_order_asc'];   // иконка стрелка вверх (текущее asc)
} else {
    $sortWayParams['w'] = 'asc';
    $sortWayIcon = Cot::$R['icon_order_desc'];  // иконка стрелка вниз (текущее desc)
}
$sortWayUrl = cot_url('admin', $sortWayParams);
$filtersFormSortWay = cot_rc_link($sortWayUrl, $sortWayIcon, ['rel' => 'nofollow']);

// 5.5 Направление сортировки (ссылка с иконкой)
/* $sortWayParams = $users_url_path;
if ($w === 'desc') {
    unset($sortWayParams['w']);
    $sortWayIcon = Cot::$R['icon_order_desc'];
} else {
    $sortWayParams['w'] = 'desc';
    $sortWayIcon = Cot::$R['icon_order_asc'];
}
$sortWayUrl = cot_url('admin', $sortWayParams);
$filtersFormSortWay = cot_rc_link($sortWayUrl, $sortWayIcon, ['rel' => 'nofollow']); */

// 5.6 Формирование action и скрытых параметров формы
$filtersFormAction = cot_url('admin');
$filtersFormParams = '';

$filtersFormParams .= cot_inputbox('hidden', 'm', 'other');
$filtersFormParams .= cot_inputbox('hidden', 'p', 'usradmintools');

$excludeParams = ['sq', 'gm', 'g', 'country', 'sort', 'w', 'd', 'm', 'p'];
foreach ($users_url_path as $key => $val) {
    if (in_array($key, $excludeParams)) {
        continue;
    }
    $filtersFormParams .= cot_inputbox('hidden', $key, $val);
}
if (isset($users_url_path['sort']) && $sort !== $defaultSortField) {
    $filtersFormParams .= cot_inputbox('hidden', 'sort', $users_url_path['sort']);
}
if (isset($users_url_path['w']) && $w !== $defaultSortWay) {
    $filtersFormParams .= cot_inputbox('hidden', 'w', $users_url_path['w']);
}

// -----------------------------------------------------------------------------
// Секция 6: Назначение переменных шаблона
// -----------------------------------------------------------------------------

$temp->assign([
    'UM_TITLE'                  => $breadcrumbs,
    'UM_SUBTITLE'               => $L['usradmintools_subtitle'] ?? $L['use_subtitle'] ?? 'User Administration Tools',
    'UM_ACTIVE_FILTERS'         => !empty($activeFiltersList) ? implode(', ', $activeFiltersList) : null,
    'UM_FILTERS_ACTION'         => $filtersFormAction,
    'UM_FILTERS_PARAMS'         => $filtersFormParams,
    'UM_FILTERS_COUNTRY'        => $filtersFormCountry,
    'UM_FILTERS_MAIN_GROUP'     => $filtersFormMainGroup,
    'UM_FILTERS_GROUP'          => $filtersFormGroup,
    'UM_FILTERS_SEARCH'         => cot_inputbox('text', 'sq', $sq, ['class' => 'form-control', 'maxlength' => 64, 'placeholder' => $L['Search']]),
    'UM_FILTERS_SUBMIT'         => cot_inputbox('submit', 'submit', $L['Search'], ['class' => 'btn btn-success']),
    'UM_FILTERS_SORT'           => $filtersFormSort,
    'UM_FILTERS_SORT_WAY'       => $filtersFormSortWay,
    'UM_TOP_PAGNAV'             => $pagenav['main'],
    'UM_TOP_PAGEPREV'           => $pagenav['prev'],
    'UM_TOP_PAGENEXT'           => $pagenav['next'],
    'UM_TOP_CURRENTPAGE'        => $pagenav['current'],
    'UM_TOP_TOTALPAGE'          => $pagenav['total'],
    'UM_TOP_MAXPERPAGE'         => Cot::$cfg['users']['maxusersperpage'],
    'UM_TOP_TOTALUSERS'         => $totalusers,
    'UM_LIST_TITLE'             => $L['usradmintools_users_list'] ?? $L['users_list'] ?? 'User list',
    'UM_TOP_DELETE'             => $L['Delete'],
    'UM_TOP_ACCESS'             => $L['usradmintools_access_title'] ?? $L['access_title'] ?? 'TGA',
    'UM_TOP_ID'                 => 'User ID',
    'UM_CREATE_USER_DELETE_SEL' => cot_url('admin', 'm=other&p=usradmintools&a=delete_selected'),
    'UM_RESET_URL'              => cot_url('admin', 'm=other&p=usradmintools'),
]);

if (cot_module_active('pm')) {
    $temp->assign('UM_TOP_PM', 'PM');
}

// -----------------------------------------------------------------------------
// Секция 7: Генерация ссылок сортировки для заголовков столбцов
// -----------------------------------------------------------------------------

$k = '_.__._';

$buildSortUrl = function($sortField, $sortWay) use ($users_url_path) {
    $params = array_merge($users_url_path, ['sort' => $sortField, 'w' => $sortWay]);
    return cot_url('admin', $params);
};

$ascUrlTemplate  = $buildSortUrl($k, 'asc');
$descUrlTemplate = $buildSortUrl($k, 'desc');

$asc  = explode($k, $ascUrlTemplate);
$desc = explode($k, $descUrlTemplate);

foreach ($users_sort_tags as $key => $data) {
    $temp->assign($data[0], cot_rc('users_link_sort', [
        'asc_url'  => implode($key, $asc),
        'desc_url' => implode($key, $desc),
        'text'     => $data[1],
        'icon_up'  => $key == $sort && $w == 'asc'  ? Cot::$R['icon_vert_active']['asc']  : Cot::$R['icon_up'],
        'icon_down'=> $key == $sort && $w == 'desc' ? Cot::$R['icon_vert_active']['desc'] : Cot::$R['icon_down'],
    ]));
}

foreach (Cot::$extrafields[$db_users] as $exfld) {
    $uname = strtoupper($exfld['field_name']);
    $fieldtext = $L['user_' . $exfld['field_name'] . '_title'] ?? $exfld['field_description'];
    $ascUrl  = $buildSortUrl($exfld['field_name'], 'asc');
    $descUrl = $buildSortUrl($exfld['field_name'], 'desc');
    $temp->assign('UM_TOP_' . $uname, cot_rc('users_link_sort', [
        'asc_url'  => $ascUrl,
        'desc_url' => $descUrl,
        'text'     => $fieldtext,
        'icon_up'  => $sort === $exfld['field_name'] && $w === 'asc'  ? Cot::$R['icon_vert_active']['asc']  : Cot::$R['icon_up'],
        'icon_down'=> $sort === $exfld['field_name'] && $w === 'desc' ? Cot::$R['icon_vert_active']['desc'] : Cot::$R['icon_down'],
    ]));
}

// -----------------------------------------------------------------------------
// Секция 8: Отображение строк таблицы пользователей
// -----------------------------------------------------------------------------

$jj = 0;
foreach ($sqlusers as $urr) {
    $jj++;
    $temp->assign([
        'UM_ROW_NUM'       => $jj,
        'UM_ROW'           => $urr,
        'UM_URL_FOR_EDIT'  => cot_url('admin', 'm=other&p=usradmintools&a=edit&id=' . $urr['user_id']),
        'UM_ROW_UEMAIL'    => $urr['user_email'],
    ]);

    $temp->assign(cot_generate_usertags($urr['user_id'], 'UM_ROW_', '', true), htmlspecialchars($urr['user_name']));

    $url_del = cot_confirm_url('admin.php?m=other&p=usradmintools&a=delete&id=' . $urr['user_id']);
    $url_del_noconf = cot_url('admin', 'm=other&p=usradmintools&a=silent_delete&id=' . $urr['user_id']);
    $deleteTitle = $L['usradmintools_delete'] ?? $L['Delete'] ?? 'Delete';

    $temp->assign([
        'UM_URL_FOR_DELETE'     => $url_del,
        'UM_ROW_DELETE'         => cot_rc_link($url_del, cot_rc('del_icon', ['alt' => $deleteTitle, 'title' => $deleteTitle]), ['class' => 'confirmLink']),
        'UM_ROW_DELETE_NOCONF'  => cot_rc_link($url_del_noconf, cot_rc('del_icon', ['alt' => $deleteTitle, 'title' => $deleteTitle])),
    ]);

    $id = $urr['user_id'];
    $sql_access = $db->query("SELECT * FROM $db_usradmintools WHERE user_id = $id LIMIT 1");
    if ($sql_access->rowCount() != 0) {
        $us_er = $sql_access->fetch();
        $accessLabel = $us_er['active'] ? $R['access'] : $R['access_off'];
        $temp->assign('UM_ROW_ACCESS', cot_rc_link(cot_url('admin', 'm=other&p=usradmintools&a=access&id=' . $urr['user_id']), $accessLabel));
    } else {
        $temp->assign('UM_ROW_ACCESS', '');
    }

    $temp->assign('UM_USER_ID', $urr['user_id']);
    $temp->parse('MAIN.UM_ROW');
}

// -----------------------------------------------------------------------------
// Секция 9: Форма создания нового пользователя (модальное окно)
// -----------------------------------------------------------------------------

// 9.1 Дополнительные поля для формы создания
if (!empty(Cot::$extrafields[Cot::$db->users])) {
    foreach (Cot::$extrafields[Cot::$db->users] as $exfld) {
        $uname = strtoupper($exfld['field_name']);
        $exfld_val   = cot_build_extrafields($exfld['field_name'], $exfld, '');
        $exfld_title = cot_extrafield_title($exfld, 'user_');
        if ($exfld['field_required']) {
            $temp->assign([
                'UM_USERS_EDIT_EXTRAFLD'       => $exfld_val,
                'UM_USERS_EDIT_EXTRAFLD_TITLE' => $exfld_title,
            ]);
            $temp->parse('MAIN.EXTRAFLD');
        }
    }
}

// 9.2 Группа по умолчанию и защищённые поля
$um_maingrp = Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultlevel'];
$um_defaultgrp = [['gru_groupid' => $um_maingrp]];
$protected = !$usr['isadmin'] ? ['disabled' => 'disabled'] : [];
$editor_class = Cot::$cfg['users']['usertextimg'] ? 'minieditor' : '';

$temp->assign([
    'UM_TITLE'                     => $L['usradmintools_title'] ?? $L['title'] ?? 'User Editor',
    'UM_SUBTITLE'                  => $L['usradmintools_subtitle'] ?? $L['subtitle'] ?? '',
	'UM_CREATE_USER_CREATE'        => cot_url('admin', 'm=other&p=usradmintools&a=create'), // ссылка на страницу с формой создания нового пользователя
    'UM_CREATE_USER_DELETE_SEL'    => cot_url('admin', 'm=other&p=usradmintools&a=delete_selected'),
    'UM_CREATE_USER_ID'            => $urr['user_id'] ?? '',
    'UM_CREATE_USER_NAME'          => cot_inputbox('text', 'um_username', Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultname'], ['size' => 32, 'maxlength' => 100] + $protected),
    'UM_CREATE_USER_EMAIL'         => cot_inputbox('text', 'um_useremail', Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultemail'], ['size' => 32, 'maxlength' => 64]),
    'UM_CREATE_USER_LOGCOUNT'      => cot_inputbox('text', 'um_userlogcount', Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultlogcount'], ['size' => 32, 'maxlength' => 64]),
    'UM_CREATE_USER_DEFAULT_PASS'  => cot_inputbox('password', 'um_password1', Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultpass'], ['size' => 12, 'maxlength' => 32, 'autocomplete' => 'off'] + $protected),
    'UM_CREATE_USER_PASSWORDREPEAT'=> cot_inputbox('password', 'um_password2', Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultpass'], ['size' => 12, 'maxlength' => 32]),
    'UM_CREATE_USER_MAINGRP'       => cot_build_group($um_maingrp),
    'UM_CREATE_USER_GROUPS'        => cot_build_um_groupsms($um_defaultgrp, $usr['isadmin'], $um_maingrp),
    'UM_CREATE_USER_TEXT'          => cot_textarea('um_sign', Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultsign'], 1, 2, ['class' => $editor_class]),
]);

if (Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultpass'] != '') {
    $temp->assign('UM_CREATE_USER_HELPPASS', ($L['usradmintools_defaultpass_hint'] ?? $L['um_defaultpass'] ?? '') . Cot::$cfg['plugin']['usradmintools']['usradmintools_defaultpass'] . ' )');
}

// 9.3 Дополнительные ссылки и подписи
$temp->assign([
    'UM_CREATE_USER'          => $L['usradmintools_createuser'] ?? $L['um_createuser'] ?? 'Create user',
    'UM_YOURPROFILE'          => cot_url('admin', 'm=other&p=usradmintools&a=profile'),
    'UM_YOURPROFILE_TEXT'     => $L['usradmintools_yourprofile'] ?? $L['yourprofile'] ?? 'Your profile',
    'UM_SITECONFIG'           => cot_url('admin', 'm=config&n=edit&o=module&p=users'),
    'UM_SITECONFIG_TEXT'      => $L['usradmintools_site_config'] ?? $L['site_config'] ?? 'Site configuration',
    'UM_USER_RIGHTS'          => cot_url('admin', 'm=rightsbyitem&ic=users&io=a'),
    'UM_USER_RIGHTS_TEXT'     => $L['usradmintools_user_rights'] ?? $L['user_rights'] ?? 'User rights',
    'UM_EXTRA_FIELDS'         => cot_url('admin', 'm=extrafields&n=' . $db_users),
    'UM_EXTRA_FIELDS_TEXT'    => $L['usradmintools_extra_fields'] ?? $L['extra_fields'] ?? 'Extra fields',
    'UM_LIST_TITLE'           => $L['usradmintools_users_list'] ?? $L['users_list'] ?? 'User list',
    'UM_TOP_DELETE'           => $L['Delete'],
    'UM_TOP_ACCESS'           => $L['usradmintools_access_title'] ?? $L['access_title'] ?? 'TGA',
    'UM_TOP_ID'               => 'User ID',
]);

if (cot_module_active('pm')) {
    $temp->assign('UM_TOP_PM', 'PM');
}

// 9.4 Пагинация в шаблоне
$temp->assign([
    'UM_TOP_PAGNAV'   => $pagenav['main'],
    'UM_TOP_PAGEPREV' => $pagenav['prev'],
    'UM_TOP_PAGENEXT' => $pagenav['next'],
]);

// -----------------------------------------------------------------------------
// Секция 10: Вывод
// -----------------------------------------------------------------------------

$temp->parse('MAIN');
$pluginBody = $temp->text('MAIN');