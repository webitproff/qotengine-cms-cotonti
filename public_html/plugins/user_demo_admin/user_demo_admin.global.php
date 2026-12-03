<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=global
[END_COT_EXT]
==================== */

/**
 * Защита режима демонстрации для Demo Admin:
 * 1) Блокирует любые попытки записи (POST, кроме login/logout)
 * 2) Блокирует опасные действия, переданные через GET-параметры
 * 3) Запрещает доступ к странице управления плагином
 *
 * Path: plugins/user_demo_admin/user_demo_admin.global.php
 *
 * @package user_demo_admin
 * @version 5.1.2
 * @author webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('user_demo_admin', 'plug', 'functions');

if (empty(Cot::$usr['id'])) {
    return;
}

if (!cot_user_demo_admin_is_demo_user()) {
    return;
}

$a = cot_import('a', 'G', 'ALP');
$m = cot_import('m', 'G', 'ALP');
$p = cot_import('p', 'G', 'ALP');

// Разрешаем POST только для входа и выхода
$isLoginLogout = ($_SERVER['REQUEST_METHOD'] === 'POST' && ($m === 'login' || $a === 'logout'));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLoginLogout) {
    cot_message(Cot::$L['user_demo_admin_demo_mode_warning'] ?? 'Demo mode: Write operations are prohibited.', 'warning');
    $referer = $_SERVER['HTTP_REFERER'] ?? '';
    if ($referer && cot_url_check($referer)) {
        cot_redirect($referer);
    } else {
        cot_redirect(cot_demo_admin_get_current_url_without_dangerous_params());
    }
    exit;
}

// Проверяем HTTP-метод: разрешены только GET, POST
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST'], true)) {
    cot_message(Cot::$L['user_demo_admin_demo_mode_forbidden'] ?? 'Demo mode: Write operations are prohibited.', 'warning');
    cot_redirect(cot_demo_admin_get_current_url_without_dangerous_params());
    exit;
}

// Получаем списки из функций
$dangerousActions = cot_user_demo_admin_get_dangerous_actions();
$actionParams = cot_user_demo_admin_get_action_params();

// Блокируем опасные действия в GET-параметрах
foreach ($actionParams as $param) {
    $val = cot_import($param, 'G', 'ALP');
    if ($val && in_array($val, $dangerousActions, true)) {
        cot_message(Cot::$L['user_demo_admin_demo_mode_forbidden'] ?? 'Demo mode: Write operations are prohibited.', 'warning');
        cot_redirect(cot_demo_admin_get_current_url_without_dangerous_params());
        exit;
    }
}

// Блокируем доступ к управлению самим плагином
if ($m === 'other' && $p === 'user_demo_admin') {
    cot_message(Cot::$L['user_demo_admin_demo_mode_forbidden'] ?? 'Demo mode: Write operations are prohibited.', 'warning');
    cot_redirect(cot_demo_admin_get_current_url_without_dangerous_params());
    exit;
}