/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.uninstall.sql
 *
 * Path:     plugins/marketimages/setup/marketimages.uninstall.sql
 * Purpose:  Drops the plugin tables. The files in attach_market/ are NOT deleted (user data is never removed silently).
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

DROP TABLE IF EXISTS `cot_marketimages`;
DROP TABLE IF EXISTS `cot_marketimages_types`;
