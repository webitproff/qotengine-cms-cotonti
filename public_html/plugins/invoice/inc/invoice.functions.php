<?php
/**
 * invoice plugin for CMF Cotonti Siena v.0.9.26, PHP v.8.4+, MySQL v.8.0
 * Filename: invoice.functions.php
 * Purpose: Invoice Plugin Helper Features
 * Date: January 13th 2026
 * @package invoice
 * @version 2.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 https://github.com/webitproff/
 * @license Commerce
 */
defined('COT_CODE') or die('Wrong URL.');

// Подключаем язык
require_once cot_langfile('invoice', 'plug');

// Регистрируем таблицы
Cot::$db->registerTable('invoices');
Cot::$db->registerTable('invoices_ways');

/**
 * Получает список активных способов пополнения
 *
 * @param bool $onlyActive Только включённые (по умолчанию true)
 * @return array Массив способов
 */
function invoice_get_ways($onlyActive = true)
{
    global $db;
    $where = $onlyActive ? "way_active = 1" : "1";
    $sql = Cot::$db->query("
        SELECT *
        FROM " . Cot::$db->invoices_ways . "
        WHERE $where
        ORDER BY way_order ASC, way_name ASC
    ");
    $ways = [];
    while ($row = $sql->fetch())
    {
        $ways[$row['way_id']] = $row;
    }
    return $ways;
}

/**
 * Форматирует курс с точностью до 9 знаков после запятой, убирает лишние нули
 *
 * @param float $rate Курс
 * @return string Отформатированная строка
 */
function format_rate($rate)
{
    $formatted = rtrim(sprintf('%.9f', $rate), '0');
    $formatted = rtrim($formatted, '.');
    return $formatted ?: '1';
}

/**
 * Отправка email (вспомогательная функция)
 *
 * @param string $to Получатель
 * @param string $subject Тема
 * @param string $body Тело письма
 */
function invoice_send_email($to, $subject, $body)
{
    cot_mail($to, $subject, $body);
}