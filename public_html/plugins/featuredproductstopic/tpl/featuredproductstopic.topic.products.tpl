
<!-- BEGIN: MAIN -->
<div class="py-2 mb-3">
    <div class="alert alert-info">
        <h3 class="fs-6 my-0">{PHP.L.featuredproductstopic_market_title}</h3>
    </div>
    <div class="list-group list-group-flush">
        <!-- BEGIN: FEATURED_PRD_TOPIC_ROW -->
        <div class="list-group-item mb-2 px-0">
						<div class="row g-3">
							<div class="col-12 col-md-1 text-center">
            <div class="d-flex flex-column gap-3 align-items-center">
                <!-- IF {FEATURED_PRD_TOPIC_ROW_LINK_MAIN_IMAGE} -->
                <a href="{FEATURED_PRD_TOPIC_ROW_URL}" class="w-100 w-md-auto">
                    <img
                        src="{FEATURED_PRD_TOPIC_ROW_LINK_MAIN_IMAGE}"
                        alt="{FEATURED_PRD_TOPIC_ROW_TITLE}"
                        class="img-fluid rounded d-block mx-auto"
                        style="object-fit:cover; width:100%; max-height:180px; height:auto;"
                    >
                </a>
                <!-- ENDIF -->
			 </div>

							</div>
							<div class="col-12 col-md-11">
			<div class="d-flex flex-column gap-3 align-items-center">
                <div class="flex-grow-1 d-flex flex-column justify-content-center w-100">
                    <a href="{FEATURED_PRD_TOPIC_ROW_URL}" class="text-decoration-none">
                        <p class="mb-1 fw-bold">{FEATURED_PRD_TOPIC_ROW_TITLE}</p>
                    </a>

                    <!-- IF {FEATURED_PRD_TOPIC_ROW_DESC} -->
                    <small class="text-secondary mb-1">{FEATURED_PRD_TOPIC_ROW_DESC}</small>
                    <!-- ELSE -->
                    <small class="text-secondary mb-1">{FEATURED_PRD_TOPIC_ROW_TEXT}</small>
                    <!-- ENDIF -->

                    <small class="text-muted">
                        <a href="{FEATURED_PRD_TOPIC_ROW_CAT_URL}">
                            {FEATURED_PRD_TOPIC_ROW_CAT_TITLE}
                        </a>
                    </small>
                </div>
            </div>
							</div>
						</div>		

        </div>
        <!-- END: FEATURED_PRD_TOPIC_ROW -->
    </div>
</div>

<style>
    a[href^="{PHP.cfg.mainurl}"]:hover img {
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }
</style>
<!-- END: MAIN -->
<style>
  a[data="featuredpages"] {
    display: block;
    text-decoration: none;
  }
  a[data="featuredpages"]:hover {
    cursor: pointer; 
  }
  a[data="featuredpages"]:hover img {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    filter: brightness(1.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
  }
  a[data="featuredpages"] img {
    transition: transform 1.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
  }
  a[data="featuredpages"]:hover p {
    transform: scale(1.09);

    filter: brightness(1.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;

  }
  a[data="featuredpages"] p {
    transition: transform 1.3s ease, box-shadow 1.3s ease, filter 0.3s ease;

  }
</style>
<!-- END: MAIN -->
