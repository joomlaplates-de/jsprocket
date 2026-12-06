/**
 * JSprocket – layout "mosaic": filter by tag, sort, "load more".
 *
 * Changes are animated with the View Transitions API where available (tiles glide to their new place);
 * other browsers show the CSS fade-in of the tiles. Reduced motion → no animation.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const setup = (root) => {
  const grid = root.querySelector('.jps-mosaic-grid');
  const items = [...grid.children];
  const perView = Number(root.dataset.perView) || 0;
  const more = root.querySelector('[data-more]');
  const status = root.querySelector('[data-status]');
  const filters = [...root.querySelectorAll('[data-filter]')];
  const sortSelect = root.querySelector('[data-sort]');

  const state = { filter: '*', sort: 'default', limit: perView || Infinity };

  const matches = (item) => state.filter === '*' || item.dataset.tags.split(' ').includes(state.filter);

  const sorted = () => {
    const list = [...items];
    const collator = new Intl.Collator(document.documentElement.lang || undefined, { sensitivity: 'base', numeric: true });

    if (state.sort === 'title') {
      list.sort((a, b) => collator.compare(a.dataset.title, b.dataset.title));
    } else if (state.sort === 'date') {
      list.sort((a, b) => Number(b.dataset.date) - Number(a.dataset.date));
    } else {
      list.sort((a, b) => Number(a.dataset.order) - Number(b.dataset.order));
    }

    return list;
  };

  const render = () => {
    let shown = 0;
    let total = 0;

    sorted().forEach((item) => {
      grid.append(item);

      const visible = matches(item);
      total += visible ? 1 : 0;
      item.hidden = !(visible && shown < state.limit);
      shown += item.hidden ? 0 : 1;
    });

    if (more) {
      more.hidden = shown >= total;
    }

    if (status) {
      status.textContent = (root.dataset.textCount || '%d').replace('%d', String(total));
    }
  };

  const update = (change) => {
    change();

    if (!document.startViewTransition || reducedMotion.matches || document.visibilityState !== 'visible') {
      render();
      return Promise.resolve();
    }

    // Each tile needs its own name for the duration of the transition.
    items.forEach((item) => {
      item.style.viewTransitionName = `${root.id}-${item.dataset.order}`;
      item.style.viewTransitionClass = 'jps-tile-vt';
    });

    const transition = document.startViewTransition(render);

    // A transition is skipped when the next one starts quickly – that is fine.
    transition.ready.catch(() => {});

    transition.finished.finally(() => {
      items.forEach((item) => {
        item.style.viewTransitionName = '';
        item.style.viewTransitionClass = '';
      });
    });

    return transition.updateCallbackDone.catch(() => {});
  };

  filters.forEach((button) => {
    button.addEventListener('click', () => update(() => {
      state.filter = button.dataset.filter;
      state.limit = perView || Infinity;
      filters.forEach((other) => {
        const active = other === button;
        other.classList.toggle('active', active);
        other.setAttribute('aria-pressed', String(active));
      });
    }));
  });

  sortSelect?.addEventListener('change', () => update(() => { state.sort = sortSelect.value; }));

  more?.addEventListener('click', () => {
    const firstNew = sorted().filter(matches)[state.limit];

    // Keyboard users continue at the first new tile.
    update(() => { state.limit += perView; })
      .then(() => firstNew?.querySelector('a, button')?.focus({ preventScroll: true }));
  });

  render();
};

document.querySelectorAll('[data-jps-mosaic]').forEach(setup);
