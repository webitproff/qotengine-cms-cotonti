<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=footer.tags
[END_COT_EXT]
==================== */

/**
 * It shows the cost/price of the product in various currencies, at the exchange rate that is set in the plugin settings. plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: marketcurrencyswitcher.rc.php
 * Purpose: connects a script to change the currency and value of the product.
 * Date: January 10th 2026
 * @package marketcurrencyswitcher
 * @version 1.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/cot-marketcurrencyswitcher
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_langfile('marketcurrencyswitcher', 'plug');

global $L, $cfg;

$market_price = $L['marketcurrencyswitcher_price'];
$market_price_your_currency = $L['marketcurrencyswitcher_price_your_currency'];

Resources::embedFooter(
<<<JS
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('currency-select');
    if (!select) return;

    // Значения подставляются из PHP на сервере
    const baseCurrency = "{$cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_base_currency']}";
    const currency01 = "{$cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_currency_01']}";
    const currency02 = "{$cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_currency_02']}";
    const currency03 = "{$cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_currency_03']}";
    const rate01 = parseFloat("{$cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_rate_01']}") || 0;
    const rate02 = parseFloat("{$cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_rate_02']}") || 0;
    const rate03 = parseFloat("{$cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_rate_03']}") || 0;

    // Курсы и символы
    const rates = {};
    rates[baseCurrency] = 1;
    if (rate01 > 0 && currency01) rates[currency01] = rate01;
    if (rate02 > 0 && currency02) rates[currency02] = rate02;
    if (rate03 > 0 && currency03) rates[currency03] = rate03;

    const symbols = {};
    symbols[baseCurrency] = baseCurrency;
    if (currency01) symbols[currency01] = currency01;
    if (currency02) symbols[currency02] = currency02;
    if (currency03) symbols[currency03] = currency03;

    // Чтение cookie
    function getCookie(name) {
        const value = `; \${document.cookie}`;
        const parts = value.split(`; \${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }

    let currentCurrency = getCookie('site_currency') || baseCurrency;
    if (!rates[currentCurrency]) currentCurrency = baseCurrency;
    select.value = currentCurrency;

    // Тексты из языка (экранируем кавычки)
    const textDefault = "{$market_price}";
    const textAlternative = "{$market_price_your_currency}";

    // Функция обновления
    function updateAll() {
        const rate = rates[currentCurrency] || 1;
        const symbol = symbols[currentCurrency] || baseCurrency;
        const isBase = (currentCurrency === baseCurrency);

        // Обновляем цены
        document.querySelectorAll('.market-price').forEach(el => {
            const basePrice = parseFloat(el.dataset.basePrice);
            if (isNaN(basePrice) || basePrice <= 0) return;
            const newPrice = basePrice * rate;
            const formatted = newPrice.toLocaleString('ru-RU', {
                minimumFractionDigits: (newPrice % 1 !== 0) ? 2 : 0,
                maximumFractionDigits: 2
            });
            el.innerHTML = formatted + ' ' + symbol;
        });

        // Обновляем подписи
        document.querySelectorAll('.price-label').forEach(label => {
            label.textContent = isBase ? textDefault : textAlternative;
        });
    }

    // При смене
    select.addEventListener('change', function() {
        currentCurrency = this.value;
        document.cookie = `site_currency=\${currentCurrency}; path=/; max-age=2592000`;
        updateAll();
    });

    updateAll();
});
JS
);
