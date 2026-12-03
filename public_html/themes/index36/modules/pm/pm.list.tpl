<!--
	/********************************************************************************
	* File: pm.list.tpl
	* Extension: Module 'pm'
	* Description: HTML template for Private Messages Module. pm.list.tpl (BS 5.3)
	* Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
	* Dependencies:
	* 		 Bootstrap 5.3.+ (https://getbootstrap.com/)
	* 		 Font Awesome Free 7.3 (https://fontawesome.com/)
	* Theme: Index36
	* Version=2.3.0
	* Created: 01 Feb 2026
	* Updated: 20 Oct 2026
	* Copyright (c) 2026 webitproff | https://github.com/webitproff
	* Source: https://github.com/webitproff/index36-cotonti-theme
	* License: BSD (Free distribution with saving Copyright (c) 2026 webitproff)
	********************************************************************************/
-->

<!-- BEGIN: MAIN -->
<div class="border-bottom py-3 px-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb d-flex mb-0 align-items-center">
            {PM_PAGETITLE}
		</ol>
	</nav>
</div>

<!-- BEGIN: BEFORE_AJAX -->
<div id="ajaxBlock">
	<!-- END: BEFORE_AJAX -->
	
	<div class="container-xl py-4">
		<p class="mb-0 mb-3">
			<i class="fa-solid fa-inbox me-2"></i>{PM_SUBTITLE}
		</p>
		
        <div class="row g-2 mb-4">
            <div class="col-12 col-lg-4">
				<a href="{PM_INBOX_URL}" class="btn btn-outline-primary w-100 rounded-0">
					<i class="fa-solid fa-inbox me-1"></i>{PHP.L.pm_inbox}
					<!-- IF {PM_INBOX_COUNT} > 0 -->
					<span class="badge text-bg-primary ms-1">{PM_INBOX_COUNT}</span>
					<!-- ENDIF -->
				</a>
			</div>
            <div class="col-12 col-lg-4">
				<a href="{PM_SENTBOX_URL}" class="btn btn-outline-primary w-100 rounded-0">
					<i class="fa-solid fa-paper-plane me-1"></i>{PHP.L.pm_sentbox}
					<!-- IF {PM_SENTBOX_COUNT} > 0 -->
					<span class="badge text-bg-secondary ms-1">{PM_SENTBOX_COUNT}</span>
					<!-- ENDIF -->
				</a>
			</div>
			<!-- IF {PM_SENDNEWPM_URL} -->
            <div class="col-12 col-lg-4">
				<a href="{PM_SENDNEWPM_URL}" class="btn btn-primary w-100 rounded-0">
					<i class="fa-solid fa-pen-to-square me-1"></i>{PHP.L.pm_sendnew}
				</a>
			</div>
			<!-- ENDIF -->
		</div>  
		
		<!-- Filters -->
		<div class="d-flex align-items-center flex-wrap gap-2 mb-4">
			<span class="text-muted small text-uppercase me-1">
				<i class="fa-solid fa-filter me-1"></i>{PHP.L.Filter}:
			</span>
			<div class="btn-group btn-group-sm" role="group" aria-label="PM filters">
				<a href="{PM_FILTER_ALL_URL}" class="btn btn-outline-secondary">
					<i class="fa-solid fa-list me-1"></i>{PHP.L.pm_all}
				</a>
				<a href="{PM_FILTER_UNREAD_URL}" class="btn btn-outline-secondary">
					<i class="fa-solid fa-envelope me-1"></i>{PHP.L.pm_unread}
				</a>
				<a href="{PM_FILTER_STARRED_URL}" class="btn btn-outline-secondary">
					<i class="fa-solid fa-star me-1"></i>{PHP.L.pm_starred}
				</a>
			</div>
			<span class="ms-auto text-muted small">
				{PHP.L.Total}: <strong>{TOTAL_ENTRIES}</strong>
			</span>
			<label class="form-check form-check-inline ms-2 mb-0" title="{PHP.L.Action}">
				<input class="form-check-input checkbox"
				type="checkbox"
				onclick="document.querySelectorAll('input.checkbox[name^=&quot;msg&quot;]').forEach(function (cb) { cb.checked = event.target.checked; });" />
				<span class="form-check-label small text-muted">{PHP.L.pm_all}/{PHP.L.pm_selected}</span>
			</label>
		</div>
		
		<form action="{PM_FORM_UPDATE}" method="post" name="update" id="update" class="ajax">
		
			<!-- IF {TOTAL_ENTRIES} > 0 -->
			<div class="card border-0 shadow-sm mb-5">
				<div class="card-body py-3">
					<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
						
						<div class="d-flex align-items-center gap-2 flex-wrap">
							<span class="fw-semibold small text-uppercase text-muted">
								<i class="fa-solid fa-list-check me-1"></i>{PHP.L.pm_selected}:
							</span>
							<select name="action" class="form-select form-select-sm w-auto">
								<option value="star">{PHP.L.pm_putinstarred}</option>
								<option value="delete">{PHP.L.Delete}</option>
							</select>
							<button type="submit" class="btn btn-sm btn-danger">
								<i class="fa-solid fa-check me-1"></i>{PHP.L.Confirm}
							</button>
						</div>	
						
					</div>
				</div>
			</div>
			<!-- ENDIF -->
		
			<!-- Messages list -->
			<!-- BEGIN: PM_ROW -->
			<article class="card border-0 shadow-sm mb-2 {PM_ROW_ODDEVEN}
			<!-- IF {PM_ROW_STATE} == 0 -->border-start border-4 border-primary<!-- ENDIF -->"
			data-id="{PM_ROW_ID}"
			data-num="{PM_ROW_NUM}"
			data-state="{PM_ROW_STATE}">
				<div class="card-body py-3">
					<div class="d-flex align-items-start gap-3">
						
						<div class="form-check mt-1 flex-shrink-0">
							<input class="form-check-input checkbox"
							type="checkbox"
							name="msg[{PM_ROW_ID}]"
							id="msg_{PM_ROW_ID}"
							value="{PM_ROW_ID}" />
						</div>
						
						<div class="flex-shrink-0 pt-1" title="{PHP.L.pm_read}">
							{PM_ROW_ICON_STATUS}
						</div>
						
						<div class="flex-grow-1 min-w-0">
							<div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-1">
								<div class="d-flex align-items-center gap-2 flex-wrap min-w-0">
									<h2 class="h6 mb-0 text-truncate">{PM_ROW_TITLE}</h2>
									<!-- IF {PM_ROW_STARED} -->
									<span class="badge text-bg-warning" title="{PHP.L.pm_starred}">
										<i class="fa-solid fa-star"></i>
									</span>
									<!-- ENDIF -->
									<!-- IF {PM_ROW_STATE} == 0 -->
									<span class="badge text-bg-primary">{PHP.L.pm_unread}</span>
									<!-- ENDIF -->
								</div>
								<time datetime="{PM_ROW_DATE_STAMP}" class="text-muted small flex-shrink-0">
									<i class="fa-regular fa-clock me-1"></i>{PM_ROW_DATE}
								</time>
							</div>
							
							<div class="d-flex flex-wrap align-items-center gap-2 small text-muted mb-2">
								<!-- IF {PM_SUBTITLE} == {PHP.L.pm_sentboxsubtitle} -->
								<span class="text-body-secondary" title="{PHP.L.Recipient}"><i class="fa-solid fa-arrow-right me-1"></i>{PHP.L.Recipient}</span>
								<!-- ELSE -->
								<span class="text-body-secondary" title="{PHP.L.Sender}"><i class="fa-solid fa-arrow-left me-1"></i>{PHP.L.Sender}</span>
								<!-- ENDIF -->
								<span class="fw-semibold text-body">{PM_ROW_USER_NAME}</span>
								<!-- IF {PM_ROW_USER_MAIN_GROUP_ICON} -->
								<span>{PM_ROW_USER_MAIN_GROUP_ICON}</span>
								<!-- ENDIF -->
							</div>
							<hr class="my-0 small text-body-secondary">
							<p class="my-0">
								{PM_ROW_TEXT|strip_tags($this)|mb_substr($this,0,120,'UTF-8')}
							</p>
						</div>
						
						<div class="d-flex flex-column flex-sm-row gap-1 flex-shrink-0">
							{PM_ROW_STAR}
							{PM_ROW_ICON_EDIT}
							{PM_ROW_ICON_DELETE_CONFIRM}
						</div>
						
					</div>
				</div>
			</article>
			<!-- END: PM_ROW -->
			
			<!-- BEGIN: PM_ROW_EMPTY -->
			<div class="card border-0 shadow-sm">
				<div class="card-body text-center py-5">
					<i class="fa-solid fa-inbox fa-3x text-muted mb-3 opacity-50"></i>
					<p class="text-muted mb-0">{PHP.L.None}</p>
				</div>
			</div>
			<!-- END: PM_ROW_EMPTY -->
			
			<!-- Mass actions + pagination -->
			<!-- IF {TOTAL_ENTRIES} > 0 -->
			<div class="card border-0 shadow-sm mt-3">
				<div class="card-body py-3">
					<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
						

						
						<!-- IF {TOTAL_PAGES} > 1 -->
						<nav aria-label="Messages pagination" class="min-w-0">
							<ul class="pagination pagination-sm justify-content-center justify-content-md-end mb-0">
								{PREVIOUS_PAGE}{PAGINATION}{NEXT_PAGE}
							</ul>
						</nav>
						<!-- ENDIF -->
						
					</div>
				</div>
			</div>
			<!-- ENDIF -->
			
		</form>
		
	</div>
	
	<!-- BEGIN: AFTER_AJAX -->
</div>
<!-- END: AFTER_AJAX -->

<!-- IF {PHP.usr.isadmin} AND {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="container-xl py-4">
	<div class="alert alert-secondary" role="alert">
		<div class="fw-semibold mb-2">{PHP.L.Index36_path_current_tpl}</div>
		<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
	</div>
</div>
<!-- ENDIF -->

<!-- END: MAIN -->