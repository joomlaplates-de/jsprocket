/**
 * JSprocket – layout "headlines": rotates the headlines (slide/fade), previous/next, pause.
 * The marquee mode runs on CSS only – the button just pauses it.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const setup = (root) => {
  const toggle = root.querySelector('[data-jps-toggle]');
  const marquee = root.dataset.mode === 'marquee';
  const items = [...root.querySelectorAll('.jps-headlines-list > .jps-headline')];
  const delay = Number(root.dataset.interval) || 5000;

  // Marquee: fill one run up to the ticker width (otherwise the loop shows a gap), then set the duration
  // from the configured speed in pixels per second.
  if (marquee) {
    const [first, second] = root.querySelectorAll('.jps-marquee > .jps-headlines-list');
    const viewport = root.querySelector('.jps-headlines-viewport');
    const originals = [...first.children];

    const fill = () => {
      let guard = 0;

      while (first.scrollWidth < viewport.clientWidth && guard++ < 20) {
        originals.forEach((headline) => {
          const copy = headline.cloneNode(true);
          copy.setAttribute('aria-hidden', 'true');
          copy.querySelectorAll('a').forEach((link) => link.setAttribute('tabindex', '-1'));
          first.append(copy);
        });
      }

      second.replaceChildren(...[...first.children].map((headline) => headline.cloneNode(true)));
      root.style.setProperty('--jps-marquee-duration', `${Math.max(5, first.scrollWidth / (Number(root.dataset.speed) || 70))}s`);
    };

    fill();
    new ResizeObserver(fill).observe(viewport);
  }

  let playing = !reducedMotion.matches;
  let hovered = false;
  let timer = 0;
  let index = 0;

  const show = (next) => {
    const count = items.length;

    if (count < 2) return;

    items[index].classList.remove('is-active');
    items[index].classList.add('is-leaving');
    // Same duration as the CSS transition (option "Animation speed")
    const value = getComputedStyle(root).getPropertyValue('--jps-duration').trim();
    const ms = value.endsWith('ms') ? parseFloat(value) : (parseFloat(value) * 1000 || 750);
    window.setTimeout((old) => old.classList.remove('is-leaving'), ms + 50, items[index]);

    index = (next + count) % count;
    items[index].classList.add('is-active');
  };

  const restart = () => {
    window.clearInterval(timer);

    if (!marquee && playing && !hovered) {
      timer = window.setInterval(() => show(index + 1), delay);
    }
  };

  const setPlaying = (value) => {
    playing = value;
    root.classList.toggle('is-paused', !playing);

    if (toggle) {
      toggle.setAttribute('aria-pressed', String(!playing));
      toggle.setAttribute('aria-label', playing ? toggle.dataset.labelPause : toggle.dataset.labelPlay);
      toggle.firstElementChild.className = playing ? 'jps-icon-pause' : 'jps-icon-play';
    }

    restart();
  };

  root.querySelector('[data-prev]')?.addEventListener('click', () => { show(index - 1); restart(); });
  root.querySelector('[data-next]')?.addEventListener('click', () => { show(index + 1); restart(); });
  toggle?.addEventListener('click', () => setPlaying(!playing));

  root.addEventListener('mouseenter', () => { hovered = true; restart(); });
  root.addEventListener('mouseleave', () => { hovered = false; restart(); });
  root.addEventListener('focusin', () => { hovered = true; restart(); });
  root.addEventListener('focusout', () => { hovered = false; restart(); });

  setPlaying(playing);
};

document.querySelectorAll('[data-jps-headlines]').forEach(setup);
