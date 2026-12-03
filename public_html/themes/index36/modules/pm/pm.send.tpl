<!--
	/********************************************************************************
	* File: pm.send.tpl
	* Extension: Module 'pm'
	* Description: HTML template for Private Messages Module (BS 5.3).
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
<div id="ajaxBlock">
<!-- END: BEFORE_AJAX -->

<div class="container-xl py-4">

  <!-- Header -->
  <header class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
    <div class="min-w-0">
      <nav aria-label="breadcrumb">
        {PMSEND_TITLE}
      </nav>
      <h1 class="h3 mb-0 mt-2">
        <i class="fa-solid fa-paper-plane me-2 text-primary"></i>{PHP.L.pm_sendnew}
      </h1>
      <p class="text-muted small mb-0 mt-1">{PHP.L.pmsend_subtitle}</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <a href="{PMSEND_INBOX_URL}" class="btn btn-outline-primary">
        <i class="fa-solid fa-inbox me-1"></i>{PHP.L.pm_inbox}
        <!-- IF {PMSEND_INBOX_COUNT} > 0 -->
        <span class="badge text-bg-primary ms-1">{PMSEND_INBOX_COUNT}</span>
        <!-- ENDIF -->
      </a>
      <a href="{PMSEND_SENTBOX_URL}" class="btn btn-outline-primary">
        <i class="fa-solid fa-paper-plane me-1"></i>{PHP.L.pm_sentbox}
        <!-- IF {PMSEND_SENTBOX_COUNT} > 0 -->
        <span class="badge text-bg-secondary ms-1">{PMSEND_SENTBOX_COUNT}</span>
        <!-- ENDIF -->
      </a>
      <!-- IF {PMSEND_SENDNEWPM_URL} -->
      <a href="{PMSEND_SENDNEWPM_URL}" class="btn btn-primary">
        <i class="fa-solid fa-pen-to-square me-1"></i>{PHP.L.pm_sendnew}
      </a>
      <!-- ENDIF -->
    </div>
  </header>

  <!-- Form card -->
  <form action="{PMSEND_FORM_SEND}" method="post" name="newmessage" id="newmessage" class="ajax">
    <div class="card border-0 shadow-sm">
      <div class="card-body p-4 p-md-5">

        <!-- BEGIN: PMSEND_USERLIST -->
        <div class="mb-4">
          <label for="newpmrecipient" class="form-label fw-semibold small text-uppercase text-muted">
            <i class="fa-solid fa-user-plus me-1"></i>{PHP.L.Recipients}
          </label>
          {PMSEND_FORM_TOUSER}
          <div class="form-text">
            <i class="fa-solid fa-circle-info me-1"></i>{PHP.L.pm_sendmessagetohint}
          </div>
        </div>
        <!-- END: PMSEND_USERLIST -->

        <div class="mb-4">
          <label for="newpmtitle" class="form-label fw-semibold small text-uppercase text-muted">
            <i class="fa-solid fa-tag me-1"></i>{PHP.L.Subject}
          </label>
          {PMSEND_FORM_TITLE}
        </div>

        <div class="mb-4">
          <label for="newpmtext" class="form-label fw-semibold small text-uppercase text-muted">
            <i class="fa-solid fa-comment me-1"></i>{PHP.L.Message}
          </label>
          {PMSEND_FORM_TEXT}
        </div>

        <div class="form-check mb-4">
          {PMSEND_FORM_NOT_TO_SENTBOX}
        </div>

        <div class="d-flex flex-wrap gap-2 justify-content-between pt-3 border-top">
          <a href="{PMSEND_INBOX_URL}" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>{PHP.L.Back}
          </a>
          <button type="submit" class="btn btn-primary btn-lg px-5">
            <i class="fa-solid fa-paper-plane me-2"></i>{PHP.L.Submit}
          </button>
        </div>

      </div>
    </div>
  </form>

</div>

<!-- BEGIN: AFTER_AJAX -->
</div>
<!-- END: AFTER_AJAX -->

<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary" role="alert">
    <div class="fw-semibold mb-2">{PHP.L.Index36_path_current_tpl}</div>
    <div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->

<!-- END: MAIN -->