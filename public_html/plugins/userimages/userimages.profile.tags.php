<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=users.profile.tags
[END_COT_EXT]
==================== */

/**
 * Avatar and photo for users plugin for Cotonti v1.+, PHP v8.5, MySQL-8.4
 *
 * Filename: users.profile.tags.php
 *
 * Path:     plugins/userimages/users.profile.tags.php
 * Purpose:  hook for cot_getextplugins('users.profile.update.first') in modules/users/inc/users.profile.php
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

/**
 * Avatar and photo for users
 *
 * @package UserImages
 * @copyright (c) Cotonti Team
 * @license https://github.com/Cotonti/Cotonti/blob/master/License.txt
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('userimages', 'plug');
require_once cot_incfile('userimages', 'plug', 'resources');

$t->assign(cot_userimages_tags($urr, 'USERS_PROFILE_'));