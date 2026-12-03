# Table of Contents Page for Cotonti — v1.5.2

Управляемое оглавление: деревья из категорий, страниц и произвольных ссылок, ручная сортировка, иерархия, мультиязычность.

## Структура плагина

```
plugins/toc_page/
├── toc_page.setup.php
├── toc_page.global.php
├── toc_page.ajax.php
├── toc_page.admin.php
├── setup/   toc_page.install.sql, toc_page.uninstall.sql
├── inc/     toc_page.functions.php
├── js/      toc_page.js
├── css/     toc_page.css
├── tpl/     toc_page.admin.tpl, toc_page.tree.tpl, toc_page.tpl
└── lang/    toc_page.en.lang.php, toc_page.ru.lang.php
```

`tpl/toc_page.admin.tpl` и `lang/*.lang.php` в архив не входят — остаются ваши (новых языковых ключей нет, теги админ-шаблона не менялись).

## Обновление с 1.1.x–1.3.x

1. Распакуйте архив в `plugins/` с заменой.
2. **Удалите старые файлы**, они больше не используются: `plugins/toc_page/toc_page.functions.php` (теперь `inc/toc_page.functions.php`), `css/toc_page.tree.css`, `js/toc_page.tree.js`.
3. Если тема переопределяет шаблон (`themes/<тема>/plugins/toc_page.tree.tpl`) — удалите или обновите копию.
4. Очистите кэш: Администрирование → Другое → Кэш.

## Вывод дерева

```
<!-- IF {PHP|cot_plugin_active('toc_page')} -->
{PHP|cot_toc_page_render(1, 'toc_page.tree')}
<!-- ENDIF -->
```

Первый аргумент — ID дерева, второй — шаблон (`toc_page.tree` — сворачиваемое, `toc_page` — простой список).
Деревья можно выводить где угодно и сколько угодно раз.

## Ресурсы

CSS и JS подключаются через `Resources` (`toc_page_register_assets()`): из `cot_toc_page_render()` и из хука `global`
(чтобы дерево в шапке тоже получило стили). Файлы регистрируются только если существуют.

## Выбор дерева

На вкладках «Редактирование дерева» и «Переводы» дерево выбирается в селекторе сверху; автоматически дерево не открывается.

## Вкладка «Поиск элементов»

Админка → toc_page → «Поиск элементов»: поле «Название содержит» (поиск по `item_title`), фильтр по типу (категория / страница / свой URL) и по дереву. В результатах — ID, дерево, тип, название, родитель, на что ссылается, статус и кнопка «Редактировать»; «Назад» из редактирования возвращает в те же результаты.

## Лицензия

BSD
