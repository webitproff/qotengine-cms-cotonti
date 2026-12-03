<?php
/**
 * Filename: usercategories.ru.lang.php
 * User Categories plugin for Cotonti 0.9.26, PHP 8.4+
 * Version: 3.6.27
 * Date: Jan 30th, 2026
 * Adaptation: webitproff, 2026 | https://github.com/webitproff 
 * @package usercategories
 * @author CMSWorks Team
 * @copyright Copyright (c) CMSWorks.ru, littledev.ru, Cotonti Team
 * @license BSD
 */
 
defined('COT_CODE') or die('Wrong URL.');

$L['usercategories_admin_config_groupid'] = 'Группа';
$L['usercategories_admin_config_limit1'] = 'Лимит по-умолчанию';
$L['usercategories_admin_config_limit2'] = 'Лимит для PRO';

$L['usercategories_error_catslimit'] = 'Вы можете выбрать не более {$limit} специализаций';


$L['usercategories_tree_title'] = 'Категории пользователей';
$L['usercategories_specializations'] = 'Специализации';

// usercategories.ru.lang.php
// usercategories structure localization заголовок и описание, язык - русский
if (isset($structure['usercategories']['site-administration']) && is_array($structure['usercategories']['site-administration'])) {
    $structure['usercategories']['site-administration']['title'] = 'Администрирование сайтов';
	$structure['usercategories']['site-administration']['desc'] = 'Управление, обслуживание и поддержка веб-сайтов на разовой, периодической или постоянной основе';
}
if (isset($structure['usercategories']['websites']) && is_array($structure['usercategories']['websites'])) {
    $structure['usercategories']['websites']['title'] = 'Веб-сайты';
	$structure['usercategories']['websites']['desc'] = 'Создание и разработка интернет-проектов, Сайты «под ключ», перенос сайтов, Веб-программирование, HTML-верстка, Интернет-магазины';
}
