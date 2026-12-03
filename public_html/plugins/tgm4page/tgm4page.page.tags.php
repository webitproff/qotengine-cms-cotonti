<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.tags
 * Tags=page.tpl:{TGM4PAGE_DISCUSSION}
 * [END_COT_EXT]
 */
/**
 * tgm4page.page.tags.php - // Tag hook (we put our code on 'page.tags' in the file 
 * page/inc/page.main.php): generates a discussion widget on the Article page
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.page.tags.php
 *
 * Source: https://github.com/webitproff/telegram-page-cotonti/
 * Demo: https://abuyfile.com/ru/page/cotonti 
 *
 * @package tgm4page
 * @version 4.1.3
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */


/* 
	
<!-- пример вставки в шаблон страницы статьи -->

<!-- IF {PHP|cot_plugin_active('tgm4page')} AND {PHP.chat_id} -->
<div class="mb-3">
	<div class="card mb-4">
		<div class="card-header">
			<h4 class="h5 mb-0">{PHP.L.m2t_discussion_title}</h4>
		</div>
		<div class="card-body p-0">
			{TGM4PAGE_DISCUSSION}
		</div>
	</div>
</div>
<!-- ENDIF -->

 */


defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('tgm4page', 'plug');
if (empty($pag['page_id'])) return;

$item_id = (int)$pag['page_id'];
$row = Cot::$db->query(
    "SELECT message_id FROM " . Cot::$db->tgm4page . " WHERE item_id = ?",
    [$item_id]
)->fetch();
if (!$row) return;

$message_id = (int)$row['message_id'];
$config = tgm4page_get_cfg();
$chat_id = trim($config['chat_id_page']);
if (empty($chat_id)) return;

$widget = '<script async src="https://telegram.org/js/telegram-widget.js?22" '
        . 'data-telegram-discussion="' . htmlspecialchars($chat_id . '/' . $message_id) . '" '
        . 'data-comments-limit="5">'
        . '</script>';

$t->assign('TGM4PAGE_DISCUSSION', $widget);