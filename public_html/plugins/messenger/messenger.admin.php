<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * File: messenger.admin.php
 * Path: plugins/messenger/messenger.admin.php
 * Admin tools (Admin -> Other -> Messenger): totals, chats list with filter, delete a chat,
 * clean up old messages / empty chats / closed popups, reset of a forgotten access password (the user may set a new one himself),
 * database migration button (fallback when the plugin was updated by copying files).
 */
defined('COT_CODE') or die('Wrong URL.');

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'messenger', 'RWA');
cot_block($usr['isadmin']);

require_once cot_incfile('messenger', 'plug');
msgr_lang_load();

$db = Cot::$db;
$L  = Cot::$L;

$type = (string) cot_import('type', 'G', 'ALP');
if (!in_array($type, ['dm', 'group'], true)) {
	$type = '';
}
$a  = cot_import('a', 'G', 'ALP');
$id = (int) cot_import('id', 'G', 'INT');

$base = 'm=other&p=messenger';

if ($a === 'delete' && $id > 0) {
	cot_check_xg();
	msgr_delete_chat($id);
	cot_message($L['msgr_admin_deleted'], 'ok');
	cot_redirect(cot_url('admin', $base . ($type ? '&type=' . $type : ''), '', true));
}

if ($a === 'old') {
	cot_check_xg();
	$days = (int) cot_import('days', 'G', 'INT');
	$days = in_array($days, [30, 90, 180, 365], true) ? $days : 365;
	$n = $db->delete(msgr_t('messages'), 'created_ts < ?', [msgr_now() - $days * 86400]);
	cot_message($L['msgr_admin_old_done'] . ': ' . (int) $n, 'ok');
	cot_redirect(cot_url('admin', $base, '', true));
}

if ($a === 'empty') {
	cot_check_xg();
	$ids = $db->query('SELECT chat_id FROM ' . msgr_t('chats') . ' c WHERE NOT EXISTS (SELECT 1 FROM ' . msgr_t('messages') . ' m WHERE m.chat_id = c.chat_id)')->fetchAll();
	foreach ($ids as $r) {
		msgr_delete_chat((int) $r['chat_id']);
	}
	cot_message($L['msgr_admin_empty_done'] . ': ' . count($ids), 'ok');
	cot_redirect(cot_url('admin', $base, '', true));
}

if ($a === 'notifs') {
	cot_check_xg();
	$n = $db->delete(msgr_t('notifs'), 'closed = 1 OR updated_ts < ?', [msgr_now() - 30 * 86400]);
	cot_message($L['msgr_admin_notifs_done'] . ': ' . (int) $n, 'ok');
	cot_redirect(cot_url('admin', $base, '', true));
}

if ($a === 'migrate') {
	cot_check_xg();
	$steps = msgr_migrate();
	cot_message($L['msgr_admin_migrated'] . ': ' . implode(', ', $steps), 'ok');
	cot_redirect(cot_url('admin', $base, '', true));
}

if ($a === 'pwdreset') {
	cot_check_xg();
	$uid = (int) cot_import('uid', 'G', 'INT');
	if ($uid > 0 && msgr_pwd_admin_reset($uid)) {
		cot_message(sprintf($L['msgr_admin_pwd_reset_done'], $uid), 'ok');
	} else {
		cot_message($L['msgr_err_no_user'], 'error');
	}
	cot_redirect(cot_url('admin', $base . '&q=' . urlencode((string) cot_import('q', 'G', 'TXT')), '', true));
}

Cot::$out['subtitle'] = $L['msgr_admin_title'];

$where = $type ? ('WHERE c.chat_type = ' . $db->quote($type)) : '';
$total = (int) $db->query('SELECT COUNT(*) FROM ' . msgr_t('chats') . " c $where")->fetchColumn();

$perPage = 30;
list($pn, $d, $d_url) = cot_import_pagenav('d', $perPage);

$rows = $db->query(
	'SELECT c.*, (SELECT COUNT(*) FROM ' . msgr_t('messages') . ' m WHERE m.chat_id = c.chat_id) AS msgs,
	        (SELECT COUNT(*) FROM ' . msgr_t('members') . " mb WHERE mb.chat_id = c.chat_id AND mb.state = 'active') AS mems
	 FROM " . msgr_t('chats') . " c $where ORDER BY c.last_ts DESC LIMIT " . (int) $d . ', ' . (int) $perPage
)->fetchAll();

$pagenav = cot_pagenav('admin', $base . ($type ? '&type=' . $type : ''), $d, $total, $perPage);

$stat = [
	'chats'  => (int) $db->query('SELECT COUNT(*) FROM ' . msgr_t('chats'))->fetchColumn(),
	'groups' => (int) $db->query('SELECT COUNT(*) FROM ' . msgr_t('chats') . " WHERE chat_type = 'group'")->fetchColumn(),
	'msgs'   => (int) $db->query('SELECT COUNT(*) FROM ' . msgr_t('messages') . " WHERE msg_type = 'text'")->fetchColumn(),
	'day'    => (int) $db->query('SELECT COUNT(*) FROM ' . msgr_t('messages') . " WHERE msg_type = 'text' AND created_ts > ?", [msgr_now() - 86400])->fetchColumn(),
	'invites' => (int) $db->query('SELECT COUNT(*) FROM ' . msgr_t('members') . " WHERE state = 'invited'")->fetchColumn(),
];

$top = $db->query(
	'SELECT u.user_id, u.user_name, COUNT(*) AS n FROM ' . msgr_t('messages') . ' m INNER JOIN ' . msgr_users_t() . " u ON u.user_id = m.user_id
	 WHERE m.msg_type = 'text' GROUP BY u.user_id, u.user_name ORDER BY n DESC LIMIT 10"
)->fetchAll();

$schemaMissing = msgr_schema_missing();

// access passwords: users who have one (or had it reset), or the result of a search by name / id
$pq = trim((string) cot_import('q', 'G', 'TXT'));
if ($pq !== '') {
	$pwdRows = $db->query(
		'SELECT u.user_id, u.user_name, mu.pwd_hash, mu.pwd_ts, mu.pwd_reset_ts FROM ' . msgr_users_t() . ' u LEFT JOIN ' . msgr_t('users') . ' mu ON mu.user_id = u.user_id
		 WHERE u.user_name LIKE ? OR u.user_id = ? ORDER BY u.user_name LIMIT 30',
		['%' . addcslashes($pq, '%_\\') . '%', ctype_digit($pq) ? (int) $pq : 0]
	)->fetchAll();
} else {
	$pwdRows = $db->query(
		"SELECT u.user_id, u.user_name, mu.pwd_hash, mu.pwd_ts, mu.pwd_reset_ts FROM " . msgr_t('users') . ' mu INNER JOIN ' . msgr_users_t() . " u ON u.user_id = mu.user_id
		 WHERE mu.pwd_hash <> '' OR mu.pwd_reset_ts > 0 ORDER BY GREATEST(mu.pwd_ts, mu.pwd_reset_ts) DESC LIMIT 30"
	)->fetchAll();
}
$pwdTotal = (int) $db->query('SELECT COUNT(*) FROM ' . msgr_t('users') . " WHERE pwd_hash <> ''")->fetchColumn();

$mt = new XTemplate(cot_tplfile(['messenger', 'admin'], 'plug'));
$xk = Cot::$sys['xk'];
$mt->assign([
	'ADMIN_TITLE'         => $L['msgr_admin_title'],
	'FILTER_ALL_URL'      => cot_url('admin', $base),
	'FILTER_DM_URL'       => cot_url('admin', $base . '&type=dm'),
	'FILTER_GROUP_URL'    => cot_url('admin', $base . '&type=group'),
	'FILTER_ALL_CLASS'    => $type === '' ? 'active' : '',
	'FILTER_DM_CLASS'     => $type === 'dm' ? 'active' : '',
	'FILTER_GROUP_CLASS'  => $type === 'group' ? 'active' : '',
	'STAT_CHATS'          => $stat['chats'],
	'STAT_GROUPS'         => $stat['groups'],
	'STAT_MSGS'           => $stat['msgs'],
	'STAT_DAY'            => $stat['day'],
	'STAT_INVITES'        => $stat['invites'],
	'OLD_90_URL'          => cot_url('admin', $base . '&a=old&days=90&x=' . $xk),
	'OLD_365_URL'         => cot_url('admin', $base . '&a=old&days=365&x=' . $xk),
	'EMPTY_URL'           => cot_url('admin', $base . '&a=empty&x=' . $xk),
	'NOTIFS_URL'          => cot_url('admin', $base . '&a=notifs&x=' . $xk),
	'MIGRATE_URL'         => cot_url('admin', $base . '&a=migrate&x=' . $xk),
	'SCHEMA_MISSING'      => htmlspecialchars(implode(', ', $schemaMissing)),
	'PWD_FORM_ACTION'     => cot_url('admin'),
	'PWD_Q'               => htmlspecialchars($pq),
	'PWD_TOTAL'           => $pwdTotal,
	'MODE_ALLOW'          => msgr_pwd_allowed() ? $L['msgr_admin_on'] : $L['msgr_admin_off'],
	'PAGENAV_PAGES'       => $pagenav['main'] ?? '',
	'PAGENAV_PREV'        => $pagenav['prev'] ?? '',
	'PAGENAV_NEXT'        => $pagenav['next'] ?? '',
]);

$ownerIds = array_map(static fn($r) => (int) $r['owner_id'], $rows);
$names    = msgr_names($ownerIds);
foreach ($rows as $r) {
	$mt->assign([
		'CHAT_ID'      => (int) $r['chat_id'],
		'CHAT_TYPE'    => $r['chat_type'] === 'group' ? $L['msgr_admin_t_group'] : $L['msgr_admin_t_dm'],
		'CHAT_TITLE'   => $r['title'] !== '' ? htmlspecialchars($r['title']) : '—',
		'CHAT_OWNER'   => htmlspecialchars($names[(int) $r['owner_id']]['name']),
		'CHAT_MEMBERS' => (int) $r['mems'],
		'CHAT_MSGS'    => (int) $r['msgs'],
		'CHAT_LAST'    => $r['last_ts'] > 0 ? cot_date('datetime_short', (int) $r['last_ts']) : '—',
		'CHAT_DELETE_URL' => cot_url('admin', $base . '&a=delete&id=' . (int) $r['chat_id'] . '&type=' . $type . '&x=' . $xk),
	]);
	$mt->parse('MAIN.CHAT_ROW');
}
if (!$rows) {
	$mt->parse('MAIN.EMPTY');
}
foreach ($top as $r) {
	$mt->assign(['TOP_NAME' => htmlspecialchars((string) $r['user_name']), 'TOP_MSGS' => (int) $r['n'], 'TOP_UID' => (int) $r['user_id'], 'TOP_URL' => cot_url('users', ['m' => 'details', 'id' => (int) $r['user_id']])]);
	$mt->parse('MAIN.TOP_ROW');
}

foreach ($pwdRows as $r) {
	$has = (string) ($r['pwd_hash'] ?? '') !== '';
	$mt->assign([
		'PWD_UID'    => (int) $r['user_id'],
		'PWD_NAME'   => htmlspecialchars((string) $r['user_name']),
		'PWD_STATE'  => $has ? $L['msgr_admin_pwd_set'] : ((int) ($r['pwd_reset_ts'] ?? 0) > 0 ? $L['msgr_admin_pwd_was_reset'] : $L['msgr_admin_pwd_none']),
		'PWD_DATE'   => $has && (int) $r['pwd_ts'] > 0 ? cot_date('datetime_short', (int) $r['pwd_ts']) : ((int) ($r['pwd_reset_ts'] ?? 0) > 0 ? cot_date('datetime_short', (int) $r['pwd_reset_ts']) : '—'),
		'PWD_RESET_URL' => cot_url('admin', $base . '&a=pwdreset&uid=' . (int) $r['user_id'] . '&q=' . urlencode($pq) . '&x=' . $xk),
	]);
	$mt->parse($has ? 'MAIN.PWD_ROW.PWD_BTN' : 'MAIN.PWD_ROW.PWD_NOBTN');
	$mt->parse('MAIN.PWD_ROW');
}
if (!$pwdRows) {
	$mt->parse('MAIN.PWD_EMPTY');
}
if ($schemaMissing) {
	$mt->parse('MAIN.SCHEMA');
}

cot_display_messages($mt);
$mt->parse('MAIN');
$html = $mt->text('MAIN');
// Cotonti >= 0.9.26 plugin.php reads $pluginBody, older cores read $plugin_body
$pluginBody  = (isset($pluginBody) ? $pluginBody : '') . $html;
$plugin_body = (isset($plugin_body) ? $plugin_body : '') . $html;
