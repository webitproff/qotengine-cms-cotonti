/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.admin.js
 *
 * Path:     plugins/marketimages/js/marketimages.admin.js
 * Purpose:  Admin panel script (vanilla JS), loaded only on the tab "Import from attacher" (the tabs themselves are
 *           plain links, see marketimages.admin.php). It runs the import of images from the "attacher" plugin with a progress bar:
 *           scan, start / pause / resume / restart, counters and a table of problem files. The import is a chain
 *           of short AJAX steps; the server returns the cursor of the last processed image, so the import can be
 *           stopped, resumed (even after a page reload within the session) and is safe to repeat.
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Dec 3, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
(function () {
	'use strict';

	const store = {
		get(k) { try { return window.localStorage.getItem(k); } catch (e) { return null; } },
		set(k, v) { try { window.localStorage.setItem(k, v); } catch (e) { /* storage unavailable */ } },
		del(k) { try { window.localStorage.removeItem(k); } catch (e) { /* storage unavailable */ } }
	};

	/* ---------- Import from attacher ---------- */
	function initImport(box) {
		let cfg;
		try { cfg = JSON.parse(box.dataset.mimImport || '{}'); } catch (e) { cfg = {}; }
		if (!cfg.endpoint) { return; }
		const T = cfg.i18n || {};
		const $ = (sel) => box.querySelector(sel);
		const el = {
			type: $('[data-imp-type]'), scan: $('[data-imp-scan]'), start: $('[data-imp-start]'),
			stop: $('[data-imp-stop]'), reset: $('[data-imp-reset]'), bar: $('[data-imp-bar]'),
			status: $('[data-imp-status]'), problems: $('[data-imp-problems]'), body: $('[data-imp-problems-body]'),
			more: $('[data-imp-more]'), total: $('[data-imp-total]')
		};
		const keys = ['imported', 'exists', 'quota', 'missing', 'small', 'failed'];
		const MAXP = 200;
		const KEY = 'mim_import_state';
		let state = null;
		let running = false;
		let stopReq = false;
		let total = Number(cfg.total || 0);
		let problemsShown = 0;
		let problemsHidden = 0;

		function fresh() {
			const s = { type: el.type ? el.type.value : '', cursor: { item: 0, order: 0, id: 0 }, processed: 0, finished: false };
			keys.forEach((k) => { s[k] = 0; });
			return s;
		}
		function load() {
			try {
				const s = JSON.parse(store.get(KEY) || 'null');
				if (s && typeof s === 'object' && s.cursor) { return s; }
			} catch (e) { /* ignore */ }
			return null;
		}
		function save() { if (state) { store.set(KEY, JSON.stringify(state)); } }

		function esc(s) {
			const d = document.createElement('div');
			d.textContent = String(s);
			return d.innerHTML;
		}
		function setStatus(text, cls) {
			if (!el.status) { return; }
			el.status.textContent = text;
			el.status.className = 'small ' + (cls || 'text-body-secondary');
		}
		function render() {
			keys.forEach((k) => {
				const n = box.querySelector('[data-imp-n="' + k + '"]');
				if (n) { n.textContent = String(state ? state[k] : 0); }
			});
			const done = state ? state.processed : 0;
			let pct = total > 0 ? Math.min(100, Math.round(done / total * 100)) : 0;
			if (state && state.finished) { pct = 100; }
			if (el.bar) {
				el.bar.style.width = pct + '%';
				el.bar.textContent = pct + '%';
				el.bar.setAttribute('aria-valuenow', String(pct));
				el.bar.classList.toggle('progress-bar-animated', running);
				el.bar.classList.toggle('progress-bar-striped', running);
			}
			if (el.total) { el.total.textContent = done + ' / ' + total; }
			const canResume = state && !state.finished && state.processed > 0;
			if (el.start) {
				el.start.disabled = running;
				el.start.textContent = canResume ? (T.resume || 'Resume') : (T.start || 'Start');
			}
			if (el.stop) { el.stop.disabled = !running; }
			if (el.reset) { el.reset.disabled = running || !state || state.processed === 0; }
			if (el.type) { el.type.disabled = running || !!canResume; }
		}
		function addProblems(list) {
			if (!el.body || !list || !list.length) { return; }
			list.forEach((p) => {
				if (problemsShown >= MAXP) { problemsHidden++; return; }
				const tr = document.createElement('tr');
				tr.innerHTML = '<td>' + esc(p.att_id) + '</td><td>#' + esc(p.item) + '</td><td class="font-monospace small text-break">'
					+ esc(p.file) + '</td><td class="small">' + esc(p.message) + '</td>';
				el.body.appendChild(tr);
				problemsShown++;
			});
			if (el.problems) { el.problems.hidden = false; }
			if (el.more) {
				el.more.hidden = problemsHidden === 0;
				el.more.textContent = (T.more || 'And more') + ': ' + problemsHidden;
			}
		}
		function clearProblems() {
			if (el.body) { el.body.innerHTML = ''; }
			problemsShown = 0;
			problemsHidden = 0;
			if (el.problems) { el.problems.hidden = true; }
			if (el.more) { el.more.hidden = true; }
		}

		async function post(action, extra) {
			const fd = new FormData();
			fd.append('x', cfg.token);
			Object.keys(extra || {}).forEach((k) => fd.append(k, String(extra[k])));
			const resp = await fetch(cfg.endpoint + (cfg.endpoint.indexOf('?') >= 0 ? '&' : '?') + 'a=' + action, {
				method: 'POST', body: fd, credentials: 'same-origin', headers: { Accept: 'application/json' }
			});
			let data = null;
			try { data = await resp.json(); } catch (e) { /* not JSON */ }
			if (!data || !data.ok) {
				const err = new Error((data && (data.message || data.error)) || ('HTTP ' + resp.status));
				err.code = data && data.error;
				throw err;
			}
			return data;
		}

		async function scan() {
			if (el.scan) { el.scan.disabled = true; }
			try {
				const d = await post('attacher_scan');
				total = d.images;
				['images', 'items', 'orphans', 'not_images', 'imported'].forEach((k) => {
					const n = box.querySelector('[data-imp-scan-n="' + k + '"]');
					if (n) { n.textContent = String(d[k]); }
				});
				setStatus((T.scanned || 'Scanned') + ': ' + d.images, 'text-body-secondary');
				render();
			} catch (e) {
				setStatus((T.error || 'Error') + ': ' + e.message, 'text-danger');
			} finally {
				if (el.scan) { el.scan.disabled = false; }
			}
		}

		async function loop() {
			running = true;
			stopReq = false;
			state.finished = false;
			render();
			setStatus(T.running || 'Importing...', 'text-primary');
			let failures = 0;
			while (!stopReq && !state.finished) {
				try {
					const d = await post('attacher_run', {
						type: state.type, citem: state.cursor.item, corder: state.cursor.order, cid: state.cursor.id
					});
					failures = 0;
					keys.forEach((k) => { state[k] += Number(d[k] || 0); });
					state.processed += Number(d.processed || 0);
					state.cursor = d.cursor || state.cursor;
					if (state.processed > total) { total = state.processed; }
					addProblems(d.problems);
					if (d.done) { state.finished = true; }
					save();
					render();
				} catch (e) {
					// the step is idempotent: retry a couple of times before giving up
					failures++;
					if (failures >= 3) {
						setStatus((T.error || 'Error') + ': ' + e.message + ' ' + (T.paused_hint || ''), 'text-danger');
						break;
					}
					await new Promise((r) => setTimeout(r, 1500 * failures));
				}
			}
			running = false;
			render();
			if (state.finished) {
				setStatus(T.finished || 'Finished', 'text-success');
			} else if (stopReq) {
				setStatus(T.paused || 'Paused', 'text-warning');
			}
		}

		el.scan && el.scan.addEventListener('click', scan);
		el.start && el.start.addEventListener('click', () => {
			if (running) { return; }
			if (!state || state.finished) { state = fresh(); clearProblems(); }
			if (!state.type) { state.type = el.type ? el.type.value : ''; }
			if (!state.type) { setStatus(T.no_type || 'Choose a type', 'text-danger'); return; }
			save();
			loop();
		});
		el.stop && el.stop.addEventListener('click', () => { stopReq = true; el.stop.disabled = true; });
		el.reset && el.reset.addEventListener('click', () => {
			if (running) { return; }
			if (T.confirm_reset && !window.confirm(T.confirm_reset)) { return; }
			state = null;
			store.del(KEY);
			clearProblems();
			setStatus('', '');
			render();
		});

		state = load();
		if (state && el.type && Array.from(el.type.options).some((o) => o.value === state.type)) {
			el.type.value = state.type;
		} else {
			state = null;
		}
		render();
		if (state && !state.finished && state.processed > 0) {
			setStatus(T.resume_hint || 'The previous import can be resumed', 'text-warning');
		}
	}

	document.addEventListener('DOMContentLoaded', () => {
		document.querySelectorAll('[data-mim-import]').forEach(initImport);
	});
})();
