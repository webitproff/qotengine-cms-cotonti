<!--
	/********************************************************************************
	* Plugin "CotCP" 
	* Code=cotcp
	* Name=CotCP - Admin Theme for CMF Cotonti Control Panel
	* 
	* File: themes/admin/cotcp/plugins/cotcp/cotcp.admin.footer.sidepanel.home.info.tpl
	* Description: HTML template for connect in themes/admin/cotcp/footer.tpl 
	*        for the "Home Info" side panel block 
	*        (system info, DB, cache, modes) of the 
	* Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
	* Dependencies:
	* 		 Bootstrap 5.3.+ (https://getbootstrap.com/);
	* 		 Font Awesome Free 7.3 (https://fontawesome.com/);
	* 		 Plugin: cotcp (plugins/cotcp/cotcp.footer.tags.php, hook: footer.tags);
	* 		 Function: cotcp_plug_render_tpl('admin.footer.sidepanel.home.info', [...])
	* Usage: rendered into template tag:
	*        {COTCP_FOOTER_SIDEPANEL_HOME_INFO}, 
	* output in themes/admin/cotcp/footer.tpl inside <aside class="sidebar" id="sidebar">
	* Theme: CotCP 
	* Version: 3.3.27
	* Created: 01 May 2025
	* Updated: 23 Oct 2026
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
		<table class="table table-sm table-borderless mb-0 small">
			<tbody>
				<tr>
					<th class="fw-normal">{PHP.L.cotcp_plug_php_version}</th>
					<td>
						<!-- IF {COTCP_PANEL_PHP} > '8.5.0' -->
						<span class="text-success"><strong>{COTCP_PANEL_PHP}</strong></span>
						<!-- ELSE -->
						<span class="text-danger"><strong>{COTCP_PANEL_PHP}</strong></span>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal">{PHP.L.cotcp_plug_cotonti_version}</th><td><strong>{COTCP_PANEL_COTONTI}</strong></td></tr>
				<tr><th class="fw-normal">{PHP.L.cotcp_plug_db_prefix}</th><td><strong>{COTCP_PANEL_DB_PREFIX}</strong></td></tr>
				<tr><th class="fw-normal">{PHP.L.cotcp_plug_theme}</th><td><strong>{COTCP_PANEL_THEME}</strong></td></tr>
				<tr><th class="fw-normal">{PHP.L.cotcp_plug_admintheme}</th><td><strong>{COTCP_PANEL_ADMINTHEME}</strong></td></tr>
				<tr><th class="fw-normal">{PHP.L.cotcp_plug_defaultlang}</th><td><strong>{COTCP_PANEL_DEFAULTLANG}</strong></td></tr>
			</tbody>
		</table>
	</div>
</div>



<div class="card mb-3 rounded-3 border-0">
	<div class="card-header rounded-top-3 border-0">
		<h6 class="mb-0">{PHP.L.cotcp_plug_panel_cache_title}</h6>
	</div>
	<div class="card-body">
		<table class="table table-sm table-borderless mb-0">
			<tbody>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_cache}</th>
					<td>
						<!-- IF {COTCP_PANEL_CACHE} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_xtpl_cache}</th>
					<td>
						<!-- IF {COTCP_PANEL_XTPL_CACHE} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_cache_index}</th>
					<td>
						<!-- IF {COTCP_PANEL_CACHE_INDEX} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_cache_page}</th>
					<td>
						<!-- IF {COTCP_PANEL_CACHE_PAGE} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_cache_forums}</th>
					<td>
						<!-- IF {COTCP_PANEL_CACHE_FORUMS} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_cache_market}</th>
					<td>
						<!-- IF {COTCP_PANEL_CACHE_MARKET} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
<div class="card mb-3 rounded-3 border-0">
	<div class="card-header rounded-top-3 border-0">
		<h6 class="mb-0">{PHP.L.cotcp_plug_panel_modes_title}</h6>
	</div>
	<div class="card-body">
		<table class="table table-sm table-borderless mb-0 small">
			<tbody>
				<tr>
					<!-- IF {COTCP_PANEL_CUSTOMFUNCS} == {PHP.on} -->
					<th class="text-success small">{PHP.L.cotcp_plug_customfuncs}</th>
					<td>
						<i class="fa-solid fa-square-check text-success"></i>
					</td>
					<!-- ELSE -->
					<th class="text-danger small">{PHP.L.cotcp_plug_customfuncs}</th>
					<td>
						<i class="fa-solid fa-square-xmark text-secondary"></i>
					</td>
					<!-- ENDIF -->
				</tr>
				<tr>
					<!-- IF {COTCP_PANEL_DEBUG_MODE} == {PHP.on} -->
					<th class="text-danger small">{PHP.L.cotcp_plug_debug_mode}</th>
					<td>
						<i class="fa-solid fa-square-check text-success"></i>
					</td>
					<!-- ELSE -->
					<th class="text-success small">{PHP.L.cotcp_plug_debug_mode}</th>
					<td>
						<i class="fa-solid fa-square-xmark text-secondary"></i>
					</td>
					<!-- ENDIF -->
				</tr>
				<tr>
					<th class="fw-normal small">{PHP.L.cotcp_plug_multihost}</th>
					<td>
						<!-- IF {COTCP_PANEL_MULTIHOST} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_force_https}</th>
					<td>
						<!-- IF {COTCP_PANEL_FORCE_HTTPS} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_legacy_mode}</th>
					<td>
						<!-- IF {COTCP_PANEL_LEGACY_MODE} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_html_cleanup}</th>
					<td>
						<!-- IF {COTCP_PANEL_HTML_CLEANUP} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_display_errors}</th>
					<td>
						<!-- IF {COTCP_PANEL_DISPLAY_ERRORS} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_check_updates}</th>
					<td>
						<!-- IF {COTCP_PANEL_CHECK_UPDATES} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_ipcheck}</th>
					<td>
						<!-- IF {COTCP_PANEL_IPCHECK} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
				<tr><th class="fw-normal small">{PHP.L.cotcp_plug_authcache}</th>
					<td>
						<!-- IF {COTCP_PANEL_AUTHCACHE} == {PHP.on} -->
						<i class="fa-solid fa-square-check text-success"></i>
						<!-- ELSE -->
						<i class="fa-solid fa-square-xmark text-secondary"></i>
						<!-- ENDIF -->
						
					</td>
				</tr>
			</tbody>
		</table>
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
<!-- END: MAIN -->