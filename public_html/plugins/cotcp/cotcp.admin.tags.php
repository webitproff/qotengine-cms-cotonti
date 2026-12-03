<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.tags
[END_COT_EXT]
==================== */

/**
 * 
 * plugins/cotcp/cotcp.admin.tags.php
 *
 * Хук-файл плагина cotcp на хуке 'admin.tags'.
 *
 * ============================================================================
 * ГДЕ СРАБАТЫВАЕТ
 * ============================================================================
 *
 * Файл подключается ядром в system/admin/admin.main.php на хуке
 * 'admin.tags' через конструкцию:
 *
 *     foreach (cot_getextplugins('admin.tags') as $pl) {
 *         include $pl;
 *     }
 *
 * Порядок в admin.main.php строго такой:
 *
 *     1. Router::getInstance()->routeAdmin()
 *     2. controller->runAction() → $adminMain (готовый HTML)
 *        ИЛИ includeFiles (require_once по списку)
 *     3. Формирование $adminPath → breadcrumbs
 *     4. Cot::$out['subtitle'] = ... (заголовок <title>)
 *     5. require header.php
 *     6. $t = new XTemplate(cot_tplfile('admin', 'core'))
 *     7. $t->assign([ADMIN_BREADCRUMBS, ADMIN_TITLE, ADMIN_MAIN, ADMIN_HELP])
 *     8. → ХУК 'admin.tags' ← ЭТОТ ФАЙЛ
 *     9. $t->parse('MAIN.BODY')
 *    10. if (!COT_AJAX) { $t->parse('MAIN'); $t->out('MAIN'); }
 *        else            { $t->out('MAIN.BODY'); }
 *    11. require footer.php
 *
 * То есть на момент выполнения этого файла:
 *   • $t             — уже созданный XTemplate ГЛАВНОГО шаблона-обёртки
 *                      admin.tpl (themes/admin/{admintheme}/admin.tpl);
 *   • ADMIN_* теги   — уже присвоены;
 *   • $adminMain     — уже готовый HTML от контроллера раздела;
 *   • MAIN.BODY      — ещё не спарсен;
 *   • <title>        — уже сформирован (Cot::$out['subtitle']).
 *
 * ============================================================================
 * ЧТО ДОСТУПНО
 * ============================================================================
 *
 *   $t             — XTemplate главного шаблона admin.tpl.
 *                    НЕ шаблонов контроллеров разделов (те уже
 *                    отрендерены — см. блок «ОГРАНИЧЕНИЯ»).
 *   Cot::$cfg      — вся конфигурация, включая
 *                    Cot::$cfg['plugin']['cotcp'][*] ('0'|'1' и др.).
 *   Cot::$L        — языковые строки.
 *   Cot::$usr      — текущий пользователь, его группы и права.
 *   Cot::$out      — буферы вывода (head, subtitle, и т.п.).
 *   $adminTitle, $adminPath, $adminMain, $adminHelp
 *                  — значения, сформированные контроллером раздела
 *                    и уже присвоенные в $t выше по коду.
 *   $pl            — текущий путь к включаемому хуку (из foreach).
 *
 * ============================================================================
 * ЧТО МОЖНО СДЕЛАТЬ
 * ============================================================================
 *
 *   • $t->assign([...]) — добавить или переопределить теги
 *     В ГЛАВНОЙ ОБЁРТКЕ admin.tpl. Они станут доступны в admin.tpl,
 *     но НЕ в шаблонах контроллеров разделов.
 *
 *   • Читать конфиг плагина и присваивать вычисленные значения
 *     как теги для admin.tpl.
 *
 *   • Проверить существование $t (см. защитный guard ниже).
 *
 * ============================================================================
 * ЧЕГО ЗДЕСЬ СДЕЛАТЬ НЕЛЬЗЯ (техническое ограничение, не баг)
 * ============================================================================
 *
 *   • Присвоить тег, который будет виден внутри шаблонов контроллеров
 *     разделов (admin.cache.disk.tpl, admin.config.tpl,
 *     admin.extensions.tpl и др.).
 *
 *     Почему: каждый контроллер создаёт СВОЙ XTemplate, парсит его
 *     и возвращает готовый HTML строкой в $adminMain (шаг 2 выше).
 *     К моменту срабатывания хука 'admin.tags' (шаг 8) этот рендеринг
 *     уже завершён. Присваивание в $t здесь на вложенные шаблоны
 *     не влияет.
 *
 *   • Изменить маршрут (route), набор includeFiles или набор
 *     контроллеров — маршрутизация выполнена на шаге 1, до хука.
 *
 *   • Переопределить <title> через Cot::$out['subtitle'] — значение
 *     уже сформировано на шаге 4, до создания $t.
 *
 *   • Вмешаться в breadcrumbs через $adminPath — они уже
 *     преобразованы в HTML и присвоены в {ADMIN_BREADCRUMBS}
 *     на шаге 7.
 *
 * ============================================================================
 * ПРО КОНФИГ tplpathenableview
 * ============================================================================
 *
 * Настройка Cot::$cfg['plugin']['cotcp']['tplpathenableview']
 * ('0' | '1') доступна в этом хуке. Но в шаблонах она и так
 * доступна напрямую — XTemplate читает Cot::$cfg сам:
 *
 *     <!-- IF {PHP.cfg.plugin.cotcp.tplpathenableview} -->
 *
 * Это работает ВО ВСЕХ шаблонах, включая шаблоны контроллеров.
 * (Так же, как {PHP.cfg.debug_mode} работает в admin.tpl.)
 *
 * Присваивание в этом хуке вида:
 *
 *     $t->assign(['COTCP_TPLPATH_ENABLE_VIEW' => $flag]);
 *
 * даст тег {COTCP_TPLPATH_ENABLE_VIEW} только в admin.tpl
 * (главная обёртка). В admin.cache.disk.tpl и других шаблонах
 * контроллеров он не появится по причине из блока «ОГРАНИЧЕНИЯ».
 *
 * Поэтому для задачи «показывать/скрывать путь шаблона во всех
 * шаблонах админки» этот хук не нужен — достаточно шаблонной
 * проверки {PHP.cfg.plugin.cotcp.tplpathenableview}.
 *
 * ============================================================================
 * ТЕКУЩЕЕ СОДЕРЖИМОЕ ФАЙЛА
 * ============================================================================
 *
 *   require_once cot_incfile('cotcp', 'plug');
 *       — подключает inc/cotcp.functions.php плагина (функции
 *         cotcp_render_tpl(), cotcp_get_admin_theme(),
 *         cotcp_get_version() и др.). Требуется, если в будущем
 *         отсюда будут вызываться эти функции.
 *
 *   if (empty($t)) { return; }
 *       — защитный guard. В штатном сценарии (admin.main.php)
 *         на хуке 'admin.tags' $t всегда существует, потому что
 *         создан на шаге 6 до вызова хука. Guard защищает от
 *         нестандартных ситуаций: если предыдущий хук того же
 *         события сделал unset($t) или если хук когда-либо
 *         будет вызван из контекста, где $t не определён.
 *
 *   Никаких assign, parse или побочных эффектов файл сейчас
 *   не производит.
 *
 * ============================================================================
 *
 * @see      system/admin/admin.main.php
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

require_once cot_incfile('cotcp', 'plug');

if (empty($t)) {
    return;
}


/* ====================================================================
 * Пока это просто проверка, - работает, но сейчас никуда не выводим
 * ====================================================================
 */
// ---------------------------------------------------------------------------
// 1. Флаг из конфига плагина.
//    Cot::$cfg['plugin']['cotcp']['tplpathenableview'] хранит '0' или '1'.
//    !empty() отсекает '', null и '0' — флаг честно равен false, если
//    настройка пустая или выключена.
// ---------------------------------------------------------------------------
$flagtplset = !empty(Cot::$cfg['plugin']['cotcp']['tplpathenableview']);
$t->assign('COTCP_TPLPATH_ENABLE_VIEW', $flagtplset ? '1' : '0');

// ---------------------------------------------------------------------------
// 2. Пакет простых тегов одним вызовом.
//    cotcp_get_version() и cotcp_get_admin_theme() определены в
//    inc/cotcp.functions.php плагина — уже подключены строкой выше.
// ---------------------------------------------------------------------------
$t->assign([
    'COTCP_VERSION'     => cotcp_get_version(),
    'COTCP_ADMIN_THEME' => cotcp_get_admin_theme(),
    'COTCP_IS_DEBUG'    => !empty(Cot::$cfg['debug_mode']) ? '1' : '0',
]);

// ---------------------------------------------------------------------------
// 3. Тег с пользовательскими данными — обязательно экранировать.
//    Без cot_htmlspecialchars() XTemplate вставит строку как есть,
//    это XSS-риск.
// ---------------------------------------------------------------------------
$rawName = Cot::$usr['name'] ?? '';
$t->assign('COTCP_CURRENT_USER', htmlspecialchars($rawName, ENT_QUOTES, 'UTF-8'));

// ---------------------------------------------------------------------------
// 4. Переопределение существующего тега.
//    $adminTitle уже присвоен в {ADMIN_TITLE} внутри admin.main.php
//    (шаг 7 в докблоке файла). Переприсваивание перезапишет значение
//    для admin.tpl. $adminTitle на этом хуке доступен — переменная
//    объявлена в admin.main.php до вызова хука.
// ---------------------------------------------------------------------------
$t->assign('ADMIN_TITLE', 'CotCP — ' . $adminTitle);

// ---------------------------------------------------------------------------
// 5. Блок с повтором (BEGIN/END).
//    Классический паттерн XTemplate: assign → parse на каждой итерации.
//    Имя подблока должно совпадать с <!-- BEGIN: ИМЯ --> в admin.tpl
//    и лежать внутри MAIN.
// ---------------------------------------------------------------------------
$infoItems = [
    'PHP'      => PHP_VERSION,
    'Cotonti'  => Cot::$cfg['version'],
];
foreach ($infoItems as $label => $value) {
    $t->assign([
		'COTCP_INFO_LABEL' => htmlspecialchars($label, ENT_QUOTES, 'UTF-8'),
		'COTCP_INFO_VALUE' => htmlspecialchars($value, ENT_QUOTES, 'UTF-8'),
    ]);
    $t->parse('MAIN.COTCP_INFO_ROW');
}


/* 

<!-- 1. Флаг из конфига: путь шаблона показываем, только если включено -->
<!-- IF {COTCP_TPLPATH_ENABLE_VIEW} AND {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->

<!-- 2. Пакет простых тегов -->
<span title="CotCP">v{COTCP_VERSION}</span>
<span title="Theme">тема: {COTCP_ADMIN_THEME}</span>
<!-- IF {COTCP_IS_DEBUG} --><span class="badge bg-warning">DEBUG</span><!-- ENDIF -->

<!-- 3. Экранированный пользовательский тег -->
<span title="User">{COTCP_CURRENT_USER}</span>

<!-- 4. Переопределённый ADMIN_TITLE -->
{ADMIN_TITLE}
<!--  уже выводится выше по шаблону (если выводится) — 
     сюда вставлять не нужно, тег переопределён глобально для admin.tpl -->

<!-- 5. Блок с повтором -->
<ul class="list-unstyled mb-0">
	<!-- BEGIN: COTCP_INFO_ROW -->
	<li><strong>{COTCP_INFO_LABEL}:</strong> {COTCP_INFO_VALUE}</li>
	<!-- END: COTCP_INFO_ROW -->
</ul>

 */