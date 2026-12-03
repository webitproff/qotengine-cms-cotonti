<?php
/**
 * PFS EXTENSIONS
 * файл datas/extensions.php
 *
 * @package   Cotonti
 * @copyright (c) Cotonti Team
 * @license   https://github.com/Cotonti/Cotonti/blob/master/License.txt
 *
 * Список расширений, доступных для загрузки через модуль PFS.
 *
 * ── Формат записи ────────────────────────────────────────────────────────────
 *
 *   $cot_extensions[] = [
 *       'ext',       // [0] расширение файла (нижний регистр, без точки)
 *       'category',  // [1] категория для группировки в UI
 *       'icon',      // [2] имя иконки в скине PFS
 *   ];
 *
 *   Реально в каждой записи ровно 3 элемента.
 *
 * ── Связь с mimetype.php ─────────────────────────────────────────────────────
 *
 *   Этот файл — только UI-список. Разрешение на загрузку определяет
 *   cot_file_check() в system/uploads.php по таблице datas/mimetype.php.
 *
 *   Правило синхронизации:
 *     - ключ $mime_type['ext'] активен (флаг [5] = '0') — расширение
 *       должно быть в $cot_extensions;
 *     - ключ $mime_type['ext'] отсутствует или все записи с флагом
 *       [5] = '1' — расширения быть НЕ ДОЛЖНО;
 *     - изображения (bmp, gif, jpeg, jpg, png, webp, avif) проверяются
 *       отдельно через getimagesize() и записей в mimetype.php не требуют;
 *     - txt сигнатуры не имеет — поведение зависит от pfsnomimepass.
 *
 *   При изменении одной таблицы — синхронизировать вторую.
 */

/*  =========== Включенные, разрешенные типы файлов ==============  */
// ── Архивы (активны в mimetype.php) ─────────────────────────────────────────
$cot_extensions[] = ['rar',    'Archive', 'rar'];
$cot_extensions[] = ['zip',    'Archive', 'zip'];
$cot_extensions[] = ['gz',     'Archive', 'rar'];
$cot_extensions[] = ['tar.gz', 'Archive', 'rar'];

// ── Изображения (проверяются через getimagesize()) ──────────────────────────
$cot_extensions[] = ['bmp',  'Picture', 'bmp'];
$cot_extensions[] = ['gif',  'Picture', 'gif'];
$cot_extensions[] = ['jpeg', 'Picture', 'jpg'];
$cot_extensions[] = ['jpg',  'Picture', 'jpg'];
$cot_extensions[] = ['png',  'Picture', 'png'];
$cot_extensions[] = ['webp', 'Picture', 'png'];
$cot_extensions[] = ['avif', 'Picture', 'png'];

// ── Текст (сигнатуры нет, решает pfsnomimepass) ─────────────────────────────
$cot_extensions[] = ['txt', 'Text', 'txt'];



// ── Всё остальное запрещено (в mimetype.php все записи с флагом [5] = '1') ──
// Чтобы включить формат — включить сигнатуру в datas/mimetype.php
// (поставить последний элемент записи в '0') и добавить строку сюда.
//
// Примеры для реальных форматов:
//
// ── Документы ───────────────────────────────────────────────────────────────
// PDF (сигнатура в mimetype.php: '%PDF-' или '25504446'):
//   $cot_extensions[] = ['pdf', 'Adobe document', 'pdf'];
//
// RTF (сигнатура: '{\rtf'):
//   $cot_extensions[] = ['rtf', 'Document', 'txt'];
//
// ── Microsoft Office ────────────────────────────────────────────────────────
// .doc / .xls / .ppt (старые, OLE2 Compound Document, сигнатура 'D0CF11E0A1B11AE1'):
//   $cot_extensions[] = ['doc', 'Document', 'txt'];
//   $cot_extensions[] = ['xls', 'Document', 'txt'];
//   $cot_extensions[] = ['ppt', 'Document', 'txt'];
//
// .docx / .xlsx / .pptx (Office Open XML, по сути zip, сигнатура '504B0304'):
//   $cot_extensions[] = ['docx', 'Document', 'txt'];
//   $cot_extensions[] = ['xlsx', 'Document', 'txt'];
//   $cot_extensions[] = ['pptx', 'Document', 'txt'];
//
// ── OpenDocument (LibreOffice, тоже zip, сигнатура '504B0304') ─────────────
//   $cot_extensions[] = ['odt', 'Document', 'txt'];
//   $cot_extensions[] = ['ods', 'Document', 'txt'];
//   $cot_extensions[] = ['odp', 'Document', 'txt'];
//
// ── Видео ───────────────────────────────────────────────────────────────────
// AVI (сигнатура 'AVI ' на offset 8):
//   $cot_extensions[] = ['avi', 'Video', 'mov'];
//
// MOV / QT (сигнатура 'ftypqt' на offset 4):
//   $cot_extensions[] = ['mov', 'Video', 'mov'];
//   $cot_extensions[] = ['qt',  'Video', 'mov'];
//
// MPG / MPEG (сигнатура '000001BA' или '000001B3'):
//   $cot_extensions[] = ['mpg',  'Video', 'mov'];
//   $cot_extensions[] = ['mpeg', 'Video', 'mov'];
//
// MP4 (сигнатура 'ftyp' на offset 4, hex '66747970'):
//   $cot_extensions[] = ['mp4', 'Video', 'mov'];
//
// WMV (сигнатура '3026B2758E66CF11A6D900AA0062CE6C'):
//   $cot_extensions[] = ['wmv', 'Video', 'mov'];
//
// ── Аудио ───────────────────────────────────────────────────────────────────
// MP3 (сигнатура 'ID3' или фрейм-заголовок 'FFFB'):
//   $cot_extensions[] = ['mp3', 'Music', 'mp3'];
//
// OGG (сигнатура 'OggS'):
//   $cot_extensions[] = ['ogg', 'Music', 'mp3'];
//
// WAV (сигнатура 'WAVE' на offset 8):
//   $cot_extensions[] = ['wav', 'Music', 'mp3'];
//
// FLAC (сигнатура 'fLaC'):
//   $cot_extensions[] = ['flac', 'Music', 'mp3'];
//
// ── Архивы ──────────────────────────────────────────────────────────────────
// 7-Zip (сигнатура '377ABCAF271C'):
//   $cot_extensions[] = ['7z', 'Archive', 'rar'];
//
// Bzip2 (сигнатура '425A68'):
//   $cot_extensions[] = ['bz2', 'Archive', 'rar'];
//
// Tar (сигнатура 'ustar' на offset 257):
//   $cot_extensions[] = ['tar', 'Archive', 'rar'];
//
// ── Прочее ──────────────────────────────────────────────────────────────────
// EXE / DLL (сигнатура 'MZ'):
//   $cot_extensions[] = ['exe', 'Binary', 'txt'];