<?php
/* ====================
  [BEGIN_COT_EXT]
  Hooks=recentitems.tags
  [END_COT_EXT]
  ==================== */

defined('COT_CODE') or die('Wrong URL');

if (cot_plugin_active('recentitems')) {
	require_once cot_incfile('recentitems', 'plug');
	$metaDesc = Cot::$cfg['plugin']['recentitemsmetadesc']['textfromconfig'];
	Cot::$out['desc'] = $metaDesc;
}
