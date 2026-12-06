/**
 * JSprocket – layout "tabs": optional autoplay.
 * Stops on hover/focus and for good once the visitor picks a tab. No autoplay with reduced motion.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

document.querySelectorAll('.jps-tabs[data-jps-autoplay]').forEach((root) => {
  const delay = Number(root.dataset.jpsAutoplay);
  const Tab = window.bootstrap?.Tab;
  const buttons = [...root.querySelectorAll(':scope > .jps-tabs-nav > [role="tab"]')];

  if (!delay || !Tab || buttons.length < 2 || reducedMotion.matches) {
    return;
  }

  let timer = 0;
  let stopped = false;

  const next = () => {
    const current = buttons.findIndex((button) => button.classList.contains('active'));
    Tab.getOrCreateInstance(buttons[(current + 1) % buttons.length]).show();
  };

  const start = () => {
    window.clearInterval(timer);

    if (!stopped) {
      timer = window.setInterval(next, delay);
    }
  };

  const pause = () => window.clearInterval(timer);

  root.addEventListener('mouseenter', pause);
  root.addEventListener('mouseleave', start);
  root.addEventListener('focusin', pause);
  root.addEventListener('focusout', start);
  root.addEventListener('pointerdown', () => { stopped = true; pause(); });
  root.addEventListener('keydown', () => { stopped = true; pause(); });

  // Only run while the widget is visible.
  new IntersectionObserver(([entry]) => (entry.isIntersecting ? start() : pause())).observe(root);
});
