-- File: crontools.install.sql
-- Path: plugins/crontools/setup/crontools.install.sql
-- Cron Tools 1.0.0 - database schema for MySQL 8.4 (InnoDB, utf8mb4). The prefix "cot_" is replaced by the site prefix.

-- Tasks. task_type: handler (a callback registered by an extension through the hook "crontools.register") or script (a PHP file under plugins/).
-- task_sched_type: interval (task_sched = seconds) or cron (task_sched = five-field expression).
-- task_retry_*: repeat a failed run after base * 2^(attempt-1) seconds (task_retry_max = 0 turns it off). task_misfire: what to do with runs missed while the site had no traffic
-- (once = run once and go on, skip = skip when later than task_misfire_grace seconds, all = catch up every missed slot, at most 10). task_depends: codes of tasks whose last run must be ok.
-- task_lock_until / task_lock_token: running lock (no overlapping runs, a crashed run frees itself when the time limit has passed).
CREATE TABLE IF NOT EXISTS `cot_crontools_tasks` (
  `task_id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `task_code`       VARCHAR(64) NOT NULL,
  `task_realm`      VARCHAR(32) NOT NULL DEFAULT 'user',
  `task_title`      VARCHAR(120) NOT NULL,
  `task_type`       ENUM('handler','script') NOT NULL DEFAULT 'handler',
  `task_target`     VARCHAR(255) NOT NULL,
  `task_args`       TEXT NULL,
  `task_sched_type` ENUM('interval','cron') NOT NULL DEFAULT 'interval',
  `task_sched`      VARCHAR(120) NOT NULL,
  `task_mode`       ENUM('normal','strict') NOT NULL DEFAULT 'normal',
  `task_enabled`    TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `task_timeout`    SMALLINT UNSIGNED NOT NULL DEFAULT 120,
  `task_first_ts`   BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `task_next_ts`    BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `task_last_ts`    BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `task_last_status` ENUM('never','running','ok','error','timeout','missing','skipped') NOT NULL DEFAULT 'never',
  `task_last_ms`    INT UNSIGNED NOT NULL DEFAULT 0,
  `task_last_msg`   VARCHAR(500) NOT NULL DEFAULT '',
  `task_runs`       INT UNSIGNED NOT NULL DEFAULT 0,
  `task_fail_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `task_lock_until` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `task_lock_token` CHAR(32) NOT NULL DEFAULT '',
  `task_retry_max`   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `task_retry_base`  SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  `task_retry_count` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `task_misfire`     ENUM('once','skip','all') NOT NULL DEFAULT 'once',
  `task_misfire_grace` INT UNSIGNED NOT NULL DEFAULT 300,
  `task_missed`      INT UNSIGNED NOT NULL DEFAULT 0,
  `task_depends`     VARCHAR(255) NOT NULL DEFAULT '',
  `task_notify`      TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `task_notified_ts` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `task_created_ts` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `task_updated_ts` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`task_id`),
  UNIQUE KEY `task_code` (`task_code`),
  KEY `task_due` (`task_enabled`, `task_next_ts`),
  KEY `task_realm` (`task_realm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Run log (kept for the number of days set in the plugin settings).
CREATE TABLE IF NOT EXISTS `cot_crontools_log` (
  `log_id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `log_task_id`     INT UNSIGNED NOT NULL DEFAULT 0,
  `log_task_code`   VARCHAR(64) NOT NULL DEFAULT '',
  `log_trigger`     ENUM('passive','external','manual','system','cli') NOT NULL DEFAULT 'passive',
  `log_started_ts`  BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `log_duration_ms` INT UNSIGNED NOT NULL DEFAULT 0,
  `log_status`      ENUM('running','ok','error','timeout','missing','skipped') NOT NULL DEFAULT 'running',
  `log_message`     VARCHAR(500) NOT NULL DEFAULT '',
  `log_attempt`     TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `log_late_s`      INT UNSIGNED NOT NULL DEFAULT 0,
  `log_output`      TEXT NULL,
  PRIMARY KEY (`log_id`),
  KEY `log_task` (`log_task_id`, `log_id`),
  KEY `log_started` (`log_started_ts`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Service values: time locks of the passive check and of the external trigger, hash of the external trigger token.
CREATE TABLE IF NOT EXISTS `cot_crontools_state` (
  `state_key` VARCHAR(32) NOT NULL,
  `state_val` VARCHAR(255) NOT NULL DEFAULT '',
  `state_ts`  BIGINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`state_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Rows must exist: the passive check updates them with a single UPDATE and never inserts.
INSERT IGNORE INTO `cot_crontools_state` (`state_key`, `state_val`, `state_ts`) VALUES ('tick', '', 0), ('external', '', 0), ('housekeeping', '', 0), ('cli', '', 0), ('token', '', 0);
