/**
 * JSprocket – layouts "gallery" and "portfolio" (grid theme): filter, "load more", masonry.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 *
 * - Filter buttons [data-filter] match the space separated keys in data-tags of the items.
 *   Filtered out items get [data-jps-filtered] (the modal skips them when browsing).
 * - "Load more" reveals the next step of the matching items. Hidden pictures are not downloaded
 *   (loading="lazy" + hidden) until they are shown.
 * - Masonry in reading order: a fine grid (8px rows) where every tile spans as many rows as it
 *   needs. Proportions come from the width/height attributes, so nothing jumps while pictures
 *   load and "load more" only appends at the end. Without JS, CSS columns are used.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const ROW = 8;

const initMasonry = (root) => {
  const list = root.querySelector('.jps-gallery-list');

  if (!list || !('ResizeObserver' in window)) {
    return () => {};
  }

  root.classList.add('is-js-masonry');

  const layout = () => {
    const styles = getComputedStyle(list);
    const columns = styles.gridTemplateColumns.split(' ').filter(Boolean).length || 1;
    const gap = parseFloat(styles.columnGap) || 0;
    const width = (list.clientWidth - gap * (columns - 1)) / columns;

    list.querySelectorAll('.jps-gallery-item:not([hidden])').forEach((item) => {
      const img = item.querySelector('img');
      const w = Number(img?.getAttribute('width')) || img?.naturalWidth || 4;
      const h = Number(img?.getAttribute('height')) || img?.naturalHeight || 3;
      // Text below the picture (portfolio "title below") adds to the height
      const extra = item.querySelector('[data-masonry-extra]')?.offsetHeight || 0;

      item.style.gridRowEnd = `span ${Math.max(1, Math.ceil((width * (h / w) + extra + gap) / ROW))}`;
    });
  };

  // Pictures without width/height attributes: correct the span once they are loaded
  list.querySelectorAll('img:not([width])').forEach((img) => img.addEventListener('load', layout, { once: true }));

  new ResizeObserver(layout).observe(list);
  layout();

  return layout;
};

const initGallery = (root) => {
  if (root.dataset.jpsReady) {
    return;
  }

  root.dataset.jpsReady = '1';

  const items = [...root.querySelectorAll('.jps-gallery-item')];
  const more = root.querySelector('[data-more]');
  const status = root.querySelector('[data-status]');
  const count = root.querySelector('[data-count]');
  const filters = [...root.querySelectorAll('[data-filter]')];
  const perView = Number(root.dataset.perView) || 0;
  const step = Number(root.dataset.step) || perView || items.length;
  const template = root.dataset.textStatus || '%1$d / %2$d';
  const relayout = root.classList.contains('jps-gallery-masonry') ? initMasonry(root) : () => {};

  const state = { filter: '*', limit: perView || Infinity };

  const matches = (item) => state.filter === '*' || (item.dataset.tags || '').split(' ').includes(state.filter);

  const update = (revealFrom = null) => {
    const matching = items.filter(matches);
    let shown = 0;
    let firstNew = null;

    items.forEach((item) => {
      const match = matching.includes(item);
      const visible = match && shown < state.limit;
      const wasHidden = item.hidden;

      item.toggleAttribute('data-jps-filtered', !match);
      item.hidden = !visible;
      shown += visible ? 1 : 0;

      if (visible && wasHidden && revealFrom !== null) {
        item.style.setProperty('--jps-reveal', Math.max(0, shown - revealFrom - 1));
        item.classList.remove('jps-revealed');
        void item.offsetWidth;
        item.classList.add('jps-revealed');
        firstNew ??= item;
      }
    });

    const text = template.replace('%1$d', shown).replace('%2$d', matching.length);

    if (count) {
      count.textContent = text;
    }

    if (more) {
      const done = shown >= matching.length;
      more.hidden = done;
      more.closest('.jps-gallery-more')?.classList.toggle('is-done', done);
    }

    relayout();

    return { text, firstNew };
  };

  filters.forEach((button) => {
    button.addEventListener('click', () => {
      state.filter = button.dataset.filter || '*';
      state.limit = perView || Infinity;

      filters.forEach((other) => {
        const active = other === button;
        other.classList.toggle('active', active);
        other.setAttribute('aria-pressed', String(active));
      });

      const { text } = update(0);

      if (status) {
        status.textContent = text;
      }
    });
  });

  more?.addEventListener('click', () => {
    const before = items.filter((item) => !item.hidden).length;

    state.limit += step;

    const { text, firstNew } = update(before);

    if (status) {
      status.textContent = text;
    }

    // Keyboard users continue with the first new entry
    firstNew?.querySelector('a, [tabindex]')?.focus({ preventScroll: true });
  });
};

const init = () => document.querySelectorAll('[data-jps-gallery]').forEach(initGallery);

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
