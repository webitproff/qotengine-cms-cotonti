<?php
defined('COT_CODE') or die('Wrong URL.');

$L['hidecontent']                       = 'Hide Content';
$L['info_name']                         = 'Hide Content';
$L['info_desc']                         = 'Hides part of the page content from regular visitors by a list of user IDs';

$L['hidecontent_hide_text_block']       = 'This text block is hidden from regular visitors';
$L['hidecontent_hide_text_block_new']   = 'This text block is hidden from regular visitors';

$L['hidecontent_alert_html']            = '
<div class="gradient-border gradient-border-about-figure p-4 my-4">
	<div class="d-flex align-items-center">
		<div class="me-3">
			<i class="fa-solid fa-shop-lock fa-2xl text-warning"></i>
		</div>
		<div class="text-dark">
			<div>{MESSAGE}</div>
			<span>To get access, <a href="https://t.me/webitproff" target="_blank" rel="noopener noreferrer">
				contact the administrator.</span>
			</a>
		</div>
	</div>
</div>';
$L['hidecontent_alert_new_html']        = '<div class="alert alert-warning text-center my-4"><p>{MESSAGE}</p></div>';

$L['cfg_hidecontent_alert_html']        = 'HTML template for [hidecontent]. {MESSAGE} — localized text. If empty, the value from the language file is used.';
$L['cfg_hidecontent_alert_new_html']    = 'HTML template for [newhidecontent]. {MESSAGE} — localized text. If empty, the value from the language file is used.';