<?php
/**
 * Market PRO Reviews plugin - Russian Language file
 *
 * Filename: marketreviews.ru.lang.php
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4 
 *
 * Placement: plugins/marketreviews/lang/marketreviews.ru.lang.php
 * Description: Languages Skin Strings - Пользовательский файл локализации темы для интерфейса на русском языке 
 * Created: 01 Feb 2026  
 * Updated: 08 Oct 2026 
 *
 * @package marketreviews
 * @version 1.0.1
 * @author webitprof
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL.');


// ========================
// ИНФОРМАЦИЯ О МОДУЛЕ (АДМИНКА)
// ========================
$L['info_name']  = 'Отзывы к товарам модуля Market PRO';
$L['info_desc']  = 'Плагин для добавления отзывов к товарам модуля Market PRO';
$L['info_notes'] = 'Подробнее об плагине: <a href="https://abuyfile.com/ru/market/cotonti/plugs/marketreviews" target="_blank">Market Reviews</a>.';

$L['marketreviews_title'] = 'Отзывы к товарам';
$L['marketreviews_desc'] = 'Оценки, отзывы и впечатления, пользователей и покупателей, к товарам маркетплейса <span class="fw-bold">"' . (Cot::$cfg['maintitle'] ?? '') . '"</span>, которыми участники сообщества воспользовались после приобретения.';

$L['marketreviews_all_reviews_page_metadescrtext'] = 'Оценки, отзывы и впечатления пользователей и покупателей о товарах маркетплейса "' . (Cot::$cfg['maintitle'] ?? '') . '", которыми участники сообщества воспользовались после приобретения.';

/**
 * Module Configuration
 */
$L['cfg_pageall'] = 'Отображать на странице карточки товара все отзывы';
$L['cfg_reviews_per_page'] = 'Количество отзывов на странице списка';


/**
 * Interface Labels
 */
$L['marketreviews_pageRatingValue'] = 'Рейтинг на основе отзывов';
$L['marketreviews_pageCountReviewsTotalValue'] = 'Oтзывов всего';
$L['marketreviews_pageCountStarsTotalValue'] = 'Звезд получено';
$L['marketreviews_pageAverageRatingValue'] = 'Средняя оценка';
$L['marketreviews_text'] = 'Текст отзыва';
$L['marketreviews_score'] = 'Оценка';
$L['marketreviews_review'] = 'Отзыв';
$L['marketreviews_review_to_product_item'] = 'Отзыв к товару';

$L['marketreviews_no_reviews'] = 'Отзывов пока нет';
$L['marketreviews_add_review'] = 'Добавить отзыв о товаре';
$L['marketreviews_edit_review'] = 'Редактировать отзыв';
$L['marketreviews_user'] = 'Пользователь';
$L['marketreviews_maintitle'] = 'Заголовок отзыва о товаре';
$L['marketreviews_all_reviews'] = 'Все отзывы о товарах';
$L['marketreviews_all_reviews_fieldmrkt_title'] = 'Все Отзывы к товарам';
$L['marketreviews_all_reviews_page_desc'] = 'Все оценки и отзывы пользователей к товарам на <span class="fw-bold">"' . (Cot::$cfg['maintitle'] ?? '') . '"</span>, которые были размещены участниками сообщества';

$L['marketreviews_all_users'] = 'Все пользователи';
$L['marketreviews_all_categories'] = 'Все категории';
$L['marketreviews_date'] = 'Дата размещения';
$L['marketreviews_author'] = 'Автор отзыва';
$L['marketreviews_author unknown'] = 'Неизвестный';
$L['marketreviews_page'] = 'Товар';
$L['marketreviews_categories'] = 'Категории';
$L['marketreviews_category'] = 'Категория';
$L['marketreviews_search'] = 'Поиск';
$L['marketreviews_search_reviews'] = 'Поиск отзывов';
$L['marketreviews_search_user'] = 'Поиск по пользователю';
$L['marketreviews_sort'] = 'Сортировка';
$L['marketreviews_mostrecent'] = 'Самые актуальные';
$L['marketreviews_dateasc'] = 'По дате (возрастание)';
$L['marketreviews_datedesc'] = 'По дате (убывание)';
$L['marketreviews_scoreasc'] = 'По рейтингу (возрастание)';
$L['marketreviews_scoredesc'] = 'По рейтингу (убывание)';
$L['marketreviews_last_index'] = 'Последние отзывы к товарам';
$L['marketreviews_view_all'] = 'Посмотреть все отзывы';

/**
 * Complaints Interface
 */
$L['marketreviews_submit_complaint'] = 'Пожаловаться';
$L['marketreviews_complaints'] = 'Жалобы на отзывы';
$L['marketreviews_complaint_already_submitted'] = 'Вы уже написали жалобу на этот отзыв. Администратор получил уведомление и примет решение по жалобе.';
$L['marketreviews_no_complaints'] = 'Нет жалоб';
$L['marketreviews_complaint_id'] = 'ID жалобы';
$L['marketreviews_complaint_text'] = 'Текст жалобы';
$L['marketreviews_complaint_user'] = 'Пожаловался';
$L['marketreviews_complaint_author'] = 'Автор жалобы';
$L['marketreviews_complaint_date'] = 'Дата жалобы';
$L['marketreviews_complaint_reason'] = 'Причина жалобы';
$L['marketreviews_file_complaint'] = 'Пожаловаться на отзыв';
$L['marketreviews_complaint_approve_url'] = 'Ссылка для одобрения жалобы';
$L['marketreviews_complaint_reject_url'] = 'Ссылка для отклонения жалобы';
$L['marketreviews_complaint_direct_url'] = 'Просмотреть жалобу';
$L['marketreviews_complaint_view_url'] = 'Ссылка на жалобу';

/**
 * Actions and Buttons
 */
$L['marketreviews_actions'] = 'Действия';
$L['marketreviews_approve'] = 'Одобрить';
$L['marketreviews_reject'] = 'Отклонить';
$L['marketreviews_submit'] = 'Отправить';
$L['Add'] = 'Добавить';
$L['Edit'] = 'Редактировать';
$L['Delete'] = 'Удалить';
$L['Close'] = 'Закрыть';
$L['Cancel'] = 'Отмена';
$L['marketreviews_Editing'] = 'Редактирование отзыва';
$L['marketreviews_Editing_Save'] = 'Сохранить изменения';
$L['marketreviews_delete_confirm'] = 'Подтверждение удаления';
$L['marketreviews_delete_confirm_message'] = 'Вы уверены, что хотите удалить этот отзыв?';

/**
 * Notifications
 */
$L['marketreviews_new_review'] = 'Новый отзыв';
$L['marketreviews_new_review_body'] = 'Добавлен новый отзыв';
$L['marketreviews_updated_review'] = 'Отзыв обновлён';
$L['marketreviews_updated_review_body'] = 'Отзыв был обновлён';
$L['marketreviews_deleted_review'] = 'Отзыв удалён';
$L['marketreviews_deleted_review_body'] = 'Отзыв был удалён';
$L['marketreviews_new_complaint'] = 'Новая жалоба';
$L['marketreviews_new_complaint_body'] = 'Поступила новая жалоба на отзыв';
$L['marketreviews_complaint_admin_url'] = 'Список жалоб';
$L['marketreviews_review_url'] = 'Ссылка на отзыв';
/**
 * Success Messages
 */
$L['marketreviews_success_added'] = 'Отзыв успешно добавлен';
$L['marketreviews_success_updated'] = 'Отзыв успешно отредактирован';
$L['marketreviews_success_deleted'] = 'Отзыв успешно удалён';
$L['marketreviews_complaint_submitted'] = 'Жалоба успешно отправлена';
$L['marketreviews_complaint_processed'] = 'Жалоба обработана';

/**
 * Error Messages
 */
$L['marketreviews_error_invalidpage'] = 'Указанная страница недействительна';
$L['marketreviews_error_invaliduser'] = 'Выбранный пользователь недействителен';
$L['marketreviews_error_nouserselected'] = 'Пользователь не выбран';
$L['marketreviews_error_exists'] = 'Отзыв уже создан';
$L['marketreviews_error_emptytext'] = 'Отзыв не может быть пустым';
$L['marketreviews_error_emptyscore'] = 'Укажите оценку';
$L['marketreviews_error_invalidreview'] = 'Недействительный отзыв';
$L['marketreviews_err_title'] = 'Заголовок обязателен';
$L['marketreviews_error_no_access'] = 'Доступ запрещён';
$L['marketreviews_no_access_category'] = 'Нет доступа к этой категории';
$L['marketreviews_error_empty_complaint_text'] = 'Текст жалобы не может быть пустым';
$L['marketreviews_error_complaint_exists'] = 'Вы уже подали жалобу на этот отзыв';

/**
 * Score Values and Titles
 */
$L['marketreviews_score_values'] = [1, 2, 3, 4, 5];
$L['marketreviews_score_titles'] = [
    '1 звезда (Крайне отрицательно)',
    '2 звезды (Плохо)',
    '3 звезды (Нейтрально)',
    '4 звезды (Хорошо)',
    '5 звезд (Отлично)'
];


$L['marketreviews_add_answer'] = 'Добавить ответ';
$L['marketreviews_editing_answer'] = 'Редактирование ответа';
$L['marketreviews_update_answer'] = 'Сохранить';
$L['marketreviews_submit_answer'] = 'Отправить ответ';
$L['marketreviews_answers'] = 'Ответы на отзыв';
$L['marketreviews_owner_answer'] = 'Ответил на отзыв';
$L['marketreviews_new_answer'] = 'Новый ответ на отзыв';
$L['marketreviews_your_answers_review'] = 'Вы можете написать ответ на отзыв';
$L['marketreviews_editing_your_answer'] = 'Редактирование текста вашего ответа на отзыв';
$L['marketreviews_text_answers'] = 'Текст вашего ответа на отзыв';
$L['marketreviews_new_answer_body'] = 'Добавлен новый ответ на отзыв:';
$L['marketreviews_error_answer_already_exists'] = 'Вы уже оставили ответ на этот отзыв';
$L['marketreviews_error_invalidanswer'] = 'Неверный ID ответа';
$L['marketreviews_success_answer_added'] = 'Ответ успешно добавлен';
$L['marketreviews_success_answer_updated'] = 'Ответ успешно обновлен';
$L['marketreviews_success_answer_deleted'] = 'Ответ успешно удален';
$L['marketreviews_delete_answer_confirm'] = 'Подтверждение удаления ответа';
$L['marketreviews_delete_answer_confirm_message'] = 'Вы уверены, что хотите удалить этот ответ?';

$L['marketreviews_add_question'] = 'Добавить вопрос';
$L['marketreviews_submit_question'] = 'Отправить вопрос';

$L['marketreviews_searchResetFilter'] = 'Сброс фильтра';
$L['marketreviews_searchStartSearch'] = 'Начать поиск';