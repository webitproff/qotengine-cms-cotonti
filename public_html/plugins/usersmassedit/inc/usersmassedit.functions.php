<?php
/**
 * Helper functions for User Mass Edit plugin
 *
 * File: plugins/usersmassedit/inc/usersmassedit.functions.php
 *
 * usersmassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 22Th, 2026
 * @package usersmassedit
 * @version 1.1.27
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersmassedit-cotonti
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');

/**
 * Генерирует селект категорий пользователей с поддержкой Select2.
 * Использует структуру `usercategories` (если плагин активен).
 *
 * @param string $check      Код выбранной категории
 * @param string $name       Имя поля select
 * @return string HTML select
 */
function cot_usersmassedit_usercategories_select2($check, $name)
{
    $structure = Cot::$structure['usercategories'] ?? [];
    if (empty($structure)) {
        return '';
    }

    $blacklist_cfg = Cot::$cfg['usercategories']['usercategoriesblacktreecatspage'] ?? '';
    $blacklist = array_map('trim', explode(',', $blacklist_cfg));

    $allCategories = isset(Cot::$L['usersmassedit_all_categories'])
        ? Cot::$L['usersmassedit_all_categories']
        : Cot::$L['All'];

    $options = '<option value=""' . (empty($check) ? ' selected' : '') . '>' .
               htmlspecialchars($allCategories) . '</option>';

    foreach ($structure as $code => $cat) {
        if (in_array($code, $blacklist) || $code === 'all') {
            continue;
        }

        $depth = substr_count($cat['path'] ?? '', '.');
        $selected = ($code == $check) ? ' selected' : '';
        $title = htmlspecialchars($cat['title'] ?? $code);

        $options .= '<option value="' . htmlspecialchars($code) . '" data-depth="' . $depth . '"' .
                    $selected . '>' . $title . '</option>';
    }

    return '<select name="' . htmlspecialchars($name) . '" class="form-select select2" data-placeholder="' .
           htmlspecialchars($allCategories) . '">' . $options . '</select>';
}