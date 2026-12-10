<?php
/**
 * File: crontools.stats.php
 * Path: plugins/crontools/inc/crontools.stats.php
 *
 * Cron Tools - numbers for the dashboard: runs per day, success rate, slow and failing tasks, health of the triggers.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

/**
 * @return array{
 *   days: list<array{label:string,ok:int,fail:int,skipped:int,total:int,h_ok:int,h_fail:int,h_skip:int}>,
 *   day24: array{ok:int,fail:int,skipped:int,rate:int,avg_ms:int},
 *   slow: list<array{code:string,avg_ms:int,runs:int}>,
 *   failing: list<array{code:string,title:string,fails:int,msg:string}>,
 *   overdue: int, last_tick: int, last_ext: int, tasks: int, enabled: int
 * }
 */
function crontools_stats(int $days = 14): array
{
    $db     = Cot::$db;
    $now    = crontools_now();
    $days   = max(1, min(60, $days));
    $offset = crontools_tz()->getOffset(new DateTimeImmutable('@' . $now));
    $today  = intdiv($now + $offset, 86400);
    $from   = ($today - $days + 1) * 86400 - $offset;

    $buckets = [];
    for ($d = $today - $days + 1; $d <= $today; $d++) {
        $buckets[$d] = ['label' => gmdate('d.m', $d * 86400), 'ok' => 0, 'fail' => 0, 'skipped' => 0];
    }
    $rows = $db->query(
        'SELECT FLOOR((log_started_ts + ?) / 86400) AS d, log_status AS s, COUNT(*) AS c FROM ' . crontools_t('log')
        . " WHERE log_started_ts >= ? AND log_status <> 'running' GROUP BY d, log_status",
        [$offset, $from]
    )->fetchAll();
    foreach ($rows as $r) {
        $d = (int) $r['d'];
        if (!isset($buckets[$d])) {
            continue;
        }
        $key = $r['s'] === 'ok' ? 'ok' : ($r['s'] === 'skipped' ? 'skipped' : 'fail');
        $buckets[$d][$key] += (int) $r['c'];
    }
    $max = 1;
    foreach ($buckets as $b) {
        $max = max($max, $b['ok'] + $b['fail'] + $b['skipped']);
    }
    $out = [];
    foreach ($buckets as $b) {
        $total   = $b['ok'] + $b['fail'] + $b['skipped'];
        $out[]   = $b + [
            'total'  => $total,
            'h_ok'   => (int) round($b['ok'] / $max * 100),
            'h_fail' => (int) round($b['fail'] / $max * 100),
            'h_skip' => (int) round($b['skipped'] / $max * 100),
        ];
    }

    $r24 = $db->query(
        'SELECT log_status AS s, COUNT(*) AS c, AVG(log_duration_ms) AS a FROM ' . crontools_t('log')
        . " WHERE log_started_ts >= ? AND log_status <> 'running' GROUP BY log_status",
        [$now - 86400]
    )->fetchAll();
    $d24 = ['ok' => 0, 'fail' => 0, 'skipped' => 0, 'rate' => 100, 'avg_ms' => 0];
    $sumMs = 0.0;
    $cntMs = 0;
    foreach ($r24 as $r) {
        $key = $r['s'] === 'ok' ? 'ok' : ($r['s'] === 'skipped' ? 'skipped' : 'fail');
        $d24[$key] += (int) $r['c'];
        if ($r['s'] !== 'skipped') {
            $sumMs += (float) $r['a'] * (int) $r['c'];
            $cntMs += (int) $r['c'];
        }
    }
    if ($d24['ok'] + $d24['fail'] > 0) {
        $d24['rate'] = (int) round($d24['ok'] / ($d24['ok'] + $d24['fail']) * 100);
    }
    $d24['avg_ms'] = $cntMs > 0 ? (int) round($sumMs / $cntMs) : 0;

    $slow = [];
    foreach ($db->query(
        'SELECT log_task_code AS c, AVG(log_duration_ms) AS a, COUNT(*) AS n FROM ' . crontools_t('log')
        . " WHERE log_started_ts >= ? AND log_status = 'ok' GROUP BY log_task_code ORDER BY a DESC LIMIT 5",
        [$now - 7 * 86400]
    )->fetchAll() as $r) {
        $slow[] = ['code' => (string) $r['c'], 'avg_ms' => (int) round((float) $r['a']), 'runs' => (int) $r['n']];
    }

    $failing = [];
    foreach ($db->query(
        'SELECT task_code, task_title, task_fail_count, task_last_msg FROM ' . crontools_t('tasks')
        . " WHERE task_fail_count > 0 OR (task_enabled = 0 AND task_last_status IN ('error','timeout','missing')) ORDER BY task_fail_count DESC LIMIT 10"
    )->fetchAll() as $r) {
        $failing[] = ['code' => (string) $r['task_code'], 'title' => (string) $r['task_title'], 'fails' => (int) $r['task_fail_count'], 'msg' => (string) $r['task_last_msg']];
    }

    $overdue = (int) $db->query(
        'SELECT COUNT(*) FROM ' . crontools_t('tasks') . ' WHERE task_enabled = 1 AND task_next_ts > 0 AND task_next_ts < ? AND task_lock_until <= ?',
        [$now - 300, $now]
    )->fetchColumn();
    $cnt = $db->query('SELECT COUNT(*) AS n, SUM(task_enabled) AS e FROM ' . crontools_t('tasks'))->fetch();

    return [
        'days' => $out, 'day24' => $d24, 'slow' => $slow, 'failing' => $failing, 'overdue' => $overdue,
        'last_tick' => crontools_state_ts('tick'), 'last_ext' => crontools_state_ts('external'),
        'tasks' => (int) ($cnt['n'] ?? 0), 'enabled' => (int) ($cnt['e'] ?? 0),
    ];
}
