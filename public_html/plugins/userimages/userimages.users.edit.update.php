<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=users.edit.update.first
[END_COT_EXT]
==================== */

/**
 * Avatar and photo for users plugin for Cotonti v1.+, PHP v8.5, MySQL-8.4
 *
 * Filename: userimages.users.edit.update.php
 *
 * Path:     plugins/userimages/userimages.users.edit.update.php
 * Purpose:  hook for cot_getextplugins('users.edit.update.first') in modules/users/inc/users.edit.php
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

$ruserdelete = cot_import('ruserdelete', 'P', 'BOL');
if ($ruserdelete)
{
	$userimages = cot_userimages_config_get();
	foreach ($userimages as $code => $settings)
	{
		$sql = Cot::$db->query("SELECT user_" . Cot::$db->prep($code) . " FROM ".Cot::$db->users." WHERE user_id=" . $id);
		if ($image = $sql->fetchColumn())
		{
			if (file_exists($image))
			{
				unlink($image);
			}
		}
	}
}
else
{
	cot_userimages_process_uploads($id);
}