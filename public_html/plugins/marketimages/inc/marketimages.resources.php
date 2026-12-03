<?php
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.resources.php
 *
 * Path:     plugins/marketimages/inc/marketimages.resources.php
 * Purpose:  HTML resource strings ($R) used by cot_rc(). A theme can override any of them in its own *.rc.php.
 *           All values passed to these strings are already HTML-escaped by the plugin.
 *           Uses Cot::$R (not the local $R) so it works when included from inside a function.
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// <img> of a stored image
Cot::$R['marketimages_img'] = '<img src="{$src}" alt="{$alt}" class="mim-img mim-{$code} mim-shape-{$shape}"{$dim} loading="lazy" decoding="async" />';

// Cover banner (the image is cropped to the type ratio on upload)
Cot::$R['marketimages_cover'] = '<div class="mim-cover">{$img}</div>';

// Galleries are rendered from tpl/marketimages.gallery.{tiles,carousel,amazon}.tpl
