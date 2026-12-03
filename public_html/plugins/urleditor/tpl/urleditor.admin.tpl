<!-- BEGIN: MAIN -->
<div class="d-flex justify-content-between align-items-center mb-3">
	<h4 class="mb-0">
		<i class="fa-solid fa-link text-danger"></i>
		{PHP.L.adm_urls}
	</h4>
	<a href="{PHP|cot_url('admin', 'm=config&n=edit&o=plug&p=urleditor')}" class="btn btn-outline-secondary btn-sm">
		<i class="fa-solid fa-gear"></i> {PHP.L.Configuration}
	</a>
</div>

{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<ul class="nav nav-tabs mb-3" role="tablist">
	<li class="nav-item" role="presentation">
		<a class="nav-link <!-- IF {IS_PRESETS_TAB} -->active<!-- ENDIF -->"
		href="{TAB_PRESETS_URL}" role="tab">
			<i class="fa-solid fa-file-code"></i> {PHP.L.adm_urls_tab_presets}
		</a>
	</li>
	<li class="nav-item" role="presentation">
		<a class="nav-link <!-- IF {IS_CUSTOM_TAB} -->active<!-- ENDIF -->"
		href="{TAB_CUSTOM_URL}" role="tab">
			<i class="fa-solid fa-sliders"></i> {PHP.L.adm_urls_tab_custom}
		</a>
	</li>
</ul>



<!-- 
	==================== PRESETS 
	========== 
	plugins/urleditor/presets/{PRESET_NAME}.dat 
	========== 
-->


<!-- IF {IS_PRESETS_TAB} -->

<div class="tab-content">
	<div class="tab-pane active" role="tabpanel">
		
		<!-- IF {HAS_PRESETS} -->
		
		<div class="card mb-3">
			<div class="card-body">
				<form method="get" action="{PRESET_SELECT_FORM_URL}" class="row g-2 align-items-center">
					<input type="hidden" name="m" value="other">
					<input type="hidden" name="p" value="urleditor">
					<input type="hidden" name="tab" value="presets">
					<label class="col-auto col-form-label fw-semibold">
						<i class="fa-solid fa-list"></i> {PHP.L.adm_urls_preset_select}:
					</label>
					<div class="col-auto">
						{PRESET_SELECTOR}
					</div>
				</form>
			</div>
		</div>
		
		<!-- IF {HAS_SELECTED_PRESET} -->
		<form method="post" action="{PRESET_FORM_URL}">
			<input type="hidden" name="preset" value="{PRESET_NAME}">
			<div class="d-flex align-items-center">
				<i class="fa-solid fa-file-code text-danger"></i>
				<code>plugins/urleditor/presets/<span class="fw-semibold">{PRESET_NAME}.dat</span></code>
			</div>
			<p class="text-body-secondary">{PHP.L.adm_urls_preset_editing}</p>
			<div class="card border-danger mb-3">
				<div class="card-header bg-danger-subtle d-flex justify-content-between align-items-center">
					<h4>{PRESET_NAME}.dat</h4>
				</div>
				<div class="card-body p-0">
					<textarea
					name="preset_content"
					rows="30"
					class="form-control border-0 rounded-0 font-monospace"
					style="font-size: 13px; white-space: pre; tab-size: 4;"
					spellcheck="false">{PRESET_CONTENT}</textarea>
				</div>
				<div class="card-footer d-flex gap-2 align-items-center">
					<!-- IF {PRESET_WRITABLE} -->
					<button type="submit" class="btn btn-danger">
						<i class="fa-solid fa-floppy-disk"></i> {PHP.L.adm_urls_preset_save}
					</button>
					<small class="text-body-secondary">
						<i class="fa-solid fa-circle-info"></i> {PHP.L.adm_urls_preset_bak_hint}
					</small>
					<!-- ELSE -->
					<div class="alert alert-warning mb-0 w-100">
						<i class="fa-solid fa-triangle-exclamation"></i>
						{PHP.L.adm_urls_preset_not_writable}
					</div>
					<!-- ENDIF -->
				</div>
			</div>
		</form>
		<!-- ENDIF -->
		
		<!-- ELSE -->
		<div class="alert alert-info">
			<i class="fa-solid fa-circle-info"></i> {PHP.L.adm_urls_no_presets}
		</div>
		<!-- ENDIF -->
		
	</div>
</div>

<!-- this is end IS_PRESETS_TAB -->
<!-- ENDIF -->

<!-- 
	==================== 
	CUSTOM 
	=========== 
	for datas/urltrans.dat 
	========= 
-->

<!-- IF {IS_CUSTOM_TAB} -->

<div class="tab-content">
	<div class="tab-pane active" role="tabpanel">
		
		<!-- IF {PHP.htaccess} AND {ADMIN_URLS_HTA} -->
		<div class="card border-danger mb-3">
			<div class="card-header bg-danger-subtle fw-semibold">
				<i class="fa-solid fa-server text-danger"></i>
				{PHP.L.adm_urls_your} <code>{ADMIN_URLS_CONF_NAME}</code>
			</div>
			<div class="card-body p-0">
				<pre class="code m-0 p-3 bg-body-secondary" style="max-height: 400px; overflow:auto;">{ADMIN_URLS_HTA}</pre>
			</div>
		</div>
		<!-- ENDIF -->
		
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<span class="fw-semibold">
					<i class="fa-solid fa-table-list"></i> {PHP.L.adm_urls_rules}
				</span>
				<a href="#" onclick="return addRule()" class="btn btn-sm btn-outline-primary">
					<i class="fa-solid fa-plus"></i> {PHP.L.adm_urls_new}
				</a>
			</div>
			<div class="card-body p-0">
				<form name="add_url" id="add_url" action="{ADMIN_URLS_FORM_URL}" method="post">
					<div class="table-responsive">
						<table id="rules" class="table table-sm table-hover align-middle mb-0">
							<thead class="table-light">
								<tr>
									<th class="w-15">{PHP.L.adm_urls_area}</th>
									<th class="w-35">{PHP.L.adm_urls_parameters}</th>
									<th class="w-35">{PHP.L.adm_urls_format}</th>
									<th class="w-15 text-center">{PHP.L.Delete}</th>
								</tr>
							</thead>
							<tbody>
								<!-- BEGIN: ROW -->
								<tr id="rule_{ADMIN_URLS_ROW_I}" class="rule-row">
									<td>{ADMIN_URLS_ROW_AREAS}</td>
									<td>{ADMIN_URLS_ROW_PARTS1}</td>
									<td>{ADMIN_URLS_ROW_PARTS2}</td>
									<td class="text-center">
										<a href="#" class="text-danger rule-remove" title="{PHP.L.Delete}">
											<i class="fa-solid fa-trash"></i>
										</a>
									</td>
								</tr>
								<!-- END: ROW -->
								<tr id="rule_new" class="d-none">
									<td>{ADMIN_URLS_ROW_AREAS}</td>
									<td>{ADMIN_URLS_ROW_PARTS1}</td>
									<td>{ADMIN_URLS_ROW_PARTS2}</td>
									<td class="text-center">
										<a href="#" class="text-danger rule-remove" title="{PHP.L.Delete}">
											<i class="fa-solid fa-trash"></i>
										</a>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					
					<!-- IF {PHP.htaccess} -->
					<div class="border-top p-3 bg-body-tertiary">
						<div class="form-check mb-2">
							<input type="checkbox" name="htaccess" id="htaccess_toggle" class="form-check-input" value="1">
							<label class="form-check-label fw-semibold" for="htaccess_toggle">
								{PHP.L.adm_urls_htaccess}
							</label>
						</div>
						<label class="form-label small mb-1">{PHP.L.adm_urls_custom_htaccess}:</label>
						<textarea name="custom_htaccess" rows="6" class="form-control font-monospace"
						style="font-size: 12px;">{ADMIN_URLS_CUSTOM_HTACCESS}</textarea>
					</div>
					<!-- ENDIF -->
					
					<div class="card-footer d-flex gap-2">
						<button type="submit" class="btn btn-danger">
							<i class="fa-solid fa-floppy-disk"></i> {PHP.L.adm_urls_save}
						</button>
					</div>
				</form>
			</div>
		</div>
		
	</div>
</div>

<!-- IF {PHP.cfg.jquery} -->
<script src="js/jquery.tablednd.min.js"></script>
<script>
	(function () {
		var ruleCount = {ADMIN_URLS_II};
		
		document.addEventListener('DOMContentLoaded', function () {
			if (window.jQuery && jQuery.fn.tableDnD) {
				jQuery('#rules').tableDnD();
			}
			document.querySelectorAll('#rules .rule-remove').forEach(function (btn) {
				btn.addEventListener('click', function (e) {
					e.preventDefault();
					var tr = this.closest('tr');
					if (tr) { tr.remove(); }
				});
			});
		});
		
		window.addRule = function () {
			var tpl  = document.getElementById('rule_new');
			if (!tpl) { return false; }
			var copy = tpl.cloneNode(true);
			copy.id = 'rule_' + ruleCount;
			copy.classList.remove('d-none');
			tpl.parentNode.insertBefore(copy, tpl);
			
			copy.querySelectorAll('.rule-remove').forEach(function (btn) {
				btn.addEventListener('click', function (e) {
					e.preventDefault();
					copy.remove();
				});
			});
			
			ruleCount++;
			
			if (window.jQuery && jQuery.fn.tableDnD) {
				jQuery('#rules').tableDnDUpdate();
			}
			return false;
		};
	})();
</script>
<!-- ENDIF -->

<!-- this is end IS_CUSTOM_TAB -->
<!-- ENDIF -->

<!-- END: MAIN -->