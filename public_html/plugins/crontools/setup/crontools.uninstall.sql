-- File: crontools.uninstall.sql
-- Path: plugins/crontools/setup/crontools.uninstall.sql
-- Cron Tools 1.0.0 - removes all tables of the plugin (tasks, run log, service values). The prefix "cot_" is replaced by the site prefix.
DROP TABLE IF EXISTS `cot_crontools_state`;
DROP TABLE IF EXISTS `cot_crontools_log`;
DROP TABLE IF EXISTS `cot_crontools_tasks`;
