<!-- BEGIN: MAIN --> 
{FILE "{PHP.cfg.system_dir}/admin/tpl/warnings.tpl"} 
<h2 class="mb-4">{PHP.L.payments_history}</h2>
<div class="card mb-3">
	<div class="card-body d-flex flex-wrap gap-3 align-items-center justify-content-between">
		<form action="{PHP.p|cot_url('admin', 'm=payments&p=$this')}" method="post" class="d-flex gap-2 flex-grow-1" style="max-width:500px;">
			<input type="text" class="form-control" name="sq" value="{PHP.sq}">
			<button type="submit" class="btn btn-primary">{PHP.L.Search}</button>
		</form>
		<div class="d-flex gap-2">
			<a href="{PHP|cot_url('admin', 'm=payments')}" class="btn btn-outline-warning
			<!-- IF !{PHP.p} --> btn-success
			<!-- ENDIF -->">{PHP.L.payments_allusers} </a>
			<a href="{PHP|cot_url('admin', 'm=payments&p=payouts')}" class="btn btn-outline-warning
			<!-- IF {PHP.p} == 'payouts' --> btn-success
			<!-- ENDIF -->">{PHP.L.payments_payouts} </a>
			<a href="{PHP|cot_url('admin', 'm=payments&p=transfers')}" class="btn btn-outline-warning
			<!-- IF {PHP.p} == 'transfers' --> btn-success
			<!-- ENDIF -->">{PHP.L.payments_transfers} </a>
		</div>
	</div>
</div>
<!-- BEGIN: PAYMENTS -->
<div class="card mb-3">
	<div class="card-body">
		<!-- IF {PHP.cfg.payments.balance_enabled} -->
		<p class="mb-2">
			<strong>{PHP.L.payments_siteinvoices}:</strong> {PHP.L.payments_debet}: {INBALANCE} {PHP.cfg.payments.valuta} | {PHP.L.payments_credit}: {OUTBALANCE} {PHP.cfg.payments.valuta} | {PHP.L.payments_balance}: {BALANCE} {PHP.cfg.payments.valuta}
		</p>
		<!-- ENDIF -->
		<div>
			<strong>{PHP.L.payments_allpayments}:</strong> {CREDIT} {PHP.cfg.payments.valuta}
		</div>
	</div>
</div>
<div class="card mb-3">
	<div class="table-responsive">
		<table class="table table-bordered table-striped table-hover align-middle mb-0">
			<thead class="table-light">
				<tr>
					<th>#</th>
					<th>{PHP.L.User}</th>
					<th>{PHP.L.Date}</th>
					<th class="text-center"></th>
					<th class="text-end">{PHP.L.payments_summ}</th>
					<th>{PHP.L.payments_desc}</th>
					<th>{PHP.L.payments_area}</th>
					<th>{PHP.L.payments_code}</th>
					<th>{PHP.L.Status}</th>
				</tr>
			</thead>
			<tbody>
				<!-- BEGIN: PAY_ROW -->
				<tr>
					<td <!-- IF {PAY_ROW_SYSTEM} OR {PAY_ROW_METHOD} OR {PAY_ROW_PS_PAYMENT_ID} OR {PAY_ROW_PS_TRANSACTION} -->rowspan="3"
						<!-- ENDIF --> class="align-middle"> {PAY_ROW_ID}
					</td>
					<td>
						<a href="{PAY_ROW_USER_ID|cot_url('admin', 'm=payments&id=$this')}"> {PAY_ROW_USER_NICKNAME} </a>
					</td>
					<td>{PAY_ROW_ADATE|cot_date('datetime_medium', $this)}</td>
					<td class="text-center">
						<!-- IF {PAY_ROW_AREA} == 'balance' -->+
						<!-- ELSE -->-
						<!-- ENDIF -->
					</td>
					<td class="text-end"> {PAY_ROW_SUMM|number_format($this, 2, '.', ' ')} </td>
					<td>{PAY_ROW_DESC}</td>
					<td>{PAY_ROW_AREA}</td>
					<td>{PAY_ROW_CODE}</td>
					<td>{PAY_ROW_STATUS}</td>
				</tr>
				<!-- IF {PAY_ROW_SYSTEM} OR {PAY_ROW_METHOD} OR {PAY_ROW_PS_PAYMENT_ID} OR {PAY_ROW_PS_TRANSACTION} -->
				<tr>
					<td colspan="3">
						<!-- IF {PAY_ROW_SYSTEM} --> {PHP.L.payments_payment_system}: <b>{PAY_ROW_SYSTEM}</b>
						<br>
						<!-- ENDIF -->
						<!-- IF {PAY_ROW_METHOD} --> {PHP.L.payments_payment_method}: {PAY_ROW_METHOD}
						<!-- ENDIF -->
					</td>
					<td colspan="6">
						<!-- IF {PAY_ROW_PS_PAYMENT_ID} --> {PHP.L.payments_payment_id} ({PHP.L.payments_payment_id_hint}): {PAY_ROW_PS_PAYMENT_ID} <br>
						<!-- ENDIF -->
						<!-- IF {PAY_ROW_PS_TRANSACTION} --> {PHP.L.payments_transaction} {PHP.L.payments_transaction_hint}: {PAY_ROW_PS_TRANSACTION}
						<!-- ENDIF -->
					</td>
					<tr>
						<!-- ENDIF -->
						<!-- END: PAY_ROW -->
					</tbody>
				</table>
			</div>
			<!-- IF {PAGINATION} -->
			<nav aria-label="Payments Pagination" class="mt-3">
				<div class="text-center mb-2">{PHP.L.Total}: {TOTAL_ENTRIES}, {PHP.L.Onpage}: {ENTRIES_ON_CURRENT_PAGE}</div>
				<ul class="pagination justify-content-center">{PREVIOUS_PAGE} {PAGINATION} {NEXT_PAGE}</ul>
			</nav>
			<!-- ENDIF -->
		</div>
		<!-- END: PAYMENTS -->
		<!-- BEGIN: PAYOUTS -->
		<div class="card mb-3">
			<div class="table-responsive">
				<table class="table table-bordered table-striped table-hover mb-0">
					<thead class="table-light">
						<tr>
							<th>{PHP.L.User}</th>
							<th>{PHP.L.payments_summ}</th>
							<th>{PHP.L.Description}</th>
							<th>{PHP.L.Date}</th>
							<th>{PHP.L.Status}</th>
							<th>{PHP.L.Action}</th>
						</tr>
					</thead>
					<tbody>
						<!-- BEGIN: PAYOUT_ROW -->
						<tr>
							<td>{PAYOUT_ROW_USER_NAME}</td>
							<td>{PAYOUT_ROW_SUMM}</td>
							<td>{PAYOUT_ROW_DETAILS}</td>
							<td>
								<!-- IF {PAYOUT_ROW_DATE} > 0 --> {PAYOUT_ROW_DATE|cot_date('d.m.Y H:i',$this)}
								<!-- ELSE --> &mdash;
								<!-- ENDIF -->
							</td>
							<td>{PAYOUT_ROW_LOCALSTATUS}</td>
							<td>
								<!-- IF {PAYOUT_ROW_STATUS} == 'process' -->
								<a href="{PAYOUT_ROW_DONE_URL}" class="btn btn-sm btn-success"> {PHP.L.Confirm} </a>
								<a href="{PAYOUT_ROW_CANCEL_URL}" class="btn btn-sm btn-danger"> {PHP.L.Cancel} </a>
								<!-- ENDIF -->
							</td>
						</tr>
						<!-- END: PAYOUT_ROW -->
					</tbody>
				</table>
			</div>
		</div>
		<!-- END: PAYOUTS -->
		<!-- BEGIN: TRANSFERS -->
		<div class="card mb-3">
			<div class="table-responsive">
				<table class="table table-bordered table-striped table-hover mb-0">
					<thead class="table-light">
						<tr>
							<th>{PHP.L.payments_balance_transfers_from}</th>
							<th>{PHP.L.payments_balance_transfers_for}</th>
							<th>{PHP.L.payments_summ}</th>
							<th>{PHP.L.Description}</th>
							<th>{PHP.L.Date}</th>
							<th>{PHP.L.Done}</th>
							<th>{PHP.L.Status}</th>
							<th>{PHP.L.Action}</th>
						</tr>
					</thead>
					<tbody>
						<!-- BEGIN: TRANSFER_ROW -->
						<tr>
							<td>
								<a href="{TRANSFER_ROW_FROM_DETAILSLINK}"> {TRANSFER_ROW_FROM_FULL_NAME} </a>
							</td>
							<td>
								<a href="{TRANSFER_ROW_FOR_DETAILSLINK}"> {TRANSFER_ROW_FOR_FULL_NAME} </a>
							</td>
							<td>{TRANSFER_ROW_SUMM}</td>
							<td>{TRANSFER_ROW_COMMENT}</td>
							<td> {TRANSFER_ROW_DATE|cot_date('d.m.Y H:i',$this)} </td>
							<td>
								<!-- IF {TRANSFER_ROW_DONE} > 0 --> {TRANSFER_ROW_DONE|cot_date('d.m.Y H:i',$this)}
								<!-- ELSE --> &mdash;
								<!-- ENDIF -->
							</td>
							<td>{TRANSFER_ROW_LOCALSTATUS}</td>
							<td>
								<!-- IF {TRANSFER_ROW_STATUS} == 'process' -->
								<a href="{TRANSFER_ROW_DONE_URL}" class="btn btn-sm btn-success"> {PHP.L.Confirm} </a>
								<a href="{TRANSFER_ROW_CANCEL_URL}" class="btn btn-sm btn-danger"> {PHP.L.Cancel} </a>
								<!-- ENDIF -->
							</td>
						</tr>
						<!-- END: TRANSFER_ROW -->
					</tbody>
				</table>
			</div>
		</div>
		<!-- END: TRANSFERS -->
<!-- END: MAIN -->	