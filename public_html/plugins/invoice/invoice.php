<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=standalone
 * [END_COT_EXT]
 */
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.php
 * Purpose: Registers Hooks standalone for system\extensions\ExtensionsService.php (public function getPublicPageUrl)
 * Date: January 13th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */
defined('COT_CODE') or die('Wrong URL.');

// Plugin requirements autoload
require_once cot_incfile('invoice', 'plug');
require_once cot_langfile('invoice', 'plug');
require_once cot_incfile('payments', 'module');

global $db_invoices, $db_invoices_ways;
Cot::$db->registerTable('invoices');
Cot::$db->registerTable('invoices_ways');

// Получаем параметры
$pid = cot_import('pid', 'G', 'INT');
$id = cot_import('id', 'G', 'INT');
$hash = cot_import('hash', 'G', 'ALP');
$a = cot_import('a', 'G', 'ALP');
/* =============================================
   Работа с конкретной заявкой по id + hash
   ============================================= */
if ($id > 0 && !empty($hash))
{
    $invoice = $db->query("
        SELECT i.*, w.way_name, w.way_currency, w.way_wallet, w.way_network, w.way_note, w.way_rate
        FROM $db_invoices AS i
        LEFT JOIN $db_invoices_ways AS w ON w.way_id = i.inv_way_id
        WHERE i.inv_id = ?
    ", [$id])->fetch();

    if (!$invoice)
    {
        cot_die_message(404, true, '', 'Заявка не найдена');
    }

// Админу пропускаем проверку хэша полностью
    if (!$usr['isadmin'])
    {
		// Проверка 1: хэш правильный
		cot_block($hash === md5($id . $invoice['inv_userid']));

		// Проверка 2: текущий пользователь — владелец заявки (самое важное!)
		cot_block($usr['id'] > 0 && $usr['id'] == $invoice['inv_userid']);
    }

    $inv_num = $invoice['inv_nomer'];

    $send_amount = ($invoice['way_rate'] > 0)
        ? round($invoice['inv_cost'] * $invoice['way_rate'], 8)
        : $invoice['inv_cost'];

    $display_currency = $invoice['way_currency'] ?: 'USD';

    switch ($a)
    {
        case 'claim':
            $db->update($db_invoices, ['inv_status' => 'claimed'], "inv_id = $id");

            $subject = cot_rc($L['invoice_mail_claimed_subject'], ['inv_num' => $inv_num]);

            $body = cot_rc($L['invoice_mail_claimed_body'], [
                'inv_username' => $usr['name'],
                'inv_num' => $inv_num,
                'inv_cost' => $invoice['inv_cost'],
                'inv_valuta' => $cfg['payments']['valuta'],
                'inv_way_name' => $invoice['way_name'] ?: '—',
                'inv_way_currency' => $display_currency,
                'inv_way_rate' => number_format($invoice['way_rate'], 9),
                'inv_send_amount' => number_format($send_amount, 8, '.', ''),
                'inv_currency' => $display_currency,
                'inv_comment' => $invoice['inv_comment'] ?: '—',
                'inv_admin_url' => COT_ABSOLUTE_URL . cot_url('admin', 'm=other&p=invoice', '', true)
            ]);

            invoice_send_email($cfg['adminemail'], $subject, $body);

            cot_redirect(cot_url('invoice', ['id' => $id, 'hash' => $hash], '', true));
            break;

        default: // preview
            $t->assign([
                'INV_NUM' => $inv_num,
                'INV_COST' => $invoice['inv_cost'],
                'INV_WAY_NAME' => $invoice['way_name'] ?: '—',
                'INV_WAY_CURRENCY' => $display_currency,
                'INV_WAY_WALLET' => $invoice['way_wallet'] ?: '—',
                'INV_WAY_NETWORK' => $invoice['way_network'] ?: '—',
                'INV_WAY_NOTE' => $invoice['way_note'] ? htmlspecialchars($invoice['way_note']) : '',
                'INV_COMMENT' => $invoice['inv_comment'],
                'INV_ADM_COMMENT' => $invoice['inv_adm_comment'] ? htmlspecialchars($invoice['inv_adm_comment']) : '',
                'INV_STATUS' => $invoice['inv_status'],
                'INV_LOCALSTATUS' => $L['invoice_status_' . $invoice['inv_status']],
                'INV_CLAIM_URL' => cot_url('invoice', ['id' => $id, 'hash' => $hash, 'a' => 'claim']),
                'INV_WAY_RATE' => number_format($invoice['way_rate'], 9),
                'INV_SEND_AMOUNT' => number_format($send_amount, 8, '.', ''),
                'INV_SEND_CURRENCY' => $display_currency,
            ]);

            cot::$out['subtitle'] = $L['invoice_preview'] . ' №' . $inv_num;
            $t->parse('MAIN.INVOICE');
            break;
    }
}
// =============================================
// Создание заявки под конкретный платеж (payments)
// =============================================
elseif ($pid > 0)
{
    $payment = cot_payments_payinfo($pid);
    cot_block($payment, 'Payment not found');
    cot_block($usr['id'] == $payment['pay_userid'], 'Access denied');
    cot_block(in_array($payment['pay_status'], ['new', 'process']), 'Status ok');

    $summ = $payment['pay_summ'];

    $ways = invoice_get_ways(true);

    if ($a === 'send')
    {
        $rinv = [
            'inv_pid' => $pid,
            'inv_userid' => $usr['id'],
            'inv_date' => $sys['now'],
            'inv_cost' => $summ,
            'inv_way_id' => cot_import('rway_id', 'P', 'INT'),
            'inv_comment' => cot_import('rcomment', 'P', 'TXT'),
        ];

        cot_check(empty($rinv['inv_way_id']), $L['invoice_select_way']);

        if (!cot_error_found())
        {
            $maxnomer = (int)$db->query("SELECT MAX(inv_nomer) FROM $db_invoices")->fetchColumn();
            $rinv['inv_nomer'] = $maxnomer + 1;

            $db->insert($db_invoices, $rinv);
            $new_id = $db->lastInsertId();

            cot_payments_updatestatus($pid, 'process', 'Заявка создана #' . $rinv['inv_nomer']);

            $inv_num = $rinv['inv_nomer'];

            $way = $db->query("
                SELECT way_name, way_currency, way_rate, way_wallet, way_network, way_note, way_url
                FROM $db_invoices_ways
                WHERE way_id = ?
            ", [$rinv['inv_way_id']])->fetch();

            $way_currency = $way['way_currency'] ?: 'USD';
            $way_rate = (float)($way['way_rate'] ?: 1.0);

            $send_amount = ($way_rate > 0)
                ? round($summ * $way_rate, 8)
                : $summ;

            // Email администратору
            $subject_admin = cot_rc($L['invoice_mail_newinvoice_subject_admin'], ['inv_num' => $inv_num]);
            $body_admin = cot_rc($L['invoice_mail_newinvoice_body_admin'], [
                'inv_num' => $inv_num,
                'inv_cost' => $summ,
                'inv_valuta' => $cfg['payments']['valuta'],
                'inv_way_name' => $way['way_name'] ?? '—',
                'inv_way_currency' => $way_currency,
                'inv_way_rate' => number_format($way_rate, 9),
                'inv_send_amount' => number_format($send_amount, 8, '.', ''),
                'inv_currency' => $way_currency,
                'inv_wallet' => $way['way_wallet'] ?? '—',
                'inv_network' => $way['way_network'] ?? '—',
                'inv_note' => $way['way_note'] ?? '—',
                'inv_url' => COT_ABSOLUTE_URL . cot_url('admin', 'm=other&p=invoice', '', true),
                'inv_user_name' => $usr['name'],
                'inv_comment' => $rinv['inv_comment'] ?: '—'
            ]);
            invoice_send_email($cfg['adminemail'], $subject_admin, $body_admin);

            // Email пользователю
            $subject_user = cot_rc($L['invoice_mail_newinvoice_subject'], ['inv_num' => $inv_num]);
            $body_user = cot_rc($L['invoice_mail_newinvoice_body'], [
                'inv_num' => $inv_num,
                'inv_cost' => $summ,
                'inv_valuta' => $cfg['payments']['valuta'],
                'inv_way_name' => $way['way_name'] ?? '—',
                'inv_way_currency' => $way_currency,
                'inv_way_rate' => number_format($way_rate, 9),
                'inv_send_amount' => number_format($send_amount, 8, '.', ''),
                'inv_currency' => $way_currency,
                'inv_wallet' => $way['way_wallet'] ?? '—',
                'inv_network' => $way['way_network'] ?? '—',
                'inv_note' => $way['way_note'] ?? '—',
                'inv_url' => COT_ABSOLUTE_URL . cot_url('invoice', 'id='.$new_id.'&hash='.md5($new_id.$usr['id']), '', true),
                'inv_comment' => $rinv['inv_comment'] ?: '—'
            ]);

            $user_email = Cot::$usr['profile']['user_email'] ?? '';
            if (!empty($user_email)) {
                invoice_send_email($user_email, $subject_user, $body_user);
            }

            cot_redirect(cot_url('invoice', ['id' => $new_id, 'hash' => md5($new_id . $usr['id'])], '', true));
        }

        cot_redirect(cot_url('invoice', ['pid' => $pid], '', true));
    }

    $t->assign([
        'FORM_ACTION_URL' => cot_url('invoice', ['pid' => $pid, 'a' => 'send']),
        'WAYS' => $ways,
        'PAY_SUMM_DISPLAY'=> $summ,
    ]);

    foreach ($ways as $way)
    {
        $t->assign([
            'ROW_WAYS_WAY_ID' => $way['way_id'],
            'ROW_WAYS_WAY_NAME' => htmlspecialchars($way['way_name']),
            'ROW_WAYS_WAY_CURRENCY'=> htmlspecialchars($way['way_currency']),
            'ROW_WAYS_WAY_WALLET' => htmlspecialchars($way['way_wallet']),
            'ROW_WAYS_WAY_NETWORK' => htmlspecialchars($way['way_network'] ?: '—'),
            'ROW_WAYS_WAY_URL' => $way['way_url'] ? '<a href="' . htmlspecialchars($way['way_url']) . '" target="_blank">Перейти</a>' : '—',
            'ROW_WAYS_WAY_NOTE' => $way['way_note'] ? nl2br(htmlspecialchars($way['way_note'])) : '—',
            'ROW_WAYS_WAY_RATE' => number_format($way['way_rate'], 9),
            'ROW_WAYS_DATA_RATE' => $way['way_rate'],
            'ROW_WAYS_DATA_CURRENCY' => htmlspecialchars($way['way_currency'] ?: 'USD'),
        ]);

        $t->parse('MAIN.FORM.ROW_WAYS');
    }

    cot_display_messages($t, 'MAIN.FORM');
    cot::$out['subtitle'] = $L['invoice_creating'];
    $t->parse('MAIN.FORM');
}
// =============================================
// Список всех заявок пользователя
// =============================================
else
{
	// ADDED: запрет доступа гостям
    cot_block($usr['id'] > 0);

    // ADDED: защита от подмены сессии — получаем user_id только из $usr
    //$userid = (int)$usr['id'];
	
    $invoices = $db->query("
        SELECT i.*, w.way_name, w.way_currency, w.way_rate
        FROM $db_invoices AS i
        LEFT JOIN $db_invoices_ways AS w ON w.way_id = i.inv_way_id
        WHERE i.inv_userid = ?
        ORDER BY i.inv_id DESC
    ", [$usr['id']])->fetchAll();

    foreach ($invoices as $inv)
    {
        $inv_num = $inv['inv_nomer'];

        $send_amount = ($inv['way_rate'] > 0)
            ? round($inv['inv_cost'] * $inv['way_rate'], 8)
            : $inv['inv_cost'];

        $display_currency = $inv['way_currency'] ?: 'USD';

        $t->assign([
            'INV_ROW_ID' => $inv['inv_id'],
            'INV_ROW_PAYMENTS_ID' => $inv['inv_pid'],
            'INV_ROW_URL' => cot_url('invoice', ['id' => $inv['inv_id'], 'hash' => md5($inv['inv_id'] . $inv['inv_userid'])]),
            'INV_ROW_NUM' => $inv_num,
            'INV_ROW_COST' => $inv['inv_cost'],
            'INV_ROW_WAY_NAME' => $inv['way_name'] ?: '—',
            'INV_ROW_WAY_CURRENCY'=> $display_currency,
            'INV_ROW_COMM_TEXT' => $inv['inv_comment'],
            'INV_ROW_ADM_COMMENT' => $inv['inv_adm_comment'] ? htmlspecialchars(cot_cutstring($inv['inv_adm_comment'], 120)) : '',
            'INV_ROW_DATE_CREATED'=> cot_date('d.m.Y, H:i', $inv['inv_date']),
            'INV_ROW_DATE_DONE' => cot_date('d.m.Y, H:i', $inv['inv_pdate']),
            'INV_ROW_STATUS' => $inv['inv_status'],
            'INV_ROW_LOCALSTATUS' => $L['invoice_status_' . $inv['inv_status']],
            'INV_ROW_SEND_AMOUNT' => number_format($send_amount, 8, '.', '') . ' ' . $display_currency, // <-- обновлено: точность 8 знаков
            'INV_ROW_WAY_RATE' => number_format($inv['way_rate'], 9),
        ]);

        $t->parse('MAIN.INVOICES.INV_ROW');
    }

    cot::$out['subtitle'] = $L['invoice_list'];
    $t->parse('MAIN.INVOICES');
}