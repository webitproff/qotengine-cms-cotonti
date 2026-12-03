<!--
	/********************************************************************************
	* File: themes/admin/cotcp/plugins/cotcp/cotcp.admin.extrafields.info.tpl
	* Description: HTML template for the "Extrafields Info" 
	* block (current table, owner extension, type, caption, fields count) 
	* of the "CotCP" - Admin Theme for CMF Cotonti Control Panel
	* Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
	* Dependencies:
	* 		 Bootstrap 5.3.+ (https://getbootstrap.com/);
	* 		 Font Awesome Free 7.3 (https://fontawesome.com/);
	* 		 Plugin: cotcp (plugins/cotcp/cotcp.admin.extrafields.tags.php, hook: admin.extrafields.tags);
	* 		 Function: cotcp_plug_render_tpl('admin.extrafields.info', [...])
	* Usage: rendered into template tag {COTCP_EXTRAFIELDS_INFO}, 
	* output in the Cotonti admin Extrafields page template (themes/admin/cotcp/admin/extrafields.tpl), 
	* inside block  BEGIN: TABLE 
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
<div class="mb-3">
	<p>{PHP.L.cotcp_plug_extrafields_current_table}: <code>{COTCP_EXTRAFIELDS_TABLE}</code></p>
	<!-- IF {COTCP_EXTRAFIELDS_EXT_NAME} -->
	<p>{PHP.L.cotcp_plug_extrafields_current_extension}: {COTCP_EXTRAFIELDS_EXT_NAME}<!-- IF {COTCP_EXTRAFIELDS_EXT_CODE} --> (<code>{COTCP_EXTRAFIELDS_EXT_CODE}</code>)<!-- ENDIF --></p>
	<!-- ENDIF -->
	<!-- IF {COTCP_EXTRAFIELDS_EXT_TYPE} -->
	<p>{PHP.L.cotcp_plug_extrafields_current_type}: {COTCP_EXTRAFIELDS_EXT_TYPE}</p>
	<!-- ENDIF -->
	<!-- IF {COTCP_EXTRAFIELDS_EXT_CAPTION} -->
	<p>{PHP.L.cotcp_plug_extrafields_current_caption}: {COTCP_EXTRAFIELDS_EXT_CAPTION}</p>
	<!-- ENDIF -->
	<!-- IF {COTCP_EXTRAFIELDS_COUNT} -->
	<p>{PHP.L.cotcp_plug_extrafields_current_count}: {COTCP_EXTRAFIELDS_COUNT}</p>
	<!-- ENDIF -->
</div>
<!-- END: MAIN -->