<!--
	/********************************************************************************
	* File: header.page.news.pagehasid.tpl
	* Extension: Core'
	* Description: HTML template for news category page item
	* Compatibility: CMF/CMS Cotonti v.1.0.0. (https://github.com/Cotonti/Cotonti)
	* Dependencies:
	* 		 Bootstrap 5.3.+ (https://getbootstrap.com/);
	* 		 Font Awesome Free 7.3 (https://fontawesome.com/)
	* Theme: Index36
	* Version: 2.2.1
	* Created: 01 Feb 2026
	* Updated: 08 Nov 2026
	* Copyright (c) 2026 webitproff | https://github.com/webitproff
	* Source: https://github.com/webitproff/index36-cotonti-theme
	* Page in Marcetplace : https://abuyfile.com/ru/market/cotonti/themes/index36
	* YouTube : https://www.youtube.com/watch?v=FKt5SQu4890
	* Help and support: https://abuyfile.com/ru/forums/cotonti/original/skins/index36
	* License: BSD (Free distribution with saving Copyright (c) 2026 webitproff)
	********************************************************************************/
-->
<!-- BEGIN: HEADER -->
<!DOCTYPE html>
<!-- IF {HTML_LANG} -->
<html lang="{HTML_LANG}" data-bs-theme="dark">
	<!-- ELSE -->
	<html lang="{PHP.usr.lang}" data-bs-theme="dark">
		<!-- ENDIF -->
		<head>
			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1.0">
			<title>{HEADER_TITLE}</title>
			<!-- IF {HEADER_META_DESCRIPTION} -->
			<meta name="description" content="{HEADER_META_DESCRIPTION}" />
			<!-- ENDIF -->
			<!-- IF {HEADER_BASEHREF} -->{HEADER_BASEHREF}<!-- ENDIF -->
			<!-- IF {HEADER_CANONICAL_URL} -->
			<link rel="canonical" href="{HEADER_CANONICAL_URL}" />
			<!-- ENDIF -->
			<!-- IF {ALTERNATE_TAGS} -->{ALTERNATE_TAGS}<!-- ENDIF -->
			<link rel="icon" href="favicon.webp" type="image/svg+xml">
			<link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
			<link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
			<link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
			<link rel="shortcut icon" href="favicon.ico" />
			<link rel="manifest" href="site.webmanifest">
			<!-- IF {PHP.out.meta} -->{PHP.out.meta}<!-- ENDIF -->
			<!-- header.page.prom.pagehasid.tpl -->
			<!-- Синхронный скрипт против мерцания темы и сайдбара -->
			<script>
				(function () {
					// =============================================================
					// ТЕМА ОФОРМЛЕНИЯ (светлая / тёмная)
					// 1) Если пользователь ранее выбирал тему — берём её из localStorage.
					// 2) Иначе — если система предпочитает светлую — ставим светлую.
					// 3) Иначе — тёмная (по умолчанию).
					// =============================================================
					var saved = localStorage.getItem('index-mono-theme');
					if (saved === 'light' || saved === 'dark') {
						document.documentElement.setAttribute('data-bs-theme', saved);
						} else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
						document.documentElement.setAttribute('data-bs-theme', 'light');
						} else {
						document.documentElement.setAttribute('data-bs-theme', 'dark');
					}
					
					// =============================================================
					// САЙДБАР: начальное состояние (до отрисовки body)
					// Скрипт выполняется синхронно в <head>, поэтому атрибут
					// data-sidebar-hidden выставляется ДО первого рендера.
					// Это предотвращает «мерцание» сайдбара (когда он сначала
					// раскрыт, а потом схлопывается через JS в футере).
					//
					// Правило:
					//   • ширина окна <= 1351 px  → сайдбар СКРЫТ всегда,
					//     независимо от localStorage;
					//   • ширина окна > 1351 px   → смотрим localStorage:
					//       – 'true'  → пользователь скрыл сайдбар, скрыт;
					//       – 'false' → пользователь раскрыл сайдбар;
					//       – null    → выбор не сделан, сайдбар раскрыт.
					//
					// Порог 1351 должен совпадать со значением константы
					// SIDEBAR_EXPANDED_THRESHOLD в js/sidebar.js.
					// =============================================================
					var gdttSidebarThreshold = 1351;
					if (
					window.innerWidth <= gdttSidebarThreshold
					|| localStorage.getItem('sidebar-hidden') === 'true'
					) {
						document.documentElement.setAttribute('data-sidebar-hidden', '');
					}
				})();
			</script>
			{HEADER_HEAD}
		</head>
		<body data-ext="{PHP.env.ext}">
			<!-- Шапка -->
			<header class="header">
				<div class="header-left">
					<button type="button" class="nav-more-btn" id="hamburgerBtn" title="{PHP.L.Menu}">
						<span class="mega-menu-icon">
							<i class="cotcp-bi-layout-sidebar-inset-icon fs-4"></i>
						</span>
					</button>
					<button type="button"
					class="nav-more-btn"
					title="{PHP.L.cotcp_nav_more_btn}"
					id="navMoreBtn"
					aria-expanded="false"
					aria-controls="megaMenu">
						<span class="mega-menu-icon">
							<i class="cotcp-bi-grid-3x3-icon fs-4"></i>
						</span> 
					</button>
					<a class="logo" href="{PHP.cfg.mainurl}" title="{PHP.cfg.maintitle}">
						<img src="{PHP.R.app-logo}" alt="alt" style="max-height:32px;">
						<span>{PHP.cfg.maintitle}</span>
					</a>
				</div>
				
				<div class="mega-menu" id="megaMenu">
					<div class="mega-menu-inner">
						<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4 g-3 g-lg-4">
							
							<div class="col">
								<div class="mega-menu-title">{PHP.L.Index36_mega_col_tools_title}</div>
								
								<!-- IF {PHP|cot_plugin_active('search')} -->
								<a class="mega-menu-item"
								href="{PHP|cot_url('search')}"
								title="{PHP.L.Index36_item_search_desc}">
									<span class="mega-menu-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_search_title}</strong>
										<small>{PHP.L.Index36_item_search_desc}</small>
									</span>
								</a>
								<!-- ENDIF -->
								
								<!-- IF {PHP|cot_module_active('market')} -->
								<a class="mega-menu-item"
								href="{PHP|cot_url('market')}"
								title="{PHP.L.Index36_item_market_desc}">
									<span class="mega-menu-icon"><i class="fa-solid fa-store"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_market_title}</strong>
										<small>{PHP.L.Index36_item_market_desc}</small>
									</span>
								</a>
								<!-- ENDIF -->
								
								<a class="mega-menu-item" 
								href="{PHP|cot_url('page', 'c=usersblog')}"
								title="{PHP.L.Index36_item_blog_desc}">
									<span class="mega-menu-icon"><i class="fa-solid fa-newspaper"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_blog_title}</strong>
										<small>{PHP.L.Index36_item_blog_desc}</small>
									</span>
								</a>
								
								<!-- IF {PHP|cot_module_active('forums')} -->
								<a class="mega-menu-item<!-- IF {PHP.env.ext} == 'forums' AND {PHP.m} == 'forums' --> active<!-- ENDIF -->"
								href="{PHP|cot_url('forums')}"
								title="{PHP.L.Index36_item_forums_desc}">
									<span class="mega-menu-icon"><i class="fa-solid fa-comments"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_forums_title}</strong>
										<small>{PHP.L.Index36_item_forums_desc}</small>
									</span>
								</a>
								<!-- ENDIF -->
								
							</div>
							<div class="col">
								<div class="mega-menu-title">{PHP.L.Index36_title_buyers} </div>
								<a class="mega-menu-item" href="#">
									<span class="mega-menu-icon"><i class="fa-solid fa-tags"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_discounts_title}</strong>
										<small>{PHP.L.Index36_item_discounts_desc}</small>
									</span>
								</a>
								<a class="mega-menu-item" href="#">
									<span class="mega-menu-icon"><i class="fa-solid fa-truck-fast"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_delivery_title}</strong>
										<small>{PHP.L.Index36_item_delivery_desc}</small>
									</span>
								</a>
								<a class="mega-menu-item" href="#">
									<span class="mega-menu-icon"><i class="fa-solid fa-shield-halved"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_guarantees_title}</strong>
										<small>{PHP.L.Index36_item_guarantees_desc}</small>
									</span>
								</a>
							</div>
							
							<div class="col">
								<div class="mega-menu-title">{PHP.L.Index36_title_company}</div>
								<a class="mega-menu-item" href="#">
									<span class="mega-menu-icon"><i class="fa-solid fa-circle-info"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_about_title}</strong>
										<small>{PHP.L.Index36_item_about_desc}</small>
									</span>
								</a>

								<a class="mega-menu-item" href="#">
									<span class="mega-menu-icon"><i class="fa-solid fa-briefcase"></i></span>
									<span class="mega-menu-text">
										<strong>{PHP.L.Index36_item_partners_title}</strong>
										<small>{PHP.L.Index36_item_partners_desc}</small>
									</span>
								</a>
							</div>
							
							<div class="col">
								<div class="mega-menu-aside">
									<div class="mega-menu-aside-badge">{PHP.L.Index36_aside_badge}</div>
									<h3 class="mega-menu-aside-title">{PHP.L.Index36_aside_title}</h3>
									<p class="mega-menu-aside-text">
										{PHP.L.Index36_aside_text}
									</p>
									<a href="#" class="mega-menu-aside-btn">
										{PHP.L.Index36_aside_btn} <i class="fas fa-arrow-right ms-1"></i>
									</a>
								</div>
							</div>
							
						</div>
					</div>
				</div>
				
				<div class="header-actions">
					<!-- IF {PHP|cot_plugin_active('payordersmarket')} AND {PHP|cot_auth('plug', 'payordersmarket', 'R')} -->
					<a type="button" href="#cartRightOffcanvas" 
					class="position-relative me-lg-2" 
					data-bs-toggle="offcanvas"
					data-bs-target="#cartRightOffcanvas"
					aria-controls="cartRightOffcanvas"
					title="{PHP.L.payordersmarket_header_cart_title}">
						<i class="fa-solid fa-basket-shopping fa-lg"></i>
						<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-counter" style="display:none;">
							0
						</span>
					</a>
					<!-- ENDIF -->
					<!-- BEGIN: I18N_LANG -->
					<div class="dropdown">
						<a class="btn-icon dropdown-toggle" data-bs-toggle="dropdown" style="cursor:pointer;" title="{PHP.i18n_locale}">
							<i class="fa-solid fa-language"></i>
							<small>
								<!-- IF {PHP.i18n_locale} == 'ru' -->RU<!-- ENDIF -->
								<!-- IF {PHP.i18n_locale} == 'en' -->EN<!-- ENDIF -->
								<!-- IF {PHP.i18n_locale} == 'ua' -->UA<!-- ENDIF -->
							</small>
						</a>
						<ul class="dropdown-menu dropdown-menu-end border shadow-sm p-3">
							<!-- BEGIN: I18N_LANG_ROW -->
							<li>
								<a class="dropdown-item" href="{I18N_LANG_ROW_URL}" title="{I18N_LANG_ROW_TITLE}">
									{I18N_LANG_ROW_TITLE}
								</a>
							</li>
							<!-- END: I18N_LANG_ROW -->
						</ul>
					</div>
					<!-- END: I18N_LANG -->
					
					<button class="btn-icon theme-toggle" id="themeToggle" title="Alter">
						<i class="fas fa-moon"></i>
					</button>
					
					<!-- BEGIN: GUEST -->
					<button class="btn-accent" type="button" data-bs-toggle="offcanvas" data-bs-target="#guestOffCanvas" aria-controls="guestOffCanvas" title="{PHP.L.Account}">
						{PHP.L.Login}
					</button>
					<!-- END: GUEST -->
					
					<!-- BEGIN: USER -->
					<!-- IF {PHP|cot_module_active('pm')} -->
					<a class="btn-icon position-relative" href="{PHP|cot_url('pm')}" title="{PHP.L.Private_Messages}">
						<i class="fas fa-envelope"></i>
						<!-- IF {PHP.usr.newpm} > 0 -->
						<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.65rem;">{PHP.usr.newpm}</span>
						<!-- ENDIF -->
					</a>
					<!-- ENDIF -->
					<button class="btn-icon p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#profileRightOffcanvas" aria-controls="profileRightOffcanvas" title="{PHP.L.Account}">
						<!-- IF {PHP|cot_plugin_active('usersavatarment')} -->
						<!-- IF {PHP.usr.id|cot_usersavatarment_src($this, 'avatar', 1)} -->
						<img class="rounded-circle" src="{PHP.usr.id|cot_usersavatarment_src($this, 'avatar', 1)}" alt="{PHP.usr.name}" width="36" height="36" style="object-fit:cover;">
						<!-- ELSE -->
						<img class="rounded-circle" src="{PHP.R.userimg_default_avatar}" alt="{PHP.usr.name}" width="36" height="36" style="object-fit:cover;">
						<!-- ENDIF -->
						<!-- ELSE -->
						<img class="rounded-circle" src="{PHP.R.userimg_default_avatar}" alt="{PHP.usr.name}" width="36" height="36" style="object-fit:cover;">
						<!-- ENDIF -->
					</button>
					<!-- END: USER -->
				</div>
			</header>
			
			<!-- Затемнение фона при открытом мобильном сайдбаре -->
			<div class="sidebar-overlay" id="sidebarOverlay"></div>
			
			<!-- Основной макет: сайдбар + контент -->
			<div class="layout">
				
				<!-- Основной контент -->
				<main class="main-content">
				<!-- END: HEADER -->																												