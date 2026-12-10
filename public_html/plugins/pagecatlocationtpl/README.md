# pagecatlocationtpl 1.0.1 — Page Category Location Templates

Cotonti Siena 0.9.26+, PHP 8.x (`declare(strict_types=1)`, типизированные сигнатуры). Заменяет плагин `pagemycatheader`.

## RU

### Что делает
Подбирает в активной теме отдельные шаблоны шапки и подвала для модуля Page:

| Файл в теме | Когда используется |
|---|---|
| `header.page.{cat}.pagehasid.tpl` | страница (статья) категории `{cat}` |
| `header.page.{cat}.tpl` | список страниц категории `{cat}` |
| `footer.page.{cat}.pagehasid.tpl` | подвал страницы категории `{cat}` |
| `footer.page.{cat}.tpl` | подвал списка категории `{cat}` |

Пример для категории `news`: `themes/ВАША_ТЕМА/header.page.news.pagehasid.tpl`. Нет файла — работает стандартная шапка/подвал, ничего не ломается.

### Установка
1. Скопировать папку `pagecatlocationtpl` в `plugins/`.
2. Админка → Расширения → установить плагин.
3. **Включить `enablecustomhf`** (Конфигурация → Основные/Тема): без этой настройки Cotonti вообще не читает `header.$location.tpl`, плагин при выключенной настройке ничего не делает.
4. Положить свои `.tpl` в папку темы.

### Порядок выбора
Для страницы: `{cat}.pagehasid` → (если включено «fallback») `{cat}` → стандартный. Для списка: `{cat}` → стандартный. Если включено «наследование», то же повторяется для родительских категорий (ближайший родитель первым).

### Настройки
`enable_header`, `enable_footer`, `page_fallback`, `inherit_parents` (по умолчанию выкл.), `footer_reset_ext` (как в Market).

### Безопасность
- Параметры запроса (`id`, `al`, `c`, `m`, сегменты URL) импортируются через `cot_import`, затем категория сверяется с белым списком `Cot::$structure['page']`; в имя файла попадают только коды из структуры, проверенные regexp `^[A-Za-z0-9_-]+$` (никаких `..`, `/`, нулевых байтов).
- SQL только через подготовленные параметры; ограничены длины строк и число сегментов/родителей.
- Плагин не использует `include` по данным пользователя, `eval`, запись в файлы и вывод в браузер.
- Формы add/edit (`m=...`) не затрагиваются.
- В подвале исходный `location` восстанавливается, если своего футера нет (шапка могла его изменить).

### Миграция с pagemycatheader
Удалить старый плагин, поставить этот. Шаблоны `header.page.{cat}.tpl` / `.pagehasid.tpl` остаются прежними по именам.

### Что исключено
Шапка и подвал подменяются только при просмотре страницы и списка (режимы `main` и `list` модуля Page). Формы добавления и редактирования (`m=add`, `m=edit`) и служебный `m=counter` не затрагиваются, даже если в запросе есть `id`.

### Что проверено и что нет
Логика проверена на заглушках Cotonti (страница по id/alias, список по `c` и по URL, подмена и откат, наследование, отключение, попытки traversal). На живом Cotonti не запускалось. Допущения, которые стоит проверить у себя: поле `rpath` структуры — коды через точку (нужно только для наследования); сброс `ext` в подвале скопирован из Market (отключаемо).

## EN

### What it does
Picks per-category header/footer templates from the active theme for the Page module: `header|footer.page.{cat}.pagehasid.tpl` for a single page of category `{cat}`, `header|footer.page.{cat}.tpl` for that category's list. Missing file → the standard header/footer is used.

### Install
Copy `pagecatlocationtpl` to `plugins/`, install in the admin panel, **turn on `enablecustomhf`** (otherwise the plugin does nothing and Cotonti ignores location templates), add your `.tpl` files to the theme.

### Resolution order
Page: `{cat}.pagehasid` → (if enabled) `{cat}` → default. List: `{cat}` → default. With inheritance enabled, repeated for parent categories.

### Security
Request input goes through `cot_import` and is validated against the `Cot::$structure['page']` whitelist plus a strict `^[A-Za-z0-9_-]+$` regexp before touching a file name; prepared SQL only; no eval/include of user data/file writes/output; add/edit forms are untouched; the footer restores the original location when no footer template exists.

### Verification
Tested against Cotonti stubs only, not on a live install. Please verify the `rpath` format (inheritance only) and the `ext` reset in the footer (copied from Market, switchable).
