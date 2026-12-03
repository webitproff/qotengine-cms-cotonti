<?php

/** English language for marketcurrencyswitcher plugin */

defined('COT_CODE') or die('Wrong URL.');

$L['cfg_marketcurrencyswitcher_base_currency'] = 'Default product currency';

$L['cfg_marketcurrencyswitcher_base_currency_hint'] = 'e.g. USD';

$L['cfg_marketcurrencyswitcher_currency_01'] = 'First currency';

$L['cfg_marketcurrencyswitcher_currency_01_hint'] = 'For example EUR. A currency different from the base one, used to display the product price in this currency according to the specified exchange rate.';

$L['cfg_marketcurrencyswitcher_currency_02'] = 'Second currency';

$L['cfg_marketcurrencyswitcher_currency_02_hint'] = 'For example RUB. A currency different from the base one, used to display the product price in this currency according to the specified exchange rate.';

$L['cfg_marketcurrencyswitcher_currency_03'] = 'Third currency';

$L['cfg_marketcurrencyswitcher_currency_03_hint'] = 'For example UAH. A currency different from the base one, used to display the product price in this currency according to the specified exchange rate.';

$L['cfg_marketcurrencyswitcher_rate_01'] = 'Conversion rate for the first currency, e.g. EUR';

$L['cfg_marketcurrencyswitcher_rate_01_hint'] = 'You can get the rate here <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=EUR" target="_blank"><strong>From=USD To=EUR</strong></a>. For example 0.86';

$L['cfg_marketcurrencyswitcher_rate_02'] = 'Conversion rate for the second currency, e.g. RUB';

$L['cfg_marketcurrencyswitcher_rate_02_hint'] = 'You can get the rate here <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=RUB" target="_blank"><strong>From=USD To=RUB</strong></a>. For example 82.00';

$L['cfg_marketcurrencyswitcher_rate_03'] = 'Conversion rate for the third currency, e.g. UAH';

$L['cfg_marketcurrencyswitcher_rate_03_hint'] = 'You can get the rate here <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=UAH" target="_blank"><strong>From=USD To=UAH</strong></a>. For example 44.00';

/**
 * Plugin Info
 */

$L['info_name'] = 'Product price in multiple currencies';

$L['info_desc'] = 'Displays the product price/value in different currencies using the exchange rates defined in the plugin settings.';

$L['info_notes'] = 'Required: <a href="https://github.com/webitproff/marketpro-cotonti" target="_blank"><strong>Market PRO v.5+ by webitproff</strong></a>, PHP 8.4+, Cotonti v.0.9.26';

$L['marketcurrencyswitcher_title'] = 'Product price in currencies by exchange rate';

$L['marketcurrencyswitcher_desc'] = 'The plugin only shows users an approximate product price/value in different currencies based on the exchange rates set in the plugin settings.';

$L['marketcurrencyswitcher_price'] = 'Price in base currency';

$L['marketcurrencyswitcher_price_your_currency'] = 'Price in selected currency';
