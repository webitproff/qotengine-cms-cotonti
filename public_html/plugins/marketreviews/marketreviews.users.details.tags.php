<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=users.details.tags 
 * Tags=users.details.tpl:{USERS_DETAILS_MARKETREVIEWS_COUNT}, {USERS_DETAILS_MARKETREVIEWS_URL}, {USERS_DETAILS_MARKETREVIEWS_TAB}; users.details.contractor.tpl:{USERS_DETAILS_MARKETREVIEWS_COUNT}, {USERS_DETAILS_MARKETREVIEWS_URL}, {USERS_DETAILS_MARKETREVIEWS_TAB}
 * [END_COT_EXT]
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketreviews', 'plug');

global $structure, $db, $db_marketreviews, $db_users, $db_market, $cfg, $usr, $L;

// Проверка, есть ли $urr
if (empty($urr['user_id'])) {
    return;
}

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'marketreviews', 'RWA');

$tab = cot_import('tab', 'G', 'ALP');
$category = ($tab == 'marketreviews') ? cot_import('cat', 'G', 'TXT') : '';
list($pg, $d, $durl) = cot_import_pagenav('dreviews', $cfg['plugin']['marketreviews']['reviews_per_page']);

$t1 = new XTemplate(cot_tplfile(['marketreviews', 'userdetails'], 'plug'));

$where = [];
$order = [];

/* if ($usr['id'] == 0 || ($usr['id'] != $urr['user_id'] && !$usr['isadmin'])) {
    $where['state'] = "r.item_state=0";
} */

if ($category) {
    $where['cat'] = 'p.fieldmrkt_cat=' . $db->quote($category);
}

$where['owner'] = "r.item_userid=" . (int)$urr['user_id'];
$order['date'] = "r.item_date DESC";

// Для подсчета категорий удалим фильтр категории
$wherecount = $where;
unset($wherecount['cat']);

foreach (cot_getextplugins('marketreviews.userdetails.query') as $pl) {
    include $pl;
}

$where = ($where) ? 'WHERE ' . implode(' AND ', $where) : '';
$wherecount = ($wherecount) ? 'WHERE ' . implode(' AND ', $wherecount) : '';
$order = ($order) ? 'ORDER BY ' . implode(', ', $order) : '';

// Чёрный список категорий
$blacklist = array_map('trim', explode(',', $cfg['plugin']['marketreviews']['blacklistcattree'] ?? ''));

// Получаем список всех категорий с количеством отзывов
$sql_reviews_count_cat = $db->query("
    SELECT p.fieldmrkt_cat, COUNT(*) as cat_count
    FROM $db_marketreviews AS r
    INNER JOIN $db_market AS p ON p.fieldmrkt_id = r.item_pageid
    $wherecount
    GROUP BY p.fieldmrkt_cat
    HAVING cat_count > 0
")->fetchAll();

$categories = [];
foreach ($sql_reviews_count_cat as $row) {
    if (empty($row['fieldmrkt_cat']) || in_array($row['fieldmrkt_cat'], $blacklist)) {
        continue;
    }
    $categories[$row['fieldmrkt_cat']] = $row['cat_count'];
}

// Вывод списка категорий
foreach ($categories as $cat_code => $cat_count) {
    $cat_title = $structure['market'][$cat_code]['title'] ?? $cat_code;
    $t1->assign([
        "REVIEW_CAT_ROW_TITLE" => htmlspecialchars($cat_title),
        "REVIEW_CAT_ROW_ICON" => $structure['market'][$cat_code]['icon'] ?? '',
        "REVIEW_CAT_ROW_URL" => cot_url('users', [
            'm' => 'details',
            'id' => $urr['user_id'],
            'u' => $urr['user_name'],
            'tab' => 'marketreviews',
            'cat' => $cat_code
        ]),
        "REVIEW_CAT_ROW_COUNT_REVIEWS" => $cat_count,
        "REVIEW_CAT_ROW_SELECT" => ($category === $cat_code) ? 'active' : ''
    ]);
    $t1->parse("MAIN.CAT_ROW");
}

// Общее число отзывов
$reviews_count_all = $db->query("
    SELECT COUNT(*) FROM $db_marketreviews AS r
    INNER JOIN $db_market AS p ON p.fieldmrkt_id = r.item_pageid
    $wherecount
")->fetchColumn();

// Список отзывов
$sqllist = $db->query("
    SELECT r.*, u.*, p.fieldmrkt_alias, p.fieldmrkt_cat, p.fieldmrkt_title
    FROM $db_marketreviews AS r
    LEFT JOIN $db_users AS u ON u.user_id = r.item_userid
    LEFT JOIN $db_market AS p ON p.fieldmrkt_id = r.item_pageid
    $where $order
    LIMIT $d, " . (int)$cfg['plugin']['marketreviews']['reviews_per_page']
);

$sqllist_rowset = $sqllist->fetchAll();

$reviews_count = $reviews_count_all;

$opt_array = [
    'm' => 'details',
    'id' => $urr['user_id'],
    'u' => $urr['user_name'],
    'tab' => 'marketreviews'
];

if ($category && isset($categories[$category])) {
    $reviews_count = $categories[$category];
    $opt_array['cat'] = $category;
}

// Навигация
$pagenav = cot_pagenav('users', $opt_array, $d, $reviews_count, $cfg['plugin']['marketreviews']['reviews_per_page'], 'dreviews');

$t1->assign([
    "PAGENAV_PAGES" => $pagenav['main'],
    "PAGENAV_PREV" => $pagenav['prev'],
    "PAGENAV_NEXT" => $pagenav['next'],
    "PAGENAV_COUNT" => $reviews_count,
    "COT_REVIEWS_COUNT" => $reviews_count_all,
]);

// Отображение отзывов
foreach ($sqllist_rowset as $item) {
    $pageid = $item['item_pageid'];
    $url_params = !empty($item['fieldmrkt_alias'])
        ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']]
        : ['c' => $item['fieldmrkt_cat'], 'id' => $pageid];
    $page_url = cot_url('market', $url_params);
    $fieldmrkt_cat_url = cot_url('market', ['c' => $item['fieldmrkt_cat']]);

    $t1->assign(cot_generate_usertags($item, 'REVIEW_ROW_', 'Неизвестный'));

    $redirect = base64_encode(cot_url('users', array_merge($opt_array, ['dreviews' => $durl]), '', true));
    $edit_url = ($usr['isadmin'] || $usr['id'] == $item['item_userid']) ? cot_url('plug', [
        'e' => 'marketreviews',
        'm' => 'edit',
        'pageid' => $pageid,
        'itemid' => $item['item_id'],
        'redirect' => $redirect
    ]) : '';

    $review_url = cot_url('plug', [
        'e' => 'marketreviews',
        'm' => 'main',
        'itemid' => $item['item_id'],
        'pageid' => $pageid
    ]);

    $delete_url = ($usr['isadmin'] || $usr['id'] == $item['item_userid']) ? cot_url('plug', [
        'e' => 'marketreviews',
        'm' => 'delete',
        'pageid' => $pageid,
        'itemid' => $item['item_id'],
        'redirect' => $redirect
    ]) : '';
    $delete_confirm_url = $delete_url ? cot_confirm_url($delete_url, 'marketreviews') : '';

    $cat_title = $structure['market'][$item['fieldmrkt_cat']]['title'] ?? $item['fieldmrkt_cat'];

    $t1->assign([
        'REVIEW_ROW_ID' => $item['item_id'],
        'REVIEW_ROW_TEXT' => $item['item_text'],
        'REVIEW_ROW_TITLE' => $item['item_title'],
        'REVIEW_ROW_PAGEID' => $pageid,
        'REVIEW_ROW_OWNERID' => $item['item_userid'],
        'REVIEW_ROW_OWNER' => cot_build_user($item['item_userid'], htmlspecialchars($item['user_name'] ?? 'Неизвестный')),
        'REVIEW_ROW_SCORE' => $item['item_score'],
        'REVIEW_ROW_STARS' => cot_generate_stars_market($item['item_score']),
        'REVIEW_ROW_DATE' => $item['item_date'],
        'REVIEW_ROW_DELETE_URL' => $delete_confirm_url,
        'REVIEW_ROW_EDIT_URL' => $edit_url,
        'REVIEW_ROW_URL' => $review_url,
        'REVIEW_ROW_MARKETURL' => $page_url,
        'REVIEW_ROW_MARKETTITLE' => htmlspecialchars($item['fieldmrkt_title'] ?? 'Без названия'),
        'REVIEW_ROW_MARKETCAT' => htmlspecialchars($cat_title),
        'REVIEW_ROW_MARKETCAT_URL' => $fieldmrkt_cat_url
    ]);
    $t1->parse('MAIN.REVIEWS_ROWS');
}

foreach (cot_getextplugins('marketreviews.userdetails.loop') as $pl) {
    include $pl;
}

$t1->parse("MAIN");

$t->assign([
    "USERS_DETAILS_MARKETREVIEWS_COUNT" => $reviews_count_all,
    "USERS_DETAILS_MARKETREVIEWS_URL" => cot_url('users', 'm=details&id=' . $urr['user_id'] . '&u=' . $urr['user_name'] . '&tab=marketreviews'),
    "USERS_DETAILS_MARKETREVIEWS_TAB" => $t1->text("MAIN")
]);
