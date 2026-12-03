<!--
	/********************************************************************************
	* Plugin "CotCP" 
	* Code=cotcp
	* Name=CotCP - Admin Theme for CMF Cotonti Control Panel
	* 
	* File: themes/admin/cotcp/plugins/cotcp/cotcp.admin.extrafields.info.tpl
	* Description: HTML template for connect in themes/admin/cotcp/admin.extrafields.tpl 
	* 		 block (current table, owner extension, type, caption, fields count) 
	* 		 of the "CotCP" - Admin Theme for CMF Cotonti Control Panel
	* Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
	* Dependencies:
	* 		 Bootstrap 5.3.+ (https://getbootstrap.com/);
	* 		 Font Awesome Free 7.3 (https://fontawesome.com/);
	* 		 Plugin: cotcp (plugins/cotcp/cotcp.admin.extrafields.tags.php, hook: admin.extrafields.tags);
	* 		 Function: cotcp_plug_render_tpl('admin.extrafields.info', [...])
	* Usage: rendered into template tag/tags: 
	*        {COTCP_EXTRAFIELDS_INFO} 
	*        inside Cotpl_block: TABLE  
	* 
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



<div class="mb-5">
	<div class="table-responsive">
	<table class="table table-sm table-border align-middle">
		<tbody class="py-3">
			<tr>
				<td class="text-muted" style="width:200px;">{PHP.L.cotcp_plug_extrafields_current_table}</td>
				<td><code>{COTCP_EXTRAFIELDS_TABLE}</code></td>
			</tr>
			<!-- IF {COTCP_EXTRAFIELDS_EXT_NAME} -->
			<tr>
				<td class="text-muted">{PHP.L.cotcp_plug_extrafields_current_extension}</td>
				<td>{COTCP_EXTRAFIELDS_EXT_NAME}</td>
			</tr>
			<!-- ENDIF -->
			<!-- IF {COTCP_EXTRAFIELDS_EXT_CODE} -->
			<tr>
				<td class="text-muted">{PHP.L.cotcp_plug_extrafields_current_ext_code}</td>
				<td><code>{COTCP_EXTRAFIELDS_EXT_CODE}</code></td>
			</tr>
			<!-- ENDIF -->
			<!-- IF {COTCP_EXTRAFIELDS_EXT_TYPE} -->
			<tr>
				<td class="text-muted">{PHP.L.cotcp_plug_extrafields_current_type}</td>
				<td>{COTCP_EXTRAFIELDS_EXT_TYPE}</td>
			</tr>
			<!-- ENDIF -->
			<!-- IF {COTCP_EXTRAFIELDS_EXT_CAPTION} -->
			<tr>
				<td class="text-muted">{PHP.L.cotcp_plug_extrafields_current_caption}</td>
				<td>{COTCP_EXTRAFIELDS_EXT_CAPTION}</td>
			</tr>
			<!-- ENDIF -->
			<!-- IF {COTCP_EXTRAFIELDS_COUNT} -->
			<tr>
				<td class="text-muted">{PHP.L.cotcp_plug_extrafields_current_count}</td>
				<td>{COTCP_EXTRAFIELDS_COUNT}</td>
			</tr>
			<!-- ENDIF -->
		</tbody>
	</table>
</div>
</div>
<!-- END: MAIN -->