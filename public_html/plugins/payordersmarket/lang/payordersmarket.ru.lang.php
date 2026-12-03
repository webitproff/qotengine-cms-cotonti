<?php

/**
 * Russian Language File for the Plugin Pay Orders in Market (payordersmarket.ru.lang.php)
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.ru.lang.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL.');

/**
 * Module Config
 */
$L['cfg_warranty'] = 'Гарантийный срок (дней)';
$L['cfg_tax'] = 'Комиссия за продажи (%)';
$L['cfg_ordersperpage'] = 'Число заказов на странице';
$L['cfg_adminid'] = 'ID пользователя для зачисления комиссии';
$L['cfg_showneworderswithoutpayment'] = 'Показывать заказы ожидающие оплату';
$L['cfg_acceptzerocostorders'] = ['Разрешать покупку товаров с ценой 0 ' . (Cot::$cfg['payments']['valuta'] ?? '')];
/**
 * Plugin Info
 */
$L['info_name'] = 'Корзина и заказы, покупки в MarketPRO';
$L['info_desc'] = 'Плагин для оплаты товаров/услуг опубликованных в магазине';
$L['info_notes'] = 'Позволяет оплачивать товары/услуги с указанной ценой. После оплаты Продавец уведомляется по email. При этом сумма за покупку резервируется на счету сайта на гарантийный срок (например 14 дней), чтобы обеспечить безопасность проведения подобного рода продаж через сайт.';


$L['payordersmarket_title'] = 'Корзина и заказы, покупки в MarketPRO';

$L['payordersmarket'] = 'Заказы в магазине';
$L['payordersmarket_adminTitle'] = 'Корзина и заказы, покупки в MarketPRO';
$L['payordersmarket_adminHelp'] = 'Текст справки готовится';
$L['payordersmarket_admin_home_all'] = 'Все заказы';
$L['payordersmarket_admin_home_claims'] = 'Проблемные заказы';
$L['payordersmarket_admin_home_done'] = 'Исполненные заказы';
$L['payordersmarket_admin_home_cancel'] = 'Отмененные заказы';

$L['payordersmarket_mysales'] = 'Мои продажи';
$L['payordersmarket_mypurchases'] = 'Мои покупки';

$L['payordersmarket_sales_title'] = 'Мои продажи';
$L['payordersmarket_purchases_title'] = 'Мои покупки';
$L['payordersmarket_empty'] = 'Заказов нет';

$L['payordersmarket_neworder_pay'] = 'Оплатить';

$L['payordersmarket_neworder_button'] = 'Купить сейчас';
$L['payordersmarket_neworder_title'] = 'Оформление заказа';
$L['payordersmarket_neworder_product'] = 'Наименование товара';
$L['payordersmarket_neworder_count'] = 'Количество';
$L['payordersmarket_neworder_comment'] = 'Комментарий к заказу';
$L['payordersmarket_neworder_total'] = 'Итого к оплате';
$L['payordersmarket_neworder_email'] = 'Email';

$L['payordersmarket_neworder_error_count'] = 'Не указано количество';
$L['payordersmarket_order_error_claimtext'] = 'Не заполнен текст жалобы';

$L['payordersmarket_orderInfo'] = 'Информация о заказе';
$L['payordersmarket_product'] = 'Наименование товара';
$L['payordersmarket_count'] = 'Количество';
$L['payordersmarket_comment'] = 'Комментарий к заказу';
$L['payordersmarket_cost'] = 'Сумма заказа';
$L['payordersmarket_paid'] = 'Дата оплаты';
$L['payordersmarket_warranty'] = 'Гарантийный срок';

$L['payordersmarket_buyers'] = 'Покупатели';

$L['payordersmarket_sales_paidorders'] = 'Оплаченные заказы';
$L['payordersmarket_sales_doneorders'] = 'Исполненные заказы';
$L['payordersmarket_sales_claimorders'] = 'Проблемные заказы';
$L['payordersmarket_sales_cancelorders'] = 'Отмененные заказы';

$L['payordersmarket_purchases_paidorders'] = 'Оплаченные покупки';
$L['payordersmarket_purchases_doneorders'] = 'Исполненные покупки';
$L['payordersmarket_purchases_claimorders'] = 'Проблемные покупки';
$L['payordersmarket_purchases_cancelorders'] = 'Отмененные покупки';
$L['payordersmarket_purchases_new'] = 'Ожидают оплаты';

$L['payordersmarket_status_paid'] = 'Оплаченный';
$L['payordersmarket_status_done'] = 'Исполненный';
$L['payordersmarket_status_claim'] = 'Проблемный';
$L['payordersmarket_status_cancel'] = 'Отмененный';
$L['payordersmarket_status_new'] = 'Новый';

$L['payordersmarket_addclaim_title'] = 'Подача жалобы по заказу';
$L['payordersmarket_addclaim_button'] = 'Подать жалобу в арбитраж';
$L['payordersmarket_claim_title'] = 'Жалоба';
$L['payordersmarket_claim_accept'] = 'Отменить заказ';
$L['payordersmarket_claim_cancel'] = 'Отказать в жалобе';



$L['payordersmarket_file'] = 'Файлы для продажи';
$L['payordersmarket_file_for_download'] = 'Файлы для скачивания';
$L['payordersmarket_file_download'] = 'Скачать';

$L['payordersmarket_order_number'] = 'Заказ № ';
$L['payordersmarket_order_cost'] = 'Сумма';
$L['payordersmarket_order_date'] = 'Дата заказа';
$L['payordersmarket_order_paid'] = 'Дата оплаты';
$L['payordersmarket_order_status'] = 'Статус';
$L['payordersmarket_order_market_item_title'] = 'Товар';
$L['payordersmarket_order_seller_user'] = 'Продавец';


// CART 
$L['payordersmarket_header_cart_title'] = 'Корзина товаров и услуг';
$L['payordersmarket_add_to_cart'] = 'Добавить в корзину';
$L['payordersmarket_adding_to_cart'] = 'Добавляется в корзину';
$L['payordersmarket_added_to_cart'] = 'Добавлен в корзину!';
$L['payordersmarket_in_cart'] = 'В корзине!';

$L['payordersmarket_adding_to_cart_err_01'] = 'Ошибка добавления в корзину';
$L['payordersmarket_adding_to_cart_err_02'] = 'Ошибка связи с сервером';

$L['payordersmarket_cart_breadcrumb'] = 'Корзина товаров и услуг';

$L['payordersmarket_cart_title'] = 'Корзина';
$L['payordersmarket_cart_description'] = 'Товары и услуги, которые вы собираетесь купить. Они группируются по продавцам, если список покупок включает предложения от разных поставщиков. При оформлении покупки будут созданы заказы по каждому продавцу, со списком товаров, которые принадлежат только ему. Каждый заказ вы можете оплачивать отдельно.';

$L['payordersmarket_your_cart_empty'] = 'Ваша корзина пуста!';
$L['payordersmarket_to_add_cart_from_market'] = 'Добавьте товары из магазина, чтобы оформить заказ.';
$L['payordersmarket_go_market'] = 'Перейте в магазин';


$L['payordersmarket_cart_product_name'] = 'Товар';
$L['payordersmarket_cart_product_price'] = 'Цена';
$L['payordersmarket_cart_product_number_count'] = 'Количество';
$L['payordersmarket_cart_product_summ'] = 'Сумма';
$L['payordersmarket_cart_product_action'] = 'Действия';
$L['payordersmarket_cart_product_remove_item'] = 'Вы точно хотите удалить из корзины товар:';

$L['payordersmarket_cart_common_summ'] = 'Общая сумма по всем позициям';
$L['payordersmarket_cart_products_in_cart_count'] = 'Товаров в корзине всего';
$L['payordersmarket_cart_count_orders_will_create'] = 'Будет создано заказов';

$L['payordersmarket_cart_go_shopping'] = 'Продолжить покупки';
$L['payordersmarket_cart_go_to_create_orders_and_checkout'] = 'Оформить заказы';

$L['payordersmarket_cart_seller'] = 'Продавец';
$L['payordersmarket_cart_seller_summ'] = 'Итого';



// Filename: payordersmarket.ru.lang.php



// CHECKOUT FORM 
$L['payordersmarket_checkout_title'] = 'Подтвеждение покупки и создание заказов';
$L['payordersmarket_checkout_description'] = 'Финальный шаг в совершении покупок, которыми наполнена ваша корзина. Под списком товаров продавца, которые вы у него заказываете, - вы можете добавить небольшое сообщение для продавца. Проверьте все ли есть в списке желаемых товаров. Вы можете перейти на страницу продавца и посмотреть его профиль, а также другие его товары или услуги.';
$L['payordersmarket_checkout_breadcrumb'] = 'Подтвеждение покупки и создание заказов';
$L['payordersmarket_checkout_message_for_seller_title'] = 'Сообщение продавцу (опционально)';
$L['payordersmarket_checkout_message_for_seller_description'] = 'Это сообщение увидит только продавец при получении заказа';
$L['payordersmarket_checkout_message_for_seller_placeholder'] = 'Ваше сообщение будет отправлено продавцу вместе с заказом...';

$L['payordersmarket_checkout_common_summ_for_pay'] = 'Общая сумма к оплате';
$L['payordersmarket_checkout_total_items_in_orders'] = 'Общее количество товаров';
$L['payordersmarket_checkout_total_count_sellers_orders'] = 'Заказов будет создано';

$L['payordersmarket_checkout_buyer_data'] = 'Ваши данные как покупателя';
$L['payordersmarket_checkout_buyer_login'] = 'Ваш логин на сайте';
$L['payordersmarket_checkout_buyer_email'] = 'Это ваша текущая электронная почта на этом сайте';
$L['payordersmarket_checkout_buyer_email_check_info'] = 'Внимательно проверьте корректность и актуальнось вашего ящика электронной почты. <br>Все оповещения по заказам будут отправляться на него.';

$L['payordersmarket_checkout_go_back_to_cart'] = 'Вернуться в корзину';
$L['payordersmarket_checkout_confirm_and_pay'] = 'Подтвердить и оплатить';



$L['payordersmarket_payment_desc_order']    = 'Заказ №';
$L['payordersmarket_payment_desc_products'] = 'Товары по ID#:';
$L['payordersmarket_payment_desc_details']  = 'Подробности смотрите на странице заказа';


$L['payordersmarket_product_file_is_attached_to_this product'] = 'К этому товару прикреплен файл для загрузки.';
$L['payordersmarket_product_file_is_on_server'] = 'Файл на серевере';
$L['payordersmarket_product_file_is_available_for_download'] = 'Файл доступен для скачивания';

$L['payordersmarket_product_no_file_is_attached_to_this product'] = 'Товар без файла для загрузки';
$L['payordersmarket_product_no_file_is_on_server'] = 'Файла на серевере для этого товара нет.';
$L['payordersmarket_product_no_file_is_available_for_download'] = 'Файл не доступен для скачивания';

$L['payordersmarket_product_order_num']    = 'Заказ № ';
$L['payordersmarket_product_file'] = 'Файл для продажи';
$L['payordersmarket_product_file_for_download'] = 'Файл для скачивания';
$L['payordersmarket_product_file_download'] = 'Скачать файл сейчас';
$L['payordersmarket_product_file_count_of_downloads'] = 'Количество скачиваний файла';
$L['payordersmarket_product_file_count_of_downloads_no_edits'] = 'Счетчик количества загрузок файла не редактируется!';


$L['payordersmarket_paid_mail_toseller_header']   = 'Заказ №{$order_id} оплачен';
$L['payordersmarket_paid_mail_tocustomer_header'] = 'Ваш заказ №{$order_id} успешно оплачен';
$L['payordersmarket_done_mail_toseller_header']   = 'Выплата по заказу №{$order_id}';


$L['payordersmarket_paid_mail_toseller_body'] = <<<HTML
Поступила оплата за заказ №{ORDER_ID}!<br /><br />
<strong>Детали заказа:</strong> <a href="{ORDER_URL}">Перейти к заказу</a><br /><br />
{ITEMS_LIST}<br />
<strong>Покупатель:</strong> <a href="{BUYER_PROFILE_URL}">{BUYER_NAME}</a><br /><br />
<strong>Сумма к выплате (после комиссии {TAX_PERCENT}%):</strong> {SUMM_TO_SELLER}<br />
<strong>Гарантийный срок:</strong> {WARRANTY} дней<br /><br />
Спасибо за продажу на {SITENAME}!
HTML;

$L['payordersmarket_paid_mail_tocustomer_body'] = <<<HTML
Ваш заказ №{ORDER_ID} успешно оплачен!<br /><br />
<strong>Детали заказа:</strong> <a href="{ORDER_URL}">Перейти к заказу</a><br /><br />
{ITEMS_LIST}<br />
<strong>Общая сумма:</strong> {COST}<br /><br />
<strong>Продавец:</strong> <a href="{SELLER_PROFILE_URL}">{SELLER_NAME}</a><br /><br />
Спасибо за покупку на {SITENAME}!
HTML;

$L['payordersmarket_done_mail_toseller_body'] = <<<HTML
По заказу №{ORDER_ID} завершён гарантийный срок и произведена выплата.<br /><br />
<strong>Детали:</strong> <a href="{ORDER_URL}">Перейти к заказу</a><br /><br />
{ITEMS_LIST}<br /><br />
<strong>Выплачено на баланс (после комиссии {TAX_PERCENT}%):</strong> {SUMM_TO_SELLER}<br /><br />
Спасибо за продажу на {SITENAME}!
HTML;
$L['payordersmarket_claim_payments_seller_desc'] = 'Выплата за заказ №{$order_id} ([ID {$product_id}] {$product_title}), согласно решению администрации сайта.';
$L['payordersmarket_claim_payments_customer_desc'] = 'Возврат за заказ №{$order_id} ([ID {$product_id}] {$product_title}), согласно решению администрации сайта.';

$L['payordersmarket_claim_error_cost'] = 'Сумма выплат не соответствует общей стоимости заказа';

$L['payordersmarket_addclaim_mail_toseller_header'] = 'Жалоба по заказу № {$order_id}';
$L['payordersmarket_addclaim_mail_toseller_body'] = 'Покупатель подал жалобу по заказу № {$order_id} ([ID {$product_id}] {$product_title}). Подробность смотрите по ссылке: {$link}';

$L['payordersmarket_addclaim_mail_toadmin_header'] = 'Жалоба по заказу № {$order_id}';
$L['payordersmarket_addclaim_mail_toadmin_body'] = 'Покупатель подал жалобу по заказу № {$order_id} ([ID {$product_id}] {$product_title}). Подробность смотрите по ссылке: {$link}';

$L['payordersmarket_acceptclaim_mail_toseller_header'] = 'Отмена заказа № {$order_id}';
$L['payordersmarket_acceptclaim_mail_toseller_body'] = 'Заказ № {$order_id} ([ID {$product_id}] {$product_title}) отменен в связи с тем, что покупатель подал жалобу. Подробности смотрите по ссылке: {$link}';

$L['payordersmarket_acceptclaim_mail_tocustomer_header'] = 'Отмена заказа № {$order_id}';
$L['payordersmarket_acceptclaim_mail_tocustomer_body'] = 'Заказ № {$order_id} ([ID {$product_id}] {$product_title}) отменен в связи с вашей жалобой. Подробности смотрите по ссылке: {$link}';

$L['payordersmarket_cancelclaim_mail_tocustomer_header'] = 'Жалобы по заказу № {$order_id} отклонена';
$L['payordersmarket_cancelclaim_mail_tocustomer_body'] = 'Ваша жалоба по заказу № {$order_id} ([ID {$product_id}] {$product_title}) отклонена администрацией сайта. Подробности смотрите по ссылке: {$link}';

