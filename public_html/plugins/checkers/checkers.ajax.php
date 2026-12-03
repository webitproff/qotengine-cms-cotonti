<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=ajax
[END_COT_EXT]
==================== */

/** 
 *  File: checkers.ajax.php
 *  Path: plugins/checkers/checkers.ajax.php 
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

require_once cot_incfile('checkers', 'plug');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (Cot::$usr['id'] == 0) {
	echo json_encode(['success' => false, 'message' => Cot::$L['checkers_err_auth']]);
	exit;
}

$x = cot_import('x', 'P', 'ALP');
if ($x === null || ($x !== Cot::$sys['xk'] && (!isset(Cot::$sys['xk_prev']) || $x !== Cot::$sys['xk_prev']))) {
	echo json_encode(['success' => false, 'message' => Cot::$L['checkers_err_csrf'] ?? 'CSRF']);
	exit;
}

$action = cot_import('action', 'P', 'TXT');
$gid    = (int) cot_import('game_id', 'P', 'INT');
$uid    = (int) Cot::$usr['id'];

try {
	$data = match ($action) {
		'create'    => checkers_create_game($uid, (string) cot_import('mode', 'P', 'TXT')),
		'join'      => checkers_join_game($uid, $gid),
		'move'      => checkers_move($uid, $gid, (int) cot_import('fr', 'P', 'INT'), (int) cot_import('fc', 'P', 'INT'), (int) cot_import('tr', 'P', 'INT'), (int) cot_import('tc', 'P', 'INT')),
		'aimove'    => checkers_ai_move($uid, $gid),
		'state'     => checkers_get_state($uid, $gid),
		'list'      => checkers_list_waiting($uid),
		'mylist'    => checkers_list_my_games($uid),
		'stats'     => checkers_user_stats($uid),
		'surrender' => checkers_surrender($uid, $gid),
		'abandon'   => checkers_abandon_game($uid, $gid),
		default     => ['success' => false, 'message' => Cot::$L['checkers_err_unknown']],
	};
	echo json_encode($data, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
	echo json_encode(['success' => false, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
exit;
