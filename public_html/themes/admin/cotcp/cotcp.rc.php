<?php
/* =====================================================================
 * cotcp.rc.php — файл регистрации CSS/JS-ресурсов админ-темы CotCP.
 *
 * Filename: cotcp.rc.php
 * Path:     themes/admin/cotcp/cotcp.rc.php
 * Source of truth для API: system/Resources.php
 *
 * =====================================================================
 * ДОКУМЕНТАЦИЯ ПО ФАЙЛУ cotcp.rc.php
 * =====================================================================
 *
 * Назначение
 * ----------
 *   Файл админ-темы CotCP, который регистрирует CSS и JavaScript
 *   ресурсы (файлы и встроенный код) в статическом реестре класса
 *   Resources (system/Resources.php) для последующего вывода
 *   в <head> и в футер админ-страниц.
 *
 *   Файл не является ни плагином, ни модулем, ни отдельной темой.
 *   Блока [BEGIN_COT_EXT] в нём нет.
 *
 * Место в архитектуре Cotonti (по факту, из кода ядра)
 * ---------------------------------------------------
 *   Регистрация и вывод ресурсов реализованы через класс Resources
 *   в system/Resources.php. Класс:
 *     • хранит статические реестры:
 *         – $registry — для ресурсов, попадающих в <head>
 *           (с консолидацией на фронте, без неё в админке);
 *         – $headerRc — для ресурсов <head>, не подлежащих
 *           консолидации (используется linkFile/embed);
 *         – $footerRc — для ресурсов футера (linkFileFooter/
 *           embedFooter);
 *         – $addedFiles — для антидубля;
 *     • накапливает ресурсы по типу (js/css), scope (global/guest/
 *       user/group_N), порядку $order и фактическому пути/коду;
 *     • умеет склеивать (consolidate), минифицировать и кэшировать
 *       CSS/JS в cache_dir/assets/;
 *     • рендерит готовый HTML в header.php (Resources::render)
 *       и в footer.php (Resources::renderFooter).
 *
 *   Порядок подключения (проверено по system/common.php и cotcp.php):
 *     1. common.php подключает lang-файлы ядра и темы.
 *     2. common.php подключает system/resources.rc.php,
 *        затем system/admin/admin.resources.php (при COT_ADMIN).
 *     3. common.php подключает themes/admin/{admintheme}/
 *        {admintheme}.php — для CotCP это cotcp.php.
 *     4. В конце cotcp.php выполняется:
 *            require_once Cot::$cfg['themes_dir'] . '/admin/' .
 *                Cot::$cfg['admintheme'] . '/' .
 *                Cot::$cfg['admintheme'] . '.rc.php';
 *        То есть ЭТОТ ФАЙЛ подключается из cotcp.php вручную,
 *        а НЕ движком из admin.php.
 *     5. common.php подключает иконпак.
 *     6. common.php завершает работу → контроллер админки →
 *        system/header.php вызывает Resources::render().
 *     7. system/footer.php вызывает Resources::renderFooter().
 *
 *   В system/common.php загрузки .rc.php для админки НЕТ:
 *   в ветке `if (!defined('COT_ADMIN'))` подключается только
 *   фронтовый {theme}.rc.php. Поэтому подключение cotcp.rc.php
 *   должно быть обеспечено cotcp.php — и оно там есть.
 *
 *   Resources::__init() вызывается в конце system/Resources.php
 *   и читает:
 *     – Cot::$cfg['cache'], ['headrc_consolidate'],
 *       ['headrc_minify'], ['html_cleanup'], ['cache_dir'],
 *       ['dir_perms'], ['gzip'];
 *     – COT_ADMIN для флага isAdmin.
 *
 * Условия загрузки этого файла
 * ----------------------------
 *   – определена COT_ADMIN (админка);
 *   – $cfg['admintheme'] не пуст;
 *   – файл существует по пути
 *     themes/admin/{$cfg['admintheme']}/{$cfg['admintheme']}.rc.php;
 *   – Resources::__init() уже отработал (класс инициализирован).
 *
 * Переменные окружения, доступные в файле
 * ---------------------------------------
 *   $cfg  — конфигурация сайта (themes_dir, cache_dir, cache,
 *           headrc_consolidate, headrc_minify, html_cleanup,
 *           debug_mode, gzip, admintheme, defaulttheme, dir_perms…).
 *   $usr  — текущий пользователь (id, theme, scheme, lang, maingrp, auth).
 *   $sys  — системные данные (abs_url, site_uri, scheme, now).
 *   $L    — языковые строки.
 *   $R    — ресурсные строки (доступны через cot_rc()).
 *   $db   — объект CotDB.
 *   $theme — имя текущей темы пользователя (после шапки).
 *
 *   Cot::$* — тот же набор через фасад, заполняется в Cot::init().
 *
 * Публичный API класса Resources, применимый в этом файле
 * -------------------------------------------------------
 *   Resources::setAlias($alias, $path = '', $canReWrite = false): bool
 *     Регистрирует/переопределяет алиас. Если $alias не начинается
 *     с '@', символ '@' добавляется автоматически. Возвращает false,
 *     если алиас уже задан и $canReWrite = false.
 *
 *   Resources::getAlias($alias): ?string
 *     Возвращает путь по алиасу или null. Символ '@' добавляется
 *     автоматически, если отсутствует.
 *
 *   Resources::addFile($path, $type = '', $order = 50, $scope = 'global'): bool
 *     Кладёт файл в $registry (в <head>).
 *     – $path — путь/URL/алиас ('@...');
 *     – $type — 'js' или 'css'; при '' определяется по расширению;
 *     – $order — меньше = раньше;
 *     – $scope — global | guest | user | group_N.
 *     – Проверка file_exists для локальных путей (не URL/не //
 *       и не @alias). Если файла нет — бросает Exception.
 *     – Дедупликация по пути без query-строки: 'a.js?v=1'
 *       и 'a.js?v=2' — один файл.
 *     – Если headerComplete = true — вызов автоматически
 *       перенаправляется в linkFileFooter().
 *
 *   Resources::linkFile($path, $type = '', $order = 50): bool
 *     Кладёт файл в $headerRc (без консолидации). Те же проверки
 *     и дедупликация, что у addFile. При headerComplete = true
 *     перенаправляет в linkFileFooter().
 *
 *   Resources::linkFileFooter($path, $type = '', $order = 50): void
 *     Кладёт файл в $footerRc.
 *
 *   Resources::addEmbed($code, $type = 'js', $order = 50,
 *                       $scope = 'global', $identifier = ''): bool
 *     Кладёт встроенный код.
 *     – при consolidate && cacheOn && !isAdmin — сохраняет код
 *       в файл cache_dir/assets/{identifier}.{type} (identifier
 *       по умолчанию = md5(code.type)) и регистрирует его как
 *       файл в $registry; при $minify — минифицирует перед
 *       записью;
 *     – иначе — добавляет в $registry[type]['embed'][scope][order];
 *     – если headerComplete = true — также вызывает embedFooter()
 *       (возврата нет, код попадёт и в $registry, и в $footerRc —
 *       так работает код класса).
 *
 *   Resources::embed($code, $type = 'js', $order = 50, $attr = '')
 *     Кладёт встроенный код в $headerRc как {type}_embed.
 *     При headerComplete = true дополнительно вызывает embedFooter().
 *
 *   Resources::embedFooter($code, $type = 'js', $order = 50, $attr = '')
 *     Кладёт встроенный код в $footerRc как {type}_embed.
 *
 *   Resources::render(): string
 *     Возвращает HTML для <head>. Проходит по $registry (сначала
 *     по типу, потом по scope, потом по order), учитывает scope
 *     (global / guest / user / group_N по $usr['maingrp']),
 *     выводит сначала CSS, потом JS. Затем добавляет $headerRc.
 *     Устанавливает $headerComplete = true.
 *     Обычно вызывается из system/header.php; вручную не звать.
 *
 *   Resources::renderFooter(): string|false
 *     Возвращает HTML для футера. Проходит по $footerRc по типу,
 *     затем по order. CSS и JS — раздельно. Обычно вызывается
 *     из system/footer.php; вручную не звать.
 *
 *   Resources::isFileAdded($fileName): bool
 *     Проверяет, был ли путь уже добавлен. Алиасы НЕ разворачивает —
 *     сравнивает как передано. Для проверки по факту лучше
 *     использовать getAlias + file_exists.
 *
 *   Resources::minify($code, $type = 'js'): string
 *     Минификация. Для JS — lib/jsmin.php (JSMin::minify),
 *     для CSS — lib/cssmin.php (minify_css()).
 *
 *   Константы-алиасы класса:
 *     Resources::JQUERY   = '@jQuery'
 *     Resources::BOOTSTRAP= '@bootstrap'
 *     Resources::CKEDITOR = '@ckeditor'
 *     Resources::SELECT2  = '@select2'
 *
 *   Предопределённые алиасы (system/Resources.php → $alias):
 *     '@jQuery'            → js/jquery.min.js
 *     '@ckeditor'          → plugins/ckeditor/lib/ckeditor.js
 *     '@ckeditorPreset.js' → plugins/ckeditor/presets/ckeditor.default.set.js
 *     '@bootstrap'         → lib/bootstrap/js/bootstrap.bundle.min.js
 *     '@bootstrap.css'     → lib/bootstrap/css/bootstrap.min.css
 *     '@select2'           → lib/select2/js/select2.full.min.js
 *     '@select2.css'       → lib/select2/css/select2.min.css
 *
 *   Автодополнения (Resources::additionalFiles()):
 *     – для '@bootstrap' → дополнительно '@bootstrap.css';
 *     – для '@ckeditor' → дополнительно '@ckeditorPreset.js';
 *     – для '@select2' → дополнительно '@select2.css'
 *       и, если существует, lib/select2/js/i18n/{$usr['lang']}.js.
 *
 * Механизм scope
 * --------------
 *   'global'      — всегда;
 *   'guest'       — только $usr['id'] === 0;
 *   'user'        — только $usr['id'] > 0;
 *   'group_{id}'  — только если $usr['maingrp'] == {id}.
 *   Scope применяется в момент render, а не в момент регистрации.
 *
 * Механизм order
 * --------------
 *   Меньший $order выводится раньше. По умолчанию — 50.
 *   В CotCP используется шкала:
 *     10–20 — базовые библиотеки (jQuery, Bootstrap, FontAwesome);
 *     30–40 — общий фреймворк;
 *     45–70 — плагины темы (Select2, Fancybox, Perfect Scrollbar);
 *     100–130 — скрипты темы;
 *     800–900 — финальные оверрайды темы.
 *
 * Консолидация и минификация
 * --------------------------
 *   Consolidate включается, только если одновременно:
 *     – $cfg['cache'] = true;
 *     – $cfg['headrc_consolidate'] = true;
 *     – isAdmin = false (COT_ADMIN не определён).
 *
 *   В админке Resources::__init() принудительно сбрасывает
 *   consolidate в false:
 *       static::$consolidate = static::$cacheOn
 *           && static::$consolidate
 *           && !static::$isAdmin;
 *
 *   Поэтому в админ-теме CSS/JS подключаются ПООТДЕЛЬНОСТИ,
 *   без склейки в единый asset. Следствия:
 *     – addEmbed сохранит встроенный код в файл только на фронте;
 *     – в админке addEmbed идёт напрямую в $registry[...]['embed'].
 *
 *   Минификация (minify) выполняется только при consolidate=true
 *   и $cfg['headrc_minify']=true — то есть в админке не срабатывает.
 *
 *   HTML-очистка (html_cleanup): в классе вычисляется
 *   htmlCleanupEnabled = $cfg['html_cleanup'] && !isAdmin.
 *   В админке всегда false — значит, между тегами остаются
 *   переводы строк.
 *
 * Правила написания кода в этом файле
 * -----------------------------------
 *   1. Файл начинается с:
 *        defined('COT_CODE') or die('Wrong URL');
 *   2. Никакого вывода (echo/print/var_dump/?> HTML <?php).
 *      Заголовки могут быть уже отправлены.
 *   3. Использовать только публичные статические методы Resources.
 *      Обращаться к protected/private полям ($registry, $footerRc и т. п.)
 *      напрямую нельзя.
 *   4. Для локальных файлов указывать путь от корня сайта (без
 *      ведущего слэша), например:
 *        themes/admin/cotcp/css/default.css
 *      Resources проверяет file_exists и бросит Exception, если
 *      файла нет. Если файл может отсутствовать — проверять
 *      file_exists ДО вызова addFile/linkFile.
 *   5. Для внешних ресурсов — полный URL (http://, https://, //).
 *      Для них file_exists не проверяется.
 *   6. Не дублировать регистрацию одного и того же файла —
 *      Resources отсекает дубли по $addedFiles, но лучше держать
 *      файл идемпотентным.
 *      «Держать идемпотентным» = «писать файл так, чтобы повторный запуск не ломал результат».
 *   7. CSS — всегда в <head> через addFile/linkFile.
 *      JS — по возможности в футер через linkFileFooter,
 *      кроме критичных для рендера скриптов (jQuery,
 *      header.first.js и т. п.).
 *   8. При использовании алиасов сначала задавать их через setAlias
 *      с проверкой getAlias, чтобы не перетирать алиасы других тем.
 *   9. Не вызывать render()/renderFooter() вручную.
 *  10. Не использовать устаревшие обёртки cot_rc_add_file(),
 *      cot_rc_add_embed(), cot_rc_link_file(), cot_rc_link_footer(),
 *      cot_rc_embed(), cot_rc_embed_footer(), cot_rc_minify() —
 *      они помечены @deprecated и перенаправляют в Resources,
 *      но новый код должен звать Resources напрямую.
 *  11. Не подключать файлы через include/require внутри .rc.php —
 *      здесь только регистрация путей, а не исполнение кода.
 *  12. Не обращаться к БД: .rc.php грузится на каждом
 *      админ-запросе.
 *  13. Файл должен быть идемпотентным.
 *
 * Что часто упускают
 * ------------------
 *   • Этот файл НЕ переопределяет $L и $R — это cotcp.php.
 *   • Этот файл НЕ выводит <link>/<script> — это render()/
 *     renderFooter() в system/header.php и system/footer.php.
 *   • Если headerComplete уже true (шапка отрисована),
 *     addFile/linkFile/embed автоматически перенаправляются
 *     в футер.
 *   • addFile бросает Exception при отсутствии локального файла —
 *     это может обрушить админку. Всегда проверяйте file_exists
 *     для необязательных файлов.
 *   • Порядок в <head>: сначала CSS (по order), потом JS (по order).
 *     Внутри типа — по order. Управляется ksort в consolidate().
 *   • Порядок в футере задаётся независимо от <head>.
 *   • Scope не «применяется» в момент регистрации, а фильтруется
 *     в render() по $usr. Т.е. можно регистрировать с scope
 *     'user' и быть уверенным, что гость этого не получит.
 *   • Алиасы по умолчанию НЕ перезаписываются:
 *     setAlias вернёт false, если алиас уже задан и
 *     $canReWrite = false. Проверяйте getAlias.
 *   • addFile дедуплицирует по пути без query-строки — 'a.js?v=1'
 *     и 'a.js?v=2' считаются одним файлом.
 *   • linkFile использует cot_rc('code_rc_{type}_file'). Если тема
 *     переопределила эти строки в cotcp.php — они применятся.
 *   • Автодополнения (additionalFiles) работают для @bootstrap
 *     (тянет @bootstrap.css), @ckeditor (тянет @ckeditorPreset.js)
 *     и @select2 (тянет @select2.css + i18n/{lang}.js).
 *   • isFileAdded НЕ разворачивает алиасы — сравнивает как передано.
 *   • html_cleanup в админке отключён принудительно
 *     (htmlCleanupEnabled = html_cleanup && !isAdmin).
 *   • CSP на уровне Resources не поддерживается — учитывайте
 *     самостоятельно при строгой политике.
 *
 * Пример корректного содержимого
 * ------------------------------
 *   <?php
 *   defined('COT_CODE') or die('Wrong URL');
 *
 *   // Переопределяем алиасы Bootstrap под локальные файлы темы
 *   if (Resources::getAlias('@bootstrap') === null) {
 *       Resources::setAlias('@bootstrap', 'lib/bootstrap/js/bootstrap.bundle.min.js');
 *   }
 *   if (Resources::getAlias('@bootstrap.css') === null) {
 *       Resources::setAlias('@bootstrap.css', 'lib/bootstrap/css/bootstrap.min.css');
 *   }
 *
 *   // Стили — в <head>
 *   Resources::addFile('@bootstrap.css');
 *   Resources::addFile(
 *       Cot::$cfg['themes_dir'] . '/admin/' .
 *       Cot::$cfg['admintheme'] . '/css/default.css',
 *       'css',
 *       800
 *   );
 *
 *   // Скрипты — в футер
 *   Resources::linkFileFooter('@bootstrap');
 *   Resources::linkFileFooter(
 *       Cot::$cfg['themes_dir'] . '/admin/' .
 *       Cot::$cfg['admintheme'] . '/js/theme.js',
 *       'js',
 *       100
 *   );
 *
 * Отладка
 * -------
 *   • Убедиться, что Resources::__init() отработал (иначе
 *     статические поля пусты).
 *   • Проверить фактический вывод в <head> и футере: какие файлы
 *     попали, в каком порядке, с какими атрибутами.
 *   • $cfg['debug_mode'] на ресурсы не влияет напрямую, но
 *     помогает увидеть общие ошибки.
 *   • Если файл «не работает»:
 *       1) правильность пути;
 *       2) COT_ADMIN и $cfg['admintheme'];
 *       3) отсутствие Exception из addFile;
 *       4) не перетёр ли реестр другой код;
 *       5) не был ли headerComplete = true в момент регистрации.
 *
 * Дата:    27 Oct 2026
 *
 * @package  cotcp
 * @version  3.3.27
 * @author   webitproff
 * @copyright Copyright (c) 2026 webitproff | https://github.com/webitproff
 * @license  BSD (Free distribution with saving Copyright (c) 2026 webitproff)
 * ===================================================================== */

/**
 * CotCP — Admin Theme for Cotonti CMF v.1.0.0
 */

/**
 * JavaScript and CSS loader
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4
 * File: cotcp.rc.php
 * Placement: themes/admin/cotcp/cotcp.rc.php
 * Description: connection CSS & JS files, plugins, frameworks, libraries
 * Created: 01 Feb 2026
 * Updated: 27 Oct 2026
 * Source code: https://github.com/webitproff/cotcp
 * Support & Help: https://abuyfile.com/ru/forums/cotonti/original/skins/cotcp
 * Page in Marketplace: https://abuyfile.com/ru/market/cotonti/themes/cotcp
 *
 * @package cotcp
 * @version 3.3.27
 * @author webitproff
 * @copyright (c) 2026 webitproff | https://github.com/webitproff
 * @license BSD (Free using and distribution with saving copyrights)
 */


defined('COT_CODE') or die('Wrong URL.');


/* =====================================================================
 * ПОРЯДОК ПОДКЛЮЧЕНИЯ РЕСУРСОВ (общий принцип):
 *   1. CSS — всегда в <head> через Resources::addFile() с явным $order.
 *   2. JS  — приоритетно в футер через Resources::linkFileFooter(),
 *            кроме критичных для рендера скриптов (jQuery и т.п.).
 *   3. Порядок $order: 10–20 — базовые библиотеки,
 *                      30–40 — фреймворк (Bootstrap bundle),
 *                      50–70 — плагины (Select2, Fancybox, Scrollbar),
 *                      100+  — тема,
 *                      800–900 — оверрайды темы.
 *   4. Библиотека, зависящая от другой, ставится ПОСЛЕ неё.
 *      Пример: Select2 (JS) подключается после jQuery.
 *   5. Файлы темы, переопределяющие что-либо, ставятся ПОСЛЕ
 *      библиотек, которые они переопределяют.
 * ===================================================================== */

/* =====================================================================
 * HEAD — CSS
 * ===================================================================== */

// Bootstrap CSS — базовый фреймворк разметки и компонентов (Modal, Toast и т.д.).
// Порядок по умолчанию (50), но по факту CSS в <head> идёт первым, т.к.
// Resources рендерит сначала тип "css", потом "js".
Resources::addFile('lib/bootstrap/css/bootstrap.min.css', 'css', 10);


// FontAwesome — иконочный шрифт. Нужен до CSS темы, чтобы иконки
// отрисовались сразу и не было мерцания «квадратиков».
// $order = 20 — сразу после Bootstrap.
$fontawesomeCss = 'lib/fontawesome/css/all.min.css';
if (file_exists($fontawesomeCss)) {
    Resources::addFile($fontawesomeCss, 'css', 20);
}

// Fancybox CSS — модальные окна/лайтбоксы плагина Fancybox.
// Подключён после базовых библиотек, до темы.
Resources::addFile(
    $adminThemeDir . '/assets/fancybox/fancybox.css',
    'css',
    30
);

// Select2 CSS — стили выпадающих списков с поиском.
// Требует Bootstrap-разметки, поэтому идёт после Bootstrap.
// Внимание: используется алиас @select2.css, file_exists не применим —
// алиас разрешается классом Resources, а не файловой системой.
Resources::addFile('@select2.css', 'css', 40);

// Select2 — стилевые дополнения/оверрайды для конкретной темы CotCP.
// Идут после базового CSS Select2, чтобы перекрыть его.
Resources::addFile(
    $adminThemeDir . '/assets/select2/style-select2.css',
    'css',
    45
);

// Perfect Scrollbar CSS — стили кастомной полосы прокрутки.
Resources::addFile(
    $adminThemeDir . '/assets/perfect-scrollbar/perfect-scrollbar.css',
    'css',
    50
);

// Perfect Scrollbar — стилевые дополнения/оверрайды под тему CotCP.
Resources::addFile(
    $adminThemeDir . '/assets/perfect-scrollbar/styles-perfect-scrollbar.css',
    'css',
    55
);

// Modalbox — собственные стили модальных окон темы CotCP.
Resources::addFile(
    $adminThemeDir . '/css/modalbox.css',
    'css',
    60
);

// MAIN CSS темы — главный стилевой файл админ-темы.
// Высокий $order (800) гарантирует, что он подключится ПОСЛЕ всех
// библиотек и плагинов и сможет их переопределить.
Resources::addFile(
    $adminThemeDir . '/css/default.css',
    'css',
    800
);

// header.last.css — «последние штрихи»: критичные оверрайды темы.
// Самый высокий $order (900), подключается в самом конце списка CSS.
Resources::addFile(
    $adminThemeDir . '/css/header.last.css',
    'css',
    900
);

/* =====================================================================
 * HEAD — JS (критичные для рендера скрипты)
 * ===================================================================== */

// jQuery — базовая библиотека. ДОЛЖНА идти первой среди JS, потому что
// от неё зависят Bootstrap bundle (при консолидации), Select2,
// Fancybox и большинство скриптов темы.
// $order = 10 — минимальный, гарантирует раньший вывод.
Resources::addFile(
    $adminThemeDir . '/assets/jquery/jquery.min.js',
    'js',
    10
);

// Bootstrap bundle (Popper + все JS-компоненты Bootstrap).
// Если включена консолидация — кладём в <head> через addFile, чтобы
// он мог быть склеен в общий assets-файл вместе с остальными JS.
// Если консолидация выключена — уходит в футер через linkFileFooter,
// чтобы не блокировать рендер страницы.
if (Cot::$cfg['headrc_consolidate']) {
    Resources::addFile('lib/bootstrap/js/bootstrap.bundle.min.js', 'js', 30);
} else {
    Resources::linkFileFooter('lib/bootstrap/js/bootstrap.bundle.min.js', 'js', 30);
}

// header.first.js — критичный ранний инициализатор темы:
// выставляет классы/тему оформления до отрисовки тела, борется с FOUC.
// Единственный скрипт темы, которому действительно место в <head>.
Resources::addFile(
    $adminThemeDir . '/js/header.first.js',
    'js',
    40
);

/* =====================================================================
 * FOOTER — JS
 * Все скрипты, которые не нужны до отрисовки DOM, выносим в футер:
 *   - ускоряет первичный рендер,
 *   - не блокирует парсинг HTML,
 *   - позволяет библиотекам работать с уже готовым DOM.
 * ===================================================================== */

// Fancybox JS — модальные окна/лайтбоксы. 
$wtPre = $fancyboxJs = 'lib/fancybox/js/wintag-pre.js';
$wtPost = $fancyboxJs = 'lib/fancybox/js/wintag-post.js';
$fancyboxJs = 'lib/fancybox/js/fancybox.umd.js';
if (file_exists($fancyboxJs) && file_exists($wtPre) && file_exists($wtPost)) {
    Resources::addFile($wtPre, 'js', 59);
    Resources::addFile($fancyboxJs, 'js', 60);
    Resources::addFile($wtPost, 'js', 61);
}

// Select2 JS — выпадающие списки с поиском. Зависит от jQuery,
// поэтому идёт после него (jQuery подключён выше в <head>).
// Select2 JS — выпадающие списки с поиском. Зависит от jQuery,
// который подключается через cot_rc_add_standard() в common.php
// до вызова .rc.php. $order = 55 — сразу после Bootstrap.
// Внимание: используется алиас @select2, file_exists не применим —
// алиас разрешается классом Resources, а не файловой системой.
Resources::linkFileFooter('@select2', 'js', 55);

// Select2 — инициализация/оверрайды под тему CotCP.
// Идёт после базового Select2, чтобы иметь доступ к его API.
Resources::linkFileFooter(
    $adminThemeDir . '/assets/select2/js-select2.js',
    'js',
    60
);

// Perfect Scrollbar — кастомная полоса прокрутки. Работает по DOM.
Resources::linkFileFooter(
    $adminThemeDir . '/assets/perfect-scrollbar/perfect-scrollbar.min.js',
    'js',
    65
);

// Perfect Scrollbar — инициализация/оверрайды под тему CotCP.
Resources::linkFileFooter(
    $adminThemeDir . '/assets/perfect-scrollbar/js-perfect-scrollbar.js',
    'js',
    70
);

// theme.js — основной скрипт темы: общая логика админки (меню, темы, темы, cookies).
Resources::linkFileFooter(
    $adminThemeDir . '/js/theme.js',
    'js',
    100
);

// sidebar.js — поведение боковой панели (сворачивание, мобильный режим).
Resources::linkFileFooter(
    $adminThemeDir . '/js/sidebar.js',
    'js',
    110
);

// tabs.js — логика вкладок в интерфейсе админки.
Resources::linkFileFooter(
    $adminThemeDir . '/js/tabs.js',
    'js',
    120
);

// js.js — дополнительные утилиты/обработчики темы.
// Самый высокий $order — идёт последним, чтобы видеть уже
// инициализированные библиотеки и скрипты темы.
Resources::linkFileFooter(
    $adminThemeDir . '/js/js.js',
    'js',
    130
);

/* =====================================================================
 * ПРИМЕЧАНИЯ И РЕЗЕРВ
 * ===================================================================== */

// Дополнительный ресурс из другой темы — не является частью CotCP.
// Оставлен как пример-заготовка. Раскомментировать при необходимости.
// Resources::addFile(Cot::$cfg['themes_dir'] . '/' . Cot::$cfg['defaulttheme'] . '/css/default.css');