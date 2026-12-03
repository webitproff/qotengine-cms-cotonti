<!-- BEGIN: MAIN -->
<!--
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.widget.tpl
 *
 * Path:     plugins/marketimages/tpl/marketimages.widget.tpl
 * Purpose:  Upload widget for the add / edit forms of a market item (Bootstrap 5.3 markup, no Bootstrap JS needed):
 *           one card per image type with drag&drop zone, queue, grid of images,
 *           crop dialog, lightbox and toast container. The UI is driven by js/marketimages.js,
 *           the item / queue markup lives in the <template> elements below, so a theme can restyle it.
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
<div class="mim" data-mim="{MIM_CONFIG}">
	<!-- IF {MIM_DRAFT} --><input type="hidden" name="mimg_draft" value="{MIM_DRAFT}"><!-- ENDIF -->

	<div class="row g-3">
		<!-- BEGIN: TYPE -->
		<div class="col-12">
			<section class="card mim-card" data-mim-type="{TYPE_CODE}">
				<div class="card-header d-flex justify-content-between align-items-center">
					<h3 class="h6 mb-0">{TYPE_TITLE}</h3>
					<span class="badge text-bg-secondary" data-mim-counter></span>
				</div>
				<div class="card-body">
					<div class="mim-drop" data-mim-drop tabindex="0" role="button" aria-label="{PHP.L.marketimages_drop_title}">
						<span class="mim-drop-icon" data-icon="upload"></span>
						<div class="mim-drop-title">{PHP.L.marketimages_drop_title}</div>
						<div class="mim-drop-hint">
							{TYPE_WIDTH}&times;{TYPE_HEIGHT}px &middot; JPG, PNG, WebP, GIF, AVIF, HEIC &middot; {PHP.L.marketimages_up_to} {MIM_MAX_MB} MB
						</div>
						<div class="mim-drop-actions">
							<button type="button" class="btn btn-primary btn-sm" data-mim-choose><span data-icon="upload"></span> {PHP.L.marketimages_choose}</button>
							<button type="button" class="btn btn-outline-secondary btn-sm" data-mim-camera hidden><span data-icon="camera"></span> {PHP.L.marketimages_camera}</button>
						</div>
					</div>
					<input type="file" class="d-none" data-mim-input accept="{MIM_ACCEPT}" tabindex="-1">
					<input type="file" class="d-none" data-mim-camera-input accept="image/*" capture="environment" tabindex="-1">

					<!-- IF {MIM_URL_ON} -->
					<div class="mim-url input-group input-group-sm mt-2" data-mim-url>
						<input type="url" class="form-control" data-mim-url-input maxlength="2048" placeholder="{PHP.L.marketimages_url_placeholder}" aria-label="{PHP.L.marketimages_url_label}" autocomplete="off" inputmode="url">
						<button type="button" class="btn btn-outline-primary" data-mim-url-btn><span data-icon="upload"></span> {PHP.L.marketimages_url_button}</button>
					</div>
					<!-- ENDIF -->

					<div class="mim-queue" data-mim-queue></div>
					<div class="mim-grid" data-mim-grid></div>
				</div>
			</section>
		</div>
		<!-- END: TYPE -->
	</div>

	<!-- Item markup (one image) -->
	<template data-mim-tpl="item">
		<figure class="mim-item" draggable="true">
			<button type="button" class="mim-item-view" data-act="view" title="{PHP.L.marketimages_js_view}"><img class="mim-item-img" alt=""></button>
			<span class="mim-item-badge badge text-bg-primary" hidden>&#9733; {PHP.L.marketimages_js_primary}</span>
			<div class="mim-item-bar btn-group btn-group-sm" role="group">
				<button type="button" class="btn btn-light" data-act="left" title="{PHP.L.marketimages_js_left}"><span data-icon="left"></span></button>
				<button type="button" class="btn btn-light" data-act="right" title="{PHP.L.marketimages_js_right}"><span data-icon="right"></span></button>
				<button type="button" class="btn btn-light" data-act="primary" title="{PHP.L.marketimages_js_setprimary}"><span data-icon="star"></span></button>
				<button type="button" class="btn btn-light" data-act="caption" title="{PHP.L.marketimages_js_caption}"><span data-icon="pencil"></span></button>
				<button type="button" class="btn btn-light text-danger" data-act="delete" title="{PHP.L.marketimages_js_delete}"><span data-icon="trash"></span></button>
			</div>
			<figcaption class="mim-item-caption"></figcaption>
			<div class="mim-item-meta"></div>
		</figure>
	</template>

	<!-- Upload queue row -->
	<template data-mim-tpl="queue">
		<div class="mim-q">
			<div class="d-flex justify-content-between align-items-center gap-2 mb-1">
				<span class="mim-q-name small text-truncate"></span>
				<span class="mim-q-state small text-body-secondary"></span>
				<button type="button" class="btn-close btn-sm" aria-label="{PHP.L.marketimages_js_cancel}"></button>
			</div>
			<div class="progress" style="height:6px"><div class="progress-bar" role="progressbar" style="width:0"></div></div>
		</div>
	</template>

	<!-- Crop dialog -->
	<div class="mim-modal" data-mim-crop hidden role="dialog" aria-modal="true" aria-labelledby="mim-crop-title">
		<div class="mim-modal-dialog">
			<div class="mim-modal-head">
				<h4 class="h6 mb-0" id="mim-crop-title" data-mim-crop-title>{PHP.L.marketimages_js_croptitle}</h4>
				<button type="button" class="btn-close" data-mim-crop-cancel aria-label="{PHP.L.marketimages_js_cancel}"></button>
			</div>
			<div class="mim-stage" data-mim-stage><canvas></canvas></div>
			<div class="mim-modal-tools">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-mim-rot="-1" title="{PHP.L.marketimages_js_rotl}"><span data-icon="rotl"></span></button>
				<input type="range" class="form-range" min="0" max="100" value="0" step="1" data-mim-zoom aria-label="{PHP.L.marketimages_js_zoom}">
				<button type="button" class="btn btn-outline-secondary btn-sm" data-mim-rot="1" title="{PHP.L.marketimages_js_rotr}"><span data-icon="rotr"></span></button>
			</div>
			<div class="mim-modal-foot">
				<span class="small text-body-secondary me-auto">{PHP.L.marketimages_js_crophint}</span>
				<button type="button" class="btn btn-outline-secondary btn-sm" data-mim-crop-cancel>{PHP.L.marketimages_js_cancel}</button>
				<button type="button" class="btn btn-primary btn-sm" data-mim-crop-ok>{PHP.L.marketimages_js_apply}</button>
			</div>
		</div>
	</div>

	<!-- Lightbox -->
	<div class="mim-modal mim-lightbox" data-mim-lightbox hidden role="dialog" aria-modal="true">
		<button type="button" class="btn-close btn-close-white" data-mim-lightbox-close aria-label="{PHP.L.marketimages_js_cancel}"></button>
		<img src="" alt="">
	</div>

	<div class="mim-toasts" data-mim-toasts aria-live="polite"></div>
</div>
<!-- END: MAIN -->
