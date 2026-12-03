<!-- BEGIN: MAIN -->
<!-- treecatspage_id.admin.tpl -->
<div class="container-fluid">
	<ul class="nav nav-tabs mb-3">
		<li class="nav-item">
			<a class="nav-link {TAB_TREES_ACTIVE}" href="{URL_TREES}">{PHP.L.treecatspage_id_tab_trees}</a>
		</li>
		<li class="nav-item">
			<a class="nav-link {TAB_WHITELIST_ACTIVE}" href="{URL_WHITELIST}">{PHP.L.treecatspage_id_tab_whitelist}</a>
		</li>
		<li class="nav-item">
			<a class="nav-link {TAB_I18N_ACTIVE}" href="{URL_I18N}">{PHP.L.treecatspage_id_tab_i18n}</a>
		</li>
	</ul>

	<!-- IF {PHP.tab} == 'trees' -->

	<!-- BEGIN: EDIT_TREE_FORM -->
	<div class="card mb-4">
		<div class="card-header">{PHP.L.treecatspage_id_rename}</div>
		<div class="card-body">
			<form action="{EDIT_TREE_FORM_URL}" method="post">
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_title}</label>
					{EDIT_TREE_TITLE}
				</div>
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_desc}</label>
					{EDIT_TREE_DESC}
				</div>
				<button type="submit" class="btn btn-primary">{PHP.L.treecatspage_id_save}</button>
			</form>
		</div>
	</div>
	<!-- END: EDIT_TREE_FORM -->

	<div class="card mb-4">
		<div class="card-header">{PHP.L.treecatspage_id_add_tree}</div>
		<div class="card-body">
			<form action="{ADD_TREE_FORM_URL}" method="post">
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_title}</label>
					{ADD_TREE_TITLE}
				</div>
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_tree_desc}</label>
					{ADD_TREE_DESC}
				</div>
				<button type="submit" class="btn btn-success">{PHP.L.treecatspage_id_add}</button>
			</form>
		</div>
	</div>

	<div class="card">
		<div class="card-header">{PHP.L.treecatspage_id_trees_list}</div>
		<div class="card-body p-0">
			<table class="table table-striped table-hover mb-0">
				<thead>
					<tr>
						<th>{PHP.L.treecatspage_id_tree_id}</th>
						<th>{PHP.L.treecatspage_id_tree_title}</th>
						<th>{PHP.L.treecatspage_id_tree_desc}</th>
						<th>{PHP.L.treecatspage_id_tree_whitelist}</th>
						<th>{PHP.L.treecatspage_id_tree_code}</th>
						<th>{PHP.L.treecatspage_id_tree_actions}</th>
					</tr>
				</thead>
				<tbody>
					<!-- BEGIN: TREES_ROW -->
					<tr>
						<td>{TREE_ID}</td>
						<td>{TREE_TITLE}</td>
						<td>{TREE_DESC}</td>
						<td>{TREE_WHITELIST_COUNT}</td>
						<td><pre><code>{TREE_CODE}</code></pre>
							<pre><code>{TREE_CODE_SIDEBAR}</code></pre>
						</td>
						<td>
							<a href="{TREE_EDIT_URL}" class="btn btn-sm btn-outline-primary">{PHP.L.treecatspage_id_edit}</a>
							<a href="{TREE_RENAME_URL}" class="btn btn-sm btn-outline-secondary">{PHP.L.treecatspage_id_rename}</a>
							<a href="{TREE_DELETE_URL}" class="btn btn-sm btn-outline-danger">{PHP.L.treecatspage_id_delete}</a>
						</td>
					</tr>
					<!-- END: TREES_ROW -->
				</tbody>
			</table>
		</div>
	</div>

	<!-- ENDIF -->

	<!-- IF {PHP.tab} == 'whitelist' -->

	<div class="mb-3">
		<a href="{URL_TREES}" class="btn btn-outline-secondary btn-sm">&larr; {PHP.L.treecatspage_id_back}</a>
	</div>

	<div class="card mb-4">
		<div class="card-header">
			{PHP.L.treecatspage_id_whitelist_title}: <strong>{TREE_TITLE}</strong> (ID {TREE_ID})
		</div>
		<div class="card-body">
			<!-- IF {HAS_WHITELIST} -->
			<form action="{SAVE_SORT_FORM_URL}" method="post">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<th>{PHP.L.treecatspage_id_cat_sort}</th>
							<th>{PHP.L.treecatspage_id_cat_code}</th>
							<th>{PHP.L.treecatspage_id_cat_title}</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
						<!-- BEGIN: WHITELIST_ROW -->
						<tr>
							<td style="width:90px">
								<input type="number" name="sort[{CAT_ID}]" value="{CAT_SORT}" class="form-control form-control-sm">
							</td>
							<td><code>{CAT_CODE}</code></td>
							<td>{CAT_TITLE}</td>
							<td>
								<a href="{CAT_DELETE_URL}" class="btn btn-sm btn-outline-danger">{PHP.L.treecatspage_id_delete}</a>
							</td>
						</tr>
						<!-- END: WHITELIST_ROW -->
					</tbody>
				</table>
				<button type="submit" class="btn btn-primary">{PHP.L.treecatspage_id_save_sort}</button>
			</form>
			<!-- ELSE -->
			<p class="text-muted mb-0">{PHP.L.treecatspage_id_whitelist_empty}</p>
			<!-- ENDIF -->
		</div>
	</div>

	<div class="card">
		<div class="card-header">{PHP.L.treecatspage_id_available_cats}</div>
		<div class="card-body">
			<!-- IF {HAS_AVAILABLE} -->
			<form action="{ADD_CATS_FORM_URL}" method="post">
				<div class="mb-3">
					{ADD_CATS_SELECT}
				</div>
				<button type="submit" class="btn btn-success">{PHP.L.treecatspage_id_add_selected}</button>
			</form>
			<!-- ELSE -->
			<p class="text-muted mb-0">{PHP.L.treecatspage_id_no_available}</p>
			<!-- ENDIF -->
		</div>
	</div>

	<!-- ENDIF -->

	<!-- IF {PHP.tab} == 'i18n' -->

	<div class="mb-3">
		<a href="{URL_TREES}" class="btn btn-outline-secondary btn-sm">&larr; {PHP.L.treecatspage_id_back}</a>
	</div>

	<div class="card">
		<div class="card-header">
			{PHP.L.treecatspage_id_i18n_title}: <strong>{TREE_TITLE}</strong> (ID {TREE_ID})
		</div>
		<div class="card-body">
			<!-- IF {I18N_ACTIVE} -->
			<form action="{I18N_FORM_URL}" method="post">
				<div class="mb-3">
					<label class="form-label">{PHP.L.treecatspage_id_i18n_default}</label>
					<input type="text" class="form-control" value="{TREE_TITLE}" disabled>
					<textarea class="form-control mt-2" rows="2" disabled>{TREE_DESC}</textarea>
				</div>

				<!-- BEGIN: I18N_LANG_FIELDS -->
				<div class="border rounded p-3 mb-3">
					<h6 class="mb-3">Lang: {LANG_CODE}</h6>
					<div class="mb-2">
						<label class="form-label">{PHP.L.treecatspage_id_i18n_title_field}</label>
						<input type="text" name="title_{LANG_CODE}" class="form-control" value="{TITLE_VALUE}">
					</div>
					<div>
						<label class="form-label">{PHP.L.treecatspage_id_i18n_desc_field}</label>
						<textarea name="desc_{LANG_CODE}" class="form-control" rows="2">{DESC_VALUE}</textarea>
					</div>
				</div>
				<!-- END: I18N_LANG_FIELDS -->

				<button type="submit" class="btn btn-primary">{PHP.L.treecatspage_id_save}</button>
			</form>
			<!-- ELSE -->
			<p class="text-muted mb-0">{PHP.L.treecatspage_id_i18n_disabled}</p>
			<!-- ENDIF -->
		</div>
	</div>

	<!-- ENDIF -->
</div>
<!-- END: MAIN -->
