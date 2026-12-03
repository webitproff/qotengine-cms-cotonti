<?php

/**
 * [BEGIN_COT_EXT]
 * Hooks=standalone
 * [END_COT_EXT]
 */

/**
 * payordersmarket.php File for the Plugin Pay Orders in Market
 *
 * payordersmarket plugin for Cotonti 0.9.26, PHP 8.4+
 * Filename: payordersmarket.php
 * Date: Jan 10Th, 2026
 * @package payordersmarket
 * @version 5.1.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') && defined('COT_PLUG') or die('Wrong URL');

$env['location'] = 'payordersmarket';

require_once cot_incfile('payordersmarket', 'plug');
require_once cot_incfile('market', 'module');
require_once cot_incfile('payments', 'module');
require_once cot_incfile('extrafields');

// Добавлены режимы cart и checkout
if (!in_array($m, ['sales', 'purchases', 'addclaim', 'pay', 'cart',])) {
    if (isset($_GET['id'])) {
        $m = 'order';
    } else {
        $m = 'checkout';
    }
}

require_once cot_incfile('payordersmarket', 'plug', $m);


