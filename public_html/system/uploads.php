<?php
/**
 * File Upload Helpers
 * Файл: system/uploads.php
 *
 * @package   API - Uploads
 * @copyright (c) Cotonti Team
 * @license   https://github.com/Cotonti/Cotonti/blob/master/License.txt
 *
 * Requires PHP 8.3+.
 */

defined('COT_CODE') or die('Wrong URL');

/**
 * Проверяет загруженный файл на соответствие разрешённому типу.
 *
 * Для изображений (gif, png, jpg/jpeg, webp, avif, bmp) проверка идёт через
 * getimagesize() и сравнение MIME-типа. Для остальных расширений используется
 * таблица сигнатур из datas/mimetype.php: смещение и длина валидируются,
 * сравнение выполняется строго через ===. Записи с флагом disabled
 * (элемент [5]) пропускаются.
 *
 * Если расширение неизвестно, поведение зависит от pfsnomimepass:
 *  - true  — файл пропускается;
 *  - false — файл блокируется с записью в лог.
 *
 * @param string $path Полный путь к загруженному файлу.
 * @param string $name Исходное имя файла (для логов).
 * @param string $ext  Расширение файла без точки.
 *
 * @return bool true, если файл прошёл проверку; false — если не прошёл.
 */
function cot_file_check(string $path, string $name, string $ext): bool
{
    if (!Cot::$cfg['pfs']['pfsfilecheck']) {
        return true;
    }

    $ext = strtolower($ext);

    require __DIR__ . '/../datas/mimetype.php';

    $fcheck = false;

    $expectedImg = match ($ext) {
        'gif'         => ['image/gif'],
        'png'         => ['image/png'],
        'jpg', 'jpeg' => ['image/jpeg'],
        'webp'        => ['image/webp'],
        'avif'        => ['image/avif'],
        'bmp'         => ['image/bmp', 'image/x-ms-bmp'],
        default       => null,
    };

    if ($expectedImg !== null) {
        $imgSize = @getimagesize($path);

        $fcheck = is_array($imgSize)
            && isset($imgSize['mime'])
            && in_array($imgSize['mime'], $expectedImg, true);
    } elseif (!empty($mime_type[$ext]) && is_array($mime_type[$ext])) {
        foreach ($mime_type[$ext] as $mime) {
            if (!is_array($mime) || count($mime) < 5) {
                continue;
            }

            if (!empty($mime[5])) {
                continue;
            }

            $offset = max(0, (int) $mime[3]);
            $length = (int) $mime[4];

            if ($length <= 0) {
                continue;
            }

            $content = @file_get_contents($path, false, null, $offset, $length);

            if ($content === false) {
                continue;
            }

            $signature = (string) $mime[1];

            if (!empty($mime[2])) {
                $content   = bin2hex($content);
                $signature = strtolower($signature);
            }

            if ($content === $signature) {
                $fcheck = true;
                break;
            }
        }
    } else {
        $fcheck = (bool) Cot::$cfg['pfs']['pfsnomimepass'];

        if (!$fcheck) {
            cot_log(
                sprintf(Cot::$L['pfs_filechecknomime'], $ext, $name),
                'sec',
                'file_upload',
                'error'
            );
        }
    }

    if (!$fcheck) {
        cot_log(
            sprintf(Cot::$L['pfs_filecheckfail'], $ext, $name),
            'sec',
            'file_upload',
            'error'
        );
    }

    return $fcheck;
}

/**
 * Возвращает максимальный размер загружаемого файла в KiB.
 *
 * Значение вычисляется как минимум из upload_max_filesize, post_max_size
 * и memory_limit. Пустые и нулевые значения игнорируются. Если не удалось
 * получить ни одного положительного значения, возвращается 0.
 *
 * @return int Максимальный размер файла в KiB или 0, если лимиты не заданы.
 */
function cot_get_uploadmax(): int
{
    static $par_a = ['upload_max_filesize', 'post_max_size', 'memory_limit'];
    static $opt_a = ['G' => 1073741824, 'M' => 1048576, 'K' => 1024];

    $val_a = [];

    foreach ($par_a as $par) {
        $val = trim((string) ini_get($par));

        if ($val === '') {
            continue;
        }

        $last  = strtoupper($val[strlen($val) - 1]);
        $bytes = isset($opt_a[$last])
            ? (int) $val * $opt_a[$last]
            : (int) $val;

        if ($bytes > 0) {
            $val_a[] = $bytes;
        }
    }

    if ($val_a === []) {
        return 0;
    }

    return (int) floor(min($val_a) / 1024);
}

/**
 * Очищает базовое имя файла и приводит его к латинице.
 *
 * Сначала имя очищается от небезопасных символов, затем схлопываются
 * последовательности "..". Пробелы при необходимости заменяются на "_".
 * Расширение очищается до [a-zA-Z0-9]. Если после очистки имя пустое,
 * используется cot_unique(). Если расширение пустое, завершающая точка
 * не добавляется.
 *
 * @param string $basename   Исходное базовое имя файла.
 * @param bool   $underscore Заменять ли пробелы на подчёркивания.
 * @param string $postfix    Необязательный постфикс перед расширением.
 *
 * @return string Безопасное имя файла.
 */
function cot_safename(string $basename, bool $underscore = true, string $postfix = ''): string
{
    global $lang, $cot_translit;

    if (!$cot_translit && $lang !== 'en' && file_exists(cot_langfile('translit', 'core'))) {
        require_once cot_langfile('translit', 'core');
    }

    $dotPos = mb_strrpos($basename, '.');

    if ($dotPos === false) {
        $fname = $basename;
        $ext   = '';
    } else {
        $fname = mb_substr($basename, 0, $dotPos);
        $ext   = mb_substr($basename, $dotPos + 1);
    }

    if ($lang !== 'en' && is_array($cot_translit)) {
        $fname = cot_translit_encode($fname);
    }

    if ($underscore) {
        $fname = str_replace(' ', '_', $fname);
    }

    $fname = preg_replace('#[^a-zA-Z0-9\-_. ]#', '', $fname) ?? '';
    $fname = str_replace('..', '.', $fname);

    $ext = preg_replace('#[^a-zA-Z0-9]#', '', $ext) ?? '';

    if ($fname === '') {
        $fname = cot_unique();
    }

    if ($ext === '') {
        return $fname . $postfix;
    }

    return $fname . $postfix . '.' . mb_strtolower($ext);
}