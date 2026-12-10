<?php
/* ====================
[BEGIN_COT_EXT]
Code=crontools
Name=Cron Tools
Description=Task scheduler for Cotonti: cron expressions and intervals, passive and external (real cron) triggers, hooks for other extensions
Version=1.0.1
Date=2026-12-07
Author=webitproff
Copyright=webitproff
Notes=BSD License. Requires PHP 8.1+ (written for PHP 8.5), MySQL 8.4 / MariaDB 10.6+
Auth_guests=R
Lock_guests=W12345A
Auth_members=R
Lock_members=W12345A
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
mode=01:select:both,passive,external:both:How tasks are triggered: both, passive (visitors only) or external (real cron calling the token URL)
tick_seconds=02:select:15,30,60,120,300:60:Minimum interval between two passive checks (seconds)
max_per_run=03:select:1,2,3,5,10:3:Maximum number of tasks run in one pass
default_timeout=04:select:30,60,120,300,600,1800:120:Default time limit of a task (seconds)
max_fail=05:select:0,3,5,10,20:5:Disable a task after this many failures in a row (0 = never)
log_days=06:select:7,14,30,90,180,365:30:Keep the run log for (days)
log_output=07:radio:0,1:1:Store the text a task printed in the run log
timezone=08:text:::Time zone of cron expressions (PHP name, e.g. UTC or America/New_York). Empty = the site time zone
allow_ips=09:text:::Allowed IP addresses or CIDR ranges of the external trigger (comma separated, empty = any)
notify_mode=10:select:off,fail,fail_recover:fail:E-mail about failed tasks (off / failures / failures and recovery)
notify_email=11:text:::Recipients (comma separated). Empty = the site administrator e-mail
notify_after=12:select:1,2,3,5,10:1:Send the mail after this many failed runs in a row
notify_gap=13:select:600,1800,3600,21600,86400:3600:Minimum pause between two mails about the same task (seconds)
[END_COT_EXT_CONFIG]
==================== */

/**
 * File: crontools.setup.php
 * Path: plugins/crontools/crontools.setup.php
 * Cron Tools - extension manifest: metadata, default rights and settings.
 *
 * @package CronTools
 * @version 1.0.0
 * @author webitproff
 * @copyright webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');
