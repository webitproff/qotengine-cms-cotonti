<?php
/**
 * CotCP plugin — helper functions
 *
 *
 * Plugin CotCP for CMF Cotonti v1.+, PHP 8.5+, MySQL 8.4 
 * Admin Control Panel plugin for CotCP admin theme
 *
 * Date: Oct 29, 2026
 * @package cotcp
 * @version 3.3.27
 * @author webitproff
 * @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff/cotcp
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('cotcp', 'plug');
/**
 * Returns information about the extension that owns a given extrafields table.
 *
 * @param string $location Table name (field_location)
 * @return array{name: string, caption: string, type: string, code: string}
 */
function cotcp_get_extrafields_owner_info(string $location): array
{
    global $extra_whitelist;

    $result = [
        'name'    => '',
        'caption' => '',
        'type'    => '',
        'code'    => '',
    ];

    if (empty($extra_whitelist[$location])) {
        return $result;
    }

    $data = $extra_whitelist[$location];
    $result['caption'] = $data['caption'] ?? '';
    $result['type']    = $data['type']    ?? '';
    $result['code']    = $data['code']    ?? '';

    if (
        ($result['type'] === 'module' || $result['type'] === 'plug')
        && $result['code'] !== ''
        && function_exists('cot_get_extensionparams')
    ) {
        $extInfo = cot_get_extensionparams($result['code'], $result['type'] === 'module');
        if (!empty($extInfo['name'])) {
            $result['name'] = $extInfo['name'];
        }
    }

    if ($result['name'] === '') {
        $result['name'] = $result['caption'];
    }

    return $result;
}


/**
 * Returns the number of extrafields created for a given table.
 *
 * @param string $location Table name (field_location)
 * @return int
 */
function cotcp_get_extrafields_count(string $location): int
{
    return (int) Cot::$db->query(
        'SELECT COUNT(*) FROM ' . Cot::$db->extra_fields . ' WHERE field_location = ?',
        [$location]
    )->fetchColumn();
}


/**
 * ============================================================================
 * cotcp_render_tpl() — рендеринг TPL-шаблона плагина CotCP.
 * ============================================================================
 *
 * Назначение:
 *   Загружает указанный .tpl-файл из каталогов темы/плагина через
 *   штатную функцию Cotonti cot_tplfile(), создаёт объект XTemplate,
 *   присваивает переданные теги, парсит корневой блок MAIN и
 *   возвращает готовый HTML.
 *
 *   Функция предназначена для использования внутри хук-файлов плагина
 *   cotcp при формировании HTML-вставок в шаблоны админ-темы.
 *
 * Место в архитектуре:
 *   - Определена в: plugins/cotcp/inc/cotcp.functions.php
 *   - Подключается через: require_once cot_incfile('cotcp', 'plug');
 *   - Вызывается из: любых хук-файлов плагина cotcp (файлы вида
 *     plugins/cotcp/cotcp.<hook_name>.php).
 *
 * Параметры:
 *   string $tplName
 *       Часть имени файла шаблона БЕЗ префикса 'cotcp' и БЕЗ '.tpl'.
 *       Примеры:
 *         'admin.panel'          → ищется файл cotcp.admin.panel.tpl
 *         'admin.extrafields'    → ищется файл cotcp.admin.extrafields.tpl
 *         'home'                 → ищется файл cotcp.home.tpl
 *
 *   array $tags (необязательный)
 *       Ассоциативный массив значений для подстановки в шаблон.
 *       Ключи массива соответствуют именам тегов внутри .tpl:
 *         ['COTCP_PANEL_PHP' => PHP_VERSION]
 *         → в шаблоне {COTCP_PANEL_PHP} заменится на версию PHP.
 *
 * Возвращаемое значение:
 *   string — готовый HTML.
 *   ''     — если файл шаблона не найден или путь пуст.
 *
 * Порядок поиска файла (обеспечивается функцией cot_tplfile):
 *   1. themes/admin/{admintheme}/plugins/cotcp/<имя>.tpl
 *   2. themes/admin/{admintheme}/plugins/<имя>.tpl
 *   3. themes/{theme}/admin/plugins/cotcp/<имя>.tpl
 *   4. themes/{theme}/admin/plugins/<имя>.tpl
 *   5. themes/{theme}/plugins/cotcp/<имя>.tpl
 *   6. themes/{theme}/plugins/<имя>.tpl
 *   7. plugins/cotcp/tpl/<имя>.tpl
 *
 *   Это позволяет переопределять шаблон в теме без правки плагина.
 *
 * ВАЖНЫЕ ЗАВИСИМОСТИ:
 *   - cot_tplfile()          — функция ядра Cotonti (system/functions.php)
 *   - XTemplate              — класс шаблонизатора (system/cotemplate.php)
 *   - Cot::$cfg, Cot::$usr   — читаются внутри cot_tplfile()
 *
 * ПРАВИЛА ИСПОЛЬЗОВАНИЯ:
 *   1. Функция вызывается ТОЛЬКО из хук-файлов плагина cotcp.
 *   2. Файл шаблона обязателен. Если его нет — вернётся пустая строка.
 *   3. Корневой блок в .tpl ОБЯЗАН называться MAIN.
 *   4. Не вызывать функцию дважды для одного и того же шаблона
 *      в рамках одного хука без необходимости — XTemplate создаётся
 *      заново каждый раз, это не бесплатно.
 *   5. Не присваивать результат напрямую в Cot::$out — результат
 *      присваивается в XTemplate-тег через $t->assign().
 *   6. Теги в шаблоне должны быть в верхнем регистре и совпадать
 *      с ключами массива $tags.
 *
 * ПРЕДУПРЕЖДЕНИЯ:
 *   - Функция возвращает HTML как строку. Если передать её в шаблон
 *     через XTemplate-тег, она будет вставлена КАК ЕСТЬ, без экранирования.
 *     Не передавайте через $tags пользовательские данные без экранирования.
 *   - Нельзя использовать эту функцию до инициализации XTemplate
 *     движком (то есть до хука 'rc' и позже). В Cotonti XTemplate
 *     становится доступен в system/common.php до хука 'global'.
 *     Все админские хуки срабатывают после этого — можно использовать.
 *   - Не вызывать в файлах, подключаемых через 'input' — XTemplate
 *     ещё не инициализирован на этой стадии.
 *
 * ЧТО ЧАСТО УПУСКАЮТ:
 *   - Забывают про блок MAIN в .tpl — функция вернёт пустую строку,
 *     потому что $t->parse('MAIN') не найдёт что парсить.
 *   - Передают в $tplName имя файла целиком ('cotcp.admin.panel.tpl'
 *     вместо 'admin.panel') — файл не найдётся.
 *   - Забывают экранировать пользовательские данные при передаче
 *     в $tags — XSS-риск.
 *   - Ожидают, что функция создаст файл, если его нет — не создаст.
 *     Файл должен существовать физически.
 *
 * @param  string $tplName Часть имени файла шаблона без 'cotcp' и '.tpl'
 * @param  array  $tags    Ассоциативный массив значений для тегов
 * @return string          Готовый HTML или пустая строка
 *
 * @example
 *   Пример 1. Панель на главной админки:
 *
 *     // plugins/cotcp/cotcp.admin.home.mainpanel.php
 *     require_once cot_incfile('cotcp', 'plug');
 *
 *     $html = cotcp_render_tpl('admin.panel', [
 *         'COTCP_PANEL_PHP'     => PHP_VERSION,
 *         'COTCP_PANEL_COTONTI' => Cot::$cfg['version'],
 *     ]);
 *     $t->assign('COTCP_HOME_PANEL', $html);
 *     $t->parse('MAIN.COTCP_HOME');
 *
 *     // plugins/cotcp/tpl/cotcp.admin.panel.tpl
 *     <!-- BEGIN: MAIN -->
 *     <div class="card">
 *         <p>PHP: {COTCP_PANEL_PHP}</p>
 *         <p>Cotonti: {COTCP_PANEL_COTONTI}</p>
 *     </div>
 *     <!-- END: MAIN -->
 *
 * @example
 *   Пример 2. Блок без тегов:
 *
 *     $html = cotcp_render_tpl('admin.footer_note');
 *     $t->assign('COTCP_FOOTER_NOTE', $html);
 *
 *     // plugins/cotcp/tpl/cotcp.admin.footer_note.tpl
 *     <!-- BEGIN: MAIN -->
 *     <p>{PHP.L.cotcp_footer_note_text}</p>
 *     <!-- END: MAIN -->
 *
 * @example
 *   Пример 3. Переопределение шаблона в теме:
 *
 *     // Файл плагина: plugins/cotcp/tpl/cotcp.admin.panel.tpl (по умолчанию)
 *     // Файл темы:   themes/admin/cotcp/plugins/cotcp/cotcp.admin.panel.tpl
 *     // При наличии файла в теме — используется он, а не файл плагина.
 *
 * @see cot_tplfile()
 * @see XTemplate
 */
function cotcp_render_tpl(string $tplName, array $tags = []): string
{
    // Ищем файл шаблона. cot_tplfile() сама проверит все каталоги
    // темы и плагина и вернёт путь к первому найденному файлу
    // либо null, если файла нет ни в одном каталоге.
    // Третий параметр true обязателен для админских шаблонов —
    // он включает поиск в каталогах админ-темы.
    $path = cot_tplfile(['cotcp', $tplName], 'plug', true);

    // Файл не найден — возвращаем пустую строку.
    // Без этой проверки new XTemplate(null) выбросит исключение
    // и обрушит страницу. Пустая строка безопасна для шаблона.
    if (empty($path) || !file_exists($path)) {
        return '';
    }

    // Создаём объект XTemplate на основе найденного файла.
    // Внутри класса XTemplate шаблон парсится в структуру блоков
    // и переменных. Для админских шаблонов это стандартная практика.
    $t = new XTemplate($path);

    // Присваиваем переданные теги.
    // XTemplate::assign() принимает массив и подставляет каждое
    // значение в соответствующий тег внутри шаблона.
    if (!empty($tags)) {
        $t->assign($tags);
    }

    // Парсим корневой блок MAIN.
    // parse() собирает все подблоки в готовый HTML, но не выводит его.
    $t->parse('MAIN');

    // text() возвращает содержимое корневого блока как строку
    // и ОЧИЩАЕТ буфер блока. Повторный вызов text('MAIN')
    // вернёт пустую строку.
    return $t->text('MAIN');
}


/**
 * Returns the current admin theme code from config.
 *
 * @return string
 */
function cotcp_get_admin_theme(): string
{
    return (string) (Cot::$cfg['admintheme'] ?? '');
}

/**
 * Returns the CotCP plugin version declared in its setup file.
 *
 * @return string
 */
function cotcp_get_version(): string
{
    static $version = null;
    if ($version !== null) {
        return $version;
    }

    $setupFile = Cot::$cfg['plugins_dir'] . '/cotcp/cotcp.setup.php';
    if (!file_exists($setupFile)) {
        return $version = '';
    }

    $info = cot_infoget($setupFile, 'COT_EXT');
    $version = (string) ($info['Version'] ?? '');

    return $version;
}
