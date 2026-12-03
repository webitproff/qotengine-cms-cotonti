<?php
/**
 * Subscriptions Categories Forums plugin for Cotonti 0.9.26, PHP 8.4+
 * English strings of values for localization of the SubscriptCatForum plugin
 * Filename: plugins/subscriptcatforum/lang/subscriptcatforum.en.lang.php
 *
 * Date: March 12Th, 2026
 * @package subscriptcatforum
 * @version 2.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff?tab=repositories
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL');

/**
 * Plugin Info
 */
$L['info_name'] = 'Forum Update Subscription';
$L['info_desc'] = 'Plugin for subscribing to email notifications about new events (new topic, post in a topic, topic moved) in forum categories.';
$L['info_notes'] = '<a href="https://github.com/webitproff/cot-subscriptcatforum" target="_blank">
<abbr title="Latest plugin version and documentation" class="initialism"><strong>(Source on GitHub)</strong></abbr>
</a>';

/**
 * Admin panel strings 
 */
$L['subscriptcatforum_title'] = $L['info_name']; // Plugin name in admin panel
$L['subscriptcatforum_desc'] = $L['info_desc'];   // Plugin description in admin panel
$L['subscriptcatforum_admin'] = 'Forum Subscriptions. Administration';

/**
 * Frontend strings (public part of the site)
 */
$L['subscriptcatforum_title_link'] = 'Forum Update Subscription'; 

$L['subscriptcatforum_choose_forums'] = 'Choose the forum sections you want to subscribe to';
$L['subscriptcatforum_update'] = 'Update subscription';
$L['subscriptcatforum_updated'] = 'Subscription successfully updated.';
$L['subscriptcatforum_no_forums_selected'] = 'No forum sections selected.';