/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.uninstall.sql
 *
 * Path:     plugins/pageimages/setup/pageimages.uninstall.sql
 * Purpose:  Drops the plugin tables. The files in attach_pages/ are NOT deleted (user data is never removed silently).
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

DROP TABLE IF EXISTS `cot_pageimages`;
DROP TABLE IF EXISTS `cot_pageimages_types`;
