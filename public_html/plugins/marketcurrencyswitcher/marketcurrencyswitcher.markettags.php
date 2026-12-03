<?php
/**
 * [BEGIN_COT_EXT]
 * Hooks=markettags.main
 * [END_COT_EXT]
 *
 * marketcurrencyswitcher.markettags.php
 */
defined('COT_CODE') or die('Wrong URL.');

/*
 * КРИТИЧЕСКИ ВАЖНО:
 * НЕЛЬЗЯ объявлять global $temp_array, $item_data
 * — они ПЕРЕДАЮТСЯ В SCOPE ФУНКЦИИ cot_generate_markettags()
 * global ЛОМАЕТ локальную переменную и превращает её в NULL
 */

// если теги или данные товара отсутствуют — просто ничего не делаем
if (!isset($temp_array) || !is_array($temp_array) || !isset($item_data) || !is_array($item_data)) {
    return;
}

if (
    empty($item_data['fieldmrkt_id'])
    || !isset($item_data['fieldmrkt_costdflt'])
) {
    return;
}

$cost = (float)$item_data['fieldmrkt_costdflt'];

// курсы
$rate_01 = (float)($cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_rate_01'] ?? 0);
$rate_02 = (float)($cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_rate_02'] ?? 0);
$rate_03 = (float)($cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_rate_03'] ?? 0);

// === ДОБАВЛЯЕМ ТОЛЬКО СВОИ ТЕГИ ===

// цена без форматирования (для JS)
$temp_array['COST_RAW'] = rtrim(rtrim(number_format($cost, 2, '.', ''), '0'), '.');

// валюта 01
$temp_array['CURRENCY_01'] = trim($cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_currency_01'] ?? '');
if ($rate_01 > 0) {
    $temp_array['COST_01'] = number_format($cost * $rate_01, 2, '.', ' ');
}

// валюта 02
$temp_array['CURRENCY_02'] = trim($cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_currency_02'] ?? '');
if ($rate_02 > 0) {
    $temp_array['COST_02'] = number_format($cost * $rate_02, 2, '.', ' ');
}

// валюта 03
$temp_array['CURRENCY_03'] = trim($cfg['plugin']['marketcurrencyswitcher']['marketcurrencyswitcher_currency_03'] ?? '');
if ($rate_03 > 0) {
    $temp_array['COST_03'] = number_format($cost * $rate_03, 2, '.', ' ');
}
