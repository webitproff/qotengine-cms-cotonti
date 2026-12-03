<!--
	/********************************************************************************
	* File: users.details.tpl
	* Extension: Module 'users'
	* Description: HTML template with DEMO DATA for Users Module - users.details.tpl. 
 	* Compatibility: CMF/CMS Cotonti v.1.0.0.[](https://github.com/Cotonti/Cotonti)
	* Dependencies: 
	* 		 Bootstrap 5.3.+[](https://getbootstrap.com/); 
	* 		 Font Awesome Free 7.3[](https://fontawesome.com/)
	* Theme: Index36  
	* Version=2.2.1 
	* Created: 01 Feb 2026 
	* Updated: 24 Feb 2026 
	* Copyright (c) 2026 webitproff | https://github.com/webitproff
	* Source: https://github.com/webitproff/index36-cotonti-theme
	* Demo : https://freelance-script.abuyfile.com 
	* Help and support: https://abuyfile.com/ru/forums/cotonti/original/skins/index36
	* License: BSD (Free distribution with saving Copyright (c) 2026 webitproff)  
	********************************************************************************/
-->
<!-- BEGIN: MAIN -->

<!-- Custom minimal styles for users.details.tpl -->
<style>
	/* Minimal custom styles for easy integration */
	.user-details-header-background img {
	block-size: 380px;
	inline-size: 100%;
	object-fit: cover;
	}
	
	.user-details-header {
	margin-block-start: -2rem;
	}
	.user-details-header .user-details-img {
	border: 5px solid;
	border-color: #ff8809;
	background-color: #f8f9fa;
    padding: 3px;
	inline-size: 120px;
	}
	
	/* Responsive style */
	@media (max-width: 767.98px) {
	.user-details-header-background img {
    block-size: 150px;
	}
	.user-details-header .user-details-img {
    inline-size: 100px;
	}
	}
	
    .details-background { height: 200px; object-fit: cover; }
	
	/* Active */
	.nav-pills .nav-link.active,
	.nav-pills .show > .nav-link {
	color: #fafaf0!important;
	background-color: #666cff!important;
	font-weight: 600;
	}
	
	/* Hover + Focus */
	.nav-pills .nav-link:hover,
	.nav-pills .nav-link:focus {
	color: #fafaf0;
	background-color: #666cff;
	font-weight: 600;
	}
	
	/* Убираем стандартный outline Bootstrap при focus */
	.nav-pills .nav-link:focus {
	box-shadow: none;
	}
</style>
<div class="border-bottom border-secondary py-3 px-3">
	<nav aria-label="breadcrumb">
		<ol class="breadcrumb">
			<li class="breadcrumb-item">
				<a href="{PHP.cfg.mainurl}">{PHP.L.Home}</a>
			</li>
			<li class="breadcrumb-item">
				<a href="{PHP|cot_url('users')}">
					{PHP.L.Users}
				</a>
			</li>
			<li class="breadcrumb-item active" aria-current="page">
				<!-- IF {USERS_DETAILS_FULL_NAME} -->{USERS_DETAILS_FULL_NAME}
				<!-- ELSE -->[{USERS_DETAILS_NICKNAME}]
				<!-- ENDIF -->
			</li>
		</ol>
	</nav>
</div>
<div class="container-xxl flex-grow-1 py-4">
	<div class="row">
		<div class="col-12">
			<div class="card border-0 shadow mb-5">
				<div class="user-details-header-background">
					<!-- IF {USERS_DETAILS_COVER_SRC} -->
					<img src="{USERS_DETAILS_COVER_SRC}"
					alt="{USERS_DETAILS_NICKNAME}"
					class="img-fluid rounded-top details-background" loading="lazy" />
					<!-- ELSE -->
					<img src="{PHP.R.userimg_default_background}"
					alt="{USERS_DETAILS_NICKNAME}"
					class="img-fluid rounded-top details-background" loading="lazy" />
					<!-- ENDIF -->
					
				</div>
				<div data-user-id="{USERS_DETAILS_ID}" class="user-details-header d-flex flex-column flex-sm-row text-sm-start text-center mb-3">
					<div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
						<!-- IF {USERS_DETAILS_AVATAR_SRC} -->
						<img src="{USERS_DETAILS_AVATAR_SRC}"
						alt="{USERS_DETAILS_NICKNAME}"
						class="d-block h-auto ms-0 ms-sm-3 rounded-4 user-details-img"
						width="96"
						height="96" loading="lazy" />
						<!-- ELSE -->
						<img src="{PHP.R.userimg_default_avatar}"
						alt="{USERS_DETAILS_NICKNAME}"
						class="d-block h-auto ms-0 ms-sm-3 rounded-4 user-details-img"
						width="96"
						height="96" />
						<!-- ENDIF -->
					</div>
					<div class="flex-grow-1 mt-3 mt-sm-5">
						<div
						class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-3 flex-md-row flex-column gap-4">
							<div class="user-details-info">
								<!-- IF {USERS_DETAILS_FIRSTNAME} -->
								<h4 class="mb-2">
									<!-- IF {USERS_DETAILS_FIRSTNAME} -->{USERS_DETAILS_FIRSTNAME}<!-- ENDIF --> 
									<!-- IF {USERS_DETAILS_LASTNAME} -->{USERS_DETAILS_LASTNAME}<!-- ENDIF -->
								</h4>
								<!-- ELSE -->
								<h4 class="mb-2">
									{USERS_DETAILS_NICKNAME}
								</h4>
								<!-- ENDIF -->
								<ul
								class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4">
									<li class="list-inline-item">
										<i class="fas fa-palette me-2 icon-24px"></i><span class="fw-medium">UX Designer</span>
									</li>
									<li class="list-inline-item">
										<i class="fas fa-map-pin me-2 icon-24px"></i><span class="fw-medium">Vatican City</span>
									</li>
									<li class="list-inline-item">
										<i class="fas fa-calendar me-2 icon-24px"></i><span class="fw-medium">{PHP.L.Index36_usersJoined} {USERS_DETAILS_REGDATE_STAMP|cot_date('F Y', $this)}</span>
									</li>
								</ul>
							</div>
							<!-- IF {PHP|cot_module_active('pm')} -->
							
							<!-- IF {PHP.usr.id} > 0 AND {PHP.usr.id} != {USERS_DETAILS_ID} -->
							<a class="btn btn-primary" href="{USERS_DETAILS_ID|cot_url('pm','m=send&to=$this', '', 1)}">
								<span class="mb-3 me-1"><i class="fa-solid fa-paper-plane fa-xl"></i></span>
								<span class="mb-2"><small>{PHP.L.users_sendpm}</small></span>
							</a>
							<!-- ENDIF -->
							
							<!-- IF {PHP.usr.id} == '0' -->
							<button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#guestOffCanvas" aria-controls="guestOffCanvas" title="{PHP.L.users_sendpm}">
								<span class="mb-3 me-1"><i class="fa-solid fa-paper-plane fa-xl"></i></span>
								<small>{PHP.L.users_sendpm}</small>
							</button>
							<!-- ENDIF -->
							
							<!-- ENDIF -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

					<!-- BEGIN: USERS_DETAILS_ADMIN -->  
					[ {USERS_DETAILS_ADMIN_EDIT} ]
					<!-- END: USERS_DETAILS_ADMIN -->
	
	<!-- Навигация вкладками (pills) -->
	<ul class="nav nav-pills flex-column flex-sm-row mb-4 gap-2" id="pills-tab" role="tablist">
		<li class="nav-item" role="presentation">
			<button class="nav-link active" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="true">
				<i class="fa-regular fa-user me-1"></i> {PHP.L.Main}
			</button>
		</li>
		<li class="nav-item" role="presentation">
			<button class="nav-link" id="pills-teams-tab" data-bs-toggle="pill" data-bs-target="#pills-teams" type="button" role="tab" aria-controls="pills-teams" aria-selected="false">
				<i class="fa-solid fa-users me-1"></i> {PHP.L.users_myProfile}
			</button>
		</li>
	</ul>
	
	<!-- Контент вкладок -->
	<div class="tab-content mb-5" id="pills-tabContent">
		
		<div class="tab-pane fade show active" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
			<div class="card">
				<div class="card-body">
					<!-- IF {USERS_DETAILS_PHOTO_GALLERY_CAROUSEL} -->				
					{USERS_DETAILS_PHOTO_GALLERY_CAROUSEL} 
					<!-- ENDIF -->	
				</div>
			</div>
		</div>
		
		<div class="tab-pane fade" id="pills-teams" role="tabpanel" aria-labelledby="pills-teams-tab">
			<div class="card">
				<div class="card-body">
					<div class="table-responsive">
						<table class="cells">
							<!-- IF {PHP|cot_module_active('pm')} -->
							<tr>
								<td>{PHP.L.users_sendpm}:</td>
								<td>{USERS_DETAILS_PM}</td>
							</tr>
							<!-- ENDIF -->
							<tr>
								<td>{PHP.L.Maingroup}:</td>
								<td>{USERS_DETAILS_MAIN_GROUP}</td>
							</tr>
							<tr>
								<td>{PHP.L.Groupsmembership}:</td>
								<td>{PHP.L.Maingroup}:<br/>&nbsp;{PHP.out.img_down}<br/>{USERS_DETAILS_GROUPS}</td>
							</tr>
							<!-- IF {USERS_DETAILS_COUNTRY} -->
							<tr>
								<td>{PHP.L.Country}:</td>
								<td>{USERS_DETAILS_COUNTRY_FLAG} {USERS_DETAILS_COUNTRY}</td>
							</tr>
							<!-- ENDIF -->
							<tr>
								<td>{PHP.L.Timezone}:</td>
								<td>{USERS_DETAILS_TIMEZONE}</td>
							</tr>
							<tr>
								<td>{PHP.L.Birthdate}:</td>
								<td>{USERS_DETAILS_BIRTHDATE}</td>
							</tr>
							<tr>
								<td>{PHP.L.Age}:</td>
								<td>{USERS_DETAILS_AGE}</td>
							</tr>
							<!-- IF {USERS_DETAILS_GENDER} -->
							<tr>
								<td>{PHP.L.Gender}:</td>
								<td>{USERS_DETAILS_GENDER}</td>
							</tr>
							<!-- ENDIF -->
							<tr>
								<td>{PHP.L.Signature}:</td>
								<td>{USERS_DETAILS_TEXT}</td>
							</tr>
							<tr>
								<td>{PHP.L.Registered}:</td>
								<td>{USERS_DETAILS_REGDATE}</td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- IF {PHP|function_exists('cot_debug_tpl_url')} AND {PHP.usr.maingrp} == 5 -->
	<div class="alert alert-warning mt-4">
		<p> {PHP.L.Index36_debug_tpl_note_1} <code>system/functions.custom.php</code></p> 
		<p> {PHP.L.Index36_debug_tpl_note_2} </p> 
		<p> {PHP.L.Index36_debug_tpl_note_3} </p> 
		<div class="text-danger fw-semibold">{PHP|cot_debug_tpl_url()}</div>
	</div>
	<!-- ENDIF -->		
	
</div>


<script>
	document.addEventListener("DOMContentLoaded", function () {
		
		const header = document.querySelector(".user-details-header");
		const avatar = document.querySelector(".user-details-header .user-details-img");
		
		if (!header || !avatar) return;
		
		const userId = header.dataset.userId;
		if (!userId) return;
		
		const colors = [
		"#ff8809",
		"#ff5c5c",
		"#e83e8c",
		"#6f42c1",
		"#666cff",
		"#0d6efd",
		"#20c997",
		"#198754",
		"#ffc107",
		"#fd7e14",
		"#6610f2",
		"#343a40"
		];
		
		function hashCode(str) {
			let hash = 0;
			for (let i = 0; i < str.length; i++) {
				hash = str.charCodeAt(i) + ((hash << 5) - hash);
			}
			return hash;
		}
		
		const index = Math.abs(hashCode(userId)) % colors.length;
		avatar.style.borderColor = colors[index];
		
	});
</script>
<!-- END: MAIN -->
