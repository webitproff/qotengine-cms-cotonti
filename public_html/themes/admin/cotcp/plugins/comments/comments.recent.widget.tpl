<!-- 
	админка, главная 
	themes/admin/cotcp/plugins/comments/comments.recent.widget.tpl 
-->

<!-- BEGIN: MAIN -->
<div class="row g-2 align-items-center mb-4">
    <div class="col-12 col-md">
        <h2 class="h3 mb-0">
            <i class="fa-solid fa-comments me-2 text-primary"></i>{PHP.L.comments_recent}
            <!-- IF {TOTAL_ENTRIES} > 0 -->
            <span class="badge text-bg-secondary ms-2 align-middle">{TOTAL_ENTRIES}</span>
            <!-- ENDIF -->
        </h2>
    </div>
    <!-- IF {COMMENTS_ADMIN_URL} -->
    <div class="col-12 col-md-auto">
        <a href="{COMMENTS_ADMIN_URL}" class="btn btn-outline-secondary w-100">
            <i class="fa-solid fa-list me-1"></i>{PHP.L.More}
        </a>
    </div>
    <!-- ENDIF -->
</div>

<!-- IF {TOTAL_ENTRIES} === 0 -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body text-center py-5">
        <i class="fa-solid fa-comments fa-3x text-muted mb-3 opacity-50"></i>
        <p class="text-muted mb-0">{PHP.L.comments_noYet}</p>
    </div>
</div>
<!-- ENDIF -->

<div class="d-flex flex-column gap-2 mb-4">
    <!-- BEGIN: COMMENTS_ROW -->
    <article class="card border-0 shadow-sm comment-row"
             id="com{COMMENTS_ROW_ID}"
             data-id="{COMMENTS_ROW_ID}">
        <div class="card-body py-3">
            <div class="row g-2 g-sm-3">

                <!-- Avatar -->
                <!-- IF {PHP|cot_plugin_active('usersavatarment')} -->
                <div class="col-auto">
                    <!-- IF {COMMENTS_ROW_AUTHOR_AVATAR_SRC} -->
                    <a href="{COMMENTS_ROW_AUTHOR_DETAILS_URL}" title="{COMMENTS_ROW_AUTHOR_NICKNAME}" class="d-inline-block">
                        <img src="{COMMENTS_ROW_AUTHOR_AVATAR_SRC}"
                             alt="{COMMENTS_ROW_AUTHOR_NICKNAME}"
                             class="rounded-circle border comment-avatar"
                             width="56" height="56"
                             loading="lazy" />
                    </a>
                    <!-- ELSE -->
                    <a href="{COMMENTS_ROW_AUTHOR_DETAILS_URL}" title="{COMMENTS_ROW_AUTHOR_NICKNAME}" class="d-inline-block">
                        <img src="{PHP.R.userimg_default_avatar}"
                             alt="{COMMENTS_ROW_AUTHOR_NICKNAME}"
                             class="rounded-circle border comment-avatar"
                             width="56" height="56"
                             loading="lazy" />
                    </a>
                    <!-- ENDIF -->
                </div>
                <!-- ENDIF -->

                <!-- Content -->
                <div class="col min-w-0">

                    <!-- Title + Date -->
                    <div class="row g-1 g-sm-2 align-items-start mb-1">
                        <div class="col-12 col-sm min-w-0">
                            <h3 class="h6 mb-0 text-truncate">
                                <!-- IF {COMMENTS_AUTH_ADMIN} -->
                                <span class="badge text-bg-light border me-1 align-middle">#{COMMENTS_ROW_ID}</span>
                                <!-- ENDIF -->
                                {COMMENTS_ROW_TITLE}
                            </h3>
                        </div>
                        <div class="col-12 col-sm-auto">
                            <time class="text-muted small text-nowrap">
                                <i class="fa-regular fa-clock me-1"></i>{COMMENTS_ROW_DATE}
                            </time>
                        </div>
                    </div>

                    <!-- Author -->
                    <div class="d-flex flex-wrap align-items-center gap-2 small text-muted mb-2">
                        <span class="d-flex align-items-center gap-1 min-w-0">
                            <i class="fa-solid fa-user flex-shrink-0"></i>
                            <!-- IF {COMMENTS_ROW_AUTHOR_DETAILS_URL} -->
                            <a href="{COMMENTS_ROW_AUTHOR_DETAILS_URL}"
                               class="text-decoration-none fw-medium text-body text-truncate min-w-0"
                               title="{COMMENTS_ROW_AUTHOR_FULL_NAME}">{COMMENTS_ROW_AUTHOR_FULL_NAME}</a>
                            <!-- ELSE -->
                            <span class="fw-medium text-body text-truncate min-w-0">{COMMENTS_ROW_AUTHOR_FULL_NAME}</span>
                            <!-- ENDIF -->
                        </span>
                        <!-- IF {COMMENTS_ROW_AUTHOR_IP} -->
                        <span class="badge text-bg-light border ms-sm-auto" title="{PHP.L.Ip}">
                            <i class="fa-solid fa-network-wired me-1"></i>{COMMENTS_ROW_AUTHOR_IP}
                        </span>
                        <!-- ENDIF -->
                    </div>

                    <!-- Text -->
                    <div class="comment-text closed text-body-secondary small mb-2">
                        {COMMENTS_ROW_TEXT}
                    </div>

                    <!-- Actions -->
                    <div class="d-flex flex-wrap align-items-center gap-1 pt-2 border-top">
                        <!-- IF {COMMENTS_ROW_URL} -->
                        <a href="{COMMENTS_ROW_URL}" class="btn btn-sm btn-outline-primary">
                            <i class="fa-solid fa-eye me-1"></i>{PHP.L.Open}
                        </a>
                        <!-- ENDIF -->
                        <!-- IF {COMMENTS_ROW_EDIT_URL} -->
                        <a href="{COMMENTS_ROW_EDIT_URL}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa-solid fa-pen me-1"></i>{PHP.L.Edit}
                        </a>
                        <!-- ENDIF -->
                        <!-- IF {COMMENTS_ROW_DELETE_URL} -->
                        <a href="{COMMENTS_ROW_DELETE_URL}" class="btn btn-sm btn-outline-danger confirmLink">
                            <i class="fa-solid fa-trash me-1"></i>{PHP.L.Delete}
                        </a>
                        <!-- ENDIF -->
                        <button type="button"
                                class="comment-text-toggle btn btn-sm btn-link text-decoration-none ms-auto"
                                style="display: none"
                                title="{PHP.L.Unfold}">
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </article>
    <!-- END: COMMENTS_ROW -->
</div>

<style>
    .min-w-0 { min-width: 0; }
    .comment-avatar { width: 56px; height: 56px; object-fit: cover; }
    @media (max-width: 575.98px) {
        .comment-avatar { width: 40px; height: 40px; }
    }
    .comment-text {
        max-height: 1200px;
        transition: max-height ease-in-out .2s;
        overflow: hidden;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    .comment-text.closed { max-height: 69px; }
    .comment-text p:last-child { margin-bottom: 0; }
    .comment-text img,
    .comment-text video,
    .comment-text iframe { max-width: 100%; height: auto; }
    .comment-text pre { white-space: pre-wrap; overflow-wrap: anywhere; }
    .comment-text table { display: block; max-width: 100%; overflow-x: auto; }
</style>

<script>
    setTimeout(function () {
        const toggles = document.querySelectorAll('.comment-text-toggle');
        for (const elem of toggles) {
            const row = elem.closest('.comment-row');
            if (!row) { elem.remove(); continue; }
            const textContainer = row.querySelector('.comment-text');
            if (!textContainer || textContainer.clientHeight < 69) {
                elem.remove();
                continue;
            }
            elem.style.display = '';
            elem.addEventListener('click', function (e) {
                e.preventDefault();
                const btn = e.currentTarget;
                const icon = btn.querySelector('i');
                if (textContainer.classList.contains('closed')) {
                    icon.className = 'fa-solid fa-chevron-up';
                    btn.title = '{PHP.L.Fold}';
                } else {
                    icon.className = 'fa-solid fa-chevron-down';
                    btn.title = '{PHP.L.Unfold}';
                }
                textContainer.classList.toggle('closed');
            });
        }
    }, 500);
</script>
<!-- IF {PHP|function_exists('cot_debug_tpl_url')} -->
<div class="alert alert-secondary mt-5" role="alert">
    <div class="fw-semibold mb-2">{PHP.L.cotcp_path_current_tpl}</div>
    <div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
</div>
<!-- ENDIF -->
<!-- END: MAIN -->