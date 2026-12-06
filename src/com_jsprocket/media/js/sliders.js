/**
 * JSprocket – layout "sliders": opens a panel on click, keyboard and (optionally) hover.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const canHover = window.matchMedia('(hover: hover)');

const setup = (root) => {
  const panels = [...root.querySelectorAll('.jps-slider-panel')];
  const toggles = panels.map((panel) => panel.querySelector('.jps-slider-toggle'));

  const activate = (index) => {
    panels.forEach((panel, i) => {
      const active = i === index;
      panel.classList.toggle('is-active', active);
      toggles[i].setAttribute('aria-expanded', String(active));
      panel.querySelector('.jps-slider-content')?.toggleAttribute('inert', !active);
    });
  };

  toggles.forEach((toggle, index) => {
    toggle.addEventListener('click', () => activate(index));
    toggle.addEventListener('focus', () => activate(index));
    toggle.addEventListener('keydown', (event) => {
      const step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[event.key];

      if (step) {
        event.preventDefault();
        toggles[(index + step + toggles.length) % toggles.length].focus();
      }
    });

    if (root.dataset.trigger === 'hover') {
      panels[index].addEventListener('mouseenter', () => canHover.matches && activate(index));
    }
  });

  activate(0);
};

document.querySelectorAll('[data-jps-sliders]').forEach(setup);
