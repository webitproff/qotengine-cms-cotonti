<?php
/**
 * File: crontools.transfer.php
 * Path: plugins/crontools/inc/crontools.transfer.php
 *
 * Cron Tools - export and import of task definitions (JSON or CSV). Only definitions travel, not the state (last run, counters, locks).
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

const CRONTOOLS_IMPORT_MAX_BYTES = 524288;
const CRONTOOLS_IMPORT_MAX_TASKS = 500;
const CRONTOOLS_TRANSFER_COLUMNS = ['code', 'title', 'type', 'target', 'args', 'sched_type', 'sched', 'mode', 'timeout', 'enabled', 'retry_max', 'retry_base', 'misfire', 'misfire_grace', 'depends', 'notify', 'first_ts'];

/** @return list<array<string,string|int>> */
function crontools_export_rows(): array
{
    $out = [];
    foreach (crontools_tasks() as $t) {
        $out[] = [
            'code' => $t['task_code'], 'title' => $t['task_title'], 'type' => $t['task_type'], 'target' => $t['task_target'], 'args' => $t['task_args'],
            'sched_type' => $t['task_sched_type'], 'sched' => $t['task_sched'], 'mode' => $t['task_mode'], 'timeout' => (int) $t['task_timeout'],
            'enabled' => (int) $t['task_enabled'], 'retry_max' => (int) $t['task_retry_max'], 'retry_base' => (int) $t['task_retry_base'],
            'misfire' => $t['task_misfire'], 'misfire_grace' => (int) $t['task_misfire_grace'], 'depends' => $t['task_depends'],
            'notify' => (int) $t['task_notify'], 'first_ts' => (int) $t['task_first_ts'],
        ];
    }
    return $out;
}

function crontools_export_json(): string
{
    return json_encode(
        ['format' => 'crontools', 'version' => 1, 'exported' => gmdate('c', crontools_now()), 'tasks' => crontools_export_rows()],
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );
}

/** CSV with a header row. Cells that a spreadsheet could take for a formula get a leading apostrophe (removed on import). */
function crontools_export_csv(): string
{
    $fh = fopen('php://temp', 'r+');
    fputcsv($fh, CRONTOOLS_TRANSFER_COLUMNS, ',', '"', '');
    foreach (crontools_export_rows() as $row) {
        $cells = [];
        foreach (CRONTOOLS_TRANSFER_COLUMNS as $c) {
            $v = (string) $row[$c];
            $cells[] = ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) ? "'" . $v : $v;
        }
        fputcsv($fh, $cells, ',', '"', '');
    }
    rewind($fh);
    $csv = (string) stream_get_contents($fh);
    fclose($fh);
    return $csv;
}

/**
 * Reads definitions from JSON or CSV text.
 * @return list<array<string,mixed>>
 * @throws InvalidArgumentException 'import_size' | 'import_format' | 'import_many'
 */
function crontools_import_parse(string $text): array
{
    if (strlen($text) > CRONTOOLS_IMPORT_MAX_BYTES) {
        throw new InvalidArgumentException('import_size');
    }
    $text = preg_replace('/^\xEF\xBB\xBF/', '', $text) ?? $text;
    $trim = ltrim($text);
    $rows = [];
    if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
        $data = json_decode($trim, true);
        if (!is_array($data)) {
            throw new InvalidArgumentException('import_format');
        }
        $rows = isset($data['tasks']) && is_array($data['tasks']) ? $data['tasks'] : (array_is_list($data) ? $data : []);
    } else {
        $fh = fopen('php://temp', 'r+');
        fwrite($fh, $text);
        rewind($fh);
        $head = fgetcsv($fh, 0, ',', '"', '');
        if (!is_array($head) || !in_array('code', $head, true)) {
            throw new InvalidArgumentException('import_format');
        }
        while (($cells = fgetcsv($fh, 0, ',', '"', '')) !== false) {
            if ($cells === [null] || count($cells) < 2) {
                continue;
            }
            $row = [];
            foreach ($head as $i => $name) {
                $v = (string) ($cells[$i] ?? '');
                $row[(string) $name] = (strlen($v) > 1 && $v[0] === "'" && strpbrk($v[1], "=+-@\t\r") !== false) ? substr($v, 1) : $v;
            }
            $rows[] = $row;
        }
        fclose($fh);
    }
    if (count($rows) > CRONTOOLS_IMPORT_MAX_TASKS) {
        throw new InvalidArgumentException('import_many');
    }
    $out = [];
    foreach ($rows as $r) {
        if (is_array($r)) {
            $clean = [];
            foreach (CRONTOOLS_TRANSFER_COLUMNS as $c) {
                if (array_key_exists($c, $r)) {
                    $clean[$c] = is_array($r[$c]) ? json_encode($r[$c], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $r[$c];
                }
            }
            $out[] = $clean;
        }
    }
    return $out;
}

/**
 * Imports definitions. $onExist: 'skip' leaves a task with the same code alone, 'update' changes it.
 * Dependencies are applied in a second pass, so tasks of one file may depend on each other.
 * @return array{created:int,updated:int,skipped:int,errors:list<string>}
 */
function crontools_import_apply(string $text, string $onExist = 'skip'): array
{
    $res  = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];
    $deps = [];
    foreach (crontools_import_parse($text) as $i => $row) {
        $code = strtolower(trim((string) ($row['code'] ?? '')));
        $label = '#' . ($i + 1) . ' ' . crontools_line($code, 40);
        $depends = (string) ($row['depends'] ?? '');
        unset($row['depends']);
        if (isset($row['first_ts'])) {
            $row['first_ts'] = (int) $row['first_ts'];
        }
        try {
            $cur = $code !== '' ? crontools_task_by_code($code) : null;
            if ($cur !== null) {
                if ($onExist !== 'update') {
                    $res['skipped']++;
                    continue;
                }
                unset($row['code']);
                crontools_task_update((int) $cur['task_id'], $row);
                $res['updated']++;
                $id = (int) $cur['task_id'];
            } else {
                $row['realm'] = 'user';
                $id = crontools_task_add($row);
                $res['created']++;
            }
            if (trim($depends) !== '') {
                $deps[$id] = $depends;
            }
        } catch (InvalidArgumentException $e) {
            $res['errors'][] = $label . ': ' . (Cot::$L['crontools_err_' . $e->getMessage()] ?? $e->getMessage());
        }
    }
    foreach ($deps as $id => $list) {
        try {
            crontools_task_update($id, ['depends' => $list]);
        } catch (InvalidArgumentException $e) {
            $res['errors'][] = '#' . $id . ': ' . (Cot::$L['crontools_err_' . $e->getMessage()] ?? $e->getMessage());
        }
    }
    return $res;
}
