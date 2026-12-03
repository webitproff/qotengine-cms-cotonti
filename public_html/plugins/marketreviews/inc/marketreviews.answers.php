<?php
/**
 * Market PRO Reviews plugin - Answers mode
 * Description: Handles adding, updating, and deleting answers to reviews via a separate page
 * Filename: inc/marketreviews.answers.php
 * @package marketreviews
 * @version 1.0.0
 * @author webitprof (adapted for answers functionality)
 * @copyright Copyright (c) 2025
 * @license BSD
 */
defined('COT_CODE') && defined('COT_PLUG') or die('Wrong URL');
require_once cot_langfile('marketreviews', 'plug');
require_once cot_incfile('marketreviews', 'plug');
require_once cot_incfile('forms');
require_once cot_incfile('users', 'module');
list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'marketreviews', 'RWA');
cot_block($usr['auth_write']);
// Загружаем разный шаблон в зависимости от режима (добавление или редактирование)
$is_edit = false; // Инициализация переменной перед проверкой
$item = []; // Инициализация для избежания ошибок
$answerid = cot_import('answerid', 'G', 'INT');
if ($answerid > 0) {
    $is_edit = true;
}
$t = new XTemplate(cot_tplfile(['marketreviews', $is_edit ? 'answers.edit' : 'answers.add'], 'plug'));
$reviewid = cot_import('itemid', 'G', 'INT'); // ID отзыва (review)
$pageid = cot_import('pageid', 'G', 'INT'); // ID страницы товара (для редиректа)
$redirect = cot_import('redirect', 'G', 'TXT');
$action = cot_import('action', 'G', 'ALP'); // Действие: delete для удаления
$mode = cot_import('m', 'G', 'ALP');
// Получаем информацию о странице товара для редиректа
$page_info = $db->query("SELECT fieldmrkt_alias, fieldmrkt_cat, fieldmrkt_title FROM $db_market WHERE fieldmrkt_id = ?", [$pageid])->fetch();
if (!$page_info) {
    cot_die_message(404, TRUE);
}
$default_url_params = !empty($page_info['fieldmrkt_alias']) ? ['c' => $page_info['fieldmrkt_cat'], 'al' => $page_info['fieldmrkt_alias']] : ['c' => $page_info['fieldmrkt_cat'], 'id' => $pageid];
$base_url = cot_url('market', $default_url_params, '', true);
// Получаем информацию об отзыве для проверки
$review_info = $db->query("SELECT item_id, item_userid FROM $db_marketreviews WHERE item_id = ? AND item_pageid = ?", [$reviewid, $pageid])->fetch();
if (!$review_info) {
    cot_error('marketreviews_error_invalidreview');
    cot_redirect($base_url);
}
// Загружаем полные данные отзыва для отображения в шаблоне
$sql = $db->query("SELECT r.*, u.* FROM $db_marketreviews AS r
    LEFT JOIN $db_users AS u ON u.user_id = r.item_userid
    WHERE r.item_id = ? AND r.item_pageid = ? LIMIT 1", [$reviewid, $pageid]);
$review_item = $sql->fetch();
$reviewer_name = $review_item['user_name'] ?: $L['marketreviews_author unknown'];
$stars = cot_generate_stars_market($review_item['item_score']);
$is_own_review = ($review_item['item_userid'] == $usr['id']);
// Обработка удаления (только для редактирования)
if ($action == 'delete' && $answerid > 0) {
    $sql = $db->query("SELECT * FROM $db_marketreviews_answers WHERE answer_id = ? AND answer_reviewid = ? LIMIT 1", [$answerid, $reviewid]);
    if ($sql->rowCount() == 0) {
        cot_error('marketreviews_error_invalidanswer');
    } else {
        $item = $sql->fetch();
        cot_block($usr['isadmin'] || $usr['id'] == $item['answer_userid']); // Только автор или админ может удалять
        $db->delete($db_marketreviews_answers, "answer_id = ?", [$answerid]);
        cot_message('marketreviews_success_answer_deleted');
    }
    $redirect_url = empty($redirect) ? $base_url : base64_decode($redirect);
    cot_redirect($redirect_url);
}
// Проверяем, существует ли ответ (если режим редактирования)
if ($is_edit) {
    $sql = $db->query("SELECT * FROM $db_marketreviews_answers WHERE answer_id = ? AND answer_reviewid = ? LIMIT 1", [$answerid, $reviewid]);
    if ($sql->rowCount() == 0) {
        cot_error('marketreviews_error_invalidanswer');
        cot_redirect($base_url);
    }
    $item = $sql->fetch();
    cot_block($usr['isadmin'] || $usr['id'] == $item['answer_userid']); // Только автор или админ может редактировать
} else {
    // Проверяем, есть ли уже ответ от этого пользователя на этот отзыв
    $existing_answer = $db->query("SELECT COUNT(*) FROM $db_marketreviews_answers WHERE answer_userid = ? AND answer_reviewid = ?", [$usr['id'], $reviewid])->fetchColumn();
    if ($existing_answer > 0) {
        cot_error('marketreviews_error_answer_already_exists');
        cot_redirect($base_url);
    }
}
// Обработка формы (POST) для добавления/обновления
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    cot_shield_protect();
    $ranswer['answer_text'] = cot_import('rtext', 'P', 'TXT');
    if ($usr['isadmin']) {
        $selected_userid = cot_import('ruserid', 'P', 'INT');
        if ($selected_userid > 0) {
            $user_exists = $db->query("SELECT user_id FROM $db_users WHERE user_id = ?", [$selected_userid])->fetch();
            if (!$user_exists) {
                cot_check(true, 'marketreviews_error_invaliduser');
            } else {
                $ranswer['answer_userid'] = $selected_userid;
            }
        }
        $rdate = cot_import_date('rdate', true);
        if ($rdate !== false && $rdate > 0) {
            $ranswer['answer_date'] = (int)$rdate;
        }
    }
    cot_check(empty($ranswer['answer_text']), 'marketreviews_error_emptytext');
    if (!cot_error_found()) {
        if ($is_edit) {
            $db->update($db_marketreviews_answers, $ranswer, "answer_id = ? AND answer_reviewid = ?", [$answerid, $reviewid]);
            cot_message('marketreviews_success_answer_updated');
        } else {
            $ranswer['answer_reviewid'] = $reviewid;
            $ranswer['answer_userid'] = !empty($ranswer['answer_userid']) ? $ranswer['answer_userid'] : $usr['id'];
            $ranswer['answer_date'] = !empty($ranswer['answer_date']) ? $ranswer['answer_date'] : (int)$sys['now'];
            $db->insert($db_marketreviews_answers, $ranswer);
            cot_message('marketreviews_success_answer_added');
        }
        // Отправка уведомлений
        $answerer = $db->query("SELECT user_name FROM $db_users WHERE user_id = ?", [$ranswer['answer_userid']])->fetch();
        $answerer_name = $answerer['user_name'] ?: 'Неизвестный';
        $review_title = $db->query("SELECT item_title FROM $db_marketreviews WHERE item_id = ?", [$reviewid])->fetchColumn();
        $subject = $L['marketreviews_new_answer'] . ": " . htmlspecialchars($review_title);
        $body = $L['marketreviews_new_answer_body'] . "\n\n";
        $body .= $L['marketreviews_text'] . ": " . htmlspecialchars($ranswer['answer_text']) . "\n";
        $body .= $L['marketreviews_author'] . ": {$answerer_name}\n";
        $body .= $L['marketreviews_review'] . ": {$review_title} (" . $cfg['mainurl'] . '/' . cot_url('plug', ['e' => 'marketreviews', 'm' => 'main', 'itemid' => $reviewid, 'pageid' => $pageid], '', true) . ")\n";
        $body .= $L['marketreviews_page'] . ": {$page_info['fieldmrkt_title']} (" . $cfg['mainurl'] . '/' . $base_url . ")\n";
        $body .= $L['marketreviews_date'] . ": " . cot_date('datetime_full', $ranswer['answer_date']) . "\n";
        $superadmins = $db->query("SELECT user_email FROM $db_users WHERE user_maingrp = 5")->fetchAll();
        foreach ($superadmins as $admin) {
            if (!empty($admin['user_email'])) {
                cot_mail($admin['user_email'], $subject, $body);
            }
        }
        $redirect_url = empty($redirect) ? $base_url : base64_decode($redirect);
        cot_redirect($redirect_url);
    }
}
// Режим отображения формы (add или edit)
$user_options = [];
if ($usr['isadmin']) {
    $users_sql = $db->query("SELECT user_id, user_name FROM $db_users ORDER BY user_name ASC");
    while ($u = $users_sql->fetch()) {
        $user_options[$u['user_id']] = htmlspecialchars($u['user_name']);
    }
}
$date_value = !empty($item['answer_date']) ? (int)$item['answer_date'] : (int)$sys['now'];
// URL для удаления (только для редактирования)
$delete_url = '';
if ($is_edit) {
    $delete_url = cot_url('plug', [
        'e' => 'marketreviews',
        'm' => 'answers',
        'itemid' => $reviewid,
        'pageid' => $pageid,
        'answerid' => $answerid,
        'action' => 'delete',
        'redirect' => $redirect
    ]);
}
$t->assign([
    'ANSWERS_FORM_ID' => $answerid ?: 'new',
    'ANSWERS_FORM_SEND' => cot_url('plug', ['e' => 'marketreviews', 'm' => 'answers', 'itemid' => $reviewid, 'pageid' => $pageid, 'answerid' => $answerid, 'redirect' => $redirect]),
    'ANSWERS_FORM_TEXT' => cot_textarea('rtext', $item['answer_text'] ?? '', 5, 50, ['class' => 'form-control', 'required' => 'required']),
    'ANSWERS_FORM_USERID' => $usr['isadmin'] ? cot_selectbox($item['answer_userid'] ?? $usr['id'], 'ruserid', array_keys($user_options), array_values($user_options), true, ['class' => 'form-control']) : '',
    'ANSWERS_FORM_DATE' => $usr['isadmin'] ? cot_selectbox_date($date_value, 'long', 'rdate', date('Y', $sys['now']), date('Y', $sys['now']) - 5, false, '', ['class' => 'form-control d-inline-block w-auto']) : '',
    'ANSWERS_FORM_BACK_URL' => $redirect ? base64_decode($redirect) : $base_url,
    'ANSWERS_FORM_DELETE_URL' => $delete_url,
    'REVIEW_ID' => $review_item['item_id'],
    'REVIEW_TITLE' => htmlspecialchars($review_item['item_title']),
    'REVIEW_TEXT' => htmlspecialchars($review_item['item_text']),
    'REVIEW_SCORE' => $review_item['item_score'],
    'REVIEW_STARS' => $stars,
    'REVIEW_AUTHOR' => htmlspecialchars($reviewer_name),
    'REVIEW_DATE' => cot_date('datetime_medium', $review_item['item_date']),
    'REVIEW_MARKETURL' => $base_url,
    'REVIEW_MARKETTITLE' => htmlspecialchars($page_info['fieldmrkt_title']),
    'REVIEW_AUTHOR_URL' => cot_url('users', ['m' => 'details', 'id' => $review_item['item_userid']]),
    'REVIEW_IS_OWN_REVIEW' => $is_own_review,
]);
cot_display_messages($t);