<!--
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.widget.tpl
 *
 * Path:     plugins/pageimages/tpl/pageimages.widget.tpl
 * Purpose:  Upload widget for the profile / user edit pages (Bootstrap 5.3 markup, no Bootstrap JS needed):
 *           profile header preview, one card per image type with drag&drop zone, queue, grid of images,
 *           crop dialog, lightbox and toast container. The UI is driven by js/pageimages.js,
 *           the item / queue markup lives in the <template> elements below, so a theme can restyle it.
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
<div class="pim" data-pim="{PIM_CONFIG}">
	<!-- IF {PIM_DRAFT} --><input type="hidden" name="pimg_draft" value="{PIM_DRAFT}"><!-- ENDIF -->

	<div class="row g-3">
		<!-- BEGIN: TYPE -->
		<div class="col-12">
			<section class="card pim-card" data-pim-type="{TYPE_CODE}">
				<div class="card-header d-flex justify-content-between align-items-center">
					<h3 class="h6 mb-0">{TYPE_TITLE}</h3>
					<span class="badge text-bg-secondary" data-pim-counter></span>
				</div>
				<div class="card-body">
					<div class="pim-drop" data-pim-drop tabindex="0" role="button" aria-label="{PHP.L.pageimages_drop_title}">
						<span class="pim-drop-icon" data-icon="upload"></span>
						<div class="pim-drop-title">{PHP.L.pageimages_drop_title}</div>
						<div class="pim-drop-hint">
							{TYPE_WIDTH}&times;{TYPE_HEIGHT}px &middot; JPG, PNG, WebP, GIF, AVIF, HEIC &middot; {PHP.L.pageimages_up_to} {PIM_MAX_MB} MB
						</div>
						<div class="pim-drop-actions">
							<button type="button" class="btn btn-primary btn-sm" data-pim-choose><span data-icon="upload"></span> {PHP.L.pageimages_choose}</button>
							<button type="button" class="btn btn-outline-secondary btn-sm" data-pim-camera hidden><span data-icon="camera"></span> {PHP.L.pageimages_camera}</button>
						</div>
					</div>
					<input type="file" class="d-none" data-pim-input accept="{PIM_ACCEPT}" tabindex="-1">
					<input type="file" class="d-none" data-pim-camera-input accept="image/*" capture="environment" tabindex="-1">

					<!-- IF {PIM_URL_ON} -->
					<div class="pim-url input-group input-group-sm mt-2" data-pim-url>
						<input type="url" class="form-control" data-pim-url-input maxlength="2048" placeholder="{PHP.L.pageimages_url_placeholder}" aria-label="{PHP.L.pageimages_url_label}" autocomplete="off" inputmode="url">
						<button type="button" class="btn btn-outline-primary" data-pim-url-btn><span data-icon="upload"></span> {PHP.L.pageimages_url_button}</button>
					</div>
					<!-- ENDIF -->

					<div class="pim-queue" data-pim-queue></div>
					<div class="pim-grid" data-pim-grid></div>
				</div>
			</section>
		</div>
		<!-- END: TYPE -->
	</div>

	<!-- Item markup (one image) -->
	<template data-pim-tpl="item">
		<figure class="pim-item" draggable="true">
			<button type="button" class="pim-item-view" data-act="view" title="{PHP.L.pageimages_js_view}"><img class="pim-item-img" alt=""></button>
			<span class="pim-item-badge badge text-bg-primary" hidden>&#9733; {PHP.L.pageimages_js_primary}</span>
			<div class="pim-item-bar btn-group btn-group-sm" role="group">
				<button type="button" class="btn btn-light" data-act="left" title="{PHP.L.pageimages_js_left}"><span data-icon="left"></span></button>
				<button type="button" class="btn btn-light" data-act="right" title="{PHP.L.pageimages_js_right}"><span data-icon="right"></span></button>
				<button type="button" class="btn btn-light" data-act="primary" title="{PHP.L.pageimages_js_setprimary}"><span data-icon="star"></span></button>
				<button type="button" class="btn btn-light" data-act="caption" title="{PHP.L.pageimages_js_caption}"><span data-icon="pencil"></span></button>
				<button type="button" class="btn btn-light text-danger" data-act="delete" title="{PHP.L.pageimages_js_delete}"><span data-icon="trash"></span></button>
			</div>
			<figcaption class="pim-item-caption"></figcaption>
			<div class="pim-item-meta"></div>
		</figure>
	</template>

	<!-- Upload queue row -->
	<template data-pim-tpl="queue">
		<div class="pim-q">
			<div class="d-flex justify-content-between align-items-center gap-2 mb-1">
				<span class="pim-q-name small text-truncate"></span>
				<span class="pim-q-state small text-body-secondary"></span>
				<button type="button" class="btn-close btn-sm" aria-label="{PHP.L.pageimages_js_cancel}"></button>
			</div>
			<div class="progress" style="height:6px"><div class="progress-bar" role="progressbar" style="width:0"></div></div>
		</div>
	</template>

	<!-- Crop dialog -->
	<div class="pim-modal" data-pim-crop hidden role="dialog" aria-modal="true" aria-labelledby="pim-crop-title">
		<div class="pim-modal-dialog">
			<div class="pim-modal-head">
				<h4 class="h6 mb-0" id="pim-crop-title" data-pim-crop-title>{PHP.L.pageimages_js_croptitle}</h4>
				<button type="button" class="btn-close" data-pim-crop-cancel aria-label="{PHP.L.pageimages_js_cancel}"></button>
			</div>
			<div class="pim-stage" data-pim-stage><canvas></canvas></div>
			<div class="pim-modal-tools">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-pim-rot="-1" title="{PHP.L.pageimages_js_rotl}"><span data-icon="rotl"></span></button>
				<input type="range" class="form-range" min="0" max="100" value="0" step="1" data-pim-zoom aria-label="{PHP.L.pageimages_js_zoom}">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-pim-rot="1" title="{PHP.L.pageimages_js_rotr}"><span data-icon="rotr"></span></button>
			</div>
			<div class="pim-modal-foot">
				<span class="small text-body-secondary me-auto">{PHP.L.pageimages_js_crophint}</span>
				<button type="button" class="btn btn-outline-secondary btn-sm" data-pim-crop-cancel>{PHP.L.pageimages_js_cancel}</button>
				<button type="button" class="btn btn-primary btn-sm" data-pim-crop-ok>{PHP.L.pageimages_js_apply}</button>
			</div>
		</div>
	</div>

	<!-- Lightbox -->
	<div class="pim-modal pim-lightbox" data-pim-lightbox hidden role="dialog" aria-modal="true">
		<button type="button" class="btn-close btn-close-white" data-pim-lightbox-close aria-label="{PHP.L.pageimages_js_cancel}"></button>
		<img src="" alt="">
	</div>

	<div class="pim-toasts" data-pim-toasts aria-live="polite"></div>
</div>
<!-- END: MAIN -->
