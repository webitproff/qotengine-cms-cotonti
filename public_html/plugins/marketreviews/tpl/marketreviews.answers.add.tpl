marketreviews.answers.add.tpl
<!-- BEGIN: MAIN -->
<div class="min-vh-50 px-2 px-md-3 py-4">
    <div class="row justify-content-center">
        <div class="col-12 container-3xl">
            <h3 class="h5 mb-3">{PHP.L.marketreviews_your_answers_review} #{ANSWERS_FORM_ID}</h3>
            <div class="card mb-3">
                <div class="card-body">
                    <h2 class="h5 mb-3">{REVIEW_TITLE}</h2>
                    <div class="mb-3">
                        <span class="review-stars">{REVIEW_STARS}</span>
                        <span class="ms-2">{PHP.L.marketreviews_score}: {REVIEW_SCORE}/5</span>
                    </div>
                    <p class="mb-3">{REVIEW_TEXT}</p>
                    <div class="mb-3">
                        <small class="text-muted">
                            {PHP.L.marketreviews_author}: <a href="{REVIEW_AUTHOR_URL}">{REVIEW_AUTHOR}</a> | {PHP.L.marketreviews_date}: {REVIEW_DATE} | {PHP.L.marketreviews_page}: <a href="{REVIEW_MARKETURL}">{REVIEW_MARKETTITLE}</a>
                        </small>
                    </div>
                </div>
            </div>
            {FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
            <div class="card">
                <div class="card-body">
                    <form action="{ANSWERS_FORM_SEND}" method="post" name="answerform" class="answer-form">
                        <input type="hidden" name="submit" value="1" />
                        <div class="mb-3">
                            <label class="form-label">{PHP.L.marketreviews_text_answers}</label>
                            {ANSWERS_FORM_TEXT}
                        </div>
                        <!-- IF {ANSWERS_FORM_USERID} -->
                        <div class="mb-3">
                            <label class="form-label">{PHP.L.marketreviews_user}</label>
                            {ANSWERS_FORM_USERID}
                        </div>
                        <!-- ENDIF -->
                        <!-- IF {ANSWERS_FORM_DATE} -->
                        <div class="mb-3">
                            <label class="form-label">{PHP.L.marketreviews_date}</label>
                            {ANSWERS_FORM_DATE}
                        </div>
                        <!-- ENDIF -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">{PHP.L.marketreviews_submit_answer}</button>
                            <a href="{ANSWERS_FORM_BACK_URL}" class="btn btn-secondary">{PHP.L.Cancel}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END: MAIN -->
<div class="min-vh-50 px-2 px-md-3 py-4">
    <div class="row justify-content-center">
        <div class="col-12 container-3xl">
            <h1 class="h5 mb-3">{ANSWERS_FORM_TITLE} #{ANSWERS_FORM_ID}</h1>
            {FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
            <div class="card">
                <div class="card-body">
                    <form action="{ANSWERS_FORM_SEND}" method="post" name="answerform" class="answer-form">
                        <input type="hidden" name="submit" value="1" />
                        <div class="mb-3">
                            <label class="form-label">{PHP.L.marketreviews_text}</label>
                            {ANSWERS_FORM_TEXT}
                        </div>
                        <!-- IF {ANSWERS_FORM_USERID} -->
                        <div class="mb-3">
                            <label class="form-label">{PHP.L.marketreviews_user}</label>
                            {ANSWERS_FORM_USERID}
                        </div>
                        <!-- ENDIF -->
                        <!-- IF {ANSWERS_FORM_DATE} -->
                        <div class="mb-3">
                            <label class="form-label">{PHP.L.marketreviews_date}</label>
                            {ANSWERS_FORM_DATE}
                        </div>
                        <!-- ENDIF -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">{ANSWERS_FORM_SUBMIT_TEXT}</button>
                            <a href="{ANSWERS_FORM_BACK_URL}" class="btn btn-secondary">{PHP.L.Cancel}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
