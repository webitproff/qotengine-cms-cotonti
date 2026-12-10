<!-- File: README.md -->
<!-- Path: plugins/messenger/README.md -->
# Messenger 1.5.3 for Cotonti

Telegram-style messenger: personal dialogs, group chats by invitation, unread counter in the header, persistent popups, replies, deleting own messages, code blocks, optional personal access password.

## What changed in 1.5.3
New crontools task **`messenger.purge`** (hook file `messenger.crontools.php`, cron `30 3 * * *`, timeout 300 s, 2 retries): once a day it deletes messages older than 90 days, in portions of 1000 rows. The newest message of each chat is always kept, so the unread counters stay correct. Closed popup notifications older than the limit are removed too. The number of days is the task argument `days` (crontools -> task -> Edit -> Arguments, e.g. `{"days": 180}`). **Press "Update"** in Administration -> Extensions so the hook is registered.

## What changed in 1.5.2
The delayed e-mail (without crontools) is started by the background check of an open messenger page (`messenger.ajax.php`, action sync) and runs at once in that request, once a minute for the whole site. The earlier way (a flag executed by the hook "shutdown") does not run in these background requests, so a message that arrived while the administrator was online was never e-mailed after he left. The online window is 2 minutes. When the e-mail is postponed because the administrator is online, a line is written to the PHP error log.

## What changed in 1.5.0
New setting **`mail_admin_online`** (radio, default 0): "Send the e-mail to the administrator also while he is online". With 0 the administrator is e-mailed only when he is NOT on the site: he counts as online for 3 minutes after the last page view or background check of the messenger on any of his open pages (`msgr_presence_touch()` in `msgr_sync()`, stored in `msgr_meta` as `seen_admin`, written at most once per 20 seconds; a hidden tab checks at least once a minute). A message that arrives while he is online is not announced; if he leaves without reading it, the e-mail is sent by the next periodic run (the crontools task `messenger.mail` every 5 minutes, or a page view of anybody without crontools). With 1 everything works as before. The delay `mail_admin_min` applies in both cases.

## What changed in 1.4.5
**E-mail to the administrator at once (delay 0) now works without crontools and without any hook registration.** Before, the plugin relied on its hook files (`messenger.notify.php`, then `messenger.shutdown.php`); when one of them was not registered the e-mail was only sent by the next page view of anybody (for example when the administrator logged in). Now `msgr_hook_new_done()` calls `msgr_notify_event()` itself: in the request that stored the message the administrator is e-mailed right away (own lock `mail_event`, 5 seconds, independent of everything else). The file `messenger.notify.php` is only a sample of a hook reaction now. The visit-driven run remains as a safety net for other delays and for the digest of ordinary users.

## What changed in 1.4.4
Sound again goes through ONE Web Audio context that is created when the page loads (as in versions before 1.4.1), but the sounds come from the files in `sounds/` (decoded at once). The first sound of a page is no longer lost, nothing is scheduled on a suspended context, and the sound plays the moment the message arrives whenever the browser allows the page to make sound. Firefox: lock icon in the address bar -> Permissions -> Autoplay -> Allow Audio and Video (once for the site). About the real cause of "no sound while crontools is on": crontools 1.0.0 printed a PHP error into the answers of the background requests of the messenger (every minute), the answer could not be read and the new message was never noticed; fixed in crontools 1.0.1.

## What changed in 1.4.3
1. **E-mail to the administrator without crontools did not work** with `mail_admin_min` = 0: the event used the same one-minute time lock as the periodic run of page views, which another page view had often just taken, so the run was refused. The event now has its own lock (`mail_event`, 5 seconds) and works with or without crontools.
2. **Sound after a click on the round button.** The button is a link: the page changed at once and cut the sound that had been waiting for the first click. Such a sound is now dropped (the dialog opens and shows the message). Instead, for the administrator: a desktop notification (the operating system plays its own sound; the browser asks for permission once, on the first click on the page and remembers it) when the page is in the background or has not been touched yet; a hint "sound blocked by the browser"; the blinking title.
3. **Make the sound 100 % reliable (browser setting, once):** in Chrome open the lock icon left of the address -> Site settings -> Sound -> Allow. Chrome then never blocks the sound of this site, also after a reload and without a click.

## What changed in 1.4.2
The administrator can be e-mailed **at once**: setting `mail_admin_min` = 0 (new default). The moment a message is stored (hook `messenger.new.add.done`) the e-mail is sent in that same request after the page was delivered; no waiting for a schedule, a visitor or a system cron. Other delays (5-60 min) and the digest for ordinary users are still done by the crontools task `messenger.mail`. An existing site keeps its stored value: change the setting to 0 after pressing "Update".

## What changed in 1.4.1
1. **Sound is played from files** in `sounds/` (mp3, fixed names; replace a file by another one with the same name to change a sound): `01-incoming` (message in another dialog), `02-incoming-admin` (the same for the administrator = user `support_uid`: a short SMS-style beep sequence, played twice), `03-inchat` (message in the open dialog), `04-sent`, `05-invite`, `06-error`, `07-click`. If a file cannot be loaded, the old synthesised sound is used. The sounds are original (not a copy of any phone ringtone).
2. **Cut-off sound fixed.** Browsers forbid sound on a page until the visitor has touched it once. The old code scheduled notes on a suspended audio clock, so they were heard as a scrap after the next click. Now a refused sound is remembered and played completely on the first touch (click, key, tap) of the page; until then the page title blinks "(!)". After a page reload the administrator has to touch the page once - a browser rule that no script can bypass.
3. The administrator also hears new messages of the dialog that is open when the tab is in the background.
4. **E-mail without crontools:** the run was registered with `register_shutdown_function`, i.e. after Cotonti had closed the database, so it could not work. It now runs from the new hook file `messenger.shutdown.php` (`Hooks=shutdown`). **Press "Update"** so it is registered.
5. Needs crontools 1.0.1: before it, passive tasks (including `messenger.mail`) failed with "Failed opening required" and were never run.

## What changed in 1.4.0
Integration with the plugin **crontools** (install it first, Administration -> Extensions):
1. New hook file `messenger.crontools.php` (`Hooks=crontools.register`) registers the task **`messenger.mail`** (cron `*/5 * * * *`, timeout 120 s, 2 retries). The task runs `msgr_notify_run()`: the administrator (`support_uid`) gets one e-mail per sender dialog with the number of unread messages and the text of the **first and the last** unread message; every other user with unread messages gets **one** digest e-mail and nothing more until he reads it. Schedule, retries, failure mails and the run log are managed in crontools (Administration -> Other -> crontools).
2. While crontools is active the visit-driven run of messenger (footer and `messenger.new.add.done`) is switched off (`msgr_notify_via_crontools()`); without crontools the 1.3.0 behaviour remains.
3. The round button and the dialog are unchanged: the id comes only from `support_uid`, opening is a non-mutating GET (`m=new&u=`), messages are sent by POST with the token, access to the dialog is checked on the server for every request.
4. **After copying the files press "Update" in Administration -> Extensions -> Messenger** so that the new hook file is registered. Needs crontools 1.0.0 with the guest-visibility fix (`crontools_hook_files()`), since messenger has no guest rights.

## What changed in 1.3.0
1. **The round message button (`msgr-fab`) leads to the dialog with the administrator.** Setting `support_uid` (default 1) is the ID of that user. The address is built by the server only (`msgr_support_url()`, `urls.support` in `window.MSGR_BOOT`) as `?e=messenger&m=new&u=<support_uid>`: an existing dialog is opened, otherwise the empty dialog with the first message field. The id is never taken from the request; a missing, blocked or non-existent account makes the button open the chat list as before; the administrator himself gets the chat list. Template line: `tpl/messenger.widget.tpl`, template `msgr-t-fab` (`href="{MSGR_SUPPORT_URL}"`, `title="{L_SUPPORT_TITLE}"`). The button is shown as before: only when the theme has no `{HEADER_MESSENGER}` link.
2. **New hook `messenger.new.add.done`** - called after a text message is stored (in `msgr_send()` and `msgr_start()`, after the commit; a failing hook file never breaks sending). Hook files see `$msgrEvent` (`chat_id`, `from_id`, `msg_id`, `text`, `ts`). The business logic of the plugin is attached the same way: `messenger.notify.php` (`Hooks=messenger.new.add.done`).
3. **E-mail notifications about unread messages** (`inc/messenger.notify.php`):
   - the administrator gets one e-mail per dialog when a message stays unread for `mail_admin_min` minutes (default 15): who wrote, how many messages, the first and the last unread text, links to the profile and to the dialog;
   - every other user gets one digest e-mail (all dialogs in one letter) after `mail_users_min` minutes (default 60) of unread messages;
   - nobody is e-mailed again until he has read what was announced (`members.mail_msg`); muted dialogs, invitations, system lines, deleted messages and messages older than 7 days are never announced;
   - at most 20 e-mails per run, at most one run per minute for the whole site (time lock in the new table `msgr_meta`); plain text only, control characters and angle brackets are removed, subject and names cannot carry line breaks;
   - Cotonti has no cron: a run starts after a message is sent and in the footer of any page view (guests included), and is executed after the page was delivered where the server allows it (`fastcgi_finish_request`). On a site with no visitors nothing is sent until somebody opens a page.
   - switches: `mail_admin`, `mail_users`; delays: `mail_admin_min` (5/10/15/30/60), `mail_users_min` (15/30/60/180/720).
4. Database: column `members.mail_msg`, table `msgr_meta`. The update marks every existing message as announced (no flood of old e-mails).

## What changed in 1.2.0
1. **End-to-end encryption removed completely** (code, settings, keys, tables' columns). Messages are stored as plain text.
2. **Access password is a personal choice.** The setting `pwd_allow` only *allows* users to protect their dialogs. Each user decides in the messenger settings (gear icon) whether to set a password. With a password the messenger page asks for it at every opening; without one nothing is asked. Removing or changing the password needs the current one. An administrator can reset a forgotten password (Admin -> Other -> Messenger). If `pwd_allow` is switched off, nobody is asked (existing hashes are kept and work again when it is switched on).
3. **Markup moved out of JavaScript.** `js/messenger.js` no longer builds HTML: all interface pieces live in `tpl/messenger.widget.tpl` (`<template id="msgr-t-NAME">`), the password form in `tpl/messenger.app.tpl`, icons are an SVG sprite in the template, smileys and name colours come from PHP (`msgr_smileys()`, `msgr_boot()`), the smiley replacement is also done on the server.
   What must stay in JS: polling and re-drawing, Web Audio sounds, the unlock token (tab memory), drafts/scroll, the optimistic "sending" bubble, ``` splitting for that bubble, second-click confirmations.

## Update from 1.0.0 / 1.1.0 / 1.2.0
After copying the files open the plugin in Admin -> Extensions and press Update (this also registers the new hook file `messenger.notify.php`); then press "Update database" in Admin -> Other -> Messenger if the page reports a missing column or table, and set `support_uid` and the e-mail settings.
Copy the folder over the old one and run the update in Admin -> Extensions (or press "Update database" in Admin -> Other -> Messenger).
**The migration deletes the encrypted chats of 1.1.0** (they cannot be read without the browser keys) and drops the encryption columns. Make a database dump first if you had encrypted chats. Obsolete settings `e2e` and `pwd_gate` may stay in the config table; they are ignored.

## Install
Copy `plugins/messenger`, install in Admin -> Extensions. Templates tags: `{HEADER_MESSENGER}`, `{HEADER_MESSENGER_URL}` (header.tpl), `{USERS_DETAILS_MESSENGER}`, `{USERS_DETAILS_MESSENGER_URL}` (users.details.tpl); the theme footer must output `{FOOTER_RC}`.
Copy `tpl/messenger.widget.tpl` into your theme as `themes/<theme>/plugins/messenger/messenger.widget.tpl` to restyle the markup (check that your Cotonti version looks for plugin templates there).

## Files
`messenger.setup.php`, `messenger.notify.php`, `messenger.ajax.php`, `messenger.footer.php`, `messenger.header.php`, `messenger.header.tags.php`, `messenger.users.php`, `messenger.admin.php`, `inc/*` (logic), `tpl/*`, `js/messenger.js`, `css/messenger.css`, `lang/*`, `setup/*`.

## Settings
`max_len`, `flood_seconds`, `max_members`, `poll_seconds` (never below 10 s), `sounds`, `popups`, `pwd_allow`, `support_uid`, `mail_admin`, `mail_admin_min`, `mail_users`, `mail_users_min`.
