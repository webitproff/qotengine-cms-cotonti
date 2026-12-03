<?php
/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.install.php
 *
 * Path:     plugins/marketimages/setup/marketimages.install.php
 * Purpose:  Runs after the SQL install: seeds the default image types (cover, photo tiles, slider)
 *           and prepares the protected upload directory.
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

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('marketimages', 'plug');

cot_marketimages_seed_types();
cot_marketimages_ensure_dir();
