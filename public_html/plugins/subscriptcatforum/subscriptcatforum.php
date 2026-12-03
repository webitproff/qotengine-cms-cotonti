<?php

/**
 * [BEGIN_COT_EXT]
 * Hooks=standalone
 * [END_COT_EXT]
 */

// Подключаем необходимые файлы и данные
defined('COT_CODE') or die('Wrong URL');

// Получаем все категории форума
$categories = $db->query("SELECT structure_code, structure_id, structure_title, structure_path FROM $db_structure WHERE structure_area = 'forums' ORDER BY structure_path ASC")->fetchAll();

// Формируем массив иерархии
$category_tree = [];
foreach ($categories as $category) {
    $levels = explode('.', trim($category['structure_path'], '.'));
    $depth = count($levels); // Определяем уровень вложенности
    $category['depth'] = $depth;
    $category_tree[] = $category;
}

// Инициализация переменной для выбранных категорий
$selected_categories = [];

// Проверяем, есть ли подписки у пользователя в таблице подписок
if (isset($usr['id'])) {
    // Получаем подписки из таблицы $db_subscriptcatforum для текущего пользователя
    $subscriptcatforum = $db->query("SELECT cat_forum_subs FROM $db_subscriptcatforum WHERE user_id = ?", [$usr['id']])->fetchAll();
    
    // Преобразуем результат в массив кодов категорий
    $selected_categories = array_map(function($row) {
        return $row['cat_forum_subs'];
    }, $subscriptcatforum);
}

// Если форма отправлена и есть выбранные категории
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_categories'])) {
    try {
        // Получаем выбранные категории из POST запроса
        $selected_categories = $_POST['selected_categories'];

        // Сохраняем подписки в таблицу подписок
        $db->query("DELETE FROM $db_subscriptcatforum WHERE user_id = ?", [$usr['id']]);

        if (!empty($selected_categories)) {
            // Добавляем новые подписки
            foreach ($selected_categories as $category_id) {
                $db->query("INSERT INTO {$db_subscriptcatforum} (user_id, cat_forum_subs, created_at) VALUES (?, ?, ?)", 
                    [$usr['id'], $category_id, time()]);
            }
            cot_message("Подписки успешно обновлены!");
        } else {
            cot_message("Подписки удалены, так как не выбраны категории.");
        }
    } catch (Exception $e) {
        cot_error("Ошибка при обновлении подписок: " . $e->getMessage());
    }
}

// Загрузка шаблона
$t = new XTemplate(cot_tplfile('subscriptcatforum', 'plug'));

// Отображаем категории в виде дерева
foreach ($category_tree as $category) {
    $title_parent = '';
    $title_child = '';

    if ($category['depth'] == 1) {
        $title_parent = $category['structure_title']; // Родительская категория
    } else {
        $title_child = str_repeat(' — ', $category['depth'] - 1) . $category['structure_title']; // Дочерняя категория с отступом
    }

    $t->assign([
        'TITLE_PARENT' => $title_parent,
        'TITLE_CHILD' => $title_child,
        'CATEGORY_CODE' => $category['structure_code'],
        'CATEGORY_ID' => $category['structure_id'],
        'IS_SELECTED' => in_array($category['structure_code'], $selected_categories) ? 'checked' : ''
    ]);

    $t->parse('MAIN.CATEGORY');
}

// Вывод сообщений (успех или ошибка)
cot_display_messages($t);

// Генерация и вывод шаблона
$t->text('MAIN');