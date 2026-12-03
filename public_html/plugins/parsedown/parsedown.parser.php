<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=parser
[END_COT_EXT]
==================== */

/**
 * Parsedown 1.8.0 — коннектор парсера Markdown для Cotonti.
 *
 * Cotonti при выборе парсера `parsedown` сам подключает этот файл
 * (см. cot_parse() в system/functions.php) и затем вызывает функцию
 * cot_parse_parsedown($text). Файл НЕ должен ничего парсить на верхнем
 * уровне — только объявлять функцию, иначе ядро упадёт с ошибкой
 * "Call to undefined function cot_parse_parsedown()".
 *
 * @package    Parsedown
 * @subpackage Parser
 * @author     webitproff
 * @copyright  (c) 2026 webitproff
 * @license    Cotonti License (коннектор), MIT (библиотека Parsedown)
 * @link       https://github.com/webitproff/parsedown-cotonti
 * @version    1.5.2
 * @since      1.0.0
 */

defined('COT_CODE') or die('Wrong URL');

if (!function_exists('cot_parse_parsedown')) {

    /**
     * Парсит Markdown-текст в HTML через Parsedown 1.8.0.
     *
     * Тип ?string: Cotonti может передать NULL из полей БД —
     * без `?` PHP 8.x бросит TypeError до входа в тело функции.
     *
     * @param  ?string $text Исходный текст в формате Markdown
     * @return string        Безопасный HTML
     */
    function cot_parse_parsedown(?string $text): string
    {
        // 1. Пустой вход — выходим сразу, не создавая объект парсера.
        //    Это экономит работу, если за запрос парсер вызовется
        //    с пустыми полями (что бывает часто в списках).
        if ($text === null || $text === '') {
            return '';
        }

        /*
         * 2. Обрабатываем ТОЛЬКО main-поля:
         *
         *      cot_generate_pagetags()    → cot_parse($row['page_text'],      ..., $row['page_parser'])
         *      cot_generate_markettags()  → cot_parse($row['fieldmrkt_text'], ..., $row['fieldmrkt_parser'])
         *      cot_generate_usertags()    → cot_parse($user_data['user_text'], $enableMarkup)
         *
         *    Всё, что идёт через cot_build_extrafields_data() (все поля
         *    из yourdbpreffix_extra_fields), — не наше, не трогаем.
         *
         *    Проверки:
         *      - cot_build_extrafields_data в стеке → extra-поле → return $text
         *      - args[2] (третий аргумент cot_parse — $parser) !== 'parsedown'
         *        → поле не помечено как parsedown → return $text
         *
         *    args[2] берём ИМЕННО у кадра cot_parse — это то, что
         *    вызывающий код передал в cot_parse третьим аргументом.
         *
         *    Поэтому:
         *      page_parser      = 'parsedown' → args[2]='parsedown' → парсим
         *      fieldmrkt_parser = 'parsedown' → args[2]='parsedown' → парсим
         *      field_parse      = 'HTML'      → args[2]='HTML'      → не парсим
         *      field_parse      = ''          → args[2]=''          → не парсим
         *
         *    Исключение — user_text (профиль пользователя):
         *      cot_generate_usertags() вызывает cot_parse() с ДВУМЯ
         *      аргументами: cot_parse($user_data['user_text'], $enableMarkup).
         *      Второй аргумент — $enable_markup (bool), третьего нет,
         *      поэтому args[2] === null. Если проверять args[2] как для
         *      main-полей, user_text перестанет парситься. Поэтому для
         *      user_text делаем отдельную проверку по имени функции
         *      cot_generate_usertags в стеке — и, если она найдена,
         *      пропускаем проверку args[2].
         *
         *    15 кадров: cot_parse → cot_generate_*tags → item card
         *    в списке → market.main.php. С запасом, но недорого:
         *    DEBUG_BACKTRACE_IGNORE_ARGS не используем (нужны args),
         *    но 15 кадров — быстро.
         */
        $isExtraField = false;
        $isUserText   = false;
        $parseType    = '';
        $parseTypeSet = false;

        foreach (debug_backtrace(0, 15) as $frame) {
            $fn = $frame['function'] ?? '';

            // Признак extra-поля: рендер через cot_build_extrafields_data.
            // Любое поле из yourdbpreffix_extra_fields идёт этим путём —
            // даже если field_parse = '' или 'HTML', в стеке будет
            // эта функция. Отсекаем.
            if ($fn === 'cot_build_extrafields_data') {
                $isExtraField = true;
            }

            // Признак user_text: рендер профиля через cot_generate_usertags.
            // У этой функции cot_parse() вызывается с двумя аргументами,
            // args[2] === null — поэтому для неё args[2] не проверяем.
            if ($fn === 'cot_generate_usertags') {
                $isUserText = true;
            }

            // args[2] — $parser, переданный в cot_parse третьим аргументом.
            // Берём только первый кадр cot_parse (он ближе всего к нам).
            if ($fn === 'cot_parse' && !$parseTypeSet) {
                $arg = $frame['args'][2] ?? '';
                $parseType = is_string($arg) ? $arg : '';
                $parseTypeSet = true;
            }
        }

        // Extra-поле — не наше, возвращаем как есть.
        if ($isExtraField) {
            return $text;
        }

        // Для user_text (профиль) проверку args[2] пропускаем:
        // cot_parse() там вызывается с двумя аргументами, args[2] = null.
        if (!$isUserText) {
            // Остальные вызовы: парсим только если явно args[2] === 'parsedown'.
            if (strtolower($parseType) !== 'parsedown') {
                return $text;
            }
        }

        /*
         * 3. Если содержимое целиком является одиночным URL/ссылкой
         *    без разметки — не оборачиваем в <p>.
         *    Иначе в href="..." атрибутах получаем
         *    href="&lt;p&gt;https://...&lt;/p&gt;" (Parsedown штатно
         *    оборачивает любой блочный текст в параграф).
         *
         *    Проверка стоит ДО инициализации Parsedown: для голого URL
         *    объект парсера не создаётся, require_once не выполняется.
         */
		 
		 
        $trimmed = trim($text);
        if (
            strpos($trimmed, "\n") === false
            && preg_match('~^(?:https?|ftp|ftps)://\S+$~i', $trimmed)
        ) {
            return $trimmed;
        }



        /*
         * 4. Статический кэш объекта Parsedown.
         *
         *    static-переменная живёт между вызовами функции в пределах
         *    одного HTTP-запроса. На типичной странице (список статей,
         *    комментарии) функция может быть вызвана десятки раз —
         *    без static каждый вызов делал бы new Parsedown() и заново
         *    применял настройки. Со static объект создаётся один раз.
         *
         *    Имя $pd выбрано намеренно, чтобы не путать со служебной
         *    переменной $parser, которую Cotonti прокидывает в хуки.
         */
        static $pd = null;

        if ($pd === null) {

            // 5. Подключаем библиотеку Parsedown.
            //    Путь строится от актуальной папки плагинов Cotonti —
            //    так плагин продолжит работать, если админ перенёс
            //    установку или сменил plugins_dir.
            $lib = Cot::$cfg['plugins_dir'] . '/parsedown/lib/Parsedown.php';

            // 6. Аварийный выход, если библиотека отсутствует.
            //    Отдаём текст с экранированием HTML — это безопаснее,
            //    чем вернуть сырой Markdown, который потом кто-то
            //    отрендерит как HTML.
            if (!is_file($lib)) {
                return htmlspecialchars(
                    $text,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                );
            }

            /*
             * require_once защищает от повторного подключения файла
             * внутри одного запроса (например, если другой плагин
             * уже подключил Parsedown раньше).
             */
            require_once $lib;

            // 7. Создаём экземпляр парсера.
            $pd = new Parsedown();

            /*
             * 8. Читаем настройки плагина из админки и применяем их.
             *
             *    Cotonti хранит конфиг парсера плоско:
             *    Cot::$cfg['plugin']['parsedown'][<ключ>].
             *    Ключи совпадают с BEGIN_COT_EXT_CONFIG в
             *    parsedown.setup.php.
             *
             *    setSafeMode      — экранировать HTML и фильтровать
             *                       небезопасные URL. Самая важная
             *                       опция, защищающая от XSS.
             *    setBreaksEnabled — одиночный перенос строки трактуется
             *                       как <br> (GitHub-стиль).
             *    setMarkupEscaped — полностью отключить обработку
             *                       встроенного HTML в Markdown.
             *    setUrlsLinked    — авто-превращение голых URL в ссылки.
             *                       Дефолт включён: если ключ вообще не
             *                       задан — считаем опцию включённой.
             */
            $pd->setSafeMode(!empty(Cot::$cfg['plugin']['parsedown']['safemode']));
            $pd->setBreaksEnabled(!empty(Cot::$cfg['plugin']['parsedown']['breaks']));
            $pd->setMarkupEscaped(!empty(Cot::$cfg['plugin']['parsedown']['markupescaped']));
            $pd->setUrlsLinked(
                !isset(Cot::$cfg['plugin']['parsedown']['urlslinked'])
                || !empty(Cot::$cfg['plugin']['parsedown']['urlslinked'])
            );
        }

        // 9. Непосредственно парсинг. Parsedown::text() возвращает
        //    строку HTML с уже сбалансированными тегами.
        return $pd->text($text);
    }
}