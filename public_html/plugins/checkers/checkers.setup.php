<?php
/* ====================
[BEGIN_COT_EXT]
Code=checkers
Name=Checkers
Description=Классические русские шашки: vs AI и PvP
Version=1.0.1
Date=2026-11-17
Author=webitproff
Copyright=webitproff https://github.com/webitproff/checkers-cotonti
Notes=
Auth_guests=R
Lock_guests=W12345A
Auth_members=RW
Lock_members=12345
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
max_active_games=01:select:1,2,3,5,10:3:Максимум активных игр на пользователя
[END_COT_EXT_CONFIG]
==================== */


/** 
 *  File: checkers.setup.php 
 *  Path: plugins/checkers/checkers.setup.php 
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
