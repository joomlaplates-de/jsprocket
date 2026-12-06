/**
 * JSprocket – layout "strips": previous/next, page dots, optional autoplay.
 * Scrolling itself is native (CSS scroll snap), so touch, trackpad and keyboard work as usual.
 * Buttons jump to exact card positions – scrollBy() and scroll snap do not reliably agree on a target.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const setup = (root) => {
  const viewport = root.querySelector('.jps-strips-viewport');
  const strips = [...root.querySelectorAll('.jps-strip')];
  const prev = root.querySelector('[data-prev]');
  const next = root.querySelector('[data-next]');
  const dots = root.querySelector('[data-dots]');
  const toggle = root.querySelector('[data-jps-toggle]');
  const delay = Number(root.dataset.autoplay) || 0;

  if (strips.length === 0) {
    return;
  }

  const maxScroll = () => viewport.scrollWidth - viewport.clientWidth;
  const offset = (index) => strips[index].offsetLeft - strips[0].offsetLeft;
  const step = () => (strips.length > 1 ? offset(1) : viewport.clientWidth);
  const perPage = () => Math.max(1, Math.round((viewport.clientWidth + 1) / step()));
  const pageCount = () => Math.ceil(strips.length / perPage());
  const currentIndex = () => (viewport.scrollLeft >= maxScroll() - 2 ? strips.length - 1 : Math.round(viewport.scrollLeft / step()));
  const atEnd = () => viewport.scrollLeft >= maxScroll() - 2;

  const goToIndex = (index) => {
    const target = Math.max(0, Math.min(strips.length - 1, index));
    viewport.scrollTo({ left: Math.min(offset(target), maxScroll()), behavior: reducedMotion.matches ? 'auto' : 'smooth' });
  };

  const goToPage = (page) => goToIndex(page * perPage());

  const update = () => {
    if (prev) prev.disabled = viewport.scrollLeft <= 2;
    if (next) next.disabled = atEnd();

    if (!dots) {
      return;
    }

    const count = pageCount();

    if (dots.children.length !== count) {
      dots.replaceChildren(...Array.from({ length: count }, (_, page) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', (root.dataset.labelPage || '%d').replace('%d', String(page + 1)));
        dot.addEventListener('click', () => goToPage(page));
        return dot;
      }));
    }

    const active = atEnd() ? count - 1 : Math.floor(currentIndex() / perPage());
    [...dots.children].forEach((dot, page) => dot.setAttribute('aria-current', String(page === active)));
  };

  prev?.addEventListener('click', () => goToIndex(Math.round(viewport.scrollLeft / step()) - perPage()));
  next?.addEventListener('click', () => goToIndex(Math.round(viewport.scrollLeft / step()) + perPage()));

  let frame = 0;
  viewport.addEventListener('scroll', () => {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(update);
  }, { passive: true });

  new ResizeObserver(update).observe(viewport);
  update();

  if (!delay || !toggle) {
    return;
  }

  // Autoplay: next page, back to the start at the end. Pauses on hover/focus.
  let timer = 0;
  let playing = !reducedMotion.matches;
  let hovered = false;

  const tick = () => (atEnd() ? goToIndex(0) : goToIndex(Math.round(viewport.scrollLeft / step()) + perPage()));
  const restart = () => {
    window.clearInterval(timer);
    if (playing && !hovered) timer = window.setInterval(tick, delay);
  };

  const setPlaying = (value) => {
    playing = value;
    toggle.setAttribute('aria-pressed', String(!playing));
    toggle.setAttribute('aria-label', playing ? toggle.dataset.labelPause : toggle.dataset.labelPlay);
    toggle.firstElementChild.className = playing ? 'jps-icon-pause' : 'jps-icon-play';
    restart();
  };

  root.addEventListener('mouseenter', () => { hovered = true; restart(); });
  root.addEventListener('mouseleave', () => { hovered = false; restart(); });
  viewport.addEventListener('focusin', () => { hovered = true; restart(); });
  viewport.addEventListener('focusout', () => { hovered = false; restart(); });
  toggle.addEventListener('click', () => setPlaying(!playing));

  setPlaying(playing);
};

document.querySelectorAll('[data-jps-strips]').forEach(setup);
