<?php

/**
 * Usermanager Resources
 * 
 * @package userseditor
 * @version 8.1.0
 * @author Aliaksei Kobak
 * @copyright Copyright (c) Aliaksei Kobak 2013 - 2023
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// Requirements
require_once cot_langfile('users', 'core');
require_once cot_incfile('users', 'module', 'resources');

$R['access'] = '<img class="icon" src="plugins/userseditor/img/access.png" alt="{$alt}" title="{$title}" />';
$R['access_off'] ='<img class="icon" src="plugins/userseditor/img/access_off.png" alt="{$alt}" title="{$title}" />';
$R['del_icon'] = '<img class="icon" src="plugins/userseditor/img/delete.png" alt="{$alt}" title="{$title}" />';
