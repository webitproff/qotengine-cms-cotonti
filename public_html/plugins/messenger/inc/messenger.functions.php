<?php
/**
 * File: messenger.functions.php
 * Path: plugins/messenger/inc/messenger.functions.php
 *
 * Messenger core: chats, members, messages, unread counters, invitations, popup notifications.
 * Everything the browser needs goes through the functions at the bottom (msgr_sync, msgr_boot...).
 * Timestamps are unix seconds (UTC); the browser formats them in the visitor's time zone.
 */
defined('COT_CODE') or die('Wrong URL.');

const MSGR_VERSION = '1.5.3';

require_once __DIR__ . '/messenger.security.php';

/* ---------------------------------------------------------------- helpers */

function msgr_cfg(string $key, $default)
{
    $v = Cot::$cfg['plugin']['messenger'][$key] ?? null;
    return ($v === null || $v === '') ? $default : $v;
}

function msgr_lang_load(): void
{
    if (!isset(Cot::$L['msgr_title'])) {
        $L = [];
        require cot_langfile('messenger', 'plug');
        Cot::$L = array_merge(Cot::$L, $L);
    }
}

function msgr_msg(string $key): string
{
    return Cot::$L['msgr_' . $key] ?? $key;
}

function msgr_fail(string $key, array $extra = []): array
{
    return array_merge(['success' => false, 'message' => msgr_msg($key)], $extra);
}

function msgr_now(): int
{
    return time();
}

function msgr_t(string $name): string
{
    return Cot::$db_x . 'msgr_' . $name;
}

function msgr_users_t(): string
{
    return '`' . Cot::$db_x . 'users`';
}

function msgr_max_len(): int
{
    return max(1, min(1024, (int) msgr_cfg('max_len', 1024)));
}

function msgr_transaction(callable $fn)
{
    $db = Cot::$db;
    $db->beginTransaction();
    try {
        $res = $fn();
        $db->commit();
        return $res;
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $e;
    }
}

/** @return array<int,array{name:string,lastlog:int}> id => info (unknown ids get a placeholder) */
function msgr_names(array $ids): array
{
    $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn($i) => $i > 0)));
    $out = [];
    if ($ids) {
        $in = implode(',', $ids);
        foreach (Cot::$db->query('SELECT user_id, user_name, user_lastlog FROM ' . msgr_users_t() . " WHERE user_id IN ($in)")->fetchAll() as $r) {
            $out[(int) $r['user_id']] = ['name' => (string) $r['user_name'], 'lastlog' => (int) $r['user_lastlog']];
        }
    }
    foreach ($ids as $i) {
        if (!isset($out[$i])) {
            $out[$i] = ['name' => '#' . $i, 'lastlog' => 0];
        }
    }
    return $out;
}

function msgr_user_ok(int $id): bool
{
    if ($id <= 0) {
        return false;
    }
    $grp = Cot::$db->query('SELECT user_maingrp FROM ' . msgr_users_t() . ' WHERE user_id = ?', [$id])->fetchColumn();
    if ($grp === false) {
        return false;
    }
    $bad = [defined('COT_GROUP_INACTIVE') ? COT_GROUP_INACTIVE : 2, defined('COT_GROUP_BANNED') ? COT_GROUP_BANNED : 3];
    return !in_array((int) $grp, $bad, true);
}

/**
 * Splits text into [isCode, text] pieces. Code pieces are what stands between a pair of ``` markers (markers
 * not included); an opening ``` without a closing one stays ordinary text.
 * @return array<int,array{0:bool,1:string}>
 */
function msgr_fence_split(string $s): array
{
    $parts = explode('```', $s);
    $n     = count($parts);
    $out   = [];
    for ($i = 0; $i < $n; $i++) {
        if ($i % 2 === 0) {
            $out[] = [false, $parts[$i]];
        } elseif ($i <= $n - 2) {
            $out[] = [true, $parts[$i]];
        } else {
            $out[] = [false, '```' . $parts[$i]];
        }
    }
    return $out;
}

/** Normalises user text. Indentation and blank lines inside ``` blocks are kept as they are. */
function msgr_clean_text(string $s): string
{
    $s = str_replace(["\r\n", "\r"], "\n", $s);
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s) ?? '';
    $res = '';
    foreach (msgr_fence_split($s) as [$code, $piece]) {
        if ($code) {
            $res .= '```' . $piece . '```';
            continue;
        }
        $piece = preg_replace('/[ \t]+/u', ' ', $piece) ?? '';
        $piece = preg_replace('/ ?\n ?/u', "\n", $piece) ?? '';
        $piece = preg_replace('/\n{3,}/', "\n\n", $piece) ?? '';
        $res  .= $piece;
    }
    return trim($res);
}

/** One line of plain text for lists and popups: code blocks become "[code]". */
function msgr_plain_line(string $text): string
{
    $res = '';
    foreach (msgr_fence_split($text) as [$code, $piece]) {
        $res .= $code ? ' ' . msgr_msg('code_tag') . ' ' : $piece;
    }
    return trim(preg_replace('/\s+/u', ' ', $res) ?? '');
}

function msgr_preview(string $text, int $n = 140): string
{
    return msgr_trim(msgr_plain_line($text), $n);
}

/** Quote shown above a reply: the first 36 characters of the original message. */
function msgr_quote_snippet(string $text): string
{
    $s = msgr_plain_line($text);
    return mb_strlen($s) > 36 ? mb_substr($s, 0, 36) . '…' : $s;
}

function msgr_trim(string $s, int $n): string
{
    $s = trim(preg_replace('/\s+/u', ' ', $s) ?? '');
    return mb_strlen($s) > $n ? rtrim(mb_substr($s, 0, $n - 1)) . '…' : $s;
}

function msgr_url(string $mode = 'home', array $params = [], bool $raw = false): string
{
    $p = ['e' => 'messenger'];
    if ($mode !== 'home') {
        $p['m'] = $mode;
    }
    return cot_url('plug', array_merge($p, $params), '', $raw);
}

/**
 * The account the round message button leads to (the administrator / support). The id comes ONLY from the plugin
 * settings (never from the request), so a link cannot be forged to point the button at somebody else.
 * Returns 0 when the setting is empty or the account does not exist / is blocked.
 */
function msgr_support_uid(): int
{
    static $cache = null;
    if ($cache === null) {
        $id    = (int) msgr_cfg('support_uid', 0);
        $cache = ($id > 0 && msgr_user_ok($id)) ? $id : 0;
    }
    return $cache;
}

/**
 * Address of the round button for user $uid: "write to the support user" (an existing dialog is opened, otherwise the
 * empty dialog with the first message field). The support user himself, or a site without the setting, gets the chat list.
 */
function msgr_support_url(int $uid): string
{
    $sid = msgr_support_uid();
    return ($sid > 0 && $sid !== $uid) ? msgr_url('new', ['u' => $sid], true) : msgr_url('home', [], true);
}

/**
 * Hook "messenger.new.add.done": a text message has just been stored (after the transaction is committed).
 * Plugin files with "Hooks=messenger.new.add.done" are included here and see $msgrEvent:
 * chat_id, from_id (author), msg_id, text, ts. A failing hook file never breaks the sending of the message.
 */
function msgr_hook_new_done(int $cid, int $from, array $item): void
{
    $msgrEvent = [
        'chat_id' => $cid,
        'from_id' => $from,
        'msg_id'  => (int) ($item['id'] ?? 0),
        'text'    => (string) ($item['text'] ?? ''),
        'ts'      => (int) ($item['ts'] ?? 0),
    ];
    try {
        require_once __DIR__ . '/messenger.notify.php';
        msgr_notify_event();                       // e-mail to the administrator: done by the plugin itself, not through a hook file
    } catch (Throwable $e) {
        error_log('[messenger] notify: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    }
    try {
        /* === Hook === */
        foreach (cot_getextplugins('messenger.new.add.done') as $pl) {
            include $pl;
        }
        /* ===== */
    } catch (Throwable $e) {
        error_log('[messenger] hook messenger.new.add.done: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    }
}

/* ---------------------------------------------------------------- chats and members */

function msgr_chat(int $cid): ?array
{
    $r = Cot::$db->query('SELECT * FROM ' . msgr_t('chats') . ' WHERE chat_id = ?', [$cid])->fetch();
    return $r ?: null;
}

function msgr_member(int $cid, int $uid): ?array
{
    $r = Cot::$db->query('SELECT * FROM ' . msgr_t('members') . ' WHERE chat_id = ? AND user_id = ?', [$cid, $uid])->fetch();
    return $r ?: null;
}

/** Active members: [user_id => row] */
function msgr_members(int $cid, string $state = 'active'): array
{
    $out = [];
    foreach (Cot::$db->query('SELECT * FROM ' . msgr_t('members') . ' WHERE chat_id = ? AND state = ? ORDER BY joined_ts, user_id', [$cid, $state])->fetchAll() as $r) {
        $out[(int) $r['user_id']] = $r;
    }
    return $out;
}

/** One personal dialog per pair of users: "minId_maxId". */
function msgr_dm_key(int $a, int $b): string
{
    return min($a, $b) . '_' . max($a, $b);
}

/** The existing personal dialog of the pair, 0 when there is none. */
function msgr_find_dm(int $a, int $b): int
{
    $id = Cot::$db->query('SELECT chat_id FROM ' . msgr_t('chats') . ' WHERE dm_key = ?', [msgr_dm_key($a, $b)])->fetchColumn();
    return $id === false ? 0 : (int) $id;
}

function msgr_create_dm(int $a, int $b): int
{
    $db  = Cot::$db;
    $now = msgr_now();
    try {
        $db->insert(msgr_t('chats'), [
            'chat_type' => 'dm', 'title' => '', 'owner_id' => $a, 'dm_key' => msgr_dm_key($a, $b),
            'last_msg_id' => 0, 'last_ts' => $now, 'created_ts' => $now,
        ]);
    } catch (Throwable $e) {
        $existing = msgr_find_dm($a, $b);   // somebody created it a moment ago (unique dm_key)
        if ($existing > 0) {
            return $existing;
        }
        throw $e;
    }
    $cid = (int) $db->lastInsertId();
    $db->insert(msgr_t('members'), ['chat_id' => $cid, 'user_id' => $a, 'role' => 'owner', 'state' => 'active', 'joined_ts' => $now]);
    $db->insert(msgr_t('members'), ['chat_id' => $cid, 'user_id' => $b, 'role' => 'member', 'state' => 'active', 'joined_ts' => $now]);
    return $cid;
}

function msgr_delete_chat(int $cid): void
{
    $db = Cot::$db;
    foreach (['notifs', 'messages', 'members'] as $t) {
        $db->delete(msgr_t($t), 'chat_id = ?', [$cid]);
    }
    $db->delete(msgr_t('chats'), 'chat_id = ?', [$cid]);
}

/** Display title for a viewer. */
function msgr_title(array $chat, array $members, array $names, int $uid): string
{
    if ($chat['chat_type'] === 'dm') {
        foreach ($members as $id => $m) {
            if ($id !== $uid) {
                return $names[$id]['name'] ?? ('#' . $id);
            }
        }
        return msgr_msg('title');
    }
    if ($chat['title'] !== '') {
        return $chat['title'];
    }
    $list = [];
    foreach ($members as $id => $m) {
        $list[] = $names[$id]['name'] ?? ('#' . $id);
        if (count($list) >= 3) {
            break;
        }
    }
    return implode(', ', $list) ?: msgr_msg('group');
}

/* ---------------------------------------------------------------- messages */

function msgr_sys_text(string $body, array $names): string
{
    $d = json_decode($body, true);
    if (!is_array($d) || empty($d['k'])) {
        return $body;
    }
    $n = static fn($k) => $names[(int) ($d[$k] ?? 0)]['name'] ?? '?';
    switch ($d['k']) {
        case 'invite':
            return strtr(msgr_msg('sys_invite'), ['{a}' => $n('a'), '{b}' => $n('b')]);
        case 'join':
            return strtr(msgr_msg('sys_join'), ['{a}' => $n('a')]);
        case 'left':
            return strtr(msgr_msg('sys_left'), ['{a}' => $n('a')]);
        case 'declined':
            return strtr(msgr_msg('sys_declined'), ['{a}' => $n('a')]);
        case 'rename':
            return strtr(msgr_msg('sys_rename'), ['{a}' => $n('a'), '{t}' => (string) ($d['t'] ?? '')]);
        case 'group':
            return strtr(msgr_msg('sys_group'), ['{a}' => $n('a')]);
    }
    return '';
}

function msgr_item(array $r, array $names, int $uid): array
{
    $sys = $r['msg_type'] === 'system';
    $out = [
        'id'   => (int) $r['msg_id'],
        'uid'  => (int) $r['user_id'],
        'name' => $sys ? '' : ($names[(int) $r['user_id']]['name'] ?? ('#' . $r['user_id'])),
        'mine' => !$sys && (int) $r['user_id'] === $uid,
        'sys'  => $sys,
        'text' => $sys ? msgr_sys_text((string) $r['body'], $names) : (string) $r['body'],
        'ts'   => (int) $r['created_ts'],
    ];
    if (!$sys && (int) ($r['reply_id'] ?? 0) > 0) {
        // an empty quote means the original message was deleted afterwards
        $ru = (int) $r['reply_uid'];
        $out['reply'] = ['id' => (int) $r['reply_id'], 'uid' => $ru, 'name' => $names[$ru]['name'] ?? ('#' . $ru), 'text' => (string) $r['quote'], 'gone' => (string) $r['quote'] === ''];
    }
    return $out;
}

function msgr_insert_message(int $cid, int $uid, string $type, string $body, int $replyId = 0, int $replyUid = 0, string $quote = ''): array
{
    $db  = Cot::$db;
    $now = msgr_now();
    $db->insert(msgr_t('messages'), [
        'chat_id' => $cid, 'user_id' => $uid, 'msg_type' => $type, 'body' => $body, 'reply_id' => $replyId, 'reply_uid' => $replyUid,
        'quote' => $quote, 'created_ts' => $now, 'upd_ts' => $now,
    ]);
    $mid = (int) $db->lastInsertId();
    $db->update(msgr_t('chats'), ['last_msg_id' => $mid, 'last_ts' => $now], 'chat_id = ?', [$cid]);
    if ($uid > 0) {
        // the sender has obviously read everything up to his own message
        $db->update(msgr_t('members'), ['last_read_id' => $mid, 'typing_ts' => 0], 'chat_id = ? AND user_id = ?', [$cid, $uid]);
        msgr_clear_notifs($uid, $cid, 'message');
    }
    return ['msg_id' => $mid, 'chat_id' => $cid, 'user_id' => $uid, 'msg_type' => $type, 'body' => $body, 'reply_id' => $replyId,
        'reply_uid' => $replyUid, 'quote' => $quote, 'created_ts' => $now];
}

function msgr_system_message(int $cid, array $payload): array
{
    return msgr_insert_message($cid, 0, 'system', json_encode($payload, JSON_UNESCAPED_UNICODE));
}

/** One popup row per (user, chat, kind). A new message reopens a closed one with a fresh counter. */
function msgr_upsert_notif(int $uid, int $cid, string $kind, int $from, string $preview): void
{
    $db  = Cot::$db;
    $t   = msgr_t('notifs');
    $now = msgr_now();
    $row = $db->query("SELECT notif_id, cnt, closed FROM {$t} WHERE user_id = ? AND chat_id = ? AND kind = ?", [$uid, $cid, $kind])->fetch();
    if ($row) {
        $cnt = ((int) $row['closed'] === 1 || $kind === 'invite') ? 1 : ((int) $row['cnt'] + 1);
        $db->update($t, ['from_id' => $from, 'preview' => $preview, 'cnt' => $cnt, 'closed' => 0, 'updated_ts' => $now], 'notif_id = ?', [(int) $row['notif_id']]);
    } else {
        $db->insert($t, ['user_id' => $uid, 'chat_id' => $cid, 'kind' => $kind, 'from_id' => $from, 'preview' => $preview,
            'cnt' => 1, 'closed' => 0, 'created_ts' => $now, 'updated_ts' => $now]);
    }
}

function msgr_clear_notifs(int $uid, int $cid, ?string $kind = null): void
{
    $sql = 'chat_id = ? AND user_id = ?' . ($kind ? ' AND kind = ?' : '');
    $par = $kind ? [$cid, $uid, $kind] : [$cid, $uid];
    Cot::$db->delete(msgr_t('notifs'), $sql, $par);
}

function msgr_flood_wait(int $uid): int
{
    $gap = (int) msgr_cfg('flood_seconds', 1);
    if ($gap <= 0) {
        return 0;
    }
    $last = (int) Cot::$db->query('SELECT MAX(created_ts) FROM ' . msgr_t('messages') . " WHERE user_id = ? AND msg_type = 'text'", [$uid])->fetchColumn();
    $wait = $gap - (msgr_now() - $last);
    return $last > 0 && $wait > 0 ? $wait : 0;
}

/**
 * Text smileys that are turned into emoji (only whole words, never inside ``` code blocks).
 * The same list goes to the browser (msgr_boot) so that the preview of a message looks like the saved one.
 * @return array<string,string>
 */
function msgr_smileys(): array
{
    return [':)' => '🙂', ':-)' => '🙂', ':(' => '🙁', ':-(' => '🙁', ':D' => '😄', ';)' => '😉', ':P' => '😛', ':p' => '😛',
        '<3' => '❤️', ':O' => '😮', ':*' => '😘', 'XD' => '😆'];
}

function msgr_apply_smileys(string $text): string
{
    $map = msgr_smileys();
    $res = '';
    foreach (msgr_fence_split($text) as [$code, $piece]) {
        if ($code) {
            $res .= '```' . $piece . '```';
            continue;
        }
        $parts = preg_split('/(\s+)/u', $piece, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$piece];
        foreach ($parts as $w) {
            $res .= $map[$w] ?? $w;
        }
    }
    return $res;
}

/** Validates the text; returns [cleanText, errorArray|null]. */
function msgr_check_text(string $text): array
{
    $text = msgr_apply_smileys(msgr_clean_text($text));
    if ($text === '') {
        return ['', msgr_fail('err_empty')];
    }
    if (mb_strlen($text) > msgr_max_len()) {
        return ['', msgr_fail('err_long')];
    }
    return [$text, null];
}

/** Reply target: the original must be a text message of the same chat. Returns [id, uid, quote]. */
function msgr_reply_target(int $cid, int $replyId): array
{
    if ($replyId <= 0) {
        return [0, 0, ''];
    }
    $r = Cot::$db->query('SELECT user_id, body, msg_type FROM ' . msgr_t('messages') . ' WHERE msg_id = ? AND chat_id = ?', [$replyId, $cid])->fetch();
    if (!$r || $r['msg_type'] !== 'text') {
        return [0, 0, ''];
    }
    $snip = msgr_quote_snippet((string) $r['body']);
    return [$replyId, (int) $r['user_id'], $snip === '' ? '…' : $snip];
}

/** Sends a message to a chat the user belongs to. $replyId: the message that is answered (0 = no reply). */
function msgr_send(int $uid, int $cid, string $text, int $replyId = 0): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access');
    }
    if (!msgr_chat($cid)) {
        return msgr_fail('err_no_chat');
    }
    [$text, $err] = msgr_check_text($text);
    if ($err) {
        return $err;
    }
    $wait = msgr_flood_wait($uid);
    if ($wait > 0) {
        return msgr_fail('err_flood', ['wait' => $wait]);
    }
    $res = msgr_transaction(function () use ($uid, $cid, $text, $replyId) {
        [$rid, $ruid, $quote] = msgr_reply_target($cid, $replyId);
        $row = msgr_insert_message($cid, $uid, 'text', $text, $rid, $ruid, $quote);
        msgr_fan_out($cid, $uid, $text);
        $names = msgr_names([$uid, $ruid]);
        return ['success' => true, 'chat_id' => $cid, 'message' => msgr_item($row, $names, $uid)];
    });
    if (!empty($res['success'])) {
        msgr_hook_new_done($cid, $uid, $res['message']);
    }
    return $res;
}

function msgr_fan_out(int $cid, int $from, string $text): void
{
    $preview = msgr_preview($text, 140);
    foreach (msgr_members($cid) as $id => $m) {
        if ($id === $from || (int) $m['muted'] === 1) {
            continue;
        }
        msgr_upsert_notif($id, $cid, 'message', $from, $preview);
    }
}

/** First message to a user: creates the personal dialog when it does not exist yet. */
function msgr_start(int $uid, int $to, string $text): array
{
    if ($to === $uid) {
        return msgr_fail('err_self');
    }
    if (!msgr_user_ok($to)) {
        return msgr_fail('err_no_user');
    }
    [$text, $err] = msgr_check_text($text);
    if ($err) {
        return $err;
    }
    $wait = msgr_flood_wait($uid);
    if ($wait > 0) {
        return msgr_fail('err_flood', ['wait' => $wait]);
    }
    $res = msgr_transaction(function () use ($uid, $to, $text) {
        $cid = msgr_find_dm($uid, $to);
        if ($cid === 0) {
            $cid = msgr_create_dm($uid, $to);
        }
        $row = msgr_insert_message($cid, $uid, 'text', $text);
        msgr_fan_out($cid, $uid, $text);
        $names = msgr_names([$uid]);
        return ['success' => true, 'chat_id' => $cid, 'message' => msgr_item($row, $names, $uid)];
    });
    if (!empty($res['success'])) {
        msgr_hook_new_done((int) $res['chat_id'], $uid, $res['message']);
    }
    return $res;
}

/* ---------------------------------------------------------------- reading */

function msgr_unread_total(int $uid): int
{
    return (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . msgr_t('messages') . ' m INNER JOIN ' . msgr_t('members') . " mb
           ON mb.chat_id = m.chat_id AND mb.user_id = ? AND mb.state = 'active'
         WHERE m.msg_id > mb.last_read_id AND m.user_id <> ? AND m.msg_type = 'text'",
        [$uid, $uid]
    )->fetchColumn();
}

function msgr_invites_total(int $uid): int
{
    return (int) Cot::$db->query('SELECT COUNT(*) FROM ' . msgr_t('members') . " WHERE user_id = ? AND state = 'invited'", [$uid])->fetchColumn();
}

/** Marks everything read, closes the message popup of this chat. Returns the previous marker. */
function msgr_mark_read(int $uid, int $cid): int
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return 0;
    }
    $prev = (int) $mem['last_read_id'];
    $last = (int) Cot::$db->query('SELECT last_msg_id FROM ' . msgr_t('chats') . ' WHERE chat_id = ?', [$cid])->fetchColumn();
    if ($last > $prev) {
        Cot::$db->update(msgr_t('members'), ['last_read_id' => $last], 'chat_id = ? AND user_id = ?', [$cid, $uid]);
    }
    msgr_clear_notifs($uid, $cid, 'message');
    return $prev;
}

/** The highest read marker among the *other* members: drives the double tick. */
function msgr_peer_read(int $cid, int $uid): int
{
    return (int) Cot::$db->query('SELECT MAX(last_read_id) FROM ' . msgr_t('members') . " WHERE chat_id = ? AND user_id <> ? AND state = 'active'", [$cid, $uid])->fetchColumn();
}

function msgr_history(int $uid, int $cid, int $before = 0): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access');
    }
    $limit = 40;
    $t     = msgr_t('messages');
    $now   = msgr_now();
    if ($before > 0) {
        $rows = Cot::$db->query("SELECT * FROM {$t} WHERE chat_id = ? AND msg_id < ? AND msg_type <> 'del' ORDER BY msg_id DESC LIMIT " . ($limit + 1), [$cid, $before])->fetchAll();
    } else {
        $rows = Cot::$db->query("SELECT * FROM {$t} WHERE chat_id = ? AND msg_type <> 'del' ORDER BY msg_id DESC LIMIT " . ($limit + 1), [$cid])->fetchAll();
    }
    $more = count($rows) > $limit;
    $rows = array_reverse(array_slice($rows, 0, $limit));
    $names = msgr_names(msgr_row_user_ids($rows));
    $items = [];
    foreach ($rows as $r) {
        $items[] = msgr_item($r, $names, $uid);
    }
    $out = ['success' => true, 'items' => $items, 'more' => $more, 'peer_read' => msgr_peer_read($cid, $uid), 'now' => $now];
    if ($before === 0) {
        $out['read_id'] = (int) $mem['last_read_id'];
        $out['chat']    = msgr_chat_view($uid, $cid);
    }
    return $out;
}

/** User ids mentioned by message rows (authors, repliers, people named in system messages). */
function msgr_row_user_ids(array $rows): array
{
    $ids = [];
    foreach ($rows as $r) {
        $ids[] = (int) $r['user_id'];
        $ids[] = (int) ($r['reply_uid'] ?? 0);
        if ($r['msg_type'] === 'system') {
            foreach ((array) json_decode((string) $r['body'], true) as $v) {
                if (is_int($v)) {
                    $ids[] = $v;
                }
            }
        }
    }
    return $ids;
}

function msgr_poll(int $uid, int $cid, int $after, bool $markRead, int $dsince = 0): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access', ['gone' => true]);
    }
    $now  = msgr_now();
    $t    = msgr_t('messages');
    $rows = Cot::$db->query("SELECT * FROM {$t} WHERE chat_id = ? AND msg_id > ? AND msg_type <> 'del' ORDER BY msg_id ASC LIMIT 100", [$cid, $after])->fetchAll();
    $names = msgr_names(msgr_row_user_ids($rows));
    $items = [];
    foreach ($rows as $r) {
        $items[] = msgr_item($r, $names, $uid);
    }
    $deleted = [];
    if ($dsince > 0) {
        foreach (Cot::$db->query("SELECT msg_id FROM {$t} WHERE chat_id = ? AND msg_type = 'del' AND upd_ts >= ? ORDER BY msg_id DESC LIMIT 500", [$cid, $dsince])->fetchAll() as $r) {
            $deleted[] = (int) $r['msg_id'];
        }
    }
    if ($markRead) {
        msgr_mark_read($uid, $cid);
    }
    $typing = [];
    $limit  = $now - 12;
    foreach (Cot::$db->query('SELECT user_id FROM ' . msgr_t('members') . " WHERE chat_id = ? AND user_id <> ? AND state = 'active' AND typing_ts >= ?", [$cid, $uid, $limit])->fetchAll() as $r) {
        $typing[] = (int) $r['user_id'];
    }
    $tn = $typing ? array_map(static fn($i) => msgr_names([$i])[$i]['name'], $typing) : [];
    return [
        'success'   => true,
        'items'     => $items,
        'deleted'   => $deleted,
        'now'       => $now,
        'peer_read' => msgr_peer_read($cid, $uid),
        'typing'    => $tn,
        'chat'      => msgr_chat_view($uid, $cid),
    ];
}

function msgr_typing(int $uid, int $cid): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access');
    }
    Cot::$db->update(msgr_t('members'), ['typing_ts' => msgr_now()], 'chat_id = ? AND user_id = ?', [$cid, $uid]);
    return ['success' => true];
}

/** Recomputes the popup counters of other members after messages were deleted. */
function msgr_fix_notifs(int $cid): void
{
    $db = Cot::$db;
    foreach ($db->query('SELECT * FROM ' . msgr_t('notifs') . " WHERE chat_id = ? AND kind = 'message'", [$cid])->fetchAll() as $n) {
        $u   = (int) $n['user_id'];
        $mem = msgr_member($cid, $u);
        $last = $mem ? (int) $mem['last_read_id'] : PHP_INT_MAX;
        $mt  = msgr_t('messages');
        $cnt = (int) $db->query("SELECT COUNT(*) FROM {$mt} WHERE chat_id = ? AND msg_id > ? AND user_id <> ? AND msg_type = 'text'", [$cid, $last, $u])->fetchColumn();
        if ($cnt === 0) {
            $db->delete(msgr_t('notifs'), 'notif_id = ?', [(int) $n['notif_id']]);
            continue;
        }
        $body = $db->query("SELECT body FROM {$mt} WHERE chat_id = ? AND msg_id > ? AND user_id <> ? AND msg_type = 'text' ORDER BY msg_id DESC LIMIT 1", [$cid, $last, $u])->fetchColumn();
        $db->update(msgr_t('notifs'), ['cnt' => $cnt, 'preview' => $body === false ? '' : msgr_preview((string) $body, 140)], 'notif_id = ?', [(int) $n['notif_id']]);
    }
}

/** A user deletes his own message: the row stays as an empty "tombstone" so other open browsers learn about it. */
function msgr_delete_message(int $uid, int $cid, int $mid): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access');
    }
    $t = msgr_t('messages');
    $r = Cot::$db->query("SELECT user_id, msg_type FROM {$t} WHERE msg_id = ? AND chat_id = ?", [$mid, $cid])->fetch();
    if (!$r || (int) $r['user_id'] !== $uid || $r['msg_type'] !== 'text') {
        return msgr_fail('err_del');
    }
    return msgr_transaction(function () use ($uid, $cid, $mid, $t) {
        $db = Cot::$db;
        $db->update($t, ['msg_type' => 'del', 'body' => '', 'quote' => '', 'reply_id' => 0, 'reply_uid' => 0, 'upd_ts' => msgr_now()], 'msg_id = ? AND chat_id = ?', [$mid, $cid]);
        $db->update($t, ['quote' => ''], 'chat_id = ? AND reply_id = ?', [$cid, $mid]);
        msgr_fix_notifs($cid);
        return ['success' => true, 'ids' => [$mid], 'now' => msgr_now()];
    });
}

/** Deletes all own messages of the user in this chat (system messages and other people's messages stay). */
function msgr_delete_all(int $uid, int $cid): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access');
    }
    $t = msgr_t('messages');
    return msgr_transaction(function () use ($uid, $cid, $t) {
        $db  = Cot::$db;
        $ids = array_map('intval', $db->query("SELECT msg_id FROM {$t} WHERE chat_id = ? AND user_id = ? AND msg_type = 'text'", [$cid, $uid])->fetchAll(PDO::FETCH_COLUMN));
        if ($ids) {
            $db->update($t, ['msg_type' => 'del', 'body' => '', 'quote' => '', 'reply_id' => 0, 'reply_uid' => 0, 'upd_ts' => msgr_now()], "chat_id = ? AND user_id = ? AND msg_type = 'text'", [$cid, $uid]);
            foreach (array_chunk($ids, 500) as $chunk) {
                $db->update($t, ['quote' => ''], 'chat_id = ? AND reply_id IN (' . implode(',', $chunk) . ')', [$cid]);
            }
            msgr_fix_notifs($cid);
        }
        return ['success' => true, 'ids' => array_slice($ids, 0, 2000), 'count' => count($ids), 'now' => msgr_now()];
    });
}

/* ---------------------------------------------------------------- chat list / views */

/** Light description of one chat for the viewer (title, peer, members). */
function msgr_chat_view(int $uid, int $cid): array
{
    $chat = msgr_chat($cid);
    if (!$chat) {
        return [];
    }
    $members = msgr_members($cid);
    $invited = msgr_members($cid, 'invited');
    $names   = msgr_names(array_merge(array_keys($members), array_keys($invited)));
    $mine    = $members[$uid] ?? null;
    $view = [
        'id'      => (int) $chat['chat_id'],
        'type'    => $chat['chat_type'],
        'title'   => msgr_title($chat, $members, $names, $uid),
        'muted'   => $mine ? (int) $mine['muted'] === 1 : false,
        'owner'   => (int) $chat['owner_id'] === $uid,
        'seed'    => (int) $chat['chat_id'],
        'members' => [],
        'invited' => [],
    ];
    foreach ($members as $id => $m) {
        $view['members'][] = ['id' => $id, 'name' => $names[$id]['name'], 'online' => msgr_online($names[$id]['lastlog']), 'seen' => $names[$id]['lastlog'], 'me' => $id === $uid];
    }
    foreach ($invited as $id => $m) {
        $view['invited'][] = ['id' => $id, 'name' => $names[$id]['name']];
    }
    if ($chat['chat_type'] === 'dm') {
        foreach ($members as $id => $m) {
            if ($id !== $uid) {
                $view['seed']   = $id;
                $view['peer']   = ['id' => $id, 'name' => $names[$id]['name'], 'online' => msgr_online($names[$id]['lastlog']), 'seen' => $names[$id]['lastlog']];
                $view['peer_url'] = cot_url('users', ['m' => 'details', 'id' => $id, 'u' => $names[$id]['name']], '', true);
            }
        }
    }
    return $view;
}

function msgr_online(int $lastlog): bool
{
    return $lastlog > 0 && msgr_now() - $lastlog < 300;
}

/** Sidebar: active chats (newest first) + pending invitations. */
function msgr_list_chats(int $uid): array
{
    $db = Cot::$db;
    $rows = $db->query(
        'SELECT c.*, mb.muted, mb.last_read_id FROM ' . msgr_t('members') . ' mb INNER JOIN ' . msgr_t('chats') . " c ON c.chat_id = mb.chat_id
         WHERE mb.user_id = ? AND mb.state = 'active' ORDER BY c.last_ts DESC, c.chat_id DESC LIMIT 200",
        [$uid]
    )->fetchAll();
    $unread = [];
    foreach ($db->query(
        'SELECT mb.chat_id, COUNT(m.msg_id) AS n FROM ' . msgr_t('members') . ' mb LEFT JOIN ' . msgr_t('messages') . " m
           ON m.chat_id = mb.chat_id AND m.msg_id > mb.last_read_id AND m.user_id <> mb.user_id AND m.msg_type = 'text'
         WHERE mb.user_id = ? AND mb.state = 'active' GROUP BY mb.chat_id",
        [$uid]
    )->fetchAll() as $r) {
        $unread[(int) $r['chat_id']] = (int) $r['n'];
    }
    $cids = array_map(static fn($r) => (int) $r['chat_id'], $rows);
    $allMembers = [];
    $ids = [];
    if ($cids) {
        foreach ($db->query('SELECT chat_id, user_id FROM ' . msgr_t('members') . ' WHERE state = \'active\' AND chat_id IN (' . implode(',', $cids) . ') ORDER BY joined_ts, user_id')->fetchAll() as $r) {
            $allMembers[(int) $r['chat_id']][(int) $r['user_id']] = $r;
            $ids[] = (int) $r['user_id'];
        }
    }
    $lastRows = [];
    if ($cids) {
        // the newest message that has not been deleted
        foreach ($db->query('SELECT MAX(msg_id) AS m FROM ' . msgr_t('messages') . " WHERE msg_type <> 'del' AND chat_id IN (" . implode(',', $cids) . ') GROUP BY chat_id')->fetchAll() as $r) {
            $lastRows[] = (int) $r['m'];
        }
    }
    $lastMsgs = [];
    if ($lastRows) {
        foreach ($db->query('SELECT * FROM ' . msgr_t('messages') . ' WHERE msg_id IN (' . implode(',', $lastRows) . ')')->fetchAll() as $m) {
            $lastMsgs[(int) $m['chat_id']] = $m;
            $ids = array_merge($ids, msgr_row_user_ids([$m]));
        }
    }
    $names = msgr_names($ids);
    $chats = [];
    foreach ($rows as $r) {
        $cid  = (int) $r['chat_id'];
        $mem  = $allMembers[$cid] ?? [];
        $item = [
            'id'     => $cid,
            'type'   => $r['chat_type'],
            'title'  => msgr_title($r, $mem, $names, $uid),
            'seed'   => $cid,
            'unread' => $unread[$cid] ?? 0,
            'muted'  => (int) $r['muted'] === 1,
            'ts'     => (int) $r['last_ts'],
            'last'   => null,
            'online' => false,
            'count'  => count($mem),
        ];
        if ($r['chat_type'] === 'dm') {
            foreach ($mem as $id => $_) {
                if ($id !== $uid) {
                    $item['seed']   = $id;
                    $item['online'] = msgr_online($names[$id]['lastlog'] ?? 0);
                }
            }
        }
        if (isset($lastMsgs[$cid])) {
            $lm  = msgr_item($lastMsgs[$cid], $names, $uid);
            $txt = $lm['sys'] ? msgr_trim($lm['text'], 90) : msgr_preview($lm['text'], 90);
            $item['last'] = ['text' => $txt, 'mine' => $lm['mine'], 'sys' => $lm['sys'], 'from' => $r['chat_type'] === 'group' && !$lm['sys'] && !$lm['mine'] ? $lm['name'] : '', 'ts' => $lm['ts']];
        }
        $chats[] = $item;
    }
    return ['success' => true, 'chats' => $chats, 'invites' => msgr_invite_list($uid)];
}

function msgr_invite_list(int $uid): array
{
    $rows = Cot::$db->query(
        'SELECT mb.chat_id, mb.invited_by, c.title, c.chat_type FROM ' . msgr_t('members') . ' mb INNER JOIN ' . msgr_t('chats') . " c ON c.chat_id = mb.chat_id
         WHERE mb.user_id = ? AND mb.state = 'invited' ORDER BY mb.chat_id DESC LIMIT 20",
        [$uid]
    )->fetchAll();
    $names = msgr_names(array_map(static fn($r) => (int) $r['invited_by'], $rows));
    $out   = [];
    foreach ($rows as $r) {
        $cid     = (int) $r['chat_id'];
        $members = msgr_members($cid);
        $mn      = msgr_names(array_keys($members));
        $chat    = ['chat_type' => 'group', 'title' => (string) $r['title']];
        $out[] = ['chat_id' => $cid, 'title' => msgr_title($chat, $members, $mn, 0), 'by' => $names[(int) $r['invited_by']]['name'], 'by_id' => (int) $r['invited_by']];
    }
    return $out;
}

/* ---------------------------------------------------------------- invitations and membership */

function msgr_invite(int $uid, int $cid, int $target): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access');
    }
    if ($target === $uid || !msgr_user_ok($target)) {
        return msgr_fail('err_no_user');
    }
    return msgr_transaction(function () use ($uid, $cid, $target) {
        $chat = msgr_chat($cid);
        if (!$chat) {
            return msgr_fail('err_no_chat');
        }
        $existing = msgr_member($cid, $target);
        if ($existing) {
            return msgr_fail($existing['state'] === 'active' ? 'err_already' : 'err_already_invited');
        }
        $members = msgr_members($cid);
        $pending = msgr_members($cid, 'invited');
        if (count($members) + count($pending) >= (int) msgr_cfg('max_members', 20)) {
            return msgr_fail('err_full');
        }
        $db  = Cot::$db;
        $now = msgr_now();
        if ($chat['chat_type'] === 'dm') {
            // a dialog between two becomes a group chat; a new dialog of the same pair may be started later
            $db->update(msgr_t('chats'), ['chat_type' => 'group', 'dm_key' => null], 'chat_id = ?', [$cid]);
            msgr_system_message($cid, ['k' => 'group', 'a' => $uid]);
        }
        $db->insert(msgr_t('members'), ['chat_id' => $cid, 'user_id' => $target, 'role' => 'member', 'state' => 'invited', 'invited_by' => $uid, 'joined_ts' => $now]);
        msgr_system_message($cid, ['k' => 'invite', 'a' => $uid, 'b' => $target]);
        msgr_upsert_notif($target, $cid, 'invite', $uid, '');
        return ['success' => true, 'chat' => msgr_chat_view($uid, $cid)];
    });
}

function msgr_join(int $uid, int $cid): array
{
    return msgr_transaction(function () use ($uid, $cid) {
        $mem = msgr_member($cid, $uid);
        if (!$mem || $mem['state'] !== 'invited') {
            return msgr_fail('err_no_invite');
        }
        $last = (int) Cot::$db->query('SELECT last_msg_id FROM ' . msgr_t('chats') . ' WHERE chat_id = ?', [$cid])->fetchColumn();
        Cot::$db->update(msgr_t('members'), ['state' => 'active', 'joined_ts' => msgr_now(), 'last_read_id' => $last], 'chat_id = ? AND user_id = ?', [$cid, $uid]);
        msgr_clear_notifs($uid, $cid, 'invite');
        $row = msgr_system_message($cid, ['k' => 'join', 'a' => $uid]);
        // let the others know a person joined (no popup counter for system lines)
        return ['success' => true, 'chat_id' => $cid, 'last' => (int) $row['msg_id']];
    });
}

function msgr_decline(int $uid, int $cid): array
{
    return msgr_transaction(function () use ($uid, $cid) {
        $mem = msgr_member($cid, $uid);
        if (!$mem || $mem['state'] !== 'invited') {
            return msgr_fail('err_no_invite');
        }
        Cot::$db->delete(msgr_t('members'), 'chat_id = ? AND user_id = ?', [$cid, $uid]);
        msgr_clear_notifs($uid, $cid);
        msgr_system_message($cid, ['k' => 'declined', 'a' => $uid]);
        return ['success' => true];
    });
}

function msgr_leave(int $uid, int $cid): array
{
    return msgr_transaction(function () use ($uid, $cid) {
        $mem  = msgr_member($cid, $uid);
        $chat = msgr_chat($cid);
        if (!$mem || !$chat || $mem['state'] !== 'active') {
            return msgr_fail('err_access');
        }
        if ($chat['chat_type'] === 'dm') {
            return msgr_fail('err_leave_dm');
        }
        Cot::$db->delete(msgr_t('members'), 'chat_id = ? AND user_id = ?', [$cid, $uid]);
        msgr_clear_notifs($uid, $cid);
        $rest = msgr_members($cid);
        if (!$rest) {
            msgr_delete_chat($cid);
            return ['success' => true, 'deleted' => true];
        }
        if ((int) $chat['owner_id'] === $uid) {
            Cot::$db->update(msgr_t('chats'), ['owner_id' => (int) array_key_first($rest)], 'chat_id = ?', [$cid]);
        }
        msgr_system_message($cid, ['k' => 'left', 'a' => $uid]);
        return ['success' => true];
    });
}

function msgr_mute(int $uid, int $cid, bool $on): array
{
    $mem = msgr_member($cid, $uid);
    if (!$mem || $mem['state'] !== 'active') {
        return msgr_fail('err_access');
    }
    Cot::$db->update(msgr_t('members'), ['muted' => $on ? 1 : 0], 'chat_id = ? AND user_id = ?', [$cid, $uid]);
    if ($on) {
        msgr_clear_notifs($uid, $cid, 'message');
    }
    return ['success' => true, 'muted' => $on];
}

function msgr_rename(int $uid, int $cid, string $title): array
{
    $chat = msgr_chat($cid);
    $mem  = msgr_member($cid, $uid);
    if (!$chat || !$mem || $mem['state'] !== 'active' || $chat['chat_type'] !== 'group') {
        return msgr_fail('err_access');
    }
    $title = msgr_trim(msgr_clean_text($title), 100);
    return msgr_transaction(function () use ($uid, $cid, $title) {
        Cot::$db->update(msgr_t('chats'), ['title' => $title], 'chat_id = ?', [$cid]);
        msgr_system_message($cid, ['k' => 'rename', 'a' => $uid, 't' => $title]);
        return ['success' => true, 'chat' => msgr_chat_view($uid, $cid)];
    });
}

/** Nickname search for the "invite" form: not yet in the chat, not banned/inactive. */
function msgr_user_search(int $uid, int $cid, string $q): array
{
    $q = trim(preg_replace('/\s+/u', ' ', $q) ?? '');
    if (mb_strlen($q) < 2) {
        return ['success' => true, 'users' => []];
    }
    if ($cid > 0) {
        $mem = msgr_member($cid, $uid);
        if (!$mem || $mem['state'] !== 'active') {
            return msgr_fail('err_access');
        }
    }
    $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
    $pre  = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
    $bad  = (defined('COT_GROUP_INACTIVE') ? COT_GROUP_INACTIVE : 2) . ',' . (defined('COT_GROUP_BANNED') ? COT_GROUP_BANNED : 3);
    $sql  = 'SELECT user_id, user_name FROM ' . msgr_users_t() . " WHERE user_name LIKE ? ESCAPE '!' AND user_id <> ? AND user_maingrp NOT IN ($bad)";
    $par  = [$like, $uid];
    if ($cid > 0) {
        $sql .= ' AND user_id NOT IN (SELECT user_id FROM ' . msgr_t('members') . ' WHERE chat_id = ?)';
        $par[] = $cid;
    }
    $sql .= " ORDER BY (CASE WHEN user_name LIKE ? ESCAPE '!' THEN 0 ELSE 1 END), user_name LIMIT 8";
    $par[] = $pre;
    $users = [];
    foreach (Cot::$db->query($sql, $par)->fetchAll() as $r) {
        $users[] = ['id' => (int) $r['user_id'], 'name' => (string) $r['user_name']];
    }
    return ['success' => true, 'users' => $users];
}

/* ---------------------------------------------------------------- notifications and boot data */

function msgr_close_notif(int $uid, int $notifId): array
{
    Cot::$db->update(msgr_t('notifs'), ['closed' => 1], 'notif_id = ? AND user_id = ?', [$notifId, $uid]);
    return ['success' => true];
}

/**
 * Everything the background widget needs: counters and the popups that are still open.
 * $open = false for a user whose dialogs are locked by his own access password: counters and names stay,
 * the message text is left out of the popups.
 */
function msgr_sync(int $uid, bool $open = true): array
{
    msgr_presence_touch($uid);
    $rows = Cot::$db->query(
        'SELECT * FROM ' . msgr_t('notifs') . ' WHERE user_id = ? AND closed = 0 ORDER BY updated_ts DESC, notif_id DESC LIMIT 8',
        [$uid]
    )->fetchAll();
    $ids = [];
    foreach ($rows as $r) {
        $ids[] = (int) $r['from_id'];
    }
    $names  = msgr_names($ids);
    $notifs = [];
    foreach ($rows as $r) {
        $cid  = (int) $r['chat_id'];
        $chat = msgr_chat($cid);
        if (!$chat) {
            continue;
        }
        $mem  = msgr_members($cid);
        $mn   = msgr_names(array_keys($mem));
        $uidV = $r['kind'] === 'invite' ? 0 : $uid;
        $notifs[] = [
            'id'      => (int) $r['notif_id'],
            'kind'    => $r['kind'],
            'chat_id' => $cid,
            'from_id' => (int) $r['from_id'],
            'from'    => $names[(int) $r['from_id']]['name'],
            'title'   => msgr_title($chat, $mem, $mn, $uidV),
            'is_group' => $chat['chat_type'] === 'group',
            'preview' => $open ? (string) $r['preview'] : '',
            'cnt'     => (int) $r['cnt'],
            'ts'      => (int) $r['updated_ts'],
        ];
    }
    return [
        'success' => true,
        'unread'  => msgr_unread_total($uid),
        'invites' => msgr_invites_total($uid),
        'notifs'  => $notifs,
        'now'     => msgr_now(),
    ];
}

/** Language strings for JS (msgr_* without the prefix, minus admin_*). */
function msgr_js_lang(): array
{
    msgr_lang_load();
    $lang = [];
    foreach (Cot::$L as $key => $value) {
        $key = (string) $key;
        if (strpos($key, 'msgr_') === 0 && strpos($key, 'msgr_admin_') !== 0) {
            $lang[substr($key, 5)] = $value;
        }
    }
    return $lang;
}

/* ---------------------------------------------------------------- presence of the administrator */

const MSGR_ONLINE_WINDOW = 120;     // seconds: the administrator counts as "online" this long after his last page view or background check

/**
 * Remembers that the administrator (the user of the setting support_uid) has an open page: every page view and every background check of
 * the messenger (every poll_seconds, a hidden tab at least once a minute) calls this through msgr_sync(). Writes at most once per 20 seconds.
 */
function msgr_presence_touch(int $uid): void
{
    try {
        if ($uid <= 0 || $uid !== msgr_support_uid()) {
            return;
        }
        $now = msgr_now();
        $st  = Cot::$db->query('UPDATE ' . msgr_t('meta') . " SET meta_val = ? WHERE meta_key = 'seen_admin' AND meta_val <= ?", [$now, $now - 20]);
        if ($st->rowCount() === 0) {
            Cot::$db->query('INSERT IGNORE INTO ' . msgr_t('meta') . " (meta_key, meta_val) VALUES ('seen_admin', ?)", [$now]);
        }
    } catch (Throwable $e) {
        error_log('[messenger] presence: ' . $e->getMessage());
    }
}

/** Is the administrator on the site right now (a page of the messenger was open within the last MSGR_ONLINE_WINDOW seconds)? */
function msgr_admin_online(): bool
{
    $seen = (int) Cot::$db->query('SELECT meta_val FROM ' . msgr_t('meta') . " WHERE meta_key = 'seen_admin'")->fetchColumn();
    return $seen > 0 && $seen >= msgr_now() - MSGR_ONLINE_WINDOW;
}

/** Config for the JS client on every page. $extra: page specific keys. */
function msgr_boot(int $uid, array $extra = []): array
{
    $gate = msgr_gate_state($uid);
    return array_merge([
        'ajax'      => cot_url('plug', ['r' => 'messenger'], '', true),
        'xk'        => Cot::$sys['xk'],
        'me'        => $uid,
        'maxLen'    => msgr_max_len(),
        'flood'     => (int) msgr_cfg('flood_seconds', 1),
        'poll'      => max(10, (int) msgr_cfg('poll_seconds', 10)),
        'gate'      => $gate,                                   // 'locked': the user has an access password and has not entered it yet
        'pwdAllowed' => msgr_pwd_allowed(),
        'hasPwd'    => msgr_pwd_allowed() && msgr_has_password($uid),
        'ver'       => MSGR_VERSION,
        'sounds'    => (int) msgr_cfg('sounds', 1) === 1,
        'isSupport' => msgr_support_uid() === $uid,            // the administrator gets his own incoming sound (sounds/02-incoming-admin.mp3)
        'sfx'       => ['base' => rtrim((string) Cot::$cfg['plugins_dir'], '/') . '/messenger/sounds/'],
        'popups'    => (int) msgr_cfg('popups', 1) === 1,
        'smileys'   => msgr_smileys(),
        'colors'    => ['#e17076', '#faa774', '#a695e7', '#7bc862', '#6ec9cb', '#65aadd', '#ee7aae'],   // name colors in group chats
        'urls'      => [
            'home' => msgr_url('home', [], true),
            'chat' => msgr_url('chat', ['id' => '__ID__'], true),
            'new'  => msgr_url('new', ['u' => '__ID__'], true),
            'user' => cot_url('users', ['m' => 'details', 'id' => '__ID__'], '', true),
            'support' => msgr_support_url($uid),
        ],
        'sync'      => msgr_sync($uid, $gate === 'off'),
        'lang'      => msgr_js_lang(),
    ], $extra);
}

/** Header link markup (also used for the {HEADER_MESSENGER} tag). */
function msgr_header_link(int $uid): string
{
    $n = msgr_unread_total($uid) + msgr_invites_total($uid);
    return '<a class="msgr-hdr" href="' . htmlspecialchars(msgr_url('home')) . '" data-msgr-link="1">'
        . '<span class="msgr-hdr-ico" aria-hidden="true"></span><span class="msgr-hdr-text">' . htmlspecialchars(msgr_msg('hdr_link')) . '</span>'
        . '<span class="msgr-badge' . ($n > 0 ? '' : ' is-zero') . '" data-msgr-badge="1">' . ($n > 99 ? '99+' : $n) . '</span></a>';
}

/* ---------------------------------------------------------------- HTML templates of the interface */

/** Language strings as flat template tags: msgr_search -> {L_SEARCH}. Values are HTML-escaped. */
function msgr_tpl_vars(): array
{
    msgr_lang_load();
    $vars = [];
    foreach (Cot::$L as $key => $value) {
        $key = (string) $key;
        if (strpos($key, 'msgr_') === 0 && strpos($key, 'msgr_admin_') !== 0 && is_scalar($value)) {
            $vars['L_' . strtoupper(substr($key, 5))] = htmlspecialchars((string) $value, ENT_QUOTES);
        }
    }
    return $vars;
}

/**
 * Hidden HTML of the interface pieces (tpl/messenger.widget.tpl). The browser script clones these <template> elements and
 * fills them with data, so texts, markup, icons and the emoji panel can be changed in the template without touching JavaScript.
 * Blocks: BASE (every page: popups, launcher), COMPOSE (profile pages), APP (the messenger page).
 */
function msgr_widget_html(): string
{
    $app = (Cot::$sys['msgr_app']['page'] ?? '') === 'app';
    $t   = new XTemplate(cot_tplfile(['messenger', 'widget'], 'plug'));
    $t->assign(msgr_tpl_vars());
    $t->assign(['MSGR_PWD_ALLOWED' => msgr_pwd_allowed(), 'MSGR_SUPPORT_URL' => htmlspecialchars(msgr_support_url((int) Cot::$usr['id']), ENT_QUOTES)]);
    $t->parse('MAIN.BASE');
    if (!empty(Cot::$sys['msgr_profile']) && !$app) {
        $t->parse('MAIN.COMPOSE');
    }
    if ($app) {
        $t->parse('MAIN.APP');
    }
    $t->parse('MAIN');
    return $t->text('MAIN') . "\n";
}
