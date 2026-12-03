<!-- BEGIN: MAIN -->
<div class="container-fluid py-3">

    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="{PHP.link_tpl_usradmintools}" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="{PHP.L.usradmintools_home}">
                    <i class="fa-solid fa-house-user fa-xl"></i>
                </a>
				<!-- ссылка на страницу с формой создания пользователя -->
                <a href="{UM_CREATE_USER_CREATE}" class="btn btn-outline-warning" data-bs-toggle="tooltip" title="{PHP.L.usradmintools_createuser}">
                     <i class="fa-solid fa-user-plus fa-xl"></i>
                </a>
                <a href="{PHP.link_tpl_users_config}" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="{PHP.L.user_config}">
                    <i class="fa-solid fa-users-gear fa-xl"></i>
                </a>
                <a href="{PHP.link_tpl_users_rights}" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="{PHP.L.user_rights}">
                    <i class="fa-solid fa-user-lock fa-xl"></i>
                </a>
                <a href="{PHP.link_tpl_users_extrafields}" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="{PHP.L.extra_fields}">
                    <i class="fa-solid fa-people-arrows fa-xl"></i>
                </a>
            </div>
        </div>
    </div>

    {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}


    <div class="card mb-4 shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">{PHP.L.Filters}<!-- IF {UM_ACTIVE_FILTERS} -->: {UM_ACTIVE_FILTERS}<!-- ENDIF --></h5>
        </div>
        <div class="card-body">
            <form id="filter-form" action="{UM_FILTERS_ACTION}" method="GET">
                {UM_FILTERS_PARAMS}
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">{PHP.L.Filter_search}:</label>
                        <div class="row g-3">
                            <div class="col-12 col-lg-4">{UM_FILTERS_COUNTRY}</div>
                            <div class="col-12 col-lg-4">{UM_FILTERS_MAIN_GROUP}</div>
                            <div class="col-12 col-lg-4">{UM_FILTERS_GROUP}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{PHP.L.Username_search}:</label>
                        {UM_FILTERS_SEARCH}
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{PHP.L.OrderBy}:</label>
                        <div class="d-flex gap-2">
                            {UM_FILTERS_SORT}
                            {UM_FILTERS_SORT_WAY}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-grow-1">{PHP.L.Search}</button>
                            <a href="{UM_RESET_URL}" class="btn btn-outline-danger">{PHP.L.Reset}</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">{UM_LIST_TITLE}</h5>
        </div>
        <div class="card-body p-0">
            <form action="{UM_CREATE_USER_DELETE_SEL}" method="post" name="um_user_update">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40px;">
                                    <!-- IF {PHP.cfg.jquery} -->
                                    <input name="allchek" class="form-check-input" type="checkbox" value="" onclick="$('form[name=um_user_update] .form-check-input').prop('checked', this.checked);" />
                                    <!-- ENDIF -->
                                </th>
                                <!-- IF {UM_TOP_PM} --><th>{UM_TOP_PM}</th><!-- ENDIF -->
                                <th>{UM_TOP_ACCESS}</th>
                                <th>{UM_TOP_ID}</th>
                                <th>{UM_TOP_NAME}</th>
                                <th>{PHP.cfg.payments.valuta}</th>
                                <th>{PHP.L.Email}</th>
                                <th>{UM_TOP_GRPTITLE}</th>
                                <th>{UM_TOP_GRPLEVEL}</th>
                                <th>{UM_TOP_COUNTRY}</th>
                                <th>{UM_TOP_REGDATE}</th>
                                <th colspan="2">{UM_TOP_DELETE}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- BEGIN: UM_ROW -->
                            <tr>
                                <td><input name="s[{UM_USER_ID}]" type="checkbox" class="form-check-input" /></td>
                                <!-- IF {UM_ROW_PM} --><td>{UM_ROW_PM}</td><!-- ENDIF -->
                                <td>{UM_ROW_ACCESS}</td>
                                <td>{UM_ROW_ID}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="{UM_ROW_DETAILSLINK}" target="_blank" data-bs-toggle="tooltip" title="открыть профиль «{PHP.urr.user_name}»" class="me-2">
                                            <!-- IF {UM_ROW_AVATAR_SRC} -->
                                            <img class="rounded-circle" width="50" height="50" alt="{UM_ROW_NICKNAME}" src="{UM_ROW_AVATAR_SRC}">
                                            <!-- ELSE -->
                                            <img class="rounded-circle" width="50" height="50" alt="{UM_ROW_NICKNAME}" src="{PHP.cfg.plugins_dir}/usradmintools/img/user-noavatar.webp">
                                            <!-- ENDIF -->
                                        </a>
                                        <div>
                                            <a class="fw-bold text-decoration-none" href="{UM_URL_FOR_EDIT}">{UM_ROW_NICKNAME}</a>
                                            <br><span class="text-primary">{UM_ROW_FIRST_SECOND_NAME}</span>
                                            <br><span class="text-warning">{UM_ROW_NAME_COMPANY}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <!-- IF {PHP|cot_module_active('payments')} -->
                                    <span class="fw-bold text-primary">{UM_ROW_ID|cot_payments_getuserbalance($this)}</span>
                                    <!-- ENDIF -->
                                    <!-- IF {PHP|cot_plugin_active('paypro')} -->
                                    <!-- IF {UM_ROW_ISPRO} -->
                                    <br><span class="badge bg-warning text-dark">Premium до: {UM_ROW_ISPRO|cot_date('d.m.Y', $this)}</span>
                                    <!-- ENDIF -->
                                    <!-- ENDIF -->
                                </td>
                                <td>{UM_ROW_UEMAIL}</td>
                                <td>{UM_ROW_MAINGRP}</td>
                                <td>{UM_ROW_MAINGRPSTARS}</td>
                                <td>
                                    <!-- IF {PHP.urr.user_country} == '' OR {PHP.urr.user_country} == '0' OR {PHP.urr.user_country} == '00' -->
                                    The Earth
                                    <!-- ELSE -->
                                    {UM_ROW_COUNTRYFLAG} {UM_ROW_COUNTRY}
                                    <!-- ENDIF -->
                                </td>
                                <td>
                                    <span data-bs-toggle="tooltip" title="{PHP.L.Registered}" class="text-secondary">{UM_ROW_REGDATE}</span>
                                    <br>
                                    <span data-bs-toggle="tooltip" title="{PHP.L.Lastlogged}" class="text-danger">{UM_ROW_LASTLOG_STAMP|cot_date('d.m.Y H:i', $this)}</span>
                                </td>
                                <td>
                                    <a href="{UM_URL_FOR_EDIT}" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="{PHP.L.Edit}">
                                        <i class="fa-solid fa-file-edit"></i>
                                    </a>
                                </td>
                                <td>
                                    <a href="{UM_URL_FOR_DELETE}" class="btn btn-sm btn-danger confirmLink" data-bs-toggle="tooltip" title="{PHP.L.Delete}">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <!-- END: UM_ROW -->
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    <button type="submit" class="btn btn-danger" onclick="this.form.value=this.value">{PHP.L.usradmintools_delete_sel}</button>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Page navigation">
            <ul class="pagination">
                {UM_TOP_PAGEPREV}
                {UM_TOP_PAGNAV}
                {UM_TOP_PAGENEXT}
            </ul>
        </nav>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filter-form');
    if (filterForm) {
        const filterElements = filterForm.querySelectorAll('input:not([type="hidden"]), select');
        function processFilterForm() {
            for (let elem of filterElements) {
                if (elem.value === '') {
                    elem.disabled = true;
                }
            }
        }
        for (let elem of filterElements) {
            if (elem.classList.contains('filter-submit')) {
                elem.addEventListener('change', function() {
                    processFilterForm();
                    filterForm.submit();
                });
            }
        }
        filterForm.addEventListener('submit', function() {
            processFilterForm();
        });
    }
});
</script>
<!-- END: MAIN -->