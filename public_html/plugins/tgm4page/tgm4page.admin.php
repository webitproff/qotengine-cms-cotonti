<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=tools
 * [END_COT_EXT]
 */
 
/**
 * tgm4page.admin.php - Configuration Settings Plugin tgm4page and save to `cot_tgm4page_cfg`
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.admin.php
 *
 * Source: https://github.com/webitproff/telegram-page-cotonti/
 * Demo: https://abuyfile.com/
 *
 * @package tgm4page
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('tgm4page', 'plug');
require_once cot_langfile('tgm4page', 'plug');

$action = cot_import('action', 'P', 'ALP');

if ($action === 'save') {
    $chat_id_page = cot_import('chat_id_page', 'P', 'TXT');
    $chat_id_edit   = cot_import('chat_id_edit', 'P', 'TXT');
    $bot_token      = cot_import('bot_token', 'P', 'TXT');

    $db->update($db_x . 'tgm4page_cfg', [
        'chat_id_page' => $chat_id_page,
        'chat_id_edit'   => $chat_id_edit,
        'bot_token'      => $bot_token,
    ], 'cfg_id = 1');

    cot_message(Cot::$L['tgm4page_save_success']);
    cot_redirect(cot_url('admin', 'm=other&p=tgm4page', '', true));
    exit;
}

$config = $db->query("SELECT * FROM {$db_x}tgm4page_cfg WHERE cfg_id = 1")->fetch();

$t = new XTemplate(cot_tplfile('tgm4page.admin', 'plug'));
cot_display_messages($t);

$t->assign([
    'FORM_ACTION'    => cot_url('admin', 'm=other&p=tgm4page', '', true),
    'CHAT_ID_MARKET' => htmlspecialchars($config['chat_id_page'] ?? ''),
    'CHAT_ID_EDIT'   => htmlspecialchars($config['chat_id_edit'] ?? ''),
    'BOT_TOKEN'      => htmlspecialchars($config['bot_token'] ?? ''),
]);

$t->parse('MAIN');
$pluginBody = $t->text('MAIN');