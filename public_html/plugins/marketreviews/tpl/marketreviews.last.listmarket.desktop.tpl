<!-- BEGIN: MAIN -->
<div class="latest-reviews">
  <h2 class="h5">
      {PHP.L.marketreviews_last_index}
  </h2>

  <!-- IF {COT_REVIEWS_COUNT} == 0 -->
    <p>{PHP.L.marketreviews_no_reviews}</p>
  <!-- ELSE -->
    <div class="row">
      <!-- BEGIN: REVIEW_ROW -->
      <div class="col-12 mb-3">
        <div class="card" style="background-color: var(--bs-sidebar-bg)">
          <div class="card-body d-flex flex-column">
            
            <h5 class="card-title mb-2">{REVIEW_ROW_TITLE}</h5>
            <div class="mb-2"><span class="review-stars">{REVIEW_ROW_STARS}</span></div>
            


            <div class="d-flex align-items-center mb-2">
              <!-- IF {PHP|cot_plugin_active('userimages')} -->
                <!-- IF {REVIEW_ROW_OWNER_AVATAR_SRC} -->
                  <img src="{REVIEW_ROW_OWNER_AVATAR_SRC}"
                       alt="{REVIEW_ROW_OWNER_NICKNAME}"
                       class="rounded-circle me-2 flex-shrink-0"
                       width="40" height="40" />
                <!-- ELSE -->
                  <img src="{PHP.R.userimg_default_avatar}"
                       alt="{REVIEW_ROW_OWNER_NICKNAME}"
                       class="rounded-circle me-2 flex-shrink-0"
                       width="40" height="40" />
                <!-- ENDIF -->
              <!-- ENDIF -->

              <div class="min-w-0">

                <!-- IF {REVIEW_ROW_OWNER_FULL_NAME} -->
                  <h4 class="h6 mt-1 mb-0 text-truncate">
                    <a class="link-success text-decoration-none"
                       href="{REVIEW_ROW_OWNER_DETAILS_URL}">
                      {REVIEW_ROW_OWNER_FULL_NAME}
                    </a>
                  </h4>
                <!-- ELSE -->
                  <!-- IF {REVIEW_ROW_OWNER_NAME} -->
                    <p class="fw-semibold mb-0 text-truncate">{REVIEW_ROW_OWNER_NAME}</p>
                  <!-- ENDIF -->
                <!-- ENDIF -->
              </div>
            </div>

            <small class="text-muted mt-auto d-block"><a href="{REVIEW_ROW_MARKETURL}">{REVIEW_ROW_MARKETTITLE}</a>
            </small>
          </div>
        </div>
      </div>
      <!-- END: REVIEW_ROW -->
    </div>
  <!-- ENDIF -->
</div>
<!-- END: MAIN -->
