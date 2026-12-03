<?php
/**
 * Sitemap Market — мультиязычная карта сайта для модуля Market (Cotonti)
 *
 * Плагин генерирует отдельные XML‑файлы sitemap для каждого языка, 
 * указанного в настройках, и опционально один общий индексный файл 
 * (sitemap index). Для языков, отличных от основного, в карту попадают 
 * только те категории и товары, для которых существуют переводы 
 * (таблицы `cot_i18n4marketpro_structure` и `cot_i18n4marketpro_pages`).
 *
 * Все сгенерированные карты кешируются в `datas/cache/sitemap_market/`.
 *
 * Filename:    plugins/sitemap_market/inc/sitemap_market.functions.php
 * sitemap_market plugin for Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * ReadMeMore:       https://abuyfile.com/ru/market/cotonti/plugs/sitemap-market-xml-i18n
 * Support:          https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:           https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 * 
 * Date: Aug 5Th, 2026
 * @package sitemap_market
 * @version 1.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// ========================
// ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ
// ========================

/**
 * Удаляет из XML все символы табуляции, переноса строки и возврата каретки
 *
 * @param  string $xml Исходный XML
 * @return string       Сжатый XML (одна строка)
 */
function sitemap_market_compress($xml)
{
    return str_replace(["\t", "\r", "\n"], '', $xml);
}

/**
 * Преобразует UNIX‑timestamp в формат W3C (ISO 8601) для тега <lastmod>
 *
 * @param  int    $timestamp Метка времени (0 – дата не задана)
 * @return string             Строка вида '2026-08-03T12:00:00+00:00' или пустая строка
 */
function sitemap_market_date($timestamp)
{
    return $timestamp > 0 ? date('c', $timestamp) : '';
}

/**
 * Возвращает значение для <changefreq>, если оно отлично от 'default'
 *
 * @param  string $value Значение из конфигурации плагина
 * @return string         Пустая строка или значение (always, hourly, daily, weekly, monthly, yearly, never)
 */
function sitemap_market_freq($value)
{
    return $value === 'default' ? '' : $value;
}

/**
 * Возвращает значение для <priority>, если оно отлично от 0.5 (значение по умолчанию)
 *
 * @param  string $value Значение из конфигурации плагина
 * @return string         Пустая строка или число от 0.0 до 1.0
 */
function sitemap_market_prio($value)
{
    return $value == '0.5' ? '' : $value;
}

// ========================
// СОХРАНЕНИЕ КАРТЫ В КЕШ
// ========================

/**
 * Сохраняет готовый XML‑файл карты сайта в папку кеша.
 *
 * Имя файла формируется как `{lang}.xml` или `{lang}.{номер_части}.xml`,
 * если общее количество URL превышает лимит на один файл.
 *
 * @param string $xml  XML‑содержимое (urlset)
 * @param string $lang Код языка (ua, en, ru, pl)
 * @param int    $d    Номер части (0 – основная карта)
 */
function sitemap_market_save($xml, $lang, $d = 0)
{
    $dir = Cot::$cfg['cache_dir'] . '/sitemap_market';
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    $suffix   = ($d > 0) ? ".$d" : '';
    $filename = $dir . '/' . $lang . $suffix . '.xml';
    file_put_contents($filename, sitemap_market_compress($xml));
}

// ========================
// ФОРМИРОВАНИЕ ОДНОЙ ЗАПИСИ <url>
// ========================

/**
 * Парсит один элемент (категорию или товар) и добавляет его в XTemplate.
 *
 * Если текущий файл достиг лимита `$perpage`, он сохраняется и начинается новый.
 *
 * @param XTemplate $t       Объект шаблона
 * @param int       &$items  Счётчик добавленных URL (передаётся по ссылке)
 * @param array     $item    Ассоциативный массив с ключами:
 *                           'name'   - тип ссылки (обычно 'market'),
 *                           'params' - параметры для cot_url(),
 *                           'date'   - timestamp последнего изменения,
 *                           'freq'   - частота изменения,
 *                           'prio'   - приоритет
 * @param int       $perpage Максимальное количество URL в одном файле
 * @param string    $lang    Код языка
 */
function sitemap_market_parse(&$t, &$items, $item, $perpage, $lang)
{
    // Если достигнут лимит, сохраняем текущий файл и сбрасываем шаблон
    if ($items > 0 && $items % $perpage == 0) {
        $d = (int)($items / $perpage) - 1;
        $t->parse();
        sitemap_market_save($t->text(), $lang, $d);
        $t->reset();
    }

    // Формируем абсолютный URL с учётом языка
    $url = sitemap_market_url($lang, $item['name'], $item['params']);

    // Заполняем шаблон
    $t->assign([
        'SITEMAP_ROW_URL'   => $url,
        'SITEMAP_ROW_DATE'  => sitemap_market_date($item['date']),
        'SITEMAP_ROW_FREQ'  => sitemap_market_freq($item['freq']),
        'SITEMAP_ROW_PRIO'  => sitemap_market_prio($item['prio']),
    ]);
    $t->parse('MAIN.SITEMAP_ROW');
    $items++;
}

// ========================
// РАБОТА С ЯЗЫКАМИ
// ========================

/**
 * Возвращает массив языковых кодов, для которых нужно генерировать карты.
 *
 * Источники (в порядке приоритета):
 *   1. Настройка плагина `languages` (строка через запятую).
 *   2. Активные локали из плагина `i18n4marketpro` (параметр `locales`).
 *   3. Если ничего не найдено — только язык по умолчанию.
 *
 * Язык по умолчанию всегда добавляется первым, даже если он отсутствует в списке.
 *
 * @return array Список языков, например ['ua', 'en', 'ru', 'pl']
 */
function sitemap_market_get_languages()
{
    $cfg         = Cot::$cfg['plugin']['sitemap_market'];
    $defaultLang = $cfg['default_lang'] ?? Cot::$cfg['defaultlang'];

    // 1. Языки явно указаны в настройках плагина sitemap_market
    if (!empty($cfg['languages'])) {
        $langs = array_map('trim', explode(',', $cfg['languages']));
        $langs = array_filter($langs);
        // Гарантируем, что язык по умолчанию присутствует и идёт первым
        if (!in_array($defaultLang, $langs)) {
            array_unshift($langs, $defaultLang);
        } else {
            // Убираем его из текущей позиции и вставляем в начало
            $langs = array_diff($langs, [$defaultLang]);
            array_unshift($langs, $defaultLang);
        }
        return array_values($langs);
    }

    // 2. Языки не указаны — берём все локали из плагина i18n4marketpro,
    //    но только если этот плагин активен (защита от ошибки, если плагин не установлен)
    if (cot_plugin_active('i18n4marketpro')) {
        $i18nLocales = Cot::$cfg['plugin']['i18n4marketpro']['locales'] ?? '';
        if (!empty($i18nLocales)) {
            $langs = [];
            // Формат locales аналогичен плагину i18n: строки вида "ua|Українська" или "en|English"
            $lines = preg_split('/\r?\n/', $i18nLocales);
            foreach ($lines as $line) {
                $parts = explode('|', $line);
                $code  = trim($parts[0] ?? '');
                if ($code !== '') {
                    $langs[$code] = true;
                }
            }
            $langs = array_keys($langs);
            // Язык по умолчанию — первым
            if (!in_array($defaultLang, $langs)) {
                array_unshift($langs, $defaultLang);
            } else {
                $langs = array_diff($langs, [$defaultLang]);
                array_unshift($langs, $defaultLang);
            }
            return $langs;
        }
    }

    // 3. Если ничего не найдено — только язык по умолчанию
    return [$defaultLang];
}

/**
 * Строит абсолютный URL страницы с учётом языкового префикса.
 *
 * Для основного языка префикс не добавляется, для остальных – добавляется.
 * Кроме того, проверяется, не содержит ли путь уже языковой префикс 
 * (это возможно из‑за работы Cotonti) – если да, дублирование предотвращается.
 *
 * @param  string       $lang   Код языка
 * @param  string       $name   Тип URL ('market')
 * @param  string|array $params Параметры для cot_url()
 * @return string               Будем строить Абсолютный URL, например:
 *        https://yourdomain.com/index.php?e=market&c=books&id=1 вместо /index.php?e=market&c=books&id=1
 *        https://yourdomain.com/en/books/my-page-item-alias (с ЧПУ) вместо /en/books/my-page-item-alias  
 *   
 *    
 * просто для понимания в догонку мы добавляем COT_ABSOLUTE_URL: Относительный URL, пример:
 *    $urlparams = empty($item['fieldmrkt_alias']) ? array('c' => $item['fieldmrkt_cat'], 'id' => $id) :
 *        array('c' => $item['fieldmrkt_cat'], 'al' => $al);
 *    cot_url('market', $urlparams, '', false, true),
 */
function sitemap_market_url($lang, $name, $params)
{
    $defaultLang = Cot::$cfg['plugin']['sitemap_market']['default_lang'] ?? Cot::$cfg['defaultlang'] ?? 'ru';
    $relative    = cot_url($name, $params);
    // Убираем ведущий слеш для удобства
    $relative    = ltrim($relative, '/');

    // Проверяем, не начинается ли путь уже с языкового префикса
    $langPrefix = $lang . '/';
    if (strpos($relative, $langPrefix) === 0) {
        // Префикс уже присутствует – не дублируем
        $url = rtrim(COT_ABSOLUTE_URL, '/') . '/' . $relative;
    } else {
        if ($lang !== $defaultLang) {
            $url = rtrim(COT_ABSOLUTE_URL, '/') . '/' . $lang . '/' . $relative;
        } else {
            $url = rtrim(COT_ABSOLUTE_URL, '/') . '/' . $relative;
        }
    }
    return $url;
}

/**
 * Формирует URL самой карты сайта (для использования в индексном файле).
 *
 * Если включены красивые URL (`use_pretty_urls`), то адрес будет вида
 *   - `https://yourdomain.com/sitemap-market.xml` (основной язык)
 *   - `https://yourdomain.com/en/sitemap-market.xml` (дополнительный язык)
 * Иначе – прямая ссылка с `index.php?r=sitemap_market`.
 *
 * @param  string $lang Код языка
 * @return string        Полный URL карты сайта для данного языка
 */
function sitemap_market_index_url($lang)
{
    $cfg         = Cot::$cfg['plugin']['sitemap_market'];
    $defaultLang = $cfg['default_lang'] ?? Cot::$cfg['defaultlang'] ?? 'ru';
    $usePretty   = !empty($cfg['use_pretty_urls']);

    if ($usePretty) {
        $suffix = ($lang === $defaultLang)
            ? 'sitemap-market.xml'
            : $lang . '/sitemap-market.xml';
        return rtrim(COT_ABSOLUTE_URL, '/') . '/' . $suffix;
    } else {
        $query = ($lang === $defaultLang)
            ? 'r=sitemap_market'
            : "r=sitemap_market&l=$lang";
        return COT_ABSOLUTE_URL . 'index.php?' . $query;
    }
}

// ========================
// ГЕНЕРАЦИЯ КАРТЫ ДЛЯ ОДНОГО ЯЗЫКА
// ========================

/**
 * Создаёт (или обновляет) кешированные XML‑файлы карты сайта для одного языка.
 *
 * Алгоритм:
 *  1. Если язык не является основным, загружаются списки переведённых категорий
 *     и товаров из таблиц i18n4marketpro.
 *  2. Для каждой категории, доступной пользователю (и, если требуется, имеющей перевод),
 *     добавляются URL самой категории и страницы пагинации (если включены в настройках).
 *  3. Добавляются все активные товары. Для неосновного языка – только те, у которых
 *     есть перевод.
 *  4. Полученный XML сохраняется в файл(ы) в `datas/cache/sitemap_market/`.
 *  5. Вспомогательный файл `{lang}.count` запоминает общее количество URL для данного языка.
 *
 * @param string $lang        Код языка
 * @param int    $perpage     Максимальное число URL в одном файле
 * @param array  $cfgPlug     Настройки плагина sitemap_market
 * @param string $defaultLang Основной язык (без префикса)
 */
function sitemap_market_generate_language($lang, $perpage, $cfgPlug, $defaultLang)
{
    global $cacheDir, $db_x;   // $cacheDir определена в sitemap_market.ajax.php, $db_x — в Cotonti

    $t     = new XTemplate(cot_tplfile('sitemap_market', 'plug'));
    $items = 0;

    // ---------- Загрузка переводов (только для неосновных языков) ----------
    $translatedCats  = null;   // [code => true] – категории, имеющие перевод
    $translatedItems = null;   // [id   => true] – товары, имеющие перевод

    // Загружаем переводы, только если плагин i18n4marketpro активен и язык не основной
    if ($lang !== $defaultLang && cot_plugin_active('i18n4marketpro')) {
        // Категории с переводом
        $translatedCats = [];
        $res = Cot::$db->query(
            "SELECT istructure_code FROM " . $db_x . "i18n4marketpro_structure WHERE istructure_locale = ?",
            [$lang]
        );
        while ($row = $res->fetch()) {
            $translatedCats[$row['istructure_code']] = true;
        }
        $res->closeCursor();

        // Товары с переводом
        $translatedItems = [];
        $res = Cot::$db->query(
            "SELECT ipage_id FROM " . $db_x . "i18n4marketpro_pages WHERE ipage_locale = ?",
            [$lang]
        );
        while ($row = $res->fetch()) {
            $translatedItems[(int)$row['ipage_id']] = true;
        }
        $res->closeCursor();
    }

    // ---------- Категории ----------
    $auth_cache    = [];
    $category_list = Cot::$structure['market'] ?? [];

    foreach ($category_list as $c => $cat) {
        if (!is_array($cat)) {
            continue;
        }
        // Если есть список переведённых категорий и текущая категория в нём отсутствует – пропускаем
        if ($translatedCats !== null && !isset($translatedCats[$c])) {
            continue;
        }

        // Проверяем право на чтение
        $auth_cache[$c] = cot_auth('market', $c, 'R');
        if (empty($auth_cache[$c])) {
            continue;
        }

        // Определяем количество страниц пагинации для этой категории
        $catConfig        = Cot::$cfg['market']['cat_' . $c] ?? [];
        $defaultCatConfig = Cot::$cfg['market']['cat___default'] ?? [];
        $maxrowsperpage   = (int) max(1,
            $catConfig['maxrowsperpage'] ?? $defaultCatConfig['maxrowsperpage'] ?? 0
        );

        $catCount      = (int)($cat['count'] ?? 0);
        $usePagination = $cfgPlug['marketCategoryPagination'] ?? false;
        $subs          = ($usePagination && $maxrowsperpage > 0)
            ? (int)floor($catCount / $maxrowsperpage) + 1
            : 1;

        $easypagenav = Cot::$cfg['easypagenav'] ?? false;

        for ($pg = 1; $pg <= $subs; $pg++) {
            $offset = $easypagenav ? $pg : ($pg - 1) * $maxrowsperpage;
            $params = $pg > 1 ? "c=$c&d=$offset" : "c=$c";

            sitemap_market_parse($t, $items, [
                'name'   => 'market',
                'params' => $params,
                'date'   => '',
                'freq'   => $cfgPlug['market_freq'] ?? 'weekly',
                'prio'   => $cfgPlug['market_prio'] ?? '0.5',
            ], $perpage, $lang);
        }
    }

    // ---------- Товары ----------
    $where   = [];
    $where[] = 'm.fieldmrkt_state = 0';
    $where[] = 'm.fieldmrkt_date <= ' . Cot::$sys['now'];

    // Если язык не основной – ограничиваем товары только переведёнными
    if ($translatedItems !== null) {
        if (empty($translatedItems)) {
            // Нет ни одного переведённого товара – сохраняем пустую карту
            $t->parse();
            sitemap_market_save($t->text(), $lang, 0);
            file_put_contents($cacheDir . '/' . $lang . '.count', 0);
            return;
        }
        $ids     = implode(',', array_keys($translatedItems));
        $where[] = "m.fieldmrkt_id IN ($ids)";
    }

    $whereSql = 'WHERE ' . implode(' AND ', $where);
    $res = Cot::$db->query(
        "SELECT m.fieldmrkt_id, m.fieldmrkt_alias, m.fieldmrkt_cat, m.fieldmrkt_updated
         FROM " . Cot::$db->market . " AS m
         $whereSql
         ORDER BY m.fieldmrkt_cat, m.fieldmrkt_id"
    );

    while ($row = $res->fetch()) {
        $cat = $row['fieldmrkt_cat'] ?? '';
        if (empty($cat) || empty($auth_cache[$cat])) {
            continue;
        }

        $params = ['c' => $cat];
        if (!empty($row['fieldmrkt_alias'])) {
            $params['al'] = $row['fieldmrkt_alias'];
        } else {
            $params['id'] = $row['fieldmrkt_id'];
        }

        sitemap_market_parse($t, $items, [
            'name'   => 'market',
            'params' => $params,
            'date'   => $row['fieldmrkt_updated'] ?? 0,
            'freq'   => $cfgPlug['market_freq'] ?? 'weekly',
            'prio'   => $cfgPlug['market_prio'] ?? '0.5'
        ], $perpage, $lang);

        unset($row);
    }
    $res->closeCursor();

    // Сохраняем последнюю (или единственную) часть карты и записываем счётчик
    $d = $items > 0 ? (int)ceil($items / $perpage) - 1 : 0;
    $t->parse();
    sitemap_market_save($t->text(), $lang, $d);
    file_put_contents($cacheDir . '/' . $lang . '.count', $items);
}