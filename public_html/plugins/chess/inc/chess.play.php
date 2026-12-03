<?php
/**
 * File: chess.play.php
 * Path: plugins/chess/inc/chess.play.php
 * Mode "play": a single game (?e=chess&m=play&id=N). Only the two players may open it.
 */
defined('COT_CODE') or die('Wrong URL.');

$cxUid = (int) Cot::$usr['id'];
$cxGid = (int) cot_import('id', 'G', 'INT');

if ($cxUid > 0) {
	$cxGame = $cxGid > 0
		? Cot::$db->query('SELECT white_id, black_id FROM ' . Cot::$db_x . 'chess_games WHERE game_id = ?', [$cxGid])->fetch()
		: false;
	if (!$cxGame || chess_color($cxGame, $cxUid) === '') {
		cot_message(Cot::$L['chess_err_no_game'], 'error');
		cot_redirect(chess_url('home', [], true));
	}
}

Cot::$out['subtitle'] = Cot::$L['chess_title'] . ' #' . $cxGid;

$cxTpl = new XTemplate(cot_tplfile(['chess', 'play'], 'plug'));
$cxTpl->assign(chess_tpl_vars('play', ['gameId' => $cxGid]));
$cxTpl->assign('CX_GAME_ID', $cxGid);

cot_display_messages($cxTpl);
$cxTpl->parse('MAIN');
// Cotonti >= 0.9.26 plugin.php reads $pluginBody and keeps its own $t; older cores read $plugin_body
$cxHtml = $cxTpl->text('MAIN');
$pluginBody  = (isset($pluginBody) ? $pluginBody : '') . $cxHtml;
$plugin_body = (isset($plugin_body) ? $plugin_body : '') . $cxHtml;
