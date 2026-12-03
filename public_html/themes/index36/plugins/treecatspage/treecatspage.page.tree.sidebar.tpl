<!--
/********************************************************************************
 * File: treecatspage.page.tree.sidebar.tpl
 * Extension: plugin 'treecatspage'
 * Description: HTML template for treecatspage plugin. https://github.com/webitproff/cot-treecatspage
 * Compatibility: CMF/CMS Cotonti v.1.0.0.[](https://github.com/Cotonti/Cotonti)
 * Dependencies: 
 * 		 Bootstrap 5.3.+[](https://getbootstrap.com/); 
 * 		 Font Awesome Free 7.3[](https://fontawesome.com/)
 * Theme: Index36  
 * Version=2.2.1 
 * Created: 01 Feb 2026 
 * Updated: 09 Oct 2026  
 * Copyright (c) 2026 webitproff | https://github.com/webitproff
 * Source: https://github.com/webitproff/index36-cotonti-theme
 * Demo : https://freelance-script.abuyfile.com/ 
 * Help and support: https://abuyfile.com/ru/forums/cotonti/original/skins/index36
 * License: BSD (Free distribution with saving Copyright (c) 2026 webitproff)  
 ********************************************************************************/
-->
<!-- BEGIN: MAIN -->
<ul class="nav flex-column treecatspage-tree">
				<!-- IF {PHP.usr.maingrp} == 5 -->

	<!-- IF {LEVEL} == 0 -->
	<li class="nav-item">
		<div class="d-flex align-items-center px-3 my-2" title="{PHP.L.All}">
			<i class="fa-solid fa-book-open me-2"></i>
			<span>{PHP.L.Pages} {PHP.L.All}</span>
			<span class="ms-auto">({TOTAL_COUNT})</span>
		</div>
	</li>
	<!-- ENDIF -->
				<!-- ENDIF -->
	<!-- BEGIN: CATS -->
		<li class="nav-item" data-id="{ROW_ID}">
		<!-- IF {ROW_SUBCAT} -->
		<div class="d-flex align-items-center">
			<a href="{ROW_HREF}" class="nav-link flex-grow-1 d-flex align-items-center text-decoration-none text-reset<!-- IF {ROW_SELECTED} --> active<!-- ENDIF -->">
				<span>{ROW_TITLE}</span>
				<span class="ms-auto">({ROW_COUNT})</span>
			</a>

			<!-- Кнопка-шеврон: семантический <button type="button">, не <a>.
			     Цвета — из .btn-link (header.last.css), наследуются от темы. -->
			<button type="button"
			        class="toggle-subcats btn btn-link px-2 py-0"
			        data-bs-toggle="collapse"
			        data-bs-target="#collapse-{ROW_ID}"
			        aria-expanded="false"
			        aria-controls="collapse-{ROW_ID}"
			        aria-label="{ROW_TITLE}">
				<i class="fa fa-angle-down" aria-hidden="true"></i>
			</button>
		</div>

		<div class="collapse" id="collapse-{ROW_ID}">
			{ROW_SUBCAT}
		</div>
		<!-- ELSE -->
		<a href="{ROW_HREF}" class="nav-link d-flex align-items-center<!-- IF {ROW_SELECTED} --> active<!-- ENDIF -->">
			<span>{ROW_TITLE}</span>
			<span class="ms-auto">({ROW_COUNT})</span>
		</a>
		<!-- ENDIF -->
	</li>
	<!-- END: CATS -->
	
</ul>
<style>
/* ============================================
   Дерево treecatspage (страницы) в сайдбаре.
   Вертикальная линия слева от вложенных подкатегорий —
   аналог .market-tree .market-tree в marketTreeStyles.css.
   ============================================ */
.treecatspage-tree .treecatspage-tree {
  border-left: 1px solid var(--border-color, #dee2e6);
  padding-left: 0.75rem;
  margin-left: 0.25rem;
}
</style>
<!-- END: MAIN -->