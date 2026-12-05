# Seo Page Pro 3.2.0 (Dec 5th, 2026)

SEO для модуля **page** в Cotonti: `<title>` и meta description, Open Graph, Twitter Card,
JSON-LD (BreadcrumbList + BlogPosting), время чтения, связанные публикации.
Требования: PHP 8.5+, MySQL 8.4+, Cotonti 1.0+. Рекомендуются плагины `i18n` и `pageimages`.

## Что исправлено в 3.2.0

| Проблема | Причина | Исправление |
|---|---|---|
| `https://promhand.comru/prom` в BreadcrumbList | `cot_url()` с локалью отдаёт `ru/prom` без слеша, код делал `$baseUrl . cot_url(...)` | один помощник `seopagepro_abs_url()` собирает все URL (og:url, @id, breadcrumbs, автор, картинки) |
| Слипшиеся слова в description (`покупця.Як`) | `strip_tags()` удаляет `</p>`, `<ul>`, `<td>` без пробела; заменялись только `<br>`, `</h1-4>`, `<li>` | перед `strip_tags` все блочные теги (p, div, br, br/, li, ul, ol, h1-h6, table, tr, td ...) заменяются пробелом; строчные (b, i, a ...) нет |
| `dateModified` = 1970-01-01 | бралось `page_begin` (0) | берётся `page_updated`, не раньше `datePublished` |
| Картинки | плагины-посредники и поле `page_link_main_image` | **только pageimages** (см. ниже) |
| `og:image` без домена в запасном варианте | брался путь из настроек как есть | всегда абсолютный URL |
| `og:locale` = `ru` / `ua` | код Cotonti | `ru_RU`, `uk_UA`; `inLanguage`: `ru`, `uk` (в BCP 47 украинский это `uk`) |
| `wordCount` занижен для украинского | в списке букв не было і ї є ґ | подсчёт по `\p{L}\p{N}` |
| Двойное экранирование `&amp;amp;` в ссылках связанных страниц | `cot_url()` без bypass + `htmlspecialchars` | `cot_url(..., '', true)` и экранирование один раз |
| `maxrelated = 0` всё равно показывал 1 | `max(..., 1)` | 0 = не показывать |

Ключевые слова удалены полностью (функции, стоп-слова, настройки, языковые строки).

## Картинки (только pageimages)

1. Берётся картинка страницы типа из настройки `image_type` (по умолчанию `cover`), например
   `attach_pages/2/2-6ab97692104aad92.webp` -> `https://домен/attach_pages/2/2-6ab97692104aad92.webp`.
   Из pageimages берутся также реальные ширина/высота и alt (в `og:image:width/height/alt` и `ImageObject`).
2. Если у страницы такой картинки нет (или pageimages выключен) - картинка из настройки `nonimage`.

Файлы `plugins/seopagepro/img/logo.webp` и `image.webp` плагин не содержит: положите свои (как было раньше).

## Настройки

| Ключ | По умолчанию | Описание |
|---|---|---|
| `nonlogo` | `plugins/seopagepro/img/logo.webp` | логотип (publisher.logo), путь без домена |
| `nonimage` | `plugins/seopagepro/img/image.webp` | запасная картинка |
| `maxrelated` | 3 | связанные публикации, 0 = выкл |
| `image_type` | `cover` | код типа pageimages (новое) |
| `ldjson_desc_max` | 2500 | длина description в JSON-LD (новое); как и раньше - текст статьи |
| `seopagepro_type_og` | article | og:type: article или product |
| `seopagepro_type_ldjson` | BlogPosting | BlogPosting, Article, NewsArticle, TechArticle. Прежние `article` -> Article, `product` -> BlogPosting (типы schema.org регистрозависимы, Product для статьи неверен) |

Новые настройки появятся после «обновления» плагина в админке (версия выросла).

## Описание

meta/OG/Twitter (до 160 символов): `page_desc` -> `page_metadesc` -> текст страницы.
JSON-LD: текст статьи (если пуст - описание), до `ldjson_desc_max`. Обрезка по границе слова, добавляется «…».
Для страниц не в формате html текст предварительно разбирается штатным `cot_parse()`.
При активном i18n и не основном языке используется перевод; `page_metadesc` (он только на основном языке) тогда не используется.

## Добавлено (современные практики)

- `og:image:type/width/height/alt`, `article:published_time`, `article:modified_time`, `article:section`, `article:author`, `twitter:image:alt`;
- JSON-LD: `articleSection`; размеры картинки только реальные (раньше всегда 1200x630); если у страницы нет владельца, автор = сам сайт (Organization), а не выдуманное имя; пустые поля не выводятся;
- JSON-LD собирается через `json_encode` с `JSON_HEX_TAG|JSON_HEX_AMP` - текст страницы не может закрыть `</script>`;
- все значения в meta экранируются один раз на выводе; настройки-пути проверяются (только http(s) или относительный путь без `..`, без `javascript:`/`data:`);
- SQL только с параметрами (числа в `IN (...)` и `LIMIT` приводятся к int); связанные страницы, авторы, переводы и картинки загружаются одним запросом каждые, а не по запросу на строку; текст связанных страниц режется в SQL;
- связанные страницы: только опубликованные, не будущие и не просроченные (`page_begin`, `page_expire`);
- данные страницы считаются один раз за запрос для трёх хуков; исходный `$pag` не изменяется;
- `declare(strict_types=1)` в файле функций.

## Файлы

```
seopagepro.setup.php            настройки, версия
seopagepro.header.tags.php      HEADER_TITLE, HEADER_META_DESCRIPTION
seopagepro.page.tags.php        PAGE_URL, PAGE_AUTHOR, PAGE_READ_TIME, RELATED_*
seopagepro.page.main.php        OG, Twitter, JSON-LD
inc/seopagepro.functions.php    все функции
lang/seopagepro.{ru,en,ua}.lang.php
```

Теги page.tpl прежние: `{PAGE_READ_TIME}`, `{PAGE_URL}`, `{PAGE_AUTHOR}`, блок `RELATED_PAGES` с
`{RELATED_ROW_URL}`, `{RELATED_ROW_TITLE}`, `{RELATED_ROW_DESC}`, `{RELATED_ROW_LINK_MAIN_IMAGE}`, `{RELATED_ROW_AUTHOR}`.
Старые функции `seopagepro_descriptionText_cleaning()`, `cot_estimate_read_time_pagepro()`, `get_seopagepro_main_first_image()` оставлены как обёртки.
Удалена `cot_extract_keywords_seopagepro()`.

## Не проверено

Тесты шли на заглушках Cotonti (SQLite, ваши данные страницы 2, ru/ua) и реальном коде pageimages; на живом Cotonti плагин не запускался.
Дерево вложенных категорий в хлебных крошках не строится (как и раньше - одна категория).
