<?php
/**
 * Market PRO Reviews plugin - Ukrainian Language file
 *
 * Filename: marketreviews.ua.lang.php
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4 
 *
 * Placement: plugins/marketreviews/lang/marketreviews.ua.lang.php
 * Description: Languages Skin Strings - Користувацький файл локалізації теми для інтерфейсу українською мовою 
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
// ІНФОРМАЦІЯ ПРО МОДУЛЬ (АДМІНКА)
// ========================
$L['info_name']  = 'Відгуки до товарів модуля Market PRO';
$L['info_desc']  = 'Плагін для додавання відгуків до товарів модуля Market PRO';
$L['info_notes'] = 'Детальніше про плагін: <a href="https://abuyfile.com/ru/market/cotonti/plugs/marketreviews" target="_blank">Market Reviews</a>.';

$L['marketreviews_title'] = 'Відгуки до товарів';
$L['marketreviews_desc'] = 'Оцінки, відгуки та враження користувачів і покупців про товари маркетплейсу <span class="fw-bold">"' . Cot::$cfg['maintitle'] . '"</span>, якими учасники спільноти скористалися після придбання.';

$L['marketreviews_all_reviews_page_metadescrtext'] = 'Оцінки, відгуки та враження користувачів і покупців про товари маркетплейсу "' . Cot::$cfg['maintitle'] . '", якими учасники спільноти скористалися після придбання.';



/**
 * Module Configuration
 */
$L['cfg_pageall'] = 'Відображати на сторінці картки товару всі відгуки';
$L['cfg_reviews_per_page'] = 'Кількість відгуків на сторінці списку';


/**
 * Interface Labels
 */
$L['marketreviews_pageRatingValue'] = 'Рейтинг на основі відгуків';
$L['marketreviews_pageCountReviewsTotalValue'] = 'Відгуків всього';
$L['marketreviews_pageCountStarsTotalValue'] = 'Зірок отримано';
$L['marketreviews_pageAverageRatingValue'] = 'Середня оцінка';
$L['marketreviews_text'] = 'Текст відгуку';
$L['marketreviews_score'] = 'Оцінка';
$L['marketreviews_review'] = 'Відгук';
$L['marketreviews_review_to_product_item'] = 'Відгук до товару';

$L['marketreviews_no_reviews'] = 'Відгуків поки немає';
$L['marketreviews_add_review'] = 'Додати відгук про товар';
$L['marketreviews_edit_review'] = 'Редагувати відгук';
$L['marketreviews_user'] = 'Користувач';
$L['marketreviews_maintitle'] = 'Заголовок відгуку про товар';
$L['marketreviews_all_reviews'] = 'Всі відгуки про товари';
$L['marketreviews_all_reviews_fieldmrkt_title'] = 'Всі Відгуки до товарів';
$L['marketreviews_all_reviews_page_desc'] = 'Всі оцінки та відгуки користувачів до товарів на <span class="fw-bold">"' . Cot::$cfg['maintitle'] . '"</span>, які були розміщені учасниками спільноти';

$L['marketreviews_all_users'] = 'Всі користувачі';
$L['marketreviews_all_categories'] = 'Всі категорії';
$L['marketreviews_date'] = 'Дата розміщення';
$L['marketreviews_author'] = 'Автор відгуку';
$L['marketreviews_author unknown'] = 'Невідомий';
$L['marketreviews_page'] = 'Товар';
$L['marketreviews_categories'] = 'Категорії';
$L['marketreviews_category'] = 'Категорія';
$L['marketreviews_search'] = 'Пошук';
$L['marketreviews_search_reviews'] = 'Пошук відгуків';
$L['marketreviews_search_user'] = 'Пошук за користувачем';
$L['marketreviews_sort'] = 'Сортування';
$L['marketreviews_mostrecent'] = 'Найактуальніші';
$L['marketreviews_dateasc'] = 'За датою (зростання)';
$L['marketreviews_datedesc'] = 'За датою (спадання)';
$L['marketreviews_scoreasc'] = 'За рейтингом (зростання)';
$L['marketreviews_scoredesc'] = 'За рейтингом (спадання)';
$L['marketreviews_last_index'] = 'Останні відгуки до товарів';
$L['marketreviews_view_all'] = 'Переглянути всі відгуки';

/**
 * Complaints Interface
 */
$L['marketreviews_submit_complaint'] = 'Поскаржитися';
$L['marketreviews_complaints'] = 'Скарги на відгуки';
$L['marketreviews_complaint_already_submitted'] = 'Ви вже написали скаргу на цей відгук. Адміністратор отримав повідомлення і прийме рішення щодо скарги.';
$L['marketreviews_no_complaints'] = 'Немає скарг';
$L['marketreviews_complaint_id'] = 'ID скарги';
$L['marketreviews_complaint_text'] = 'Текст скарги';
$L['marketreviews_complaint_user'] = 'Поскаржився';
$L['marketreviews_complaint_author'] = 'Автор скарги';
$L['marketreviews_complaint_date'] = 'Дата скарги';
$L['marketreviews_complaint_reason'] = 'Причина скарги';
$L['marketreviews_file_complaint'] = 'Поскаржитися на відгук';
$L['marketreviews_complaint_approve_url'] = 'Посилання для схвалення скарги';
$L['marketreviews_complaint_reject_url'] = 'Посилання для відхилення скарги';
$L['marketreviews_complaint_direct_url'] = 'Переглянути скаргу';
$L['marketreviews_complaint_view_url'] = 'Посилання на скаргу';

/**
 * Actions and Buttons
 */
$L['marketreviews_actions'] = 'Дії';
$L['marketreviews_approve'] = 'Схвалити';
$L['marketreviews_reject'] = 'Відхилити';
$L['marketreviews_submit'] = 'Надіслати';
$L['Add'] = 'Додати';
$L['Edit'] = 'Редагувати';
$L['Delete'] = 'Видалити';
$L['Close'] = 'Закрити';
$L['Cancel'] = 'Скасувати';
$L['marketreviews_Editing'] = 'Редагування відгуку';
$L['marketreviews_Editing_Save'] = 'Зберегти зміни';
$L['marketreviews_delete_confirm'] = 'Підтвердження видалення';
$L['marketreviews_delete_confirm_message'] = 'Ви впевнені, що хочете видалити цей відгук?';

/**
 * Notifications
 */
$L['marketreviews_new_review'] = 'Новий відгук';
$L['marketreviews_new_review_body'] = 'Додано новий відгук';
$L['marketreviews_updated_review'] = 'Відгук оновлено';
$L['marketreviews_updated_review_body'] = 'Відгук було оновлено';
$L['marketreviews_deleted_review'] = 'Відгук видалено';
$L['marketreviews_deleted_review_body'] = 'Відгук було видалено';
$L['marketreviews_new_complaint'] = 'Нова скарга';
$L['marketreviews_new_complaint_body'] = 'Надійшла нова скарга на відгук';
$L['marketreviews_complaint_admin_url'] = 'Список скарг';
$L['marketreviews_review_url'] = 'Посилання на відгук';
/**
 * Success Messages
 */
$L['marketreviews_success_added'] = 'Відгук успішно додано';
$L['marketreviews_success_updated'] = 'Відгук успішно відредаговано';
$L['marketreviews_success_deleted'] = 'Відгук успішно видалено';
$L['marketreviews_complaint_submitted'] = 'Скаргу успішно надіслано';
$L['marketreviews_complaint_processed'] = 'Скаргу оброблено';

/**
 * Error Messages
 */
$L['marketreviews_error_invalidpage'] = 'Вказана сторінка недійсна';
$L['marketreviews_error_invaliduser'] = 'Обраний користувач недійсний';
$L['marketreviews_error_nouserselected'] = 'Користувача не обрано';
$L['marketreviews_error_exists'] = 'Відгук вже створено';
$L['marketreviews_error_emptytext'] = 'Відгук не може бути порожнім';
$L['marketreviews_error_emptyscore'] = 'Вкажіть оцінку';
$L['marketreviews_error_invalidreview'] = 'Недійсний відгук';
$L['marketreviews_err_title'] = 'Заголовок обов\'язковий';
$L['marketreviews_error_no_access'] = 'Доступ заборонено';
$L['marketreviews_no_access_category'] = 'Немає доступу до цієї категорії';
$L['marketreviews_error_empty_complaint_text'] = 'Текст скарги не може бути порожнім';
$L['marketreviews_error_complaint_exists'] = 'Ви вже подали скаргу на цей відгук';

/**
 * Score Values and Titles
 */
$L['marketreviews_score_values'] = [1, 2, 3, 4, 5];
$L['marketreviews_score_titles'] = [
    '1 зірка (Вкрай негативно)',
    '2 зірки (Погано)',
    '3 зірки (Нейтрально)',
    '4 зірки (Добре)',
    '5 зірок (Відмінно)'
];


$L['marketreviews_add_answer'] = 'Додати відповідь';
$L['marketreviews_editing_answer'] = 'Редагування відповіді';
$L['marketreviews_update_answer'] = 'Зберегти';
$L['marketreviews_submit_answer'] = 'Надіслати відповідь';
$L['marketreviews_answers'] = 'Відповіді на відгук';
$L['marketreviews_owner_answer'] = 'Відповів на відгук';
$L['marketreviews_new_answer'] = 'Нова відповідь на відгук';
$L['marketreviews_your_answers_review'] = 'Ви можете написати відповідь на відгук';
$L['marketreviews_editing_your_answer'] = 'Редагування тексту вашої відповіді на відгук';
$L['marketreviews_text_answers'] = 'Текст вашої відповіді на відгук';
$L['marketreviews_new_answer_body'] = 'Додано нову відповідь на відгук:';
$L['marketreviews_error_answer_already_exists'] = 'Ви вже залишили відповідь на цей відгук';
$L['marketreviews_error_invalidanswer'] = 'Невірний ID відповіді';
$L['marketreviews_success_answer_added'] = 'Відповідь успішно додано';
$L['marketreviews_success_answer_updated'] = 'Відповідь успішно оновлено';
$L['marketreviews_success_answer_deleted'] = 'Відповідь успішно видалено';
$L['marketreviews_delete_answer_confirm'] = 'Підтвердження видалення відповіді';
$L['marketreviews_delete_answer_confirm_message'] = 'Ви впевнені, що хочете видалити цю відповідь?';

$L['marketreviews_add_question'] = 'Додати питання';
$L['marketreviews_submit_question'] = 'Надіслати питання';

$L['marketreviews_searchResetFilter'] = 'Скинути фільтр';
$L['marketreviews_searchStartSearch'] = 'Почати пошук';