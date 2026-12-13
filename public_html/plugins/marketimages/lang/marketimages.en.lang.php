<?php
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.en.lang.php
 *
 * Path:     plugins/marketimages/lang/marketimages.en.lang.php
 * Purpose:  English language file (plugin info, settings, admin panel, widget, error messages, JS strings)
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

$L['info_name'] = 'Market Images (cover, tiles, slider)';
$L['info_desc'] = 'Images for items of the market module: cover, photo tiles and slider with lightbox. In-browser crop, WebP conversion, own lean DB table';
$L['marketimages_title'] = 'Market images';
$L['marketimages_help'] = 'Image types, statistics, server capabilities, moderation and maintenance.';
$L['cfg_uploads_per_hour'] = 'Max uploads per user per hour (0 = unlimited)';
$L['cfg_upload_dir'] = 'Upload directory (relative to the site root); files go to <directory>/<item id>/';
$L['cfg_load_css_hint'] = 'Needed for the cover, galleries and the upload form';
$L['cfg_gallery_tags'] = 'Build gallery HTML tags (GALLERY, GALLERY_TILES ...): on the item page itself only / in every tag set (lists too) / never';
$L['cfg_gallery_tags_hint'] = '"detail" is meant for the item card; in lists use the functions or the _THUMB_SRC tags. "never" - if you only use the functions';
$L['cfg_fancybox'] = 'Bind the Fancybox lightbox to gallery images';
$L['cfg_fancybox_hint'] = 'Fancybox must be connected by the theme. Turn off if the theme already binds [data-fancybox], otherwise a click opens two lightboxes';
$L['marketimages_stat_items'] = 'Items with images';
$L['marketimages_stat_drafts'] = 'drafts';
$L['marketimages_formats_hint'] = 'The lists are the $whitelist and $blacklist variables in inc/marketimages.image.php. Every image is converted to WebP, the original is not stored.';
$L['marketimages_types_hint'] = 'Max = 1: a new upload replaces the old one (cover). More than 1: a set with a primary image. View = default gallery template. Tags: {LIST_ROW_IMAGES_CODE}, {MARKET_IMAGES_CODE}, _SRC, _THUMB_SRC, _HAS, _COUNT, _GALLERY.';
$L['marketimages_view'] = 'View';
$L['marketimages_view_tiles'] = 'Tiles';
$L['marketimages_view_carousel'] = 'Carousel';
$L['marketimages_view_amazon'] = 'Product card';
$L['marketimages_drafts'] = 'Drafts';
$L['marketimages_drafts_hint'] = 'Images uploaded into the "add item" form of an item that was never saved (older than one hour). Cleaned automatically after a day.';
$L['marketimages_drafts_run'] = 'Delete drafts';
$L['marketimages_cleanup'] = 'Orphan cleanup';
$L['marketimages_cleanup_hint'] = 'Removes images of items that no longer exist.';
$L['marketimages_filter_iid'] = 'Item ID';
$L['marketimages_draft'] = 'Draft (item not saved)';
$L['marketimages_type_cover'] = 'Cover';
$L['marketimages_type_photo'] = 'Photo tiles';
$L['marketimages_type_slider'] = 'Slider';
$L['marketimages_gallery_hint'] = 'Hover to zoom, click to open';
$L['cfg_max_upload_mb'] = 'Max upload size per file (MB)';
$L['cfg_webp_quality'] = 'WebP quality (start value, 60-95)';
$L['cfg_max_output_kb'] = 'Target maximum size of a stored image (KB)';
$L['cfg_max_output_kb_hint'] = 'Quality is lowered automatically until the image fits';
$L['cfg_max_megapixels'] = 'Max source resolution (megapixels)';
$L['cfg_max_megapixels_hint'] = 'Protection from decompression bombs';
$L['cfg_thumb_size'] = 'Thumbnail size, longest side (px), 0 = none';
$L['cfg_use_imagick'] = 'Use Imagick for HEIC/HEIF, AVIF, TIFF when GD cannot read them';
$L['cfg_load_css'] = 'Load plugin CSS on every page';
$L['marketimages_err_unknown'] = 'Something went wrong. Please try again.';
$L['marketimages_err_auth'] = 'Please log in.';
$L['marketimages_err_forbidden'] = 'You are not allowed to do this.';
$L['marketimages_err_token'] = 'The security token has expired. Reload the page and try again.';
$L['marketimages_err_method'] = 'Bad request.';
$L['marketimages_err_too_large_php'] = 'The file is larger than the server allows (upload_max_filesize / post_max_size).';
$L['marketimages_err_too_large_cfg'] = 'The file is too large (max %d MB).';
$L['marketimages_err_partial'] = 'The upload was interrupted. Please try again.';
$L['marketimages_err_no_file'] = 'No file received.';
$L['marketimages_err_bad_name'] = 'Invalid file name.';
$L['marketimages_err_blacklisted'] = 'This file type is not allowed.';
$L['marketimages_err_bad_format'] = 'Unsupported image format.';
$L['marketimages_err_corrupt'] = 'The image is damaged or cannot be read.';
$L['marketimages_err_too_many_pixels'] = 'The image resolution is too high (max %d megapixels).';
$L['marketimages_err_too_small'] = 'The image is too small (min %d px on the longest side).';
$L['marketimages_err_heic_unsupported'] = 'HEIC/HEIF is not supported by this server. On iPhone choose Settings > Camera > Formats > Most Compatible, or upload a JPG.';
$L['marketimages_err_no_webp'] = 'The server has no WebP support (GD).';
$L['marketimages_err_quota'] = 'Limit reached: max %d images of this type.';
$L['marketimages_err_rate'] = 'Too many uploads. Try again later.';
$L['marketimages_err_drafts'] = 'Too many unsaved images. Save the form or try later.';
$L['marketimages_err_busy'] = 'The server is busy, try again in a moment.';
$L['marketimages_err_save_failed'] = 'The image could not be saved.';
$L['marketimages_err_internal'] = 'Internal server error while processing the request.';
$L['marketimages_err_bad_type'] = 'Unknown image type.';
$L['marketimages_err_not_found'] = 'Image not found.';
$L['marketimages_err_bad_order'] = 'Invalid order.';
$L['marketimages_err_type_code'] = 'The code must start with a letter and contain only a-z, 0-9 and _ (2-32 chars).';
$L['marketimages_err_type_ratio'] = 'Invalid aspect ratio.';
$L['marketimages_err_type_exists'] = 'A type with this code already exists.';
$L['marketimages_saved'] = 'Saved';
$L['marketimages_removed_n'] = 'Removed images: %d';
$L['marketimages_stat_images'] = 'Images';
$L['marketimages_stat_images_short'] = 'img.';
$L['marketimages_caps'] = 'Server capabilities';
$L['marketimages_cap_fail'] = 'Problem';
$L['marketimages_cap_none'] = 'Not available';
$L['marketimages_max_upload'] = 'Max upload size';
$L['marketimages_formats'] = 'Accepted formats';
$L['marketimages_whitelist'] = 'Whitelist (extensions)';
$L['marketimages_blacklist'] = 'Blacklist (always rejected)';
$L['marketimages_types'] = 'Image types';
$L['marketimages_code'] = 'Code';
$L['marketimages_name'] = 'Title';
$L['marketimages_width'] = 'Max width';
$L['marketimages_height'] = 'Max height';
$L['marketimages_ratio'] = 'Aspect ratio';
$L['marketimages_max_items'] = 'Max images';
$L['marketimages_minpx'] = 'Min size';
$L['marketimages_shape'] = 'Shape';
$L['marketimages_sort'] = 'Order';
$L['marketimages_on'] = 'On';
$L['marketimages_confirm_type_remove'] = 'Delete this type with ALL its images?';
$L['marketimages_recent'] = 'Latest uploads';
$L['marketimages_confirm_delete'] = 'Delete this image?';
$L['marketimages_shape_circle'] = 'Circle';
$L['marketimages_shape_rounded'] = 'Rounded';
$L['marketimages_shape_rect'] = 'Rectangle';
$L['marketimages_ratio_free'] = 'Free';
$L['marketimages_drop_title'] = 'Drop an image here, paste it, or';
$L['marketimages_choose'] = 'Choose file';
$L['marketimages_camera'] = 'Take photo';
$L['marketimages_up_to'] = 'up to';
$L['marketimages_js_view'] = 'View';
$L['marketimages_js_primary'] = 'Primary';
$L['marketimages_js_left'] = 'Move left';
$L['marketimages_js_right'] = 'Move right';
$L['marketimages_js_setprimary'] = 'Make primary';
$L['marketimages_js_caption'] = 'Edit caption';
$L['marketimages_js_captionph'] = 'Caption';
$L['marketimages_js_delete'] = 'Delete';
$L['marketimages_js_cancel'] = 'Cancel';
$L['marketimages_js_apply'] = 'Apply';
$L['marketimages_js_croptitle'] = 'Adjust the image';
$L['marketimages_js_rotl'] = 'Rotate left';
$L['marketimages_js_rotr'] = 'Rotate right';
$L['marketimages_js_zoom'] = 'Zoom';
$L['marketimages_js_crophint'] = 'Drag to move, scroll or pinch to zoom';
$L['marketimages_js_toolarge'] = 'File is too large (max {max} MB)';
$L['marketimages_js_notimage'] = 'This is not an image';
$L['marketimages_js_optimizing'] = 'Optimizing...';
$L['marketimages_js_uploading'] = 'Uploading...';
$L['marketimages_js_server'] = 'Server will convert it';
$L['marketimages_js_saved'] = 'Saved';
$L['marketimages_js_dup'] = 'This image is already uploaded';
$L['marketimages_js_confirm'] = 'Delete this image?';
$L['marketimages_js_quota'] = 'Limit reached: max {max} images';
$L['marketimages_js_counter'] = '{n} / {max}';
$L['marketimages_js_network'] = 'Network error. Check your connection.';
$L['marketimages_js_deleted'] = 'Deleted';
$L['marketimages_gallery_prev'] = 'Previous photo';
$L['marketimages_gallery_next'] = 'Next photo';
$L['marketimages_cleanup_run'] = 'Clean up';

// Admin tabs and import from attacher (1.1.0)
$L['marketimages_tab_overview'] = 'Overview';
$L['marketimages_tab_types'] = 'Image types';
$L['marketimages_tab_formats'] = 'Formats';
$L['marketimages_tab_import'] = 'Import from attacher';
$L['marketimages_tab_maint'] = 'Maintenance';
$L['marketimages_tab_recent'] = 'Latest uploads';
$L['marketimages_err_file_missing'] = 'The source file was not found on disk.';
$L['marketimages_err_bad_path'] = 'Invalid file path.';
$L['marketimages_err_attacher_missing'] = 'The attacher plugin table was not found.';
$L['marketimages_imp_title'] = 'Import images from the attacher plugin';
$L['marketimages_imp_intro'] = 'Market images (att_area = market, att_img = 1) are moved into the chosen type. Each image goes through the usual processing: WebP conversion, downscaling, thumbnail, minimum size and type limit checks.';
$L['marketimages_imp_safe'] = 'Attacher files and records are only read: they are never changed or deleted. The import can be interrupted and run again: images that were already imported are recognised and skipped.';
$L['marketimages_imp_images'] = 'Images to import';
$L['marketimages_imp_items'] = 'Items';
$L['marketimages_imp_already'] = 'Already imported';
$L['marketimages_imp_orphans'] = 'Without an existing item';
$L['marketimages_imp_skipped'] = 'Skipped as non-images';
$L['marketimages_imp_type'] = 'Target type';
$L['marketimages_imp_start'] = 'Start import';
$L['marketimages_imp_stop'] = 'Pause';
$L['marketimages_imp_reset'] = 'Reset progress';
$L['marketimages_imp_rescan'] = 'Recount';
$L['marketimages_imp_c_imported'] = 'Imported';
$L['marketimages_imp_c_exists'] = 'Already there';
$L['marketimages_imp_c_quota'] = 'Type limit';
$L['marketimages_imp_c_missing'] = 'No file';
$L['marketimages_imp_c_small'] = 'Too small';
$L['marketimages_imp_c_failed'] = 'Errors';
$L['marketimages_imp_howto'] = 'For a single-image type (e.g. cover) the first image of the item in attacher order is taken, the rest are counted as "Type limit". To import the remaining photos run the import again into another type (e.g. photo).';
$L['marketimages_imp_problems'] = 'Problem files';
$L['marketimages_imp_item'] = 'Item';
$L['marketimages_imp_file'] = 'File';
$L['marketimages_imp_reason'] = 'Reason';
$L['marketimages_imp_missing'] = 'The attacher plugin table was not found: nothing to import.';
$L['marketimages_imp_js_start'] = 'Start import';
$L['marketimages_imp_js_resume'] = 'Resume';
$L['marketimages_imp_js_running'] = 'Importing...';
$L['marketimages_imp_js_paused'] = 'Paused';
$L['marketimages_imp_js_finished'] = 'Import finished';
$L['marketimages_imp_js_scanned'] = 'Images found';
$L['marketimages_imp_js_error'] = 'Error';
$L['marketimages_imp_js_more'] = 'More problem files (not shown)';
$L['marketimages_imp_js_no_type'] = 'Choose the target type';
$L['marketimages_imp_js_confirm_reset'] = 'Reset progress? Images already imported stay, a new run will skip them.';
$L['marketimages_imp_js_resume_hint'] = 'The previous import can be resumed.';
$L['marketimages_imp_js_paused_hint'] = 'Press "Resume" to retry the step.';

// 1.1.0: limits in the settings
$L['cfg_max_tiles'] = 'Max number of images for photo tiles';
$L['cfg_max_tiles_hint'] = 'For types with the view tiles / amazon and more than one image. 0 = use the number set in the type itself (tab "Image types"). The import from attacher ignores this limit';
$L['cfg_max_slider'] = 'Max number of images for the slider';
$L['cfg_max_slider_hint'] = 'For types with the view carousel and more than one image. 0 = use the number set in the type itself. The import from attacher ignores this limit';
$L['marketimages_types_cfg_note'] = 'For types with several images the number comes from the plugin settings (tiles and slider) when it is above 0. A cover always has one image. The import from attacher ignores the limit.';

// 1.2.0: upload by URL (edit form only)
$L['marketimages_url_label'] = 'Image URL';
$L['marketimages_url_placeholder'] = 'or paste an image link: https://…';
$L['marketimages_url_button'] = 'Upload from URL';
$L['marketimages_js_urlbad'] = 'Enter a valid link (https://…)';
$L['marketimages_js_fetching'] = 'Downloading…';
$L['marketimages_err_url_bad'] = 'Invalid link. Use an address like https://example.com/image.jpg without a login and password.';
$L['marketimages_err_url_http'] = 'Only https:// links are allowed.';
$L['marketimages_err_url_port'] = 'Only the standard ports (80 and 443) are allowed.';
$L['marketimages_err_url_private'] = 'Could not get an image from this link.';
$L['marketimages_err_url_dns'] = 'Could not get an image from this link.';
$L['marketimages_err_url_fetch'] = 'Could not get an image from this link.';
$L['marketimages_err_url_redirect'] = 'Could not get an image from this link.';
$L['marketimages_err_url_timeout'] = 'The image server takes too long to respond.';
$L['marketimages_err_url_http_code'] = 'The image server answered with an error (HTTP %d).';
$L['marketimages_err_url_nocurl'] = 'The cURL extension is missing on the server.';
$L['marketimages_err_url_disabled'] = 'Upload by URL is turned off.';
$L['marketimages_err_url_edit_only'] = 'Upload by URL is available only when editing a saved item.';
$L['cfg_url_upload'] = 'Upload an image by URL (edit form only)';
$L['cfg_url_upload_hint'] = 'The server downloads the image itself: public addresses only, IP pinning, size limit, redirects re-checked. Not available in the add-item form.';
$L['cfg_url_http'] = 'Also allow http:// links';
$L['cfg_url_http_hint'] = 'Default: https:// only.';
$L['cfg_url_per_hour'] = 'Downloads by URL per user per hour';
$L['cfg_url_per_hour_hint'] = '0 = unlimited.';

// 1.1.1: size of the final image next to the thumbnail
$L['marketimages_js_metatitle'] = 'Size of the final image (the thumbnail is smaller)';
