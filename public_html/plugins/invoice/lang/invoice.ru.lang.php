<?php
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.ru.lang.php
 * Purpose: Russian language file. Uses the function cot_langfile($name, $type = ExtensionsDictionary::TYPE_PLUGIN, $default = 'en', $lang = null): ?string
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
$L['cfg_invoice_rate'] = 'Соотношение к валюте сайта (устаревшее, теперь используется way_rate для каждого направления)';

/**
 * Основные заголовки и описания
 */
$L['invoice_title']             = 'Заявки на пополнение';
$L['invoice_admintitle']        = 'Заявки. Администрирование';
$L['invoice_payments_title']    = 'Оплата на счет в ручном режиме';
$L['invoice_payments_title_nav'] = 'Заявки на оплату в ручном режиме';
$L['invoice_payments_title_nav_desc'] = 'Заявки по счетам на оплату в ручном режиме для пополнения баланса';
$L['invoice_topay']             = 'Заявки';
$L['invoice_adm']               = 'Заявки на пополнение';
$L['invoice_creating']          = 'Создание заявки на пополнение';
$L['invoice_editing']           = 'Редактирование заявки';
$L['invoice_list']              = 'Список ваших заявок';
$L['invoice_list_all']          = 'Список всех заявок';
$L['invoice_preview']           = 'Просмотр заявки';
$L['invoice_formtext']          = 'Выберите удобный способ пополнения и укажите комментарий (при необходимости)';
$L['invoice_formbuy']           = 'Создать заявку';
$L['invoice_error_paid']        = 'Оплата прошла успешно. В ближайшее время сумма будет зачислена!';
$L['invoice_error_done']        = 'Оплата прошла успешно.';
$L['invoice_error_title']       = 'Результат операции';
$L['invoice_error_fail']        = 'Ошибка! Пожалуйста, повторите попытку.';

/**
 * Статусы
 */
$L['invoice_status_title']      = 'Статус';
$L['invoice_status_new']        = 'Не оплачена';
$L['invoice_status_paid']       = 'Оплачена';
$L['invoice_status_claimed']    = 'Пользователь подтвердил оплату';

/**
 * Поля и колонки
 */
$L['invoice_info_id']           = 'Номер заявки';
$L['invoice_info_id_payments']  = 'ID платежа';
$L['invoice_summ']              = 'Сумма к зачислению';
$L['invoice_send_amount']       = 'Сумма к отправке';
$L['invoice_rate']              = 'Курс обмена';
$L['invoice_adm_comment']       = 'Комментарий администратора';
$L['invoice_comment_text']      = 'Комментарий пользователя';
$L['invoice_date_created']      = 'Дата создания';
$L['invoice_date_done']         = 'Дата оплаты';
$L['invoice_way']               = 'Способ пополнения';
$L['invoice_way_wallet']        = 'Кошелёк / адрес';
$L['invoice_way_network']       = 'Сеть';
$L['invoice_way_currency']      = 'Валюта';
$L['invoice_way_name']          = 'Название способа';

/**
 * Кнопки и действия
 */
$L['invoice_button_edit']       = 'Редактировать';
$L['invoice_button_del']        = 'Удалить';
$L['invoice_button_confirm']    = 'Подтвердить оплату';
$L['invoice_button_confirm_tooltip'] = 'Зачислить сумму на баланс';
$L['invoice_button_back_wallet']= 'Вернуться в кошелёк';
$L['invoice_button_claim']      = 'Я уже оплатил';
$L['invoice_button_create']     = 'Создать заявку';

/**
 * Способы пополнения (админка)
 */
$L['invoice_ways_title']        = 'Способы пополнения';
$L['invoice_ways_new']          = 'Добавить способ';
$L['invoice_ways_edit']         = 'Редактирование способа';
$L['invoice_ways_list']         = 'Список способов пополнения';
$L['invoice_ways_name']         = 'Название';
$L['invoice_ways_currency']     = 'Валюта';
$L['invoice_ways_wallet']       = 'Кошелёк / адрес';
$L['invoice_ways_network']      = 'Сеть';
$L['invoice_ways_url']          = 'Ссылка на сервис';
$L['invoice_ways_note']         = 'Заметки / инструкции';
$L['invoice_ways_active']       = 'Включён';
$L['invoice_ways_order']        = 'Порядок';
$L['invoice_ways_add']          = 'Добавить способ';
$L['invoice_ways_save']         = 'Сохранить изменения';
$L['invoice_ways_delete_confirm'] = 'Вы уверены, что хотите удалить этот способ?';

/**
 * Фронтенд: выбор способа
 */
$L['invoice_select_way']        = 'Выберите способ пополнения';
$L['invoice_way_details']       = 'Реквизиты для оплаты';
$L['invoice_way_note_title']    = 'Важно прочитать:';
$L['invoice_way_select']        = 'Выбор';
$L['invoice_way_table_name']    = 'Название';
$L['invoice_way_table_currency']= 'Валюта';
$L['invoice_way_table_wallet']  = 'Кошелёк / адрес';
$L['invoice_way_table_network'] = 'Сеть';
$L['invoice_way_table_url']     = 'Ссылка';
$L['invoice_way_table_note']    = 'Заметки';

/**
 * Инструкции пользователю
 */
$L['invoice_pay_instruction']   = 'Оплатите заявку по указанным реквизитам, затем вернитесь на эту страницу и нажмите кнопку «Я уже оплатил».';
$L['invoice_user_info']         = 'Пользователь';

// ******************
// НОВАЯ ЗАЯВКА 
// ****************** 
/**
 * Почтовые шаблоны — создание новой заявки (для пользователя)
 */
$L['invoice_mail_newinvoice_subject'] = 'Ваша заявка на пополнение №{$inv_num} создана';

$L['invoice_mail_newinvoice_body'] = 'Здравствуйте!

Ваша заявка на пополнение создана.

Детали:
Номер заявки: {$inv_num}
Сумма к зачислению: {$inv_cost} {$inv_valuta}
Способ: {$inv_way_name} ({$inv_way_currency})
Курс: 1 {$inv_valuta} = {$inv_way_rate} {$inv_way_currency}
Сумма к отправке: {$inv_send_amount} {$inv_way_currency}
Кошелёк/адрес: {$inv_wallet}
Сеть: {$inv_network}
Заметки / инструкции: {$inv_note}
Ссылка на сервис: {$inv_way_url}
Ваш комментарий: {$inv_comment}

Ссылка на заявку: {$inv_url}

После оплаты вернитесь по ссылке и нажмите «Я уже оплатил».

Спасибо!
Администрация';

/**
 * Почтовые шаблоны — создание новой заявки (для администратора)
 */
$L['invoice_mail_newinvoice_subject_admin'] = 'Новая заявка №{$inv_num}';

$L['invoice_mail_newinvoice_body_admin'] = 'Новая заявка создана!

Детали:
Номер заявки: {$inv_num}
Пользователь: {$inv_user_name}
Сумма к зачислению: {$inv_cost} {$inv_valuta}
Способ: {$inv_way_name} ({$inv_way_currency})
Курс: 1 {$inv_valuta} = {$inv_way_rate} {$inv_way_currency}
Сумма к отправке: {$inv_send_amount} {$inv_way_currency}
Кошелёк/адрес: {$inv_wallet}
Сеть: {$inv_network}
Заметки: {$inv_note}
Комментарий пользователя: {$inv_comment}
Ссылка в админке: {$inv_url}

Обработайте заявку.';

// ******************
// НОВАЯ ЗАЯВКА 
// ****************** 



/**
 * Почтовые шаблоны — администратор оставил комментарий к заявке (для пользователя)
 */
$L['invoice_mail_admcomment_subject'] = 'Администратор оставил комментарий к вашей заявке №{$inv_num}';

$L['invoice_mail_admcomment_body'] = 'Здравствуйте, {$inv_username}!

Администратор оставил комментарий к вашей заявке на пополнение.

Детали заявки:
Номер заявки: {$inv_num}
Сумма: {$inv_cost} {$inv_valuta}

Комментарий администратора:
{$inv_adm_comment}

Пожалуйста, прочитайте комментарий и, если нужно, ответьте или выполните указания.

Ссылка на заявку: {$inv_url}

С уважением,
Администрация';







/**
 * Почтовые шаблоны — пользователь нажал "Я уже оплатил"
 */
$L['invoice_mail_claimed_subject'] = 'Пользователь утверждает оплату заявки №{$inv_num}';
$L['invoice_mail_claimed_body'] = 'Здравствуйте!
Пользователь {$inv_username} нажал кнопку «Я уже оплатил» по заявке №{$inv_num}.
Подробности:
Сумма к зачислению: {$inv_cost} {$inv_valuta}
Способ: {$inv_way_name} ({$inv_way_currency})
Курс: 1 {$inv_valuta} = {$inv_way_rate} {$inv_way_currency}
Сумма к отправке: {$inv_send_amount} {$inv_way_currency}
Комментарий: {$inv_comment}
Проверьте оплату и подтвердите зачисление в админке.
Ссылка на заявку в админке: {$inv_admin_url}';
$L['invoice_mail_claimed_subject_admin'] = $L['invoice_mail_claimed_subject'];





/**
 * Почтовые шаблоны — заявка подтверждена (оплачена) — для пользователя
 */
$L['invoice_mail_paid_subject'] = 'Ваша заявка №{$inv_num} успешно оплачена';
$L['invoice_mail_paid_body'] = 'Здравствуйте, {$inv_username}!

Ваша заявка на пополнение №{$inv_num} успешно обработана и оплачена.

Детали:
Номер заявки: {$inv_num}
Номер платежа: {$inv_pay_id}
Сумма зачислена: {$inv_cost} {$inv_valuta}
Дата подтверждения: {$inv_pdate}
Статус платежа: {$inv_pay_status}
Способ пополнения: {$inv_way_name} ({$inv_way_currency})
Курс обмена: 1 {$inv_valuta} = {$inv_way_rate} {$inv_way_currency}
Сумма, которую вы отправили: {$inv_send_amount} {$inv_way_currency}
Кошелёк/адрес: {$inv_wallet}
Сеть: {$inv_network}
Заметки / инструкции: {$inv_note}
Ссылка на заявку: {$inv_url}

Баланс успешно пополнен. Спасибо!

С уважением,
Администрация сайта';

/**
 * Почтовые шаблоны — заявка подтверждена (оплачена) — для администратора
 */
$L['invoice_mail_paid_subject_admin'] = 'Администратор подтвердил оплату заявки №{$inv_num}';
$L['invoice_mail_paid_body_admin'] = 'Здравствуйте!

Администратор подтвердил оплату заявки №{$inv_num}.

Детали:
Номер заявки: {$inv_num}
Номер платежа: {$inv_pay_id}
Пользователь: {$inv_user_name}
Сумма зачислена: {$inv_cost} {$inv_valuta}
Дата подтверждения: {$inv_pdate}
Статус платежа: {$inv_pay_status}
Способ пополнения: {$inv_way_name} ({$inv_way_currency})
Курс: 1 {$inv_valuta} = {$inv_way_rate} {$inv_way_currency}
Сумма отправленная: {$inv_send_amount} {$inv_way_currency}
Кошелёк/адрес: {$inv_wallet}
Сеть: {$inv_network}
Заметки: {$inv_note}
Ссылка в админке: {$inv_url}

Заявка закрыта как оплаченная.
';