<!-- BEGIN: MAIN -->
<!-- File: messenger.widget.tpl -->
<!-- Path: plugins/messenger/tpl/messenger.widget.tpl -->
<!-- Interface templates: js/messenger.js clones the <template> elements and fills the data-r elements. Keep data-r names and template ids. Blocks: BASE every page, COMPOSE profile pages, APP messenger page. -->

<!-- BEGIN: BASE -->
<div id="msgr-tpl-base" hidden>
	<template id="msgr-t-toast">
		<div class="msgr-toast" role="status" data-r="root">
			<span class="tg-ava" data-r="ava"></span>
			<div class="tb">
				<div class="tt"><span data-r="title"></span><span class="msgr-badge" data-r="cnt" hidden></span></div>
				<div class="tm" data-r="msg"></div>
				<div class="ta" data-r="acts">
					<button type="button" class="tg-btn" data-r="join">{L_BTN_JOIN}</button>
					<button type="button" class="tg-btn is-ghost" data-r="decline">{L_BTN_DECLINE}</button>
				</div>
			</div>
			<button type="button" class="tx" data-r="x" title="{L_CLOSE}" aria-label="{L_CLOSE}">&times;</button>
		</div>
	</template>
	<template id="msgr-t-note">
		<div class="msgr-toast" data-r="root" style="padding-left:1rem">
			<div class="tb">
				<div class="tm" data-r="msg"></div>
				<div class="ta" data-r="acts"><button type="button" class="tg-btn is-ghost" data-r="action"></button></div>
			</div>
			<button type="button" class="tx" data-r="x" title="{L_CLOSE}" aria-label="{L_CLOSE}">&times;</button>
		</div>
	</template>
	<template id="msgr-t-more"><div class="msgr-more" data-r="root"></div></template>
	<template id="msgr-t-fab">
		<a class="msgr-fab" data-r="root" href="{MSGR_SUPPORT_URL}" title="{L_SUPPORT_TITLE}"><span class="msgr-fab-ico"></span><span class="msgr-badge is-zero" data-msgr-badge="1">0</span></a>
	</template>
</div>
<!-- END: BASE -->

<!-- BEGIN: COMPOSE -->
<div id="msgr-tpl-compose" hidden>
	<template id="msgr-t-writebtn">
		<a class="msgr-write-btn" data-r="root" href="#"><span class="msgr-write-ico" aria-hidden="true"></span>{L_BTN_WRITE}</a>
	</template>
	<template id="msgr-t-compose">
		<div class="msgr-modal-back" data-r="root">
			<div class="msgr-modal" role="dialog" aria-modal="true">
				<h3 data-r="title"></h3>
				<textarea data-r="ta" placeholder="{L_PLACEHOLDER}"></textarea>
				<div class="foot">
					<div class="tg-count" data-r="count"></div>
					<button type="button" class="tg-btn is-ghost" data-r="close">{L_CANCEL}</button>
					<button type="button" class="tg-btn" data-r="send">{L_SEND}</button>
				</div>
			</div>
		</div>
	</template>
</div>
<!-- END: COMPOSE -->

<!-- BEGIN: APP -->
<div id="msgr-tpl-app" hidden>
	<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
		<symbol id="msgr-i-plane" viewBox="0 0 24 24"><path d="M2.5 20.5 22 12 2.5 3.5l.01 6.6L15 12 2.51 13.9z"/></symbol>
		<symbol id="msgr-i-back" viewBox="0 0 24 24"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z"/></symbol>
		<symbol id="msgr-i-adduser" viewBox="0 0 24 24"><path d="M15 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-9 0V9H4v3H1v2h3v3h2v-3h3v-2zm9 2c-2.7 0-8 1.3-8 4v2h16v-2c0-2.7-5.3-4-8-4z"/></symbol>
		<symbol id="msgr-i-bell" viewBox="0 0 24 24"><path d="M12 22a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2zm6-6v-5c0-3.1-1.6-5.6-4.5-6.3V4a1.5 1.5 0 0 0-3 0v.7C7.6 5.4 6 7.9 6 11v5l-2 2v1h16v-1z"/></symbol>
		<symbol id="msgr-i-bellOff" viewBox="0 0 24 24"><path d="M20 18.7V19H5.3l-1.5-1.5L4 17.3l2-2V11c0-.6.1-1.2.3-1.7L2.1 5.1 3.5 3.7l17 17-1.4 1.4zM12 22a2 2 0 0 0 2-2h-4a2 2 0 0 0 2 2zm6-6.8-8.9-8.9C9.6 5.5 10.3 5 11.5 4.7V4a1.5 1.5 0 0 1 3 0v.7C17.4 5.4 18 7.9 18 11z"/></symbol>
		<symbol id="msgr-i-smile" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-3.5 7a1.3 1.3 0 1 1 0 2.6 1.3 1.3 0 0 1 0-2.6zm7 0a1.3 1.3 0 1 1 0 2.6 1.3 1.3 0 0 1 0-2.6zM12 18c-2.3 0-4.2-1.4-5-3.4h10c-.8 2-2.7 3.4-5 3.4z"/></symbol>
		<symbol id="msgr-i-info" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-6h2zm0-8h-2V7h2z"/></symbol>
		<symbol id="msgr-i-sound" viewBox="0 0 24 24"><path d="M3 10v4h4l5 5V5L7 10zm13.5 2A4.5 4.5 0 0 0 14 8v8a4.5 4.5 0 0 0 2.5-4z"/></symbol>
		<symbol id="msgr-i-soundOff" viewBox="0 0 24 24"><path d="M3 10v4h4l5 5V5L7 10zm13.6 2 2.7-2.7-1.4-1.4-2.7 2.7-2.7-2.7-1.4 1.4 2.7 2.7-2.7 2.7 1.4 1.4 2.7-2.7 2.7 2.7 1.4-1.4z"/></symbol>
		<symbol id="msgr-i-reply" viewBox="0 0 24 24"><path d="M10 9V5l-7 7 7 7v-4.1c5 0 8.5 1.6 11 5.1-1-5-4-10-11-11z"/></symbol>
		<symbol id="msgr-i-trash" viewBox="0 0 24 24"><path d="M6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7H6zM19 4h-3.5l-1-1h-5l-1 1H5v2h14z"/></symbol>
		<symbol id="msgr-i-gear" viewBox="0 0 24 24"><path d="M19.4 13a7.7 7.7 0 0 0 0-2l2.1-1.6-2-3.5-2.5 1a7.6 7.6 0 0 0-1.7-1L15 3.2h-4L10.7 6a7.6 7.6 0 0 0-1.7 1l-2.5-1-2 3.5L6.6 11a7.7 7.7 0 0 0 0 2l-2.1 1.6 2 3.5 2.5-1c.5.4 1.1.7 1.7 1l.3 2.8h4l.3-2.8c.6-.3 1.2-.6 1.7-1l2.5 1 2-3.5zM12.9 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z"/></symbol>
		<symbol id="msgr-i-close" viewBox="0 0 24 24"><path d="M19 6.4 17.6 5 12 10.6 6.4 5 5 6.4 10.6 12 5 17.6 6.4 19 12 13.4 17.6 19 19 17.6 13.4 12z"/></symbol>
	</svg>

	<template id="msgr-t-shell">
		<div class="tg-side">
			<div class="tg-side-head">
				<input class="tg-input" type="search" data-r="search" placeholder="{L_SEARCH}" autocomplete="off" />
				<button type="button" class="tg-icon-btn" data-r="sound" title="{L_SOUND}" aria-label="{L_SOUND}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-sound"/></svg></span></button>
				<button type="button" class="tg-icon-btn tg-delall" data-r="delAll" disabled title="{L_DEL_ALL_TITLE}" aria-label="{L_DEL_ALL_TITLE}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-trash"/></svg></span></button>
				<!-- IF {MSGR_PWD_ALLOWED} -->
				<button type="button" class="tg-icon-btn" data-r="gear" title="{L_SETTINGS}" aria-label="{L_SETTINGS}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-gear"/></svg></span></button>
				<!-- ENDIF -->
			</div>
			<div class="tg-list" data-r="list"></div>
		</div>
		<div class="tg-main" data-r="main"></div>
	</template>

	<template id="msgr-t-chat">
		<div class="tg-head" data-r="head">
			<button type="button" class="tg-icon-btn back" data-r="back" title="{L_BACK}" aria-label="{L_BACK}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-back"/></svg></span></button>
			<span class="tg-ava" data-r="ava"></span>
			<div class="who" data-r="who"><div class="t" data-r="title"></div><div class="s" data-r="sub"></div></div>
			<button type="button" class="tg-icon-btn tg-head-del" data-r="del" title="{L_DEL_ALL_TITLE}" aria-label="{L_DEL_ALL_TITLE}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-trash"/></svg></span></button>
			<button type="button" class="tg-icon-btn" data-r="invite" title="{L_INVITE}" aria-label="{L_INVITE}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-adduser"/></svg></span></button>
			<button type="button" class="tg-icon-btn" data-r="mute" data-title-on="{L_MUTE}" data-title-off="{L_UNMUTE}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-bell"/></svg></span></button>
			<button type="button" class="tg-icon-btn" data-r="info" title="{L_INFO}" aria-label="{L_INFO}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-info"/></svg></span></button>
		</div>
		<div class="tg-scroll" data-r="scroll"></div>
		<div class="tg-typing" data-r="typing"></div>
		<div class="tg-replybar" data-r="replyBar" hidden>
			<span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-reply"/></svg></span>
			<div class="rb"><b data-r="replyName"></b><span data-r="replyText"></span></div>
			<button type="button" class="tg-icon-btn" data-r="replyX" title="{L_CANCEL_REPLY}" aria-label="{L_CANCEL_REPLY}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-close"/></svg></span></button>
		</div>
		<div class="tg-compose">
			<button type="button" class="tg-icon-btn" data-r="emojiBtn" title="{L_EMOJI}" aria-label="{L_EMOJI}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-smile"/></svg></span></button>
			<textarea rows="1" data-r="ta" placeholder="{L_PLACEHOLDER}"></textarea>
			<div class="tg-count" data-r="count"></div>
			<button type="button" class="tg-send" data-r="send" title="{L_SEND}" aria-label="{L_SEND}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-plane"/></svg></span></button>
		</div>
		<div class="tg-emoji" data-r="emoji" hidden>
			<button type="button">😀</button>
			<button type="button">😄</button>
			<button type="button">😆</button>
			<button type="button">😅</button>
			<button type="button">😂</button>
			<button type="button">😊</button>
			<button type="button">😍</button>
			<button type="button">😘</button>
			<button type="button">😉</button>
			<button type="button">😎</button>
			<button type="button">🤔</button>
			<button type="button">😮</button>
			<button type="button">😢</button>
			<button type="button">😭</button>
			<button type="button">😡</button>
			<button type="button">😴</button>
			<button type="button">👍</button>
			<button type="button">👎</button>
			<button type="button">👋</button>
			<button type="button">🙏</button>
			<button type="button">👏</button>
			<button type="button">💪</button>
			<button type="button">❤️</button>
			<button type="button">🔥</button>
			<button type="button">🎉</button>
			<button type="button">✨</button>
			<button type="button">🙈</button>
			<button type="button">🤝</button>
			<button type="button">✅</button>
			<button type="button">❌</button>
			<button type="button">💡</button>
			<button type="button">☕</button>
		</div>
	</template>

	<template id="msgr-t-item">
		<div class="tg-item" role="button" tabindex="0" data-r="root">
			<span class="tg-ava" data-r="ava"></span>
			<div class="tg-ibody">
				<div class="tg-row"><div class="tg-name" data-r="name"></div><div class="tg-time" data-r="time"></div></div>
				<div class="tg-row"><div class="tg-last" data-r="last"></div><span class="tg-unread" data-r="unread" hidden></span></div>
			</div>
		</div>
	</template>
	<template id="msgr-t-invcard">
		<div class="tg-invite" data-r="root">
			<div class="t" data-r="text"></div>
			<div class="a">
				<button type="button" class="tg-btn" data-r="join">{L_BTN_JOIN}</button>
				<button type="button" class="tg-btn is-ghost" data-r="decline">{L_BTN_DECLINE}</button>
			</div>
		</div>
	</template>
	<template id="msgr-t-section"><div class="tg-section" data-r="root"></div></template>
	<template id="msgr-t-hint"><div class="tg-hint" data-r="root"></div></template>
	<template id="msgr-t-empty"><div class="tg-empty" data-r="root">{L_SELECT_CHAT}</div></template>

	<template id="msgr-t-msg">
		<div class="tg-msg" data-r="root">
			<span class="tg-ava is-xs" data-r="ava"></span>
			<span class="spacer" data-r="spacer"></span>
			<div class="tg-bubble" data-r="bubble">
				<div class="tg-from" data-r="from"></div>
				<div class="tg-text" data-r="text"></div>
				<span class="tg-meta">
					<span data-r="time"></span>
					<svg class="tg-ticks" data-r="ticks" viewBox="0 0 17 12"><path d="M1 6.5 4.5 10 11 2.5"/><path data-r="tick2" d="M7 8.6 8.5 10 15 2.5"/></svg>
				</span>
				<div class="tg-acts" data-r="acts">
					<button type="button" class="tg-icon-btn tg-act" data-r="reply" title="{L_REPLY}" aria-label="{L_REPLY}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-reply"/></svg></span></button>
					<button type="button" class="tg-icon-btn tg-act tg-act-del" data-r="del" title="{L_DELETE_MSG}" aria-label="{L_DELETE_MSG}"><span class="tg-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="#msgr-i-close"/></svg></span></button>
				</div>
			</div>
		</div>
	</template>
	<template id="msgr-t-quote">
		<div class="tg-quote" role="button" tabindex="0" data-r="root"><b data-r="name"></b><span data-r="text"></span></div>
	</template>
	<template id="msgr-t-code">
		<div class="tg-codebox" data-r="root">
			<div class="tg-codebar"><span class="lang" data-r="lang"></span><button type="button" class="tg-codecopy" data-r="copy">{L_COPY}</button></div>
			<pre class="tg-code"><code data-r="code"></code></pre>
		</div>
	</template>
	<template id="msgr-t-day"><div class="tg-day" data-r="root"></div></template>
	<template id="msgr-t-sys"><div class="tg-sys" data-r="root"></div></template>
	<template id="msgr-t-newdiv"><div class="tg-newdiv" data-r="root">{L_UNREAD_MESSAGES}</div></template>
	<template id="msgr-t-earlier"><button type="button" class="tg-btn is-ghost tg-more" data-r="root">{L_LOAD_EARLIER}</button></template>

	<template id="msgr-t-person">
		<li data-r="root">
			<span class="tg-ava is-xs" data-r="ava"></span>
			<div class="n"><a data-r="link" href="#"></a><span data-r="plain"></span><div class="s" data-r="sub"></div></div>
		</li>
	</template>
	<template id="msgr-t-invite">
		<div class="msgr-modal-back" data-r="root">
			<div class="msgr-modal" role="dialog" aria-modal="true">
				<h3>{L_INVITE_TITLE}</h3>
				<div class="tg-hint" style="padding:0 0 .6rem;text-align:left" data-r="hint" data-dm="{L_INVITE_HINT_DM}" data-group="{L_INVITE_HINT}"></div>
				<input class="tg-input" type="search" data-r="search" placeholder="{L_INVITE_SEARCH}" autocomplete="off" />
				<ul class="tg-people" style="margin-top:.6rem" data-r="list"></ul>
				<div class="foot"><button type="button" class="tg-btn is-ghost" data-r="close">{L_CLOSE}</button></div>
			</div>
		</div>
	</template>
	<template id="msgr-t-info">
		<div class="msgr-modal-back" data-r="root">
			<div class="msgr-modal" role="dialog" aria-modal="true">
				<h3 data-r="title"></h3>
				<div class="row" data-r="renameRow">
					<input class="tg-input" data-r="titleInput" maxlength="100" placeholder="{L_GROUP_NAME}" />
					<button type="button" class="tg-btn" data-r="saveTitle">{L_SAVE}</button>
				</div>
				<div class="lbl" data-r="membersLbl"></div>
				<ul class="tg-people" data-r="members"></ul>
				<div data-r="invitedBox">
					<div class="lbl">{L_INVITED_PENDING}</div>
					<ul class="tg-people" data-r="invited"></ul>
				</div>
				<div class="foot" style="flex-wrap:wrap;justify-content:flex-start">
					<button type="button" class="tg-btn is-ghost" data-r="invite">{L_INVITE}</button>
					<button type="button" class="tg-btn is-ghost" data-r="mute" data-l-on="{L_MUTE}" data-l-off="{L_UNMUTE}"></button>
					<button type="button" class="tg-btn is-danger" data-r="leave" data-l-leave="{L_LEAVE}" data-l-confirm="{L_LEAVE_CONFIRM}">{L_LEAVE}</button>
					<button type="button" class="tg-btn" data-r="close">{L_CLOSE}</button>
				</div>
			</div>
		</div>
	</template>
	<template id="msgr-t-settings">
		<div class="msgr-modal-back" data-r="root">
			<div class="msgr-modal" role="dialog" aria-modal="true">
				<h3>{L_SETTINGS}</h3>
				<div class="lbl">{L_SET_PWD_TITLE}</div>
				<div class="tg-hint" style="padding:0 0 .5rem;text-align:left" data-r="note" data-none="{L_SET_PWD_NOTE_NONE}" data-has="{L_SET_PWD_NOTE_HAS}"></div>
				<label class="tg-field" data-r="oldWrap"><span>{L_PWD_OLD}</span><input class="tg-input" type="password" data-r="old" autocomplete="current-password" /></label>
				<label class="tg-field"><span>{L_PWD_NEW}</span><input class="tg-input" type="password" data-r="new1" autocomplete="new-password" /></label>
				<label class="tg-field"><span>{L_PWD_REPEAT}</span><input class="tg-input" type="password" data-r="new2" autocomplete="new-password" /></label>
				<div class="tg-gate-err" role="alert" data-r="err"></div>
				<div class="row">
					<button type="button" class="tg-btn" data-r="save" data-l-set="{L_PWD_SET}" data-l-change="{L_PWD_CHANGE}"></button>
					<button type="button" class="tg-btn is-danger" data-r="remove">{L_PWD_REMOVE}</button>
				</div>
				<div class="foot"><button type="button" class="tg-btn" data-r="close">{L_CLOSE}</button></div>
			</div>
		</div>
	</template>
</div>
<!-- END: APP -->
<!-- END: MAIN -->
