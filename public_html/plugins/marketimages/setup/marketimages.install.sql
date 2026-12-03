/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.install.sql
 *
 * Path:     plugins/marketimages/setup/marketimages.install.sql
 * Purpose:  Creates the plugin tables. One market item owns many image rows (many types). The core "market" table
 *           is NOT modified. The image table is deliberately lean: only what the plugin needs to show, order and
 *           protect images - no dates, no IP, no sizes. The thumbnail path is not stored (<name>-t.webp next to the file).
 *           Rows with mim_itemid = 0 and a mim_token are drafts of an item that is not saved yet.
 *           The prefix "cot_" is replaced by the installer.
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

-- Image types: cover, photo (tiles), slider ... (configured in the admin panel)
CREATE TABLE IF NOT EXISTS `cot_marketimages_types` (
  `mit_code` varchar(32) NOT NULL,
  `mit_title` varchar(64) NOT NULL DEFAULT '',
  `mit_width` smallint unsigned NOT NULL DEFAULT 1600,
  `mit_height` smallint unsigned NOT NULL DEFAULT 1600,
  `mit_ratio` varchar(8) NOT NULL DEFAULT 'free',
  `mit_max_items` smallint unsigned NOT NULL DEFAULT 1,
  `mit_shape` varchar(10) NOT NULL DEFAULT 'rounded',
  `mit_view` varchar(10) NOT NULL DEFAULT 'tiles',
  `mit_minpx` smallint unsigned NOT NULL DEFAULT 64,
  `mit_sort` smallint NOT NULL DEFAULT 0,
  `mit_enabled` tinyint(1) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`mit_code`),
  KEY `mit_sort` (`mit_sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Images of market items
CREATE TABLE IF NOT EXISTS `cot_marketimages` (
  `mim_id` int unsigned NOT NULL AUTO_INCREMENT,
  `mim_itemid` int unsigned NOT NULL DEFAULT 0,
  `mim_type` varchar(32) NOT NULL,
  `mim_file` varchar(255) NOT NULL DEFAULT '',
  `mim_width` smallint unsigned NOT NULL DEFAULT 0,
  `mim_height` smallint unsigned NOT NULL DEFAULT 0,
  `mim_alt` varchar(160) NOT NULL DEFAULT '',
  `mim_active` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `mim_sort` int NOT NULL DEFAULT 0,
  `mim_hash` char(40) NOT NULL DEFAULT '',
  `mim_src` varchar(40) NOT NULL DEFAULT '',
  `mim_token` char(32) NOT NULL DEFAULT '',
  `mim_userid` int unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`mim_id`),
  KEY `item_type` (`mim_itemid`, `mim_type`, `mim_active`, `mim_sort`),
  KEY `draft` (`mim_token`, `mim_userid`),
  KEY `mim_src` (`mim_src`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
