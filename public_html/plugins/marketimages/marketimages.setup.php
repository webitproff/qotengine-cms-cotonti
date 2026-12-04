<?php
/* ====================
[BEGIN_COT_EXT]
Code=marketimages
Name=Market Images (cover, tiles, slider)
Category=files-media
Description=Images for items of the market module: cover, photo tiles and slider with lightbox. Crop in browser, WebP conversion, own lean DB table
Version=1.2.1
Date=2026-12-03
Author=webitproff
Copyright=Copyright (c) webitproff 2026
Notes=BSD License. Images are stored in own tables, the market table is not modified. Files live in attach_market/<item id>/. Fancybox must be connected by the theme.
SQL=
Auth_guests=R
Lock_guests=W12345A
Auth_members=RW
Lock_members=12345
Recommends_modules=market
Requires_modules=market
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
max_upload_mb=01:select:4,6,8,10,12,16,20,25:12:Max upload size per file (MB)
webp_quality=02:select:60,65,70,75,80,82,85,90,95:82:WebP quality (start value, 60-95)
max_output_kb=03:string::600:Target maximum size of a stored image (KB); quality is lowered automatically to fit
max_megapixels=04:select:12,24,36,48,64,100:64:Max resolution of the source image (megapixels) - protection from decompression bombs
thumb_size=05:string::320:Thumbnail size, longest side (px), 64 or more (a thumbnail is always created)
uploads_per_hour=06:string::60:Max uploads per user per hour (0 = unlimited)
upload_dir=07:string::attach_market:Upload directory (relative to the site root, letters, digits, _ - / only)
use_imagick=08:radio:0,1:1:Use Imagick (if installed) for formats GD cannot read (HEIC/HEIF, AVIF, TIFF)
load_css=09:radio:0,1:1:Load plugin CSS on every page
gallery_tags=10:select:detail,always,never:detail:Build gallery HTML tags (GALLERY, GALLERY_TILES ...) on: the item page itself only (detail) / every tag set, e.g. lists (always) / never (use the functions)
fancybox=11:radio:0,1:1:Bind the Fancybox lightbox to gallery images (Fancybox must be connected by the theme; turn off if the theme already binds [data-fancybox])
max_tiles=12:string::24:Max number of images for photo tiles (types with the view tiles / amazon and more than 1 image). 0 = use the number set in the image type. Imports ignore this limit
max_slider=13:string::12:Max number of images for the slider (types with the view carousel and more than 1 image). 0 = use the number set in the image type. Imports ignore this limit
url_upload=14:radio:0,1:1:Allow adding an image by URL in the EDIT form of an item (not in the add form)
url_http=15:radio:0,1:0:Also allow plain http:// links (default: https only)
url_per_hour=16:string::20:Max downloads by URL per user per hour (0 = unlimited)
[END_COT_EXT_CONFIG]
==================== */

/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.setup.php
 *
 * Path:     plugins/marketimages/marketimages.setup.php
 * Purpose:  Extension metadata (registered in $db_core, $db_plugins, $db_auth) and plugin settings (registered in $db_config)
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
