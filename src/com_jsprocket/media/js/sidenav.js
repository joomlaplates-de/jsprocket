/**
 * JSprocket – layouts "iconnav", "floating" and "dotnav".
 * 1. Moves every bar to <body>: a parent with transform, filter or a CSS container would otherwise turn
 *    position: fixed into "fixed inside that parent".
 * 2. Floating buttons on touch screens: the first tap opens a button, the second follows the link.
 * 3. Dot nav with "Highlight current section": aria-current="true" on the dot of the section in view.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const bars = document.querySelectorAll('[data-jps-sidenav]');

bars.forEach((bar) => {
  if (bar.parentElement !== document.body) {
    document.body.append(bar);
  }
});

// ---- Floating buttons: tap to open on touch screens -----------------------------------------------
const closeAll = (except = null) => {
  document.querySelectorAll('[data-jps-floating] .jps-sn-link.is-open').forEach((link) => {
    if (link !== except) {
      link.classList.remove('is-open');
    }
  });
};

let touch = false;

document.addEventListener('pointerdown', (event) => {
  touch = event.pointerType === 'touch' || event.pointerType === 'pen';
}, { capture: true, passive: true });

document.addEventListener('click', (event) => {
  const link = event.target instanceof Element ? event.target.closest('[data-jps-floating] .jps-sn-link') : null;

  if (!link) {
    closeAll();
    return;
  }

  if (touch && !link.classList.contains('is-open')) {
    event.preventDefault();
    closeAll(link);
    link.classList.add('is-open');
    return;
  }

  closeAll();
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') {
    closeAll();
  }
});

// ---- Dot nav: highlight the section in view ------------------------------------------------------
const sectionOf = (link) => {
  const url = new URL(link.href, window.location.href);

  if (url.hash.length < 2 || url.origin + url.pathname + url.search !== window.location.origin + window.location.pathname + window.location.search) {
    return null;
  }

  try {
    return document.getElementById(decodeURIComponent(url.hash.slice(1)));
  } catch {
    return null;
  }
};

document.querySelectorAll('[data-jps-sidenav][data-jps-spy]').forEach((bar) => {
  const pairs = [...bar.querySelectorAll('.jps-sn-link')]
    .map((link) => ({ link, section: sectionOf(link) }))
    .filter((pair) => pair.section);

  if (pairs.length === 0 || !('IntersectionObserver' in window)) {
    return;
  }

  const visible = new Set();
  const update = () => {
    // The first section (in page order) that crosses the middle band of the window wins
    const current = pairs.find((pair) => visible.has(pair.section));

    // Between two sections the last one stays marked
    if (!current) {
      return;
    }

    pairs.forEach((pair) => {
      if (pair === current) {
        pair.link.setAttribute('aria-current', 'true');
      } else {
        pair.link.removeAttribute('aria-current');
      }
    });
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        visible.add(entry.target);
      } else {
        visible.delete(entry.target);
      }
    });
    update();
  }, { rootMargin: '-45% 0px -45% 0px' });

  pairs.forEach((pair) => observer.observe(pair.section));
});
