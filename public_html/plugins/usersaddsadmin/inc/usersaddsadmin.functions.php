<?php
/**
 * Helper functions for Users Adds Admin plugin
 * File: plugins/usersaddsadmin/inc/usersaddsadmin.functions.php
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
defined('COT_CODE') or die('Wrong URL');

/**
 * Builds a simple <select> for usercategories (if plugin active)
 *
 * @param string $check Selected category code
 * @param string $name  Name attribute for select
 * @return string HTML
 */
function cot_usersaddsadmin_usercategories_select($check, $name)
{
    $structure = Cot::$structure['usercategories'] ?? [];
    if (empty($structure)) {
        return '';
    }

    $blacklistCfg = Cot::$cfg['usercategories']['usercategoriesblacktreecatspage'] ?? '';
    $blacklist = array_map('trim', explode(',', $blacklistCfg));

    $all = isset(Cot::$L['usersaddsadmin_all_categories'])
        ? Cot::$L['usersaddsadmin_all_categories']
        : Cot::$L['All'];

    $options = '<option value=""' . (empty($check) ? ' selected' : '') . '>' .
               htmlspecialchars($all) . '</option>';

    foreach ($structure as $code => $cat) {
        if (in_array($code, $blacklist) || $code === 'all') {
            continue;
        }

        $selected = ($code == $check) ? ' selected' : '';
        $title = htmlspecialchars($cat['title'] ?? $code);

        $options .= '<option value="' . htmlspecialchars($code) . '"' . $selected . '>' .
                    $title . '</option>';
    }

    return '<select name="' . htmlspecialchars($name) . '" class="form-select">' . $options . '</select>';
}