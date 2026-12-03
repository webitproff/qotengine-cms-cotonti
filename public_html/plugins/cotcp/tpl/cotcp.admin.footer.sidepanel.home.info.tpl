<!--
	/********************************************************************************
	* File: themes/admin/cotcp/plugins/cotcp/cotcp.admin.footer.sidepanel.home.info.tpl
	* Description: HTML template for the "Home Info" side panel block (system info, DB, cache, modes) of the "CotCP" - Admin Theme for CMF Cotonti Control Panel
	* Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
	* Dependencies:
	* 		 Bootstrap 5.3.+ (https://getbootstrap.com/);
	* 		 Font Awesome Free 7.3 (https://fontawesome.com/);
	* 		 Plugin: cotcp (plugins/cotcp/cotcp.footer.tags.php, hook: footer.tags);
	* 		 Function: cotcp_plug_render_tpl('admin.footer.sidepanel.home.info', [...])
	* Usage: rendered into template tag {COTCP_FOOTER_SIDEPANEL_HOME_INFO}, 
	* output in themes/admin/cotcp/footer.tpl inside <aside class="sidebar" id="sidebar">
	* Theme: CotCP
	* Version: 3.3.27
	* Created: 01 May 2025
	* Updated: 16 Oct 2026
	* Copyright (c) 2026 webitproff | https://github.com/webitproff
	* Source: https://github.com/webitproff/cotcp/
	* Page in Marcetplace : https://abuyfile.com/en/market/cotonti/themes/cotcp
	* YouTube : 
	* Help and support: https://abuyfile.com/en/forums/cotonti/original/skins/cotcp
	* License: BSD (Free distribution with saving Copyright (c) 2026 webitproff)
	********************************************************************************/
-->

<!-- BEGIN: MAIN -->
<div class="card mb-3">
	<div class="card-header">
		<h6 class="mb-0">{PHP.L.cotcp_plug_panel_title}</h6>
	</div>
	<div class="card-body">
		<ul class="list-unstyled mb-0 small">

			<li>{PHP.L.cotcp_plug_php_version}: <strong>{COTCP_PANEL_PHP}</strong></li>
			<li>{PHP.L.cotcp_plug_cotonti_version}: <strong>{COTCP_PANEL_COTONTI}</strong></li>
			<li>{PHP.L.cotcp_plug_db_prefix}: <strong>{COTCP_PANEL_DB_PREFIX}</strong></li>
			<li>{PHP.L.cotcp_plug_theme}: <strong>{COTCP_PANEL_THEME}</strong></li>
			<li>{PHP.L.cotcp_plug_admintheme}: <strong>{COTCP_PANEL_ADMINTHEME}</strong></li>
			<li>{PHP.L.cotcp_plug_defaultlang}: <strong>{COTCP_PANEL_DEFAULTLANG}</strong></li>

		</ul>
	</div>
</div>

<div class="card mb-3">
	<div class="card-header">
		<h6 class="mb-0">{PHP.L.cotcp_plug_panel_db_title}</h6>
	</div>
	<div class="card-body">
		<ul class="list-unstyled mb-0 small">
			<li>{PHP.L.cotcp_plug_mysqlcharset}: <strong>{COTCP_PANEL_MYSQLCHARSET}</strong></li>
			<li>{PHP.L.cotcp_plug_mysqlcollate}: <strong>{COTCP_PANEL_MYSQLCOLLATE}</strong></li>
		</ul>
	</div>
</div>

<div class="card mb-3">
	<div class="card-header">
		<h6 class="mb-0">{PHP.L.cotcp_plug_panel_cache_title}</h6>
	</div>
	<div class="card-body">
		<ul class="list-unstyled mb-0 small">
			<li>{PHP.L.cotcp_plug_cache}: <strong>{COTCP_PANEL_CACHE}</strong></li>
			<li>{PHP.L.cotcp_plug_xtpl_cache}: <strong>{COTCP_PANEL_XTPL_CACHE}</strong></li>
			<li>{PHP.L.cotcp_plug_cache_index}: <strong>{COTCP_PANEL_CACHE_INDEX}</strong></li>
			<li>{PHP.L.cotcp_plug_cache_page}: <strong>{COTCP_PANEL_CACHE_PAGE}</strong></li>
			<li>{PHP.L.cotcp_plug_cache_forums}: <strong>{COTCP_PANEL_CACHE_FORUMS}</strong></li>
			<li>{PHP.L.cotcp_plug_cache_market}: <strong>{COTCP_PANEL_CACHE_MARKET}</strong></li>
		</ul>
	</div>
</div>

<div class="card mb-3">
	<div class="card-header">
		<h6 class="mb-0">{PHP.L.cotcp_plug_panel_modes_title}</h6>
	</div>
	<div class="card-body">
		<ul class="list-unstyled mb-0 small">
			<li>{PHP.L.cotcp_plug_debug_mode}: <strong>{COTCP_PANEL_DEBUG_MODE}</strong></li>
			<li>{PHP.L.cotcp_plug_multihost}: <strong>{COTCP_PANEL_MULTIHOST}</strong></li>
			<li>{PHP.L.cotcp_plug_force_https}: <strong>{COTCP_PANEL_FORCE_HTTPS}</strong></li>
			<li>{PHP.L.cotcp_plug_legacy_mode}: <strong>{COTCP_PANEL_LEGACY_MODE}</strong></li>
			<li>{PHP.L.cotcp_plug_html_cleanup}: <strong>{COTCP_PANEL_HTML_CLEANUP}</strong></li>
			<li>{PHP.L.cotcp_plug_display_errors}: <strong>{COTCP_PANEL_DISPLAY_ERRORS}</strong></li>
			<li>{PHP.L.cotcp_plug_check_updates}: <strong>{COTCP_PANEL_CHECK_UPDATES}</strong></li>
			<li>{PHP.L.cotcp_plug_ipcheck}: <strong>{COTCP_PANEL_IPCHECK}</strong></li>
			<li>{PHP.L.cotcp_plug_authcache}: <strong>{COTCP_PANEL_AUTHCACHE}</strong></li>
			<li>{PHP.L.cotcp_plug_customfuncs}: <strong>{COTCP_PANEL_CUSTOMFUNCS}</strong></li>
		</ul>
	</div>
</div>
<!-- END: MAIN -->