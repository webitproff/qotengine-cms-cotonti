<?php
declare(strict_types=1);
/* ====================
[BEGIN_COT_EXT]
Hooks=usertags.main
[END_COT_EXT]
==================== */

/**
 * User Auth Vision — login-as tags in user data.
 *
 * Hook: `usertags.main`.
 *
 * Called from `cot_generate_usertags()` in `system/functions.php`.
 * Same conditions as `usersauth.users.loop.php` and
 * `usersauth.users.details.tags.php`: viewer must be allowed, target must
 * not be the viewer's own account, user ID must be valid.
 *
 * @package usersauth
 * @version 2.2.1
 * @author  webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('usersauth', 'plug');
require_once cot_langfile('usersauth', 'plug');

if (!usersauth_isAllowed()) {
    return;
}

$targetId = (int) ($user_data['user_id'] ?? 0);

if ($targetId < 1 || $targetId === (int) (Cot::$usr['id'] ?? 0)) {
    return;
}

$url  = usersauth_publicUrl($targetId);
$name = (string) ($user_data['user_name'] ?? '');
$safe = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

$shortText = (string) $L['usersauth_login_as_short'] . ' «' . $safe . '»';
$fullTitle = str_replace('{NAME}', $safe, $L['usersauth_login_as']);

$temp_array['USERSAUTH_URL']  = $url;
$temp_array['USERSAUTH_LINK'] = cot_rc_link(
    $url,
    $shortText,
    [
        'class'  => 'btn btn-sm btn-outline-danger usersauth-login-as',
        'title'  => $fullTitle,
        'target' => '_blank',
        'rel'    => 'noopener noreferrer',
    ]
);
$temp_array['USERSAUTH_ICON'] = cot_rc_link(
    $url,
    '<i class="fa-solid fa-right-to-bracket"></i>',
    [
        'class'  => 'btn btn-sm btn-danger',
        'title'  => $fullTitle,
        'target' => '_blank',
        'rel'    => 'noopener noreferrer',
    ]
);