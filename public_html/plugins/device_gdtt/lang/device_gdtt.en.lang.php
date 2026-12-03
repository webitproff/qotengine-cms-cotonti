<?php
/**
 *
 * Compatibility: [CMF/CMS Cotonti V.1](https://github.com/Cotonti/Cotonti); PHP-8.5 & MySQL-8.4
 *
 * File: plugins/device_gdtt/lang/device_gdtt.en.lang.php
 * English localization of the Device Detection plugin.
 *
 * @package device_gdtt
 * @version 1.0.0
 * @author webitproff
 * @copyright (c) 2026 webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

$L['device_gdtt'] = 'Device Detection';
$L['device_gdtt_desc'] = 'Determines the visitor\'s device type and provides flags for templates';
$L['device_gdtt_mobile'] = 'Mobile phone';
$L['device_gdtt_tablet'] = 'Tablet';
$L['device_gdtt_desktop_small'] = 'Laptop (small screen)';
$L['device_gdtt_desktop_medium'] = 'Laptop / monitor (medium)';
$L['device_gdtt_desktop_large'] = 'Monitor (large)';
$L['device_gdtt_desktop_xlarge'] = 'Monitor (very large)';

// ---- Demo mode (standalone) ----
$L['device_gdtt_demo_title']           = 'Device Detection (GDTT) Demo';
$L['device_gdtt_demo_intro']           = 'The page shows what visitor data the plugin detects. Switch the selector below to simulate different device types.';
$L['device_gdtt_selector_label']       = 'Device demo mode';
$L['device_gdtt_opt_auto']             = '— Auto (real detection) —';
$L['device_gdtt_opt_mobile']           = 'Mobile (smartphone)';
$L['device_gdtt_opt_tablet']           = 'Tablet';
$L['device_gdtt_opt_desktop_small']    = 'Desktop Small (≤ desktop_small_max_width)';
$L['device_gdtt_opt_desktop_medium']   = 'Desktop Medium (range or fallback)';
$L['device_gdtt_opt_desktop_large']    = 'Desktop Large';
$L['device_gdtt_opt_desktop_xlarge']   = 'Desktop XLarge';

$L['device_gdtt_section_result']       = 'Detection result';
$L['device_gdtt_section_flags']        = 'Boolean flags';
$L['device_gdtt_section_ua']           = 'User-Agent information';
$L['device_gdtt_section_client']       = 'Client information';
$L['device_gdtt_section_thresholds']   = 'Thresholds from plugin settings';
$L['device_gdtt_section_reclass']      = 'Reclassification by width only';

$L['device_gdtt_field_type']           = 'Device type';
$L['device_gdtt_field_width']          = 'Viewport width (px)';
$L['device_gdtt_field_reason']         = 'Reason for selection';
$L['device_gdtt_field_ua']             = 'User-Agent';
$L['device_gdtt_field_browser']        = 'Browser';
$L['device_gdtt_field_os']             = 'Operating system';
$L['device_gdtt_field_model']          = 'Device model';

$L['device_gdtt_demo_active_note']     = 'Simulation mode is active.';
$L['device_gdtt_real_type']            = 'Actually detected type';
$L['device_gdtt_reclass_note']         = 'If classified by width only (without UA), it would be:';

$L['device_gdtt_reason_mobile']        = 'MobileDetect::isMobile() returned true by User-Agent';
$L['device_gdtt_reason_tablet']        = 'MobileDetect::isTablet() returned true by User-Agent';
$L['device_gdtt_reason_fallback']      = 'Viewport width unknown — fallback desktop_medium used (first visit, JS disabled, or HTTP site)';

// ---- cot_rc() templates for reason strings ----


$L['device_gdtt_field_real_width']   = 'Real window width (JS)';
$L['device_gdtt_field_plugin_width'] = 'Width used by plugin';
$L['device_gdtt_section_server']     = 'Data from HTTP request (server)';
$L['device_gdtt_section_js']         = 'Data from client (JavaScript)';

$L['device_gdtt_reason_range']  = 'Width %s px ≤ desktop_small_max_width (%s px)';
$L['device_gdtt_reason_range2'] = 'Width %s px in range (%s, %s] px';
$L['device_gdtt_reason_gt']     = 'Width %s px > desktop_large_max_width (%s px)';

$L['device_gdtt_section_examples']                 = 'Examples of working flags in templates';
$L['device_gdtt_example_demo_you_selected']        = 'In demo mode you selected';
$L['device_gdtt_example_switch_note']              = 'When switching mode via the selector above, the current block will completely disappear from HTML and will be unavailable even when viewing the page source in the browser (Ctrl+U).';
$L['device_gdtt_example_real_note']                = 'In real site operation, this block will be seen by visitors who have:';

$L['device_gdtt_example_threshold_mobile']         = 'Current width in plugin settings for smartphones';
$L['device_gdtt_example_threshold_tablet']         = 'Current width in plugin settings for tablets';
$L['device_gdtt_example_threshold_desktop_small']  = 'Current width in plugin settings for Desktop Small';
$L['device_gdtt_example_threshold_desktop_medium'] = 'Current width in plugin settings for Desktop Medium';
$L['device_gdtt_example_threshold_desktop_large']  = 'Current width in plugin settings for Desktop Large';
$L['device_gdtt_example_threshold_desktop_xlarge'] = 'Current width in plugin settings for Desktop XLarge';

$L['device_gdtt_example_field_current_width']      = 'Current screen width (px)';

$L['device_gdtt_example_mobile_text']              = 'Demo block for "Mobile" mode. If this markup is inserted into a theme template, a visitor from a smartphone will see a lightweight mobile layout: small images, large buttons, hidden side columns.';
$L['device_gdtt_example_mobile_real']              = 'User-Agent recognized by MobileDetect as a smartphone. Screen width is not taken into account.';

$L['device_gdtt_example_tablet_text']              = 'Demo block for "Tablet" mode. If this markup is inserted into a theme template, tablet users will get an intermediate layout: two columns, medium images, touch-oriented controls.';
$L['device_gdtt_example_tablet_real']              = 'User-Agent recognized by MobileDetect as a tablet. Screen width is not taken into account.';

$L['device_gdtt_example_desktop_small_text']       = 'Demo block for "Desktop Small" mode. If this markup is inserted into a theme template, visitors with narrow monitors and laptops will see a compact desktop layout — without large hero banners and with smaller margins.';
$L['device_gdtt_example_desktop_small_real']       = 'Device type is desktop, viewport width is less than or equal to desktop_small_max_width.';

$L['device_gdtt_example_desktop_medium_text']      = 'Demo block for "Desktop Medium" mode. If this markup is inserted into a theme template, visitors with medium screen width will see the full desktop layout. This same block also works as a fallback — when viewport width is unknown (first visit, JS disabled, HTTP site).';
$L['device_gdtt_example_desktop_medium_real']      = 'Device type is desktop, viewport width is in the range (desktop_small_max_width, desktop_medium_max_width], or width is completely unknown (fallback).';

$L['device_gdtt_example_desktop_large_text']       = 'Demo block for "Desktop Large" mode. If this markup is inserted into a theme template, visitors with large monitors will get increased margins, larger images, and expanded grids.';
$L['device_gdtt_example_desktop_large_real']       = 'Device type is desktop, viewport width is in the range (desktop_medium_max_width, desktop_large_max_width].';

$L['device_gdtt_example_desktop_xlarge_text']      = 'Demo block for "Desktop XLarge" mode. If this markup is inserted into a theme template, visitors with very large monitors will see maximum content width, large banners, and wide grids.';
$L['device_gdtt_example_desktop_xlarge_real']      = 'Device type is desktop, viewport width is greater than desktop_large_max_width (upper bound open).';