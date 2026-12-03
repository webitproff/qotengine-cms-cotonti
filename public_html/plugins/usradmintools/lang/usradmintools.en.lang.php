<?php
/**
 * English Language File for User Administration Tools plugin
 *
 * @package usradmintools
 * @version 3.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// ========================================
// Plugin description for admin panel
// ========================================
$L['info_title'] = 'User Administration Tools';
$L['info_desc']  = 'Advanced user management: view, search, create, delete, temporary group access';
$L['info_note']  = 'Requires Cotonti Siena 0.9.26+ and PHP 8.4+';

// ========================================
// Plugin configuration
// ========================================
$L['cfg_usradmintools_options']          = 'Main settings';
$L['cfg_usradmintools_defaultlevel']     = 'Default group for new users';
$L['cfg_usradmintools_defaultemail']     = 'Default E-mail (when creating)';
$L['cfg_usradmintools_defaultlogcount']  = 'Total logins (when creating)';
$L['cfg_usradmintools_defaultname']      = 'Default username';
$L['cfg_usradmintools_defaultpass']      = 'Default password';
$L['cfg_usradmintools_defaultsign']      = 'Default signature';
$L['cfg_usradmintools_defaultsigntext']  = "Best regards,\r\n Site Administration";
$L['cfg_usradmintools_pass']             = '1111';

// Temporary access settings
$L['cfg_usradmintools_tilltimeoptions']          = 'Temporary access settings';
$L['cfg_usradmintools_tilltime_defaultlgroup']   = 'Default group for temporary access';
$L['cfg_usradmintools_tilltime_accessgroup']     = 'Groups available for temporary assignment';

// ========================================
// Main interface strings
// ========================================
$L['usradmintools_title']            = 'User Editor';
$L['usradmintools_subtitle']         = 'Site account management';
$L['usradmintools_home']             = 'User Administration Tools main page';
$L['usradmintools_user_config']      = 'Users module main settings';
$L['usradmintools_user_rights']      = 'User rights by groups';
$L['usradmintools_extra_fields']     = 'User extra fields';
$L['usradmintools_create_user']      = 'Create user';
$L['usradmintools_absent']           = 'none';
$L['usradmintools_req_extra']        = 'Required extra fields';
$L['usradmintools_delete_sel']       = 'Delete selected (no confirmation!)';
$L['usradmintools_createuser']       = 'Create user';
$L['usradmintools_defaultpass_hint'] = '(default password: ';
$L['usradmintools_users_list']       = 'Users list';
$L['usradmintools_delete']           = 'Delete user';
$L['usradmintools_deldenied']        = 'You cannot delete the main Administrator';
$L['usradmintools_go_back']          = 'Back to list';
$L['usradmintools_go_back_edit']     = 'Back to user profile';
$L['usradmintools_yourprofile']      = 'Go to your profile';
$L['usradmintools_user']             = 'User: ';
$L['usradmintools_success_creation'] = ' successfully created.';
$L['usradmintools_deleted']          = ' deleted.';
$L['usradmintools_success_updprof']  = 'Profile successfully updated';
$L['usradmintools_access_user_edit'] = 'To change access groups for user: ';
$L['usradmintools_access_go_to']     = ', go to temporary group access editor → ';
$L['usradmintools_occupation']       = 'Occupation';
$L['usradmintools_posts']            = 'Posts';
$L['usradmintools_site_config']      = 'Site configuration';
$L['usradmintools_create_title']     = 'Create new user';
$L['usradmintools_create_subtitle']  = 'Fill in the form to add a user';

$L['usradmintools_create_done']      = 'User %s successfully created';
$L['usradmintools_create_done_note'] = 'User is already in the database! Edit the fields of the newly created user and save';

// ========================================
// Temporary Group Access (TGA)
// ========================================
$L['usradmintools_accesstilltime_text']      = 'Change temporary group access';
$L['usradmintools_accesstilltime_title']     = 'Manage user temporary group access';
$L['usradmintools_access_start']             = 'Access start date';
$L['usradmintools_access_stop']              = 'Access end date';
$L['usradmintools_access_groups']            = 'Access to the following groups:';
$L['usradmintools_access_default']           = 'Default access:';
$L['usradmintools_active']                   = 'Profile is active';
$L['usradmintools_access_start_reason_text'] = 'Reason for granting group access';
$L['usradmintools_access_stop_reason_text']  = 'Reason for revoking group access';
$L['usradmintools_user_access']              = 'Temporary access to additional groups for user: ';
$L['usradmintools_access_set_success']       = ' set.';
$L['usradmintools_access_updated']           = ' updated.';
$L['usradmintools_access_set']               = 'Edit user temporary group access';
$L['usradmintools_access_title']             = 'TGA'; // Temporary Group Access

// ========================================
// Help texts
// ========================================
$L['usradmintools_help_main'] = 'To edit a user profile, click on their name in the list.<br><br>
To search for a user by E-mail, enter the E-mail in the <b>filter</b> field.<br><br>
<b>TGA</b> — Temporary Group Access<br><br>

If the <b>TGA</b> field is empty — temporary access is not set and there is no record in the database.<br>
If the field contains the icon <img class="icon" src="plugins/usradmintools/img/access.png" alt="record active" title="record active"> — the record exists and is active.<br>
If the field contains the icon <img class="icon" src="plugins/usradmintools/img/access_off.png" alt="record disabled" title="record disabled"> — the record exists but is disabled.<br><br>

To edit a user\'s access to additional groups, click the icon in the <b>TGA</b> field.<br><br>
To create temporary access, go to the user profile (by clicking their name in the list) and click the "Change temporary group access" button.';

$L['usradmintools_help_access'] = 'Temporary group access is convenient when the site has paid access to certain sections and you grant users access for a limited time after payment.<br>
You can set temporary access to several groups at once. Check the boxes next to the groups you want to grant the user access to. Main groups on this page cannot be changed.<br>
<br><b>Example:</b> The user is in the "members" group, and you want to give them temporary access to the "moderators" group. Check the box next to <b>moderators</b>, specify the access end date and, if desired, write the reason (this is a note for the administrator).<br><br>

To activate the temporary access profile, enable the <b><i>Profile is active</i></b> checkbox.<br>
<br>To completely delete the temporary access profile — uncheck all groups and click "Update". The user will have their normal rights restored, and the temporary access data will be deleted from the database.<br>
(The plugin saves the user\'s default groups and restores them after deleting temporary access).<br>
<br>If you only want to disable access but not delete the record from the database — simply uncheck <b><i>Profile is active</i></b>.<br><br>

If access was automatically disabled by the plugin after the expiration date, the record remains in the database but is set to inactive state (<b><i>Profile is active</i></b> = <b><i>NO</i></b>).<br><br>

<b>Attention!</b><br>
If temporary access is active (<img class="icon" src="plugins/usradmintools/img/access.png" alt="record active" title="record active">), it can only be edited from this page. It will be impossible to change access from other pages.<br>
If the profile is inactive (<img class="icon" src="plugins/usradmintools/img/access_off.png" alt="record disabled" title="record disabled">) or does not exist in the database, you can change group access rights from any page of the site where it is provided.';