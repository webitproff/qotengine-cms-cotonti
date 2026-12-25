<!-- BEGIN: MAIN -->
<div class="min-vh-50 px-0 px-md-3 py-4">
    <div class="col-12 container-3xl px-2">
        <div class="nav nav-tabs mb-4">
            <li<!-- IF !{PHP.n} --> class="active"<!-- ENDIF -->>
                <a href="{PHP|cot_url('admin', 'm=other&p=invoice')}">{PHP.L.invoice_adm}</a>
            </li>
            <li<!-- IF {PHP.n} == 'ways' --> class="active"<!-- ENDIF -->>
                <a href="{PHP|cot_url('admin', 'm=other&p=invoice&n=ways')}">{PHP.L.invoice_ways_title}</a>
            </li>
        </div>

        <!-- BEGIN: INVOICES -->
        <a href="{PHP|cot_url('admin', 'm=other&p=invoice&a=new')}" class="btn btn-success pull-right mb-3">
            {PHP.L.invoice_button_create}
        </a>
        <h4>{PHP.L.invoice_list_all}</h4>
        <br/>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                <tr>
                    <th style="width: 60px;">№</th>
                    <th>{PHP.L.invoice_summ}</th>
                    <!-- Добавлено: курс и сумма к отправке -->
                    <th style="width: 120px;">Курс</th>
                    <th style="width: 140px;">Отправить</th>
                    <th style="width: 100px;">{PHP.L.invoice_user_info}</th>
                    <th style="width: 200px;">{PHP.L.invoice_way}</th>
                    <th style="width: 100px;">{PHP.L.invoice_status_title}</th>
                    <th style="width: 220px; text-align: right;">{PHP.L.invoice_button_confirm}</th>
                </tr>
                </thead>
                <!-- BEGIN: INV_ROW -->
                <tr>
                    <td><a href="{INV_ROW_URL}" target="_blank">{INV_ROW_NUM}</a></td>
                    <td>{INV_ROW_COST} {PHP.cfg.payments.valuta}</td>
                    <!-- Добавлено -->
                    <td>{INV_ROW_WAY_RATE}</td>
                    <td><strong>{INV_ROW_SEND_AMOUNT}</strong></td>
                    <td>{INV_ROW_USER_NAME}</td>
                    <td>{INV_ROW_WAY_NAME} ({INV_ROW_WAY_CURRENCY})</td>
                    <td>{INV_ROW_LOCALSTATUS}</td>
                    <td style="text-align: right;">
                        <!-- IF {INV_ROW_STATUS} != 'paid' -->
                        <a class="btn btn-success btn-sm confirmLink" href="{INV_ROW_PAID_URL}">
                            {PHP.L.invoice_status_paid}
                        </a>
                        <!-- ENDIF -->
                        <!-- IF {INV_ROW_STATUS} != 'paid' -->
                        <a class="btn btn-primary btn-sm" href="{INV_ROW_EDIT_URL}">
                            {PHP.L.invoice_button_edit}
                        </a>
                        <!-- ENDIF -->
                        <a class="btn btn-danger btn-sm confirmLink" href="{INV_ROW_DELETE_URL}">
                            {PHP.L.invoice_button_del}
                        </a>
                    </td>
                </tr>
                <!-- END: INV_ROW -->
            </table>
        </div>
        <!-- END: INVOICES -->

        <!-- BEGIN: ADDINV -->
        <div class="customform card p-4">
            <form action="{FORM_ACTION_URL}" method="POST" role="form" id="form">
                <legend>{PHP.L.invoice_creating}</legend>
                {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_user_info} <span class="text-danger">*</span></label>
                    {FORM_SELECTUSER}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_summ} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        {FORM_COST}
                        <span class="input-group-text">{PHP.cfg.payments.valuta}</span>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_comment_text}</label>
                    {FORM_COMMENT}
                </div>
                <button type="submit" class="btn btn-primary">{PHP.L.invoice_button_create}</button>
            </form>
        </div>
        <!-- END: ADDINV -->

        <!-- BEGIN: EDITINV -->
        <div class="customform card p-4">
            <form action="{FORM_ACTION_URL}" method="POST" role="form" id="form">
                <legend>{PHP.L.invoice_editing} №{PHP.id}</legend>
                {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_user_info}</label>
                    {FORM_USERNAME}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_summ} <span class="text-danger">*</span></label>
                    <div class="input-group">
                        {FORM_COST}
                        <span class="input-group-text">{PHP.cfg.payments.valuta}</span>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_comment_text}</label>
                    {FORM_COMMENT}
                </div>
                <!-- Добавлено: поле ответа администратора -->
                <div class="form-group mb-4">
                    <label class="form-label">{PHP.L.invoice_adm_comment}</label>
                    {FORM_ADM_COMMENT}
                </div>
                <button type="submit" class="btn btn-primary">{PHP.L.invoice_ways_save}</button>
            </form>
        </div>
        <!-- END: EDITINV -->

        <!-- BEGIN: WAYS -->
        <a href="{PHP|cot_url('admin', 'm=other&p=invoice&n=ways&a=new')}" class="btn btn-success pull-right mb-3">
            {PHP.L.invoice_ways_add}
        </a>
        <h4>{PHP.L.invoice_ways_list}</h4>
        <br/>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>{PHP.L.invoice_ways_name}</th>
                    <th>{PHP.L.invoice_ways_currency}</th>
                    <th>{PHP.L.invoice_ways_wallet}</th>
                    <th>{PHP.L.invoice_ways_network}</th>
                    <!-- Добавлено: курс обмена -->
                    <th style="width: 110px;">Курс</th>
                    <th style="width: 90px;">{PHP.L.invoice_ways_active}</th>
                    <th style="width: 90px;">{PHP.L.invoice_ways_order}</th>
                    <th style="width: 160px; text-align: right;">{PHP.L.invoice_button_edit}</th>
                </tr>
                </thead>
                <!-- BEGIN: WAY_ROW -->
                <tr>
                    <td>{WAY_ROW_ID}</td>
                    <td>{WAY_ROW_NAME}</td>
                    <td>{WAY_ROW_CURRENCY}</td>
                    <td>{WAY_ROW_WALLET}</td>
                    <td>{WAY_ROW_NETWORK}</td>
                    <!-- Добавлено -->
                    <td class="text-end">{WAY_ROW_RATE}</td>
                    <td>{WAY_ROW_ACTIVE}</td>
                    <td>{WAY_ROW_ORDER}</td>
                    <td style="text-align: right;">
                        <a class="btn btn-primary btn-sm" href="{WAY_ROW_EDIT_URL}">
                            {PHP.L.invoice_button_edit}
                        </a>
                        <a class="btn btn-danger btn-sm confirmLink" href="{WAY_ROW_DELETE_URL}">
                            {PHP.L.invoice_button_del}
                        </a>
                    </td>
                </tr>
                <!-- END: WAY_ROW -->
            </table>
        </div>
        <!-- END: WAYS -->

        <!-- BEGIN: ADDWAY -->
        <div class="customform card p-4">
            <form action="{FORM_ACTION_URL}" method="POST" role="form" id="form">
                <legend>{PHP.L.invoice_ways_new}</legend>
                {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_name} <span class="text-danger">*</span></label>
                    {FORM_NAME}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_currency} <span class="text-danger">*</span></label>
                    {FORM_CURRENCY}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_wallet} <span class="text-danger">*</span></label>
                    {FORM_WALLET}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_network}</label>
                    {FORM_NETWORK}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_url}</label>
                    {FORM_URL}
                </div>
                <!-- Добавлено: поле курса -->
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_rate} (курс обмена)</label>
                    {FORM_RATE}
                    <small class="form-text text-muted">например: 0.9200 (1 USD = 0.92 EUR)</small>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_note}</label>
                    {FORM_NOTE}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_active}</label>
                    {FORM_ACTIVE}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_order}</label>
                    {FORM_ORDER}
                </div>
                <button type="submit" class="btn btn-primary">{PHP.L.invoice_ways_add}</button>
            </form>
        </div>
        <!-- END: ADDWAY -->

        <!-- BEGIN: EDITWAY -->
        <div class="customform card p-4">
            <form action="{FORM_ACTION_URL}" method="POST" role="form" id="form">
                <legend>{PHP.L.invoice_ways_edit} ID {WAY_ROW_ID}</legend>
                {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_name} <span class="text-danger">*</span></label>
                    {FORM_NAME}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_currency} <span class="text-danger">*</span></label>
                    {FORM_CURRENCY}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_wallet} <span class="text-danger">*</span></label>
                    {FORM_WALLET}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_network}</label>
                    {FORM_NETWORK}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_url}</label>
                    {FORM_URL}
                </div>
                <!-- Добавлено: поле курса -->
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_rate} (курс обмена)</label>
                    {FORM_RATE}
                    <small class="form-text text-muted">например: 0.9200 (1 USD = 0.92 EUR)</small>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_note}</label>
                    {FORM_NOTE}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_active}</label>
                    {FORM_ACTIVE}
                </div>
                <div class="form-group mb-3">
                    <label class="form-label">{PHP.L.invoice_ways_order}</label>
                    {FORM_ORDER}
                </div>
                <button type="submit" class="btn btn-primary">{PHP.L.invoice_ways_save}</button>
            </form>
        </div>
        <!-- END: EDITWAY -->

    </div>
</div>
<!-- END: MAIN -->