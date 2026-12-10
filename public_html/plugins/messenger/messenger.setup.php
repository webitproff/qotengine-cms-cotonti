<?php
/* ====================
[BEGIN_COT_EXT]
Code=messenger
Name=Messenger
Description=Telegram-style messenger: dialogs, group chats by invitation, unread counter in the header, persistent popups
Version=1.5.3
Date=2026-12-07
Author=webitproff
Copyright=webitproff
Notes=BSD
Auth_guests=
Lock_guests=RW12345A
Auth_members=RW
Lock_members=12345
[END_COT_EXT]

[BEGIN_COT_EXT_CONFIG]
max_len=01:select:256,512,1024:1024:Max message length (characters)
flood_seconds=02:select:0,1,2,3,5:1:Minimum interval between messages of one user (seconds)
max_members=03:select:5,10,20,50,100:20:Max members in a group chat
poll_seconds=04:select:10,15,30,60:10:Server check interval (seconds, never less than 10)
sounds=05:radio:0,1:1:Telegram-like sounds (users can still switch them off)
popups=06:radio:0,1:1:Popup notifications in the bottom right corner
pwd_allow=07:radio:0,1:1:Allow users to protect their dialogs with a personal password (every user decides himself)
support_uid=08:text::1:ID of the user (administrator) the round message button leads to
mail_admin=09:radio:0,1:1:E-mail the administrator when a message stays unread
mail_admin_min=10:select:0,5,10,15,30,60:0:Minutes before the administrator is e-mailed about an unread message (0 = at once, when the message is sent)
mail_users=11:radio:0,1:1:E-mail other users once when they have unread messages
mail_users_min=12:select:15,30,60,180,720:60:Minutes before other users are e-mailed about unread messages
mail_admin_online=13:radio:0,1:0:Send the e-mail to the administrator also while he is online (0 = only when he is not on the site)
[END_COT_EXT_CONFIG]
==================== */
defined('COT_CODE') or die('Wrong URL.');

/* File: messenger.setup.php */
/* Path: plugins/messenger/messenger.setup.php */
