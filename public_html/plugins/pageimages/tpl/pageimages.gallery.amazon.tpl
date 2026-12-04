<!--
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.gallery.amazon.tpl
 *
 * Path:     plugins/pageimages/tpl/pageimages.gallery.amazon.tpl
 * Purpose:  Gallery template #3 "product page": a vertical rail of thumbnails on the left, a big image with hover zoom
 *           on the right (thumbnails switch the image on hover or click). A click on the big image opens the Fancybox
 *           lightbox on that slide. On phones the rail moves below the image and the image supports swipe.
 *           Behaviour: js/pageimages.gallery.js. Without JS the first image is shown, without Fancybox the image
 *           opens in a new tab.
 *           A theme can override this file: themes/<theme>/plugins/pageimages/pageimages.gallery.amazon.tpl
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
-->
<!-- BEGIN: MAIN -->
<div class="pim-amazon pim-gallery-{GAL_CODE}" data-pim-bind="{GAL_BIND}" data-pim-amazon tabindex="0" role="region" aria-roledescription="carousel">
	<!-- IF {GAL_COUNT} > 1 -->
	<div class="pim-amazon-rail" data-pim-thumbs role="tablist" aria-orientation="vertical">
		<!-- BEGIN: THUMB -->
		<button type="button" class="pim-thumb{ITEM_ACTIVE}" data-pim-thumb="{ITEM_INDEX}" role="tab" aria-label="{ITEM_NUM} / {GAL_COUNT}">
			<img src="{ITEM_THUMB}" alt="" loading="lazy" decoding="async">
		</button>
		<!-- END: THUMB -->
	</div>
	<!-- ENDIF -->
	<div class="pim-amazon-main">
		<div class="pim-amazon-stage" data-pim-stage>
			<!-- BEGIN: SLIDE -->
			<a class="pim-slide{ITEM_ACTIVE}" data-pim-slide href="{ITEM_SRC}" data-fancybox="{GAL_ID}" data-caption="{ITEM_CAPTION}" data-thumb-src="{ITEM_THUMB}" data-thumb="{ITEM_THUMB}" target="_blank" rel="noopener">
				<img src="{ITEM_SRC}" alt="{ITEM_ALT}" width="{ITEM_W}" height="{ITEM_H}" decoding="async"<!-- IF {ITEM_INDEX} > 0 --> loading="lazy"<!-- ENDIF -->>
			</a>
			<!-- END: SLIDE -->
		</div>
		<div class="pim-carousel-caption" data-pim-caption aria-live="polite"></div>
		<div class="pim-amazon-hint">{GAL_HINT} <span data-pim-counter>1 / {GAL_COUNT}</span></div>
	</div>
</div>
<!-- END: MAIN -->
