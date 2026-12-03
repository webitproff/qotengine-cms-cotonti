/**
 * TOC AutoTitles Page — vanilla JS plugins/toc_autotitles_page/js/toc_autotitles_page.js
 * Scroll-spy, smooth scroll, collapsible sublists, reading progress, scroll-to-top.
 */
(function () {
    'use strict';

    var CFG = window.TOC_AT_CONFIG || {};
    var smoothScroll     = CFG.smoothScroll !== false;
    var scrollOffset     = parseInt(CFG.scrollOffset, 10) || 80;
    var collapsible      = CFG.collapsible !== false;
    var showProgress     = CFG.showProgress !== false;
    var showScrollTop    = CFG.showScrollTop !== false;
    var darkMode         = CFG.darkMode !== false;
    var excludeIds       = CFG.excludeIds || [];

    document.documentElement.style.setProperty('--toc-scroll-offset', scrollOffset + 'px');

    function ready(fn) {
        if (document.readyState !== 'loading') { fn(); }
        else { document.addEventListener('DOMContentLoaded', fn); }
    }

    ready(function () {
        var wrapper = document.querySelector('.toc-wrapper');
        if (!wrapper) { return; }

        var links        = Array.prototype.slice.call(wrapper.querySelectorAll('.toc-link'));
        var items        = Array.prototype.slice.call(wrapper.querySelectorAll('.toc-item'));
        var progressBar  = wrapper.querySelector('.toc-progress-bar');
        var scrollTopBtn = wrapper.querySelector('.toc-scroll-top');
        var collapseBtn  = wrapper.querySelector('.toc-collapse-btn');
        var toggleBtns   = Array.prototype.slice.call(wrapper.querySelectorAll('.toc-toggle'));

        var headings = [];
        links.forEach(function (link) {
            var href = link.getAttribute('href') || '';
            if (href.charAt(0) !== '#') { return; }
            var id = href.slice(1);
            if (excludeIds.indexOf(id) !== -1) { return; }
            var el = document.getElementById(id);
            if (el) {
                headings.push({ id: id, el: el, link: link });
            }
        });

        if (headings.length === 0) { return; }

        // --- Smooth scroll ---
        links.forEach(function (link) {
            link.addEventListener('click', function (e) {
                var href = this.getAttribute('href') || '';
                if (href.charAt(0) !== '#') { return; }
                var target = document.getElementById(href.slice(1));
                if (!target) { return; }

                e.preventDefault();
                var top = target.getBoundingClientRect().top + window.pageYOffset - scrollOffset;

                if (smoothScroll) {
                    window.scrollTo({ top: top, behavior: 'smooth' });
                } else {
                    window.scrollTo(0, top);
                }

                if (history.pushState) {
                    history.pushState(null, '', href);
                }
            });
        });

        // --- Scroll spy + progress ---
        var ticking = false;

        function update() {
            var scrollPos = window.pageYOffset + scrollOffset + 10;
            var active = null;

            for (var i = headings.length - 1; i >= 0; i--) {
                if (headings[i].el.offsetTop <= scrollPos) {
                    active = headings[i];
                    break;
                }
            }

            links.forEach(function (l) { l.classList.remove('toc-active'); });

            if (active) {
                active.link.classList.add('toc-active');

                // Если узел вложен, раскрыть родителей
                var item = active.link.closest('.toc-item');
                while (item) {
                    var parentAnchor = item.getAttribute('data-parent');
                    if (!parentAnchor) { break; }
                    var parentItem = wrapper.querySelector('.toc-item[data-anchor="' + parentAnchor + '"]');
                    if (!parentItem) { break; }
                    parentItem.classList.remove('toc-item-hidden');
                    var parentToggle = parentItem.querySelector('.toc-toggle');
                    if (parentToggle) {
                        parentToggle.setAttribute('aria-expanded', 'true');
                    }
                    item = parentItem;
                }

                // Автоскролл в sticky-режиме
                if (wrapper.classList.contains('toc-sticky')) {
                    var lr = active.link.getBoundingClientRect();
                    var wr = wrapper.getBoundingClientRect();
                    if (lr.top < wr.top || lr.bottom > wr.bottom) {
                        active.link.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    }
                }
            }

            if (showProgress && progressBar) {
                var docHeight = document.documentElement.scrollHeight - window.innerHeight;
                var progress = docHeight > 0
                    ? Math.min(100, Math.max(0, (window.pageYOffset / docHeight) * 100))
                    : 0;
                progressBar.style.width = progress + '%';
                var pb = progressBar.parentElement;
                if (pb) { pb.setAttribute('aria-valuenow', Math.round(progress)); }
            }

            if (showScrollTop && scrollTopBtn) {
                if (window.pageYOffset > 300) {
                    scrollTopBtn.classList.add('toc-visible');
                } else {
                    scrollTopBtn.classList.remove('toc-visible');
                }
            }

            ticking = false;
        }

        function onScroll() {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        update();

        // --- Scroll to top ---
        if (showScrollTop && scrollTopBtn) {
            scrollTopBtn.addEventListener('click', function () {
                if (smoothScroll) {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    window.scrollTo(0, 0);
                }
            });
        }

        // --- Collapse всего TOC ---
        if (collapsible && collapseBtn) {
            collapseBtn.addEventListener('click', function () {
                var collapsed = wrapper.classList.toggle('toc-collapsed');
                this.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            });
        }

        // --- Сворачивание подразделов ---
        if (collapsible) {
            toggleBtns.forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var item = this.closest('.toc-item');
                    if (!item) { return; }

                    var expanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', expanded ? 'false' : 'true');

                    var anchor = item.getAttribute('data-anchor');
                    if (!anchor) { return; }

                    // Скрываем/показываем все вложенные пункты (у кого parent начинается с этого anchor)
                    var descendants = wrapper.querySelectorAll('.toc-item[data-parent="' + anchor + '"]');
                    descendants.forEach(function (d) {
                        if (expanded) {
                            d.classList.add('toc-item-hidden');
                        } else {
                            d.classList.remove('toc-item-hidden');
                        }
                    });
                });
            });
        }

        // --- Dark mode ---
        if (darkMode && window.matchMedia) {
            var mq = window.matchMedia('(prefers-color-scheme: dark)');
            function apply(e) {
                document.documentElement.setAttribute('data-toc-theme', e.matches ? 'dark' : 'light');
            }
            apply(mq);
            if (mq.addEventListener) { mq.addEventListener('change', apply); }
            else if (mq.addListener) { mq.addListener(apply); }
        }

        // --- Escape сворачивает ---
        wrapper.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                wrapper.classList.add('toc-collapsed');
                if (collapseBtn) { collapseBtn.setAttribute('aria-expanded', 'false'); }
            }
        });
    });
})();