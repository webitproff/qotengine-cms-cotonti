<?php
defined('COT_CODE') or die('Wrong URL.');
// файл plugins/tpleditor/inc/tpleditor.functions.php
/**
 * Проверяет, разрешено ли редактирование данной категории шаблонов.
 */
function tpleditor_flag(string $name, string $default = '1'): bool
{
    $val = Cot::$cfg['plugin']['tpleditor'][$name] ?? $default;
    return $val === '1';
}

/**
 * Список корневых директорий для обхода (относительно baseDir) => метка.
 * Для плагинов/модулей обходим только подпапку tpl/ каждого расширения.
 *
 * @return array<int, array{path:string,label:string,group:string}>
 */
function tpleditor_roots(): array
{
    $cfg  = Cot::$cfg;
    $base = Cot::$sys['baseDir'];
    $roots = [];

    if (tpleditor_flag('edit_themes')) {
        $dir = rtrim($cfg['themes_dir'], '/') . '/' . Cot::$usr['theme'];
        $roots[] = ['path' => $dir, 'label' => 'Theme: ' . Cot::$usr['theme'], 'group' => 'theme'];
    }
    if (tpleditor_flag('edit_admin') && !empty($cfg['admintheme'])) {
        $dir = rtrim($cfg['themes_dir'], '/') . '/admin/' . $cfg['admintheme'];
        $roots[] = ['path' => $dir, 'label' => 'Admin theme: ' . $cfg['admintheme'], 'group' => 'admin'];
    }
    if (tpleditor_flag('edit_plugins')) {
        $pluginsAbs = $base . '/' . rtrim($cfg['plugins_dir'], '/');
        if (is_dir($pluginsAbs)) {
            foreach (scandir($pluginsAbs) as $code) {
                if ($code === '.' || $code === '..' || $code === '') continue;
                $tplDir = $pluginsAbs . '/' . $code . '/tpl';
                if (is_dir($tplDir)) {
                    $roots[] = [
                        'path'  => rtrim($cfg['plugins_dir'], '/') . '/' . $code . '/tpl',
                        'label' => 'Plugin: ' . $code,
                        'group' => 'plugin_' . $code,
                    ];
                }
            }
        }
    }
    if (tpleditor_flag('edit_modules')) {
        $modulesAbs = $base . '/' . rtrim($cfg['modules_dir'], '/');
        if (is_dir($modulesAbs)) {
            foreach (scandir($modulesAbs) as $code) {
                if ($code === '.' || $code === '..' || $code === '') continue;
                $tplDir = $modulesAbs . '/' . $code . '/tpl';
                if (is_dir($tplDir)) {
                    $roots[] = [
                        'path'  => rtrim($cfg['modules_dir'], '/') . '/' . $code . '/tpl',
                        'label' => 'Module: ' . $code,
                        'group' => 'module_' . $code,
                    ];
                }
            }
        }
    }
    $roots[] = ['path' => rtrim($cfg['system_dir'], '/') . '/admin/tpl', 'label' => 'Core admin', 'group' => 'core'];

    return $roots;
}

/**
 * Валидация относительного пути к .tpl. Возвращает абсолютный путь или null.
 */
function tpleditor_validate_path(string $relPath): ?string
{
    $relPath = str_replace('\\', '/', trim($relPath));
    $relPath = ltrim($relPath, '/');

    if ($relPath === '' || !preg_match('`\.tpl$`i', $relPath)) {
        return null;
    }
    if (strpos($relPath, "\0") !== false) {
        return null;
    }
    foreach (explode('/', $relPath) as $seg) {
        if ($seg === '' || $seg === '.' || $seg === '..') {
            return null;
        }
    }

    // Должен попадать в один из разрешённых корней.
    $matchRoot = null;
    foreach (tpleditor_roots() as $root) {
        $prefix = rtrim($root['path'], '/') . '/';
        if (strpos($relPath, $prefix) === 0) {
            $matchRoot = $root['path'];
            break;
        }
    }
    if ($matchRoot === null) {
        return null;
    }

    $base = Cot::$sys['baseDir'];
    $real = realpath($base . '/' . $relPath);
    if ($real === false || !is_file($real)) {
        return null;
    }
    if (!preg_match('`\.tpl$`i', $real)) {
        return null;
    }
    // Защита от симлинк-побега
    $realBase = realpath($base);
    if ($realBase === false || strpos($real, $realBase . '/') !== 0) {
        return null;
    }
    $realRoot = realpath($base . '/' . $matchRoot);
    if ($realRoot === false || strpos($real, $realRoot . '/') !== 0) {
        return null;
    }

    return $real;
}

/**
 * Плоский список всех .tpl в разрешённых директориях.
 *
 * @return array<int, array{rel:string,size:int,mtime:int,label:string}>
 */
function tpleditor_list_files(): array
{
    $base = Cot::$sys['baseDir'];
    $out  = [];

    foreach (tpleditor_roots() as $root) {
        $abs = $base . '/' . ltrim($root['path'], '/');
        if (!is_dir($abs)) {
            continue;
        }
        try {
            $it = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($abs, FilesystemIterator::SKIP_DOTS),
                RecursiveIteratorIterator::LEAVES_ONLY
            );
        } catch (Throwable $e) {
            continue;
        }
        foreach ($it as $f) {
            if (!$f->isFile()) continue;
            if (!preg_match('`\.tpl$`i', $f->getFilename())) continue;
            $real = $f->getRealPath();
            if ($real === false) continue;
            $out[] = [
                'rel'   => ltrim(str_replace('\\', '/', substr($real, strlen($base))), '/'),
                'size'  => (int) $f->getSize(),
                'mtime' => (int) $f->getMTime(),
                'label' => $root['label'],
            ];
        }
    }

    usort($out, static fn($a, $b) => strcasecmp($a['rel'], $b['rel']));

    return $out;
}