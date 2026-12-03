<!-- BEGIN: MAIN -->
<!-- File: messenger.app.tpl -->
<!-- Path: plugins/messenger/tpl/messenger.app.tpl -->
{FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
<!-- IF {MSGR_LOGGED} -->
<div class="msgr-app" id="msgr-app" data-msgr-app="1">
	<!-- IF {MSGR_LOCKED} -->
	<!-- The user has set an access password: the form is shown until it is entered (js/messenger.js then opens the messenger) -->
	<div class="tg-gate">
		<form class="tg-gate-card" data-r="gateForm" novalidate="novalidate">
			<div class="tg-gate-ico"></div>
			<h2>{L_GATE_TITLE}</h2>
			<p class="tg-gate-lead">{L_GATE_LEAD}</p>
			<label class="tg-field"><span>{L_GATE_PASSWORD}</span><input class="tg-input" type="password" data-r="pwd" autocomplete="current-password" /></label>
			<div class="tg-gate-err" role="alert" data-r="err"></div>
			<button type="submit" class="tg-btn" data-r="go">{L_GATE_OPEN}</button>
		</form>
	</div>
	<!-- ELSE -->
	<div class="msgr-loading">{L_LOADING}</div>
	<!-- ENDIF -->
	<noscript>{L_NEED_JS}</noscript>
</div>
<!-- ELSE -->
<div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert">
	<span>{L_LOGIN_REQUIRED}</span>
	<a class="btn btn-primary btn-sm" href="{MSGR_LOGIN_URL}">{L_BTN_LOGIN}</a>
</div>
<!-- ENDIF -->
<!-- END: MAIN -->
