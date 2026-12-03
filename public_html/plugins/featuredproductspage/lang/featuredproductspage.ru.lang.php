<?php
/**
 * featuredproductspage.ru.lang.php - Russian language File for the Plugin Featured Products from Market PRO in Page Module
 *
 * featuredproductspage plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: plugins/featuredproductspage/lang/featuredproductspage.ru.lang.php
 *
 * Date: Jan 23Th, 2026
 * @package featuredproductspage
 * @version 2.7.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');



/**
 * Plugin Config
 */

$L['cfg_maxitems_page_fpp'] = 'Количество рекомендуемых товаров';
$L['cfg_maxitems_page_fpp_hint'] = 'Максимальное число публикаций, которые можно установить как "Рекомендуемые товары". Визуально видим при редактировании статьи и на её публичной странице.';
$L['cfg_max_select_itemslist_page_fpp'] = 'Товаров в выпадающем списке';
$L['cfg_max_select_itemslist_page_fpp_hint'] = 'Количество элементов в списке для показа рекомендуемых товаров и услуг в селекторе выпадающего списка формы поиска.';
$L['cfg_desc_length_page_fpp'] = 'Длина текста описания';
$L['cfg_desc_length_page_fpp_hint'] = 'Количество символов текста для показа в списках рекомендуемых товаров.';
$L['cfg_nonimage_page_fpp'] = 'Картинка-заглушка';
$L['cfg_nonimage_page_fpp_hint'] = 'Если товар без картинки - устанавливаем заглушку. <br>Путь по-умолчанию <code>plugins/featuredproductspage/img/image.webp</code> <br>(Строго как в примере, без домена и слешей)';

/**
 * Plugin Info
 */
$L['info_name']  = 'Рекомендуемые товары в статьях';
$L['info_desc']  = 'На странице статьи, показываем рекомендуемые товары и услуги, которые назначаем в форме, при редактировании данных этой статьи';
$L['info_notes'] = 'Минимум Cotonti 0.9.26 уже с <code>Resources::SELECT2</code>. <br>Только для модуля Market PRO v.5+ 
<a href="https://github.com/webitproff/marketpro-cotonti" target="_blank">
<abbr title="Актуальная бесплатная версия модуля интернет-магазина и/или онлайн-рынка" class="initialism"><strong>(Скачать бесплатно с GitHub)</strong></abbr>
</a>';

$L['featuredproductspage_title'] = $L['info_name']; // строка для админки
$L['featuredproductspage_desc']  = $L['info_desc']; // строка для админки

// это уже фронтенд
$L['featuredproductspage_market_title'] = 'Рекомендуемые товары и услуги';
$L['featuredproductspage_edit_title'] = 'Рекомендуемые товары и услуги для этой статьи';
$L['featuredproductspage_add'] = 'Добавить ещё';
$L['featuredproductspage_maxreached'] = 'Достигнут максимум рекомендуемых товаров';
$L['featuredproductspage_item_number'] = 'К этой статье, рекомендуемый товар № '; 
$L['featuredproductspage_selectpage_hint'] = 'Начните вводить название товара'; 
$L['featuredproductspage_min_search'] = 'Введите минимум 2 символа для поиска товаров'; 