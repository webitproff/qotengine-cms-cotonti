<?php
/**
 * Filename: usercategories.en.lang.php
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

$L['usercategories_admin_config_groupid'] = 'Group';
$L['usercategories_admin_config_limit1'] = 'Default limit';
$L['usercategories_admin_config_limit2'] = 'Limit for PRO';

$L['usercategories_error_catslimit'] = 'You can select up to {$limit} specializations';

$L['usercategories_tree_title'] = 'User Categories';
$L['usercategories_specializations'] = 'specializations';


// usercategories.en.lang.php
// usercategories structure localization - titles and descriptions, English version

if (isset($structure['usercategories']['site-administration']) && is_array($structure['usercategories']['site-administration'])) {
    $structure['usercategories']['site-administration']['title'] = 'Website Administration & Support';
    $structure['usercategories']['site-administration']['desc'] = 'Full management, ongoing maintenance, technical support, and administration of websites — one-time tasks, regular updates, or continuous care';
}

if (isset($structure['usercategories']['websites']) && is_array($structure['usercategories']['websites'])) {
    $structure['usercategories']['websites']['title'] = 'Websites & Web Development';
    $structure['usercategories']['websites']['desc'] = 'Custom website creation, turnkey web projects, website migration, web development, HTML/CSS coding, e-commerce solutions, online stores';
}