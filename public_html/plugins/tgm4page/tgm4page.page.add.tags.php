<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=page.add.tags
 * Tags=page.add.tpl:{TGM4PAGE_ADD_ACTION}
 * [END_COT_EXT]
 */

/**
 * tgm4page.page.add.tags.php - // Tag hook (we put our code on 'page.add.tags' in the file page.add.php ): adds radio buttons to the add page form
 *
 * tgm4page plugin for CMF Cotonti (latest for today), PHP 8.4+, MySQL 8.0+
 * Date: Jun 2Th, 2026
 * Filename: tgm4page.page.add.tags.php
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
	
<!-- пример вставки в шаблон страницы с формой создания новой статьи -->

<!-- IF {PHP|cot_plugin_active('tgm4page')} -->
<!-- IF {PHP|cot_auth('plug', 'tgm4page', 'W')} -->
<div class="col-12">
	{TGM4PAGE_ADD_ACTION}
</div>
<!-- ENDIF -->
<!-- ENDIF -->

 */



defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('tgm4page', 'plug');

// $current = cot_import('telegram_action', 'P', 'ALP') ?: 'new';
// состояние кнопки по умолчанию для новой страницы
$current = cot_import('telegram_action', 'P', 'ALP') ?: 'none';
$options = [
    'none' => Cot::$L['m2t_action_none'],
    'new'  => Cot::$L['m2t_action_new'],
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

$t->assign('TGM4PAGE_ADD_ACTION', $html);