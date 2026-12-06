/**
 * JSprocket – content modal (portfolio).
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 *
 * Usage: a container with [data-jps-modal] (data-modal-style = split | centered | full) and links
 * inside with [data-jps-modal-item]:
 *   href          real page of the entry (used as URL while the modal is open, and without JS)
 *   data-src      JSON endpoint (articles), returns {title, category, date, image, imageAlt, html, url}
 *   or a <template class="jps-modal-tpl"> inside the link's item with the body HTML (own entries),
 *   plus data-title, data-meta, data-image, data-image-alt on the link.
 *
 * Native <dialog>: focus stays inside, Esc closes. The address bar shows the entry URL, so the
 * modal can be shared and the browser's back button closes it. ← → browse to the neighbours.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const t = (key, fallback) => (window.Joomla?.Text?._(key, fallback) || fallback);
const icon = (path) => `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${path}</svg>`;

const cache = new Map();
const state = { links: [], index: 0, trigger: null, pushed: false, title: '', controller: null, style: 'split' };
let dialog = null;
let el = {};

const build = () => {
  dialog = document.createElement('dialog');
  dialog.className = 'jps-modal';
  dialog.setAttribute('aria-labelledby', 'jps-modal-title');
  dialog.innerHTML = `
    <div class="jps-modal-inner">
      <div class="jps-modal-media"><img class="jps-modal-img" alt="" decoding="async"></div>
      <article class="jps-modal-content" tabindex="-1">
        <header class="jps-modal-header">
          <p class="jps-modal-meta"></p>
          <h2 class="jps-modal-title" id="jps-modal-title"></h2>
        </header>
        <div class="jps-modal-body"></div>
        <p class="jps-modal-footer"><a class="jps-modal-permalink" href="#">${t('COM_JSPROCKET_OPEN_PAGE', 'Open page')} <span aria-hidden="true">→</span></a></p>
      </article>
    </div>
    <div class="jps-modal-bar">
      <span class="jps-modal-counter" aria-live="polite"></span>
      <button type="button" class="jps-modal-btn jps-modal-prev" aria-label="${t('COM_JSPROCKET_PREVIOUS', 'Previous')}">${icon('<path d="M15 5l-7 7 7 7"/>')}</button>
      <button type="button" class="jps-modal-btn jps-modal-next" aria-label="${t('COM_JSPROCKET_NEXT', 'Next')}">${icon('<path d="M9 5l7 7-7 7"/>')}</button>
      <button type="button" class="jps-modal-btn jps-modal-close" aria-label="${t('COM_JSPROCKET_CLOSE', 'Close')}">${icon('<path d="M6 6l12 12M18 6L6 18"/>')}</button>
    </div>`;

  document.body.append(dialog);

  el = {
    media: dialog.querySelector('.jps-modal-media'),
    img: dialog.querySelector('.jps-modal-img'),
    content: dialog.querySelector('.jps-modal-content'),
    meta: dialog.querySelector('.jps-modal-meta'),
    title: dialog.querySelector('.jps-modal-title'),
    body: dialog.querySelector('.jps-modal-body'),
    permalink: dialog.querySelector('.jps-modal-permalink'),
    counter: dialog.querySelector('.jps-modal-counter'),
    prev: dialog.querySelector('.jps-modal-prev'),
    next: dialog.querySelector('.jps-modal-next'),
  };

  dialog.querySelector('.jps-modal-close').addEventListener('click', () => dialog.close());
  el.prev.addEventListener('click', () => go(state.index - 1));
  el.next.addEventListener('click', () => go(state.index + 1));

  // Click on the backdrop area closes (only in the "centered" style there is one)
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) {
      dialog.close();
    }
  });

  dialog.addEventListener('keydown', (event) => {
    // Arrow keys browse – but not while the visitor is in a form field inside the content
    if (event.target.closest?.('input, textarea, select, [contenteditable]') || event.altKey || event.ctrlKey || event.metaKey) {
      return;
    }

    if (event.key === 'ArrowLeft' && state.links.length > 1) {
      event.preventDefault();
      go(state.index - 1);
    } else if (event.key === 'ArrowRight' && state.links.length > 1) {
      event.preventDefault();
      go(state.index + 1);
    }
  });

  dialog.addEventListener('close', () => {
    state.controller?.abort();
    document.documentElement.classList.remove('jps-modal-open');
    document.title = state.title;

    if (state.pushed && history.state?.jpsModal) {
      state.pushed = false;
      history.back();
    }

    state.trigger?.focus({ preventScroll: true });
  });

  // Browser back button closes the modal
  window.addEventListener('popstate', () => {
    if (dialog.open && !history.state?.jpsModal) {
      state.pushed = false;
      dialog.close();
    }
  });

  el.img.addEventListener('load', () => el.media.classList.remove('is-loading'));
  el.img.addEventListener('error', () => el.media.classList.remove('is-loading'));
};

const fromLink = (link) => {
  const template = link.closest('[data-jps-modal-entry]')?.querySelector('template.jps-modal-tpl');

  return {
    title: link.dataset.title || '',
    category: link.dataset.meta || '',
    date: '',
    image: link.dataset.image || '',
    imageAlt: link.dataset.imageAlt || '',
    html: template ? template.innerHTML : '',
    url: link.href,
  };
};

const load = async (link) => {
  const src = link.dataset.src;

  if (!src) {
    return fromLink(link);
  }

  if (cache.has(src)) {
    return cache.get(src);
  }

  state.controller?.abort();
  state.controller = new AbortController();

  const response = await fetch(src, { headers: { Accept: 'application/json' }, signal: state.controller.signal });

  if (!response.ok) {
    throw new Error(String(response.status));
  }

  const data = await response.json();
  cache.set(src, data);

  return data;
};

const render = (data, link) => {
  const image = data.image || link.dataset.image || '';

  el.media.hidden = !image;
  dialog.classList.toggle('has-image', Boolean(image));

  if (image) {
    el.media.classList.add('is-loading');
    el.img.src = image;
    el.img.alt = data.imageAlt || '';
  } else {
    el.img.removeAttribute('src');
  }

  el.title.textContent = data.title || link.dataset.title || '';
  el.meta.textContent = [data.category, data.date].filter(Boolean).join(' · ');
  el.meta.hidden = !el.meta.textContent;
  // Content comes from the site's own articles/entries (same HTML as on the article page)
  el.body.innerHTML = data.html || '';
  el.permalink.href = data.url || link.href;
  el.permalink.parentElement.hidden = !link.dataset.src;

  document.title = `${el.title.textContent} – ${state.title}`;
};

const preload = (index) => {
  const link = state.links[(index + state.links.length) % state.links.length];

  if (link?.dataset.src && !cache.has(link.dataset.src)) {
    fetch(link.dataset.src, { headers: { Accept: 'application/json' } })
      .then((r) => (r.ok ? r.json() : null))
      .then((data) => data && cache.set(link.dataset.src, data))
      .catch(() => {});
  }
};

async function go(index) {
  const total = state.links.length;

  if (!total) {
    return;
  }

  state.index = (index + total) % total;

  const link = state.links[state.index];

  el.counter.textContent = total > 1 ? `${state.index + 1} / ${total}` : '';
  el.prev.hidden = total < 2;
  el.next.hidden = total < 2;
  dialog.classList.add('is-loading');

  // Show what we already know at once (title, image from the tile), the body follows
  render(fromLink(link), link);

  if (link.dataset.src) {
    el.body.innerHTML = `<p class="jps-modal-loading">${t('COM_JSPROCKET_LOADING', 'Loading …')}</p>`;
  }

  if (history.state?.jpsModal) {
    history.replaceState({ jpsModal: true }, '', link.href);
  }

  try {
    const data = await load(link);

    if (state.links[state.index] === link) {
      render(data, link);
    }
  } catch (error) {
    if (error.name !== 'AbortError') {
      el.body.innerHTML = '';
      const p = document.createElement('p');
      p.className = 'jps-modal-error';
      p.textContent = t('COM_JSPROCKET_LOAD_ERROR', 'The content could not be loaded.');
      el.body.append(p);
      el.permalink.parentElement.hidden = false;
    }
  } finally {
    dialog.classList.remove('is-loading');
  }

  el.content.scrollTop = 0;
  dialog.querySelector('.jps-modal-inner').scrollTop = 0;
  preload(state.index + 1);
}

const open = (root, link) => {
  if (!dialog) {
    build();
  }

  state.links = [...root.querySelectorAll('[data-jps-modal-item]')].filter((item) => !item.closest('[data-jps-filtered]'));
  state.trigger = link;
  state.title = document.title;
  state.style = ['split', 'centered', 'full'].includes(root.dataset.modalStyle) ? root.dataset.modalStyle : 'split';

  dialog.className = `jps-modal jps-modal-${state.style}`;

  if (!history.state?.jpsModal) {
    history.pushState({ jpsModal: true }, '', link.href);
    state.pushed = true;
  }

  document.documentElement.classList.add('jps-modal-open');
  dialog.showModal();
  el.content.focus({ preventScroll: true });

  go(Math.max(0, state.links.indexOf(link)));
};

document.addEventListener('click', (event) => {
  // Further links of the same entry (image, button) open the entry's main link
  const alias = event.target.closest?.('[data-jps-modal-alias]');
  const link = alias
    ? alias.closest('[data-jps-modal-entry]')?.querySelector('[data-jps-modal-item]')
    : event.target.closest?.('[data-jps-modal-item]');
  const root = link?.closest('[data-jps-modal]');

  if (!root || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
    return;
  }

  event.preventDefault();
  open(root, link);
});
