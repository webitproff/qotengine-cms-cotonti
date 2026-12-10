<?php
/**
 * File: crontools.notify.php
 * Path: plugins/crontools/inc/crontools.notify.php
 *
 * Cron Tools - e-mail about failed, disabled and recovered tasks (through cot_mail, so custom senders and SMTP plugins work).
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

/** @return list<string> valid addresses of the setting "notify_email", or the site administrator address */
function crontools_notify_recipients(): array
{
    $list = [];
    foreach (preg_split('/[\s,;]+/', (string) crontools_cfg('notify_email', ''), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $mail) {
        if (cot_check_email($mail) && !preg_match('/[\r\n]/', $mail)) {
            $list[$mail] = $mail;
        }
    }
    if (!$list) {
        $admin = (string) (Cot::$cfg['adminemail'] ?? '');
        if ($admin !== '' && cot_check_email($admin)) {
            $list[$admin] = $admin;
        }
    }
    return array_values($list);
}

/**
 * Sends a mail about a task. $kind: failed | disabled | recovered. Returns the number of addressees.
 * @param array<string,mixed> $task
 */
function crontools_notify_send(array $task, string $kind, string $message): int
{
    crontools_lang_load();
    $to = crontools_notify_recipients();
    if (!$to || !in_array($kind, ['failed', 'disabled', 'recovered'], true)) {
        return 0;
    }
    $site    = crontools_line((string) (Cot::$cfg['maintitle'] ?? 'site'), 60);
    $title   = crontools_line((string) $task['task_title'], 120);
    $subject = sprintf(crontools_msg('mail_subject_' . $kind), $site, $title);
    $body    = sprintf(
        crontools_msg('mail_body'),
        $title,
        (string) $task['task_code'],
        crontools_msg('mail_kind_' . $kind),
        crontools_fmt_ts(crontools_now()),
        (int) $task['task_fail_count'],
        $message,
        rtrim((string) (Cot::$cfg['mainurl'] ?? ''), '/') . '/admin.php?m=other&p=crontools'
    );
    $sent = 0;
    foreach ($to as $address) {
        if (@cot_mail($address, $subject, $body)) {
            $sent++;
        }
    }
    return $sent;
}
