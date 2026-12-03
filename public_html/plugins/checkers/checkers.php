<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=standalone
Order=10
[END_COT_EXT]
==================== */
/** 
 *  File: checkers.php
 *  Path: plugins/checkers/checkers.php
 *  
 *  Standalone router: home | my | play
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

$env['location'] = 'checkers';

require_once cot_incfile('checkers', 'plug');

list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = cot_auth('plug', 'checkers');
cot_block($usr['auth_read']);

$m = cot_import('m', 'G', 'ALP');
if (empty($m) || !in_array($m, ['home', 'my', 'play'], true)) {
	$m = 'home';
}

if (in_array($m, ['home', 'play'], true)) {
	Resources::addFile(Cot::$cfg['plugins_dir'] . '/checkers/css/checkers.css', 'css', 50, 'global');
	Resources::linkFileFooter(Cot::$cfg['plugins_dir'] . '/checkers/js/checkers.js');
}

require_once cot_incfile('checkers', 'plug', $m);
