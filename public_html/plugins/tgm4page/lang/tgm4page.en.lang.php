<?php
/**
 * tgm4page.en.lang.php - English language File
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.en.lang.php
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


$L['info_name'] = 'Telegram & Pages';
$L['info_desc'] = 'Post to Telegram channel when adding/editing pages, official discussion widget';
$L['info_notes'] = 'Requires PHP cURL. Configure settings in admin: admin.php?m=other&p=tgm4page';

$L['tgm4page_title'] = $L['info_name'];
$L['tgm4page_desc']  = $L['info_desc'];

$L['m2t_discussion_title'] = 'Page Discussion in Telegram';
$L['m2t_no_messages'] = 'No messages yet.';
$L['m2t_edit_action_label'] = 'Telegram post action:';
$L['m2t_action_none'] = 'Do nothing';
$L['m2t_action_new'] = 'Publish as new';
$L['m2t_action_edit'] = 'Update existing';
$L['m2t_new_product_prefix'] = '🆕 New page:';

$L['tgm4page_admin_title'] = 'Settings';
$L['tgm4page_chat_id_page'] = 'Channel username (without @, for widget)';
$L['tgm4page_chat_id_edit'] = '@Channel username (for sending messages)';
$L['tgm4page_bot_token'] = 'Bot token';
$L['tgm4page_save_success'] = 'Settings saved';