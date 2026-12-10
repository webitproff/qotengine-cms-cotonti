<?php
declare(strict_types=1);

/**
 * Seo Page Pro plug  PHP 8.5+, MySQL 8.4+, Cotonti CMF v.1.0+.
 * Purpose: функции плагина (очистка текста, URL, картинка из pageimages, данные страницы, JSON-LD).
 * Notes: Page module. Все функции вызываются из хуков плагина (header.tags, page.tags, page.main).
 * Filename: seopagepro.functions.php
 * @package SeoPagePro
 * @version 3.3.0
 * @copyright (c) webitproff 2026 https://github.com/webitproff or https://abuyfile.com/users/webitproff
 * @license BSD
 *
 * Используются ТОЛЬКО функции и переменные, которые есть в ядре Cotonti / модуле page
 * (проверено по коду page.php / page.functions.php) и в плагине pageimages:
 *   cot_incfile, cot_plugin_active, cot_url, cot_parse, Cot::$cfg / $usr / $out / $L / $sys / $db,
 *   $db_pages, $db_users, $db_structure, $db_i18n_pages, $db_i18n_structure,
 *   cot\users\UsersHelper::getInstance()->getFullName() / ->getUrl(),
 *   pageimages: cot_pageimages_active(), cot_pageimages_public(), cot_pageimages_prefetch().
 */

defined('COT_CODE') or die('Wrong URL');

/* ============================================================================
 * Базовые помощники: настройки, экранирование, JSON
 * ========================================================================== */

/**
 * Значение настройки плагина (Cot::$cfg['plugin']['seopagepro'][$key]) как строка.
 */
function seopagepro_cfg(string $key, string $default = ''): string
{
    $value = Cot::$cfg['plugin']['seopagepro'][$key] ?? null;

    return is_scalar($value) && (string) $value !== '' ? (string) $value : $default;
}

/**
 * Экранирование для HTML-атрибутов и текста (один раз, на выводе).
 * Внутри плагина все тексты хранятся «чистыми» (без HTML-сущностей), экранируем только перед выводом.
 */
function seopagepro_e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * JSON для вставки в <script type="application/ld+json">.
 * JSON_HEX_TAG и JSON_HEX_AMP превращают < > & в < > &, поэтому текст страницы
 * не может закрыть тег </script> (защита от XSS в JSON-LD). Кириллица и слеши остаются читаемыми.
 */
function seopagepro_json(array $data): string
{
    $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
        | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR;

    return (string) json_encode($data, $flags);
}

/**
 * Готовый блок <script type="application/ld+json">...</script>.
 */
function seopagepro_ldjson_script(array $data): string
{
    return '<script type="application/ld+json">' . seopagepro_json($data) . '</script>' . "\n";
}

/**
 * Одна мета-строка. $attr = 'property' (Open Graph) или 'name' (Twitter, description).
 * Пустое значение - тег не выводится.
 */
function seopagepro_meta(string $attr, string $key, string $content): string
{
    if ($content === '') {
        return '';
    }

    return '<meta ' . $attr . '="' . seopagepro_e($key) . '" content="' . seopagepro_e($content) . '">' . "\n";
}

/* ============================================================================
 * Очистка и обрезка текста
 * ========================================================================== */

/**
 * Превращает HTML (или BB-код) в чистый текст БЕЗ слипшихся слов.
 *
 * Причина бага «покупця.Як покупцю»: strip_tags() просто удаляет теги, а между </p> и <p> пробела нет.
 * Поэтому ПЕРЕД strip_tags каждый блочный тег (p, div, br, li, h1-h6, td, tr ...) заменяется пробелом.
 * Строчные теги (b, i, strong, a, span ...) пробелом не заменяются: "<b>сло</b>во" остаётся "слово".
 *
 * @param string $html  исходный текст страницы / описания
 * @param bool   $bb    true - дополнительно удалить BB-теги вида [b], [url=...], [/quote] (если страница не html)
 */
function seopagepro_text(string $html, bool $bb = false): string
{
    if ($html === '') {
        return '';
    }
    // битый UTF-8 лечим сразу, иначе preg_* с флагом /u вернёт null
    if (!mb_check_encoding($html, 'UTF-8')) {
        $html = mb_scrub($html, 'UTF-8');
    }

    // 1. <script> и <style> вместе с содержимым, HTML-комментарии
    $html = preg_replace('~<(script|style)\b[^>]*>.*?</\1\s*>~is', ' ', $html) ?? $html;
    $html = preg_replace('~<!--.*?-->~s', ' ', $html) ?? $html;

    // 2. блочные теги (открывающие, закрывающие и самозакрывающиеся) -> пробел
    $html = preg_replace(
        '~</?(?:address|article|aside|blockquote|br|dd|details|div|dl|dt|fieldset|figcaption|figure|footer|form'
        . '|h[1-6]|header|hr|li|main|nav|ol|p|pre|section|summary|table|tbody|td|tfoot|th|thead|tr|ul)\b[^>]*>~i',
        ' ',
        $html
    ) ?? $html;

    // 3. BB-теги (только если страница не в формате html), напр. [b] [/b] [url=https://...] [img]
    if ($bb) {
        $html = preg_replace('~\[/?[a-z][a-z0-9_]*(?:=[^\]\r\n]*)?\]~i', ' ', $html) ?? $html;
    }

    // 4. остальные теги удаляем без пробела, затем декодируем сущности (&nbsp; &laquo; &amp; ...)
    $text = strip_tags($html);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5 | ENT_SUBSTITUTE, 'UTF-8');

    // 5. нестандартные пробелы -> обычный; невидимые символы и управляющие коды убираем
    $text = preg_replace('~[\x{00A0}\x{1680}\x{2000}-\x{200A}\x{2028}\x{2029}\x{202F}\x{205F}\x{3000}]~u', ' ', $text) ?? $text;
    $text = preg_replace('~[\x{00AD}\x{200B}-\x{200D}\x{2060}\x{FEFF}]~u', '', $text) ?? $text;
    $text = preg_replace('~[\x00-\x1F\x7F]~', ' ', $text) ?? $text;

    // 6. схлопываем пробелы
    return trim(preg_replace('~\s+~u', ' ', $text) ?? $text);
}

/**
 * Обрезает текст до $max символов по границе слова и добавляет «…». $max <= 0 - без обрезки.
 */
function seopagepro_truncate(string $text, int $max): string
{
    if ($max <= 0 || mb_strlen($text, 'UTF-8') <= $max) {
        return $text;
    }
    $cut = mb_substr($text, 0, $max, 'UTF-8');
    // если резали посреди слова - откатываемся к последнему пробелу (но не слишком далеко)
    if (mb_substr($text, $max, 1, 'UTF-8') !== ' ') {
        $pos = mb_strrpos($cut, ' ', 0, 'UTF-8');
        if ($pos !== false && $pos > (int) ($max / 2)) {
            $cut = mb_substr($cut, 0, $pos, 'UTF-8');
        }
    }
    $cut = preg_replace('~[\s,;:\-\x{2013}\x{2014}]+$~u', '', $cut) ?? $cut;

    return $cut . '…';
}

/**
 * Количество слов (буквы и цифры любых алфавитов; дефис внутри слова не разрывает слово).
 * Раньше использовался str_word_count() со списком кириллицы, в котором не было і ї є ґ.
 */
function seopagepro_word_count(string $text): int
{
    return (int) preg_match_all('~[\p{L}\p{N}]+(?:[\-\'’][\p{L}\p{N}]+)*~u', $text);
}

/**
 * Время чтения в минутах (200 слов в минуту, минимум 1). $text - уже очищенный текст.
 */
function seopagepro_read_time(string $text): int
{
    return max(1, (int) ceil(seopagepro_word_count($text) / 200));
}

/* ============================================================================
 * URL: единая точка сборки (исправление «https://domain.comru/prom»)
 * ========================================================================== */

/**
 * Базовый URL сайта без слеша в конце: Cot::$cfg['mainurl'] (запасной вариант - COT_ABSOLUTE_URL).
 */
function seopagepro_base_url(): string
{
    $base = trim((string) (Cot::$cfg['mainurl'] ?? ''));
    if ($base === '' && defined('COT_ABSOLUTE_URL')) {
        $base = (string) COT_ABSOLUTE_URL;
    }

    return rtrim($base, '/');
}

/**
 * Делает из URL абсолютный. ЕДИНСТВЕННОЕ место, где домен склеивается с путём.
 *
 * Причина бага: cot_url() при включённой локали (плагин i18n) возвращает путь БЕЗ ведущего слеша ("ru/prom"),
 * а код делал $baseUrl . cot_url(...) -> "https://promhand.com" . "ru/prom" = "https://promhand.comru/prom".
 *
 *   'https://x.com/ru/a'      -> без изменений (уже абсолютный)
 *   '//cdn.x.com/a.webp'      -> схема берётся у сайта
 *   '/attach_pages/2/a.webp'  -> протокол+хост сайта + путь (путь уже содержит папку сайта, как у pageimages)
 *   'ru/prom'                 -> mainurl + '/' + 'ru/prom'
 *   ''                        -> mainurl
 */
function seopagepro_abs_url(string $url): string
{
    $url = trim($url);
    $base = seopagepro_base_url();
    if ($url === '') {
        return $base;
    }
    if (preg_match('~^https?://~i', $url)) {
        return $url;
    }
    if (str_starts_with($url, '//')) {
        $scheme = parse_url($base, PHP_URL_SCHEME);
        return (is_string($scheme) && $scheme !== '' ? $scheme : 'https') . ':' . $url;
    }
    if ($url[0] === '/') {
        $parts = parse_url($base);
        if (is_array($parts) && !empty($parts['scheme']) && !empty($parts['host'])) {
            return $parts['scheme'] . '://' . $parts['host'] . (!empty($parts['port']) ? ':' . $parts['port'] : '') . $url;
        }
    }

    return $base . '/' . ltrim($url, '/');
}

/**
 * Безопасный путь/URL из настроек: либо http(s)://..., либо относительный путь без схемы и без "..".
 * Всё остальное (javascript:, data:, пустое) -> $default.
 */
function seopagepro_clean_path(string $value, string $default): string
{
    $value = trim($value);
    if ($value === '' || preg_match('~[\x00-\x20"\'<>\\\\]~', $value) || str_contains($value, '..')) {
        return $default;
    }
    if (preg_match('~^https?://[^/]+~i', $value)) {
        return $value;
    }
    if (preg_match('~^[a-z][a-z0-9+.\-]*:~i', $value)) {
        return $default; // любая другая схема (javascript:, data: ...)
    }

    return ltrim($value, '/');
}

/**
 * Относительный URL страницы (без домена). Приоритет - канонический адрес, который уже построил page.php
 * (Cot::$out['canonical_uri'], учитывает локаль и номер страницы pg), иначе строим через cot_url().
 */
function seopagepro_page_rel_url(array $pag): string
{
    $canonical = Cot::$out['canonical_uri'] ?? '';
    if (is_string($canonical) && $canonical !== '') {
        // cot_url() без флага bypass отдаёт &amp; - в данных нужен обычный &
        return html_entity_decode($canonical, ENT_QUOTES, 'UTF-8');
    }
    $params = ['c' => (string) ($pag['page_cat'] ?? '')];
    $alias = (string) ($pag['page_alias'] ?? '');
    if ($alias !== '') {
        $params['al'] = $alias;
    } else {
        $params['id'] = (int) ($pag['page_id'] ?? 0);
    }

    return (string) cot_url('page', $params, '', true);
}

/**
 * Абсолютный URL категории страниц.
 */
function seopagepro_category_abs_url(string $cat): string
{
    return seopagepro_abs_url((string) cot_url('page', ['c' => $cat], '', true));
}

/* ============================================================================
 * Локаль
 * ========================================================================== */

/**
 * Код текущего языка в Cotonti ('ru', 'en', 'ua' ...).
 */
function seopagepro_locale_code(): string
{
    $code = (string) (Cot::$usr['lang'] ?? '');
    if ($code === '') {
        $code = (string) (Cot::$cfg['defaultlang'] ?? 'en');
    }

    return $code;
}

/**
 * Локаль в двух форматах:
 *  'og'   - для og:locale (формат язык_ТЕРРИТОРИЯ, например ru_RU, uk_UA);
 *  'lang' - для JSON-LD inLanguage (BCP 47, например ru, uk). Код 'ua' в Cotonti - это украинский, в BCP 47 он 'uk'.
 *
 * @return array{og: string, lang: string}
 */
function seopagepro_locale(string $code): array
{
    $code = strtolower(trim($code));
    $code = $code === 'ua' ? 'uk' : $code;
    $og = [
        'ru' => 'ru_RU', 'uk' => 'uk_UA', 'en' => 'en_US', 'de' => 'de_DE', 'fr' => 'fr_FR', 'es' => 'es_ES',
        'it' => 'it_IT', 'pl' => 'pl_PL', 'pt' => 'pt_PT', 'tr' => 'tr_TR', 'nl' => 'nl_NL', 'cs' => 'cs_CZ',
        'ro' => 'ro_RO', 'bg' => 'bg_BG', 'be' => 'be_BY', 'kk' => 'kk_KZ', 'zh' => 'zh_CN', 'ja' => 'ja_JP',
        'ko' => 'ko_KR',
    ];
    if (!preg_match('~^[a-z]{2,3}(?:[_\-][a-z0-9]{2,8})*$~', $code)) {
        return ['og' => '', 'lang' => ''];
    }
    $lang = str_replace('_', '-', $code);
    if (isset($og[$code])) {
        return ['og' => $og[$code], 'lang' => $lang];
    }
    $parts = preg_split('~[_\-]~', $code);
    $ogCode = isset($parts[1]) && strlen($parts[1]) === 2 ? $parts[0] . '_' . strtoupper($parts[1]) : $parts[0];

    return ['og' => $ogCode, 'lang' => $lang];
}

/* ============================================================================
 * Картинка: ТОЛЬКО плагин pageimages
 * ========================================================================== */

/**
 * Код типа картинки pageimages из настроек плагина (по умолчанию 'cover').
 */
function seopagepro_image_type(): string
{
    $type = strtolower(seopagepro_cfg('image_type', 'cover'));

    return preg_match('~^[a-z0-9_\-]{1,32}$~', $type) ? $type : 'cover';
}

/**
 * Подключает функции pageimages. true - плагин установлен, включён и функции доступны.
 */
function seopagepro_pageimages_ready(): bool
{
    static $ready = null;
    if ($ready === null) {
        $ready = false;
        if (cot_plugin_active('pageimages')) {
            if (!function_exists('cot_pageimages_active')) {
                require_once cot_incfile('pageimages', 'plug');
            }
            $ready = function_exists('cot_pageimages_active') && function_exists('cot_pageimages_public');
        }
    }

    return $ready;
}

/**
 * Загружает картинки многих страниц одним запросом (для списка связанных публикаций).
 *
 * @param int[] $ids
 */
function seopagepro_images_prefetch(array $ids): void
{
    if ($ids && seopagepro_pageimages_ready() && function_exists('cot_pageimages_prefetch')) {
        try {
            cot_pageimages_prefetch($ids);
        } catch (Throwable $e) {
            // картинки - не критично: страница должна открыться и без них
        }
    }
}

/**
 * Собственная картинка страницы из pageimages (тип из настройки image_type, по умолчанию 'cover'),
 * например attach_pages/2/2-6ab97692104aad92.webp. null - у страницы такой картинки нет.
 *
 * @return array{url: string, w: int, h: int, alt: string, mime: string, own: bool}|null
 */
function seopagepro_page_own_image(int $pageId): ?array
{
    static $cache = [];
    if (array_key_exists($pageId, $cache)) {
        return $cache[$pageId];
    }
    $res = null;
    if ($pageId > 0 && seopagepro_pageimages_ready()) {
        try {
            $row = cot_pageimages_active($pageId)[seopagepro_image_type()] ?? null;
            if (is_array($row)) {
                $img = cot_pageimages_public($row);
                if ($img['url'] !== '') {
                    $url = seopagepro_abs_url((string) $img['url']);
                    $res = [
                        'url' => $url,
                        'w' => (int) $img['w'],
                        'h' => (int) $img['h'],
                        'alt' => seopagepro_text((string) $img['alt']),
                        'mime' => seopagepro_mime($url),
                        'own' => true,
                    ];
                }
            }
        } catch (Throwable $e) {
            // нет картинки - пойдём на запасной вариант
        }
    }

    return $cache[$pageId] = $res;
}

/**
 * MIME-тип картинки по расширению в URL ('' если расширение неизвестно).
 */
function seopagepro_mime(string $url): string
{
    $ext = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));

    return ['webp' => 'image/webp', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
        'gif' => 'image/gif', 'avif' => 'image/avif'][$ext] ?? '';
}

/**
 * Картинка из настройки (путь без домена или http(s) URL) в виде массива картинки; размеры 0.
 *
 * @return array{url: string, w: int, h: int, alt: string, mime: string, own: bool}
 */
function seopagepro_setting_image(string $value, string $default): array
{
    $url = seopagepro_abs_url(seopagepro_clean_path($value, $default));

    return ['url' => $url, 'w' => 0, 'h' => 0, 'alt' => '', 'mime' => seopagepro_mime($url), 'own' => false];
}

/**
 * Главная картинка страницы.
 *
 * Порядок: 1) картинка страницы из pageimages типа image_type (по умолчанию 'cover');
 * 2) картинка по умолчанию из настройки nonimage.
 *
 * @return array{url: string, w: int, h: int, alt: string, mime: string, own: bool}
 *         url - абсолютный URL; w/h - размеры (0, если не известны); own - true, если это картинка страницы
 */
function seopagepro_page_image(int $pageId): array
{
    return seopagepro_page_own_image($pageId)
        ?? seopagepro_setting_image(seopagepro_cfg('nonimage'), 'plugins/seopagepro/img/image.webp');
}

/**
 * Абсолютный URL логотипа сайта (publisher.logo).
 */
function seopagepro_logo_url(): string
{
    return seopagepro_abs_url(seopagepro_clean_path(seopagepro_cfg('nonlogo'), 'plugins/seopagepro/img/logo.webp'));
}

/* ============================================================================
 * Данные страницы: перевод i18n, текст, описание, категория, автор
 * ========================================================================== */

/**
 * Страница с учётом перевода плагина i18n (если плагин активен и язык не основной).
 * Исходный массив $pag НЕ изменяется - возвращается копия.
 *
 * Если перевод найден: page_metatitle заменяется переводом заголовка, а page_metadesc (он только на основном
 * языке) и пустой перевод описания обнуляются, чтобы в description не попал текст на чужом языке.
 *
 * @param array<string, mixed> $pag
 * @return array<string, mixed>
 */
function seopagepro_i18n_page(array $pag, string $locale): array
{
    global $db_i18n_pages;

    $id = (int) ($pag['page_id'] ?? 0);
    if ($id <= 0 || $locale === (string) (Cot::$cfg['defaultlang'] ?? '') || empty($db_i18n_pages) || !cot_plugin_active('i18n')) {
        return $pag;
    }
    try {
        $tr = Cot::$db->query(
            "SELECT ipage_title, ipage_desc, ipage_text FROM $db_i18n_pages WHERE ipage_id = ? AND ipage_locale = ?",
            [$id, $locale]
        )->fetch(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return $pag;
    }
    if (!$tr) {
        return $pag;
    }
    if (!empty($tr['ipage_title'])) {
        $pag['page_title'] = $tr['ipage_title'];
        $pag['page_metatitle'] = $tr['ipage_title'];
    }
    $pag['page_desc'] = (string) ($tr['ipage_desc'] ?? '');
    $pag['page_metadesc'] = '';
    if (!empty($tr['ipage_text'])) {
        $pag['page_text'] = $tr['ipage_text'];
    }

    return $pag;
}

/**
 * Название категории страниц: перевод из i18n_structure (если есть), иначе из structure, иначе код категории.
 */
function seopagepro_category_title(string $cat, string $locale): string
{
    global $db_structure, $db_i18n_structure;

    static $cache = [];
    $key = $cat . '|' . $locale;
    if ($cat === '') {
        return '';
    }
    if (isset($cache[$key])) {
        return $cache[$key];
    }
    $title = '';
    try {
        if ($locale !== (string) (Cot::$cfg['defaultlang'] ?? '') && !empty($db_i18n_structure) && cot_plugin_active('i18n')) {
            $title = (string) Cot::$db->query(
                "SELECT istructure_title FROM $db_i18n_structure WHERE istructure_code = ? AND istructure_locale = ?",
                [$cat, $locale]
            )->fetchColumn();
        }
        if ($title === '') {
            $title = (string) Cot::$db->query(
                "SELECT structure_title FROM $db_structure WHERE structure_code = ? AND structure_area = 'page'",
                [$cat]
            )->fetchColumn();
        }
    } catch (Throwable $e) {
        $title = '';
    }
    $title = seopagepro_text($title);

    return $cache[$key] = ($title !== '' ? $title : $cat);
}

/**
 * Имя автора и URL его профиля (абсолютный).
 * Используется штатный cot\users\UsersHelper (как в исходном плагине); без него - имя из $pag и cot_url('users').
 *
 * @param array<string, mixed> $pag строка страницы с полями пользователя (page.php делает JOIN с users)
 * @return array{name: string, url: string}
 */
function seopagepro_author(array $pag): array
{
    $ownerId = (int) ($pag['page_ownerid'] ?? 0);
    if ($ownerId <= 0) {
        return ['name' => '', 'url' => ''];
    }
    $name = '';
    $url = '';
    try {
        if (class_exists('cot\users\UsersHelper')) {
            $helper = \cot\users\UsersHelper::getInstance();
            $name = (string) $helper->getFullName($pag);
            $url = (string) $helper->getUrl($pag, '', false, true);
        }
    } catch (Throwable $e) {
        $name = '';
        $url = '';
    }
    if ($name === '') {
        $name = (string) ($pag['user_name'] ?? '');
    }
    if ($url === '') {
        $url = (string) cot_url('users', ['m' => 'details', 'id' => $ownerId], '', true);
    }

    return [
        'name' => seopagepro_text($name),
        'url' => seopagepro_abs_url(html_entity_decode($url, ENT_QUOTES, 'UTF-8')),
    ];
}

/**
 * Читаемый HTML страницы. Для страниц не в формате html текст предварительно разбирается штатным парсером
 * cot_parse($text, Cot::$cfg['page']['markup'], $parser) - так же, как это делает модуль page.
 *
 * @return array{html: string, bb: bool}
 */
function seopagepro_page_body(array $pag): array
{
    $text = (string) ($pag['page_text'] ?? '');
    $parser = strtolower((string) ($pag['page_parser'] ?? ''));
    if ($text === '' || $parser === '' || $parser === 'html' || $parser === 'none') {
        return ['html' => $text, 'bb' => false];
    }
    if (function_exists('cot_parse')) {
        try {
            return ['html' => (string) cot_parse($text, Cot::$cfg['page']['markup'] ?? true, $parser), 'bb' => false];
        } catch (Throwable $e) {
            // разбор не удался - ниже вырежем BB-теги вручную
        }
    }

    return ['html' => $text, 'bb' => true];
}

/**
 * Все SEO-данные текущей страницы (считаются один раз за запрос и используются всеми тремя хуками).
 *
 * @param array<string, mixed> $pag
 * @return array<string, mixed>
 */
function seopagepro_page_data(array $pag): array
{
    static $memo = [];

    $locale = seopagepro_locale_code();
    $key = (int) ($pag['page_id'] ?? 0) . '|' . $locale;
    if (isset($memo[$key])) {
        return $memo[$key];
    }
    $row = seopagepro_i18n_page($pag, $locale);

    $title = seopagepro_text((string) (($row['page_metatitle'] ?? '') !== '' ? $row['page_metatitle'] : ($row['page_title'] ?? '')));

    $body = seopagepro_page_body($row);
    $text = seopagepro_text($body['html'], $body['bb']);

    // Описание для meta / OG / Twitter (как и раньше): page_desc -> page_metadesc -> текст страницы
    $summary = seopagepro_text((string) ($row['page_desc'] ?? ''));
    if ($summary === '') {
        $summary = seopagepro_text((string) ($row['page_metadesc'] ?? ''));
    }
    if ($summary === '') {
        $summary = $text;
    }
    // Описание для JSON-LD (как и раньше): текст статьи, а если он пуст - краткое описание
    $ldSummary = $text !== '' ? $text : $summary;

    $date = (int) ($row['page_date'] ?? 0);
    if ($date <= 0) {
        $date = (int) (Cot::$sys['now'] ?? time());
    }
    // dateModified: page_updated (раньше брался page_begin = 0 -> 1970-01-01), не раньше даты публикации
    $modified = max((int) ($row['page_updated'] ?? 0), $date);

    $cat = (string) ($row['page_cat'] ?? '');
    $loc = seopagepro_locale($locale);
    $rel = seopagepro_page_rel_url($row);
    $author = seopagepro_author($row);

    return $memo[$key] = [
        'id' => (int) ($row['page_id'] ?? 0),
        'title' => $title,
        'text' => $text,
        'description' => seopagepro_truncate($summary, 160),
        'ld_description' => seopagepro_truncate($ldSummary, max(0, (int) seopagepro_cfg('ldjson_desc_max', '2500'))),
        'published' => $date,
        'modified' => $modified,
        'cat' => $cat,
        'cat_title' => seopagepro_category_title($cat, $locale),
        'url' => seopagepro_abs_url($rel),
        'locale_og' => $loc['og'],
        'locale_lang' => $loc['lang'],
        'words' => seopagepro_word_count($text),
        'read_time' => seopagepro_read_time($text),
        'author' => $author,
        'image' => seopagepro_page_image((int) ($row['page_id'] ?? 0)),
    ];
}

/**
 * Тип контента Open Graph из настроек (белый список).
 */
function seopagepro_og_type(): string
{
    return seopagepro_cfg('seopagepro_type_og', 'article') === 'product' ? 'product' : 'article';
}

/**
 * Тип schema.org из настроек (белый список). Старые значения 'article' и 'product' заменяются безопасными
 * ('article' -> Article, остальное -> BlogPosting): в schema.org типы регистрозависимы.
 */
function seopagepro_ld_type(): string
{
    $allowed = ['blogposting' => 'BlogPosting', 'article' => 'Article', 'newsarticle' => 'NewsArticle', 'techarticle' => 'TechArticle'];

    return $allowed[strtolower(seopagepro_cfg('seopagepro_type_ldjson', 'BlogPosting'))] ?? 'BlogPosting';
}

/* ============================================================================
 * Категории (список страниц, хук page.list.main)
 * ========================================================================== */

/**
 * Файл соответствий «код категории -> картинка» (inc/seopagepro.categories.php, редактируется вручную).
 * Формат файла: return ['prom' => 'datas/cats/prom.webp', ...]; значения проверяются как пути из настроек.
 *
 * @return array<string, string>
 */
function seopagepro_categories_map(): array
{
    static $map = null;
    if ($map === null) {
        $map = [];
        $file = __DIR__ . '/seopagepro.categories.php';
        if (is_file($file)) {
            $data = (static function (string $f) {
                return include $f;
            })($file);
            foreach (is_array($data) ? $data : [] as $code => $path) {
                if (is_string($code) && is_string($path)) {
                    $map[$code] = $path;
                }
            }
        }
    }

    return $map;
}

/**
 * Картинка категории из файла соответствий. Локальный файл обязан существовать (иначе og:image был бы битым),
 * его размеры и тип берутся из самого файла через getimagesize().
 *
 * @return array{url: string, w: int, h: int, alt: string, mime: string, own: bool}|null
 */
function seopagepro_category_map_image(string $code): ?array
{
    $path = seopagepro_categories_map()[$code] ?? '';
    $path = $path !== '' ? seopagepro_clean_path($path, '') : '';
    if ($path === '') {
        return null;
    }
    $img = seopagepro_setting_image($path, '');
    if (!preg_match('~^https?://~i', $path)) {
        $root = (string) (Cot::$sys['baseDir'] ?? '');
        $file = $root !== '' ? rtrim($root, '/\\') . '/' . $path : '';
        if ($file === '' || !is_file($file)) {
            return null;
        }
        $size = @getimagesize($file);
        if (is_array($size)) {
            $img['w'] = (int) $size[0];
            $img['h'] = (int) $size[1];
            $img['mime'] = is_string($size['mime'] ?? null) ? $size['mime'] : $img['mime'];
        }
    }

    return $img;
}

/**
 * Cover самой свежей опубликованной страницы категории (из pageimages). Просматриваются 5 последних страниц:
 * если у самой новой нет картинки, берётся следующая. Подкатегории не учитываются.
 *
 * @return array{url: string, w: int, h: int, alt: string, mime: string, own: bool}|null
 */
function seopagepro_category_latest_image(string $code): ?array
{
    global $db_pages;

    if ($code === '' || !seopagepro_pageimages_ready()) {
        return null;
    }
    try {
        $now = (int) (Cot::$sys['now'] ?? time());
        $ids = Cot::$db->query(
            "SELECT page_id FROM $db_pages
             WHERE page_cat = ? AND page_state = 0 AND page_begin <= ? AND (page_expire = 0 OR page_expire > ?)
             ORDER BY page_date DESC LIMIT 5",
            [$code, $now, $now]
        )->fetchAll(PDO::FETCH_COLUMN);
    } catch (Throwable $e) {
        return null;
    }
    $ids = array_map('intval', $ids);
    seopagepro_images_prefetch($ids);
    foreach ($ids as $id) {
        $img = seopagepro_page_own_image($id);
        if ($img !== null) {
            return $img;
        }
    }

    return null;
}

/**
 * Картинка категории. Порядок:
 *  1) файл соответствий inc/seopagepro.categories.php (своя картинка для категории);
 *  2) cover самой свежей страницы категории (если включена настройка catimage_latest);
 *  3) общая картинка для категорий (настройка catimage);
 *  4) картинка по умолчанию (настройка nonimage).
 *
 * @return array{url: string, w: int, h: int, alt: string, mime: string, own: bool}
 */
function seopagepro_category_image(string $code): array
{
    $img = seopagepro_category_map_image($code);
    if ($img === null && seopagepro_cfg('catimage_latest', '1') === '1') {
        $img = seopagepro_category_latest_image($code);
    }
    if ($img === null && seopagepro_cfg('catimage') !== '') {
        $img = seopagepro_setting_image(seopagepro_cfg('catimage'), 'plugins/seopagepro/img/image.webp');
    }

    return $img ?? seopagepro_setting_image(seopagepro_cfg('nonimage'), 'plugins/seopagepro/img/image.webp');
}

/**
 * Хлебные крошки категории (без «Главная») из результата cot_structure_buildpath('page', $code).
 * Формат результата в присланном коде не показан, поэтому проверяется форма записей: допускаются
 * 'url' => 'название' и [url, название]; всё остальное пропускается. Последняя крошка - всегда сама категория.
 *
 * @param mixed $path
 * @return array<int, array{name: string, url: string}>
 */
function seopagepro_category_crumbs($path, string $code, string $title): array
{
    $crumbs = [];
    if (is_array($path)) {
        foreach ($path as $key => $value) {
            $url = '';
            $name = '';
            if (is_string($key) && is_string($value)) {
                [$url, $name] = [$key, $value];
            } elseif (is_array($value) && isset($value[0], $value[1]) && is_string($value[0]) && is_string($value[1])) {
                [$url, $name] = [$value[0], $value[1]];
            }
            $name = seopagepro_text($name);
            if ($url !== '' && $name !== '') {
                $crumbs[] = ['name' => $name, 'url' => seopagepro_abs_url(html_entity_decode($url, ENT_QUOTES, 'UTF-8'))];
            }
        }
        array_pop($crumbs); // последняя запись пути - сама категория, добавим её ниже в чистом виде
    }
    $crumbs[] = ['name' => $title, 'url' => seopagepro_category_abs_url($code)];

    return $crumbs;
}

/**
 * Все SEO-данные списка страниц категории.
 *
 * @param array<string, mixed> $cat  запись структуры ($cat из page.list.php)
 * @param mixed $path                результат cot_structure_buildpath('page', $code)
 * @return array<string, mixed>
 */
function seopagepro_category_data(string $code, array $cat, $path = null): array
{
    $locale = seopagepro_locale_code();
    $title = seopagepro_category_title($code, $locale);
    if ($title === '' || $title === $code) {
        $title = seopagepro_text((string) ($cat['title'] ?? '')) ?: $code;
    }
    // Cot::$out['desc'] уже собран page.list.php (описание категории или metadesc из настроек категории)
    $description = seopagepro_text((string) (Cot::$out['desc'] ?? ''));
    if ($description === '') {
        $description = seopagepro_text((string) ($cat['desc'] ?? ''));
    }
    if ($description === '') {
        $description = $title;
    }
    $canonical = (string) (Cot::$out['canonical_uri'] ?? '');
    $url = $canonical !== ''
        ? seopagepro_abs_url(html_entity_decode($canonical, ENT_QUOTES, 'UTF-8'))
        : seopagepro_category_abs_url($code);
    $loc = seopagepro_locale($locale);

    return [
        'code' => $code,
        'title' => $title,
        'description' => seopagepro_truncate($description, 160),
        'url' => $url,
        'locale_og' => $loc['og'],
        'locale_lang' => $loc['lang'],
        'crumbs' => seopagepro_category_crumbs($path, $code, $title),
        'image' => seopagepro_category_image($code),
    ];
}

/* ============================================================================
 * Совместимость со старыми шаблонами (в 3.2.0 перенесено в новые функции)
 * ========================================================================== */

/**
 * @deprecated 3.2.0 используйте seopagepro_text()
 */
function seopagepro_descriptionText_cleaning(string $text): string
{
    return seopagepro_text($text);
}

/**
 * @deprecated 3.2.0 используйте seopagepro_read_time(seopagepro_text($html))
 */
function cot_estimate_read_time_pagepro(string $text): int
{
    return seopagepro_read_time(seopagepro_text($text));
}

/**
 * @deprecated 3.2.0 используйте seopagepro_page_image($id)['url']
 * Картинка страницы (cover из pageimages или картинка по умолчанию), абсолютный URL.
 */
function get_seopagepro_main_first_image(int $page_id): string
{
    return seopagepro_page_image($page_id)['url'];
}
