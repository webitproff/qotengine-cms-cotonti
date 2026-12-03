<?php
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.resources.php
 *
 * Path:     plugins/pageimages/inc/pageimages.resources.php
 * Purpose:  HTML resource strings ($R) used by cot_rc(). A theme can override any of them in its own *.rc.php.
 *           All values passed to these strings are already HTML-escaped by the plugin.
 *           Uses Cot::$R (not the local $R) so it works when included from inside a function.
 *
 * Source and updates   https://github.com/webitproff/pageimages-cotonti
 *
 * Date: Dec 2, 2026
 *
 * @package pageimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

// <img> of a stored image
Cot::$R['pageimages_img'] = '<img src="{$src}" alt="{$alt}" class="pim-img pim-{$code} pim-shape-{$shape}"{$dim} loading="lazy" decoding="async" />';

// Cover banner (the image is cropped to the type ratio on upload)
Cot::$R['pageimages_cover'] = '<div class="pim-cover">{$img}</div>';

// Galleries are rendered from tpl/pageimages.gallery.{tiles,carousel,amazon}.tpl
