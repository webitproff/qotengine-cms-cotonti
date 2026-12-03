<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=global
[END_COT_EXT]
==================== */

/**
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4
 *
 * File: plugins/device_gdtt/device_gdtt.global.php
 * Хук global — резервная точка (не обязателен, но оставлен для совместимости).
 * Вся логика выполняется на хуке rc.
 *
 * @package device_gdtt
 * @version 1.0.0
 * @author webitproff
 * @copyright (c) 2026 webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');
// require_once cot_langfile('device_gdtt', 'plug');
require_once cot_incfile('device_gdtt', 'plug');
// Ничего не делаем — всё уже сделано на хуке rc.