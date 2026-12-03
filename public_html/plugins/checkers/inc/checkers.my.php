<?php

/** 
 *  checkers.my.php
 *  plugins/checkers/inc/checkers.my.php
 *  
 *  mode: my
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
cot_block(Cot::$usr['id'] > 0);

$out['subtitle'] = Cot::$L['checkers_my_title'] ?? 'Мои партии';

$a = cot_import('a', 'G', 'ALP');
$gid = (int) cot_import('id', 'G', 'INT');
if ($a === 'abandon' && $gid > 0) {
	cot_check_xg();
	$res = checkers_abandon_game((int) Cot::$usr['id'], $gid);
	cot_message($res['message'] ?? '', $res['success'] ? 'ok' : 'error');
	cot_redirect(cot_url('plug', 'e=checkers&m=my', '', true));
}

$list = checkers_list_my_games((int) Cot::$usr['id'], 50);
$games = $list['games'] ?? [];
$activeCount = checkers_count_active((int) Cot::$usr['id']);
$maxActive = (int) (Cot::$cfg['plugin']['checkers']['max_active_games'] ?? 3);

$mskin = cot_tplfile(['checkers', 'my'], 'plug');
$t = new XTemplate($mskin);
$t->assign([
	'URL_HOME' => cot_url('plug', 'e=checkers'),
	'URL_MY' => cot_url('plug', 'e=checkers&m=my'),
	'ACTIVE_COUNT' => $activeCount,
	'MAX_ACTIVE' => $maxActive,
]);

$statusLabels = [
	'waiting'  => Cot::$L['checkers_status_waiting'] ?? 'Ожидание',
	'active'   => Cot::$L['checkers_status_active'] ?? 'Идёт',
	'finished' => Cot::$L['checkers_status_finished'] ?? 'Завершена',
];

foreach ($games as $g) {
	$st = $g['status'];
	$isAi = ((int) $g['player2_id'] === 0);
	$can = in_array($st, ['waiting', 'active'], true);
	$t->assign([
		'GAME_ID' => (int) $g['game_id'],
		'GAME_STATUS_L' => $statusLabels[$st] ?? $st,
		'GAME_MODE' => $isAi ? 'AI' : 'PvP',
		'GAME_UPDATED' => $g['updated_at'],
		'GAME_URL_PLAY' => cot_url('plug', 'e=checkers&m=play&id=' . (int) $g['game_id']),
		'GAME_URL_ABANDON' => cot_url('plug', 'e=checkers&m=my&a=abandon&id=' . (int) $g['game_id'] . '&x=' . Cot::$sys['xk']),
		'GAME_CAN_PLAY' => $can,
		'GAME_CAN_ABANDON' => $can,
	]);
	$t->parse('MAIN.GAME_ROW');
}
if (!$games) {
	$t->parse('MAIN.EMPTY');
}
cot_display_messages($t);
