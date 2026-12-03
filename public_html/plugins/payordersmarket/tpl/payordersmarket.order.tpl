<!-- BEGIN: MAIN -->
<div class="border-bottom border-secondary py-3 px-3">
    <nav aria-label="breadcrumb">
        <div class="ps-container-breadcrumb">
            <ol class="breadcrumb d-flex mb-0">
                {BREADCRUMBS}
            </ol>
        </div>
    </nav>
</div>

<div class="min-vh-50 px-0 px-md-3 py-4">
    <div class="col-12 container-3xl px-2">

        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <h1 class="h3 mb-0">
                {PHP.L.payordersmarket_title} № {ORDER_ID}
            </h1>
            <div class="d-flex flex-column flex-sm-row gap-2 align-items-start align-items-sm-center">
                <span class="badge bg-info fs-6">{ORDER_LOCALSTATUS}</span>
                <!-- Кнопка оплаты для нового заказа -->
                <!-- IF {ORDER_STATUS} == "new" AND {ORDER_COST} > 0 -->
                <a href="{ORDER_ID|cot_url('payordersmarket','m=pay&id=$this')}" class="btn btn-success">
                    {PHP.L.payordersmarket_neworder_pay}
                </a>
                <!-- ENDIF -->
            </div>
        </div>

        <!-- Основная информация о заказе -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row gy-3">
                    <div class="col-12 col-md-4">
                        <div class="text-muted small">{PHP.L.Date}</div>
                        <div class="fw-semibold">{ORDER_DATE|date('d.m.Y H:i', $this)}</div>
                    </div>
                    <!-- IF {ORDER_PAID} > 0 -->
                    <div class="col-12 col-md-4">
                        <div class="text-muted small">{PHP.L.payordersmarket_paid}</div>
                        <div class="fw-semibold text-success">{ORDER_PAID|date('d.m.Y H:i', $this)}</div>
                    </div>
                    <!-- ENDIF -->
                    <div class="col-12 col-md-4">
                        <div class="text-muted small">{PHP.L.payordersmarket_cost}</div>
                        <div class="fw-bold fs-5">{ORDER_COST} {PHP.cfg.payments.valuta}</div>
                    </div>

                    <!-- IF {ORDER_COMMENT} -->
                    <div class="col-12">
                        <div class="text-muted small">{PHP.L.payordersmarket_comment}</div>
                        <div>{ORDER_COMMENT}</div>
                    </div>
                    <!-- ENDIF -->

                    <div class="col-12">
                        <div class="text-muted small">{PHP.L.User}</div>
                        <div>{ORDER_CUSTOMER_NAME} ({ORDER_EMAIL})</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">{PHP.L.payordersmarket_seller}</div>
                        <div>{ORDER_SELLER_NAME}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Список товаров в заказе -->
        <h2 class="h5 mb-3">{PHP.L.payordersmarket_products_in_order}</h2>
        <div class="card mb-4">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{PHP.L.payordersmarket_product}</th>
                            <th width="120" class="text-center">{PHP.L.Price}</th>
                            <th width="100" class="text-center">{PHP.L.Quantity}</th>
                            <th width="140" class="text-end">{PHP.L.Sum}</th>
                            <!-- IF {ORDER_STATUS} in ['paid', 'done'] -->
                            <th width="120" class="text-center">{PHP.L.payordersmarket_file_download}</th>
                            <!-- ENDIF -->
                        </tr>
                    </thead>
                    <tbody>
                        <!-- BEGIN: ITEM_ROW -->
						
                        <tr>
                            <td>
                                
                                <a href="{ITEM_ORDER_MARKET_URL}" target="_blank">
                                    [ID {ITEM_ROW_ID}] {ITEM_ORDER_MARKET_TITLE}
                                </a>

                            </td>
                            <td class="text-center">{ITEM_ROW_PRICE} {PHP.cfg.payments.valuta}</td>
                            <td class="text-center">{ITEM_ROW_QTY}</td>
                            <td class="text-end fw-semibold">{ITEM_ROW_SUBTOTAL} {PHP.cfg.payments.valuta}</td>
                            <!-- IF {ORDER_STATUS} in ['paid', 'done'] -->
                            <td class="text-center">
                                <!-- BEGIN: DOWNLOAD -->
                                <a href="{ITEM_ROW_DOWNLOAD}" class="btn btn-outline-primary btn-sm">
                                    {PHP.L.Download}
                                </a>
                                <!-- END: DOWNLOAD -->
                                <!-- IF !{ITEM_ROW_DOWNLOAD} -->
                                <span class="text-muted small">{PHP.L.payordersmarket_file_not_available}</span>
                                <!-- ENDIF -->
                            </td>
                            <!-- ENDIF -->
                        </tr>
                        <!-- END: ITEM_ROW -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">{PHP.L.Total}:</th>
                            <th class="text-end">{ORDER_COST} {PHP.cfg.payments.valuta}</th>
                            <!-- IF {ORDER_STATUS} in ['paid', 'done'] -->
                            <th></th>
                            <!-- ENDIF -->
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Гарантия -->
        <!-- IF {ORDER_STATUS} == 'paid' -->
        <div class="alert alert-info">
            <strong>{PHP.L.payordersmarket_warranty}:</strong>
            {PHP.L.payordersmarket_warranty_until} {ORDER_WARRANTYDATE|date('d.m.Y H:i', $this)}
        </div>
        <!-- ENDIF -->

        <!-- Кнопка подачи жалобы -->
        <!-- IF {ORDER_STATUS} == 'paid' AND {ORDER_WARRANTYDATE} > {PHP.sys.now} AND {PHP.usr.id} == {ORDER_CUSTOMER_ID} -->
        <a href="{ORDER_ID|cot_url('payordersmarket', 'm=addclaim&id=$this')}" class="btn btn-warning mb-4">
            {PHP.L.payordersmarket_addclaim_button}
        </a>
        <!-- ENDIF -->

        <!-- Блок жалобы -->
        <!-- BEGIN: CLAIM -->
        <h3 class="h5 mb-3 text-warning">{PHP.L.payordersmarket_claim_title}</h3>
        <div class="card border-warning mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="text-muted small">
                        {PHP.L.Date}: {CLAIM_DATE|date('d.m.Y H:i', $this)}
                    </div>
                </div>
                <div class="bg-light p-3 rounded mb-3">
                    <pre class="mb-0 text-wrap">{CLAIM_TEXT}</pre>
                </div>

                <!-- Кнопки для админа -->
                <!-- BEGIN: ADMINCLAIM -->
                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a href="{ORDER_ID|cot_url('payordersmarket', 'm=order&a=acceptclaim&id=$this')}" 
                       class="btn btn-warning" 
                       onclick="return confirm('{PHP.L.payordersmarket_claim_accept_confirm}');">
                        {PHP.L.payordersmarket_claim_accept}
                    </a>
                    <a href="{ORDER_ID|cot_url('payordersmarket', 'm=order&a=cancelclaim&id=$this')}" 
                       class="btn btn-secondary" 
                       onclick="return confirm('{PHP.L.payordersmarket_claim_cancel_confirm}');">
                        {PHP.L.payordersmarket_claim_cancel}
                    </a>
                </div>
                <!-- END: ADMINCLAIM -->
            </div>
        </div>
        <!-- END: CLAIM -->

    </div>
	<div class="container px-3 py-4 border-top border-secondary">
		<div class="mb-3">
			<div class="row g-2">
				<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP.usr.id} AND {PHP|cot_auth('plug', 'payordersmarket', 'W')} -->
				<div class="col-12 col-lg-3">
					<a  href="{PHP|cot_url('payordersmarket', 'm=purchases')}" class="btn btn-outline-primary w-100">
					<i class="fa-solid fa-gear me-1"></i>{PHP.L.payordersmarket_mypurchases} </a>
				</div>
				<div class="col-12 col-lg-3">
					<a href="{PHP|cot_url('payordersmarket', 'm=sales')}" class="btn btn-outline-success w-100">
					<i class="fa-solid fa-gear me-1"></i>{PHP.L.payordersmarket_mysales} </a>
				</div>
				<!-- IF {PHP|cot_auth('market', 'any', 'W')} -->
				<div class="col-12 col-lg-3">
					<a href="{PHP.usr.id|cot_url('users', 'm=details&id=$this&tab=market')}" class="btn btn-primary w-100">
					<i class="fa-solid fa-gear me-1"></i> {PHP.L.market_myproducts}</a>
				</div>
				<!-- ENDIF -->
				<!-- ENDIF -->
			</div>
		</div> 
	</div>
</div>
<!-- IF {PHP.usr.maingrp} == 5 AND {PHP.mskin} --> 
<div class="container my-4">
	<div class="alert alert-light my-0">
		<div class="position-relative">
			<button type="button" class="btn btn-sm position-absolute top-0 start-100 translate-middle" data-bs-dismiss="alert" aria-label="Close">
				<i class="fa-solid fa-rectangle-xmark fa-2xl"></i>
			</button>
		</div>
		 <h6 class="my-0"><code>
		 <span class="text-primary fw-semibold">$t </span> 
		 <span class="text-danger fw-semibold">= </span>
		 <span class="text-dark fw-semibold">new </span> 
		 <span class="text-warning fw-semibold">XTemplate</span>
		 <span class="text-danger fw-semibold">(</span>
		 <span class="text-primary fw-semibold mx-0">$mskin</span>
		 <span class="text-danger fw-semibold">)</span>
		 <span class="text-success fw-semibold">;</span>
		 </code>
		 </h6>
		 <p class="text-danger my-0"><small>{PHP.mskin}</small></p>
	</div>
</div>
<!-- ENDIF -->
<!-- END: MAIN -->
