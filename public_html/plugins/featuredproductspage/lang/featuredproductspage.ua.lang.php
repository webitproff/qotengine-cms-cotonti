<?php
/**
 * featuredproductspage.uk.lang.php - Український мовний файл для плагіна Featured Products from Market PRO in Page Module
 *
 * featuredproductspage plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: plugins/featuredproductspage/lang/featuredproductspage.uk.lang.php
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
 * Налаштування плагіна
 */
$L['cfg_maxitems_page_fpp'] = 'Кількість рекомендованих товарів';
$L['cfg_maxitems_page_fpp_hint'] = 'Максимальна кількість публікацій, які можна встановити як "Рекомендовані товари". Видно при редагуванні статті та на її публічній сторінці.';

$L['cfg_max_select_itemslist_page_fpp'] = 'Товарів у випадаючому списку';
$L['cfg_max_select_itemslist_page_fpp_hint'] = 'Кількість елементів у списку для відображення рекомендованих товарів та послуг у селекторі пошуку.';

$L['cfg_desc_length_page_fpp'] = 'Довжина тексту опису';
$L['cfg_desc_length_page_fpp_hint'] = 'Кількість символів тексту для показу в списках рекомендованих товарів.';

$L['cfg_nonimage_page_fpp'] = 'Зображення-заглушка';
$L['cfg_nonimage_page_fpp_hint'] = 'Якщо товар без картинки — встановлюємо заглушку. <br>Шлях за замовчуванням <code>plugins/featuredproductspage/img/image.webp</code> <br>(строго як у прикладі, без домену та слешів)';

/**
 * Інформація про плагін
 */
$L['info_name'] = 'Рекомендовані товари в статтях';
$L['info_desc'] = 'На сторінці статті показуємо рекомендовані товари та послуги, які призначаємо у формі під час редагування даних цієї статті';

$L['info_notes'] = 'Мінімум Cotonti 0.9.26 вже з <code>Resources::SELECT2</code>. <br>Тільки для модуля Market PRO v.5+
<a href="https://github.com/webitproff/marketpro-cotonti" target="_blank">
<abbr title="Актуальна безкоштовна версія модуля інтернет-магазину та/або онлайн-ринку" class="initialism"><strong>(Завантажити безкоштовно з GitHub)</strong></abbr>
</a>';

/**
 * Рядки для адмін-панелі (використовуються в налаштуваннях плагіна)
 */
$L['featuredproductspage_title'] = $L['info_name']; // рядок для адмінки
$L['featuredproductspage_desc'] = $L['info_desc'];   // рядок для адмінки

/**
 * Рядки для фронтенду (публічна частина сайту)
 */
$L['featuredproductspage_market_title'] = 'Рекомендовані товари та послуги';
$L['featuredproductspage_edit_title'] = 'Рекомендовані товари та послуги для цієї статті';
$L['featuredproductspage_add'] = 'Додати ще';
$L['featuredproductspage_maxreached'] = 'Досягнуто максимум рекомендованих товарів';
$L['featuredproductspage_item_number'] = 'До цієї статті рекомендований товар № ';
$L['featuredproductspage_selectpage_hint'] = 'Почніть вводити назву товару';
$L['featuredproductspage_min_search'] = 'Введіть мінімум 2 символи для пошуку товарів';