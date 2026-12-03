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
