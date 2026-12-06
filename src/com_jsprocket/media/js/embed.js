/**
 * JSprocket – privacy-friendly embeds (layouts "video" and "map").
 * Nothing is loaded from YouTube, Vimeo, Google or OpenStreetMap before the visitor clicks.
 * "Always load" is remembered per provider in the visitor's browser (localStorage) and can be revoked.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */

// Only these addresses may be loaded; the server builds them, this is a second check.
const HOSTS = {
  youtube: 'https://www.youtube-nocookie.com/embed/',
  vimeo: 'https://player.vimeo.com/video/',
  gmaps: 'https://maps.google.com/maps?',
  osm: 'https://www.openstreetmap.org/export/embed.html?',
};

const key = (provider) => `jps-consent-${provider}`;

const remembered = (provider) => {
  try {
    return localStorage.getItem(key(provider)) === '1';
  } catch {
    return false;
  }
};

const allowed = (provider, src) => Boolean(HOSTS[provider]) && src.startsWith(HOSTS[provider]);

function load(box, clicked) {
  const provider = box.dataset.jpsConsent;
  let src = box.dataset.src || '';

  if (!allowed(provider, src) || box.classList.contains('is-loaded')) {
    return;
  }

  // Remembered consent loads the player, but a video only starts after a click.
  if (!clicked) {
    src = src.replace(/([?&])autoplay=1/, '$1autoplay=0');
  }

  const frame = document.createElement('iframe');
  frame.src = src;
  frame.title = box.dataset.title || '';
  frame.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
  frame.allowFullscreen = true;
  frame.referrerPolicy = 'strict-origin-when-cross-origin';
  frame.loading = clicked ? 'eager' : 'lazy';
  box.replaceChildren(frame);
  box.classList.add('is-loaded');

  if (clicked) {
    frame.focus?.();
  }

  if (!clicked && remembered(provider) && !box.parentElement.querySelector(':scope > .jps-consent-revoke')) {
    const revoke = document.createElement('button');
    revoke.type = 'button';
    revoke.className = 'jps-consent-revoke';
    revoke.textContent = box.dataset.revoke || '';
    revoke.addEventListener('click', () => {
      try {
        localStorage.removeItem(key(provider));
      } catch {
        // storage blocked
      }
      window.location.reload();
    });
    box.after(revoke);
  }
}

function setup(box) {
  if (box.classList.contains('is-ready')) {
    return;
  }

  box.classList.add('is-ready');
  const provider = box.dataset.jpsConsent;

  if (remembered(provider)) {
    load(box, false);
    return;
  }

  box.querySelector('[data-jps-consent-load]')?.addEventListener('click', () => {
    if (box.querySelector('[data-jps-consent-remember]')?.checked) {
      try {
        localStorage.setItem(key(provider), '1');
      } catch {
        // storage blocked: load this one only
      }

      document.querySelectorAll(`[data-jps-consent="${provider}"]`).forEach((other) => {
        if (other !== box) {
          load(other, false);
        }
      });
    }

    load(box, true);
  });
}

/**
 * Map with several locations: the buttons switch the address card and the map.
 */
function locations(map) {
  const buttons = [...map.querySelectorAll('[data-jps-location]')];
  const cards = [...map.querySelectorAll('[data-jps-location-card]')];
  const box = map.querySelector('[data-jps-consent]');

  if (buttons.length < 2 || !box) {
    return;
  }

  buttons.forEach((button) => button.addEventListener('click', () => {
    const index = button.dataset.jpsLocation;

    buttons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
    cards.forEach((card) => {
      card.hidden = card.dataset.jpsLocationCard !== index;
    });

    const src = button.dataset.src || '';

    if (!allowed(box.dataset.jpsConsent, src)) {
      return;
    }

    box.dataset.src = src;
    box.dataset.title = button.dataset.title || box.dataset.title;
    const frame = box.querySelector('iframe');

    if (frame) {
      frame.src = src;
      frame.title = box.dataset.title;
    }
  }));
}

const init = (scope = document) => {
  scope.querySelectorAll('[data-jps-consent]').forEach(setup);
  scope.querySelectorAll('.jps-map[data-jps-map]').forEach((map) => {
    if (!map.dataset.jpsMapReady) {
      map.dataset.jpsMapReady = '1';
      locations(map);
    }
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => init());
} else {
  init();
}
