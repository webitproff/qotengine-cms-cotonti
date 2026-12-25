<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=payments.billing.register
 * [END_COT_EXT]
 */
 
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.payments.billing.register.php
 * Purpose: Registers Hooks payments.billing.register for payments.global.php
 * Date: January 12th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */

defined('COT_CODE') or die('Wrong URL.');
require_once cot_incfile('invoice', 'plug');
$cot_billings['invoice'] = array(
    'plug' => 'invoice',
    'title' => $L['invoice_payments_title'],
    'icon' => $cfg['plugins_dir'] . '/invoice/images/invoice.png'
);