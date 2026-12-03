<?php
/* ====================
[BEGIN_COT_EXT]
Code=device_gdtt
Name=Device Detection (GDTT)
Category=stats
Description=Определение типа устройства посетителя и предоставление флагов для шаблонов
Version=1.0.0
Date=2026-10-04
Author=webitproff
Copyright=(c) webitproff 2026
Notes=
Auth_guests=R
Lock_guests=W12345A
Auth_members=R
Lock_members=W12345A
Requires_plugins=
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
enable_client_hints=01:radio::0:Включить Client Hints (Sec-CH-Viewport-Width)
mobile_max_width=02:string::767:Макс. ширина для Mobile (px)
tablet_max_width=03:string::1024:Макс. ширина для Tablet (px)
desktop_small_max_width=04:string::1366:Макс. ширина для Desktop Small (px)
desktop_medium_max_width=05:string::1600:Макс. ширина для Desktop Medium (px)
desktop_large_max_width=06:string::1920:Макс. ширина для Desktop Large (px)
desktop_xlarge_max_width=07:string::0:Макс. ширина для Desktop XLarge (0 = без ограничения)
use_demo_mode=08:radio::0:Включить демо режим в хуке standalone
[END_COT_EXT_CONFIG]
==================== */

defined('COT_CODE') or die('Wrong URL');

/**
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4
 *
 * File: plugins/device_gdtt/device_gdtt.setup.php
 * Device Detection Plugin for Cotonti CMF
 * Определяет тип устройства посетителя (mobile, tablet, desktop с градацией по ширине)
 * и предоставляет булевы флаги для шаблонов.
 *
 * @package device_gdtt
 * @version 1.0.0
 * @author webitproff
 * @copyright (c) 2026 webitproff
 * @license BSD
 */