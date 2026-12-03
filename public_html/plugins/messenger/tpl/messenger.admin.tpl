<!-- BEGIN: MAIN -->
<!-- File: messenger.admin.tpl -->
<!-- Path: plugins/messenger/tpl/messenger.admin.tpl -->
<div class="container-fluid px-0">
	{FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}

	<h2 class="h4 mb-3">{ADMIN_TITLE}</h2>

	<!-- BEGIN: SCHEMA -->
	<div class="alert alert-warning d-flex flex-wrap align-items-center gap-2">
		<div class="flex-grow-1">{PHP.L.msgr_admin_schema_old} <code>{SCHEMA_MISSING}</code></div>
		<a class="btn btn-sm btn-warning" href="{MIGRATE_URL}">{PHP.L.msgr_admin_migrate}</a>
	</div>
	<!-- END: SCHEMA -->

	<div class="small text-muted mb-3">
		{PHP.L.msgr_admin_mode_allow}: <b>{MODE_ALLOW}</b> &middot; {PHP.L.msgr_admin_pwd_users}: <b>{PWD_TOTAL}</b>
	</div>

	<div class="row g-2 mb-3">
		<div class="col-6 col-md"><div class="border rounded p-2 text-center"><div class="fs-4">{STAT_CHATS}</div><div class="small text-muted">{PHP.L.msgr_admin_s_chats}</div></div></div>
		<div class="col-6 col-md"><div class="border rounded p-2 text-center"><div class="fs-4">{STAT_GROUPS}</div><div class="small text-muted">{PHP.L.msgr_admin_s_groups}</div></div></div>
		<div class="col-6 col-md"><div class="border rounded p-2 text-center"><div class="fs-4">{STAT_MSGS}</div><div class="small text-muted">{PHP.L.msgr_admin_s_msgs}</div></div></div>
		<div class="col-6 col-md"><div class="border rounded p-2 text-center"><div class="fs-4">{STAT_DAY}</div><div class="small text-muted">{PHP.L.msgr_admin_s_day}</div></div></div>
		<div class="col-6 col-md"><div class="border rounded p-2 text-center"><div class="fs-4">{STAT_INVITES}</div><div class="small text-muted">{PHP.L.msgr_admin_s_invites}</div></div></div>
	</div>

	<div class="d-flex flex-wrap gap-2 mb-3">
		<a class="btn btn-sm btn-outline-secondary" href="{OLD_90_URL}" onclick="return confirm('{PHP.L.msgr_admin_confirm}');">{PHP.L.msgr_admin_old_90}</a>
		<a class="btn btn-sm btn-outline-secondary" href="{OLD_365_URL}" onclick="return confirm('{PHP.L.msgr_admin_confirm}');">{PHP.L.msgr_admin_old_365}</a>
		<a class="btn btn-sm btn-outline-secondary" href="{EMPTY_URL}" onclick="return confirm('{PHP.L.msgr_admin_confirm}');">{PHP.L.msgr_admin_empty}</a>
		<a class="btn btn-sm btn-outline-secondary" href="{NOTIFS_URL}">{PHP.L.msgr_admin_notifs}</a>
	</div>

	<ul class="nav nav-pills mb-3">
		<li class="nav-item"><a class="nav-link {FILTER_ALL_CLASS}" href="{FILTER_ALL_URL}">{PHP.L.msgr_admin_f_all}</a></li>
		<li class="nav-item"><a class="nav-link {FILTER_DM_CLASS}" href="{FILTER_DM_URL}">{PHP.L.msgr_admin_t_dm}</a></li>
		<li class="nav-item"><a class="nav-link {FILTER_GROUP_CLASS}" href="{FILTER_GROUP_URL}">{PHP.L.msgr_admin_t_group}</a></li>
	</ul>

	<div class="table-responsive">
		<table class="table table-sm table-striped align-middle">
			<thead>
				<tr>
					<th>ID</th><th>{PHP.L.msgr_admin_col_type}</th><th>{PHP.L.msgr_admin_col_title}</th><th>{PHP.L.msgr_admin_col_owner}</th>
					<th>{PHP.L.msgr_admin_col_members}</th><th>{PHP.L.msgr_admin_col_msgs}</th><th>{PHP.L.msgr_admin_col_last}</th><th></th>
				</tr>
			</thead>
			<tbody>
				<!-- BEGIN: CHAT_ROW -->
				<tr>
					<td>{CHAT_ID}</td><td>{CHAT_TYPE}</td><td>{CHAT_TITLE}</td><td>{CHAT_OWNER}</td>
					<td>{CHAT_MEMBERS}</td><td>{CHAT_MSGS}</td><td>{CHAT_LAST}</td>
					<td class="text-end"><a class="btn btn-sm btn-outline-danger" href="{CHAT_DELETE_URL}" onclick="return confirm('{PHP.L.msgr_admin_delete_confirm}');">{PHP.L.msgr_admin_delete}</a></td>
				</tr>
				<!-- END: CHAT_ROW -->
				<!-- BEGIN: EMPTY -->
				<tr><td colspan="8" class="text-center text-muted">{PHP.L.msgr_admin_no_chats}</td></tr>
				<!-- END: EMPTY -->
			</tbody>
		</table>
	</div>
	<div class="d-flex justify-content-between"><span>{PAGENAV_PREV}</span><span>{PAGENAV_PAGES}</span><span>{PAGENAV_NEXT}</span></div>

	<h3 class="h5 mt-4">{PHP.L.msgr_admin_pwd_title} <span class="badge text-bg-secondary">{PWD_TOTAL}</span></h3>
	<p class="small text-muted">{PHP.L.msgr_admin_pwd_help}</p>
	<form method="get" action="{PWD_FORM_ACTION}" class="row g-2 mb-2">
		<input type="hidden" name="m" value="other" /><input type="hidden" name="p" value="messenger" />
		<div class="col-auto"><input type="search" name="q" value="{PWD_Q}" class="form-control form-control-sm" placeholder="{PHP.L.msgr_admin_pwd_search}" /></div>
		<div class="col-auto"><button class="btn btn-sm btn-outline-secondary" type="submit">{PHP.L.msgr_admin_pwd_find}</button></div>
	</form>
	<div class="table-responsive">
		<table class="table table-sm table-striped align-middle">
			<thead><tr><th>ID</th><th>{PHP.L.msgr_admin_pwd_user}</th><th>{PHP.L.msgr_admin_pwd_state}</th><th>{PHP.L.msgr_admin_pwd_date}</th><th></th></tr></thead>
			<tbody>
				<!-- BEGIN: PWD_ROW -->
				<tr>
					<td>{PWD_UID}</td><td>{PWD_NAME}</td><td>{PWD_STATE}</td><td>{PWD_DATE}</td>
					<td class="text-end">
						<!-- BEGIN: PWD_BTN -->
						<a class="btn btn-sm btn-outline-danger" href="{PWD_RESET_URL}" onclick="return confirm('{PHP.L.msgr_admin_pwd_confirm}');">{PHP.L.msgr_admin_pwd_reset}</a>
						<!-- END: PWD_BTN -->
						<!-- BEGIN: PWD_NOBTN -->
						<span class="text-muted small">&mdash;</span>
						<!-- END: PWD_NOBTN -->
					</td>
				</tr>
				<!-- END: PWD_ROW -->
				<!-- BEGIN: PWD_EMPTY -->
				<tr><td colspan="5" class="text-center text-muted">{PHP.L.msgr_admin_pwd_empty}</td></tr>
				<!-- END: PWD_EMPTY -->
			</tbody>
		</table>
	</div>

	<h3 class="h5 mt-4">{PHP.L.msgr_admin_top}</h3>
	<table class="table table-sm w-auto">
		<tbody>
			<!-- BEGIN: TOP_ROW -->
			<tr><td><a href="{TOP_URL}">{TOP_NAME}</a></td><td class="text-end">{TOP_MSGS}</td></tr>
			<!-- END: TOP_ROW -->
		</tbody>
	</table>
</div>
<!-- END: MAIN -->
