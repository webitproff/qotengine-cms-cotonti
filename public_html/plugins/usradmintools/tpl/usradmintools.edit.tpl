
<!-- BEGIN: MAIN -->
<div class="container-fluid py-3">
	{FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}

<!-- IF {CREATED_MESSAGE} -->
<div class="alert alert-{CREATED_MESSAGE_TYPE} alert-dismissible fade show" role="alert">
    <strong>{CREATED_MESSAGE}</strong>
    <!-- IF {CREATED_MESSAGE_NOTE} -->
    <br>{CREATED_MESSAGE_NOTE}
    <!-- ENDIF -->
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<!-- ENDIF -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0">{UM_EDIT_TITLE}</h5>
        </div>
        <div class="card-body">
            <form action="{UM_EDIT_SEND}" method="post" name="um_edit" enctype="multipart/form-data" class="row g-3">
                <input type="hidden" name="id" value="{UM_EDIT_ID}" />

                <div class="col-md-8">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">{PHP.L.users_id}:</label>
                        <div class="col-sm-9"><p class="form-control-plaintext">#{UM_EDIT_ID}</p></div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">{PHP.L.Username}:</label>
                        <div class="col-sm-9">{UM_EDIT_NAME}</div>
                    </div>
                </div>
				
                <div class="col-md-4 text-md-end">
                    <!-- IF {PHP|cot_plugin_active('userimages')} -->
                    <a href="{UM_EDIT_DETAILS_URL}" target="_blank" data-bs-toggle="tooltip" title="открыть профиль «{PHP.urr.user_name}» на сайте">
                        <!-- IF !{PHP.urr.user_avatar|file_exists($this)} -->
                        <img class="rounded" src="{PHP.cfg.plugins_dir}/usradmintools/img/user-noavatar.webp" alt="" width="120" height="120" />
                        <!-- ELSE -->
                        <img class="rounded" src="{PHP.urr.user_avatar}" alt="" width="120" height="120" />
                        <!-- ENDIF -->
                    </a>
                    <!-- ENDIF -->
                </div>
                <!-- Динамический вывод экстраполей -->
                <!-- BEGIN: EXTRAFLD -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{UM_EDIT_EXTRAFLD_TITLE}:</label>
                    <div class="col-sm-9">{UM_EDIT_EXTRAFLD}</div>
                </div>
                <!-- END: EXTRAFLD -->
                <!-- Пароль -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_newpass}:</label>
                    <div class="col-sm-9">
                        {UM_EDIT_NEWPASS}
                        <div class="form-text">{PHP.L.users_newpasshint1}</div>
                    </div>
                </div>

                <!-- IF {PHP|cot_plugin_active('verification')} -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.ver_vrf_status}</label>
                    <div class="col-sm-9">{UM_EDIT_VRF_STATUS} {USER_EDIT_VRF_STATUS}</div>
                </div>
                <!-- ENDIF -->

                <!-- IF {PHP|cot_module_active('payments')} -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.payments_balance}</label>
                    <div class="col-sm-9">
                        <span class="fw-bold text-primary">{UM_EDIT_ID|cot_payments_getuserbalance($this)}</span> {PHP.cfg.payments.valuta}
                    </div>
                </div>
                <!-- ENDIF -->

                <!-- IF {PHP|cot_plugin_active('paypro')} -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">
                        {PHP.L.paypro_header_expire}
                        <!-- IF {UM_EDIT_ISPRO} -->
                        <br><span class="badge bg-warning text-dark">{UM_EDIT_ISPRO|cot_date('d.m.Y', $this)}</span>
                        <!-- ENDIF -->
                    </label>
                    <div class="col-sm-9">{UM_EDIT_PAYPRO}</div>
                </div>
                <!-- ENDIF -->

                <!-- Название компании (экстраполе) -->
                <!-- IF {UM_EDIT_NAME_COMPANY} -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{UM_EDIT_NAME_COMPANY_TITLE}</label>
                    <div class="col-sm-9">{UM_EDIT_NAME_COMPANY}</div>
                </div>
                <!-- ENDIF -->

                <!-- Динамический вывод экстраполей -->
                <!-- BEGIN: EXTRAFLD -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{UM_EDIT_EXTRAFLD_TITLE}:</label>
                    <div class="col-sm-9">{UM_EDIT_EXTRAFLD}</div>
                </div>
                <!-- END: EXTRAFLD -->

                <!-- Статичные поля (пол, дата рождения, подпись) -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Gender}:</label>
                    <div class="col-sm-9">{UM_EDIT_GENDER}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Birthdate}:</label>
                    <div class="col-sm-9">{UM_EDIT_BIRTHDATE}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Signature}:</label>
                    <div class="col-sm-9">{UM_EDIT_TEXT}</div>
                </div>

                <!-- Даты регистрации и последнего входа -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">
                        {PHP.L.Registered}:<br>
                        <span data-bs-toggle="tooltip" title="{PHP.L.Registered}" class="text-secondary">{UM_EDIT_REGDATE_STAMP|cot_date('d.m.Y H:i', $this)}</span>
                    </label>
                    <div class="col-sm-9">{UM_EDIT_REGDATE}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">
                        {PHP.L.Lastlogged}:<br>
                        <span data-bs-toggle="tooltip" title="{PHP.L.Lastlogged}" class="text-danger">{UM_EDIT_LASTLOG_STAMP|cot_date('d.m.Y H:i', $this)}</span>
                    </label>
                    <div class="col-sm-9">{UM_EDIT_LASTLOG}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_lastip}:</label>
                    <div class="col-sm-9">{UM_EDIT_LASTIP}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_logcounter}</label>
                    <div class="col-sm-9">{UM_EDIT_LOGCOUNT}</div>
                </div>

                <!-- Группы -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Groupsmembership}:</label>
                    <div class="col-sm-9">{UM_EDIT_GROUPS}</div>
                </div>

                <!-- Страна, язык, часовой пояс, тема -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Country}:</label>
                    <div class="col-sm-9">{UM_EDIT_COUNTRY}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Language}:</label>
                    <div class="col-sm-9">{UM_EDIT_LANG}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Timezone}:</label>
                    <div class="col-sm-9">{UM_EDIT_TIMEZONE}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Theme}:</label>
                    <div class="col-sm-9">{UM_EDIT_THEME}</div>
                </div>

                <!-- Email и настройки -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Email}:</label>
                    <div class="col-sm-9">{UM_EDIT_EMAIL}</div>
                </div>
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_hideemail}:</label>
                    <div class="col-sm-9">{UM_EDIT_HIDEEMAIL}</div>
                </div>
                <!-- IF {PHP|cot_module_active('pm')} -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_pmnotify}:</label>
                    <div class="col-sm-9">
                        {UM_EDIT_PMNOTIFY}
                        <div class="form-text">{PHP.themelang.usersedit.PMnotifyhint}</div>
                    </div>
                </div>
                <!-- ENDIF -->

                <!-- Удаление пользователя -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_deleteuser}:</label>
                    <div class="col-sm-9">{UM_EDIT_DELETE}</div>
                </div>

                <!-- Кнопки действий -->
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-warning">{PHP.L.Update}</button>
                        <a href="{UM_EDIT_ACCESS}" class="btn btn-primary">{UM_EDIT_ACCESS_TEXT}</a>
                        <a href="{UM_EDIT_GOBACK}" class="btn btn-success">{UM_EDIT_GOBACK_TEXT}</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- END: MAIN -->