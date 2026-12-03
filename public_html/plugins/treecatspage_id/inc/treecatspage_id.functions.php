<?php
/**
 * Tree Cats Page ID plugin - helper functions
 *
 * File: treecatspage_id.functions.php
 * Path: plugins/treecatspage_id/inc/treecatspage_id.functions.php
 *
 * Tree Cats Page ID plugin for Cotonti v1.+, PHP 8.4+, MySQL 8.4
 *
 * Date: November 22, 2026
 *
 * @package treecatspage_id
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('treecatspage_id', 'plug');

require_once cot_incfile('page', 'module');

require_once cot_incfile('extrafields');

// Регистрируем таблицы плагина
Cot::$db->registerTable('treecatspage_id_trees');
Cot::$db->registerTable('treecatspage_id_cats');
Cot::$db->registerTable('treecatspage_id_i18n');

/**
 * Проверяет, включена ли мультиязычность для плагина
 *
 * @return bool
 */
function treecatspage_id_i18n_enabled()
{
    return !empty(Cot::$cfg['plugin']['treecatspage_id']['treecatspage_id_i18n_use']);
}

/**
 * Возвращает массив активных дополнительных языков
 *
 * @return array
 */
function treecatspage_id_get_active_langs()
{
    $defaultLang = !empty(Cot::$cfg['plugin']['treecatspage_id']['treecatspage_id_i18n_lang_code_default'])
        ? Cot::$cfg['plugin']['treecatspage_id']['treecatspage_id_i18n_lang_code_default']
        : Cot::$cfg['defaultlang'];

    $activeLangs = [];

    $pairs = [
        ['use' => 'treecatspage_id_i18n_lang_code_first_use',  'code' => 'treecatspage_id_i18n_lang_code_first'],
        ['use' => 'treecatspage_id_i18n_lang_code_second_use', 'code' => 'treecatspage_id_i18n_lang_code_second'],
    ];

    foreach ($pairs as $pair) {
        if (
            !empty(Cot::$cfg['plugin']['treecatspage_id'][$pair['use']])
            && !empty(Cot::$cfg['plugin']['treecatspage_id'][$pair['code']])
        ) {
            $lang = Cot::$cfg['plugin']['treecatspage_id'][$pair['code']];
            if ($lang !== $defaultLang) {
                $activeLangs[] = $lang;
            }
        }
    }

    return $activeLangs;
}

/**
 * Возвращает код языка по умолчанию
 *
 * @return string
 */
function treecatspage_id_get_default_lang()
{
    return !empty(Cot::$cfg['plugin']['treecatspage_id']['treecatspage_id_i18n_lang_code_default'])
        ? Cot::$cfg['plugin']['treecatspage_id']['treecatspage_id_i18n_lang_code_default']
        : Cot::$cfg['defaultlang'];
}

/**
 * Загружает перевод значения поля дерева
 *
 * @param int    $treeId
 * @param string $fieldName
 * @param string $lang
 * @return string|null
 */
function treecatspage_id_i18n_load($treeId, $fieldName, $lang)
{
    return Cot::$db->query(
        "SELECT value FROM " . Cot::$db->treecatspage_id_i18n .
        " WHERE tree_id = ? AND field_name = ? AND lang = ?",
        [(int)$treeId, $fieldName, $lang]
    )->fetchColumn() ?: null;
}

/**
 * Сохраняет или удаляет перевод
 *
 * @param int    $treeId
 * @param string $fieldName
 * @param string $lang
 * @param mixed  $value
 */
function treecatspage_id_i18n_save($treeId, $fieldName, $lang, $value)
{
    if ($value === null || $value === '') {
        Cot::$db->delete(
            Cot::$db->treecatspage_id_i18n,
            "tree_id = ? AND field_name = ? AND lang = ?",
            [(int)$treeId, $fieldName, $lang]
        );
    } else {
        Cot::$db->query(
            "INSERT INTO " . Cot::$db->treecatspage_id_i18n .
            " (tree_id, field_name, lang, value)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE value = VALUES(value)",
            [(int)$treeId, $fieldName, $lang, $value]
        );
    }
}

/**
 * Возвращает значение поля дерева с учётом i18n
 *
 * @param int    $treeId
 * @param string $fieldName
 * @param mixed  $originalValue
 * @return mixed
 */
function treecatspage_id_i18n_get_value($treeId, $fieldName, $originalValue)
{
    if (!treecatspage_id_i18n_enabled()) {
        return $originalValue;
    }

    $defaultLang = treecatspage_id_get_default_lang();
    $currentLang = Cot::$usr['lang'] ?? $defaultLang;

    if ($currentLang === $defaultLang) {
        return $originalValue;
    }

    $translated = treecatspage_id_i18n_load($treeId, $fieldName, $currentLang);
    return $translated !== null ? $translated : $originalValue;
}

/**
 * Получает whitelist-категории для дерева (отсортированные)
 *
 * @param int $treeId
 * @return array Список кодов категорий
 */
function treecatspage_id_get_whitelist($treeId)
{
    $treeId = (int)$treeId;
    if ($treeId <= 0) {
        return [];
    }

    $rows = Cot::$db->query(
        "SELECT cat_code FROM " . Cot::$db->treecatspage_id_cats .
        " WHERE tree_id = ? ORDER BY cat_sort ASC, cat_code ASC",
        [$treeId]
    )->fetchAll(PDO::FETCH_COLUMN);

    return is_array($rows) ? $rows : [];
}

/**
 * Получает данные дерева
 *
 * @param int $treeId
 * @return array|false
 */
function treecatspage_id_get_tree($treeId)
{
    $treeId = (int)$treeId;
    if ($treeId <= 0) {
        return false;
    }

    return Cot::$db->query(
        "SELECT * FROM " . Cot::$db->treecatspage_id_trees . " WHERE tree_id = ?",
        [$treeId]
    )->fetch();
}

/**
 * Формирует иерархическое дерево категорий только из whitelist
 * Логика подсчёта и рендера основана на оригинальном treecatspage
 *
 * @param int    $treeId   ID дерева
 * @param string $parent   Код родительской категории (пустая строка = корень whitelist)
 * @param mixed  $selected Выбранная категория / массив
 * @param int    $level    Уровень вложенности
 * @param string $template Суффикс шаблона (например 'sidebar')
 * @return string|false
 */
function cot_treecatspage_id_build($treeId, $parent = '', $selected = '', $level = 0, $template = '')
{
    global $structure, $cfg, $db, $sys, $cot_extrafields, $db_structure, $db_pages;
    global $i18n_notmain, $i18n_locale, $i18n_write, $i18n_admin, $i18n_read, $db_i18n_pages;

    $treeId = (int)$treeId;
    if ($treeId <= 0) {
        return false;
    }

    $whitelist = treecatspage_id_get_whitelist($treeId);
    if (empty($whitelist)) {
        return false;
    }

    // Приводим whitelist к быстрому поиску
    $whitelistMap = array_flip($whitelist);

    /* ============================================================
     * STATIC-КЭШ. ВСЁ СЧИТАЕТСЯ ОДИН РАЗ НА ВЕСЬ СКРИПТ
     * Ключ кэша включает treeId, чтобы разные деревья не пересекались
     * ============================================================ */
    static $cache = [];

    $cacheKey = $treeId;

    if (!isset($cache[$cacheKey])) {
        $cache[$cacheKey] = [
            'initialized' => false,
            'accumulatedCounts' => [],
            'total_count' => 0,
        ];
    }

    $ref = &$cache[$cacheKey];

    if (!$ref['initialized']) {
        $ref['initialized'] = true;

        // Инициализация счётчиков только для категорий из whitelist
        foreach ($whitelist as $cat) {
            if (isset($structure['page'][$cat])) {
                $ref['accumulatedCounts'][$cat] = 0;
            }
        }

        // Один SQL: считаем опубликованные страницы по категориям whitelist
        if ($db->tableExists($db_pages) && !empty($ref['accumulatedCounts'])) {
            $placeholders = implode(',', array_fill(0, count($ref['accumulatedCounts']), '?'));
            $params = array_keys($ref['accumulatedCounts']);

            $sql = $db->query("
                SELECT page_cat, COUNT(*) AS cnt
                FROM $db_pages
                WHERE page_state = 0 AND page_cat IN ($placeholders)
                GROUP BY page_cat
            ", $params);

            while ($row = $sql->fetch()) {
                if (isset($ref['accumulatedCounts'][$row['page_cat']])) {
                    $ref['accumulatedCounts'][$row['page_cat']] += (int)$row['cnt'];
                    $ref['total_count'] += (int)$row['cnt'];
                }
            }
        }

        /**
         * Рекурсивный accumulate — СНИЗУ ВВЕРХ
         * Только по категориям, которые есть в whitelist
         */
        $accumulate = function ($cat) use (&$accumulate, &$ref, &$structure, $whitelistMap) {
            if (empty($structure['page'][$cat]['subcats'])) {
                return $ref['accumulatedCounts'][$cat] ?? 0;
            }

            foreach ($structure['page'][$cat]['subcats'] as $sub) {
                if (!isset($whitelistMap[$sub])) {
                    continue;
                }
                $ref['accumulatedCounts'][$cat] += $accumulate($sub);
            }
            return $ref['accumulatedCounts'][$cat] ?? 0;
        };

        // Запуск accumulate только для корневых категорий whitelist
        // (те, у которых родитель не входит в whitelist или отсутствует)
        foreach ($whitelist as $cat) {
            if (!isset($structure['page'][$cat])) {
                continue;
            }
            $path = $structure['page'][$cat]['path'] ?? '';
            $parts = explode('.', $path);
            $isRootInWhitelist = true;
            if (count($parts) > 1) {
                // Проверяем, есть ли предок в whitelist
                $parentPath = '';
                for ($i = 0; $i < count($parts) - 1; $i++) {
                    $parentPath = $parentPath === '' ? $parts[$i] : $parentPath . '.' . $parts[$i];
                    // Ищем код категории по path
                    foreach ($structure['page'] as $code => $data) {
                        if (($data['path'] ?? '') === $parentPath && isset($whitelistMap[$code])) {
                            $isRootInWhitelist = false;
                            break 2;
                        }
                    }
                }
            }
            if ($isRootInWhitelist) {
                $accumulate($cat);
            }
        }

        // Записываем итоговые значения обратно в структуру (временно для рендера)
        foreach ($ref['accumulatedCounts'] as $cat => $cnt) {
            if (isset($structure['page'][$cat])) {
                $structure['page'][$cat]['count'] = $cnt;
            }
        }
    }

    /* ============================================================
     * РЕНДЕР
     * ============================================================ */

    $urlparams = [];

    /* === Hook === */
    foreach (cot_getextplugins('treecatspage_id.tree.first') as $pl) {
        include $pl;
    }
    /* ===== */

    // Определяем дочерние категории, которые входят в whitelist
    if (empty($parent)) {
        $i18n_enabled = $i18n_read;
        $children = [];

        // Корневые элементы whitelist: категории, у которых нет родителя внутри whitelist
        foreach ($whitelist as $x) {
            if (!isset($structure['page'][$x]) || !is_array($structure['page'][$x])) {
                continue;
            }
            $path = $structure['page'][$x]['path'] ?? '';
            if (!is_string($path)) {
                continue;
            }

            $isRoot = true;
            $parts = explode('.', $path);
            if (count($parts) > 1) {
                $parentPath = '';
                for ($i = 0; $i < count($parts) - 1; $i++) {
                    $parentPath = $parentPath === '' ? $parts[$i] : $parentPath . '.' . $parts[$i];
                    foreach ($structure['page'] as $code => $data) {
                        if (($data['path'] ?? '') === $parentPath && isset($whitelistMap[$code])) {
                            $isRoot = false;
                            break 2;
                        }
                    }
                }
            }
            if ($isRoot) {
                $children[] = $x;
            }
        }
    } else {
        $i18n_enabled = $i18n_read && cot_i18n_enabled($parent);
        $rawChildren = $structure['page'][$parent]['subcats'] ?? [];
        $children = array_filter(
            $rawChildren,
            fn($cat) => isset($whitelistMap[$cat])
        );
    }

    if (!$children) {
        return false;
    }

    // Шаблон
    $tpl_ExtCode       = 'treecatspage_id';
    $tpl_PartExt       = 'page';
    $tpl_PartExtSecond = 'tree';
    $tpl_PartCostumTpl = $template;

    $extTplFile = cot_tplfile(
        [
            $tpl_ExtCode,
            $tpl_PartExt,
            $tpl_PartExtSecond,
            $tpl_PartCostumTpl
        ],
        'plug',
        true
    );
    $t1 = new XTemplate($extTplFile);

    /* === Hook === */
    foreach (cot_getextplugins('treecatspage_id.tree.main') as $pl) {
        include $pl;
    }
    /* ===== */

    $title = $parent && isset($structure['page'][$parent]) ? $structure['page'][$parent]['title'] : '';
    $desc  = $parent && isset($structure['page'][$parent]) ? $structure['page'][$parent]['desc']  : '';
    $count = $parent && isset($structure['page'][$parent]) ? ($structure['page'][$parent]['count'] ?? 0) : 0;
    $icon  = $parent && isset($structure['page'][$parent]) ? $structure['page'][$parent]['icon']  : '';

    $t1->assign([
        'TITLE'       => htmlspecialchars($title),
        'DESC'        => $desc,
        'COUNT'       => $count,
        'ICON'        => $icon,
        'HREF'        => cot_url('page', $urlparams + ['c' => $parent]),
        'LEVEL'       => $level,
        'TOTAL_COUNT' => $ref['total_count'],
        'TREE_ID'     => $treeId,
    ]);

    $jj = 0;
    $extp = cot_getextplugins('treecatspage_id.tree.loop');

    foreach ($children as $row) {
        $jj++;
        $urlparams['c'] = $row;

        $t1->assign([
            'ROW_ID'       => $row,
            'ROW_TITLE'    => htmlspecialchars($structure['page'][$row]['title']),
            'ROW_DESC'     => $structure['page'][$row]['desc'],
            'ROW_COUNT'    => $structure['page'][$row]['count'] ?? 0,
            'ROW_ICON'     => $structure['page'][$row]['icon'],
            'ROW_HREF'     => cot_url('page', $urlparams),
            'ROW_SELECTED' => ((is_array($selected) && in_array($row, $selected)) || $row == $selected) ? 1 : 0,
            'ROW_SUBCAT'   => cot_treecatspage_id_build($treeId, $row, $selected, $level + 1, $template),
            'ROW_LEVEL'    => $level,
            'ROW_ODDEVEN'  => cot_build_oddeven($jj),
            'ROW_JJ'       => $jj,
            'TREE_ID'      => $treeId,
        ]);

        foreach ($cot_extrafields[$db_structure] as $exfld) {
            $uname = strtoupper($exfld['field_name']);
            $t1->assign([
                'ROW_'.$uname.'_TITLE' =>
                    $L['structure_'.$exfld['field_name'].'_title'] ?? $exfld['field_description'],
                'ROW_'.$uname =>
                    cot_build_extrafields_data('structure', $exfld, $structure['page'][$row][$exfld['field_name']]),
                'ROW_'.$uname.'_VALUE' =>
                    $structure['page'][$row][$exfld['field_name']],
            ]);
        }

        if ($i18n_enabled && $i18n_notmain) {
            $x_i18n = cot_i18n_get_cat($row, $i18n_locale);
            if ($x_i18n) {
                if (!$cfg['plugin']['i18n']['omitmain'] || $i18n_locale != $cfg['defaultlang']) {
                    $urlparams['l'] = $i18n_locale;
                }
                $t1->assign([
                    'ROW_URL'   => cot_url('page', $urlparams),
                    'ROW_TITLE' => $x_i18n['title'],
                    'ROW_DESC'  => $x_i18n['desc'],
                ]);
            }
        }

        foreach ($extp as $pl) {
            include $pl;
        }

        $t1->parse('MAIN.CATS');
    }

    $t1->parse('MAIN');
    return $t1->text('MAIN');
}

/**
 * Удобный вызов рендера дерева по ID
 *
 * @param int    $treeId
 * @param string $template
 * @return string
 */
function cot_treecatspage_id_render($treeId, $template = '')
{
    return cot_treecatspage_id_build((int)$treeId, '', '', 0, $template) ?: '';
}
