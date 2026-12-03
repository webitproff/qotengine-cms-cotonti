<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=forums.posts.tags
 * Tags=forums.posts.tpl:{FEATURED_PRD_TOPIC_PRODUCTS}
 * [END_COT_EXT]
 */
/**
 * featuredproductstopic.forums.posts.tags.php
 * Выводит блок рекомендуемых товаров в теме форума (шаблон forums.posts.tpl)
 * Поддерживает мультиязычность товаров через плагин i18n4marketpro
 */
/**
 * featuredproductstopic.forums.posts.tags.php - Registration of hooks in the system core to connect the logic of our file to the declared hook or hooks. File for the Plugin Featured Products from Market PRO in Topic of Forums Module
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductstopic.forums.posts.tags.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductstopic
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

// Подключаем глобальные переменные Cotonti
// $db — объект базы данных
// $db_market — таблица товаров (market)
// $db_x — префикс таблиц
// $cfg — конфигурация
// $q — ID текущей темы (topic id)
// $t — основной объект шаблона (XTemplate) страницы
// $structure — массив категорий сайта
// $db_i18n4marketpro_pages, $db_i18n4marketpro_structure — таблицы переводов (если плагин активен)
global $db, $db_market, $db_x, $cfg, $q, $t, $structure, $db_i18n4marketpro_pages, $db_i18n4marketpro_structure;

// Подключаем функции плагина (константы, вспомогательные функции)
require_once cot_incfile('featuredproductstopic', 'plug');

// Получаем ID текущей темы форума
$topic_id = (int)$q;

// Если ID темы некорректен — выходим, ничего не выводим
if ($topic_id <= 0) {
    return;
}

// Определяем текущий язык пользователя (или берём язык по умолчанию из настроек)
$current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang'];

// Максимальное количество товаров для вывода (берём из настроек плагина)
$max_items = (int)($cfg['plugin']['featuredproductstopic']['maxitems_topic_fpft'] ?? 5);
// Минимальное значение — 5, если настройка отсутствует или некорректна
if ($max_items < 1) $max_items = 5;

// Максимальная длина описания товара (в символах)
$desc_len = (int)($cfg['plugin']['featuredproductstopic']['desc_length_topic_fpft'] ?? 160);
// Минимальное значение — 120, если настройка слишком маленькая
if ($desc_len < 40) $desc_len = 120;

// Формируем имя таблицы связей «тема форума → товар»
$table_featured = $db_x . 'featured_prds_topic';

// Запрос: получаем связанные товары
// Соединяем таблицу связей с таблицей товаров
// Условия: тема = $topic_id, товар опубликован (state = 0)
// Сортировка по порядку, заданному администратором
$featured_products = $db->query(
    "SELECT
        fpft.fpft_to_id AS id,
        m.fieldmrkt_title,
        m.fieldmrkt_desc,
        m.fieldmrkt_text,
        m.fieldmrkt_cat,
        m.fieldmrkt_alias
     FROM $table_featured fpft
     INNER JOIN $db_market m ON m.fieldmrkt_id = fpft.fpft_to_id
     WHERE fpft.fpft_from_id = ?
       AND m.fieldmrkt_state = 0
     ORDER BY fpft.fpft_order ASC
     LIMIT ?",
    [$topic_id, $max_items]
)->fetchAll(PDO::FETCH_ASSOC);

// Если ничего не нашли — выходим, блок не выводим
if (empty($featured_products)) {
    return;
}

// --- Подготовка шаблона ---

// Коды для поиска шаблона: featuredproductstopic.topic.products.tpl
$tpl_code = 'featuredproductstopic';
$tpl_part = 'topic';
$tpl_subpart = 'products';

// Получаем путь к файлу шаблона
$mskin = cot_tplfile([$tpl_code, $tpl_part, $tpl_subpart], 'plug', true);

// Создаём объект XTemplate для работы с подшаблоном
$tt = new XTemplate($mskin);

// Обрабатываем каждый найденный товар
foreach ($featured_products as $item) {
    // ID товара приводим к целому числу
    $item_id = (int)$item['id'];
    // Устанавливаем флаг (булевый маячок) наличия товаров в массиве (можно использовать в шаблоне для IF)
    $t->assign('FEATURED_PRD_TOPIC_PRODUCTS_TRUE', true);
    // --- Мультиязычность: перевод самого товара ---
    // Если плагин i18n4marketpro активен, язык не дефолтный и ID товара валиден
    if (cot_plugin_active('i18n4marketpro') && $current_locale !== Cot::$cfg['defaultlang'] && $item_id > 0) {
        // Запрашиваем перевод для данного товара
        $translation = $db->query(
            "SELECT ipage_title, ipage_desc, ipage_text
             FROM $db_i18n4marketpro_pages
             WHERE ipage_id = ? AND ipage_locale = ?",
            [$item_id, $current_locale]
        )->fetch(PDO::FETCH_ASSOC);

        // Если перевод найден — заменяем значения
        if ($translation) {
            if (!empty($translation['ipage_title'])) $item['fieldmrkt_title'] = $translation['ipage_title'];
            if (!empty($translation['ipage_desc'])) $item['fieldmrkt_desc'] = $translation['ipage_desc'];
            if (!empty($translation['ipage_text'])) $item['fieldmrkt_text'] = $translation['ipage_text'];
        }
    }

    // Формируем URL товара (через alias, если есть, иначе через ID)
    $url = !empty($item['fieldmrkt_alias'])
        ? cot_url('market', ['c' => $item['fieldmrkt_cat'], 'al' => $item['fieldmrkt_alias']])
        : cot_url('market', ['id' => $item_id]);

    // Готовим описание: сначала desc, если пусто — укороченный text
    $desc = !empty($item['fieldmrkt_desc'])
        ? cot_string_truncate(strip_tags($item['fieldmrkt_desc']), $desc_len, true, false)
        : cot_string_truncate(strip_tags($item['fieldmrkt_text'] ?? ''), $desc_len, true, false);

    // --- Название категории с переводом ---
    $cat_code = $item['fieldmrkt_cat'] ?? '';
    $cat_title = '';

    if (!empty($cat_code)) {
        // Пытаемся взять перевод категории
        if (cot_plugin_active('i18n4marketpro') && $current_locale !== Cot::$cfg['defaultlang']) {
            $cat_translation = $db->query(
                "SELECT istructure_title FROM $db_i18n4marketpro_structure
                 WHERE istructure_code = ? AND istructure_locale = ?",
                [$cat_code, $current_locale]
            )->fetchColumn();

            if ($cat_translation) {
                $cat_title = htmlspecialchars($cat_translation, ENT_QUOTES, 'UTF-8');
            }
        }

        // Если перевода нет — берём название из структуры
        if (empty($cat_title)) {
            $cat_title = !empty($structure['market'][$cat_code]['title'])
                ? htmlspecialchars($structure['market'][$cat_code]['title'], ENT_QUOTES, 'UTF-8')
                : htmlspecialchars($cat_code, ENT_QUOTES, 'UTF-8');
        }
    }

    // Получаем главное изображение товара (функция плагина)
    $main_image = get_featured_market_products_in_topic_main_first_image($item_id);

    // Передаём все данные в шаблон для текущей строки
    $tt->assign([
        'FEATURED_PRD_TOPIC_ROW_URL'             => htmlspecialchars($url, ENT_QUOTES, 'UTF-8'),
        'FEATURED_PRD_TOPIC_ROW_TITLE'           => htmlspecialchars($item['fieldmrkt_title'] ?? '', ENT_QUOTES, 'UTF-8'),
        'FEATURED_PRD_TOPIC_ROW_DESC'            => htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'),
        'FEATURED_PRD_TOPIC_ROW_TEXT'            => htmlspecialchars(cot_string_truncate(strip_tags($item['fieldmrkt_text'] ?? ''), $desc_len), ENT_QUOTES, 'UTF-8'),
        'FEATURED_PRD_TOPIC_ROW_CAT_TITLE'       => $cat_title,
        'FEATURED_PRD_TOPIC_ROW_CAT_URL'         => cot_url('market', ['c' => $cat_code]),
        'FEATURED_PRD_TOPIC_ROW_LINK_MAIN_IMAGE' => htmlspecialchars($main_image, ENT_QUOTES, 'UTF-8'),
    ]);

    // Парсим одну строку товара
    $tt->parse('MAIN.FEATURED_PRD_TOPIC_ROW');
}

// Парсим весь блок шаблона
$tt->parse('MAIN');

// Передаём готовый HTML в основной шаблон forums.posts.tpl
$t->assign('FEATURED_PRD_TOPIC_PRODUCTS', $tt->text('MAIN'));