<!-- BEGIN: MAIN -->
<div class="border-bottom border-secondary py-3 px-3">
    <nav aria-label="breadcrumb">
        <div class="ps-container-breadcrumb">
            <ol class="breadcrumb d-flex mb-0">{PAGE_CHECKOUT_BREADCRUMBS}</ol>
		</div>
	</nav>
</div>
<div class="min-vh-50 px-0 px-md-3 py-4">
    <div class="col-12 container-3xl px-2">
        <h1 class="mb-4">{PHP.L.payordersmarket_checkout_title}</h1>
        <p class="fw-semibold mb-4">{PHP.L.payordersmarket_checkout_description}</p>
        {FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
		
		
		<form action="{CHECKOUT_FORM_ACTION}" method="{CHECKOUT_FORM_METHOD}">
			<!-- BEGIN: SELLER_GROUP -->
			<div class="card mb-4 shadow-sm border-0">
				<div class="card-header bg-primary-subtle bg-opacity-25">
					<div class="d-flex justify-content-between align-items-center">
						<strong>
							<i class="fa fa-user me-2"></i>
							{PHP.L.payordersmarket_cart_seller}:
							<a href="{SELLER_USER_DETAIL_URL}" class="text-decoration-underline text-uppercase ms-2">
								{SELLER_NICKNAME}
							</a>
						</strong>
						<span class="badge bg-light text-dark fs-6">
							{PHP.L.payordersmarket_cart_seller_summ}: {SELLER_GROUP_TOTAL} {PHP.cfg.payments.valuta}
						</span>
					</div>
				</div>
				
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0 align-middle">
							<thead class="table">
								<tr>
									<th class="ps-4">{PHP.L.payordersmarket_cart_product_name}</th>
									<th width="130" class="text-center">{PHP.L.payordersmarket_cart_product_price}</th>
									<th width="100" class="text-center">{PHP.L.payordersmarket_cart_product_number_count}</th>
									<th width="140" class="text-end pe-4">{PHP.L.payordersmarket_cart_product_summ}</th>
								</tr>
							</thead>
							<tbody>
								<!-- BEGIN: ROW -->
								<tr>
									<td class="ps-4 py-3">
										<div class="d-flex align-items-start gap-3">
											<!-- IF {PHP|cot_plugin_active('attacher')} -->
											<!-- IF {CHECKOUT_PRD_ID|att_count('market', $this, '', 'images')} > 0 --> 
											{CHECKOUT_PRD_ID|att_display('market', $this, '', 'attacher.display.thumb.payordersmarket', 'images', 1)}
											<!-- ELSE -->
											<img src="{PHP.R.page_default_image}" alt="{CHECKOUT_PRD_TITLE}" class="me-3 flex-shrink-0 rounded" style="width:80px; height:80px; object-fit:cover;">
											<!-- ENDIF -->
											<!-- ENDIF -->
											<div class="flex-grow-1">
												<a href="{CHECKOUT_PRD_URL}" class="fw-bold text-decoration-none d-block mb-2">
													{CHECKOUT_PRD_TITLE}
												</a>
												<!-- IF {CHECKOUT_PRD_CAT_TITLE} -->
												<div class="small text-muted mb-1">
													<a href="{CHECKOUT_PRD_CAT_URL}" class="text-muted text-decoration-none">
														<!-- IF {CHECKOUT_PRD_CAT_ICON} -->{CHECKOUT_PRD_CAT_ICON}<!-- ENDIF -->
														{CHECKOUT_PRD_CAT_TITLE}
													</a>
												</div>
												<!-- ENDIF -->
											</div>
										</div>
									</td>
									<td class="text-center align-middle">
										<strong>{CHECKOUT_PRD_PRICE} {PHP.cfg.payments.valuta}</strong>
									</td>
									<td class="text-center align-middle">
										<strong>{CHECKOUT_PRD_QTY}</strong>
									</td>
									<td class="text-end pe-4 align-middle">
										<strong class="text-primary fs-5">
											{CHECKOUT_PRD_SUBTOTAL} {PHP.cfg.payments.valuta}
										</strong>
									</td>
								</tr>
								<!-- END: ROW -->
							</tbody>
						</table>
					</div>
				</div>
				
				<!-- Поле для сообщения продавцу -->
				<div class="card-footer bg-info border-0 bg-opacity-10">
                    <div>
                        <label for="order_text_{SELLER_GROUP_ID}" class="form-label small text-primary-emphasis">
                            <i class="fa fa-comment me-1"></i>{PHP.L.payordersmarket_checkout_message_for_seller_title}
						</label>
                        <textarea name="order_text[{SELLER_GROUP_ID}]"
						id="order_text_{SELLER_GROUP_ID}"
						class="form-control"
						rows="3"
						placeholder="{PHP.L.payordersmarket_checkout_message_for_seller_placeholder}"></textarea>
                        <div class="form-text small text-muted">
                            {PHP.L.payordersmarket_checkout_message_for_seller_description}
						</div>
					</div>
				</div>
			</div>
			<!-- END: SELLER_GROUP -->
			
			<!-- Итоговая карточка -->
			<div class="card border-primary shadow-lg mb-5">
				<div class="card-body text-center py-5">
					<h2 class="mb-4 text-primary">{PHP.L.payordersmarket_checkout_common_summ_for_pay}:</h2>
					<h1 class="display-4 fw-bold text-primary mb-4">
						{CHECKOUT_TOTAL_SUM} {PHP.cfg.payments.valuta}
					</h1>
					<div class="row justify-content-center mb-5">
						<div class="col-md-4">
							<div class="alert alert-info rounded shadow-md p-3">
								<small class="text">{PHP.L.payordersmarket_checkout_total_items_in_orders}:</small>
								<h4 class="mb-0">{CHECKOUT_TOTAL_ITEMS}</h4>
							</div>
						</div>
						<div class="col-md-4">
							<div class="alert alert-success rounded shadow-md p-3">
								<small class="text">{PHP.L.payordersmarket_checkout_total_count_sellers_orders}:</small>
								<h4 class="mb-0">{CHECKOUT_SELLERS_COUNT}</h4>
							</div>
						</div>
					</div>
					<div class="d-flex justify-content-center gap-4 flex-wrap">
						<a href="{PHP|cot_url('plug', 'e=payordersmarket&m=cart')}" class="btn btn-warning btn-lg px-3 mb-4 shadow">
							<i class="fa fa-arrow-left me-2"></i> {PHP.L.payordersmarket_checkout_go_back_to_cart}
						</a>
						<button type="submit" class="btn btn-success btn-lg px-3 mb-4 shadow">
							<i class="fa fa-credit-card me-2"></i> {PHP.L.payordersmarket_checkout_confirm_and_pay}
						</button>
					</div>
				</div>
			</div>
		</form>
		
		<!-- Информация о покупателе -->
		<div class="card border-0">
			<div class="card-body py-4">
				<h5 class="text-muted mb-3">{PHP.L.payordersmarket_checkout_buyer_data}:</h5>
				<div class="d-flex align-items-center gap-4 flex-wrap mb-4">
					<!-- IF {CUSTOMER_AVATAR_SRC} -->
					<img src="{CUSTOMER_AVATAR_SRC}" alt="{CUSTOMER_NICKNAME}" class="rounded-circle shadow" style="width:42px; height:42px; object-fit:cover;">
					<!-- ENDIF -->
					<div>
						<strong class="d-block fs-5 mb-0">{CUSTOMER_NAME}</strong>
						<small class="my-0">{PHP.L.payordersmarket_checkout_buyer_login}</small>
					</div>
				</div>
				<div class="alert alert-danger bg-opacity-25 my-0">
					<small class="text-muted my-0">{PHP.L.payordersmarket_checkout_buyer_email}</small>
					<h6 class="my-2">
						<span class="text-bold">{PHP.buyer_data.user_email}</span> 
					</h6>
					<p class="text-danger my-0"><small>{PHP.L.payordersmarket_checkout_buyer_email_check_info}</small></p>
				</div>
			</div>
		</div>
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