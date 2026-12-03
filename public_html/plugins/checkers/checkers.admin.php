<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/** 
 *  File: checkers.admin.php
 *  Path: plugins/checkers/checkers.admin.php 
 *
 *
 *  Web Application (Plugin) for CMF Cotonti v.1.0 compatible with PHP 8.5+, MySQL 8.4+
 *  Description=checkers: vs computer and PvP with clocks, sounds
 *  Version=1.0.1
 *  Date=2026-Nov-17
 *  Author=webitproff
 *  Copyright=webitproff https://github.com/webitproff/checkers-cotonti
 *  License: BSD
 */

defined('COT_CODE') or die('Wrong URL.');

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'checkers', 'RWA');
cot_block($usr['isadmin']);

require_once cot_incfile('checkers', 'plug');

Cot::$db->registerTable('checkers_games');
Cot::$db->registerTable('checkers_stats');

$db = Cot::$db;
$db_x = Cot::$db_x;
$L = Cot::$L;

$status = cot_import('status', 'G', 'ALP');
$a = cot_import('a', 'G', 'ALP');
$id = (int) cot_import('id', 'G', 'INT');

if ($a === 'delete' && $id > 0) {
	cot_check_xg();
	$db->delete($db_x . 'checkers_games', 'game_id = ?', [$id]);
	cot_message($L['checkers_admin_deleted'] ?? 'Игра удалена', 'ok');
	cot_redirect(cot_url('admin', 'm=other&p=checkers' . ($status ? '&status=' . $status : ''), '', true));
}

if ($a === 'purge_finished') {
	cot_check_xg();
	$n = $db->delete($db_x . 'checkers_games', "status = 'finished'");
	cot_message(($L['checkers_admin_purged'] ?? 'Удалено') . ': ' . (int) $n, 'ok');
	cot_redirect(cot_url('admin', 'm=other&p=checkers', '', true));
}

$out['subtitle'] = $L['checkers_admin_title'] ?? 'Шашки — админка';
$adminTitle = $L['checkers_admin_title'] ?? 'Шашки';

$where = [];
if (in_array($status, ['waiting', 'active', 'finished'], true)) {
	$where[] = 'status = ' . $db->quote($status);
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$cntWaiting  = (int) $db->query("SELECT COUNT(*) FROM {$db_x}checkers_games WHERE status='waiting'")->fetchColumn();
$cntActive   = (int) $db->query("SELECT COUNT(*) FROM {$db_x}checkers_games WHERE status='active'")->fetchColumn();
$cntFinished = (int) $db->query("SELECT COUNT(*) FROM {$db_x}checkers_games WHERE status='finished'")->fetchColumn();

$perPage = 30;
list($pn, $d, $d_url) = cot_import_pagenav('d', $perPage);
$totalGames = (int) $db->query("SELECT COUNT(*) FROM {$db_x}checkers_games $whereSql")->fetchColumn();

$games = $db->query(
	"SELECT * FROM {$db_x}checkers_games $whereSql ORDER BY updated_at DESC LIMIT " . (int) $d . ', ' . (int) $perPage
)->fetchAll();

$pagenav = cot_pagenav('admin', 'm=other&p=checkers&status=' . $status, $d, $totalGames, $perPage);

$topPlayers = $db->query(
	"SELECT s.*, u.user_name FROM {$db_x}checkers_stats s
	 LEFT JOIN {$db_x}users u ON u.user_id = s.user_id
	 ORDER BY s.rating DESC, s.wins DESC LIMIT 15"
)->fetchAll();

$mskin = cot_tplfile(['checkers', 'admin'], 'plug');
$t = new XTemplate($mskin);

$t->assign([
	'ADMIN_TITLE'         => $adminTitle,
	'FILTER_ALL_URL'      => cot_url('admin', 'm=other&p=checkers'),
	'FILTER_WAITING_URL'  => cot_url('admin', 'm=other&p=checkers&status=waiting'),
	'FILTER_ACTIVE_URL'   => cot_url('admin', 'm=other&p=checkers&status=active'),
	'FILTER_FINISHED_URL' => cot_url('admin', 'm=other&p=checkers&status=finished'),
	'PURGE_URL'           => cot_url('admin', 'm=other&p=checkers&a=purge_finished&x=' . Cot::$sys['xk']),
	'CNT_ALL'             => $cntWaiting + $cntActive + $cntFinished,
	'CNT_WAITING'         => $cntWaiting,
	'CNT_ACTIVE'          => $cntActive,
	'CNT_FINISHED'        => $cntFinished,
	'PAGENAV_PAGES'       => $pagenav['main'] ?? '',
	'PAGENAV_PREV'        => $pagenav['prev'] ?? '',
	'PAGENAV_NEXT'        => $pagenav['next'] ?? '',
]);

$statusL = [
	'waiting'  => $L['checkers_status_waiting'] ?? 'Ожидание',
	'active'   => $L['checkers_status_active'] ?? 'Идёт',
	'finished' => $L['checkers_status_finished'] ?? 'Завершена',
];

foreach ($games as $g) {
	$p2 = $g['player2_id'];
	$mode = ($p2 !== null && (int) $p2 === 0) ? 'AI' : 'PvP';
	$t->assign([
		'GAME_ID'         => (int) $g['game_id'],
		'GAME_MODE'       => $mode,
		'GAME_STATUS'     => $statusL[$g['status']] ?? $g['status'],
		'GAME_P1'         => (int) $g['player1_id'],
		'GAME_P2'         => $p2 === null ? '—' : ((int) $p2 === 0 ? 'AI' : (int) $p2),
		'GAME_WINNER'     => $g['winner_id'] !== null ? (int) $g['winner_id'] : '—',
		'GAME_UPDATED'    => $g['updated_at'],
		'GAME_DELETE_URL' => cot_url('admin', 'm=other&p=checkers&a=delete&id=' . (int) $g['game_id'] . '&status=' . $status . '&x=' . Cot::$sys['xk']),
	]);
	$t->parse('MAIN.GAME_ROW');
}
if (!$games) {
	$t->parse('MAIN.EMPTY');
}

foreach ($topPlayers as $row) {
	$t->assign([
		'TOP_NAME'   => $row['user_name'] ?: ('#' . $row['user_id']),
		'TOP_WINS'   => (int) $row['wins'],
		'TOP_LOSSES' => (int) $row['losses'],
		'TOP_DRAWS'  => (int) ($row['draws'] ?? 0),
		'TOP_RATING' => (int) $row['rating'],
		'TOP_UID'    => (int) $row['user_id'],
	]);
	$t->parse('MAIN.TOP_ROW');
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');
