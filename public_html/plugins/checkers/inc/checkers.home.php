<?php
/** 
 *  checkers.home.php
 *  plugins/checkers/inc/checkers.home.php
 *  
 *  mode: home (лобби)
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

$out['subtitle'] = Cot::$L['checkers_title'];
$mskin = cot_tplfile(['checkers', 'home'], 'plug');
$t = new XTemplate($mskin);

$activeCount = Cot::$usr['id'] > 0 ? checkers_count_active((int) Cot::$usr['id']) : 0;
$maxActive = (int) (Cot::$cfg['plugin']['checkers']['max_active_games'] ?? 3);

$t->assign([
	'AJAX_URL'     => cot_url('plug', ['r' => 'checkers']),
	'IS_LOGGED_IN' => (Cot::$usr['id'] > 0),
	'XK'           => Cot::$sys['xk'],
	'URL_MY'       => cot_url('plug', 'e=checkers&m=my'),
	'URL_HOME'     => cot_url('plug', 'e=checkers'),
	'ACTIVE_COUNT' => $activeCount,
	'MAX_ACTIVE'   => $maxActive,
]);
