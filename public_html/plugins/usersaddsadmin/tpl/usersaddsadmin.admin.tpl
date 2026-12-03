<!-- 
/**
 * Users Adds Admin – admin panel template
 * File: plugins/usersaddsadmin/tpl/usersaddsadmin.admin.tpl
 *
 * usersaddsadmin plugin for CMF Cotonti v1.+, PHP 8.5+, MySQL 8.4
 *
 * Date: Aug 23Th, 2026
 * @package usersaddsadmin
 * @version 1.0.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff/usersaddsadmin-cotonti
 * @license BSD
 */
 -->
<!-- BEGIN: MAIN -->
<div class="container-fluid py-4">
    <h2>{PHP.L.usersaddsadmin_title}</h2>
    {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link {TAB_LIST_ACTIVE}" href="{URL_LIST}">{PHP.L.usersaddsadmin_tab_list}</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {TAB_CREATE_ACTIVE}" href="{URL_CREATE}">{PHP.L.usersaddsadmin_tab_create}</a>
        </li>
    </ul>

    <!-- IF {PHP.tab} == 'list' -->
    <div class="card filter-section p-3 mb-4">
        <form method="get" action="{SEARCH_ACTION_URL}" class="mb-3">
            <input type="hidden" name="m" value="other">
            <input type="hidden" name="p" value="usersaddsadmin">
            <input type="hidden" name="tab" value="list">

            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-3">
                    <label class="form-label">{PHP.L.usersaddsadmin_search_sq}</label>
                    {SEARCH_SQ}
                </div>
                <div class="col-12 col-lg-2">
                    <label class="form-label">{PHP.L.usersaddsadmin_filter_id}</label>
                    {SEARCH_FILTER_ID}
                </div>
                <div class="col-12 col-lg-3">
                    <label class="form-label">{PHP.L.usersaddsadmin_filter_grp}</label>
                    {FILTER_GROUP_SELECT}
                </div>
                <div class="col-12 col-lg-3">
                    <label class="form-label">{PHP.L.usersaddsadmin_filter_cat}</label>
                    {SEARCH_CAT_SELECT}
                </div>
                <div class="col-12">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" value="name" {SEARCH_IN_NAME_CHECKED}>
                        <label>{PHP.L.usersaddsadmin_search_in_name}</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" value="email" {SEARCH_IN_EMAIL_CHECKED}>
                        <label>{PHP.L.usersaddsadmin_search_in_email}</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="search_in" value="both" {SEARCH_IN_BOTH_CHECKED}>
                        <label>{PHP.L.usersaddsadmin_search_in_both}</label>
                    </div>
                </div>
                <div class="col-12 col-lg-3">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fa-solid fa-filter me-1"></i>{PHP.L.usersaddsadmin_search_btn}
                    </button>
                </div>
                <div class="col-12 col-lg-3">
                    <a class="btn btn-outline-danger w-100" href="{URL_LIST}">
                        <i class="fa-solid fa-broom me-1"></i>{PHP.L.usersaddsadmin_search_reset}
                    </a>
                </div>
            </div>
        </form>
        <!-- IF {SEARCH_RESULT_MSG} -->
        <div class="alert alert-info">{SEARCH_RESULT_MSG}</div>
        <!-- ENDIF -->
    </div>

    <div class="mb-4">
        <div class="h5">{PHP.L.usersaddsadmin_stats_title}</div>
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-2">
                <div class="border p-2">
                    {PHP.L.usersaddsadmin_stats_total}: <strong>{STATS_TOTAL_USERS}</strong>
                </div>
            </div>
            {STATS_GROUP_ROWS}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>{PHP.L.usersaddsadmin_col_id}</th>
                    <th>{PHP.L.usersaddsadmin_col_name}</th>
                    <th>{PHP.L.usersaddsadmin_col_email}</th>
                    <th>{PHP.L.usersaddsadmin_col_maingrp}</th>
                    <th>{PHP.L.usersaddsadmin_col_regdate}</th>
                    <th>{PHP.L.usersaddsadmin_col_banexpire}</th>
                </tr>
            </thead>
            <tbody>
                <!-- BEGIN: LIST_ROW -->
                <tr>
                    <td>{LIST_ROW_ID}</td>
                    <td><a href="{LIST_ROW_URL}" target="_blank">{LIST_ROW_NAME}</a></td>
                    <td>{LIST_ROW_EMAIL}</td>
                    <td>{LIST_ROW_GROUP}</td>
                    <td>{LIST_ROW_REGDATE}</td>
                    <td>{LIST_ROW_BANNED}</td>
                </tr>
                <!-- END: LIST_ROW -->
                <!-- BEGIN: LIST_EMPTY -->
                <tr>
                    <td colspan="6" class="text-center">{PHP.L.usersaddsadmin_no_items}</td>
                </tr>
                <!-- END: LIST_EMPTY -->
            </tbody>
        </table>
    </div>

    <!-- IF {PAGINATION} -->
    <nav class="mt-3">
        <div class="text-center mb-2">
            {PHP.L.Total}: {TOTAL_ENTRIES}, {PHP.L.Onpage}: {ENTRIES_ON_CURRENT_PAGE}
        </div>
        <ul class="pagination justify-content-center">{PREVIOUS_PAGE} {PAGINATION} {NEXT_PAGE}</ul>
    </nav>
    <!-- ENDIF -->
    <!-- ENDIF -->

    <!-- IF {PHP.tab} == 'create' -->
    <div class="card p-4">
        <form method="post" action="{CREATE_FORM_URL}" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_name}</label>
                    {CREATE_NAME}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_email}</label>
                    {CREATE_EMAIL}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_password}</label>
                    {CREATE_PASSWORD1}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_password_repeat}</label>
                    {CREATE_PASSWORD2}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_maingrp}</label>
                    {CREATE_MAINGRP}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_country}</label>
                    {CREATE_COUNTRY}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_timezone}</label>
                    {CREATE_TIMEZONE}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_gender}</label>
                    {CREATE_GENDER}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_birthdate}</label>
                    {CREATE_BIRTHDATE}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_banexpire}</label>
                    {CREATE_BANEXPIRE}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_hideemail}</label>
                    <div>{CREATE_HIDEEMAIL}</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_theme}</label>
                    {CREATE_THEME}
                </div>
                <div class="col-md-6">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_lang}</label>
                    {CREATE_LANG}
                </div>
                <div class="col-12">
                    <label class="form-label">{PHP.L.usersaddsadmin_col_groups}</label>
                    <div>{CREATE_GROUPS_HTML}</div>
                </div>

                <!-- BEGIN: CREATE_EXTRAFLD -->
                <div class="col-md-6">
                    <label class="form-label">{CREATE_EXTRAFLD_TITLE}</label>
                    {CREATE_EXTRAFLD}
                </div>
                <!-- END: CREATE_EXTRAFLD -->
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-user-plus me-1"></i>{PHP.L.usersaddsadmin_save}
                </button>
            </div>
        </form>
    </div>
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