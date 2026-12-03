<?php
/**
 * Page images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: pageimages.install.php
 *
 * Path:     plugins/pageimages/setup/pageimages.install.php
 * Purpose:  Runs after the SQL install: seeds the default image types (cover, photo tiles, slider)
 *           and prepares the protected upload directory.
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

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('pageimages', 'plug');

cot_pageimages_seed_types();
cot_pageimages_ensure_dir();
