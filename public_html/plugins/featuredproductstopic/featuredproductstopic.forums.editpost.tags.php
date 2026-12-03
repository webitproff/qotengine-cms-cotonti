<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=forums.editpost.tags
 * Tags=forums.editpost.tpl:{FEATURED_PRD_FORUMS_EDITPOST_TOPIC}
 * [END_COT_EXT]
 */
/**
 * featuredproductstopic.forums.editpost.tags.php
 * Вывод формы выбора рекомендуемых товаров в форме редактирования первого поста темы форума
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: featuredproductstopic.forums.editpost.tags.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductstopic
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

// Глобальные переменные Cotonti
global $cfg, $L, $db, $db_market, $db_x, $t, $p, $q, $db_forum_posts;

// Используем $q как ID темы (topic_id) — он всегда доступен в хуке editpost.tags
$id = (int)$q; // НЕ используем cot_import('id', 'G', 'INT') — он здесь не нужен

require_once cot_langfile('featuredproductstopic', 'plug');

// Максимальное количество товаров из конфига
$max_page = (int)($cfg['plugin']['featuredproductstopic']['maxitems_topic_fpft'] ?? 5);
if ($max_page < 1) $max_page = 5;

// Имя таблицы связей
$table_products = $db_x . 'featured_prds_topic';

// Массив уже прикреплённых товаров
$featured_products = [];

// Запрос на уже прикреплённые товары (для предзаполнения формы)
if (Cot::$usr['isadmin']) {
    // Админ видит все товары темы
    $featured_products = $db->query(
        "SELECT fpft.fpft_order, fpft.fpft_to_id AS id, p.fieldmrkt_title AS title
         FROM $table_products fpft
         LEFT JOIN $db_market p ON p.fieldmrkt_id = fpft.fpft_to_id
         WHERE fpft.fpft_from_id = ?
         ORDER BY fpft.fpft_order ASC
         LIMIT ?",
        [$id, $max_page]
    )->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Обычный пользователь видит только свои товары
    $featured_products = $db->query(
        "SELECT fpft.fpft_order, fpft.fpft_to_id AS id, p.fieldmrkt_title AS title
         FROM $table_products fpft
         LEFT JOIN $db_market p ON p.fieldmrkt_id = fpft.fpft_to_id
         WHERE fpft.fpft_from_id = ? AND p.fieldmrkt_ownerid = ?
         ORDER BY fpft.fpft_order ASC
         LIMIT ?",
        [$id, Cot::$usr['id'], $max_page]
    )->fetchAll(PDO::FETCH_ASSOC);
}

// Имя шаблона
$tpl_ExtCode = 'featuredproductstopic';      // Код расширения
$tpl_PartExt = 'edit';                       // Область (форма редактирования)
$tpl_PartExtSecond = 'products';             // Локация (блок товаров)

// Загружаем шаблон featuredproductstopic.edit.products.tpl
$mskin = cot_tplfile([$tpl_ExtCode, $tpl_PartExt, $tpl_PartExtSecond], 'plug', true);

// Создаём XTemplate
$tt = new XTemplate($mskin);

// Заполняем строки шаблона существующими товарами
for ($i = 0; $i < $max_page; $i++) {
    $item = $featured_products[$i] ?? ['id' => 0, 'title' => ''];

    $tt->assign([
        'FEATURED_PRD_TOPIC_NUM'      => $i + 1,
        'FEATURED_PRD_TOPIC_INDEX'    => $i,
        'FEATURED_PRD_TOPIC_TO_ID'    => (int)$item['id'],
        'FEATURED_PRD_TOPIC_TO_TITLE' => htmlspecialchars($item['title'] ?? '', ENT_QUOTES, 'UTF-8')
    ]);

    $tt->parse('MAIN.FEATURED_PRD_TOPIC_ROW');
}

// Парсим основной блок шаблона
$tt->parse('MAIN');

// Проверяем, является ли текущий пост первым в теме
$isFirstPost = ($p == Cot::$db->query(
    "SELECT fp_id FROM $db_forum_posts WHERE fp_topicid = ? ORDER BY fp_id ASC LIMIT 1",
    [$q]
)->fetchColumn());

// Только для первого поста вставляем блок
if ($isFirstPost) {
    // Присваиваем готовый HTML в тег родительского шаблона
    $t->assign('FEATURED_PRD_FORUMS_EDITPOST_TOPIC', $tt->text('MAIN'));

    // Сбрасываем состояние блока (если ядро уже парсило его раньше)
    if (method_exists($t, 'reset')) {
        $t->reset('MAIN.FORUMS_EDITPOST_FIRSTPOST');
    }

    // Парсим блок заново — теперь тег заменён
    $t->parse('MAIN.FORUMS_EDITPOST_FIRSTPOST');
}

// Подключаем Select2
Resources::linkFileFooter(Resources::SELECT2);

// URL для AJAX-поиска товаров
$ajaxUrl = cot_url('plug', [
    'r' => 'featuredproductstopic',
    'ajax' => 'search',
    'current_product_id' => $id,           // ID темы
    'current_user_id'    => Cot::$usr['id']
], '', true);

$placeholder = addslashes($L['featuredproductstopic_selectpage_hint'] ?? 'Select Product');

// Встраиваем JS инициализации Select2 + предзаполнение существующих товаров
Resources::embedFooter(<<<JS
document.addEventListener('DOMContentLoaded', function () {
    $('.customrelated-select-articles').each(function () {
        if (this.dataset.inited) return;
        this.dataset.inited = true;

        const select = $(this);
        const hidden = select.closest('.customrelated-row').find('.customrelated-id');

        // Инициализация Select2 с AJAX
        select.select2({
            ajax: {
                url: '{$ajaxUrl}',
                dataType: 'json',
                delay: 300,
                data: params => ({ qp: params.term || '' }),
                processResults: data => ({ results: data.results || [] }),
                cache: true
            },
            minimumInputLength: 2,
            width: '100%',
            placeholder: '{$placeholder}',
            allowClear: true,
            tags: false
        });

        // Синхронизация hidden поля с выбором
        const syncValue = () => {
            hidden.val(select.val() || '');
        };
        select.on('change', syncValue);
        select.on('select2:select select2:unselect', syncValue);

        // Предзаполнение уже выбранных товаров (если есть)
        const preselectedId = hidden.val();
        if (preselectedId && parseInt(preselectedId) > 0) {
            let text = select.find('option[value="' + preselectedId + '"]').text();
            if (!text) text = 'Товар #' + preselectedId;
            const option = new Option(text, preselectedId, true, true);
            select.append(option).trigger('change');
        }
    });
});
JS
);