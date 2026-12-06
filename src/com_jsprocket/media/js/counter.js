/**
 * JSprocket – layouts "counter" and "progress": numbers count up and bars/rings fill once visible.
 * The final values are in the HTML, so without JavaScript (or with reduced motion) everything is shown at once.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const format = (value, el) => {
  const decimals = Number(el.dataset.decimals) || 0;
  const [whole, fraction] = value.toFixed(decimals).split('.');
  const grouped = whole.replace(/\B(?=(\d{3})+(?!\d))/g, el.dataset.thousands ?? '');

  return fraction ? `${grouped}${el.dataset.decimal ?? '.'}${fraction}` : grouped;
};

const count = (el, duration) => {
  const target = Number(el.dataset.jpsCount) || 0;
  const start = performance.now();
  const step = (now) => {
    const progress = Math.min(1, (now - start) / duration);
    // ease out cubic
    el.textContent = format(target * (1 - (1 - progress) ** 3), el);

    if (progress < 1) {
      requestAnimationFrame(step);
    }
  };

  requestAnimationFrame(step);
};

const start = (root) => {
  const duration = Number(root.dataset.duration) || 0;

  root.classList.add('is-inview');

  if (duration > 0) {
    root.querySelectorAll('[data-jps-count]').forEach((el) => count(el, duration));
  }
};

const observer = 'IntersectionObserver' in window
  ? new IntersectionObserver((entries) => entries.forEach((entry) => {
    if (entry.isIntersecting) {
      observer.unobserve(entry.target);
      start(entry.target);
    }
  }), { threshold: 0.25 })
  : null;

const init = (scope = document) => {
  scope.querySelectorAll('[data-jps-counter]:not(.is-armed)').forEach((root) => {
    root.classList.add('is-armed');

    if (reduce || !observer || Number(root.dataset.duration) === 0) {
      root.classList.add('is-inview', 'is-static');
      return;
    }

    root.querySelectorAll('[data-jps-count]').forEach((el) => {
      el.textContent = format(0, el);
    });
    observer.observe(root);
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => init());
} else {
  init();
}
