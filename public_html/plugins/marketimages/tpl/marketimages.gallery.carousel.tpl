<!-- BEGIN: MAIN -->
<!--
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.gallery.carousel.tpl
 *
 * Path:     plugins/marketimages/tpl/marketimages.gallery.carousel.tpl
 * Purpose:  Gallery template #2 "carousel": one big image with prev/next buttons, swipe and keyboard arrows,
 *           and ONE row of thumbnails below. A click on the big image opens the Fancybox lightbox on that slide.
 *           Behaviour: js/marketimages.gallery.js. Without JS the first image is shown, without Fancybox
 *           the image opens in a new tab.
 *           A theme can override this file: themes/<theme>/plugins/marketimages/marketimages.gallery.carousel.tpl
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
<div class="mim-carousel mim-gallery-{GAL_CODE}" data-mim-bind="{GAL_BIND}" data-mim-carousel tabindex="0" role="region" aria-roledescription="carousel">
	<div class="mim-carousel-main">
		<div class="mim-carousel-stage">
			<!-- BEGIN: SLIDE -->
			<a class="mim-slide{ITEM_ACTIVE}" href="{ITEM_SRC}" data-fancybox="{GAL_ID}" data-caption="{ITEM_CAPTION}" data-thumb-src="{ITEM_THUMB}" data-thumb="{ITEM_THUMB}" target="_blank" rel="noopener">
				<img src="{ITEM_SRC}" alt="{ITEM_ALT}" width="{ITEM_W}" height="{ITEM_H}" decoding="async"<!-- IF {ITEM_INDEX} > 0 --> loading="lazy"<!-- ENDIF -->>
			</a>
			<!-- END: SLIDE -->
		</div>
		<!-- IF {GAL_COUNT} > 1 -->
		<button type="button" class="mim-carousel-nav mim-carousel-prev" data-mim-prev aria-label="{GAL_PREV}">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
		</button>
		<button type="button" class="mim-carousel-nav mim-carousel-next" data-mim-next aria-label="{GAL_NEXT}">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
		</button>
		<!-- ENDIF -->
		<span class="mim-carousel-counter" data-mim-counter>1 / {GAL_COUNT}</span>
	</div>
	<div class="mim-carousel-caption" data-mim-caption aria-live="polite"></div>
	<!-- IF {GAL_COUNT} > 1 -->
	<div class="mim-thumbs" data-mim-thumbs role="tablist">
		<!-- BEGIN: THUMB -->
		<button type="button" class="mim-thumb{ITEM_ACTIVE}" data-mim-thumb="{ITEM_INDEX}" role="tab" aria-label="{ITEM_NUM} / {GAL_COUNT}">
			<img src="{ITEM_THUMB}" alt="" loading="lazy" decoding="async">
		</button>
		<!-- END: THUMB -->
	</div>
	<!-- ENDIF -->
</div>
<!-- END: MAIN -->
