# Интеграция marketimages в шаблоны темы

Плагин сам ничего не выводит: вы решаете, где показать форму загрузки, шапку и галереи. Метки ниже взяты из кода модуля «Товары», который вы прислали; места, которые я не мог сверить с кодом, помечены **[не проверено]**.

`T` в именах меток — **не буква, а код типа изображения в верхнем регистре**: `COVER`, `PHOTO`, `SLIDER` или ваш тип. Пример: `{MARKET_IMAGES_PHOTO_COUNT}`.

## 0. Один раз

1. Установите плагин (Администрирование → Расширения). У группы нужно право **W** на плагин.
2. Fancybox плагин **не** подключает: подключите в теме `fancybox.css` и `fancybox.umd.js`. Если тема сама делает `Fancybox.bind('[data-fancybox]')`, отключите в настройках плагина «Привязывать Fancybox».

## 1. Форма добавления товара: `market.add.tpl`

В присланном `market.add.php` есть хук `market.add.tags` (после `$t->assign($itemadd_array)`, `$t` — объект шаблона) и префикс тегов `MARKETADD_`. На этом хуке плагин присваивает метку `MARKETADD_FORM_IMAGES`; вставьте её **внутри** `<form>`:

```html
<!-- IF {MARKETADD_FORM_IMAGES} -->
{MARKETADD_FORM_IMAGES}
<!-- ENDIF -->
```

Картинки загружаются до сохранения товара (черновик); при успешном сохранении хук `market.add.add.done` (внутри `cot_market_add()`) переносит их в папку нового товара, при ошибке валидации форма открывается с теми же картинками.

## 2. Форма редактирования: `market.edit.tpl`

Хук `market.edit.tags` (в `market.edit.php`). Плагин берёт id из `$row_item` (строка товара из БД; на вашем сайте с `$item` не работало, с `$row_item` работает), `$item` — запасной вариант:

```html
<!-- IF {MARKETEDIT_FORM_IMAGES} -->
{MARKETEDIT_FORM_IMAGES}
<!-- ENDIF -->
```

## 3. Карточка товара (префикс `MARKET_`)

Теги `{MARKET_IMAGES_<T>…}` создаёт хук `markettags.main` внутри `cot_generate_markettags()`; префикс `MARKET_` добавляет вызывающий код карточки. Те же теги **без префикса** (`{IMAGES_COVER_BLOCK}`, `{IMAGES_PHOTO_GALLERY}`) даёт хук `market.tags`.

```html
<!-- IF {MARKET_IMAGES_COVER_HAS} -->{MARKET_IMAGES_COVER_BLOCK}<!-- ENDIF -->
<!-- IF {MARKET_IMAGES_SLIDER_COUNT} > 0 -->{MARKET_IMAGES_SLIDER_GALLERY}<!-- ENDIF -->
<!-- IF {MARKET_IMAGES_PHOTO_COUNT} > 0 -->{MARKET_IMAGES_PHOTO_GALLERY_TILES}<!-- ENDIF -->
```

Список меток для каждого типа: `IMAGES_T`, `IMAGES_T_SRC`, `IMAGES_T_THUMB_SRC`, `IMAGES_T_HAS`, `IMAGES_T_COUNT`, `IMAGES_T_GALLERY`, `IMAGES_T_GALLERY_TILES|CAROUSEL|AMAZON`; общие: `IMAGES_COVER_BLOCK`, `IMAGES_TOTAL`, `IMAGES_MAIN`, `IMAGES_MAIN_SRC`, `IMAGES_MAIN_THUMB_SRC`, `IMAGES_MAIN_HAS` (главная картинка: обложка, а если её нет — первая картинка любого типа). Условия делайте по `…_HAS`/`…_COUNT`.

## 4. Список товаров (префикс `LIST_ROW_`)

```html
<!-- IF {LIST_ROW_IMAGES_MAIN_HAS} -->
<a href="{LIST_ROW_URL}"><img src="{LIST_ROW_IMAGES_MAIN_THUMB_SRC}" alt="{LIST_ROW_TITLE}" loading="lazy"></a>
<!-- ENDIF -->
```

`LIST_ROW_URL` и `LIST_ROW_TITLE` — как в вашем шаблоне; сверьте имена с вашим `market.list.tpl`. Картинки всех товаров списка плагин подгружает одним запросом на хуке `market.list.before_loop` (используется `$sqllist_rowset`, поле `fieldmrkt_id`).

## 5. Функции вместо меток

```html
{ITEM_ID|cot_marketimages_src($this, 'cover')}
{ITEM_ID|cot_marketimages_src($this, 'photo', 1)}      <!-- миниатюра -->
{ITEM_ID|cot_marketimages_count($this, 'photo')}
{ITEM_ID|cot_marketimages_gallery($this, 'slider', 'amazon')}
```

`$this` — значение слева от черты; подставьте тот тег, который у вас содержит номер товара.

## 6. Open Graph

```php
$cover = cot_marketimages_src((int) $item['fieldmrkt_id'], 'cover');
if ($cover !== '') {
    Cot::$out['head'] .= '<meta property="og:image" content="' . htmlspecialchars(Cot::$cfg['mainurl'] . $cover, ENT_QUOTES) . '" />';
}
```

## 7. Свои шаблоны галерей

Скопируйте `tpl/marketimages.gallery.<имя>.tpl` в каталог шаблонов темы по обычным правилам Cotonti и меняйте разметку.

## 8. Удаление товара

Хук `market.delete.done` вызывается внутри `MarketControlService::delete()` (там есть `$id` и `$itemData`). Плагин удаляет записи сразу (при откате транзакции они вернутся), а файлы — в конце запроса и только если записей уже нет. Осиротевшие записи (товар удалён другим способом) убирает вкладка «Обслуживание» в админке.

## 9. Размер картинки

Под каждой миниатюрой в форме показано `ширина×высота · вес` итогового изображения (подсказка при наведении: «Размер итоговой картинки (миниатюра меньше)»).
