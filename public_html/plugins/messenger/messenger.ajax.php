<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=ajax
[END_COT_EXT]
==================== */
defined('COT_CODE') or die('Wrong URL.');

/* File: messenger.ajax.php */
/* Path: plugins/messenger/messenger.ajax.php */
/* Browser requests (POST, JSON answers). Every action needs a valid CSRF token. For a user who has set an access */
/* password, every action except the few listed in $open also needs the unlock token of the current page load. */

require_once cot_incfile('messenger', 'plug');
msgr_lang_load();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (Cot::$usr['id'] == 0) {
    echo json_encode(['success' => false, 'message' => Cot::$L['msgr_err_auth']]);
    exit;
}
if (!cot_auth('plug', 'messenger', 'R')) {
    echo json_encode(['success' => false, 'message' => Cot::$L['msgr_err_access']]);
    exit;
}

$x = cot_import('x', 'P', 'ALP');
if ($x === null || ($x !== Cot::$sys['xk'] && (!isset(Cot::$sys['xk_prev']) || $x !== Cot::$sys['xk_prev']))) {
    echo json_encode(['success' => false, 'message' => 'CSRF token mismatch', 'csrf' => true]);
    exit;
}

$action = (string) cot_import('action', 'P', 'ALP');
$uid    = (int) Cot::$usr['id'];
$cid    = (int) cot_import('chat', 'P', 'INT');
$write  = cot_auth('plug', 'messenger', 'W');
$str    = static function (string $k, int $max = 20000): string {
    return isset($_POST[$k]) && is_string($_POST[$k]) ? mb_substr(trim($_POST[$k]), 0, $max) : '';
};

// actions that work while the messenger of this user is still locked (counters for the header badge, the unlock and the password itself)
$open = ['sync', 'closenotif', 'unlock', 'setpass', 'delpass'];

try {
    $unlocked = msgr_gate_ok($uid, $str('ut', 64));
    if (!in_array($action, $open, true) && !$unlocked) {
        echo json_encode(['success' => false, 'locked' => true, 'message' => msgr_msg('err_locked')], JSON_UNESCAPED_UNICODE);
        exit;
    }
    switch ($action) {
        case 'sync':
            $data = msgr_sync($uid, $unlocked);
            // the background check of an open page is the clock of the delayed e-mail (once a minute for the whole site, only without crontools)
            require_once cot_incfile('messenger', 'plug', 'notify');
            msgr_notify_tick(true);
            break;
        case 'unlock':
            $data = msgr_unlock($uid, isset($_POST['pwd']) ? (string) $_POST['pwd'] : '');
            break;
        case 'setpass':
            $data = msgr_pwd_set($uid, isset($_POST['pwd']) ? (string) $_POST['pwd'] : '', isset($_POST['old']) ? (string) $_POST['old'] : '');
            break;
        case 'delpass':
            $data = msgr_pwd_remove($uid, isset($_POST['old']) ? (string) $_POST['old'] : '');
            break;
        case 'chats':
            $data = msgr_list_chats($uid);
            break;
        case 'history':
            $data = msgr_history($uid, $cid, (int) cot_import('before', 'P', 'INT'));
            break;
        case 'poll':
            $data = msgr_poll($uid, $cid, (int) cot_import('after', 'P', 'INT'), (int) cot_import('read', 'P', 'INT') === 1, (int) cot_import('dsince', 'P', 'INT'));
            break;
        case 'read':
            msgr_mark_read($uid, $cid);
            $data = ['success' => true];
            break;
        case 'typing':
            $data = msgr_typing($uid, $cid);
            break;
        case 'closenotif':
            $data = msgr_close_notif($uid, (int) cot_import('id', 'P', 'INT'));
            break;
        case 'usersearch':
            $data = msgr_user_search($uid, $cid, isset($_POST['q']) ? (string) $_POST['q'] : '');
            break;
        case 'find':
            $found = msgr_find_dm($uid, (int) cot_import('user', 'P', 'INT'));
            $data  = ['success' => true, 'chat_id' => $found];
            break;
        case 'send':
        case 'start':
        case 'invite':
        case 'join':
        case 'decline':
        case 'leave':
        case 'mute':
        case 'rename':
        case 'delmsg':
        case 'delall':
            if (!$write) {
                $data = msgr_fail('err_access');
                break;
            }
            $text = isset($_POST['text']) ? (string) $_POST['text'] : '';
            if ($action === 'send') {
                $data = msgr_send($uid, $cid, $text, (int) cot_import('reply', 'P', 'INT'));
            } elseif ($action === 'start') {
                $data = msgr_start($uid, (int) cot_import('user', 'P', 'INT'), $text);
            } elseif ($action === 'invite') {
                $data = msgr_invite($uid, $cid, (int) cot_import('user', 'P', 'INT'));
            } elseif ($action === 'delmsg') {
                $data = msgr_delete_message($uid, $cid, (int) cot_import('id', 'P', 'INT'));
            } elseif ($action === 'delall') {
                $data = msgr_delete_all($uid, $cid);
            } elseif ($action === 'join') {
                $data = msgr_join($uid, $cid);
            } elseif ($action === 'decline') {
                $data = msgr_decline($uid, $cid);
            } elseif ($action === 'leave') {
                $data = msgr_leave($uid, $cid);
            } elseif ($action === 'mute') {
                $data = msgr_mute($uid, $cid, (int) cot_import('on', 'P', 'INT') === 1);
            } else {
                $data = msgr_rename($uid, $cid, isset($_POST['title']) ? (string) $_POST['title'] : '');
            }
            break;
        default:
            $data = msgr_fail('err_unknown');
    }
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    error_log('[messenger] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    echo json_encode(['success' => false, 'message' => Cot::$L['msgr_err_unknown']]);
}
