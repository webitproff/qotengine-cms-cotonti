<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=header.user.tags
 * [END_COT_EXT]
 */
 
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.header.user.tags.php
 * Purpose: Registers Hooks header.user.tags for header.php
 * Date: January 12th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */
 
 
defined('COT_CODE') or die('Wrong URL.');
require_once cot_incfile('invoice', 'plug');
$newInvoiceCount = $db->query("SELECT COUNT(*) FROM $db_invoices WHERE inv_userid=".$usr['id']." AND inv_status='new'")->fetchColumn();
$t->assign(array(
    'HEADER_USER_INVOICE_COUNT' => $newInvoiceCount,
));