<!--
	/********************************************************************************
	* File: page.tpl
	* Extension: Module 'page'
	* Description: HTML template for Pages Module - page.tpl.
	* Compatibility: CMF/CMS Cotonti v.1.0.0.[](https://github.com/Cotonti/Cotonti)
	* Dependencies: 
	* 		 Bootstrap 5.3.+[](https://getbootstrap.com/); 
	* 		 Font Awesome Free 7.3[](https://fontawesome.com/)
	* Theme: Index36  
	* Version=2.2.1 
	* Created: 01 Feb 2026 
	* Updated: 09 Nov 2026  
	* Copyright (c) 2026 webitproff | https://github.com/webitproff
	* Source: https://github.com/webitproff/index36-cotonti-theme
	* Demo : https://freelance-script.abuyfile.com 
	* Help and support: https://abuyfile.com/ru/forums/cotonti/original/skins/index36
	* License: BSD (Free distribution with saving Copyright (c) 2026 webitproff)  
	********************************************************************************/
-->
<!-- BEGIN: MAIN -->
<div class="border-bottom py-3 px-3">
	<nav aria-label="breadcrumb">
		<ol class="breadcrumb d-flex mb-0">
			{PAGE_BREADCRUMBS}
		</ol>
	</nav>
</div>
<div class="container-xxl py-4 px-0 px-lg-3">
	<div class="row">
		<div class="col-12 col-lg-8">	
			<h1 class="h3 mb-2">{PAGE_TITLE}</h1>		
			<!-- IF {PAGE_DESCRIPTION} -->
			<p class="text-muted mb-2">{PAGE_DESCRIPTION}</p>
			<!-- ENDIF -->
			{FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
			
			<div class="d-flex justify-content-between align-items-center mb-3">
				<!-- IF {PHP|cot_plugin_active('comments')} -->
                <span class="badge bg-primary rounded-pill px-3 py-2 fs-6 d-flex align-items-center gap-2 shadow">
                    <i class="fa-solid fa-comment-dots"></i>
                    {PAGE_COMMENTS_COUNT}
				</span>
				<!-- ENDIF -->
				<span class="badge rounded-pill bg-warning bg-opacity-10 text-warning">{PAGE_LOCAL_STATUS}</span>
				<span class="small">
					<strong>{PHP.L.Filedunder}:</strong> {PAGE_CAT_PATH}
				</span>
			</div>
			<!-- IF {PHP|cot_plugin_active('tags')} -->
			<div class="mb-4">
				<strong>{PHP.L.Tags}:</strong>
				<!-- BEGIN: PAGE_TAGS_ROW -->
				<!-- IF {PHP.tag_i} > 0 --> <!-- ENDIF -->
				<a href="{PAGE_TAGS_ROW_URL}" title="{PAGE_TAGS_ROW_TAG}" rel="nofollow" class="text-decoration-none">
					<i class="fa-solid fa-tag fa-lg"></i> <span class="badge rounded-pill bg-info bg-opacity-10 text-info">{PAGE_TAGS_ROW_TAG}</span>
				</a>
				<!-- END: PAGE_TAGS_ROW -->
				<!-- BEGIN: PAGE_NO_TAGS -->
				<span class="text-muted">{PAGE_NO_TAGS}</span>
				<!-- END: PAGE_NO_TAGS -->
			</div>
			<!-- ENDIF --> 
			
			<div class="mb-4">
				<!-- IF {PHP|cot_plugin_active('attacher')} -->
				<!-- IF {PAGE_ID|att_count('page', $this, '', 'images')} > 0 -->
				<!-- IF {PAGE_ID|att_count('page', $this, '', 'images')} > 0 -->
				<div class="mb-3">{PAGE_ID|att_display('page', $this, '', 'attacher.display.grid.first', 'images', '1')}</div>
				<!-- ENDIF -->
				<!-- IF {PAGE_ID|att_count('page', $this, '', 'images')} > 1 -->
				<div class="mb-3">{PAGE_ID|att_display('page', $this, '', 'attacher.display.grid.other', 'images', '')}</div>
				<!-- ENDIF -->
				<!-- ELSE -->
				<div class="position-relative overflow-hidden rounded-5 shadow-bottom" style="aspect-ratio: 2 / 1; background-image: url('{PHP.R.page_default_image}'); background-size: cover; background-position: center;"></div>
				<!-- ENDIF -->
				<!-- ENDIF -->
			</div>
			
			<article class="card shadow-sm mb-4">
				<div class="card-body">
					<!-- IF {PAGE_TOC} -->
					{PAGE_TOC}
					<!-- ENDIF -->
					<div class="text-content mb-4">
						{PAGE_TEXT}
					</div>
					<!-- BEGIN: PAGE_FILE -->
					<div class="mt-4 p-3 border rounded">		
						<!-- BEGIN: MEMBERSONLY -->
						<p class="fw-bold mb-2">
							<i class="fa-solid fa-lock"></i> {PAGE_TITLE}
						</p>
						<!-- END: MEMBERSONLY -->					
						<!-- BEGIN: DOWNLOAD -->
						<p class="mb-2">
							<i class="fa-solid fa-download"></i>
							{PHP.L.Download}:
							<a href="{PAGE_FILE_URL}" class="fw-bold">{PAGE_TITLE}</a>
						</p>
						<!-- END: DOWNLOAD -->						
						<p class="mb-1">
							{PHP.L.Filesize}: {PAGE_FILE_SIZE}{PHP.L.kb}
						</p>
						<p class="mb-0">
							{PHP.L.Downloaded}: {FILE_DOWNLOADS_TIMES}
						</p>
					</div>
					<!-- END: PAGE_FILE -->
				</div>
			</article>	
			<!-- IF {PHP|cot_plugin_active('comments')} -->
			{PAGE_COMMENTS}
			<!-- ENDIF --> 
		</div>
		
		<!-- SIDEBAR -->
		<div class="col-12 col-lg-4">	
			<div class="card border-0 shadow-sm overflow-hidden mb-5">
				
				<!-- IF {PAGE_OWNER_BACKGROUND_SRC} -->
				<img src="{PAGE_OWNER_BACKGROUND_SRC}"
				class="card-img-top"
				style="height:152px; object-fit:cover;"
				alt="{PAGE_OWNER_USERNAME}">
				<!-- ELSE -->
				<img src="{PHP.R.userimg_default_background}"
				class="card-img-top"
				style="height:152px; object-fit:cover;"
				alt="{PAGE_OWNER_USERNAME}">
				<!-- ENDIF -->
				
				<div class="card-body message-body pt-5 position-relative">
					<div class="text-center">
						<div class="position-absolute top-0 start-50 translate-middle-x" style="margin-top:-50px;">
							<!-- IF {PAGE_OWNER_AVATAR_SRC} -->
							<img src="{PAGE_OWNER_AVATAR_SRC}"
							alt="{PAGE_OWNER_NICKNAME}"
							class="rounded-circle user-details-img"
							width="80" height="80">
							<!-- ELSE -->
							<img src="{PHP.R.userimg_default_avatar}"
							alt="{PAGE_OWNER_NICKNAME}"
							class="rounded-circle user-details-img"
							width="80" height="80">
							<!-- ENDIF -->
						</div>
						
						<h5 class="card-title mb-2 mt-4 text-uppercase fw-medium">
							{PAGE_OWNER_NICKNAME}
						</h5>
					</div>
					
					
					<div class="row justify-content-between">
						<div class="col-md-auto text-center text-md-start">
							
							
							<!-- IF {PHP|cot_plugin_active('whosonline')} -->
							<!-- IF {PAGE_OWNER_ONLINE} -->
							<p class="my-2">
								<span class="badge text-bg-success">{PHP.L.Online}</span>
							</p>
							<!-- ELSE -->
							<p class="my-2">
								<span class="badge text-bg-secondary">{PHP.L.Offline}</span>
							</p>
							<!-- ENDIF -->
							<!-- ENDIF -->
						</div>
						<div class="col-md-auto text-center text-md-end">
							
							<p class="small">{PHP.L.Lastlogged}: {PAGE_OWNER_LASTLOG}</p>
						</div>
					</div>
					
					
					<!-- IF {PHP|cot_plugin_active('xtradbrowusers')} --> <!-- начало экстраполя пользователей -->
					
					<!-- IF {PAGE_OWNER_XTRA_X020_ABOUT_VENDOR_TEXT} -->
					<div class="d-flex mb-3">
						<div class="contact-icon about me-3">
							<i class="fa-solid fa-circle-info fa-xl"></i>
						</div>
						<div>
							<div class="contact-label">{PAGE_OWNER_XTRA_X020_ABOUT_VENDOR_TEXT_TITLE}</div>
							<div class="contact-value">{PAGE_OWNER_XTRA_X020_ABOUT_VENDOR_TEXT}</div>
						</div>
					</div>
					<!-- ENDIF -->
					
					<!-- IF {PAGE_OWNER_XTRA_X021_GITHUB_VALUE} --> 
					<div class="d-flex align-items-center mb-3">
						<div class="contact-icon github me-3">
							<i class="fa-brands fa-square-github fa-xl"></i>
						</div>
						<div>
							<div class="contact-label">{PAGE_OWNER_XTRA_X021_GITHUB_TITLE}</div>
							<a href="https://github.com/{PAGE_OWNER_XTRA_X021_GITHUB}" target="_blank" rel="noopener noreferrer" class="contact-link">
								{PHP.L.xtradbrowusers_custom_github_details}
							</a>
						</div>
					</div>
					<!-- ENDIF -->	
					
					<!-- IF {PAGE_OWNER_XTRA_X010_PHONE_VENDOR_ORDERS_VALUE} -->
					<div class="d-flex align-items-center mb-3">
						<div class="contact-icon phone me-3">
							<i class="fa-solid fa-phone fa-xl"></i>
						</div>
						<div>
							<div class="contact-label">{PAGE_OWNER_XTRA_X010_PHONE_VENDOR_ORDERS_TITLE}</div>
							<div class="d-flex align-items-center">
								<span id="phone-{PAGE_OWNER_ID}" class="contact-value fs-3" style="letter-spacing:2px"></span>
								<button type="button" class="btn btn-outline-primary btn-sm ms-2"
								id="show-phone-btn-{PAGE_OWNER_ID}"
								data-phone="{PAGE_OWNER_XTRA_X010_PHONE_VENDOR_ORDERS_VALUE}"
								onclick="document.getElementById('phone-{PAGE_OWNER_ID}').textContent = this.dataset.phone; this.style.display='none';">
									<i class="fa-solid fa-eye me-1"></i> {PHP.L.xtradbrowusers_details_tpl_show_hidden_content}
								</button>
							</div>
						</div>
					</div>
					<!-- ENDIF -->
					
					<!-- IF {PAGE_OWNER_XTRA_X011_TG_VENDOR_ORDERS_VALUE} -->
					<div class="d-flex align-items-center mb-3">
						<div class="contact-icon telegram me-3">
							<i class="fa-brands fa-telegram fa-xl"></i>
						</div>
						<div>
							<div class="contact-label">{PAGE_OWNER_XTRA_X011_TG_VENDOR_ORDERS_TITLE}</div>
							<a href="https://t.me/{PAGE_OWNER_XTRA_X011_TG_VENDOR_ORDERS_VALUE}" target="_blank" rel="noopener noreferrer" class="telegram-link">
								@{PAGE_OWNER_XTRA_X011_TG_VENDOR_ORDERS_VALUE}
							</a>
						</div>
					</div>
					<!-- ENDIF -->
					
					<!-- IF {PAGE_OWNER_XTRA_X012_TG_CHANEL_VENDOR_VALUE} -->
					<div class="d-flex align-items-center mb-3">
						<div class="contact-icon telegram me-3">
							<i class="fa-brands fa-telegram fa-xl"></i>
						</div>
						<div>
							<div class="contact-label">{PAGE_OWNER_XTRA_X012_TG_CHANEL_VENDOR_TITLE}</div>
							<a href="https://t.me/{PAGE_OWNER_XTRA_X012_TG_CHANEL_VENDOR_VALUE}" target="_blank" rel="noopener noreferrer" class="telegram-link">
								@{PAGE_OWNER_XTRA_X012_TG_CHANEL_VENDOR_VALUE}
							</a>
						</div>
					</div>
					<!-- ENDIF -->
					
					<!-- ENDIF -->	<!-- конец экстраполя пользователей cot_plugin_active('xtradbrowusers') -->
					
					<!-- IF {PAGE_OWNER_DETAILS_URL} -->
					<a href="{PAGE_OWNER_DETAILS_URL}" class="btn btn-accent w-100 rounded-0 border border-secondary" title="{PHP.L.Index36_page_owner_profile_page_hint}">
						{PHP.L.Index36_page_owner_profile_page}
					</a>
					<!-- ENDIF -->		
					
					<ul class="list-group list-group-flush">
						
						<!-- IF {PHP|cot_module_active('pm')} AND {PHP.usr.id} > 0 AND {PHP.usr.id} != {PAGE_OWNER_ID} -->
						<li class="list-group-item px-0">
							<a href="{PHP.item.user_id|cot_url('pm','m=send&to=$this', '', 1)}"><i class="fa-regular fa-envelope fa-xl me-3"></i> {PHP.L.users_sendpm}</a>
						</li>
						<!-- ENDIF -->
						
						<!-- IF {PAGE_CREATED} -->
						<li class="list-group-item px-0">
							<strong>{PHP.L.market_date_published}</strong> {PAGE_CREATED}
						</li>
						<!-- ENDIF -->
						
						<!-- IF {PAGE_UPDATED} -->
						<li class="list-group-item px-0">
							<strong>{PHP.L.market_latest_update}</strong> {PAGE_UPDATED}
						</li>
						<!-- ENDIF -->
						
					</ul>
					
				</div>
			</div>
			<!-- BEGIN: PAGE_ADMIN -->
			
			
			<div class="card shadow-sm mb-4">
				<div class="card-header" style="background-color: var(--bs-header-bg);">
					<p class="h6 my-2">
						<i class="fa-solid fa-gear fa-xl"></i> {PHP.L.Adminpanel}
					</p>
				</div>
				<ul class="list-group list-group-flush">
					<!-- IF {PHP.usr.isadmin} -->
					<li class="list-group-item">
						<a href="{PHP|cot_url('admin')}">{PHP.L.Adminpanel}</a>
					</li>
					<!-- ENDIF -->
					<li class="list-group-item">
						<a href="{PAGE_CAT|cot_url('page','m=add&c=$this')}">{PHP.L.page_addtitle}</a>
					</li>
					<li class="list-group-item">{PAGE_ADMIN_UNVALIDATE}</li>
					<li class="list-group-item">{PAGE_ADMIN_EDIT}</li>
					<li class="list-group-item">{PAGE_ADMIN_CLONE}</li>
					<li class="list-group-item">{PAGE_ADMIN_DELETE}</li>
					<!-- IF {PAGE_I18N_TRANSLATE} -->
					<li class="list-group-item">{PAGE_I18N_TRANSLATE}</li>
					<!-- ENDIF -->
					<!-- IF {PAGE_I18N_DELETE} -->
					<li class="list-group-item">{PAGE_I18N_DELETE}</li>
					<!-- ENDIF -->
				</ul>
			</div>
			<!-- END: PAGE_ADMIN -->			
			
			<!-- BEGIN: PAGE_MULTI -->
			<div class="card shadow-sm">
				<div class="card-header">
					<h2 class="h6 mb-0">
						<i class="fa-solid fa-list"></i> {PHP.L.Summary}
					</h2>
				</div>
				<div class="card-body">
					{PAGE_MULTI_TABTITLES}
					<div class="mt-2 border-top">
						<nav aria-label="{PHP.L.Summary} Page Pagination" class="mt-3">
							<ul class="no-vertical-pagination pagination pagination-sm justify-content-center">
								{PAGE_MULTI_TABNAV}
							</ul>
						</nav>
						
					</div>
				</div>
			</div>
			<!-- END: PAGE_MULTI -->	
		</div>
	</div>
	
	<!-- IF {PHP|cot_plugin_active('similar')} --> 
	{SIMILAR_PAGES}
	<!-- ENDIF -->	
	
</div>
<style>
	.user-details-img {
	border: 5px solid;
	border-color: #ff8809;
	background-color: #f8f9fa;
	padding: 3px;
	inline-size: 120px;
	box-sizing: border-box;
	}
</style>
<!-- IF {PHP.usr.isadmin} --> 
<div class="container-fluid px-3 px-lg-5 py-5">
	<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
	<div class="alert alert-secondary" role="alert">
		
		<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
		
	</div>
	<!-- ENDIF -->
</div>
<!-- ENDIF -->

<!-- END: MAIN -->

<script type="application/ld+json">
	{
		"@context": "https://schema.org",
		"@graph": [
		{
			"@type": "WebPage",
			"url": "{PHP.cfg.mainurl}/{PAGE_URL}",
			"@id": "{PHP.cfg.mainurl}/{PAGE_URL}#webpage",
			"name": "{PAGE_TITLE}",
			"description": "{PAGE_TEXT|strip_tags($this)|mb_substr($this,0,1999,'UTF-8')|preg_replace('/([\"\\\\])/u','\\$1',$this)|preg_replace('/\\s+/u',' ',$this)}",
			"headline": "{PAGE_TITLE}",
			"inLanguage": "{PHP.usr.lang}",
			"relatedLink": [
			"{PHP.cfg.mainurl}/{PAGE_CAT_URL}",
			"{PHP.cfg.mainurl}/contact"
			],
			"isPartOf": {
				"@type": "WebSite",
				"@id": "{PHP.cfg.mainurl}/#website",
				"url": "{PHP.cfg.mainurl}/"
			},
			"breadcrumb": {
				"@id": "{PHP.cfg.mainurl}/{PAGE_URL}#breadcrumb"
			}
		},
		{
			"@type": "BreadcrumbList",
			"@id": "{PHP.cfg.mainurl}/{PAGE_URL}#breadcrumb",
			"itemListElement": [
			{
				"@type": "ListItem",
				"position": 1,
				"name": "{PHP.L.Main}",
				"item": "{PHP.cfg.mainurl}"
			},
			{
				"@type": "ListItem",
				"position": 2,
				"name": "{PAGE_CAT_TITLE}",
				"item": "{PHP.cfg.mainurl}/{PAGE_CAT_URL}"
			},
			{
				"@type": "ListItem",
				"position": 3,
				"name": "{PAGE_TITLE}",
				"item": "{PHP.cfg.mainurl}/{PAGE_URL}"
			}
			]
		}
		]
	}
</script>
