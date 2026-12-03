<!-- plugins/toc_autotitles_page/tpl/toc_autotitles_page.tpl -->
<!-- BEGIN: MAIN -->
<nav class="{TOC_WRAPPER_CLASS}" aria-label="{TOC_TITLE}">
    {TOC_PROGRESS}
    <div class="toc-header">
        <span class="toc-title">{TOC_TITLE}</span>
        <button type="button" class="toc-collapse-btn" aria-label="Toggle TOC" aria-expanded="{TOC_EXPANDED}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </button>
    </div>
    <div class="toc-body">
        <ol class="toc-list">
            <!-- BEGIN: TOC_ITEM -->
            <li class="toc-item toc-level-{ITEM_LEVEL}"
                data-level="{ITEM_LEVEL}"
                data-parent="{ITEM_PARENT}"
                data-anchor="{ITEM_ANCHOR}">
                <a href="#{ITEM_ANCHOR}" class="toc-link">
                    {ITEM_NUMBER_HTML}<span class="toc-text">{ITEM_TITLE}</span>
                </a>
                <!-- IF {ITEM_HAS_CHILDREN} -->
                <button type="button" class="toc-toggle" aria-expanded="true" aria-label="Toggle subsection"></button>
                <!-- ENDIF -->
            </li>
            <!-- END: TOC_ITEM -->
        </ol>
    </div>
    {TOC_SCROLL_TOP}
</nav>
<!-- END: MAIN -->