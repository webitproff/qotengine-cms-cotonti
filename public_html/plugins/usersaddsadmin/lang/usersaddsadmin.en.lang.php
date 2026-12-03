<?php
/**
 * English language file for Users Adds Admin
 *
 * File: plugins/usersaddsadmin/lang/usersaddsadmin.en.lang.php
 *
 * usersaddsadmin plugin for CMF Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 23Th, 2026
 * @package usersaddsadmin
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersaddsadmin-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

$L['info_name']  = 'Users Adds Admin';
$L['info_desc']  = 'Manual creation of a new user with all standard and extra fields from admin panel';
$L['info_notes'] = '';

$L['usersaddsadmin_title'] = 'Users Adds Admin';
$L['usersaddsadmin_desc']  = $L['info_desc'];

$L['usersaddsadmin_tab_list']   = 'User List';
$L['usersaddsadmin_tab_create'] = 'Create User';

$L['usersaddsadmin_save']   = 'Create user';
$L['usersaddsadmin_created'] = 'User created successfully';
$L['usersaddsadmin_create_failed'] = 'Failed to create user';
$L['usersaddsadmin_no_items'] = 'No users found matching the filter.';

$L['usersaddsadmin_filter_id']   = 'User ID';
$L['usersaddsadmin_filter_grp']  = 'Group';
$L['usersaddsadmin_filter_cat']  = 'Category';
$L['usersaddsadmin_search_sq']   = 'Search';
$L['usersaddsadmin_search_btn']  = 'Filter';
$L['usersaddsadmin_search_reset'] = 'Reset';
$L['usersaddsadmin_search_in_name']  = 'Name';
$L['usersaddsadmin_search_in_email'] = 'Email';
$L['usersaddsadmin_search_in_both']  = 'Name and Email';
$L['usersaddsadmin_search_result_msg'] = 'Found %s (shown %s) for query: <strong>%s</strong>';
$L['usersaddsadmin_search_result_none'] = 'Nothing found for query <strong>%s</strong>';
$L['usersaddsadmin_search_declen'] = ['user', 'users', 'users'];
$L['usersaddsadmin_all_categories'] = 'All categories';

$L['usersaddsadmin_stats_title'] = 'Statistics';
$L['usersaddsadmin_stats_total'] = 'Total users';

$L['usersaddsadmin_col_id']        = 'ID';
$L['usersaddsadmin_col_name']      = 'Name';
$L['usersaddsadmin_col_email']     = 'Email';
$L['usersaddsadmin_col_password']  = 'Password';
$L['usersaddsadmin_col_password_repeat'] = 'Repeat password';
$L['usersaddsadmin_col_maingrp']   = 'Main group';
$L['usersaddsadmin_col_banexpire'] = 'Ban until';
$L['usersaddsadmin_col_country']   = 'Country';
$L['usersaddsadmin_col_timezone']  = 'Timezone';
$L['usersaddsadmin_col_text']      = 'About me';
$L['usersaddsadmin_col_birthdate'] = 'Birth date';
$L['usersaddsadmin_col_gender']    = 'Gender';
$L['usersaddsadmin_col_hideemail'] = 'Hide email';
$L['usersaddsadmin_col_theme']     = 'Theme';
$L['usersaddsadmin_col_lang']      = 'Language';
$L['usersaddsadmin_col_regdate']   = 'Registration date';
$L['usersaddsadmin_col_lastlog']   = 'Last login';
$L['usersaddsadmin_col_lastvisit'] = 'Last visit';
$L['usersaddsadmin_col_lastip']    = 'Last IP';
$L['usersaddsadmin_col_logcount']  = 'Login count';
$L['usersaddsadmin_col_delete']    = 'Delete';
$L['usersaddsadmin_col_groups']    = 'Additional groups';

$L['cfg_perpage']       = 'Users per page';
$L['cfg_perpage_hint']  = 'Number of records per page in user list';