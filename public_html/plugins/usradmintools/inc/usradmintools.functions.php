<?php
/**
 * Usermanager Functions
 *
 * @package usradmintools
 * @version 8.1.0
 * @author webitproff 2026 | https://github.com/webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff 2013 - 2023
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');
// Регистрируем базу данных в глобальном списке баз COTONTI
global $db_usradmintools;
$db_usradmintools = isset($db_usradmintools) ? $db_usradmintools : $db_x . 'usradmintools';

// Requirements
require_once cot_incfile('auth');
require_once cot_langfile('users', 'core');
require_once cot_incfile('users', 'module', 'resources');
//Подключаем файл с ресурсами
require_once cot_incfile('usradmintools', 'plug', 'resources');

/**
 * Показывает страницу с сообщением и автоматическим редиректом через указанное число секунд.
 *
 * @param string $url   URL для редиректа
 * @param string $title Заголовок сообщения
 * @param string $body  Текст сообщения
 * @param int    $delay Задержка в секундах (по умолчанию 5)
 */
function cot_redirect_message($url, $title, $body, $delay = 5)
{
    global $cfg;

    if (!cot_url_check($url)) {
        $url = COT_ABSOLUTE_URL . ltrim($url, '/');
    }

    $output = $cfg['doctype'] . <<<HTM
    <html>
    <head>
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta http-equiv="refresh" content="{$delay}; url={$url}" />
    <title>{$title}</title>
    </head>
    <body>
    <h1>{$title}</h1>
    <p>{$body}</p>
    <p>Перенаправление на <a href="{$url}">{$url}</a> через {$delay} секунд...</p>
    </body>
    </html>
HTM;

    echo $output;
    exit;
}

/**
 * Delete user from temporary access dbase if user inlist
 * 
 * @param $user_id  Id of user to be deleted   Superadmin can't be deleted using this function 
 * @return  1 / 0 
 */
function um_delete_user_access( $user_id )
{
	global $db, $db_usradmintools;

	$sql = $db->query("SELECT * FROM $db_usradmintools WHERE user_id=$user_id LIMIT 1");
	$user_found = $sql->fetch();
	// Проверяем есть ли пользователь в базе с поднятием уровня на время
	if ( $user_found )
	{
		$sql1 = $db->delete($db_usradmintools, 'user_id='.$user_id );
	}
}

/**
 * Silently delete user 
 * 
 * @param $user_id  Id of user to be deleted   Superadmin can't be deleted using this function 
 * @return  1 / 0 
 */
function um_delete_user( $user_id )
{
	global $db, $db_users, $db_groups_users;

	if ( $user_id > 1 )
	{
		$u = $db->query("SELECT * FROM $db_users WHERE user_id=$user_id LIMIT 1")->fetch();
		$deleted_name = $u['user_name'];
		$sql = $db->delete($db_users, "user_id=$user_id");
		$sql = $db->delete($db_groups_users, "gru_userid=$user_id");

		foreach($cot_extrafields[$db_users] as $exfld)
		{
			cot_extrafield_unlinkfiles($urr['user_'.$exfld['field_name']], $exfld);
		}

		if (cot_module_active('pfs') && cot_import('um_edit_userdelpfs','P','BOL'))
		{
			require_once cot_incfile('pfs', 'module');
			cot_pfs_deleteall($user_id);
		}
	}
	else
	{
		return "";
	}
	return $deleted_name;
}

/**
 *Generate massive from string  - groups list 
 * 
 * @param string  string of groups  like 4,5,6 
 * @return massive user groups  [4]=1,[5]=1,[6]=1 
 */
function um_string_to_massive($string){
    $member = explode(',', $string);
    foreach( $member as $key => $value ){
	$value ? $united[$value] = 1 : $united[$value];     
    }
    return($united);
}


/**
 *Cut last symbol in Groups generated string  like 4,5,6,  , - need to be cuted
 *
 * @param string  string of groups  like 4,5,6, 
 * @return string 4,5,6
 */
function um_cut_string($string){
    $length = strlen($string)-1;
    $string = strrev($string);
    $string = substr($string,-$length);
    $string = strrev($string);
    return($string);
}

/**
 *Generate user default groups list from main base
 *
 * @param int  userid - User id for operate
 * @return string default user groups  like 4,5,6
 */
function um_gen_user_defgroups($userid){
    global $db,  $db_groups_users; 
//  Генерируем строку для базы  из групп которые доступны пользователю по умолчанию    
    $memberships = $db->query("SELECT gru_groupid FROM $db_groups_users	WHERE gru_userid = ?", array($userid))->fetchAll();
  if ( !$memberships ){
      return ( null );
  }
  foreach ($memberships as $row)
  {
    $member[$row['gru_groupid']] = TRUE;
  }
    $act_user['groups_default'] = '';
    $gpoups_string = '';    
    foreach($member as $number => $val){
	    $gpoups_string .= $number.',';
    }
    return(um_cut_string($gpoups_string));
}

/**
 *Generate user accessed groups list. Including Time accesssd and Default accessed
 *
 * @param int  userid - User id for operate
 * @return string default user groups  like 4,5,6,0  0 - list end 
 */
function um_gen_user_access_groups($userid){
    global $db,  $db_groups_users, $db_usradmintools; 

  $act_user = $db->query("SELECT * FROM $db_usradmintools WHERE user_id=$userid LIMIT 1")->fetch();
  $access_groups = explode(',', $act_user['groups_access']);
	foreach($access_groups as $n ){
	$member[$n] = TRUE;    
	}
    $gpoups_string = '';    
    foreach($member as $number => $val){
	    $gpoups_string .= $number.',';
    }
    return(um_cut_string($gpoups_string));
}

/**
 * Unite groups membership and update user access to gropus
 *
 * @param int  id - User id for operate
 * @param array member - Array of user membership gropus
 * @param array tempgroups - Array of  groups where user have temporary access
 * @param boolean unite - true if you need to unite user groups access before updating Database
 */
function um_gropus_idu($id, $member, $tempgroups = null, $unite = false){
    global $db, $cot_groups, $db_groups_users;
// создаём объединённый массив групп доступных пользователю для обновления базы данных      
foreach( $member as $key => $value ){
    $value ? $united[$key] = 1 : $united[$key]; 
}
if( $unite ){
    foreach( $tempgroups as $key => $value ){
	$value ? $united[$key] = 1 : $united[$key];
    }   
}
		foreach($cot_groups as $k => $i)
		{
			if (isset($united[$k]))
			{
				if ($db->query("SELECT gru_userid FROM $db_groups_users WHERE gru_userid=$id AND gru_groupid=$k")->rowCount() == 0
					&& !($id == 1 && in_array($k, array(COT_GROUP_BANNED, COT_GROUP_INACTIVE))))
				{
					$db->insert($db_groups_users, array('gru_userid' => (int)$id, 'gru_groupid' => (int)$k));
				}
			}
			else
			{
				$db->delete($db_groups_users, "gru_userid=$id AND gru_groupid=$k");
			}
		}
}		

		
/**
 * Build text message link string from couple strings
 *
 * @param string prefix string
 * @param string body string
 * @param string postfix string
 * @param string link_string string where you want link to be set
 * @param bool linked - true if generate link
 * @return string
 */
function um_build_string($prefix,$username,$postfix,$linked = false){
    global $db, $db_users;
    
    if($linked){
        $u = $db->query("SELECT * FROM $db_users WHERE user_name = '$username' LIMIT 1")->fetch();
        $userid = $u['user_id'];

	$str = $prefix.cot_rc_link(cot_url('admin', 'm=other&p=usradmintools&a=edit&id='.$userid.'&u='.$username),$username, array('title' => $username)).$postfix;//, 'class' => 'my-class', 'rel' => 'nofolow'		
//        $str = $prefix.'<a href="admin.php?m=other&p=usradmintools&a=edit&id='.$userid.'&u='.$username.'">'.$username.'</a>'.$postfix;   
    }
    else{
        $str = $prefix.$username.$postfix;
    }
    return ( $str );
}


/**
 * Builds list of user's groups, editable or not
 *
 * @param int userid 
 * @param bool $edit Permission
 * @param int $maingrp User default group
 * @return string
 * @global CotDB $db
 */
// Used for generation links from Edit Groups Links
// Set LINK TO cot_url('admin','m=other&p=usradmintools
function cot_build_um2_groupsms($userid, $edit = FALSE, $maingrp = 0)
{
	global $db, $db_groups, $db_groups_users, $db_usradmintools, $cot_groups, $L, $usr, $R;
	$group_array = array();
	
	$memberships = $db->query("SELECT gru_groupid FROM $db_groups_users	WHERE gru_userid = ?", array($userid))->fetchAll();
	foreach ($memberships as $row)
	{
		$member[$row['gru_groupid']] = TRUE;
	}

	$tilltime = $db->query("SELECT groups_access FROM $db_usradmintools WHERE user_id = $userid")->fetch();
		
	$group_array = explode(',',$tilltime['groups_access'] ?? '');
	foreach($group_array as $k =>$v){
	 $tilltime_member[$v] = TRUE;   
	}
	
	$res = $R['users_code_grplist_begin'];
	foreach ($cot_groups as $k => $i)
	{
		if(!isset($member[$k])) $member[$k] = FALSE;
		
		if ($edit)
		{
		    $checked = ($member[$k]) ? ' checked="checked"' : '';
		    $time_checked = isset($tilltime_member[$k]) ? ' checked="checked"' : '';
			$checked_maingrp = ($maingrp == $k) ? ' checked="checked"' : '';
			$readonly = ' disabled="disabled"';
			$readonly_acess = ($k == COT_GROUP_GUESTS || $k == COT_GROUP_INACTIVE || $k == COT_GROUP_BANNED
				|| ($k == COT_GROUP_SUPERADMINS && $userid == 1)) ? ' disabled="disabled"' : '';
			$readonly_maingrp = ' disabled="disabled"';
		}
		if ($member[$k] || $edit)
		{
			if (!$cot_groups[$k]['hidden'] || cot_auth('users', 'a', 'A'))
			{
				$item = '';
				if ($edit)
				{
					$item .= cot_rc('users_input_grplist_radio', array(
						'value' => $k,
						'name' => 'um_usermaingrp',
						'checked' => $checked_maingrp,
						'title' => '',
						'attrs' => $readonly_maingrp
					));
					$item .= cot_rc('users_input_grplist_checkbox', array(
						'value' => '1',
						'name' => "um_usergroupsms[$k]",
						'checked' => $checked,
						'title' => '',
						'attrs' => $readonly
					));
					$item .= cot_rc('users_input_grplist_checkbox', array(
						'value' => '1',
						'name' => "um_group_time_accesssms[$k]",
						'checked' => $time_checked,
						'title' => '',
						'attrs' => $readonly_acess
					));
				}
				$item .= ( $k == COT_GROUP_GUESTS) ? $cot_groups[$k]['name'] : cot_rc_link(cot_url('admin','m=other&p=usradmintools&gm=' . $k), $cot_groups[$k]['name']);
				$item .= ( $cot_groups[$k]['hidden']) ? ' (' . $L['Hidden'] . ')' : '';
				$rc = ($maingrp == $k) ? 'users_code_grplist_item_main' : 'users_code_grplist_item';
				$res .= cot_rc($rc, array('item' => $item));
			}
		}
	}
	$res .= $R['users_code_grplist_end'];
	return $res;
}

/**
 * Builds list of user's groups, editable or not
 *
 * @param int userid 
 * @param bool $edit Permission
 * @param int $maingrp User default group
 * @return string
 * @global CotDB $db
 */
// Used for generation links from Edit Groups Links
// Set LINK TO cot_url('admin','m=other&p=usradmintools
function cot_build_um1_groupsms($userid, $edit = FALSE, $maingrp = 0)
{
	global $db, $db_groups, $db_groups_users, $cot_groups, $L, $usr, $R;

	$memberships = $db->query("SELECT gru_groupid FROM $db_groups_users	WHERE gru_userid = ?", array($userid))->fetchAll();
	foreach ($memberships as $row)
	{
		$member[$row['gru_groupid']] = TRUE;
	}

	$res = $R['users_code_grplist_begin'];
	foreach ($cot_groups as $k => $i)
	{
		if ($edit)
		{
		    $checked = (isset($member[$k])) ? ' checked="checked"' : '';
			$checked_maingrp = ($maingrp == $k) ? ' checked="checked"' : '';
			$readonly = ($k == COT_GROUP_GUESTS || $k == COT_GROUP_INACTIVE || $k == COT_GROUP_BANNED
				|| ($k == COT_GROUP_SUPERADMINS && $userid == 1)) ? ' disabled="disabled"' : '';
			$readonly_maingrp = ( $k == COT_GROUP_GUESTS || ($k == COT_GROUP_INACTIVE && $userid == 1)
				|| ($k == COT_GROUP_BANNED && $userid == 1)) ? ' disabled="disabled"' : '';
		}
		if (isset($member[$k]) || $edit)
		{
			if (!$cot_groups[$k]['hidden'] || cot_auth('users', 'a', 'A'))
			{
				$item = '';
				if ($edit)
				{
					$item .= cot_rc('users_input_grplist_radio', array(
						'value' => $k,
						'name' => 'um_usermaingrp',
						'checked' => $checked_maingrp,
						'title' => '',
						'attrs' => $readonly_maingrp
					));
					$item .= cot_rc('users_input_grplist_checkbox', array(
						'value' => '1',
						'name' => "um_usergroupsms[$k]",
						'checked' => $checked,
						'title' => '',
						'attrs' => $readonly
					));
				}
				$item .= ( $k == COT_GROUP_GUESTS) ? $cot_groups[$k]['name'] : cot_rc_link(cot_url('admin','m=other&p=usradmintools&gm=' . $k), $cot_groups[$k]['name']);
				$item .= ( $cot_groups[$k]['hidden']) ? ' (' . $L['Hidden'] . ')' : '';
				$rc = ($maingrp == $k) ? 'users_code_grplist_item_main' : 'users_code_grplist_item';
				$res .= cot_rc($rc, array('item' => $item));
			}
		}
	}
	$res .= $R['users_code_grplist_end'];
	return $res;
}
/**
 * Builds list of user's groups, editable or not
 *
 * @param array [0]['gru_groupid'] - default group to display
 * @param bool $edit Permission
 * @param int $maingrp User  default group
 * @return string
 * @global CotDB $db
 */
// Used for generation links from Create Groups
function cot_build_um_groupsms($usergroup, $edit = FALSE, $maingrp = 0)
{
	global $db, $db_groups, $db_groups_users, $cot_groups, $L, $usr, $R;

	//$memberships = $db->query("SELECT gru_groupid FROM $db_groups_users	WHERE gru_userid = ?", array($userid))->fetchAll();
	foreach ($usergroup as $row)
	{
		$member[$row['gru_groupid']] = TRUE;
	}
	$userid = $usr["id"];
	$res = $R['users_code_grplist_begin'];
	foreach ($cot_groups as $k => $i)
	{
		if(!isset($member[$k])) $member[$k] = FALSE;

		if ($edit)
		{
			$checked = ($member[$k]) ? ' checked="checked"' : '';
			$checked_maingrp = ($maingrp == $k) ? ' checked="checked"' : '';
			$readonly = ($k == COT_GROUP_GUESTS || $k == COT_GROUP_INACTIVE || $k == COT_GROUP_BANNED
				|| ($k == COT_GROUP_SUPERADMINS && $userid == 1)) ? ' disabled="disabled"' : '';
			$readonly_maingrp = ( $k == COT_GROUP_GUESTS || ($k == COT_GROUP_INACTIVE && $userid == 1)
				|| ($k == COT_GROUP_BANNED && $userid == 1)) ? ' disabled="disabled"' : '';
		}
		if ($member[$k] || $edit)
		{
			if (!$cot_groups[$k]['hidden'] || cot_auth('users', 'a', 'A'))
			{
				$item = '';
				if ($edit)
				{
					$item .= cot_rc('users_input_grplist_radio', array(
						'value' => $k,
						'name' => 'um_usermaingrp',
						'checked' => $checked_maingrp,
						'title' => '',
						'attrs' => $readonly_maingrp
					));
					$item .= cot_rc('users_input_grplist_checkbox', array(
						'value' => '1',
						'name' => "um_usergroupsms[$k]",
						'checked' => $checked,
						'title' => '',
						'attrs' => $readonly
					));
				}
				$item .= ( $k == COT_GROUP_GUESTS) ? $cot_groups[$k]['name'] : cot_rc_link(cot_url('admin','m=other&p=usradmintools&gm=' . $k), $cot_groups[$k]['name']);
				$item .= ( $cot_groups[$k]['hidden']) ? ' (' . $L['Hidden'] . ')' : '';
				$rc = ($maingrp == $k) ? 'users_code_grplist_item_main' : 'users_code_grplist_item';
				$res .= cot_rc($rc, array('item' => $item));
			}
		}
	}
	$res .= $R['users_code_grplist_end'];
	return $res;
}


/**
 * Returns all user tags for XTemplate
 *
 * @param mixed $user_data User Info Array
 * @param string $tag_prefix Prefix for tags
 * @param string $emptyname Name text if user is not exist
 * @param bool $allgroups Build info about all user groups
 * @param bool $cacheitem Cache tags
 * @return array
 * @global CotDB $db


/**
 * Returns link to user profile
 *
 * @param int $id User ID
 * @param string $user User name
 * @param mixed $extra_attrs Extra link tag attributes as a string or associative array,
 *		e.g. array('class' => 'usergrp_admin')
 * @return string
 */
function cot_build_um_user($id, $user, $extra_attrs = '')
{
	if (!$id)
	{
		return empty($user) ? '' : $user;
	}
	else
	{
		return empty($user) ? '?' : cot_rc_link(cot_url('admin','m=other&p=usradmintools&a=edit&id='.$id.'&u='.$user), $user, $extra_attrs);
	}
}

/**
 * Returns group link (button)
 *
 * @param int $grpid Group ID
 * @param bool $title Return group title instead of name
 * @return string
 */
function cot_build_um_group($grpid, $title = false)
{
	if (empty($grpid))
		return '';
	global $cot_groups, $L;

	$type = ($title) ? 'title' : 'name';
	if ($cot_groups[$grpid]['hidden'])
	{
		if (cot_auth('users', 'a', 'A'))
		{
			return cot_rc_link(cot_url('admin', 'm=other&p=usradmintools&sort=grpname&gm=' . $grpid), $cot_groups[$grpid][$type] . ' (' . $L['Hidden'] . ')');
		}
		else
		{
			return $L['Hidden'];
		}
	}
	else
	{
		if ($type == 'title' && isset($L['users_grp_' . $grpid . '_title']))
		{
			return cot_rc_link(cot_url('admin', 'm=other&p=usradmintools&sort=grpname&gm=' . $grpid), $L['users_grp_' . $grpid . '_title']);
		}
		return cot_rc_link(cot_url('admin', 'm=other&p=usradmintools&sort=grpname&gm=' . $grpid), $cot_groups[$grpid][$type]);
	}
}



