<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.edit.tags
 * Tags=page.edit.tpl:{TGM4PAGE_EDIT_ACTION}
 * [END_COT_EXT]
 */
/**
 * tgm4page.page.edit.tags.php - // Tag hook (we put our code on 'page.edit.tags' in the file 
 * page.edit.php ): adding our code to the Article Edit Tamplate, adds radio buttons to the editing Article page form
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.page.edit.tags.php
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
 
/* 
	
<!-- пример вставки в шаблон страницы с формой редактирования статьи -->

<!-- IF {PHP|cot_plugin_active('tgm4page')} -->
<!-- IF {PHP|cot_auth('plug', 'tgm4page', 'W')} -->
<div class="col-12">
	{TGM4PAGE_EDIT_ACTION}
</div>
<!-- ENDIF -->
<!-- ENDIF -->

 */ 
 


defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('tgm4page', 'plug');

$item_id = (int)$id;
if (!$item_id) return;

$current = cot_import('telegram_action', 'P', 'ALP') ?: 'none';

$options = [
    'none' => Cot::$L['m2t_action_none'],
    'new'  => Cot::$L['m2t_action_new'],
    'edit' => Cot::$L['m2t_action_edit'],
];

$radios = '';
foreach ($options as $val => $label) {
    $checked = ($val === $current) ? ' checked' : '';
    $radios .= '<label style="margin-right: 15px;"><input type="radio" name="telegram_action" value="' . $val . '"' . $checked . '> ' . htmlspecialchars($label) . '</label>';
}

$html = '<div class="form-group">';
$html .= '<label>' . Cot::$L['m2t_edit_action_label'] . '</label><br>';
$html .= $radios;
$html .= '</div>';

$t->assign('TGM4PAGE_EDIT_ACTION', $html);