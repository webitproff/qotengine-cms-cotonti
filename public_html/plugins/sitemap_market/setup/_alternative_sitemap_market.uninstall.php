<?php
/**
 * Sitemap Market – удаление: очистка robots.txt и .htaccess от ссылок и правил,
 * добавленных при установке плагина.
 *
 * Этот файл выполняется при удалении плагина через админку Cotonti.
 * Он автоматически находит и удаляет все строки, содержащие sitemap-market или
 * sitemap_market в robots.txt, а также правила рерайта и комментарии,
 * добавленные в .htaccess.
 *
 * Filename:    plugins/sitemap_market/setup/sitemap_market.uninstall.php
 *
 * Plugin URI:  https://abuyfile.com/ru/market/cotonti/plugs/sitemap-market-xml-i18n
 * Support:     https://abuyfile.com/forums/cotonti/custom/plugs/
 * Source:      https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 *
 * Date: Aug 5, 2026
 * @package sitemap_market
 * @version 1.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/sitemap-market-xml-i18n-cotonti
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// ================== 1. Очистка robots.txt ==================

// Путь к robots.txt относительно корня сайта
$robotsFile = './robots.txt';

// Проверяем, что файл существует и доступен для записи
if (file_exists($robotsFile) && is_writable($robotsFile)) {
    // Читаем текущее содержимое построчно
    $lines = file($robotsFile);
    $newLines = [];

    // Проходим по всем строкам и удаляем те, которые содержат
    // любые упоминания sitemap-market или sitemap_market (оба варианта)
    foreach ($lines as $line) {
        if (stripos($line, 'sitemap-market') === false && stripos($line, 'sitemap_market') === false) {
            $newLines[] = $line;
        }
    }

    // Записываем очищенное содержимое обратно (без добавления новых строк)
    file_put_contents($robotsFile, implode('', $newLines));
}

// ================== 2. Очистка .htaccess ==================

$htaccessFile = './.htaccess';
if (file_exists($htaccessFile) && is_writable($htaccessFile)) {
    // Читаем файл построчно
    $lines = file($htaccessFile);
    $newLines = [];

    // Удаляем все строки, содержащие sitemap-market или sitemap_market
    // (это удалит и правила, и комментарии, добавленные плагином)
    foreach ($lines as $line) {
        if (stripos($line, 'sitemap-market') === false && stripos($line, 'sitemap_market') === false) {
            $newLines[] = $line;
        }
    }

    // Записываем очищенное содержимое обратно
    file_put_contents($htaccessFile, implode('', $newLines));
}