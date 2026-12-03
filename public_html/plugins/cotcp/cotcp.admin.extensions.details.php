<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.extensions.details
[END_COT_EXT]
==================== */

/**
 * ============================================================================
 * cotcp.admin.extensions.details.php — хук-файл плагина CotCP для вывода
 *                                       текущего статуса расширения
 *                                       в карточке (a=details).
 * ============================================================================
 *
 * Назначение:
 *   Присваивает в XTemplate-шаблон admin.extensions.tpl теги со статусом
 *   текущего расширения (paused / running / partrunning / notinstalled /
 *   missing) — тем же статусом, который показывается в общем списке
 *   расширений (ADMIN_EXTENSIONS_STATUS в DEFAULT).
 *
 * Место в архитектуре:
 *   - Файл плагина:           plugins/cotcp/cotcp.admin.extensions.details.php
 *   - Плагин:                 cotcp
 *   - Хук:                    admin.extensions.details
 *   - Родительский файл ядра: system/admin/admin.extensions.php (case 'details')
 *   - Шаблон ядра:            themes/admin/{admintheme}/admin.extensions.tpl
 *   - Подключение плагина:    require_once cot_incfile('cotcp', 'plug');
 *
 * КРИТИЧЕСКИ ВАЖНО (факт из admin.extensions.php):
 *   Хук admin.extensions.tags срабатывает ПОСЛЕ $t->parse('MAIN.DETAILS');
 *   (см. case 'details': $t->parse('MAIN.DETAILS'); break; — и только
 *   в самом конце файла foreach (cot_getextplugins('admin.extensions.tags')).
 *   В Cotonti XTemplate::parse() подставляет теги немедленно, поэтому
 *   assign() внутри admin.extensions.tags на уже распарсенный блок DETAILS
 *   не влияет.
 *
 *   Правильный хук для присвоения тегов ВНУТРИ блока DETAILS —
 *   admin.extensions.details. Он вызывается до $t->parse('MAIN.DETAILS')
 *   (внутри case 'details', сразу после блока зависимостей, перед parse).
 *
 *   Использование admin.extensions.tags для этой задачи требует правки
 *   ядра (перенос $t->parse('MAIN.DETAILS') за пределы case 'details') —
 *   не рекомендуется.
 *
 * Переменные хука (из scope system/admin/admin.extensions.php, case 'details'):
 *   XTemplate $t      — объект шаблона admin.extensions.tpl.
 *   string    $code   — код расширения (pl или mod).
 *   bool      $exists — существует ли setup-файл в каталоге расширения.
 *   array     $status — карта статусов (0..4):
 *                         0 — admin_code_paused         (paused)
 *                         1 — admin_code_running        (running)
 *                         2 — admin_code_partrunning    (partrunning)
 *                         3 — admin_code_notinstalled   (notinstalled)
 *                         4 — admin_code_missing        (missing)
 *   bool      $is_module — true для модуля, false для плагина.
 *
 * Присваиваемые теги:
 *   COTCP_EXT_STATUS        — локализованная строка статуса.
 *   COTCP_EXT_STATUS_CODE   — числовой код статуса (0..4).
 *
 * Логика статуса идентична вычислению $part_status в блоке DEFAULT
 * в admin.extensions.php:
 *   - нет записи в cot_core             → 3 (notinstalled)
 *   - setup-файл отсутствует ($exists)  → 4 (missing)
 *   - totalInstalled > totalActive > 0  → 2 (partrunning)
 *   - totalActive == 0 && installed > 0 → 0 (paused)
 *   - иначе                             → 1 (running)
 *
 * Используемые таблицы и поля:
 *   cot_core.ct_code        — реестр установленных расширений.
 *   cot_plugins.pl_code     — реестр частей (хуков) расширения.
 *   cot_plugins.pl_active   — признак активности части (0/1).
 *
 * Место вывода в шаблоне:
 *   themes/admin/{admintheme}/admin.extensions.tpl, внутри MAIN.DETAILS.
 *   Пример (сразу после заголовка <h2>):
 *
 *     <div class="mb-3">
 *         <span class="badge text-bg-info">
 *             {PHP.L.Status}: {COTCP_EXT_STATUS}
 *         </span>
 *     </div>
 *
 *   Или как строка list-group (перед блоком {PHP.L.Code}):
 *
 *     <div class="list-group-item">
 *         <div class="row align-items-center">
 *             <div class="col-12 col-lg-3">{PHP.L.Status}:</div>
 *             <div class="col-12 col-lg-9">
 *                 {COTCP_EXT_STATUS}
 *             </div>
 *         </div>
 *     </div>
 *
 * ВАЖНЫЕ ЗАВИСИМОСТИ:
 *   - Cot::$db->core, Cot::$db->plugins — имена таблиц Cotonti.
 *   - Cot::$db->query($sql, [$params])  — PDO-совместимый запрос ядра.
 *   - XTemplate::assign()               — подстановка тегов.
 *
 * ПРАВИЛА ИСПОЛЬЗОВАНИЯ:
 *   1. Файл вызывается автоматически ядром через хук admin.extensions.details —
 *      вручную не подключается.
 *   2. Ранний return при пустых $t/$code или отсутствии $status — обязателен.
 *   3. Теги COTCP_EXT_STATUS / COTCP_EXT_STATUS_CODE должны быть размещены
 *      в admin.extensions.tpl внутри блока MAIN.DETAILS (не в DEFAULT, не в HOOKS).
 *   4. Логику вычисления статуса НЕ менять — она продублирована из ядра
 *      (admin.extensions.php, блок DEFAULT). При обновлении ядра — сверять.
 *
 * ПРЕДУПРЕЖДЕНИЯ:
 *   - НЕ использовать admin.extensions.tags для этой задачи (см. блок
 *     «КРИТИЧЕСКИ ВАЖНО» выше) — тег не подставится в DETAILS.
 *   - Не вызывать хук до инициализации XTemplate движком (до 'rc').
 *     Все админские хуки срабатывают после — можно использовать.
 *   - При отсутствии записи в cot_core тег COTCP_EXT_STATUS всё равно
 *     присвоится (значение «notinstalled») — это корректно для карточки
 *     неустановленного расширения.
 *
 * ЧТО ЧАСТО УПУСКАЮТ:
 *   - Используют admin.extensions.tags вместо admin.extensions.details —
 *     тег не появляется в DETAILS (parse уже выполнен).
 *   - Размещают {COTCP_EXT_STATUS} вне MAIN.DETAILS.
 *   - Забывают про SUM(pl_active) — берут только COUNT(*) и получают
 *     неверный статус partrunning.
 *
 * @see XTemplate
 * @see cot_incfile()
 * @see cot_getextplugins()
 * @see system/admin/admin.extensions.php
 * @see themes/admin/cotcp/admin.extensions.tpl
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

if (empty($t) || empty($code) || !isset($status)) {
    return;
}

// 1. Есть ли расширение в cot_core (совпадает с isset($installed_vers[$code]) в DEFAULT)
$isInCore = (bool) Cot::$db->query(
    'SELECT 1 FROM ' . Cot::$db->core . ' WHERE ct_code = ?',
    [$code]
)->fetchColumn();

// 2. Всего частей / активных частей (как в DEFAULT: $totalactives / $totalinstalleds)
$row = Cot::$db->query(
    'SELECT SUM(pl_active) AS sum, COUNT(*) AS cnt FROM ' . Cot::$db->plugins . ' WHERE pl_code = ?',
    [$code]
)->fetch();

$totalActive    = (int) ($row['sum'] ?? 0);
$totalInstalled = (int) ($row['cnt'] ?? 0);

// 3. Логика идентична DEFAULT
if (!$isInCore) {
    $partStatus = 3; // notinstalled
} elseif (empty($exists)) {
    $partStatus = 4; // missing
} elseif ($totalInstalled > $totalActive && $totalActive > 0) {
    $partStatus = 2; // partrunning
} elseif ($totalActive == 0 && $totalInstalled > 0) {
    $partStatus = 0; // paused
} else {
    $partStatus = 1; // running
}

$t->assign([
    'COTCP_EXT_STATUS'      => $status[$partStatus] ?? '',
    'COTCP_EXT_STATUS_CODE' => $partStatus,
	'COTCP_ADMIN_EXTENSIONS_UNINSTALL_CONFIRM_YN' => cot_confirm_url(
		cot_absoluteUrl('admin', [
			'm' => 'extensions', 'a' => 'details',
			(!empty($is_module) ? 'mod' : 'pl') => $code,
			'b' => 'uninstall', 'x' => Cot::$sys['xk'],
		]),
		'cotcp',
		'cotcp_plug_extensions_details_confirm_delete'
	),
]);