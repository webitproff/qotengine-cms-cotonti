<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * Table of Contents Page plugin - admin panel
 *
 * Filename: toc_page.admin.php
 * Purpose:  Главный интерфейс администрирования плагина (хук `tools`,
 *           admin.php?m=other&p=toc_page). Вкладки:
 *             1. trees        - список деревьев, создание, переименование, удаление;
 *             2. edit         - элементы дерева, добавление, удаление (рекурсивно);
 *             3. edit_element - редактирование одного элемента;
 *             4. i18n         - переводы заголовков и URL (при включённой мультиязычности);
 *             5. search       - поиск элементов по названию с фильтром по типу и дереву.
 *           Действия задаются GET-параметром `a`.
 * Path:     plugins/toc_page/toc_page.admin.php
 *
 * Table of Contents Page plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Source and updates   https://github.com/webitproff/toc_page-cotonti
 * ReadMeMore:          https://abuyfile.com/ru/market/cotonti/plugs/toc-page-cotonti
 * Support:             https://abuyfile.com/ru/forums/cotonti/custom/plugs
 * Cotonti CMF:         https://github.com/Cotonti/Cotonti
 *
 * Date: Nov 26, 2026
 *
 * @package toc_page
 * @version 1.5.2
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('toc_page', 'plug');
require_once cot_incfile('forms');

$tab = cot_import('tab', 'G', 'ALP') ?: 'trees';
$treeId = (int)cot_import('tree', 'G', 'INT');
$a = cot_import('a', 'G', 'ALP');

// Инициализация мультиязычности
$i18nActive = toc_page_i18n_enabled();
$activeLangs = $i18nActive ? toc_page_get_active_langs() : [];
$defaultLang = toc_page_get_default_lang();

// Пагинация
$perPage = (int)(Cot::$cfg['plugin']['toc_page']['perpage'] ?? 20);
if ($perPage < 1) {
    $perPage = 20;
}

$allowedTypes = ['category', 'page', 'custom'];

// Список деревьев для селектора (вкладки «Редактирование дерева» и «Переводы»).
// Дерево по умолчанию не подставляется: выбор делает пользователь.
$treesList = [];
if ($tab == 'edit' || $tab == 'i18n') {
    $treesList = Cot::$db->query(
        "SELECT tree_id, tree_title FROM " . Cot::$db->toc_page_trees . " ORDER BY tree_id ASC"
    )->fetchAll();
}

$t = new XTemplate(cot_tplfile('toc_page.admin', 'plug', true));

$t->assign([
    'TAB_TREES_ACTIVE'   => $tab == 'trees' ? 'active' : '',
    'TAB_EDIT_ACTIVE'    => $tab == 'edit' ? 'active' : '',
    'TAB_I18N_ACTIVE'    => $tab == 'i18n' ? 'active' : '',
    'TAB_ELEMENT_ACTIVE' => $tab == 'edit_element' ? 'active' : '',
    'TAB_SEARCH_ACTIVE'  => $tab == 'search' ? 'active' : '',
    'TAB_SEARCH_LABEL'   => Cot::$L['toc_page_tab_search'] ?? (Cot::$lang === 'ru' ? 'Поиск элементов' : 'Search items'),
    'URL_SEARCH'         => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'search']),
    'URL_TREES'          => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees']),
    'URL_EDIT'           => cot_url('admin', array_merge(['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit'], $treeId > 0 ? ['tree' => $treeId] : [])),
    'URL_I18N'           => cot_url('admin', array_merge(['m' => 'other', 'p' => 'toc_page', 'tab' => 'i18n'], $treeId > 0 ? ['tree' => $treeId] : [])),
    'URL_EDIT_ELEMENT'   => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit_element']),
]);

// Селектор дерева (только вкладки edit / i18n)
$tocTr = static function (string $key, string $ru, string $en): string {
    return Cot::$L[$key] ?? (Cot::$lang === 'ru' ? $ru : $en);
};
$t->assign([
    'SHOW_EDIT' => ($tab == 'edit' && $treeId > 0) ? 1 : 0,
    'SHOW_I18N' => ($tab == 'i18n' && $treeId > 0) ? 1 : 0,
    'TREE_PICKER' => ($tab == 'edit' || $tab == 'i18n') ? 1 : 0,
]);
if ($tab == 'edit' || $tab == 'i18n') {
    $pickOpts = '<option value=""' . ($treeId <= 0 ? ' selected' : '') . '>- ' . htmlspecialchars($tocTr('toc_page_select_tree', 'Выберите дерево', 'Select a tree')) . ' -</option>';
    foreach ($treesList as $trRow) {
        $pickUrl = cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => $tab, 'tree' => (int)$trRow['tree_id']]);
        $pickOpts .= '<option value="' . $pickUrl . '"' . ((int)$trRow['tree_id'] === $treeId ? ' selected' : '') . '>'
            . '#' . (int)$trRow['tree_id'] . ' - ' . htmlspecialchars((string)$trRow['tree_title']) . '</option>';
    }
    $t->assign([
        'TREE_PICKER_LABEL'   => $tocTr('toc_page_select_tree', 'Выберите дерево', 'Select a tree'),
        'TREE_PICKER_OPTIONS' => $pickOpts,
        'TREE_PICKER_HINT'    => $treesList
            ? ($treeId > 0 ? '' : $tocTr('toc_page_select_tree_hint', 'Выберите дерево в списке, чтобы редактировать его элементы.', 'Choose a tree in the list to edit its items.'))
            : $tocTr('toc_page_no_trees', 'Деревьев пока нет. Создайте дерево на вкладке «Деревья».', 'There are no trees yet. Create one on the "Trees" tab.'),
    ]);
}

/**
 * Подпись и описание ссылки элемента для таблиц админки
 */
$tocPageTitles = [];
$tocPageUrls = [];

/**
 * Одним запросом подгружает названия страниц для набора элементов (убирает запрос на каждую строку)
 */
$tocPreloadPages = function (array $items) use (&$tocPageTitles, &$tocPageUrls) {
    $ids = [];
    foreach ($items as $it) {
        if (($it['item_type'] ?? '') === 'page') {
            $pid = (int)$it['item_ref'];
            if ($pid > 0 && !array_key_exists($pid, $tocPageTitles)) {
                $ids[$pid] = $pid;
            }
        }
    }
    if (!$ids) {
        return;
    }
    foreach ($ids as $pid) {
        $tocPageTitles[$pid] = null;
    }
    $rows = Cot::$db->query(
        "SELECT page_id, page_title, page_cat, page_alias FROM " . Cot::$db->pages . " WHERE page_id IN (" . implode(',', array_fill(0, count($ids), '?')) . ")",
        array_values($ids)
    )->fetchAll();
    foreach ($rows as $r) {
        $tocPageTitles[(int)$r['page_id']] = (string)$r['page_title'];
        // Ссылка на страницу на сайте (штатная функция модуля Page)
        $tocPageUrls[(int)$r['page_id']] = (string)cot_page_url($r);
    }
};

$tocRefInfo = function (array $item) use (&$tocPageTitles, $tocPreloadPages) {
    if ($item['item_type'] == 'category') {
        $catCode = $item['item_ref'];
        return isset(Cot::$structure['page'][$catCode])
            ? htmlspecialchars(Cot::$structure['page'][$catCode]['title'])
            : Cot::$L['toc_page_category_not_found'];
    }
    if ($item['item_type'] == 'page') {
        $pid = (int)$item['item_ref'];
        if (!array_key_exists($pid, $tocPageTitles)) {
            $tocPreloadPages([$item]);
        }
        return ($tocPageTitles[$pid] ?? null) !== null
            ? htmlspecialchars($tocPageTitles[$pid])
            : Cot::$L['toc_page_page_not_found'];
    }
    return htmlspecialchars($item['item_url']);
};

/**
 * URL страницы на сайте для элемента типа «Страница» (пустая строка для других типов
 * и для несуществующих страниц)
 */
$tocRefPageUrl = function (array $item) use (&$tocPageUrls, $tocPreloadPages) {
    if (($item['item_type'] ?? '') !== 'page') {
        return '';
    }
    $pid = (int)$item['item_ref'];
    if ($pid <= 0) {
        return '';
    }
    if (!array_key_exists($pid, $tocPageUrls)) {
        $tocPreloadPages([$item]);
    }
    return $tocPageUrls[$pid] ?? '';
};

/**
 * Select2-поле выбора страницы (HTML) + подключение скриптов
 */
$tocPageSelect2 = function ($currentRef, $currentPageIdForAjax) {
    Resources::linkFileFooter(Resources::SELECT2);
    $ajaxUrl = cot_url('plug', [
        'r'               => 'toc_page',
        'ajax'            => 'search',
        'current_page_id' => (int)$currentPageIdForAjax,
    ], '', true);
    $placeholder = addslashes(Cot::$L['toc_page_selectpage'] ?? 'Начните вводить название страницы...');

    $html = '<div class="customrelated-row mb-3">';
    $html .= '<input type="hidden" name="item_ref_page" class="toc-page-id" value="' . htmlspecialchars((string)$currentRef) . '" />';
    $html .= '<select class="toc-page-select" data-placeholder="' . htmlspecialchars($placeholder) . '"></select>';
    $html .= '</div>';

    $js = <<<JS
document.addEventListener('DOMContentLoaded', function () {
    $('.toc-page-select').each(function () {
        if (this.dataset.inited) return;
        this.dataset.inited = true;
        const \$select = $(this);
        \$select.select2({
            ajax: {
                url: '{$ajaxUrl}',
                dataType: 'json',
                delay: 300,
                data: params => ({ q: params.term || '' }),
                processResults: data => ({ results: data.results || [] }),
                cache: true
            },
            minimumInputLength: 2,
            width: '100%',
            placeholder: '{$placeholder}',
            allowClear: true
        });
        \$select.on('change', function () {
            \$select.closest('.customrelated-row').find('.toc-page-id').val(\$select.val() || '');
        });
    });
});
JS;
    Resources::embedFooter($js);

    return $html;
};

/* ========== Вкладка: Деревья ========== */
if ($tab == 'trees') {
    // Обновление названия и описания дерева
    if ($a == 'update_tree' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $newTitle = cot_import('edit_tree_title', 'P', 'TXT', 255);
        $newDesc  = cot_import('edit_tree_desc', 'P', 'TXT');
        if ($treeId > 0 && !empty($newTitle)) {
            Cot::$db->update(
                Cot::$db->toc_page_trees,
                [
                    'tree_title'       => $newTitle,
                    'tree_description' => (string)$newDesc,
                    'tree_updated'     => time(),
                ],
                'tree_id = ?',
                [$treeId]
            );
            cot_message(Cot::$L['toc_page_msg_tree_updated']);
        }
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees'], '', true));
    }

    // Форма редактирования дерева
    if ($a == 'edit_tree' && $treeId > 0) {
        $treeToEdit = Cot::$db->query(
            "SELECT * FROM " . Cot::$db->toc_page_trees . " WHERE tree_id = ?",
            [$treeId]
        )->fetch();
        if ($treeToEdit) {
            $t->assign([
                'EDIT_TREE_ID'       => $treeToEdit['tree_id'],
                'EDIT_TREE_TITLE'    => cot_inputbox('text', 'edit_tree_title', htmlspecialchars($treeToEdit['tree_title']), 'class="form-control"'),
                'EDIT_TREE_DESC'     => cot_inputbox('text', 'edit_tree_desc', htmlspecialchars((string)$treeToEdit['tree_description']), 'class="form-control"'),
                'EDIT_TREE_FORM_URL' => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees', 'a' => 'update_tree', 'tree' => $treeToEdit['tree_id']]),
            ]);
            $t->parse('MAIN.EDIT_TREE_FORM');
        }
    }

    // Добавление нового дерева
    if ($a == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = cot_import('tree_title', 'P', 'TXT', 255);
        $desc  = cot_import('tree_desc', 'P', 'TXT');
        if (!empty($title)) {
            Cot::$db->insert(Cot::$db->toc_page_trees, [
                'tree_title'       => $title,
                'tree_description' => (string)$desc,
                'tree_created'     => time(),
                'tree_updated'     => time(),
            ]);
            cot_message(Cot::$L['toc_page_msg_tree_created']);
            cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees'], '', true));
        }
    }

    // Удаление дерева (элементы и переводы тоже)
    if ($a == 'delete' && $treeId > 0) {
        $itemIds = Cot::$db->query(
            "SELECT item_id FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ?",
            [$treeId]
        )->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($itemIds)) {
            $placeholders = implode(',', array_fill(0, count($itemIds), '?'));
            Cot::$db->delete(Cot::$db->toc_page_i18n, "item_id IN ($placeholders)", $itemIds);
        }

        Cot::$db->delete(Cot::$db->toc_page_items, 'tree_id = ?', [$treeId]);
        Cot::$db->delete(Cot::$db->toc_page_trees, 'tree_id = ?', [$treeId]);

        cot_message(Cot::$L['toc_page_msg_tree_deleted']);
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees'], '', true));
    }

    $trees = Cot::$db->query("SELECT * FROM " . Cot::$db->toc_page_trees . " ORDER BY tree_id")->fetchAll();
    foreach ($trees as $tree) {
        $t->assign([
            'TREE_ID'         => $tree['tree_id'],
            'TREE_TITLE'      => htmlspecialchars($tree['tree_title']),
            'TREE_DESC'       => htmlspecialchars((string)$tree['tree_description']),
            'TREE_CODE'       => htmlspecialchars(
                "<!-- IF {PHP|cot_plugin_active('toc_page')} -->\n"
                . "{PHP|cot_toc_page_render(" . $tree['tree_id'] . ", 'toc_page.tree')}\n"
                . "<!-- ENDIF -->"
            ),
            'TREE_EDIT_URL'   => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $tree['tree_id']]),
            'TREE_RENAME_URL' => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees', 'a' => 'edit_tree', 'tree' => $tree['tree_id']]),
            'TREE_DELETE_URL' => cot_confirm_url(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees', 'a' => 'delete', 'tree' => $tree['tree_id']])),
        ]);
        $t->parse('MAIN.TREES_ROW');
    }

    $t->assign([
        'ADD_TREE_FORM_URL' => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees', 'a' => 'add']),
        'ADD_TREE_TITLE'    => cot_inputbox('text', 'tree_title', '', 'class="form-control"'),
        'ADD_TREE_DESC'     => cot_inputbox('text', 'tree_desc', '', 'class="form-control"'),
    ]);
}

/* ========== Вкладка: Редактирование дерева ========== */
if ($tab == 'edit' && $treeId > 0) {
    $tree = Cot::$db->query("SELECT * FROM " . Cot::$db->toc_page_trees . " WHERE tree_id = ?", [$treeId])->fetch();
    if (!$tree) {
        cot_die_message(404);
    }

    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);

    // Удаление пункта (рекурсивно вместе с потомками и переводами)
    if ($a == 'delete_item') {
        $itemId = (int)cot_import('item_id', 'G', 'INT');
        if ($itemId > 0) {
            $idsToDelete = [];
            $queue = [$itemId];
            while (!empty($queue)) {
                $currentId = array_shift($queue);
                if (in_array($currentId, $idsToDelete, true)) {
                    continue; // защита от циклов
                }
                $idsToDelete[] = $currentId;
                $childIds = Cot::$db->query(
                    "SELECT item_id FROM " . Cot::$db->toc_page_items . " WHERE parent_id = ? AND tree_id = ?",
                    [$currentId, $treeId]
                )->fetchAll(PDO::FETCH_COLUMN);
                foreach ($childIds as $childId) {
                    $queue[] = (int)$childId;
                }
            }
            $placeholders = implode(',', array_fill(0, count($idsToDelete), '?'));
            Cot::$db->delete(Cot::$db->toc_page_i18n, "item_id IN ($placeholders)", $idsToDelete);
            Cot::$db->delete(Cot::$db->toc_page_items, "item_id IN ($placeholders)", $idsToDelete);

            cot_message(Cot::$L['toc_page_msg_item_deleted']);
            cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId, 'd' => 0], '', true));
        }
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Сохранение изменений элементов
        if ($a == 'save') {
            $items = cot_import('items', 'P', 'ARR');
            if (is_array($items)) {
                foreach ($items as $itemId => $data) {
                    $itemId = (int)$itemId;
                    if ($itemId <= 0) {
                        continue;
                    }
                    $parentId = isset($data['parent_id']) ? (int)$data['parent_id'] : 0;
                    if ($parentId === $itemId) {
                        $parentId = 0; // элемент не может быть родителем самого себя
                    }
                    Cot::$db->update(
                        Cot::$db->toc_page_items,
                        [
                            'parent_id'    => $parentId,
                            'item_sort'    => isset($data['sort']) ? max(0, (int)$data['sort']) : 0,
                            'item_title'   => isset($data['title']) ? trim($data['title']) : '',
                            'item_enabled' => isset($data['enabled']) ? 1 : 0,
                        ],
                        'item_id = ? AND tree_id = ?',
                        [$itemId, $treeId]
                    );
                }
                cot_message(Cot::$L['toc_page_msg_items_saved']);
                cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId, 'd' => $durl], '', true));
            }
        }

        // Добавление нового элемента
        if ($a == 'add_item') {
            $type = cot_import('item_type', 'P', 'ALP');
            if (!in_array($type, $allowedTypes, true)) {
                $type = 'custom';
            }
            $ref = '';
            if ($type == 'category') {
                $ref = (string)cot_import('item_ref_cat', 'P', 'TXT', 255);
            } elseif ($type == 'page') {
                $ref = (string)(int)cot_import('item_ref_page', 'P', 'INT');
            }
            $title = (string)cot_import('item_title', 'P', 'TXT', 255);
            $url = (string)cot_import('item_url', 'P', 'TXT', 255);
            $parentId = (int)cot_import('parent_id', 'P', 'INT');

            $maxSort = Cot::$db->query(
                "SELECT MAX(item_sort) FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ? AND parent_id = ?",
                [$treeId, $parentId]
            )->fetchColumn();
            $newSort = ($maxSort !== false && $maxSort !== null) ? (int)$maxSort + 1 : 0;

            Cot::$db->insert(Cot::$db->toc_page_items, [
                'tree_id'      => $treeId,
                'parent_id'    => $parentId,
                'item_type'    => $type,
                'item_ref'     => $ref,
                'item_title'   => $title,
                'item_url'     => $url,
                'item_sort'    => $newSort,
                'item_enabled' => 1,
            ]);
            cot_message(Cot::$L['toc_page_msg_item_added']);
            cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId, 'd' => 0], '', true));
        }
    }

    $totalItems = (int)Cot::$db->query(
        "SELECT COUNT(*) FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ?",
        [$treeId]
    )->fetchColumn();

    // Для выпадающих списков родителей нужны только id и название
    $allTreeItems = Cot::$db->query(
        "SELECT item_id, item_title FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ? ORDER BY parent_id, item_sort, item_id",
        [$treeId]
    )->fetchAll();

    // Полные данные только для элементов текущей страницы (тот же порядок, что и выше)
    $allItems = Cot::$db->query(
        "SELECT * FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ? ORDER BY parent_id, item_sort, item_id LIMIT " . (int)$d . ", " . (int)$perPage,
        [$treeId]
    )->fetchAll();
    $tocPreloadPages($allItems);

    if (!empty($allItems)) {
        foreach ($allItems as $item) {
            $parentOptions = '<option value="0"' . ($item['parent_id'] == 0 ? ' selected' : '') . '>' . Cot::$L['toc_page_top_level'] . '</option>';
            foreach ($allTreeItems as $optItem) {
                if ($optItem['item_id'] == $item['item_id']) {
                    continue;
                }
                $selected = ($optItem['item_id'] == $item['parent_id']) ? ' selected' : '';
                $parentOptions .= '<option value="' . $optItem['item_id'] . '"' . $selected . '>' . htmlspecialchars($optItem['item_title']) . '</option>';
            }

            $t->assign([
                'ITEM_ID'              => $item['item_id'],
                'ITEM_LEVEL'           => 0,
                'ITEM_TYPE'            => $item['item_type'],
                'ITEM_REF_INFO'        => $tocRefInfo($item),
                'ITEM_REF_PAGE_URL'    => $tocRefPageUrl($item),
                'ITEM_TITLE_VALUE'     => htmlspecialchars($item['item_title']),
                'ITEM_PARENT_SELECT'   => $parentOptions,
                'ITEM_SORT'            => $item['item_sort'],
                'ITEM_ENABLED_CHECKED' => $item['item_enabled'] ? 'checked="checked"' : '',
                'ITEM_DELETE_URL'      => cot_confirm_url(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId, 'a' => 'delete_item', 'item_id' => $item['item_id']])),
                'ITEM_EDIT_URL'        => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit_element', 'item' => $item['item_id'], 'd' => $durl]),
            ]);
            $t->parse('MAIN.EDIT_ITEM');
        }
    } else {
        $t->parse('MAIN.EDIT_EMPTY');
    }

    // Данные для форм добавления
    $categories = [];
    if (!empty(Cot::$structure['page'])) {
        foreach (Cot::$structure['page'] as $code => $cat) {
            $categories[$code] = $cat['title'];
        }
    }

    $parentOptions = '<option value="0">' . Cot::$L['toc_page_top_level'] . '</option>';
    foreach ($allTreeItems as $item) {
        $parentOptions .= '<option value="' . $item['item_id'] . '">' . htmlspecialchars($item['item_title']) . '</option>';
    }

    $select2Active = !empty(Cot::$cfg['plugin']['toc_page']['toc_page_select2_use']);
    $pageSelectHtml = '';
    $pageSelectOld = '';
    if ($select2Active) {
        $pageSelectHtml = $tocPageSelect2('', 0);
    } else {
        $pages = Cot::$db->query(
            "SELECT page_id, page_title FROM " . Cot::$db->pages . " WHERE page_state = 0 ORDER BY page_title"
        )->fetchAll();
        $pageSelectOld = cot_selectbox('', 'item_ref_page', array_column($pages, 'page_id'), array_column($pages, 'page_title'), false);
    }

    $pagenav = cot_pagenav('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId], $d, $totalItems, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));

    $t->assign([
        'TREE_ID'           => $treeId,
        'TREE_TITLE'        => htmlspecialchars($tree['tree_title']),
        'SAVE_FORM_URL'     => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId, 'a' => 'save', 'd' => $durl]),
        'ADD_ITEM_FORM_URL' => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId, 'a' => 'add_item', 'd' => $durl]),
        'ADD_CAT_SELECT'    => cot_selectbox('', 'item_ref_cat', array_keys($categories), array_values($categories), false),
        'ADD_PAGE_SELECT'   => $pageSelectOld,
        'ADD_PAGE_SELECT2'  => $pageSelectHtml,
        'ADD_PARENT_SELECT' => $parentOptions,
    ]);
}

/* ========== Вкладка: Поиск элементов ========== */
if ($tab == 'search') {
    $tocT = static function (string $key, string $ru, string $en): string {
        return Cot::$L[$key] ?? (Cot::$lang === 'ru' ? $ru : $en);
    };

    // POST формы поиска -> GET-адрес с параметрами (результаты можно сохранить в закладки)
    if ($a == 'find' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $fq = trim((string)cot_import('q', 'P', 'TXT', 255));
        $ft = (string)cot_import('ftype', 'P', 'ALP');
        $fs = (int)cot_import('stree', 'P', 'INT');
        $go = ['m' => 'other', 'p' => 'toc_page', 'tab' => 'search'];
        if ($fq !== '') {
            $go['q'] = $fq;
        }
        if (in_array($ft, $allowedTypes, true)) {
            $go['ftype'] = $ft;
        }
        if ($fs > 0) {
            $go['stree'] = $fs;
        }
        cot_redirect(cot_url('admin', $go, '', true));
    }

    $sq = trim((string)cot_import('q', 'G', 'TXT', 255));
    $sType = (string)cot_import('ftype', 'G', 'ALP');
    if (!in_array($sType, $allowedTypes, true)) {
        $sType = '';
    }
    $sTree = (int)cot_import('stree', 'G', 'INT');
    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);
    $d = max(0, (int)$d);

    $where = [];
    $params = [];
    if ($sq !== '') {
        // экранируем служебные символы LIKE (escape-символ '|')
        $where[] = "i.item_title LIKE ? ESCAPE '|'";
        $params[] = '%' . str_replace(['|', '%', '_'], ['||', '|%', '|_'], $sq) . '%';
    }
    if ($sType !== '') {
        $where[] = 'i.item_type = ?';
        $params[] = $sType;
    }
    if ($sTree > 0) {
        $where[] = 'i.tree_id = ?';
        $params[] = $sTree;
    }
    $whereSql = $where ? (' WHERE ' . implode(' AND ', $where)) : '';

    $totalItems = (int)Cot::$db->query(
        "SELECT COUNT(*) FROM " . Cot::$db->toc_page_items . " AS i" . $whereSql,
        $params
    )->fetchColumn();

    $rows = Cot::$db->query(
        "SELECT i.*, tr.tree_title, par.item_title AS parent_title"
        . " FROM " . Cot::$db->toc_page_items . " AS i"
        . " LEFT JOIN " . Cot::$db->toc_page_trees . " AS tr ON tr.tree_id = i.tree_id"
        . " LEFT JOIN " . Cot::$db->toc_page_items . " AS par ON par.item_id = i.parent_id"
        . $whereSql
        . " ORDER BY i.tree_id ASC, i.item_title ASC, i.item_id ASC"
        . " LIMIT " . $d . ", " . $perPage,
        $params
    )->fetchAll();

    $searchParams = [];
    if ($sq !== '') {
        $searchParams['q'] = $sq;
    }
    if ($sType !== '') {
        $searchParams['ftype'] = $sType;
    }
    if ($sTree > 0) {
        $searchParams['stree'] = $sTree;
    }

    $tocPreloadPages($rows);
    foreach ($rows as $row) {
        $t->assign([
            'SEARCH_ITEM_ID'      => (int)$row['item_id'],
            'SEARCH_ITEM_TYPE'    => htmlspecialchars((string)(Cot::$L['toc_page_type_' . $row['item_type']] ?? $row['item_type'])),
            'SEARCH_ITEM_TITLE'   => htmlspecialchars((string)$row['item_title']),
            'SEARCH_ITEM_REF'     => $tocRefInfo($row),
            'SEARCH_ITEM_REF_PAGE_URL' => $tocRefPageUrl($row),
            'SEARCH_ITEM_TREE'    => htmlspecialchars((string)($row['tree_title'] ?? '')),
            'SEARCH_ITEM_TREE_URL' => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => (int)$row['tree_id']]),
            'SEARCH_ITEM_PARENT'  => (int)$row['parent_id'] > 0 ? htmlspecialchars((string)($row['parent_title'] ?? '')) : '',
            'SEARCH_ITEM_ENABLED' => $row['item_enabled'] ? $tocT('toc_page_on', 'Да', 'Yes') : $tocT('toc_page_off', 'Нет', 'No'),
            'SEARCH_ITEM_EDIT_URL' => cot_url('admin', array_merge(
                ['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit_element', 'item' => (int)$row['item_id'], 'from' => 'search'],
                $searchParams,
                ($durl > 0) ? ['d' => $durl] : []
            )),
			'SEARCH_L_EDIT'      => $tocT('toc_page_edit', 'Редактировать', 'Edit'),
        ]);
        $t->parse('MAIN.SEARCH_ROW');
    }
    if (!$rows) {
        $t->parse('MAIN.SEARCH_EMPTY');
    }

    $typeOpts = '<option value="">' . htmlspecialchars($tocT('toc_page_search_any_type', 'Все типы', 'All types')) . '</option>';
    foreach ($allowedTypes as $tp) {
        $typeOpts .= '<option value="' . $tp . '"' . ($sType === $tp ? ' selected' : '') . '>'
            . htmlspecialchars((string)(Cot::$L['toc_page_type_' . $tp] ?? $tp)) . '</option>';
    }
    $treeOpts = '<option value="0">' . htmlspecialchars($tocT('toc_page_search_any_tree', 'Все деревья', 'All trees')) . '</option>';
    foreach (Cot::$db->query("SELECT tree_id, tree_title FROM " . Cot::$db->toc_page_trees . " ORDER BY tree_id ASC")->fetchAll() as $tr) {
        $treeOpts .= '<option value="' . (int)$tr['tree_id'] . '"' . ($sTree === (int)$tr['tree_id'] ? ' selected' : '') . '>'
            . htmlspecialchars((string)$tr['tree_title']) . '</option>';
    }

    $pagenav = cot_pagenav('admin', array_merge(['m' => 'other', 'p' => 'toc_page', 'tab' => 'search'], $searchParams), $d, $totalItems, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));

    $t->assign([
        'SEARCH_FORM_URL'    => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'search', 'a' => 'find']),
        'SEARCH_RESET_URL'   => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'search']),
        'SEARCH_Q'           => htmlspecialchars($sq),
        'SEARCH_TYPE_SELECT' => $typeOpts,
        'SEARCH_TREE_SELECT' => $treeOpts,
        'SEARCH_TOTAL'       => $totalItems,
        'SEARCH_TITLE'       => $tocT('toc_page_tab_search', 'Поиск элементов', 'Search items'),
        'SEARCH_L_Q'         => $tocT('toc_page_search_query', 'Название содержит', 'Title contains'),
        'SEARCH_L_TYPE'      => $tocT('toc_page_item_type', 'Тип', 'Type'),
        'SEARCH_L_TREE'      => $tocT('toc_page_search_tree', 'Дерево', 'Tree'),
        'SEARCH_L_BTN'       => $tocT('toc_page_search_btn', 'Найти', 'Search'),
        'SEARCH_L_RESET'     => $tocT('toc_page_search_reset', 'Сбросить', 'Reset'),
        'SEARCH_L_FOUND'     => $tocT('toc_page_search_found', 'Найдено', 'Found'),
        'SEARCH_L_TITLE'     => $tocT('toc_page_item_title', 'Название', 'Title'),
        'SEARCH_L_REF'       => $tocT('toc_page_item_ref', 'Ссылка на', 'Refers to'),
        'SEARCH_L_PARENT'    => $tocT('toc_page_item_parent', 'Родитель', 'Parent'),
        'SEARCH_L_ENABLED'   => $tocT('toc_page_item_enabled', 'Вкл.', 'On'),
        'SEARCH_L_EMPTY'     => $tocT('toc_page_search_empty', 'Ничего не найдено', 'Nothing found'),
    ]);

}

/* ========== Вкладка: Редактирование элемента ========== */
if ($tab == 'edit_element') {
    $itemId = (int)cot_import('item', 'G', 'INT');
    if ($itemId <= 0) {
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'trees'], '', true));
    }

    $item = Cot::$db->query(
        "SELECT * FROM " . Cot::$db->toc_page_items . " WHERE item_id = ?",
        [$itemId]
    )->fetch();
    if (!$item) {
        cot_die_message(404);
    }

    $treeId = (int)$item['tree_id'];
    $tree = Cot::$db->query("SELECT * FROM " . Cot::$db->toc_page_trees . " WHERE tree_id = ?", [$treeId])->fetch();

    // Страница пагинации списка элементов, с которой пришли (для кнопки «Назад»)
    list($pgBack, $dBack, $durlBack) = cot_import_pagenav('d', $perPage);
    $backPageParam = ((int)$durlBack > 0) ? ['d' => $durlBack] : [];

    // Пришли из результатов поиска: сохраняем параметры поиска для кнопки «Назад» и редиректа
    $fromSearch = (string)cot_import('from', 'G', 'ALP') === 'search';
    $backSearchParams = [];
    if ($fromSearch) {
        $bq = trim((string)cot_import('q', 'G', 'TXT', 255));
        $bt = (string)cot_import('ftype', 'G', 'ALP');
        $bs = (int)cot_import('stree', 'G', 'INT');
        if ($bq !== '') {
            $backSearchParams['q'] = $bq;
        }
        if (in_array($bt, $allowedTypes, true)) {
            $backSearchParams['ftype'] = $bt;
        }
        if ($bs > 0) {
            $backSearchParams['stree'] = $bs;
        }
        $backPageParam = array_merge(['from' => 'search'], $backSearchParams, $backPageParam);
    }

    // Сохранение изменений элемента
    if ($a == 'save_element' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $type = cot_import('item_type', 'P', 'ALP');
        if (!in_array($type, $allowedTypes, true)) {
            $type = 'custom';
        }
        $ref = '';
        if ($type == 'category') {
            $ref = (string)cot_import('item_ref_cat', 'P', 'TXT', 255);
        } elseif ($type == 'page') {
            $ref = (string)(int)cot_import('item_ref_page', 'P', 'INT');
        }
        $parentId = (int)cot_import('parent_id', 'P', 'INT');
        if ($parentId === $itemId) {
            $parentId = 0;
        }

        Cot::$db->update(
            Cot::$db->toc_page_items,
            [
                'parent_id'    => $parentId,
                'item_sort'    => max(0, (int)cot_import('item_sort', 'P', 'INT')),
                'item_type'    => $type,
                'item_ref'     => $ref,
                'item_title'   => (string)cot_import('item_title', 'P', 'TXT', 255),
                'item_url'     => (string)cot_import('item_url', 'P', 'TXT', 255),
                'item_enabled' => cot_import('item_enabled', 'P', 'BOL') ? 1 : 0,
            ],
            'item_id = ?',
            [$itemId]
        );

        cot_message(Cot::$L['toc_page_msg_item_saved']);
        cot_redirect(cot_url('admin', array_merge(['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit_element', 'item' => $itemId], $backPageParam), '', true));
    }

    $categories = [];
    if (!empty(Cot::$structure['page'])) {
        foreach (Cot::$structure['page'] as $code => $cat) {
            $categories[$code] = $cat['title'];
        }
    }

    $allItemsForParent = Cot::$db->query(
        "SELECT item_id, item_title FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ? AND item_id != ? ORDER BY parent_id, item_sort, item_id",
        [$treeId, $itemId]
    )->fetchAll();

    $parentOptions = '<option value="0"' . ($item['parent_id'] == 0 ? ' selected' : '') . '>' . Cot::$L['toc_page_top_level'] . '</option>';
    foreach ($allItemsForParent as $optItem) {
        $selected = ($optItem['item_id'] == $item['parent_id']) ? ' selected' : '';
        $parentOptions .= '<option value="' . $optItem['item_id'] . '"' . $selected . '>' . htmlspecialchars($optItem['item_title']) . '</option>';
    }

    $typeOptions = '';
    foreach ($allowedTypes as $tp) {
        $selected = ($item['item_type'] == $tp) ? ' selected' : '';
        $label = Cot::$L['toc_page_type_' . $tp] ?? $tp;
        $typeOptions .= '<option value="' . $tp . '"' . $selected . '>' . $label . '</option>';
    }

    $select2Active = !empty(Cot::$cfg['plugin']['toc_page']['toc_page_select2_use']);
    $pageSelectHtml = '';
    $pageSelectOld = '';
    if ($select2Active) {
        $pageSelectHtml = $tocPageSelect2($item['item_ref'], $item['item_type'] == 'page' ? (int)$item['item_ref'] : 0);
    } else {
        $pages = Cot::$db->query(
            "SELECT page_id, page_title FROM " . Cot::$db->pages . " WHERE page_state = 0 ORDER BY page_title"
        )->fetchAll();
        // chosen-значение - ПЕРВЫЙ аргумент cot_selectbox
        $pageSelectOld = cot_selectbox($item['item_ref'], 'item_ref_page', array_column($pages, 'page_id'), array_column($pages, 'page_title'), false);
    }

    // Что сейчас выбрано в элементе: название и ссылка на объект
    $cur = ['title' => '', 'url' => '', 'status' => ''];
    if ($item['item_type'] == 'category') {
        $catCode = $item['item_ref'];
        if (isset(Cot::$structure['page'][$catCode])) {
            $cur['title'] = Cot::$structure['page'][$catCode]['title'];
            $cur['url'] = cot_url('page', ['c' => $catCode]);
        } else {
            $cur['title'] = (string)$catCode;
            $cur['status'] = Cot::$L['toc_page_category_not_found'] ?? 'Категория не найдена';
        }
    } elseif ($item['item_type'] == 'page') {
        $curPage = Cot::$db->query(
            "SELECT page_id, page_title, page_cat, page_alias, page_state FROM " . Cot::$db->pages . " WHERE page_id = ?",
            [(int)$item['item_ref']]
        )->fetch();
        if ($curPage) {
            $cur['title'] = $curPage['page_title'];
            $cur['url'] = cot_page_url($curPage);
            if ((int)$curPage['page_state'] !== 0) {
                $cur['status'] = Cot::$L['toc_page_page_not_published'] ?? 'Страница не опубликована (в дереве на сайте ссылка выводиться не будет)';
            }
        } else {
            $cur['title'] = '#' . (int)$item['item_ref'];
            $cur['status'] = Cot::$L['toc_page_page_not_found'] ?? 'Страница не найдена';
        }
    }

    // Для категории и страницы собственный URL элемента (если задан) переопределяет ссылку на сайте
    $curOverride = ($item['item_type'] != 'custom' && $item['item_url'] !== '') ? $item['item_url'] : '';

    $t->assign([
        'ELEMENT_CURRENT_HEADING'  => Cot::$L['toc_page_current_value'] ?? 'Текущее значение элемента',
        'ELEMENT_CURRENT_IS_CUSTOM' => $item['item_type'] == 'custom' ? 1 : 0,
        'ELEMENT_CURRENT_TYPE'     => Cot::$L['toc_page_type_' . $item['item_type']] ?? $item['item_type'],
        'ELEMENT_CURRENT_LABEL_TITLE' => Cot::$L['toc_page_current_title'] ?? 'Название',
        'ELEMENT_CURRENT_LABEL_URL'   => Cot::$L['toc_page_current_url'] ?? 'Ссылка',
        'ELEMENT_CURRENT_LABEL_OVERRIDE' => Cot::$L['toc_page_current_override'] ?? 'Собственный URL элемента (переопределяет ссылку на сайте)',
        'ELEMENT_CURRENT_TITLE'    => htmlspecialchars($cur['title']),
        'ELEMENT_CURRENT_URL'      => $cur['url'],
        'ELEMENT_CURRENT_STATUS'   => htmlspecialchars($cur['status']),
        'ELEMENT_CURRENT_OVERRIDE' => htmlspecialchars($curOverride),
        'ELEMENT_CURRENT_CUSTOM_URL' => htmlspecialchars($item['item_type'] == 'custom' ? $item['item_url'] : ''),
    ]);

    $t->assign([
        'ELEMENT_ID'              => $item['item_id'],
        'ELEMENT_TREE_ID'         => $treeId,
        'ELEMENT_TREE_TITLE'      => htmlspecialchars($tree['tree_title']),
        'ELEMENT_TYPE_SELECT'     => $typeOptions,
        'ELEMENT_TITLE_VALUE'     => htmlspecialchars($item['item_title']),
        'ELEMENT_URL_VALUE'       => htmlspecialchars($item['item_url']),
        'ELEMENT_CAT_SELECT'      => cot_selectbox($item['item_ref'], 'item_ref_cat', array_keys($categories), array_values($categories), false),
        'ELEMENT_PAGE_SELECT'     => $pageSelectOld,
        'ELEMENT_PAGE_SELECT2'    => $pageSelectHtml,
        'ELEMENT_PARENT_SELECT'   => $parentOptions,
        'ELEMENT_SORT'            => $item['item_sort'],
        'ELEMENT_ENABLED_CHECKED' => $item['item_enabled'] ? 'checked="checked"' : '',
        'ELEMENT_FORM_URL'        => cot_url('admin', array_merge(['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit_element', 'item' => $itemId, 'a' => 'save_element'], $backPageParam)),
        // Назад: тот же список, та же страница пагинации, прокрутка к строке этого элемента (#item-ID)
        'ELEMENT_BACK_URL'        => $fromSearch
            ? cot_url('admin', array_merge(['m' => 'other', 'p' => 'toc_page', 'tab' => 'search'], $backSearchParams, ((int)$durlBack > 0) ? ['d' => $durlBack] : []), '#item-' . $itemId)
            : cot_url('admin', array_merge(['m' => 'other', 'p' => 'toc_page', 'tab' => 'edit', 'tree' => $treeId], $backPageParam), '#item-' . $itemId),
        'ELEMENT_BACK_LABEL'      => $fromSearch
            ? (Cot::$L['toc_page_back_search'] ?? (Cot::$lang === 'ru' ? 'Назад к результатам поиска' : 'Back to search results'))
            : (Cot::$L['toc_page_back'] ?? 'Назад к списку'),
    ]);

    $t->parse('MAIN.EDIT_ELEMENT_FORM');
}

/* ========== Вкладка: Переводы (i18n) ========== */
if ($tab == 'i18n' && $treeId > 0) {
    $tree = Cot::$db->query("SELECT * FROM " . Cot::$db->toc_page_trees . " WHERE tree_id = ?", [$treeId])->fetch();
    if (!$tree) {
        cot_die_message(404);
    }

    list($pg, $d, $durl) = cot_import_pagenav('d', $perPage);
    $d = (int)$d;

    // Сохранение переводов
    if ($a == 'save_i18n' && $_SERVER['REQUEST_METHOD'] == 'POST') {
        $items = cot_import('items', 'P', 'ARR');
        if (is_array($items)) {
            foreach ($items as $itemId => $fields) {
                $itemId = (int)$itemId;
                if ($itemId <= 0) {
                    continue;
                }

                $exists = Cot::$db->query(
                    "SELECT COUNT(*) FROM " . Cot::$db->toc_page_items . " WHERE item_id = ? AND tree_id = ?",
                    [$itemId, $treeId]
                )->fetchColumn();
                if (!$exists) {
                    continue;
                }

                if ($i18nActive && !empty($activeLangs)) {
                    foreach ($activeLangs as $lang) {
                        if ($lang === $defaultLang) {
                            continue;
                        }
                        $titleVal = isset($fields['title_' . $lang]) ? trim($fields['title_' . $lang]) : '';
                        toc_page_i18n_save($itemId, 'item_title', $lang, $titleVal);
                        $urlVal = isset($fields['url_' . $lang]) ? trim($fields['url_' . $lang]) : '';
                        toc_page_i18n_save($itemId, 'item_url', $lang, $urlVal);
                    }
                }
            }
            cot_message(Cot::$L['toc_page_msg_i18n_saved']);
            cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'i18n', 'tree' => $treeId, 'd' => $durl], '', true));
        }
    }

    $totalItems = (int)Cot::$db->query(
        "SELECT COUNT(*) FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ?",
        [$treeId]
    )->fetchColumn();

    $allItems = Cot::$db->query(
        "SELECT * FROM " . Cot::$db->toc_page_items . " WHERE tree_id = ? ORDER BY parent_id, item_sort, item_id LIMIT " . (int)$d . ", " . (int)$perPage,
        [$treeId]
    )->fetchAll();
    $tocPreloadPages($allItems);

    // Переводы всех дополнительных языков - по одному запросу на язык (а не по 2 на строку)
    $i18nMaps = [];
    if ($i18nActive && !empty($activeLangs)) {
        foreach ($activeLangs as $lang) {
            if ($lang !== $defaultLang) {
                $i18nMaps[$lang] = toc_page_i18n_map($treeId, $lang);
            }
        }
    }

    // Заголовки языков
    if ($i18nActive && !empty($activeLangs)) {
        foreach ($activeLangs as $lang) {
            if ($lang === $defaultLang) {
                continue;
            }
            $t->assign('LANG_CODE', strtoupper($lang));
            $t->parse('MAIN.I18N_LANG_HEADER');
        }
    }

    if (!empty($allItems)) {
        foreach ($allItems as $item) {
            $t->assign([
                'I18N_ITEM_ID'    => $item['item_id'],
                'I18N_ITEM_TYPE'  => $item['item_type'],
                'I18N_ITEM_REF'   => $tocRefInfo($item),
                'I18N_ITEM_REF_PAGE_URL' => $tocRefPageUrl($item),
                'I18N_ITEM_TITLE' => htmlspecialchars($item['item_title']),
            ]);

            if ($i18nActive && !empty($activeLangs)) {
                foreach ($activeLangs as $lang) {
                    if ($lang === $defaultLang) {
                        continue;
                    }
                    $t->assign([
                        'LANG_CODE'   => htmlspecialchars($lang),
                        'TITLE_VALUE' => htmlspecialchars((string)($i18nMaps[$lang][(int)$item['item_id']]['item_title'] ?? '')),
                        'URL_VALUE'   => htmlspecialchars((string)($i18nMaps[$lang][(int)$item['item_id']]['item_url'] ?? '')),
                    ]);
                    $t->parse('MAIN.I18N_ROW.I18N_LANG_FIELDS');
                }
            }

            $t->parse('MAIN.I18N_ROW');
        }
    } else {
        $t->parse('MAIN.I18N_EMPTY');
    }

    $pagenav = cot_pagenav('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'i18n', 'tree' => $treeId], $d, $totalItems, $perPage, 'd');
    $t->assign(cot_generatePaginationTags($pagenav));

    $t->assign([
        'TREE_ID'       => $treeId,
        'TREE_TITLE'    => htmlspecialchars($tree['tree_title']),
        'I18N_ACTIVE'   => $i18nActive ? 1 : 0,
        'I18N_FORM_URL' => cot_url('admin', ['m' => 'other', 'p' => 'toc_page', 'tab' => 'i18n', 'tree' => $treeId, 'a' => 'save_i18n', 'd' => $durl]),
    ]);
}

cot_display_messages($t);
$t->parse('MAIN');
$pluginBody = $t->text('MAIN');
