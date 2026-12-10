<!-- File: crontools.tools.tpl | Path: plugins/crontools/tpl/crontools.tools.tpl | Cron Tools 1.0.0 | webitproff | Bootstrap 5.3.8 -->
<!-- BEGIN: MAIN -->
<div class="crontools">
	<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
		<h2 class="h4 mb-0">{PHP.L.crontools_title} <span class="badge text-bg-secondary fs-6">{C_VERSION}</span></h2>
		<a href="{URL_ADD}" class="btn btn-primary btn-sm">{PHP.L.crontools_add_task}</a>
	</div>

	<!-- BEGIN: ERROR -->
	<div class="alert alert-danger" role="alert"><ul class="mb-0 ps-3"><!-- BEGIN: ERROR_ROW --><li>{ERROR_ROW_MSG}</li><!-- END: ERROR_ROW --></ul></div>
	<!-- END: ERROR -->
	<!-- BEGIN: WARNING -->
	<div class="alert alert-warning" role="alert"><ul class="mb-0 ps-3"><!-- BEGIN: WARNING_ROW --><li>{WARNING_ROW_MSG}</li><!-- END: WARNING_ROW --></ul></div>
	<!-- END: WARNING -->
	<!-- BEGIN: DONE -->
	<div class="alert alert-success" role="alert"><ul class="mb-0 ps-3"><!-- BEGIN: DONE_ROW --><li>{DONE_ROW_MSG}</li><!-- END: DONE_ROW --></ul></div>
	<!-- END: DONE -->

	<ul class="nav nav-tabs mb-3">
		<li class="nav-item"><a class="nav-link {TAB_DASH_ACTIVE}" href="{URL_DASH}">{PHP.L.crontools_tab_dash}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_TASKS_ACTIVE}" href="{URL_TASKS}">{PHP.L.crontools_tab_tasks}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_LOG_ACTIVE}" href="{URL_LOG}">{PHP.L.crontools_tab_log}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_TRANSFER_ACTIVE}" href="{URL_TRANSFER}">{PHP.L.crontools_tab_transfer}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_CONNECT_ACTIVE}" href="{URL_CONNECT}">{PHP.L.crontools_tab_connect}</a></li>
		<li class="nav-item"><a class="nav-link {TAB_HELP_ACTIVE}" href="{URL_HELP}">{PHP.L.crontools_tab_help}</a></li>
	</ul>

	<!-- BEGIN: FORM -->
	<div class="card mb-4">
		<div class="card-header fw-semibold">{F_TITLE_H}</div>
		<div class="card-body">
			<form method="post" action="{F_ACTION}" class="row g-3" autocomplete="off">
				<input type="hidden" name="edit_id" value="{F_EDIT_ID}">
				<div class="col-md-4">
					<label class="form-label" for="ct-code">{PHP.L.crontools_f_code}</label>
					<input class="form-control" id="ct-code" name="code" value="{F_CODE}" {F_CODE_RO} maxlength="64" required pattern="[a-z0-9][a-z0-9_.\-]{1,63}">
					<div class="form-text">{PHP.L.crontools_f_code_h}</div>
				</div>
				<div class="col-md-8">
					<label class="form-label" for="ct-title">{PHP.L.crontools_f_title}</label>
					<input class="form-control" id="ct-title" name="title" value="{F_TITLE}" maxlength="120" required>
				</div>
				<div class="col-md-3">
					<label class="form-label" for="ct-type">{PHP.L.crontools_f_type}</label>
					<select class="form-select" id="ct-type" name="type">
						<option value="script" {F_TYPE_SCRIPT}>{PHP.L.crontools_type_script}</option>
						<option value="handler" {F_TYPE_HANDLER}>{PHP.L.crontools_type_handler}</option>
					</select>
				</div>
				<div class="col-md-9">
					<label class="form-label" for="ct-target">{PHP.L.crontools_f_target}</label>
					<input class="form-control font-monospace" id="ct-target" name="target" value="{F_TARGET}" maxlength="255" placeholder="plugins/myplugin/cron/job.php" list="ct-handlers">
					<datalist id="ct-handlers">{F_HANDLER_OPTS}</datalist>
					<div class="form-text">{PHP.L.crontools_f_target_h}</div>
				</div>
				<div class="col-md-3">
					<label class="form-label" for="ct-st">{PHP.L.crontools_f_sched_type}</label>
					<select class="form-select" id="ct-st" name="sched_type">
						<option value="cron" {F_ST_CRON}>{PHP.L.crontools_st_cron}</option>
						<option value="interval" {F_ST_INTERVAL}>{PHP.L.crontools_st_interval}</option>
					</select>
				</div>
				<div class="col-md-5">
					<label class="form-label" for="ct-sched">{PHP.L.crontools_f_sched}</label>
					<input class="form-control font-monospace" id="ct-sched" name="sched" value="{F_SCHED}" maxlength="100" required>
					<div class="form-text">{PHP.L.crontools_f_sched_h} ({F_TZ})</div>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="ct-mode">{PHP.L.crontools_f_mode}</label>
					<select class="form-select" id="ct-mode" name="mode">
						<option value="normal" {F_MODE_NORMAL}>{PHP.L.crontools_mode_normal}</option>
						<option value="strict" {F_MODE_STRICT}>{PHP.L.crontools_mode_strict}</option>
					</select>
					<div class="form-text">{PHP.L.crontools_f_mode_h}</div>
				</div>
				<div class="col-12">
					<div class="small text-body-secondary mb-1">{PHP.L.crontools_preview}</div>
					<ul class="list-inline small font-monospace mb-0">
						<!-- BEGIN: PREV --><li class="list-inline-item badge text-bg-light border">{PREV_TIME}</li><!-- END: PREV -->
					</ul>
				</div>

				<div class="col-12"><hr class="my-1"><div class="fw-semibold">{PHP.L.crontools_sec_reliability}</div></div>
				<div class="col-md-2">
					<label class="form-label" for="ct-timeout">{PHP.L.crontools_f_timeout}</label>
					<input class="form-control" type="number" min="5" max="3600" id="ct-timeout" name="timeout" value="{F_TIMEOUT}">
				</div>
				<div class="col-md-2">
					<label class="form-label" for="ct-rmax">{PHP.L.crontools_f_retry_max}</label>
					<input class="form-control" type="number" min="0" max="10" id="ct-rmax" name="retry_max" value="{F_RETRY_MAX}">
				</div>
				<div class="col-md-2">
					<label class="form-label" for="ct-rbase">{PHP.L.crontools_f_retry_base}</label>
					<input class="form-control" type="number" min="10" max="86400" id="ct-rbase" name="retry_base" value="{F_RETRY_BASE}">
				</div>
				<div class="col-md-3">
					<label class="form-label" for="ct-mf">{PHP.L.crontools_f_misfire}</label>
					<select class="form-select" id="ct-mf" name="misfire">
						<option value="once" {F_MF_ONCE}>{PHP.L.crontools_mf_once}</option>
						<option value="skip" {F_MF_SKIP}>{PHP.L.crontools_mf_skip}</option>
						<option value="all" {F_MF_ALL}>{PHP.L.crontools_mf_all}</option>
					</select>
				</div>
				<div class="col-md-3">
					<label class="form-label" for="ct-grace">{PHP.L.crontools_f_grace}</label>
					<input class="form-control" type="number" min="0" max="604800" id="ct-grace" name="misfire_grace" value="{F_GRACE}">
				</div>
				<div class="col-12 form-text mt-0">{PHP.L.crontools_f_retry_h}</div>
				<div class="col-md-5">
					<label class="form-label" for="ct-dep">{PHP.L.crontools_f_depends}</label>
					<input class="form-control font-monospace" id="ct-dep" name="depends" value="{F_DEPENDS}" maxlength="255" placeholder="myplug.import, myplug.prepare">
					<div class="form-text">{PHP.L.crontools_f_depends_h}</div>
				</div>
				<div class="col-md-3">
					<label class="form-label" for="ct-first">{PHP.L.crontools_f_first}</label>
					<input class="form-control" type="datetime-local" id="ct-first" name="first" value="{F_FIRST}">
					<div class="form-text">{PHP.L.crontools_f_first_h}</div>
				</div>
				<div class="col-md-4">
					<label class="form-label" for="ct-args">{PHP.L.crontools_f_args}</label>
					<input class="form-control font-monospace" id="ct-args" name="args" value="{F_ARGS}" maxlength="2000" placeholder='{"limit": 100}'>
					<div class="form-text">{PHP.L.crontools_f_args_h}</div>
				</div>
				<div class="col-12 d-flex flex-wrap gap-4">
					<div class="form-check form-switch">
						<input class="form-check-input" type="checkbox" role="switch" id="ct-en" name="enabled" value="1" {F_ENABLED_CHK}>
						<label class="form-check-label" for="ct-en">{PHP.L.crontools_f_enabled}</label>
					</div>
					<div class="form-check form-switch">
						<input class="form-check-input" type="checkbox" role="switch" id="ct-nt" name="notify" value="1" {F_NOTIFY_CHK}>
						<label class="form-check-label" for="ct-nt">{PHP.L.crontools_f_notify}</label>
					</div>
				</div>
				<div class="col-12 d-flex gap-2">
					<button class="btn btn-primary" type="submit">{PHP.L.crontools_save}</button>
					<a class="btn btn-outline-secondary" href="{F_CANCEL}">{PHP.L.crontools_cancel}</a>
				</div>
			</form>
		</div>
	</div>
	<!-- END: FORM -->

	<div class="tab-content">
		<!-- ===== Dashboard ===== -->
		<div class="tab-pane fade {PANE_DASH_ACTIVE}">
			<!-- BEGIN: DASH -->
			<!-- BEGIN: WARN -->
			<div class="alert alert-warning py-2">{WARN_TEXT}</div>
			<!-- END: WARN -->
			<div class="row g-3 mb-3">
				<div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
					<div class="text-body-secondary small">{PHP.L.crontools_s_rate}</div>
					<div class="display-6 text-{S_RATE_CLASS}">{S_RATE}%</div>
				</div></div></div>
				<div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
					<div class="text-body-secondary small">{PHP.L.crontools_s_runs24}</div>
					<div class="fs-3"><span class="text-success">{S_OK}</span> / <span class="text-danger">{S_FAIL}</span> / <span class="text-secondary">{S_SKIP}</span></div>
					<div class="small text-body-secondary">{PHP.L.crontools_s_legend}</div>
				</div></div></div>
				<div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
					<div class="text-body-secondary small">{PHP.L.crontools_s_avg}</div>
					<div class="fs-3">{S_AVG} <span class="fs-6">ms</span></div>
				</div></div></div>
				<div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body">
					<div class="text-body-secondary small">{PHP.L.crontools_s_tasks}</div>
					<div class="fs-3">{S_ENABLED} <span class="fs-6 text-body-secondary">/ {S_TASKS}</span></div>
				</div></div></div>
			</div>
			<div class="card mb-3">
				<div class="card-header">{PHP.L.crontools_s_chart}
					<span class="float-end small"><span class="badge text-bg-success">ok</span> <span class="badge text-bg-danger">{PHP.L.crontools_s_failed}</span> <span class="badge text-bg-secondary">{PHP.L.crontools_s_skipped}</span></span>
				</div>
				<div class="card-body">
					<div class="d-flex gap-1" style="height:180px">
						<!-- BEGIN: DAY -->
						<div class="flex-fill d-flex flex-column h-100 text-center" title="{DAY_LABEL}: ok {DAY_OK}, {PHP.L.crontools_s_failed} {DAY_FAIL}, {PHP.L.crontools_s_skipped} {DAY_SKIP}">
							<div class="flex-fill d-flex flex-column justify-content-end">
								<div class="bg-danger" style="height:{DAY_H_FAIL}%"></div>
								<div class="bg-secondary" style="height:{DAY_H_SKIP}%"></div>
								<div class="bg-success" style="height:{DAY_H_OK}%"></div>
							</div>
							<div class="small text-body-secondary pt-1">{DAY_LABEL}</div>
							<div class="small">{DAY_TOTAL}</div>
						</div>
						<!-- END: DAY -->
					</div>
				</div>
			</div>
			<div class="row g-3">
				<!-- BEGIN: FAILBOX -->
				<div class="col-lg-6"><div class="card h-100">
					<div class="card-header">{PHP.L.crontools_s_failing}</div>
					<ul class="list-group list-group-flush">
						<!-- BEGIN: FAILING -->
						<li class="list-group-item"><span class="fw-semibold">{FAIL_TITLE}</span> <span class="badge text-bg-danger">{FAIL_N}</span>
							<div class="small text-body-secondary font-monospace">{FAIL_CODE}</div><div class="small text-break">{FAIL_MSG}</div></li>
						<!-- END: FAILING -->
					</ul>
				</div></div>
				<!-- END: FAILBOX -->
				<!-- BEGIN: SLOWBOX -->
				<div class="col-lg-6"><div class="card h-100">
					<div class="card-header">{PHP.L.crontools_s_slow}</div>
					<ul class="list-group list-group-flush">
						<!-- BEGIN: SLOW -->
						<li class="list-group-item d-flex justify-content-between"><span class="font-monospace small">{SLOW_CODE}</span><span>{SLOW_MS} ms <span class="text-body-secondary small">({SLOW_RUNS})</span></span></li>
						<!-- END: SLOW -->
					</ul>
				</div></div>
				<!-- END: SLOWBOX -->
			</div>
			<!-- END: DASH -->
		</div>

		<!-- ===== Tasks ===== -->
		<div class="tab-pane fade {PANE_TASKS_ACTIVE}">
			<!-- BEGIN: NOTASKS -->
			<div class="alert alert-info">{PHP.L.crontools_no_tasks}</div>
			<!-- END: NOTASKS -->
			<!-- BEGIN: TASKS -->
			<div class="table-responsive">
				<table class="table table-hover align-middle">
					<thead>
						<tr>
							<th>{PHP.L.crontools_col_task}</th><th>{PHP.L.crontools_col_sched}</th><th>{PHP.L.crontools_col_next}</th>
							<th>{PHP.L.crontools_col_last}</th><th>{PHP.L.crontools_col_state}</th><th class="text-end">{PHP.L.crontools_col_actions}</th>
						</tr>
					</thead>
					<tbody>
					<!-- BEGIN: ROW -->
						<tr>
							<td>
								<div class="fw-semibold">{ROW_TITLE}</div>
								<div class="small text-body-secondary font-monospace">{ROW_CODE}</div>
								<div class="small text-body-secondary">{ROW_TYPE}: <span class="font-monospace">{ROW_TARGET}</span></div>
								<!-- BEGIN: DEPS --><div class="small text-body-secondary">{PHP.L.crontools_after}: <span class="font-monospace">{ROW_DEPENDS}</span></div><!-- END: DEPS -->
							</td>
							<td class="font-monospace small">{ROW_SCHED}</td>
							<td class="small">{ROW_NEXT}</td>
							<td class="small">
								{ROW_LAST} <span class="text-body-secondary">({ROW_LAST_MS} ms)</span>
								<div class="text-body-secondary text-break">{ROW_MSG}</div>
							</td>
							<td>
								<span class="badge text-bg-{ROW_STATUS_CLASS}">{ROW_STATUS}</span>
								<!-- BEGIN: ON --><span class="badge text-bg-success-subtle text-success-emphasis border">{PHP.L.crontools_on}</span><!-- END: ON -->
								<!-- BEGIN: OFF --><span class="badge text-bg-secondary-subtle text-secondary-emphasis border">{PHP.L.crontools_off}</span><!-- END: OFF -->
								<!-- BEGIN: RETRYING --><span class="badge text-bg-warning" title="{PHP.L.crontools_retry}">{PHP.L.crontools_retry} {ROW_RETRY}</span><!-- END: RETRYING -->
								<!-- BEGIN: MISSED --><span class="badge text-bg-light border" title="{PHP.L.crontools_missed}">{PHP.L.crontools_missed}: {ROW_MISSED}</span><!-- END: MISSED -->
								<div class="small text-body-secondary mt-1">{PHP.L.crontools_runs}: {ROW_RUNS}, {PHP.L.crontools_fails}: {ROW_FAILS}</div>
							</td>
							<td class="text-end text-nowrap">
								<!-- BEGIN: RUNBTN --><a class="btn btn-sm btn-outline-primary" href="{ROW_URL_RUN}">{PHP.L.crontools_run_now}</a><!-- END: RUNBTN -->
								<a class="btn btn-sm btn-outline-secondary" href="{ROW_URL_TOGGLE}">{PHP.L.crontools_toggle}</a>
								<a class="btn btn-sm btn-outline-secondary" href="{ROW_URL_EDIT}">{PHP.L.crontools_edit}</a>
								<a class="btn btn-sm btn-outline-secondary" href="{ROW_URL_LOG}">{PHP.L.crontools_tab_log}</a>
								<!-- BEGIN: DELETE --><a class="btn btn-sm btn-outline-danger" href="{ROW_URL_DELETE}" onclick="return confirm('{PHP.L.crontools_confirm_delete}')">{PHP.L.crontools_delete}</a><!-- END: DELETE -->
								<!-- BEGIN: MANAGED --><span class="badge text-bg-light border" title="{PHP.L.crontools_managed_h}">{ROW_REALM}</span><!-- END: MANAGED -->
							</td>
						</tr>
					<!-- END: ROW -->
					</tbody>
				</table>
			</div>
			<!-- END: TASKS -->
		</div>

		<!-- ===== Journal ===== -->
		<div class="tab-pane fade {PANE_LOG_ACTIVE}">
			<!-- BEGIN: LOG -->
			<div class="d-flex justify-content-between align-items-center mb-2">
				<span class="text-body-secondary">{PHP.L.crontools_total}: {LOG_TOTAL}</span>
				<a class="btn btn-sm btn-outline-danger" href="{LOG_URL_CLEAR}" onclick="return confirm('{PHP.L.crontools_confirm_clear}')">{PHP.L.crontools_clear_log}</a>
			</div>
			<div class="table-responsive">
				<table class="table table-sm align-middle">
					<thead><tr><th>#</th><th>{PHP.L.crontools_col_task}</th><th>{PHP.L.crontools_col_started}</th><th>{PHP.L.crontools_col_trigger}</th><th>{PHP.L.crontools_col_duration}</th><th>{PHP.L.crontools_col_state}</th><th>{PHP.L.crontools_col_message}</th></tr></thead>
					<tbody>
					<!-- BEGIN: ROW -->
						<tr>
							<td>{LOG_ID}</td><td class="font-monospace small">{LOG_CODE}</td>
							<td class="small">{LOG_TIME}<div class="text-body-secondary">{PHP.L.crontools_late}: {LOG_LATE} s</div></td>
							<td>{LOG_TRIGGER}</td><td>{LOG_MS} ms</td>
							<td><span class="badge text-bg-{LOG_CLASS}">{LOG_STATUS}</span> <span class="text-body-secondary small">#{LOG_ATTEMPT}</span></td>
							<td class="small text-break">{LOG_MSG}
								<!-- BEGIN: OUT --><details class="mt-1"><summary>{PHP.L.crontools_output}</summary><pre class="small mb-0">{LOG_OUTPUT}</pre></details><!-- END: OUT -->
							</td>
						</tr>
					<!-- END: ROW -->
					</tbody>
				</table>
			</div>
			<nav class="mt-2">{LOG_PAGES}</nav>
			<!-- END: LOG -->
		</div>

		<!-- ===== Export / import ===== -->
		<div class="tab-pane fade {PANE_TRANSFER_ACTIVE}">
			<div class="row g-3">
				<div class="col-lg-5"><div class="card h-100"><div class="card-body">
					<h3 class="h5">{PHP.L.crontools_export}</h3>
					<p class="text-body-secondary">{PHP.L.crontools_export_h}</p>
					<a class="btn btn-outline-primary" href="{X_URL_JSON}">JSON</a>
					<a class="btn btn-outline-primary" href="{X_URL_CSV}">CSV</a>
				</div></div></div>
				<div class="col-lg-7"><div class="card h-100"><div class="card-body">
					<h3 class="h5">{PHP.L.crontools_import}</h3>
					<form method="post" action="{X_ACTION}" enctype="multipart/form-data" class="row g-3">
						<div class="col-12">
							<label class="form-label" for="ct-file">{PHP.L.crontools_import_file}</label>
							<input class="form-control" type="file" id="ct-file" name="file" accept=".json,.csv,text/csv,application/json">
							<div class="form-text">{PHP.L.crontools_import_h} ({X_MAX_KB} KB)</div>
						</div>
						<div class="col-12">
							<label class="form-label" for="ct-text">{PHP.L.crontools_import_text}</label>
							<textarea class="form-control font-monospace" id="ct-text" name="text" rows="5"></textarea>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="ct-imode">{PHP.L.crontools_import_mode}</label>
							<select class="form-select" id="ct-imode" name="mode">
								<option value="skip">{PHP.L.crontools_import_skip}</option>
								<option value="update">{PHP.L.crontools_import_update}</option>
							</select>
						</div>
						<div class="col-12"><button class="btn btn-primary" type="submit">{PHP.L.crontools_import_do}</button></div>
					</form>
				</div></div></div>
			</div>
		</div>

		<!-- ===== External cron ===== -->
		<div class="tab-pane fade {PANE_CONNECT_ACTIVE}">
			<div class="row g-3">
				<div class="col-lg-7">
					<div class="card mb-3"><div class="card-body">
						<h3 class="h5">{PHP.L.crontools_ext_title}</h3>
						<p class="text-body-secondary">{PHP.L.crontools_ext_desc}</p>
						<!-- BEGIN: TOKEN_NEW -->
						<div class="alert alert-warning">
							<div class="fw-semibold mb-1">{PHP.L.crontools_token_once}</div>
							<code class="user-select-all text-break">{C_TOKEN}</code>
						</div>
						<!-- END: TOKEN_NEW -->
						<label class="form-label">{PHP.L.crontools_endpoint}</label>
						<input class="form-control font-monospace mb-3" readonly value="{C_ENDPOINT}">
						<label class="form-label">{PHP.L.crontools_crontab}</label>
						<textarea class="form-control font-monospace mb-3" rows="3" readonly>{C_CRON_LINE}</textarea>
						<!-- BEGIN: TOKEN_SET -->
						<span class="badge text-bg-success me-2">{PHP.L.crontools_token_set}</span>
						<a class="btn btn-sm btn-outline-primary" href="{C_URL_ISSUE}" onclick="return confirm('{PHP.L.crontools_confirm_token}')">{PHP.L.crontools_token_new}</a>
						<a class="btn btn-sm btn-outline-danger" href="{C_URL_REVOKE}">{PHP.L.crontools_token_revoke}</a>
						<!-- END: TOKEN_SET -->
						<!-- BEGIN: TOKEN_UNSET -->
						<span class="badge text-bg-secondary me-2">{PHP.L.crontools_token_unset}</span>
						<a class="btn btn-sm btn-primary" href="{C_URL_ISSUE}">{PHP.L.crontools_token_make}</a>
						<!-- END: TOKEN_UNSET -->
					</div></div>
					<div class="card"><div class="card-body">
						<h3 class="h5">{PHP.L.crontools_cli_title}</h3>
						<p class="text-body-secondary">{PHP.L.crontools_cli_desc}</p>
						<textarea class="form-control font-monospace" rows="2" readonly>{C_CLI_LINE}</textarea>
					</div></div>
				</div>
				<div class="col-lg-5">
					<div class="card mb-3"><div class="card-body">
						<h3 class="h5">{PHP.L.crontools_status}</h3>
						<dl class="row mb-0 small">
							<dt class="col-6">{PHP.L.crontools_mode}</dt><dd class="col-6">{C_MODE}</dd>
							<dt class="col-6">{PHP.L.crontools_tz}</dt><dd class="col-6">{C_TZ}</dd>
							<dt class="col-6">{PHP.L.crontools_now}</dt><dd class="col-6">{C_NOW}</dd>
							<dt class="col-6">{PHP.L.crontools_last_tick}</dt><dd class="col-6">{C_LAST_TICK}</dd>
							<dt class="col-6">{PHP.L.crontools_last_ext}</dt><dd class="col-6">{C_LAST_EXT}</dd>
							<dt class="col-6">{PHP.L.crontools_last_cli}</dt><dd class="col-6">{C_LAST_CLI}</dd>
						</dl>
					</div></div>
					<div class="card"><div class="card-body">
						<h3 class="h5">{PHP.L.crontools_mail_title}</h3>
						<dl class="row small mb-2">
							<dt class="col-6">{PHP.L.crontools_mode}</dt><dd class="col-6">{C_NOTIFY_MODE}</dd>
							<dt class="col-6">{PHP.L.crontools_mail_to}</dt><dd class="col-6 text-break">{C_MAIL_TO}</dd>
						</dl>
						<a class="btn btn-sm btn-outline-primary" href="{C_URL_MAIL}">{PHP.L.crontools_mail_test}</a>
					</div></div>
				</div>
			</div>
		</div>

		<!-- ===== Help ===== -->
		<div class="tab-pane fade {PANE_HELP_ACTIVE}">
			<div class="card"><div class="card-body">
				<h3 class="h5">{PHP.L.crontools_help_title}</h3>
				<p>{PHP.L.crontools_help_expr}</p>
				<pre class="bg-body-tertiary p-3 rounded small">* * * * *
| | | | +-- {PHP.L.crontools_help_dow}
| | | +---- {PHP.L.crontools_help_month}
| | +------ {PHP.L.crontools_help_dom}
| +-------- {PHP.L.crontools_help_hour}
+---------- {PHP.L.crontools_help_min}

*/15 * * * *      {PHP.L.crontools_help_ex1}
0 3 * * mon-fri   {PHP.L.crontools_help_ex2}
@daily  @hourly  @weekly  @monthly</pre>
				<p>{PHP.L.crontools_help_retry}</p>
				<p>{PHP.L.crontools_help_misfire}</p>
				<p class="mb-0">{PHP.L.crontools_help_script}</p>
			</div></div>
		</div>
	</div>
</div>
<!-- END: MAIN -->
