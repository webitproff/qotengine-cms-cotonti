/**
 * Market images (cover, photo tiles, slider) plugin for Cotonti v1.+, PHP v8.5+, MySQL-8.4+
 *
 * Filename: marketimages.gallery.js
 *
 * Path:     plugins/marketimages/js/marketimages.gallery.js
 * Purpose:  Public gallery behaviour: (1) the "carousel" template (big image, prev/next, swipe, keyboard,
 *           one-row thumbnail strip, caption, counter); (2) binds Fancybox (loaded by the THEME, not by this plugin) to the
 *           plugin galleries unless the setting "fancybox" is off. Fancybox may load after this script, so the binding waits for it (up to 4 s).
 *           If Fancybox is absent the links simply open the image in a new tab.
 *
 * Source and updates   https://github.com/webitproff/marketimages-cotonti
 *
 * Date: Nov 28, 2026
 *
 * @package marketimages
 * @version 1.1.0
 * @author webitproff
 * @copyright Copyright (c) webitproff 2026 | https://github.com/webitproff
 * @license BSD
 */
(function () {
	'use strict';

	function initCarousel(root) {
		if (root.__mimCarousel) return;
		root.__mimCarousel = true;
		const slides = Array.from(root.querySelectorAll('.mim-slide'));
		const thumbs = Array.from(root.querySelectorAll('[data-mim-thumb]'));
		const strip = root.querySelector('[data-mim-thumbs]');
		const counter = root.querySelector('[data-mim-counter]');
		const caption = root.querySelector('[data-mim-caption]');
		const stage = root.querySelector('.mim-carousel-stage');
		let index = Math.max(0, slides.findIndex((s) => s.classList.contains('is-active')));

		function preload(i) {
			const img = slides[(i + slides.length) % slides.length].querySelector('img');
			if (img && img.loading === 'lazy') img.loading = 'eager';
		}

		function go(n) {
			if (!slides.length) return;
			index = (n + slides.length) % slides.length;
			slides.forEach((s, k) => s.classList.toggle('is-active', k === index));
			thumbs.forEach((t, k) => {
				t.classList.toggle('is-active', k === index);
				t.setAttribute('aria-selected', k === index ? 'true' : 'false');
			});
			if (counter) counter.textContent = (index + 1) + ' / ' + slides.length;
			if (caption) caption.textContent = slides[index].getAttribute('data-caption') || '';
			if (strip && thumbs[index]) {
				strip.scrollTo({ left: thumbs[index].offsetLeft - (strip.clientWidth - thumbs[index].offsetWidth) / 2, behavior: 'smooth' });
			}
			preload(index + 1);
			preload(index - 1);
		}

		const prev = root.querySelector('[data-mim-prev]');
		const next = root.querySelector('[data-mim-next]');
		if (prev) prev.addEventListener('click', () => go(index - 1));
		if (next) next.addEventListener('click', () => go(index + 1));
		thumbs.forEach((t) => t.addEventListener('click', () => go(Number(t.dataset.mimThumb))));

		root.addEventListener('keydown', (e) => {
			if (e.target !== root) return;
			if (e.key === 'ArrowLeft') { e.preventDefault(); go(index - 1); }
			if (e.key === 'ArrowRight') { e.preventDefault(); go(index + 1); }
		});

		// swipe; a swipe must not open the lightbox
		let startX = null, startY = 0, swiped = false;
		stage.addEventListener('pointerdown', (e) => { startX = e.clientX; startY = e.clientY; swiped = false; });
		stage.addEventListener('pointerup', (e) => {
			if (startX === null) return;
			const dx = e.clientX - startX, dy = e.clientY - startY;
			startX = null;
			if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) {
				swiped = true;
				go(index + (dx < 0 ? 1 : -1));
			}
		});
		stage.addEventListener('pointercancel', () => { startX = null; });
		// links and images are natively draggable, which cancels the pointer sequence
		stage.addEventListener('dragstart', (e) => e.preventDefault());
		stage.addEventListener('click', (e) => {
			if (swiped) { e.preventDefault(); e.stopPropagation(); swiped = false; }
		}, true);

		go(index);
	}

	/**
	 * "Product page" gallery: vertical thumbnail rail, big image, hover zoom (mouse only),
	 * thumbnails switch the image on hover or click, swipe on touch screens, click opens the lightbox.
	 */
	function initAmazon(root) {
		if (root.__mimAmazon) return;
		root.__mimAmazon = true;
		const slides = Array.from(root.querySelectorAll('[data-mim-slide]'));
		const thumbs = Array.from(root.querySelectorAll('[data-mim-thumb]'));
		const counter = root.querySelector('[data-mim-counter]');
		const caption = root.querySelector('[data-mim-caption]');
		const stage = root.querySelector('[data-mim-stage]');
		let index = Math.max(0, slides.findIndex((s) => s.classList.contains('is-active')));
		const canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;

		function go(n) {
			if (!slides.length) return;
			index = (n + slides.length) % slides.length;
			slides.forEach((s, k) => s.classList.toggle('is-active', k === index));
			thumbs.forEach((t, k) => {
				t.classList.toggle('is-active', k === index);
				t.setAttribute('aria-selected', k === index ? 'true' : 'false');
			});
			if (counter) counter.textContent = (index + 1) + ' / ' + slides.length;
			if (caption) caption.textContent = slides[index].getAttribute('data-caption') || '';
			const img = slides[index].querySelector('img');
			if (img && img.loading === 'lazy') img.loading = 'eager';
		}

		thumbs.forEach((t) => {
			const i = Number(t.dataset.mimThumb);
			t.addEventListener('click', () => go(i));
			if (canHover) t.addEventListener('mouseenter', () => go(i));
			t.addEventListener('focus', () => go(i));
		});

		root.addEventListener('keydown', (e) => {
			if (e.target !== root) return;
			if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); go(index - 1); }
			if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); go(index + 1); }
		});

		// hover zoom: the zoom origin follows the pointer
		if (canHover) {
			stage.addEventListener('mouseenter', () => stage.classList.add('is-zoom'));
			stage.addEventListener('mouseleave', () => stage.classList.remove('is-zoom'));
			stage.addEventListener('mousemove', (e) => {
				const r = stage.getBoundingClientRect();
				stage.style.setProperty('--mim-zx', Math.max(0, Math.min(100, ((e.clientX - r.left) / r.width) * 100)) + '%');
				stage.style.setProperty('--mim-zy', Math.max(0, Math.min(100, ((e.clientY - r.top) / r.height) * 100)) + '%');
			});
		}

		// swipe on touch screens; a swipe must not open the lightbox
		let startX = null, startY = 0, swiped = false;
		stage.addEventListener('pointerdown', (e) => { if (e.pointerType === 'mouse') return; startX = e.clientX; startY = e.clientY; swiped = false; });
		stage.addEventListener('pointerup', (e) => {
			if (startX === null) return;
			const dx = e.clientX - startX, dy = e.clientY - startY;
			startX = null;
			if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) {
				swiped = true;
				go(index + (dx < 0 ? 1 : -1));
			}
		});
		stage.addEventListener('pointercancel', () => { startX = null; });
		stage.addEventListener('dragstart', (e) => e.preventDefault());
		stage.addEventListener('click', (e) => {
			if (swiped) { e.preventDefault(); e.stopPropagation(); swiped = false; }
		}, true);

		go(index);
	}

	function bindFancybox() {
		let tries = 0;
		(function wait() {
			if (window.Fancybox && typeof window.Fancybox.bind === 'function') {
				window.Fancybox.bind('[data-fancybox^="mim-"]', {});
			} else if (tries++ < 40) {
				setTimeout(wait, 100);
			}
		})();
	}

	function init() {
		document.querySelectorAll('[data-mim-carousel]').forEach(initCarousel);
		document.querySelectorAll('[data-mim-amazon]').forEach(initAmazon);
		if (document.querySelector('[data-mim-bind="1"]')) bindFancybox();
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
})();
