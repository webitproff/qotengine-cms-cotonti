<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.rights.tags
[END_COT_EXT]
==================== */

/**
 * ============================================================================
 * cotcp.admin.rights.tags.php — хук-файл плагина CotCP: сведения о группе
 *                                в шапке редактора прав.
 * ============================================================================
 *
 * Назначение:
 *   Присваивает в XTemplate-шаблон admin.rights.tpl набор тегов с полной
 *   информацией о редактируемой группе пользователей: имя, описание,
 *   уровень, иконка, статистика по auth-записям, число участников,
 *   последний изменявший права, служебные URL.
 *
 * Хук срабатывает в system/admin/admin.rights.php в блоке:
 *     foreach (cot_getextplugins('admin.rights.tags') as $pl) { include $pl; }
 * — ПОСЛЕ $t->assign([...]) с ADMIN_RIGHTS_FORM_URL и др.
 * — и ДО $t->parse('MAIN') / $t->parse('RIGHTS_HELP').
 *
 * Переменные хука (из scope admin.rights.php):
 *   XTemplate $t          — шаблон admin.rights.tpl.
 *   int       $g          — ID группы (cot_import('g','G','INT')).
 *   bool      $advanced   — режим advanced=1.
 *   array     $group      — строка из cot_groups (SELECT *), поля:
 *                             grp_id, grp_name, grp_title, grp_desc,
 *                             grp_skiprights, grp_level, grp_icon, grp_hidden
 *   array     $cot_groups — глобальный массив групп Cotonti.
 *
 * Присваиваемые теги:
 *   ADMIN_RIGHTS_GROUP_ID           — ID группы.
 *   ADMIN_RIGHTS_GROUP_NAME         — системное имя (grp_name).
 *   ADMIN_RIGHTS_GROUP_TITLE        — локализованное имя (grp_title).
 *   ADMIN_RIGHTS_GROUP_DESC         — описание (grp_desc).
 *   ADMIN_RIGHTS_GROUP_LEVEL        — уровень (grp_level).
 *   ADMIN_RIGHTS_GROUP_ICON         — путь к иконке (grp_icon).
 *   ADMIN_RIGHTS_GROUP_HIDDEN       — 1 / 0 (grp_hidden).
 *   ADMIN_RIGHTS_GROUP_SKIPRIGHTS   — 1 / 0 (grp_skiprights).
 *   ADMIN_RIGHTS_GROUP_AUTH_COUNT   — число auth-записей группы.
 *   ADMIN_RIGHTS_GROUP_USERS_COUNT  — число участников (groups_users).
 *   ADMIN_RIGHTS_GROUP_LAST_USER_ID — ID последнего, кто правил права.
 *   ADMIN_RIGHTS_GROUP_LAST_USER    — HTML-ссылка на него (cot_build_user).
 *   ADMIN_RIGHTS_GROUP_URL          — ссылка на профиль группы.
 *   ADMIN_RIGHTS_GROUP_EDIT_URL     — ссылка на редактирование группы.
 *   ADMIN_RIGHTS_GROUP_RIGHTS_URL   — текущая страница прав.
 *   ADMIN_RIGHTS_GROUP_IS_ADVANCED  — 1 / 0 (флаг advanced).
 *
 * Место вывода в шаблоне:
 *   themes/admin/cotcp/admin.rights.tpl, внутри MAIN сразу после
 *   {ADMIN_RIGHTS_FORM_ITEMS}:
 *
 *     <div class="d-flex align-items-center my-4">
 *         <hr class="flex-grow-1">
 *         <div class="fw-semibold text-muted text-uppercase mx-2">
 *             <i class="fa-solid fa-layer-group me-1"></i>
 *             <strong>{ADMIN_RIGHTS_GROUP_NAME}</strong>
 *         </div>
 *         <hr class="flex-grow-1">
 *     </div>
 *
 * ПРЕДУПРЕЖДЕНИЯ:
 *   - $t->assign() с массивом, не с отдельными вызовами — быстрее и чище.
 *   - Имя группы — plain-text; XTemplate вставляет как есть. Если name
 *     может содержать HTML — пропустить через htmlspecialchars().
 *   - Если $group пуст — теги получат значения по умолчанию ('' / 0),
 *     падения не будет.
 *
 * @see cot_build_user()
 * @see cot_url()
 * @see XTemplate
 * @see cot_getextplugins()
 * @see system/admin/admin.rights.php
 * @see themes/admin/cotcp/admin.rights.tpl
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

if (!is_object($t) || empty($g) || $g <= 0) {
    return;
}

// Данные группы из cot_groups (переменная $group из admin.rights.php)
$groupData = (!empty($group) && is_array($group)) ? $group : [];

// Fallback на $cot_groups
$groups = (isset($cot_groups) && is_array($cot_groups)) ? $cot_groups : [];

$groupName = '';
if (!empty($groupData['grp_name'])) {
    $groupName = $groupData['grp_name'];
} elseif (!empty($groups[$g]['name'])) {
    $groupName = $groups[$g]['name'];
}

$groupTitle = '';
if (!empty($groupData['grp_title'])) {
    $groupTitle = $groupData['grp_title'];
} elseif (!empty($groups[$g]['title'])) {
    $groupTitle = $groups[$g]['title'];
}

// Статистика по auth-записям группы
$authCount = (int) Cot::$db->query(
    'SELECT COUNT(*) FROM ' . Cot::$db->auth . ' WHERE auth_groupid = ?',
    $g
)->fetchColumn();

// Последний, кто менял права
$lastUser = Cot::$db->query(
    'SELECT auth_setbyuserid FROM ' . Cot::$db->auth .
    ' WHERE auth_groupid = ? AND auth_setbyuserid > 0 ' .
    ' ORDER BY auth_setbyuserid DESC LIMIT 1',
    $g
)->fetch();
$lastUserId   = !empty($lastUser['auth_setbyuserid']) ? (int) $lastUser['auth_setbyuserid'] : 0;
$lastUserName = '';
if ($lastUserId > 0) {
    $lastUserName = (string) Cot::$db->query(
        'SELECT user_name FROM ' . Cot::$db->users . ' WHERE user_id = ?',
        $lastUserId
    )->fetchColumn();
}
$lastUserHtml = $lastUserId > 0
    ? cot_build_user($lastUserId, $lastUserName)
    : '';

// Участников в группе
$usersCount = (int) Cot::$db->query(
    'SELECT COUNT(*) FROM ' . Cot::$db->groups_users . ' WHERE gru_groupid = ?',
    $g
)->fetchColumn();

$t->assign([
    'ADMIN_RIGHTS_GROUP_ID'             => (int) $g,
    'ADMIN_RIGHTS_GROUP_NAME'           => $groupName,
    'ADMIN_RIGHTS_GROUP_TITLE'          => $groupTitle,
    'ADMIN_RIGHTS_GROUP_DESC'           => !empty($groupData['grp_desc']) ? $groupData['grp_desc'] : '',
    'ADMIN_RIGHTS_GROUP_LEVEL'          => !empty($groupData['grp_level']) ? (int) $groupData['grp_level'] : 0,
    'ADMIN_RIGHTS_GROUP_ICON'           => !empty($groupData['grp_icon']) ? $groupData['grp_icon'] : '',
    'ADMIN_RIGHTS_GROUP_HIDDEN'         => !empty($groupData['grp_hidden']) ? 1 : 0,
    'ADMIN_RIGHTS_GROUP_SKIPRIGHTS'     => !empty($groupData['grp_skiprights']) ? (int) $groupData['grp_skiprights'] : 0,
    'ADMIN_RIGHTS_GROUP_AUTH_COUNT'     => $authCount,
    'ADMIN_RIGHTS_GROUP_USERS_COUNT'    => $usersCount,
    'ADMIN_RIGHTS_GROUP_LAST_USER_ID'   => $lastUserId,
    'ADMIN_RIGHTS_GROUP_LAST_USER'      => $lastUserHtml,
    'ADMIN_RIGHTS_GROUP_URL'            => cot_url('users', 'gm=' . (int) $g),
    'ADMIN_RIGHTS_GROUP_EDIT_URL'       => cot_url('admin', 'm=users&n=edit&g=' . (int) $g),
    'ADMIN_RIGHTS_GROUP_RIGHTS_URL'     => cot_url('admin', 'm=rights&g=' . (int) $g),
    'ADMIN_RIGHTS_GROUP_IS_ADVANCED'    => !empty($advanced) ? 1 : 0,
]);