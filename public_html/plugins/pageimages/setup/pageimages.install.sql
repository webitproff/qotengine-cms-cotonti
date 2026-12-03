/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.install.sql
 *
 * Path:     plugins/pageimages/setup/pageimages.install.sql
 * Purpose:  Creates the plugin tables. One page owns many image rows (many types). The core "pages" table is NOT modified.
 *           Rows with pim_pageid = 0 and a pim_token are drafts of a page that is not saved yet.
 *           The prefix "cot_" is replaced by the installer.
 *
 * Source and updates   https://github.com/webitproff/pageimages-cotonti
 *
 * Date: Dec 2, 2026
 *
 * @package pageimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

-- Image types: cover, photo (tiles), slider ... (configured in the admin panel)
CREATE TABLE IF NOT EXISTS `cot_pageimages_types` (
  `pit_code` varchar(32) NOT NULL,
  `pit_title` varchar(64) NOT NULL DEFAULT '',
  `pit_width` smallint unsigned NOT NULL DEFAULT 1600,
  `pit_height` smallint unsigned NOT NULL DEFAULT 1600,
  `pit_ratio` varchar(8) NOT NULL DEFAULT 'free',
  `pit_max_items` smallint unsigned NOT NULL DEFAULT 1,
  `pit_shape` varchar(10) NOT NULL DEFAULT 'rounded',
  `pit_view` varchar(10) NOT NULL DEFAULT 'tiles',
  `pit_minpx` smallint unsigned NOT NULL DEFAULT 64,
  `pit_sort` smallint NOT NULL DEFAULT 0,
  `pit_enabled` tinyint(1) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`pit_code`),
  KEY `pit_sort` (`pit_sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Images of pages
CREATE TABLE IF NOT EXISTS `cot_pageimages` (
  `pim_id` int unsigned NOT NULL AUTO_INCREMENT,
  `pim_pageid` int unsigned NOT NULL DEFAULT 0,
  `pim_token` char(32) NOT NULL DEFAULT '',
  `pim_userid` int unsigned NOT NULL DEFAULT 0,
  `pim_type` varchar(32) NOT NULL,
  `pim_file` varchar(255) NOT NULL DEFAULT '',
  `pim_thumb` varchar(255) NOT NULL DEFAULT '',
  `pim_width` smallint unsigned NOT NULL DEFAULT 0,
  `pim_height` smallint unsigned NOT NULL DEFAULT 0,
  `pim_size` int unsigned NOT NULL DEFAULT 0,
  `pim_origsize` int unsigned NOT NULL DEFAULT 0,
  `pim_origfmt` varchar(8) NOT NULL DEFAULT '',
  `pim_hash` char(40) NOT NULL DEFAULT '',
  `pim_src` varchar(40) NOT NULL DEFAULT '',
  `pim_alt` varchar(160) NOT NULL DEFAULT '',
  `pim_active` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `pim_sort` int NOT NULL DEFAULT 0,
  `pim_ip` varchar(45) NOT NULL DEFAULT '',
  `pim_created` int unsigned NOT NULL DEFAULT 0,
  `pim_updated` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`pim_id`),
  KEY `page_type` (`pim_pageid`, `pim_type`, `pim_active`, `pim_sort`),
  KEY `draft` (`pim_token`, `pim_userid`),
  KEY `pim_type` (`pim_type`),
  KEY `pim_created` (`pim_created`),
  KEY `page_hash` (`pim_pageid`, `pim_type`, `pim_hash`),
  KEY `pim_userid` (`pim_userid`, `pim_created`),
  KEY `pim_src` (`pim_src`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
