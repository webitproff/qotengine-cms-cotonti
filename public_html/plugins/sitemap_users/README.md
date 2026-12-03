# Sitemap Users — XML Sitemap for User Profiles

**Plugin for Cotonti Siena**  
Generates an XML sitemap **only for user profiles**.  
Helps search engines find and index public user pages.


<img width="1536" height="1024" alt="Sitemap Users — XML Sitemap for User Profiles Plugin for Cotonti cmf" src="https://github.com/user-attachments/assets/8ed4bde8-4784-4afe-bca4-40bc30dc9b7a" />


---

## Table of Contents

- [History and Why This Is Needed](#history)
- [Features](#features)
- [Requirements](#requirements)
- [Plugin Structure](#plugin-structure)
- [Installation](#installation)
- [Plugin Settings in the Admin Panel](#plugin-settings)
- [Setting Up Clean URLs (Human-Friendly URLs)](#clean-urls)
- [Usage](#usage)
- [Caching and Cache Clearing](#caching)
- [Detailed Description of Each File](#detailed-description)
- [Usage Example](#usage-example)
- [Troubleshooting](#troubleshooting)
- [License](#license)
- [Links](#links)

---

## History and Why This Is Needed

This plugin is part of a project to split the standard **SiteMap** plugin (included in Cotonti) into several independent plugins.

The original SiteMap generated one large sitemap for the entire site at once: pages, forums, users, products.  
Any changes or errors in one section meant having to “fix” the entire plugin, often breaking the whole map.

To avoid this problem, it was decided to split the single plugin into specialized ones, each responsible only for its own content type:


- [**sitemap_forums** – XML sitemap for forums](https://github.com/webitproff/sitemap-forums-xml-cotonti/)
- [**sitemap_pages** – XML sitemap for pages (with multilingual support)](https://github.com/webitproff/sitemap-pages-xml-i18n-cotonti)
- [**sitemap_users** – XML sitemap for user profiles](https://github.com/webitproff/sitemap-users-xml-cotonti)
- [**sitemap_market** – XML sitemap for products (Market module)](https://github.com/webitproff/sitemap-market-xml-i18n-cotonti)

Each plugin is completely autonomous, configured separately, and does not affect the others.  
This approach simplifies maintenance and allows flexible management of site maps.

`sitemap_users` is based on the code of the original SiteMap but has been completely reworked specifically for the `users` module and adapted for PHP 8.x.

---

## Features

- Generates an XML sitemap containing links to the profiles of all users accessible for public viewing (considering access rights).
- Automatically splits the sitemap into multiple files (sitemap index) if the total number of URLs exceeds the specified limit (`perpage`).
- During installation, automatically adds sitemap links to `robots.txt`.
- During installation, automatically adds rewrite rules to `.htaccess` for clean URLs (if the URLEditor plugin is active).
- Caches ready-made maps in files for quick delivery.
- Flexible settings: update frequency, priority for user profiles.
- Full compatibility with PHP 8.x.

---

## Requirements

- **Cotonti Siena** (latest version recommended)
- **Module `users`** – must be installed and active
- **Plugin `urleditor`** – if you plan to use clean URLs (`sitemap-users.xml`)
- Write permission for the `datas/cache/` folder (for caching sitemaps)
- **Access to the user list:** to generate the sitemap, the plugin checks the right `cot_auth('users', 'a', 'R')`. Make sure that guests or search bots have this right (by default in Cotonti guests cannot view the user list). It is recommended to enable this right in the admin panel: **Rights → users → a (user list) → Guests: Read**.
- PHP 8.0 or higher

---

## Plugin Structure

```
sitemap_users/
├── sitemap_users.setup.php           # Header, metadata, and plugin settings
├── sitemap_users.ajax.php            # Main request handler (AJAX)
├── inc/
│   └── sitemap_users.functions.php   # Functions: XML compression, date handling, map saving
├── lang/
│   ├── sitemap_users.ru.lang.php     # Russian labels for settings
│   └── sitemap_users.en.lang.php     # English labels for settings
├── tpl/
│   ├── sitemap_users.tpl             # Template for a regular urlset
│   └── sitemap_users.index.tpl       # Template for the index file (sitemapindex)
└── setup/
    └── sitemap_users.install.php     # Automatically adds links to robots.txt
                                        # and rules to .htaccess during installation
```

---

## Installation

1. Download the ZIP archive of the plugin from the [GitHub repository](https://github.com/webitproff/sitemap-users-xml-cotonti).
2. Extract the archive into the `plugins/` folder of your site.  
   You should get the structure described above.
3. Go to the Cotonti admin panel → **Extensions**.
4. Find the plugin **«Users Sitemap»** in the list and click **«Install»**.

> **Important:**  
> During installation, the plugin automatically:
> - Adds links to the user sitemap in `robots.txt`.
> - Adds rewrite rules to `.htaccess` for clean URLs (only if URLEditor is active and the rules are not already present).

After installation, the plugin is ready to work. Don’t forget to check access rights to the user list (see [Requirements](#requirements)).

---

## Plugin Settings in the Admin Panel

All settings are located under **Extensions → Users Sitemap → Configuration**.

| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| `cache_ttl` | string | `3600` | Cache lifetime in seconds. After this time, the sitemap is regenerated. |
| `perpage` | string | `50000` | Maximum number of URLs in a single sitemap file. If exceeded, the map is split into parts (sitemap index). |
| `freq` | select | `default` | Default change frequency (if not specified for a specific module). |
| `prio` | select | `0.5` | Default priority. |
| `users` | radio | `1` (on) | Include user profiles in the sitemap. |
| `users_freq` | select | `daily` | Change frequency for user profile pages. |
| `users_prio` | select | `0.5` | Priority of user profile pages. |
| `use_pretty_urls` | radio | `1` (on) | Use clean URLs for the sitemap (e.g., `sitemap-users.xml`). If disabled, links will look like `index.php?r=sitemap_users`. |

It is recommended to keep the default values unless you have specific requirements.

---

## Setting Up Clean URLs (Human-Friendly URLs)

To make your sitemap available at:  
- `https://yoursite/sitemap-users.xml` – main sitemap  
- `https://yoursite/sitemap-users-index.xml` – index (when there are many URLs)

the **URLEditor** plugin must be active with any preset other than `none`.

During installation, the plugin automatically adds the following rules to `.htaccess` (if they are not already there):

```apache
RewriteRule ^sitemap-users\.xml$ index.php?r=sitemap_users [L]
RewriteRule ^sitemap-users-index\.xml$ index.php?r=sitemap_users&a=index [L]
```

**You do not need to add these rules manually** — the installation does it automatically.  
If you have disabled automatic `.htaccess` modifications, simply copy the lines above into your `.htaccess` after the `RewriteEngine On` line.

---

## Usage

### Viewing the Sitemap

- **Main sitemap:** open `https://yoursite/sitemap-users.xml` in your browser  
  or `https://yoursite/index.php?r=sitemap_users`
- **Index (if the sitemap is split):** `https://yoursite/sitemap-users-index.xml`  
  or `https://yoursite/index.php?r=sitemap_users&a=index`

### Adding to robots.txt

During installation, the plugin automatically adds the following lines to your root `robots.txt` (depending on the clean URL settings):

```
Sitemap: https://yoursite/index.php?r=sitemap_users
Sitemap: https://yoursite/index.php?r=sitemap_users&a=index
Sitemap: https://yoursite/sitemap-users.xml
Sitemap: https://yoursite/sitemap-users-index.xml
```

If you need to modify or remove these links — edit `robots.txt` manually.

### Validity Check

You can use the [XML Sitemap Validator](https://www.xml-sitemaps.com/validate-xml-sitemap.html) or similar services to ensure the sitemap is generated correctly.

---

## Caching and Cache Clearing

Ready-made sitemaps are stored in the `datas/cache/sitemap_users/` folder and are updated only after the `cache_ttl` time has expired (default 1 hour). This greatly reduces server load under frequent search engine requests.

If you need to force an early update of the sitemaps, simply delete the files in the cache folder (`datas/cache/sitemap_users/`). They will be regenerated on the next request.

---

## Detailed Description of Each File

Below is a **very detailed** description of each file included in the plugin.  
The description goes from general purpose to specific details so that a beginner can understand.

---

### 1. `sitemap_users.setup.php`

**Purpose:**  
This is the “passport” of the plugin. It contains information that Cotonti uses to register the plugin in the system and to build the settings page in the admin panel. The file itself does not perform any actions other than declaring metadata.

**What it contains:**

- **`[BEGIN_COT_EXT]` / `[END_COT_EXT]` section** – plugin metadata: its code (`sitemap_users`), name, category (seo), description, version, author, required modules (`users`), guest and user access rights. Cotonti reads this section during installation and displays the plugin information.
- **`[BEGIN_COT_EXT_CONFIG]` / `[END_COT_EXT_CONFIG]` section** – a list of settings that will be available to the administrator via the admin panel. Each line has the format:
  ```
  parameter_name=order:type:default_value:hint
  ```
  Types: `string` (text field), `select` (dropdown list), `radio` (toggle), `separator` (group separator).  
  Examples:
  - `cache_ttl` — text field with a value of `3600` (seconds).
  - `freq` — dropdown list with preset values `default,always,hourly,…` and a default value of `default`.
  - `users` — radio button (`1` or `0`) default `1` (on).

**Important:** manual editing of this file is not recommended — all settings can be changed via the admin panel and they will be saved in the database.

---

### 2. `sitemap_users.ajax.php`

**Purpose:**  
The heart of the plugin. This file is called directly via the Cotonti AJAX hook when someone opens a link like `index.php?r=sitemap_users` (or its “clean” counterpart `sitemap-users.xml`). It generates and delivers the ready XML sitemap of users.

**How it works (step by step):**

1. **Output protection:**  
   - Clears all previous buffers, turns off error display, starts a new buffer.  
   - Sets the header `Content-Type: application/xml; charset=utf-8` – so that search engines understand that this is XML.

2. **Getting parameters:**  
   - `$d` – part number of the sitemap (if the sitemap is split into multiple files due to a large number of links).  
   - `$a` – action: if `'index'`, the index file should be returned; otherwise, the main sitemap.

3. **Reading plugin settings:**  
   - Loads configuration from `Cot::$cfg['plugin']['sitemap_users']` with all parameters (perpage, cache_ttl, etc.).

4. **Cache paths:**  
   - The folder `datas/cache/sitemap_users/` is created if it does not exist.

5. **Index file generation (if `?a=index` is requested):**  
   - Checks the cache (file `sitemap_users_index.xml` and its modification time).  
   - If the cache is outdated, it recalculates the total number of URLs (from the `sitemap.count` file), determines the required number of parts (pages), and for each part generates a link in a `<sitemap>` block. Links can be clean (`sitemap-users.xml?d=2`) or direct (`index.php?r=sitemap_users&d=2`) depending on the `use_pretty_urls` setting.  
   - The finished index is saved to cache and delivered to the client.

6. **Main sitemap generation (if a regular sitemap is requested):**  
   - Checks the cache relevance using the `sitemap.count` file.  
   - If the cache is outdated, a full rebuild is started:
     - Verifies that the `users` module is active and that the current user (or guest) has the right to read the user list (`cot_auth('users', 'a', 'R')`).
     - If access is allowed, selects all users from the `cot_users` table (taking into account possible additional conditions via hooks).
     - For each user, builds the URL of their profile (via `cot_url('users', ...)`) with parameters `m=details`, `id`, and `u` (username).
     - Each entry is passed to the `sitemap_users_parse()` function, which adds it to the template and, if necessary, saves the current part of the sitemap to a file.
   - After processing all data, the last part of the sitemap is saved, and the total number of links is written to `sitemap.count`.

7. **Delivering the ready file:**  
   - Determines which cache file to serve (main `sitemap.xml` or part `sitemap.1.xml`, `sitemap.2.xml`…).  
   - Reads the file, cleans it from possible BOM and extra XML declarations, then outputs it with the correct header and explicit `<?xml version="1.0" encoding="UTF-8"?>`.

**Key points for understanding:**  
- This script is not intended for direct browser access without Cotonti (it uses the constant `COT_CODE`).  
- All the caching magic is hidden in the functions `sitemap_users_parse()` and `sitemap_users_save()` (see functions.php).  
- If you want to exclude certain users from the sitemap, use the `sitemap_users.query` hook and add your own conditions to `$sitemap_where`.

---

### 3. `inc/sitemap_users.functions.php`

**Purpose:**  
A library of auxiliary functions used in `sitemap_users.ajax.php`. All functions are static and independent of context, which simplifies testing and maintenance.

**Description of each function:**

- **`sitemap_users_compress(string $xml): string`**  
  Removes all tab, carriage return, and line feed characters from the string. Applied to the ready XML before saving to file to reduce size and remove extra whitespace.

- **`sitemap_users_date(int|string $timestamp): string`**  
  Takes a Unix timestamp (or a string that will be converted to an integer). Returns a W3C (ISO 8601) formatted date for the `<lastmod>` tag, e.g.: `2026-08-05T12:00:00+00:00`. If the timestamp is 0 or empty, returns an empty string (the tag will not be displayed).

- **`sitemap_users_freq(string $value): string`**  
  Returns the value for the `<changefreq>` tag. If `'default'` is passed, returns an empty string (the tag will not appear). Otherwise, returns the value itself (`always`, `hourly`, `daily`, etc.).

- **`sitemap_users_prio(string $value): string`**  
  Similar for the `<priority>` tag. If the value is `'0.5'` (standard), returns an empty string. Otherwise, returns the number (e.g., `0.8`). This helps to avoid cluttering the XML with standard values.

- **`sitemap_users_parse(XTemplate $t, int &$items, array $item): void`**  
  The main function for adding one entry to the sitemap.  
  - Takes an `XTemplate` template object, a counter of added links (passed by reference), and an `$item` array with keys `url`, `date`, `freq`, `prio`.  
  - If the current number of links is a multiple of the `perpage` limit, the current template is saved to a cache file, reset, and a new one begins. This implements the splitting into parts.  
  - Then fills the template variables: `SITEMAP_ROW_URL`, `SITEMAP_ROW_DATE`, `SITEMAP_ROW_FREQ`, `SITEMAP_ROW_PRIO` (the last two via the helper functions above).  
  - Calls `$t->parse('MAIN.SITEMAP_ROW')` to add the block to the main template.  
  - Increments the counter `$items`.

- **`sitemap_users_save(string $xml, int $d = 0): void`**  
  Saves the passed XML to a cache file. If `$d = 0`, creates the file `sitemap.xml`; if `$d > 0`, then `sitemap.1.xml`, etc. Before writing, XML is compressed via `sitemap_users_compress()`. The folder `datas/cache/sitemap_users/` is created automatically if it does not exist.

**Why the functions are separated:**  
- Code cleanliness — `ajax.php` does not become a mess.  
- Reusability (even in other plugins).  
- Easier debugging: you can test the compression logic or date formatting separately.

---

### 4. Language Files (`lang/sitemap_users.ru.lang.php` and `en.lang.php`)

**Purpose:**  
Contain translated strings that are displayed in the Cotonti admin panel when editing the plugin settings. Without them, the administrator would only see technical keys like `cfg_cache_ttl`, which is not user-friendly.

**What’s inside:**  
- An associative array `$L` whose keys correspond to the parameter names from `setup.php`. For example, `$L['cfg_cache_ttl'] = 'Cache lifetime (seconds)';`.  
- Also includes headings (`$L['sitemap_users_title']`) and arrays for dropdown list values (`$sitemap_users_freqs`).

**Important:**  
If you add a new parameter in `setup.php`, be sure to add the corresponding strings to both language files; otherwise, a technical key will appear in the admin panel.

---

### 5. Templates (`tpl/sitemap_users.tpl` and `sitemap_users.index.tpl`)

**Purpose:**  
Define the appearance of the generated XML documents. Cotonti uses the XTemplate template engine, so the files contain special markers and conditional blocks.

#### `sitemap_users.tpl` (regular sitemap)
Contains blocks:
- `<!-- BEGIN: MAIN -->` ... `<!-- END: MAIN -->` — the root element `<urlset>` with the correct namespace.
- `<!-- BEGIN: SITEMAP_ROW -->` ... `<!-- END: SITEMAP_ROW -->` — template for a single URL. Inside:
  - `<loc>{SITEMAP_ROW_URL}</loc>` — absolute link.
  - Conditional blocks `<!-- IF {SITEMAP_ROW_DATE} -->` – if the date is not empty, the `<lastmod>` tag is output.
  - Similarly for `SITEMAP_ROW_FREQ` and `SITEMAP_ROW_PRIO`.

Thus, if a parameter is not set (empty string), the corresponding tag does not appear in the final XML.

#### `sitemap_users.index.tpl` (index file)
Similar to the main one, but the root element is `<sitemapindex>`, and inside the `SITEMAP_ROW` block — `<sitemap>` with `<loc>` and optionally `<lastmod>`. This template is used only for `?a=index`.

**Important:**  
Never add the string `<?xml version="1.0" encoding="UTF-8"?>` to these templates — it is inserted programmatically in `ajax.php` to avoid duplication and BOM issues.

---

### 6. `setup/sitemap_users.install.php`

**Purpose:**  
A script that runs once during the installation (or reinstallation) of the plugin. Its task is to automatically configure the external environment so that the sitemap is immediately available to search engines.

**What it does (in detail):**

1. **Working with `robots.txt`:**
   - Checks whether the `robots.txt` file exists in the site root and is writable.
   - Reads its contents line by line.
   - Determines whether clean URLs are enabled on the site (checks the activity of the `urleditor` plugin and its preset).
   - Builds a list of links to add:
     - Direct links `index.php?r=sitemap_users` and `index.php?r=sitemap_users&a=index` are always added.
     - If clean URLs are working, `sitemap-users.xml` and `sitemap-users-index.xml` are added.
   - Removes **all** lines containing `sitemap-users` or `sitemap_users` (to avoid old duplicates from previous installations).
   - Appends new lines in the format `Sitemap: https://yoursite/...` and writes the file back.

2. **Working with `.htaccess`:**
   - Checks the existence and writability of the root `.htaccess`.
   - Reads its contents.
   - Checks whether rules for `sitemap-users.xml` and `sitemap-users-index.xml` already exist. If both rules are present, does nothing.
   - If the rules are missing, searches for a suitable insertion point:
     - First looks for the line `RewriteBase "/"` — the rules are inserted right after it.
     - If not found, looks for `# Sitemap shortcut`.
     - If that is also missing, inserts after `RewriteEngine On`.
   - Inserts a block of two RewriteRule lines that transform clean URLs into Cotonti internal routes.
   - Writes the updated `.htaccess`.

**Why this is important:**  
Without these automatic actions, the user would have to manually edit `robots.txt` and `.htaccess`, which can be difficult for beginners and error-prone. The plugin does it itself, ensuring correct operation “out of the box”.

---

## Usage Example

1. Install the plugin (see [Installation](#installation)).
2. Make sure that in the Cotonti admin panel the right to read the user list is enabled for guests: **Rights → users → a → Guests: Read**. Otherwise, the sitemap will be empty.
3. Check that `Sitemap:` lines have appeared in `robots.txt`.
4. Open `https://yoursite/sitemap-users.xml` — you should see an XML with a list of user profiles.
5. To check the sitemap with an online validator (e.g., xml-sitemaps.com), make sure that the `visitor_stats` plugin’s bot whitelist (if installed) contains the entry `'Sitemaps Generator'`. If necessary, add it to the file `plugins/visitor_stats/lib/Fixtures/WhitelistBots.php`.

---

## Troubleshooting

- **Sitemap does not open (error 404 or 500).**  
  Check that the `users` module is active. Make sure the folder `datas/cache/sitemap_users/` exists and is writable.

- **Sitemap is empty, even though users exist.**  
  Check the access rights: in the Cotonti admin panel (**Rights → users → a**) make sure that **Read** right is granted to guests (or search bots). Without this right, the plugin cannot retrieve the user list, and the sitemap will be empty.

- **Clean URLs (`sitemap-users.xml`) do not work.**  
  Ensure that the `urleditor` plugin is active and its preset is not `none`. Check whether the rules have been added to `.htaccess` (see above). You can insert them manually.

- **The validator shows the error `Incorrect http header content-type: text/html`.**  
  This means the server is returning HTML instead of XML. A common cause is the `visitor_stats` plugin blocking the validator’s request because its User‑Agent (`Sitemaps Generator`) is not in the bot whitelist.  
  **Solution:** open the file `plugins/visitor_stats/lib/Fixtures/WhitelistBots.php`, find the `getAllowed()` method, and add the string `'Sitemaps Generator'` (if it’s not already there). After that, the sitemap should pass the check.

- **Index file is empty or contains incorrect links.**  
  Clear the cache and check the settings `perpage` and `use_pretty_urls`. The index will be regenerated on the next request.

---

## License

Distributed under the **BSD** license.  
Free to use and modify, provided the copyright notice is retained.

---

## Links

- [Plugin repository](https://github.com/webitproff/sitemap-users-xml-cotonti)
- [Support forum](https://abuyfile.com/forums/cotonti/custom/plugs/)
- [Original SiteMap source code (part of Cotonti)](https://github.com/Cotonti/Cotonti)
- [URLEditor plugin (required for clean URLs)](https://github.com/Cotonti/Cotonti/tree/main/plugins/urleditor)

---


___
> RU
___
# Sitemap Users — XML-карта профилей пользователей

**Плагин для Cotonti Siena**  
Генерирует XML-карту сайта (sitemap) **только для профилей пользователей**.  
Помогает поисковым системам находить и индексировать публичные страницы пользователей.

---

## Оглавление

- [История создания и зачем это нужно](#история-создания)
- [Возможности](#возможности)
- [Требования](#требования)
- [Структура плагина](#структура-плагина)
- [Установка](#установка)
- [Настройка плагина в админке](#настройка-плагина-в-админке)
- [Настройка красивых URL (ЧПУ)](#настройка-красивых-url-чпу)
- [Использование](#использование)
- [Кеширование и его очистка](#кеширование-и-его-очистка)
- [Подробное описание каждого файла](#подробное-описание-каждого-файла)
- [Пример использования](#пример-использования)
- [Устранение неполадок](#устранение-неполадок)
- [Лицензия](#лицензия)
- [Ссылки](#ссылки)

---

## История создания и зачем это нужно

Этот плагин — часть проекта по разделению стандартного плагина **SiteMap** (входящего в комплект Cotonti) на несколько независимых плагинов.

Оригинальный SiteMap генерировал одну большую карту для всего сайта сразу: страницы, форум, пользователи, товары.  
При любых изменениях или ошибках в одном из разделов приходилось «чинить» весь плагин целиком, что часто приводило к поломкам всей карты.

Чтобы избежать этой проблемы, было решено разбить единый плагин на специализированные, каждый из которых отвечает только за свой тип контента:

- [**sitemap_forums** – XML sitemap for forums](https://github.com/webitproff/sitemap-forums-xml-cotonti/)
- [**sitemap_pages** – XML sitemap for pages (with multilingual support)](https://github.com/webitproff/sitemap-pages-xml-i18n-cotonti)
- [**sitemap_users** – XML sitemap for user profiles](https://github.com/webitproff/sitemap-users-xml-cotonti)
- [**sitemap_market** – XML sitemap for products (Market module)](https://github.com/webitproff/sitemap-market-xml-i18n-cotonti)

Каждый плагин полностью автономен, настраивается отдельно и не влияет на работу других.  
Такой подход упрощает поддержку и позволяет гибко управлять картами сайта.

`sitemap_users` создан на основе кода оригинального SiteMap, но полностью переработан специально для модуля `users` и адаптирован под PHP 8.x.

---

## Возможности

- Генерирует XML-карту, содержащую ссылки на профили всех пользователей, доступных для публичного просмотра (с учётом прав доступа).
- Автоматически разбивает карту на несколько файлов (sitemap index), если общее число ссылок превышает заданный лимит (`perpage`).
- При установке автоматически добавляет ссылки на карту в `robots.txt`.
- При установке автоматически добавляет правила rewrite в `.htaccess` для красивых URL (если активен плагин URLEditor).
- Кеширует готовые карты в файлы для быстрой отдачи.
- Гибкие настройки: частота обновления, приоритет для профилей пользователей.
- Полная совместимость с PHP 8.x.

---

## Требования

- **Cotonti Siena** (рекомендуется актуальная версия)
- **Модуль `users`** — должен быть установлен и активен
- **Плагин `urleditor`** — если планируете использовать красивые URL (`sitemap-users.xml`)
- Права на запись в папку `datas/cache/` (для кеширования карт)
- **Доступ к списку пользователей:** для генерации карты плагин проверяет право `cot_auth('users', 'a', 'R')`. Убедитесь, что гости или поисковые боты имеют это право (по умолчанию в Cotonti гости не могут просматривать список пользователей). Рекомендуется включить это право в админке: **Права → users → a (список пользователей) → Гости: чтение**.
- PHP 8.0 или выше

---

## Структура плагина

```
sitemap_users/
├── sitemap_users.setup.php           # Заголовок, метаданные и настройки плагина
├── sitemap_users.ajax.php            # Главный обработчик запросов (AJAX)
├── inc/
│   └── sitemap_users.functions.php   # Функции: сжатие XML, работа с датами, сохранение карт
├── lang/
│   ├── sitemap_users.ru.lang.php     # Русские подписи к настройкам
│   └── sitemap_users.en.lang.php     # Английские подписи к настройкам
├── tpl/
│   ├── sitemap_users.tpl             # Шаблон для обычного urlset
│   └── sitemap_users.index.tpl       # Шаблон для индексного файла (sitemapindex)
└── setup/
    └── sitemap_users.install.php     # Автоматическое добавление ссылок в robots.txt
                                        # и правил в .htaccess при установке
```

---

## Установка

1. Скачайте ZIP-архив плагина из [репозитория GitHub](https://github.com/webitproff/sitemap-users-xml-cotonti).
2. Распакуйте архив в папку `plugins/` вашего сайта.  
   Должна получиться структура, описанная выше.
3. Зайдите в админ-панель Cotonti → **Расширения**.
4. Найдите в списке плагин **«Users Sitemap»** и нажмите **«Установить»**.

> **Важно:**  
> При установке плагин автоматически:
> - Добавит ссылки на карту пользователей в `robots.txt`.
> - Добавит правила rewrite в `.htaccess` для красивых URL (только если активен URLEditor и если этих правил ещё нет).

После установки плагин сразу начинает работать. Не забудьте проверить права доступа к списку пользователей (см. [Требования](#требования)).

---

## Настройка плагина в админке

Все параметры находятся в **Расширения → Users Sitemap → Конфигурация**.

| Параметр | Тип | По умолчанию | Описание |
|----------|-----|-------------|----------|
| `cache_ttl` | строка | `3600` | Время жизни кеша в секундах. По истечении карта перегенерируется. |
| `perpage` | строка | `50000` | Максимальное число URL в одном файле карты. При превышении создаются части (sitemap index). |
| `freq` | select | `default` | Частота изменения по умолчанию (если не задана для конкретного модуля). |
| `prio` | select | `0.5` | Приоритет по умолчанию. |
| `users` | radio | `1` (вкл.) | Включить профили пользователей в карту сайта. |
| `users_freq` | select | `daily` | Частота изменения страниц профилей. |
| `users_prio` | select | `0.5` | Приоритет страниц профилей. |
| `use_pretty_urls` | radio | `1` (вкл.) | Использовать красивые URL для карты (например, `sitemap-users.xml`). Если отключено, ссылки будут вида `index.php?r=sitemap_users`. |

Рекомендуется оставить значения по умолчанию, если нет специфических требований.

---

## Настройка красивых URL (ЧПУ)

Чтобы ваша карта была доступна по адресам:  
- `https://вашсайт/sitemap-users.xml` – основная карта  
- `https://вашсайт/sitemap-users-index.xml` – индекс (при большом количестве URL)

необходимо, чтобы на сайте был активен плагин **URLEditor** с любым пресетом, отличным от `none`.

При установке плагин сам добавляет следующие правила в `.htaccess` (если их ещё нет):

```apache
RewriteRule ^sitemap-users\.xml$ index.php?r=sitemap_users [L]
RewriteRule ^sitemap-users-index\.xml$ index.php?r=sitemap_users&a=index [L]
```

**Вручную эти правила прописывать не нужно** — установка сделает всё автоматически.  
Если вы отключали автоматическое изменение `.htaccess`, просто скопируйте строки выше в свой `.htaccess` после строки `RewriteEngine On`.

---

## Использование

### Просмотр карты

- **Основная карта:** откройте в браузере `https://вашсайт/sitemap-users.xml`  
  или `https://вашсайт/index.php?r=sitemap_users`
- **Индекс (если карта разбита на части):** `https://вашсайт/sitemap-users-index.xml`  
  или `https://вашсайт/index.php?r=sitemap_users&a=index`

### Добавление в robots.txt

При установке плагин автоматически добавляет в корневой `robots.txt` следующие строки (в зависимости от настроек ЧПУ):

```
Sitemap: https://вашсайт/index.php?r=sitemap_users
Sitemap: https://вашсайт/index.php?r=sitemap_users&a=index
Sitemap: https://вашсайт/sitemap-users.xml
Sitemap: https://вашсайт/sitemap-users-index.xml
```

Если вам нужно изменить или удалить эти ссылки — отредактируйте `robots.txt` вручную.

### Проверка валидности

Вы можете использовать [XML Sitemap Validator](https://www.xml-sitemaps.com/validate-xml-sitemap.html) или аналогичные сервисы, чтобы убедиться, что карта сформирована правильно.

---

## Кеширование и его очистка

Готовые карты сохраняются в папке `datas/cache/sitemap_users/` и обновляются только по истечении времени `cache_ttl` (по умолчанию 1 час). Это значительно снижает нагрузку на сервер при частых запросах от поисковых систем.

Если вам нужно принудительно обновить карты раньше срока — просто удалите файлы в папке кэша (`datas/cache/sitemap_users/`). При следующем обращении они создадутся заново.

---

## Подробное описание каждого файла

Ниже приведено **очень подробное** описание каждого файла, входящего в плагин.  
Описание ведётся от общего назначения к конкретным деталям, чтобы новичок смог разобраться.

---

### 1. `sitemap_users.setup.php`

**Назначение:**  
Это «паспорт» плагина. Здесь хранится информация, которую Cotonti использует для регистрации плагина в системе и для построения страницы настроек в админ-панели. Сам файл не выполняет никаких действий, кроме объявления метаданных.

**Что содержит:**

- **Секция `[BEGIN_COT_EXT]` и `[END_COT_EXT]`** – метаданные плагина: его код (`sitemap_users`), название, категорию (seo), описание, версию, автора, требуемые модули (`users`), права доступа гостей и пользователей. Cotonti читает эту секцию при установке и отображает информацию о плагине.
- **Секция `[BEGIN_COT_EXT_CONFIG]` и `[END_COT_EXT_CONFIG]`** – список настроек, которые будут доступны администратору через админ-панель. Каждая строка имеет формат:
  ```
  имя_параметра=порядок:тип:значение_по_умолчанию:подсказка
  ```
  Типы: `string` (текстовое поле), `select` (выпадающий список), `radio` (переключатель), `separator` (разделитель групп).  
  Примеры:
  - `cache_ttl` — текстовое поле со значением `3600` (секунд).
  - `freq` — выпадающий список с предустановленными значениями `default,always,hourly,…` и значением по умолчанию `default`.
  - `users` — радиокнопка (`1` или `0`) по умолчанию `1` (включено).

**Важно:** изменение этого файла вручную не рекомендуется — все настройки можно менять через админку, и они сохранятся в базе данных.

---

### 2. `sitemap_users.ajax.php`

**Назначение:**  
Сердце плагина. Этот файл вызывается напрямую через AJAX-хук Cotonti, когда кто-то открывает ссылку вида `index.php?r=sitemap_users` (или её «красивый» аналог `sitemap-users.xml`). Именно он формирует и отдаёт готовую XML-карту пользователей.

**Как он работает (по шагам):**

1. **Защита вывода:**  
   - Очищает все предыдущие буферы, отключает отображение ошибок, запускает новый буфер.  
   - Устанавливает заголовок `Content-Type: application/xml; charset=utf-8` – чтобы поисковик понимал, что это XML.

2. **Получение параметров:**  
   - `$d` – номер части карты (если карта разбита на несколько файлов из-за большого количества ссылок).  
   - `$a` – действие: если `'index'`, то нужно отдать индексный файл, иначе основную карту.

3. **Чтение настроек плагина:**  
   - Загружает конфигурацию из `Cot::$cfg['plugin']['sitemap_users']` со всеми параметрами (perpage, cache_ttl и т.д.).

4. **Определение путей к кешу:**  
   - Папка `datas/cache/sitemap_users/` создаётся, если её нет.

5. **Генерация индексного файла (если запрошен `?a=index`):**  
   - Проверяется кеш (файл `sitemap_users_index.xml` и время его изменения).  
   - Если кеш устарел, заново пересчитывается количество всех URL (из файла `sitemap.count`), определяется необходимое число частей (страниц), и для каждой части формируется ссылка в `<sitemap>` блоке. Ссылки могут быть красивыми (`sitemap-users.xml?d=2`) или прямыми (`index.php?r=sitemap_users&d=2`) в зависимости от настройки `use_pretty_urls`.  
   - Готовый индекс сохраняется в кеш и отдаётся клиенту.

6. **Генерация основной карты (если запрошена обычная карта):**  
   - Проверяется актуальность кеша по файлу `sitemap.count`.  
   - Если кеш устарел, запускается полная перестройка:
     - Проверяется, что модуль `users` активен и что текущий пользователь (или гость) имеет право на чтение списка пользователей (`cot_auth('users', 'a', 'R')`).
     - Если доступ разрешён, из таблицы `cot_users` выбираются все пользователи (с учётом возможных дополнительных условий через хуки).
     - Для каждого пользователя формируется URL его профиля (через `cot_url('users', ...)`) с параметрами `m=details`, `id` и `u` (имя пользователя).
     - Каждая запись передаётся в функцию `sitemap_users_parse()`, которая добавляет её в шаблон и при необходимости сохраняет текущую часть карты в файл.
   - После обработки всех данных последняя часть карты сохраняется, а общее количество ссылок записывается в `sitemap.count`.

7. **Отдача готового файла:**  
   - Определяется, какой файл кеша нужно отдать (основной `sitemap.xml` или часть `sitemap.1.xml`, `sitemap.2.xml`…).  
   - Файл читается, очищается от возможного BOM и лишних XML-деклараций, после чего выводится с правильным заголовком и явным `<?xml version="1.0" encoding="UTF-8"?>`.

**Ключевые моменты для понимания:**  
- Этот скрипт не предназначен для прямого вызова через браузер без Cotonti (он использует константу `COT_CODE`).  
- Вся магия кеширования спрятана в функциях `sitemap_users_parse()` и `sitemap_users_save()` (см. functions.php).  
- Если вы хотите исключить некоторых пользователей из карты, используйте хук `sitemap_users.query` и добавьте свои условия в `$sitemap_where`.

---

### 3. `inc/sitemap_users.functions.php`

**Назначение:**  
Библиотека вспомогательных функций, которые используются в `sitemap_users.ajax.php`. Все функции статические и не зависят от контекста, что упрощает тестирование и поддержку.

**Описание каждой функции:**

- **`sitemap_users_compress(string $xml): string`**  
  Удаляет из строки все символы табуляции, возврата каретки и переноса строки. Применяется к готовому XML перед сохранением в файл, чтобы уменьшить размер и убрать лишние пробелы.

- **`sitemap_users_date(int|string $timestamp): string`**  
  Принимает Unix-метку времени (или строку, которая будет преобразована в целое). Возвращает дату в формате W3C (ISO 8601) для тега `<lastmod>`, например: `2026-08-05T12:00:00+00:00`. Если метка равна 0 или пуста, возвращает пустую строку (тег не будет выведен).

- **`sitemap_users_freq(string $value): string`**  
  Возвращает значение для тега `<changefreq>`. Если передано `'default'`, возвращает пустую строку (тег не появится). В остальных случаях возвращает само значение (`always`, `hourly`, `daily` и т.д.).

- **`sitemap_users_prio(string $value): string`**  
  Аналогично, для тега `<priority>`. Если значение равно `'0.5'` (стандартное), возвращает пустую строку. Иначе возвращает число (например `0.8`). Это позволяет не загромождать XML стандартными значениями.

- **`sitemap_users_parse(XTemplate $t, int &$items, array $item): void`**  
  Основная функция добавления одной записи в карту.  
  - Принимает объект шаблона `XTemplate`, счётчик добавленных ссылок (по ссылке) и массив `$item` с ключами `url`, `date`, `freq`, `prio`.  
  - Если текущее количество ссылок кратно лимиту `perpage`, текущий шаблон сохраняется в файл кеша, сбрасывается и начинается новый. Таким образом реализовано разбиение на части.  
  - Затем заполняются переменные шаблона: `SITEMAP_ROW_URL`, `SITEMAP_ROW_DATE`, `SITEMAP_ROW_FREQ`, `SITEMAP_ROW_PRIO` (последние два — через вспомогательные функции выше).  
  - Вызывается `$t->parse('MAIN.SITEMAP_ROW')`, чтобы добавить блок в основной шаблон.  
  - Счётчик `$items` увеличивается.

- **`sitemap_users_save(string $xml, int $d = 0): void`**  
  Сохраняет переданный XML в файл кеша. Если `$d = 0`, создаётся файл `sitemap.xml`; если `$d > 0`, то `sitemap.1.xml` и т.д. Перед записью XML сжимается через `sitemap_users_compress()`. Папка `datas/cache/sitemap_users/` создаётся автоматически, если её нет.

**Почему функции вынесены отдельно:**  
- Чистота кода — `ajax.php` не превращается в месиво.  
- Возможность переиспользования (хоть в других плагинах).  
- Упрощение отладки: можно протестировать логику сжатия или форматирования даты отдельно.

---

### 4. Языковые файлы (`lang/sitemap_users.ru.lang.php` и `en.lang.php`)

**Назначение:**  
Хранят переведённые строки, которые отображаются в админ-панели Cotonti при редактировании настроек плагина. Без них администратор видел бы только технические ключи типа `cfg_cache_ttl`, что неудобно.

**Что внутри:**  
- Ассоциативный массив `$L`, ключи которого соответствуют названиям параметров из `setup.php`. Например, `$L['cfg_cache_ttl'] = 'Время жизни кеша (секунд)';`.  
- Также здесь лежат заголовки (`$L['sitemap_users_title']`) и массивы для значений выпадающих списков (`$sitemap_users_freqs`).

**Важно:**  
Если вы добавляете новый параметр в `setup.php`, обязательно добавьте соответствующие строки в оба языковых файла, иначе в админке будет отображаться технический ключ.

---

### 5. Шаблоны (`tpl/sitemap_users.tpl` и `sitemap_users.index.tpl`)

**Назначение:**  
Определяют внешний вид генерируемых XML-документов. Cotonti использует шаблонизатор XTemplate, поэтому файлы содержат специальные маркеры и условные блоки.

#### `sitemap_users.tpl` (обычная карта)
Содержит блоки:
- `<!-- BEGIN: MAIN -->` ... `<!-- END: MAIN -->` — корневой элемент `<urlset>` с правильным namespace.
- `<!-- BEGIN: SITEMAP_ROW -->` ... `<!-- END: SITEMAP_ROW -->` — шаблон для одного URL. Внутри:
  - `<loc>{SITEMAP_ROW_URL}</loc>` — абсолютная ссылка.
  - Условные блоки `<!-- IF {SITEMAP_ROW_DATE} -->` – если дата не пуста, выводится `<lastmod>`.
  - Аналогично для `SITEMAP_ROW_FREQ` и `SITEMAP_ROW_PRIO`.

Таким образом, если параметр не задан (пустая строка), соответствующий тег не появляется в финальном XML.

#### `sitemap_users.index.tpl` (индексный файл)
Похож на основной, но корневой элемент — `<sitemapindex>`, а внутри блока `SITEMAP_ROW` — `<sitemap>` с `<loc>` и опционально `<lastmod>`. Этот шаблон используется только при `?a=index`.

**Важно:**  
Никогда не добавляйте в эти шаблоны строку `<?xml version="1.0" encoding="UTF-8"?>` — она вставляется программно в `ajax.php`, чтобы избежать дублирования и проблем с BOM.

---

### 6. `setup/sitemap_users.install.php`

**Назначение:**  
Скрипт, который выполняется один раз при установке (или переустановке) плагина. Его задача — автоматически настроить внешнее окружение, чтобы карта сайта была сразу доступна поисковикам.

**Что делает (подробно):**

1. **Работа с `robots.txt`:**
   - Проверяет, существует ли файл `robots.txt` в корне сайта и доступен ли он для записи.
   - Читает его содержимое построчно.
   - Определяет, включены ли ЧПУ на сайте (проверяется активность плагина `urleditor` и его пресет).
   - Формирует список ссылок, которые нужно добавить:
     - Прямые ссылки `index.php?r=sitemap_users` и `index.php?r=sitemap_users&a=index` добавляются всегда.
     - Если ЧПУ работают, добавляются `sitemap-users.xml` и `sitemap-users-index.xml`.
   - Удаляет **все** строки, в которых встречается `sitemap-users` или `sitemap_users` (чтобы не осталось старых дубликатов после прошлых установок).
   - Добавляет новые строки формата `Sitemap: https://вашсайт/...` и записывает файл обратно.

2. **Работа с `.htaccess`:**
   - Проверяет существование и доступность корневого `.htaccess`.
   - Читает его содержимое.
   - Проверяет, есть ли уже правила для `sitemap-users.xml` и `sitemap-users-index.xml`. Если оба правила присутствуют — ничего не делает.
   - Если правил нет, ищет подходящее место для вставки:
     - Сначала ищет строку `RewriteBase "/"` — правила вставляются сразу после неё.
     - Если такой строки нет, ищет `# Sitemap shortcut`.
     - Если и этого нет — вставляет после `RewriteEngine On`.
   - Вставляет блок из двух правил RewriteRule, которые преобразуют красивые URL во внутренние маршруты Cotonti.
   - Записывает обновлённый `.htaccess`.

**Почему это важно:**  
Без этих автоматических действий пользователю пришлось бы вручную править `robots.txt` и `.htaccess`, что для новичков может быть сложно и чревато ошибками. Плагин делает это сам, гарантируя корректную работу «из коробки».

---

## Пример использования

1. Установите плагин (см. [Установка](#установка)).
2. Убедитесь, что в админке Cotonti для гостей включено право чтения списка пользователей: **Права → users → a → Гости: чтение**. Иначе карта будет пустой.
3. Проверьте, что в `robots.txt` появились строки `Sitemap:`.
4. Откройте `https://вашсайт/sitemap-users.xml` — вы увидите XML со списком профилей пользователей.
5. Для проверки карты онлайн-валидатором (например, xml-sitemaps.com) убедитесь, что в белом списке ботов плагина `visitor_stats` (если он установлен) присутствует запись `'Sitemaps Generator'`. При необходимости добавьте её в файл `plugins/visitor_stats/lib/Fixtures/WhitelistBots.php`.

---

## Устранение неполадок

- **Карта не открывается (ошибка 404 или 500).**  
  Проверьте, активен ли модуль `users`. Убедитесь, что папка `datas/cache/sitemap_users/` существует и доступна для записи.

- **Карта пуста, хотя пользователи есть.**  
  Проверьте права доступа: в админке Cotonti (**Права → users → a**) убедитесь, что для гостей (или для поисковых ботов) установлено право **чтение**. Без этого плагин не сможет получить список пользователей и карта будет пустой.

- **Красивые URL (`sitemap-users.xml`) не работают.**  
  Убедитесь, что плагин `urleditor` активен и его пресет не `none`. Проверьте, добавились ли правила в `.htaccess` (см. выше). Можно вставить их вручную.

- **Валидатор показывает ошибку `Incorrect http header content-type: text/html`.**  
  Это означает, что сервер возвращает HTML вместо XML. Частая причина — плагин `visitor_stats` блокирует запрос от валидатора, потому что его User‑Agent (`Sitemaps Generator`) отсутствует в белом списке ботов.  
  **Решение:** откройте файл `plugins/visitor_stats/lib/Fixtures/WhitelistBots.php`, найдите массив `getAllowed()` и добавьте в него строку `'Sitemaps Generator'` (если её там нет). После этого карта должна проходить проверку.

- **Индексный файл пуст или содержит неправильные ссылки.**  
  Очистите кеш и проверьте настройки `perpage` и `use_pretty_urls`. Индекс пересоздастся при следующем запросе.

---

## Лицензия

Распространяется под лицензией **BSD**.  
Свободное использование и модификация при сохранении копирайта.

---

## Ссылки

- [Репозиторий плагина](https://github.com/webitproff/sitemap-users-xml-cotonti)
- [Поддержка на форуме](https://abuyfile.com/forums/cotonti/custom/plugs/)
- [Исходный код оригинального SiteMap (в составе Cotonti)](https://github.com/Cotonti/Cotonti)
- [Плагин URLEditor (необходим для красивых URL)](https://github.com/Cotonti/Cotonti/tree/main/plugins/urleditor)

---


