<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=tools
 * [END_COT_EXT]
 */
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.admin.php
 * Purpose: Registers Hooks tools for system\extensions\ExtensionsService.php (public function getAdminPageUrl)
 * Date: January 13th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */
defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('invoice', 'plug');

// Импорт современных классов payments
use cot\modules\payments\dictionaries\PaymentDictionary;
use cot\modules\payments\Services\PaymentService;

// Инициализация сервиса
$paymentService = PaymentService::getInstance();

// Получаем параметры
$n = cot_import('n', 'G', 'ALP');
$a = cot_import('a', 'G', 'ALP');
$id = cot_import('id', 'G', 'INT');

$t = new XTemplate(cot_tplfile('invoice.admin', 'plug'));

/* =============================================
   СПИСОК ВСЕХ ЗАЯВОК (главная страница)
   ============================================= */
if (empty($n))
{
    if (empty($a))
    {
        // Получаем заявки + название способа + курс
        $invs = $db->query("
            SELECT i.*, u.user_name, u.user_email, w.way_name, w.way_currency, w.way_rate
            FROM $db_invoices AS i
            LEFT JOIN $db_payments AS p ON p.pay_id = i.inv_pid
            LEFT JOIN $db_users AS u ON u.user_id = i.inv_userid
            LEFT JOIN $db_invoices_ways AS w ON w.way_id = i.inv_way_id
            ORDER BY i.inv_id DESC
        ")->fetchAll();

        foreach ($invs as $inv)
        {
            $inv_num = $inv['inv_nomer'];

            $t->assign(cot_generate_usertags($inv['inv_userid'], 'INV_ROW_USER_'));

            // Рассчитываем сумму к отправке
            $send_amount = ($inv['way_rate'] > 0)
                ? round($inv['inv_cost'] / $inv['way_rate'], 2)
                : $inv['inv_cost'];

            $t->assign([
                'INV_ROW_ID' => $inv['inv_id'],
                'INV_ROW_PID' => $inv['inv_pid'],
                'INV_ROW_URL' => cot_url('invoice', 'id='.$inv['inv_id'].'&hash='.md5($inv['inv_id'].$inv['inv_userid'])),
                'INV_ROW_NUM' => $inv_num,
                'INV_ROW_COST' => $inv['inv_cost'],
                'INV_ROW_WAY_NAME' => $inv['way_name'] ?: '—',
                'INV_ROW_WAY_CURRENCY'=> $inv['way_currency'] ?: '—',
                'INV_ROW_WAY_RATE' => number_format($inv['way_rate'], 9), // <-- обновлено: курс с 9 знаками после запятой
                'INV_ROW_SEND_AMOUNT' => number_format($send_amount, 2) . ' ' . ($inv['way_currency'] ?: 'USD'), // <-- обновлено: сумма к отправке
                'INV_ROW_STATUS' => $inv['inv_status'],
                'INV_ROW_LOCALSTATUS' => $L['invoice_status_'.$inv['inv_status']],
                'INV_ROW_EDIT_URL' => cot_url('admin', 'm=other&p=invoice&a=edit&id='.$inv['inv_id'], '', true),
                'INV_ROW_PAID_URL' => cot_confirm_url(cot_url('admin', 'm=other&p=invoice&a=paid&id='.$inv['inv_id'].'&'.cot_xg(), '', true), 'admin'),
                'INV_ROW_DELETE_URL' => cot_confirm_url(cot_url('admin', 'm=other&p=invoice&a=delete&id='.$inv['inv_id'].'&'.cot_xg(), '', true), 'admin')
            ]);

            $t->parse('MAIN.INVOICES.INV_ROW');
        }

        $t->parse('MAIN.INVOICES');
    }

/* =============================================
   ПОДТВЕРЖДЕНИЕ ОПЛАТЫ ЗАЯВКИ (a=paid)
   ============================================= */
elseif ($a == 'paid')
{
    cot_check_xg();

    $sql = $db->query("
        SELECT i.*, u.user_id, u.user_name, u.user_email, w.way_name, w.way_currency, w.way_rate, w.way_wallet, w.way_network, w.way_note, w.way_url
        FROM $db_invoices AS i
        LEFT JOIN $db_users AS u ON u.user_id = i.inv_userid
        LEFT JOIN $db_invoices_ways AS w ON w.way_id = i.inv_way_id
        WHERE i.inv_id = ?
    ", [$id]);

    cot_die($sql->rowCount() == 0, 'Заявка не найдена');

    $inv = $sql->fetch();

    $payId = $inv['inv_pid'];

    if (empty($payId))
    {
        $rpay = [
            'pay_userid' => $inv['inv_userid'],
            'pay_area' => 'balance',
            'pay_code' => 'invoice_manual_' . $inv['inv_id'],
            'pay_summ' => $inv['inv_cost'],
            'pay_desc' => $L['invoice_statue_created_by_admin'] . ' №' . $inv['inv_nomer'],
            'pay_cdate' => $sys['now'],
            'pay_pdate' => 0,
            'pay_adate' => 0,
            'pay_status' => PaymentDictionary::STATUS_NEW,
        ];

        $db->insert($db_payments, $rpay);
        $payId = $db->lastInsertId();

        $db->update($db_invoices, ['inv_pid' => $payId], 'inv_id = ?', [$id]);
    }

    $paymentService->setStatus(
        $payId,
        PaymentDictionary::STATUS_PAID,
        'manual',
        null,
        null,
        'Admin approved invoice #' . $inv['inv_nomer']
    );

    $db->update($db_invoices, [
        'inv_status' => 'paid',
        'inv_pdate' => $sys['now']
    ], 'inv_id = ?', [$id]);

    $inv_num = $inv['inv_nomer'];

    $send_amount = ($inv['way_rate'] > 0)
        ? round($inv['inv_cost'] * $inv['way_rate'], 8)
        : $inv['inv_cost'];

    // Письмо пользователю — полный шаблон
    $subject_user = cot_rc($L['invoice_mail_paid_subject'], ['inv_num' => $inv_num]);
    $body_user = cot_rc($L['invoice_mail_paid_body'], [
        'inv_username' => $inv['user_name'],
        'inv_num' => $inv_num,
        'inv_cost' => $inv['inv_cost'],
        'inv_valuta' => $cfg['payments']['valuta'],
        'inv_way_name' => $inv['way_name'] ?: '—',
        'inv_way_currency' => $inv['way_currency'] ?: 'USD',
        'inv_way_rate' => number_format($inv['way_rate'], 9),
        'inv_send_amount' => number_format($send_amount, 8, '.', ''),
        'inv_wallet' => $inv['way_wallet'] ?: '—',
        'inv_network' => $inv['way_network'] ?: '—',
        'inv_note' => $inv['way_note'] ?: '—',
        'inv_url' => COT_ABSOLUTE_URL . cot_url('invoice', ['id' => $id, 'hash' => md5($id . $inv['inv_userid'])], '', true),
        'inv_pdate' => cot_date('d.m.Y H:i', $sys['now']),
        'inv_pay_id' => $payId,
        'inv_pay_status' => PaymentDictionary::STATUS_PAID
    ]);

    invoice_send_email($inv['user_email'], $subject_user, $body_user);

    // Письмо администратору — полный шаблон
    $subject_admin = cot_rc($L['invoice_mail_paid_subject_admin'], ['inv_num' => $inv_num]);
    $body_admin = cot_rc($L['invoice_mail_paid_body_admin'], [
        'inv_num' => $inv_num,
        'inv_user_name' => $inv['user_name'],
        'inv_cost' => $inv['inv_cost'],
        'inv_valuta' => $cfg['payments']['valuta'],
        'inv_way_name' => $inv['way_name'] ?: '—',
        'inv_way_currency' => $inv['way_currency'] ?: 'USD',
        'inv_way_rate' => number_format($inv['way_rate'], 9),
        'inv_send_amount' => number_format($send_amount, 8, '.', ''),
        'inv_wallet' => $inv['way_wallet'] ?: '—',
        'inv_network' => $inv['way_network'] ?: '—',
        'inv_note' => $inv['way_note'] ?: '—',
        'inv_url' => COT_ABSOLUTE_URL . cot_url('admin', 'm=other&p=invoice', '', true),
        'inv_pdate' => cot_date('d.m.Y H:i', $sys['now']),
        'inv_pay_id' => $payId,
        'inv_pay_status' => PaymentDictionary::STATUS_PAID
    ]);

    invoice_send_email($cfg['adminemail'], $subject_admin, $body_admin);

    cot_redirect(cot_url('admin', 'm=other&p=invoice', '', true));
}

    /* =============================================
       УДАЛЕНИЕ ЗАЯВКИ
       ============================================= */
    elseif ($a == 'delete')
    {
        cot_check_xg();
        $db->delete($db_invoices, 'inv_id = ?', [$id]);
        cot_redirect(cot_url('admin', 'm=other&p=invoice', '', true));
    }

    /* =============================================
       СОЗДАНИЕ НОВОЙ ЗАЯВКИ (a=new)
       ============================================= */
    elseif ($a == 'new')
    {
        $users = $db->query("
            SELECT user_id, user_name
            FROM $db_users
            WHERE user_maingrp > 3
            ORDER BY user_name ASC
        ")->fetchAll(PDO::FETCH_ASSOC);

        $userOptions = '';
        foreach ($users as $u)
        {
            $userOptions .= '<option value="' . htmlspecialchars($u['user_name']) . '">' . htmlspecialchars($u['user_name']) . '</option>';
        }

        $t->assign([
            'FORM_ACTION_URL' => cot_url('admin', 'm=other&p=invoice&a=add'),
            'FORM_COST' => cot_inputbox('text', 'rcost', ''),
            'FORM_SELECTUSER' => '<select name="rusername" class="form-control" required>' . $userOptions . '</select>',
            'FORM_COMMENT' => cot_textarea('rcomment', '', 5, 80),
        ]);

        cot_display_messages($t, 'MAIN.ADDINV');
        $t->parse('MAIN.ADDINV');
    }

    /* =============================================
       СОХРАНЕНИЕ НОВОЙ ЗАЯВКИ (a=add)
       ============================================= */
    elseif ($a == 'add')
    {
        $rinv = [
            'inv_cost' => cot_import('rcost', 'P', 'NUM'),
            'inv_comment' => cot_import('rcomment', 'P', 'TXT'),
            'inv_date' => $sys['now'],
        ];

        $rusername = cot_import('rusername', 'P', 'TXT');
        $user = $db->query("SELECT user_id FROM $db_users WHERE user_name = ?", [$rusername])->fetch();

        cot_check(empty($user), 'Не указан пользователь');
        cot_check(empty($rinv['inv_cost']), 'Не указана сумма');

        if (!cot_error_found())
        {
            $maxnomer = (int)$db->query("SELECT MAX(inv_nomer) FROM $db_invoices")->fetchColumn();
            $rinv['inv_nomer'] = $maxnomer + 1;
            $rinv['inv_userid'] = $user['user_id'];

            $db->insert($db_invoices, $rinv);
            $newId = $db->lastInsertId();

            $inv_num = $rinv['inv_nomer'];

            $subject_admin = cot_rc($L['invoice_mail_newinvoice_subject'], ['inv_num' => $inv_num]);
            $body_admin = cot_rc($L['invoice_mail_newinvoice_body'], [
                'inv_cost' => $rinv['inv_cost'],
                'inv_url' => COT_ABSOLUTE_URL . cot_url('admin', 'm=other&p=invoice', '', true)
            ]);

            invoice_send_email($cfg['adminemail'], $subject_admin, $body_admin);

            cot_redirect(cot_url('admin', 'm=other&p=invoice', '', true));
        }

        cot_redirect(cot_url('admin', 'm=other&p=invoice&a=new', '', true));
    }

    /* =============================================
       РЕДАКТИРОВАНИЕ ЗАЯВКИ (a=edit)
       ============================================= */
    elseif ($a == 'edit')
    {
        $sql = $db->query("
            SELECT i.*, u.user_name
            FROM $db_invoices AS i
            LEFT JOIN $db_users AS u ON u.user_id = i.inv_userid
            WHERE i.inv_id = ?
        ", [$id]);

        cot_die($sql->rowCount() == 0, 'Заявка не найдена');

        $inv = $sql->fetch();

        $t->assign([
            'FORM_ACTION_URL' => cot_url('admin', 'm=other&p=invoice&a=update&id='.$id),
            'FORM_COST' => cot_inputbox('text', 'rcost', $inv['inv_cost']),
            'FORM_USERNAME' => cot_inputbox('text', 'rusername', $inv['user_name'], 'disabled'),
            'FORM_COMMENT' => cot_textarea('rcomment', $inv['inv_comment'], 5, 80),
            'FORM_ADM_COMMENT' => ($inv['inv_status'] !== 'paid')
                ? cot_textarea('radmcomment', $inv['inv_adm_comment'], 5, 80)
                : htmlspecialchars($inv['inv_adm_comment'] ?: 'Нет комментария')
        ]);

        cot_display_messages($t, 'MAIN.EDITINV');
        $t->parse('MAIN.EDITINV');
    }
/* =============================================
   СОХРАНЕНИЕ ИЗМЕНЕНИЙ ЗАЯВКИ (a=update)
   ============================================= */
elseif ($a == 'update')
{
    $inv_status = $db->query("SELECT inv_status FROM $db_invoices WHERE inv_id = ?", [$id])->fetchColumn();
    $rinv = [
        'inv_cost' => cot_import('rcost', 'P', 'NUM'),
        'inv_comment' => cot_import('rcomment', 'P', 'TXT'),
    ];
    if ($inv_status !== 'paid')
    {
        $rinv['inv_adm_comment'] = cot_import('radmcomment', 'P', 'TXT');
    }
    cot_check(empty($rinv['inv_cost']), 'Не указана сумма');
    if (!cot_error_found())
    {
        // Проверяем, изменился ли комментарий администратора
        $old_adm_comment = $db->query("SELECT inv_adm_comment FROM $db_invoices WHERE inv_id = ?", [$id])->fetchColumn();
        $db->update($db_invoices, $rinv, 'inv_id = ?', [$id]);
        // Если комментарий администратора добавлен/изменён и статус не paid — отправляем письмо пользователю
		if ($inv_status !== 'paid' && trim($rinv['inv_adm_comment'] ?? '') !== trim($old_adm_comment ?? ''))
        //if ($inv_status !== 'paid' && trim($rinv['inv_adm_comment']) !== trim($old_adm_comment))
        {
            // Получаем данные заявки для письма
			$inv = $db->query("
				SELECT i.inv_nomer, i.inv_cost, u.user_name, u.user_email, i.inv_userid
				FROM $db_invoices AS i
				LEFT JOIN $db_users AS u ON u.user_id = i.inv_userid
				LEFT JOIN $db_invoices_ways AS w ON w.way_id = i.inv_way_id
				WHERE i.inv_id = ?
			", [$id])->fetch();
            if ($inv && !empty($inv['user_email']))
            {
                $subject_user = cot_rc($L['invoice_mail_admcomment_subject'], ['inv_num' => $inv['inv_nomer']]);
                $body_user = cot_rc($L['invoice_mail_admcomment_body'], [
                    'inv_username' => $inv['user_name'],
                    'inv_num' => $inv['inv_nomer'],
                    'inv_cost' => $inv['inv_cost'],
                    'inv_valuta' => $cfg['payments']['valuta'],
                    'inv_adm_comment' => $rinv['inv_adm_comment'],
                    'inv_url' => COT_ABSOLUTE_URL . cot_url('invoice', 'id='.$id.'&hash='.md5($id.$inv['inv_userid']), '', true)  // <-- ИСПРАВЛЕНО: md5 от $inv['inv_userid'] из базы
                ]);
                invoice_send_email($inv['user_email'], $subject_user, $body_user);
            }
        }
        cot_redirect(cot_url('admin', 'm=other&p=invoice', '', true));
    }
    cot_redirect(cot_url('admin', 'm=other&p=invoice&a=edit&id='.$id, '', true));
}
    /* =============================================
       СОХРАНЕНИЕ ИЗМЕНЕНИЙ ЗАЯВКИ (a=update)
       ============================================= */
/*     elseif ($a == 'update')
    {
        $inv_status = $db->query("SELECT inv_status FROM $db_invoices WHERE inv_id = ?", [$id])->fetchColumn();

        $rinv = [
            'inv_cost' => cot_import('rcost', 'P', 'NUM'),
            'inv_comment' => cot_import('rcomment', 'P', 'TXT'),
        ];

        if ($inv_status !== 'paid')
        {
            $rinv['inv_adm_comment'] = cot_import('radmcomment', 'P', 'TXT');
        }

        cot_check(empty($rinv['inv_cost']), 'Не указана сумма');

        if (!cot_error_found())
        {
            $db->update($db_invoices, $rinv, 'inv_id = ?', [$id]);
            cot_redirect(cot_url('admin', 'm=other&p=invoice', '', true));
        }

        cot_redirect(cot_url('admin', 'm=other&p=invoice&a=edit&id='.$id, '', true));
    } */
}

/* =============================================
   ВКЛАДКА "СПОСОБЫ ПОПОЛНЕНИЯ" (n=ways)
   ============================================= */
elseif ($n == 'ways')
{
    if (empty($a))
    {
        $ways = $db->query("
            SELECT *
            FROM $db_invoices_ways
            ORDER BY way_order ASC, way_name ASC
        ")->fetchAll();

        foreach ($ways as $way)
        {
            $t->assign([
                'WAY_ROW_ID' => $way['way_id'],
                'WAY_ROW_NAME' => htmlspecialchars($way['way_name']),
                'WAY_ROW_CURRENCY' => htmlspecialchars($way['way_currency']),
                'WAY_ROW_WALLET' => htmlspecialchars($way['way_wallet']),
                'WAY_ROW_NETWORK' => htmlspecialchars($way['way_network'] ?: '—'),
                'WAY_ROW_RATE' => number_format($way['way_rate'], 9), // <-- обновлено: курс с 9 знаками
                'WAY_ROW_ACTIVE' => $way['way_active'] ? 'Да' : 'Нет',
                'WAY_ROW_ORDER' => $way['way_order'],
                'WAY_ROW_EDIT_URL' => cot_url('admin', 'm=other&p=invoice&n=ways&a=edit&id='.$way['way_id']),
                'WAY_ROW_DELETE_URL' => cot_confirm_url(cot_url('admin', 'm=other&p=invoice&n=ways&a=delete&id='.$way['way_id'].'&'.cot_xg(), '', true), 'admin'),
            ]);

            $t->parse('MAIN.WAYS.WAY_ROW');
        }

        $t->parse('MAIN.WAYS');
    }

    /* =============================================
       СОЗДАНИЕ НОВОГО СПОСОБА (a=new)
       ============================================= */
    elseif ($a == 'new')
    {
        $t->assign([
            'FORM_ACTION_URL' => cot_url('admin', 'm=other&p=invoice&n=ways&a=add'),
            'FORM_NAME' => cot_inputbox('text', 'rname', ''),
            'FORM_CURRENCY' => cot_inputbox('text', 'rcurrency', ''),
            'FORM_WALLET' => cot_inputbox('text', 'rwallet', ''),
            'FORM_NETWORK' => cot_inputbox('text', 'rnetwork', ''),
            'FORM_URL' => cot_inputbox('text', 'rurl', ''),
            'FORM_NOTE' => cot_textarea('rnote', '', 5, 80),
            'FORM_RATE' => cot_inputbox('text', 'rrate', '1.000000000'), // <-- обновлено: дефолт с 9 знаками
            'FORM_ACTIVE' => cot_checkbox(1, 'ractive'),
            'FORM_ORDER' => cot_inputbox('number', 'rorder', 0),
        ]);

        cot_display_messages($t, 'MAIN.ADDWAY');
        $t->parse('MAIN.ADDWAY');
    }

    /* =============================================
       СОХРАНЕНИЕ НОВОГО СПОСОБА (a=add)
       ============================================= */
    elseif ($a == 'add')
    {
        $rway = [
            'way_name' => cot_import('rname', 'P', 'TXT'),
            'way_currency' => cot_import('rcurrency', 'P', 'TXT'),
            'way_wallet' => cot_import('rwallet', 'P', 'TXT'),
            'way_network' => cot_import('rnetwork', 'P', 'TXT'),
            'way_url' => cot_import('rurl', 'P', 'TXT'),
            'way_note' => cot_import('rnote', 'P', 'HTM'),
            'way_rate' => cot_import('rrate', 'P', 'NUM'), // <-- теперь DECIMAL, импорт без ограничения знаков
            'way_active' => cot_import('ractive', 'P', 'INT'),
            'way_order' => cot_import('rorder', 'P', 'INT'),
        ];

        cot_check(empty($rway['way_name']), 'Не указано название');
        cot_check(empty($rway['way_currency']), 'Не указана валюта');
        cot_check(empty($rway['way_wallet']), 'Не указан кошелёк/адрес');

        if (!cot_error_found())
        {
            $db->insert($db_invoices_ways, $rway);
            cot_redirect(cot_url('admin', 'm=other&p=invoice&n=ways', '', true));
        }

        cot_redirect(cot_url('admin', 'm=other&p=invoice&n=ways&a=new', '', true));
    }

    /* =============================================
       РЕДАКТИРОВАНИЕ СПОСОБА (a=edit)
       ============================================= */
    elseif ($a == 'edit')
    {
        $sql = $db->query("SELECT * FROM $db_invoices_ways WHERE way_id = ?", [$id]);
        cot_die($sql->rowCount() == 0, 'Способ не найден');

        $way = $sql->fetch();

        $t->assign([
            'FORM_ACTION_URL' => cot_url('admin', 'm=other&p=invoice&n=ways&a=update&id='.$id),
            'FORM_NAME' => cot_inputbox('text', 'rname', $way['way_name']),
            'FORM_CURRENCY' => cot_inputbox('text', 'rcurrency', $way['way_currency']),
            'FORM_WALLET' => cot_inputbox('text', 'rwallet', $way['way_wallet']),
            'FORM_NETWORK' => cot_inputbox('text', 'rnetwork', $way['way_network']),
            'FORM_URL' => cot_inputbox('text', 'rurl', $way['way_url']),
            'FORM_NOTE' => cot_textarea('rnote', $way['way_note'], 5, 80),
            'FORM_RATE' => number_format($way['way_rate'], 9), // <-- обновлено: отображение с 9 знаками
            'FORM_ACTIVE' => cot_checkbox($way['way_active'], 'ractive'),
            'FORM_ORDER' => cot_inputbox('number', 'rorder', $way['way_order']),
        ]);

        cot_display_messages($t, 'MAIN.EDITWAY');
        $t->parse('MAIN.EDITWAY');
    }

    /* =============================================
       СОХРАНЕНИЕ ИЗМЕНЕНИЙ СПОСОБА (a=update)
       ============================================= */
    elseif ($a == 'update')
    {
        $rway = [
            'way_name' => cot_import('rname', 'P', 'TXT'),
            'way_currency' => cot_import('rcurrency', 'P', 'TXT'),
            'way_wallet' => cot_import('rwallet', 'P', 'TXT'),
            'way_network' => cot_import('rnetwork', 'P', 'TXT'),
            'way_url' => cot_import('rurl', 'P', 'TXT'),
            'way_note' => cot_import('rnote', 'P', 'HTM'),
            'way_rate' => cot_import('rrate', 'P', 'NUM'), // <-- DECIMAL, без ограничения
            'way_active' => cot_import('ractive', 'P', 'INT'),
            'way_order' => cot_import('rorder', 'P', 'INT'),
        ];

        cot_check(empty($rway['way_name']), 'Не указано название');
        cot_check(empty($rway['way_currency']), 'Не указана валюта');
        cot_check(empty($rway['way_wallet']), 'Не указан кошелёк/адрес');

        if (!cot_error_found())
        {
            $db->update($db_invoices_ways, $rway, 'way_id = ?', [$id]);
            cot_redirect(cot_url('admin', 'm=other&p=invoice&n=ways', '', true));
        }

        cot_redirect(cot_url('admin', 'm=other&p=invoice&n=ways&a=edit&id='.$id, '', true));
    }

    /* =============================================
       УДАЛЕНИЕ СПОСОБА (a=delete)
       ============================================= */
    elseif ($a == 'delete')
    {
        cot_check_xg();
        $db->delete($db_invoices_ways, 'way_id = ?', [$id]);
        cot_redirect(cot_url('admin', 'm=other&p=invoice&n=ways', '', true));
    }
}

$t->parse('MAIN');
$adminMain = $t->text('MAIN');