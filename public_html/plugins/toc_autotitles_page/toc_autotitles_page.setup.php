<?php
/* ====================
[BEGIN_COT_EXT]
Code=toc_autotitles_page
Name=TOC AutoTitles Page
Description=Modern table of contents: scroll-spy, smooth scroll, reading progress, collapsible sections, sticky sidebar, dark mode. Own template, own CSS, own JS.
Version=1.0.0
Date=2026-10-04
Author=webitproff
Copyright=(c) webitproff 2026 https://github.com/webitproff/toc_autotitles_page-cotonti
Notes=BSD License
Auth_guests=R
Lock_guests=12345A
Auth_members=RW
Lock_members=
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
toc_elements=01:string::h2,h3,h4:Heading elements, comma separated
toc_position=03:select:top,sidebar,both:top:TOC position
toc_numbering=05:radio::1:Hierarchical numbering
toc_smooth_scroll=07:radio::1:Smooth scrolling
toc_scroll_offset=09:string::80:Scroll offset in pixels (sticky header height)
toc_sticky=11:radio::1:Sticky sidebar
toc_collapsible=13:radio::1:Collapsible sections
toc_collapsed_default=15:radio::0:Collapsed by default
toc_show_progress=17:radio::1:Reading progress bar
toc_show_scrolltop=19:radio::1:Scroll to top button
toc_dark_mode=21:radio::1:Dark mode support
toc_max_depth=23:select:2,3,4,5:3:Maximum depth
toc_exclude_headings=25:string:::Heading IDs to exclude (comma separated)
[END_COT_EXT_CONFIG]
==================== */

defined('COT_CODE') or die('Wrong URL');
// plugins/toc_autotitles_page/toc_autotitles_page.setup.php

/* 
plugins/toc_autotitles_page/
├── toc_autotitles_page.setup.php
├── toc_autotitles_page.page.tags.php
├── toc_autotitles_page.rc.php
├── inc/toc_autotitles_page.functions.php
├── tpl/toc_autotitles_page.tpl
├── css/toc_autotitles_page.css
├── js/toc_autotitles_page.js
└── lang/
    ├── toc_autotitles_page.ru.lang.php
    └── toc_autotitles_page.en.lang.php
 */