<?php
	
// plugins/toc_autotitles_page/lang/toc_autotitles_page.en.lang.php	
defined('COT_CODE') or die('Wrong URL.');


// ========================
// ИНФОРМАЦИЯ О ПЛАГИНЕ (АДМИНКА)
// ========================
$L['info_name']  = 'TOC AutoTitles Page';
$L['info_desc']  = 'Modern table of contents: scroll-spy, smooth scroll, reading progress, collapsible sections, sticky sidebar, dark mode. Own template, own CSS, own JS.';
$L['info_notes'] = '<a target="_blank" href="https://github.com/webitproff/toc_autotitles_page-cotonti"><strong>Source on GitHub</strong></a>';

// ========================
// TITLES AND DESCRIPTIONS (same values, pulled by other keys)
// ========================
$L['toc_autotitles_page_title'] = $L['info_name'];
$L['toc_autotitles_page_desc']  = $L['info_desc'];
$L['toc_autotitles_page_name']  = $L['info_name'];
$L['toc_autotitles_page_subtitle'] = 'Modern table of contents with AutoTitles Page';

// ========================
// Plugin config
// ========================
$L['cfg_toc_elements']                 = 'Heading elements';
$L['cfg_toc_elements_hint']            = 'Comma separated, e.g. h2,h3,h4';
$L['cfg_toc_position']                 = 'TOC position';
$L['cfg_toc_position_hint']            = 'Top, sidebar or both';
$L['cfg_toc_position_params']          = ['Top', 'Sidebar', 'Both'];
$L['cfg_toc_numbering']                = 'Hierarchical numbering';
$L['cfg_toc_numbering_hint']           = '1, 1.1, 1.1.1 style';
$L['cfg_toc_smooth_scroll']            = 'Smooth scrolling';
$L['cfg_toc_smooth_scroll_hint']       = 'Animate on link click';
$L['cfg_toc_scroll_offset']            = 'Scroll offset (px)';
$L['cfg_toc_scroll_offset_hint']       = 'Sticky header height';
$L['cfg_toc_sticky']                   = 'Sticky sidebar TOC';
$L['cfg_toc_sticky_hint']              = 'Remains visible while scrolling';
$L['cfg_toc_collapsible']              = 'Collapsible sections';
$L['cfg_toc_collapsible_hint']         = 'Allow collapsing subsections';
$L['cfg_toc_collapsed_default']        = 'Collapsed by default';
$L['cfg_toc_collapsed_default_hint']   = 'TOC starts collapsed';
$L['cfg_toc_show_progress']            = 'Reading progress bar';
$L['cfg_toc_show_progress_hint']       = 'Show reading progress';
$L['cfg_toc_show_scrolltop']           = 'Scroll to top button';
$L['cfg_toc_show_scrolltop_hint']      = 'Floating back-to-top button';
$L['cfg_toc_dark_mode']                = 'Dark mode support';
$L['cfg_toc_dark_mode_hint']           = 'Auto-detect dark theme';
$L['cfg_toc_max_depth']                = 'Maximum depth';
$L['cfg_toc_max_depth_hint']           = 'Maximum nesting level';
$L['cfg_toc_max_depth_params']         = ['2', '3', '4', '5'];
$L['cfg_toc_exclude_headings']         = 'Exclude heading IDs';
$L['cfg_toc_exclude_headings_hint']    = 'Comma separated IDs';

$L['toc_autotitles_page_contens_title']      = 'Contents';
$L['toc_autotitles_page_scroll_top'] = 'Back to top';