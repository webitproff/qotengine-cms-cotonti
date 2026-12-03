<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=users.auth.tags
Tags=login.tpl:{USERS_AUTH_VERIFYIMG},{USERS_AUTH_VERIFYINPUT}
[END_COT_EXT]
==================== */

/**
 * mCAPTCHA registration tags
 *
 * @package MathCaptcha
 * @copyright (c) Cotonti Team
 * @license https://github.com/Cotonti/Cotonti/blob/master/License.txt
 */

defined('COT_CODE') or die('Wrong URL');

if ($cfg['captchamain'] == 'mcaptcha')
{
	$t->assign(array(
		'USERS_AUTH_VERIFYIMG' => cot_captcha_generate(),
		'USERS_AUTH_VERIFYINPUT' => cot_inputbox('text', 'rverify', '', 'size="10" maxlength="20"'),
	));
}
