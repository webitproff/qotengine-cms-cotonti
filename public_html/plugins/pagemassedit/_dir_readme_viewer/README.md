
# Page Mass Edit — mass editing for the Page module

**Plugin for Cotonti v1.+**  
Provides a convenient interface for quick viewing and mass editing of page content.  
Allows changing titles, aliases, meta tags, keywords, authors, categories, statuses, dates, files, URLs, parsers, and any extra fields for multiple records simultaneously.


<img width="1536" height="1024" alt="Page Mass Edit — Plugin for Cotonti v1 mass editing for the Page module" src="https://github.com/user-attachments/assets/1766b84e-db1a-4f9c-ab25-b9daa38fe7ef" />

---
On August 10, 2026, **[integration with the xtradbrowpage plugin was added](https://github.com/webitproff/pagemassedit-cotonti/blob/main/INTEGRATION.md)**. 

for online stores based on the **[Market PRO v.5 module](https://github.com/webitproff/marketpro-cotonti)**, integration is paid. 

---

## Table of Contents

- [History and problem solved](#history-and-problem-solved)
- [Features](#features)
- [Requirements](#requirements)
- [Plugin structure](#plugin-structure)
- [Installation](#installation)
- [Plugin configuration in admin panel](#plugin-configuration-in-admin-panel)
- [Usage](#usage)
- [Administration panel (two tabs)](#administration-panel-two-tabs)
- [Detailed description of each file](#detailed-description-of-each-file)
- [Example of use](#example-of-use)
- [Troubleshooting](#troubleshooting)
- [License](#license)
- [Links](#links)

---

## History and problem solved

Cotonti site administrators often face the need to bulk update meta tags, change categories, or fix the statuses of dozens of pages. Built‑in tools allow editing only one record at a time, which takes a lot of time.

**Page Mass Edit** solves this problem: it displays all pages in a single table with filtering and search capabilities, and then allows making changes to several records simultaneously. The interface is intentionally made flexible — the administrator can hide unnecessary columns via settings, focusing only on the fields that need updating.

The plugin does not interfere with the logic of the `page` module — it only reads and writes data through the standard Cotonti API, preserving all permission checks and database integrity.

---

## Features

- **Two administration tabs:**
  - «Page list» — browse pages with search and filtering.
  - «Mass editing» — a table with the ability to simultaneously modify fields.
- **Powerful search and filtering:**
  - Search by title, text, description.
  - Filter by exact ID.
  - Category selection via a dropdown with Select2 support (including nesting and translation of categories by the i18n plugin).
  - Filter by status (all / pending / published / drafts).
- **Flexible configuration of displayed columns** — the administrator chooses which fields to show in the editing table:
  - ID, Title, Alias, Meta Title, Meta Description, Keywords, Author, Category, Status, Begin date, Expire date, File, URL, Parser, Modified, Delete.
  - A separate option enables/disables extra fields.
- **Mass editing** — changes are applied only to fields whose values have actually been modified (comparison with current data), preventing false updates.
- **Mass deletion** — ability to mark pages for deletion directly from the mass editing table.
- **Pagination** — on both tabs, with filter parameters preserved when navigating.
- **Plugin settings** — number of items per page, category blacklist (hidden from dropdowns).
- **Full localization** — Russian and English languages out of the box.

---

## Requirements

- **Cotonti v1.+** (current branch)
- **Module `page`** (must be installed and active)
- **PHP 8.5+**
- **MySQL 8.4+**
- Administrator rights to access the plugin control panel.

---

## Plugin structure

```
pagemassedit/
├── pagemassedit.setup.php           # Plugin registration and settings description
├── pagemassedit.admin.php           # Administration panel (tools hook)
├── pagemassedit.functions.php       # Helper functions (category dropdown)
├── lang/
│   ├── pagemassedit.ru.lang.php     # Russian language file
│   └── pagemassedit.en.lang.php     # English language file
└── tpl/
    └── pagemassedit.admin.tpl       # Admin panel template
```

---

## Installation

1. Download the plugin ZIP archive from the [official repository](https://github.com/webitproff/pagemassedit-cotonti).
2. Unpack the archive into the `plugins/` folder of your site.
3. Go to the Cotonti admin panel → **Extensions**.
4. Find **«Page Mass Edit»** and click **«Install»**.

The plugin is ready to use immediately — go to **Tools → Page Mass Edit**.

---

## Plugin configuration in admin panel

All settings are available at **Extensions → Page Mass Edit → Configuration**.

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `perpage` | string | `20` | Number of pages displayed per page in the list/table. |
| `blacklist_cats` | string | (empty) | Comma‑separated category codes that will be hidden in category selection dropdowns. |
| `show_id` | radio | `1` | Show «ID» column. |
| `show_title` | radio | `1` | Show «Title» column. |
| `show_alias` | radio | `1` | Show «Alias» column. |
| `show_metatitle` | radio | `1` | Show «Meta Title» column. |
| `show_metadesc` | radio | `1` | Show «Meta Description» column. |
| `show_keywords` | radio | `1` | Show «Keywords» column. |
| `show_author` | radio | `1` | Show «Author» column. |
| `show_cat` | radio | `1` | Show «Category» column. |
| `show_state` | radio | `1` | Show «Status» column. |
| `show_begin` | radio | `1` | Show «Begin date» column. |
| `show_expire` | radio | `1` | Show «Expire date» column. |
| `show_file` | radio | `1` | Show «File» column. |
| `show_url` | radio | `1` | Show «URL» column. |
| `show_parser` | radio | `1` | Show «Parser» column. |
| `show_updated` | radio | `1` | Show «Modified» column. |
| `show_delete` | radio | `1` | Show «Delete» column. |
| `show_extrafields` | radio | `1` | Show extra fields columns. |

Changing any of these options instantly affects the display of the mass editing table.

---

## Usage

### Browsing and searching pages

1. Go to **Tools → Page Mass Edit**.
2. The **«Page list»** tab will open.
3. You can:
   - Enter a search query in the «Search» field.
   - Select a category from the dropdown.
   - Specify an exact page ID.
   - Choose the search scope: title, title+text, description.
4. Click **«Filter»** — the table will update according to the criteria.

Results are shown in a table with columns: ID, Title (link to the page), Category, Author, Status. Pagination with highlighting of found words is provided.

### Mass editing of pages

1. Go to the **«Mass editing»** tab.
2. Use filters if needed (search, category, ID, status) to narrow down the list of pages.
3. Adjust column visibility in the plugin configuration (see above) — hide the fields you do not intend to change.
4. Make changes directly in the table fields. Each field can be edited independently.
5. Click **«Save changes»**.

**Important:** The plugin updates only those fields whose value actually differs from the current one. This saves resources and prevents false trigger firings (e.g., modification date update).

**Mass deletion:** in the «Delete» column, switch the radio button to «Yes» for pages you want to delete. When saving, they will be removed using the standard `page` module procedure (cache clearing, file handling, etc.).

---

## Administration panel (two tabs)

The panel is accessible via **Admin → Tools → Page Mass Edit**.

### «Page list» tab
- Search form with filtering by phrase, category, and ID.
- Table with links to pages, categories, authors, and statuses.
- Pagination preserving search parameters.
- Highlighting of found words in titles and text (when search is active).

### «Mass editing» tab
- A similar search and filtering form (including status filter).
- Table with columns selected by the administrator.
- Editing fields: text fields, dropdowns (category, status, file, parser), date selectors, checkboxes.
- Extra fields are automatically loaded and displayed according to their type.
- The «Save changes» button applies all made edits.
- Pagination retains filters and page number after saving.

---

## Detailed description of each file

### `pagemassedit.setup.php`

Registers the plugin in Cotonti and describes its settings.  
- **`[BEGIN_COT_EXT]` section** contains metadata: code, name, category, version, dependencies (`page`), access rights.  
- **`[BEGIN_COT_EXT_CONFIG]` section** lists all configuration parameters with order, type, default value, and description. These parameters automatically appear in the plugin settings form.

### `pagemassedit.admin.php`

The main file, connected via the `tools` hook. Implements all admin panel logic:

1. Includes necessary dependencies (`pagemassedit`, `page`, `functions.php`).
2. Determines the current tab and handles POST save requests.
3. **«Page list» tab:** builds an SQL query with a dynamic WHERE clause based on filters, fetches data, constructs a table, generates pagination and word highlighting, passes variables to the template.
4. **«Mass editing» tab:**
   - On `POST` with `a=update` starts a processing loop: loads current data for the submitted IDs, compares each field and writes only changed ones. Handles deletion.
   - On normal display builds a table, respecting column visibility settings. For each column, a corresponding input field is created (text, select, date, checkbox).
   - Supports extra fields via `cot_build_extrafields()`.

### `pagemassedit.functions.php`

Contains the helper function `cot_pagemassedit_selectcat_select2()`.  
It generates a category dropdown with Select2 support:

- Respects the category blacklist (`blacklist_cats` from settings).
- Checks access rights (`cot_auth`).
- Supports subcategory filtering.
- Integrates with the i18n plugin for translating category names.
- Outputs options with a `data-depth` attribute for correct hierarchy.

### Language files

**`pagemassedit.ru.lang.php`** and **`pagemassedit.en.lang.php`** contain all interface text strings: plugin name, tab names, field labels, messages, setting descriptions.

### Template `pagemassedit.admin.tpl`

HTML template with XTemplate blocks, using Bootstrap 5 (built into Cotonti). Includes:

- Tab switching via `nav-tabs`.
- Search forms with hidden fields to preserve admin area parameters.
- Data tables with conditional blocks for each column (`IF {SHOW_...}`).
- Pagination blocks.
- JavaScript for highlighting search words.

---

## Example of use

**Task:** update Meta Title and Meta Description for 50 pages from the «News» category, and change their status to «Published».

1. Open the «Page Mass Edit» panel, «Mass editing» tab.
2. In the filter, select the «News» category, status «All».
3. In the plugin settings, enable the «Meta Title», «Meta Description», «Status» columns; others can be temporarily hidden for convenience.
4. Make the necessary changes in the table cells. If needed, copy new values from an external editor.
5. Click «Save changes». The plugin will process only the fields that were changed and display the message «Pages updated: 50».

---

## Troubleshooting

- **Filter does not find pages.** Make sure the search criteria are correct. Check whether the category blacklist is hiding the desired category.
- **No visible result after saving changes.** You may have changed a field whose value matches the current one — in this case, the plugin deliberately does not execute a database query. Check the message about the number of updated records.
- **Extra fields are not displayed.** Enable the «Show extra fields» option in the plugin settings. Make sure that extra fields are indeed registered in the `page` module.
- **Category dropdown is empty.** Check the administrator's read permissions for categories. Make sure the blacklist (`blacklist_cats`) does not contain all categories.
- **After filtering, the URL gets messed up.** Use the «Filter» button instead of direct URL entry. The plugin correctly handles the form's hidden fields.
- **Incorrect operation of the category dropdown (Select2).**  
  The category selection in search and editing forms is implemented via the `cot_pagemassedit_selectcat_select2()` function, which uses the built‑in **Select2** library already included in Cotonti. For correct display and functioning, your admin theme must include styles and scripts similar to those provided below.  

  **Required styles (add to your admin theme's CSS):**  
  ```css
  /* Main container for a single select2 (not multiple) */
  .select2-container--default .select2-selection--single {
    background-color: var(--bs-body-bg, #fff);
    border: 1px solid var(--bs-border-color, #ced4da);
    border-radius: 0.375rem;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    height: 38px;
    display: flex;
    align-items: center;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }
  .select2-container--default .select2-selection--single:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    outline: 0;
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--bs-body-color, #212529);
    line-height: 1.5;
    padding-left: 0;
    padding-right: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100%;
    right: 0.75rem;
  }
  .select2-container--default .select2-results__options {
    max-height: 50vh !important;
    overflow-y: auto;
    background-color: var(--bs-body-bg, #fff);
    color: var(--bs-body-color, #212529);
  }
  .select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: var(--bs-link-hover-color, #FF5722);
    color: #fff;
  }
  .select2-container--default .select2-results__group {
    font-weight: bold;
    padding: 0.375rem 0.75rem;
    color: var(--bs-body-color, #212529);
    background-color: var(--bs-sidebar-bg, #f8f9fa);
  }
  /* Dark theme */
  [data-bs-theme="dark"] .select2-container--default .select2-selection--single {
    background-color: var(--bs-body-bg, #212529);
    border-color: var(--bs-sidebar-border, #444);
  }
  [data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--bs-body-color, #e9ecef);
  }
  [data-bs-theme="dark"] .select2-container--default .select2-results__options {
    background-color: var(--bs-body-bg, #212529);
    color: var(--bs-body-color, #e9ecef);
  }
  [data-bs-theme="dark"] .select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #343a40 !important;
    color: #fff;
  }
  [data-bs-theme="dark"] .select2-container--default .select2-results__group {
    color: var(--bs-body-color, #e9ecef);
  }
  ```

  **Required JavaScript (include in your admin theme):**  
  ```javascript
  $(document).ready(function () {
    const selectName = 'c';
    const selectSelector = 'select[name="' + selectName + '"]';
    $(selectSelector).select2({
      placeholder: "---",
      width: '100%',
      templateResult: function (state) {
        if (!state.id) return state.text;
        const depth = parseInt(state.element?.dataset?.depth || '0', 10);
        const text = state.text.trim();
        const indent = '\u00A0'.repeat(depth * 3);
        return depth === 0 ? $('<span><strong>' + text + '</strong></span>') : $('<span>' + indent + text + '</span>');
      },
      templateSelection: function (state) {
        return state.id ? state.text : state.text;
      }
    });
    $(selectSelector).on('select2:select', function (e) {
      const selectedText = e.params.data.text.trim();
      const containerId = $(this).attr('name');
      const renderedSelector = '#select2-' + containerId + '-container';
      $(renderedSelector).attr('title', selectedText);
    });
    const selectedOption = $(selectSelector).find(':selected');
    if (selectedOption.length) {
      const cleanTitle = selectedOption.text().trim();
      const containerId = $(selectSelector).attr('name');
      const renderedSelector = '#select2-' + containerId + '-container';
      $(renderedSelector).attr('title', cleanTitle);
    }
  });
  ```

  If after adding the styles and scripts the dropdown still displays incorrectly, check that your admin theme does not contain other styles for Select2 that may override these. Make sure jQuery and Select2 are loaded before the above code executes.

---

## License

BSD. Free use and modification with preservation of copyright.

---

## Links

- [Official GitHub repository](https://github.com/webitproff/pagemassedit-cotonti)
- [Plugin page on Cotonti Marketplace](https://abuyfile.com/ru/market/cotonti/plugs/pagemassedit)
- [Support forum](https://abuyfile.com/forums/cotonti/custom/plugs/)

---

# Page Mass Edit — массовое редактирование страниц модуля Page

**Плагин для Cotonti v1.+**  
Предоставляет удобный интерфейс для быстрого просмотра и массового редактирования контента страниц.  
Позволяет изменять заголовки, алиасы, мета-теги, ключевые слова, авторов, категории, статусы, даты, файлы, URL, парсеры и любые дополнительные поля (экстраполя) одновременно для нескольких записей.

---
10 августа 2026 года **[добавлена интеграция с плагином xtradbrowpage](https://github.com/webitproff/pagemassedit-cotonti/blob/main/INTEGRATION.md)**.  

Для интернет-магазинов на основе **[модуля Market PRO v.5](https://github.com/webitproff/marketpro-cotonti)** интеграция платная. 

---
## Оглавление

- [История создания и решаемая проблема](#история-создания-и-решаемая-проблема)
- [Возможности](#возможности)
- [Требования](#требования)
- [Структура плагина](#структура-плагина)
- [Установка](#установка)
- [Настройка плагина в админке](#настройка-плагина-в-админке)
- [Использование](#использование)
- [Административная панель (две вкладки)](#административная-панель-две-вкладки)
- [Подробное описание каждого файла](#подробное-описание-каждого-файла)
- [Пример использования](#пример-использования)
- [Устранение неполадок](#устранение-неполадок)
- [Лицензия](#лицензия)
- [Ссылки](#ссылки)

---

## История создания и решаемая проблема

Администраторы сайтов на Cotonti часто сталкиваются с необходимостью массово обновить мета‑теги, изменить категории или поправить статусы десятков страниц. Штатные инструменты позволяют редактировать только по одной записи за раз, что отнимает много времени.

**Page Mass Edit** решает эту задачу: он выводит все страницы в одной таблице с возможностью фильтрации и поиска, а затем позволяет вносить изменения в несколько записей одновременно. Интерфейс намеренно сделан гибким — администратор может скрывать ненужные колонки через настройки, фокусируясь только на тех полях, которые необходимо обновить.

Плагин не вмешивается в логику работы модуля `page` — он только читает и записывает данные через стандартное API Cotonti, сохраняя все проверки прав и целостность базы.

---

## Возможности

- **Две вкладки администрирования:**
  - «Список страниц» — просмотр страниц с поиском и фильтрацией.
  - «Массовое редактирование» — таблица с возможностью одновременного изменения полей.
- **Мощный поиск и фильтрация:**
  - Поиск по заголовку, тексту, описанию.
  - Фильтр по точному ID.
  - Выбор категории через выпадающий список с поддержкой Select2 (включая вложенность и перевод категорий плагином i18n).
  - Фильтр по статусу (все / на рассмотрении / опубликованы / черновики).
- **Гибкая настройка отображаемых колонок** — администратор выбирает, какие поля показывать в таблице редактирования:
  - ID, Заголовок, Алиас, Meta Title, Meta Description, Ключевые слова, Автор, Категория, Статус, Дата начала публикации, Дата окончания, Файл, URL, Парсер, Изменён, Удалить.
  - Отдельная опция включает/отключает экстраполя.
- **Массовое редактирование** — изменения применяются только к тем полям, значения которых были действительно изменены (сравнение с текущими данными), что исключает ложные обновления.
- **Массовое удаление** — возможность пометить страницы на удаление прямо из таблицы массового редактирования.
- **Пагинация** — на обеих вкладках, с сохранением параметров фильтра при переходах.
- **Настройки плагина** — количество элементов на странице, чёрный список категорий (скрываются из выпадающих списков).
- **Полная локализация** — русский и английский языки из коробки.

---

## Требования

- **Cotonti v1.+** (актуальная ветка)
- **Модуль `page`** (должен быть установлен и активен)
- **PHP 8.5+**
- **MySQL 8.4+**
- Права администратора для доступа к панели управления плагином.

---

## Структура плагина

```
pagemassedit/
├── pagemassedit.setup.php           # Регистрация плагина и описание настроек
├── pagemassedit.admin.php           # Административная панель (хук tools)
├── pagemassedit.functions.php       # Вспомогательные функции (выпадающий список категорий)
├── lang/
│   ├── pagemassedit.ru.lang.php     # Русский языковой файл
│   └── pagemassedit.en.lang.php     # Английский языковой файл
└── tpl/
    └── pagemassedit.admin.tpl       # Шаблон админ‑панели
```

---

## Установка

1. Скачайте ZIP‑архив плагина из [официального репозитория](https://github.com/webitproff/pagemassedit-cotonti).
2. Распакуйте архив в папку `plugins/` вашего сайта.
3. Зайдите в админ‑панель Cotonti → **Расширения**.
4. Найдите **«Page Mass Edit»** и нажмите **«Установить»**.

Плагин сразу готов к работе — перейдите в **Инструменты → Page Mass Edit**.

---

## Настройка плагина в админке

Все параметры доступны по пути **Расширения → Page Mass Edit → Конфигурация**.

| Параметр | Тип | По умолчанию | Описание |
|----------|-----|-------------|----------|
| `perpage` | string | `20` | Количество страниц, отображаемых на одной странице списка/таблицы. |
| `blacklist_cats` | string | (пусто) | Коды категорий через запятую, которые будут скрыты в выпадающих списках выбора категорий. |
| `show_id` | radio | `1` | Показывать колонку «ID». |
| `show_title` | radio | `1` | Показывать колонку «Заголовок». |
| `show_alias` | radio | `1` | Показывать колонку «Алиас». |
| `show_metatitle` | radio | `1` | Показывать колонку «Meta Title». |
| `show_metadesc` | radio | `1` | Показывать колонку «Meta Description». |
| `show_keywords` | radio | `1` | Показывать колонку «Ключевые слова». |
| `show_author` | radio | `1` | Показывать колонку «Автор». |
| `show_cat` | radio | `1` | Показывать колонку «Категория». |
| `show_state` | radio | `1` | Показывать колонку «Статус». |
| `show_begin` | radio | `1` | Показывать колонку «Начало публикации». |
| `show_expire` | radio | `1` | Показывать колонку «Окончание публикации». |
| `show_file` | radio | `1` | Показывать колонку «Файл». |
| `show_url` | radio | `1` | Показывать колонку «URL». |
| `show_parser` | radio | `1` | Показывать колонку «Парсер». |
| `show_updated` | radio | `1` | Показывать колонку «Изменён». |
| `show_delete` | radio | `1` | Показывать колонку «Удалить». |
| `show_extrafields` | radio | `1` | Показывать колонки дополнительных полей (экстраполя). |

Изменение любой из этих опций мгновенно влияет на отображение таблицы массового редактирования.

---

## Использование

### Просмотр и поиск страниц

1. Перейдите в **Инструменты → Page Mass Edit**.
2. Откроется вкладка **«Список страниц»**.
3. Вы можете:
   - Ввести поисковый запрос в поле «Поиск».
   - Выбрать категорию из выпадающего списка.
   - Указать точный ID страницы.
   - Выбрать область поиска: заголовок, заголовок+текст, описание.
4. Нажмите **«Фильтр»** — таблица обновится в соответствии с критериями.

Результаты отображаются в таблице с колонками: ID, Заголовок (ссылка на страницу), Категория, Автор, Статус. Предусмотрена пагинация с подсветкой найденных слов.

### Массовое редактирование страниц

1. Перейдите на вкладку **«Массовое редактирование»**.
2. При необходимости используйте фильтры (поиск, категория, ID, статус), чтобы сузить список страниц.
3. Настройте видимость колонок в конфигурации плагина (см. выше) — скройте те поля, которые не собираетесь менять.
4. Внесите изменения прямо в поля таблицы. Каждое поле можно редактировать независимо.
5. Нажмите **«Сохранить изменения»**.

**Важно:** Плагин обновляет только те поля, значение которых действительно отличается от текущего. Это экономит ресурсы и предотвращает ложные срабатывания триггеров (например, обновление даты изменения).

**Массовое удаление:** в столбце «Удалить» переключите радиокнопку в «Да» для страниц, которые нужно удалить. При сохранении они будут удалены через стандартную процедуру модуля `page` (с очисткой кеша, обработкой файлов и т.д.).

---

## Административная панель (две вкладки)

Панель доступна через **Админка → Инструменты → Page Mass Edit**.

### Вкладка «Список страниц»
- Форма поиска с возможностью фильтрации по фразе, категории и ID.
- Таблица со ссылками на страницы, категориями, авторами и статусами.
- Пагинация с сохранением параметров поиска.
- Подсветка найденных слов в заголовках и тексте (при включённом поиске).

### Вкладка «Массовое редактирование»
- Аналогичная форма поиска и фильтрации (включая фильтр по статусу).
- Таблица с выбранными администратором колонками.
- Поля для редактирования: текстовые поля, выпадающие списки (категория, статус, файл, парсер), селекторы дат, чекбоксы.
- Экстраполя автоматически подгружаются и отображаются в соответствии с их типом.
- Кнопка «Сохранить изменения» применяет все сделанные правки.
- Пагинация сохраняет фильтры и номер страницы после сохранения.

---

## Подробное описание каждого файла

### `pagemassedit.setup.php`

Регистрирует плагин в Cotonti и описывает его настройки.  
- **Секция `[BEGIN_COT_EXT]`** содержит метаданные: код, имя, категорию, версию, зависимости (`page`), права доступа.  
- **Секция `[BEGIN_COT_EXT_CONFIG]`** перечисляет все параметры конфигурации с указанием порядка, типа, значения по умолчанию и описания. Эти параметры автоматически появляются в форме настроек плагина.

### `pagemassedit.admin.php`

Главный файл, подключаемый через хук `tools`. Реализует всю логику админ‑панели:

1. Подключает необходимые зависимости (`pagemassedit`, `page`, `functions.php`).
2. Определяет текущую вкладку и обрабатывает POST‑запросы сохранения.
3. **Вкладка «Список страниц»:** формирует SQL‑запрос с динамическим WHERE в зависимости от фильтров, получает данные, строит таблицу, генерирует пагинацию, подсветку слов, передаёт переменные в шаблон.
4. **Вкладка «Массовое редактирование»:**
   - При `POST` с `a=update` запускает цикл обработки: загружает текущие данные для переданных ID, сравнивает каждое поле и записывает только изменившиеся. Обрабатывает удаление.
   - При обычном отображении строит таблицу, учитывая настройки видимости колонок. Для каждой колонки создаётся соответствующее поле ввода (текст, select, дата, чекбокс).
   - Поддерживает экстраполя через вызов `cot_build_extrafields()`.

### `pagemassedit.functions.php`

Содержит вспомогательную функцию `cot_pagemassedit_selectcat_select2()`.  
Она генерирует выпадающий список категорий с поддержкой Select2:

- Поддерживает черный список категорий (`blacklist_cats` из настроек).
- Учитывает права доступа (`cot_auth`).
- Поддерживает фильтрацию по подкатегории.
- Интегрируется с плагином i18n для перевода названий категорий.
- Выводит опции с атрибутом `data-depth` для корректной иерархии.

### Языковые файлы

**`pagemassedit.ru.lang.php`** и **`pagemassedit.en.lang.php`** содержат все текстовые строки интерфейса: названия плагина, вкладок, подписи полей, сообщения, описания настроек.

### Шаблон `pagemassedit.admin.tpl`

HTML‑шаблон с блоками XTemplate, использующий Bootstrap 5 (встроен в Cotonti). Включает:

- Переключение вкладок через `nav-tabs`.
- Формы поиска с скрытыми полями для сохранения параметров админки.
- Таблицы данных с условными блоками для каждой колонки (`IF {SHOW_...}`).
- Блоки пагинации.
- JavaScript для подсветки поисковых слов.

---

## Пример использования

**Задача:** необходимо обновить Meta Title и Meta Description у 50 страниц из категории «Новости», а также изменить их статус на «Опубликован».

1. Откройте панель «Page Mass Edit», вкладка «Массовое редактирование».
2. В фильтре выберите категорию «Новости», статус «Все».
3. В настройках плагина включите показ колонок «Meta Title», «Meta Description», «Статус», остальные можно временно скрыть для удобства.
4. Внесите нужные изменения в ячейках таблицы. При необходимости скопируйте новые значения из внешнего редактора.
5. Нажмите «Сохранить изменения». Плагин обработает только те поля, которые были изменены, и выведет сообщение «Обновлено страниц: 50».

---

## Устранение неполадок

- **Фильтр не находит страницы.** Убедитесь, что критерии поиска заданы корректно. Проверьте, не активен ли чёрный список категорий, скрывающий нужную категорию.
- **После сохранения изменений не видно результата.** Возможно, вы изменили поле, значение которого совпадает с текущим — в этом случае плагин специально не выполняет запрос к базе. Проверьте сообщение о количестве обновлённых записей.
- **Не отображаются экстраполя.** Включите опцию «Показывать экстраполя» в настройках плагина. Убедитесь, что в модуле `page` действительно зарегистрированы дополнительные поля.
- **Выпадающий список категорий пуст.** Проверьте права администратора на чтение категорий. Убедитесь, что чёрный список (`blacklist_cats`) не содержит всех категорий.
- **После фильтрации сбивается адресная строка.** Используйте кнопку «Фильтр» вместо прямого ввода URL. Плагин корректно обрабатывает скрытые поля формы.
- **Некорректная работа выпадающего списка категорий (Select2).**  
  Выбор категорий в формах поиска и редактирования реализован через функцию `cot_pagemassedit_selectcat_select2()`, использующую штатную библиотеку **Select2**, которая уже включена в Cotonti. Для корректного отображения и функционирования в теме вашей админки должны быть определены стили и скрипты, аналогичные приведённым ниже.  

  **Необходимые стили (добавьте в CSS вашей админ-темы):**  
  ```css
  /* Основной контейнер для одиночного select2 (не multiple) */
  .select2-container--default .select2-selection--single {
    background-color: var(--bs-body-bg, #fff);
    border: 1px solid var(--bs-border-color, #ced4da);
    border-radius: 0.375rem;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    height: 38px;
    display: flex;
    align-items: center;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
  }
  .select2-container--default .select2-selection--single:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    outline: 0;
  }
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--bs-body-color, #212529);
    line-height: 1.5;
    padding-left: 0;
    padding-right: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100%;
    right: 0.75rem;
  }
  .select2-container--default .select2-results__options {
    max-height: 50vh !important;
    overflow-y: auto;
    background-color: var(--bs-body-bg, #fff);
    color: var(--bs-body-color, #212529);
  }
  .select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: var(--bs-link-hover-color, #FF5722);
    color: #fff;
  }
  .select2-container--default .select2-results__group {
    font-weight: bold;
    padding: 0.375rem 0.75rem;
    color: var(--bs-body-color, #212529);
    background-color: var(--bs-sidebar-bg, #f8f9fa);
  }
  /* Тёмная тема */
  [data-bs-theme="dark"] .select2-container--default .select2-selection--single {
    background-color: var(--bs-body-bg, #212529);
    border-color: var(--bs-sidebar-border, #444);
  }
  [data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--bs-body-color, #e9ecef);
  }
  [data-bs-theme="dark"] .select2-container--default .select2-results__options {
    background-color: var(--bs-body-bg, #212529);
    color: var(--bs-body-color, #e9ecef);
  }
  [data-bs-theme="dark"] .select2-container--default .select2-results__option--highlighted[aria-selected] {
    background-color: #343a40 !important;
    color: #fff;
  }
  [data-bs-theme="dark"] .select2-container--default .select2-results__group {
    color: var(--bs-body-color, #e9ecef);
  }
  ```

  **Необходимый JavaScript (подключите в админ-теме):**  
  ```javascript
  $(document).ready(function () {
    const selectName = 'c';
    const selectSelector = 'select[name="' + selectName + '"]';
    $(selectSelector).select2({
      placeholder: "---",
      width: '100%',
      templateResult: function (state) {
        if (!state.id) return state.text;
        const depth = parseInt(state.element?.dataset?.depth || '0', 10);
        const text = state.text.trim();
        const indent = '\u00A0'.repeat(depth * 3);
        return depth === 0 ? $('<span><strong>' + text + '</strong></span>') : $('<span>' + indent + text + '</span>');
      },
      templateSelection: function (state) {
        return state.id ? state.text : state.text;
      }
    });
    $(selectSelector).on('select2:select', function (e) {
      const selectedText = e.params.data.text.trim();
      const containerId = $(this).attr('name');
      const renderedSelector = '#select2-' + containerId + '-container';
      $(renderedSelector).attr('title', selectedText);
    });
    const selectedOption = $(selectSelector).find(':selected');
    if (selectedOption.length) {
      const cleanTitle = selectedOption.text().trim();
      const containerId = $(selectSelector).attr('name');
      const renderedSelector = '#select2-' + containerId + '-container';
      $(renderedSelector).attr('title', cleanTitle);
    }
  });
  ```

  Если после добавления стилей и скриптов список всё ещё отображается некорректно, проверьте, что в вашей админ-теме не используются другие стили для Select2, которые могут переопределять данные. Перепроверьте, что jQuery и Select2 загружаются до выполнения приведённого кода.

---

## Лицензия

BSD. Свободное использование и модификация при сохранении авторских прав.

---

## Ссылки

- [Официальный репозиторий GitHub](https://github.com/webitproff/pagemassedit-cotonti)
- [Страница плагина на Cotonti Marketplace](https://abuyfile.com/ru/market/cotonti/plugs/pagemassedit)
- [Поддержка на форуме](https://abuyfile.com/forums/cotonti/custom/plugs/)


---  



---

# Deep Integration of Page Mass Edit and xtradbrowpage: A Complete Guide

**Author:** webitproff  
**Date:** August 10, 2026

---

## Table of Contents

1. [Introduction](#introduction)
2. [Overview of the Plugins](#overview-of-the-plugins)
   - 2.1. Page Mass Edit – Mass Editing of Pages
   - 2.2. xtradbrowpage – Custom Tables and Extrafields
3. [The Problem Without Integration](#the-problem-without-integration)
4. [Integration Architecture](#integration-architecture)
   - 4.1. Hooks – The Key Mechanism of Cotonti
   - 4.2. List of Hooks Used
   - 4.3. Separation of Concerns
5. [Step-by-Step Implementation](#step-by-step-implementation)
   - 5.1. Modifying pagemassedit to Support Hooks
   - 5.2. Handler Files in xtradbrowpage
     - 5.2.1. sql.fields – Adding Columns and JOIN
     - 5.2.2. flags – Setting a Visibility Flag
     - 5.2.3. headers – Table Headers
     - 5.2.4. loop – Outputting Data in Rows
     - 5.2.5. save – Saving Data
6. [Challenges and Their Solutions](#challenges-and-their-solutions)
   - 6.1. Disappearance of Standard Extrafields
   - 6.2. count() Error When Saving
   - 6.3. Default Values Instead of Actual Data
   - 6.4. Problem with Unchecking a Checkbox
   - 6.5. Protection Against Missing Columns
7. [Result](#result)
8. [Conclusion](#conclusion)

---

## Introduction

Cotonti is a powerful and flexible CMS built on a plugin and hook architecture. When developing large projects, there is often a need not only to manage standard module fields but also to extend them with custom data structures. The **Page Mass Edit** and **xtradbrowpage** plugins are a vivid example of how two independent extensions can combine into a single working tool without modifying each other's source code.

In this article, we will examine both plugins in detail, the history of their creation, their technical architecture, and most importantly — **the process of mutual integration** via Cotonti hooks. I will show how to ensure the display, editing, and saving of arbitrary extrafields in a mass editing form, and how to overcome the challenges that arise. The material includes ready-to-use code snippets and explanations that will help developers apply a similar approach in their own projects.

---

## Overview of the Plugins

### 2.1. Page Mass Edit – Mass Editing of Pages

**Page Mass Edit** is an administrative plugin that provides a convenient interface for quickly viewing and mass-editing pages of the `page` module. It adds two tabs under the "Tools" section:

- **Page List** – search by title, text, and description, filtering by category (with Select2 support) and status, pagination, highlighting of found words.
- **Mass Edit** – a table where the administrator can simultaneously modify titles, aliases, meta tags, keywords, authors, categories, statuses, publication dates, files, URLs, parsers, as well as **extrafields of the page module**.

Key features:

- Flexible column visibility settings via the plugin configuration.
- Comparison of new values with current ones – only actually changed fields are updated.
- Mass deletion of pages using the standard `PageControlService`.
- A custom `cot_pagemassedit_selectcat_select2` function for category selection, taking into account a blacklist and i18n integration.

The plugin uses the `tools` hook to embed itself into the admin panel and does not affect the logic of the `page` module.

### 2.2. xtradbrowpage – Custom Tables and Extrafields

**xtradbrowpage** allows you to extend pages with an arbitrary set of fields that are stored in a separate table linked to `cot_pages` via a foreign key. In essence, it enables the creation of **additional extrafields** without touching the core structure of the `page` module.

The plugin registers its own table (`cot_xtradbrowpage`), hooks into standard page editing and display events, and provides:

- `xtradbrowpage_load()` and `xtradbrowpage_save()` functions for working with data.
- Integration with the page editing form via hooks like `page.edit.tags`, `page.edit.update.done`, etc.
- Output of saved data in the page template through `page.tags` and `pagetags.main`.
- Support for all extrafield types: input, textarea, select, checkbox, datetime, file, country, range, checklistbox, etc.

The main advantage is that the data does not touch the system table `cot_pages`, which increases security and simplifies migrations.

---

## The Problem Without Integration

Originally, Page Mass Edit could only work with standard `cot_pages` fields and its extrafields. Users who had installed `xtradbrowpage` could not see their additional fields in the mass editing interface. They had to open each page individually to change values, which negated the whole idea of mass processing.

Thus, the need arose to "make friends" between the two plugins so that:

- Columns from `xtradbrowpage` would appear in the mass editing table.
- The values in those columns would correspond to the actual data stored in `cot_xtradbrowpage`, not the default values.
- Changes made in the form would be correctly saved, including complex field types (checklistbox, checkbox, datetime).

The solution became **deep integration based on Cotonti hooks**, which does not require modifying the source code of `pagemassedit` each time `xtradbrowpage` is updated (and vice versa).

---

## Integration Architecture

### 4.1. Hooks – The Key Mechanism of Cotonti

Cotonti allows extending the functionality of the core and modules through **hooks**. A hook is a point in the code where the system looks for registered handlers and executes them (via `include`). Handlers have access to all variables in the current scope, providing unlimited possibilities for modifying behavior.

For example, the call:

```php
/* === Hook === */
foreach (cot_getextplugins('myext.some.event') as $pl) {
    include $pl;
}
/* ===== */
```

enables any plugin that has registered a file with the header `Hooks=myext.some.event` to execute its code at that point.

### 4.2. List of Hooks Used

To integrate `xtradbrowpage` with `pagemassedit`, five custom hooks were created in `pagemassedit.admin.php`:

1. **pagemassedit.massedit.sql.fields** – allows adding columns to the SQL query and flagging the need for a `LEFT JOIN`.
2. **pagemassedit.massedit.flags** – adds visibility flags for the template (e.g., `SHOW_XTRA`).
3. **pagemassedit.massedit.headers** – adds column headers to the table.
4. **pagemassedit.massedit.loop** – runs in a loop for each row, enabling output of additional field values.
5. **pagemassedit.massedit.save** – called after standard fields are saved, giving an opportunity to save data from other tables.

All handlers are placed in the `plugins/xtradbrowpage/` folder and are automatically included when the plugin is active.

### 4.3. Separation of Concerns

- **pagemassedit** remains responsible for building the form, filtering, standard fields, and `cot_pages` extrafields. It provides hooks but knows nothing about the existence of `xtradbrowpage`.
- **xtradbrowpage** in its handlers adds columns, headers, data rows, and implements saving. When the plugin is disabled, the hooks stop working, and `pagemassedit` returns to working only with standard fields.

---

## Step-by-Step Implementation

### 5.1. Modifying pagemassedit to Support Hooks

In the file `pagemassedit.admin.php`, inside the `if ($tab === 'massedit')` block, five hooks were added at strictly defined places.

**Example: the `sql.fields` hook**

```php
$selectFields = array_unique($selectFields);
$needXtraJoin = false;
/* === Hook === */
foreach (cot_getextplugins('pagemassedit.massedit.sql.fields') as $pl) {
    include $pl;
}
/* ===== */

// Separate own and external fields
$pageFields = [];
$joinFields = [];
foreach ($selectFields as $field) {
    if (strpos($field, '.') !== false) {
        $joinFields[] = $field;
    } else {
        $pageFields[] = $field;
    }
}
// Protection against missing columns only for $db_pages
$realColumns = Cot::$db->query("SHOW COLUMNS FROM $db_pages")->fetchAll(PDO::FETCH_COLUMN);
$pageFields = array_intersect($pageFields, $realColumns);

$selectFields = array_merge($pageFields, $joinFields);
$sqlFields = implode(', ', $selectFields);

if ($needXtraJoin) {
    $items = Cot::$db->query(
        "SELECT $sqlFields FROM $db_pages
         LEFT JOIN $needXtraJoin ON $db_pages.page_id = $needXtraJoin.itempagid
         WHERE $sqlwhere ORDER BY page_id DESC LIMIT $d, $perPage",
        $params
    )->fetchAll();
} else {
    $items = Cot::$db->query(
        "SELECT $sqlFields FROM $db_pages WHERE $sqlwhere ORDER BY page_id DESC LIMIT $d, $perPage",
        $params
    )->fetchAll();
}
```

Notice the protection against missing columns: it is applied only to fields without a dot (those belonging to `cot_pages`), so that `xtradbrowpage.*` is not accidentally removed.

The other hooks are placed similarly in the corresponding places.

### 5.2. Handler Files in xtradbrowpage

#### 5.2.1. sql.fields – Adding Columns and JOIN

File `xtradbrowpage.pagemassedit.massedit.sql.fields.php`:

```php
<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=pagemassedit.massedit.sql.fields
Order=10
[END_COT_EXT]
==================== */
defined('COT_CODE') or die('Wrong URL');
require_once cot_incfile('xtradbrowpage', 'plug');

// Add all columns of the xtradbrowpage table to the general field list
$selectFields[] = Cot::$db->xtradbrowpage . '.*';
// Tell pagemassedit that a LEFT JOIN with this table is needed
$needXtraJoin = Cot::$db->xtradbrowpage;
```

It adds `cot_xtradbrowpage.*` to the list of selected fields and sets the `$needXtraJoin` variable so that `pagemassedit` performs a `LEFT JOIN`.

#### 5.2.2. flags – Setting a Visibility Flag

```php
$t->assign('SHOW_XTRA', 1);
```

#### 5.2.3. headers – Table Headers

```php
$extrafields = xtradbrowpage_getExtrafields();
if (!empty($extrafields)) {
    foreach ($extrafields as $exfld) {
        $t->assign('XTRA_HEADER_TITLE', htmlspecialchars(cot_extrafield_title($exfld, 'xtra_')));
        $t->parse('MAIN.XTRA_HEADER');
    }
}
```

#### 5.2.4. loop – Outputting Data in Rows

File `xtradbrowpage.pagemassedit.massedit.loop.php`:

```php
$extrafields = xtradbrowpage_getExtrafields();
if (!empty($extrafields)) {
    foreach ($extrafields as $exfld) {
        $fname = $exfld['field_name'];
        $value = $row[$fname] ?? null;               // value from SQL (thanks to JOIN)
        $inputName = 'rxtra_' . $fname . '[' . $id . ']';
        $fieldHtml = cot_build_extrafields($inputName, $exfld, $value);
        $t->assign('XTRA_COLUMN_HTML', $fieldHtml);
        $t->parse('MAIN.MANAGE_ROW.XTRA_COLUMN');
    }
}
```

Here `$row` is the current row from the combined SQL query, and `$id` is the page identifier. The function `cot_build_extrafields` generates the HTML input field according to its type (input, select, datetime, etc.).

#### 5.2.5. save – Saving Data

Final working version of `xtradbrowpage.pagemassedit.massedit.save.php`:

```php
if (!empty($ids)) {
    $extrafields = xtradbrowpage_getExtrafields();
    if (empty($extrafields)) return;

    foreach ($ids as $id) {
        $id = (int)$id;
        $xtra_data = xtradbrowpage_load($id) ?: [];
        $data = [];
        $changed = false;

        foreach ($extrafields as $exfld) {
            $fname    = $exfld['field_name'];
            $postKey  = 'rxtra_' . $fname;
            $oldValue = $xtra_data[$fname] ?? '';
            $newValue = $oldValue;

            if ($exfld['field_type'] == 'checkbox') {
                // Checkbox is not sent if unchecked
                $newValue = isset($_POST[$postKey][$id]) ? 1 : 0;
            } elseif (isset($_POST[$postKey][$id])) {
                $raw = $_POST[$postKey][$id];
                switch ($exfld['field_type']) {
                    case 'checklistbox':
                        if (is_array($raw)) {
                            unset($raw['nullval']);
                            $newValue = implode(',', $raw);
                        } else {
                            $newValue = '';
                        }
                        break;
                    case 'datetime':
                        // assembly of timestamp from array
                        // ...
                        break;
                    default:
                        $newValue = is_array($raw) ? implode(',', $raw) : trim($raw);
                }
            } else {
                $newValue = $oldValue;
            }

            $data[$fname] = $newValue;
            if ($newValue != $oldValue) $changed = true;
        }

        if ($changed) {
            xtradbrowpage_save($id, $data);
        }
    }
    cot_extrafield_movefiles();
}
```

This code correctly handles all field types, including `checkbox`, `checklistbox`, `datetime`. For `checkbox`, the presence of the key in `$_POST` is explicitly checked, allowing the uncheck to be saved.

---

## Challenges and Their Solutions

### 6.1. Disappearance of Standard Extrafields

**Problem:** when `xtradbrowpage` was active, the page extrafields vanished from the mass editing form.

**Cause:** the `sql.fields` hook was overwriting `$items` by executing its own query with a `LEFT JOIN`, after which `pagemassedit` performed a second query without the JOIN, which did not contain `xtradbrowpage` data and overrode `$items`.

**Solution:** the hook only adds fields and sets a flag; the actual query is always executed by `pagemassedit`, but with consideration of `$needXtraJoin`.

### 6.2. count() Error When Saving

**Problem:** when saving fields of type `checklistbox`, an error occurred: `count(): Argument #1 ($value) must be of type Countable|array`.

**Cause:** `cot_import_extrafields` uses `cot_import(..., 'ARR')`, which returns `null` if the field is not submitted; the subsequent `count(null)` causes the error.

**Solution:** completely abandon `cot_import_extrafields` in the `save` handler and manually process all field types, as shown in section 5.2.5.

### 6.3. Default Values Instead of Actual Data

**Problem:** after performing a `LEFT JOIN`, the table displayed default values instead of the real data from `cot_xtradbrowpage`.

**Cause:** the protection against missing columns (`array_intersect` with `SHOW COLUMNS`) removed `xtradbrowpage.*` because that column does not exist in `cot_pages`.

**Solution:** split `$selectFields` into "own" (without a dot) and "external" (with a dot), filter only the "own" ones, then merge them back together.

### 6.4. Problem with Unchecking a Checkbox

**Problem:** when a checkbox was unchecked, the value was not saved – the checkbox remained checked after page refresh.

**Cause:** `isset($_POST[...][$id])` returned `false` for an unchecked checkbox, and the code in the `else` block assigned `$newValue = $oldValue` (i.e., kept it as 1).

**Solution:** move the `checkbox` handling before the general `if (isset(...))` and explicitly set `$newValue = 0` when the key is absent.

### 6.5. Protection Against Missing Columns

In `pagemassedit.admin.php`, a check `SHOW COLUMNS FROM $db_pages` with a subsequent `array_intersect` was added, but with the exclusion of fields containing a dot. This ensures that system fields (if accidentally removed) do not cause an error, while at the same time not affecting fields from joined tables.

---

## Result

After implementing all the described changes, both plugins work in harmony:

- In the **Page Mass Edit** mass editing interface, **all** `xtradbrowpage` fields are displayed with their actual values from the database.
- All extrafield types are supported: text fields, textarea, select, checkbox, datetime, country, range, checklistbox, file.
- Saving works for both standard `page` fields and `xtradbrowpage` fields, including unchecking checkboxes and clearing checklistbox.
- When `xtradbrowpage` is disabled, the mass editing continues to work correctly, only with `cot_pages` fields.
- The code remains clean and extensible: other plugins can similarly use `pagemassedit` hooks to add their own fields.

---

## Conclusion

Integrating two plugins via Cotonti hooks is a powerful and flexible approach that avoids tight coupling. We have demonstrated how, with a few hooks and thoughtful handlers, you can combine the capabilities of mass editing and custom extrafield tables, solving a number of non-trivial problems along the way.

This example can serve as a template for developers who wish to extend their plugins’ functionality or integrate with other Cotonti extensions. By using hooks, you create an open architecture that will live and evolve without the need to rewrite existing code.

---

**Links to the plugins and documentation:**

- [Page Mass Edit on GitHub](https://github.com/webitproff/pagemassedit-cotonti)
- [xtradbrowpage on GitHub](https://github.com/webitproff/xtradbrowpage-cotonti)

---

---

# Глубокая интеграция Page Mass Edit и xtradbrowpage: полное руководство

**Автор:** webitproff  
**Дата:** 10 августа 2026 г.

---

## Оглавление

1. [Введение](#введение)
2. [Обзор плагинов](#обзор-плагинов)
   - 2.1. Page Mass Edit — массовое редактирование страниц
   - 2.2. xtradbrowpage — собственные таблицы и экстраполя
3. [Проблематика без интеграции](#проблематика-без-интеграции)
4. [Архитектура интеграции](#архитектура-интеграции)
   - 4.1. Хуки — ключевой механизм Cotonti
   - 4.2. Список задействованных хуков
   - 4.3. Разделение ответственности
5. [Пошаговая реализация](#пошаговая-реализация)
   - 5.1. Модификация pagemassedit для поддержки хуков
   - 5.2. Файлы обработчиков в xtradbrowpage
     - 5.2.1. sql.fields – добавление колонок и JOIN
     - 5.2.2. flags – установка флага видимости
     - 5.2.3. headers – заголовки таблицы
     - 5.2.4. loop – вывод данных в строках
     - 5.2.5. save – сохранение данных
6. [Трудности и их решение](#трудности-и-их-решение)
   - 6.1. Пропадание стандартных экстраполей
   - 6.2. Ошибка count() при сохранении
   - 6.3. Значения по умолчанию вместо реальных данных
   - 6.4. Проблема со снятием чекбокса
   - 6.5. Защита от отсутствующих колонок
7. [Результат](#результат)
8. [Заключение](#заключение)

---

## Введение

Cotonti — мощная и гибкая CMS, основанная на архитектуре плагинов и хуков. При развитии крупных проектов часто возникает потребность не только управлять стандартными полями модулей, но и расширять их собственными структурами данных. Плагины **Page Mass Edit** и **xtradbrowpage** являются ярким примером того, как два независимых расширения могут объединиться в единый рабочий инструмент, не изменяя исходный код друг друга.

В этой статье мы подробно разберём оба плагина, историю их появления, техническую архитектуру и, главное, — **процесс взаимной интеграции** через хуки Cotonti. Я покажу, как обеспечить отображение, редактирование и сохранение произвольных экстраполей в массовой форме, и как преодолеть возникающие трудности. Материал содержит готовые фрагменты кода и объяснения, которые помогут разработчикам применить аналогичный подход в своих проектах.

---

## Обзор плагинов

### 2.1. Page Mass Edit — массовое редактирование страниц

**Page Mass Edit** — административный плагин, предоставляющий удобный интерфейс для быстрого просмотра и массового редактирования страниц модуля `page`. Он добавляет в раздел «Инструменты» две вкладки:

- **Список страниц** — поиск по заголовку, тексту и описанию, фильтрация по категории (с поддержкой Select2) и статусу, пагинация, подсветка найденных слов.
- **Массовое редактирование** — таблица, в которой администратор может одновременно изменять заголовки, алиасы, мета-теги, ключевые слова, авторов, категории, статусы, даты публикации, файлы, URL, парсеры, а также **экстраполя модуля page**.

Ключевые возможности:

- Гибкая настройка видимости колонок через конфигурацию плагина.
- Сравнение новых значений с текущими — обновляются только действительно изменённые поля.
- Массовое удаление страниц с использованием стандартного сервиса `PageControlService`.
- Собственная функция `cot_pagemassedit_selectcat_select2` для выбора категорий с учётом черного списка и интеграции с i18n.

Плагин использует хук `tools` для встраивания в админ‑панель и не затрагивает логику модуля `page`.

### 2.2. xtradbrowpage — собственные таблицы и экстраполя

**xtradbrowpage** позволяет расширить страницы произвольным набором полей, которые хранятся в отдельной таблице, связанной с `cot_pages` через внешний ключ. Фактически, он даёт возможность создавать **дополнительные экстраполя**, не вмешиваясь в основную структуру модуля `page`.

Плагин регистрирует свою таблицу (`cot_xtradbrowpage`), подключается к стандартным событиям редактирования и отображения страниц, предоставляя:

- Функции `xtradbrowpage_load()` и `xtradbrowpage_save()` для работы с данными.
- Интеграцию с формой редактирования страницы через хуки `page.edit.tags`, `page.edit.update.done` и т.д.
- Вывод сохранённых данных в шаблоне страницы через `page.tags` и `pagetags.main`.
- Поддержку всех типов экстраполей: input, textarea, select, checkbox, datetime, file, country, range, checklistbox и т.д.

Главное преимущество — данные не затрагивают системную таблицу `cot_pages`, что повышает безопасность и упрощает миграции.

---

## Проблематика без интеграции

Изначально Page Mass Edit умел работать только со стандартными полями `cot_pages` и её экстраполями. Пользователи, установившие `xtradbrowpage`, не видели свои дополнительные поля в массовом редактировании. Им приходилось открывать каждую страницу отдельно, чтобы изменить значения, что сводило на нет саму идею массовой обработки.

Таким образом, возникла потребность «подружить» два плагина, чтобы:

- В таблице массового редактирования появились колонки из `xtradbrowpage`.
- Значения этих колонок соответствовали реальным данным, сохранённым в `cot_xtradbrowpage`, а не значениям по умолчанию.
- Изменения, сделанные в форме, корректно сохранялись, включая сложные типы полей (checklistbox, checkbox, datetime).

Решением стала **глубокая интеграция на основе хуков Cotonti**, которая не требует модификации исходного кода `pagemassedit` при каждом обновлении `xtradbrowpage` (и наоборот).

---

## Архитектура интеграции

### 4.1. Хуки — ключевой механизм Cotonti

Cotonti позволяет расширять функциональность ядра и модулей через **хуки**. Хук — это точка в коде, в которой система ищет зарегистрированные обработчики и выполняет их (через `include`). Обработчики имеют доступ ко всем переменным текущей области видимости, что даёт неограниченные возможности для модификации поведения.

Например, вызов:

```php
/* === Hook === */
foreach (cot_getextplugins('myext.some.event') as $pl) {
    include $pl;
}
/* ===== */
```

позволяет любому плагину, зарегистрировавшему файл с хедером `Hooks=myext.some.event`, выполнить свой код в этой точке.

### 4.2. Список задействованных хуков

Для интеграции `xtradbrowpage` с `pagemassedit` были созданы пять пользовательских хуков в `pagemassedit.admin.php`:

1. **pagemassedit.massedit.sql.fields** – позволяет добавлять колонки в SQL‑запрос и сообщать о необходимости `LEFT JOIN`.
2. **pagemassedit.massedit.flags** – добавляет флаги видимости для шаблона (например, `SHOW_XTRA`).
3. **pagemassedit.massedit.headers** – добавляет заголовки колонок в таблицу.
4. **pagemassedit.massedit.loop** – выполняется в цикле для каждой строки, позволяет выводить значения дополнительных полей.
5. **pagemassedit.massedit.save** – вызывается после сохранения стандартных полей, давая возможность сохранить данные из других таблиц.

Все обработчики размещаются в папке `plugins/xtradbrowpage/` и автоматически подключаются при активном плагине.

### 4.3. Разделение ответственности

- **pagemassedit** остаётся ответственным за построение формы, фильтрацию, стандартные поля и экстраполя `cot_pages`. Он предоставляет хуки, но не знает о существовании `xtradbrowpage`.
- **xtradbrowpage** в своих обработчиках добавляет колонки, заголовки, строки с данными и реализует сохранение. При отключении плагина хуки перестают действовать, и `pagemassedit` возвращается к работе только со стандартными полями.

---

## Пошаговая реализация

### 5.1. Модификация pagemassedit для поддержки хуков

В файле `pagemassedit.admin.php` в секции `if ($tab === 'massedit')` были добавлены пять хуков в строго определённых местах.

**Пример: хук `sql.fields`**

```php
$selectFields = array_unique($selectFields);
$needXtraJoin = false;
/* === Hook === */
foreach (cot_getextplugins('pagemassedit.massedit.sql.fields') as $pl) {
    include $pl;
}
/* ===== */

// Разделяем свои и чужие поля
$pageFields = [];
$joinFields = [];
foreach ($selectFields as $field) {
    if (strpos($field, '.') !== false) {
        $joinFields[] = $field;
    } else {
        $pageFields[] = $field;
    }
}
// Защита от отсутствующих колонок только для $db_pages
$realColumns = Cot::$db->query("SHOW COLUMNS FROM $db_pages")->fetchAll(PDO::FETCH_COLUMN);
$pageFields = array_intersect($pageFields, $realColumns);

$selectFields = array_merge($pageFields, $joinFields);
$sqlFields = implode(', ', $selectFields);

if ($needXtraJoin) {
    $items = Cot::$db->query(
        "SELECT $sqlFields FROM $db_pages
         LEFT JOIN $needXtraJoin ON $db_pages.page_id = $needXtraJoin.itempagid
         WHERE $sqlwhere ORDER BY page_id DESC LIMIT $d, $perPage",
        $params
    )->fetchAll();
} else {
    $items = Cot::$db->query(
        "SELECT $sqlFields FROM $db_pages WHERE $sqlwhere ORDER BY page_id DESC LIMIT $d, $perPage",
        $params
    )->fetchAll();
}
```

Обратите внимание на защиту от отсутствующих колонок: она применяется только к полям без точки (принадлежащим `cot_pages`), чтобы случайно не удалить `xtradbrowpage.*`.

Остальные хуки расставлены аналогично в соответствующих местах.

### 5.2. Файлы обработчиков в xtradbrowpage

#### 5.2.1. sql.fields – добавление колонок и JOIN

Файл `xtradbrowpage.pagemassedit.massedit.sql.fields.php`:

```php
<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=pagemassedit.massedit.sql.fields
Order=10
[END_COT_EXT]
==================== */
defined('COT_CODE') or die('Wrong URL');
require_once cot_incfile('xtradbrowpage', 'plug');

// Добавляем все колонки таблицы xtradbrowpage в общий список полей
$selectFields[] = Cot::$db->xtradbrowpage . '.*';
// Сообщаем pagemassedit, что нужен LEFT JOIN с этой таблицей
$needXtraJoin = Cot::$db->xtradbrowpage;
```

Он добавляет `cot_xtradbrowpage.*` в список выбираемых полей и устанавливает переменную `$needXtraJoin`, чтобы `pagemassedit` выполнил `LEFT JOIN`.

#### 5.2.2. flags – установка флага видимости

```php
$t->assign('SHOW_XTRA', 1);
```

#### 5.2.3. headers – заголовки таблицы

```php
$extrafields = xtradbrowpage_getExtrafields();
if (!empty($extrafields)) {
    foreach ($extrafields as $exfld) {
        $t->assign('XTRA_HEADER_TITLE', htmlspecialchars(cot_extrafield_title($exfld, 'xtra_')));
        $t->parse('MAIN.XTRA_HEADER');
    }
}
```

#### 5.2.4. loop – вывод данных в строках

Файл `xtradbrowpage.pagemassedit.massedit.loop.php`:

```php
$extrafields = xtradbrowpage_getExtrafields();
if (!empty($extrafields)) {
    foreach ($extrafields as $exfld) {
        $fname = $exfld['field_name'];
        $value = $row[$fname] ?? null;               // значение из SQL (благодаря JOIN)
        $inputName = 'rxtra_' . $fname . '[' . $id . ']';
        $fieldHtml = cot_build_extrafields($inputName, $exfld, $value);
        $t->assign('XTRA_COLUMN_HTML', $fieldHtml);
        $t->parse('MAIN.MANAGE_ROW.XTRA_COLUMN');
    }
}
```

Здесь `$row` — текущая строка из объединённого SQL‑запроса, а `$id` — идентификатор страницы. Функция `cot_build_extrafields` генерирует HTML для поля ввода с учётом типа (input, select, datetime и т.д.).

#### 5.2.5. save – сохранение данных

Итоговый рабочий вариант `xtradbrowpage.pagemassedit.massedit.save.php`:

```php
if (!empty($ids)) {
    $extrafields = xtradbrowpage_getExtrafields();
    if (empty($extrafields)) return;

    foreach ($ids as $id) {
        $id = (int)$id;
        $xtra_data = xtradbrowpage_load($id) ?: [];
        $data = [];
        $changed = false;

        foreach ($extrafields as $exfld) {
            $fname    = $exfld['field_name'];
            $postKey  = 'rxtra_' . $fname;
            $oldValue = $xtra_data[$fname] ?? '';
            $newValue = $oldValue;

            if ($exfld['field_type'] == 'checkbox') {
                // Чекбокс не отправляется, если снят
                $newValue = isset($_POST[$postKey][$id]) ? 1 : 0;
            } elseif (isset($_POST[$postKey][$id])) {
                $raw = $_POST[$postKey][$id];
                switch ($exfld['field_type']) {
                    case 'checklistbox':
                        if (is_array($raw)) {
                            unset($raw['nullval']);
                            $newValue = implode(',', $raw);
                        } else {
                            $newValue = '';
                        }
                        break;
                    case 'datetime':
                        // сборка timestamp из массива
                        // ...
                        break;
                    default:
                        $newValue = is_array($raw) ? implode(',', $raw) : trim($raw);
                }
            } else {
                $newValue = $oldValue;
            }

            $data[$fname] = $newValue;
            if ($newValue != $oldValue) $changed = true;
        }

        if ($changed) {
            xtradbrowpage_save($id, $data);
        }
    }
    cot_extrafield_movefiles();
}
```

Этот код корректно обрабатывает все типы полей, включая `checkbox`, `checklistbox`, `datetime`. Для `checkbox` явно проверяется наличие ключа в `$_POST`, что позволяет сохранять снятие флажка.

---

## Трудности и их решение

### 6.1. Пропадание стандартных экстраполей

**Проблема:** при активном `xtradbrowpage` в массовой форме исчезали экстраполя `page`.

**Причина:** хук `sql.fields` перезаписывал `$items`, выполняя свой запрос с `LEFT JOIN`, после чего `pagemassedit` делал второй запрос без JOIN, который не содержал данных `xtradbrowpage` и переопределял `$items`.

**Решение:** хук только добавляет поля и устанавливает флаг, а сам запрос всегда выполняет `pagemassedit`, но с учётом `$needXtraJoin`.

### 6.2. Ошибка count() при сохранении

**Проблема:** при сохранении полей типа `checklistbox` возникала ошибка `count(): Argument #1 ($value) must be of type Countable|array`.

**Причина:** `cot_import_extrafields` использует `cot_import(..., 'ARR')`, который возвращает `null`, если поле не передано; последующий вызов `count(null)` вызывает ошибку.

**Решение:** полностью отказаться от `cot_import_extrafields` в обработчике `save` и вручную обрабатывать все типы полей, как показано в разделе 5.2.5.

### 6.3. Значения по умолчанию вместо реальных данных

**Проблема:** после выполнения `LEFT JOIN` в таблице отображались значения по умолчанию, а не реальные данные из `cot_xtradbrowpage`.

**Причина:** защита от отсутствующих колонок (`array_intersect` с `SHOW COLUMNS`) удаляла `xtradbrowpage.*`, потому что эта колонка не существует в `cot_pages`.

**Решение:** разделить `$selectFields` на «свои» (без точки) и «чужие» (с точкой), фильтровать только «свои», затем объединить обратно.

### 6.4. Проблема со снятием чекбокса

**Проблема:** при снятии флажка `checkbox` значение не сохранялось — чекбокс оставался включённым после обновления страницы.

**Причина:** `isset($_POST[...][$id])` возвращал `false` для снятого чекбокса, и код в блоке `else` присваивал `$newValue = $oldValue` (т.е. оставлял 1).

**Решение:** перенести обработку `checkbox` до общего `if (isset(...))` и явно устанавливать `$newValue = 0`, если ключ отсутствует.

### 6.5. Защита от отсутствующих колонок

В `pagemassedit.admin.php` была добавлена проверка `SHOW COLUMNS FROM $db_pages` с последующим `array_intersect`, но с исключением полей, содержащих точку. Это гарантирует, что системные поля (вдруг удалённые) не вызовут ошибку, и в то же время не затронет поля из подключаемых таблиц.

---

## Результат

После внедрения всех описанных изменений оба плагина работают согласованно:

- В массовом редактировании `Page Mass Edit` отображаются **все** поля `xtradbrowpage` с их актуальными значениями из базы данных.
- Поддерживаются все типы экстраполей: текстовые поля, textarea, select, checkbox, datetime, country, range, checklistbox, file.
- Сохранение работает как для стандартных полей `page`, так и для полей `xtradbrowpage`, включая снятие чекбоксов и очистку checklistbox.
- При отключении `xtradbrowpage` массовое редактирование продолжает корректно работать только с полями `cot_pages`.
- Код остаётся чистым и расширяемым: другие плагины могут аналогичным образом использовать хуки `pagemassedit` для добавления своих полей.

---

## Заключение

Интеграция двух плагинов через хуки Cotonti — мощный и гибкий подход, позволяющий избежать жёсткой связанности кода. Мы продемонстрировали, как с помощью нескольких хуков и продуманных обработчиков можно объединить возможности массового редактирования и собственных таблиц экстраполей, решив при этом ряд нетривиальных проблем.

Этот пример может служить шаблоном для разработчиков, желающих расширить функциональность своих плагинов или интегрироваться с другими расширениями Cotonti. Используя хуки, вы создаёте открытую архитектуру, которая будет жить и развиваться без необходимости переписывать существующий код.

---

**Ссылки на плагины и документацию:**

- [Page Mass Edit на GitHub](https://github.com/webitproff/pagemassedit-cotonti)
- [xtradbrowpage на GitHub](https://github.com/webitproff/xtradbrowpage-cotonti)


---

