/**
 * File: messenger.js
 * Path: plugins/messenger/js/messenger.js
 *
 * Messenger client (version 1.5.3). Runs on every page for signed-in users (header counter, persistent popups, sounds,
 * "write" button on profiles) and fills the interface of the messenger page.
 *
 * What lives here and why (everything else is in PHP and in tpl/messenger.widget.tpl):
 *  - polling and rendering of fresh data (the page must update without a reload);
 *  - Web Audio sounds (they have to be synthesised in the browser);
 *  - the unlock token of the access password (kept in this tab's memory only);
 *  - drafts, scroll position, the optimistic "sending..." bubble, confirmation by a second click;
 *  - splitting ``` code blocks for the bubble that is shown before the server has answered.
 * The markup is NOT built here: the script clones <template id="msgr-t-NAME"> elements from the page (tpl/messenger.widget.tpl)
 * and fills the elements marked data-r="..." through textContent. User text never goes through innerHTML.
 * The server is the only source of truth: this code sends actions and draws what it receives.
 */
(function () {
	'use strict';

	var B = window.MSGR_BOOT;
	if (!B || window.__msgrLoaded) { return; }
	window.__msgrLoaded = true;

	var L = B.lang || {};
	// the server never answers more often than this; every periodic request of this script respects it (seconds)
	var POLL = Math.max(10, parseInt(B.poll, 10) || 10);
	var S = { token: '' };   // unlock token of this page load (memory only)
	var onLockedHook = null;
	var isApp = B.page === 'app';
	var baseTitle = document.title;

	/* ====================================================== helpers */

	function t(key, vars) {
		var s = L[key];
		if (s === undefined) { s = key; }
		s = String(s);
		if (vars && vars.n !== undefined && s.indexOf('|') >= 0) {
			// plural forms "one|few|many" (Russian) or "one|other" (English)
			var f = s.split('|'), n = Math.abs(parseInt(vars.n, 10) || 0), i;
			if (f.length >= 3) { i = (n % 10 === 1 && n % 100 !== 11) ? 0 : ((n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 12 || n % 100 > 14)) ? 1 : 2); }
			else { i = n === 1 ? 0 : 1; }
			s = f[i];
		}
		return s.replace(/\{(\w+)\}/g, function (m, k) { return (vars && vars[k] !== undefined) ? vars[k] : m; });
	}

	function el(tag, cls, text) {
		var e = document.createElement(tag);
		if (cls) { e.className = cls; }
		if (text !== undefined && text !== null) { e.textContent = text; }
		return e;
	}

	function clear(n) { while (n.firstChild) { n.removeChild(n.firstChild); } }
	function url(kind, id) { return String((B.urls || {})[kind] || '').replace('__ID__', id); }
	function lsGet(k) { try { return window.localStorage.getItem(k); } catch (e) { return null; } }
	function lsSet(k, v) { try { window.localStorage.setItem(k, v); } catch (e) { /* ignore */ } }
	function ssGet(k) { try { return window.sessionStorage.getItem(k); } catch (e) { return null; } }
	function ssSet(k, v) { try { window.sessionStorage.setItem(k, v); } catch (e) { /* ignore */ } }

	function api(action, data) {
		var f = new FormData();
		f.append('action', action);
		f.append('x', B.xk);
		if (S.token) { f.append('ut', S.token); }
		Object.keys(data || {}).forEach(function (k) { f.append(k, data[k]); });
		return fetch(B.ajax, { method: 'POST', body: f, credentials: 'same-origin' })
			.then(function (r) { return r.text(); })
			.then(function (txt) {
				var j;
				try { j = JSON.parse(txt); } catch (e) { return { success: false, message: t('err_unknown') }; }
				if (j && j.locked && onLockedHook) { onLockedHook(); }
				return j;
			})
			.catch(function () { return { success: false, message: t('err_network'), network: true }; });
	}

	/* ---------- templates (tpl/messenger.widget.tpl) ---------- */

	function stripBlank(n) {
		var c = n.firstChild, nx;
		while (c) {
			nx = c.nextSibling;
			if (c.nodeType === 3 && !/\S/.test(c.nodeValue)) { n.removeChild(c); } else if (c.nodeType === 1) { stripBlank(c); }
			c = nx;
		}
	}

	/** Clones <template id="msgr-t-NAME">; returns the references of its data-r elements plus root (first element) and frag. */
	function build(name) {
		var tp = document.getElementById('msgr-t-' + name);
		if (!tp || !tp.content) { throw new Error('messenger template missing: ' + name); }
		var frag = tp.content.cloneNode(true);
		stripBlank(frag);
		var r = {};
		Array.prototype.forEach.call(frag.querySelectorAll('[data-r]'), function (n) { r[n.getAttribute('data-r')] = n; });
		r.root = frag.firstElementChild;
		r.frag = frag;
		return r;
	}

	function setIcon(btn, name) {
		var u = btn.querySelector('use');
		if (u) { u.setAttribute('href', '#msgr-i-' + name); }
	}

	function fillAva(a, seed, name, size, online) {
		a.className = 'tg-ava tg-c' + (Math.abs(parseInt(seed, 10) || 0) % 7) + (size ? ' is-' + size : '');
		a.textContent = String(name || '?').replace(/^[^\p{L}\p{N}]+/u, '').charAt(0) || '?';
		if (online) { a.appendChild(el('i', 'dot')); }
	}

	function pad(n) { return (n < 10 ? '0' : '') + n; }
	function hhmm(ts) { var d = new Date(ts * 1000); return pad(d.getHours()) + ':' + pad(d.getMinutes()); }
	function dayKey(ts) { var d = new Date(ts * 1000); return d.getFullYear() + '-' + d.getMonth() + '-' + d.getDate(); }
	function startOfDay(d) { return new Date(d.getFullYear(), d.getMonth(), d.getDate()).getTime(); }
	function dayLabel(ts) {
		var d = new Date(ts * 1000), today = startOfDay(new Date()), diff = Math.round((today - startOfDay(d)) / 86400000);
		if (diff === 0) { return t('today'); }
		if (diff === 1) { return t('yesterday'); }
		var o = { day: 'numeric', month: 'long' };
		if (d.getFullYear() !== new Date().getFullYear()) { o.year = 'numeric'; }
		return d.toLocaleDateString(L.locale || undefined, o);
	}
	function listTime(ts) {
		if (!ts) { return ''; }
		var d = new Date(ts * 1000), diff = Math.round((startOfDay(new Date()) - startOfDay(d)) / 86400000);
		if (diff === 0) { return hhmm(ts); }
		if (diff === 1) { return t('yesterday'); }
		if (diff < 7) { return d.toLocaleDateString(L.locale || undefined, { weekday: 'short' }); }
		return pad(d.getDate()) + '.' + pad(d.getMonth() + 1) + '.' + String(d.getFullYear()).slice(2);
	}
	function seenText(ts) {
		if (!ts) { return t('seen_long'); }
		var diff = Math.round((startOfDay(new Date()) - startOfDay(new Date(ts * 1000))) / 86400000);
		if (diff === 0) { return t('seen_today', { time: hhmm(ts) }); }
		if (diff === 1) { return t('seen_yesterday', { time: hhmm(ts) }); }
		if (diff < 30) { return t('seen_recent'); }
		return t('seen_long');
	}

	// text -> DOM with clickable http(s) links; nothing is ever parsed as HTML
	function linkify(text, parent) {
		var re = /(https?:\/\/[^\s<>"']+)/g, last = 0, m;
		while ((m = re.exec(text)) !== null) {
			var link = m[1], tail = '';
			var cut = link.match(/[.,;:!?)\]}]+$/);
			if (cut) { tail = cut[0]; link = link.slice(0, -tail.length); }
			if (m.index > last) { parent.appendChild(document.createTextNode(text.slice(last, m.index))); }
			var a = el('a', '', link);
			a.href = link;
			a.target = '_blank';
			a.rel = 'noopener noreferrer nofollow ugc';
			parent.appendChild(a);
			if (tail) { parent.appendChild(document.createTextNode(tail)); }
			last = m.index + m[1].length;
		}
		if (last < text.length) { parent.appendChild(document.createTextNode(text.slice(last))); }
	}

	// ``` fences, same rule as on the server (msgr_fence_split): a pair of markers makes a code block, a lone opening marker stays text
	function fenceSplit(s) {
		var p = s.split('```'), n = p.length, out = [], i;
		for (i = 0; i < n; i++) {
			if (i % 2 === 0) { out.push([false, p[i]]); } else if (i <= n - 2) { out.push([true, p[i]]); } else { out.push([false, '```' + p[i]]); }
		}
		return out;
	}
	// text smileys: the list comes from the server (msgr_smileys), which applies the same replacement when saving
	function smileys(text) {
		var map = B.smileys || {};
		return text.split(/(\s+)/).map(function (w) { return Object.prototype.hasOwnProperty.call(map, w) ? map[w] : w; }).join('');
	}
	function smileysSafe(text) {
		return fenceSplit(text).map(function (x) { return x[0] ? '```' + x[1] + '```' : smileys(x[1]); }).join('');
	}

	/* ====================================================== sounds (audio files played through Web Audio; synthesised sounds are the fallback) */

	// Sound files: plugins/messenger/sounds/NN-name.mp3 (replace a file by another one with the same name to change a sound).
	//   01-incoming       a message in a dialog you are not looking at
	//   02-incoming-admin the same for the administrator (the user set in the plugin setting "support_uid")
	//   03-inchat         a message in the dialog that is open now
	//   04-sent           your message was sent
	//   05-invite         an invitation to a group chat
	//   06-error          an error
	//   07-click          switching the sounds on
	// ONE audio context is created when the page loads and the files are decoded at once. A sound is played the moment the message arrives
	// whenever the browser lets the page make sound (the visitor has touched the page once, or the site is allowed to play sound).
	// A sound is never scheduled on a suspended context (that was heard as a cut-off scrap after the next click). If the browser refuses,
	// the sound is kept and played completely on the next touch that does not leave the page; meanwhile a hint is shown and the title blinks.
	var Snd = (function () {
		var on = (lsGet('msgr_sound') !== '0') && B.sounds !== false;
		var files = { incoming: '01-incoming', incomingAdmin: '02-incoming-admin', inchat: '03-inchat', sent: '04-sent', invite: '05-invite', error: '06-error', click: '07-click' };
		var base = (B.sfx && B.sfx.base) || '';
		var ctx = null, bufs = {}, pending = null, blink = null, hinted = false, title0 = document.title;

		function ac() {
			if (!ctx) {
				var C = window.AudioContext || window.webkitAudioContext;
				if (!C) { return null; }
				try { ctx = new C(); } catch (e) { return null; }
			}
			if (ctx.state === 'suspended' && ctx.resume) { try { ctx.resume(); } catch (e) { /* ignore */ } }
			return ctx;
		}

		function tone(freq, start, dur, vol, type, glideTo) {
			var c = ac();
			if (!c) { return; }
			var o = c.createOscillator(), g = c.createGain(), t0 = c.currentTime + start;
			o.type = type || 'sine';
			o.frequency.setValueAtTime(freq, t0);
			if (glideTo) { o.frequency.exponentialRampToValueAtTime(glideTo, t0 + dur); }
			g.gain.setValueAtTime(0.0001, t0);
			g.gain.exponentialRampToValueAtTime(vol, t0 + 0.012);
			g.gain.exponentialRampToValueAtTime(0.0001, t0 + dur);
			o.connect(g);
			g.connect(c.destination);
			o.start(t0);
			o.stop(t0 + dur + 0.03);
		}

		// a bell-like note: a fundamental plus two quiet harmonics, soft attack, long tail
		function bell(freq, start, dur, vol) {
			tone(freq, start, dur, vol, 'sine');
			tone(freq * 2, start, dur * 0.6, vol * 0.28, 'sine');
			tone(freq * 3.01, start, dur * 0.35, vol * 0.1, 'sine');
		}

		function swoosh(start, vol) {
			var c = ac();
			if (!c) { return; }
			var len = Math.floor(c.sampleRate * 0.09), buf = c.createBuffer(1, len, c.sampleRate), d = buf.getChannelData(0);
			for (var i = 0; i < len; i++) { d[i] = (Math.random() * 2 - 1) * Math.sin(Math.PI * i / len); }
			var s = c.createBufferSource(), f = c.createBiquadFilter(), g = c.createGain(), t0 = c.currentTime + start;
			s.buffer = buf;
			f.type = 'bandpass';
			f.frequency.setValueAtTime(1200, t0);
			f.frequency.exponentialRampToValueAtTime(5200, t0 + 0.09);
			f.Q.value = 1.2;
			g.gain.value = vol;
			s.connect(f);
			f.connect(g);
			g.connect(c.destination);
			s.start(t0);
		}

		var sounds = {
			// incoming message: two soft bell notes, like a notification "ding-ding"
			incoming: function () { bell(1568, 0, 0.5, 0.16); bell(2093, 0.13, 0.7, 0.14); },
			// message arrives in the chat you are looking at: one quiet pop
			inchat: function () { bell(1760, 0, 0.28, 0.1); },
			// sent: the short "whoosh + pop" of the send button
			sent: function () { swoosh(0, 0.07); tone(620, 0.04, 0.09, 0.1, 'sine', 940); },
			// invitation: rising three-note chime
			invite: function () { bell(1175, 0, 0.4, 0.15); bell(1480, 0.12, 0.4, 0.15); bell(1976, 0.24, 0.8, 0.15); },
			error: function () { tone(180, 0, 0.16, 0.1, 'triangle', 120); },
			click: function () { tone(1400, 0, 0.03, 0.05, 'sine'); }
		};
		sounds.incomingAdmin = function () { var f = [1319, 1319, 1319, 1760], d = [0.09, 0.09, 0.09, 0.3], t = 0; for (var k = 0; k < 2; k++) { for (var i = 0; i < 4; i++) { tone(f[i], t, d[i], 0.2, 'square'); t += d[i] + 0.05; } t += 0.2; } };



		function loadBuffers() {
			var c = ac();
			if (!c || !window.fetch || !base) { return; }
			Object.keys(files).forEach(function (n) {
				fetch(base + files[n] + '.mp3?v=' + encodeURIComponent(B.ver || ''), { credentials: 'same-origin' })
					.then(function (r) { if (!r.ok) { throw new Error('http ' + r.status); } return r.arrayBuffer(); })
					.then(function (ab) {
						return new Promise(function (ok, bad) { var p = c.decodeAudioData(ab, ok, bad); if (p && p.then) { p.then(ok, bad); } });
					})
					.then(function (buf) { bufs[n] = buf; })
					.catch(function () { /* no file: the synthesised sound is used */ });
			});
		}

		function attention(onOff) {
			if (!onOff) { if (blink) { clearInterval(blink); blink = null; document.title = title0; } return; }
			if (blink) { return; }
			var flip = false;
			blink = setInterval(function () { flip = !flip; document.title = flip ? '(!) ' + title0 : title0; }, 900);
		}

		// only called while the context is running
		function emit(name) {
			var c = ctx;
			try {
				if (bufs[name]) {
					var src = c.createBufferSource(), g = c.createGain();
					src.buffer = bufs[name];
					g.gain.value = 1;
					src.connect(g);
					g.connect(c.destination);
					src.start(0);
				} else if (sounds[name]) {
					sounds[name]();
				}
			} catch (e) { /* ignore */ }
		}

		function block(name) {
			if (name === 'click' || name === 'sent' || name === 'error') { return; }
			if (!hinted && B.lang && B.lang.snd_blocked) { hinted = true; try { toast(B.lang.snd_blocked, { ms: 9000 }); } catch (e) { /* ignore */ } }
			pending = name;
			attention(true);
		}

		function start(name) {
			var c = ac();
			if (!c) { return; }
			if (c.state === 'running') { emit(name); return; }
			var done = false;
			var go = function () { if (done) { return; } done = true; if (c.state === 'running') { emit(name); } else { block(name); } };
			try {
				var p = c.resume();
				if (p && p.then) { p.then(go, go); }
			} catch (e) { /* ignore */ }
			setTimeout(go, 300);      // Firefox leaves resume() pending when the page may not make sound yet
		}

		// a touch of the page (click, key, tap): the context may be resumed now; the sound that was refused before is played in full
		function touch(ev) {
			var c = ac();
			if (!c || !on) { return; }
			var after = function () {
				if (c.state !== 'running') { return; }
				attention(false);
				if (pending) {
					var n = pending, a = ev && ev.target && ev.target.closest ? ev.target.closest('a[href]') : null;
					pending = null;
					// a click on a link leaves the page at once and would cut the sound off: the dialog opens and shows the message instead
					if (!(a && a.getAttribute('href') && a.getAttribute('href').charAt(0) !== '#')) { emit(n); }
				}
			};
			if (c.state === 'running') { after(); } else {
				try { var p = c.resume(); if (p && p.then) { p.then(after, function () { /* ignore */ }); } } catch (e) { /* ignore */ }
			}
			if (B.isSupport && window.Notification && Notification.permission === 'default') {
				try { Notification.requestPermission(); } catch (e) { /* ignore */ }   // asked on a gesture; the browser remembers the answer
			}
		}
		['pointerdown', 'mousedown', 'keydown', 'touchstart', 'click'].forEach(function (ev) { document.addEventListener(ev, touch, { capture: true, passive: true }); });
		document.addEventListener('visibilitychange', function () { if (!document.hidden && !pending) { attention(false); } });
		if (on) { loadBuffers(); }

		// the administrator: a desktop notification (the browser keeps the permission, the operating system plays its own sound) when the page
		// is in the background or the browser has not let it make sound yet
		function desktop(n) {
			if (!B.isSupport || !window.Notification || Notification.permission !== 'granted' || !(document.hidden || !ctx || ctx.state !== 'running')) { return; }
			try {
				var body = n.kind === 'invite' ? (n.title || '') : ((n.from ? n.from + ': ' : '') + (n.preview || ''));
				var nt = new Notification(title0, { body: body, tag: 'msgr-' + (n.chat_id || n.id), silent: false });
				nt.onclick = function () { try { window.focus(); } catch (e) { /* ignore */ } nt.close(); };
			} catch (e) { /* ignore */ }
		}

		return {
			desktop: desktop,
			play: function (name) {
				if (!on) { return; }
				if (B.isSupport && (name === 'incoming' || name === 'inchat')) { name = 'incomingAdmin'; }
				start(name);
			},
			isOn: function () { return on; },
			toggle: function () {
				on = !on;
				lsSet('msgr_sound', on ? '1' : '0');
				if (on) { loadBuffers(); start('click'); } else { attention(false); pending = null; }
				return on;
			}
		};
	})();

	/* ====================================================== counters: header link, title, launcher */

	var counters = { unread: 0, invites: 0 };
	var fab = null;

	function totalBadge() { return counters.unread + counters.invites; }

	function ensureLauncher() {
		if (fab || document.querySelector('.msgr-hdr') || isApp) { return; }
		var b = build('fab');
		fab = b.root;
		// the round button leads to the dialog with the support user; the address is built by the server (B.urls.support)
		fab.href = (B.urls && B.urls.support) ? B.urls.support : url('home', '');
		document.body.appendChild(fab);
	}

	function setCounters(unread, invites) {
		var changed = unread !== counters.unread || invites !== counters.invites;
		var grew = (unread + invites) > totalBadge();
		counters.unread = unread;
		counters.invites = invites;
		var n = totalBadge();
		ensureLauncher();
		Array.prototype.forEach.call(document.querySelectorAll('[data-msgr-badge]'), function (b) {
			b.textContent = n > 99 ? '99+' : String(n);
			b.classList.toggle('is-zero', n === 0);
			if (changed && grew) {
				b.classList.remove('is-bump');
				void b.offsetWidth;
				b.classList.add('is-bump');
			}
		});
		document.title = (n > 0 ? '(' + (n > 99 ? '99+' : n) + ') ' : '') + baseTitle;
	}

	/* ====================================================== persistent popups */

	var toastBox = null;
	var toasts = {};        // notif id -> {node, data}
	var seenTs = parseInt(ssGet('msgr_seen') || '0', 10) || 0;
	var firstSync = true;
	var hadSeen = ssGet('msgr_seen') !== null;
	var onOpenChat = null;  // set by the app: open a chat without a page load
	var viewing = function () { return 0; };   // app: id of the chat on screen (and the tab is visible)

	function box() {
		if (!toastBox) {
			toastBox = el('div', 'msgr-toasts');
			toastBox.setAttribute('aria-live', 'polite');
			document.body.appendChild(toastBox);
		}
		return toastBox;
	}

	function goChat(cid) {
		if (onOpenChat) { onOpenChat(cid); } else { window.location.href = url('chat', cid); }
	}

	function dismiss(id, remote) {
		var o = toasts[id];
		if (o) {
			o.node.classList.add('is-out');
			setTimeout(function () { if (o.node.parentNode) { o.node.parentNode.removeChild(o.node); } }, 200);
			delete toasts[id];
			renderMore();
		}
		if (remote !== false) { api('closenotif', { id: id }); }
	}

	function renderMore() {
		var old = toastBox && toastBox.querySelector('.msgr-more');
		if (old) { old.remove(); }
	}

	function buildToast(n) {
		var b = build('toast');
		var node = b.root;
		if (n.kind === 'invite') { node.classList.add('is-invite'); }
		fillAva(b.ava, n.is_group ? n.chat_id : n.from_id, n.kind === 'invite' ? n.title : n.from, 'sm');
		b.title.textContent = n.kind === 'invite' ? t('invited_title') : (n.is_group ? n.title : n.from);
		b.x.addEventListener('click', function (e) { e.stopPropagation(); dismiss(n.id); });
		if (n.kind === 'invite') {
			b.join.addEventListener('click', function (e) {
				e.stopPropagation();
				if (B.gate === 'locked' && !isApp) { window.location.href = url('chat', n.chat_id); return; }
				api('join', { chat: n.chat_id }).then(function (r) {
					if (!r.success) { toast(r.message); Snd.play('error'); return; }
					dismiss(n.id, false);
					goChat(n.chat_id);
				});
			});
			b.decline.addEventListener('click', function (e) {
				e.stopPropagation();
				api('decline', { chat: n.chat_id }).then(function () { dismiss(n.id, false); syncNow(); });
			});
		} else {
			b.acts.remove();
		}
		node.addEventListener('click', function () {
			if (n.kind === 'invite') { return; }
			dismiss(n.id);
			goChat(n.chat_id);
		});
		return { node: node, cnt: b.cnt, msg: b.msg };
	}

	function fillToast(o, n) {
		o.data = n;
		clear(o.msg);
		if (n.kind === 'invite') {
			o.msg.appendChild(document.createTextNode(t('invited_text', { by: n.from, title: n.title })));
		} else {
			if (n.is_group) { o.msg.appendChild(el('b', '', n.from + ': ')); }
			o.msg.appendChild(document.createTextNode(n.preview || t('new_message')));
		}
		o.cnt.hidden = !(n.kind === 'message' && n.cnt > 1);
		o.cnt.textContent = String(n.cnt);
	}

	function renderToasts(list) {
		if (!B.popups) { return; }
		var wanted = {};
		list.forEach(function (n) {
			if (n.kind === 'message' && n.chat_id === viewing()) {
				// the user is looking at this chat right now: no popup, mark it read
				api('closenotif', { id: n.id });
				return;
			}
			wanted[n.id] = true;
			var o = toasts[n.id];
			if (!o) {
				o = buildToast(n);
				toasts[n.id] = o;
				box().appendChild(o.node);
			} else if (o.data.ts !== n.ts) {
				o.node.classList.remove('is-pulse');
				void o.node.offsetWidth;
				o.node.classList.add('is-pulse');
			}
			fillToast(o, n);
		});
		Object.keys(toasts).forEach(function (id) {
			if (!wanted[id]) {
				var o = toasts[id];
				if (o.node.parentNode) { o.node.parentNode.removeChild(o.node); }
				delete toasts[id];
			}
		});
		// show at most three, the rest is summarised
		var nodes = toastBox ? Array.prototype.filter.call(toastBox.children, function (c) { return c.classList.contains('msgr-toast'); }) : [];
		nodes.forEach(function (n, i) { n.style.display = (i < nodes.length - 3) ? 'none' : ''; });
		renderMore();
		if (nodes.length > 3) {
			var more = build('more').root;
			more.textContent = t('more_popups', { n: nodes.length - 3 });
			toastBox.appendChild(more);
		}
	}

	// small status toast (errors, "sent")
	function toast(text, opts) {
		opts = opts || {};
		var b = build('note'), node = b.root;
		b.msg.textContent = text;
		if (opts.action) {
			b.action.textContent = opts.action.label;
			b.action.addEventListener('click', function (e) { e.stopPropagation(); opts.action.fn(); node.remove(); });
		} else {
			b.acts.remove();
		}
		b.x.addEventListener('click', function (e) { e.stopPropagation(); node.remove(); });
		box().appendChild(node);
		setTimeout(function () { if (node.parentNode) { node.remove(); } }, opts.ms || 4500);
	}

	/* ====================================================== background sync */

	var syncTimer = null, syncBusy = false, lastSyncAt = 0;
	var appHook = null;   // the app subscribes to be told about fresh sync data

	function applySync(s) {
		if (!s || !s.success) { return; }
		var maxTs = seenTs, fresh = null;
		(s.notifs || []).forEach(function (n) {
			if (n.ts > seenTs && !(n.kind === 'message' && n.chat_id === viewing() && !document.hidden)) {
				if (!fresh || n.kind === 'invite') { fresh = n; }
			}
			if (n.ts > maxTs) { maxTs = n.ts; }
		});
		if ((!firstSync || hadSeen) && fresh) { Snd.play(fresh.kind === 'invite' ? 'invite' : 'incoming'); Snd.desktop(fresh); }
		firstSync = false;
		if (maxTs > seenTs) { seenTs = maxTs; ssSet('msgr_seen', String(seenTs)); }
		setCounters(s.unread || 0, s.invites || 0);
		renderToasts(s.notifs || []);
		if (appHook) { appHook(s); }
	}

	function syncNow() {
		if (syncBusy) { return; }
		syncBusy = true;
		lastSyncAt = Date.now();
		api('sync', {}).then(function (s) { syncBusy = false; applySync(s); }, function () { syncBusy = false; });
	}

	function syncLoop() {
		clearTimeout(syncTimer);
		var every = (document.hidden ? POLL * 2 : POLL) * 1000;
		syncTimer = setTimeout(function () { syncNow(); syncLoop(); }, every);
	}

	/* ====================================================== modal windows */

	/** Opens the modal template NAME (tpl/messenger.widget.tpl). Elements data-r="close" close the window. */
	function openModal(name) {
		var b = build(name), back = b.root;
		function close() { document.removeEventListener('keydown', onKey); if (back.parentNode) { back.remove(); } }
		function onKey(e) { if (e.key === 'Escape') { close(); } }
		back.addEventListener('mousedown', function (e) { if (e.target === back) { close(); } });
		if (b.close) { b.close.addEventListener('click', close); }
		document.addEventListener('keydown', onKey);
		document.body.appendChild(back);
		return { r: b, close: close };
	}

	/** "Write to user" form (profile button). The dialog is created with the first message. */
	function composeModal(uid, name, onSent) {
		var md = openModal('compose'), r = md.r;
		r.title.textContent = t('write_to', { name: name });
		r.ta.maxLength = B.maxLen;
		r.send.addEventListener('click', function () {
			var text = smileysSafe(r.ta.value.trim());
			if (!text) { Snd.play('error'); r.ta.focus(); return; }
			r.send.disabled = true;
			api('start', { user: uid, text: text }).then(function (res) {
				if (!res.success) { r.send.disabled = false; Snd.play('error'); toast(res.message); return; }
				Snd.play('sent');
				md.close();
				if (onSent) { onSent(res); return; }
				toast(t('sent_ok'), { action: { label: t('open_chat'), fn: function () { window.location.href = url('chat', res.chat_id); } }, ms: 7000 });
			});
		});
		r.ta.addEventListener('input', function () { r.count.textContent = r.ta.value.length > B.maxLen - 150 ? (r.ta.value.length + '/' + B.maxLen) : ''; });
		r.ta.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { e.preventDefault(); r.send.click(); }
		});
		setTimeout(function () { r.ta.focus(); }, 30);
	}

	/** Profile page: "Write" opens the form instead of leaving the page. */
	function initProfile() {
		var p = B.profile;
		if (!p || isApp) { return; }
		var btn = document.querySelector('[data-msgr-write]');
		if (!btn) {
			var b = build('writebtn');
			btn = b.root;
			btn.href = url('new', p.id);
			btn.setAttribute('data-msgr-write', p.id);
			btn.setAttribute('data-name', p.name);
			var h = document.querySelector('h1');
			if (h && h.parentNode) { h.parentNode.insertBefore(btn, h.nextSibling); } else {
				btn.classList.add('msgr-write-float');
				document.body.appendChild(btn);
			}
		}
		btn.addEventListener('click', function (e) {
			if (e.metaKey || e.ctrlKey || e.shiftKey) { return; }
			// a user with an access password writes on the messenger page itself (it asks for the password first)
			if (B.gate === 'locked' || !document.getElementById('msgr-t-compose')) { return; }
			e.preventDefault();
			composeModal(parseInt(btn.getAttribute('data-msgr-write'), 10) || p.id, btn.getAttribute('data-name') || p.name);
		});
	}

	/* ====================================================== the messenger page */

	var A = {
		chats: [], invites: [], cid: 0, to: null, view: null, msgs: [], lastId: 0, peerRead: 0, more: false,
		divider: 0, typing: [], drafts: {}, pollTimer: null, q: '', people: [], tmp: 0, sig: '', typingSent: 0,
		reply: null, deleted: {}, dnow: 0, lastPollAt: 0, lastListAt: 0
	};
	var D = {};   // dom references

	/* ---------- code fences, quotes ---------- */

	function plainLine(text) {
		var res = '';
		fenceSplit(String(text || '')).forEach(function (x) { res += x[0] ? ' ' + t('code_tag') + ' ' : x[1]; });
		return res.replace(/\s+/g, ' ').trim();
	}
	function snippet(text, n) {
		var a = Array.from(plainLine(text));
		return a.length > n ? a.slice(0, n).join('') + '…' : a.join('');
	}

	function copyText(s, btn) {
		var done = function () {
			if (!btn) { return; }
			var old = btn.textContent;
			btn.textContent = t('copied');
			setTimeout(function () { btn.textContent = old; }, 1400);
		};
		if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(s).then(done, function () { /* ignore */ }); return; }
		var ta = document.createElement('textarea');
		ta.value = s;
		ta.style.position = 'fixed';
		ta.style.opacity = '0';
		document.body.appendChild(ta);
		ta.select();
		try { document.execCommand('copy'); done(); } catch (e) { /* ignore */ }
		ta.remove();
	}

	function codeBlock(raw) {
		var lang = '', code, m = raw.match(/^([A-Za-z0-9_+#.-]{1,20})\n([\s\S]+)$/);
		if (m) { lang = m[1]; code = m[2]; } else { code = raw.replace(/^\n/, ''); }
		code = code.replace(/\n+$/, '');
		var b = build('code');
		b.lang.textContent = lang;
		b.code.textContent = code;
		b.copy.addEventListener('click', function () { copyText(code, b.copy); });
		return b.root;
	}

	function renderText(text, parent) {
		fenceSplit(text).forEach(function (x) {
			if (x[0]) { parent.appendChild(codeBlock(x[1])); } else if (x[1]) { linkify(x[1], parent); }
		});
	}

	/* ---------- confirm on second click ---------- */

	function disarm(btn) {
		btn.classList.remove('is-armed');
		var a = btn.querySelector('.arm');
		if (a) { a.remove(); }
	}
	function confirmClick(btn, fn) {
		if (btn.classList.contains('is-armed')) { clearTimeout(btn._t); disarm(btn); fn(); return; }
		btn.classList.add('is-armed');
		btn.appendChild(el('span', 'arm', t('confirm_q')));
		btn._t = setTimeout(function () { disarm(btn); }, 3000);
	}

	function errText(r) {
		var s = r.message || t('err_unknown');
		if (r.wait) { s += ' ' + t('pwd_wait', { n: Math.max(1, Math.ceil(r.wait / 60)) }); }
		else if (r.left !== undefined) { s += ' ' + t('pwd_left', { n: r.left }); }
		return s;
	}

	/* ---------- start: the access password form is rendered by PHP (tpl/messenger.app.tpl) ---------- */

	function bindGate(form) {
		var p = form.querySelector('[data-r="pwd"]'), err = form.querySelector('[data-r="err"]'), go = form.querySelector('[data-r="go"]');
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!p.value) { p.focus(); return; }
			go.disabled = true;
			api('unlock', { pwd: p.value }).then(function (r) {
				go.disabled = false;
				if (!r.success) { err.textContent = errText(r); p.value = ''; p.focus(); Snd.play('error'); return; }
				S.token = r.token || '';
				B.gate = 'open';
				initApp();
			});
		});
		setTimeout(function () { p.focus(); }, 30);
	}

	function bootApp() {
		var root = document.getElementById('msgr-app');
		if (!root) { return; }
		D.root = root;
		onLockedHook = function () { if (!A.reloading) { A.reloading = true; window.location.reload(); } };
		var form = root.querySelector('[data-r="gateForm"]');
		if (B.gate === 'locked') {
			if (form) { bindGate(form); } else { clear(root); root.appendChild(el('div', 'tg-hint', t('err_locked'))); }
			return;
		}
		initApp();
	}

	function updateDelAll() {
		if (D.delAll) { D.delAll.disabled = !A.cid; }
	}

	function initApp() {
		var root = D.root;
		clear(root);
		var sh = build('shell');
		D.list = sh.list;
		D.main = sh.main;
		D.search = sh.search;
		D.soundBtn = sh.sound;
		D.delAll = sh.delAll;
		setIcon(D.soundBtn, Snd.isOn() ? 'sound' : 'soundOff');
		D.soundBtn.classList.toggle('is-on', Snd.isOn());
		D.soundBtn.addEventListener('click', function () {
			var on = Snd.toggle();
			setIcon(D.soundBtn, on ? 'sound' : 'soundOff');
			D.soundBtn.classList.toggle('is-on', on);
		});
		D.delAll.addEventListener('click', function () { delAllClick(D.delAll); });
		if (sh.gear) { sh.gear.addEventListener('click', settingsModal); }
		D.search.addEventListener('input', onSearch);
		root.appendChild(sh.frag);

		onOpenChat = function (cid) { openChat(cid, true); };
		viewing = function () { return (!document.hidden && A.cid) ? A.cid : 0; };
		appHook = function (s) {
			var sig = s.unread + ':' + s.invites + ':' + (s.notifs || []).map(function (n) { return n.id + '.' + n.ts; }).join(',');
			if (sig !== A.sig) { A.sig = sig; loadChats(); }
		};

		window.addEventListener('popstate', function () { routeFromUrl(); });
		document.addEventListener('visibilitychange', function () {
			if (document.hidden) { return; }
			var n = Date.now();
			if (n - A.lastListAt > POLL * 1000) { loadChats(); }
			if (A.cid && n - A.lastPollAt > POLL * 1000) { pollChat(true); }
		});

		showEmpty();
		loadChats().then(function () {
			if (B.open) { openChat(B.open, false); }
			else if (B.to) { openNew({ id: B.to, name: B.toName || '' }, false); }
		});
	}

	function routeFromUrl() {
		var q = new URLSearchParams(window.location.search), id = parseInt(q.get('id'), 10) || 0, u = parseInt(q.get('u'), 10) || 0;
		if (q.get('m') === 'chat' && id) { openChat(id, false); }
		else if (q.get('m') === 'new' && u) { api('find', { user: u }).then(function (r) { if (r.success && r.chat_id) { openChat(r.chat_id, false); } else { openNew({ id: u, name: '' }, false); } }); }
		else { closeChat(false); }
	}

	/* ---------- chat list ---------- */

	function loadChats() {
		return api('chats', {}).then(function (r) {
			if (!r.success) { return; }
			A.chats = r.chats || [];
			A.invites = r.invites || [];
			A.lastListAt = Date.now();
			var unread = 0;
			A.chats.forEach(function (c) { unread += c.unread; });
			setCounters(unread, A.invites.length);
			renderSide();
		});
	}

	function onSearch() {
		A.q = D.search.value.trim();
		clearTimeout(A.searchTimer);
		if (A.q.length < 2) { A.people = []; renderSide(); return; }
		renderSide();
		A.searchTimer = setTimeout(function () {
			var q = A.q;
			api('usersearch', { chat: 0, q: q }).then(function (r) {
				if (q !== A.q) { return; }
				A.people = r.success ? r.users : [];
				renderSide();
			});
		}, 250);
	}

	function fillLast(node, c) {
		if (!c.last) { node.appendChild(el('em', '', t('no_messages'))); return; }
		if (c.last.sys) { node.appendChild(el('em', '', c.last.text)); return; }
		if (c.last.mine) { node.appendChild(el('span', 'me', t('you') + ': ')); }
		else if (c.last.from) { node.appendChild(document.createTextNode(c.last.from + ': ')); }
		node.appendChild(document.createTextNode(c.last.text || ''));
	}

	function onEnter(node, fn) {
		node.addEventListener('click', fn);
		node.addEventListener('keydown', function (e) { if (e.key === 'Enter') { fn(); } });
	}

	function renderSide() {
		var st = D.list.scrollTop;
		clear(D.list);
		var q = A.q.toLowerCase();

		if (!q && A.invites.length) {
			var sec = build('section').root;
			sec.textContent = t('invitations');
			D.list.appendChild(sec);
			A.invites.forEach(function (iv) {
				var b = build('invcard');
				b.text.textContent = t('invited_text', { by: iv.by, title: iv.title });
				b.join.addEventListener('click', function () {
					api('join', { chat: iv.chat_id }).then(function (r) {
						if (!r.success) { toast(r.message); Snd.play('error'); return; }
						loadChats().then(function () { openChat(iv.chat_id, true); });
						syncNow();
					});
				});
				b.decline.addEventListener('click', function () {
					api('decline', { chat: iv.chat_id }).then(function () { loadChats(); syncNow(); });
				});
				D.list.appendChild(b.root);
			});
		}

		var shown = A.chats.filter(function (c) { return !q || c.title.toLowerCase().indexOf(q) >= 0; });
		shown.forEach(function (c) {
			var b = build('item');
			if (c.id === A.cid) { b.root.classList.add('is-active'); }
			fillAva(b.ava, c.seed, c.title, null, c.online);
			b.name.textContent = c.title;
			b.time.textContent = listTime(c.ts);
			fillLast(b.last, c);
			if (c.unread > 0 && c.id !== A.cid) {
				b.unread.hidden = false;
				b.unread.classList.toggle('is-muted', !!c.muted);
				b.unread.textContent = c.unread > 99 ? '99+' : String(c.unread);
			}
			onEnter(b.root, function () { openChat(c.id, true); });
			D.list.appendChild(b.root);
		});

		if (q && A.people.length) {
			var sec2 = build('section').root;
			sec2.textContent = t('people');
			D.list.appendChild(sec2);
			A.people.forEach(function (u) {
				var b = build('item');
				fillAva(b.ava, u.id, u.name);
				b.name.textContent = u.name;
				b.last.textContent = t('write_first');
				b.time.remove();
				b.unread.remove();
				onEnter(b.root, function () {
					api('find', { user: u.id }).then(function (r) {
						D.search.value = '';
						A.q = '';
						A.people = [];
						if (r.success && r.chat_id) { openChat(r.chat_id, true); } else { openNew(u, true); }
					});
				});
				D.list.appendChild(b.root);
			});
		}

		if (!shown.length && !A.invites.length && !(q && A.people.length)) {
			var h = build('hint').root;
			h.textContent = q ? t('nothing_found') : t('no_chats');
			D.list.appendChild(h);
		}
		D.list.scrollTop = st;
	}

	/* ---------- main pane ---------- */

	function showEmpty() {
		stopPoll();
		A.cid = 0;
		A.to = null;
		A.reply = null;
		clear(D.main);
		D.c = null;
		D.root.classList.remove('is-chat-open');
		D.main.appendChild(build('empty').root);
		updateDelAll();
	}

	function stopPoll() { clearTimeout(A.pollTimer); A.pollTimer = null; }

	function saveDraft() {
		if (D.ta) {
			var key = A.cid ? 'c' + A.cid : (A.to ? 'u' + A.to.id : '');
			if (key) { A.drafts[key] = D.ta.value; }
		}
	}
	function closeChat(push) {
		saveDraft();
		showEmpty();
		if (push !== false && window.history && history.pushState) { history.pushState({}, '', url('home', '')); }
		renderSide();
	}

	function resetChatState() {
		A.msgs = [];
		A.lastId = 0;
		A.peerRead = 0;
		A.more = false;
		A.divider = 0;
		A.view = null;
		A.typing = [];
		A.reply = null;
		A.deleted = {};
		A.dnow = 0;
	}

	function openChat(cid, push) {
		cid = parseInt(cid, 10);
		if (!cid) { return; }
		if (cid === A.cid && D.c) { D.root.classList.add('is-chat-open'); return; }
		saveDraft();
		stopPoll();
		A.cid = cid;
		A.to = null;
		resetChatState();
		D.root.classList.add('is-chat-open');
		buildMain();
		updateDelAll();
		if (push !== false && window.history && history.pushState) { history.pushState({}, '', url('chat', cid)); }
		renderSide();
		api('history', { chat: cid }).then(function (r) {
			if (A.cid !== cid) { return; }
			if (!r.success) {
				toast(r.message || t('err_unknown'));
				closeChat(true);
				return;
			}
			A.view = r.chat;
			A.dnow = r.now || 0;
			A.msgs = r.items;
			A.more = r.more;
			A.peerRead = r.peer_read;
			var readId = r.read_id || 0;
			for (var i = 0; i < A.msgs.length; i++) {
				if (!A.msgs[i].sys && !A.msgs[i].mine && A.msgs[i].id > readId) { A.divider = A.msgs[i].id; break; }
			}
			A.lastId = A.msgs.length ? A.msgs[A.msgs.length - 1].id : 0;
			renderHead();
			renderMessages(A.divider ? 'divider' : 'bottom');
			restoreDraft();
			if (!document.hidden) { api('read', { chat: cid }).then(function () { loadChats(); syncNow(); }); }
			pollChat(false);
			D.ta.focus();
		});
	}

	function openNew(user, push) {
		saveDraft();
		stopPoll();
		A.cid = 0;
		A.to = { id: user.id, name: user.name };
		resetChatState();
		D.root.classList.add('is-chat-open');
		buildMain();
		updateDelAll();
		if (push !== false && window.history && history.pushState) { history.pushState({}, '', url('new', user.id)); }
		renderHead();
		renderMessages('bottom');
		restoreDraft();
		renderSide();
		D.ta.focus();
	}

	function restoreDraft() {
		var key = A.cid ? 'c' + A.cid : (A.to ? 'u' + A.to.id : '');
		D.ta.value = (key && A.drafts[key]) || '';
		autoGrow();
		updateCount();
	}

	/** Puts the chat pane template into the right column and wires its controls. */
	function buildMain() {
		clear(D.main);
		var c = build('chat');
		D.c = c;
		D.head = c.head;
		D.scroll = c.scroll;
		D.typing = c.typing;
		D.replyBar = c.replyBar;
		D.ta = c.ta;
		D.count = c.count;
		D.emoji = c.emoji;
		c.ta.maxLength = B.maxLen;
		c.back.addEventListener('click', function () { closeChat(true); });
		c.del.addEventListener('click', function (e) { delAllClick(e.currentTarget); });
		c.invite.addEventListener('click', inviteModal);
		c.mute.addEventListener('click', toggleMute);
		c.info.addEventListener('click', infoModal);
		c.who.addEventListener('click', function () { if (A.view) { infoModal(); } });
		c.emojiBtn.addEventListener('click', function () { c.emoji.hidden = !c.emoji.hidden; });
		c.emoji.addEventListener('click', function (e) {
			var b = e.target.closest ? e.target.closest('button') : null;
			if (!b) { return; }
			var s = c.ta.selectionStart || c.ta.value.length, en = c.ta.selectionEnd || s, em = b.textContent;
			if (c.ta.value.length + em.length > B.maxLen) { return; }
			c.ta.value = c.ta.value.slice(0, s) + em + c.ta.value.slice(en);
			c.ta.selectionStart = c.ta.selectionEnd = s + em.length;
			c.ta.focus();
			autoGrow();
			updateCount();
		});
		c.ta.addEventListener('input', function () { autoGrow(); updateCount(); sendTyping(); });
		c.ta.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); sendMessage(); }
			if (e.key === 'Escape' && A.reply) { setReply(null); }
		});
		c.send.addEventListener('click', sendMessage);
		c.replyX.addEventListener('click', function () { setReply(null); });
		D.main.appendChild(c.frag);
	}

	function autoGrow() {
		D.ta.style.height = 'auto';
		D.ta.style.height = Math.min(D.ta.scrollHeight, 144) + 'px';
	}
	function updateCount() {
		var n = D.ta.value.length;
		D.count.textContent = n > B.maxLen - 120 ? (n + '/' + B.maxLen) : '';
		D.count.classList.toggle('is-over', n >= B.maxLen);
	}

	function sendTyping() {
		var now = Date.now();
		if (!A.cid || now - A.typingSent < 8000 || !D.ta.value.trim()) { return; }
		A.typingSent = now;
		api('typing', { chat: A.cid });
	}

	/* ---------- header ---------- */

	function memberLine(v) {
		var total = v.members.length, online = v.members.filter(function (m) { return m.online; }).length;
		var s = t('members_n', { n: total });
		if (online > 0) { s += ', ' + t('online_n', { n: online }); }
		return s;
	}

	function renderHead() {
		var c = D.c;
		if (!c) { return; }
		var title, sub = '', subCls = 's', seed;
		if (A.to) {
			title = A.to.name;
			seed = A.to.id;
			sub = t('new_dialog');
		} else if (A.view) {
			title = A.view.title;
			seed = A.view.seed;
			if (A.typing.length) {
				sub = (A.view.type === 'group' ? A.typing.join(', ') + ' ' : '') + t('typing');
				subCls += ' is-typing tg-dots';
			} else if (A.view.type === 'dm' && A.view.peer) {
				sub = A.view.peer.online ? t('online') : seenText(A.view.peer.seen);
				if (A.view.peer.online) { subCls += ' is-online'; }
			} else { sub = memberLine(A.view); }
		} else { title = ''; seed = A.cid; }
		fillAva(c.ava, seed, title, 'sm', A.view && A.view.peer && A.view.peer.online);
		c.title.textContent = title;
		c.sub.className = subCls;
		c.sub.textContent = sub;
		var has = !!A.view;
		c.del.hidden = c.invite.hidden = c.mute.hidden = c.info.hidden = !has;
		if (has) {
			var muted = !!A.view.muted;
			setIcon(c.mute, muted ? 'bellOff' : 'bell');
			c.mute.title = c.mute.getAttribute(muted ? 'data-title-off' : 'data-title-on');
			c.mute.setAttribute('aria-label', c.mute.title);
			c.mute.classList.toggle('is-on', !muted);
		}
	}

	function toggleMute() {
		if (!A.view) { return; }
		var on = !A.view.muted;
		api('mute', { chat: A.cid, on: on ? 1 : 0 }).then(function (r) {
			if (!r.success) { toast(r.message); return; }
			A.view.muted = on;
			renderHead();
			loadChats();
			toast(on ? t('muted_on') : t('muted_off'), { ms: 2500 });
		});
	}

	/* ---------- messages ---------- */

	function sameGroup(a, b) {
		return !!(a && b && !a.sys && !b.sys && a.uid === b.uid && a.pending === b.pending && Math.abs(b.ts - a.ts) < 300 && dayKey(a.ts) === dayKey(b.ts));
	}

	function quoteBlock(rp) {
		var gone = rp.gone || A.deleted[rp.id];
		var b = build('quote');
		b.name.textContent = rp.name || '';
		b.text.textContent = gone ? t('msg_deleted') : rp.text;
		if (gone) { b.text.className = 'is-gone'; }
		onEnter(b.root, function () { scrollToMsg(rp.id); });
		return b.root;
	}

	function scrollToMsg(id) {
		var node = D.scroll.querySelector('[data-mid="' + (parseInt(id, 10) || 0) + '"]');
		if (!node) { toast(t('reply_not_loaded'), { ms: 2500 }); return; }
		node.scrollIntoView({ block: 'center', behavior: 'smooth' });
		node.classList.add('is-flash');
		setTimeout(function () { node.classList.remove('is-flash'); }, 1300);
	}

	function setReply(m) {
		A.reply = m ? { id: m.id, uid: m.uid, name: m.name || t('you'), text: snippet(m.text, 36) } : null;
		if (!D.c) { return; }
		D.replyBar.hidden = !A.reply;
		if (A.reply) {
			D.c.replyName.textContent = A.reply.name;
			D.c.replyText.textContent = A.reply.text;
			D.ta.focus();
		}
	}

	function deleteMessage(m, btn) {
		confirmClick(btn, function () {
			var cid = A.cid;
			api('delmsg', { chat: cid, id: m.id }).then(function (r) {
				if (!r.success) { toast(r.message || t('err_unknown')); Snd.play('error'); return; }
				if (A.cid !== cid) { return; }
				A.dnow = r.now || A.dnow;
				applyDeleted([m.id]);
				renderMessages('keep');
				loadChats();
			});
		});
	}

	function applyDeleted(ids) {
		var set = {};
		ids.forEach(function (id) { set[id] = true; A.deleted[id] = true; });
		var before = A.msgs.length;
		A.msgs = A.msgs.filter(function (m) { return !set[m.id]; });
		if (A.reply && set[A.reply.id]) { setReply(null); }
		return ids.length > 0 || before !== A.msgs.length;
	}

	function delAllClick(btn) {
		if (!A.cid) { return; }
		confirmClick(btn, function () {
			var cid = A.cid;
			api('delall', { chat: cid }).then(function (r) {
				if (!r.success) { toast(r.message || t('err_unknown')); Snd.play('error'); return; }
				toast(t('del_all_done', { n: r.count }), { ms: 3000 });
				if (A.cid !== cid) { return; }
				A.dnow = r.now || A.dnow;
				applyDeleted(r.ids || []);
				renderMessages('keep');
				loadChats();
			});
		});
	}

	function messageNode(m, first, last) {
		var group = A.view && A.view.type === 'group';
		var b = build('msg'), row = b.root;
		row.className = 'tg-msg ' + (m.mine ? 'is-out' : 'is-in') + (first ? ' is-first' : '') + (last ? ' is-last' : '')
			+ (m.pending ? ' is-sending' : '') + (m.failed ? ' is-failed' : '');
		row.setAttribute('data-mid', String(m.id));
		if (!m.mine && group) {
			if (last) { fillAva(b.ava, m.uid, m.name, 'xs'); b.spacer.remove(); } else { b.ava.remove(); }
		} else { b.ava.remove(); b.spacer.remove(); }
		if (!m.mine && group && first) {
			b.from.textContent = m.name;
			var colors = B.colors || ['#888'];
			b.from.style.color = colors[m.uid % colors.length];
		} else { b.from.remove(); }
		if (m.reply) { b.bubble.insertBefore(quoteBlock(m.reply), b.text); }
		renderText(m.text, b.text);
		b.time.textContent = m.failed ? '!' : (m.pending ? '…' : hhmm(m.ts));
		if (m.mine && !m.pending && !m.failed) {
			if (!(m.id > 0 && m.id <= A.peerRead)) { b.tick2.remove(); }
		} else { b.ticks.remove(); }
		if (m.id > 0 && !m.failed) {
			b.reply.addEventListener('click', function () { setReply(m); });
			if (m.mine) { b.del.addEventListener('click', function (e) { deleteMessage(m, e.currentTarget); }); } else { b.del.remove(); }
		} else { b.acts.remove(); }
		return row;
	}

	function renderMessages(mode) {
		var sc = D.scroll;
		var prevH = sc.scrollHeight, prevTop = sc.scrollTop;
		var atBottom = prevH - prevTop - sc.clientHeight < 70;
		clear(sc);
		if (A.more) {
			var more = build('earlier').root;
			more.addEventListener('click', loadEarlier);
			sc.appendChild(more);
		}
		if (!A.msgs.length) {
			var e0 = build('sys').root;
			e0.textContent = A.to ? t('write_first_hint', { name: A.to.name }) : t('no_messages');
			sc.appendChild(e0);
		}
		var lastDay = '', dividerEl = null;
		A.msgs.forEach(function (m, i) {
			var prev = A.msgs[i - 1], next = A.msgs[i + 1];
			var dk = dayKey(m.ts);
			if (dk !== lastDay) { var d = build('day').root; d.textContent = dayLabel(m.ts); sc.appendChild(d); lastDay = dk; }
			if (A.divider && m.id === A.divider) { dividerEl = build('newdiv').root; sc.appendChild(dividerEl); }
			if (m.sys) { var s = build('sys').root; s.textContent = m.text; sc.appendChild(s); return; }
			sc.appendChild(messageNode(m, !sameGroup(prev, m), !sameGroup(m, next)));
		});
		if (mode === 'prepend') { sc.scrollTop = sc.scrollHeight - prevH + prevTop; }
		else if (mode === 'divider' && dividerEl) { sc.scrollTop = Math.max(0, dividerEl.offsetTop - 60); }
		else if (mode === 'bottom' || (mode === 'keep' && atBottom)) { sc.scrollTop = sc.scrollHeight; }
		else { sc.scrollTop = prevTop; }
	}

	function loadEarlier() {
		var first = A.msgs.length ? A.msgs[0].id : 0;
		if (!first || first < 0) { return; }
		var cid = A.cid;
		api('history', { chat: cid, before: first }).then(function (r) {
			if (A.cid !== cid || !r.success) { return; }
			A.msgs = r.items.concat(A.msgs);
			A.more = r.more;
			renderMessages('prepend');
		});
	}

	function mergeItems(items) {
		var added = [], known = {};
		A.msgs.forEach(function (m) { known[m.id] = true; });
		items.forEach(function (m) {
			if (known[m.id] || A.deleted[m.id]) { return; }
			A.msgs.push(m);
			added.push(m);
			if (m.id > A.lastId) { A.lastId = m.id; }
		});
		return added;
	}

	/* ---------- polling the open chat (never more often than every POLL seconds) ---------- */

	function pollChat(now) {
		clearTimeout(A.pollTimer);
		var cid = A.cid;
		if (!cid || A.to) { return; }
		var delay = (document.hidden ? POLL * 2 : POLL) * 1000;
		var run = function () {
			A.lastPollAt = Date.now();
			api('poll', { chat: cid, after: A.lastId, read: document.hidden ? 0 : 1, dsince: A.dnow ? Math.max(1, A.dnow - 2) : 0 }).then(function (r) {
				if (A.cid !== cid) { return; }
				if (!r.success) {
					if (r.gone) { toast(r.message || t('err_access')); closeChat(true); loadChats(); return; }
					A.pollTimer = setTimeout(function () { pollChat(true); }, delay);
					return;
				}
				if (r.chat && r.chat.title) { A.view = r.chat; }
				var added = mergeItems(r.items || []);
				A.dnow = r.now || A.dnow;
				var removed = applyDeleted(r.deleted || []);
				var ticksChanged = r.peer_read !== A.peerRead;
				A.peerRead = r.peer_read;
				var typingChanged = (r.typing || []).join('|') !== A.typing.join('|');
				A.typing = r.typing || [];
				if (added.length || ticksChanged || (removed && (r.deleted || []).length)) { renderMessages('keep'); }
				if (added.length || typingChanged) { renderHead(); }
				if ((r.deleted || []).length) { loadChats(); }
				var incoming = added.filter(function (m) { return !m.mine && !m.sys; });
				if (incoming.length && !document.hidden) { Snd.play('inchat'); loadChats(); syncNow(); }
				A.pollTimer = setTimeout(function () { pollChat(true); }, delay);
			});
		};
		if (now) { run(); } else { A.pollTimer = setTimeout(run, delay); }
	}

	/* ---------- sending ---------- */

	function sendFail(text, rep, message) {
		Snd.play('error');
		toast(message || t('err_unknown'));
		if (!D.ta.value) { D.ta.value = text; autoGrow(); updateCount(); }
		if (rep && !A.reply) { setReply({ id: rep.id, uid: rep.uid, name: rep.name, text: rep.text }); }
	}

	function sendMessage() {
		var raw = D.ta.value;
		var text = smileysSafe(raw.replace(/\r\n?/g, '\n').trim());
		if (!text) { D.ta.focus(); return; }
		if (Array.from(text).length > B.maxLen) { Snd.play('error'); toast(t('err_long')); return; }
		var cid = A.cid, to = A.to, rep = A.reply;
		D.emoji.hidden = true;
		var pend = { id: -(++A.tmp), uid: B.me, name: '', mine: true, sys: false, text: text, ts: Math.floor(Date.now() / 1000), pending: true };
		if (rep) { pend.reply = { id: rep.id, uid: rep.uid, name: rep.name, text: rep.text }; }
		A.msgs.push(pend);
		D.ta.value = '';
		autoGrow();
		updateCount();
		saveDraft();
		setReply(null);
		renderMessages('bottom');
		Snd.play('sent');

		var params = cid ? { chat: cid, text: text, reply: rep ? rep.id : 0 } : { user: to.id, text: text };
		api(cid ? 'send' : 'start', params).then(function (r) {
			A.msgs = A.msgs.filter(function (m) { return m !== pend; });
			if (!r.success) {
				sendFail(text, rep, r.message);
				if (A.cid === cid) { renderMessages('keep'); }
				return;
			}
			if (to && !cid) {
				// the dialog exists now: switch to it
				delete A.drafts['u' + to.id];
				A.to = null;
				A.cid = 0;
				if (window.history && history.replaceState) { history.replaceState({}, '', url('chat', r.chat_id)); }
				loadChats().then(function () { openChat(r.chat_id, false); });
				return;
			}
			if (A.cid !== cid) { return; }
			mergeItems([r.message]);
			renderMessages('bottom');
			loadChats();
		});
	}

	/* ---------- invite a person, chat info ---------- */

	/** A row of a people list. With a click handler the row is a button, otherwise the name links to the profile. */
	function personRow(u, sub, click) {
		var b = build('person');
		fillAva(b.ava, u.id, u.name, 'xs', u.online);
		if (click) { b.plain.textContent = u.name; b.link.remove(); b.root.classList.add('is-click'); b.root.addEventListener('click', click); }
		else { b.link.textContent = u.name; b.link.href = url('user', u.id); b.plain.remove(); }
		if (sub) { b.sub.textContent = sub; } else { b.sub.remove(); }
		return b.root;
	}

	function doInvite(u, md) {
		api('invite', { chat: A.cid, user: u.id }).then(function (res) {
			if (!res.success) { Snd.play('error'); toast(res.message); return; }
			Snd.play('sent');
			A.view = res.chat;
			renderHead();
			md.close();
			toast(t('invited_ok', { name: u.name }), { ms: 3500 });
			pollChat(true);
			loadChats();
		});
	}

	function inviteModal() {
		if (!A.view) { return; }
		var md = openModal('invite'), r = md.r, ul = r.list;
		r.hint.textContent = r.hint.getAttribute(A.view.type === 'dm' ? 'data-dm' : 'data-group');
		var timer = null, seq = 0;
		function showHint(txt) { clear(ul); if (txt) { var li = el('li'); li.appendChild(el('div', 's', txt)); ul.appendChild(li); } }
		r.search.addEventListener('input', function () {
			clearTimeout(timer);
			var q = r.search.value.trim();
			if (q.length < 2) { showHint(''); return; }
			var my = ++seq;
			timer = setTimeout(function () {
				api('usersearch', { chat: A.cid, q: q }).then(function (res) {
					if (my !== seq) { return; }
					clear(ul);
					if (!res.success) { showHint(res.message); return; }
					if (!res.users.length) { showHint(t('nothing_found')); return; }
					res.users.forEach(function (u) {
						ul.appendChild(personRow(u, '', function () { doInvite(u, md); }));
					});
				});
			}, 250);
		});
		setTimeout(function () { r.search.focus(); }, 30);
	}

	function infoModal() {
		var v = A.view;
		if (!v) { return; }
		var md = openModal('info'), r = md.r, cid = A.cid;
		r.title.textContent = v.title;

		if (v.type === 'group') {
			r.titleInput.value = v.title;
			r.saveTitle.addEventListener('click', function () {
				api('rename', { chat: cid, title: r.titleInput.value }).then(function (res) {
					if (!res.success) { toast(res.message); return; }
					A.view = res.chat;
					renderHead();
					loadChats();
					pollChat(true);
					md.close();
				});
			});
		} else { r.renameRow.remove(); }

		r.membersLbl.textContent = t('members_title', { n: v.members.length });
		v.members.forEach(function (m) {
			r.members.appendChild(personRow(m, m.me ? t('you_member') : (m.online ? t('online') : seenText(m.seen)), null));
		});
		if (v.invited && v.invited.length) {
			v.invited.forEach(function (m) { r.invited.appendChild(personRow(m, t('waiting'), null)); });
		} else { r.invitedBox.remove(); }

		r.invite.addEventListener('click', function () { md.close(); inviteModal(); });
		r.mute.textContent = r.mute.getAttribute(v.muted ? 'data-l-off' : 'data-l-on');
		r.mute.addEventListener('click', function () { md.close(); toggleMute(); });
		if (v.type === 'group') {
			var armed = false;
			r.leave.addEventListener('click', function () {
				if (!armed) {
					armed = true;
					r.leave.textContent = r.leave.getAttribute('data-l-confirm');
					setTimeout(function () { armed = false; r.leave.textContent = r.leave.getAttribute('data-l-leave'); }, 3000);
					return;
				}
				api('leave', { chat: cid }).then(function (res) {
					if (!res.success) { toast(res.message); return; }
					md.close();
					closeChat(true);
					loadChats();
					syncNow();
				});
			});
		} else { r.leave.remove(); }
	}

	/* ---------- settings: the personal access password ---------- */

	function settingsModal() {
		if (!B.pwdAllowed) { return; }
		var md = openModal('settings'), r = md.r;

		function refresh() {
			var has = !!B.hasPwd;
			r.note.textContent = r.note.getAttribute(has ? 'data-has' : 'data-none');
			r.oldWrap.hidden = !has;
			r.save.textContent = r.save.getAttribute(has ? 'data-l-change' : 'data-l-set');
			r.remove.hidden = !has;
		}
		refresh();

		r.save.addEventListener('click', function () {
			r.err.textContent = '';
			r.err.classList.remove('is-ok');
			if (Array.from(r.new1.value).length < 8) { r.err.textContent = t('err_pwd_short'); return; }
			if (r.new1.value !== r.new2.value) { r.err.textContent = t('pwd_mismatch'); return; }
			api('setpass', { pwd: r.new1.value, old: B.hasPwd ? r.old.value : '' }).then(function (res) {
				if (!res.success) { r.err.textContent = errText(res); return; }
				if (res.token) { S.token = res.token; }
				B.hasPwd = true;
				B.gate = 'open';
				r.err.classList.add('is-ok');
				r.err.textContent = t('pwd_saved');
				r.new1.value = r.new2.value = r.old.value = '';
				refresh();
			});
		});
		r.remove.addEventListener('click', function () {
			r.err.textContent = '';
			r.err.classList.remove('is-ok');
			api('delpass', { old: r.old.value }).then(function (res) {
				if (!res.success) { r.err.textContent = errText(res); return; }
				B.hasPwd = false;
				md.close();
				toast(t('pwd_removed'), { ms: 2500 });
			});
		});
	}

	/* ====================================================== start */

	function init() {
		setCounters((B.sync && B.sync.unread) || 0, (B.sync && B.sync.invites) || 0);
		applySync(B.sync);
		initProfile();
		if (isApp) { bootApp(); }
		syncLoop();
		document.addEventListener('visibilitychange', function () {
			if (!document.hidden && Date.now() - lastSyncAt > POLL * 1000) { syncNow(); }
			syncLoop();
		});
	}

	init();
})();
