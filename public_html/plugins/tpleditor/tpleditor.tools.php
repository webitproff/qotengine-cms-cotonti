<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=tools
[END_COT_EXT]
==================== */
// plugins/tpleditor/tpleditor.tools.php
defined('COT_CODE') or die('Wrong URL.');

require_once cot_incfile('tpleditor', 'plug');

cot_block(cot_auth('admin', 'a') || cot_auth('plug', 'tpleditor', 'A'));

$adminTitle  = Cot::$L['tpleditor_title'];
$adminPath[] = [cot_url('admin', ['m' => 'other', 'p' => 'tpleditor']), Cot::$L['tpleditor_title']];

$file = cot_import('file', 'G', 'TXT');

if ($file !== null && $file !== '') {
    $abs = tpleditor_validate_path($file);
    if ($abs === null || !is_readable($abs)) {
        cot_error(Cot::$L['tpleditor_err_path']);
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'tpleditor'], '', true));
    }

    $adminPath[] = [cot_url('admin', ['m' => 'other', 'p' => 'tpleditor', 'file' => $file]), htmlspecialchars(basename($file))];

    $content = file_get_contents($abs);
    if ($content === false) {
        cot_error(Cot::$L['tpleditor_err_read']);
        cot_redirect(cot_url('admin', ['m' => 'other', 'p' => 'tpleditor'], '', true));
    }

    $t = new XTemplate(cot_tplfile('tpleditor.editor', 'plug', true));
    $t->assign([
        'FILE_REL'      => htmlspecialchars($file),
        'FILE_CONTENT'  => htmlspecialchars($content),
        'BACK_URL'      => cot_url('admin', ['m' => 'other', 'p' => 'tpleditor']),
        'X_TOKEN'       => Cot::$sys['xk'],
        'AJAX_URL'      => cot_url('plug', ['r' => 'tpleditor']),
        'AJAX_URL'      => cot_url('plug', ['r' => 'tpleditor']),
/*         'BACKUP_URL'    => cot_url('plug', [
            'r'    => 'tpleditor',
            'a'    => 'download',
            'file' => $file,
            'x'    => Cot::$sys['xk'],
        ]), */
        'BACKUP_URL'    => cot_absoluteUrl('plug', ['r' => 'tpleditor', 'a' => 'download'], '', true)
            . '&file=' . $file . '&x=' . Cot::$sys['xk'],
        'L_BACKUP'      => Cot::$L['tpleditor_backup'],
        'L_SAVE'        => Cot::$L['tpleditor_save'],
        'L_BACK'        => Cot::$L['tpleditor_back'],
        'L_EDITING'     => Cot::$L['tpleditor_editing'],
        'L_SAVED'       => Cot::$L['tpleditor_saved'],
        'L_ERROR'       => Cot::$L['tpleditor_error'],
    ]);
    cot_display_messages($t);
    $t->parse('MAIN');
    $pluginBody = $t->text('MAIN');

} else {
    $files = tpleditor_list_files();

    $t = new XTemplate(cot_tplfile('tpleditor.tools', 'plug', true));
    $t->assign([
        'X_TOKEN' => Cot::$sys['xk'],
        'L_TITLE' => Cot::$L['tpleditor_title'],
        'L_NO_FILES' => Cot::$L['tpleditor_no_files'],
        'L_SIZE'  => Cot::$L['tpleditor_size'],
        'L_MTIME' => Cot::$L['tpleditor_mtime'],
    ]);

    if (empty($files)) {
        $t->parse('MAIN.NO_FILES');
    } else {
        foreach ($files as $f) {
            $t->assign([
                'FILE_REL'   => htmlspecialchars($f['rel']),
                'FILE_SIZE'  => $f['size'],
                'FILE_MTIME' => cot_date('datetime_medium', $f['mtime']),
                //'FILE_URL'   => cot_url('admin', ['m' => 'other', 'p' => 'tpleditor', 'file' => $f['rel']]),
                'FILE_URL'   => cot_absoluteUrl('admin', ['m' => 'other', 'p' => 'tpleditor'], '', true)
                    . '&file=' . $f['rel'],
                'FILE_LABEL' => htmlspecialchars($f['label']),
            ]);
            $t->parse('MAIN.FILE_ROW');
        }
    }

    cot_display_messages($t);
    $t->parse('MAIN');
    $pluginBody = $t->text('MAIN');
}
