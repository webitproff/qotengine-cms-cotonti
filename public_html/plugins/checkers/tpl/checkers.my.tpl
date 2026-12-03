<!--
	
	/** 
	*  Filename: checkers.my.tpl
	*  PATH: plugins/checkers/tpl/checkers.my.tpl
	*  
	*  Web Application (Plugin) for CMF Cotonti v.1.0 compatible with PHP 8.5+, MySQL 8.4+
	*
	*  Description=checkers: vs computer and PvP with clocks, sounds
	*  Version=1.0.1
	*  Date=2026-Nov-17
	*  Author=webitproff
	*  Copyright=webitproff https://github.com/webitproff/checkers-cotonti
	*  License: BSD
	*/
	
-->

<!-- BEGIN: MAIN -->
<div class="container py-3">
	<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
		<div>
			<h2 class="h3 mb-1">{PHP.L.checkers_my_title}</h2>
			<p class="text-body-secondary mb-0">{PHP.L.checkers_active_slots}: <strong>{ACTIVE_COUNT}</strong> / {MAX_ACTIVE}</p>
		</div>
		<a class="btn btn-primary" href="{URL_HOME}">{PHP.L.checkers_btn_new_game}</a>
	</div>
	{MESSAGES}
	<div class="card shadow-sm">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead class="table-light">
					<tr>
						<th>#</th><th>{PHP.L.checkers_col_mode}</th><th>{PHP.L.checkers_col_status}</th>
						<th>{PHP.L.checkers_col_updated}</th><th></th>
					</tr>
				</thead>
				<tbody>
					<!-- BEGIN: GAME_ROW -->
					<tr>
						<td>{GAME_ID}</td>
						<td><span class="badge text-bg-secondary">{GAME_MODE}</span></td>
						<td>{GAME_STATUS_L}</td>
						<td class="small text-body-secondary">{GAME_UPDATED}</td>
						<td class="text-end text-nowrap">
							<!-- IF {GAME_CAN_PLAY} -->
							<a class="btn btn-sm btn-primary" href="{GAME_URL_PLAY}">{PHP.L.checkers_btn_continue}</a>
							<a class="btn btn-sm btn-outline-danger" href="{GAME_URL_ABANDON}" onclick="return confirm('{PHP.L.checkers_confirm_abandon}');">{PHP.L.checkers_btn_abandon}</a>
							<!-- ENDIF -->
						</td>
					</tr>
					<!-- END: GAME_ROW -->
					<!-- BEGIN: EMPTY -->
					<tr><td colspan="5" class="text-center text-body-secondary py-4">{PHP.L.checkers_my_empty}</td></tr>
					<!-- END: EMPTY -->
				</tbody>
			</table>
		</div>
	</div>
	<p class="small text-body-secondary mt-3">{PHP.L.checkers_my_hint}</p>
</div>
<!-- END: MAIN -->
