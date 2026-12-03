<!--
	/********************************************************************************
	* File: page.usersblog.tpl
	* Extension: Module 'page'
	* Description: HTML template for Pages Module - page.usersblog.tpl.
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

<div class="container-xl py-4">
	<div class="row">
		<div class="col-12 col-lg-8">
			<!-- BEGIN: PAGE_MULTI -->
			<div class="card border-0 mb-4">
				<div class="card-header">
					{PHP.L.Index36_pageByEachContent}: {PAGE_TITLE}
				</div>
				<div class="card-body">
					{PAGE_MULTI_TABTITLES}
					<div class="mt-2 border-top">
						<nav aria-label="{PHP.L.Index36_pageByEachContent} Page Pagination" class="mt-3">
							<ul class="pagination pagination-sm justify-content-center">
								{PAGE_MULTI_TABNAV}
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<!-- END: PAGE_MULTI -->
			<div class="card border-0 shadow-sm p-3 p-lg-5 mb-5">
				<h1 class="fs-3 fw-bold mb-3">{PAGE_TITLE}</h1>
				<!-- IF {PAGE_DESCRIPTION} -->
				<p class="mb-4">{PAGE_DESCRIPTION}</p>
				<!-- ENDIF -->
				{FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
				<div class="row">		
					<div class="col-lg-6 mb-3">	
						<div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
							<div class="d-flex align-items-center gap-3">
								<div class="position-relative">
									<!-- IF {PHP|cot_plugin_active('usersavatarment')} -->	
									<!-- IF {PAGE_OWNER_AVATAR_SRC} -->
									<img src="{PAGE_OWNER_AVATAR_SRC}" alt="{PAGE_OWNER_NICKNAME}" class="img-fluid rounded-circle overflow-hidden" width="52" height="52" />
									<!-- ELSE -->
									<img src="{PHP.R.userimg_default_avatar}" alt="{PAGE_OWNER_NICKNAME}" class="img-fluid rounded-circle overflow-hidden" width="52" height="52" />
									<!-- ENDIF -->	
									<!-- ENDIF -->
								</div>
								<div>
									{PAGE_OWNER_NAME}
								</div>
							</div>
						</div>
					</div>
					
					<div class="col-lg-6 mb-3 d-flex align-items-center justify-content-center justify-content-lg-end">
						<div class="d-flex align-items-center gap-2">
							<!-- IF {PHP.pag_i18n_locales} > 1 -->
							<!-- BEGIN: I18N_LANG -->
							<ul class="list-inline mb-0 me-1"
							data-bs-toggle="tooltip"
							data-bs-title="{PHP.L.Language}"
							title="{PHP.L.Language}"
							>
								<!-- BEGIN: I18N_LANG_ROW -->
								<!-- IF {PHP.i18n_locale} != {I18N_LANG_ROW_CODE} -->
								<li class="list-inline-item">
									<a href="{I18N_LANG_ROW_URL}">
										<!-- IF {I18N_LANG_ROW_CODE|is_file('images/flags/$this.png')} -->
										<img src="images/flags/{I18N_LANG_ROW_CODE}.png" alt="{I18N_LANG_ROW_CODE}" class="me-1" style="width: 16px;" />
										<!-- ENDIF -->
										{I18N_LANG_ROW_TITLE}
									</a>
								</li>
								<!-- ENDIF -->
								<!-- END: I18N_LANG_ROW -->
							</ul>
							<!-- END: I18N_LANG -->
							<!-- ENDIF -->
							
							
							<!-- IF {PHP.usr.isadmin} -->
							<a href="{PHP|cot_url('admin','m=config&n=edit&o=module&p=page')}" type="button"
							title="{PHP.L.Adminpanel}"
							data-bs-toggle="tooltip"
							class="btn btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center"
							style="width: 3rem; height: 3rem;">
								<i class="fa fa-cog fa-lg"></i>
							</a>
							<!-- ENDIF -->
							
							<!-- IF {PHP.usr.auth_write} -->
							<a href="{PAGE_CAT|cot_url('page','m=add&c=$this')}" type="button"
							title="{PHP.L.page_addtitle}"
							data-bs-toggle="tooltip"
							class="btn btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center"
							style="width: 3rem; height: 3rem;">
								<i class="fa fa-plus fa-lg"></i>
							</a>
							<!-- ENDIF -->
							
							<!-- BEGIN: PAGE_ADMIN -->
							<div class="dropdown">
								<button class="btn btn-sm btn-outline-secondary rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 3rem; height: 3rem;">
									<i class="fas fa-ellipsis-v fa-lg"></i>
								</button>
								<ul class="dropdown-menu dropdown-menu-end border shadow-sm py-2" style="min-width:280px;">
									<!-- IF {PAGE_ADMIN_EDIT} -->
									<li>
										<a class="dropdown-item py-2 px-4" href="{PAGE_ADMIN_EDIT_URL}">
											{PHP.L.Edit}
										</a>
									</li>
									<!-- ENDIF -->
									<li><hr class="dropdown-divider my-1"></li>
									<!-- IF {PAGE_ADMIN_CLONE} -->
									<li>
										<a class="dropdown-item py-2 px-4" href="{PAGE_ADMIN_CLONE_URL}">
											{PHP.L.page_clone}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {PAGE_ADMIN_DELETE} -->
									<li>
										<a class="dropdown-item py-2 px-4" href="{PAGE_ADMIN_DELETE_URL}">
											{PHP.L.Delete}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {PAGE_ADMIN_UNVALIDATE} -->
									<li>
										<a class="dropdown-item py-2 px-4" href="{PAGE_ADMIN_UNVALIDATE_URL}">
											{PHP.L.Putinvalidationqueue}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {PHP|cot_plugin_active('i18n')} -->
									<li><hr class="dropdown-divider my-1"></li>
									<!-- IF {PAGE_I18N_TRANSLATE} -->
									<li>
										<a class="dropdown-item py-2 px-4" href="{PAGE_I18N_TRANSLATE_URL}">
											{PHP.L.i18n_translate}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {I18N_LANG_ROW_CLASS} == "selected" -->
									<li>
										<a class="dropdown-item py-2 px-4"
										href="{PHP|cot_url('plug','e=i18n','?m=page&a=edit&id={PHP.pag.page_id}&l={PHP.i18n_locale}')}">
											{PHP.L.i18n_editing}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {PAGE_I18N_DELETE} -->
									<li>
										<a class="dropdown-item py-2 px-4" href="{PAGE_I18N_DELETE_URL}">
											{PHP.L.i18n_delete}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- ENDIF -->
								</ul>
							</div>
							<!-- END: PAGE_ADMIN -->			
						</div>
					</div>
				</div>
				
				<div class="row text-center mb-5">
					<div class="col-12 col-sm-6 col-lg-3">
						<span class="badge bg-primary-subtle text-info-emphasis px-2 py-1">{PAGE_CREATED}</span>
						<span>·</span>
						<span class="badge rounded bg-success-subtle text-success-emphasis">{PAGE_LOCAL_STATUS}</span>
					</div>
					<div class="col-12 col-sm-6 col-lg-3">
						<span>8 min read</span> <!-- заглушка под время чтения -->
					</div>
					<div class="col-6 col-lg-3">
						<span class="badge bg-primary rounded-pill px-3 py-2 fs-6 shadow" 
						title="{PHP.L.Views}"
						data-bs-toggle="tooltip">
							<i class="fa-solid fa-thumbs-up"></i>
							{PAGE_HITS}
						</span>
					</div>
					<!-- IF {PHP|cot_plugin_active('comments')} -->
					<div class="col-6 col-lg-3">
						<span class="badge bg-primary rounded-pill px-3 py-2 fs-6 shadow" title="{PHP.L.comments_comments}">
							<i class="fa-solid fa-comment-dots"></i>
							{PAGE_COMMENTS_COUNT}
						</span>
					</div>
					<!-- ENDIF -->
				</div>	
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
				<div class="readmore-block mb-3" id="protected-block">
					<div class="readmore-body text-content mb-4">
						{PAGE_TEXT}
					</div>
					<div class="d-flex align-items-center my-4">
						<hr class="flex-grow-1">
						<button type="button"
						class="readmore-btn d-none"
						id="readMoreBtn"
						data-read-more="{PHP.L.market_read_more}"
						data-collapse="{PHP.L.market_collapse}">
							{PHP.L.market_read_more}
						</button>
						<hr class="flex-grow-1">
					</div>
				</div>
			</div>		
			<div class="d-flex justify-content-between align-items-center mb-3">
				<span class="small">
					<strong>{PHP.L.Filedunder}:</strong> {PAGE_CAT_PATH}
				</span>
			</div>
			<!-- IF {PHP|cot_plugin_active('tags')} -->
			<div class="mb-4">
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
			<!-- IF {PHP|cot_plugin_active('comments')} -->
			{PAGE_COMMENTS}
			<!-- ENDIF --> 
		</div>
		
		<!-- SIDEBAR -->
		<div class="col-12 col-lg-4">		
			<div class="position-sticky" style="top: 2rem;">
				<!-- IF {PAGE_TOC} -->
				<div>
					{PAGE_TOC}
				</div>
				<!-- ENDIF -->	
				
				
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
				

			</div>				
		</div>
	</div>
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

				<div class="card border-0 shadow-sm mb-5 overflow-hidden">
					<img src="{PHP.R.page_default_image}" class="card-img-top" style="height:112px; object-fit:cover;" alt="{PAGE_OWNER_NICKNAME}">
					<div class="card-body text-center pt-5 position-relative">
						<!-- IF {PHP|cot_plugin_active('usersavatarment')} -->	
						<!-- IF {PAGE_OWNER_AVATAR_SRC} -->
						<img src="{PAGE_OWNER_AVATAR_SRC}" alt="{PAGE_OWNER_NICKNAME}" class="rounded-circle border border-4 border-white position-absolute top-0 start-50 translate-middle-x" width="80" height="80" style="margin-top:-40px;">
						<!-- ELSE -->
						<img src="{PHP.R.userimg_default_avatar}" alt="{PAGE_OWNER_NICKNAME}" class="rounded-circle border border-4 border-white position-absolute top-0 start-50 translate-middle-x" width="80" height="80" style="margin-top:-40px;">
						<!-- ENDIF -->	
						<!-- ENDIF -->
						<!-- IF {PAGE_OWNER_FIRSTNAME} -->
						<h5 class="card-title mb-1"><a href="{PAGE_OWNER_DETAILS_URL}" class="text-decoration-none fw-medium">{PAGE_OWNER_FULL_NAME}</a></h5>
						<!-- ENDIF -->
						<p class="small mb-2"><a href="{PAGE_OWNER_DETAILS_URL}" class="fw-medium">{PAGE_OWNER_NICKNAME}</a></p>
						<p class="card-text small mb-4">
							Professional product designer and amateur cyclist living in New York City, USA.
						</p>
						<div class=" d-flex align-items-center justify-content-center gap-2">
							<button class="btn btn-sm btn-outline-secondary rounded-pill px-4">Follow</button>
							<!-- IF {PHP.usr.id} == 0 -->
							<a data-bs-toggle="modal" data-bs-target="#authModal"
							title="{PHP.L.Index36_usersSendPM}"
							class="btn btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center"
							style="width: 3rem; height: 3rem;">
								<i class="fa-regular fa-envelope fa-lg"></i>
							</a>
							<!-- ENDIF -->
							<!-- IF {PHP|cot_module_active('pm')} -->
							<!-- IF {PHP.usr.id} AND {PHP.usr.id} !== {PAGE_OWNER_ID} -->
							<a href="{PHP|cot_url('pm', 'm=send&to={PAGE_OWNER_ID}')}" 
							title="{PHP.L.Index36_usersSendPM}"
							class="btn btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
							style="width:38px;height:38px;">
								<i class="fa-regular fa-envelope fa-lg"></i>
							</a>
							<!-- ENDIF -->
							<!-- ENDIF -->
							<button class="btn btn-sm btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center" style="width:38px;height:38px;">
								<i class="fa-solid fa-ellipsis-h fa-lg"></i>
							</button>
						</div>
					</div>
				</div>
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
