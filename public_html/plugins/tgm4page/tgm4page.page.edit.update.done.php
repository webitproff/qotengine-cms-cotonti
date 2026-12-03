<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.edit.update.done
 * [END_COT_EXT]
 */
/**
 * tgm4page.page.edit.update.done.php - // Tag hook (we put our code on 'page.edit.update.done' in the file 
 * page/inc/page.functions.php inside cot_page_update): adding our code to the Article Update Completion Handler
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.page.edit.update.done.php
 *
 * Source: https://github.com/webitproff/telegram-page-cotonti/
 * Demo: https://abuyfile.com/
 * @package tgm4page
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */


defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('tgm4page', 'plug');

$item_id = (int)$id;
if (!$item_id) return;

$action = cot_import('telegram_action', 'P', 'ALP') ?: 'none';
if ($action === 'none') return;

$config = tgm4page_get_cfg();
$chat_id = trim($config['chat_id_edit']);
if (empty($chat_id)) return;

$page = Cot::$db->query(
    "SELECT * FROM " . Cot::$db->pages . " WHERE page_id = ? AND page_state = 0",
    [$item_id]
)->fetch();
if (!$page) return;

$prefix = Cot::$L['m2t_new_product_prefix'] ?? '🆕 Новая страница:';
$title = $page['page_title'];
$url = Cot::$cfg['mainurl'] . '/' . cot_page_url($page, [], '', false);
$text = $prefix . ' ' . $title . "\n" . $url;

$existing = Cot::$db->query(
    "SELECT message_id FROM " . Cot::$db->tgm4page . " WHERE item_id = ?",
    [$item_id]
)->fetch();

if ($action === 'new') {
    $new_message_id = tgm4page_send_message($chat_id, $text);
    if ($new_message_id) {
        if ($existing) {
            Cot::$db->update(Cot::$db->tgm4page, ['message_id' => $new_message_id], "item_id = ?", [$item_id]);
        } else {
            Cot::$db->insert(Cot::$db->tgm4page, ['item_id' => $item_id, 'message_id' => $new_message_id]);
        }
    }
} elseif ($action === 'edit' && $existing) {
    tgm4page_edit_message($chat_id, $existing['message_id'], $text);
}