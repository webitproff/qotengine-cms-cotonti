<?php
/* ====================
[BEGIN_COT_EXT]
Hooks=ajax
[END_COT_EXT]
==================== */
// plugins/tpleditor/tpleditor.ajax.php
defined('COT_CODE') or die('Wrong URL.');

ini_set('display_errors', '0');
error_reporting(0);
ob_start();

$response = ['success' => false, 'message' => 'Unknown error'];

try {
    require_once cot_incfile('tpleditor', 'plug');
    require_once cot_langfile('tpleditor', 'plug');

    if (!cot_auth('admin', 'a') && !cot_auth('plug', 'tpleditor', 'A')) {
        ob_end_clean();
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Forbidden']);
        exit;
    }

    /* FIX START: action и file читаются и из GET — download приходит GET-ссылкой, не POST. */
    $action     = isset($_POST['a'])    ? (string) $_POST['a']
                : (isset($_GET['a'])    ? (string) $_GET['a']    : '');
    $file       = isset($_POST['file']) ? trim((string) $_POST['file'])
                : (isset($_GET['file']) ? trim((string) $_GET['file']) : '');
    $hasContent = array_key_exists('content', $_POST);
    $content    = $hasContent ? (string) $_POST['content'] : '';
    /* FIX END */

    /* FIX START: для download (GET) проверяем cot_check_xg(), для save/read (POST) — cot_check_xp().
       Раньше cot_check_xp() вызывался всегда — GET-запрос на download падал с «Invalid CSRF token». */
    if ($action === 'download') {
        if (!cot_check_xg(false)) {
            ob_end_clean();
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            exit;
        }
    } else {
        if (!cot_check_xp()) {
            ob_end_clean();
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            exit;
        }
    }
    /* FIX END */

    /* FIX START: download — GET без content, не требуем $hasContent. */
    if ($file === '' || ($action !== 'download' && !$hasContent)) {
    /* FIX END */
        ob_end_clean();
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Invalid file']);
        exit;
    }

    $abs = tpleditor_validate_path($file);
    if ($abs === null) {
        ob_end_clean();
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Invalid path']);
        exit;
    }

    if ($action === 'download') {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!is_readable($abs)) {
            http_response_code(404);
            exit;
        }
        /* FIX START: nosniff — браузер не пытается отрисовать ответ как JSON/HTML в текущей вкладке. */
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($abs) . '"');
        header('Content-Length: ' . filesize($abs));
        header('X-Content-Type-Options: nosniff');
        readfile($abs);
        exit;
        /* FIX END */

    } elseif ($action === 'read') {
        if (!is_readable($abs)) {
            throw new RuntimeException('File not readable');
        }
        $response = ['success' => true, 'content' => file_get_contents($abs)];

    } elseif ($action === 'save') {
        if (!is_writable($abs)) {
            throw new RuntimeException('File not writable');
        }

        $original = file_get_contents($abs);
        if (
            $original !== false
            && preg_match('/<!--\s*BEGIN\s*:/i', $original)
            && !preg_match('/<!--\s*BEGIN\s*:/i', $content)
        ) {
            throw new RuntimeException('Content rejected: template markers missing');
        }

        $backup = $abs . '.bak.' . date('YmdHis');
        @copy($abs, $backup);

        $bytes = file_put_contents($abs, $content);
        if ($bytes === false) {
            @copy($backup, $abs);
            throw new RuntimeException('Failed to write file');
        }

        if (!empty(Cot::$cache)) {
            try { Cot::$cache->clear(); } catch (Throwable $e) { /* ignore */ }
        }

        $response = [
            'success' => true,
            'message' => Cot::$L['tpleditor_saved'] ?? 'Saved',
            'bytes'   => $bytes,
            'backup'  => basename($backup),
        ];

    } else {
        throw new RuntimeException('Unknown action');
    }

} catch (Throwable $e) {
    $response = ['success' => false, 'message' => $e->getMessage()];
}

ob_end_clean();
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response);
exit;