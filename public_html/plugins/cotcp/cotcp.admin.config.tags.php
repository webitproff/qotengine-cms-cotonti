<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.config.tags
[END_COT_EXT]
==================== */

/**
 * File: plugins/cotcp/cotcp.admin.config.tags.php
 *
 * Хук admin.config.tags. Срабатывает в system/admin/admin.config.php
 * перед финальным $t->parse('MAIN'):
 *
 *     foreach (cot_getextplugins('admin.config.tags') as $pl) {
 *         include $pl;
 *     }
 *
 *     $t->parse('MAIN');
 *     $adminMain = $t->text('MAIN');
 *
 * На этот момент в области видимости есть:
 *   $o      — 'core' | 'module' | 'plug' (владелец настроек)
 *   $p      — код раздела / расширения
 *   $n      — режим (edit / default)
 *   $t      — XTemplate страницы admin.config
 *
 * Задача хука:
 *   1) назначить COTCP_ADMIN_CONFIG_FOOTNOTE (примечание под формой);
 *   2) если текущий раздел конфига принадлежит модулю или плагину —
 *      назначить URL:
 *        COTCP_ADMIN_CONFIG_EXTENSIONS_DETAILS_URL — на страницу деталей
 *            расширения в админке (m=extensions&a=details&mod|pl=<code>);
 *        COTCP_ADMIN_CONFIG_EXTENSIONS_ADMIN_URL   — на админ-часть
 *            расширения, если она у него есть (хук admin или tools).
 *            Если админки нет — пустая строка, кнопка в шаблоне
 *            не выводится (обёрнута в <!-- IF ... -->).
 */
use cot\extensions\ExtensionsDictionary;
use cot\extensions\ExtensionsService;

defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('cotcp', 'plug');

// Страховка от прямого вызова файла вне контекста хука.
if (empty($t)) {
    return;
}

$extensionsService = ExtensionsService::getInstance();

// Примечание под формой (языковой ключ cotcp).
$t->assign(
    'COTCP_ADMIN_CONFIG_FOOTNOTE',
    Cot::$L['cotcp_plug_admin_config_footnote'] ?? ''
);

// Нас интересуют только конфиги расширений. Для $o === 'core'
// кнопки «Детали» и «Админка» смысла не имеют — выходим.
if ($o !== 'module' && $o !== 'plug') {
    return;
}

// ВАЖНО: cot_get_extensionparams() вторым параметром принимает
// boolean $is_module, а не строку 'mod'/'pl'. Раньше здесь
// передавалось $plmod ('mod' или 'pl') — оба значения truthy,
// поэтому для плагинов информация ошибочно читалась как для модуля.
// Исправлено на явный boolean.
$isModule = ($o === 'module');

// Параметр, который понимает cot_url() для страницы деталей расширения:
//   mod=<code>  для модуля,
//   pl=<code>   для плагина.
$plmod = $isModule ? 'mod' : 'pl';

// Тип расширения для ExtensionsService::getAdminPageUrl().
$extensionType = $isModule
    ? ExtensionsDictionary::TYPE_MODULE
    : ExtensionsDictionary::TYPE_PLUGIN;

// URL страницы деталей расширения в админке.
$detailsUrl = cot_url('admin', [
    'm'    => 'extensions',
    'a'    => 'details',
    $plmod => $p,
]);

// URL админ-части расширения, если она есть. getAdminPageUrl()
// сам проверяет:
//   - для модуля  — наличие хендлера с Hooks=admin;
//   - для плагина — наличие хендлера с Hooks=admin или Hooks=tools;
//   - наличие контроллера admin/IndexController (совр. роутер).
// Если ничего не найдено — возвращается null, и мы подставим ''.
$adminUrl = $extensionsService->getAdminPageUrl($p, $extensionType);

$t->assign([
    'COTCP_ADMIN_CONFIG_EXTENSIONS_DETAILS_URL' => $detailsUrl,
    'COTCP_ADMIN_CONFIG_EXTENSIONS_ADMIN_URL'   => $adminUrl ?? '',
]);
