<?php


/**
 * payordersmarket.functions.php File for the Plugin Pay Orders in Market
 * 
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.functions.php
 *
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// Requirements
require_once cot_langfile('payordersmarket', 'plug');
require_once cot_incfile('forms');


function get_cart_identifier() {
    global $usr;
    if(session_status() === PHP_SESSION_NONE) session_start(); // обязательное начало сессии

    // если пользователь авторизован — идентификатор = user_id
    if ($usr['id'] > 0) {
        // перенос товаров из сессии в пользователя
        if (!empty($_SESSION['cart_session'])) {
            global $db, $db_payordersmarket_cart;
            $session_id = $_SESSION['cart_session'];

            $items = $db->query("SELECT * FROM $db_payordersmarket_cart WHERE cart_session = ?", [$session_id])->fetchAll();
            foreach ($items as $item) {
                $exists = $db->query(
                    "SELECT cart_id, cart_qty FROM $db_payordersmarket_cart WHERE cart_userid = ? AND cart_itemid = ?",
                    [$usr['id'], $item['cart_itemid']]
                )->fetch();

                if ($exists) {
                    $db->update($db_payordersmarket_cart,
                        ['cart_qty' => $exists['cart_qty'] + $item['cart_qty']],
                        "cart_id=".(int)$exists['cart_id']
                    );
                } else {
                    $db->update($db_payordersmarket_cart,
                        ['cart_userid' => $usr['id'], 'cart_session' => ''],
                        "cart_id=".(int)$item['cart_id']
                    );
                }
            }

            unset($_SESSION['cart_session']); // очистка старой сессии
        }
        return $usr['id'];
    }

    // если не авторизован, используем сессию
    if (empty($_SESSION['cart_session'])) {
        $_SESSION['cart_session'] = session_id() . '_' . cot_unique(16);
    }

    return $_SESSION['cart_session'];
}


// Tables and extras
cot::$db->registerTable('payordersmarket');

// ФУНКЦИЯ ГЕНЕРАЦИИ ССЫЛКИ НА СКАЧИВАНИЕ — ВСЁ ВНУТРИ НЕЁ, СОЛЬ ТОЛЬКО ЗДЕСЬ
/**
 * Секретная соль для токена скачивания
 * Всегда генерируйте только свою уникальную и только при первой установке!
 * Повторная генерация соли удалит ссылки на скачивание у ранее купивших этот товар
 */
function payordersmarket_generate_download_link($payOrder, $usr, $cfg, $db_market) {
    if (!in_array($payOrder['order_status'], ['paid', 'done'], true)) {
        return '';
    }

    if (empty($payOrder['fieldmrkt_paidfile'])) {
        return '';
    }

    $file_path = rtrim($cfg['plugin']['payordersmarket']['filepath'], '/') . '/' . $payOrder['fieldmrkt_paidfile'];

    if (!file_exists($file_path) || !is_readable($file_path)) {
        return '';
    }

    // СОЛЬ НАХОДИТСЯ ИСКЛЮЧИТЕЛЬНО ВНУТРИ ЭТОЙ ФУНКЦИИ
    // НИКОГДА НЕ ВЫХОДИТ ЗА ЕЁ ПРЕДЕЛЫ
    $salt = 'a3f7b9c2d4e6g8h1j3k5m7n9p1q3r5s7t9u1v3w5x7y9z0a2b4c6d8e0f1g3h5i7j9k1l3m5n7o9p1q3r5s7t9u'; // ← ИЗМЕНИТЬ ТОЛЬКО ПРИ УСТАНОВКЕ

    $token = hash(
        'sha256',
        $payOrder['order_id'] . '|' .
        $payOrder['order_item_id'] . '|' .
        $usr['id'] . '|' .
        $salt
    );

    return cot_url('plug', [
        'r'      => 'payordersmarket',
        'm'      => 'download',
        'id'     => $payOrder['order_id'],
        'itemid' => $payOrder['order_item_id'],
        'token'  => $token
    ]);
}



function payordersmarket_file_download($filename, $mimetype = 'application/octet-stream')
{
    if (!is_file($filename) || !is_readable($filename)) {
        header('HTTP/1.1 404 Not Found');
        exit;
    }

    if (ob_get_level()) {
        ob_end_clean();
    }

    $filesize = filesize($filename);
    $start = 0;
    $end   = $filesize - 1;

    if (!empty($_SERVER['HTTP_RANGE'])) {
        if (preg_match('/bytes=(\d+)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
            $start = (int)$m[1];
            if ($m[2] !== '') {
                $end = (int)$m[2];
            }
        }
        header('HTTP/1.1 206 Partial Content');
    } else {
        header('HTTP/1.1 200 OK');
    }

    $length = $end - $start + 1;

    header('Content-Type: ' . $mimetype);
    header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
    header('Accept-Ranges: bytes');
    header("Content-Range: bytes $start-$end/$filesize");
    header('Content-Length: ' . $length);
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($filename)) . ' GMT');
    header('Connection: close');

    $fp = fopen($filename, 'rb');
    fseek($fp, $start);

    $buffer = 8192;
    while (!feof($fp) && $length > 0) {
        $read = ($length > $buffer) ? $buffer : $length;
        echo fread($fp, $read);
        flush();
        $length -= $read;
    }

    fclose($fp);
    exit;
}
