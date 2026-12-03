<!-- BEGIN: MAIN -->
<div class="pt-3 pb-5">
    <h2>{PHP.L.pagemassedit_title}</h2>
    {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
	
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link {TAB_MAINLIST_ACTIVE}" href="{URL_MAINLIST}">{PHP.L.pagemassedit_tab_mainlist}</a>
		</li>
        <li class="nav-item">
            <a class="nav-link {TAB_MASSEDIT_ACTIVE}" href="{URL_MASSEDIT}">{PHP.L.pagemassedit_tab_massedit}</a>
		</li>
	</ul>
	
    <!-- ВКЛАДКА СПИСОК СТРАНИЦ -->
    <!-- IF {PHP.tab} == 'mainlist' -->
    <div class="card filter-section p-3 mb-4" style="border: 5px var(--bs-dark-border-subtle) solid">
        <form method="get" action="{SEARCH_ACTION_URL}" class="mb-3">
            <input type="hidden" name="m" value="other">
            <input type="hidden" name="p" value="pagemassedit">
            <input type="hidden" name="tab" value="mainlist">
            
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-3 d-flex flex-column h-100">
                    <label class="form-label">{PHP.L.pagemassedit_search_sq}</label>
                    <div class="flex-grow-1">{SEARCH_SQ}</div>
				</div>
                <div class="col-12 col-lg-2 d-flex flex-column h-100">
                    <label class="form-label">{PHP.L.pagemassedit_filter_id}</label>
                    <div class="flex-grow-1">{SEARCH_FILTER_ID}</div>
				</div>
                <div class="col-12 col-lg-3 d-flex flex-column h-100">
                    <label class="form-label">{PHP.L.pagemassedit_search_cat}</label>
                    <div class="flex-grow-1 filterSelect">{SEARCH_CAT_SELECT2}</div>
				</div>
                <div class="col-12">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" id="search_in_title" value="title" {SEARCH_IN_TITLE_CHECKED}>
                        <label class="form-check-label" for="search_in_title">{PHP.L.pagemassedit_search_in_title}</label>
					</div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" id="search_in_full" value="full" {SEARCH_IN_FULL_CHECKED}>
                        <label class="form-check-label" for="search_in_full">{PHP.L.pagemassedit_search_in_full}</label>
					</div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" id="search_in_desc" value="desc" {SEARCH_IN_DESC_CHECKED}>
                        <label class="form-check-label" for="search_in_desc">{PHP.L.pagemassedit_search_in_desc}</label>
					</div>
				</div>
                <div class="col-12 col-lg-3 d-flex flex-column h-100">
                    <button type="submit" class="btn btn-outline-primary w-100 mt-auto">
                        <i class="fa-solid fa-filter me-1"></i>{PHP.L.pagemassedit_search_btn}
					</button>
				</div>
                <div class="col-12 col-lg-3 d-flex flex-column h-100">
                    <a class="btn btn-outline-danger w-100 mt-auto" href="{URL_MAINLIST}">
                        <i class="fa-solid fa-broom me-1"></i>{PHP.L.pagemassedit_search_reset}
					</a>
				</div>
			</div>
		</form>
        <!-- IF {SEARCH_RESULT_MSG} -->
        <div class="alert alert-info" role="alert">{SEARCH_RESULT_MSG}</div>
        <!-- ENDIF -->
	</div>
	
    <div class="table-responsive" id="mainlist-items-table">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width:60px">{PHP.L.pagemassedit_col_id}</th>
                    <th>{PHP.L.pagemassedit_col_title}</th>
                    <th>{PHP.L.pagemassedit_col_cat}</th>
                    <th>{PHP.L.pagemassedit_col_author}</th>
                    <th>{PHP.L.pagemassedit_col_state}</th>
				</tr>
			</thead>
            <tbody>
                <!-- BEGIN: MAINLIST_ROW -->
                <tr>
                    <td>{LIST_ROW_ID}</td>
                    <td><a href="{LIST_ROW_TITLE_URL}" target="_blank">{LIST_ROW_TITLE}</a></td>
                    <td>{LIST_ROW_CAT}</td>
                    <td>{LIST_ROW_AUTHOR}</td>
                    <td>{LIST_ROW_STATE}</td>
				</tr>
                <!-- END: MAINLIST_ROW -->
                <!-- BEGIN: MAINLIST_EMPTY -->
                <tr><td colspan="5" class="text-center">{PHP.L.pagemassedit_no_items}</td></tr>
                <!-- END: MAINLIST_EMPTY -->
			</tbody>
		</table>
	</div>
	
    <!-- IF {PAGINATION} -->
    <nav class="mt-3">
        <div class="text-center mb-2">{PHP.L.Total}: {TOTAL_ENTRIES}, {PHP.L.Onpage}: {ENTRIES_ON_CURRENT_PAGE}</div>
        <ul class="pagination justify-content-center">{PREVIOUS_PAGE} {PAGINATION} {NEXT_PAGE}</ul>
	</nav>
    <!-- ENDIF -->
	
    <!-- IF {HIGHLIGHT_ACTIVE} -->
    <style>
        .search-highlight {
		font-weight: bold; letter-spacing: 1px; padding: 2px;
		color: #000 !important; background-color: #ffc107 !important; border-radius: 5px;
        }
	</style>
    <script>
        (function() {
            var words = {HIGHLIGHT_WORDS};
            var scope = '{HIGHLIGHT_SCOPE}';
            if (words && Array.isArray(words) && words.length && scope) {
                var escapedWords = words.map(function(w) {
                    return (typeof w === 'string') ? w.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') : '';
				}).filter(function(w) { return w.length > 0; });
                if (escapedWords.length === 0) return;
                var regex = new RegExp(escapedWords.join('|'), 'gi');
                function highlightText(node) {
                    if (node.nodeType === 3) {
                        var val = node.nodeValue;
                        var match = val.match(regex);
                        if (match) {
                            var span = document.createElement('span');
                            span.innerHTML = val.replace(regex, function(matched) {
                                return '<mark class="search-highlight">' + matched + '</mark>';
							});
                            node.parentNode.replaceChild(span, node);
						}
						} else if (node.nodeType === 1 && node.childNodes && !/(script|style)/i.test(node.tagName)) {
                        for (var i = 0; i < node.childNodes.length; i++) {
                            highlightText(node.childNodes[i]);
						}
					}
				}
                var container = document.querySelector(scope);
                if (container) highlightText(container);
			}
		})();
	</script>
    <!-- ENDIF -->
    <!-- ENDIF -->
	
    <!-- ВКЛАДКА МАССОВОЕ РЕДАКТИРОВАНИЕ -->
    <!-- IF {PHP.tab} == 'massedit' -->
    <div class="card filter-section p-3 mb-4" style="border: 5px var(--bs-dark-border-subtle) solid">
        <form method="get" action="{SEARCH_ACTION_URL}" class="mb-3">
            <input type="hidden" name="m" value="other">
            <input type="hidden" name="p" value="pagemassedit">
            <input type="hidden" name="tab" value="massedit">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-3"><label class="form-label">{PHP.L.pagemassedit_search_sq}</label>{SEARCH_SQ}</div>
                <div class="col-12 col-lg-2"><label class="form-label">{PHP.L.pagemassedit_filter_id}</label>{SEARCH_FILTER_ID}</div>
                <div class="col-12 col-lg-3"><label class="form-label">{PHP.L.pagemassedit_search_cat}</label><div class="filterSelect">{SEARCH_CAT_SELECT2}</div></div>
                <div class="col-12">
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="search_in" value="title" {SEARCH_IN_TITLE_CHECKED}> <label>{PHP.L.pagemassedit_search_in_title}</label></div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="search_in" value="full" {SEARCH_IN_FULL_CHECKED}> <label>{PHP.L.pagemassedit_search_in_full}</label></div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="search_in" value="desc" {SEARCH_IN_DESC_CHECKED}> <label>{PHP.L.pagemassedit_search_in_desc}</label></div>
				</div>
                <div class="col-12 col-lg-2 d-flex flex-column h-100">
                    <label class="form-label">{PHP.L.pagemassedit_filter_state}</label>
                    <div class="flex-grow-1">{FILTER_STATE_SELECT}</div>
				</div>
                <div class="col-12 col-lg-3"><button type="submit" class="btn btn-outline-primary w-100"><i class="fa-solid fa-filter me-1"></i>{PHP.L.pagemassedit_search_btn}</button></div>
                <div class="col-12 col-lg-3"><a class="btn btn-outline-danger w-100" href="{URL_MASSEDIT}"><i class="fa-solid fa-broom me-1"></i>{PHP.L.pagemassedit_search_reset}</a></div>
			</div>
		</form>
        <!-- IF {SEARCH_RESULT_MSG} --><div class="alert alert-info">{SEARCH_RESULT_MSG}</div><!-- ENDIF -->
	</div>
	
	<form method="post" action="{MANAGE_FORM_URL}">
		<input type="hidden" name="sq" value="{SEARCH_SQ_VALUE}">
		<input type="hidden" name="c" value="{SEARCH_C_VALUE}">
		<input type="hidden" name="search_in" value="{SEARCH_IN_VALUE}">
		<input type="hidden" name="filter_id" value="{SEARCH_FILTER_ID_VALUE}">
		<input type="hidden" name="filter" value="{FILTER_VALUE}">
        <div class="table-responsive">
            <table class="table table-bordered align-middle<!-- IF {SHOW_ID} --><!-- IF {SHOW_TITLE} --> sticky-first-two<!-- ENDIF --><!-- ENDIF -->">
                <thead>
                    <tr>
                        <!-- IF {SHOW_ID} --><th>{PHP.L.pagemassedit_col_id}</th><!-- ENDIF -->
                        <!-- IF {SHOW_TITLE} --><th>{PHP.L.pagemassedit_col_title}</th><!-- ENDIF -->

                        <!-- IF {SHOW_METATITLE} -->
						<th class="title-column table-secondary">{PHP.L.pagemassedit_col_metatitle}</th>
						<!-- ENDIF -->
                        <!-- IF {SHOW_METADESC} --><th  class="metadesc-column table-secondary">{PHP.L.pagemassedit_col_metadesc}</th><!-- ENDIF -->
                        <!-- IF {SHOW_ALIAS} --><th>{PHP.L.pagemassedit_col_alias}</th><!-- ENDIF -->
                        <!-- IF {SHOW_KEYWORDS} --><th>{PHP.L.pagemassedit_col_keywords}</th><!-- ENDIF -->
                        <!-- IF {SHOW_AUTHOR} --><th>{PHP.L.pagemassedit_col_author}</th><!-- ENDIF -->
                        <!-- IF {SHOW_CAT} --><th>{PHP.L.pagemassedit_col_cat}</th><!-- ENDIF -->
                        <!-- IF {SHOW_STATE} --><th>{PHP.L.pagemassedit_col_state}</th><!-- ENDIF -->
                        <!-- IF {SHOW_BEGIN} --><th>{PHP.L.pagemassedit_col_begin}</th><!-- ENDIF -->
                        <!-- IF {SHOW_EXPIRE} --><th>{PHP.L.pagemassedit_col_expire}</th><!-- ENDIF -->
                        <!-- IF {SHOW_FILE} --><th>{PHP.L.pagemassedit_col_file}</th><!-- ENDIF -->
                        <!-- IF {SHOW_URL} --><th>{PHP.L.pagemassedit_col_url}</th><!-- ENDIF -->
                        <!-- IF {SHOW_PARSER} --><th>{PHP.L.pagemassedit_col_parser}</th><!-- ENDIF -->
                        <!-- IF {SHOW_UPDATED} --><th>{PHP.L.pagemassedit_col_updated}</th><!-- ENDIF -->
                        <!-- IF {SHOW_DELETE} --><th>{PHP.L.pagemassedit_col_delete}</th><!-- ENDIF -->
                        <!-- IF {SHOW_EXTRAFIELDS} -->
						<!-- BEGIN: EXTRA_HEADER --><th>{EXTRA_HEADER_TITLE}</th><!-- END: EXTRA_HEADER -->
                        <!-- ENDIF -->
						
						<!-- IF {PHP|cot_plugin_active('xtradbrowpage')} -->
						<!-- IF {SHOW_XTRA} -->
						<!-- BEGIN: XTRA_HEADER --><th>{XTRA_HEADER_TITLE}</th><!-- END: XTRA_HEADER -->
						<!-- ENDIF -->
						<!-- ENDIF -->
						
					</tr>
				</thead>
                <tbody>
                    <!-- BEGIN: MANAGE_ROW -->
                    <tr>
                        <!-- IF {SHOW_ID} --><td><a href="{MANAGE_URL}" target="_blank">{MANAGE_ID}</a><input type="hidden" name="ids[]" value="{MANAGE_ID}"></td><!-- ENDIF -->
						
                        <!-- IF {SHOW_TITLE} -->
						<td>
							<textarea name="title[{MANAGE_ID}]" rows="3" maxlength="255" class="form-control">{MANAGE_TITLE}</textarea>
						</td>
						<!-- ENDIF -->
						

						
                        <!-- IF {SHOW_METATITLE} -->
						<td class="title-column table-info">
							<textarea name="metatitle[{MANAGE_ID}]" rows="3" maxlength="255" class="form-control">{MANAGE_METATITLE}</textarea>
						</td>
						<!-- ENDIF -->
						
                        <!-- IF {SHOW_METADESC} -->
						<td class="metadesc-column table-info">
						<textarea name="metadesc[{MANAGE_ID}]" rows="5" maxlength="255" class="form-control">{MANAGE_METADESC}</textarea>
						
						</td>
						<!-- ENDIF -->
						
                        <!-- IF {SHOW_ALIAS} -->
						<td><input type="text" name="alias[{MANAGE_ID}]" value="{MANAGE_ALIAS}" class="form-control"></td>
						<!-- ENDIF -->
						
                        <!-- IF {SHOW_KEYWORDS} --><td><input type="text" name="keywords[{MANAGE_ID}]" value="{MANAGE_KEYWORDS}" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_AUTHOR} --><td><input type="text" name="author[{MANAGE_ID}]" value="{MANAGE_AUTHOR}" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_CAT} --><td>{MANAGE_CAT}</td><!-- ENDIF -->
                        <!-- IF {SHOW_STATE} --><td>{MANAGE_STATE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_BEGIN} --><td>{MANAGE_BEGIN}</td><!-- ENDIF -->
                        <!-- IF {SHOW_EXPIRE} --><td>{MANAGE_EXPIRE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_FILE} --><td>{MANAGE_FILE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_URL} --><td><input type="text" name="url[{MANAGE_ID}]" value="{MANAGE_URL_FIELD}" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_PARSER} --><td>{MANAGE_PARSER}</td><!-- ENDIF -->
                        <!-- IF {SHOW_UPDATED} --><td class="text-nowrap small">{MANAGE_UPDATED}</td><!-- ENDIF -->
                        <!-- IF {SHOW_DELETE} --><td>{MANAGE_DELETE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_EXTRAFIELDS} -->
						<!-- BEGIN: EXTRA_COLUMN --><td>{EXTRA_COLUMN_HTML}</td><!-- END: EXTRA_COLUMN -->
                        <!-- ENDIF -->
						
						<!-- IF {PHP|cot_plugin_active('xtradbrowpage')} -->
						<!-- IF {SHOW_XTRA} -->
						<!-- BEGIN: XTRA_COLUMN --><td>{XTRA_COLUMN_HTML}</td><!-- END: XTRA_COLUMN -->
						<!-- ENDIF -->
						<!-- ENDIF -->
					</tr>
                    <!-- END: MANAGE_ROW -->
                    <!-- BEGIN: MANAGE_EMPTY -->
                    <tr><td colspan="20" class="text-center">{PHP.L.pagemassedit_no_items}</td></tr>
                    <!-- END: MANAGE_EMPTY -->
				</tbody>
			</table>
		</div>
        <!-- IF {PAGINATION} --><nav class="mt-3"><div class="text-center mb-2">{PHP.L.Total}: {TOTAL_ENTRIES}, {PHP.L.Onpage}: {ENTRIES_ON_CURRENT_PAGE}</div><ul class="pagination justify-content-center">{PREVIOUS_PAGE} {PAGINATION} {NEXT_PAGE}</ul></nav><!-- ENDIF -->
        <button type="submit" class="btn btn-success">{PHP.L.pagemassedit_save}</button>
	</form>
    <!-- ENDIF -->
</div>
<style>
    .table-responsive {
	overflow-x: auto !important;
	display: block !important;
	width: 100% !important;
    }
    .table {
	width: max-content !important;
	min-width: 100% !important;
	table-layout: auto !important;
	white-space: nowrap !important;
    }
    .table th,
    .table td {
	white-space: nowrap !important;
    }
	
	/* Закрепление первых двух колонок (ID + Заголовок) */
	.sticky-first-two th:nth-child(1),
	.sticky-first-two td:nth-child(1) {
    position: sticky;
    left: 0;
    z-index: 3;
    width: 80px;
    min-width: 80px;
    max-width: 80px;
    background-color: #f8f9fa;
	}
	.sticky-first-two tbody td:nth-child(1) {
    background-color: #fff;
	}
	.sticky-first-two thead th:nth-child(1) {
    background-color: #f8f9fa;
	}
	
	.sticky-first-two th:nth-child(2),
	.sticky-first-two td:nth-child(2) {
    position: sticky;
    left: 80px;
    z-index: 3;
    width: 300px;
    min-width: 300px;
    max-width: 300px;
    background-color: #d1e7dd;
    white-space: normal !important;
    word-break: break-word;
    overflow-wrap: anywhere;
    font-size: 0.85em;
    line-height: 1.3;
	}
	.sticky-first-two thead th:nth-child(2) {
    background-color: #d1e7dd;
	}
	
	th.title-column,
	td.title-column {
	width: 320px !important;
	max-width: 320px !important;
	overflow: hidden;
	}
	
	td.title-column {
	width: 100%;
	max-width: 100%;
	}
	
	th.metadesc-column,
	td.metadesc-column {
	width: 460px !important;
	max-width: 460px !important;
	overflow: hidden;
	}
	
	td.metadesc-column {
	width: 100%;
	max-width: 100%;
	}	
</style>

<!-- IF {PHP.cfg.debug_mode} AND {PHP.usr.isadmin} -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary mt-5" role="alert">
	<div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->
