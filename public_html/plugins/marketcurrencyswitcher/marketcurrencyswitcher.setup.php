<?php
/* ====================
[BEGIN_COT_EXT]
Code=marketcurrencyswitcher
Name=Currency Switcher for products
Category=other
Description=
Version=1.0.1
Date=January 10th 2026
Author=webitproff
Copyright=Copyright (c) webitproff 2026
Notes=
Auth_guests=R
Lock_guests=12345A
Auth_members=RW
Lock_members=12345A
Requires_modules=market
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
marketcurrencyswitcher_base_currency=1:string::USD:
marketcurrencyswitcher_currency_01=11:string::EUR:
marketcurrencyswitcher_currency_02=12:string::RUB:
marketcurrencyswitcher_currency_03=13:string::UAH:
marketcurrencyswitcher_rate_01=21:string::0.86:
marketcurrencyswitcher_rate_02=22:string::82.00:
marketcurrencyswitcher_rate_03=23:string::44.00:
[END_COT_EXT_CONFIG]
==================== */

/**
 * It shows the cost/price of the product in various currencies, at the exchange rate that is set in the plugin settings. plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: marketcurrencyswitcher.setup.php
 * Purpose: Registers metadata and configuration for the marketcurrencyswitcher plugin in the Cotonti admin panel.
 * Date: January 10th 2026
 * @package marketcurrencyswitcher
 * @version 1.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/cot-marketcurrencyswitcher
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');