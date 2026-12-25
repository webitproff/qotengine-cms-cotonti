<?php
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.en.lang.php
 * Purpose: English language file. Uses the function cot_langfile($name, $type = ExtensionsDictionary::TYPE_PLUGIN, $default = 'en', $lang = null): ?string
 * Date: January 12th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */
 
defined('COT_CODE') or die('Wrong URL.');


/**
 * Plugin Config
 */
$L['cfg_invoice_rate'] = 'Exchange rate to site currency';

/**
 * Main titles and descriptions
 */
$L['invoice_title'] = 'Top-up requests';
$L['invoice_admintitle'] = 'Requests. Administration';
$L['invoice_payments_title'] = 'Manual account payments';
$L['invoice_payments_title_nav'] = 'Manual payment requests';
$L['invoice_topay'] = 'Requests';
$L['invoice_adm'] = 'Top-up requests';
$L['invoice_creating'] = 'Create top-up request';
$L['invoice_editing'] = 'Edit request';
$L['invoice_list'] = 'Your requests';
$L['invoice_list_all'] = 'All requests';
$L['invoice_preview'] = 'Request preview';
$L['invoice_formtext'] = 'Select a convenient top-up method and enter a comment if necessary';
$L['invoice_formbuy'] = 'Create request';
$L['invoice_error_paid'] = 'Payment completed successfully. The amount will be credited shortly.';
$L['invoice_error_done'] = 'Payment completed successfully.';
$L['invoice_error_title'] = 'Operation result';
$L['invoice_error_fail'] = 'Error. Please try again.';

/**
 * Statuses
 */
$L['invoice_status_title'] = 'Status';
$L['invoice_status_new'] = 'Not paid';
$L['invoice_status_paid'] = 'Paid';
$L['invoice_status_claimed'] = 'User confirmed payment';

/**
 * Fields and columns
 */
$L['invoice_info_id'] = 'Request number';
$L['invoice_info_id_payments'] = 'Payment ID';
$L['invoice_summ'] = 'Amount';
$L['invoice_comment_text'] = 'Comment';
$L['invoice_date_created'] = 'Created';
$L['invoice_date_done'] = 'Paid on';
$L['invoice_way'] = 'Top-up method';
$L['invoice_way_wallet'] = 'Wallet / address';
$L['invoice_way_network'] = 'Network';
$L['invoice_way_currency'] = 'Currency';
$L['invoice_way_name'] = 'Method name';

/**
 * Buttons and actions
 */
$L['invoice_button_edit'] = 'Edit';
$L['invoice_button_del'] = 'Delete';
$L['invoice_button_confirm'] = 'Confirm payment';
$L['invoice_button_confirm_tooltip'] = 'Credit amount to balance';
$L['invoice_button_back_wallet'] = 'Back to wallet';
$L['invoice_button_claim'] = 'I have paid';
$L['invoice_button_create'] = 'Create request';

/**
 * Top-up methods (admin)
 */
$L['invoice_ways_title'] = 'Top-up methods';
$L['invoice_ways_new'] = 'Add method';
$L['invoice_ways_edit'] = 'Edit method';
$L['invoice_ways_list'] = 'Top-up methods list';
$L['invoice_ways_name'] = 'Name';
$L['invoice_ways_currency'] = 'Currency';
$L['invoice_ways_wallet'] = 'Wallet / address';
$L['invoice_ways_network'] = 'Network';
$L['invoice_ways_url'] = 'Service URL';
$L['invoice_ways_note'] = 'Notes / instructions';
$L['invoice_ways_active'] = 'Enabled';
$L['invoice_ways_order'] = 'Order';
$L['invoice_ways_add'] = 'Add method';
$L['invoice_ways_save'] = 'Save changes';
$L['invoice_ways_delete_confirm'] = 'Are you sure you want to delete this method?';

/**
 * Frontend: method selection
 */
$L['invoice_select_way'] = 'Select a top-up method';
$L['invoice_way_details'] = 'Payment details';
$L['invoice_way_note_title'] = 'Important:';
$L['invoice_way_select'] = 'Select';
$L['invoice_way_table_name'] = 'Name';
$L['invoice_way_table_currency'] = 'Currency';
$L['invoice_way_table_wallet'] = 'Wallet / address';
$L['invoice_way_table_network'] = 'Network';
$L['invoice_way_table_url'] = 'Link';
$L['invoice_way_table_note'] = 'Notes';

/**
 * User instructions
 */
$L['invoice_pay_instruction'] = 'Pay the request using the provided details, then return to this page and click “I have paid”.';
$L['invoice_user_info'] = 'User';

/**
 * Mail templates
 */
$L['invoice_mail_newinvoice_subject'] = 'New top-up request #{$inv_num}';
$L['invoice_mail_newinvoice_body'] = 'Hello!
A new request has been created.
Details:
Amount: {$inv_cost}
Method: {$inv_way_name} ({$inv_way_currency})
Comment: {$inv_comment}
Link: {$inv_url}
';

$L['invoice_mail_claimed_subject'] = 'User claims payment for request #{$inv_num}';
$L['invoice_mail_claimed_body'] = 'Hello!
User {$inv_username} claims that the request has been paid.
Details:
Number: {$inv_num}
Amount: {$inv_cost}
';

$L['invoice_mail_paid_subject'] = 'Request #{$inv_num} has been paid';
$L['invoice_mail_paid_body'] = 'Hello, {$inv_username}!
Your request has been paid.
Amount: {$inv_cost}
';
