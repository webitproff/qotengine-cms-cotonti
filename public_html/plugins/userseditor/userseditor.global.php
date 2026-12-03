<?php

/* ====================
[BEGIN_COT_EXT]
Hooks=global
[END_COT_EXT]
==================== */


require_once cot_langfile('userseditor', 'plug');
global $db_x;
list($auth_read, $auth_write, $auth_admin) = cot_auth('plug', 'userseditor');
//links global in tpl plugin
$link_tpl_userseditor = cot_url('admin', 'm=other&p=userseditor');
$link_tpl_users_config = cot_url('admin','m=config&n=edit&o=module&p=users');
$link_tpl_users_rights = cot_url('admin','m=rightsbyitem&ic=users&io=a');
$link_tpl_users_extrafields = cot_url('admin','m=extrafields&n='.$db_users);

