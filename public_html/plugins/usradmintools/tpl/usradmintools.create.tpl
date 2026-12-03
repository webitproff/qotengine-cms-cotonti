{PHP| cot_xg()}
<!-- BEGIN: MAIN -->
<div class="container-fluid py-3">
	{FILE "{PHP.cfg.themes_dir}/{PHP.usr.theme}/warnings.tpl"}
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">{PHP.L.create_user}</h5>
        </div>
        <div class="card-body">
            <form action="{UM_CREATE_USER_CREATE}" method="post" name="um_user_create">
                <!-- CSRF-токен (правильный способ) -->
				<input type="hidden" name="x" value="{PHP.sys.xk}" />
                

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Username}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_NAME}</div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Email}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_EMAIL}</div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_logcounter}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_LOGCOUNT}</div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Country}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_COUNTRY}</div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Timezone}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_TIMEZONE}</div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Maingroup}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_GROUPS}</div>
                </div>

                <!-- IF {UM_CREATE_USER_TEXT} -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.Signature}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_TEXT}</div>
                </div>
                <!-- ENDIF -->

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_newpass}:</label>
                    <div class="col-sm-9">
                        {UM_CREATE_USER_DEFAULT_PASS}
                        <!-- IF {UM_CREATE_USER_HELPPASS} -->
                        <div class="form-text">{UM_CREATE_USER_HELPPASS}</div>
                        <!-- ENDIF -->
                    </div>
                </div>

                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{PHP.L.users_confirmpass}:</label>
                    <div class="col-sm-9">{UM_CREATE_USER_PASSWORDREPEAT}</div>
                </div>

                <!-- Блок для ВСЕХ экстраполей (каждое поле отдельно) -->
                <!-- BEGIN: EXTRAFLD_ROW -->
                <div class="mb-3 row">
                    <label class="col-sm-3 col-form-label">{UM_EXTRAFLD_TITLE}:</label>
                    <div class="col-sm-9">{UM_EXTRAFLD_HTML}</div>
                </div>
                <!-- END: EXTRAFLD_ROW -->

                <hr>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">{UM_CREATE_USER}</button>
                    <a href="{PHP|cot_url('admin', 'm=other&p=usradmintools')}" class="btn btn-secondary">{PHP.L.Close}</a>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- END: MAIN -->