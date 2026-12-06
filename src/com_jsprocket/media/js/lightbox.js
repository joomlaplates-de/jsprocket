/**
 * JSprocket – lightbox.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 *
 * Usage: a container with [data-jps-lightbox] and links inside with [data-jps-lightbox-item]
 * (href = large image, optional data-caption, data-description, data-alt). All links of one
 * container form a set you can browse through – also links that are currently hidden.
 *
 * Native <dialog>: focus stays inside, Esc closes, focus returns to the clicked picture.
 * Keys: ← → Home End, Esc. Swipe on touch screens. Neighbouring pictures are preloaded.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const t = (key, fallback) => (window.Joomla?.Text?._(key, fallback) || fallback);

const icon = (path) => `<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${path}</svg>`;

let dialog = null;
let parts = {};
const state = { links: [], index: 0, trigger: null };

const build = () => {
  dialog = document.createElement('dialog');
  dialog.className = 'jps-lightbox';
  dialog.setAttribute('aria-label', t('COM_JSPROCKET_LIGHTBOX_LABEL', 'Image viewer'));
  dialog.innerHTML = `
    <div class="jps-lb-stage">
      <figure class="jps-lb-figure">
        <img class="jps-lb-img" alt="" decoding="async">
        <figcaption class="jps-lb-caption"><strong class="jps-lb-title"></strong><span class="jps-lb-desc"></span></figcaption>
      </figure>
    </div>
    <p class="jps-lb-counter" aria-live="polite"></p>
    <button type="button" class="jps-lb-btn jps-lb-close" aria-label="${t('COM_JSPROCKET_CLOSE', 'Close')}">${icon('<path d="M6 6l12 12M18 6L6 18"/>')}</button>
    <button type="button" class="jps-lb-btn jps-lb-prev" aria-label="${t('COM_JSPROCKET_PREVIOUS', 'Previous')}">${icon('<path d="M15 5l-7 7 7 7"/>')}</button>
    <button type="button" class="jps-lb-btn jps-lb-next" aria-label="${t('COM_JSPROCKET_NEXT', 'Next')}">${icon('<path d="M9 5l7 7-7 7"/>')}</button>`;

  document.body.append(dialog);

  parts = {
    img: dialog.querySelector('.jps-lb-img'),
    caption: dialog.querySelector('.jps-lb-caption'),
    title: dialog.querySelector('.jps-lb-title'),
    desc: dialog.querySelector('.jps-lb-desc'),
    counter: dialog.querySelector('.jps-lb-counter'),
    prev: dialog.querySelector('.jps-lb-prev'),
    next: dialog.querySelector('.jps-lb-next'),
  };

  dialog.querySelector('.jps-lb-close').addEventListener('click', () => dialog.close());
  parts.prev.addEventListener('click', () => show(state.index - 1, -1));
  parts.next.addEventListener('click', () => show(state.index + 1, 1));

  // Click on the dark background (not on the picture or a button) closes
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog || event.target.classList.contains('jps-lb-stage')) {
      dialog.close();
    }
  });

  dialog.addEventListener('keydown', (event) => {
    const keys = { ArrowLeft: () => show(state.index - 1, -1), ArrowRight: () => show(state.index + 1, 1), Home: () => show(0, -1), End: () => show(state.links.length - 1, 1) };

    if (keys[event.key] && !event.altKey && !event.ctrlKey && !event.metaKey) {
      event.preventDefault();
      keys[event.key]();
    }
  });

  dialog.addEventListener('close', () => {
    document.documentElement.classList.remove('jps-lightbox-open');
    parts.img.removeAttribute('src');
    state.trigger?.focus({ preventScroll: true });
  });

  parts.img.addEventListener('load', () => dialog.classList.remove('is-loading'));
  parts.img.addEventListener('error', () => dialog.classList.remove('is-loading'));

  // Swipe
  let startX = null;
  let startY = 0;

  dialog.addEventListener('pointerdown', (event) => {
    if (event.pointerType !== 'mouse') {
      startX = event.clientX;
      startY = event.clientY;
    }
  });

  dialog.addEventListener('pointerup', (event) => {
    if (startX === null) {
      return;
    }

    const dx = event.clientX - startX;
    const dy = event.clientY - startY;
    startX = null;

    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) {
      show(state.index + (dx < 0 ? 1 : -1), dx < 0 ? 1 : -1);
    }
  });
};

const preload = (index) => {
  const link = state.links[(index + state.links.length) % state.links.length];

  if (link) {
    const image = new Image();
    image.decoding = 'async';
    image.src = link.href;
  }
};

function show(index, direction = 0) {
  const total = state.links.length;

  if (!total) {
    return;
  }

  state.index = (index + total) % total;

  const link = state.links[state.index];
  const title = link.dataset.caption || '';
  const description = link.dataset.description || '';

  dialog.classList.add('is-loading');
  dialog.dataset.direction = direction > 0 ? 'next' : (direction < 0 ? 'prev' : '');

  // Restart the entry animation
  parts.img.classList.remove('is-entering');
  void parts.img.offsetWidth;
  parts.img.classList.add('is-entering');

  parts.img.src = link.href;
  parts.img.alt = link.dataset.alt || link.querySelector('img')?.alt || title;
  parts.title.textContent = title;
  parts.desc.textContent = description;
  parts.caption.hidden = !title && !description;
  parts.counter.textContent = total > 1 ? `${state.index + 1} / ${total}` : '';
  parts.prev.hidden = total < 2;
  parts.next.hidden = total < 2;

  preload(state.index + 1);
  preload(state.index - 1);
}

const open = (root, link) => {
  if (!dialog) {
    build();
  }

  state.links = [...root.querySelectorAll('[data-jps-lightbox-item]')];
  state.trigger = link;

  show(Math.max(0, state.links.indexOf(link)));

  document.documentElement.classList.add('jps-lightbox-open');
  dialog.showModal();
};

document.addEventListener('click', (event) => {
  const link = event.target.closest?.('[data-jps-lightbox-item]');
  const root = link?.closest('[data-jps-lightbox]');

  // New tab / window stays possible with modifier keys or the middle mouse button
  if (!root || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
    return;
  }

  event.preventDefault();
  open(root, link);
});
