<!--
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.gallery.amazon.tpl
 *
 * Path:     plugins/marketimages/tpl/marketimages.gallery.amazon.tpl
 * Purpose:  Gallery template #3 "product page": a vertical rail of thumbnails on the left, a big image with hover zoom
 *           on the right (thumbnails switch the image on hover or click). A click on the big image opens the Fancybox
 *           lightbox on that slide. On phones the rail moves below the image and the image supports swipe.
 *           Behaviour: js/marketimages.gallery.js. Without JS the first image is shown, without Fancybox the image
 *           opens in a new tab.
 *           A theme can override this file: themes/<theme>/plugins/marketimages/marketimages.gallery.amazon.tpl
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
-->
<!-- BEGIN: MAIN -->
<div class="mim-amazon mim-gallery-{GAL_CODE}" data-mim-bind="{GAL_BIND}" data-mim-amazon tabindex="0" role="region" aria-roledescription="carousel">
	<!-- IF {GAL_COUNT} > 1 -->
	<div class="mim-amazon-rail" data-mim-thumbs role="tablist" aria-orientation="vertical">
		<!-- BEGIN: THUMB -->
		<button type="button" class="mim-thumb{ITEM_ACTIVE}" data-mim-thumb="{ITEM_INDEX}" role="tab" aria-label="{ITEM_NUM} / {GAL_COUNT}">
			<img src="{ITEM_THUMB}" alt="" loading="lazy" decoding="async">
		</button>
		<!-- END: THUMB -->
	</div>
	<!-- ENDIF -->
	<div class="mim-amazon-main">
		<div class="mim-amazon-stage" data-mim-stage>
			<!-- BEGIN: SLIDE -->
			<a class="mim-slide{ITEM_ACTIVE}" data-mim-slide href="{ITEM_SRC}" data-fancybox="{GAL_ID}" data-caption="{ITEM_CAPTION}" data-thumb-src="{ITEM_THUMB}" data-thumb="{ITEM_THUMB}" target="_blank" rel="noopener">
				<img src="{ITEM_SRC}" alt="{ITEM_ALT}" width="{ITEM_W}" height="{ITEM_H}" decoding="async"<!-- IF {ITEM_INDEX} > 0 --> loading="lazy"<!-- ENDIF -->>
			</a>
			<!-- END: SLIDE -->
		</div>
		<div class="mim-carousel-caption" data-mim-caption aria-live="polite"></div>
		<div class="mim-amazon-hint">{GAL_HINT} <span data-mim-counter>1 / {GAL_COUNT}</span></div>
	</div>
</div>
<!-- END: MAIN -->
