<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=footer.tags
Order=50
[END_COT_EXT]
==================== */

/**
 * File: messenger.footer.php
 * Path: plugins/messenger/messenger.footer.php
 * Loads the browser code on every full page: popups, counters, sounds, the "write" button on profiles.
 * Also outputs the HTML templates of the interface (tpl/messenger.widget.tpl): the script clones them instead of building markup itself.
 * The code is appended to {FOOTER_RC}, so the theme footer must output it (standard Cotonti themes do).
 */
defined('COT_CODE') or die('Wrong URL.');

// E-mail notifications about unread messages (v1.3.0; with active crontools msgr_notify_tick() does nothing, see v1.4.0). There is no cron in Cotonti, so any page view of any visitor (guests included)
// may start a run; it is cheap when nothing is due (one UPDATE on one row) and the work itself is done after the page was delivered.
if (!empty(Cot::$cfg['plugin']['messenger']['mail_admin']) || !empty(Cot::$cfg['plugin']['messenger']['mail_users'])) {
	require_once cot_incfile('messenger', 'plug', 'notify');
	msgr_notify_tick();
}

if (Cot::$usr['id'] > 0 && !defined('COT_ADMIN') && cot_auth('plug', 'messenger', 'R')) {
	require_once cot_incfile('messenger', 'plug');
	msgr_lang_load();

	$msgrExtra = Cot::$sys['msgr_app'] ?? ['page' => 'widget'];
	if (!empty(Cot::$sys['msgr_profile'])) {
		$msgrExtra['profile'] = Cot::$sys['msgr_profile'];
	}
	$msgrJson = json_encode(
		msgr_boot((int) Cot::$usr['id'], $msgrExtra),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
	);
	Cot::$out['footer_rc'] = (isset(Cot::$out['footer_rc']) ? Cot::$out['footer_rc'] : '')
		. '<script>window.MSGR_BOOT=' . $msgrJson . ';</script>' . "\n"
		. msgr_widget_html()
		. '<script src="' . Cot::$cfg['plugins_dir'] . '/messenger/js/messenger.js?v=' . MSGR_VERSION . '"></script>' . "\n";
	unset($msgrExtra, $msgrJson);
}
