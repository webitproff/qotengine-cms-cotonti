<!-- BEGIN: MAIN -->
<div class="answers-list mt-4 ps-2 ps-sm-3 ps-md-4 ps-lg-5">

    <div class="d-flex align-items-center mb-3">
        <h6 class="mb-0 fw-semibold">
            {PHP.L.marketreviews_answers}
        </h6>
        <!-- IF {ANSWERS_COUNT} > 0 -->
        <span class="badge rounded-pill text-bg-primary ms-2">
            {ANSWERS_COUNT}
        </span>
        <!-- ENDIF -->
    </div>

    <!-- BEGIN: ANSWERS_ROWS -->
    <div class="answer-item border-start border-3 border-primary-subtle bg-body-tertiary rounded-3 p-3 mb-3 shadow-sm">

        <div class="answer-text mb-2">
            {ANSWER_ROW_TEXT}
        </div>

        <div class="d-flex flex-wrap align-items-center small text-muted gap-2">
            <span>
                {PHP.L.marketreviews_owner_answer}:
                <a href="{ANSWER_ROW_AUTHOR_URL}" class="fw-medium text-decoration-none">
                    {ANSWER_ROW_AUTHOR}
                </a>
            </span>

            <span class="d-none d-sm-inline">•</span>

            <span>
                {PHP.L.marketreviews_date}: {ANSWER_ROW_DATE}
            </span>

            <!-- IF {ANSWER_ROW_EDIT_URL} -->
            <span class="d-none d-sm-inline">•</span>
            <a href="{ANSWER_ROW_EDIT_URL}" class="link-secondary text-decoration-none">
                {PHP.L.Edit}
            </a>
            <!-- ENDIF -->

            <!-- IF {ANSWER_ROW_DELETE_URL} -->
            <span class="d-none d-sm-inline">•</span>
            <a href="{ANSWER_ROW_DELETE_URL}"
               class="link-danger text-decoration-none delete-answer"
               data-bs-toggle="modal"
               data-bs-target="#deleteAnswerModal"
               data-delete-url="{ANSWER_ROW_DELETE_URL}">
                {PHP.L.Delete}
            </a>
            <!-- ENDIF -->
        </div>

    </div>
    <!-- END: ANSWERS_ROWS -->

</div>
<!-- END: MAIN -->

<!-- IF {PHP|cot_marketreviews_answers_count({ANSWER_REVIEW_ID})} > 0 -->
     {PHP|cot_marketreviews_answers_count({ANSWER_REVIEW_ID})}
<!-- ENDIF -->