<?php

/** 
 *  checkers.play.php
 *  plugins/checkers/inc/checkers.play.php
 *  
 *  mode: play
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

$gid = (int) cot_import('id', 'G', 'INT');
if ($gid < 1) {
	cot_redirect(cot_url('plug', 'e=checkers&m=my', '', true));
}
$state = checkers_get_state((int) Cot::$usr['id'], $gid);
if (empty($state['success'])) {
	cot_message($state['message'] ?? '', 'error');
	cot_redirect(cot_url('plug', 'e=checkers&m=my', '', true));
}

$out['subtitle'] = Cot::$L['checkers_title'] . ' #' . $gid;
$mskin = cot_tplfile(['checkers', 'play'], 'plug');
$t = new XTemplate($mskin);
$t->assign([
	'AJAX_URL' => cot_url('plug', ['r' => 'checkers']),
	'XK' => Cot::$sys['xk'],
	'GAME_ID' => $gid,
	'URL_MY' => cot_url('plug', 'e=checkers&m=my'),
	'URL_HOME' => cot_url('plug', 'e=checkers'),
	'IS_LOGGED_IN' => true,
]);
