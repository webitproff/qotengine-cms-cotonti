
<!--
	/********************************************************************************
	* File: page.edit.tpl
	* Extension: Module 'page'
	* Description: HTML template for Pages Module - page.edit.tpl.
	* Compatibility: CMF/CMS Cotonti v.1.0.0.[](https://github.com/Cotonti/Cotonti)
	* Dependencies: 
	* 		 Bootstrap 5.3.+[](https://getbootstrap.com/); 
	* 		 Font Awesome Free 7.3[](https://fontawesome.com/)
	* Theme: Index36  
	* Version=2.2.1 
	* Created: 01 Feb 2026 
	* Updated: 09 Dec 2026  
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
			{PAGEEDIT_BREADCRUMBS}
		</ol>
	</nav>
</div>
<div class="container-xxl py-4">
	{FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
	
	<div class="row align-items-start mb-4">
		<div class="col-xl-6">
			<h2><span class="fw-bold">ID# {PAGEEDIT_FORM_ID}</span> {PAGEEDIT_PAGETITLE}</h2>
		</div>
		<div class="col-xl-6">
			<div class="d-flex align-items-center mb-1">
				<div class="me-2"><span class="fw-semibold">{PHP.L.Status}</span></div>
				<div class="rounded bg-warning text-dark me-1 px-1">{PAGEEDIT_FORM_LOCAL_STATUS}</div>
			</div>
		</div>
	</div>
	
	<div class="alert alert-info shadow small mb-5 position-relative">
		<button type="button" class="btn btn-lg position-absolute top-0 end-0 m-2"
		data-bs-dismiss="alert" aria-label="Close">
			<i class="fa fa-circle-xmark fa-lg fa-fw"></i>
		</button>
		<h4>{PHP.L.Index36_pageFormNoticeTitle}</h4>
		<div class="alert-body">{PHP.L.Index36_pageFormNoticeContent}</div>
	</div>
	
	<form action="{PAGEEDIT_FORM_SEND}" enctype="multipart/form-data" method="post" name="pageform">
		<div class="row align-items-center mb-5">
			
			<div class="col-xl-4">
				<div class="p-3 rounded-4" style="border: 5px #e72b2b solid;">
					<div class="d-flex align-items-center">
						<div class="me-2"><span class="fw-bold">{PHP.L.page_deletepage}:</span></div>
						<div class="me-1 px-1">{PAGEEDIT_FORM_DELETE}</div>
					</div>
				</div>
			</div>
			<div class="col-xl-4">
				
				<div class="col-12">
					<button type="submit" class="btn btn-sm btn-warning w-100 mb-3" name="rpagestate"
					value="1">{PHP.L.Submitforapproval}</button>
				</div>
				<div class="col-12">
					<button type="submit" class="btn btn-sm btn-secondary w-100" name="rpagestate"
					value="2">{PHP.L.Saveasdraft}</button>
				</div>
				
			</div>
			<!-- IF {PHP.usr_can_publish} -->
			<div class="col-xl-4">
				<button type="submit" class="btn btn-lg btn-success w-100" name="rpagestate"
				value="0"><i class="fa-solid fa-newspaper fa-xl me-2"></i>{PHP.L.Publish}</button>
			</div>
			<!-- ENDIF -->
		</div>	
		

		<!-- НАВИГАЦИЯ ПО ВКЛАДКАМ -->
		<ul class="nav nav-pills flex-column flex-sm-row mb-4 gap-2 flex-wrap" id="pills-tab" role="tablist">
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link active w-100" id="pills-main-tab" data-bs-toggle="pill"
				data-bs-target="#pills-main" type="button" role="tab"
				aria-controls="pills-main" aria-selected="true">
					<i class="fa-regular fa-file-alt me-1"></i> {PHP.L.Index36_pageForm_tab_main_required_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-meta_seo-tab" data-bs-toggle="pill"
				data-bs-target="#pills-meta_seo" type="button" role="tab"
				aria-controls="pills-meta_seo" aria-selected="false">
					<i class="fa-solid fa-magnifying-glass me-1"></i> {PHP.L.Index36_pageForm_tab_meta_seo_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-pictures-tab" data-bs-toggle="pill"
				data-bs-target="#pills-pictures" type="button" role="tab"
				aria-controls="pills-pictures" aria-selected="false">
					<i class="fa-regular fa-images me-1"></i> {PHP.L.Index36_pageForm_tab_pictures_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-files-tab" data-bs-toggle="pill"
				data-bs-target="#pills-files" type="button" role="tab"
				aria-controls="pills-files" aria-selected="false">
					<i class="fa-solid fa-paperclip me-1"></i> {PHP.L.Index36_pageForm_tab_files_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-dates-tab" data-bs-toggle="pill"
				data-bs-target="#pills-dates" type="button" role="tab"
				aria-controls="pills-dates" aria-selected="false">
					<i class="fa-regular fa-calendar-days me-1"></i> {PHP.L.Index36_pageForm_tab_dates_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-author-tab" data-bs-toggle="pill"
				data-bs-target="#pills-author" type="button" role="tab"
				aria-controls="pills-author" aria-selected="false">
					<i class="fa-regular fa-user me-1"></i> {PHP.L.Index36_pageForm_tab_author_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-tags-tab" data-bs-toggle="pill"
				data-bs-target="#pills-tags" type="button" role="tab"
				aria-controls="pills-tags" aria-selected="false">
					<i class="fa-solid fa-tags me-1"></i> {PHP.L.Index36_pageForm_tab_tags_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-extra-tab" data-bs-toggle="pill"
				data-bs-target="#pills-extra" type="button" role="tab"
				aria-controls="pills-extra" aria-selected="false">
					<i class="fa-solid fa-sliders me-1"></i> {PHP.L.Index36_pageForm_tab_extra_title}
				</button>
			</li>
			<li class="nav-item flex-fill" role="presentation">
				<button class="nav-link w-100" id="pills-other-tab" data-bs-toggle="pill"
				data-bs-target="#pills-other" type="button" role="tab"
				aria-controls="pills-other" aria-selected="false">
					<i class="fa-solid fa-ellipsis me-1"></i> {PHP.L.Index36_pageForm_tab_other_title}
				</button>
			</li>
		</ul>
		
		<div class="tab-content mb-5" id="pills-tabContent">
			
			<!-- 1. ГЛАВНОЕ И ОБЯЗАТЕЛЬНОЕ -->
			<div class="tab-pane fade show active" id="pills-main" role="tabpanel"
			aria-labelledby="pills-main-tab">
				<div class="card mb-4 border-0">
					<div class="card-body message-body">
						<div class="mb-3">
							<label class="form-label mb-2">
								<span class="me-3"><i class="fa-solid fa-folder-tree"></i></span>
								<span class="fw-bold">{PHP.L.Category}</span>
							</label>
							{PAGEEDIT_FORM_CAT}
						</div>
						<hr>
						<!-- IF {PHP|cot_plugin_active('multicat')} -->
						<div class="mb-3">
							<label for="multicat" class="form-label fw-semibold">
								<span class="me-3"><i class="fa-solid fa-folder-tree"></i></span>
								{PHP.L.multicat_cats}
							</label>
							<div class="text-warning"><small>{PAGEFORM_CAT_HINT}</small></div>
							<div class="input-group has-validation" id="multicat">{PAGEFORM_CAT}</div>
						</div>
						<hr>
				<!-- ELSE -->
				<div class="alert alert-info mb-2">
					<div>{PHP.L.Plugin}: <code>'multicat'</code></div>
					<div class="small">{PHP.L.Index36_ext_code_uninstlled}</div>
				</div>
				<!-- ENDIF -->

						<div class="mb-3">
							<label class="form-label">{PHP.L.Title} <span class="text-danger">*</span></label>
							{PAGEEDIT_FORM_TITLE}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.Parser}</label>
							{PAGEEDIT_FORM_PARSER}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.Index36_pageDescriptionFullContent} <span class="text-danger">*</span></label>
							{PAGEEDIT_FORM_TEXT}
						</div>
					</div>
				</div>
			</div>
			
			<!-- 2. META & SEO -->
			<div class="tab-pane fade" id="pills-meta_seo" role="tabpanel"
			aria-labelledby="pills-meta_seo-tab">
				<div class="card mb-4 border-0">
					<div class="card-body message-body">
						{PHP.L.Index36_pageSeoMeta}
						<div class="mb-3">
							<label class="form-label">{PHP.L.Index36_pageDescriptionShort} <span class="text-danger">*</span></label>
							{PAGEEDIT_FORM_DESCRIPTION}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.page_metatitle}</label>
							{PAGEEDIT_FORM_METATITLE}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.page_metadesc}</label>
							{PAGEEDIT_FORM_METADESC}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.Alias}</label>
							{PAGEEDIT_FORM_ALIAS}
						</div>
					</div>
				</div>
			</div>
			
			<!-- 3. ИЗОБРАЖЕНИЯ -->
			<div class="tab-pane fade" id="pills-pictures" role="tabpanel"
			aria-labelledby="pills-pictures-tab">
				<!-- IF {PAGEEDIT_FORM_IMAGES} -->
				<div class="card border-0 shadow-sm mb-4">
					<div class="card-body message-body">
						<h2 class="h5 mb-3">{PHP.L.pageimages_title}</h2>
						{PAGEEDIT_FORM_IMAGES}
					</div>
				</div>
				<!-- ELSE -->
				<div class="alert alert-info mb-2">
					<div>{PHP.L.Plugin}: <code>'pageimages'</code></div>
					<div class="small">{PHP.L.Index36_ext_code_uninstlled}</div>
				</div>
				<!-- ENDIF -->
			</div>
			
			<!-- 4. ФАЙЛЫ: ATTACHER + PFS -->
			<div class="tab-pane fade" id="pills-files" role="tabpanel"
			aria-labelledby="pills-files-tab">
				<div class="card mb-4">
					<div class="card-header d-flex align-items-center bg-none fw-bold">
						{PHP.L.Index36_pageFiles}
					</div>
					<div class="card-body">
				
				<div class="col-12">
					<label for="pageFile" class="form-label fw-semibold">{PHP.L.page_file}</label>
					<div class="input-group has-validation">{PAGEEDIT_FORM_FILE}</div>
					<small class="form-text text-muted">{PHP.L.page_filehint}</small>
				</div>
				<div class="col-12">
					<label for="pageUrl" class="form-label fw-semibold">{PHP.L.URL}</label>
					<div class="input-group has-validation">{PAGEEDIT_FORM_URL}</div>
					<div class="mt-2">{PAGEEDIT_FORM_URL_PFS} {PAGEEDIT_FORM_URL_SFS}</div>
					<small class="form-text text-muted">{PHP.L.page_urlhint}</small>
				</div>
				<div class="col-12">
					<label for="pageSize" class="form-label fw-semibold">{PHP.L.page_filesize}</label>
					<div class="input-group has-validation">{PAGEEDIT_FORM_SIZE}</div>
					<small class="form-text text-muted">{PHP.L.page_filesizehint}</small>
				</div>
				<div class="col-12">
					<label for="pageDownloads" class="form-label fw-semibold">{PHP.L.page_filehitcount}</label>
					<div class="input-group has-validation">{PAGEEDIT_FORM_FILE_DOWNLOADS}</div>
					<small class="form-text text-muted">{PHP.L.page_filehitcounthint}</small>
				</div>	
				</div>
				</div>
				<!-- attacher -->
				<!-- IF {PHP|cot_plugin_active('attacher')} -->
				<!-- IF {PHP|cot_auth('plug', 'attacher', 'W')} -->
				<div class="card mb-4">
					<div class="card-header">
						<h4 class="fs-6 mb-0">{PHP.L.att_add_pict_files} <code>(attacher)</code></h4>
					</div>
					<div class="card-body">
						{PAGEEDIT_FORM_ID|att_filebox('page', $this)}
					</div>
				</div>
				<!-- ENDIF -->
				<!-- ELSE -->
				<div class="alert alert-info mb-2">
					<div>{PHP.L.Plugin}: <code>'attacher'</code></div>
					<div class="small">{PHP.L.Index36_ext_code_uninstlled}</div>
				</div>
				<!-- ENDIF -->
				<!-- ENDIF -->
				
				
				<!-- IF {PHP|cot_module_active('pfs')} -->
				<div class="card mb-4">
					<div class="card-header d-flex align-items-center bg-none fw-bold">
						{PHP.L.Index36_pageFiles}
					</div>
					<div class="card-body">
						<div class="col-12">
							<label for="pageText" class="form-label fw-semibold">{PHP.L.PFS} <code>(PFS)</code></label>
							<div class="d-flex align-items-center mb-1">
								<div class="me-2">
									<!-- IF {PAGEEDIT_FORM_PFS} -->{PAGEEDIT_FORM_PFS}<!-- ENDIF -->
								</div>
								<div class="me-1 px-1">
									<!-- IF {PAGEEDIT_FORM_SFS} -->{PAGEEDIT_FORM_SFS}<!-- ENDIF -->
								</div>
							</div>
							<small class="form-text text-muted">{PHP.L.PFS_hint}</small>
						</div>
					</div>
				</div>
				<!-- ELSE -->
				<div class="alert alert-info mb-2">
					<div>{PHP.L.Module}: <code>'pfs'</code></div>
					<div class="small">{PHP.L.Index36_ext_code_uninstlled}</div>
				</div>
				<!-- ENDIF -->
			</div>
			
			<!-- 5. ДАТЫ -->
			<div class="tab-pane fade" id="pills-dates" role="tabpanel"
			aria-labelledby="pills-dates-tab">
				<div class="card mb-4">
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label">{PHP.L.Date} {PHP.L.Index36_pageDateCreated}</label>
							{PAGEEDIT_FORM_DATE|cot_selectbox_date(
							'{PHP.pag.page_date}',
							'short',
							'rpagedate',
							'{PHP.R.page_years_max_range_threshold}',
							'{PHP.R.page_years_min_range_threshold}',
							false,
							false)}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.Begin}</label>
							{PAGEEDIT_FORM_BEGIN}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.Expire}</label>
							{PAGEEDIT_FORM_EXPIRE|cot_selectbox_date(
							'{PHP.pag.page_expire}',
							'full',
							'rpageexpire',
							'{PHP.R.page_years_max_range_threshold}',
							'{PHP.R.page_years_min_range_threshold}',
							false,
							false)}
						</div>
						<div class="mb-3">
							<div class="d-flex align-items-center bg-none fw-bold">
								<span>{PAGEEDIT_FORM_DATENOW}</span>
								<span>{PHP.L.page_date_now}</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<!-- 6. АВТОР / ВЛАДЕЛЕЦ / ПРОСМОТРЫ -->
			<div class="tab-pane fade" id="pills-author" role="tabpanel"
			aria-labelledby="pills-author-tab">
				<div class="card mb-4">
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label">{PHP.L.Author}</label>
							{PAGEEDIT_FORM_AUTHOR}
						</div>
						<!-- BEGIN: ADMIN -->
						<div class="mb-3">
							<label class="form-label">{PHP.L.Owner}</label>
							{PAGEEDIT_FORM_OWNER_ID}
						</div>
						<div class="mb-3">
							<label class="form-label">{PHP.L.Hits}</label>
							{PAGEEDIT_FORM_HITS}
						</div>
						<!-- END: ADMIN -->
					</div>
				</div>
			</div>
			
			<!-- 7. ТЕГИ -->
			<div class="tab-pane fade" id="pills-tags" role="tabpanel"
			aria-labelledby="pills-tags-tab">
				<!-- IF {PHP|cot_plugin_active('tags')} -->
				<div class="card mb-4">
					<div class="card-header bg-none fw-bold d-flex align-items-center">
						<div class="flex-1"><div>{PHP.L.Tags}</div></div>
					</div>
					<div class="card-body">
						{PAGEEDIT_FORM_TAGS}
					</div>
				</div>
				<!-- ELSE -->
				<div class="alert alert-info mb-2">
					<div>{PHP.L.Plugin}: <code>'tags'</code></div>
					<div class="small">{PHP.L.Index36_ext_code_uninstlled}</div>
				</div>
				<!-- ENDIF -->
			</div>
			
			<!-- 8. ЭКСТРАПОЛЯ (доп. поля) -->
			<div class="tab-pane fade" id="pills-extra" role="tabpanel"
			aria-labelledby="pills-extra-tab">
				<div class="card mb-4">
					<div class="card-body">
						
					</div>
				</div>
			</div>
			
			<!-- 9. ДРУГОЕ -->
			<div class="tab-pane fade" id="pills-other" role="tabpanel"
			aria-labelledby="pills-other-tab">
				
				<!-- Ключевые точки управления (удаление) -->
				<div class="card mb-4">
					<div class="card-header bg-none fw-bold d-flex align-items-center">
						<div class="flex-1"><div>{PHP.L.Index36_pageKeyControlPoints}</div></div>
					</div>
					<div class="card-body">
						
					</div>
				</div>

				
				<!-- YouTube -->
				<!-- IF {MARKET_YOUTUBE_ID} -->
				<div class="mb-3">
					<div data-bs-toggle="tooltip" data-bs-html="true" data-bs-title="{PHP.L.market_youtube_id_tooltip}">
						<a data-fancybox="video" data-type="iframe"
						data-src="https://www.youtube.com/watch?v={MARKET_YOUTUBE_ID}"
						data-caption="{PHP.L.market_youtube_id_datacaption}"
						href="javascript:void(0);"
						class="btn btn-common btn-video w-100">
							<i class="fa-brands fa-square-youtube mx-2"></i>
							<span>{MARKET_YOUTUBE_ID_TITLE}</span>
						</a>
					</div>
				</div>
				<!-- ENDIF -->
				
				<!-- Forum -->
				<!-- IF {MARKET_FORUM_LINK} -->
				<div class="mb-3">
					<div data-bs-toggle="tooltip" data-bs-html="true" data-bs-title="{PHP.L.market_forum_link_tooltip}">
						<a href="{MARKET_FORUM_LINK}" class="btn btn-common btn-forum w-100">
							<i class="fa-solid fa-person-circle-question mx-2"></i>
							<span>{MARKET_FORUM_LINK_TITLE}</span>
						</a>
					</div>
				</div>
				<!-- ENDIF -->
				
				<!-- post in telegram chanel -->
				<!-- IF {PHP|cot_plugin_active('tgm4page')} -->
				<!-- IF {PHP|cot_auth('plug', 'tgm4page', 'W')} -->
				<div class="col-12">{TGM4PAGE_EDIT_ACTION}</div>
				<!-- ENDIF -->
				
				<!-- ELSE -->
				<div class="alert alert-info mb-2">
					<div>{PHP.L.Plugin}: <code>'tgm4page'</code></div>
					<div class="small">{PHP.L.Index36_ext_code_uninstlled}</div>
				</div>
				<!-- ENDIF -->
			</div>
			
		</div>
	</form>
</div>

<script>
	// Скрипт для переключения вкладок (если Bootstrap JS не используется или для надёжности)
	(function() {
		const tabs = document.querySelectorAll('#pills-tab .nav-link');
		const panes = document.querySelectorAll('.tab-pane');
		
		function activateTab(tabId) {
			// Убираем активные классы у всех кнопок
			tabs.forEach(tab => {
				tab.classList.remove('active');
				tab.setAttribute('aria-selected', 'false');
			});
			// Убираем активные классы у всех панелей
			panes.forEach(pane => {
				pane.classList.remove('show', 'active');
			});
			
			// Активируем выбранную кнопку
			const targetButton = document.querySelector(`#pills-tab .nav-link[data-bs-target="${tabId}"]`);
			if (targetButton) {
				targetButton.classList.add('active');
				targetButton.setAttribute('aria-selected', 'true');
			}
			// Активируем нужную панель
			const targetPane = document.querySelector(tabId);
			if (targetPane) {
				targetPane.classList.add('show', 'active');
			}
		}
		
		// Добавляем обработчики на каждую кнопку
		tabs.forEach(tab => {
			tab.addEventListener('click', function(e) {
				e.preventDefault();
				const target = this.getAttribute('data-bs-target');
				if (target) activateTab(target);
			});
		});
	})();
</script>

<!-- IF {PHP.usr.maingrp} == 5 -->
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary mt-5" role="alert">
	<div class="fw-semibold mb-2 small">{PHP.L.cotcp_path_current_tpl}</div>
	<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- ENDIF -->

<!-- END: MAIN -->


