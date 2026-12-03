<?php
/** Russian language for marketcurrencyswitcher plugin */
defined('COT_CODE') or die('Wrong URL.');


// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА)
// ========================
$L['info_name']  = 'Стоимость товара в разных валютах';
$L['info_desc']  = 'Показывает стоимость/цену товара в различных валютах, по курсу, который установлен в настройках плагина.';
$L['info_notes'] = '<a target="_blank" href="https://github.com/webitproff/cot-marketcurrencyswitcher"><strong>Source on GitHub</strong></a>';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['marketcurrencyswitcher_title'] = $L['info_name'];
$L['marketcurrencyswitcher_desc']  = $L['info_desc'];
$L['marketcurrencyswitcher_name']  = $L['info_name'];
$L['marketcurrencyswitcher_subtitle'] = 'Плагин только показывает пользователю ориентировочную стоимость/цену товара в различных валютах, по курсу, который установлен в настройках плагина.';

// ========================
// Plugin config
// ========================

$L['cfg_marketcurrencyswitcher_base_currency'] = 'Валюта по умолчанию для товаров';
$L['cfg_marketcurrencyswitcher_base_currency_hint'] = 'например USD';

$L['cfg_marketcurrencyswitcher_currency_01'] = 'Первая валюта';
$L['cfg_marketcurrencyswitcher_currency_01_hint'] = 'Например EUR. Валюта, отличаемая от основной для показа стоимости товара в этой валюте, по курсу, который для нее установлен.';

$L['cfg_marketcurrencyswitcher_currency_02'] = 'Вторая валюта';
$L['cfg_marketcurrencyswitcher_currency_02_hint'] = 'Например RUB. Валюта, отличаемая от основной для показа стоимости товара в этой валюте, по курсу, который для нее установлен.';

$L['cfg_marketcurrencyswitcher_currency_03'] = 'Третья валюта';
$L['cfg_marketcurrencyswitcher_currency_03_hint'] = 'Например UAH. Валюта, отличаемая от основной для показа стоимости товара в этой валюте, по курсу, который для нее установлен.';

$L['cfg_marketcurrencyswitcher_rate_01'] = 'Курс конвертации первой валюты, например EUR';
$L['cfg_marketcurrencyswitcher_rate_01_hint'] = 'Rate брать можно здесь <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=EUR" target="_blank"><strong>From=USD To=EUR</strong></a>. Например 0.86';

$L['cfg_marketcurrencyswitcher_rate_02'] = 'Курс конвертации второй валюты, например RUB';
$L['cfg_marketcurrencyswitcher_rate_02_hint'] = 'Rate брать можно здесь <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=RUB" target="_blank"><strong>From=USD To=RUB</strong></a>. Например 82.00';

$L['cfg_marketcurrencyswitcher_rate_03'] = 'Курс конвертации третьей валюты, например UAH';
$L['cfg_marketcurrencyswitcher_rate_03_hint'] = 'Rate брать можно здесь <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=UAH" target="_blank"><strong>From=USD To=UAH</strong></a>. Например 44.00';


$L['marketcurrencyswitcher_price'] = 'Цена в основной валюте'; 
$L['marketcurrencyswitcher_price_your_currency'] = 'Цена в выбранной валюте';
