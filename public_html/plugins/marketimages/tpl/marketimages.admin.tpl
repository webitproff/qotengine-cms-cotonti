<!-- BEGIN: MAIN -->
<!--
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.admin.tpl
 *
 * Path:     plugins/marketimages/tpl/marketimages.admin.tpl
 * Purpose:  Admin panel template (Bootstrap 5.3) split into thematic tabs (server-side, no JavaScript needed: the active tab
 *           is chosen by the "tab" GET parameter, links are plain <a>): overview, image types, formats, import from
 *           the "attacher" plugin (the progress bar of the import itself is AJAX), maintenance, latest uploads.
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
{FILE "{PHP.cfg.system_dir}/admin/tpl/warnings.tpl"}

<div class="container-fluid px-0 mim-admin">

	<ul class="nav nav-tabs mb-4">
		<li class="nav-item"><a class="nav-link {TAB_OVERVIEW_ACTIVE}" href="{URL_OVERVIEW}">{PHP.L.marketimages_tab_overview}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_TYPES_ACTIVE}" href="{URL_TYPES}">{PHP.L.marketimages_tab_types}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_FORMATS_ACTIVE}" href="{URL_FORMATS}">{PHP.L.marketimages_tab_formats}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_IMPORT_ACTIVE}" href="{URL_IMPORT}">{PHP.L.marketimages_tab_import}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_MAINT_ACTIVE}" href="{URL_MAINT}">{PHP.L.marketimages_tab_maint}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_RECENT_ACTIVE}" href="{URL_RECENT}">{PHP.L.marketimages_tab_recent}</a></li>
	</ul>

	<div class="tab-content">
		<!-- IF {PHP.tab} == 'overview' -->
	<div class="row g-3 mb-4">
			<div class="col-6 col-lg-6">
				<div class="card h-100 text-center"><div class="card-body">
					<div class="display-6 fw-semibold">{STAT_COUNT}</div>
					<div class="text-body-secondary small">{PHP.L.marketimages_stat_images}</div>
				</div></div>
			</div>
			<div class="col-6 col-lg-6">
				<div class="card h-100 text-center"><div class="card-body">
					<div class="display-6 fw-semibold">{STAT_ITEMS}</div>
					<div class="text-body-secondary small">{PHP.L.marketimages_stat_items}<!-- IF {STAT_DRAFTS} > 0 --> &middot; {PHP.L.marketimages_stat_drafts}: {STAT_DRAFTS}<!-- ENDIF --></div>
				</div></div>
			</div>
		</div>
			<div class="row g-4">
		<!-- Capabilities -->
				<div class="col-lg-6">
					<div class="card h-100">
						<div class="card-header fw-semibold">{PHP.L.marketimages_caps}</div>
						<ul class="list-group list-group-flush">
							<!-- BEGIN: CAP -->
							<li class="list-group-item d-flex justify-content-between align-items-center">
								<span>{CAP_LABEL} <span class="text-body-secondary small">{CAP_VALUE}</span></span>
								{CAP_BADGE}
							</li>
							<!-- END: CAP -->
						</ul>
						<div class="card-footer small text-body-secondary">
							{PHP.L.marketimages_max_upload}: <strong>{MAX_MB} MB</strong>
						</div>
					</div>
				</div>
			</div>
		<!-- ENDIF -->

		<!-- IF {PHP.tab} == 'types' -->
			<p class="small text-body-secondary">{PHP.L.marketimages_types_cfg_note}</p>

		<div class="card mb-4">
			<div class="card-header fw-semibold">{PHP.L.marketimages_types}</div>
			<div class="table-responsive">
				<table class="table table-sm align-middle mb-0">
					<thead class="table-light">
						<tr>
							<th>{PHP.L.marketimages_code}</th>
							<th>{PHP.L.marketimages_name}</th>
							<th style="width:90px">{PHP.L.marketimages_width}</th>
							<th style="width:90px">{PHP.L.marketimages_height}</th>
							<th>{PHP.L.marketimages_ratio}</th>
							<th style="width:80px">{PHP.L.marketimages_max_items}</th>
							<th style="width:90px">{PHP.L.marketimages_minpx}</th>
							<th>{PHP.L.marketimages_shape}</th>
							<th>{PHP.L.marketimages_view}</th>
							<th style="width:70px">{PHP.L.marketimages_sort}</th>
							<th class="text-center">{PHP.L.marketimages_on}</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<!-- BEGIN: TYPE -->
						<tr>
							<td><form action="{T_ACTION}" method="post" id="mim-t-{T_CODE}">{XP}<input type="hidden" name="mit_code" value="{T_CODE}"></form><code>{T_CODE}</code><div class="small text-body-secondary">{T_COUNT} {PHP.L.marketimages_stat_images_short}</div></td>
							<td><input form="mim-t-{T_CODE}" type="text" name="mit_title" value="{T_TITLE}" maxlength="64" class="form-control form-control-sm"></td>
							<td><input form="mim-t-{T_CODE}" type="number" name="mit_width" value="{T_WIDTH}" min="32" max="4096" class="form-control form-control-sm"></td>
							<td><input form="mim-t-{T_CODE}" type="number" name="mit_height" value="{T_HEIGHT}" min="32" max="4096" class="form-control form-control-sm"></td>
							<td><select form="mim-t-{T_CODE}" name="mit_ratio" class="form-select form-select-sm">{T_RATIO_OPTIONS}</select></td>
							<td><input form="mim-t-{T_CODE}" type="number" name="mit_max_items" value="{T_MAX}" min="1" max="100" class="form-control form-control-sm"></td>
							<td><input form="mim-t-{T_CODE}" type="number" name="mit_minpx" value="{T_MINPX}" min="16" max="2048" class="form-control form-control-sm"></td>
							<td><select form="mim-t-{T_CODE}" name="mit_shape" class="form-select form-select-sm">{T_SHAPE_OPTIONS}</select></td>
							<td><select form="mim-t-{T_CODE}" name="mit_view" class="form-select form-select-sm">{T_VIEW_OPTIONS}</select></td>
							<td><input form="mim-t-{T_CODE}" type="number" name="mit_sort" value="{T_SORT}" class="form-control form-control-sm"></td>
							<td class="text-center"><input form="mim-t-{T_CODE}" type="checkbox" name="mit_enabled" value="1" class="form-check-input"{T_ENABLED_CHECKED}></td>
							<td class="text-nowrap">
								<button form="mim-t-{T_CODE}" type="submit" class="btn btn-sm btn-primary">{PHP.L.Update}</button>
								<form action="{T_REMOVE_ACTION}" method="post" class="d-inline" onsubmit="return confirm('{PHP.L.marketimages_confirm_type_remove}');">
									{XP}
									<input type="hidden" name="mit_code" value="{T_CODE}">
									<button type="submit" class="btn btn-sm btn-outline-danger">{PHP.L.Delete}</button>
								</form>
							</td>
						</tr>
						<!-- END: TYPE -->
					</tbody>
					<tfoot class="table-light">
						<tr>
							<td><form action="{FORM_ADD_ACTION}" method="post" id="mim-t-new">{XP}</form><input form="mim-t-new" type="text" name="mit_code" placeholder="code" pattern="[a-z][a-z0-9_]{1,31}" required class="form-control form-control-sm"></td>
							<td><input form="mim-t-new" type="text" name="mit_title" placeholder="{PHP.L.marketimages_name}" maxlength="64" class="form-control form-control-sm"></td>
							<td><input form="mim-t-new" type="number" name="mit_width" value="1600" min="32" max="4096" class="form-control form-control-sm"></td>
							<td><input form="mim-t-new" type="number" name="mit_height" value="1600" min="32" max="4096" class="form-control form-control-sm"></td>
							<td><select form="mim-t-new" name="mit_ratio" class="form-select form-select-sm">{NEW_RATIO_OPTIONS}</select></td>
							<td><input form="mim-t-new" type="number" name="mit_max_items" value="1" min="1" max="100" class="form-control form-control-sm"></td>
							<td><input form="mim-t-new" type="number" name="mit_minpx" value="64" min="16" max="2048" class="form-control form-control-sm"></td>
							<td><select form="mim-t-new" name="mit_shape" class="form-select form-select-sm">{NEW_SHAPE_OPTIONS}</select></td>
							<td><select form="mim-t-new" name="mit_view" class="form-select form-select-sm">{NEW_VIEW_OPTIONS}</select></td>
							<td><input form="mim-t-new" type="number" name="mit_sort" value="50" class="form-control form-control-sm"></td>
							<td class="text-center"><input form="mim-t-new" type="checkbox" name="mit_enabled" value="1" class="form-check-input" checked></td>
							<td><button form="mim-t-new" type="submit" class="btn btn-sm btn-success">{PHP.L.Add}</button></td>
						</tr>
					</tfoot>
				</table>
			</div>
			<div class="card-footer small text-body-secondary">{PHP.L.marketimages_types_hint}</div>
		</div>
		<!-- ENDIF -->

		<!-- IF {PHP.tab} == 'formats' -->
	<!-- Formats -->
			<div class="col-12">
				<div class="card h-100">
					<div class="card-header fw-semibold">{PHP.L.marketimages_formats}</div>
					<div class="card-body small">
						<p class="mb-1"><span class="badge text-bg-success">{PHP.L.marketimages_whitelist}</span></p>
						<p class="font-monospace">{WHITELIST}</p>
						<p class="mb-1"><span class="badge text-bg-danger">{PHP.L.marketimages_blacklist}</span></p>
						<p class="font-monospace mb-2">{BLACKLIST}</p>
						<p class="text-body-secondary mb-0">{PHP.L.marketimages_formats_hint}</p>
					</div>
				</div>
			</div>
		<!-- ENDIF -->

		<!-- IF {PHP.tab} == 'import' -->
			<!-- Import from attacher -->
			<div data-mim-import="{IMP_CONFIG}">
				<!-- BEGIN: IMP_ON -->
				<div class="card mb-3"><div class="card-body">
					<h2 class="h6">{PHP.L.marketimages_imp_title}</h2>
					<p class="small text-body-secondary mb-2">{PHP.L.marketimages_imp_intro}</p>
					<div class="alert alert-info small py-2 mb-3" role="note">{PHP.L.marketimages_imp_safe}</div>
					<div class="row g-3 text-center mb-3">
						<div class="col-6 col-md-3"><div class="border rounded p-2"><div class="fs-4 fw-semibold" data-imp-scan-n="images">{IMP_SCAN_IMAGES}</div><div class="small text-body-secondary">{PHP.L.marketimages_imp_images}</div></div></div>
						<div class="col-6 col-md-3"><div class="border rounded p-2"><div class="fs-4 fw-semibold" data-imp-scan-n="items">{IMP_SCAN_ITEMS}</div><div class="small text-body-secondary">{PHP.L.marketimages_imp_items}</div></div></div>
						<div class="col-6 col-md-3"><div class="border rounded p-2"><div class="fs-4 fw-semibold" data-imp-scan-n="imported">{IMP_SCAN_IMPORTED}</div><div class="small text-body-secondary">{PHP.L.marketimages_imp_already}</div></div></div>
						<div class="col-6 col-md-3"><div class="border rounded p-2"><div class="fs-4 fw-semibold" data-imp-scan-n="orphans">{IMP_SCAN_ORPHANS}</div><div class="small text-body-secondary">{PHP.L.marketimages_imp_orphans}</div></div></div>
					</div>
					<p class="small text-body-secondary">{PHP.L.marketimages_imp_skipped}: <strong data-imp-scan-n="not_images">{IMP_SCAN_NOTIMG}</strong></p>

					<div class="row g-2 align-items-end mb-3">
						<div class="col-md-5">
							<label class="form-label small mb-1" for="mim-imp-type">{PHP.L.marketimages_imp_type}</label>
							<select id="mim-imp-type" class="form-select form-select-sm" data-imp-type>{IMP_TYPE_OPTIONS}</select>
						</div>
						<div class="col-md-7 d-flex flex-wrap gap-2">
							<button type="button" class="btn btn-primary btn-sm" data-imp-start>{PHP.L.marketimages_imp_start}</button>
							<button type="button" class="btn btn-outline-secondary btn-sm" data-imp-stop disabled>{PHP.L.marketimages_imp_stop}</button>
							<button type="button" class="btn btn-outline-danger btn-sm" data-imp-reset disabled>{PHP.L.marketimages_imp_reset}</button>
							<button type="button" class="btn btn-outline-primary btn-sm" data-imp-scan>{PHP.L.marketimages_imp_rescan}</button>
						</div>
					</div>

					<div class="progress mb-1" style="height:22px"><div class="progress-bar" role="progressbar" style="width:0" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" data-imp-bar>0%</div></div>
					<div class="d-flex justify-content-between small mb-2"><span data-imp-status class="small text-body-secondary"></span><span class="text-body-secondary" data-imp-total></span></div>

					<div class="row g-2 text-center small">
						<div class="col-4 col-md-2"><div class="border rounded p-2"><div class="fs-5 fw-semibold text-success" data-imp-n="imported">0</div>{PHP.L.marketimages_imp_c_imported}</div></div>
						<div class="col-4 col-md-2"><div class="border rounded p-2"><div class="fs-5 fw-semibold" data-imp-n="exists">0</div>{PHP.L.marketimages_imp_c_exists}</div></div>
						<div class="col-4 col-md-2"><div class="border rounded p-2"><div class="fs-5 fw-semibold" data-imp-n="quota">0</div>{PHP.L.marketimages_imp_c_quota}</div></div>
						<div class="col-4 col-md-2"><div class="border rounded p-2"><div class="fs-5 fw-semibold text-warning" data-imp-n="missing">0</div>{PHP.L.marketimages_imp_c_missing}</div></div>
						<div class="col-4 col-md-2"><div class="border rounded p-2"><div class="fs-5 fw-semibold text-warning" data-imp-n="small">0</div>{PHP.L.marketimages_imp_c_small}</div></div>
						<div class="col-4 col-md-2"><div class="border rounded p-2"><div class="fs-5 fw-semibold text-danger" data-imp-n="failed">0</div>{PHP.L.marketimages_imp_c_failed}</div></div>
					</div>
					<p class="small text-body-secondary mt-3 mb-0">{PHP.L.marketimages_imp_howto}</p>
				</div></div>

				<div class="card" data-imp-problems hidden>
					<div class="card-header fw-semibold">{PHP.L.marketimages_imp_problems}</div>
					<div class="table-responsive">
						<table class="table table-sm align-middle mb-0">
							<thead class="table-light"><tr><th>att_id</th><th>{PHP.L.marketimages_imp_item}</th><th>{PHP.L.marketimages_imp_file}</th><th>{PHP.L.marketimages_imp_reason}</th></tr></thead>
							<tbody data-imp-problems-body></tbody>
						</table>
					</div>
					<div class="card-footer small text-body-secondary" data-imp-more hidden></div>
				</div>
				<!-- END: IMP_ON -->
				<!-- BEGIN: IMP_OFF -->
				<div class="alert alert-secondary mb-0">{PHP.L.marketimages_imp_missing}</div>
				<!-- END: IMP_OFF -->
			</div>
		<!-- ENDIF -->

		<!-- IF {PHP.tab} == 'maint' -->

		<div class="row g-4 mb-4">
			<div class="col-lg-6">
				<div class="card h-100"><div class="card-body">
					<h2 class="h6">{PHP.L.marketimages_drafts}</h2>
					<p class="small text-body-secondary">{PHP.L.marketimages_drafts_hint}</p>
					<form action="{FORM_DRAFTS_ACTION}" method="post">
						{XP}
						<button type="submit" class="btn btn-outline-primary btn-sm">{PHP.L.marketimages_drafts_run}</button>
					</form>
				</div></div>
			</div>
			<div class="col-lg-6">
				<div class="card h-100"><div class="card-body">
					<h2 class="h6">{PHP.L.marketimages_cleanup}</h2>
					<p class="small text-body-secondary">{PHP.L.marketimages_cleanup_hint}</p>
					<form action="{FORM_CLEANUP_ACTION}" method="post">
						{XP}
						<button type="submit" class="btn btn-outline-secondary btn-sm">{PHP.L.marketimages_cleanup_run}</button>
					</form>
				</div></div>
			</div>
		</div>
		<!-- ENDIF -->

		<!-- IF {PHP.tab} == 'recent' -->

		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
				<span class="fw-semibold">{PHP.L.marketimages_recent}</span>
				<form method="get" action="admin.php" class="d-flex gap-2">
					<input type="hidden" name="m" value="other">
					<input type="hidden" name="p" value="marketimages">
				<input type="hidden" name="tab" value="recent">
					<input type="number" name="iid" value="{FILTER_IID}" min="1" placeholder="{PHP.L.marketimages_filter_iid}" class="form-control form-control-sm" style="width:130px">
					<button type="submit" class="btn btn-sm btn-outline-primary">{PHP.L.Search}</button>
					<a href="{FILTER_RESET_URL}" class="btn btn-sm btn-outline-secondary">&times;</a>
				</form>
			</div>
			<div class="table-responsive">
				<table class="table table-sm table-hover align-middle mb-0">
					<tbody>
						<!-- BEGIN: RECENT -->
						<tr>
							<td style="width:72px"><a href="{R_URL}" target="_blank" rel="noopener"><img src="{R_THUMB}" alt="" width="56" height="56" class="rounded object-fit-cover" loading="lazy"></a></td>
							<td>
								<!-- IF {R_ITEM_URL} --><a href="{R_ITEM_URL}" class="fw-semibold text-decoration-none" target="_blank" rel="noopener">{R_ITEM_TITLE}</a><!-- ELSE --><span class="fw-semibold">{R_ITEM_TITLE}</span><!-- ENDIF -->
								<a href="{R_FILTER_URL}" class="text-body-secondary small text-decoration-none">#{R_ITEM_ID}</a>
							</td>
							<td><span class="badge text-bg-light border">{R_TYPE}</span><!-- IF {R_ACTIVE} --> <span class="badge text-bg-primary">&#9733;</span><!-- ENDIF --></td>
							<td class="small">{R_DIM}</td>
							<td class="text-end">
								<form action="{R_ACTION}" method="post" onsubmit="return confirm('{PHP.L.marketimages_confirm_delete}');">
									{XP}
									<input type="hidden" name="mim_id" value="{R_ID}">
									<button type="submit" class="btn btn-sm btn-outline-danger">{PHP.L.Delete}</button>
								</form>
							</td>
						</tr>
						<!-- END: RECENT -->
					</tbody>
				</table>
			</div>
		</div>
		<!-- ENDIF -->
	</div>
</div>
<!-- END: MAIN -->
