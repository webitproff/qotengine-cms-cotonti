<!-- BEGIN: MAIN -->
<!--
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.gallery.carousel.tpl
 *
 * Path:     plugins/pageimages/tpl/pageimages.gallery.carousel.tpl
 * Purpose:  Gallery template #2 "carousel": one big image with prev/next buttons, swipe and keyboard arrows,
 *           and ONE row of thumbnails below. A click on the big image opens the Fancybox lightbox on that slide.
 *           Behaviour: js/pageimages.gallery.js. Without JS the first image is shown, without Fancybox
 *           the image opens in a new tab.
 *           A theme can override this file: themes/<theme>/plugins/pageimages/pageimages.gallery.carousel.tpl
 *
 * Source and updates   https://github.com/webitproff/pageimages-cotonti
 *
 * Date: Nov 28, 2026
 *
 * @package pageimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
-->
<div class="pim-carousel pim-gallery-{GAL_CODE}" data-pim-bind="{GAL_BIND}" data-pim-carousel tabindex="0" role="region" aria-roledescription="carousel">
	<div class="pim-carousel-main">
		<div class="pim-carousel-stage">
			<!-- BEGIN: SLIDE -->
			<a class="pim-slide{ITEM_ACTIVE}" href="{ITEM_SRC}" data-fancybox="{GAL_ID}" data-caption="{ITEM_CAPTION}" data-thumb-src="{ITEM_THUMB}" data-thumb="{ITEM_THUMB}" target="_blank" rel="noopener">
				<img src="{ITEM_SRC}" alt="{ITEM_ALT}" width="{ITEM_W}" height="{ITEM_H}" decoding="async"<!-- IF {ITEM_INDEX} > 0 --> loading="lazy"<!-- ENDIF -->>
			</a>
			<!-- END: SLIDE -->
		</div>
		<!-- IF {GAL_COUNT} > 1 -->
		<button type="button" class="pim-carousel-nav pim-carousel-prev" data-pim-prev aria-label="{GAL_PREV}">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
		</button>
		<button type="button" class="pim-carousel-nav pim-carousel-next" data-pim-next aria-label="{GAL_NEXT}">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
		</button>
		<!-- ENDIF -->
		<span class="pim-carousel-counter" data-pim-counter>1 / {GAL_COUNT}</span>
	</div>
	<div class="pim-carousel-caption" data-pim-caption aria-live="polite"></div>
	<!-- IF {GAL_COUNT} > 1 -->
	<div class="pim-thumbs" data-pim-thumbs role="tablist">
		<!-- BEGIN: THUMB -->
		<button type="button" class="pim-thumb{ITEM_ACTIVE}" data-pim-thumb="{ITEM_INDEX}" role="tab" aria-label="{ITEM_NUM} / {GAL_COUNT}">
			<img src="{ITEM_THUMB}" alt="" loading="lazy" decoding="async">
		</button>
		<!-- END: THUMB -->
	</div>
	<!-- ENDIF -->
</div>
<!-- END: MAIN -->
