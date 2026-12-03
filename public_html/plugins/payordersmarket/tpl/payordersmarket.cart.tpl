<!-- BEGIN: MAIN -->
<div class="border-bottom border-secondary py-3 px-3">
    <nav aria-label="breadcrumb">
        <div class="ps-container-breadcrumb">
            <ol class="breadcrumb d-flex mb-0">{PAGE_CART_BREADCRUMBS}</ol>
		</div>
	</nav>
</div>
<div class="min-vh-50 px-0 px-md-3 py-4">
    <div class="col-12 container-3xl px-2">
        <h1 class="mb-4">{PHP.L.payordersmarket_cart_title}</h1>
        <p class="fw-semibold mb-4">{PHP.L.payordersmarket_cart_description}</p>
        {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
		
        <!-- IF {CART_TOTAL_ITEMS} == 0 -->
        <div class="text-center py-5">
            <div class="alert alert-info d-inline-block p-4">
                <i class="fa fa-shopping-cart fa-3x mb-3 text-muted"></i>
                <h4>{PHP.L.payordersmarket_your_cart_empty}</h4>
                <p>{PHP.L.payordersmarket_to_add_cart_from_market}</p>
			</div>
            <br>
            <a href="{PHP|cot_url('market')}" class="btn btn-primary btn-lg">
                <i class="fa fa-store me-2"></i> {PHP.L.payordersmarket_go_market}
			</a>
		</div>
        <!-- ENDIF -->
		
        <!-- IF {CART_TOTAL_ITEMS} > 0 -->
        <!-- одна общая форма для всей корзины -->
        <form action="{CART_UPDATE_URL}" method="post" id="cart-update-form">
			
            <!-- BEGIN: SELLER_GROUP -->
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>
                            <i class="fa fa-user me-2"></i>
                            {PHP.L.payordersmarket_cart_seller}
                            <a href="{SELLER_GROUP_PROFILE_URL}"
							class="text-white text-decoration-underline ms-2">
                                <span class="text-uppercase">{SELLER_GROUP_PROFILE_NAME}</span>
							</a>
						</strong>
                        <span class="badge bg-light text-dark fs-6">
                            {PHP.L.payordersmarket_cart_seller_summ} {SELLER_GROUP_TOTAL} {PHP.cfg.payments.valuta}
						</span>
					</div>
				</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table">
                                <tr>
                                    <th class="ps-4">{PHP.L.payordersmarket_cart_product_name}</th>
                                    <th width="120" class="text-center">{PHP.L.payordersmarket_cart_product_price}</th>
                                    <th width="160" class="text-center">{PHP.L.payordersmarket_cart_product_number_count}</th>
                                    <th width="140" class="text-end pe-4">{PHP.L.payordersmarket_cart_product_summ}</th>
                                    <th width="80" class="text-center">{PHP.L.payordersmarket_cart_product_action}</th>
								</tr>
							</thead>
                            <tbody>
                                <!-- BEGIN: ROW -->
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-start">
											
											<!-- IF {PHP|cot_plugin_active('attacher')} -->
											<!-- IF {CART_PRD_ID|att_count('market', $this, '', 'images')} > 0 --> 
											{CART_PRD_ID|att_display('market', $this, '', 'attacher.display.thumb.payordersmarket', 'images', 1)}
											<!-- ELSE -->
											<img src="{PHP.R.page_default_image}" alt="{CART_PRD_TITLE}" class="me-3 flex-shrink-0 rounded" style="width:80px; height:80px; object-fit:cover;">
											<!-- ENDIF -->
											<!-- ENDIF -->
											
                                            <div>
                                                <a href="{CART_PRD_URL}" class="fw-bold text-decoration-none">
                                                    {CART_PRD_TITLE}
												</a>
                                                <!-- IF {CART_PRD_CAT_TITLE} -->
                                                <div class="small text-muted mb-1">
                                                    <a href="{CART_PRD_CAT_URL}" class="text-muted text-decoration-none">
                                                        {CART_PRD_CAT_ICON} {CART_PRD_CAT_TITLE}
													</a>
												</div>
                                                <!-- ENDIF -->
											</div>
										</div>
									</td>
                                    <td class="text-center align-middle">
                                        <strong>{CART_PRD_PRICE} {PHP.cfg.payments.valuta}</strong>
									</td>
                                    <td class="text-center align-middle">
                                        <!-- Добавлен onchange для мгновенного обновления при изменении количества -->
                                        <input type="number"
										name="qty[{CART_PRD_CART_ID}]"
										value="{CART_PRD_QTY}"
										min="1"
										max="999"
										class="form-control form-control-sm text-center mx-auto"
										style="width:90px;"
										onchange="this.form.submit()">
									</td>
                                    <td class="text-end pe-4 align-middle">
                                        <strong class="text-primary">
                                            {CART_PRD_SUBTOTAL} {PHP.cfg.payments.valuta}
										</strong>
									</td>
                                    <td class="text-center align-middle">
                                        <a href="{CART_PRD_REMOVE_URL}"
										class="btn btn-outline-danger btn-sm rounded-circle"
										title="{PHP.L.Delete}"
										onclick="return confirm('{PHP.L.payordersmarket_cart_product_remove_item} {CART_PRD_TITLE} ?');">
                                            <i class="fa fa-trash"></i>
										</a>
									</td>
								</tr>
                                <!-- END: ROW -->
							</tbody>
						</table>
					</div>
				</div>
			</div>
            <!-- END: SELLER_GROUP -->
			
		</form>
        <!-- Закрыли общую форму перед итоговой карточкой -->
		
        <!-- Итоговая карточка -->
        <div class="card border-primary shadow mb-5">
            <div class="card-body text-center py-4">
                <h5 class="mb-3">
                    {PHP.L.payordersmarket_cart_common_summ} 
                    <strong class="text-primary">
                        {CART_TOTAL_SUM} {PHP.cfg.payments.valuta}
					</strong>
				</h5>
                <p class="text-muted mb-4">
                    {PHP.L.payordersmarket_cart_products_in_cart_count} : <strong>{CART_TOTAL_ITEMS}</strong> •
                    {PHP.L.payordersmarket_cart_count_orders_will_create} : <strong>{CART_SELLERS_COUNT}</strong>
				</p>
				<div class="row g-2">
					<div class="col-12 col-lg-6">
						<a href="{PHP|cot_url('market')}" class="btn btn-outline-info btn-lg me-3 mb-3  w-100">
							<i class="fa fa-shopping-bag me-2"></i> {PHP.L.payordersmarket_cart_go_shopping}
						</a>
					</div>
					<div class="col-12 col-lg-6">
						<a href="{CART_CHECKOUT_URL}" class="btn btn-success btn-lg px-5 mb-3 w-100">
							<i class="fa fa-credit-card me-2"></i>  {PHP.L.payordersmarket_cart_go_to_create_orders_and_checkout}
						</a>
					</div>
				</div>
			</div>
		</div>
        <!-- ENDIF -->
	</div>
</div>
<div class="container px-3 py-4 border-top border-secondary">
	<div class="mb-3">
		<div class="row g-2">
			<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP|cot_auth('plug', 'payordersmarket', 'R')} AND {PHP.usr.id} == 0 -->
			<div class="col-12 col-lg-3">
				<a  data-bs-toggle="modal" data-bs-target="#authModal" class="btn btn-outline-secondary w-100">
				<i class="fa-solid fa-gear me-1"></i>{PHP.L.payordersmarket_mypurchases} </a>
			</div>
			<div class="col-12 col-lg-3">
				<a  data-bs-toggle="modal" data-bs-target="#authModal" class="btn btn-outline-secondary w-100">
				<i class="fa-solid fa-gear me-1"></i>{PHP.L.payordersmarket_mysales} </a>
			</div>
			<div class="col-12 col-lg-3">
				<a  data-bs-toggle="modal" data-bs-target="#authModal" class="btn btn-outline-secondary w-100">
				<i class="fa-solid fa-gear me-1"></i>{PHP.L.market_myproducts}  </a>
			</div>
			<!-- ENDIF -->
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
<!-- IF {PHP.usr.maingrp} == 5 AND {PHP.mskin} --> 
<div class="container py-4">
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
