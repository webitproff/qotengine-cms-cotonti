<?php
/**
 * featuredproductstopic.uk.lang.php - Український мовний файл для плагіна Featured Products from Market PRO in Topic of Forums Module
 *
 * featuredproductstopic plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: plugins/featuredproductstopic/lang/featuredproductstopic.uk.lang.php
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
 * Налаштування плагіна
 */
$L['cfg_maxitems_topic_fpft'] = 'Кількість рекомендованих товарів';
$L['cfg_maxitems_topic_fpft_hint'] = 'Максимальна кількість товарів, які можна прикріпити до теми форуму як рекомендовані. Відображаються у формі редагування першого поста та на сторінці всіх постів теми.';

$L['cfg_max_select_itemslist_topic_fpft'] = 'Товарів у випадаючому списку';
$L['cfg_max_select_itemslist_topic_fpft_hint'] = 'Кількість елементів, які відображаються у випадаючому списку пошуку товарів під час редагування теми.';

$L['cfg_desc_length_topic_fpft'] = 'Довжина тексту опису';
$L['cfg_desc_length_topic_fpft_hint'] = 'Максимальна кількість символів опису товару, що показується у списку рекомендованих товарів на сторінці теми.';

$L['cfg_nonimage_topic_fpft'] = 'Зображення-заглушка';
$L['cfg_nonimage_topic_fpft_hint'] = 'Зображення, яке використовується, якщо у товару немає картинки. <br>Приклад шляху за замовчуванням: <code>plugins/featuredproductstopic/img/image.webp</code> <br>(відносний шлях, без домену та початкових слешів)';

/**
 * Інформація про плагін
 */
$L['info_name'] = 'Рекомендовані товари в темах форуму';
$L['info_desc'] = 'Дозволяє прикріплювати рекомендовані товари до теми форуму (через перший пост) та показувати їх на сторінці всіх постів цієї теми.';
$L['info_notes'] = 'Потребує Cotonti 0.9.26+ з <code>Resources::SELECT2</code>. <br>Працює лише з модулем Market PRO v.5+<br>
<a href="https://github.com/webitproff/marketpro-cotonti" target="_blank">
<abbr title="Актуальна безкоштовна версія модуля інтернет-магазину" class="initialism"><strong>(Завантажити безкоштовно з GitHub)</strong></abbr>
</a>';

/**
 * Рядки для адмін-панелі (використовуються в налаштуваннях плагіна)
 */
$L['featuredproductstopic_title'] = $L['info_name']; // Назва плагіна в адмінці
$L['featuredproductstopic_desc'] = $L['info_desc'];   // Опис плагіна в адмінці

/**
 * Рядки для фронтенду (публічна частина сайту)
 */
$L['featuredproductstopic_market_title'] = 'Рекомендовані товари в цій темі';
$L['featuredproductstopic_edit_title'] = 'Рекомендовані товари для цієї теми форуму';
$L['featuredproductstopic_add'] = 'Додати ще товар';
$L['featuredproductstopic_maxreached'] = 'Досягнуто максимальну кількість рекомендованих товарів';
$L['featuredproductstopic_item_number'] = 'Рекомендований товар № ';
$L['featuredproductstopic_selectpage_hint'] = 'Почніть вводити назву товару або артикул';
$L['featuredproductstopic_min_search'] = 'Введіть мінімум 2 символи для пошуку товарів';