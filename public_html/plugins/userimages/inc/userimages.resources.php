<?php
/**
 * Avatar and photo for users plugin for Cotonti v1.+, PHP v8.5, MySQL-8.4
 *
 * Filename: userimages.resources.php
 *
 * Path:     plugins/userimages/inc/userimages.resources.php
 * Purpose:  
 *           
 *
 * Source and updates   https://github.com/webitproff/userimages
 *
 * Date: Nov 23, 2026
 *
 * @package userimages
 * @version 1.4.5
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

$R['userimg_existing'] = '<div class="userimg_existing"><img src="{$url_file}" alt="" /><br /><a href="{$url_delete}">' . Cot::$L['Delete'] . '</a></div>';
$R['userimg_selectfile'] = '{$form_input}';
$R['userimg_html'] = '<div class="userimg_{$code}">{$existing}{$selectfile}</div>';
$R['userimg_remove'] = '<a href="{$url}" class="button">' . Cot::$L['Delete'] . '</a>';
$R['userimg_img'] = '<img src="{$src}" alt="{$alt}" class="userimg {$class}" />';

$R['userimg_default_avatar'] = '<img src="' . Cot::$R['users_defaultAvatarSrc'] . '" alt="' . Cot::$L['Avatar'] . '" class="avatar" />';
