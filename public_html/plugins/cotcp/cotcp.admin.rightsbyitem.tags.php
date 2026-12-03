<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=admin.rightsbyitem.tags
[END_COT_EXT]
==================== */

/**
 * ============================================================================
 * cotcp.admin.rightsbyitem.tags.php — хук CotCP: сведения об объекте
 *                                       в редакторе прав по объекту.
 * ============================================================================
 *
 * Хук срабатывает в system/admin/admin.rightsbyitem.php в блоке:
 *     foreach (cot_getextplugins('admin.rightsbyitem.tags') as $pl) { include $pl; }
 * — ПОСЛЕ $t->assign([...]) с ADMIN_RIGHTSBYITEM_* и cot_display_messages(),
 * — ДО $t->parse('MAIN') / $t->parse('RIGHTSBYITEM_HELP').
 *
 * Переменные хука (из scope admin.rightsbyitem.php):
 *   XTemplate $t          — шаблон admin.rightsbyitem.tpl.
 *   string    $ic         — auth_code (admin|message|structure|plug|<модуль>).
 *   string    $io         — auth_option ('a' либо код категории).
 *   bool      $advanced   — режим advanced=1.
 *   string    $title      — заголовок, уже собранный PHP.
 *
 * Глобалы (доступны): $cot_modules, $cot_plugins_enabled, $cot_groups,
 *                     Cot::$structure, Cot::$db, Cot::$L.
 *
 * Присваиваемые теги:
 *   ADMIN_RIGHTSBYITEM_OBJECT_CODE          — $ic
 *   ADMIN_RIGHTSBYITEM_OBJECT_OPTION        — $io
 *   ADMIN_RIGHTSBYITEM_OBJECT_TYPE          — core|module|plugin|structure
 *   ADMIN_RIGHTSBYITEM_OBJECT_TYPE_LABEL    — Core|Module|Plugin|Structure
 *   ADMIN_RIGHTSBYITEM_OBJECT_IS_AREA       — 1 если io='a', иначе 0
 *   ADMIN_RIGHTSBYITEM_OBJECT_TITLE         — локализованное имя
 *   ADMIN_RIGHTSBYITEM_OBJECT_CAPTION       — системное/полное имя (для module/plugin)
 *   ADMIN_RIGHTSBYITEM_OBJECT_DESC          — описание (для категории)
 *   ADMIN_RIGHTSBYITEM_OBJECT_ALIAS         — alias (для категории)
 *   ADMIN_RIGHTSBYITEM_OBJECT_TPATH         — tpath (для категории)
 *   ADMIN_RIGHTSBYITEM_OBJECT_PARENT        — path (для категории)
 *   ADMIN_RIGHTSBYITEM_OBJECT_ICON          — URL иконки (или '')
 *   ADMIN_RIGHTSBYITEM_OBJECT_EDIT_URL      — ссылка на редактирование объекта
 *
 *   ADMIN_RIGHTSBYITEM_GROUPS_TOTAL         — групп с записью (skiprights=0)
 *   ADMIN_RIGHTSBYITEM_GROUPS_WITH_R        — групп с правом R
 *   ADMIN_RIGHTSBYITEM_GROUPS_WITH_W        — групп с правом W
 *   ADMIN_RIGHTSBYITEM_GROUPS_WITH_A        — групп с правом A
 *   ADMIN_RIGHTSBYITEM_GROUPS_LOCKED        — групп с зафиксированным A
 *   ADMIN_RIGHTSBYITEM_LAST_USER_ID         — ID последнего изменившего
 *   ADMIN_RIGHTSBYITEM_LAST_USER            — HTML-ссылка на него
 *
 *   ADMIN_RIGHTSBYITEM_IS_ADVANCED          — 1 если advanced=1
 *
 * Все проверки через !empty()/is_array — падений при отсутствии данных нет.
 *
 * @see cot_get_extensionparams()
 * @see cot_build_user()
 * @see cot_url()
 * @see system/admin/admin.rightsbyitem.php
 * @see themes/admin/cotcp/admin.rightsbyitem.tpl
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('cotcp', 'plug');

if (!is_object($t) || empty($ic)) {
    return;
}

$objectType      = 'module';
$objectTypeLabel = 'Module';
$objectTitle     = $ic;
$objectCaption   = '';
$objectDesc      = '';
$objectAlias     = '';
$objectTpath     = '';
$objectParent    = '';
$objectIcon      = '';
$objectEditUrl   = '';
$isArea          = ($io === 'a');

// ---- Определение типа и метаданных объекта ----
if (in_array($ic, ['admin', 'message', 'structure'], true)) {
    $objectType      = 'core';
    $objectTypeLabel = 'Core';
    if ($ic === 'admin') {
        $objectTitle   = Cot::$L['Administration'];
        $objectEditUrl = cot_url('admin');
    } elseif ($ic === 'message') {
        $objectTitle   = Cot::$L['Messages'];
        $objectEditUrl = cot_url('message');
    } else { // structure
        $objectTitle   = Cot::$L['Structure'];
        $objectEditUrl = cot_url('admin', 'm=structure');
    }

} elseif ($ic === 'plug') {
    $objectType      = 'plugin';
    $objectTypeLabel = 'Plugin';

    $objectTitle = (!empty($cot_plugins_enabled[$io]['title']))
        ? $cot_plugins_enabled[$io]['title'] : $io;

    $extParams = cot_get_extensionparams($io, false);
    if (!empty($extParams['icon'])) {
        $objectIcon = $extParams['icon'];
    }
    if (!empty($extParams['name'])) {
        $objectCaption = $extParams['name'];
    }
    $objectEditUrl = cot_url('admin', 'm=extensions&a=details&pl=' . $io);

} else {
    // Модуль или его категория
    $objectTitle = (!empty($cot_modules[$ic]['title']))
        ? $cot_modules[$ic]['title'] : $ic;

    if (!empty($cot_modules[$ic]['name'])) {
        $objectCaption = $cot_modules[$ic]['name'];
    }

    $extParams = cot_get_extensionparams($ic, true);
    if (!empty($extParams['icon'])) {
        $objectIcon = $extParams['icon'];
    }

    if ($io === 'a') {
        $objectEditUrl = cot_url('admin', 'm=extensions&a=details&mod=' . $ic);
    } else {
        $objectType      = 'structure';
        $objectTypeLabel = 'Structure';
        $objectEditUrl   = cot_url('admin', 'm=structure&n=' . $ic . '&al=' . $io);

        $catData = Cot::$structure[$ic][$io] ?? [];
        if (!empty($catData['title'])) {
            $objectTitle = $catData['title'];
        } elseif (empty($objectTitle) || $objectTitle === $ic) {
            $objectTitle = $io;
        }
        if (!empty($catData['desc']))  { $objectDesc   = $catData['desc']; }
        if (!empty($catData['alias'])) { $objectAlias  = $catData['alias']; }
        if (!empty($catData['tpath'])) { $objectTpath  = $catData['tpath']; }
        if (!empty($catData['path']))  { $objectParent = $catData['path']; }
        if (!empty($catData['icon']))  { $objectIcon   = $catData['icon']; }
    }
}

// ---- Статистика по группам ----
$stats = Cot::$db->query(
    'SELECT '
    . 'COUNT(*) AS total, '
    . 'SUM(CASE WHEN (a.auth_rights & 1) = 1 THEN 1 ELSE 0 END) AS with_r, '
    . 'SUM(CASE WHEN (a.auth_rights & 2) = 2 THEN 1 ELSE 0 END) AS with_w, '
    . 'SUM(CASE WHEN (a.auth_rights & 128) = 128 THEN 1 ELSE 0 END) AS with_a, '
    . 'SUM(CASE WHEN (a.auth_rights_lock & 128) = 128 THEN 1 ELSE 0 END) AS locked '
    . 'FROM ' . Cot::$db->auth . ' AS a '
    . 'LEFT JOIN ' . Cot::$db->groups . ' AS g ON g.grp_id = a.auth_groupid '
    . 'WHERE a.auth_code = ? AND a.auth_option = ? AND g.grp_skiprights = 0',
    [$ic, $io]
)->fetch();

$totalGroups  = !empty($stats['total'])   ? (int) $stats['total']   : 0;
$groupsWithR  = !empty($stats['with_r'])  ? (int) $stats['with_r']  : 0;
$groupsWithW  = !empty($stats['with_w'])  ? (int) $stats['with_w']  : 0;
$groupsWithA  = !empty($stats['with_a'])  ? (int) $stats['with_a']  : 0;
$groupsLocked = !empty($stats['locked'])  ? (int) $stats['locked']  : 0;

// ---- Последний изменивший ----
$lastRow = Cot::$db->query(
    'SELECT a.auth_setbyuserid, u.user_name '
    . 'FROM ' . Cot::$db->auth . ' AS a '
    . 'LEFT JOIN ' . Cot::$db->users . ' AS u ON u.user_id = a.auth_setbyuserid '
    . 'WHERE a.auth_code = ? AND a.auth_option = ? AND a.auth_setbyuserid > 0 '
    . 'ORDER BY a.auth_setbyuserid DESC LIMIT 1',
    [$ic, $io]
)->fetch();

$lastUserId   = !empty($lastRow['auth_setbyuserid']) ? (int) $lastRow['auth_setbyuserid'] : 0;
$lastUserName = !empty($lastRow['user_name']) ? (string) $lastRow['user_name'] : '';
$lastUserHtml = $lastUserId > 0 ? cot_build_user($lastUserId, $lastUserName) : '';

// ---- Нормализация иконки: cot_get_extensionparams может вернуть массив ----
if (is_array($objectIcon)) {
    $objectIcon = (!empty($objectIcon[0]) && is_string($objectIcon[0]))
        ? $objectIcon[0] : '';
}
$objectIcon = (string) $objectIcon;

// ---- Извлечение чистого URL иконки ----
// ---- Извлечение чистого URL иконки ----
$objectIconUrl = '';
if ($objectIcon !== '') {
    if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $objectIcon, $iconMatch)) {
        $objectIconUrl = $iconMatch[1];
    } else {
        $objectIconUrl = $objectIcon;
    }
}
// ---- Assign ----
$t->assign([
    'ADMIN_RIGHTSBYITEM_OBJECT_CODE'       => $ic,
    'ADMIN_RIGHTSBYITEM_OBJECT_OPTION'     => $io,
    'ADMIN_RIGHTSBYITEM_OBJECT_TYPE'       => $objectType,
    'ADMIN_RIGHTSBYITEM_OBJECT_TYPE_LABEL' => $objectTypeLabel,
    'ADMIN_RIGHTSBYITEM_OBJECT_IS_AREA'    => $isArea ? 1 : 0,
    'ADMIN_RIGHTSBYITEM_OBJECT_TITLE'      => $objectTitle,
    'ADMIN_RIGHTSBYITEM_OBJECT_CAPTION'    => $objectCaption,
    'ADMIN_RIGHTSBYITEM_OBJECT_DESC'       => $objectDesc,
    'ADMIN_RIGHTSBYITEM_OBJECT_ALIAS'      => $objectAlias,
    'ADMIN_RIGHTSBYITEM_OBJECT_TPATH'      => $objectTpath,
    'ADMIN_RIGHTSBYITEM_OBJECT_PARENT'     => $objectParent,
    'ADMIN_RIGHTSBYITEM_OBJECT_ICON'       => $objectIcon,
    'ADMIN_RIGHTSBYITEM_OBJECT_EDIT_URL'   => $objectEditUrl,

    'ADMIN_RIGHTSBYITEM_GROUPS_TOTAL'      => $totalGroups,
    'ADMIN_RIGHTSBYITEM_GROUPS_WITH_R'     => $groupsWithR,
    'ADMIN_RIGHTSBYITEM_GROUPS_WITH_W'     => $groupsWithW,
    'ADMIN_RIGHTSBYITEM_GROUPS_WITH_A'     => $groupsWithA,
    'ADMIN_RIGHTSBYITEM_GROUPS_LOCKED'     => $groupsLocked,

    'ADMIN_RIGHTSBYITEM_LAST_USER_ID'      => $lastUserId,
    'ADMIN_RIGHTSBYITEM_LAST_USER'         => $lastUserHtml,
    'ADMIN_RIGHTSBYITEM_IS_ADVANCED'       => !empty($advanced) ? 1 : 0,
    'ADMIN_RIGHTSBYITEM_OBJECT_ICON_URL'   => $objectIconUrl,
]);