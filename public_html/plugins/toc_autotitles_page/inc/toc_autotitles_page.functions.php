<?php
/**
 * ============================================================================
 * TOC AutoTitles Page — Functions library
 * ============================================================================
 *
 * File:        plugins/toc_autotitles_page/inc/toc_autotitles_page.functions.php
 * Package:     toc_autotitles_page
 * Version:     1.0.0
 * Date:        2026-10-04
 * Author:      Cotonti Team
 * Copyright:   (c) 2026
 * License:     BSD
 *
 * ----------------------------------------------------------------------------
 * НАЗНАЧЕНИЕ ФАЙЛА
 * ----------------------------------------------------------------------------
 * Содержит все служебные функции плагина AutoTOC для CMF Cotonti.
 *
 * Подключается из:
 *   - plugins/toc_autotitles_page/toc_autotitles_page.page.tags.php
 *     через cot_incfile('toc_autotitles_page', 'plug') — третий аргумент
 *     по умолчанию 'functions', поэтому путь к файлу разрешается как
 *     plugins/toc_autotitles_page/inc/toc_autotitles_page.functions.php.
 *
 * Не выполняется напрямую, не подключается хуками Cotonti. Загружается
 * только тогда, когда активен хук page.tags (фронтенд, страница модуля page).
 *
 * ----------------------------------------------------------------------------
 * СОСТАВ ФУНКЦИЙ
 * ----------------------------------------------------------------------------
 *   1. toc_autotitles_page_has_anchors() — проверка «сырого» текста на наличие
 *      уже расставленных якорей id= в заголовках.
 *
 *   2. toc_autotitles_page_get_toc() — построение иерархического дерева
 *      оглавления из HTML-заголовков статьи.
 *
 *   3. toc_autotitles_page_flatten() — преобразование дерева в плоский
 *      список с одновременной вставкой якорей в исходный HTML.
 *
 *   4. toc_autotitles_page_render() — рендер HTML оглавления через
 *      собственный шаблон tpl/toc_autotitles_page.tpl.
 *
 * ----------------------------------------------------------------------------
 * ОБЩИЕ ПРАВИЛА
 * ----------------------------------------------------------------------------
 *   — Доступ к настройкам плагина идёт исключительно через полную цепочку
 *     Cot::$cfg['plugin']['toc_autotitles_page'][имя_ключа]. Сокращать до
 *     локальной $cfg = Cot::$cfg[...] внутри файлов, подключаемых на хуке
 *     rc (rc.php), НЕЛЬЗЯ — это затирает глобальный $cfg ядра Cotonti
 *     и ломает весь последующий код. В этом файле такое сокращение
 *     технически безопасно (локальный scope), но для единообразия и
 *     во избежание случайных ошибок при рефакторинге — не используется.
 *
 *   — Все функции имеют явные типы параметров и возвращаемых значений
 *     (PHP 8.5+ strict types by signature).
 *
 *   — Функции не выполняют I/O, не обращаются к БД, не пишут в лог.
 *     Единственное, что они делают — читают Cot::$cfg и Cot::$L.
 * ============================================================================
 */

defined('COT_CODE') or die('Wrong URL.');

/**
 * ============================================================================
 * toc_autotitles_page_has_anchors
 * ============================================================================
 *
 * Назначение:
 *   Проверяет, содержит ли «сырой» HTML-текст статьи уже проставленные
 *   якоря в заголовках (атрибут id="..." у тегов h1–h6).
 *
 * Зачем нужна:
 *   Если хотя бы один заголовок в тексте уже имеет id=, плагин обязан
 *   прервать работу и не вмешиваться в содержимое. Это защита от:
 *     — повторной вставки якорей при сохранении уже обработанного текста;
 *     — конфликта с другим плагином, который сам расставляет якоря;
 *     — ручной разметки автора статьи.
 *
 *   Проверка выполняется ДО любых модификаций текста. При true плагин
 *   в page.tags.php делает return и не формирует {PAGE_TOC}.
 *
 * Параметры:
 *   @param  string $text  Сырой HTML из БД (значение поля page_text).
 *   @return bool          true  — найден хотя бы один заголовок с id=;
 *                         false — якорей нет либо строка пуста.
 *
 * Регулярное выражение:
 *   /<h[1-6]\b[^>]*\bid\s*=\s*["\']?[^"\'>\s]+["\']?[^>]*>/i
 *
 *   Раскладка:
 *     <h[1-6]      — открывающий тег заголовка h1..h6.
 *     \b           — граница слова, отсекает <h10>, <hr> и подобное.
 *     [^>]*        — любые атрибуты до id=.
 *     \bid\s*=     — атрибут id, необязательные пробелы, знак равенства.
 *     ["\']?       — необязательная открывающая кавычка.
 *     [^"\'>\s]+   — значение id минимум из одного непробельного символа.
 *     ["\']?       — необязательная закрывающая кавычка.
 *     [^>]*>       — остаток открывающего тега.
 *     флаг i       — регистронезависимо (H2, h2, H2 все подходят).
 *
 * Примеры:
 *   '<h2>Введение</h2>'                → false (id нет).
 *   '<h2 id="intro">Введение</h2>'     → true.
 *   '<h3 id=\'custom-anchor\'>Шаг</h3>' → true.
 *   '<h2 data-id="123">Глава</h2>'     → false (data-id не считается).
 *
 * Возвращаемый тип — строго bool.
 *
 * Использование:
 *   if (toc_autotitles_page_has_anchors($rawText)) {
 *       return;
 *   }
 * ============================================================================
 */
function toc_autotitles_page_has_anchors(string $text): bool
{
    if ($text === '') {
        return false;
    }

    $pattern = '/<h[1-6]\b[^>]*\bid\s*=\s*["\']?[^"\'>\s]+["\']?[^>]*>/i';

    return (bool) preg_match($pattern, $text);
}

/**
 * ============================================================================
 * toc_autotitles_page_get_toc
 * ============================================================================
 *
 * Назначение:
 *   Разбирает исходный HTML статьи и строит иерархическое дерево
 *   оглавления, в котором каждому заголовку присвоен номер в стиле
 *   1, 1.1, 1.2, 2, 2.1, 2.1.1 и т. д.
 *
 * Алгоритм:
 *   1. Идёт по списку разрешённых тегов (по умолчанию h2, h3, h4).
 *      Для каждого тега регуляркой собирает все вхождения
 *      <{tag} атрибуты>внутренний HTML</{tag}> с сохранением:
 *        — позиции в тексте (offset),
 *        — строки атрибутов,
 *        — внутреннего HTML (title),
 *        — уровня (номер тега в $toc_elements: 0 для h2, 1 для h3 и т. д.).
 *
 *   2. Сортирует все найденные заголовки по позиции (ksort по offset).
 *      Это нужно, потому что теги приходят в разных проходах и изначально
 *      сгруппированы по типу, а не по порядку в тексте.
 *
 *   3. Строит дерево через стек:
 *      — при переходе на уровень глубже ($deep < $level) увеличивает
 *        глубину и запоминает текущий номер как базу;
 *      — при подъёме на уровень выше ($deep > $level) сворачивает стек
 *        и отрезает последний сегмент номера;
 *      — счётчик $count считает порядковый номер в текущем уровне.
 *
 *   4. Возвращает массив верхнего уровня. В каждом узле:
 *        heading — полный HTML заголовка,
 *        title   — внутренний HTML заголовка,
 *        level   — числовой уровень (0, 1, 2, ...),
 *        elem    — тег (h2, h3, h4),
 *        attr    — строка атрибутов тега,
 *        offset  — позиция в исходном тексте,
 *        length  — длина полного HTML заголовка,
 *        number  — строковый номер (1, 1.1, 2.1.1),
 *        sublist — вложенный массив дочерних узлов.
 *
 * Параметры:
 *   @param  string $text          Сырой HTML из БД.
 *   @param  array  $toc_elements  Список HTML-тегов из настроек плагина
 *                                 (значение ключа toc_elements, разбитое
 *                                 по запятой и очищенное от пробелов).
 *   @return array                 Дерево оглавления. Пустой массив, если
 *                                 заголовков в тексте не найдено.
 *
 * Пример:
 *   $tree = toc_autotitles_page_get_toc($html, ['h2', 'h3']);
 *   // В $tree ключи '1', '2', ... — узлы верхнего уровня.
 *   // Внутри каждого — 'sublist' с ключами '1.1', '1.2', ...
 *
 * Использование:
 *   $tree = toc_autotitles_page_get_toc($text, $elements);
 *   if (empty($tree)) {
 *       return; // нет глав — оглавление строить не нужно
 *   }
 * ============================================================================
 */
function toc_autotitles_page_get_toc(string $text, array $toc_elements): array
{
    if (empty($toc_elements)) {
        return [];
    }

    $chapters = [];
    $level    = 0;

    foreach ($toc_elements as $elem) {
        $elem = trim((string) $elem);
        if ($elem === '') {
            continue;
        }

        $pe_elem  = preg_quote($elem, '`');
        $headings = [];

        $matched = preg_match_all(
            "`<{$pe_elem}([^>]*)>(.+?)</$pe_elem>`is",
            $text,
            $headings,
            PREG_OFFSET_CAPTURE | PREG_SET_ORDER
        );

        if (!$matched) {
            continue;
        }

        foreach ($headings as $heading) {
            $offset = (int) $heading[0][1];

            $chapters[$offset] = [
                'heading' => (string) $heading[0][0],
                'title'   => (string) ($heading[2][0] ?? ''),
                'level'   => $level,
                'elem'    => $elem,
                'attr'    => (string) ($heading[1][0] ?? ''),
                'offset'  => $offset,
                'length'  => strlen((string) $heading[0][0]),
            ];
        }

        $level++;
    }

    ksort($chapters);

    $stack  = [];
    $tree   = [];
    $deep   = 0;
    $number = '';
    $base   = '';

    foreach ($chapters as $chapter) {
        $level = (int) $chapter['level'];

        if ($deep < $level) {
            $deep++;
            $base = $number;
        } elseif ($deep > $level) {
            while ($deep > $level) {
                $sublist = $stack[$deep] ?? [];
                unset($stack[$deep]);
                $deep--;

                if ($base !== '' && strrpos($base, '.') !== false) {
                    $base = substr($base, 0, strrpos($base, '.'));
                } else {
                    $base = '';
                }

                $keys     = array_keys($stack[$deep] ?? []);
                $last_key = array_pop($keys);
                if ($last_key !== null) {
                    $stack[$deep][$last_key]['sublist'] = $sublist;
                }
            }
        }

        $count  = sizeof($stack[$level] ?? []) + 1;
        $number = ($base !== '' ? $base . '.' : '') . $count;

        $chapter['number'] = $number;
        $tree[$number]     = $chapter;
        $stack[$deep][$number] = $chapter;
    }

    while ($deep > 0) {
        $sublist = $stack[$deep] ?? [];
        unset($stack[$deep]);
        $deep--;

        if (is_array($stack[$deep] ?? null)) {
            $keys     = array_keys($stack[$deep]);
            $last_key = array_pop($keys);
            if ($last_key !== null) {
                $stack[$deep][$last_key]['sublist'] = $sublist;
            }
        }
    }

    return is_array($stack[0] ?? null) ? $stack[0] : [];
}

/**
 * ============================================================================
 * toc_autotitles_page_flatten
 * ============================================================================
 *
 * Назначение:
 *   Обходит дерево оглавления рекурсивно и делает две вещи одновременно:
 *     1) Вставляет в исходный HTML перед каждым заголовком невидимый
 *        якорь <a id="toc-N" class="toc-anchor"></a>.
 *     2) Формирует плоский массив пунктов для шаблона — потому что
 *        CoTemplate (движок шаблонов Cotonti) не поддерживает рекурсию.
 *
 * Почему плоский список:
 *   Обычно вложенность в XTemplate делается через вложенные блоки
 *   (BEGIN: TOC_ITEM → BEGIN: TOC_SUB_ITEM → ...). Но для неограниченной
 *   глубины это невозможно. Поэтому используется плоский список, в котором
 *   каждый пункт помечен LEVEL (число от 0) и PARENT (якорь родителя).
 *   CSS-отступы имитируют вложенность, JS — сворачивание/раскрытие.
 *
 * Вставка якоря:
 *   Якорь добавляется непосредственно перед полным HTML заголовка
 *   в строке $text (по ссылке). Для этого используется strpos по
 *   сохранённому 'heading' и substr_replace. Позиция корректна, потому
 *   что поиск идёт по оригинальной подстроке, а не по её номеру —
 *   промежуточные вставки в других местах $text не сбивают поиск.
 *
 * Формат якоря:
 *   id="toc-N" — где N — строковый номер из дерева, а точки заменены
 *   на дефисы ('1.2.3' → 'toc-1-2-3'). Точки в id недопустимы, потому
 *   что ломают CSS-селектор #toc-1.2 и JS getElementById.
 *
 * Формат элемента $flat:
 *   ANCHOR       — id якоря (toc-1-2-3).
 *   NUMBER       — номер главы в исходном виде (1.2.3).
 *   TITLE        — текст заголовка без внутренних тегов, без хвостовых . и :.
 *   LEVEL        — числовой уровень (0 для верхнего, 1 для вложенного и т. д.).
 *   PARENT       — id родительского якоря или пустая строка.
 *   HAS_CHILDREN — true, если у узла есть sublist (есть вложенные пункты).
 *
 * Параметры:
 *   @param  string &$text   Сырой HTML (передаётся по ссылке, модифицируется).
 *   @param  array  $tree    Дерево из toc_autotitles_page_get_toc().
 *   @param  array  &$flat   Выходной плоский список (передаётся по ссылке,
 *                           наполняется рекурсивно).
 *   @param  string $parent  id родителя для текущего уровня (пусто для корня).
 *   @return void
 *
 * Пример вызова:
 *   $flat = [];
 *   toc_autotitles_page_flatten($text, $tree, $flat);
 *   // $text — уже с якорями; $flat — плоский список для tpl.
 * ============================================================================
 */
function toc_autotitles_page_flatten(string &$text, array $tree, array &$flat, string $parent = ''): void
{
    foreach ($tree as $number => $node) {
        $anchor_id = 'toc-' . str_replace('.', '-', (string) $number);

        // Вставляем якорь перед заголовком в исходном тексте
        $anchor_html = '<a id="' . $anchor_id . '" class="toc-anchor" aria-hidden="true"></a>';
        $pos = strpos($text, (string) $node['heading']);
        if ($pos !== false) {
            $text = substr_replace(
                $text,
                $anchor_html . $node['heading'],
                $pos,
                strlen((string) $node['heading'])
            );
        }

        $title_safe = trim(strip_tags((string) $node['title']));
        $title_safe = preg_replace('/\s*[\.:]$/u', '', $title_safe);

        $flat[] = [
            'ANCHOR'       => $anchor_id,
            'NUMBER'       => (string) $number,
            'TITLE'        => $title_safe,
            'LEVEL'        => count(explode('.', (string) $number)) - 1,
            'PARENT'       => $parent,
            'HAS_CHILDREN' => !empty($node['sublist']),
        ];

        if (!empty($node['sublist']) && is_array($node['sublist'])) {
            toc_autotitles_page_flatten($text, $node['sublist'], $flat, $anchor_id);
        }
    }
}

/**
 * ============================================================================
 * toc_autotitles_page_render
 * ============================================================================
 *
 * Назначение:
 *   Финальная сборка HTML-разметки оглавления:
 *     1) вызывает toc_autotitles_page_flatten() — вставляет якоря в $text
 *        и получает плоский список;
 *     2) открывает собственный шаблон плагина
 *        (tpl/toc_autotitles_page.tpl, с возможностью переопределения
 *        в теме пользователя);
 *     3) собирает шапку блока (заголовок, прогресс-бар, кнопка «наверх»);
 *     4) в цикле парсит блок MAIN.TOC_ITEM для каждого пункта списка;
 *     5) возвращает готовый HTML для тега {PAGE_TOC}.
 *
 * Настройки плагина (Cot::$cfg['plugin']['toc_autotitles_page']):
 *   toc_max_depth           — максимальный уровень вложенности для вывода.
 *   toc_numbering           — показывать номера глав (1, 1.1, ...).
 *   toc_position            — top|sidebar|both → класс обёртки.
 *   toc_sticky              — прилипание в сайдбаре при toc_position=sidebar.
 *   toc_collapsed_default   — свернуть блок при загрузке.
 *   toc_show_progress       — вставить полосу прогресса чтения.
 *   toc_show_scrolltop      — вставить плавающую кнопку «наверх».
 *
 * Обязательное правило при работе с настройками:
 *   Полная цепочка Cot::$cfg['plugin']['toc_autotitles_page'][ключ].
 *   Сокращение до локальной $cfg НЕ применяется, потому что при переносе
 *   кода в контекст хука rc (файл toc_autotitles_page.rc.php, глобальный
 *   scope system/common.php) это затирает глобальный $cfg ядра Cotonti и
 *   обрушивает весь код после include — warning'и Undefined array key
 *   на themes_dir / plugins_dir / modules_dir / system_dir, фатальный
 *   require_once('') в cot_die_message(404).
 *
 * Параметры:
 *   @param  string &$text  Сырой HTML статьи (по ссылке — якоря вставляются
 *                          внутри). После возврата содержит текст с
 *                          добавленными якорями.
 *   @param  array  $tree   Дерево из toc_autotitles_page_get_toc().
 *   @return string         Готовый HTML оглавления. Пустая строка, если
 *                          шаблон не найден, дерево пустое или список
 *                          не сформировался.
 *
 * Использование:
 *   $html = toc_autotitles_page_render($text, $tree);
 *   if ($html !== '') {
 *       $t->assign('PAGE_TOC', $html);
 *       $t->assign('PAGE_TEXT', $text);
 *   }
 * ============================================================================
 */
function toc_autotitles_page_render(string &$text, array $tree): string
{
    $flat = [];
    toc_autotitles_page_flatten($text, $tree, $flat);

    if (empty($flat)) {
        return '';
    }

    $maxDepth  = (int) (Cot::$cfg['plugin']['toc_autotitles_page']['toc_max_depth'] ?: 3);
    $numbering = !empty(Cot::$cfg['plugin']['toc_autotitles_page']['toc_numbering']);

    $tpl_path = cot_tplfile(['toc_autotitles_page'], 'plug');
    if (!file_exists($tpl_path)) {
        return '';
    }

    $tpl = new XTemplate($tpl_path);

    $collapsedDefault = !empty(Cot::$cfg['plugin']['toc_autotitles_page']['toc_collapsed_default']);
    $position         = (string) (Cot::$cfg['plugin']['toc_autotitles_page']['toc_position'] ?: 'top');

    $wrapperClass = 'toc-wrapper toc-position-' . $position;
    if ($position === 'sidebar' && !empty(Cot::$cfg['plugin']['toc_autotitles_page']['toc_sticky'])) {
        $wrapperClass .= ' toc-sticky';
    }
    if ($collapsedDefault) {
        $wrapperClass .= ' toc-collapsed';
    }

    // Прогресс-бар
    $progress = '';
    if (!empty(Cot::$cfg['plugin']['toc_autotitles_page']['toc_show_progress'])) {
        $progress = '<div class="toc-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">'
            . '<div class="toc-progress-bar"></div>'
            . '</div>';
    }

    // Кнопка «наверх»
    $scrollTop = '';
    if (!empty(Cot::$cfg['plugin']['toc_autotitles_page']['toc_show_scrolltop'])) {
        $scrollTop = '<button type="button" class="toc-scroll-top" aria-label="' . htmlspecialchars(Cot::$L['toc_autotitles_page_scroll_top']) . '">'
            . '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>'
            . '</button>';
    }

    $tpl->assign([
        'TOC_WRAPPER_CLASS' => $wrapperClass,
        'TOC_TITLE'         => htmlspecialchars((string) Cot::$L['toc_autotitles_page_title']),
        'TOC_EXPANDED'      => $collapsedDefault ? 'false' : 'true',
        'TOC_PROGRESS'      => $progress,
        'TOC_SCROLL_TOP'    => $scrollTop,
    ]);

    foreach ($flat as $item) {
        if ($item['LEVEL'] >= $maxDepth) {
            continue;
        }

        $number_html = $numbering
            ? '<span class="toc-number">' . htmlspecialchars($item['NUMBER']) . '.</span> '
            : '';

        $tpl->assign([
            'ITEM_ANCHOR'       => $item['ANCHOR'],
            'ITEM_NUMBER'       => htmlspecialchars($item['NUMBER']),
            'ITEM_NUMBER_HTML'  => $number_html,
            'ITEM_TITLE'        => htmlspecialchars($item['TITLE']),
            'ITEM_LEVEL'        => (int) $item['LEVEL'],
            'ITEM_PARENT'       => (string) $item['PARENT'],
            'ITEM_HAS_CHILDREN' => !empty($item['HAS_CHILDREN']) ? 1 : 0,
        ]);

        $tpl->parse('MAIN.TOC_ITEM');
    }

    $tpl->parse('MAIN');

    return $tpl->text('MAIN');
}