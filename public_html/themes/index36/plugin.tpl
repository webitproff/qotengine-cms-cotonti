<!--
/********************************************************************************
 * File: plugin.tpl
 * Extension: core
 * Description: HTML template for plugin body.
 * Compatibility: CMF/CMS Cotonti v.1.0.0.[](https://github.com/Cotonti/Cotonti)
 * Dependencies: 
 * 		 Bootstrap 5.3.+[](https://getbootstrap.com/); 
 * 		 Font Awesome Free 7.3[](https://fontawesome.com/)
 * Theme: Index36  
 * Version=2.1.1 
 * Created: 01 Feb 2026 
 * Updated: 17 Nov 2026  
 * Copyright (c) 2026 webitproff | https://github.com/webitproff
 * Source: https://github.com/webitproff/index36-cotonti-theme
 * Demo : https://freelance-script.abuyfile.com 
 * Help and support: https://abuyfile.com/ru/forums/cotonti/original/skins/index36
 * License: BSD (Free distribution with saving Copyright (c) 2026 webitproff)  
 ********************************************************************************/
-->

<!-- BEGIN: MAIN -->
<!-- IF {BREADCRUMBS} -->
<div class="border-bottom py-3 px-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb d-flex mb-0 align-items-center">
            <i class="fa-solid fa-puzzle-piece me-3 fs-4"></i>
            {BREADCRUMBS}
		</ol>
	</nav>
</div>
<!-- ENDIF -->

<!-- IF {TITLE} -->
<div class="container-fluid px-3 py-5">
	<h1>{TITLE}</h1>
	<!-- IF {SUBTITLE} -->
	<p>{SUBTITLE}</p>
	<!-- ENDIF -->	
</div>
<!-- ENDIF -->

<div class="container-fluid px-3 pt-3 pb-5">
	{BODY}
</div>
<!-- END: MAIN -->