<?php
/**
 * File: messenger.en.lang.php
 * Path: plugins/messenger/lang/messenger.en.lang.php
 * Messenger plugin - English language file.
 * Plural forms in JS strings are separated by "|": one|other.
 */
defined('COT_CODE') or die('Wrong URL.');

// Plugin info and config labels
$L['info_name'] = 'Messenger';
$L['info_desc'] = 'Telegram-style messenger: dialogs, group chats by invitation, header counter, popup notifications';
$L['cfg_max_len'] = 'Max message length (characters)';
$L['cfg_flood_seconds'] = 'Minimum interval between messages of one user (seconds)';
$L['cfg_max_members'] = 'Max members in a group chat';
$L['cfg_poll_seconds'] = 'How often to check for new messages (seconds; never more often than every 10 seconds)';
$L['cfg_sounds'] = 'Telegram-like sounds (users can switch them off)';
$L['cfg_popups'] = 'Popup notifications in the bottom right corner';

// General
$L['msgr_title'] = 'Messenger';
$L['msgr_group'] = 'Group chat';
$L['msgr_hdr_link'] = 'Messages';
$L['msgr_loading'] = 'Loading…';
$L['msgr_need_js'] = 'The messenger needs JavaScript.';
$L['msgr_login_required'] = 'Please sign in to use the messenger.';
$L['msgr_btn_login'] = 'Sign in';
$L['msgr_btn_write'] = 'Send a message';
$L['msgr_locale'] = 'en-US';

// Errors
$L['msgr_err_auth'] = 'Please sign in.';
$L['msgr_err_access'] = 'You have no access to this chat.';
$L['msgr_err_unknown'] = 'Something went wrong. Please try again.';
$L['msgr_err_network'] = 'No connection to the server.';
$L['msgr_err_empty'] = 'Empty message.';
$L['msgr_err_long'] = 'The message is too long.';
$L['msgr_err_flood'] = 'Not so fast! Wait a second.';
$L['msgr_err_self'] = 'You cannot write to yourself.';
$L['msgr_err_no_user'] = 'User not found or unavailable.';
$L['msgr_err_no_chat'] = 'Chat not found.';
$L['msgr_err_no_invite'] = 'The invitation is no longer valid.';
$L['msgr_err_already'] = 'This user is already in the chat.';
$L['msgr_err_already_invited'] = 'This user has already been invited.';
$L['msgr_err_full'] = 'The chat already has the maximum number of members.';
$L['msgr_err_leave_dm'] = 'You cannot leave a personal dialog.';

// Service lines in chats
$L['msgr_sys_invite'] = '{a} invited {b}';
$L['msgr_sys_join'] = '{a} joined the chat';
$L['msgr_sys_left'] = '{a} left the chat';
$L['msgr_sys_declined'] = '{a} declined the invitation';
$L['msgr_sys_rename'] = '{a} renamed the chat to "{t}"';
$L['msgr_sys_group'] = '{a} turned the dialog into a group chat';

// Interface (JS)
$L['msgr_search'] = 'Search';
$L['msgr_sound'] = 'Sounds';
$L['msgr_back'] = 'Back';
$L['msgr_emoji'] = 'Emoji';
$L['msgr_placeholder'] = 'Write a message…';
$L['msgr_send'] = 'Send';
$L['msgr_cancel'] = 'Cancel';
$L['msgr_close'] = 'Close';
$L['msgr_save'] = 'Save';
$L['msgr_info'] = 'Chat info';
$L['msgr_invite'] = 'Invite';
$L['msgr_mute'] = 'Mute notifications';
$L['msgr_unmute'] = 'Unmute notifications';
$L['msgr_muted_on'] = 'Notifications of this chat are off';
$L['msgr_muted_off'] = 'Notifications of this chat are on';
$L['msgr_leave'] = 'Leave chat';
$L['msgr_leave_confirm'] = 'Really leave?';
$L['msgr_you'] = 'You';
$L['msgr_you_member'] = 'you';
$L['msgr_today'] = 'Today';
$L['msgr_yesterday'] = 'Yesterday';
$L['msgr_online'] = 'online';
$L['msgr_typing'] = 'typing';
$L['msgr_waiting'] = 'waiting to join';
$L['msgr_seen_today'] = 'last seen today at {time}';
$L['msgr_seen_yesterday'] = 'last seen yesterday at {time}';
$L['msgr_seen_recent'] = 'last seen recently';
$L['msgr_seen_long'] = 'last seen a long time ago';
$L['msgr_members_n'] = '{n} member|{n} members';
$L['msgr_online_n'] = '{n} online';
$L['msgr_members_title'] = 'Members: {n}';
$L['msgr_invited_pending'] = 'Invited, not joined yet';
$L['msgr_group_name'] = 'Chat name';
$L['msgr_select_chat'] = 'Select a chat to start messaging';
$L['msgr_no_chats'] = 'No chats yet. Find a person with search or press "Send a message" on a profile.';
$L['msgr_no_messages'] = 'No messages here yet';
$L['msgr_nothing_found'] = 'Nothing found';
$L['msgr_people'] = 'People';
$L['msgr_write_first'] = 'Write the first message';
$L['msgr_write_first_hint'] = 'Write the first message to {name} - a personal chat appears after sending';
$L['msgr_new_dialog'] = 'new dialog';
$L['msgr_write_to'] = 'Write to {name}';
$L['msgr_sent_ok'] = 'Message sent';
$L['msgr_open_chat'] = 'Open chat';
$L['msgr_load_earlier'] = 'Show earlier messages';
$L['msgr_unread_messages'] = 'Unread messages';
$L['msgr_invitations'] = 'Invitations';
$L['msgr_invited_title'] = 'You were invited to a chat';
$L['msgr_invited_text'] = '{by} invites you to the chat "{title}"';
$L['msgr_invited_ok'] = '{name} was invited';
$L['msgr_invite_title'] = 'Invite to chat';
$L['msgr_invite_hint'] = 'Start typing a nickname or login. The person gets a notification and can join.';
$L['msgr_invite_hint_dm'] = 'Start typing a nickname or login. The dialog becomes a group chat and the invited person sees the history after joining.';
$L['msgr_invite_search'] = 'Nickname or login (2+ characters)';
$L['msgr_btn_join'] = 'Join';
$L['msgr_btn_decline'] = 'Decline';
$L['msgr_more_popups'] = 'and {n} more';

// Admin
$L['msgr_admin_title'] = 'Messenger - management';
$L['msgr_admin_f_all'] = 'All';
$L['msgr_admin_t_dm'] = 'Personal';
$L['msgr_admin_t_group'] = 'Group';
$L['msgr_admin_s_chats'] = 'Chats';
$L['msgr_admin_s_groups'] = 'Groups';
$L['msgr_admin_s_msgs'] = 'Messages';
$L['msgr_admin_s_day'] = 'Last 24 h';
$L['msgr_admin_s_invites'] = 'Pending invites';
$L['msgr_admin_old_90'] = 'Удалить сообщения старше 90 дней';
$L['msgr_admin_old_365'] = 'Удалить сообщения старше года';
$L['msgr_admin_empty'] = 'Delete empty chats';
$L['msgr_admin_notifs'] = 'Clean closed notifications';
$L['msgr_admin_confirm'] = 'Run the cleanup?';
$L['msgr_admin_old_done'] = 'Messages deleted';
$L['msgr_admin_empty_done'] = 'Empty chats deleted';
$L['msgr_admin_notifs_done'] = 'Notifications deleted';
$L['msgr_admin_col_type'] = 'Type';
$L['msgr_admin_col_title'] = 'Title';
$L['msgr_admin_col_owner'] = 'Creator';
$L['msgr_admin_col_members'] = 'Members';
$L['msgr_admin_col_msgs'] = 'Messages';
$L['msgr_admin_col_last'] = 'Last';
$L['msgr_admin_delete'] = 'Delete';
$L['msgr_admin_delete_confirm'] = 'Delete the chat with all messages?';
$L['msgr_admin_deleted'] = 'Chat deleted.';
$L['msgr_admin_no_chats'] = 'No chats.';
$L['msgr_admin_top'] = 'Most active';

// ---- version 1.2.0: replies, deleting, code blocks, personal access password
$L['cfg_pwd_allow'] = 'Allow users to protect their dialogs with a personal password (every user decides: with a password it is asked, without one it is not)';
$L['msgr_code_tag'] = '[code]';
$L['msgr_new_message'] = 'New message';
$L['msgr_reply'] = 'Reply';
$L['msgr_cancel_reply'] = 'Cancel reply';
$L['msgr_reply_not_loaded'] = 'The original message is further up, load earlier messages.';
$L['msgr_msg_deleted'] = 'Message deleted';
$L['msgr_delete_msg'] = 'Delete my message';
$L['msgr_confirm_q'] = 'Delete?';
$L['msgr_del_all_title'] = 'Delete all my messages in the open dialog';
$L['msgr_del_all_done'] = 'Messages deleted: {n}';
$L['msgr_copy'] = 'Copy';
$L['msgr_copied'] = 'Copied';
$L['msgr_continue'] = 'Continue';
$L['msgr_settings'] = 'Settings';
$L['msgr_gate_title'] = 'Enter your password';
$L['msgr_gate_lead'] = 'You have protected your dialogs with a password. It is asked every time this page is opened.';
$L['msgr_gate_password'] = 'Access password';
$L['msgr_gate_open'] = 'Open dialogs';
$L['msgr_pwd_new'] = 'New password';
$L['msgr_pwd_old'] = 'Current password';
$L['msgr_pwd_repeat'] = 'Repeat the password';
$L['msgr_pwd_mismatch'] = 'Passwords do not match.';
$L['msgr_pwd_saved'] = 'Password saved.';
$L['msgr_pwd_set'] = 'Set password';
$L['msgr_pwd_change'] = 'Change password';
$L['msgr_pwd_remove'] = 'Remove password';
$L['msgr_pwd_removed'] = 'Password removed.';
$L['msgr_pwd_wait'] = 'Please wait about {n} min.';
$L['msgr_pwd_left'] = 'Attempts left: {n}.';
$L['msgr_set_pwd_note_none'] = 'No password is set: your dialogs open without one. You can protect them with a password; it will then be asked every time the messenger page is opened.';
$L['msgr_set_pwd_note_has'] = 'A password is set and is asked every time the messenger page is opened. If you forget it, the administrator can reset it.';
$L['msgr_set_pwd_title'] = 'Access password for dialogs';
$L['msgr_err_pwd_short'] = 'The password is too short (at least 8 characters).';
$L['msgr_err_pwd_long'] = 'The password is too long (72 bytes at most).';
$L['msgr_err_pwd_none'] = 'No password has been set yet.';
$L['msgr_err_pwd_wait'] = 'Too many wrong attempts.';
$L['msgr_err_pwd_wrong'] = 'Wrong password.';
$L['msgr_err_pwd_off'] = 'Setting a password is disabled by the administrator.';
$L['msgr_err_locked'] = 'Dialogs are locked: enter the access password.';
$L['msgr_err_del'] = 'This message cannot be deleted.';
$L['msgr_admin_on'] = 'on';
$L['msgr_admin_off'] = 'off';
$L['msgr_admin_schema_old'] = 'The database does not match version 1.3.0. Missing or obsolete:';
$L['msgr_admin_migrate'] = 'Update the database';
$L['msgr_admin_migrated'] = 'Database updated';
$L['msgr_admin_pwd_title'] = 'Dialog access passwords';
$L['msgr_admin_pwd_help'] = 'A reset removes the access password of the user (for example a forgotten one): the dialogs open without a password and the user may set a new one in the messenger settings. Conversations are not touched. Tabs that are already unlocked stay unlocked until 12 hours of inactivity.';
$L['msgr_admin_pwd_search'] = 'User name or ID';
$L['msgr_admin_pwd_find'] = 'Find';
$L['msgr_admin_pwd_user'] = 'User';
$L['msgr_admin_pwd_state'] = 'State';
$L['msgr_admin_pwd_date'] = 'Date';
$L['msgr_admin_pwd_set'] = 'password set';
$L['msgr_admin_pwd_none'] = 'no password';
$L['msgr_admin_pwd_was_reset'] = 'reset by administrator';
$L['msgr_admin_pwd_reset'] = 'Reset password';
$L['msgr_admin_pwd_confirm'] = 'Reset this user\'s password?';
$L['msgr_admin_pwd_reset_done'] = 'Password of user #%d was reset, they will set a new one.';
$L['msgr_admin_pwd_empty'] = 'No passwords yet.';
$L['msgr_admin_mode_allow'] = 'Personal passwords allowed';
$L['msgr_admin_pwd_users'] = 'Users with a password';

// ---- version 1.3.0: round button -> dialog with the administrator, e-mail notifications about unread messages
$L['cfg_support_uid'] = 'ID of the user (administrator) the round message button leads to';
$L['cfg_mail_admin'] = 'E-mail the administrator when a message stays unread';
$L['cfg_mail_admin_min'] = 'Minutes before the administrator is e-mailed about an unread message (0 = at once, when the message is sent)';
$L['cfg_mail_users'] = 'E-mail other users once when they have unread messages';
$L['cfg_mail_users_min'] = 'Minutes before other users are e-mailed about unread messages';
$L['msgr_support_title'] = 'Write to the administrator';
$L['msgr_admin_mail_adm_subject'] = '{site}: message from {name} unread for {min} min.';
$L['msgr_admin_mail_adm_body'] = "On \"{site}\" the user {name} (ID {id}) sent you {cnt} messages. They have been unread for {min} min.\n\nProfile: {profile}\n\nFirst unread ({first_time}):\n{first}\n\nLatest ({last_time}):\n{last}\n\nOpen the dialog: {link}\n";
$L['msgr_admin_mail_adm_body_one'] = "On \"{site}\" the user {name} (ID {id}) sent you a message that has been unread for {min} min.\n\nProfile: {profile}\n\nMessage ({first_time}):\n{first}\n\nOpen the dialog: {link}\n";
$L['msgr_admin_mail_usr_subject'] = '{site}: you have unread messages ({cnt})';
$L['msgr_admin_mail_usr_body'] = "Hello {name}!\n\nOn \"{site}\" you have unread messages: {cnt}.\n\n{list}\n\nOpen your messages: {link}\n\nThis e-mail is sent once, until you have read your messages.\n";
$L['msgr_admin_mail_usr_item'] = '- {from}: {cnt} new, latest: "{text}"';
$L['msgr_snd_blocked'] = 'The browser blocked the sound. Click anywhere on the page or allow sound for this site in the browser settings.';
$L['cfg_mail_admin_online'] = 'Send the e-mail to the administrator also while he is online';
