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
        <h1 class="h3 mb-4">{PHP.L.payordersmarket_sales_title}</h1>
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <!-- Вкладка "Все" с счетчиком заказов -->
            <li class="nav-item">
                <a class="nav-link<!-- IF !{PHP.status} --> active<!-- ENDIF -->"
                   href="{PHP|cot_url('payordersmarket', 'm=sales')}">
                    {PHP.L.All} ({ALL_COUNT})
                </a>
            </li>
            <!-- Вкладка "Новые" с счетчиком заказов -->
            <li class="nav-item">
                <a class="nav-link<!-- IF {PHP.status} == 'new' --> active<!-- ENDIF -->"
                   href="{PHP|cot_url('payordersmarket', 'm=sales&status=new')}">
                    {PHP.L.payordersmarket_sales_neworders} ({NEW_COUNT})
                </a>
            </li>
            <!-- Вкладка "Оплаченные" с счетчиком заказов -->
            <li class="nav-item">
                <a class="nav-link<!-- IF {PHP.status} == 'paid' --> active<!-- ENDIF -->"
                   href="{PHP|cot_url('payordersmarket', 'm=sales&status=paid')}">
                    {PHP.L.payordersmarket_sales_paidorders} ({PAID_COUNT})
                </a>
            </li>
            <!-- Вкладка "Завершенные" с счетчиком заказов -->
            <li class="nav-item">
                <a class="nav-link<!-- IF {PHP.status} == 'done' --> active<!-- ENDIF -->"
                   href="{PHP|cot_url('payordersmarket', 'm=sales&status=done')}">
                    {PHP.L.payordersmarket_sales_doneorders} ({DONE_COUNT})
                </a>
            </li>
            <!-- Вкладка "Жалобы" с счетчиком заказов -->
            <li class="nav-item">
                <a class="nav-link<!-- IF {PHP.status} == 'claim' --> active<!-- ENDIF -->"
                   href="{PHP|cot_url('payordersmarket', 'm=sales&status=claim')}">
                    {PHP.L.payordersmarket_sales_claimorders} ({CLAIM_COUNT})
                </a>
            </li>
            <!-- Вкладка "Отмененные" с счетчиком заказов -->
            <li class="nav-item">
                <a class="nav-link<!-- IF {PHP.status} == 'cancel' --> active<!-- ENDIF -->"
                   href="{PHP|cot_url('payordersmarket', 'm=sales&status=cancel')}">
                    {PHP.L.payordersmarket_sales_cancelorders} ({CANCEL_COUNT})
                </a>
            </li>
        </ul>
        <div class="mt-3">
            <div class="list-group list-group-striped list-group-flush mb-3 border-bottom">
                <!-- Шапка таблицы для десктопной версии -->
                <div class="list-group-item bd-callout bd-callout-info d-none d-lg-block">
                    <div class="row align-items-center">
                        <div class="col-12 col-lg-1">{PHP.L.payordersmarket_order_number}</div>
                        <div class="col-12 col-lg-2">
                            {PHP.L.payordersmarket_order_paid}
                            <div class="text-muted small">[{PHP.L.payordersmarket_order_date}]</div>
                        </div>
                        <div class="col-12 col-lg-2">{PHP.L.payordersmarket_order_cost}</div>
                        <div class="col-12 col-lg-3">{PHP.L.payordersmarket_order_market_item_title}</div>
                        <div class="col-12 col-lg-2">{PHP.L.payordersmarket_buyers}</div>
                        <div class="col-12 col-lg-2">{PHP.L.payordersmarket_order_status}</div>
                    </div>
                </div>
                <!-- BEGIN: ORDER_ROW -->
                <!-- Строка заказа -->
                <div class="list-group-item list-group-item-action">
                    <div class="row">
                        <!-- Номер заказа -->
                        <div class="col-12 col-lg-1">
                            <a href="{ORDER_ROW_URL}" class="d-flex align-items-center gap-1">
                                <i class="fa-solid fa-link"></i>
                                <span class="d-lg-none">{PHP.L.payordersmarket_order_number}</span>
                                <span>{ORDER_ROW_ID}</span>
                            </a>
                        </div>
                        <!-- Дата оплаты и создания заказа -->
                        <div class="col-12 col-lg-2">
                            <!-- IF {ORDER_ROW_PAID} > 0 -->
                            <div class="text-success">
                                {ORDER_ROW_PAID|date('d.m.Y H:i', $this)}
                            </div>
                            <!-- ENDIF -->
                            <div class="text-muted small">
                                [{ORDER_ROW_DATE|date('d.m.Y H:i', $this)}]
                            </div>
                        </div>
                        <!-- Стоимость заказа -->
                        <div class="col-12 col-lg-2">
                            <span class="fw-bold">
                                {ORDER_ROW_COST} {PHP.cfg.payments.valuta}
                            </span>
                        </div>
                        <!-- Список товаров в заказе (поддержка нескольких позиций) -->
                        <div class="col-12 col-lg-3">
                            <!-- BEGIN: ITEM_ROW -->
							<div class="mb-3">
                                    <div class="d-flex align-items-start gap-3">
									<!-- IF {PHP|cot_plugin_active('attacher')} -->
									<!-- IF {ITEM_ROW_ID|att_count('market', $this, '', 'images')} > 0 --> 
									{ITEM_ROW_ID|att_display('market', $this, '', 'attacher.display.thumb.payordersmarket', 'images', 1)}
									<!-- ELSE -->
									<img src="{PHP.R.page_default_image}" alt="{ITEM_ROW_TITLE}" class="me-3 flex-shrink-0 rounded" style="width:80px; height:80px; object-fit:cover;">
									<!-- ENDIF -->
									<!-- ENDIF -->
                                        <div class="flex-grow-1">
                                            <a href="{ITEM_ROW_URL}" class="fw-bold text-decoration-none d-block mb-2">
                                                [ID {ITEM_ROW_ID}]{ITEM_ROW_TITLE}
                                            </a>
                                            <!-- IF {ITEM_ROW_CAT_TITLE} -->
                                            <div class="small text-muted mb-1">
                                                <a href="{ITEM_ROW_CAT_URL}" class="text-muted text-decoration-none">
                                                    <!-- IF {ITEM_ROW_CAT_ICON} -->{ITEM_ROW_CAT_ICON}<!-- ENDIF -->
                                                    {ITEM_ROW_CAT_TITLE}
                                                </a>
                                            </div>
                                            <!-- ENDIF -->
                                        </div>
                                    </div>
                           </div>
                            <!-- END: ITEM_ROW -->
                        </div>
                        <!-- Покупатель -->
                        <div class="col-12 col-lg-2">
            <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
                <!-- IF {ORDER_ROW_CUSTOMER_AVATAR_SRC} -->
                <img src="{ORDER_ROW_CUSTOMER_AVATAR_SRC}" alt="{ORDER_ROW_CUSTOMER_NICKNAME}" class="rounded-circle shadow" style="width:42px; height:42px; object-fit:cover;">
                <!-- ENDIF -->
                <div>
                    <strong class="d-block fs-5 mb-0">{ORDER_ROW_CUSTOMER_ID} {ORDER_ROW_CUSTOMER_NAME}</strong>
                </div>
            </div>
								<div><small class="my-0">{ORDER_ROW_CUSTOMER_REGDATE}</small></div>
					<div><small class="my-0">{ORDER_ROW_CUSTOMER_LASTLOG}</small></div>

                        </div>
                        <!-- Статус заказа -->
                        <div class="col-12 col-lg-2">
                            {ORDER_ROW_LOCALSTATUS}
                        </div>
                    </div>
                </div>
                <!-- END: ORDER_ROW -->
            </div>
            <!-- Пагинация, если есть заказы -->
            <!-- IF {PAGENAV_COUNT} > 0 -->
            <nav>
                <ul class="pagination justify-content-center my-3">
                    {PAGENAV_PAGES}
                </ul>
            </nav>
            <!-- ELSE -->
            <!-- Сообщение, если заказов нет -->
            <div class="alert alert-info my-3" role="alert">
                {PHP.L.payordersmarket_empty}
            </div>
            <!-- ENDIF -->
        </div>
    </div>
</div>
<!-- IF {PHP.usr.maingrp} == 5 AND {PHP.mskin} -->
<!-- Блок для администраторов с отображением пути к шаблону -->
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