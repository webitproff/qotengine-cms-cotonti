<?php
declare(strict_types=1);

/**
 * Page Category Location Templates for CMF Cotonti Siena v.0.9.26+, PHP v.8.5+, MySQL v.8.4
 *
 * Filename: pagecatlocationtpl.functions.php
 * Purpose:  Определяет категорию (и, для страницы, её ID) текущего запроса модуля Page и подбирает
 *           существующий в теме шаблон шапки или подвала:
 *               {header|footer}.page.{cat}.pagehasid.tpl  - конкретная страница категории {cat}
 *               {header|footer}.page.{cat}.tpl            - список страниц категории {cat}
 *           Результат записывается в Cot::$env['location'] (см. pagecatlocationtpl_apply()).
 * Path:     plugins/pagecatlocationtpl/inc/pagecatlocationtpl.functions.php
 *
 * Принципы безопасности:
 *   - любое значение из запроса проходит cot_import() с типом и затем сверяется с белым списком
 *     категорий Cot::$structure['page']; в имя файла попадают только проверенные коды;
 *   - SQL только с подготовленными параметрами;
 *   - никаких include/eval и записи на диск, плагин ничего не выводит;
 *   - вне модуля Page и при выключенном enablecustomhf плагин не делает ничего.
 *
 * Date: Nov 25, 2026
 *
 * @package pagecatlocationtpl
 * @version 1.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

/** Ключ в Cot::$env, где запоминается исходный location (нужен подвалу для отката). */
const PAGECATLOCATIONTPL_ENV_ORIG = 'pagecatlocationtpl_orig_location';

/** Максимальная длина проверяемых строк запроса. */
const PAGECATLOCATIONTPL_MAX_URI = 2048;
const PAGECATLOCATIONTPL_MAX_CODE = 255;
const PAGECATLOCATIONTPL_MAX_CHAIN = 32;

/**
 * Булева настройка плагина. Если ключа нет (настройки ещё не сохранены) - возвращает $default.
 */
function pagecatlocationtpl_cfg(string $key, bool $default): bool
{
    $settings = Cot::$cfg['plugin']['pagecatlocationtpl'] ?? null;
    if (!is_array($settings) || !array_key_exists($key, $settings)) {
        return $default;
    }

    $value = filter_var($settings[$key], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

    return $value ?? $default;
}

/**
 * Код категории допустим для имени файла: латиница, цифры, "_" и "-".
 */
function pagecatlocationtpl_is_code(string $code): bool
{
    return $code !== ''
        && strlen($code) <= PAGECATLOCATIONTPL_MAX_CODE
        && preg_match('/^[A-Za-z0-9_-]+$/D', $code) === 1;
}

/**
 * Категория существует в структуре модуля Page (белый список).
 */
function pagecatlocationtpl_category_exists(string $code): bool
{
    return pagecatlocationtpl_is_code($code)
        && isset(Cot::$structure['page'][$code]);
}

/**
 * Цепочка категорий для поиска шаблона: сама категория, затем (если включено
 * "inherit_parents") её родители от ближайшего к корню.
 * Родители берутся из поля rpath структуры (коды категорий через точку, от корня к категории).
 *
 * @return list<string>
 */
function pagecatlocationtpl_category_chain(string $cat): array
{
    $chain = [$cat];

    if (!pagecatlocationtpl_cfg('inherit_parents', false)) {
        return $chain;
    }

    $rpath = Cot::$structure['page'][$cat]['rpath'] ?? '';
    if (!is_string($rpath) || $rpath === '') {
        return $chain;
    }

    foreach (array_reverse(explode('.', $rpath)) as $code) {
        if (count($chain) >= PAGECATLOCATIONTPL_MAX_CHAIN) {
            break;
        }
        if ($code !== $cat && pagecatlocationtpl_category_exists($code) && !in_array($code, $chain, true)) {
            $chain[] = $code;
        }
    }

    return $chain;
}

/**
 * Определяет, что запрошено: страница (page_id > 0) или список категории (page_id = 0).
 * Возвращает null, если запрос не относится к просмотру страницы или списка категории.
 *
 * Результат кэшируется на время запроса, поэтому шапка и подвал работают с одним и тем же
 * контекстом (в подвале глобальная $pag уже может быть переменной цикла списка).
 *
 * @return array{cat: string, page_id: int}|null
 */
function pagecatlocationtpl_context(): ?array
{
    static $resolved = false;
    static $context = null;

    if (!$resolved) {
        $resolved = true;
        $context = pagecatlocationtpl_detect_context();
    }

    return $context;
}

/**
 * @return array{cat: string, page_id: int}|null
 */
function pagecatlocationtpl_detect_context(): ?array
{
    // $pag заполняется модулем Page. Используем её только если она точно совпадает с запрошенной страницей
    global $pag;

    // Режим модуля Page. page.php выставляет глобальную $m: 'main' (просмотр страницы), 'list' (список)
    // либо оставляет 'add' / 'edit' / 'counter'. Подмена допустима ТОЛЬКО для main и list.
    global $m;
    $mode = is_string($m) ? $m : '';
    if ($mode !== '') {
        if ($mode !== 'main' && $mode !== 'list') {
            return null;
        }
    } else {
        // Запасной вариант, если глобальная $m недоступна: смотрим параметр запроса
        if (in_array((string)cot_import('m', 'G', 'ALP'), ['add', 'edit', 'counter'], true)) {
            return null;
        }
    }
    // Любой явно переданный m, кроме служебных режимов просмотра, - не публичная страница
    $mGet = (string)cot_import('m', 'G', 'ALP');
    if ($mGet !== '' && $mGet !== 'main' && $mGet !== 'list') {
        return null;
    }

    $id = (int)cot_import('id', 'G', 'INT');
    $alias = (string)cot_import('al', 'G', 'TXT');
    $catParam = (string)cot_import('c', 'G', 'TXT');

    // 1. Страница по числовому ID
    if ($id > 0) {
        if (is_array($pag) && (int)($pag['page_id'] ?? 0) === $id) {
            $cat = (string)($pag['page_cat'] ?? '');
        } else {
            $cat = (string)Cot::$db->query(
                'SELECT page_cat FROM ' . Cot::$db->pages . ' WHERE page_id = ? LIMIT 1',
                [$id]
            )->fetchColumn();
        }

        return pagecatlocationtpl_category_exists($cat) ? ['cat' => $cat, 'page_id' => $id] : null;
    }

    // 2. Страница по алиасу (ЧПУ), при наличии - внутри категории из запроса
    if ($alias !== '') {
        if (strlen($alias) > PAGECATLOCATIONTPL_MAX_CODE) {
            return null;
        }
        $inCat = pagecatlocationtpl_category_exists($catParam) ? $catParam : '';

        if (
            is_array($pag)
            && (string)($pag['page_alias'] ?? '') === $alias
            && ($inCat === '' || (string)($pag['page_cat'] ?? '') === $inCat)
        ) {
            $row = ['page_id' => $pag['page_id'] ?? 0, 'page_cat' => $pag['page_cat'] ?? ''];
        } elseif ($inCat !== '') {
            $row = Cot::$db->query(
                'SELECT page_id, page_cat FROM ' . Cot::$db->pages . ' WHERE page_alias = ? AND page_cat = ? LIMIT 1',
                [$alias, $inCat]
            )->fetch();
        } else {
            $row = Cot::$db->query(
                'SELECT page_id, page_cat FROM ' . Cot::$db->pages . ' WHERE page_alias = ? LIMIT 1',
                [$alias]
            )->fetch();
        }

        if (!is_array($row)) {
            return null;
        }
        $pageId = (int)($row['page_id'] ?? 0);
        $cat = (string)($row['page_cat'] ?? '');

        return ($pageId > 0 && pagecatlocationtpl_category_exists($cat)) ? ['cat' => $cat, 'page_id' => $pageId] : null;
    }

    // 3. Список категории: параметр c
    if ($catParam !== '') {
        return pagecatlocationtpl_category_exists($catParam) ? ['cat' => $catParam, 'page_id' => 0] : null;
    }

    // 4. Список категории: сегменты URL (запасной вариант). Берём самую вложенную существующую категорию
    $uri = (string)($_SERVER['REQUEST_URI'] ?? '');
    if ($uri === '' || strlen($uri) > PAGECATLOCATIONTPL_MAX_URI) {
        return null;
    }
    $path = parse_url($uri, PHP_URL_PATH);
    if (!is_string($path)) {
        return null;
    }

    $segments = array_values(array_filter(explode('/', trim($path, '/')), static fn(string $s): bool => $s !== ''));
    $segments = array_slice($segments, 0, 16);

    // Двухбуквенный языковой префикс (/ru/, /en/) отбрасываем
    if (isset($segments[0]) && strlen($segments[0]) === 2 && ctype_alpha($segments[0])) {
        array_shift($segments);
    }

    for ($i = count($segments) - 1; $i >= 0; $i--) {
        $code = rawurldecode($segments[$i]);
        if (pagecatlocationtpl_category_exists($code)) {
            return ['cat' => $code, 'page_id' => 0];
        }
    }

    return null;
}

/**
 * Файл шаблона {header|footer}.{location}.tpl существует в активной теме.
 * Имя проверяется регулярным выражением, поэтому выйти за каталог темы нельзя.
 *
 * @param string $part     'header' или 'footer'
 * @param string $location например 'page.news.pagehasid'
 */
function pagecatlocationtpl_tpl_exists(string $part, string $location): bool
{
    static $cache = [];

    if ($part !== 'header' && $part !== 'footer') {
        return false;
    }
    if (preg_match('/^page(?:\.[A-Za-z0-9_-]+)+$/D', $location) !== 1) {
        return false;
    }

    $key = $part . '|' . $location;
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    $theme = (string)(Cot::$usr['theme'] ?? '');
    if ($theme === '') {
        $theme = (string)(Cot::$cfg['defaulttheme'] ?? '');
    }
    if ($theme === '' || str_contains($theme, '..') || preg_match('/^[A-Za-z0-9_.-]+$/D', $theme) !== 1) {
        return $cache[$key] = false;
    }

    $file = rtrim((string)Cot::$cfg['themes_dir'], '/\\') . '/' . $theme . '/' . $part . '.' . $location . '.tpl';

    return $cache[$key] = is_file($file);
}

/**
 * Ищет подходящий location для шапки/подвала.
 * Порядок: для страницы - {cat}.pagehasid, затем (если включён page_fallback) {cat};
 * для списка - {cat}. Далее то же для родителей (если включён inherit_parents).
 *
 * @return string|null например 'page.news.pagehasid' или null, если ничего не найдено
 */
function pagecatlocationtpl_find_location(string $part, string $cat, bool $isPageView): ?string
{
    $fallback = pagecatlocationtpl_cfg('page_fallback', true);

    foreach (pagecatlocationtpl_category_chain($cat) as $code) {
        if ($isPageView) {
            $location = 'page.' . $code . '.pagehasid';
            if (pagecatlocationtpl_tpl_exists($part, $location)) {
                return $location;
            }
            if (!$fallback) {
                continue;
            }
        }

        $location = 'page.' . $code;
        if (pagecatlocationtpl_tpl_exists($part, $location)) {
            return $location;
        }
    }

    return null;
}

/**
 * Главная функция, вызывается из хуков header.first и footer.first.
 *
 * Шапка: если найден шаблон - меняет Cot::$env['location']; иначе ничего не трогает.
 * Подвал: если найден шаблон - меняет location (и по настройке сбрасывает ext);
 *         иначе возвращает исходный location, чтобы подвал использовал стандартные
 *         footer.list.tpl / footer.pages.tpl, а не остаток от подмены в шапке.
 *
 * @param string $part 'header' или 'footer'
 */
function pagecatlocationtpl_apply(string $part): void
{
    if ((string)(Cot::$env['ext'] ?? '') !== 'page') {
        return;
    }
    // Без enablecustomhf Cotonti использует только header.tpl / footer.tpl
    if (empty(Cot::$cfg['enablecustomhf'])) {
        return;
    }
    if (!pagecatlocationtpl_cfg($part === 'header' ? 'enable_header' : 'enable_footer', true)) {
        return;
    }

    if (!isset(Cot::$env[PAGECATLOCATIONTPL_ENV_ORIG])) {
        Cot::$env[PAGECATLOCATIONTPL_ENV_ORIG] = (string)(Cot::$env['location'] ?? '');
    }

    $context = pagecatlocationtpl_context();
    $location = $context !== null
        ? pagecatlocationtpl_find_location($part, $context['cat'], $context['page_id'] > 0)
        : null;

    if ($location !== null) {
        Cot::$env['location'] = $location;
        if ($part === 'footer' && pagecatlocationtpl_cfg('footer_reset_ext', true)) {
            Cot::$env['ext'] = '';
        }
        return;
    }

    if ($part === 'footer') {
        Cot::$env['location'] = Cot::$env[PAGECATLOCATIONTPL_ENV_ORIG];
    }
}
