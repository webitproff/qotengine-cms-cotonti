<?php
/**
 * Seo Page Pro: собственные картинки для категорий (список страниц, og:image / twitter:image / JSON-LD).
 * Filename: seopagepro.categories.php
 * @package SeoPagePro
 * @version 3.3.0
 * @license BSD
 *
 * Как заполнять: код категории (structure_code, он же параметр c= в адресе) => путь к картинке.
 *  - путь указывается БЕЗ домена, от корня сайта (как в настройках плагина), либо полный http(s) URL;
 *  - локальный файл должен существовать, иначе запись пропускается (берётся следующий вариант);
 *  - рекомендуемый размер 1200x630 (webp / jpg / png).
 * Пустой массив ниже - значит, свои картинки категорий не заданы.
 *
 * ВАЖНО: при обновлении плагина не затирайте этот файл своей копией из архива - сохраните свой.
 *
 * Пример:
 *   return [
 *       'prom'  => 'datas/seopagepro/cats/prom.webp',
 *       'news'  => 'datas/seopagepro/cats/news.jpg',
 *       'blog'  => 'https://cdn.example.com/cats/blog.webp',
 *   ];
 */

defined('COT_CODE') or die('Wrong URL');

return [
      'prom'  => 'datas/usersavatarment/cover/0/1/1-1f60fa862089bc00.webp',

];
