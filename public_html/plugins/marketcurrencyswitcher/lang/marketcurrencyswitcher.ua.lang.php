<?php

/** Ukrainian language for marketcurrencyswitcher plugin */

defined('COT_CODE') or die('Wrong URL.');

$L['cfg_marketcurrencyswitcher_base_currency'] = 'Базова валюта товарів';

$L['cfg_marketcurrencyswitcher_base_currency_hint'] = 'наприклад USD';

$L['cfg_marketcurrencyswitcher_currency_01'] = 'Перша валюта';

$L['cfg_marketcurrencyswitcher_currency_01_hint'] = 'Наприклад EUR. Валюта, відмінна від базової, для відображення вартості товару в цій валюті за встановленим курсом.';

$L['cfg_marketcurrencyswitcher_currency_02'] = 'Друга валюта';

$L['cfg_marketcurrencyswitcher_currency_02_hint'] = 'Наприклад RUB. Валюта, відмінна від базової, для відображення вартості товару в цій валюті за встановленим курсом.';

$L['cfg_marketcurrencyswitcher_currency_03'] = 'Третя валюта';

$L['cfg_marketcurrencyswitcher_currency_03_hint'] = 'Наприклад UAH. Валюта, відмінна від базової, для відображення вартості товару в цій валюті за встановленим курсом.';

$L['cfg_marketcurrencyswitcher_rate_01'] = 'Курс конвертації першої валюти, наприклад EUR';

$L['cfg_marketcurrencyswitcher_rate_01_hint'] = 'Курс можна взяти тут <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=EUR" target="_blank"><strong>From=USD To=EUR</strong></a>. Наприклад 0.86';

$L['cfg_marketcurrencyswitcher_rate_02'] = 'Курс конвертації другої валюти, наприклад RUB';

$L['cfg_marketcurrencyswitcher_rate_02_hint'] = 'Курс можна взяти тут <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=RUB" target="_blank"><strong>From=USD To=RUB</strong></a>. Наприклад 82.00';

$L['cfg_marketcurrencyswitcher_rate_03'] = 'Курс конвертації третьої валюти, наприклад UAH';

$L['cfg_marketcurrencyswitcher_rate_03_hint'] = 'Курс можна взяти тут <a href="https://www.xe.com/currencyconverter/convert/?Amount=1&From=USD&To=UAH" target="_blank"><strong>From=USD To=UAH</strong></a>. Наприклад 44.00';

/**
 * Plugin Info
 */

$L['info_name'] = 'Вартість товару в різних валютах';

$L['info_desc'] = 'Показує вартість/ціну товару в різних валютах відповідно до курсу, встановленого в налаштуваннях плагіна.';

$L['info_notes'] = 'Потрібно: <a href="https://github.com/webitproff/marketpro-cotonti" target="_blank"><strong>Market PRO v.5+ by webitproff</strong></a>, PHP 8.4+, Cotonti v.0.9.26';

$L['marketcurrencyswitcher_title'] = 'Ціна товару у валютах за курсом';

$L['marketcurrencyswitcher_desc'] = 'Плагін лише показує користувачеві орієнтовну вартість/ціну товару в різних валютах відповідно до курсу, встановленого в налаштуваннях плагіна.';

$L['marketcurrencyswitcher_price'] = 'Ціна в базовій валюті';

$L['marketcurrencyswitcher_price_your_currency'] = 'Ціна в обраній валюті';
