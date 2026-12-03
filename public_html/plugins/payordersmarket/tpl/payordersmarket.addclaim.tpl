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
		<h1>{PHP.L.payordersmarket_addclaim_title}</h1>
		<div class="customform">
			{FILE "{PHP.cfg.themes_dir}/{PHP.cfg.defaulttheme}/warnings.tpl"}
			<form action="{CLAIM_FORM_SEND}" method="post" name="neworderform">
				<p>{CLAIM_FORM_TEXT}</p>
				<p><input type="submit" class="btn btn-large btn-danger" value="{PHP.L.payordersmarket_addclaim_button}" /></p>
			</form>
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