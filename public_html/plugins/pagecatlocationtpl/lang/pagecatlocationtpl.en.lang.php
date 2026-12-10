<?php
/**
 * Page Category Location Templates - English language file
 *
 * Filename: pagecatlocationtpl.en.lang.php
 * Path:     plugins/pagecatlocationtpl/lang/pagecatlocationtpl.en.lang.php
 *
 * Date: Nov 25, 2026
 *
 * @package pagecatlocationtpl
 * @version 1.0.1
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */

defined('COT_CODE') or die('Wrong URL.');

$L['info_name'] = 'Page Category Location Templates';
$L['info_desc'] = 'Custom header and footer templates (header/footer.page.{cat}[.pagehasid].tpl) for page lists and single pages of a chosen Page category';

$L['cfg_enable_header'] = ['Replace the header', 'header.page.{cat}.tpl (category list) and header.page.{cat}.pagehasid.tpl (single page)'];
$L['cfg_enable_footer'] = ['Replace the footer', 'footer.page.{cat}.tpl (category list) and footer.page.{cat}.pagehasid.tpl (single page)'];
$L['cfg_page_fallback'] = ['Single page falls back to the category template', 'If .pagehasid template is missing, header/footer.page.{cat}.tpl is used for single pages too'];
$L['cfg_inherit_parents'] = ['Inherit templates from parent categories', 'If a category has no template of its own, look for one in its parent categories (nearest first)'];
$L['cfg_footer_reset_ext'] = ['Reset Cot::$env[\'ext\'] when the footer is replaced', 'Same technique as in the Market module; turn off only if other plugins in the footer depend on ext'];
