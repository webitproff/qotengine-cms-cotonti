<?php

/**
 * payordersmarket.uninstall.php File for the Plugin Pay Orders in Market
 * 
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.uninstall.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('market', 'module');
require_once cot_incfile('payordersmarket', 'plug');

global $db_market, $cfg;

// Удаляем поле для загрузки файла
cot_extrafield_remove($db_market, 'paidfile');

// Удаляем поле для счетчика загрузок
cot_extrafield_remove($db_market, 'download_count');

// Проверяем, существует ли папка для загрузки файлов, если она пуста - удаляем её
$marketFilesDir = 'datas/marketfiles';
if (file_exists($marketFilesDir) && count(scandir($marketFilesDir)) == 2) { // если в папке только . и ..
    rmdir($marketFilesDir);
}

