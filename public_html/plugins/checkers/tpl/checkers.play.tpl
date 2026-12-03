<!--
	
	/** 
	*  Filename: checkers.play.tpl
	*  PATH: plugins/checkers/tpl/checkers.play.tpl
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
data-ajax-url="{AJAX_URL}" data-xk="{XK}" data-poll-interval="2200" data-game-id="{GAME_ID}">
	<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
		<div>
			<span class="badge text-bg-dark mb-2">CHECKERS #{GAME_ID}</span>
			<h2 class="h3 mb-1">{PHP.L.checkers_title}</h2>
		</div>
		<div class="d-flex flex-wrap gap-2">
			<a class="btn btn-outline-dark" href="{URL_MY}">{PHP.L.checkers_btn_my}</a>
			<a class="btn btn-outline-secondary" href="{URL_HOME}">{PHP.L.checkers_btn_new_game}</a>
			<button class="btn btn-outline-secondary" id="btn-sound" type="button" data-on="{PHP.L.checkers_btn_sound_on}" data-off="{PHP.L.checkers_btn_sound_off}">{PHP.L.checkers_btn_sound_on}</button>
			<button class="btn btn-outline-danger" id="btn-surrender" type="button">{PHP.L.checkers_btn_surrender}</button>
		</div>
	</div>
	<div id="checkers-status" class="alert alert-info">{PHP.L.checkers_status_your_turn}</div>
	<div id="checkers-toast" class="checkers-toast"></div>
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
<!-- END: MAIN -->
