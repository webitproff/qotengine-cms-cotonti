<!-- BEGIN: MAIN -->
<div class="container my-4">
<h2>{PHP.L.payordersmarket}</h2>
<div class="wrapper">
	<ul class="follow">
		<li><a href="{ADMIN_HOME_ORDERS_URL}">{PHP.L.payordersmarket_admin_home_all}: {ADMIN_HOME_ORDERS_COUNT}</a></li>
		<li><a href="{ADMIN_HOME_DONE_URL}">{PHP.L.payordersmarket_admin_home_done}: {ADMIN_HOME_DONE_COUNT}</a></li>
		<li><a href="{ADMIN_HOME_CLAIMS_URL}">{PHP.L.payordersmarket_admin_home_claims}: {ADMIN_HOME_CLAIMS_COUNT}</a></li>
	</ul>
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
            <span class="text-primary fw-semibold">$tt </span>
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