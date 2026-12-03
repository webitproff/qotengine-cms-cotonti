<!--
	/********************************************************************************
	* File: page.list.tpl
	* Extension: Module 'page'
	* Description: HTML template for Pages Module - page.list.tpl.
	* Compatibility: CMF/CMS Cotonti v.1.0.0.[](https://github.com/Cotonti/Cotonti)
	* Dependencies: 
	* 		 Bootstrap 5.3.+[](https://getbootstrap.com/); 
	* 		 Font Awesome Free 7.3[](https://fontawesome.com/)
	* Theme: Index36  
	* Version=2.2.1 
	* Created: 01 Feb 2026 
	* Updated: 09 Oct 2026  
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
			{LIST_BREADCRUMBS}
		</ol>
	</nav>
</div>
<div class="container-fluid p-3">
	{FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}		
	<div class="row">	
		<div class="col-lg-7">
			<div class="card border-0 shadow-sm p-1 mb-5">	
				<div class="gradient-border p-3">
					<!-- IF {LIST_CAT_TITLE} -->
					<div class="d-flex align-items-center gap-2">
						<h2 class="h4 fw-semibold mb-3">{LIST_CAT_TITLE}</h2>
					</div>
					<!-- ENDIF -->
					<!-- IF {LIST_CAT_DESCRIPTION} -->
					<p class="fs-5 fw-light">{LIST_CAT_DESCRIPTION}</p>
					<!-- ENDIF -->
				</div>
			</div>
		</div>	
		<div class="col-lg-5">
			<!-- IF {PHP|cot_plugin_active('search')} -->
			<div class="card mx-auto border-0 shadow-sm rounded-5 p-2" style="max-width:720px">
				<form action="{PHP|cot_url('search','tab=pag&sq=$this')}" method="GET" id="search" name="search" class="w-100 d-flex">
					<div class="input-group input-group-lg">
						<input type="hidden" name="e" value="search" />
						<input type="hidden" name="tab" value="pag" />
						<input type="hidden" name="l" value="{PHP.lang}" />
						<input type="text" name="sq" class="rounded-start-5 form-control" placeholder="{PHP.L.Search}..." />
						<button type="submit" class="btn btn-primary rounded-end-5 " title="{PHP.L.Search}">
							<i class="fa-solid fa-magnifying-glass"></i>
						</button>
					</div>
				</form>	
			</div>
			<!-- ENDIF -->
			<div class="d-flex align-items-center justify-content-between py-3 py-lg-4">
				<!-- IF {PHP.usr.maingrp} == 5 -->
				<a href="{PHP|cot_url('admin', 'm=structure&n=page')}" type="button" 
				title="{PHP.L.Index36_pageStructureCats}" 
				data-bs-toggle="tooltip" 
				data-bs-title="{PHP.L.Index36_pageStructureCatsAdmin}" 
				class="btn btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center" 
				style="width: 3rem; height: 3rem;">
					<i class="fa fa-list"></i>
				</a>
				<a href="{PHP|cot_url('admin','m=config&n=edit&o=module&p=page')}" type="button" 
				title="{PHP.L.Index36_pageConfigModule}" 
				data-bs-toggle="tooltip" 
				data-bs-title="{PHP.L.Index36_pageConfigModuleAdmin}" 
				class="btn btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center" 
				style="width: 3rem; height: 3rem;">
					<i class="fa fa-cog fa-lg"></i>
				</a>
				<!-- ENDIF -->
				<!-- IF {LIST_SUBMIT_NEW_PAGE_URL} -->
				<a href="{LIST_SUBMIT_NEW_PAGE_URL}" type="button" 
				title="{PHP.L.Submitnew}" 
				data-bs-toggle="tooltip" 
				data-bs-title="{PHP.L.Submitnew}" 
				class="btn btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center" 
				style="width: 3rem; height: 3rem;">
					<i class="fa fa-plus fa-lg"></i>
				</a>
				<!-- ENDIF -->
				<!-- IF {PHP|cot_plugin_active('contact')} -->
				<a href="{PHP|cot_url('contact')}" type="button" 
				title="{PHP.L.contact_contactUs}"
				data-bs-toggle="tooltip" 
				data-bs-title="{PHP.L.contact_contactUs}" 
				class="btn btn-outline-secondary btn-lg rounded-circle d-flex align-items-center justify-content-center" 
				style="width: 3rem; height: 3rem;" 
				>
					<i class="fa-solid fa-house-flag fa-lg"></i>
				</a>
				<!-- ENDIF -->
				<a type="button" 
				title="{PHP.L.Index36_pageListIconHelp}" 
				data-bs-toggle="modal" 
				data-bs-target="#PageListIconsHelp"
				class="btn btn-outline-secondary btn-lg rounded-circle d-flex align-items-center justify-content-center" 
				style="width: 3rem; height: 3rem;" 
				>
					<i class="fa-solid fa-circle-info fa-lg"></i>
				</a>
				<!-- IF {PHP.usr.auth_write} -->
				<!-- IF !{PHP.structure.page.unvalidated.path} -->
				<a href="{PHP|cot_url('page', 'c=unvalidated')}" type="button"
				title="{PHP.L.page_validation}" 
				data-bs-toggle="tooltip" data-bs-title="{PHP.L.page_validation}"
				class="btn btn-outline-secondary btn-lg rounded-circle d-flex align-items-center justify-content-center" 
				style="width: 3rem; height: 3rem;" 
				>
					<i class="fa-solid fa-edit fa-lg"></i>
				</a>
				<!-- ENDIF -->
				<!-- ENDIF -->
			</div>	
		</div>
	</div>
</div>
<div class="container-fluid px-3 pb-5">
	<div class="row">	
		<div class="col-lg-4 mb-5">
			<div class="card border-0 shadow-sm p-3 mb-5 border-start border-4 border-success">
				<!-- IF {PHP|cot_plugin_active('toc_page')} -->
				{PHP|cot_toc_page_render(1, 'toc_page.tree_docs_list')}
				<!-- ENDIF -->
			</div>
		</div>	
		<div class="col-lg-5">
			<!-- BEGIN: LIST_ROW -->	
			<article class="card border-0 shadow-sm mb-3 border-start border-4 border-prom">
				<div class="card-body py-3">
					<div class="d-flex align-items-start gap-3">
						<div class="flex-grow-1">
							<div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-1">
								<div class="d-flex align-items-center gap-2 flex-wrap min-w-0">
									<h2 class="h5 mb-0">
										<a href="{LIST_ROW_URL}" class="text-decoration-none">{LIST_ROW_TITLE}</a>
									</h2>
								</div>
							</div>
							<hr class="my-0 small text-body-secondary">
							<div class="d-none d-xl-block my-0">
								<!-- IF {LIST_ROW_DESCRIPTION} -->
								{LIST_ROW_DESCRIPTION|strip_tags($this)|mb_substr($this,0,120,'UTF-8')}...
								<!-- ELSE -->
								{LIST_ROW_TEXT_CUT|strip_tags($this)|mb_substr($this,0,120,'UTF-8')}...
								<!-- ENDIF -->
							</div>
						</div>
						<!-- IF {PHP.usr.isadmin} OR {PHP.usr.id} === {LIST_ROW_OWNER_ID} -->
						<div class="d-flex flex-column flex-sm-row gap-1 flex-shrink-0">
							<div class="dropdown">
								<button class="btn btn-outline-warning btn-lg rounded-circle d-flex align-items-center justify-content-center shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width:32px;height:32px;">
									<i class="fa-solid fa-ellipsis-v"></i>
								</button>
								<ul class="dropdown-menu dropdown-menu-end border shadow-sm py-2" style="min-width:280px;">
									<!-- IF {LIST_ROW_ADMIN_EDIT} -->
									<li>
										<a class="dropdown-item py-2 px-4" 
										href="{LIST_ROW_ADMIN_EDIT_URL}">
											{PHP.L.Edit}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {LIST_ROW_ADMIN_CLONE} -->
									<li>
										<a class="dropdown-item py-2 px-4" 
										href="{LIST_ROW_ADMIN_CLONE_URL}">
											{PHP.L.page_clone}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {LIST_ROW_ADMIN_DELETE} -->
									<li>
										<a class="dropdown-item py-2 px-4" 
										href="{LIST_ROW_ADMIN_DELETE_URL}">
											{PHP.L.Delete}
										</a>
									</li>
									<!-- ENDIF -->
									<!-- IF {LIST_ROW_ADMIN_UNVALIDATE} -->
									<li>
										<a class="dropdown-item py-2 px-4" 
										href="{LIST_ROW_ADMIN_UNVALIDATE_URL}">
											{PHP.L.Putinvalidationqueue}
										</a>
									</li>
									<!-- ENDIF -->
								</ul>
							</div>
						</div>
						<!-- ENDIF -->
					</div>
					<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
						<div class="d-flex align-items-center gap-2 flex-wrap">
							<div>
								{LIST_ROW_HITS}
							</div>
							<time datetime="{PM_ROW_DATE_STAMP}" class="text-muted small flex-shrink-0">
								<i class="fa-regular fa-clock me-1"></i>{LIST_ROW_CREATED}
							</time>	
							<!-- IF {LIST_ROW_COMMENTS_COUNT} > 0 -->
							<div class="position-absolute top-0 end-0 mt-2 me-2" data-bs-toggle="tooltip" data-bs-title="{PHP.L.2wd_Comments}">
								<span class="badge bg-primary">{LIST_ROW_COMMENTS_COUNT}</span>
							</div>
							<!-- ENDIF -->
						</div>	
					</div>
				</div>
			</article>
			
			<!-- END: LIST_ROW -->
			
			<!-- IF {PAGINATION} -->
			<nav class="mt-5">
				<ul class="pagination justify-content-center">
					{PREVIOUS_PAGE}
					{PAGINATION}
					{NEXT_PAGE}
				</ul>
			</nav>
			<div class="text-center">
				{PHP.L.Page} {CURRENT_PAGE} {PHP.L.Of} {TOTAL_PAGES}
			</div>
			<!-- ENDIF -->		
			
		</div>
		<div class="col-lg-3">
			<div class="position-sticky" style="top: 5rem;">
				<!-- IF {PHP|cot_plugin_active('tags')} -->
				<div class=" d-flex align-items-center justify-content-center">
					<div class="flex-grow-1">
						{LIST_TAG_CLOUD}
					</div>				
				</div>
				<!-- ENDIF -->
			</div>
		</div>
	</div>
</div>


<div class="modal fade" id="PageListIconsHelp" tabindex="-1" aria-labelledby="PageListIconsHelpLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="PageListIconsHelpLabel">{PHP.L.Index36_pageListIconHelp}</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				{PHP.L.Index36_pageListIconHelpContent}
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{PHP.L.Close}</button>
			</div>
		</div>
	</div>
</div>	
<!-- END: MAIN -->
