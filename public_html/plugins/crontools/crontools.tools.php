<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */

/**
 * File: crontools.tools.php
 * Path: plugins/crontools/crontools.tools.php
 *
 * Cron Tools - administration page (admin -> Other -> Cron Tools). admin.other.php has already checked that the user is an
 * administrator of this plugin and includes this file; the whole page lives in crontools_admin_page() (inc/crontools.admin.php),
 * so no variable of the page leaks into the admin scope. The result goes to $pluginBody.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('crontools', 'plug');
require_once cot_incfile('crontools', 'plug', 'admin');

$pluginBody = crontools_admin_page();
