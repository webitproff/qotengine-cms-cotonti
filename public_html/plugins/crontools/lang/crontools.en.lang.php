<?php
/**
 * File: crontools.en.lang.php
 * Path: plugins/crontools/lang/crontools.en.lang.php
 *
 * Cron Tools - English language file.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

$L['info_name'] = 'Cron Tools';
$L['info_desc'] = 'Task scheduler: cron expressions and intervals, passive and external triggers, journal, API and hooks for extensions';

$L['cfg_mode'] = ['Trigger mode', 'both: visits + external cron; passive: visits only; external: only index.php?r=crontools'];
$L['cfg_tick_seconds'] = ['Passive check period, s', 'How often a visit may start the due-task check'];
$L['cfg_max_per_run'] = ['Tasks per run', 'Maximum number of tasks started by one trigger'];
$L['cfg_default_timeout'] = ['Default timeout, s', 'Used when a task has no timeout'];
$L['cfg_max_fail'] = ['Disable after failures', 'Consecutive failures before a task is switched off (0 = never)'];
$L['cfg_log_days'] = ['Journal retention, days', 'Older journal rows are deleted'];
$L['cfg_log_output'] = ['Keep task output', 'Store text printed by a task in the journal'];
$L['cfg_timezone'] = ['Time zone', 'PHP name, e.g. UTC or America/New_York. Empty = the site time zone'];
$L['cfg_allow_ips'] = ['Allowed addresses', 'Optional: IP or CIDR list for the external trigger, comma separated'];

$L['crontools_title'] = 'Cron Tools';
$L['crontools_tab_tasks'] = 'Tasks';
$L['crontools_tab_log'] = 'Journal';
$L['crontools_tab_connect'] = 'External cron';
$L['crontools_tab_help'] = 'Help';
$L['crontools_add_task'] = 'Add task';
$L['crontools_edit_task'] = 'Edit task';
$L['crontools_no_tasks'] = 'No tasks yet.';

$L['crontools_f_code'] = 'Code';
$L['crontools_f_code_h'] = 'Latin letters, digits, . _ - ; cannot be changed later';
$L['crontools_f_title'] = 'Title';
$L['crontools_f_type'] = 'Type';
$L['crontools_type_script'] = 'PHP script';
$L['crontools_type_handler'] = 'Registered handler';
$L['crontools_f_target'] = 'Script path or handler code';
$L['crontools_f_target_h'] = 'Script: path from the site root under plugins/, .php only. Handler: code from the list.';
$L['crontools_f_sched_type'] = 'Schedule';
$L['crontools_st_cron'] = 'Cron expression';
$L['crontools_st_interval'] = 'Interval (seconds)';
$L['crontools_f_sched'] = 'Expression or seconds';
$L['crontools_f_sched_h'] = 'Cron: 5 fields or @daily. Interval: 60 .. 31536000';
$L['crontools_f_mode'] = 'Interval mode';
$L['crontools_mode_normal'] = 'Normal (from the last run)';
$L['crontools_mode_strict'] = 'Strict (fixed grid)';
$L['crontools_f_mode_h'] = 'Only for intervals';
$L['crontools_f_timeout'] = 'Timeout, s';
$L['crontools_f_first'] = 'First run';
$L['crontools_f_first_h'] = 'Optional, site time zone';
$L['crontools_f_args'] = 'Arguments (JSON)';
$L['crontools_f_args_h'] = 'Optional JSON object passed to the task';
$L['crontools_f_enabled'] = 'Enabled';
$L['crontools_preview'] = 'Next runs:';
$L['crontools_save'] = 'Save';
$L['crontools_cancel'] = 'Cancel';

$L['crontools_col_task'] = 'Task';
$L['crontools_col_sched'] = 'Schedule';
$L['crontools_col_next'] = 'Next run';
$L['crontools_col_last'] = 'Last run';
$L['crontools_col_state'] = 'State';
$L['crontools_col_actions'] = 'Actions';
$L['crontools_col_started'] = 'Started';
$L['crontools_col_trigger'] = 'Trigger';
$L['crontools_col_duration'] = 'Duration';
$L['crontools_col_message'] = 'Result';
$L['crontools_on'] = 'on';
$L['crontools_off'] = 'off';
$L['crontools_runs'] = 'runs';
$L['crontools_fails'] = 'failures';
$L['crontools_every_n'] = 'every %s s';
$L['crontools_run_now'] = 'Run';
$L['crontools_toggle'] = 'On/Off';
$L['crontools_edit'] = 'Edit';
$L['crontools_delete'] = 'Delete';
$L['crontools_managed_h'] = 'Task of an extension: cannot be deleted while its handler exists';
$L['crontools_confirm_delete'] = 'Delete this task?';
$L['crontools_confirm_clear'] = 'Clear the journal?';
$L['crontools_confirm_token'] = 'The old token will stop working. Continue?';
$L['crontools_clear_log'] = 'Clear journal';
$L['crontools_total'] = 'Total';
$L['crontools_output'] = 'Output';

$L['crontools_saved'] = 'Saved';
$L['crontools_deleted'] = 'Task deleted';
$L['crontools_run_ok'] = 'Task %s finished in %d ms';
$L['crontools_log_cleared'] = 'Journal cleared';
$L['crontools_token_issued'] = 'New token created';
$L['crontools_token_revoked'] = 'Token revoked, external trigger is closed';

$L['crontools_err_code'] = 'Wrong code (a-z, 0-9, . _ -, 2..64 characters)';
$L['crontools_err_code_taken'] = 'A task with this code already exists';
$L['crontools_err_title'] = 'Title is too short';
$L['crontools_err_type'] = 'Wrong task type';
$L['crontools_err_handler'] = 'Handler is not registered';
$L['crontools_err_script'] = 'Script not found or not allowed (only .php files under plugins/)';
$L['crontools_err_args'] = 'Arguments must be a JSON object up to 2000 characters';
$L['crontools_err_interval'] = 'Interval must be 60 .. 31536000 seconds';
$L['crontools_err_cron'] = 'Wrong cron expression';
$L['crontools_err_sched_type'] = 'Wrong schedule type';
$L['crontools_err_timeout'] = 'Timeout must be 5 .. 3600 seconds';
$L['crontools_err_cron_never'] = 'The expression never matches';
$L['crontools_err_missing'] = 'Task not found';
$L['crontools_err_managed'] = 'This task belongs to an extension and cannot be deleted';
$L['crontools_err_running'] = 'The task is running now';

$L['crontools_ext_title'] = 'Real system cron';
$L['crontools_ext_desc'] = 'A system cron call is more precise than visits. Create a token and add the line below to crontab (every minute).';
$L['crontools_token_once'] = 'Copy the token now, it is shown only once:';
$L['crontools_endpoint'] = 'Address';
$L['crontools_crontab'] = 'crontab line';
$L['crontools_token_set'] = 'Token is set';
$L['crontools_token_unset'] = 'No token';
$L['crontools_token_new'] = 'New token';
$L['crontools_token_make'] = 'Create token';
$L['crontools_token_revoke'] = 'Revoke';
$L['crontools_status'] = 'Status';
$L['crontools_mode'] = 'Mode';
$L['crontools_tz'] = 'Time zone';
$L['crontools_now'] = 'Now';
$L['crontools_last_tick'] = 'Last passive check';
$L['crontools_last_ext'] = 'Last external call';

$L['crontools_help_title'] = 'Cron expressions';
$L['crontools_help_expr'] = 'Five fields separated by spaces; supported: * , - / lists, ranges, steps, month and weekday names, macros.';
$L['crontools_help_dow'] = 'weekday 0-7 or sun..sat';
$L['crontools_help_month'] = 'month 1-12 or jan..dec';
$L['crontools_help_dom'] = 'day of month 1-31';
$L['crontools_help_hour'] = 'hour 0-23';
$L['crontools_help_min'] = 'minute 0-59';
$L['crontools_help_ex1'] = 'every 15 minutes';
$L['crontools_help_ex2'] = 'at 03:00 on weekdays';
$L['crontools_help_script'] = 'A script task receives $args and $ctx, may return a string or array and must not call exit().';

$L['cfg_notify_mode'] = ['Failure e-mails', 'off / fail (failed task) / fail_recover (also when it works again)'];
$L['cfg_notify_email'] = ['Mail recipients', 'Comma separated. Empty = the site administrator e-mail'];
$L['cfg_notify_after'] = ['Mail after failures in a row', 'How many failed runs (after all retries) trigger the mail'];
$L['cfg_notify_gap'] = ['Pause between mails, s', 'Minimum time between two mails about the same task'];

$L['crontools_tab_dash'] = 'Dashboard';
$L['crontools_tab_transfer'] = 'Export / import';
$L['crontools_sec_reliability'] = 'Reliability';
$L['crontools_f_retry_max'] = 'Retries';
$L['crontools_f_retry_base'] = 'First pause, s';
$L['crontools_f_misfire'] = 'Missed runs';
$L['crontools_mf_once'] = 'Run once, then go on';
$L['crontools_mf_skip'] = 'Skip if too late';
$L['crontools_mf_all'] = 'Catch up all (max 10)';
$L['crontools_f_grace'] = 'Allowed delay, s';
$L['crontools_f_retry_h'] = 'After a failure the task is repeated up to "Retries" times; the pause doubles each time (first pause x 2, x 4 ...) with a small random addition. "Allowed delay" is used by the policy "Skip if too late".';
$L['crontools_f_depends'] = 'Run after tasks';
$L['crontools_f_depends_h'] = 'Task codes, comma separated. The task starts only when the last run of each of them was successful.';
$L['crontools_f_notify'] = 'Mail about failures';
$L['crontools_after'] = 'after';
$L['crontools_retry'] = 'retry';
$L['crontools_missed'] = 'missed';
$L['crontools_late'] = 'late';

$L['crontools_s_rate'] = 'Success rate, 24 h';
$L['crontools_s_runs24'] = 'Runs, 24 h';
$L['crontools_s_legend'] = 'ok / failed / skipped';
$L['crontools_s_avg'] = 'Average duration';
$L['crontools_s_tasks'] = 'Active tasks';
$L['crontools_s_chart'] = 'Runs per day, 14 days';
$L['crontools_s_failed'] = 'failed';
$L['crontools_s_skipped'] = 'skipped';
$L['crontools_s_failing'] = 'Tasks with problems';
$L['crontools_s_slow'] = 'Slowest tasks, 7 days';
$L['crontools_warn_overdue'] = '%d task(s) are late by more than 5 minutes. Check the trigger (visits, real cron).';
$L['crontools_warn_no_tick'] = 'The passive check has not run for an hour: the site has no visits or the mode is wrong.';
$L['crontools_warn_no_external'] = 'The mode is "external" but there was no call of the external trigger for 10 minutes.';

$L['crontools_export'] = 'Export';
$L['crontools_export_h'] = 'Task definitions only (schedule, settings, dependencies); the state of the tasks is not exported.';
$L['crontools_import'] = 'Import';
$L['crontools_import_file'] = 'File (JSON or CSV)';
$L['crontools_import_h'] = 'The format of the export. Maximum size';
$L['crontools_import_text'] = 'Or paste the text';
$L['crontools_import_mode'] = 'If a task with the code exists';
$L['crontools_import_skip'] = 'Skip it';
$L['crontools_import_update'] = 'Update it';
$L['crontools_import_do'] = 'Import';
$L['crontools_import_done'] = 'Import: created %d, updated %d, skipped %d, errors %d';

$L['crontools_mail_title'] = 'Failure e-mails';
$L['crontools_mail_to'] = 'Recipients';
$L['crontools_mail_test'] = 'Send a test mail';
$L['crontools_mail_test_ok'] = 'Test mail sent to %d address(es)';
$L['crontools_cli_title'] = 'Command line';
$L['crontools_cli_desc'] = 'Another way to run the scheduler from the system cron without HTTP (no token needed):';
$L['crontools_last_cli'] = 'Last command line run';

$L['crontools_help_retry'] = 'Retries: after a failure the task is run again after base x 2^n seconds (at most a day). The failure counter and the mail work after the last retry.';
$L['crontools_help_misfire'] = 'Missed runs happen when nobody visits the site or the cron is stopped: "run once" runs the task one time and goes on, "skip" ignores runs that are later than the allowed delay, "catch up" runs every missed slot (up to 10).';

$L['crontools_err_retry_max'] = 'Retries must be 0..10';
$L['crontools_err_retry_base'] = 'The first pause must be 10..86400 seconds';
$L['crontools_err_misfire'] = 'Wrong policy of missed runs';
$L['crontools_err_misfire_grace'] = 'Allowed delay must be 0..604800 seconds';
$L['crontools_err_depends'] = 'Wrong list of dependencies (codes, at most 10, not the task itself)';
$L['crontools_err_depends_missing'] = 'A task from the dependencies does not exist';
$L['crontools_err_depends_cycle'] = 'The dependencies make a cycle';
$L['crontools_err_import_size'] = 'The file is too big';
$L['crontools_err_import_format'] = 'The data are neither JSON nor CSV with a header row';
$L['crontools_err_import_many'] = 'Too many tasks in one file';
$L['crontools_err_import_empty'] = 'No file and no text';
$L['crontools_err_mail'] = 'No valid recipient or the mail was not sent';

$L['crontools_mail_subject_failed'] = '[%s] Cron Tools: task failed - %s';
$L['crontools_mail_subject_disabled'] = '[%s] Cron Tools: task DISABLED - %s';
$L['crontools_mail_subject_recovered'] = '[%s] Cron Tools: task works again - %s';
$L['crontools_mail_kind_failed'] = 'failed';
$L['crontools_mail_kind_disabled'] = 'disabled after repeated failures';
$L['crontools_mail_kind_recovered'] = 'works again';
$L['crontools_mail_body'] = "Task: %s\nCode: %s\nState: %s\nTime: %s\nFailures in a row: %d\n\nMessage:\n%s\n\nJournal: %s";
