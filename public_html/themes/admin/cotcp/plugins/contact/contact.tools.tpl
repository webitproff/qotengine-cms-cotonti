<!-- BEGIN: MAIN -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="h3 mb-0">
        <i class="fa-solid fa-envelope me-2"></i>{PHP.L.contact_contactUs}
    </h2>
    <a href="{PHP|cot_url('admin', 'm=config&n=edit&o=plug&p=contact')}" class="btn btn-outline-secondary">
        <i class="fa-solid fa-gear me-1"></i>{PHP.L.Configuration}
    </a>
</div>

{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<!-- BEGIN: VIEW -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-primary-subtle border-0 py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h3 class="h5 mb-0">
                <i class="fa-solid fa-envelope-open-text me-2"></i>
                {PHP.L.contact_view} <span class="text-muted">#{CONTACT_ID}</span>
            </h3>
            <div class="d-flex gap-2 flex-wrap">
                <!-- IF {CONTACT_VAL} == val -->
                <a href="{CONTACT_READLINK}" class="btn btn-sm btn-outline-success confirm">
                    <i class="fa-solid fa-check me-1"></i>{PHP.L.contact_read}
                </a>
                <!-- ELSE -->
                <a href="{CONTACT_UNREADLINK}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-undo me-1"></i>{PHP.L.contact_unread}
                </a>
                <!-- ENDIF -->
                <a href="{CONTACT_VALLINK}" class="btn btn-sm btn-outline-secondary" title="{PHP.L.contact_read} / {PHP.L.contact_unread}">
                    <i class="fa-solid fa-repeat"></i>
                </a>
                <a href="{CONTACT_DELLINK}" class="btn btn-sm btn-outline-danger">
                    <i class="fa-solid fa-trash me-1"></i>{PHP.L.Delete}
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <div class="text-muted small text-uppercase mb-1"><i class="fa-solid fa-user me-1"></i>{PHP.L.Username}</div>
                <div class="fw-medium">{CONTACT_USER}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="text-muted small text-uppercase mb-1"><i class="fa-solid fa-at me-1"></i>{PHP.L.Email}</div>
                <div class="fw-medium">{CONTACT_EMAIL}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="text-muted small text-uppercase mb-1"><i class="fa-regular fa-calendar me-1"></i>{PHP.L.Date}</div>
                <div class="fw-medium" data-timestamp="{CONTACT_DATE_STAMP}">{CONTACT_DATE}</div>
            </div>
            <div class="col-12 col-md-6">
                <div class="text-muted small text-uppercase mb-1"><i class="fa-solid fa-tag me-1"></i>{PHP.L.Subject}</div>
                <div class="fw-medium">
                    <!-- IF {CONTACT_SUBJECT} -->{CONTACT_SUBJECT}<!-- ELSE --><span class="text-muted fst-italic">{PHP.L.contact_nosubject}</span><!-- ENDIF -->
                </div>
            </div>
            <!-- BEGIN: EXTRAFLD -->
            <div class="col-12 col-md-6">
                <div class="text-muted small text-uppercase mb-1"><i class="fa-solid fa-circle-info me-1"></i>{CONTACT_EXTRAFLD_TITLE}</div>
                <div class="fw-medium" data-value="{CONTACT_EXTRAFLD_VALUE}">{CONTACT_EXTRAFLD}</div>
            </div>
            <!-- END: EXTRAFLD -->
        </div>

        <div class="mb-3">
            <div class="text-muted small text-uppercase mb-2"><i class="fa-solid fa-comment me-1"></i>{PHP.L.Message}</div>
            <div class="bg-body-tertiary rounded p-3 border">{CONTACT_TEXT}</div>
        </div>

        <!-- IF {CONTACT_REPLY} -->
        <div class="mb-3">
            <div class="text-muted small text-uppercase mb-2"><i class="fa-solid fa-reply text-success me-1"></i>{PHP.L.contact_sent}</div>
            <div class="bg-success-subtle rounded p-3 border border-success-subtle">{CONTACT_REPLY}</div>
        </div>
        <!-- ENDIF -->

        <form action="{CONTACT_FORM_SEND}" method="post" name="contact_form">
            <div class="mb-3">
                <label class="text-muted small text-uppercase mb-2 d-block"><i class="fa-solid fa-reply-all me-1"></i>{PHP.L.Reply}</label>
                {CONTACT_FORM_TEXT}
            </div>
            <div class="d-flex justify-content-end gap-2 flex-wrap">
                <a href="{PHP|cot_url('admin', 'm=other&p=contact')}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i>{PHP.L.Back}
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-paper-plane me-1"></i>{PHP.L.Submit}
                </button>
            </div>
        </form>
    </div>
</div>
<!-- END: VIEW -->

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="text-muted small">
        <i class="fa-solid fa-list me-1"></i>{PHP.L.Total}: <strong>{TOTAL_ENTRIES}</strong>
    </div>
</div>

<div class="d-flex flex-column gap-2 mb-4">
    <!-- BEGIN: DATA -->
    <div class="card border-0 shadow-sm {CONTACT_ODDEVEN} <!-- IF {CONTACT_VAL} == val -->border-start border-4 border-primary<!-- ENDIF -->"
         data-row="{CONTACT_I}" data-id="{CONTACT_ID}">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="badge text-bg-light border" title="Row: {CONTACT_I}">#{CONTACT_ID}</span>
                    <span class="text-muted small" data-timestamp="{CONTACT_DATE_STAMP}">
                        <i class="fa-regular fa-calendar me-1"></i>{CONTACT_DATE}
                    </span>
                    <!-- IF {CONTACT_VAL} == val -->
                    <span class="badge text-bg-primary"><i class="fa-solid fa-circle me-1" style="font-size:0.5em"></i>{PHP.L.contact_shortnew}</span>
                    <!-- ELSE -->
                    <span class="badge text-bg-success-subtle text-success-emphasis"><i class="fa-solid fa-check me-1"></i>{PHP.L.contact_read}</span>
                    <!-- ENDIF -->
                    <!-- IF {CONTACT_REPLY} -->
                    <span class="badge text-bg-info-subtle text-info-emphasis"><i class="fa-solid fa-reply me-1"></i>{PHP.L.contact_sent}</span>
                    <!-- ENDIF -->
                </div>
                <div class="d-flex gap-1 flex-wrap">
                    <a href="{CONTACT_VIEWLINK}" class="btn btn-sm btn-primary" title="{PHP.L.View}">
                        <i class="fa-solid fa-eye me-1"></i>{PHP.L.Open}
                    </a>
                    <!-- IF {CONTACT_VAL} == val -->
                    <a href="{CONTACT_READLINK}" class="btn btn-sm btn-outline-success confirm" title="{PHP.L.contact_markread}">
                        <i class="fa-solid fa-check me-1"></i>{PHP.L.contact_read}
                    </a>
                    <!-- ELSE -->
                    <a href="{CONTACT_UNREADLINK}" class="btn btn-sm btn-outline-secondary" title="{PHP.L.contact_markunread}">
                        <i class="fa-solid fa-undo me-1"></i>{PHP.L.contact_unread}
                    </a>
                    <!-- ENDIF -->
                    <a href="{CONTACT_VALLINK}" class="btn btn-sm btn-outline-secondary" title="{PHP.L.contact_markread} / {PHP.L.contact_unread}">
                        <i class="fa-solid fa-repeat"></i>
                    </a>
                    <a href="{CONTACT_DELLINK}" class="btn btn-sm btn-outline-danger" title="{PHP.L.Delete}">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row gap-2 gap-md-4 mb-2 small">
                <div><i class="fa-solid fa-user text-muted me-1"></i><strong>{CONTACT_USER}</strong></div>
                <div><i class="fa-solid fa-at text-muted me-1"></i>{CONTACT_EMAIL}</div>
                <!-- IF {CONTACT_SUBJECT} -->
                <div><i class="fa-solid fa-tag text-muted me-1"></i>{CONTACT_SUBJECT}</div>
                <!-- ENDIF -->
            </div>
            <div class="text-body-secondary small" title="{CONTACT_TEXT}">{CONTACT_TEXTSHORT}</div>
            <!-- BEGIN: EXTRAFLD -->
            <div class="small text-muted mt-1" data-value="{CONTACT_EXTRAFLD_VALUE}">
                <i class="fa-solid fa-circle-info me-1"></i><strong>{CONTACT_EXTRAFLD_TITLE}:</strong> {CONTACT_EXTRAFLD}
            </div>
            <!-- END: EXTRAFLD -->
        </div>
    </div>
    <!-- END: DATA -->

    <!-- IF !{TOTAL_ENTRIES} -->
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fa-solid fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">{PHP.L.None}</p>
        </div>
    </div>
    <!-- ENDIF -->
</div>

<!-- IF {TOTAL_ENTRIES} -->
<nav aria-label="Messages pagination">
    <div class="text-center text-muted small mb-3">
        {PHP.L.Total}: <strong>{TOTAL_ENTRIES}</strong>
        · {PHP.L.Onpage}: <strong>{ENTRIES_ON_CURRENT_PAGE}</strong>
        · {PHP.L.Page}: <strong>{CURRENT_PAGE}</strong>/<strong>{TOTAL_PAGES}</strong>
    </div>
    <ul class="pagination justify-content-center mb-0">{PREVIOUS_PAGE}{PAGINATION}{NEXT_PAGE}</ul>
</nav>
<!-- ENDIF -->

<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary mt-5" role="alert">
    <div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
    <div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->

<!-- END: MAIN -->