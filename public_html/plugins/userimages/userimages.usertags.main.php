<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=usertags.main
[END_COT_EXT]
==================== */
/**
 * Avatar and photo for users plugin for Cotonti v1.+, PHP v8.5, MySQL-8.4
 *
 * Filename: userimages.usertags.main.php
 *
 * Path:     plugins/userimages/userimages.usertags.main.php
 * Purpose:  hook for cot_getextplugins('usertags.main') in cot_generate_usertags() in system/functions.php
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
 *
 * @var array $user_data
 */

defined('COT_CODE') or die('Wrong URL');

// we need globals as it's a cot_generate_usertags() scope
global $R;

require_once cot_incfile('userimages', 'plug');
require_once cot_incfile('userimages', 'plug', 'resources');

$userimages = cot_userimages_config_get();

foreach ($userimages as $code => $settings) {
    $uimage = isset($user_data['user_' . $code]) && file_exists($user_data['user_' . $code]) ? $user_data['user_' . $code] : '';
    $temp_array[strtoupper($code) . '_SRC'] = $uimage;
    $temp_array[strtoupper($code)] = cot_userimages_build($uimage, $code);
}
