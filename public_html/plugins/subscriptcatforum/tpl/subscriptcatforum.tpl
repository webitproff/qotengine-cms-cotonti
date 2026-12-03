<!-- BEGIN: MAIN -->
<div class="border-bottom border-secondary py-3 px-3">
  <nav aria-label="breadcrumb">
    <div class="ps-container-breadcrumb">
      <ol class="breadcrumb d-flex mb-0"> {PHP.L.subscriptcatforum_title_link}</ol>
    </div>
  </nav>
</div>
<div class="min-vh-50 px-2 px-md-3 py-4">
  <div class="row justify-content-center">
    <div class="col-12 container-3xl">
    <div class="mb-4">
      <h3 class="border-start border-primary border-4 ps-3">{PHP.L.subscriptcatforum_choose_forums}</h3>
    </div>
    <div class="mb-4">
      {FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
    </div>
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <form method="post" action="{URL}" id="category-subscription-form">
          <div class="categories">
            <ul class="list-group list-group-flush">
              <!-- IF {PHP|cot_zakaz_structure_count} > 0 -->
              <!-- BEGIN: CATEGORY -->
              <!-- IF {TITLE_PARENT} -->
              <li class="list-group-item">
                <h3 class="d-flex align-items-center">
                  <!-- <input type="checkbox" class="form-check-input me-2" name="selected_categories[]" value="{CATEGORY_CODE}" {IS_SELECTED} id="category-{CATEGORY_CODE}"> -->
                  <label for="category-{CATEGORY_CODE}" class="fw-bold fs-5">{TITLE_PARENT}</label>
                </h3>
              </li>
              <!-- ENDIF -->
              <!-- IF {TITLE_CHILD} -->
              <li class="list-group-item ps-4">
                <p class="d-flex align-items-center">
                  <input type="checkbox" class="form-check-input me-2" name="selected_categories[]" value="{CATEGORY_CODE}" {IS_SELECTED} id="category-{CATEGORY_CODE}">
                  <label for="category-{CATEGORY_CODE}">{TITLE_CHILD}</label>
                </p>
              </li>
              <!-- ENDIF -->
              <!-- END: CATEGORY -->
              <!-- ELSE -->
              <li class="list-group-item text-muted">{PHP.L.subscriptcatforum_no_categories}</li>
              <!-- ENDIF -->
            </ul>
          </div>
          <div class="mt-3">
            <button class="btn btn-primary w-md-auto" type="submit">{PHP.L.subscriptcatforum_update}</button>
          </div>
        </form>
      </div>
    </div>
</div>
    </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('category-subscription-form');
    if (form) {
      form.addEventListener('submit', function(event) {
        const checkboxes = form.querySelectorAll('input[name="selected_categories[]"]:checked');
        if (checkboxes.length === 0) {
          event.preventDefault();
          const alert = document.createElement('div');
          alert.className = 'alert alert-warning alert-dismissible fade show';
          alert.role = 'alert';
          alert.innerHTML = '{PHP.L.subcatszakaz_select_at_least_one | cot_javascript}' +
            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
          form.prepend(alert);
          setTimeout(() => alert.remove(), 5000);
        }
      });
    }
  });
</script>
<!-- END: MAIN -->


<div class="uk-section uk-background-muted uk-padding-y-10" uk-height-viewport="expand: true">
  <div class="uk-container">
    <div class="uk-margin-bottom">
      <h3>{PHP.L.subscriptcatforum_choose_forums}</h3>
    </div>
	<div class="uk-margin-bottom">

	{FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
	</div>
    <div class="uk-card uk-card-body uk-background-default uk-border-rounded uk-margin-bottom">
      <form method="post" action="{URL}">
        <div class="categories">
          <ul class="uk-list">
            <!-- BEGIN: CATEGORY -->
            <!-- IF {TITLE_PARENT} -->
            <li>
              <!-- Если есть родительская категория -->
              <h3 class="uk-heading-line">
                <!-- <input type="checkbox" class="uk-checkbox" name="selected_categories[]" value="{CATEGORY_CODE}" {IS_SELECTED} /> --><span>{TITLE_PARENT}</span>
              </h3>
            </li>
            <!-- ENDIF -->
            <!-- IF {TITLE_CHILD} -->
            <li>
              <!-- Если есть дочерняя категория -->
              <p>
                <input type="checkbox" class="uk-checkbox" name="selected_categories[]" value="{CATEGORY_CODE}" {IS_SELECTED} /><span class="uk-margin-left">{TITLE_CHILD}</span>
              </p>
            </li>
            <!-- ENDIF -->
            <!-- END: CATEGORY -->
          </ul>
        </div>
        <button class="uk-button uk-button-primary" type="submit">Сохранить подписки</button>
      </form>
    </div>
  </div>
</div>

 