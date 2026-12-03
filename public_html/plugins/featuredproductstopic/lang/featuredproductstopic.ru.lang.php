<?php
/**
 * featuredproductstopic.ru.lang.php - Русский языковой файл для плагина Featured Products from Market PRO in Topic of Forums Module
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: plugins/featuredproductstopic/lang/featuredproductstopic.ru.lang.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductstopic
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

/**
 * Plugin Config
 */
$L['cfg_maxitems_topic_fpft'] = 'Количество рекомендуемых товаров';
$L['cfg_maxitems_topic_fpft_hint'] = 'Максимальное число товаров, которые можно прикрепить к теме форума как рекомендуемые. Показываются в форме редактирования первого поста и на странице всех постов темы.';

$L['cfg_max_select_itemslist_topic_fpft'] = 'Товаров в выпадающем списке';
$L['cfg_max_select_itemslist_topic_fpft_hint'] = 'Количество элементов, которые отображаются в выпадающем списке поиска товаров при редактировании темы.';

$L['cfg_desc_length_topic_fpft'] = 'Длина текста описания';
$L['cfg_desc_length_topic_fpft_hint'] = 'Максимальное количество символов описания товара, которое показывается в списке рекомендуемых товаров на странице темы.';

$L['cfg_nonimage_topic_fpft'] = 'Картинка-заглушка';
$L['cfg_nonimage_topic_fpft_hint'] = 'Если у товара нет изображения — используется эта заглушка. <br>Путь указывается относительно сайта, например: <code>plugins/featuredproductstopic/img/image.webp</code> (без домена и ведущих слешей)';

/**
 * Plugin Info
 */
$L['info_name'] = 'Рекомендуемые товары в темах форума';
$L['info_desc'] = 'Позволяет прикреплять рекомендуемые товары к теме форума (через первый пост) и показывать их на странице всех постов этой темы.';
$L['info_notes'] = 'Требуется Cotonti 0.9.26+ с <code>Resources::SELECT2</code>. <br>Работает только с модулем Market PRO v.5+<br>
<a href="https://github.com/webitproff/marketpro-cotonti" target="_blank">
<abbr title="Актуальная бесплатная версия модуля интернет-магазина" class="initialism"><strong>(Скачать бесплатно с GitHub)</strong></abbr>
</a>';

/**
 * Admin panel strings (used in plugin setup)
 */
$L['featuredproductstopic_title'] = $L['info_name']; // Название плагина в админке
$L['featuredproductstopic_desc'] = $L['info_desc'];   // Описание плагина в админке

/**
 * Frontend strings (публичная часть сайта)
 */
$L['featuredproductstopic_market_title'] = 'Рекомендуемые товары в этой теме';
$L['featuredproductstopic_edit_title'] = 'Рекомендуемые товары для этой темы форума';
$L['featuredproductstopic_add'] = 'Добавить ещё товар';
$L['featuredproductstopic_maxreached'] = 'Достигнут максимум рекомендуемых товаров';
$L['featuredproductstopic_item_number'] = 'Рекомендуемый товар № ';
$L['featuredproductstopic_selectpage_hint'] = 'Начните вводить название товара или артикул';
$L['featuredproductstopic_min_search'] = 'Введите минимум 2 символа для поиска товаров';