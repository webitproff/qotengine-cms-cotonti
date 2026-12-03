<!-- BEGIN: MAIN -->
<div class="container-fluid py-4">
    <h2>{PHP.L.usersmassedit_title}</h2>
    {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item"><a class="nav-link {TAB_MAINLIST_ACTIVE}" href="{URL_MAINLIST}">{PHP.L.usersmassedit_tab_mainlist}</a></li>
        <li class="nav-item"><a class="nav-link {TAB_MASSEDIT_ACTIVE}" href="{URL_MASSEDIT}">{PHP.L.usersmassedit_tab_massedit}</a></li>
    </ul>

    <!-- ВКЛАДКА СПИСОК ПОЛЬЗОВАТЕЛЕЙ -->
    <!-- IF {PHP.tab} == 'mainlist' -->
    <div class="card filter-section p-3 mb-4">
        <form method="get" action="{SEARCH_ACTION_URL}" class="mb-3">
            <input type="hidden" name="m" value="other">
            <input type="hidden" name="p" value="usersmassedit">
            <input type="hidden" name="tab" value="mainlist">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-3">
                    <label class="form-label">{PHP.L.usersmassedit_search_sq}</label>
                    <div class="flex-grow-1">{SEARCH_SQ}</div>
                </div>
                <div class="col-12 col-lg-2">
                    <label class="form-label">{PHP.L.usersmassedit_filter_id}</label>
                    {SEARCH_FILTER_ID}
                </div>
                <div class="col-12 col-lg-3">
                    <label class="form-label">{PHP.L.usersmassedit_filter_grp}</label>
                    {FILTER_GROUP_SELECT}
                </div>
                <div class="col-12 col-lg-3">
                    <label class="form-label">{PHP.L.usersmassedit_filter_cat}</label>
                    <div class="filterSelect">{SEARCH_CAT_SELECT2}</div>
                </div>
                <div class="col-12">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" value="name" {SEARCH_IN_NAME_CHECKED}>
                        <label>{PHP.L.usersmassedit_search_in_name}</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" value="email" {SEARCH_IN_EMAIL_CHECKED}>
                        <label>{PHP.L.usersmassedit_search_in_email}</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" value="both" {SEARCH_IN_BOTH_CHECKED}>
                        <label>{PHP.L.usersmassedit_search_in_both}</label>
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    <button type="submit" class="btn btn-outline-primary w-100"><i class="fa-solid fa-filter me-1"></i>{PHP.L.usersmassedit_search_btn}</button>
                </div>
                <div class="col-12 col-lg-3">
                    <a class="btn btn-outline-danger w-100" href="{URL_MAINLIST}"><i class="fa-solid fa-broom me-1"></i>{PHP.L.usersmassedit_search_reset}</a>
                </div>
            </div>
        </form>
        <!-- IF {SEARCH_RESULT_MSG} --><div class="alert alert-info">{SEARCH_RESULT_MSG}</div><!-- ENDIF -->
    </div>

    <!-- Статистика -->
    <div class="mb-4">
        <div class="h5">{PHP.L.usersmassedit_stats_title}</div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-2"><div class="border p-2">{PHP.L.usersmassedit_stats_total}: <strong>{STATS_TOTAL_USERS}</strong></div></div>
            {STATS_GROUP_ROWS}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>{PHP.L.usersmassedit_col_id}</th>
                    <th>{PHP.L.usersmassedit_col_name}</th>
                    <th>{PHP.L.usersmassedit_col_email}</th>
                    <th>{PHP.L.usersmassedit_col_maingrp}</th>
                    <th>{PHP.L.usersmassedit_col_regdate}</th>
                    <th>{PHP.L.usersmassedit_col_banexpire}</th>
                </tr>
            </thead>
            <tbody>
                <!-- BEGIN: MAINLIST_ROW -->
                <tr>
                    <td>{LIST_ROW_ID}</td>
                    <td><a href="{LIST_ROW_URL}" target="_blank">{LIST_ROW_NAME}</a></td>
                    <td>{LIST_ROW_EMAIL}</td>
                    <td>{LIST_ROW_GROUP}</td>
                    <td>{LIST_ROW_REGDATE}</td>
                    <td>{LIST_ROW_BANNED}</td>
                </tr>
                <!-- END: MAINLIST_ROW -->
                <!-- BEGIN: MAINLIST_EMPTY -->
                <tr><td colspan="6" class="text-center">{PHP.L.usersmassedit_no_items}</td></tr>
                <!-- END: MAINLIST_EMPTY -->
            </tbody>
        </table>
    </div>
    <!-- IF {PAGINATION} -->
    <nav class="mt-3">
        <div class="text-center mb-2">{PHP.L.Total}: {TOTAL_ENTRIES}, {PHP.L.Onpage}: {ENTRIES_ON_CURRENT_PAGE}</div>
        <ul class="pagination justify-content-center">{PREVIOUS_PAGE} {PAGINATION} {NEXT_PAGE}</ul>
    </nav>
    <!-- ENDIF -->
    <!-- ENDIF -->

    <!-- ВКЛАДКА МАССОВОЕ РЕДАКТИРОВАНИЕ -->
    <!-- IF {PHP.tab} == 'massedit' -->
    <div class="card filter-section p-3 mb-4">
        <form method="get" action="{SEARCH_ACTION_URL}" class="mb-3">
            <input type="hidden" name="m" value="other">
            <input type="hidden" name="p" value="usersmassedit">
            <input type="hidden" name="tab" value="massedit">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-3"><label>{PHP.L.usersmassedit_search_sq}</label>{SEARCH_SQ}</div>
                <div class="col-12 col-lg-2"><label>{PHP.L.usersmassedit_filter_id}</label>{SEARCH_FILTER_ID}</div>
                <div class="col-12 col-lg-2"><label>{PHP.L.usersmassedit_filter_grp}</label>{FILTER_GROUP_SELECT}</div>
                <div class="col-12 col-lg-3"><label>{PHP.L.usersmassedit_filter_cat}</label><div class="filterSelect">{SEARCH_CAT_SELECT2}</div></div>
                <div class="col-12">
                    <div class="form-check form-check-inline"><input type="radio" name="search_in" value="name" {SEARCH_IN_NAME_CHECKED}> <label>{PHP.L.usersmassedit_search_in_name}</label></div>
                    <div class="form-check form-check-inline"><input type="radio" name="search_in" value="email" {SEARCH_IN_EMAIL_CHECKED}> <label>{PHP.L.usersmassedit_search_in_email}</label></div>
                    <div class="form-check form-check-inline"><input type="radio" name="search_in" value="both" {SEARCH_IN_BOTH_CHECKED}> <label>{PHP.L.usersmassedit_search_in_both}</label></div>
                </div>
                <div class="col-12 col-lg-3"><button type="submit" class="btn btn-outline-primary w-100"><i class="fa-solid fa-filter me-1"></i>{PHP.L.usersmassedit_search_btn}</button></div>
                <div class="col-12 col-lg-3"><a class="btn btn-outline-danger w-100" href="{URL_MASSEDIT}"><i class="fa-solid fa-broom me-1"></i>{PHP.L.usersmassedit_search_reset}</a></div>
            </div>
        </form>
        <!-- IF {SEARCH_RESULT_MSG} --><div class="alert alert-info">{SEARCH_RESULT_MSG}</div><!-- ENDIF -->
    </div>

    <form method="post" action="{MANAGE_FORM_URL}">
        <input type="hidden" name="sq" value="{SEARCH_SQ_VALUE}">
        <input type="hidden" name="c" value="{SEARCH_C_VALUE}">
        <input type="hidden" name="search_in" value="{SEARCH_IN_VALUE}">
        <input type="hidden" name="filter_id" value="{SEARCH_FILTER_ID_VALUE}">
        <input type="hidden" name="filter_grp" value="{FILTER_GROUP_VALUE}">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>{PHP.L.usersmassedit_col_id}<br><small>user_id</small></th>
                        <!-- IF {SHOW_NAME} --><th>{PHP.L.usersmassedit_col_name}<br><small>user_name</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_EMAIL} --><th>{PHP.L.usersmassedit_col_email}<br><small>user_email</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_PASSWORD} --><th>{PHP.L.usersmassedit_col_password}<br><small>user_password</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_MAINGRP} --><th>{PHP.L.usersmassedit_col_maingrp}<br><small>user_maingrp</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_BANEXPIRE} --><th>{PHP.L.usersmassedit_col_banexpire}<br><small>user_banexpire</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_COUNTRY} --><th>{PHP.L.usersmassedit_col_country}<br><small>user_country</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_TIMEZONE} --><th>{PHP.L.usersmassedit_col_timezone}<br><small>user_timezone</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_TEXT} --><th>{PHP.L.usersmassedit_col_text}<br><small>user_text</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_BIRTHDATE} --><th>{PHP.L.usersmassedit_col_birthdate}<br><small>user_birthdate</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_GENDER} --><th>{PHP.L.usersmassedit_col_gender}<br><small>user_gender</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_HIDEEMAIL} --><th>{PHP.L.usersmassedit_col_hideemail}<br><small>user_hideemail</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_THEME} --><th>{PHP.L.usersmassedit_col_theme}<br><small>user_theme/scheme</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_LANG} --><th>{PHP.L.usersmassedit_col_lang}<br><small>user_lang</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_REGDATE} --><th>{PHP.L.usersmassedit_col_regdate}<br><small>user_regdate</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_LASTLOG} --><th>{PHP.L.usersmassedit_col_lastlog}<br><small>user_lastlog</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_LASTVISIT} --><th>{PHP.L.usersmassedit_col_lastvisit}<br><small>user_lastvisit</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_LASTIP} --><th>{PHP.L.usersmassedit_col_lastip}<br><small>user_lastip</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_LOGCOUNT} --><th>{PHP.L.usersmassedit_col_logcount}<br><small>user_logcount</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_DELETE} --><th>{PHP.L.usersmassedit_col_delete}<br><small>delete</small></th><!-- ENDIF -->
                        <!-- IF {SHOW_EXTRAFIELDS} -->
                            <!-- BEGIN: EXTRA_HEADER --><th>{EXTRA_HEADER_TITLE}</th><!-- END: EXTRA_HEADER -->
                        <!-- ENDIF -->
                        <!-- IF {PHP|cot_plugin_active('xtradbrowusers')} -->
                            <!-- IF {SHOW_XTRA} -->
                                <!-- BEGIN: XTRA_HEADER --><th>{XTRA_HEADER_TITLE}</th><!-- END: XTRA_HEADER -->
                            <!-- ENDIF -->
                        <!-- ENDIF -->
                    </tr>
                </thead>
                <tbody>
                    <!-- BEGIN: MANAGE_ROW -->
                    <tr>
                        <td><a href="{MANAGE_URL}" target="_blank">{MANAGE_ID}</a><input type="hidden" name="ids[]" value="{MANAGE_ID}"></td>
                        <!-- IF {SHOW_NAME} --><td><input type="text" name="name[{MANAGE_ID}]" value="{MANAGE_NAME}" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_EMAIL} --><td><input type="text" name="email[{MANAGE_ID}]" value="{MANAGE_EMAIL}" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_PASSWORD} --><td><input type="text" name="password[{MANAGE_ID}]" value="" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_MAINGRP} --><td>{MANAGE_MAINGRP}</td><!-- ENDIF -->
                        <!-- IF {SHOW_BANEXPIRE} --><td>{MANAGE_BANEXPIRE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_COUNTRY} --><td>{MANAGE_COUNTRY}</td><!-- ENDIF -->
                        <!-- IF {SHOW_TIMEZONE} --><td>{MANAGE_TIMEZONE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_TEXT} --><td>{MANAGE_TEXT}</td><!-- ENDIF -->
                        <!-- IF {SHOW_BIRTHDATE} --><td>{MANAGE_BIRTHDATE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_GENDER} --><td>{MANAGE_GENDER}</td><!-- ENDIF -->
                        <!-- IF {SHOW_HIDEEMAIL} --><td>{MANAGE_HIDEEMAIL}</td><!-- ENDIF -->
                        <!-- IF {SHOW_THEME} --><td>{MANAGE_THEME}</td><!-- ENDIF -->
                        <!-- IF {SHOW_LANG} --><td>{MANAGE_LANG}</td><!-- ENDIF -->
                        <!-- IF {SHOW_REGDATE} --><td>{MANAGE_REGDATE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_LASTLOG} --><td>{MANAGE_LASTLOG}</td><!-- ENDIF -->
                        <!-- IF {SHOW_LASTVISIT} --><td>{MANAGE_LASTVISIT}</td><!-- ENDIF -->
                        <!-- IF {SHOW_LASTIP} --><td><input type="text" name="lastip[{MANAGE_ID}]" value="{MANAGE_LASTIP}" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_LOGCOUNT} --><td><input type="number" name="logcount[{MANAGE_ID}]" value="{MANAGE_LOGCOUNT}" class="form-control"></td><!-- ENDIF -->
                        <!-- IF {SHOW_DELETE} --><td>{MANAGE_DELETE}</td><!-- ENDIF -->
                        <!-- IF {SHOW_EXTRAFIELDS} -->
                            <!-- BEGIN: EXTRA_COLUMN --><td>{EXTRA_COLUMN_HTML}</td><!-- END: EXTRA_COLUMN -->
                        <!-- ENDIF -->
                        <!-- IF {PHP|cot_plugin_active('xtradbrowusers')} -->
                            <!-- IF {SHOW_XTRA} -->
                                <!-- BEGIN: XTRA_COLUMN --><td>{XTRA_COLUMN_HTML}</td><!-- END: XTRA_COLUMN -->
                            <!-- ENDIF -->
                        <!-- ENDIF -->
                    </tr>
                    <!-- END: MANAGE_ROW -->
                    <!-- BEGIN: MANAGE_EMPTY -->
                    <tr><td colspan="20" class="text-center">{PHP.L.usersmassedit_no_items}</td></tr>
                    <!-- END: MANAGE_EMPTY -->
                </tbody>
            </table>
        </div>
        <!-- IF {PAGINATION} --><nav class="mt-3"><div class="text-center mb-2">{PHP.L.Total}: {TOTAL_ENTRIES}, {PHP.L.Onpage}: {ENTRIES_ON_CURRENT_PAGE}</div><ul class="pagination justify-content-center">{PREVIOUS_PAGE} {PAGINATION} {NEXT_PAGE}</ul></nav><!-- ENDIF -->
        <button type="submit" class="btn btn-success">{PHP.L.usersmassedit_save}</button>
    </form>
    <!-- ENDIF -->
</div>
<style>
    .table-responsive {
	overflow-x: auto !important;
	display: block !important;
	width: 100% !important;
    }
    .table {
	width: max-content !important;
	min-width: 100% !important;
	table-layout: auto !important;
	white-space: nowrap !important;
    }
    .table th,
    .table td {
	white-space: nowrap !important;
    }
</style>
<!-- END: MAIN -->