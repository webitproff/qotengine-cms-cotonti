
<!-- plugins/tpleditor/tpl/tpleditor.tools.tpl -->

<!-- BEGIN: MAIN -->
<h1><i class="fa-solid fa-file-code"></i> {L_TITLE}</h1>

{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}



<div class="list-group mt-3">
    <!-- BEGIN: FILE_ROW -->
    <a href="{FILE_URL}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
        <span><i class="fa-regular fa-file-code"></i> <code>{FILE_REL}</code>
            <span class="badge bg-secondary ms-2">{FILE_LABEL}</span></span>
        <small class="text-muted">{FILE_SIZE} B · {FILE_MTIME}</small>
    </a>
    <!-- END: FILE_ROW -->
</div>

<!-- BEGIN: NO_FILES -->
<div class="alert alert-info mt-3">{L_NO_FILES}</div>
<!-- END: NO_FILES -->
<!-- END: MAIN -->