/**
 * JSprocket – scroll effect.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 * Widgets with data-jps-reveal appear when they scroll into view. With "one after another"
 * (data-jps-reveal-stagger) the cards/tiles/entries appear in turn; sliders, carousels and tabs
 * always appear as a whole, because their hidden slides must not be touched.
 */
(() => {
  'use strict';

  const ITEMS = '.jps-item, .jps-gallery-item';
  // Items inside these containers are slides or panes – animate the widget as a whole instead.
  const WHOLE = '.carousel, .tab-content, [class*="-viewport"], .jps-sliders, .jps-headlines';
  const STEP = 90;
  const MAX_STEP = 6;

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const root = document.documentElement;

  const show = (el, delay) => {
    if (delay > 0) {
      el.style.setProperty('--jps-reveal-delay', `${delay}ms`);
    }
    el.classList.add('is-revealed');
  };

  // Everything already scrolled past (top margin huge) appears immediately, also after anchor jumps.
  const observer = 'IntersectionObserver' in window && !reduce
    ? new IntersectionObserver((entries) => {
      // Entries that arrive together appear one after another, in document order.
      let order = 0;
      entries
        .filter((entry) => entry.isIntersecting)
        .sort((a, b) => (a.target.compareDocumentPosition(b.target) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1))
        .forEach((entry) => {
          observer.unobserve(entry.target);
          const stagger = entry.target.hasAttribute('data-jps-reveal-item');
          show(entry.target, stagger ? Math.min(order++, MAX_STEP) * STEP : 0);
        });
    }, { threshold: 0, rootMargin: '100000px 0px -40px 0px' })
    : null;

  function prepare(widget) {
    if (widget.classList.contains('jps-reveal-ready')) {
      return;
    }

    let targets = [];

    if (widget.hasAttribute('data-jps-reveal-stagger')) {
      targets = [...widget.querySelectorAll(ITEMS)].filter((el) => !el.closest(WHOLE) && !el.parentElement.closest(ITEMS));
    }

    if (targets.length < 2) {
      targets = [widget];
    }

    targets.forEach((el) => {
      el.setAttribute('data-jps-reveal-target', '');
      if (el !== widget) {
        el.setAttribute('data-jps-reveal-item', '');
      }
    });

    widget.classList.add('jps-reveal-ready');

    if (!observer) {
      targets.forEach((el) => show(el, 0));
      return;
    }

    // Apply the hidden start state now (forced style flush), so the transition runs on reveal.
    void widget.offsetHeight;
    targets.forEach((el) => observer.observe(el));
  }

  function init(scope = document) {
    scope.querySelectorAll('.jsprocket[data-jps-reveal]').forEach(prepare);
  }

  // Items hidden by a filter or "more" button stay observed and fade in once they are shown.

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => init());
  } else {
    init();
  }

  root.classList.add('jps-reveal-js');
  window.JSprocketReveal = { init };
})();
