<?php
/* ====================
[BEGIN_COT_EXT]
Code=tpleditor
Name=Template Editor
Category=administration
Description=Edit .tpl files (theme, admin theme, plugins, modules) directly in admin panel with CodeMirror
Version=1.0.0
Date=2026-Nov-01
Author=webitproff
Copyright=(c) 2026 webitproff
Notes=
Auth_guests=
Lock_guests=RW12345A
Auth_members=
Lock_members=RW12345A
Requires_modules=
Requires_plugins=
Recommends_modules=
Recommends_plugins=
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
edit_themes=01:radio:0:1:1:Allow editing theme templates
edit_admin=02:radio:0:1:1:Allow editing admin theme templates
edit_plugins=03:radio:0:1:1:Allow editing plugin templates
edit_modules=04:radio:0:1:1:Allow editing module templates
[END_COT_EXT_CONFIG]
==================== */

// plugins/tpleditor/tpleditor.setup.php

defined('COT_CODE') or die('Wrong URL.');