<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.tags
 * Tags=page.tpl:{FEATURED_PRD_PAGE_PAGES}
 * [END_COT_EXT]
 */
/**
 * featuredproductspage.page.tags.php - Registration of hooks in the system core to connect the logic of our file to the declared hook or hooks. File for the Plugin Featured Products from Market PRO in Page Module
 *
 * featuredproductspage plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductspage.page.tags.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductspage
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
// Этот файл является точкой входа для подключения тегов плагина Featured Products from Market PRO in Page Module в шаблон страницы (page.tpl)
// Регистрируется через хук page.tags и отвечает за генерацию блока {FEATURED_PRD_PAGE_PAGES} в шаблоне
// Основная задача — выводить список специально назначенных, "вручную" заданных, рекомендуемых товаров из модуля market для текущей страницы статьи или новости модуля (pages) 
// Защита от прямого обращения к файлу через браузер — стандартная проверка Cotonti
defined('COT_CODE') or die('Wrong URL');

// Объявляем глобальные объекты базы данных и таблиц, которые будем использовать в этом скрипте
// $db_i18n4marketpro_pages — для поддержки многоязычных переводов страниц (плагин i18n4marketpro)
// $db_i18n4marketpro_structure — для переводов категорий
global $db, $db_market, $db_users, $db_i18n4marketpro_pages, $db_structure, $db_i18n4marketpro_structure, $cfg, $db_x;

// Подключаем основной файл функций и настроек плагина Featured Products from Market PRO in Page Module
require_once cot_incfile('featuredproductspage', 'plug');

// Инициализируем переменные, которые будут хранить основную информацию о текущем товаре
$page_id = 0;
$current_locale = Cot::$usr['lang'] ?? Cot::$cfg['defaultlang']; // Текущий язык пользователя или дефолтный из конфига

// Получаем ID текущей страницы статьи
if (isset($pag) && is_array($pag)) {

    // Приводим page_id к целому числу — это основной идентификатор страницы в базе
    $page_id = isset($pag['page_id']) ? (int)$pag['page_id'] : 0;
}

// Если активен плагин i18n4marketpro и язык не дефолтный — пытаемся подгрузить перевод самого товара
// (это может понадобиться, если где-то дальше используются title/desc/text товара)
if (cot_plugin_active('i18n4marketpro') && $current_locale !== Cot::$cfg['defaultlang'] && $page_id > 0) {
    $translation = $db->query(
        "SELECT ipage_title, ipage_desc, ipage_text
         FROM $db_i18n4marketpro_pages
         WHERE ipage_id = ? AND ipage_locale = ?",
        [$page_id, $current_locale]
    )->fetch(PDO::FETCH_ASSOC);

    if ($translation) {
        if (!empty($translation['ipage_title'])) $item['fieldmrkt_title'] = $translation['ipage_title'];
        if (!empty($translation['ipage_desc']))  $item['fieldmrkt_desc']  = $translation['ipage_desc'];
        if (!empty($translation['ipage_text']))  $item['fieldmrkt_text']  = $translation['ipage_text'];
    }
}

// Формируем имя таблицы связей
$table = $db_x . 'featured_prds_page';

// Читаем из конфига максимальное количество статей и длину описания
$max_page = (int) ($cfg['plugin']['featuredproductspage']['maxitems_page_fpp'] ?? 5);
$desc_len = (int) ($cfg['plugin']['featuredproductspage']['desc_length_page_fpp'] ?? 160);
if ($desc_len < 40) $desc_len = 120;

// Инициализируем массив для связанных статей
$featured_products = [];

// Проверяем наличие категории у текущей страницы, где нужно вывести рекомендуемые товары.
// не тупить, - категория статьи модуля page ($pag['page_cat']) + ($pag['page_id']) если есть - только тогда ищем товары в DB $table и $db_market
if (isset($pag['page_cat']) && !empty($pag['page_cat'])) {
    // Основной запрос: получаем связанные товары через таблицу связей
    // Учитываем только опубликованные страницы (fieldmrkt_state = 0), сортируем по порядку
    $featured_products = $db->query(
        "SELECT
            p.fieldmrkt_id,
            p.fieldmrkt_title,
            p.fieldmrkt_desc,
            p.fieldmrkt_text,
            p.fieldmrkt_cat,
            p.fieldmrkt_alias
         FROM $table fpp
         INNER JOIN $db_market p ON p.fieldmrkt_id = fpp.fpp_to_id
         WHERE fpp.fpp_from_id = ?
           AND p.fieldmrkt_state = 0
         ORDER BY fpp.fpp_order ASC
         LIMIT ?",
        [$page_id, $max_page]
    )->fetchAll();
}

// Присваиваем шаблону имя части и локации расширения
$tpl_ExtCode = 'featuredproductspage';     // Код расширения
$tpl_PartExt = 'page';          // Область (модуль)
$tpl_PartExtSecond = 'products';  // Конкретная локация (статьи или пользовательская сущность)

// Загружаем шаблон featuredproductspage.page.products.tpl
$mskin = cot_tplfile([$tpl_ExtCode, $tpl_PartExt, $tpl_PartExtSecond], 'plug', true);

// Создаём объект XTemplate для вставки в {FEATURED_PRD_PAGE_PAGES}
$tt = new XTemplate($mskin);

// Если статьи найдены — готовим блок
if (!empty($featured_products)) {
    // Устанавливаем флаг (булевый маячок) наличия статей (можно использовать в шаблоне для IF)
    $t->assign('FEATURED_PRD_PAGE_TRUE', true);

    // Проходим по каждой связанной статье
    foreach ($featured_products as $featured_product) {
        $featured_id = (int)($featured_product['fieldmrkt_id'] ?? 0);

        // Если i18n4marketpro активен и язык не дефолтный — подгружаем перевод статьи
        if (cot_plugin_active('i18n4marketpro') && $current_locale !== Cot::$cfg['defaultlang'] && $featured_id > 0) {
            $rel_translation = $db->query(
                "SELECT ipage_title, ipage_desc, ipage_text
                 FROM $db_i18n4marketpro_pages
                 WHERE ipage_id = ? AND ipage_locale = ?",
                [$featured_id, $current_locale]
            )->fetch(PDO::FETCH_ASSOC);

            if ($rel_translation) {
                if (!empty($rel_translation['ipage_title'])) $featured_product['fieldmrkt_title'] = $rel_translation['ipage_title'];
                if (!empty($rel_translation['ipage_desc'])) $featured_product['fieldmrkt_desc']  = $rel_translation['ipage_desc'];
                if (!empty($rel_translation['ipage_text'])) $featured_product['fieldmrkt_text']  = $rel_translation['ipage_text'];
            }
        }

        // Получаем название категории рекомендованной статьи (с учётом перевода)
        $featured_category_code = $featured_product['fieldmrkt_cat'] ?? '';
        $featured_product_category_name = '';

        if (!empty($featured_category_code)) {
            // Сначала ищем перевод категории (i18n4marketpro)
            if (cot_plugin_active('i18n4marketpro') && $current_locale !== Cot::$cfg['defaultlang']) {
                $cat_translation = $db->query(
                    "SELECT istructure_title FROM $db_i18n4marketpro_structure
                     WHERE istructure_code = ? AND istructure_locale = ?",
                    [$featured_category_code, $current_locale]
                )->fetchColumn();

                if ($cat_translation) {
                    $featured_product_category_name = htmlspecialchars($cat_translation, ENT_QUOTES, 'UTF-8');
                }
            }

            // Если перевода нет — берём оригинал из structure
            if (empty($featured_product_category_name)) {
                $category_name_result = $db->query(
                    "SELECT structure_title FROM $db_structure WHERE structure_code = ? AND structure_area = 'market'",
                    [$featured_category_code]
                )->fetchColumn();

                $featured_product_category_name = !empty($category_name_result)
                    ? htmlspecialchars($category_name_result, ENT_QUOTES, 'UTF-8')
                    : htmlspecialchars($featured_category_code, ENT_QUOTES, 'UTF-8');
            }
        }

        // Получаем главное изображение статьи (функция плагина)
        $featured_image = get_featured_market_products_in_page_main_first_image($featured_product['fieldmrkt_id'] ?? 0);

        // Формируем описание: берём desc или очищенный text, обрезаем до 160 символов
        $descriptionText = $featured_product['fieldmrkt_text'] ?? '';
        $page_product_text = cot_string_truncate(featuredproductspage_descriptionText_cleaning($descriptionText), 160, true, false);

        // Формируем URL статьи (через alias или id)
        $featured_url = (isset($featured_product['fieldmrkt_alias']) && !empty($featured_product['fieldmrkt_alias']))
            ? cot_url('market', 'c=' . $featured_product['fieldmrkt_cat'] . '&al=' . $featured_product['fieldmrkt_alias'])
            : cot_url('market', 'id=' . ($featured_product['fieldmrkt_id'] ?? 0));

        // Заполняем теги для строки в шаблоне
        $tt->assign([
            'FEATURED_PRD_PAGE_ROW_URL'             => htmlspecialchars($featured_url, ENT_QUOTES, 'UTF-8'),
            'FEATURED_PRD_PAGE_ROW_TITLE'           => htmlspecialchars($featured_product['fieldmrkt_title'] ?? '', ENT_QUOTES, 'UTF-8'),
            'FEATURED_PRD_PAGE_ROW_TEXT'            => htmlspecialchars($page_product_text, ENT_QUOTES, 'UTF-8'),
            'FEATURED_PRD_PAGE_ROW_DESC'            => htmlspecialchars(
                cot_string_truncate(strip_tags($featured_product['fieldmrkt_desc'] ?? ''), $desc_len, true, false),
                ENT_QUOTES,
                'UTF-8'
            ),
            'FEATURED_PRD_PAGE_ROW_CAT_TITLE'       => htmlspecialchars($featured_product_category_name, ENT_QUOTES, 'UTF-8'),
            'FEATURED_PRD_PAGE_ROW_CAT_URL'         => cot_url('market', 'c=' . $featured_product['fieldmrkt_cat'], '', true),
            'FEATURED_PRD_PAGE_ROW_LINK_MAIN_IMAGE' => htmlspecialchars($featured_image, ENT_QUOTES, 'UTF-8'),
        ]);

        // Парсим строку в шаблоне цикла статей
        $tt->parse('MAIN.FEATURED_PRD_PAGE_ROW');
    }

    // Парсим основной блок шаблона featuredproductspage.page.products.tpl 
    $tt->parse('MAIN');

    // Вставляем готовый HTML в тег шаблона page.tpl
    $t->assign('FEATURED_PRD_PAGE_PAGES', $tt->text('MAIN'));
} else {
    // Если статей нет — просто выходим (блок не выводится)
    return; //
	//
	//echo '<pre>' . print_r($page_id) . '</pre>';
	//echo '<pre>' . print_r($pag['page_cat']) . '</pre>';
}
