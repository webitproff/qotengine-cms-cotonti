<?php
/**
 * Page Mass Edit helper functions
 * File: plugins/inc/pagemassedit/pagemassedit.functions.php
 *
 * pagemassedit plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 9Th, 2026
 * @package pagemassedit
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/pagemassedit-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('pagemassedit', 'plug');
require_once cot_incfile('page', 'module');     
 

/**
 * Generates a category dropdown with Select2 support for page module.
 * Supports i18n translation, blacklist, permissions, and subtree filtering.
 *
 * @param string $check Selected category code
 * @param string $name Dropdown name attribute
 * @param string $subcat Parent category for subtree filtering (optional)
 * @param bool $hidePrivate Hide private categories
 * @param bool $addEmpty Add an empty first option
 * @param mixed $attrs Additional attributes (string or array)
 * @param string $customRC Custom resource string name (unused)
 * @return string HTML select element
 */
function cot_pagemassedit_selectcat_select2(
    $check,
    $name,
    $subcat = '',
    $hidePrivate = true,
    $addEmpty = true,
    $attrs = '',
    $customRC = ''
) {
    // Подключаем глобальные переменные i18n для доступа к текущему языку и настройкам перевода категорий
    global $i18n_enabled, $i18n_read, $i18n_notmain, $i18n_locale;

    // Получаем значение настройки черного списка категорий из конфигурации плагина
    $blacklist_cfg = Cot::$cfg['plugin']['pagemassedit']['blacklist_cats'] ?? '';

    // Преобразуем строку черного списка в массив, удаляя лишние пробелы
    $blacklist = array_map('trim', explode(',', $blacklist_cfg));

    // Получаем массив категорий для страниц ('page')
    $categories = is_array(Cot::$structure['page']) ? Cot::$structure['page'] : [];

    // Инициализируем пустую строку для накопления всех <option>
    $options = '';

    // Если параметр $addEmpty = true — добавляем пустой вариант в начало списка
    if ($addEmpty) {
        $options .= '<option value="">---</option>';
    }

    // Определяем, активен ли перевод категорий: плагин i18n читает переводы и текущий язык не основной (defaultlang)
    $i18n_active = $i18n_read && (!empty($i18n_locale) && $i18n_locale != Cot::$cfg['defaultlang']);

    // Перебираем все категории
    foreach ($categories as $code => $category) {
        // Пропускаем системную категорию 'all' и категории из черного списка
        if ($code === 'all' || in_array($code, $blacklist)) {
            continue;
        }

        // Проверяем права на чтение
        $display = $hidePrivate ? cot_auth('page', $code, 'R') : true;

        // Фильтрация по подкатегории (если задана $subcat)
        if ($display && !empty($subcat) && isset($categories[$subcat])) {
            $parentPath = $categories[$subcat]['path'] . '.';
            $parentLen = mb_strlen($parentPath);
            $display = (mb_substr($category['path'], 0, $parentLen) == $parentPath || $code === $subcat);
        }

        // Если категория доступна и не 'all', формируем option
        if ($display) {
            // Оригинальное название
            $title = $category['title'];

            // Если плагин i18n активен и есть перевод, используем переведённое название
            if (cot_plugin_active('i18n')) {
                if ($i18n_active) {
                    $translated_cat = cot_i18n_get_cat($code, $i18n_locale);
                    if ($translated_cat && !empty($translated_cat['title'])) {
                        $title = $translated_cat['title'];
                    }
                }
            }

            // Глубина вложенности для Select2 (по количеству точек в пути)
            $depth = substr_count($category['path'], '.');

            // Выбрана ли категория
            $selected = ($code === $check) ? ' selected' : '';

            // Дополнительные атрибуты
            $attrs_str = is_array($attrs) ? cot_rc_attr_string($attrs) : $attrs;

            // Формируем option
            $options .= '<option value="' . htmlspecialchars($code) . '" data-depth="' . $depth . '"' . $selected . ' ' . $attrs_str . '>' .
                        htmlspecialchars($title) . '</option>';
        }
    }

    /* === Hook === */
    foreach (cot_getextplugins('selectBox.structure') as $pl) {
        include $pl;
    }
    /* ===== */

    return '<select name="' . htmlspecialchars($name) . '" class="form-select">' . $options . '</select>';
}