<?php
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.en.lang.php
 *
 * Path:     plugins/pageimages/lang/pageimages.en.lang.php
 * Purpose:  English language file (plugin info, settings, admin panel, widget, error messages, JS strings)
 *
 * Source and updates   https://github.com/webitproff/pageimages-cotonti
 *
 * Date: Dec 2, 2026
 *
 * @package pageimages
 * @version 1.2.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

$L['info_name'] = 'Page Images (cover, tiles, slider)';
$L['info_desc'] = 'Images for pages of the page module: cover, photo tiles and slider with lightbox. In-browser crop, WebP conversion, own DB tables';
$L['pageimages_title'] = 'Page images';
$L['pageimages_help'] = 'Image types, statistics, server capabilities, moderation and maintenance.';
$L['cfg_uploads_per_hour'] = 'Max uploads per user per hour (0 = unlimited)';
$L['cfg_upload_dir'] = 'Upload directory (relative to the site root); files go to <directory>/<page id>/';
$L['cfg_load_css_hint'] = 'Needed for the cover, galleries and the upload form';
$L['cfg_gallery_tags'] = 'Build gallery HTML tags (GALLERY, GALLERY_TILES ...): on the page itself only / in every page tag set (lists too) / never';
$L['cfg_gallery_tags_hint'] = '"detail" is meant for the article page; in lists use the functions or the _THUMB_SRC tags. "never" - if you only use the functions';
$L['cfg_fancybox'] = 'Bind the Fancybox lightbox to gallery images';
$L['cfg_fancybox_hint'] = 'Fancybox must be connected by the theme. Turn off if the theme already binds [data-fancybox], otherwise a click opens two lightboxes';
$L['pageimages_stat_pages'] = 'Pages with images';
$L['pageimages_stat_drafts'] = 'drafts';
$L['pageimages_formats_hint'] = 'The lists are the $whitelist and $blacklist variables in inc/pageimages.image.php. Every image is converted to WebP, the original is not stored.';
$L['pageimages_types_hint'] = 'Max = 1: a new upload replaces the old one (cover). More than 1: a set with a primary image. View = default gallery template. Tags: {PAGE_IMAGES_CODE}, _SRC, _THUMB_SRC, _HAS, _COUNT, _GALLERY.';
$L['pageimages_view'] = 'View';
$L['pageimages_view_tiles'] = 'Tiles';
$L['pageimages_view_carousel'] = 'Carousel';
$L['pageimages_view_amazon'] = 'Product page';
$L['pageimages_drafts'] = 'Drafts';
$L['pageimages_drafts_hint'] = 'Images uploaded into the "add page" form of a page that was never saved (older than one hour). Cleaned automatically after a day.';
$L['pageimages_drafts_run'] = 'Delete drafts';
$L['pageimages_cleanup'] = 'Orphan cleanup';
$L['pageimages_cleanup_hint'] = 'Removes images of pages that no longer exist.';
$L['pageimages_filter_pid'] = 'Page ID';
$L['pageimages_draft'] = 'Draft (page not saved)';
$L['pageimages_type_cover'] = 'Cover';
$L['pageimages_type_photo'] = 'Photo tiles';
$L['pageimages_type_slider'] = 'Slider';
$L['pageimages_gallery_hint'] = 'Hover to zoom, click to open';
$L['cfg_max_upload_mb'] = 'Max upload size per file (MB)';
$L['cfg_webp_quality'] = 'WebP quality (start value, 60-95)';
$L['cfg_max_output_kb'] = 'Target maximum size of a stored image (KB)';
$L['cfg_max_output_kb_hint'] = 'Quality is lowered automatically until the image fits';
$L['cfg_max_megapixels'] = 'Max source resolution (megapixels)';
$L['cfg_max_megapixels_hint'] = 'Protection from decompression bombs';
$L['cfg_thumb_size'] = 'Thumbnail size, longest side (px), 0 = none';
$L['cfg_use_imagick'] = 'Use Imagick for HEIC/HEIF, AVIF, TIFF when GD cannot read them';
$L['cfg_load_css'] = 'Load plugin CSS on every page';
$L['pageimages_err_unknown'] = 'Something went wrong. Please try again.';
$L['pageimages_err_auth'] = 'Please log in.';
$L['pageimages_err_forbidden'] = 'You are not allowed to do this.';
$L['pageimages_err_token'] = 'The security token has expired. Reload the page and try again.';
$L['pageimages_err_method'] = 'Bad request.';
$L['pageimages_err_too_large_php'] = 'The file is larger than the server allows (upload_max_filesize / post_max_size).';
$L['pageimages_err_too_large_cfg'] = 'The file is too large (max %d MB).';
$L['pageimages_err_partial'] = 'The upload was interrupted. Please try again.';
$L['pageimages_err_no_file'] = 'No file received.';
$L['pageimages_err_bad_name'] = 'Invalid file name.';
$L['pageimages_err_blacklisted'] = 'This file type is not allowed.';
$L['pageimages_err_bad_format'] = 'Unsupported image format.';
$L['pageimages_err_corrupt'] = 'The image is damaged or cannot be read.';
$L['pageimages_err_too_many_pixels'] = 'The image resolution is too high (max %d megapixels).';
$L['pageimages_err_too_small'] = 'The image is too small (min %d px on the longest side).';
$L['pageimages_err_heic_unsupported'] = 'HEIC/HEIF is not supported by this server. On iPhone choose Settings > Camera > Formats > Most Compatible, or upload a JPG.';
$L['pageimages_err_no_webp'] = 'The server has no WebP support (GD).';
$L['pageimages_err_quota'] = 'Limit reached: max %d images of this type.';
$L['pageimages_err_rate'] = 'Too many uploads. Try again later.';
$L['pageimages_err_drafts'] = 'Too many unsaved images. Save the form or try later.';
$L['pageimages_err_busy'] = 'The server is busy, try again in a moment.';
$L['pageimages_err_save_failed'] = 'The image could not be saved.';
$L['pageimages_err_internal'] = 'Internal server error while processing the request.';
$L['pageimages_err_bad_type'] = 'Unknown image type.';
$L['pageimages_err_not_found'] = 'Image not found.';
$L['pageimages_err_bad_order'] = 'Invalid order.';
$L['pageimages_err_type_code'] = 'The code must start with a letter and contain only a-z, 0-9 and _ (2-32 chars).';
$L['pageimages_err_type_ratio'] = 'Invalid aspect ratio.';
$L['pageimages_err_type_exists'] = 'A type with this code already exists.';
$L['pageimages_saved'] = 'Saved';
$L['pageimages_removed_n'] = 'Removed images: %d';
$L['pageimages_stat_images'] = 'Images';
$L['pageimages_stat_images_short'] = 'img.';
$L['pageimages_stat_disk'] = 'Disk space';
$L['pageimages_stat_saved'] = 'Saved vs. originals';
$L['pageimages_caps'] = 'Server capabilities';
$L['pageimages_cap_fail'] = 'Problem';
$L['pageimages_cap_none'] = 'Not available';
$L['pageimages_max_upload'] = 'Max upload size';
$L['pageimages_formats'] = 'Accepted formats';
$L['pageimages_whitelist'] = 'Whitelist (extensions)';
$L['pageimages_blacklist'] = 'Blacklist (always rejected)';
$L['pageimages_types'] = 'Image types';
$L['pageimages_code'] = 'Code';
$L['pageimages_name'] = 'Title';
$L['pageimages_width'] = 'Max width';
$L['pageimages_height'] = 'Max height';
$L['pageimages_ratio'] = 'Aspect ratio';
$L['pageimages_max_items'] = 'Max images';
$L['pageimages_minpx'] = 'Min size';
$L['pageimages_shape'] = 'Shape';
$L['pageimages_sort'] = 'Order';
$L['pageimages_on'] = 'On';
$L['pageimages_confirm_type_remove'] = 'Delete this type with ALL its images?';
$L['pageimages_recent'] = 'Latest uploads';
$L['pageimages_original'] = 'original size and format';
$L['pageimages_confirm_delete'] = 'Delete this image?';
$L['pageimages_shape_circle'] = 'Circle';
$L['pageimages_shape_rounded'] = 'Rounded';
$L['pageimages_shape_rect'] = 'Rectangle';
$L['pageimages_ratio_free'] = 'Free';
$L['pageimages_drop_title'] = 'Drop an image here, paste it, or';
$L['pageimages_choose'] = 'Choose file';
$L['pageimages_camera'] = 'Take photo';
$L['pageimages_up_to'] = 'up to';
$L['pageimages_js_view'] = 'View';
$L['pageimages_js_primary'] = 'Primary';
$L['pageimages_js_left'] = 'Move left';
$L['pageimages_js_right'] = 'Move right';
$L['pageimages_js_setprimary'] = 'Make primary';
$L['pageimages_js_caption'] = 'Edit caption';
$L['pageimages_js_captionph'] = 'Caption';
$L['pageimages_js_delete'] = 'Delete';
$L['pageimages_js_cancel'] = 'Cancel';
$L['pageimages_js_apply'] = 'Apply';
$L['pageimages_js_croptitle'] = 'Adjust the image';
$L['pageimages_js_rotl'] = 'Rotate left';
$L['pageimages_js_rotr'] = 'Rotate right';
$L['pageimages_js_zoom'] = 'Zoom';
$L['pageimages_js_crophint'] = 'Drag to move, scroll or pinch to zoom';
$L['pageimages_js_toolarge'] = 'File is too large (max {max} MB)';
$L['pageimages_js_notimage'] = 'This is not an image';
$L['pageimages_js_optimizing'] = 'Optimizing...';
$L['pageimages_js_uploading'] = 'Uploading...';
$L['pageimages_js_server'] = 'Server will convert it';
$L['pageimages_js_saved'] = 'Saved';
$L['pageimages_js_dup'] = 'This image is already uploaded';
$L['pageimages_js_confirm'] = 'Delete this image?';
$L['pageimages_js_quota'] = 'Limit reached: max {max} images';
$L['pageimages_js_counter'] = '{n} / {max}';
$L['pageimages_js_network'] = 'Network error. Check your connection.';
$L['pageimages_js_deleted'] = 'Deleted';
$L['pageimages_gallery_prev'] = 'Previous photo';
$L['pageimages_gallery_next'] = 'Next photo';
$L['pageimages_cleanup_run'] = 'Clean up';

// Admin tabs and import from attacher (1.1.0)
$L['pageimages_tab_overview'] = 'Overview';
$L['pageimages_tab_types'] = 'Image types';
$L['pageimages_tab_formats'] = 'Formats';
$L['pageimages_tab_import'] = 'Import from attacher';
$L['pageimages_tab_maint'] = 'Maintenance';
$L['pageimages_tab_recent'] = 'Latest uploads';
$L['pageimages_err_file_missing'] = 'The source file was not found on disk.';
$L['pageimages_err_bad_path'] = 'Invalid file path.';
$L['pageimages_err_attacher_missing'] = 'The attacher plugin table was not found.';
$L['pageimages_imp_title'] = 'Import images from the attacher plugin';
$L['pageimages_imp_intro'] = 'Page images (att_area = page, att_img = 1) are moved into the chosen type. Each image goes through the usual processing: WebP conversion, downscaling, thumbnail, minimum size and type limit checks.';
$L['pageimages_imp_safe'] = 'Attacher files and records are only read: they are never changed or deleted. The import can be interrupted and run again: images that were already imported are recognised and skipped.';
$L['pageimages_imp_images'] = 'Images to import';
$L['pageimages_imp_pages'] = 'Pages';
$L['pageimages_imp_already'] = 'Already imported';
$L['pageimages_imp_orphans'] = 'Without an existing page';
$L['pageimages_imp_skipped'] = 'Skipped as non-images';
$L['pageimages_imp_type'] = 'Target type';
$L['pageimages_imp_start'] = 'Start import';
$L['pageimages_imp_stop'] = 'Pause';
$L['pageimages_imp_reset'] = 'Reset progress';
$L['pageimages_imp_rescan'] = 'Recount';
$L['pageimages_imp_c_imported'] = 'Imported';
$L['pageimages_imp_c_exists'] = 'Already there';
$L['pageimages_imp_c_quota'] = 'Type limit';
$L['pageimages_imp_c_missing'] = 'No file';
$L['pageimages_imp_c_small'] = 'Too small';
$L['pageimages_imp_c_failed'] = 'Errors';
$L['pageimages_imp_howto'] = 'For a single-image type (e.g. cover) the first image of the page in attacher order is taken, the rest are counted as "Type limit". To import the remaining photos run the import again into another type (e.g. photo).';
$L['pageimages_imp_problems'] = 'Problem files';
$L['pageimages_imp_page'] = 'Page';
$L['pageimages_imp_file'] = 'File';
$L['pageimages_imp_reason'] = 'Reason';
$L['pageimages_imp_missing'] = 'The attacher plugin table was not found: nothing to import.';
$L['pageimages_imp_js_start'] = 'Start import';
$L['pageimages_imp_js_resume'] = 'Resume';
$L['pageimages_imp_js_running'] = 'Importing...';
$L['pageimages_imp_js_paused'] = 'Paused';
$L['pageimages_imp_js_finished'] = 'Import finished';
$L['pageimages_imp_js_scanned'] = 'Images found';
$L['pageimages_imp_js_error'] = 'Error';
$L['pageimages_imp_js_more'] = 'More problem files (not shown)';
$L['pageimages_imp_js_no_type'] = 'Choose the target type';
$L['pageimages_imp_js_confirm_reset'] = 'Reset progress? Images already imported stay, a new run will skip them.';
$L['pageimages_imp_js_resume_hint'] = 'The previous import can be resumed.';
$L['pageimages_imp_js_paused_hint'] = 'Press "Resume" to retry the step.';

// 1.1.0: limits in the settings
$L['cfg_max_tiles'] = 'Max number of images for photo tiles';
$L['cfg_max_tiles_hint'] = 'For types with the view tiles / amazon and more than one image. 0 = use the number set in the type itself (tab "Image types"). The import from attacher ignores this limit';
$L['cfg_max_slider'] = 'Max number of images for the slider';
$L['cfg_max_slider_hint'] = 'For types with the view carousel and more than one image. 0 = use the number set in the type itself. The import from attacher ignores this limit';
$L['pageimages_types_cfg_note'] = 'For types with several images the number comes from the plugin settings (tiles and slider) when it is above 0. A cover always has one image. The import from attacher ignores the limit.';

// 1.2.0: upload by URL (edit form only)
$L['pageimages_url_label'] = 'Image URL';
$L['pageimages_url_placeholder'] = 'or paste an image link: https://…';
$L['pageimages_url_button'] = 'Upload from URL';
$L['pageimages_js_urlbad'] = 'Enter a valid link (https://…)';
$L['pageimages_js_fetching'] = 'Downloading…';
$L['pageimages_err_url_bad'] = 'Invalid link. Use an address like https://example.com/image.jpg without a login and password.';
$L['pageimages_err_url_http'] = 'Only https:// links are allowed.';
$L['pageimages_err_url_port'] = 'Only the standard ports (80 and 443) are allowed.';
$L['pageimages_err_url_private'] = 'Could not get an image from this link.';
$L['pageimages_err_url_dns'] = 'Could not get an image from this link.';
$L['pageimages_err_url_fetch'] = 'Could not get an image from this link.';
$L['pageimages_err_url_redirect'] = 'Could not get an image from this link.';
$L['pageimages_err_url_timeout'] = 'The image server takes too long to respond.';
$L['pageimages_err_url_http_code'] = 'The image server answered with an error (HTTP %d).';
$L['pageimages_err_url_nocurl'] = 'The cURL extension is missing on the server.';
$L['pageimages_err_url_disabled'] = 'Upload by URL is turned off.';
$L['pageimages_err_url_edit_only'] = 'Upload by URL is available only when editing a saved page.';
$L['cfg_url_upload'] = 'Upload an image by URL (edit form only)';
$L['cfg_url_upload_hint'] = 'The server downloads the image itself: public addresses only, IP pinning, size limit, redirects re-checked. Not available in the add-page form.';
$L['cfg_url_http'] = 'Also allow http:// links';
$L['cfg_url_http_hint'] = 'Default: https:// only.';
$L['cfg_url_per_hour'] = 'Downloads by URL per user per hour';
$L['cfg_url_per_hour_hint'] = '0 = unlimited.';
