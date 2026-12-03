<?php
/**
 * Market PRO Reviews plugin
 * Filename: marketreviews.functions.php
 * @package marketreviews
 * @version 1.0.0
 * @author webitprof
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL.');
require_once cot_incfile('forms');

global $db, $db_x, $db_marketreviews, $db_marketreviews_complaints;
global $cot_extrafields, $L, $db_market;
global $db_marketreviews_answers;
$db_marketreviews_answers = $db_x . 'marketreviews_answers';

cot::$db->registerTable('marketreviews_answers');
cot::$db->registerTable('marketreviews');
cot::$db->registerTable('marketreviews_complaints');

$db_marketreviews = $db_x . 'marketreviews';
$db_marketreviews_complaints = $db_x . 'marketreviews_complaints';
/**
 * Генерация звёзд для оценки страницы
 */
function cot_generate_stars_market($score)
{
    $score = (int)$score;
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        $stars .= $i <= $score ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
    }
    return $stars;
}



/**
 * Вывод "очков" статьи
 */
function cot_get_marketreview_scores($pageid)
{
    global $db_marketreviews, $db;
    $scores = [
        'total' => ['count' => 0, 'summ' => 0],
        'stars' => ['count' => 0, 'summ' => 0],
    ];
    $sql = $db->query("SELECT COUNT(item_score) AS cnt, item_score FROM $db_marketreviews WHERE item_pageid = ? 
        GROUP BY item_score ORDER BY item_score ASC", [$pageid]);
    while ($scr = $sql->fetch()) {
        $scr['item_score'] = (int)$scr['item_score'];
        $summ = $scr['cnt'] * $scr['item_score'];
        $scores[$scr['item_score']] = ['count' => $scr['cnt'], 'summ' => $summ];
        $scores['total']['count'] += $scr['cnt'];
        $scores['total']['summ'] += $summ;
        if ($scr['item_score'] >= 1 && $scr['item_score'] <= 5) {
            $scores['stars']['count'] += $scr['cnt'];
            $scores['stars']['summ'] += $summ;
        }
    }
    return $scores;
}
/**
 * Форма просмотра отзывов / добавление / редактирование отзыва
 */
function cot_marketreviews_list($pageid, $showall = false)
{
    global $db_marketreviews, $db_marketreviews_answers, $db_users, $db_market, $db, $L, $usr, $cfg, $sys;
    
    list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'marketreviews', 'RWA');
    if (!$usr['auth_read']) {
        return '';
    }

    $t1 = new XTemplate(cot_tplfile(['marketreviews', 'market'], 'plug'));
    require_once cot_langfile('marketreviews', 'plug');

    // Получаем информацию о странице для формирования корректного URL
    $fieldmrkt_info = $db->query("SELECT fieldmrkt_alias, fieldmrkt_cat FROM $db_market WHERE fieldmrkt_id = ?", [$pageid])->fetch();
    $url_params = !empty($fieldmrkt_info['fieldmrkt_alias']) ? ['c' => $fieldmrkt_info['fieldmrkt_cat'], 'al' => $fieldmrkt_info['fieldmrkt_alias']] : ['c' => $fieldmrkt_info['fieldmrkt_cat'], 'id' => $pageid];

    // Пагинация
    $per_page = (int)($cfg['plugin']['marketreviews']['reviews_per_page'] ?: 10); // Количество отзывов на страницу
    list($pg, $d, $durl) = cot_import_pagenav('d', $per_page); // Определяем текущую страницу пагинации
    $offset = $d; // Сдвиг для запроса к базе данных

    // Формируем базовый URL для текущей страницы статьи (с учетом пагинации)
    $base_url = cot_url('market', $url_params);  // Ссылка на текущую статью
    $base_url_with_page = $base_url . '&d='; // Дополняем базовый URL для пагинации

    // Выбираем все отзывы для текущей страницы с учетом пагинации
    $sql = $db->query("SELECT r.*, u.* FROM $db_marketreviews AS r 
        LEFT JOIN $db_users AS u ON u.user_id = r.item_userid 
        WHERE item_pageid = ? ORDER BY item_date ASC LIMIT ? OFFSET ?", [$pageid, $per_page, $offset]);

    $reviews_count = $sql->rowCount(); // Количество отзывов для текущей страницы
    $total_reviews = $db->query("SELECT COUNT(*) FROM $db_marketreviews WHERE item_pageid = ?", [$pageid])->fetchColumn(); // Общее количество отзывов
    $t1->assign('COT_REVIEWS_COUNT', $total_reviews); // Общее количество отзывов для пагинации

    // Выводим отзывы
    while ($item = $sql->fetch()) {
        // Если пользователь существует, используем его данные; иначе передаем emptyname
        $t1->assign(cot_generate_usertags($item, 'REVIEW_ROW_', 'Неизвестный'));
        $redirect = base64_encode(cot_url('market', array_merge($url_params, ['d' => $durl]), '', true));
        $edit_url = ($usr['isadmin'] || $usr['id'] == $item['item_userid']) ? 
            cot_url('plug', [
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
		$itemid = $item['item_id'];
        $existing_answer = $db->query("SELECT answer_id FROM $db_marketreviews_answers WHERE answer_userid = ? AND answer_reviewid = ?", [$usr['id'], $itemid])->fetch();
        $answer_url = ($usr['id'] > 0 && $usr['auth_write']) ? cot_url('plug', [
            'e' => 'marketreviews',
            'm' => 'answers',
            'itemid' => $itemid,
            'pageid' => $pageid,
            'answerid' => $existing_answer ? $existing_answer['answer_id'] : 0,
            'redirect' => base64_encode(cot_url('plug', ['e' => 'marketreviews', 'm' => 'main', 'itemid' => $itemid, 'pageid' => $pageid], '', true))
        ]) : '';
        $t1->assign([
            'REVIEW_ROW_ID' => $item['item_id'],
            'REVIEW_ROW_TEXT' => $item['item_text'],
            'REVIEW_ROW_TITLE' => $item['item_title'],
            'REVIEW_ROW_PAGEID' => $item['item_pageid'],
            'REVIEW_ROW_OWNERID' => $item['item_userid'],
            'REVIEW_ROW_OWNER' => cot_build_user($item['item_userid'], htmlspecialchars($item['user_name'] ?? 'Неизвестный')),
            'REVIEW_ROW_SCORE' => $item['item_score'],
            'REVIEW_ROW_STARS' => cot_generate_stars_market($item['item_score']),
            'REVIEW_ROW_DATE' => $item['item_date'],
            'REVIEW_ROW_DELETE_URL' => ($usr['isadmin'] || $usr['id'] == $item['item_userid']) ? 
                cot_url('plug', [
                    'e' => 'marketreviews',
                    'm' => 'delete',
                    'pageid' => $pageid,
                    'itemid' => $item['item_id'],
                    'redirect' => $redirect
                ]) : '',
            'REVIEW_ROW_EDIT_URL' => $edit_url,
            'REVIEW_ROW_URL' => $review_url,
            'REVIEW_ANSWER_URL' => $answer_url,
        ]);
 		$t1->assign('REVIEW_ROW_ANSWERS', cot_marketreviews_answers_list($item['item_id'], $pageid)); 
        
        $t1->parse('MAIN.REVIEWS_ROWS');
    }

    // Форма добавления отзыва
    if ($usr['auth_write'] && $usr['id'] > 0) {
        cot_display_messages($t1);

        $user_options = [];
        if ($usr['isadmin']) {
            $users_sql = $db->query("SELECT user_id, user_name FROM $db_users ORDER BY user_name ASC");
            while ($u = $users_sql->fetch()) {
                $user_options[$u['user_id']] = htmlspecialchars($u['user_name']);
            }
        }

        $reviews_count = $db->query("SELECT COUNT(*) FROM $db_marketreviews 
            WHERE item_userid = ? AND item_pageid = ?", [$usr['id'], $pageid])->fetchColumn();
        $usr['auth_write'] = ($reviews_count > 0) ? false : $usr['auth_write'];

        if ($usr['auth_write']) {
            $add_url = cot_url('plug', [
                'e' => 'marketreviews',
                'm' => 'add',
                'pageid' => $pageid,
                'redirect' => base64_encode($base_url_with_page . $d)
            ]);

            $t1->assign([
                'ADD_FORM_SEND' => $add_url,
                'ADD_FORM_TEXT' => cot_textarea('rtext', '', 5, 50, 'class="form-control"'),
                'ADD_FORM_TITLE' => cot_inputbox('text', 'rtitle', '', 'class="form-control" maxlength="255"'),
                'ADD_FORM_SCORE' => cot_radiobox(0, 'rscore', $L['marketreviews_score_values'], $L['marketreviews_score_titles'], 'class="form-control"'),
                'ADD_FORM_USERID' => $usr['isadmin'] ? cot_selectbox('', 'ruserid', array_keys($user_options), array_values($user_options), true, 'class="form-control"') : '',
                'ADD_FORM_DATE' => $usr['isadmin'] ? cot_selectbox_date($sys['now'], 'long', 'rdate', date('Y', $sys['now']), date('Y', $sys['now']) - 5, false, '', 'class="form-control d-inline-block w-auto"') : '',
            ]);

            $t1->parse('MAIN.ADD_FORM');
        }
    }

    // Пагинация
    $pagenav = cot_pagenav('market', $url_params, $d, $total_reviews, $per_page, 'd');
    $t1->assign(cot_generatePaginationTags($pagenav));

    $t1->parse('MAIN');
    return $t1->text('MAIN');
}

/**
 * Вывод последних отзывов
 */
function cot_marketreviews_last($count = 0)
{
    global $db_marketreviews, $db_users, $db_market, $db, $L, $usr, $cfg;
    list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'marketreviews', 'RWA');
    if (!$usr['auth_read']) return '';

    $t1 = new XTemplate(cot_tplfile(['marketreviews', 'last'], 'plug'));


    $limit = $count > 0 ? "LIMIT ?" : '';
    $sql_params = $count > 0 ? [$count] : [];
    $sql = $db->query(
        "SELECT r.*, u.*, p.fieldmrkt_title, p.fieldmrkt_alias, p.fieldmrkt_cat 
         FROM $db_marketreviews AS r 
         LEFT JOIN $db_users AS u ON u.user_id = r.item_userid 
         LEFT JOIN $db_market AS p ON p.fieldmrkt_id = r.item_pageid 
         ORDER BY item_date DESC $limit",
        $sql_params
    );

    $reviews_count = $sql->rowCount();
    $t1->assign('COT_REVIEWS_COUNT', $reviews_count);
    $t1->assign('REVIEWS_ROW_TRUE', true);
    $row_num = 0;
    while ($item = $sql->fetch()) {
		$pageid = $item['item_pageid'];
        $row_num++;
        $t1->assign(cot_generate_usertags($item, 'REVIEW_ROW_OWNER_', 'Неизвестный'));

        $url_params = !empty($item['fieldmrkt_alias'])
            ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']]
            : ['c' => $item['fieldmrkt_cat'], 'id' => $item['item_pageid']];
        $review_url = cot_url('plug', [
            'e' => 'marketreviews',
            'm' => 'main',
            'itemid' => $item['item_id'],
            'pageid' => $pageid
        ]);
        $t1->assign([
            'REVIEW_ROW_NUM' => $row_num, // <-- добавляем для шаблона карусели
            'REVIEW_ROW_IS_LAST' => ($row_num == $reviews_count) ? 1 : 0,
            'REVIEW_ROW_ID' => $item['item_id'],
            'REVIEW_ROW_TEXT' => $item['item_text'],
            'REVIEW_ROW_TITLE' => $item['item_title'],
            'REVIEW_ROW_PAGEID' => $item['item_pageid'],
            'REVIEW_ROW_MARKETTITLE' => htmlspecialchars($item['fieldmrkt_title']),
            'REVIEW_ROW_MARKETURL' => cot_url('market', $url_params, '', true),
            'REVIEW_ROW_SCORE' => $item['item_score'],
            'REVIEW_ROW_STARS' => cot_generate_stars_market($item['item_score']),
            'REVIEW_ROW_DATE' => $item['item_date'],
            'REVIEW_ROW_URL' => $review_url,
        ]);

        $t1->parse('MAIN.REVIEW_ROW');
    }

    $t1->parse('MAIN');
    return $t1->text('MAIN');
}

/**
 * Вывод последних отзывов с кастомными шаблонами
 * 
 * Примеры вызова из шаблона:
 * {PHP|cot_marketreviews_last_tpl(4)}
 * {PHP|cot_marketreviews_last_tpl(4, 'index')}
 * {PHP|cot_marketreviews_last_tpl(4, 'marketlist')}
 */
function cot_marketreviews_last_tpl($count = 0, $tplSuffix = '')
{
    global $db_marketreviews, $db_users, $db_market, $db, $L, $usr, $cfg;

    list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'marketreviews', 'RWA');
    if (!$usr['auth_read']) {
        return '';
    }

    // ==============================
    // Выбор шаблона по суффиксу
    // ==============================
    // marketreviews.last.tpl (по умолчанию)
    // marketreviews.last.index.tpl
    // marketreviews.last.marketlist.tpl
    if (!empty($tplSuffix)) {
        $tpl = ['marketreviews', 'last', $tplSuffix];
    } else {
        $tpl = ['marketreviews', 'last'];
    }

    $t1 = new XTemplate(cot_tplfile($tpl, 'plug'));

    require_once cot_langfile('marketreviews', 'plug');

    $limit = $count > 0 ? "LIMIT ?" : '';
    $sql_params = $count > 0 ? [$count] : [];

    $sql = $db->query("
        SELECT r.*, u.*, p.fieldmrkt_title, p.fieldmrkt_alias, p.fieldmrkt_cat 
        FROM $db_marketreviews AS r 
        LEFT JOIN $db_users AS u ON u.user_id = r.item_userid 
        LEFT JOIN $db_market AS p ON p.fieldmrkt_id = r.item_pageid 
        ORDER BY item_date DESC $limit
    ", $sql_params);

    $reviews_count = $sql->rowCount();
    $t1->assign('COT_REVIEWS_COUNT', $reviews_count);

    while ($item = $sql->fetch())
    {
        $t1->assign(cot_generate_usertags($item, 'REVIEW_ROW_OWNER_', 'Неизвестный'));

        $url_params = !empty($item['fieldmrkt_alias'])
            ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']]
            : ['c' => $item['fieldmrkt_cat'], 'id' => $item['item_pageid']];

        $t1->assign([
            'REVIEW_ROW_ID' => $item['item_id'],
            'REVIEW_ROW_TEXT' => $item['item_text'],
            'REVIEW_ROW_TITLE' => $item['item_title'],
            'REVIEW_ROW_PAGEID' => $item['item_pageid'],
            'REVIEW_ROW_MARKETTITLE' => htmlspecialchars($item['fieldmrkt_title']),
            'REVIEW_ROW_MARKETURL' => cot_url('market', $url_params, '', true),
            'REVIEW_ROW_SCORE' => $item['item_score'],
            'REVIEW_ROW_STARS' => cot_generate_stars_market($item['item_score']),
            'REVIEW_ROW_DATE' => $item['item_date'],
        ]);

        $t1->parse('MAIN.REVIEW_ROW');
    }

    $t1->parse('MAIN');
    return $t1->text('MAIN');
}


/**
 * Вывод последних отзывов с поддержкой responsive-шаблонов (Bootstrap 5.3)
 * пробывал конфигурировать, уже не помню что конкретно
 * Примеры:
 * {PHP|cot_marketreviews_last_tpl(4, 'listmarket')}
 *
 * Используемые шаблоны:
 *  - marketreviews.last.listmarket.mobile.tpl   (только мобильные)
 *  - marketreviews.last.listmarket.desktop.tpl  (ноутбуки и больше)
 */
function cot_marketreviews_last_responsive($count = 0, $tplBase = 'listmarket')
{
    global $db_marketreviews, $db_users, $db_market, $db, $L, $usr, $cfg;

    list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'marketreviews', 'RWA');
    if (!$usr['auth_read']) {
        return '';
    }

    require_once cot_langfile('marketreviews', 'plug');

    // --------------------------------------------------
    // Шаблоны:
    // marketreviews.last.{base}.mobile.tpl
    // marketreviews.last.{base}.desktop.tpl
    // --------------------------------------------------
    $tplMobile  = ['marketreviews', 'last', $tplBase, 'mobile'];
    $tplDesktop = ['marketreviews', 'last', $tplBase, 'desktop'];

    $tMobile  = new XTemplate(cot_tplfile($tplMobile, 'plug'));
    $tDesktop = new XTemplate(cot_tplfile($tplDesktop, 'plug'));

    $limit = $count > 0 ? "LIMIT ?" : '';
    $sql_params = $count > 0 ? [$count] : [];

    $sql = $db->query("
        SELECT r.*, u.*, p.fieldmrkt_title, p.fieldmrkt_alias, p.fieldmrkt_cat 
        FROM $db_marketreviews AS r 
        LEFT JOIN $db_users AS u ON u.user_id = r.item_userid 
        LEFT JOIN $db_market AS p ON p.fieldmrkt_id = r.item_pageid 
        ORDER BY item_date DESC $limit
    ", $sql_params);

    $reviews_count = $sql->rowCount();

    $tMobile->assign('COT_REVIEWS_COUNT', $reviews_count);
    $tDesktop->assign('COT_REVIEWS_COUNT', $reviews_count);

    while ($item = $sql->fetch())
    {
        $usertags = cot_generate_usertags($item, 'REVIEW_ROW_OWNER_', 'Неизвестный');

        $url_params = !empty($item['fieldmrkt_alias'])
            ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']]
            : ['c' => $item['fieldmrkt_cat'], 'id' => $item['item_pageid']];

        $row = [
            'REVIEW_ROW_ID' => $item['item_id'],
            'REVIEW_ROW_TEXT' => $item['item_text'],
            'REVIEW_ROW_TITLE' => $item['item_title'],
            'REVIEW_ROW_PAGEID' => $item['item_pageid'],
            'REVIEW_ROW_MARKETTITLE' => htmlspecialchars($item['fieldmrkt_title']),
            'REVIEW_ROW_MARKETURL' => cot_url('market', $url_params, '', true),
            'REVIEW_ROW_SCORE' => $item['item_score'],
            'REVIEW_ROW_STARS' => cot_generate_stars_market($item['item_score']),
            'REVIEW_ROW_DATE' => $item['item_date'],
        ];

        $tMobile->assign($usertags);
        $tMobile->assign($row);
        $tMobile->parse('MAIN.REVIEW_ROW');

        $tDesktop->assign($usertags);
        $tDesktop->assign($row);
        $tDesktop->parse('MAIN.REVIEW_ROW');
    }

    $tMobile->parse('MAIN');
    $tDesktop->parse('MAIN');

    // --------------------------------------------------
    // Bootstrap 5.3 responsive wrappers
    // --------------------------------------------------
    return
        '<div class="d-block d-lg-none">' . $tMobile->text('MAIN') . '</div>' .
        '<div class="d-none d-lg-block">' . $tDesktop->text('MAIN') . '</div>';
}



/**
 * Gets review counts for categories
 */
function cot_get_marketreviews_counts_by_categories()
{
    global $db, $db_marketreviews, $db_market;

    $counts = [];
    $res = $db->query("SELECT p.fieldmrkt_cat, COUNT(r.item_id) as review_count 
        FROM $db_market AS p 
        LEFT JOIN $db_marketreviews AS r ON r.item_pageid = p.fieldmrkt_id 
        GROUP BY p.fieldmrkt_cat");

    while ($row = $res->fetch()) {
        $counts[$row['fieldmrkt_cat']] = (int)$row['review_count'];
    }

    return $counts;
}


/**
 * Select categories for search form in marketreviews. Используется с Select2 (https://select2.org/)
 *
 * @param string $check Selected category code
 * @param string $name Input name
 * @param string $subcat Subcategory code to limit selection
 * @param bool $hideprivate Hide private categories
 * @return string
 */
function cot_marketreviews_selectcat($check, $name, $subcat = '', $hideprivate = true)
{
    global $structure, $cfg;

    // Загружаем структуру категорий страниц, если она не инициализирована
    if (!isset($structure['market']) || !is_array($structure['market'])) {
        require_once cot_incfile('market', 'module');
        $structure['market'] = cot_structure_build('market');
    }

    // Чёрный список категорий из конфигурации плагина
    $blacklist = explode(',', $cfg['plugin']['marketreviews']['blacklistcattree']);
    $blacklist = array_map('trim', $blacklist); // Удалим лишние пробелы

    // Проверяем, что структура не пуста, иначе инициализируем пустым массивом
    $structure['market'] = is_array($structure['market']) ? $structure['market'] : [];

    // Переменная для накопления всех option'ов
    $options = '';

    // Перебираем все категории в разделе 'market'
    foreach ($structure['market'] as $i => $x) {
        // Пропускаем категории из чёрного списка
        if (in_array($i, $blacklist)) {
            continue;
        }

        // Проверяем, разрешён ли просмотр категории (если нужно скрывать приватные)
        $display = $hideprivate ? cot_auth('market', $i, 'R') : true;

        // Если нужно фильтровать подкатегории, проверяем, входит ли текущая категория в фильтр
        if ($display && !empty($subcat) && isset($structure['market'][$subcat])) {
            // Формируем строку пути родительской категории с точкой на конце
            $mtch = $structure['market'][$subcat]['path'] . ".";
            // Длина этого пути
            $mtchlen = mb_strlen($mtch);
            // Проверяем, что путь текущей категории начинается с пути родителя или совпадает с ним
            $display = (mb_substr($x['path'], 0, $mtchlen) == $mtch || $i === $subcat);
        }

        // Если есть права на чтение категории, она не "all" и подходит по фильтру
        if (cot_auth('market', $i, 'R') && $i !== 'all' && $display) {
            // Считаем глубину категории — количество точек в пути
            $depth = substr_count($x['path'], '.');

            // Определяем, выбрана ли эта категория в данный момент
            $selected = ($i == $check) ? ' selected' : '';

            // Формируем тег option с value, data-depth и текстом
            $options .= '<option value="' . htmlspecialchars($i) . '" data-depth="' . $depth . '"' . $selected . '>' .
                        htmlspecialchars($x['title']) . '</option>';
        }
    }

    // Возвращаем полный select с классом Bootstrap
    return '<select name="' . htmlspecialchars($name) . '" class="form-select">' . $options . '</select>';
}
/**
 * Builds category tree for marketreviews with optimized recursive counts
 * Подсчёт товаров и отзывов выполняется один раз для всего дерева
 *
 * @param string       $parent   Parent category code, empty for root
 * @param string|array $selected Selected category code(s) for highlighting
 * @param int          $level    Current level in hierarchy
 * @param string       $template Template file to use (reserved)
 * @return string|bool Rendered HTML or false if no children
 */
function cot_marketreviews_build_structure_tree($parent = '', $selected = '', $level = 0, $template = '')
{
    global $structure, $cfg, $db, $cot_extrafields, $db_structure, $db_market, $db_marketreviews, $L;
	global $i18n4marketpro_notmain, $i18n4marketpro_locale, $i18n4marketpro_read, $db_i18n4marketpro_pages;

    static $market_counts = null;
    static $review_counts = null;
    static $initialized = false;

    $blacklist_cfg = $cfg['plugin']['marketreviews']['blacklistcattree'] ?? '';
    $blacklist = array_filter(array_map('trim', explode(',', $blacklist_cfg)));

    // ────────────────────────────────────────────────
    // Однократная инициализация подсчётов (static + один раз на выполнение)
    // ────────────────────────────────────────────────
    if (!$initialized)
    {
        $initialized = true;

        // 1. Прямое количество активных товаров по категориям
        $direct_market = $db->query("
            SELECT fieldmrkt_cat, COUNT(*) AS cnt
            FROM $db_market
            WHERE fieldmrkt_state = 0
            GROUP BY fieldmrkt_cat
        ")->fetchAll(PDO::FETCH_KEY_PAIR);

        // 2. Прямое количество отзывов по категориям (через товары)
        $direct_reviews = $db->query("
            SELECT m.fieldmrkt_cat, COUNT(r.item_id) AS cnt
            FROM $db_marketreviews r
            INNER JOIN $db_market m ON m.fieldmrkt_id = r.item_pageid
            WHERE m.fieldmrkt_state = 0
            GROUP BY m.fieldmrkt_cat
        ")->fetchAll(PDO::FETCH_KEY_PAIR);

        // 3. Рекурсивное накопление с мемоизацией
        $market_counts = [];
        $review_counts = [];

        $accumulate = function ($cat) use (
            &$accumulate,
            $structure,
            &$market_counts,
            &$review_counts,
            $direct_market,
            $direct_reviews,
            $blacklist
        ) {
            if (isset($market_counts[$cat])) {
                return;
            }

            $m = (int)($direct_market[$cat] ?? 0);
            $r = (int)($direct_reviews[$cat] ?? 0);

            if (!empty($structure['market'][$cat]['subcats']))
            {
                foreach ($structure['market'][$cat]['subcats'] as $sub)
                {
                    if (in_array($sub, $blacklist)) continue;
                    $accumulate($sub);
                    $m += $market_counts[$sub];
                    $r += $review_counts[$sub];
                }
            }

            $market_counts[$cat] = $m;
            $review_counts[$cat] = $r;
        };

        // Загружаем структуру, если ещё не загружена
        if (!isset($structure['market']) || !is_array($structure['market']))
        {
            require_once cot_incfile('market', 'module');
            $structure['market'] = cot_structure_build('market');
        }

        // Запускаем накопление со всех корневых категорий
        $root_cats = cot_structure_children('market', '');
        foreach ($root_cats as $cat)
        {
            if (empty($structure['market'][$cat]['path']) || 
                mb_substr_count($structure['market'][$cat]['path'], '.') === 0 && 
                !in_array($cat, $blacklist))
            {
                $accumulate($cat);
            }
        }

        // Общее количество по всему каталогу
        $market_counts[''] = array_sum($direct_market);
        $review_counts[''] = array_sum($direct_reviews);
    }

    // ────────────────────────────────────────────────
    // Построение дерева для текущего уровня
    // ────────────────────────────────────────────────

    $i18n4marketpro_enabled = $i18n4marketpro_read && ($parent === '' || cot_i18n4marketpro_enabled($parent));

    // Получаем дочерние категории
    if ($parent === '')
    {
        $children = [];
        $root_cats = cot_structure_children('market', '');
        foreach ($root_cats as $x)
        {
            if ((empty($structure['market'][$x]['path']) || 
                 mb_substr_count($structure['market'][$x]['path'], '.') === 0) && 
                !in_array($x, $blacklist))
            {
                $children[] = $x;
            }
        }
    }
    else
    {
        $children = !empty($structure['market'][$parent]['subcats'])
            ? array_filter($structure['market'][$parent]['subcats'], fn($c) => !in_array($c, $blacklist))
            : [];
    }

    if (empty($children) && $parent !== '')
    {
        return false;
    }

    $mskin = cot_tplfile(['marketreviews', 'tree', $template], 'plug');
    $t = new XTemplate($mskin);

    // Данные текущего уровня
    $title = $desc = $icon = '';
    $mcount = $rcount = 0;

    if ($parent === '')
    {
        $mcount = $market_counts[''] ?? 0;
        $rcount = $review_counts[''] ?? 0;
    }
    elseif (isset($structure['market'][$parent]))
    {
        $title  = $structure['market'][$parent]['title'];
        $desc   = $structure['market'][$parent]['desc'];
        $icon   = $structure['market'][$parent]['icon'];
        $mcount = $market_counts[$parent] ?? 0;
        $rcount = $review_counts[$parent] ?? 0;
    }

    $urlparams = ['e' => 'marketreviews', 'a' => 'list'];
    if ($parent !== '') $urlparams['c'] = $parent;

    $t->assign([
        'TITLE'         => htmlspecialchars($title),
        'DESC'          => $desc,
        'ICON'          => $icon,
        'HREF'          => cot_url('plug', $urlparams),
        'LEVEL'         => $level,
        'TOTAL_MARKET'  => $market_counts[''] ?? 0,
        'TOTAL_REVIEWS' => $review_counts[''] ?? 0,
        'MARKET_COUNT'  => $mcount,
        'REVIEW_COUNT'  => $rcount,
    ]);

    $jj = 0;
    $extp = cot_getextplugins('marketreviews.tree.loop');

    foreach ($children as $cat)
    {
        $jj++;

        $subcats = !empty($structure['market'][$cat]['subcats'])
            ? array_filter($structure['market'][$cat]['subcats'], fn($c) => !in_array($c, $blacklist))
            : [];

        $sub_m = $market_counts[$cat] ?? 0;
        $sub_r = $review_counts[$cat] ?? 0;

        $urlparams['c'] = $cat;

        $row_title = $structure['market'][$cat]['title'] ?? '';
        $row_desc  = $structure['market'][$cat]['desc']  ?? '';
        $row_icon  = $structure['market'][$cat]['icon']  ?? '';

        if ($i18n4marketpro_enabled && $i18n4marketpro_notmain)
        {
            $i18n4marketpro = cot_i18n4marketpro_get_cat($cat, $i18n4marketpro_locale);
            if ($i18n4marketpro)
            {
                $row_title = $i18n4marketpro['title'];
                $row_desc  = $i18n4marketpro['desc'];
                if (!$cfg['plugin']['i18n4marketpro']['omitmain'] || $i18n4marketpro_locale !== $cfg['defaultlang'])
                {
                    $urlparams['l'] = $i18n4marketpro_locale;
                }
            }
        }

        $t->assign([
            'ROW_ID'          => $cat,
            'ROW_TITLE'       => htmlspecialchars($row_title),
            'ROW_DESC'        => $row_desc,
            'ROW_ICON'        => $row_icon,
            'ROW_HREF'        => cot_url('plug', $urlparams),
            'ROW_MARKETCOUNT' => $sub_m,
            'ROW_REVIEWCOUNT' => $sub_r,
            'ROW_SELECTED'    => (is_array($selected) ? in_array($cat, $selected) : $cat == $selected) ? 1 : 0,
            'ROW_SUBCAT'      => !empty($subcats) ? cot_marketreviews_build_structure_tree($cat, $selected, $level + 1, $template) : '',
            'ROW_LEVEL'       => $level,
            'ROW_ODDEVEN'     => cot_build_oddeven($jj),
            'ROW_JJ'          => $jj,
        ]);

        // Экстраполя
        if (!empty($cot_extrafields[$db_structure]))
        {
            foreach ($cot_extrafields[$db_structure] as $exfld)
            {
                $uname = strtoupper($exfld['field_name']);
                $t->assign([
                    'ROW_' . $uname . '_TITLE' => $L['structure_' . $exfld['field_name'] . '_title'] ?? $exfld['field_description'],
                    'ROW_' . $uname            => cot_build_extrafields_data('structure', $exfld, $structure['market'][$cat][$exfld['field_name']]),
                    'ROW_' . $uname . '_VALUE' => $structure['market'][$cat][$exfld['field_name']],
                ]);
            }
        }

        // Хуки
        foreach ($extp as $pl)
        {
            include $pl;
        }

        $t->parse('MAIN.CATS');
    }

    $t->parse('MAIN');
    return $t->text('MAIN');
}
/**
 * Проверяет, есть ли у пользователя отзывы
 *
 * @param int $userid ID пользователя
 * @return bool True, если отзывы есть, иначе false
 */
function cot_marketreviews_user_has_reviews($userid)
{
    global $db, $db_marketreviews;
    $count = $db->query("SELECT COUNT(*) FROM $db_marketreviews WHERE item_userid = ?", [$userid])->fetchColumn();
    return $count > 0;
}

/**
 * Выводит отзывы пользователя
 *
 * @param int $userid ID пользователя
 * @return string HTML с отзывами
 */
function cot_marketreviews_user_reviews($userid)
{
    global $db, $db_marketreviews, $db_users, $db_market, $L, $usr, $cfg;

    list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'marketreviews', 'RWA');
    if (!$usr['auth_read']) {
        return '';
    }

    $t = new XTemplate(cot_tplfile(['marketreviews', 'userdetails'], 'plug'));

    // Пагинация
    $per_page = (int)($cfg['plugin']['marketreviews']['reviews_per_page'] ?: 10);
    list($pg, $d, $durl) = cot_import_pagenav('dreviews', $per_page);
    $offset = $d;

    // Базовый URL для пагинации
    $base_url = cot_url('users', ['m' => 'details', 'id' => $userid, 'u' => $usr['name'], 'tab' => 'marketreviews']);
    $base_url_with_page = $base_url . '&dreviews=';

    // Запрос отзывов пользователя с заголовком страницы
    $sql = $db->query("SELECT r.*, u.*, p.fieldmrkt_alias, p.fieldmrkt_cat, p.fieldmrkt_title 
        FROM $db_marketreviews AS r 
        LEFT JOIN $db_users AS u ON u.user_id = r.item_userid 
        LEFT JOIN $db_market AS p ON p.fieldmrkt_id = r.item_pageid 
        WHERE r.item_userid = ? 
        ORDER BY r.item_date ASC LIMIT ? OFFSET ?", [$userid, $per_page, $offset]);

    $total_reviews = $db->query("SELECT COUNT(*) FROM $db_marketreviews WHERE item_userid = ?", [$userid])->fetchColumn();
    $t->assign('COT_REVIEWS_COUNT', $total_reviews);

    // Вывод отзывов
    while ($item = $sql->fetch()) {
        $pageid = $item['item_pageid'];
        $url_params = !empty($item['fieldmrkt_alias']) ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']] : ['c' => $item['fieldmrkt_cat'], 'id' => $pageid];
        $fieldmrkt_url = cot_url('market', $url_params);

        $t->assign(cot_generate_usertags($item, 'REVIEW_ROW_', 'Неизвестный'));
        $redirect = base64_encode($base_url_with_page . $durl);
        $edit_url = ($usr['isadmin'] || $usr['id'] == $item['item_userid']) ? 
            cot_url('plug', [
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
        $delete_url = ($usr['isadmin'] || $usr['id'] == $item['item_userid']) ? 
            cot_url('plug', [
                'e' => 'marketreviews',
                'm' => 'delete',
                'pageid' => $pageid,
                'itemid' => $item['item_id'],
                'redirect' => $redirect
            ]) : '';
        $delete_confirm_url = $delete_url ? cot_confirm_url($delete_url, 'marketreviews') : '';

        $t->assign([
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
            'REVIEW_ROW_MARKETURL' => $fieldmrkt_url,
            'REVIEW_ROW_MARKETTITLE' => htmlspecialchars($item['fieldmrkt_title'] ?? 'Без названия')
        ]);

        $t->parse('MAIN.REVIEWS_ROWS');
    }

    // Пагинация
    $pagenav = cot_pagenav('users', ['m' => 'details', 'id' => $userid, 'u' => $usr['name'], 'tab' => 'marketreviews'], $d, $total_reviews, $per_page, 'dreviews');
    $t->assign(cot_generatePaginationTags($pagenav));

    $t->parse('MAIN');
    return $t->text('MAIN');
}
/**
 * Функция для получения списка ответов на отзыв
 * @param int $reviewid ID отзыва
 * @param int $pageid ID страницы (для ссылок)
 * @return string HTML с ответами
 */
function cot_marketreviews_answers_list($reviewid, $pageid = 0)
{
    global $db_marketreviews_answers, $db_users, $db, $L, $usr, $cfg, $sys;

    $t2 = new XTemplate(cot_tplfile(['marketreviews', 'answers.list'], 'plug')); // Создайте отдельный шаблон, если нужно

    $sql = $db->query("SELECT a.*, u.* FROM $db_marketreviews_answers AS a
        LEFT JOIN $db_users AS u ON u.user_id = a.answer_userid
        WHERE answer_reviewid = ? ORDER BY answer_date ASC", [$reviewid]);

    $answers_count = $sql->rowCount();

    if ($answers_count == 0) {
        return ''; // Нет ответов
    }

    while ($answer = $sql->fetch()) {
        $t2->assign(cot_generate_usertags($answer, 'ANSWER_ROW_', 'Неизвестный'));
        $redirect = base64_encode(cot_url('plug', ['e' => 'marketreviews', 'm' => 'main', 'itemid' => $reviewid, 'pageid' => $pageid], '', true));
        $edit_url = ($usr['isadmin'] || $usr['id'] == $answer['answer_userid']) ?
            cot_url('plug', [
                'e' => 'marketreviews',
                'm' => 'answers',
                'itemid' => $reviewid,
                'answerid' => $answer['answer_id'],
                'pageid' => $pageid,
                'redirect' => $redirect
            ]) : '';
        $delete_url = ($usr['isadmin'] || $usr['id'] == $answer['answer_userid']) ?
            cot_url('plug', [
                'e' => 'marketreviews',
                'm' => 'answers',
                'itemid' => $reviewid,
                'answerid' => $answer['answer_id'],
                'pageid' => $pageid,
                'action' => 'delete',
                'redirect' => $redirect
            ]) : '';

        $t2->assign([
            'ANSWER_ROW_ID' => $answer['answer_id'],
            //'ANSWER_ROW_TEXT' => htmlspecialchars($answer['answer_text']),
			'ANSWER_ROW_TEXT' => nl2br(htmlspecialchars($answer['answer_text'], ENT_QUOTES, 'UTF-8')),
            'ANSWER_ROW_DATE' => cot_date('datetime_medium', $answer['answer_date']),
            'ANSWER_ROW_AUTHOR' => cot_build_user($answer['answer_userid'], htmlspecialchars($answer['user_name'] ?? 'Неизвестный')),
            'ANSWER_ROW_AUTHOR_URL' => cot_url('users', ['m' => 'details', 'id' => $answer['answer_userid']]),
            'ANSWER_ROW_EDIT_URL' => $edit_url,
            'ANSWER_ROW_DELETE_URL' => $delete_url,
        ]);

        $t2->parse('MAIN.ANSWERS_ROWS');
		$t2->assign('ANSWER_REVIEW_ID', $reviewid);
		$t2->assign('ANSWERS_COUNT', $answers_count);
    }

    $t2->parse('MAIN');
    return $t2->text('MAIN');
}
/**
 * Получить количество ответов на отзыв
 * @param int $reviewid ID отзыва
 * @return int Количество ответов
 */
function cot_marketreviews_answers_count($reviewid)
{
    global $db, $db_marketreviews_answers;

    $reviewid = (int)$reviewid;
    if ($reviewid <= 0) {
        return 0;
    }

    return (int) $db->query(
        "SELECT COUNT(*) FROM $db_marketreviews_answers WHERE answer_reviewid = ?",
        [$reviewid]
    )->fetchColumn();
}
