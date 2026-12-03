<!-- plugins/tpleditor/tpl/tpleditor.editor.tpl -->

<!-- BEGIN: MAIN -->
<h1>{L_EDITING}: <code>{FILE_REL}</code></h1>

{FILE "{PHP.cfg.themes_dir}/admin/{PHP.cfg.admintheme}/warnings.tpl"}

<div class="d-flex gap-2 align-items-center my-3">
    <a href="{BACK_URL}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> {L_BACK}
    </a>
    <button type="button" id="tpleditor-save" class="btn btn-danger">
        <i class="fa-solid fa-floppy-disk"></i> {L_SAVE}
    </button>

    <a href="{BACKUP_URL}" class="btn btn-outline-success" target="_blank" rel="noopener">
        <i class="fa-solid fa-download"></i> {L_BACKUP}
    </a>
    <span id="tpleditor-status" class="text-muted ms-2"></span>
</div>

<textarea id="tpleditor-source" style="display:none;">{FILE_CONTENT}</textarea>
<div id="tpleditor-cm"></div>

<div id="tpleditor-meta"
     data-file="{FILE_REL}"
     data-x="{X_TOKEN}"
     data-ajax-url="{AJAX_URL}"
     data-msg-saved="{L_SAVED}"
     data-msg-error="{L_ERROR}"></div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/lib/codemirror.min.css">
<style>
    #tpleditor-cm .CodeMirror {
        border: 1px solid #ccc;
        height: calc(100vh - 260px);
        min-height: 400px;
        font-size: 14px;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/lib/codemirror.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/mode/xml/xml.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/mode/javascript/javascript.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/mode/css/css.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/mode/htmlmixed/htmlmixed.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/addon/edit/matchbrackets.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/codemirror@5.65.16/addon/edit/closebrackets.min.js"></script>
<script>
(function () {
    var meta       = document.getElementById('tpleditor-meta');
    var file       = meta.dataset.file;
    var xToken     = meta.dataset.x;
    var ajaxUrl    = meta.dataset.ajaxUrl;
    var msgSaved   = meta.dataset.msgSaved;
    var msgError   = meta.dataset.msgError;
    var statusEl   = document.getElementById('tpleditor-status');
    var saveBtn    = document.getElementById('tpleditor-save');

    var editor = CodeMirror.fromTextArea(document.getElementById('tpleditor-source'), {
        mode: 'htmlmixed',
        lineNumbers: true,
        lineWrapping: true,
        matchBrackets: true,
        autoCloseBrackets: true,
        indentUnit: 4,
        tabSize: 4,
        extraKeys: {
            'Ctrl-S': function () { save(); return false; },
            'Cmd-S': function () { save(); return false; },
            'Tab': function (cm) { cm.indentSelection('add'); },
            'Shift-Tab': function (cm) { cm.indentSelection('subtract'); }
        }
    });

    function save() {
        statusEl.textContent = '...';
        statusEl.className = 'text-muted ms-2';
        saveBtn.disabled = true;

        var body = new URLSearchParams();
        body.set('x', xToken);
        body.set('a', 'save');
        body.set('file', file);
        body.set('content', editor.getValue());

        fetch(ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            saveBtn.disabled = false;
            if (data.success) {
                statusEl.textContent = (msgSaved || 'Saved') + ' (' + data.bytes + ' B)';
                statusEl.className = 'text-success ms-2';
            } else {
                statusEl.textContent = (msgError || 'Error') + ': ' + (data.message || '?');
                statusEl.className = 'text-danger ms-2';
            }
        })
        .catch(function (err) {
            saveBtn.disabled = false;
            statusEl.textContent = (msgError || 'Error') + ': ' + err.message;
            statusEl.className = 'text-danger ms-2';
            console.error(err);
        });
    }

    saveBtn.addEventListener('click', save);
})();
</script>
<!-- END: MAIN -->