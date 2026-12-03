<?php

/**
 * Ukainian Language File for the Plugin Pay Orders in Market (payordersmarket.ua.lang.php)
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.ua.lang.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
defined('COT_CODE') or die('Wrong URL.');

/**
 * Module Config
 */
$L['cfg_warranty'] = 'Warranty period (days)';
$L['cfg_tax'] = 'Sales commission (%)';
$L['cfg_ordersperpage'] = 'Number of orders per page';
$L['cfg_adminid'] = 'User ID for commission crediting';
$L['cfg_showneworderswithoutpayment'] = 'Show orders awaiting payment';
$L['cfg_acceptzerocostorders'] = ['Allow purchasing products with price 0 ' . (Cot::$cfg['payments']['valuta'] ?? '')];
/**
 * Plugin Info
 */
$L['info_name'] = 'Cart and orders, purchases in MarketPRO';
$L['info_desc'] = 'Plugin for paying for products/services published in the store';
$L['info_notes'] = 'Allows paying for products/services with a specified price. After payment the Seller is notified by email. The purchase amount is held on the site account for the warranty period (e.g. 14 days) to ensure the security of such sales through the site.';


$L['payordersmarket_title'] = 'Cart and orders, purchases in MarketPRO';

$L['payordersmarket'] = 'Store orders';
$L['payordersmarket_adminTitle'] = 'Cart and orders, purchases in MarketPRO';
$L['payordersmarket_adminHelp'] = 'Help text is being prepared';
$L['payordersmarket_admin_home_all'] = 'All orders';
$L['payordersmarket_admin_home_claims'] = 'Disputed orders';
$L['payordersmarket_admin_home_done'] = 'Completed orders';
$L['payordersmarket_admin_home_cancel'] = 'Cancelled orders';

$L['payordersmarket_mysales'] = 'My sales';
$L['payordersmarket_mypurchases'] = 'My purchases';

$L['payordersmarket_sales_title'] = 'My sales';
$L['payordersmarket_purchases_title'] = 'My purchases';
$L['payordersmarket_empty'] = 'No orders';

$L['payordersmarket_neworder_pay'] = 'Pay';

$L['payordersmarket_neworder_button'] = 'Buy now';
$L['payordersmarket_neworder_title'] = 'Order placement';
$L['payordersmarket_neworder_product'] = 'Product name';
$L['payordersmarket_neworder_count'] = 'Quantity';
$L['payordersmarket_neworder_comment'] = 'Order comment';
$L['payordersmarket_neworder_total'] = 'Total due';
$L['payordersmarket_neworder_email'] = 'Email';

$L['payordersmarket_neworder_error_count'] = 'Quantity not specified';
$L['payordersmarket_order_error_claimtext'] = 'Complaint text is not filled in';

$L['payordersmarket_orderInfo'] = 'Order information';
$L['payordersmarket_product'] = 'Product name';
$L['payordersmarket_count'] = 'Quantity';
$L['payordersmarket_comment'] = 'Order comment';
$L['payordersmarket_cost'] = 'Order total';
$L['payordersmarket_paid'] = 'Payment date';
$L['payordersmarket_warranty'] = 'Warranty period';

$L['payordersmarket_buyers'] = 'Buyers';

$L['payordersmarket_sales_paidorders'] = 'Paid orders';
$L['payordersmarket_sales_doneorders'] = 'Completed orders';
$L['payordersmarket_sales_claimorders'] = 'Disputed orders';
$L['payordersmarket_sales_cancelorders'] = 'Cancelled orders';

$L['payordersmarket_purchases_paidorders'] = 'Paid purchases';
$L['payordersmarket_purchases_doneorders'] = 'Completed purchases';
$L['payordersmarket_purchases_claimorders'] = 'Disputed purchases';
$L['payordersmarket_purchases_cancelorders'] = 'Cancelled purchases';
$L['payordersmarket_purchases_new'] = 'Awaiting payment';

$L['payordersmarket_status_paid'] = 'Paid';
$L['payordersmarket_status_done'] = 'Completed';
$L['payordersmarket_status_claim'] = 'Disputed';
$L['payordersmarket_status_cancel'] = 'Cancelled';
$L['payordersmarket_status_new'] = 'New';

$L['payordersmarket_addclaim_title'] = 'Filing a complaint about an order';
$L['payordersmarket_addclaim_button'] = 'File a complaint to arbitration';
$L['payordersmarket_claim_title'] = 'Complaint';
$L['payordersmarket_claim_accept'] = 'Cancel order';
$L['payordersmarket_claim_cancel'] = 'Reject the complaint';



$L['payordersmarket_file'] = 'Files for sale';
$L['payordersmarket_file_for_download'] = 'Files for download';
$L['payordersmarket_file_download'] = 'Download';

$L['payordersmarket_order_number'] = 'Order # ';
$L['payordersmarket_order_cost'] = 'Amount';
$L['payordersmarket_order_date'] = 'Order date';
$L['payordersmarket_order_paid'] = 'Payment date';
$L['payordersmarket_order_status'] = 'Status';
$L['payordersmarket_order_market_item_title'] = 'Product';
$L['payordersmarket_order_seller_user'] = 'Seller';


// CART 
$L['payordersmarket_header_cart_title'] = 'Shopping cart for products and services';
$L['payordersmarket_add_to_cart'] = 'Add to cart';
$L['payordersmarket_adding_to_cart'] = 'Adding to cart';
$L['payordersmarket_added_to_cart'] = 'Added to cart!';
$L['payordersmarket_in_cart'] = 'In cart!';

$L['payordersmarket_adding_to_cart_err_01'] = 'Error adding to cart';
$L['payordersmarket_adding_to_cart_err_02'] = 'Server connection error';

$L['payordersmarket_cart_breadcrumb'] = 'Shopping cart for products and services';

$L['payordersmarket_cart_title'] = 'Shopping cart';
$L['payordersmarket_cart_description'] = 'Products and services you are going to purchase. They are grouped by sellers if the shopping list includes offers from different vendors. When checking out, orders will be created for each seller with a list of products belonging only to that seller. You can pay for each order separately.';

$L['payordersmarket_your_cart_empty'] = 'Your cart is empty!';
$L['payordersmarket_to_add_cart_from_market'] = 'Add products from the store to place an order.';
$L['payordersmarket_go_market'] = 'Go to the store';


$L['payordersmarket_cart_product_name'] = 'Product';
$L['payordersmarket_cart_product_price'] = 'Price';
$L['payordersmarket_cart_product_number_count'] = 'Quantity';
$L['payordersmarket_cart_product_summ'] = 'Amount';
$L['payordersmarket_cart_product_action'] = 'Actions';
$L['payordersmarket_cart_product_remove_item'] = 'Are you sure you want to remove this product from the cart:';

$L['payordersmarket_cart_common_summ'] = 'Total amount for all items';
$L['payordersmarket_cart_products_in_cart_count'] = 'Total products in cart';
$L['payordersmarket_cart_count_orders_will_create'] = 'Orders to be created';

$L['payordersmarket_cart_go_shopping'] = 'Continue shopping';
$L['payordersmarket_cart_go_to_create_orders_and_checkout'] = 'Place orders';

$L['payordersmarket_cart_seller'] = 'Seller';
$L['payordersmarket_cart_seller_summ'] = 'Total';



// Filename: payordersmarket.en.lang.php



// CHECKOUT FORM 
$L['payordersmarket_checkout_title'] = 'Purchase confirmation and order creation';
$L['payordersmarket_checkout_description'] = 'The final step in making purchases that fill your cart. Below the list of the seller\'s products you are ordering from them, you can add a short message for the seller. Check whether everything you want is in the list. You can go to the seller\'s page and view their profile as well as their other products or services.';
$L['payordersmarket_checkout_breadcrumb'] = 'Purchase confirmation and order creation';
$L['payordersmarket_checkout_message_for_seller_title'] = 'Message to seller (optional)';
$L['payordersmarket_checkout_message_for_seller_description'] = 'Only the seller will see this message when receiving the order';
$L['payordersmarket_checkout_message_for_seller_placeholder'] = 'Your message will be sent to the seller along with the order...';

$L['payordersmarket_checkout_common_summ_for_pay'] = 'Total amount due';
$L['payordersmarket_checkout_total_items_in_orders'] = 'Total number of products';
$L['payordersmarket_checkout_total_count_sellers_orders'] = 'Orders to be created';

$L['payordersmarket_checkout_buyer_data'] = 'Your details as a buyer';
$L['payordersmarket_checkout_buyer_login'] = 'Your login on the site';
$L['payordersmarket_checkout_buyer_email'] = 'This is your current email on this site';
$L['payordersmarket_checkout_buyer_email_check_info'] = 'Please carefully check that your email address is correct and up to date. <br>All order notifications will be sent to it.';

$L['payordersmarket_checkout_go_back_to_cart'] = 'Return to cart';
$L['payordersmarket_checkout_confirm_and_pay'] = 'Confirm and pay';



$L['payordersmarket_payment_desc_order']    = 'Order #';
$L['payordersmarket_payment_desc_products'] = 'Products by ID#:';
$L['payordersmarket_payment_desc_details']  = 'See the order page for details';


$L['payordersmarket_product_file_is_attached_to_this product'] = 'A downloadable file is attached to this product.';
$L['payordersmarket_product_file_is_on_server'] = 'The file is on the server';
$L['payordersmarket_product_file_is_available_for_download'] = 'The file is available for download';

$L['payordersmarket_product_no_file_is_attached_to_this product'] = 'Product without a downloadable file';
$L['payordersmarket_product_no_file_is_on_server'] = 'There is no file on the server for this product.';
$L['payordersmarket_product_no_file_is_available_for_download'] = 'The file is not available for download';

$L['payordersmarket_product_order_num']    = 'Order # ';
$L['payordersmarket_product_file'] = 'File for sale';
$L['payordersmarket_product_file_for_download'] = 'File for download';
$L['payordersmarket_product_file_download'] = 'Download file now';
$L['payordersmarket_product_file_count_of_downloads'] = 'Number of file downloads';
$L['payordersmarket_product_file_count_of_downloads_no_edits'] = 'The file download counter cannot be edited!';


$L['payordersmarket_paid_mail_toseller_header']   = 'Order #{$order_id} paid';
$L['payordersmarket_paid_mail_tocustomer_header'] = 'Your order #{$order_id} has been paid successfully';
$L['payordersmarket_done_mail_toseller_header']   = 'Payout for order #{$order_id}';


$L['payordersmarket_paid_mail_toseller_body'] = <<<HTML
Payment received for order #{ORDER_ID}!<br /><br />
<strong>Order details:</strong> <a href="{ORDER_URL}">Go to order</a><br /><br />
{ITEMS_LIST}<br />
<strong>Buyer:</strong> <a href="{BUYER_PROFILE_URL}">{BUYER_NAME}</a><br /><br />
<strong>Amount payable (after {TAX_PERCENT}% commission):</strong> {SUMM_TO_SELLER}<br />
<strong>Warranty period:</strong> {WARRANTY} days<br /><br />
Thank you for selling on {SITENAME}!
HTML;

$L['payordersmarket_paid_mail_tocustomer_body'] = <<<HTML
Your order #{ORDER_ID} has been paid successfully!<br /><br />
<strong>Order details:</strong> <a href="{ORDER_URL}">Go to order</a><br /><br />
{ITEMS_LIST}<br />
<strong>Total amount:</strong> {COST}<br /><br />
<strong>Seller:</strong> <a href="{SELLER_PROFILE_URL}">{SELLER_NAME}</a><br /><br />
Thank you for your purchase on {SITENAME}!
HTML;

$L['payordersmarket_done_mail_toseller_body'] = <<<HTML
The warranty period for order #{ORDER_ID} has ended and the payout has been made.<br /><br />
<strong>Details:</strong> <a href="{ORDER_URL}">Go to order</a><br /><br />
{ITEMS_LIST}<br /><br />
<strong>Credited to balance (after {TAX_PERCENT}% commission):</strong> {SUMM_TO_SELLER}<br /><br />
Thank you for selling on {SITENAME}!
HTML;
$L['payordersmarket_claim_payments_seller_desc'] = 'Payout for order #{$order_id} ([ID {$product_id}] {$product_title}), in accordance with the site administration\'s decision.';
$L['payordersmarket_claim_payments_customer_desc'] = 'Refund for order #{$order_id} ([ID {$product_id}] {$product_title}), in accordance with the site administration\'s decision.';

$L['payordersmarket_claim_error_cost'] = 'The payout amount does not match the order total';

$L['payordersmarket_addclaim_mail_toseller_header'] = 'Complaint about order # {$order_id}';
$L['payordersmarket_addclaim_mail_toseller_body'] = 'The buyer has filed a complaint about order # {$order_id} ([ID {$product_id}] {$product_title}). See details at the link: {$link}';

$L['payordersmarket_addclaim_mail_toadmin_header'] = 'Complaint about order # {$order_id}';
$L['payordersmarket_addclaim_mail_toadmin_body'] = 'The buyer has filed a complaint about order # {$order_id} ([ID {$product_id}] {$product_title}). See details at the link: {$link}';

$L['payordersmarket_acceptclaim_mail_toseller_header'] = 'Cancellation of order # {$order_id}';
$L['payordersmarket_acceptclaim_mail_toseller_body'] = 'Order # {$order_id} ([ID {$product_id}] {$product_title}) has been cancelled because the buyer filed a complaint. See details at the link: {$link}';

$L['payordersmarket_acceptclaim_mail_tocustomer_header'] = 'Cancellation of order # {$order_id}';
$L['payordersmarket_acceptclaim_mail_tocustomer_body'] = 'Order # {$order_id} ([ID {$product_id}] {$product_title}) has been cancelled due to your complaint. See details at the link: {$link}';

$L['payordersmarket_cancelclaim_mail_tocustomer_header'] = 'Complaint about order # {$order_id} rejected';
$L['payordersmarket_cancelclaim_mail_tocustomer_body'] = 'Your complaint about order # {$order_id} ([ID {$product_id}] {$product_title}) has been rejected by the site administration. See details at the link: {$link}';