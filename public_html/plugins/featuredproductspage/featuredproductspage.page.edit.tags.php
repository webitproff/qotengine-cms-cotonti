<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.edit.tags
 * Tags=page.edit.tpl:{FEATURED_PRD_PAGE_EDIT}
 * [END_COT_EXT]
 */
/**
 * featuredproductspage.page.edit.tags.php - Registration of hooks in the system core to connect the logic of our file to the declared hook or hooks. File for the Plugin Featured Products from Market PRO in Page Module
 *
 * featuredproductspage plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductspage.page.edit.tags.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductspage
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

global $cfg, $L, $db, $db_market, $db_x; // $id,  $t

require_once cot_langfile('featuredproductspage', 'plug');

$max_page = (int)($cfg['plugin']['featuredproductspage']['maxitems_page_fpp'] ?? 5);
if ($max_page < 1) $max_page = 5;

$table_products = $db_x . 'featured_prds_page';

$featured_products = [];
// Проверка прав администратора
if (Cot::$usr['isadmin']) {
    $featured_products = $db->query(
        "SELECT fpp.fpp_order, fpp.fpp_to_id AS id, p.fieldmrkt_title AS title
         FROM $table_products fpp
         LEFT JOIN $db_market p ON p.fieldmrkt_id = fpp.fpp_to_id
         WHERE fpp.fpp_from_id = ?
         ORDER BY fpp.fpp_order ASC
         LIMIT ?",
        [$id, $max_page]
    )->fetchAll(PDO::FETCH_ASSOC);
} else {
    $featured_products = $db->query(
        "SELECT fpp.fpp_order, fpp.fpp_to_id AS id, p.fieldmrkt_title AS title
         FROM $table_products fpp
         LEFT JOIN $db_market p ON p.fieldmrkt_id = fpp.fpp_to_id
         WHERE fpp.fpp_from_id = ? AND p.fieldmrkt_ownerid = ?
         ORDER BY fpp.fpp_order ASC
         LIMIT ?",
        [$id, Cot::$usr['id'], $max_page]
    )->fetchAll(PDO::FETCH_ASSOC);
}

// присваиваем шаблону имя части и/или локации расширения
$tpl_ExtCode = 'featuredproductspage'; // Extentions Code
$tpl_PartExt = 'edit'; // area (область редактирования - форма редактирования статьи, новости, страницы)
$tpl_PartExtSecond = 'products'; // location


// Загружаем шаблон для админки плагина forumspostsuser
$mskin = cot_tplfile([$tpl_ExtCode, $tpl_PartExt, $tpl_PartExtSecond], 'plug', true);

// Создаём объект шаблона XTemplate с указанным файлом шаблона в $mskin выше
// объявляем как $tt, потому что будем встраивать наш шаблон $tt в строку $t 
// $t = {FEATURED_PRD_PAGE_EDIT} которую вешаем на page.edit.tags и присваиваем как тег в шаблон page.edit.tpl
$tt = new XTemplate($mskin);

for ($i = 0; $i < $max_page; $i++) {
    $item = $featured_products[$i] ?? ['id' => 0, 'title' => ''];
    $tt->assign([
        'FEATURED_PRD_PAGE_NUM' => $i + 1,
        'FEATURED_PRD_PAGE_INDEX' => $i,
        'FEATURED_PRD_PAGE_TO_ID' => (int)$item['id'],
        'FEATURED_PRD_PAGE_TO_TITLE' => htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8')
    ]);
    $tt->parse('MAIN.FEATURED_PRD_PAGE_ROW');
}

$tt->parse('MAIN');
$t->assign('FEATURED_PRD_PAGE_EDIT', $tt->text('MAIN'));



Resources::linkFileFooter(Resources::SELECT2);

// Передаём в ajax-запрос ID текущей страницы и ID текущего пользователя
$ajaxUrl = cot_url('plug', [
    'r'              => 'featuredproductspage',
    'ajax'           => 'search',
    'current_product_id' => $id,
    'current_user_id' => Cot::$usr['id']
], '', true);

$placeholder = addslashes($L['featuredproductspage_selectpage'] ?? 'Select Article');

Resources::embedFooter(<<<JS
document.addEventListener('DOMContentLoaded', function () {
    $('.customrelated-select-articles').each(function () {
        if (this.dataset.inited) return;
        this.dataset.inited = true;
        const \$select = $(this);
        const \$hidden = \$select.closest('.customrelated-row').find('.customrelated-id');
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
            allowClear: true,
            tags: false
        });
        // Синхронизация значения при любом изменении
        const syncValue = () => {
            \$hidden.val(\$select.val() || '');
        };
        \$select.on('change', syncValue);
        \$select.on('select2:select select2:unselect', syncValue);
        // Инициализация уже выбранного значения
        const preselectedId = \$hidden.val();
        if (preselectedId && parseInt(preselectedId) > 0) {
            let text = \$select.find('option[value="' + preselectedId + '"]').text();
            if (!text) text = 'Страница #' + preselectedId;
            const option = new Option(text, preselectedId, true, true);
            \$select.append(option).trigger('change');
        }
    });
});
JS
);