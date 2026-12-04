<!--
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.gallery.tiles.tpl
 *
 * Path:     plugins/marketimages/tpl/marketimages.gallery.tiles.tpl
 * Purpose:  Gallery template #1 "tiles": grid of square thumbnails. A click opens the Fancybox lightbox
 *           (slide with arrows / swipe). Fancybox must be loaded by the theme. Without Fancybox the image opens in a new tab.
 *           A theme can override this file: themes/<theme>/plugins/marketimages/marketimages.gallery.tiles.tpl
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Nov 28, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
-->
<!-- BEGIN: MAIN -->
<div class="mim-gallery mim-gallery-tiles mim-gallery-{GAL_CODE}" data-mim-bind="{GAL_BIND}">
	<!-- BEGIN: ITEM -->
	<figure class="mim-gallery-item">
		<a href="{ITEM_SRC}" data-fancybox="{GAL_ID}" data-caption="{ITEM_CAPTION}" data-thumb-src="{ITEM_THUMB}" data-thumb="{ITEM_THUMB}" title="{ITEM_ALT}" target="_blank" rel="noopener">
			{ITEM_IMG}
		</a>
		<figcaption>{ITEM_CAPTION}</figcaption>
	</figure>
	<!-- END: ITEM -->
</div>
<!-- END: MAIN -->
