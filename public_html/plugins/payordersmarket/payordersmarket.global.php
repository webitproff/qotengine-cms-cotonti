<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=global
 * [END_COT_EXT]
 */
 
/**
 * payordersmarket.global.php Global Handler File for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.global.php
 * 
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('payordersmarket', 'plug');
require_once cot_langfile('payordersmarket', 'plug');
require_once cot_incfile('market', 'module');
require_once cot_incfile('payments', 'module');

use cot\modules\payments\dictionaries\PaymentDictionary;
use cot\modules\payments\Repositories\PaymentRepository;
use cot\modules\payments\Services\PaymentService;

if (!cot_plugin_active('payordersmarket')) {
    return;
}

Cot::$db->registerTable('payordersmarket');
Cot::$db->registerTable('payordersmarket_cart');
Cot::$db->registerTable('payordersmarket_order_items');

global $db, $db_x;

$db_payordersmarket = $db_x . 'payordersmarket';

$identifier = get_cart_identifier();
$a = cot_import('a', 'G', 'ALP');

if ($a == 'count') {
    $total_qty = (int)$db->query(
        "SELECT SUM(cart_qty) AS total FROM $db_payordersmarket_cart
         WHERE (cart_userid = ? OR cart_session = ?)",
        [$usr['id'], $identifier]
    )->fetchColumn();

    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'total_qty' => $total_qty]);
    exit;
}
// Определяем функцию универсальной отправки HTML-писем, которая используется плагином для доставки уведомлений покупателю и продавцу, обеспечивая единый механизм форматирования, кодирования и маршрутизации писем через доступные почтовые драйверы Cotonti.
function payordersmarket_send_email($to, $subject, $body)
// Открываем тело функции и тем самым начинаем контекст, внутри которого будут выполняться все проверки, преобразования и вызовы функций отправки почты в зависимости от доступных модулей и корректности входных данных.
{
// Подключаем глобальную конфигурацию Cotonti, чтобы иметь доступ к настройкам сайта и плагина, таким как email отправителя, название сайта и прочие параметры, влияющие на формирование заголовков и контента письма.
    global $cfg;

// Выполняем валидацию email получателя и проверяем, что тема и тело письма не пустые, чтобы исключить попытки отправки некорректных или технически недопустимых писем, которые могут быть отвергнуты почтовым сервером.
    if (!cot_check_email($to) || empty($subject) || empty($body)) {
// В случае, если хотя бы одно из условий не выполнено, немедленно прерываем выполнение функции и возвращаем false, сигнализируя вызывающему коду о невозможности отправки письма.
        return false;
    }

// Определяем email отправителя: сначала проверяем, задан ли он в настройках плагина payordersmarket, а если нет, используем глобальный adminemail сайта или резервный адрес по умолчанию.
    $fromemail = !empty($cfg['plugin']['payordersmarket']['email_from'])
        ? $cfg['plugin']['payordersmarket']['email_from']
        : ($cfg['adminemail'] ?? 'noreply@example.com');

// Аналогично определяем отображаемое имя отправителя, беря его из конфигурации плагина или, при отсутствии, используя название сайта, чтобы письмо выглядело корректно и узнаваемо для получателя.
    $fromname = !empty($cfg['plugin']['payordersmarket']['email_from_name'])
        ? $cfg['plugin']['payordersmarket']['email_from_name']
        : ($cfg['maintitle'] ?? 'Cotonti');

// Оборачиваем переданное тело письма в полноценный HTML-документ с указанием кодировки UTF-8 и тегом title, чтобы почтовые клиенты корректно отображали кириллицу и структуру письма.
    $body = "<!DOCTYPE html>\n<html lang=\"ru\">\n<head>\n<meta charset=\"UTF-8\">\n<title>"
        . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8')
        . "</title>\n</head>\n<body>\n" . $body . "\n</body>\n</html>";

// Проверяем, активен ли плагин phpmailer, который обеспечивает более надёжную и стандартизированную отправку почты с поддержкой HTML, кодировок и вложений, чем встроенный mail().
    if (cot_plugin_active('phpmailer')) {
// Если тема письма закодирована в MIME-формате UTF-8, декодируем её в обычную строку, чтобы избежать двойного кодирования и некорректного отображения темы у получателя.
        if (preg_match('/=\?UTF-8\?[BQ]\?.+\?=/i', $subject)) {
// Преобразуем MIME-заголовок в читаемую UTF-8 строку, которую затем безопасно передадим в функцию отправки письма.
            $subject = mb_decode_mimeheader($subject);
        }

// Вызываем cot_mail_custom, который через PHPMailer отправляет HTML-письмо с заданным получателем, темой, телом, адресом и именем отправителя, явно указывая использование HTML и кодировки UTF-8.
        return cot_mail_custom(
            $to,
            $subject,
            $body,
            $fromemail,
            $fromname,
            true,
            'UTF-8'
        );
    }

// Нормализуем переводы строк в теле письма, чтобы избежать проблем совместимости между различными почтовыми серверами и клиентами, которые по-разному интерпретируют символы конца строки.
    $body = str_replace(["\r\n", "\r"], "\n", $body);
// Приводим тело письма к кодировке UTF-8, гарантируя, что все символы будут корректно переданы и отображены, даже если исходная строка уже была в UTF-8.
    $body = mb_convert_encoding($body, 'UTF-8', 'UTF-8');
// Переносим строки каждые 70 символов, как того требует стандарт RFC для электронной почты, чтобы длинные строки не ломали структуру письма.
    $body = wordwrap($body, 70, "\r\n", true);
// Приводим все переводы строк к формату CRLF, который является стандартным для SMTP-заголовков и тела письма.
    $body = str_replace("\n", "\r\n", $body);

// Формируем массив заголовков письма, включая MIME-версию, тип контента HTML с UTF-8, кодирование, корректно закодированное имя отправителя и служебный идентификатор X-Mailer.
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'Content-Transfer-Encoding: quoted-printable',
        'From: ' . mb_encode_mimeheader($fromname, 'UTF-8', 'Q', "\r\n") . ' <' . $fromemail . '>',
        'Reply-To: ' . $fromemail,
        'X-Mailer: Cotonti v.' . Cot::$cfg['version'],
    ];

// Вызываем стандартную функцию cot_mail, которая использует встроенный механизм отправки почты PHP с подготовленными заголовками и HTML-телом, возвращая true или false в зависимости от результата доставки.
    return cot_mail($to, $subject, $body, $headers, true, '', true);
// Закрываем тело функции, завершая процесс формирования и отправки email и возвращая результат операции вызывающему коду.
}
// Функция генерирует HTML-тело письма об оплате или завершении заказа, используя данные заказа, список товаров и тип письма для выбора языкового шаблона и подстановки всех маркеров в финальный текст.
function payordersmarket_generate_paid_email($order, $items, $type = 'customer_paid')
{
// Подключаем глобальные массивы языковых строк $L и конфигурации $cfg, потому что шаблоны писем, валюта, комиссия, гарантия и название сайта берутся именно из этих глобальных структур.
    global $L, $cfg;

// Выбираем ключ языкового шаблона письма на основании параметра $type, чтобы определить, какой именно HTML-шаблон использовать для покупателя, продавца или уведомления о завершении сделки.
    $template_key = match ($type) {
// Если тип письма seller_paid, значит уведомляем продавца об оплате, поэтому берём языковой ключ шаблона тела письма продавцу об успешной оплате.
        'seller_paid'   => 'payordersmarket_paid_mail_toseller_body',
// Если тип письма customer_paid, значит уведомляем покупателя об оплате, поэтому выбираем языковой ключ HTML-шаблона письма покупателю об успешном платеже.
        'customer_paid'=> 'payordersmarket_paid_mail_tocustomer_body',
// Если тип письма seller_done, значит уведомляем продавца о завершении сделки, поэтому используем языковой ключ шаблона письма продавцу о том, что заказ выполнен.
        'seller_done'  => 'payordersmarket_done_mail_toseller_body',
// Если передан любой другой тип или он некорректен, используем шаблон письма покупателю об оплате как безопасное значение по умолчанию.
        default        => 'payordersmarket_paid_mail_tocustomer_body',
    };

// Проверяем, существует ли выбранный языковой шаблон в массиве $L, чтобы избежать генерации письма без HTML-контента и не отправлять пустое или сломанное уведомление.
    if (empty($L[$template_key])) {
// Если шаблон отсутствует или пуст, возвращаем false, сигнализируя вызывающему коду, что письмо не может быть сформировано и отправка должна быть прервана.
        return false;
    }

// Инициализируем переменную, в которую будет накапливаться HTML-список товаров заказа, содержащий названия товаров, их идентификаторы, ссылки и количество.
    $items_list = '';
// Перебираем массив товаров $items, где каждый элемент описывает одну позицию заказа и содержит productid, title, url и qty, из которых формируется строка отображения.
    foreach ($items as $item) {
// Формируем текст ссылки товара: если есть productid, добавляем его в квадратных скобках перед названием, и всегда экранируем title через htmlspecialchars для защиты от XSS.
        $link_text = $item['productid']
            ? '[ID ' . (int)$item['productid'] . '] — ' . htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8')
            : htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8');

// Если у товара есть URL, оборачиваем сформированный текст в HTML-тег <a>, чтобы в письме можно было перейти на страницу товара, иначе оставляем просто текст без ссылки.
        $item_link = $item['url']
            ? '<a href="' . $item['url'] . '">' . $link_text . '</a>'
            : $link_text;

// Добавляем сформированную строку товара в общий список, указывая количество штук и HTML-перенос строки, чтобы список товаров корректно отображался в письме.
        $items_list .= $item_link . ' × ' . (int)$item['qty'] . "<br />\n";
    }

// Генерируем защитный ключ для гостевого заказа, если order_userid равен 0, используя SHA-1 хеш из email и ID заказа, чтобы дать покупателю безопасный доступ к странице заказа.
    $key = ($order['order_userid'] == 0)
        ? sha1($order['order_email'] . '&' . $order['order_id'])
        : '';

// Формируем абсолютный URL страницы заказа, добавляя защитный ключ для гостя, чтобы получатель письма мог открыть детали заказа напрямую из уведомления.
    $order_url = COT_ABSOLUTE_URL . cot_url(
// Указываем модуль payordersmarket, который отвечает за отображение страницы заказа в Cotonti.
        'payordersmarket',
// Передаём ID заказа и при необходимости защитный ключ в строке параметров URL.
        "id=" . $order['order_id'] . ($key ? '&key=' . $key : ''),
// Пустая строка для алиаса, так как он здесь не используется.
        '',
// Указываем true, чтобы ссылка была сформирована как абсолютный URL, пригодный для использования в email.
        true
    );

// Если покупатель зарегистрирован, формируем абсолютную ссылку на его профиль пользователя, чтобы продавец мог перейти к профилю прямо из письма.
    $buyer_profile_url = ($order['order_userid'] > 0)
        ? COT_ABSOLUTE_URL . cot_url('users', ['m' => 'details', 'id' => $order['order_userid']], '', true)
        : '';

// Формируем абсолютную ссылку на профиль продавца по его user ID, чтобы покупатель или администратор мог открыть страницу продавца из письма.
    $seller_profile_url = COT_ABSOLUTE_URL . cot_url('users', ['m' => 'details', 'id' => $order['order_seller']], '', true);

// Вычисляем сумму, которую получит продавец после удержания комиссии, вычитая из полной стоимости заказа процент налога, заданный в настройках плагина.
    $sum_to_seller = $order['order_cost'] - ($order['order_cost'] * $cfg['plugin']['payordersmarket']['tax'] / 100);

// Формируем ассоциативный массив замен, где каждый ключ — это маркер в HTML-шаблоне письма, а значение — реальные данные заказа, пользователей и конфигурации.
    $replacements = [
// Маркер номера заказа, который будет заменён на фактический ID заказа, чтобы письмо однозначно идентифицировало конкретную сделку.
        '{ORDER_ID}'          => $order['order_id'],
// Маркер ссылки на заказ, который подставляет абсолютный URL страницы заказа с учётом гостевого ключа.
        '{ORDER_URL}'         => $order_url,
// Маркер списка товаров, который подставляет HTML-строку со всеми позициями заказа и их количеством.
        '{ITEMS_LIST}'        => $items_list,
// Маркер полной стоимости заказа с валютой, используемой в системе платежей.
        '{COST}'              => $order['order_cost'] . ' ' . $cfg['payments']['valuta'],
// Маркер суммы к выплате продавцу после комиссии, также с указанием валюты.
        '{SUMM_TO_SELLER}'    => $sum_to_seller . ' ' . $cfg['payments']['valuta'],
// Маркер процента комиссии, который отображается в письме для прозрачности расчётов.
        '{TAX_PERCENT}'       => $cfg['plugin']['payordersmarket']['tax'],
// Маркер количества дней гарантийного срока, в течение которого заказ не считается окончательно завершённым.
        '{WARRANTY}'          => $cfg['plugin']['payordersmarket']['warranty'],
// Маркер названия сайта, который используется как бренд торговой площадки в тексте письма.
        '{SITENAME}'          => $cfg['maintitle'],
// Маркер имени покупателя или его email для гостя, экранированный для безопасного отображения в HTML-письме.
        '{BUYER_NAME}'        => htmlspecialchars($order['order_userid'] > 0 ? $order['buyer_name'] : $order['order_email'], ENT_QUOTES, 'UTF-8'),
// Маркер ссылки на профиль покупателя, который либо содержит URL, либо пустую строку для гостевых заказов.
        '{BUYER_PROFILE_URL}' => $buyer_profile_url,
// Маркер ссылки на профиль продавца, который позволяет перейти на страницу пользователя-продавца из письма.
        '{SELLER_PROFILE_URL}'=> $seller_profile_url,
// Маркер имени продавца, экранированного для корректного и безопасного отображения в HTML-контенте письма.
        '{SELLER_NAME}'       => htmlspecialchars($order['seller_name'], ENT_QUOTES, 'UTF-8'),
    ];

// Возвращаем финальный HTML-текст письма, полученный путём замены всех маркеров в выбранном языковом шаблоне на реальные значения из массива $replacements.
    return str_replace(array_keys($replacements), array_values($replacements), $L[$template_key]);
}

// ======================= PAID PAYMENTS =======================
// Этот блок обрабатывает все платежи, которые были успешно оплачены в платёжной системе и относятся к модулю payordersmarket, чтобы перевести их в статус завершённых и разослать уведомления продавцу и покупателю.

/* ======================= PAID PAYMENTS ======================= */

// Получаем из репозитория платежей все записи, относящиеся к payordersmarket, которые имеют статус paid, то есть деньги по ним успешно поступили, но логика модуля ещё не была выполнена.
$paysInMarket = PaymentRepository::getInstance()->getByCondition([
// Условие фильтрации по области платежа, чтобы выбрать только платежи, принадлежащие рынку payordersmarket, а не другим модулям сайта.
    'pay_area'   => "pay_area = 'payordersmarket'",
// Условие фильтрации по статусу платежа, чтобы выбрать только те платежи, которые отмечены как оплаченные платёжной системой.
    'pay_status' => "pay_status = 'paid'"
]);

// Проверяем, что массив оплаченных платежей не пустой, чтобы не выполнять дальнейшую обработку, если в системе нет новых оплаченных заказов.
if ($paysInMarket) {
// Перебираем каждый найденный платёж, потому что каждый платёж соответствует одному заказу и должен быть обработан отдельно.
    foreach ($paysInMarket as $pay) {

// Извлекаем ID заказа из поля pay_code платежа и приводим его к целому числу, чтобы использовать его как идентификатор заказа в базе данных.
        $order_id = (int)$pay['pay_code'];

// Пытаемся перевести платёж в статус DONE через PaymentService, чтобы отметить его как полностью обработанный и избежать повторной обработки этого же платежа.
        if (!PaymentService::getInstance()->setStatus($pay['pay_id'], PaymentDictionary::STATUS_DONE, null)) {
// Если смена статуса не удалась, пропускаем этот платёж и переходим к следующему, чтобы не нарушать целостность данных.
            continue;
        }

// Обновляем запись заказа в таблице payordersmarket, устанавливая время оплаты и статус paid, чтобы заказ был помечен как оплаченный на уровне торговой площадки.
        $db->update($db_payordersmarket, [
// Записываем текущий Unix timestamp в поле order_paid, фиксируя момент, когда заказ был признан оплаченным системой.
            'order_paid'   => (int)$sys['now'],
// Устанавливаем статус заказа как paid, чтобы другие части системы знали, что заказ успешно оплачен.
            'order_status' => 'paid'
// Ограничиваем обновление конкретным заказом по его ID, чтобы не изменить данные других заказов.
        ], "order_id = $order_id");

// Загружаем полную запись заказа из базы данных, чтобы получить все его поля, включая пользователя, продавца, сумму и email.
        $order = $db->query("SELECT * FROM $db_payordersmarket WHERE order_id = ?", [$order_id])->fetch();
// Если заказ по данному ID не найден, прекращаем обработку этого платежа, так как невозможно продолжать без данных заказа.
        if (!$order) {
// Переходим к следующему платежу, не выполняя дальнейшие действия для отсутствующего заказа.
            continue;
        }

// Выполняем запрос к базе данных для получения всех товаров, входящих в заказ, включая их ID, названия, количество и данные маркетплейса для формирования ссылок.
        $items_res = $db->query(
// Выбираем из таблицы позиций заказа и связанной таблицы market данные, необходимые для генерации кликабельных ссылок на товары.
            "SELECT oi.order_item_productid, oi.order_item_title, oi.order_item_qty,
                    m.fieldmrkt_cat, m.fieldmrkt_alias
             FROM $db_payordersmarket_order_items AS oi
             LEFT JOIN $db_market AS m ON m.fieldmrkt_id = oi.order_item_productid
             WHERE oi.order_item_orderid = ?",
            [$order_id]
        );

// Инициализируем массив товаров, который будет передан в функцию генерации email для подстановки в шаблон писем.
        $items = [];
// Перебираем все строки результата запроса товаров, чтобы преобразовать их в унифицированный массив, используемый модулем писем.
        while ($item = $items_res->fetch()) {
// Инициализируем переменную URL пустой строкой, потому что не каждый товар может иметь страницу в маркете.
            $url = '';
// Проверяем, что товар имеет productid, то есть связан с реальной позицией в маркетплейсе.
            if ($item['order_item_productid']) {
// Формируем параметры URL либо по алиасу, либо по ID товара, чтобы создать корректную ссылку на страницу товара в маркете.
                $url_params = !empty($item['fieldmrkt_alias'])
                    ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']]
                    : ['c' => $item['fieldmrkt_cat'], 'id' => $item['order_item_productid']];
// Генерируем абсолютный URL на страницу товара, чтобы ссылка в письме была кликабельной из любого почтового клиента.
                $url = COT_ABSOLUTE_URL . cot_url('market', $url_params, '', true);
            }

// Добавляем сформированную позицию товара в массив $items в унифицированном формате, который ожидает функция генерации email.
            $items[] = [
// ID товара, используемый для отображения и построения ссылок.
                'productid' => $item['order_item_productid'],
// Название товара, которое будет показано в письме.
                'title'     => $item['order_item_title'],
// Количество единиц данного товара в заказе.
                'qty'       => $item['order_item_qty'],
// URL страницы товара или пустая строка, если товар не имеет публичной страницы.
                'url'       => $url
            ];
        }

// Загружаем данные продавца из таблицы пользователей, чтобы получить его имя и email для отправки уведомления.
        $seller = $db->query("SELECT user_name, user_email FROM $db_users WHERE user_id = ?", [$order['order_seller']])->fetch();
// Если покупатель зарегистрирован, загружаем его имя и email, иначе используем email заказа как имя и адрес получателя для гостевого заказа.
        $buyer = ($order['order_userid'] > 0)
            ? $db->query("SELECT user_name, user_email FROM $db_users WHERE user_id = ?", [$order['order_userid']])->fetch()
            : ['user_name' => $order['order_email'], 'user_email' => $order['order_email']];

// Записываем имя продавца в массив заказа, чтобы функция генерации письма могла корректно подставить {SELLER_NAME} в шаблоне.
        $order['seller_name'] = $seller['user_name'] ?? 'Продавец';
// Записываем имя покупателя или его email в массив заказа, чтобы функция генерации письма могла корректно подставить {BUYER_NAME} в шаблоне.
        $order['buyer_name']  = $buyer['user_name'] ?? 'Покупатель';

// Генерируем HTML-тело письма для продавца об успешной оплате, используя данные заказа, список товаров и тип письма seller_paid.
        $body_seller = payordersmarket_generate_paid_email($order, $items, 'seller_paid');
// Проверяем, что тело письма успешно сгенерировано, прежде чем пытаться отправить email продавцу.
        if ($body_seller) {
// Отправляем письмо продавцу, используя его email, тему письма из языкового файла и с подстановкой номера заказа, и сгенерированное HTML-тело.
            payordersmarket_send_email(
                $seller['user_email'],
                cot_rc($L['payordersmarket_paid_mail_toseller_header'], ['order_id' => $order['order_id']]),
                $body_seller
            );
        }

// Генерируем HTML-тело письма для покупателя об успешной оплате, используя тот же заказ и товары, но с типом customer_paid.
        $body_customer = payordersmarket_generate_paid_email($order, $items, 'customer_paid');
// Проверяем, что тело письма для покупателя было успешно сгенерировано, чтобы не отправлять пустое или некорректное письмо.
        if ($body_customer) {
// Отправляем письмо покупателю, используя его email, тему письма из языкового файла и подстановку ID заказа, а также HTML-тело письма.
            payordersmarket_send_email(
                $buyer['user_email'],
                cot_rc($L['payordersmarket_paid_mail_tocustomer_header'], ['order_id' => $order['order_id']]),
                $body_customer
            );
        }

// Вызываем все плагины-расширения, подписанные на событие payordersmarket.order.paid, чтобы сторонние модули могли выполнить свои действия при оплате заказа.
        foreach (cot_getextplugins('payordersmarket.order.paid') as $pl) {
// Подключаем файл плагина, позволяя ему выполнить произвольную бизнес-логику после того, как заказ был успешно оплачен и обработан.
            include $pl;
        }
    }
}

// ======================= ZERO COST ORDERS =======================
// Этот блок отвечает за автоматическую обработку заказов с нулевой стоимостью, если включена соответствующая настройка, чтобы такие заказы сразу переводились в статус "оплачен" и уведомления рассылались пользователю и продавцу.

/* Проверяем, разрешено ли системой принимать заказы с нулевой стоимостью, чтобы не обрабатывать их, если администратор отключил такую возможность. */
if ($cfg['plugin']['payordersmarket']['acceptzerocostorders']) {

// Получаем из базы все заказы со статусом 'new', у которых стоимость равна нулю или меньше, чтобы сразу перевести их в оплаченные.
    $zero_orders = $db->query("SELECT * FROM $db_payordersmarket WHERE order_status='new' AND order_cost <= 0")->fetchAll();

// Перебираем каждый найденный нулевой заказ, чтобы обработать их отдельно, формируя уведомления и обновляя статус.
    foreach ($zero_orders as $order) {

// Обновляем запись заказа в таблице payordersmarket, устанавливая текущее время как время оплаты и переводя статус заказа в 'paid'.
        $db->update($db_payordersmarket, [
// Текущее время в формате Unix timestamp фиксируется в поле order_paid, чтобы система знала момент обработки заказа.
            'order_paid'   => (int)$sys['now'],
// Статус заказа переводится в 'paid', чтобы все дальнейшие процессы воспринимали заказ как успешно оплаченный.
            'order_status' => 'paid'
// Обновление производится только для конкретного заказа по его ID, чтобы не повлиять на другие записи.
        ], "order_id = " . (int)$order['order_id']);

// Запрашиваем все позиции заказа и связанные данные из маркетплейса, чтобы подготовить ссылки на товары и корректно сформировать список для письма.
        $items_res = $db->query(
            "SELECT oi.order_item_productid, oi.order_item_title, oi.order_item_qty,
                    m.fieldmrkt_cat, m.fieldmrkt_alias
             FROM $db_payordersmarket_order_items AS oi
             LEFT JOIN $db_market AS m ON m.fieldmrkt_id = oi.order_item_productid
             WHERE oi.order_item_orderid = ?",
            [$order['order_id']]
        );

// Инициализируем массив товаров, который будет использоваться функцией генерации писем для подстановки в шаблон.
        $items = [];
// Перебираем все строки результата запроса товаров, чтобы собрать единый массив с информацией о каждом товаре для дальнейшей обработки.
        while ($item = $items_res->fetch()) {
// Инициализируем переменную URL пустой строкой, так как не все товары могут иметь публичную страницу в маркетплейсе.
            $url = '';
// Проверяем, что товар имеет идентификатор productid, чтобы корректно построить ссылку на его страницу в маркете.
            if ($item['order_item_productid']) {
// Формируем параметры URL для генерации ссылки: либо используя алиас, если он задан, либо используя ID товара, чтобы ссылка была корректной.
                $url_params = !empty($item['fieldmrkt_alias'])
                    ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']]
                    : ['c' => $item['fieldmrkt_cat'], 'id' => $item['order_item_productid']];
// Генерируем абсолютный URL на страницу товара в маркетплейсе, чтобы ссылка в письме была кликабельной и корректной.
                $url = COT_ABSOLUTE_URL . cot_url('market', $url_params, '', true);
            }

// Добавляем сформированную позицию товара в массив $items в унифицированном формате, ожидаемом функцией генерации писем.
            $items[] = [
// ID товара, необходимое для отображения и построения ссылок в письме.
                'productid' => $item['order_item_productid'],
// Название товара, которое будет вставлено в письмо.
                'title'     => $item['order_item_title'],
// Количество единиц товара в заказе.
                'qty'       => $item['order_item_qty'],
// URL страницы товара для ссылки в письме, либо пустая строка, если товара нет на маркетплейсе.
                'url'       => $url
            ];
        }

// Загружаем данные продавца (имя и email) из таблицы пользователей, чтобы использовать их для отправки уведомления.
        $seller = $db->query("SELECT user_name, user_email FROM $db_users WHERE user_id = ?", [$order['order_seller']])->fetch();
// Если покупатель зарегистрирован, получаем его имя и email, иначе используем email, указанный в заказе для гостя.
        $buyer = ($order['order_userid'] > 0)
            ? $db->query("SELECT user_name, user_email FROM $db_users WHERE user_id = ?", [$order['order_userid']])->fetch()
            : ['user_name' => $order['order_email'], 'user_email' => $order['order_email']];

// Подставляем имя продавца в массив заказа, чтобы шаблон письма мог корректно отобразить {SELLER_NAME}.
        $order['seller_name'] = $seller['user_name'] ?? 'Продавец';
// Подставляем имя покупателя или email, чтобы шаблон письма корректно отображал {BUYER_NAME}.
        $order['buyer_name']  = $buyer['user_name'] ?? 'Покупатель';

// Генерируем тело письма для продавца о нулевом заказе с типом 'seller_paid', используя список товаров и данные заказа.
        $body_seller = payordersmarket_generate_paid_email($order, $items, 'seller_paid');
// Проверяем, что письмо для продавца успешно сгенерировано, чтобы не отправлять пустое письмо.
        if ($body_seller) {
// Отправляем письмо продавцу с его email, темой из языкового файла и сгенерированным HTML-телом письма.
            payordersmarket_send_email(
                $seller['user_email'],
                cot_rc($L['payordersmarket_paid_mail_toseller_header'], ['order_id' => $order['order_id']]),
                $body_seller
            );
        }

// Генерируем тело письма для покупателя с типом 'customer_paid', чтобы уведомить о статусе оплаченного нулевого заказа.
        $body_customer = payordersmarket_generate_paid_email($order, $items, 'customer_paid');
// Проверяем, что письмо покупателю успешно сгенерировано, чтобы не отправлять пустое или некорректное письмо.
        if ($body_customer) {
// Отправляем письмо покупателю с его email, темой из языкового файла и сгенерированным HTML-телом письма.
            payordersmarket_send_email(
                $buyer['user_email'],
                cot_rc($L['payordersmarket_paid_mail_tocustomer_header'], ['order_id' => $order['order_id']]),
                $body_customer
            );
        }

// Вызываем все подключенные плагины, подписанные на событие payordersmarket.order.paid, чтобы сторонние модули могли выполнить свои действия после оплаты.
        foreach (cot_getextplugins('payordersmarket.order.paid') as $pl) {
// Подключаем и выполняем код плагина, расширяющий стандартную обработку успешного заказа.
            include $pl;
        }
    }
}

// ======================= WARRANTY DONE =======================
// Этот блок отвечает за завершение заказов после окончания гарантийного срока, перевод их в статус 'done', начисление выплат продавцу и налогов, а также отправку уведомлений.

/* Рассчитываем гарантийный период в секундах, умножая количество дней из настроек плагина на количество секунд в дне (86400), чтобы корректно фильтровать устаревшие заказы. */
$warranty_seconds = $cfg['plugin']['payordersmarket']['warranty'] * 86400;

/* Получаем из базы все заказы, которые имеют статус 'paid' и дата оплаты которых + гарантийный срок меньше текущего времени, чтобы обработать завершение заказа. */
$done_orders = $db->query(
    "SELECT * FROM $db_payordersmarket
     WHERE order_status='paid' AND order_paid + ? < ?",
    [$warranty_seconds, $sys['now']]
)->fetchAll();

// Перебираем каждый заказ, который завершился по гарантийному сроку, чтобы выполнить выплаты и уведомления.
foreach ($done_orders as $order) {

// Получаем все позиции заказа и связанные с ними данные из маркетплейса для генерации ссылок на товары в письмах и расчета информации о продажах.
    $items_res = $db->query(
        "SELECT oi.order_item_productid, oi.order_item_title, oi.order_item_qty,
                m.fieldmrkt_cat, m.fieldmrkt_alias
         FROM $db_payordersmarket_order_items AS oi
         LEFT JOIN $db_market AS m ON m.fieldmrkt_id = oi.order_item_productid
         WHERE oi.order_item_orderid = ?",
        [$order['order_id']]
    );

// Инициализируем массив товаров для последующей генерации письма с деталями заказа.
    $items = [];
// Перебираем все позиции заказа для формирования единого массива с полями productid, title, qty и URL страницы товара.
    while ($item = $items_res->fetch()) {
// Инициализируем URL пустой строкой на случай отсутствия публичной страницы товара в маркетплейсе.
        $url = '';
// Проверяем наличие ID товара, чтобы корректно сформировать ссылку на его страницу.
        if ($item['order_item_productid']) {
// Формируем параметры ссылки на товар: либо через алиас категории и товара, либо через ID товара, чтобы ссылка была кликабельной.
            $url_params = !empty($item['fieldmrkt_alias'])
                ? ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']]
                : ['c' => $item['fieldmrkt_cat'], 'id' => $item['order_item_productid']];
// Генерируем абсолютный URL на страницу товара, чтобы вставлять его в письма и уведомления.
            $url = COT_ABSOLUTE_URL . cot_url('market', $url_params, '', true);
        }

// Добавляем позицию товара в массив $items в формате, ожидаемом функцией генерации писем.
        $items[] = [
            'productid' => $item['order_item_productid'],
            'title'     => $item['order_item_title'],
            'qty'       => $item['order_item_qty'],
            'url'       => $url
        ];
    }

// Получаем данные продавца (имя и email) из базы пользователей, чтобы использовать их при отправке уведомлений и выплатах.
    $seller = $db->query("SELECT user_name, user_email FROM $db_users WHERE user_id = ?", [$order['order_seller']])->fetch();
// Подставляем имя продавца в массив заказа для корректного отображения в шаблоне письма.
    $order['seller_name'] = $seller['user_name'] ?? 'Продавец';

// Проверяем, что стоимость заказа больше нуля, чтобы выполнять начисление выплат и налогов только при реальной стоимости.
    if ($order['order_cost'] > 0) {

// Рассчитываем сумму к выплате продавцу, вычитая процент комиссии (налога) из стоимости заказа, чтобы начислить чистый доход.
        $summ = $order['order_cost'] - ($order['order_cost'] * $cfg['plugin']['payordersmarket']['tax'] / 100);

// Формируем массив данных для вставки в таблицу выплат $db_payments, чтобы зарегистрировать выплату продавцу в системе.
        $payinfo = [
            'pay_userid' => $order['order_seller'], // ID пользователя, который получит выплату (продавец)
            'pay_area'   => 'balance', // Тип области платежа — внутренняя балансная запись
            'pay_code'   => 'payordersmarket:' . $order['order_id'], // Код операции для идентификации платежа
            'pay_summ'   => $summ, // Сумма выплаты продавцу после вычета налога
            'pay_cdate'  => $sys['now'], // Дата создания записи выплаты
            'pay_pdate'  => $sys['now'], // Дата проведения выплаты
            'pay_adate'  => $sys['now'], // Дата фактического начисления
            'pay_status' => 'done', // Статус платежа — завершено
            'pay_desc'   => cot_rc($L['payordersmarket_done_payments_desc'], ['order_id' => $order['order_id']]) // Описание операции с подстановкой номера заказа
        ];
// Вставляем запись о выплате продавцу в таблицу выплат, чтобы зафиксировать факт передачи средств.
        $db->insert($db_payments, $payinfo);

// Проверяем, нужно ли начислить налог администратору, если установлен adminid и налог больше 0, чтобы корректно вести бухгалтерию.
        if ($cfg['plugin']['payordersmarket']['adminid'] > 0 && $cfg['plugin']['payordersmarket']['tax'] > 0) {
// Рассчитываем сумму налога как процент от стоимости заказа для перевода на счет администратора.
            $tax_sum = $order['order_cost'] * $cfg['plugin']['payordersmarket']['tax'] / 100;
// Устанавливаем получателем выплаты администратора.
            $payinfo['pay_userid'] = $cfg['plugin']['payordersmarket']['adminid'];
// Устанавливаем сумму выплаты как рассчитанный налог.
            $payinfo['pay_summ']   = $tax_sum;
// Формируем описание платежа с подстановкой номера заказа для учета налога.
            $payinfo['pay_desc']  = cot_rc($L['payordersmarket_tax_payments_desc'], ['order_id' => $order['order_id']]);
// Вставляем запись о выплате налога администратору в таблицу выплат.
            $db->insert($db_payments, $payinfo);
        }

// Генерируем HTML письмо продавцу с типом 'seller_done', чтобы уведомить о завершении сделки и окончательном начислении средств.
        $body = payordersmarket_generate_paid_email($order, $items, 'seller_done');
// Проверяем, что тело письма успешно сгенерировано, чтобы не отправлять пустое письмо.
        if ($body) {
// Отправляем письмо продавцу на его email с заголовком из языкового файла и сгенерированным HTML телом письма.
            payordersmarket_send_email(
                $seller['user_email'],
                cot_rc($L['payordersmarket_done_mail_toseller_header'], ['order_id' => $order['order_id']]),
                $body
            );
        }
    }

// Обновляем запись заказа, устанавливая дату завершения и переводя статус заказа в 'done', чтобы система считала заказ окончательно закрытым.
    $db->update($db_payordersmarket, [
        'order_done'   => $sys['now'], // Время завершения заказа
        'order_status' => 'done' // Новый статус заказа
    ], "order_id = " . (int)$order['order_id']);

// Подключаем все плагины, подписанные на событие 'payordersmarket.order.done', чтобы сторонние модули могли выполнить свои действия после завершения заказа.
    foreach (cot_getextplugins('payordersmarket.order.done') as $pl) {
// Включаем файл плагина для выполнения дополнительной логики, связанной с завершением заказа.
        include $pl;
    }
}
