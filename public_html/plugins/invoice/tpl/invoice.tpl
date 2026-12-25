<!-- BEGIN: MAIN -->
<div class="border-bottom border-secondary py-3 px-3">
    <nav aria-label="breadcrumb">
        <div class="ps-container-breadcrumb">
            <ol class="breadcrumb d-flex mb-0">
                <!-- IF {PHP.id} -->
                <li class="breadcrumb-item"><a href="{PHP|cot_url('invoice')}">{PHP.L.invoice_title}</a></li>
                <!-- ELSE -->
                <li class="breadcrumb-item active">{PHP.L.invoice_title}</li>
                <!-- ENDIF -->
            </ol>
        </div>
    </nav>
</div>

<!-- BEGIN: INVOICES -->
<div class="min-vh-50 px-0 px-md-3 py-4">
    <div class="col-12 container-3xl px-2">
        <h3 class="mb-4">{PHP.L.invoice_list}</h3>
        <table class="table table-striped">
            <thead>
            <tr>
                <th>{PHP.L.invoice_info_id}</th>
                <th>{PHP.L.invoice_info_id_payments}</th>
                <th>{PHP.L.invoice_summ}</th>
                <th>{PHP.L.invoice_send_amount}</th>
                <th>{PHP.L.invoice_comment_text}</th>
                <th>{PHP.L.invoice_adm_comment}</th>
                <th>{PHP.L.invoice_date_created}</th>
                <th>{PHP.L.invoice_date_done}</th>
                <th>{PHP.L.invoice_way}</th>
                <th>{PHP.L.invoice_status_title}</th>
            </tr>
            </thead>
            <!-- BEGIN: INV_ROW -->
            <tr>
                <td><a href="{INV_ROW_URL}">{INV_ROW_NUM}</a></td>
                <td>{INV_ROW_PAYMENTS_ID}</td>
                <td>{INV_ROW_COST} {PHP.cfg.payments.valuta}</td>
                <td>{INV_ROW_SEND_AMOUNT}</td>
                <td>{INV_ROW_COMM_TEXT}</td>
                <td>{INV_ROW_ADM_COMMENT}</td>
                <td>{INV_ROW_DATE_CREATED}</td>
                <td>{INV_ROW_DATE_DONE}</td>
                <td>{INV_ROW_WAY_NAME} ({INV_ROW_WAY_CURRENCY})</td>
                <td>{INV_ROW_LOCALSTATUS}</td>
            </tr>
            <!-- END: INV_ROW -->
        </table>
            <div class="d-flex gap-3">
                <a href="{PHP|cot_url('payments', 'm=balance&n=billing')}" class="btn btn-outline-secondary">
                    {PHP.L.payments_paytobalance}
                </a>
            </div>
    </div>
</div>
<!-- END: INVOICES -->

<!-- BEGIN: INVOICE -->
<div class="min-vh-50 px-0 px-md-3 py-4">
    <div class="col-12 container-3xl px-2">
        <h3 class="mb-4">{PHP.L.invoice_preview} №{INV_NUM}</h3>

        <div id="invoice" class="card p-4 border">
            <div class="row mb-3">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_summ}:</div>
                <div class="col-md-8">{INV_COST} {PHP.cfg.payments.valuta}</div>
            </div>

            <!-- Added: блок с суммой к отправке и курсом -->
            <div class="row mb-3 bg-info p-3 rounded border">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_send_amount}:</div>
                <div class="col-md-8">
                    <strong>{INV_SEND_AMOUNT} {INV_SEND_CURRENCY}</strong><br>
                    <small class="text-black">
                        ({PHP.L.invoice_rate}: 1 USD = {INV_WAY_RATE} {INV_SEND_CURRENCY})
                    </small>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_way}:</div>
                <div class="col-md-8">{INV_WAY_NAME} ({INV_WAY_CURRENCY})</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_way_wallet}:</div>
                <div class="col-md-8">{INV_WAY_WALLET}</div>
            </div>

            <!-- IF {INV_WAY_NETWORK} -->
            <div class="row mb-3">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_way_network}:</div>
                <div class="col-md-8">{INV_WAY_NETWORK}</div>
            </div>
            <!-- ENDIF -->

            <!-- IF {INV_WAY_NOTE} -->
            <div class="row mb-3">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_way_note_title}</div>
                <div class="col-md-8">{INV_WAY_NOTE}</div>
            </div>
            <!-- ENDIF -->

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_comment_text}:</div>
                <div class="col-md-8">{INV_COMMENT}</div>
            </div>

            <!-- Added: комментарий администратора -->
            <!-- IF {INV_ADM_COMMENT} -->
            <div class="row mb-3 bg-warning-subtle p-3 rounded">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_adm_comment}:</div>
                <div class="col-md-8">{INV_ADM_COMMENT}</div>
            </div>
            <!-- ENDIF -->

            <div class="row mb-3">
                <div class="col-md-4 fw-bold">{PHP.L.invoice_status_title}:</div>
                <div class="col-md-8">
                    <span class="badge bg-{INV_STATUS == 'paid' ? 'success' : (INV_STATUS == 'new' ? 'warning' : 'secondary')}">
                        {INV_LOCALSTATUS}
                    </span>
                </div>
            </div>

            <!-- IF {INV_STATUS} == 'new' -->
            <div class="mt-4">
                <p class="text-muted">{PHP.L.invoice_pay_instruction}</p>
                <a href="{INV_CLAIM_URL}" class="btn btn-primary btn-lg">
                    {PHP.L.invoice_button_claim}
                </a>
            </div>
            <!-- ENDIF -->
        </div>
    </div>
</div>
<!-- END: INVOICE -->
<!-- BEGIN: FORM -->
<div class="min-vh-50 px-0 px-md-3 py-4">
    <div class="col-12 container-3xl px-2">
        <h3 class="mb-4">{PHP.L.invoice_creating}</h3>
        {PHP.L.invoice_formtext}
        <br><br>
        {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
        <form action="{FORM_ACTION_URL}" method="POST" role="form" id="form">
            <div class="form-group mb-4">
                <label class="form-label fw-bold">{PHP.L.invoice_select_way} <span class="text-danger">*</span></label>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="table-dark">
                        <tr>
                            <th class="text-center">{PHP.L.invoice_way_select}</th>
                            <th>{PHP.L.invoice_way_table_name}</th>
                            <th>{PHP.L.invoice_way_table_currency}</th>
                            <th>{PHP.L.invoice_way_table_wallet}</th>
                            <th>{PHP.L.invoice_way_table_network}</th>
                            <th>{PHP.L.invoice_way_table_url}</th>
                            <th>{PHP.L.invoice_way_table_note}</th>
                            <th>{PHP.L.invoice_rate}</th>
                        </tr>
                        </thead>
                        <tbody>
                        <!-- BEGIN: ROW_WAYS -->
                        <tr>
                            <td class="text-center align-middle">
                                <input type="radio" name="rway_id" id="way_{ROW_WAYS_WAY_ID}" value="{ROW_WAYS_WAY_ID}" required
                                       data-rate="{ROW_WAYS_DATA_RATE}" data-currency="{ROW_WAYS_DATA_CURRENCY}">
                            </td>
                            <td>{ROW_WAYS_WAY_NAME}</td>
                            <td>{ROW_WAYS_WAY_CURRENCY}</td>
                            <td>{ROW_WAYS_WAY_WALLET}</td>
                            <td>{ROW_WAYS_WAY_NETWORK}</td>
                            <td>{ROW_WAYS_WAY_URL}</td>
                            <td>{ROW_WAYS_WAY_NOTE}</td>
                            <td class="text-end">{ROW_WAYS_WAY_RATE}</td>
                        </tr>
                        <!-- END: ROW_WAYS -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">{PHP.L.invoice_comment_text}</label>
                <textarea class="form-control" name="rcomment" rows="4"></textarea>
            </div>
            <div class="mb-4">
                <strong>{PHP.L.invoice_summ}:</strong> {PAY_SUMM_DISPLAY} {PHP.cfg.payments.valuta}
            </div>
            <div class="mb-4">
                <strong>Сумма к отправке:</strong> 
                <span id="send-amount-value" class="fw-bold text-primary">Выберите способ</span>
            </div>
            <div class="mb-4 text-muted small">
                {PHP.L.invoice_user_info}: {PHP.usr.name}, Email: {PHP.usr.profile.user_email}, ID: {PHP.usr.id}
            </div>
            <div class="d-flex gap-3">
                <a href="{PHP|cot_url('payments')}" class="btn btn-outline-secondary">
                    {PHP.L.invoice_button_back_wallet}
                </a>
                <button type="submit" class="btn btn-primary">
                    {PHP.L.invoice_button_create}
                </button>
            </div>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const summ = parseFloat('{PAY_SUMM_DISPLAY}') || 0;
                const valueEl = document.getElementById('send-amount-value');

                document.querySelectorAll('input[name="rway_id"]').forEach(radio => {
                    radio.addEventListener('change', function() {
                        if (this.checked) {
                            const rate = parseFloat(this.dataset.rate) || 1;
                            const currency = this.dataset.currency || 'USD';

                            if (rate > 0) {
                                const toSend = (summ * rate).toFixed(8); // <-- для BTC 8 знаков
                                valueEl.textContent = toSend + ' ' + currency;
                            } else {
                                valueEl.textContent = summ.toFixed(2) + ' USD';
                            }
                        }
                    });

                    if (radio.checked) radio.dispatchEvent(new Event('change'));
                });
            });
        </script>
    </div>
</div>
<!-- END: FORM -->

<!-- BEGIN: ERROR -->
<div class="alert alert-danger">
    <h4>{ERROR_TITLE}</h4>
    {ERROR_TEXT}
</div>
<!-- END: ERROR -->

<!-- END: MAIN -->