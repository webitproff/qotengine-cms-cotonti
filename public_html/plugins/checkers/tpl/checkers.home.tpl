<!--
	
	/** 
	*  Filename: checkers.home.tpl
	*  PATH: plugins/checkers/tpl/checkers.home.tpl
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
<div id="checkers-game" class="container-fluid py-3"
data-ajax-url="{AJAX_URL}" data-xk="{XK}" data-poll-interval="2200">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
		<div>
			<span class="badge text-bg-dark mb-2">CHECKERS</span>
			<h2 class="h3 mb-1">{PHP.L.checkers_title}</h2>
			<p class="text-body-secondary mb-0">{PHP.L.checkers_subtitle}</p>
		</div>
		<!-- IF {IS_LOGGED_IN} -->
		<div class="d-flex flex-wrap gap-2" id="checkers-controls">
			<button class="btn btn-primary" id="btn-mode-ai" type="button">{PHP.L.checkers_btn_ai}</button>
			<button class="btn btn-outline-primary" id="btn-mode-pvp" type="button">{PHP.L.checkers_btn_pvp}</button>
			<button class="btn btn-outline-secondary" id="btn-list" type="button">{PHP.L.checkers_btn_list}</button>
			<button class="btn btn-outline-secondary" id="btn-stats" type="button">{PHP.L.checkers_btn_stats}</button>
			<a class="btn btn-outline-dark" href="{URL_MY}">{PHP.L.checkers_btn_my}</a>
			<button class="btn btn-outline-secondary" id="btn-sound" type="button" data-on="{PHP.L.checkers_btn_sound_on}" data-off="{PHP.L.checkers_btn_sound_off}">{PHP.L.checkers_btn_sound_on}</button>
		</div>
		<!-- ENDIF -->
	</div>
	<!-- IF {IS_LOGGED_IN} -->
	<div id="checkers-status" class="alert alert-info">{PHP.L.checkers_status_choose}</div>
	<p class="small text-body-secondary mb-3">{PHP.L.checkers_active_slots}: <strong>{ACTIVE_COUNT}</strong> / {MAX_ACTIVE} · <a href="{URL_MY}">{PHP.L.checkers_btn_my}</a></p>
	<div id="checkers-toast" class="checkers-toast"></div>
	<div class="row g-4">
		<div class="col-lg-7">
			<div class="card shadow-sm">
				<div class="card-body">
					<p class="small text-body-secondary">{PHP.L.checkers_hint}</p>
					<div class="ck-board-wrap position-relative">
						<div id="msg-board" class="ck-board-msg position-absolute bottom-0 end-0"></div>
						<div id="checkers-board" class="ck-board"></div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-5">
			<div class="card shadow-sm mb-3">
				<div class="card-header">{PHP.L.checkers_btn_list}</div>
				<div class="card-body" id="checkers-waiting"><p class="text-body-secondary mb-0">{PHP.L.checkers_open_hint}</p></div>
			</div>
			<div class="card shadow-sm">
				<div class="card-header">{PHP.L.checkers_btn_stats}</div>
				<div class="card-body" id="checkers-stats"><p class="text-body-secondary mb-0">{PHP.L.checkers_stats_hint}</p></div>
			</div>
			<div class="card shadow-sm mt-3">
				<div class="card-body small">
					<span class="ck-swatch ck-white"></span> {PHP.L.checkers_legend_white}<br>
					<span class="ck-swatch ck-black"></span> {PHP.L.checkers_legend_black}<br>
					<span class="ck-swatch ck-king"></span> {PHP.L.checkers_legend_king}
				</div>
			</div>
		</div>
	</div>
	<!-- ELSE -->
	<div class="alert alert-warning">{PHP.L.checkers_err_auth}</div>
	<!-- ENDIF -->
</div>
<!-- END: MAIN -->
