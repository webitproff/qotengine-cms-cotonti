<!-- File: README.md -->
<!-- Path: plugins/messenger/README.md -->
# Messenger 1.2.0 for Cotonti

Telegram-style messenger: personal dialogs, group chats by invitation, unread counter in the header, persistent popups, replies, deleting own messages, code blocks, optional personal access password.

## What changed in 1.2.0
1. **End-to-end encryption removed completely** (code, settings, keys, tables' columns). Messages are stored as plain text.
2. **Access password is a personal choice.** The setting `pwd_allow` only *allows* users to protect their dialogs. Each user decides in the messenger settings (gear icon) whether to set a password. With a password the messenger page asks for it at every opening; without one nothing is asked. Removing or changing the password needs the current one. An administrator can reset a forgotten password (Admin -> Other -> Messenger). If `pwd_allow` is switched off, nobody is asked (existing hashes are kept and work again when it is switched on).
3. **Markup moved out of JavaScript.** `js/messenger.js` no longer builds HTML: all interface pieces live in `tpl/messenger.widget.tpl` (`<template id="msgr-t-NAME">`), the password form in `tpl/messenger.app.tpl`, icons are an SVG sprite in the template, smileys and name colours come from PHP (`msgr_smileys()`, `msgr_boot()`), the smiley replacement is also done on the server.
   What must stay in JS: polling and re-drawing, Web Audio sounds, the unlock token (tab memory), drafts/scroll, the optimistic "sending" bubble, ``` splitting for that bubble, second-click confirmations.

## Update from 1.0.0 / 1.1.0
Copy the folder over the old one and run the update in Admin -> Extensions (or press "Update database" in Admin -> Other -> Messenger).
**The migration deletes the encrypted chats of 1.1.0** (they cannot be read without the browser keys) and drops the encryption columns. Make a database dump first if you had encrypted chats. Obsolete settings `e2e` and `pwd_gate` may stay in the config table; they are ignored.

## Install
Copy `plugins/messenger`, install in Admin -> Extensions. Templates tags: `{HEADER_MESSENGER}`, `{HEADER_MESSENGER_URL}` (header.tpl), `{USERS_DETAILS_MESSENGER}`, `{USERS_DETAILS_MESSENGER_URL}` (users.details.tpl); the theme footer must output `{FOOTER_RC}`.
Copy `tpl/messenger.widget.tpl` into your theme as `themes/<theme>/plugins/messenger/messenger.widget.tpl` to restyle the markup (check that your Cotonti version looks for plugin templates there).

## Files
`messenger.setup.php`, `messenger.ajax.php`, `messenger.footer.php`, `messenger.header.php`, `messenger.header.tags.php`, `messenger.users.php`, `messenger.admin.php`, `inc/*` (logic), `tpl/*`, `js/messenger.js`, `css/messenger.css`, `lang/*`, `setup/*`.

## Settings
`max_len`, `flood_seconds`, `max_members`, `poll_seconds` (never below 10 s), `sounds`, `popups`, `pwd_allow`.
