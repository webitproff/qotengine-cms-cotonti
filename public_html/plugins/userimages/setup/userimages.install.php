<?php
 
/**
 * Avatar and photo for users plugin for Cotonti v1.+, PHP v8.5, MySQL-8.4
 *
 * Filename: userimages.install.php
 *
 * Path:     plugins/toc_page/userimages.install.php
 * Purpose:  
 *           
 *
 * Source and updates   https://github.com/webitproff/userimages
 *
 * Date: Nov 23, 2026
 *
 * @package userimages
 * @version 1.4.5
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL');

require_once cot_incfile('userimages', 'plug');

cot_userimages_config_add('avatar', 100, 100, 'fit', true);
cot_userimages_config_add('photo', 200, 300, 'fit', true);
