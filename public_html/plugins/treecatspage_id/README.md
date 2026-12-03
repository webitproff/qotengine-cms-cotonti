# Tree Cats Page ID (treecatspage_id)

Плагин для Cotonti CMF / Siena / Verona.

Дерево категорий модуля **Page** с белым списком.  
Можно создать несколько независимых деревьев, у каждого свой ID и свой набор разрешённых категорий.

## Возможности

- Несколько деревьев с собственным `tree_id`
- Whitelist категорий (дерево показывает **только** указанные категории)
- Подсчёт страниц (включая вложенные) только по whitelist
- Мультиязычность названий/описаний деревьев (по аналогии с toc_page)
- Поддержка i18n категорий через стандартный плагин i18n
- Шаблоны `default` и `sidebar`
- JS для раскрытия активной ветки + localStorage

## Требования

- Cotonti 0.9.26+ / 1.x
- PHP 8.4+
- Модуль `page`
- Bootstrap 5 + Font Awesome (для шаблонов сайдбара)

## Установка

1. Распаковать папку `treecatspage_id` в `plugins/`
2. Админка → Расширения → Плагины → **Tree Cats Page ID** → Установить
3. При установке создаются таблицы:
   - `cot_treecatspage_id_trees`
   - `cot_treecatspage_id_cats`
   - `cot_treecatspage_id_i18n`

## Использование в шаблонах

```html
<!-- IF {PHP|cot_plugin_active('treecatspage_id')} -->
{PHP|cot_treecatspage_id_render(1)}
<!-- ENDIF -->
```

С кастомным шаблоном (sidebar):

```html
<!-- IF {PHP|cot_plugin_active('treecatspage_id')} -->
{PHP|cot_treecatspage_id_render(1, 'sidebar')}
<!-- ENDIF -->
```

Где `1` — ID дерева, созданного в админке.

## Админка

`admin.php?m=other&p=treecatspage_id`

Вкладки:

1. **Деревья** — создание / переименование / удаление, код для вставки в шаблон
2. **Whitelist категорий** — добавление/удаление категорий, сортировка
3. **Переводы** — i18n названий деревьев (если включено в настройках)

## Настройки плагина

- `treecatspage_id_i18n_use` — включить мультиязычность
- коды основного и дополнительных языков

## Структура файлов

```
plugins/treecatspage_id/
├── treecatspage_id.setup.php
├── treecatspage_id.global.php
├── treecatspage_id.admin.php
├── inc/
│   └── treecatspage_id.functions.php
├── lang/
│   ├── treecatspage_id.ru.lang.php
│   └── treecatspage_id.en.lang.php
├── setup/
│   ├── treecatspage_id.install.sql
│   └── treecatspage_id.uninstall.sql
├── tpl/
│   ├── treecatspage_id.admin.tpl
│   ├── treecatspage_id.page.tree.tpl
│   └── treecatspage_id.page.tree.sidebar.tpl
├── js/
│   └── treecatspage_id.tree.js
└── README.md
```

## Вызов функций

- `cot_treecatspage_id_render($treeId, $template = '')` — удобный рендер
- `cot_treecatspage_id_build($treeId, $parent, $selected, $level, $template)` — полный рендер с уровнем

## Лицензия

BSD
=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================
<?php
/* ====================
[BEGIN_COT_EXT]
Code=treecatspage_id
Name=Tree Cats Page ID
Category=navigation-structure
Description=Дерево категорий модуля Page с белым списком. Несколько независимых деревьев с собственным ID и whitelist категорий.
Version=1.0.0
Date=November 22, 2026
Author=Webitproff
Copyright=Copyright (c) Webitproff
Notes=
Auth_guests=R
Lock_guests=12345A
Auth_members=R
Lock_members=12345A
Requires_modules=page
Requires_plugins=
Order=50
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
treecatspage_id_i18n_use=01:radio::0:Включить мультиязычность для названий деревьев
treecatspage_id_i18n_lang_code_default=02:string::ru:Код основного языка (для него переводы не хранятся)
treecatspage_id_i18n_lang_code_first_use=03:radio::0:Использовать первый дополнительный язык
treecatspage_id_i18n_lang_code_first=04:string::en:Код первого дополнительного языка
treecatspage_id_i18n_lang_code_second_use=05:radio::0:Использовать второй дополнительный язык
treecatspage_id_i18n_lang_code_second=06:string::uk:Код второго дополнительного языка
[END_COT_EXT_CONFIG]
==================== */

/**
 * Tree Cats Page ID
 * Plugin treecatspage_id for Cotonti v1+, PHP 8.4+
 * Filename: treecatspage_id.setup.php
 * Purpose: Setup & Config File. Register data in $db_core, $db_auth and $db_config for the Plugin
 * Date: November 22, 2026
 *
 * @package treecatspage_id
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026
 * @license BSD
 */
=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================
-- Tree Cats Page ID plugin - installation SQL
-- plugins/treecatspage_id/setup/treecatspage_id.install.sql
-- Creates tables for storing trees, whitelist categories and i18n

-- version 1.0.0
-- Date November 22, 2026

CREATE TABLE IF NOT EXISTS `cot_treecatspage_id_trees` (
  `tree_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tree_title` VARCHAR(255) NOT NULL DEFAULT '',
  `tree_description` TEXT DEFAULT NULL,
  `tree_created` INT UNSIGNED NOT NULL DEFAULT 0,
  `tree_updated` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`tree_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cot_treecatspage_id_cats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tree_id` INT UNSIGNED NOT NULL DEFAULT 0,
  `cat_code` VARCHAR(255) NOT NULL DEFAULT '',
  `cat_sort` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_tree_id` (`tree_id`),
  KEY `idx_cat_code` (`cat_code`),
  UNIQUE KEY `uniq_tree_cat` (`tree_id`, `cat_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cot_treecatspage_id_i18n` (
  `tree_id` INT UNSIGNED NOT NULL,
  `field_name` VARCHAR(64) NOT NULL,
  `lang` CHAR(2) NOT NULL DEFAULT 'en',
  `value` TEXT,
  PRIMARY KEY (`tree_id`, `field_name`, `lang`),
  CONSTRAINT `fk_treecatspage_id_i18n_tree` FOREIGN KEY (`tree_id`) REFERENCES `cot_treecatspage_id_trees` (`tree_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================
-- Tree Cats Page ID plugin - uninstall SQL
-- plugins/treecatspage_id/setup/treecatspage_id.uninstall.sql

DROP TABLE IF EXISTS `cot_treecatspage_id_i18n`;
DROP TABLE IF EXISTS `cot_treecatspage_id_cats`;
DROP TABLE IF EXISTS `cot_treecatspage_id_trees`;



=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================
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



=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================
/**
 * treecatspage_id.tree.js
 * Раскрывает активную категорию в дереве + запоминает раскрытые в localStorage.
 * Адаптировано из treecatspage / marketTreeScript.
 */
document.addEventListener('DOMContentLoaded', function () {
  var containers = document.querySelectorAll('.treecatspage-id-tree');
  if (!containers.length) return;

  var STORAGE_KEY = 'treecatspage-id-tree-open';

  function readOpen() {
    try { return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]'); }
    catch (e) { return []; }
  }
  function writeOpen(arr) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(arr));
  }

  function showCollapse(container, collapseEl) {
    if (!collapseEl) return;
    try {
      if (typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
        bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false }).show();
      } else {
        collapseEl.classList.add('show');
      }
    } catch (e) {
      collapseEl.classList.add('show');
    }
    var id = collapseEl.id;
    if (!id) return;
    var btn = container.querySelector('[data-bs-target="#' + id + '"]');
    if (btn) btn.setAttribute('aria-expanded', 'true');
  }

  var pathSegments = window.location.pathname
    .replace(/\/+$/, '')
    .split('/')
    .filter(function (s) { return s !== ''; })
    .reverse();

  containers.forEach(function (container) {

    readOpen().forEach(function (catId) {
      var item = container.querySelector('[data-id="' + CSS.escape(catId) + '"]');
      if (!item) return;
      var collapse = item.closest('.collapse');
      if (collapse) showCollapse(container, collapse);
    });

    var currentCat = '';
    for (var i = 0; i < pathSegments.length; i++) {
      var seg = pathSegments[i];
      if (container.querySelector('[data-id="' + CSS.escape(seg) + '"]')) {
        currentCat = seg;
        break;
      }
    }

    if (currentCat) {
      var activeItem = container.querySelector('[data-id="' + CSS.escape(currentCat) + '"]');
      if (activeItem) {
        var activeLink = activeItem.querySelector('a[href]');
        if (activeLink) activeLink.classList.add('active');

        var collapse = activeItem.closest('.collapse');
        while (collapse && container.contains(collapse)) {
          showCollapse(container, collapse);
          var parentItem = collapse.closest('[data-id]');
          collapse = parentItem ? parentItem.closest('.collapse') : null;
        }
      }
    }

    container.querySelectorAll('.toggle-subcats').forEach(function (btn) {
      var targetSel = btn.getAttribute('data-bs-target');
      if (!targetSel) return;
      var collapseEl = container.querySelector(targetSel);
      if (!collapseEl) return;

      function sync() {
        var shown = collapseEl.classList.contains('show');
        btn.setAttribute('aria-expanded', shown ? 'true' : 'false');
        var item = collapseEl.closest('[data-id]');
        if (!item) return;
        var catId = item.dataset.id;
        if (!catId) return;
        var arr = readOpen();
        if (shown) {
          if (arr.indexOf(catId) === -1) { arr.push(catId); writeOpen(arr); }
        } else {
          writeOpen(arr.filter(function (id) { return id !== catId; }));
        }
      }

      collapseEl.addEventListener('shown.bs.collapse', sync);
      collapseEl.addEventListener('hidden.bs.collapse', sync);
      sync();
    });
  });
});



=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================

<?php
/**
 * Tree Cats Page ID - Russian Language File
 * Filename: treecatspage_id.ru.lang.php
 * Path: plugins/treecatspage_id/lang/treecatspage_id.ru.lang.php
 *
 * @package treecatspage_id
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

/**
 * Plugin Info
 */
$L['info_name'] = 'Tree Cats Page ID';
$L['info_desc'] = 'Дерево категорий модуля Page с белым списком. Несколько независимых деревьев с собственным ID.';

$L['info_notes'] = '<a href="https://github.com/webitproff/cot-treecatspage_id" target="_blank"><strong>README</strong></a> '
    . 'Вызов в шаблоне: <code>{PHP|cot_treecatspage_id_render(1)}</code> '
    . 'или с шаблоном: <code>{PHP|cot_treecatspage_id_render(1, \'sidebar\')}</code>';

/**
 * Admin
 */
$L['treecatspage_id_tab_trees']     = 'Деревья';
$L['treecatspage_id_tab_whitelist'] = 'Whitelist категорий';
$L['treecatspage_id_tab_i18n']      = 'Переводы';

$L['treecatspage_id_trees_list']    = 'Список деревьев';
$L['treecatspage_id_add_tree']      = 'Создать дерево';
$L['treecatspage_id_tree_title']    = 'Название';
$L['treecatspage_id_tree_desc']     = 'Описание';
$L['treecatspage_id_tree_id']       = 'ID';
$L['treecatspage_id_tree_whitelist']= 'Категорий в whitelist';
$L['treecatspage_id_tree_code']     = 'Код для шаблона';
$L['treecatspage_id_tree_actions']  = 'Действия';
$L['treecatspage_id_edit']          = 'Редактировать';
$L['treecatspage_id_rename']        = 'Переименовать';
$L['treecatspage_id_delete']        = 'Удалить';
$L['treecatspage_id_save']          = 'Сохранить';
$L['treecatspage_id_add']           = 'Добавить';
$L['treecatspage_id_back']          = 'Назад к списку';

$L['treecatspage_id_whitelist_title'] = 'Белый список категорий';
$L['treecatspage_id_whitelist_empty'] = 'Whitelist пуст. Добавьте категории.';
$L['treecatspage_id_available_cats']  = 'Доступные категории';
$L['treecatspage_id_add_selected']    = 'Добавить выбранные';
$L['treecatspage_id_cat_code']        = 'Код';
$L['treecatspage_id_cat_title']       = 'Название';
$L['treecatspage_id_cat_sort']        = 'Сортировка';
$L['treecatspage_id_cat_not_found']   = '(категория не найдена)';
$L['treecatspage_id_no_available']    = 'Все категории уже добавлены.';
$L['treecatspage_id_save_sort']       = 'Сохранить порядок';

$L['treecatspage_id_i18n_title']      = 'Переводы дерева';
$L['treecatspage_id_i18n_disabled']   = 'Мультиязычность отключена в настройках плагина.';
$L['treecatspage_id_i18n_default']    = 'Основной язык (переводы не хранятся)';
$L['treecatspage_id_i18n_title_field']= 'Название';
$L['treecatspage_id_i18n_desc_field'] = 'Описание';

/**
 * Messages
 */
$L['treecatspage_id_msg_tree_created'] = 'Дерево успешно создано';
$L['treecatspage_id_msg_tree_updated'] = 'Дерево обновлено';
$L['treecatspage_id_msg_tree_deleted'] = 'Дерево удалено';
$L['treecatspage_id_msg_cats_added']   = 'Категории добавлены в whitelist';
$L['treecatspage_id_msg_cat_deleted']  = 'Категория удалена из whitelist';
$L['treecatspage_id_msg_sort_saved']   = 'Порядок сортировки сохранён';
$L['treecatspage_id_msg_i18n_saved']   = 'Переводы сохранены';


=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================
<!-- BEGIN: MAIN -->
<!-- treecatspage_id.admin.tpl -->
<div class="container-fluid">
	<ul class="nav nav-tabs mb-3">
		<li class="nav-item">
			<a class="nav-link {TAB_TREES_ACTIVE}" href="{URL_TREES}">{PHP.L.treecatspage_id_tab_trees}</a>
		</li>
		<li class="nav-item">
			<a class="nav-link {TAB_WHITELIST_ACTIVE}" href="{URL_WHITELIST}">{PHP.L.treecatspage_id_tab_whitelist}</a>
		</li>
		<li class="nav-item">
			<a class="nav-link {TAB_I18N_ACTIVE}" href="{URL_I18N}">{PHP.L.treecatspage_id_tab_i18n}</a>
		</li>
	</ul>

	<!-- IF {PHP.tab} == 'trees' -->

	<!-- BEGIN: EDIT_TREE_FORM -->
	<div class="card mb-4">
		<div class="card-header">{PHP.L.treecatspage_id_rename}</div>
		<div class="card-body">
			<form action="{EDIT_TREE_FORM_URL}" method="post">
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_title}</label>
					{EDIT_TREE_TITLE}
				</div>
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_desc}</label>
					{EDIT_TREE_DESC}
				</div>
				<button type="submit" class="btn btn-primary">{PHP.L.treecatspage_id_save}</button>
			</form>
		</div>
	</div>
	<!-- END: EDIT_TREE_FORM -->

	<div class="card mb-4">
		<div class="card-header">{PHP.L.treecatspage_id_add_tree}</div>
		<div class="card-body">
			<form action="{ADD_TREE_FORM_URL}" method="post">
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_title}</label>
					{ADD_TREE_TITLE}
				</div>
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_desc}</label>
					{ADD_TREE_DESC}
				</div>
				<button type="submit" class="btn btn-success">{PHP.L.treecatspage_id_add}</button>
			</form>
		</div>
	</div>

	<div class="card">
		<div class="card-header">{PHP.L.treecatspage_id_trees_list}</div>
		<div class="card-body p-0">
			<table class="table table-striped table-hover mb-0">
				<thead>
					<tr>
						<th>{PHP.L.treecatspage_id_tree_id}</th>
						<th>{PHP.L.treecatspage_id_tree_title}</th>
						<th>{PHP.L.treecatspage_id_tree_desc}</th>
						<th>{PHP.L.treecatspage_id_tree_whitelist}</th>
						<th>{PHP.L.treecatspage_id_tree_code}</th>
						<th>{PHP.L.treecatspage_id_tree_actions}</th>
					</tr>
				</thead>
				<tbody>
					<!-- BEGIN: TREES_ROW -->
					<tr>
						<td>{TREE_ID}</td>
						<td>{TREE_TITLE}</td>
						<td>{TREE_DESC}</td>
						<td>{TREE_WHITELIST_COUNT}</td>
						<td><pre><code>{TREE_CODE}</code></pre>
							<pre><code>{TREE_CODE_SIDEBAR}</code></pre>
						</td>
						<td>
							<a href="{TREE_EDIT_URL}" class="btn btn-sm btn-outline-primary">{PHP.L.treecatspage_id_edit}</a>
							<a href="{TREE_RENAME_URL}" class="btn btn-sm btn-outline-secondary">{PHP.L.treecatspage_id_rename}</a>
							<a href="{TREE_DELETE_URL}" class="btn btn-sm btn-outline-danger">{PHP.L.treecatspage_id_delete}</a>
						</td>
					</tr>
					<!-- END: TREES_ROW -->
				</tbody>
			</table>
		</div>
	</div>

	<!-- ENDIF -->

	<!-- IF {PHP.tab} == 'whitelist' -->

	<div class="mb-3">
		<a href="{URL_TREES}" class="btn btn-outline-secondary btn-sm">&larr; {PHP.L.treecatspage_id_back}</a>
	</div>

	<div class="card mb-4">
		<div class="card-header">
			{PHP.L.treecatspage_id_whitelist_title}: <strong>{TREE_TITLE}</strong> (ID {TREE_ID})
		</div>
		<div class="card-body">
			<!-- IF {HAS_WHITELIST} -->
			<form action="{SAVE_SORT_FORM_URL}" method="post">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<th>{PHP.L.treecatspage_id_cat_sort}</th>
							<th>{PHP.L.treecatspage_id_cat_code}</th>
							<th>{PHP.L.treecatspage_id_cat_title}</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<!-- BEGIN: WHITELIST_ROW -->
						<tr>
							<td style="width:90px">
								<input type="number" name="sort[{CAT_ID}]" value="{CAT_SORT}" class="form-control form-control-sm">
							</td>
							<td><code>{CAT_CODE}</code></td>
							<td>{CAT_TITLE}</td>
							<td>
								<a href="{CAT_DELETE_URL}" class="btn btn-sm btn-outline-danger">{PHP.L.treecatspage_id_delete}</a>
							</td>
						</tr>
						<!-- END: WHITELIST_ROW -->
					</tbody>
				</table>
				<button type="submit" class="btn btn-primary">{PHP.L.treecatspage_id_save_sort}</button>
			</form>
			<!-- ELSE -->
			<p class="text-muted mb-0">{PHP.L.treecatspage_id_whitelist_empty}</p>
			<!-- ENDIF -->
		</div>
	</div>

	<div class="card">
		<div class="card-header">{PHP.L.treecatspage_id_available_cats}</div>
		<div class="card-body">
			<!-- IF {HAS_AVAILABLE} -->
			<form action="{ADD_CATS_FORM_URL}" method="post">
				<div class="mb-3">
					{ADD_CATS_SELECT}
				</div>
				<button type="submit" class="btn btn-success">{PHP.L.treecatspage_id_add_selected}</button>
			</form>
			<!-- ELSE -->
			<p class="text-muted mb-0">{PHP.L.treecatspage_id_no_available}</p>
			<!-- ENDIF -->
		</div>
	</div>

	<!-- ENDIF -->

	<!-- IF {PHP.tab} == 'i18n' -->

	<div class="mb-3">
		<a href="{URL_TREES}" class="btn btn-outline-secondary btn-sm">&larr; {PHP.L.treecatspage_id_back}</a>
	</div>

	<div class="card">
		<div class="card-header">
			{PHP.L.treecatspage_id_i18n_title}: <strong>{TREE_TITLE}</strong> (ID {TREE_ID})
		</div>
		<div class="card-body">
			<!-- IF {I18N_ACTIVE} -->
			<form action="{I18N_FORM_URL}" method="post">
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_i18n_default}</label>
					<input type="text" class="form-control" value="{TREE_TITLE}" disabled>
					<textarea class="form-control mt-2" rows="2" disabled>{TREE_DESC}</textarea>
				</div>

				<!-- BEGIN: I18N_LANG_FIELDS -->
				<div class="border rounded p-3 mb-3">
					<h6 class="mb-3">Lang: {LANG_CODE}</h6>
					<div class="mb-2">
						<label class="form-label">{PHP.L.treecatspage_id_i18n_title_field}</label>
						<input type="text" name="title_{LANG_CODE}" class="form-control" value="{TITLE_VALUE}">
					</div>
					<div>
						<label class="form-label">{PHP.L.treecatspage_id_i18n_desc_field}</label>
						<textarea name="desc_{LANG_CODE}" class="form-control" rows="2">{DESC_VALUE}</textarea>
					</div>
				</div>
				<!-- END: I18N_LANG_FIELDS -->

				<button type="submit" class="btn btn-primary">{PHP.L.treecatspage_id_save}</button>
			</form>
			<!-- ELSE -->
			<p class="text-muted mb-0">{PHP.L.treecatspage_id_i18n_disabled}</p>
			<!-- ENDIF -->
		</div>
	</div>

	<!-- ENDIF -->
</div>
<!-- END: MAIN -->



=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================

<!--
/********************************************************************************
 * File: treecatspage_id.page.tree.sidebar.tpl
 * Extension: plugin 'treecatspage_id'
 * Description: Sidebar HTML template for treecatspage_id plugin tree
 * Compatibility: CMF/CMS Cotonti v.1.0+
 * Dependencies: Bootstrap 5.3+ ; Font Awesome
 * Version=1.0.0
 * Created: 22 Nov 2026
 * Copyright (c) 2026 webitproff
 * License: BSD
 ********************************************************************************/
-->
<!-- BEGIN: MAIN -->
<ul class="nav flex-column treecatspage-id-tree">
	<!-- IF {LEVEL} == 0 -->
	<li class="nav-item">
		<div class="d-flex align-items-center px-3 my-2" title="{PHP.L.All}">
			<i class="fa-solid fa-book-open me-2"></i>
			<span>{PHP.L.Pages} {PHP.L.All}</span>
			<span class="ms-auto">({TOTAL_COUNT})</span>
		</div>
	</li>
	<!-- ENDIF -->
	<!-- BEGIN: CATS -->
	<li class="nav-item" data-id="{ROW_ID}">
		<!-- IF {ROW_SUBCAT} -->
		<div class="d-flex align-items-center">
			<a href="{ROW_HREF}" class="nav-link flex-grow-1 d-flex align-items-center text-decoration-none text-reset<!-- IF {ROW_SELECTED} --> active<!-- ENDIF -->">
				<span>{ROW_TITLE}</span>
				<span class="ms-auto">({ROW_COUNT})</span>
			</a>
			<button type="button"
			        class="toggle-subcats btn btn-link px-2 py-0"
			        data-bs-toggle="collapse"
			        data-bs-target="#collapse-sid-{TREE_ID}-{ROW_ID}"
			        aria-expanded="false"
			        aria-controls="collapse-sid-{TREE_ID}-{ROW_ID}"
			        aria-label="{ROW_TITLE}">
				<i class="fa fa-angle-down" aria-hidden="true"></i>
			</button>
		</div>
		<div class="collapse" id="collapse-sid-{TREE_ID}-{ROW_ID}">
			{ROW_SUBCAT}
		</div>
		<!-- ELSE -->
		<a href="{ROW_HREF}" class="nav-link d-flex align-items-center<!-- IF {ROW_SELECTED} --> active<!-- ENDIF -->">
			<span>{ROW_TITLE}</span>
			<span class="ms-auto">({ROW_COUNT})</span>
		</a>
		<!-- ENDIF -->
	</li>
	<!-- END: CATS -->
</ul>
<style>
.treecatspage-id-tree .treecatspage-id-tree {
  border-left: 1px solid var(--border-color, #dee2e6);
  padding-left: 0.75rem;
  margin-left: 0.25rem;
}
</style>
<!-- END: MAIN -->


=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================
<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * ============================================================
 * ДОКУМЕНТАЦИЯ ПО ХУКУ `tools` И ФАЙЛУ treecatspage_id.admin.php
 * ============================================================
 *
 * Хук `tools` в Cotonti используется для подключения административных страниц
 * плагинов через раздел «Администрирование» (admin.php?m=other&p=<код_плагина>).
 *
 * Маршрутизация:
 * ---------------------------------
 * В файле system/router/Router.php метод routeAdminOther() получает
 * код плагина из GET-параметра `p`:
 *
 *   $extensionCode = cot_import('p', 'G', 'ALP', 24);
 *   ...
 *   $route = $this->processAdminExtensionIncludeFiles(
 *       $extensionCode,
 *       $extensionType,
 *       'tools'
 *   );
 *
 * Наш файл является точкой входа в административный интерфейс плагина
 * Tree Cats Page ID. Он обрабатывает вкладки:
 *
 *   1. «Деревья» (tab=trees):
 *      - просмотр списка деревьев;
 *      - создание нового дерева;
 *      - редактирование названия и описания дерева;
 *      - удаление дерева с полной очисткой whitelist и i18n.
 *
 *   2. «Whitelist» (tab=whitelist):
 *      - управление белым списком категорий выбранного дерева;
 *      - добавление/удаление категорий;
 *      - изменение порядка сортировки.
 *
 *   3. «Переводы» (tab=i18n):
 *      - доступна только при включённой мультиязычности;
 *      - редактирование переводов названий и описаний деревьев.
 *
 * Управление действиями выполняется через GET-параметр `a` (action).
 *
 * ============================================================
 */

/**
 * Tree Cats Page ID plugin - admin panel
 *
 * Filename: treecatspage_id.admin.php
 * Purpose:   Главный интерфейс администрирования плагина.
 *            Управление деревьями, whitelist категорий и мультиязычными переводами.
 *
 * Path:     plugins/treecatspage_id/treecatspage_id.admin.php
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

// require_once cot_langfile('treecatspage_id', 'plug'); // уже подключен в treecatspage_id.functions.php
require_once cot_incfile('treecatspage_id', 'plug'); // это подключает treecatspage_id.functions.php
require_once cot_incfile('forms');

$tab = cot_import('tab', 'G', 'ALP') ?: 'trees';
$treeId = cot_import('tree', 'G', 'INT');
$a = cot_import('a', 'G', 'ALP');

// Инициализация мультиязычности
$i18nActive = treecatspage_id_i18n_enabled();
$activeLangs = $i18nActive ? treecatspage_id_get_active_langs() : [];
$defaultLang = treecatspage_id_get_default_lang();

// Если открыта вкладка whitelist или i18n, но дерево не указано —
// перенаправляем на первое доступное дерево или на список деревьев
if (($tab == 'whitelist' || $tab == 'i18n') && $treeId <= 0) {
    $firstTree = Cot::$db->query(
        "SELECT tree_id FROM " . Cot::$db->treecatspage_id_trees . " ORDER BY tree_id ASC LIMIT 1"
    )->fetchColumn();
    if ($firstTree) {
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => $tab, 'tree' => $firstTree], '', true));
    } else {
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'trees'], '', true));
    }
}

$t = new XTemplate(cot_tplfile('treecatspage_id.admin', 'plug', true));

$t->assign([
    'TAB_TREES_ACTIVE'     => $tab == 'trees' ? 'active' : '',
    'TAB_WHITELIST_ACTIVE' => $tab == 'whitelist' ? 'active' : '',
    'TAB_I18N_ACTIVE'      => $tab == 'i18n' ? 'active' : '',
    'URL_TREES'            => cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'trees']),
    'URL_WHITELIST'        => cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'whitelist', 'tree' => $treeId]),
    'URL_I18N'             => cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'i18n', 'tree' => $treeId]),
]);

/* ========== Вкладка: Деревья ========== */
if ($tab == 'trees') {
    // Обновление названия и описания дерева
    if ($a == 'update_tree' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $newTitle = cot_import('edit_tree_title', 'P', 'TXT', 255);
        $newDesc  = cot_import('edit_tree_desc', 'P', 'TXT');
        if ($treeId > 0 && !empty($newTitle)) {
            Cot::$db->update(
                Cot::$db->treecatspage_id_trees,
                [
                    'tree_title'       => $newTitle,
                    'tree_description' => $newDesc,
                    'tree_updated'     => time(),
                ],
                'tree_id = ?',
                [$treeId]
            );
            cot_message(Cot::$L['treecatspage_id_msg_tree_updated']);
        }
        cot_redirect(cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'trees'], '', true));
    }

    // Показ формы редактирования дерева
    if ($a == 'edit_tree' && $treeId > 0) {
        $treeToEdit = Cot::$db->query(
            "SELECT * FROM " . Cot::$db->treecatspage_id_trees . " WHERE tree_id = ?",
            [$treeId]
        )->fetch();
        if ($treeToEdit) {
            $t->assign([
                'EDIT_TREE_ID'       => $treeToEdit['tree_id'],
                'EDIT_TREE_TITLE'    => cot_inputbox('text', 'edit_tree_title', htmlspecialchars($treeToEdit['tree_title']), 'class="form-control"'),
                'EDIT_TREE_DESC'     => cot_inputbox('text', 'edit_tree_desc', htmlspecialchars($treeToEdit['tree_description']), 'class="form-control"'),
                'EDIT_TREE_FORM_URL' => cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'trees','a'=>'update_tree','tree'=>$treeToEdit['tree_id']]),
            ]);
            $t->parse('MAIN.EDIT_TREE_FORM');
        }
    }

    // Добавление нового дерева
    if ($a == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = cot_import('tree_title', 'P', 'TXT', 255);
        $desc  = cot_import('tree_desc', 'P', 'TXT');
        if (!empty($title)) {
            Cot::$db->insert(Cot::$db->treecatspage_id_trees, [
                'tree_title'       => $title,
                'tree_description' => $desc,
                'tree_created'     => time(),
                'tree_updated'     => time(),
            ]);
            cot_message(Cot::$L['treecatspage_id_msg_tree_created']);
            cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'trees'], '', true));
        }
    }

    // Удаление дерева
    if ($a == 'delete' && $treeId > 0) {
        Cot::$db->delete(Cot::$db->treecatspage_id_i18n, 'tree_id = ?', [$treeId]);
        Cot::$db->delete(Cot::$db->treecatspage_id_cats, 'tree_id = ?', [$treeId]);
        Cot::$db->delete(Cot::$db->treecatspage_id_trees, 'tree_id = ?', [$treeId]);

        cot_message(Cot::$L['treecatspage_id_msg_tree_deleted']);
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'trees'], '', true));
    }

    $trees = Cot::$db->query("SELECT * FROM " . Cot::$db->treecatspage_id_trees . " ORDER BY tree_id")->fetchAll();
    foreach ($trees as $tree) {
        $whitelistCount = Cot::$db->query(
            "SELECT COUNT(*) FROM " . Cot::$db->treecatspage_id_cats . " WHERE tree_id = ?",
            [$tree['tree_id']]
        )->fetchColumn();

        $t->assign([
            'TREE_ID'          => $tree['tree_id'],
            'TREE_TITLE'       => htmlspecialchars($tree['tree_title']),
            'TREE_DESC'        => htmlspecialchars($tree['tree_description']),
            'TREE_WHITELIST_COUNT' => (int)$whitelistCount,
            'TREE_CODE'        => htmlspecialchars(
                "<!-- IF {PHP|cot_plugin_active('treecatspage_id')} -->\n"
                . "{PHP|cot_treecatspage_id_render(" . $tree['tree_id'] . ")}\n"
                . "<!-- ENDIF -->"
            ),
            'TREE_CODE_SIDEBAR'=> htmlspecialchars(
                "<!-- IF {PHP|cot_plugin_active('treecatspage_id')} -->\n"
                . "{PHP|cot_treecatspage_id_render(" . $tree['tree_id'] . ", 'sidebar')}\n"
                . "<!-- ENDIF -->"
            ),
            'TREE_EDIT_URL'    => cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'whitelist', 'tree' => $tree['tree_id']]),
            'TREE_RENAME_URL'  => cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'trees','a'=>'edit_tree','tree'=>$tree['tree_id']]),
            'TREE_DELETE_URL'  => cot_confirm_url(cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'trees', 'a' => 'delete', 'tree' => $tree['tree_id']])),
        ]);
        $t->parse('MAIN.TREES_ROW');
    }

    $t->assign([
        'ADD_TREE_FORM_URL' => cot_url('admin', ['m' => 'other', 'p' => 'treecatspage_id', 'tab' => 'trees', 'a' => 'add']),
        'ADD_TREE_TITLE'    => cot_inputbox('text', 'tree_title', '', 'class="form-control"'),
        'ADD_TREE_DESC'     => cot_inputbox('text', 'tree_desc', '', 'class="form-control"'),
    ]);
}

/* ========== Вкладка: Whitelist категорий ========== */
if ($tab == 'whitelist' && $treeId > 0) {
    $tree = Cot::$db->query(
        "SELECT * FROM " . Cot::$db->treecatspage_id_trees . " WHERE tree_id = ?",
        [$treeId]
    )->fetch();
    if (!$tree) {
        cot_die_message(404);
    }

    // Добавление категорий в whitelist
    if ($a == 'add_cats' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $cats = cot_import('cats', 'P', 'ARR');
        if (is_array($cats) && !empty($cats)) {
            $maxSort = (int)Cot::$db->query(
                "SELECT MAX(cat_sort) FROM " . Cot::$db->treecatspage_id_cats . " WHERE tree_id = ?",
                [$treeId]
            )->fetchColumn();
            $sort = $maxSort + 1;
            foreach ($cats as $catCode) {
                $catCode = trim((string)$catCode);
                if ($catCode === '' || !isset(Cot::$structure['page'][$catCode])) {
                    continue;
                }
                // Игнорируем дубликаты (UNIQUE KEY)
                try {
                    Cot::$db->insert(Cot::$db->treecatspage_id_cats, [
                        'tree_id'  => $treeId,
                        'cat_code' => $catCode,
                        'cat_sort' => $sort++,
                    ]);
                } catch (Exception $e) {
                    // уже есть
                }
            }
            Cot::$db->update(
                Cot::$db->treecatspage_id_trees,
                ['tree_updated' => time()],
                'tree_id = ?',
                [$treeId]
            );
            cot_message(Cot::$L['treecatspage_id_msg_cats_added']);
        }
        cot_redirect(cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'whitelist','tree'=>$treeId], '', true));
    }

    // Удаление категории из whitelist
    if ($a == 'delete_cat') {
        $catId = cot_import('cat_id', 'G', 'INT');
        if ($catId > 0) {
            Cot::$db->delete(
                Cot::$db->treecatspage_id_cats,
                'id = ? AND tree_id = ?',
                [$catId, $treeId]
            );
            Cot::$db->update(
                Cot::$db->treecatspage_id_trees,
                ['tree_updated' => time()],
                'tree_id = ?',
                [$treeId]
            );
            cot_message(Cot::$L['treecatspage_id_msg_cat_deleted']);
        }
        cot_redirect(cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'whitelist','tree'=>$treeId], '', true));
    }

    // Сохранение порядка сортировки
    if ($a == 'save_sort' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $sorts = cot_import('sort', 'P', 'ARR');
        if (is_array($sorts)) {
            foreach ($sorts as $id => $val) {
                $id = (int)$id;
                $val = (int)$val;
                if ($id > 0) {
                    Cot::$db->update(
                        Cot::$db->treecatspage_id_cats,
                        ['cat_sort' => $val],
                        'id = ? AND tree_id = ?',
                        [$id, $treeId]
                    );
                }
            }
            cot_message(Cot::$L['treecatspage_id_msg_sort_saved']);
        }
        cot_redirect(cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'whitelist','tree'=>$treeId], '', true));
    }

    // Текущий whitelist
    $whitelistRows = Cot::$db->query(
        "SELECT * FROM " . Cot::$db->treecatspage_id_cats .
        " WHERE tree_id = ? ORDER BY cat_sort ASC, cat_code ASC",
        [$treeId]
    )->fetchAll();

    $existingCodes = [];
    foreach ($whitelistRows as $row) {
        $existingCodes[] = $row['cat_code'];
        $catTitle = isset(Cot::$structure['page'][$row['cat_code']])
            ? Cot::$structure['page'][$row['cat_code']]['title']
            : Cot::$L['treecatspage_id_cat_not_found'];

        $t->assign([
            'CAT_ID'        => $row['id'],
            'CAT_CODE'      => htmlspecialchars($row['cat_code']),
            'CAT_TITLE'     => htmlspecialchars($catTitle),
            'CAT_SORT'      => (int)$row['cat_sort'],
            'CAT_DELETE_URL'=> cot_confirm_url(cot_url('admin', [
                'm'=>'other','p'=>'treecatspage_id','tab'=>'whitelist',
                'tree'=>$treeId,'a'=>'delete_cat','cat_id'=>$row['id']
            ])),
        ]);
        $t->parse('MAIN.WHITELIST_ROW');
    }

    // Список доступных категорий (ещё не в whitelist)
    $availableCats = [];
    if (!empty(Cot::$structure['page'])) {
        foreach (Cot::$structure['page'] as $code => $cat) {
            if (!in_array($code, $existingCodes, true)) {
                $availableCats[$code] = $cat['title'] . ' (' . $code . ')';
            }
        }
    }

    $t->assign([
        'TREE_ID'            => $treeId,
        'TREE_TITLE'         => htmlspecialchars($tree['tree_title']),
        'ADD_CATS_FORM_URL'  => cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'whitelist','tree'=>$treeId,'a'=>'add_cats']),
        'SAVE_SORT_FORM_URL' => cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'whitelist','tree'=>$treeId,'a'=>'save_sort']),
        'ADD_CATS_SELECT'    => cot_selectbox(
            '',
            'cats[]',
            array_keys($availableCats),
            array_values($availableCats),
            false,
            'class="form-select" multiple size="12"'
        ),
        'HAS_WHITELIST'      => !empty($whitelistRows) ? 1 : 0,
        'HAS_AVAILABLE'      => !empty($availableCats) ? 1 : 0,
    ]);
}

/* ========== Вкладка: Переводы (i18n) ========== */
if ($tab == 'i18n' && $treeId > 0) {
    $tree = Cot::$db->query(
        "SELECT * FROM " . Cot::$db->treecatspage_id_trees . " WHERE tree_id = ?",
        [$treeId]
    )->fetch();
    if (!$tree) {
        cot_die_message(404);
    }

    // Сохранение переводов
    if ($a == 'save_i18n' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        if ($i18nActive && !empty($activeLangs)) {
            foreach ($activeLangs as $lang) {
                if ($lang === $defaultLang) continue;
                $titleVal = cot_import('title_' . $lang, 'P', 'TXT', 255);
                $descVal  = cot_import('desc_' . $lang, 'P', 'TXT');
                treecatspage_id_i18n_save($treeId, 'tree_title', $lang, $titleVal);
                treecatspage_id_i18n_save($treeId, 'tree_description', $lang, $descVal);
            }
            cot_message(Cot::$L['treecatspage_id_msg_i18n_saved']);
        }
        cot_redirect(cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'i18n','tree'=>$treeId], '', true));
    }

    // Генерация полей языков
    if ($i18nActive && !empty($activeLangs)) {
        foreach ($activeLangs as $lang) {
            if ($lang === $defaultLang) continue;
            $t->assign([
                'LANG_CODE'   => htmlspecialchars($lang),
                'TITLE_VALUE' => htmlspecialchars(treecatspage_id_i18n_load($treeId, 'tree_title', $lang) ?? ''),
                'DESC_VALUE'  => htmlspecialchars(treecatspage_id_i18n_load($treeId, 'tree_description', $lang) ?? ''),
            ]);
            $t->parse('MAIN.I18N_LANG_FIELDS');
        }
    }

    $t->assign([
        'TREE_ID'       => $treeId,
        'TREE_TITLE'    => htmlspecialchars($tree['tree_title']),
        'TREE_DESC'     => htmlspecialchars($tree['tree_description']),
        'I18N_ACTIVE'   => $i18nActive ? 1 : 0,
        'I18N_FORM_URL' => cot_url('admin', ['m'=>'other','p'=>'treecatspage_id','tab'=>'i18n','tree'=>$treeId,'a'=>'save_i18n']),
    ]);
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');



=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================

<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=global
[END_COT_EXT]
==================== */

/**
 * Filename: treecatspage_id.global.php
 * Purpose: Global connections — register tables and load functions
 * Path: plugins/treecatspage_id/treecatspage_id.global.php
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

require_once cot_incfile('treecatspage_id', 'plug');


=============================================================
------------ разделитель кода файлов плагина ----------------
=============================================================




