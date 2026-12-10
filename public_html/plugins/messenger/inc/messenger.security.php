<?php
/**
 * File: messenger.security.php
 * Path: plugins/messenger/inc/messenger.security.php
 *
 * Security layer of the messenger (loaded by messenger.functions.php):
 *  - the optional access password of a user: every user decides himself whether to have one; the password is stored
 *    as a password_hash only and checked on the server;
 *  - per-page-load unlock tokens kept in the PHP session;
 *  - idempotent database migration (1.0.0 / 1.1.0 / 1.2.0 -> 1.3.0).
 */
defined('COT_CODE') or die('Wrong URL.');

const MSGR_PWD_MIN        = 8;      // characters
const MSGR_PWD_MAX_BYTES  = 72;     // bcrypt limit
const MSGR_PWD_TRIES      = 5;      // wrong passwords before a pause
const MSGR_PWD_PAUSE      = 300;    // seconds
const MSGR_TOKEN_IDLE     = 43200;  // an unlock token dies after 12 hours without use
const MSGR_TOKEN_KEEP     = 10;     // unlocked tabs per session

/* ---------------------------------------------------------------- switches */

/** The administrator allows users to protect their dialogs with a password. Protection itself is a personal choice. */
function msgr_pwd_allowed(): bool
{
    return (int) msgr_cfg('pwd_allow', 1) === 1;
}

/* ---------------------------------------------------------------- per-user row */

/** The user's security row; a user without one gets the defaults (nothing is written). */
function msgr_urow(int $uid): array
{
    $r = Cot::$db->query('SELECT * FROM ' . msgr_t('users') . ' WHERE user_id = ?', [$uid])->fetch();
    if ($r) {
        return $r;
    }
    return ['user_id' => $uid, 'pwd_hash' => '', 'pwd_ts' => 0, 'pwd_fail' => 0, 'pwd_fail_ts' => 0, 'pwd_reset_ts' => 0];
}

function msgr_urow_save(int $uid, array $fields): void
{
    $db = Cot::$db;
    $t  = msgr_t('users');
    if ($db->query("SELECT user_id FROM {$t} WHERE user_id = ?", [$uid])->fetchColumn() !== false) {
        $db->update($t, $fields, 'user_id = ?', [$uid]);
    } else {
        try {
            $db->insert($t, array_merge(['user_id' => $uid], $fields));
        } catch (Throwable $e) {            // a parallel request created the row a moment ago
            $db->update($t, $fields, 'user_id = ?', [$uid]);
        }
    }
}

/* ---------------------------------------------------------------- access password */

function msgr_has_password(int $uid): bool
{
    return msgr_urow($uid)['pwd_hash'] !== '';
}

/**
 * 'locked': passwords are allowed on the site AND this user has set one (it is asked at every opening of the messenger page);
 * 'off': nothing is asked (the user has no password, or the administrator has switched passwords off).
 */
function msgr_gate_state(int $uid): string
{
    return (msgr_pwd_allowed() && msgr_has_password($uid)) ? 'locked' : 'off';
}

/** Seconds the user still has to wait after too many wrong passwords. */
function msgr_pwd_wait(array $u): int
{
    if ((int) $u['pwd_fail'] >= MSGR_PWD_TRIES) {
        $left = MSGR_PWD_PAUSE - (msgr_now() - (int) $u['pwd_fail_ts']);
        return $left > 0 ? $left : 0;
    }
    return 0;
}

/** Verifies the password with the failure counter. Returns null on success or an error array. */
function msgr_pwd_verify(int $uid, string $pwd): ?array
{
    $u = msgr_urow($uid);
    if ($u['pwd_hash'] === '') {
        return msgr_fail('err_pwd_none');
    }
    $wait = msgr_pwd_wait($u);
    if ($wait > 0) {
        return msgr_fail('err_pwd_wait', ['wait' => $wait]);
    }
    if ($pwd !== '' && password_verify($pwd, (string) $u['pwd_hash'])) {
        if ((int) $u['pwd_fail'] > 0) {
            msgr_urow_save($uid, ['pwd_fail' => 0, 'pwd_fail_ts' => 0]);
        }
        if (password_needs_rehash((string) $u['pwd_hash'], PASSWORD_DEFAULT)) {
            msgr_urow_save($uid, ['pwd_hash' => password_hash($pwd, PASSWORD_DEFAULT)]);
        }
        return null;
    }
    $fails = ((int) $u['pwd_fail'] >= MSGR_PWD_TRIES ? 0 : (int) $u['pwd_fail']) + 1;
    msgr_urow_save($uid, ['pwd_fail' => $fails, 'pwd_fail_ts' => msgr_now()]);
    return msgr_fail('err_pwd_wrong', ['left' => max(0, MSGR_PWD_TRIES - $fails)]);
}

/** Returns an error key for a password that is not acceptable, or null. */
function msgr_pwd_problem(string $pwd): ?string
{
    if (mb_strlen($pwd) < MSGR_PWD_MIN) {
        return 'err_pwd_short';
    }
    if (strlen($pwd) > MSGR_PWD_MAX_BYTES) {
        return 'err_pwd_long';
    }
    return null;
}

/** Page-load bound unlock: a random token that only lives in the browser tab's memory and in the session. */
function msgr_token_issue(): string
{
    $tok = bin2hex(random_bytes(24));
    $map = isset($_SESSION['msgr_ut']) && is_array($_SESSION['msgr_ut']) ? $_SESSION['msgr_ut'] : [];
    $now = msgr_now();
    foreach ($map as $h => $ts) {
        if ($now - (int) $ts > MSGR_TOKEN_IDLE) {
            unset($map[$h]);
        }
    }
    $map[hash('sha256', $tok)] = $now;
    arsort($map);
    $_SESSION['msgr_ut'] = array_slice($map, 0, MSGR_TOKEN_KEEP, true);
    return $tok;
}

function msgr_token_ok(string $tok): bool
{
    if ($tok === '' || !preg_match('/^[a-f0-9]{48}$/', $tok) || empty($_SESSION['msgr_ut']) || !is_array($_SESSION['msgr_ut'])) {
        return false;
    }
    $h = hash('sha256', $tok);
    if (!isset($_SESSION['msgr_ut'][$h])) {
        return false;
    }
    $now = msgr_now();
    if ($now - (int) $_SESSION['msgr_ut'][$h] > MSGR_TOKEN_IDLE) {
        unset($_SESSION['msgr_ut'][$h]);
        return false;
    }
    $_SESSION['msgr_ut'][$h] = $now;
    return true;
}

/** Is this request allowed to read or write dialogs? Always true for a user without an access password. */
function msgr_gate_ok(int $uid, string $token): bool
{
    if (msgr_gate_state($uid) === 'off') {
        return true;
    }
    return msgr_token_ok($token);
}

function msgr_unlock(int $uid, string $pwd): array
{
    if (msgr_gate_state($uid) === 'off') {
        return ['success' => true, 'token' => ''];
    }
    $err = msgr_pwd_verify($uid, $pwd);
    if ($err) {
        return $err;
    }
    return ['success' => true, 'token' => msgr_token_issue()];
}

/**
 * Creates or changes the access password of the user. A changed password needs the old one.
 * The tab stays unlocked (the answer carries a fresh token); other tabs ask for the password at their next request.
 */
function msgr_pwd_set(int $uid, string $new, string $old): array
{
    if (!msgr_pwd_allowed()) {
        return msgr_fail('err_pwd_off');
    }
    $problem = msgr_pwd_problem($new);
    if ($problem) {
        return msgr_fail($problem);
    }
    if (msgr_has_password($uid)) {
        $err = msgr_pwd_verify($uid, $old);
        if ($err) {
            return $err;
        }
    }
    msgr_urow_save($uid, ['pwd_hash' => password_hash($new, PASSWORD_DEFAULT), 'pwd_ts' => msgr_now(), 'pwd_fail' => 0, 'pwd_fail_ts' => 0]);
    return ['success' => true, 'token' => msgr_token_issue()];
}

/** The user removes his password; the current one is required. */
function msgr_pwd_remove(int $uid, string $old): array
{
    if (!msgr_has_password($uid)) {
        return ['success' => true];
    }
    $err = msgr_pwd_verify($uid, $old);
    if ($err) {
        return $err;
    }
    msgr_urow_save($uid, ['pwd_hash' => '', 'pwd_ts' => 0]);
    return ['success' => true];
}

/** Administrator: the password of the user is removed (a forgotten password); the user may set a new one himself. */
function msgr_pwd_admin_reset(int $uid): bool
{
    if (!msgr_user_ok($uid)) {
        return false;
    }
    msgr_urow_save($uid, ['pwd_hash' => '', 'pwd_ts' => 0, 'pwd_fail' => 0, 'pwd_fail_ts' => 0, 'pwd_reset_ts' => msgr_now()]);
    return true;
}

/* ---------------------------------------------------------------- schema migration (1.0.0 / 1.1.0 / 1.2.0 -> 1.3.0) */

/** @return array<string,array<string,string>> table => column => definition (columns that must exist after the migration) */
function msgr_schema_columns(): array
{
    return [
        'messages' => [
            'reply_id'  => "INT(11) NOT NULL DEFAULT 0 AFTER `body`",
            'reply_uid' => "INT(11) NOT NULL DEFAULT 0 AFTER `reply_id`",
            'quote'     => "VARCHAR(120) NOT NULL DEFAULT '' AFTER `reply_uid`",
            'upd_ts'    => "INT(11) NOT NULL DEFAULT 0 AFTER `created_ts`",
        ],
        'members' => [
            'mail_msg' => "INT(11) NOT NULL DEFAULT 0 AFTER `typing_ts`",
        ],
    ];
}

/** Columns of version 1.1.0 (end-to-end encryption) that version 1.2.0 no longer has. */
function msgr_schema_obsolete(): array
{
    return [
        'chats'   => ['enc'],
        'members' => ['wkey', 'wby'],
        'users'   => ['pub', 'wpriv', 'kdf_salt', 'kdf_iter', 'keys_ts'],
    ];
}

function msgr_table_exists(string $name): bool
{
    return Cot::$db->query('SHOW TABLES LIKE ' . Cot::$db->quote(msgr_t($name)))->fetchColumn() !== false;
}

function msgr_column_exists(string $table, string $col): bool
{
    return Cot::$db->query('SHOW COLUMNS FROM `' . msgr_t($table) . '` LIKE ' . Cot::$db->quote($col))->fetch() ? true : false;
}

/** What is missing or left over in the database (empty list = schema is current). */
function msgr_schema_missing(): array
{
    $miss = [];
    foreach (['chats', 'members', 'messages', 'notifs', 'users', 'meta'] as $t) {
        if (!msgr_table_exists($t)) {
            $miss[] = 'table ' . $t;
        }
    }
    foreach (msgr_schema_columns() as $t => $cols) {
        if (!msgr_table_exists($t)) {
            continue;
        }
        foreach ($cols as $c => $def) {
            if (!msgr_column_exists($t, $c)) {
                $miss[] = $t . '.' . $c;
            }
        }
    }
    foreach (msgr_schema_obsolete() as $t => $cols) {
        if (!msgr_table_exists($t)) {
            continue;
        }
        foreach ($cols as $c) {
            if (msgr_column_exists($t, $c)) {
                $miss[] = 'obsolete ' . $t . '.' . $c;
            }
        }
    }
    return $miss;
}

/**
 * Brings a 1.0.0, 1.1.0 or 1.2.0 database to 1.3.0. Safe to run any number of times. Returns the list of performed steps.
 * Encrypted chats of version 1.1.0 cannot be read without the browser keys of their members, so they are deleted
 * together with their messages (the log tells how many).
 */
function msgr_migrate(): array
{
    $db  = Cot::$db;
    $log = [];
    if (!msgr_table_exists('users')) {
        $db->query('CREATE TABLE IF NOT EXISTS `' . msgr_t('users') . '` (
          `user_id` INT(11) NOT NULL, `pwd_hash` VARCHAR(255) NOT NULL DEFAULT \'\', `pwd_ts` INT(11) NOT NULL DEFAULT 0,
          `pwd_fail` INT(11) NOT NULL DEFAULT 0, `pwd_fail_ts` INT(11) NOT NULL DEFAULT 0, `pwd_reset_ts` INT(11) NOT NULL DEFAULT 0,
          PRIMARY KEY (`user_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        $log[] = 'created table users';
    }
    if (!msgr_table_exists('meta')) {
        $db->query('CREATE TABLE IF NOT EXISTS `' . msgr_t('meta') . '` (
          `meta_key` VARCHAR(32) NOT NULL, `meta_val` INT(11) NOT NULL DEFAULT 0, PRIMARY KEY (`meta_key`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        $log[] = 'created table meta';
    }
    $mailNew = msgr_table_exists('members') && !msgr_column_exists('members', 'mail_msg');
    foreach (msgr_schema_columns() as $t => $cols) {
        foreach ($cols as $c => $def) {
            if (!msgr_column_exists($t, $c)) {
                $db->query('ALTER TABLE `' . msgr_t($t) . '` ADD COLUMN `' . $c . '` ' . $def);
                $log[] = "added $t.$c";
            }
        }
    }
    if ($mailNew) {
        // e-mail notifications are new in 1.3.0: everything that exists now counts as announced (no mail storm after the update)
        $db->query('UPDATE `' . msgr_t('members') . '` SET mail_msg = (SELECT last_msg_id FROM `' . msgr_t('chats') . '` WHERE `' . msgr_t('chats') . '`.chat_id = `' . msgr_t('members') . '`.chat_id)');
        $log[] = 'marked existing messages as announced';
    }
    if (msgr_column_exists('chats', 'enc')) {
        $ids = array_map('intval', $db->query('SELECT chat_id FROM ' . msgr_t('chats') . ' WHERE enc = 1')->fetchAll(PDO::FETCH_COLUMN));
        foreach ($ids as $cid) {
            msgr_delete_chat($cid);
        }
        $log[] = 'deleted encrypted chats: ' . count($ids);
    }
    foreach (msgr_schema_obsolete() as $t => $cols) {
        foreach ($cols as $c) {
            if (msgr_column_exists($t, $c)) {
                $db->query('ALTER TABLE `' . msgr_t($t) . '` DROP COLUMN `' . $c . '`');
                $log[] = "dropped $t.$c";
            }
        }
    }
    $db->query('ALTER TABLE `' . msgr_t('chats') . '` MODIFY `dm_key` VARCHAR(32) DEFAULT NULL');
    $db->query('ALTER TABLE `' . msgr_t('messages') . "` MODIFY `msg_type` ENUM('text','system','del') NOT NULL DEFAULT 'text'");
    $idx = $db->query('SHOW INDEX FROM `' . msgr_t('messages') . "` WHERE Key_name = 'chat_upd'")->fetch();
    if (!$idx) {
        $db->query('ALTER TABLE `' . msgr_t('messages') . '` ADD KEY `chat_upd` (`chat_id`, `upd_ts`)');
        $log[] = 'added index chat_upd';
    }
    $log[] = 'schema is current';
    return $log;
}
