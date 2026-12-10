<?php
/**
 * File: messenger.notify.php
 * Path: plugins/messenger/inc/messenger.notify.php
 *
 * E-mail notifications about unread messages (business logic of the hook "messenger.new.add.done" and of the footer tick).
 *
 * Rules:
 *  - the administrator (settings: support_uid) gets ONE e-mail per dialog when a message of another user stays unread for
 *    mail_admin_min minutes; the e-mail names the sender and quotes the first and the last unread message;
 *  - every other user gets ONE e-mail (a digest of all dialogs) when he has unread messages older than mail_users_min minutes;
 *  - nobody is e-mailed again until he has read what was announced (members.mail_msg is the id of the last announced
 *    message of a dialog; a dialog is announced again only when last_read_id has caught up with it and newer messages are due);
 *  - muted dialogs, invitations, system lines, deleted messages and messages older than 7 days are never announced;
 *  - at most MSGR_MAIL_BATCH e-mails per run, at most one run per MSGR_MAIL_TICK seconds (one lock in the table msgr_meta);
 *  - the text goes out as plain text, cleaned of control characters; subject and names cannot carry line breaks.
 * There is no cron in Cotonti: the run is started after a message is sent and in the footer of any page (also for guests),
 * and it is executed after the page has been delivered to the browser where the server allows it.
 */
defined('COT_CODE') or die('Wrong URL.');

require_once __DIR__ . '/messenger.functions.php';

const MSGR_MAIL_TICK    = 60;          // seconds between two runs
const MSGR_MAIL_BATCH   = 20;          // e-mails per run
const MSGR_MAIL_MAXAGE  = 604800;      // messages older than 7 days are not announced
const MSGR_MAIL_PREVIEW = 300;         // characters of a quoted message

/**
 * Reaction of the plugin itself to a stored message (called from msgr_hook_new_done(), so it does not depend on any hook registration):
 *  - delay 0: the administrator is e-mailed RIGHT NOW, in this request (own lock "mail_event", 5 seconds; independent of crontools,
 *    of visitors and of the lock of the periodic run);
 *  - any other delay without crontools: the periodic run is started (see msgr_notify_tick());
 *  - any other delay with crontools: its task "messenger.mail" does the work.
 */
function msgr_notify_event(): void
{
    try {
        if (msgr_mail_admin_on() && (int) msgr_cfg('mail_admin_min', 0) === 0) {
            if (msgr_notify_lock(5, 'mail_event')) {
                msgr_notify_run();
            }
            return;
        }
        if (!msgr_notify_via_crontools()) {
            msgr_notify_tick();
        }
    } catch (Throwable $e) {
        error_log('[messenger] mail event: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    }
}

/** True when the plugin "crontools" is installed and active: then it (not the page views) drives the notification run. */
function msgr_notify_via_crontools(): bool
{
    return function_exists('cot_plugin_active') && cot_plugin_active('crontools');
}

/** Task callback for crontools ("messenger.mail"): one notification run, no visit lock needed. Returns a short report. */
function msgr_crontools_job(array $args, array $ctx): string
{
    if (!msgr_mail_admin_on() && !msgr_mail_users_on()) {
        return 'disabled';
    }
    return 'sent ' . msgr_notify_run();
}

/**
 * Task "messenger.purge": deletes messages older than $args['days'] days (default 90), in portions of 1000 rows.
 * The newest message of every chat is kept, so that chats.last_msg_id and the unread counters stay valid.
 * Popup notifications that are closed and older than the same limit are removed too.
 */
function msgr_crontools_purge(array $args, array $ctx): string
{
    $days = max(1, (int) ($args['days'] ?? 90));
    $cut  = msgr_now() - $days * 86400;
    $db   = Cot::$db;
    $mt   = msgr_t('messages');
    $ct   = msgr_t('chats');
    $stop = time() + max(5, (int) ($ctx['timeout'] ?? 120) - 10);
    $del  = 0;
    do {
        $n = $db->query(
            'DELETE FROM ' . $mt . ' WHERE created_ts < ? AND msg_id < (SELECT last_msg_id FROM ' . $ct . ' WHERE ' . $ct . '.chat_id = ' . $mt . '.chat_id) LIMIT 1000',
            [$cut]
        )->rowCount();
        $del += $n;
    } while ($n >= 1000 && time() < $stop);
    $nf = $db->query('DELETE FROM ' . msgr_t('notifs') . ' WHERE closed = 1 AND updated_ts < ?', [$cut])->rowCount();
    return 'deleted messages: ' . $del . ', notifications: ' . $nf . ($n >= 1000 ? ' (more left)' : '');
}

function msgr_mail_admin_on(): bool
{
    return (int) msgr_cfg('mail_admin', 1) === 1;
}

function msgr_mail_users_on(): bool
{
    return (int) msgr_cfg('mail_users', 1) === 1;
}

/** One run per $gap seconds for the whole site: an atomic UPDATE on a single row decides who runs. */
function msgr_notify_lock(int $gap, string $key = 'mail_tick'): bool
{
    $db  = Cot::$db;
    $now = msgr_now();
    $db->query('INSERT IGNORE INTO ' . msgr_t('meta') . ' (meta_key, meta_val) VALUES (?, 0)', [$key]);
    $st = $db->query('UPDATE ' . msgr_t('meta') . ' SET meta_val = ? WHERE meta_key = ? AND meta_val <= ?', [$now, $key, $now - $gap]);
    return $st->rowCount() > 0;
}

/**
 * Hook "shutdown": runs the notification run that msgr_notify_tick() has claimed. A function registered with register_shutdown_function()
 * would run AFTER cot_shutdown() has closed the database and, on Apache, in another working directory; the hook runs before both.
 */
function msgr_notify_deferred(): void
{
    if (empty(Cot::$sys['msgr_mail_due'])) {
        return;
    }
    Cot::$sys['msgr_mail_due'] = false;
    try {
        @chdir(dirname(__DIR__, 3));
        @ignore_user_abort(true);
        while (ob_get_level() > 0) {
            @ob_end_flush();
        }
        @flush();
        if (function_exists('fastcgi_finish_request')) {
            @fastcgi_finish_request();
        }
        msgr_notify_run();
    } catch (Throwable $e) {
        error_log('[messenger] mail run: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    }
}

/**
 * Starts a run when it is due. Cheap when it is not (one UPDATE that matches no row). The heavy part runs at the end of the
 * request, after the answer has been sent to the browser (fastcgi_finish_request), so the visitor never waits for it.
 */
function msgr_notify_tick(bool $runNow = false): void
{
    try {
        if (msgr_notify_via_crontools()) {
            return;                                   // crontools runs the task "messenger.mail" on schedule
        }
        if (!msgr_mail_admin_on() && !msgr_mail_users_on()) {
            return;
        }
        if (!msgr_notify_lock(MSGR_MAIL_TICK)) {
            return;
        }
        if ($runNow) {
            msgr_notify_run();                        // background request of an open page: the hook "shutdown" is not reliable there, run at once
            return;
        }
        Cot::$sys['msgr_mail_due'] = true;            // the run itself is done by the hook "shutdown" (messenger.shutdown.php), see msgr_notify_deferred()
    } catch (Throwable $e) {
        error_log('[messenger] mail tick: ' . $e->getMessage());
    }
}

/* ---------------------------------------------------------------- text helpers */

/** One clean line of plain text: no control characters, no line breaks, no angle brackets, at most $n characters. */
function msgr_mail_line(string $s, int $n = 150): string
{
    $s = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $s) ?? '';
    $s = str_replace(['<', '>'], ['‹', '›'], $s);
    return msgr_trim($s, $n);
}

/** Absolute address for a link inside an e-mail. */
function msgr_mail_abs(string $rel): string
{
    if (preg_match('#^https?://#i', $rel)) {
        return $rel;
    }
    return rtrim((string) (Cot::$cfg['mainurl'] ?? ''), '/') . '/' . ltrim($rel, '/');
}

function msgr_mail_site(): string
{
    return msgr_mail_line((string) (Cot::$cfg['maintitle'] ?? 'site'), 80);
}

function msgr_mail_fill(string $tpl, array $vars): string
{
    $map = [];
    foreach ($vars as $k => $v) {
        $map['{' . $k . '}'] = (string) $v;
    }
    return strtr($tpl, $map);
}

function msgr_mail_time(int $ts): string
{
    return date('Y-m-d H:i', $ts);
}

/* ---------------------------------------------------------------- the run */

/**
 * Finds what has to be announced and sends the e-mails. Returns the number of e-mails sent.
 * Can be called by hand (for example from a test script) - the time lock is in msgr_notify_tick(), not here.
 */
function msgr_notify_run(): int
{
    msgr_lang_load();
    $db      = Cot::$db;
    $now     = msgr_now();
    $sid     = msgr_support_uid();
    $admOn   = msgr_mail_admin_on() && $sid > 0;
    $usrOn   = msgr_mail_users_on();
    if (!$admOn && !$usrOn) {
        return 0;
    }
    // the setting "also while the administrator is online" is off: nothing for him while he has a page open (it is sent later if he leaves without reading)
    $admBusy = $admOn && (int) msgr_cfg('mail_admin_online', 0) !== 1 && msgr_admin_online();
    $dueAdm  = $now - max(0, (int) msgr_cfg('mail_admin_min', 0)) * 60;
    $dueUsr  = $now - max(1, (int) msgr_cfg('mail_users_min', 60)) * 60;
    $since   = $now - MSGR_MAIL_MAXAGE;

    $rows = $db->query(
        'SELECT mb.chat_id, mb.user_id, COUNT(*) AS cnt, MIN(m.msg_id) AS first_id, MAX(m.msg_id) AS last_id'
        . ' FROM ' . msgr_t('messages') . ' m'
        . ' JOIN ' . msgr_t('members') . " mb ON mb.chat_id = m.chat_id AND mb.state = 'active' AND mb.muted = 0"
        . ' AND m.msg_id > mb.last_read_id AND m.user_id <> mb.user_id AND mb.last_read_id >= mb.mail_msg'
        . " WHERE m.msg_type = 'text' AND m.created_ts >= ?"
        . ' AND m.created_ts <= (CASE WHEN mb.user_id = ? THEN ? ELSE ? END)'
        . ' GROUP BY mb.chat_id, mb.user_id'
        . ' ORDER BY MIN(m.msg_id) LIMIT 200',
        [$since, $sid, $dueAdm, $dueUsr]
    )->fetchAll();
    if (!$rows) {
        return 0;
    }

    // who still has an announcement he has not read (those users get nothing new)
    $uids = [];
    foreach ($rows as $r) {
        $uids[(int) $r['user_id']] = true;
    }
    $in      = implode(',', array_map('intval', array_keys($uids)));
    $pending = array_map('intval', $db->query(
        'SELECT DISTINCT user_id FROM ' . msgr_t('members') . " WHERE state = 'active' AND mail_msg > last_read_id AND user_id IN ($in)"
    )->fetchAll(PDO::FETCH_COLUMN));
    $pending = array_flip($pending);

    $perUser = [];
    $sent    = 0;
    foreach ($rows as $r) {
        $u = (int) $r['user_id'];
        if ($u === $sid) {
            if (!$admOn || $admBusy) {
                if ($admBusy) {
                    error_log('[messenger] administrator is online and mail_admin_online = 0: e-mail postponed');
                }
                continue;
            }
            if ($sent >= MSGR_MAIL_BATCH) {
                break;
            }
            // the administrator: one e-mail per dialog
            if (msgr_mail_to_admin($u, $r)) {
                $sent++;
            }
            continue;
        }
        if (!$usrOn || isset($pending[$u])) {
            continue;
        }
        $perUser[$u][] = $r;
    }
    foreach ($perUser as $u => $list) {
        if ($sent >= MSGR_MAIL_BATCH) {
            break;
        }
        if (msgr_mail_to_user($u, $list)) {
            $sent++;
        }
    }
    return $sent;
}

/** Marks the dialog as announced up to its newest message. */
function msgr_mail_mark(int $cid, int $uid): void
{
    $chat = msgr_chat($cid);
    $last = $chat ? (int) $chat['last_msg_id'] : 0;
    Cot::$db->query('UPDATE ' . msgr_t('members') . ' SET mail_msg = ? WHERE chat_id = ? AND user_id = ?', [$last, $cid, $uid]);
}

/** Address of an active user with a valid e-mail, or null. @return array{name:string,email:string}|null */
function msgr_mail_recipient(int $uid): ?array
{
    if (!msgr_user_ok($uid)) {
        return null;
    }
    $r = Cot::$db->query('SELECT user_name, user_email FROM ' . msgr_users_t() . ' WHERE user_id = ?', [$uid])->fetch();
    if (!$r || !cot_check_email((string) $r['user_email'])) {
        return null;
    }
    return ['name' => (string) $r['user_name'], 'email' => (string) $r['user_email']];
}

function msgr_mail_message(int $mid): ?array
{
    $r = Cot::$db->query('SELECT msg_id, user_id, body, created_ts FROM ' . msgr_t('messages') . " WHERE msg_id = ? AND msg_type = 'text'", [$mid])->fetch();
    return $r ?: null;
}

function msgr_mail_send(string $to, string $subject, string $body): bool
{
    $subject = msgr_mail_line($subject, 150);
    $ok      = (bool) cot_mail($to, $subject, $body);
    if (!$ok) {
        error_log('[messenger] mail was not accepted for delivery');
    }
    return $ok;
}

/** E-mail to the administrator about one dialog: who wrote, how long it stays unread, first and last unread message. */
function msgr_mail_to_admin(int $uid, array $r): bool
{
    $cid = (int) $r['chat_id'];
    $to  = msgr_mail_recipient($uid);
    msgr_mail_mark($cid, $uid);                       // announced in any case: no endless retries for a missing address
    if (!$to) {
        return false;
    }
    $first = msgr_mail_message((int) $r['first_id']);
    $last  = msgr_mail_message((int) $r['last_id']);
    if (!$first || !$last) {
        return false;
    }
    $from  = (int) $last['user_id'];
    $names = msgr_names([$from]);
    $name  = msgr_mail_line($names[$from]['name'] ?? ('#' . $from), 60);
    $mins  = max(1, (int) floor((msgr_now() - (int) $first['created_ts']) / 60));
    $vars  = [
        'site'    => msgr_mail_site(),
        'name'    => $name,
        'id'      => $from,
        'profile' => msgr_mail_abs(cot_url('users', ['m' => 'details', 'id' => $from], '', true)),
        'cnt'     => (int) $r['cnt'],
        'min'     => $mins,
        'first_time' => msgr_mail_time((int) $first['created_ts']),
        'first'   => msgr_mail_line((string) $first['body'], MSGR_MAIL_PREVIEW),
        'last_time'  => msgr_mail_time((int) $last['created_ts']),
        'last'    => msgr_mail_line((string) $last['body'], MSGR_MAIL_PREVIEW),
        'link'    => msgr_mail_abs(msgr_url('chat', ['id' => $cid], true)),
    ];
    $body = msgr_mail_fill(msgr_msg('admin_mail_adm_body'), $vars);
    if ((int) $first['msg_id'] === (int) $last['msg_id']) {
        // one message: show it once
        $body = msgr_mail_fill(msgr_msg('admin_mail_adm_body_one'), $vars);
    }
    return msgr_mail_send($to['email'], msgr_mail_fill(msgr_msg('admin_mail_adm_subject'), $vars), $body);
}

/** One digest e-mail for a user: every dialog with announced messages, newest text of each. */
function msgr_mail_to_user(int $uid, array $list): bool
{
    $to = msgr_mail_recipient($uid);
    foreach ($list as $r) {
        msgr_mail_mark((int) $r['chat_id'], $uid);
    }
    if (!$to) {
        return false;
    }
    $total = 0;
    $lines = [];
    foreach ($list as $r) {
        $last = msgr_mail_message((int) $r['last_id']);
        if (!$last) {
            continue;
        }
        $chat = msgr_chat((int) $r['chat_id']);
        $from = (int) $last['user_id'];
        $nm   = msgr_names([$from]);
        $who  = msgr_mail_line($nm[$from]['name'] ?? ('#' . $from), 60);
        $label = ($chat && $chat['chat_type'] === 'group' && (string) $chat['title'] !== '')
            ? msgr_mail_line((string) $chat['title'], 60) . ' / ' . $who
            : $who;
        $total += (int) $r['cnt'];
        $lines[] = msgr_mail_fill(msgr_msg('admin_mail_usr_item'), [
            'from' => $label,
            'cnt'  => (int) $r['cnt'],
            'text' => msgr_mail_line((string) $last['body'], 120),
        ]);
    }
    if (!$lines) {
        return false;
    }
    $vars = [
        'site' => msgr_mail_site(),
        'name' => msgr_mail_line($to['name'], 60),
        'cnt'  => $total,
        'list' => implode("\n", array_slice($lines, 0, 10)),
        'link' => msgr_mail_abs(msgr_url('home', [], true)),
    ];
    return msgr_mail_send($to['email'], msgr_mail_fill(msgr_msg('admin_mail_usr_subject'), $vars), msgr_mail_fill(msgr_msg('admin_mail_usr_body'), $vars));
}
