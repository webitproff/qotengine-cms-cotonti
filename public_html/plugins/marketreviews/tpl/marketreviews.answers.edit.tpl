<!-- BEGIN: MAIN -->
<div class="min-vh-50 px-2 px-md-3 py-4">
    <div class="row justify-content-center">
        <div class="col-12 container-3xl">
            <h1 class="h5 mb-3">{PHP.L.marketreviews_editing_your_answer} #{ANSWERS_FORM_ID}</h1>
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
                            <button type="submit" class="btn btn-primary">{PHP.L.marketreviews_update_answer}</button>
                            <!-- IF {ANSWERS_FORM_DELETE_URL} -->
                            <a href="{ANSWERS_FORM_DELETE_URL}" class="btn btn-danger delete-answer" data-bs-toggle="modal" data-bs-target="#deleteAnswerModal" data-delete-url="{ANSWERS_FORM_DELETE_URL}">{PHP.L.Delete}</a>
                            <!-- ENDIF -->
                            <a href="{ANSWERS_FORM_BACK_URL}" class="btn btn-secondary">{PHP.L.Cancel}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal for delete confirmation -->
<div class="modal fade" id="deleteAnswerModal" tabindex="-1" aria-labelledby="deleteAnswerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title fs-5" id="deleteAnswerModalLabel">{PHP.L.marketreviews_delete_answer_confirm}</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>{PHP.L.marketreviews_delete_answer_confirm_message}</p>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-danger" id="confirmDeleteAnswerLink"> <i class="fa-solid fa-trash"></i> {PHP.L.Delete} </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> {PHP.L.Close}</button>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-answer').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            var deleteUrl = this.getAttribute('data-delete-url');
            var confirmModal = document.querySelector('#deleteAnswerModal');
            var confirmLink = confirmModal.querySelector('#confirmDeleteAnswerLink');
            confirmLink.setAttribute('href', deleteUrl);
            new bootstrap.Modal(confirmModal, { backdrop: 'static' }).show();
        });
    });
});
</script>
<!-- END: MAIN -->