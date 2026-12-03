<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=footer.tags
[END_COT_EXT]
==================== */

/**
 * ============================================================================
 * cotcp.footer.tags.php — хук-файл плагина CotCP для вывода блока
 *                          «Home Info» в боковой панели админ-футера.
 * ============================================================================
 *
 * File:        plugins/cotcp/cotcp.footer.tags.php
 * Path:        plugins/cotcp/
 * Place:       хук-файл плагина cotcp (админ-тема CotCP).
 * Fires from:  system/footer.php
 * Hook name:   footer.tags
 *
 * Назначение:
 *   Формирует информационный блок о системе (версии PHP и Cotonti, префикс БД,
 *   тема/админ-тема/язык, параметры MySQL, состояние кэша, режимы работы)
 *   и присваивает готовый HTML в XTemplate-тег
 *   {COTCP_FOOTER_SIDEPANEL_HOME_INFO}, который выводится в боковой панели
 *   админ-футера (themes/admin/cotcp/footer.tpl).
 *
 *   Хук срабатывает в system/footer.php в блоке:
 *     foreach (cot_getextplugins('footer.tags') as $pl) { include $pl; }
 *   — между $t->assign(FOOTER_*) базовых тегов и подключением
 *   rich text editors / resource footer (Resources::renderFooter()).
 *
 * Место в архитектуре:
 *   - Файл плагина:           plugins/cotcp/cotcp.footer.tags.php
 *   - Плагин:                 cotcp
 *   - Хук:                    footer.tags
 *   - Родительский файл ядра: system/footer.php
 *   - Шаблонизатор ядра:      system/cotemplate.php (класс XTemplate)
 *   - Родительский шаблон:    themes/{theme}/footer.tpl
 *                             themes/admin/{admintheme}/footer.tpl
 *   - Подшаблон блока:        themes/admin/cotcp/plugins/cotcp/cotcp.admin.footer.sidepanel.home.info.tpl
 *   - Функция рендера:        cotcp_render_tpl() (plugins/cotcp/inc/cotcp.functions.php)
 *   - Подключение плагина:    require_once cot_incfile('cotcp', 'plug');
 *   - Обнаружение хука:       cot_getextplugins('footer.tags')
 *
 * Переменные хука (доступны из scope system/footer.php):
 *   XTemplate $t
 *       Объект шаблона footer.tpl (front-end или админский — в зависимости
 *       от контекста COT_ADMIN / COT_MESSAGE).
 *
 *   Cot::$cfg
 *       Глобальный конфиг Cotonti (cache, xtpl_cache, cache_index, cache_page,
 *       cache_forums, cache_market, debug_mode, multihost, force_https,
 *       legacyMode, html_cleanup, display_errors, check_updates, ipcheck,
 *       authcache, customfuncs, mainurl, admintheme, defaultlang, mysqlcharset,
 *       mysqlcollate, version).
 *
 *   Cot::$sys
 *       Системные значения. Используется: Cot::$sys['domain'] — для сборки
 *       URL при включённом force_https.
 *
 *   Cot::$usr
 *       Текущий пользователь. Используется: Cot::$usr['theme'].
 *
 *   Cot::$db_x
 *       Префикс таблиц БД.
 *
 *   Cot::$L
 *       Языковой массив. Используется для значений On/Off/Yes/No.
 *
 * Возвращаемое значение:
 *   Нет. Хук работает через сайд-эффект:
 *     $t->assign('COTCP_FOOTER_SIDEPANEL_HOME_INFO', $html);
 *
 *   Готовый HTML собирается функцией cotcp_render_tpl() из подшаблона
 *   cotcp.admin.footer.sidepanel.home.info.tpl. Если подшаблон отсутствует
 *   или не содержит блок MAIN, тег остаётся пустым.
 *
 * Присваиваемый тег:
 *   {COTCP_FOOTER_SIDEPANEL_HOME_INFO} — HTML блока «Home Info» боковой панели.
 *
 *   Внутри подшаблона cotcp.admin.footer.sidepanel.home.info.tpl доступны теги:
 *
 *   Базовое:
 *     {COTCP_PANEL_PHP}             — версия PHP (PHP_VERSION)
 *     {COTCP_PANEL_COTONTI}         — версия Cotonti (Cot::$cfg['version'])
 *     {COTCP_PANEL_DB_PREFIX}       — префикс таблиц БД (Cot::$db_x)
 *     {COTCP_PANEL_THEME}           — текущая тема пользователя (Cot::$usr['theme'])
 *     {COTCP_PANEL_ADMINTHEME}      — активная админ-тема (Cot::$cfg['admintheme'])
 *     {COTCP_PANEL_DEFAULTLANG}     — язык по умолчанию (Cot::$cfg['defaultlang'])
 *
 *   База данных:
 *     {COTCP_PANEL_MYSQLCHARSET}    — кодировка MySQL
 *     {COTCP_PANEL_MYSQLCOLLATE}    — collation MySQL
 *
 *   Кэширование (значения On/Off):
 *     {COTCP_PANEL_CACHE}           — общий кэш
 *     {COTCP_PANEL_XTPL_CACHE}      — кэш шаблонов XTemplate
 *     {COTCP_PANEL_CACHE_INDEX}     — кэш главной
 *     {COTCP_PANEL_CACHE_PAGE}      — кэш страниц
 *     {COTCP_PANEL_CACHE_FORUMS}    — кэш форумов
 *     {COTCP_PANEL_CACHE_MARKET}    — кэш Market
 *
 *   Режимы (значения On/Off):
 *     {COTCP_PANEL_DEBUG_MODE}      — режим отладки
 *     {COTCP_PANEL_MULTIHOST}       — мультихост
 *     {COTCP_PANEL_FORCE_HTTPS}     — принудительный HTTPS
 *     {COTCP_PANEL_LEGACY_MODE}     — режим совместимости (legacyMode)
 *     {COTCP_PANEL_HTML_CLEANUP}    — очистка HTML
 *     {COTCP_PANEL_DISPLAY_ERRORS}  — отображение ошибок
 *     {COTCP_PANEL_CHECK_UPDATES}   — проверка обновлений
 *     {COTCP_PANEL_IPCHECK}         — привязка сессии к IP
 *     {COTCP_PANEL_AUTHCACHE}       — кэш прав доступа
 *     {COTCP_PANEL_CUSTOMFUNCS}     — пользовательские функции
 *
 *   Служебное:
 *     {COTCP_PANEL_MAINURL}         — основной URL сайта
 *     {COTCP_PANEL_FORCEHTTPS_URL}  — HTTPS-URL (если force_https) либо mainurl
 *
 * ВАЖНЫЕ ЗАВИСИМОСТИ:
 *   - cot_incfile('cotcp', 'plug')
 *       Подключает основной файл плагина cotcp, откуда доступна
 *       функция cotcp_render_tpl().
 *
 *   - cotcp_render_tpl('admin.footer.sidepanel.home.info', [...])
 *       Рендерит подшаблон cotcp.admin.footer.sidepanel.home.info.tpl
 *       через штатную функцию cot_tplfile() и XTemplate,
 *       возвращает HTML-строку.
 *
 *   - XTemplate
 *       Шаблонизатор Cotonti. Класс из system/cotemplate.php.
 *
 *   - cot_getextplugins('footer.tags')
 *       Механизм ядра, через который этот файл подключается.
 *
 *   - Cot::$cfg, Cot::$usr, Cot::$sys, Cot::$db_x, Cot::$L
 *       Глобальные объекты фасада Cot (инициализируются в common.php).
 *
 * ПРАВИЛА ИСПОЛЬЗОВАНИЯ:
 *   1. Файл вызывается автоматически ядром через хук footer.tags —
 *      вручную не подключается.
 *   2. Ранний return при пустом $t — обязателен. Без него возможны падения,
 *      если хук сработал вне шаблонного контекста (COT_AJAX и т. п.).
 *   3. Все теги внутри cotcp_render_tpl('admin.footer.sidepanel.home.info', [...])
 *      должны совпадать с ключами массива $tags. Регистр важен.
 *   4. Тег {COTCP_FOOTER_SIDEPANEL_HOME_INFO} выводится в
 *      themes/admin/cotcp/footer.tpl внутри блока <aside class="sidebar">.
 *   5. Подшаблон cotcp.admin.footer.sidepanel.home.info.tpl обязан содержать
 *      корневой блок <!-- BEGIN: MAIN --> ... <!-- END: MAIN -->.
 *   6. Значения On/Off берутся из Cot::$L['On'] / Cot::$L['Off'] с fallback
 *      на английские 'On'/'Off'. Не хардкодить.
 *
 * ПРЕДУПРЕЖДЕНИЯ:
 *   - $html, возвращаемый cotcp_render_tpl(), вставляется в шаблон КАК ЕСТЬ,
 *     без экранирования. Не передавайте в $tags пользовательские данные без
 *     предварительной очистки — это XSS-риск. В текущей реализации передаются
 *     только системные значения (версии, флаги, URL), это безопасно.
 *   - Если подшаблон cotcp.admin.footer.sidepanel.home.info.tpl отсутствует —
 *     {COTCP_FOOTER_SIDEPANEL_HOME_INFO} останется пустым, страница не сломается.
 *   - Если в подшаблоне нет блока MAIN — cotcp_render_tpl() вернёт ''
 *     (функция XTemplate::text('MAIN') не найдёт блок).
 *   - Не вызывать хук до инициализации XTemplate движком (до хука 'rc').
 *     footer.tags срабатывает позже — можно использовать.
 *   - Не вызывать этот файл в input-стадии: XTemplate ещё не инициализирован.
 *   - При COT_AJAX футер не отображается ($sys['displayFooter'] = false),
 *     значит хук не сработает. Учитывайте это при отладке.
 *
 * ЧТО ЧАСТО УПУСКАЮТ:
 *   - Проверку empty($t) — падение при вызове вне шаблонного контекста.
 *   - Соответствие имени 'admin.footer.sidepanel.home.info' в cotcp_render_tpl()
 *     и реального файла cotcp.admin.footer.sidepanel.home.info.tpl на диске.
 *   - Наличие блока MAIN в подшаблоне.
 *   - Экранирование данных в $tags.
 *   - Учёт того, что {PHP.L.*} внутри подшаблона требуют загруженного
 *     lang-файла плагина cotcp.
 *   - Fallback значений On/Off через ?? на случай отсутствия ключей в Cot::$L.
 *   - Учёт force_https при формировании URL сайта.
 *   - То, что Cot::$cfg['version'] — версия Cotonti, а не админ-темы.
 *
 * @see cotcp_render_tpl()
 * @see cot_tplfile()
 * @see cot_getextplugins()
 * @see XTemplate
 * @see system/footer.php
 * @see system/common.php
 * @see system/cotemplate.php
 * @see plugins/cotcp/inc/cotcp.functions.php
 * @see plugins/cotcp/cotcp.admin.footer.sidepanel.home.info.tpl
 * @see themes/admin/cotcp/footer.tpl
 *
 * @example
 *   Пример 1. Подшаблон cotcp.admin.footer.sidepanel.home.info.tpl:
 *
 *     <!-- BEGIN: MAIN -->
 *     <div class="card mb-3">
 *         <div class="card-header">
 *             <h6 class="mb-0">{PHP.L.cotcp_panel_title}</h6>
 *         </div>
 *         <div class="card-body">
 *             <ul class="list-unstyled mb-0 small">
 *                 <li>{PHP.L.cotcp_php_version}: <strong>{COTCP_PANEL_PHP}</strong></li>
 *                 <li>{PHP.L.cotcp_cotonti_version}: <strong>{COTCP_PANEL_COTONTI}</strong></li>
 *                 <li>{PHP.L.cotcp_db_prefix}: <strong>{COTCP_PANEL_DB_PREFIX}</strong></li>
 *                 <li>{PHP.L.cotcp_theme}: <strong>{COTCP_PANEL_THEME}</strong></li>
 *                 <li>{PHP.L.cotcp_admintheme}: <strong>{COTCP_PANEL_ADMINTHEME}</strong></li>
 *                 <li>{PHP.L.cotcp_defaultlang}: <strong>{COTCP_PANEL_DEFAULTLANG}</strong></li>
 *             </ul>
 *         </div>
 *     </div>
 *     <!-- END: MAIN -->
 *
 * @example
 *   Пример 2. Где выводится в родительском шаблоне footer.tpl:
 *
 *     <!-- BEGIN: FOOTER -->
 *     </main>
 *     <aside class="sidebar" id="sidebar">
 *         <div class="ps-container">
 *             {COTCP_FOOTER_SIDEPANEL_HOME_INFO}
 *         </div>
 *     </aside>
 *     <!-- END: FOOTER -->
 *
 * @example
 *   Пример 3. Момент вызова в system/footer.php:
 *
 *     /* === Hook === * /
 *     foreach (cot_getextplugins('footer.tags') as $pl) {
 *         include $pl;
 *     }
 *     /* ===== * /
 *
 * @example
 *   Пример 4. Переопределение подшаблона в теме:
 *
 *     // Файл плагина по умолчанию:
 *     //   plugins/cotcp/tpl/cotcp.admin.footer.sidepanel.home.info.tpl
 *     // Файл темы (приоритетнее):
 *     //   themes/admin/cotcp/plugins/cotcp/cotcp.admin.footer.sidepanel.home.info.tpl
 */
 
 
defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('cotcp', 'plug');

if (empty($t)) {
    return;
}

$yes = Cot::$L['Yes'] ?? 'Yes';
$no  = Cot::$L['No']  ?? 'No';
$on  = Cot::$L['On']  ?? 'On';
$off = Cot::$L['Off'] ?? 'Off';

$t->assign('COTCP_FOOTER_SIDEPANEL_HOME_INFO', cotcp_render_tpl('admin.footer.sidepanel.home.info', [
    // Базовое
    'COTCP_PANEL_PHP'             => PHP_VERSION,
    'COTCP_PANEL_COTONTI'         => Cot::$cfg['version'],
    'COTCP_PANEL_DB_PREFIX'       => Cot::$db_x,
    'COTCP_PANEL_THEME'           => Cot::$usr['theme'],
    'COTCP_PANEL_ADMINTHEME'      => Cot::$cfg['admintheme'],
    'COTCP_PANEL_DEFAULTLANG'     => Cot::$cfg['defaultlang'],

    // База данных
    'COTCP_PANEL_MYSQLCHARSET'    => Cot::$cfg['mysqlcharset'] ?? '—',
    'COTCP_PANEL_MYSQLCOLLATE'    => Cot::$cfg['mysqlcollate'] ?? '—',

    // Кэширование
    'COTCP_PANEL_CACHE'           => !empty(Cot::$cfg['cache'])             ? $on : $off,
    'COTCP_PANEL_XTPL_CACHE'      => !empty(Cot::$cfg['xtpl_cache'])        ? $on : $off,
    'COTCP_PANEL_CACHE_INDEX'     => !empty(Cot::$cfg['cache_index'])       ? $on : $off,
    'COTCP_PANEL_CACHE_PAGE'      => !empty(Cot::$cfg['cache_page'])        ? $on : $off,
    'COTCP_PANEL_CACHE_FORUMS'    => !empty(Cot::$cfg['cache_forums'])      ? $on : $off,
    'COTCP_PANEL_CACHE_MARKET'    => !empty(Cot::$cfg['cache_market'])      ? $on : $off,

    // Режимы
    'COTCP_PANEL_DEBUG_MODE'      => !empty(Cot::$cfg['debug_mode'])        ? $on : $off,
    'COTCP_PANEL_MULTIHOST'       => !empty(Cot::$cfg['multihost'])         ? $on : $off,
    'COTCP_PANEL_FORCE_HTTPS'     => !empty(Cot::$cfg['force_https'])       ? $on : $off,
    'COTCP_PANEL_LEGACY_MODE'     => !empty(Cot::$cfg['legacyMode'])        ? $on : $off,
    'COTCP_PANEL_HTML_CLEANUP'    => !empty(Cot::$cfg['html_cleanup'])      ? $on : $off,
    'COTCP_PANEL_DISPLAY_ERRORS'  => !empty(Cot::$cfg['display_errors'])    ? $on : $off,
    'COTCP_PANEL_CHECK_UPDATES'   => !empty(Cot::$cfg['check_updates'])     ? $on : $off,
    'COTCP_PANEL_IPCHECK'         => !empty(Cot::$cfg['ipcheck'])           ? $on : $off,
    'COTCP_PANEL_AUTHCACHE'       => !empty(Cot::$cfg['authcache'])         ? $on : $off,
    'COTCP_PANEL_CUSTOMFUNCS'     => !empty(Cot::$cfg['customfuncs'])       ? $on : $off,

    // Служебное
    'COTCP_PANEL_MAINURL'         => Cot::$cfg['mainurl'],
    'COTCP_PANEL_FORCEHTTPS_URL'  => !empty(Cot::$cfg['force_https']) ? 'https://' . Cot::$sys['domain'] : Cot::$cfg['mainurl'],
]));