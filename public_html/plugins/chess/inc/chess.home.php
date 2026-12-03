<?php
/**
 * File: chess.home.php
 * Path: plugins/chess/inc/chess.home.php
 * Mode "home": lobby (vs computer / PvP / open games / statistics). The lobby itself is drawn by js/chess.js.
 */
defined('COT_CODE') or die('Wrong URL.');

Cot::$out['subtitle'] = Cot::$L['chess_title'];

$cxTpl = new XTemplate(cot_tplfile(['chess', 'home'], 'plug'));
$cxTpl->assign(chess_tpl_vars('home'));

cot_display_messages($cxTpl);
$cxTpl->parse('MAIN');
// Cotonti >= 0.9.26 plugin.php reads $pluginBody and keeps its own $t; older cores read $plugin_body
$cxHtml = $cxTpl->text('MAIN');
$pluginBody  = (isset($pluginBody) ? $pluginBody : '') . $cxHtml;
$plugin_body = (isset($plugin_body) ? $plugin_body : '') . $cxHtml;
