<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=global
 * [END_COT_EXT]
 */
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.global.php
 * Purpose: Registers Hooks global for common.php
 * Date: January 12th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */
 
defined('COT_CODE') or die('Wrong URL');
require_once cot_incfile('invoice', 'plug'); // plugins/invoice/inc/invoice.functions.php
require_once cot_langfile('invoice', 'plug'); // plugins/invoice/lang/invoice.ru.lang.php