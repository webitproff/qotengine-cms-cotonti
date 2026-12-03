<!--
	/********************************************************************************
	* File: pm.message.tpl
	* Extension: Module 'pm'
	* Description: HTML template for Private Messages Module (Bootstrap 5.3).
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

<!-- BEGIN: BEFORE_AJAX -->
<div id="ajaxBlock" class="pm-view-page">
<!-- END: BEFORE_AJAX -->

<div class="container-fluid py-3 py-md-4">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-11 col-xl-9">

      <nav aria-label="breadcrumb" class="mb-4">
        {PM_PAGETITLE}
      </nav>

      <!-- MAIN MESSAGE -->
      <article class="card border-0 shadow-sm mb-4 overflow-hidden" data-id="{PM_ID}">
        <header class="card-header bg-primary text-white py-3 border-0">
          <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-3 min-w-0">
              <i class="fa-solid fa-envelope-open-text fa-lg flex-shrink-0"></i>
              <h1 class="h5 mb-0 text-truncate">{PM_TITLE}</h1>
              <!-- IF {PM_STARED} -->
              <span class="badge text-bg-warning"><i class="fa-solid fa-star"></i></span>
              <!-- ENDIF -->
            </div>
            <div class="d-flex align-items-center gap-1 flex-shrink-0">
              {PM_STAR}
              {PM_EDIT}
              {PM_DELETE_CONFIRM}
            </div>
          </div>
        </header>

        <div class="card-body">
          <!-- Отправитель/получатель -->
          <div class="d-flex align-items-start gap-3 pb-3 mb-3 border-bottom">
            <figure class="mb-0 flex-shrink-0">
              {PM_USER_MAIN_GROUP_ICON}
            </figure>
            <div class="flex-grow-1 min-w-0">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="text-muted small text-uppercase">{PM_SENT_TYPE}:</span>
                <span class="fw-semibold">{PM_USER_NAME}</span>
                {PM_USER_MAIN_GROUP_TITLE}
              </div>
              <div class="d-flex flex-wrap align-items-center gap-3 small text-muted">
                <time datetime="{PM_DATE_STAMP}"><i class="fa-regular fa-clock me-1"></i>{PM_DATE}</time>
                <!-- IF {PM_USER_COUNTRY_FLAG} -->
                <span>{PM_USER_COUNTRY_FLAG} {PM_USER_COUNTRY}</span>
                <!-- ENDIF -->
                <a href="{PM_USER_DETAILS_URL}" class="text-decoration-none">
                  <i class="fa-solid fa-user me-1"></i>{PHP.L.Index36_public_profile_page}
                </a>
                <!-- IF {PM_USER_EMAIL} -->
                <span><i class="fa-solid fa-at me-1"></i>{PM_USER_EMAIL}</span>
                <!-- ENDIF -->
              </div>
            </div>
          </div>

          <!-- Текст сообщения -->
          <div class="message-content mb-4">
            {PM_TEXT}
          </div>

          <!-- Действия -->
          <div class="d-flex flex-wrap gap-2">
            {PM_QUOTE}
            {PM_HISTORY}
            <span class="ms-auto small text-muted" data-state="{PM_STATE}">
              <i class="fa-solid fa-hashtag me-1"></i>{PM_ID}
            </span>
          </div>
        </div>
      </article>

      <!-- REPLY -->
      <!-- BEGIN: REPLY -->
      <section class="card border-0 shadow-sm mb-4">
        <header class="card-header bg-light py-3">
          <h2 class="h6 mb-0">
            <i class="fa-solid fa-reply me-2 text-primary"></i>{PHP.L.pm_replyto}
          </h2>
        </header>
        <div class="card-body">
          <form action="{PM_FORM_SEND}" method="post" name="newpmform" class="needs-validation" novalidate>
            <div class="mb-3">
              <label for="newpmtitle" class="form-label small text-uppercase text-muted">{PHP.L.Subject}</label>
              {PM_FORM_TITLE}
            </div>
            <div class="mb-3">
              <label for="newpmtext" class="form-label small text-uppercase text-muted">{PHP.L.Message}</label>
              {PM_FORM_TEXT}
            </div>
            <div class="form-check mb-4">
              {PM_FORM_NOT_TO_SENTBOX}
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane me-1"></i>{PHP.L.Reply}
              </button>
              <a href="{PM_QUOTE_URL}"
                 class="btn btn-outline-secondary"
                 onclick="{PM_QUOTE_ONCLICK}">
                <i class="fa-solid fa-quote-left me-1"></i>{PHP.L.Quote}
              </a>
            </div>
          </form>
        </div>
      </section>
      <!-- END: REPLY -->

      <!-- HISTORY -->
      <div id="ajaxHistory">
        <!-- BEGIN: HISTORY -->
        <section class="card border-0 shadow-sm mb-4">
          <header class="card-header bg-light py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="h6 mb-0">
              <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>{PHP.L.pm_messagehistory}
            </h2>
            <div class="small text-muted">
              {PHP.L.Total}: <strong>{TOTAL_ENTRIES}</strong>
              · {PHP.L.Onpage}: <strong>{ENTRIES_ON_CURRENT_PAGE}</strong>
            </div>
          </header>

          <ol class="list-group list-group-flush mb-0" reversed>
            <!-- BEGIN: PM_ROW -->
            <li class="list-group-item px-3 py-3 {PM_ROW_ODDEVEN}"
                data-row="{PM_ROW_NUM}"
                data-id="{PM_ROW_ID}"
                data-state="{PM_ROW_STATE}">
              <div class="d-flex flex-column flex-md-row gap-3">
                <div class="flex-shrink-0 pt-1" title="{PHP.L.pm_read}">
                  {PM_ROW_ICON_STATUS}
                </div>
                <div class="flex-grow-1 min-w-0">
                  <div class="d-flex justify-content-between align-items-baseline gap-2 flex-wrap mb-1">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                      <span class="fw-semibold">{PM_ROW_USER_NAME}</span>
                      <!-- IF {PM_ROW_STARED} -->
                      <span class="badge text-bg-warning"><i class="fa-solid fa-star"></i></span>
                      <!-- ENDIF -->
                    </div>
                    <time datetime="{PM_ROW_DATE_STAMP}" class="small text-muted">
                      <i class="fa-regular fa-clock me-1"></i>{PM_ROW_DATE}
                    </time>
                  </div>
                  <div class="small mb-2">
                    {PM_ROW_TITLE}
                  </div>
                  <div class="message-content small">
                    {PM_ROW_TEXT}
                  </div>
                </div>
                <div class="d-flex gap-1 flex-shrink-0 align-items-start">
                  {PM_ROW_STAR}
                  {PM_ROW_ICON_EDIT}
                  {PM_ROW_ICON_DELETE}
                </div>
              </div>
            </li>
            <!-- END: PM_ROW -->

            <!-- BEGIN: PM_ROW_EMPTY -->
            <li class="list-group-item text-center py-5 text-muted">
              <i class="fa-solid fa-comment-slash fa-2x d-block mb-3 opacity-50"></i>
              {PHP.L.None}
            </li>
            <!-- END: PM_ROW_EMPTY -->
          </ol>

          <!-- BEGIN: PAGINATION -->
          <footer class="card-footer bg-transparent border-top-0 pt-3">
            <nav aria-label="{PHP.L.pm_messagehistory}">
              <div class="text-center small text-muted mb-2">
                {CURRENT_PAGE} / {TOTAL_PAGES}
              </div>
              <ul class="pagination pagination-sm justify-content-center mb-0">
                {PREVIOUS_PAGE}{PAGINATION}{NEXT_PAGE}
              </ul>
            </nav>
          </footer>
          <!-- END: PAGINATION -->
        </section>
        <!-- END: HISTORY -->
      </div>

      <!-- Навигация -->
      <nav class="d-flex flex-wrap gap-2 mt-4">
        <a href="{PM_INBOX_URL}" class="btn btn-outline-primary">
          <i class="fa-solid fa-inbox me-1"></i>{PHP.L.pm_inbox}
          <span class="badge text-bg-primary ms-1">{PM_INBOX_COUNT}</span>
        </a>
        <a href="{PM_SENTBOX_URL}" class="btn btn-outline-primary">
          <i class="fa-solid fa-paper-plane me-1"></i>{PHP.L.pm_sentbox}
          <span class="badge text-bg-primary ms-1">{PM_SENTBOX_COUNT}</span>
        </a>
        <!-- IF {PM_SENDNEWPM_URL} -->
        <a href="{PM_SENDNEWPM_URL}" class="btn btn-outline-success ms-auto">
          <i class="fa-solid fa-pen-to-square me-1"></i>{PHP.L.pm_sendnew}
        </a>
        <!-- ENDIF -->
      </nav>

    </div>
  </div>
</div>

<!-- BEGIN: AFTER_AJAX -->
</div>
<!-- END: AFTER_AJAX -->

<!-- IF {PHP.usr.isadmin} AND {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="container py-4">
	<div class="alert alert-info" role="alert">
		<div class="fw-semibold mb-2">{PHP.L.Index36_path_current_tpl}</div>
		<div class="fw-semibold">{PHP|cot_debug_tpl_url()}</div>
	</div>
</div>
<!-- ENDIF -->

<!-- END: MAIN -->