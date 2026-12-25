<?php
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.ua.lang.php
 * Purpose: Ukrainian language file. Uses the function cot_langfile($name, $type = ExtensionsDictionary::TYPE_PLUGIN, $default = 'en', $lang = null): ?string
 * Date: January 12th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */
defined('COT_CODE') or die('Wrong URL.');


/**
 * Plugin Config
 */
$L['cfg_invoice_rate'] = 'Курс до валюти сайту';

/**
 * Main titles and descriptions
 */
$L['invoice_title'] = 'Заявки на поповнення';
$L['invoice_admintitle'] = 'Заявки. Адміністрування';
$L['invoice_payments_title'] = 'Ручні платежі на рахунок';
$L['invoice_payments_title_nav'] = 'Заявки на ручні платежі';
$L['invoice_topay'] = 'Заявки';
$L['invoice_adm'] = 'Заявки на поповнення';
$L['invoice_creating'] = 'Створення заявки на поповнення';
$L['invoice_editing'] = 'Редагування заявки';
$L['invoice_list'] = 'Ваші заявки';
$L['invoice_list_all'] = 'Усі заявки';
$L['invoice_preview'] = 'Перегляд заявки';
$L['invoice_formtext'] = 'Оберіть зручний спосіб поповнення та за потреби додайте коментар';
$L['invoice_formbuy'] = 'Створити заявку';
$L['invoice_error_paid'] = 'Оплату успішно виконано. Сума буде зарахована найближчим часом.';
$L['invoice_error_done'] = 'Оплату успішно виконано.';
$L['invoice_error_title'] = 'Результат операції';
$L['invoice_error_fail'] = 'Помилка. Будь ласка, спробуйте ще раз.';

/**
 * Statuses
 */
$L['invoice_status_title'] = 'Статус';
$L['invoice_status_new'] = 'Не оплачено';
$L['invoice_status_paid'] = 'Оплачено';
$L['invoice_status_claimed'] = 'Користувач підтвердив оплату';

/**
 * Fields and columns
 */
$L['invoice_info_id'] = 'Номер заявки';
$L['invoice_info_id_payments'] = 'ID платежу';
$L['invoice_summ'] = 'Сума';
$L['invoice_comment_text'] = 'Коментар';
$L['invoice_date_created'] = 'Дата створення';
$L['invoice_date_done'] = 'Дата оплати';
$L['invoice_way'] = 'Спосіб поповнення';
$L['invoice_way_wallet'] = 'Гаманець / адреса';
$L['invoice_way_network'] = 'Мережа';
$L['invoice_way_currency'] = 'Валюта';
$L['invoice_way_name'] = 'Назва способу';

/**
 * Buttons and actions
 */
$L['invoice_button_edit'] = 'Редагувати';
$L['invoice_button_del'] = 'Видалити';
$L['invoice_button_confirm'] = 'Підтвердити оплату';
$L['invoice_button_confirm_tooltip'] = 'Зарахувати суму на баланс';
$L['invoice_button_back_wallet'] = 'Повернутися до гаманця';
$L['invoice_button_claim'] = 'Я вже оплатив';
$L['invoice_button_create'] = 'Створити заявку';

/**
 * Top-up methods (admin)
 */
$L['invoice_ways_title'] = 'Способи поповнення';
$L['invoice_ways_new'] = 'Додати спосіб';
$L['invoice_ways_edit'] = 'Редагування способу';
$L['invoice_ways_list'] = 'Список способів поповнення';
$L['invoice_ways_name'] = 'Назва';
$L['invoice_ways_currency'] = 'Валюта';
$L['invoice_ways_wallet'] = 'Гаманець / адреса';
$L['invoice_ways_network'] = 'Мережа';
$L['invoice_ways_url'] = 'Посилання на сервіс';
$L['invoice_ways_note'] = 'Нотатки / інструкції';
$L['invoice_ways_active'] = 'Увімкнено';
$L['invoice_ways_order'] = 'Порядок';
$L['invoice_ways_add'] = 'Додати спосіб';
$L['invoice_ways_save'] = 'Зберегти зміни';
$L['invoice_ways_delete_confirm'] = 'Ви впевнені, що хочете видалити цей спосіб?';

/**
 * Frontend: method selection
 */
$L['invoice_select_way'] = 'Оберіть спосіб поповнення';
$L['invoice_way_details'] = 'Реквізити для оплати';
$L['invoice_way_note_title'] = 'Важливо:';
$L['invoice_way_select'] = 'Вибір';
$L['invoice_way_table_name'] = 'Назва';
$L['invoice_way_table_currency'] = 'Валюта';
$L['invoice_way_table_wallet'] = 'Гаманець / адреса';
$L['invoice_way_table_network'] = 'Мережа';
$L['invoice_way_table_url'] = 'Посилання';
$L['invoice_way_table_note'] = 'Нотатки';

/**
 * User instructions
 */
$L['invoice_pay_instruction'] = 'Оплатіть заявку за вказаними реквізитами, після чого поверніться на цю сторінку та натисніть кнопку «Я вже оплатив».';
$L['invoice_user_info'] = 'Користувач';

/**
 * Mail templates
 */
$L['invoice_mail_newinvoice_subject'] = 'Нова заявка на поповнення №{$inv_num}';
$L['invoice_mail_newinvoice_body'] = 'Вітаємо!
Створено нову заявку.
Деталі:
Сума: {$inv_cost}
Спосіб: {$inv_way_name} ({$inv_way_currency})
Коментар: {$inv_comment}
Посилання: {$inv_url}
';

$L['invoice_mail_claimed_subject'] = 'Користувач підтверджує оплату заявки №{$inv_num}';
$L['invoice_mail_claimed_body'] = 'Вітаємо!
Користувач {$inv_username} підтверджує, що оплатив заявку.
Деталі:
Номер: {$inv_num}
Сума: {$inv_cost}
';

$L['invoice_mail_paid_subject'] = 'Заявку №{$inv_num} оплачено';
$L['invoice_mail_paid_body'] = 'Вітаємо, {$inv_username}!
Вашу заявку оплачено.
Сума: {$inv_cost}
';
