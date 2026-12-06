/**
 * JSprocket – shared carousel behaviour (layouts "features", "quotes"): play/pause button and reduced motion.
 * Bootstrap's own data API does the rest (data-bs-ride, data-bs-slide …).
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const setup = (element) => {
  const Carousel = window.bootstrap?.Carousel;
  const toggle = element.querySelector('[data-jps-toggle]');

  if (!Carousel || !toggle) {
    return;
  }

  const interval = Number(element.dataset.bsInterval) || 6000;
  const pause = element.dataset.bsPause === 'false' ? false : 'hover';

  // Re-create the instance so a paused slider stays paused (Bootstrap resumes on mouseleave otherwise).
  const setPlaying = (playing) => {
    Carousel.getInstance(element)?.dispose();
    const instance = Carousel.getOrCreateInstance(element, {
      ride: playing ? 'carousel' : false,
      interval: playing ? interval : false,
      pause,
    });

    if (playing) {
      instance.cycle();
    } else {
      instance.pause();
    }

    toggle.setAttribute('aria-pressed', String(!playing));
    toggle.setAttribute('aria-label', playing ? toggle.dataset.labelPause : toggle.dataset.labelPlay);
    toggle.firstElementChild.className = playing ? 'jps-icon-pause' : 'jps-icon-play';
    element.dataset.jpsPlaying = String(playing);
  };

  // Bootstrap must not be disposed in the middle of a slide animation – wait for its end.
  const whenIdle = (callback) => {
    if (element.querySelector('.carousel-item-next, .carousel-item-prev')) {
      element.addEventListener('slid.bs.carousel', () => callback(), { once: true });
    } else {
      callback();
    }
  };

  toggle.addEventListener('click', () => {
    const play = element.dataset.jpsPlaying === 'false';
    whenIdle(() => setPlaying(play));
  });

  // No automatic movement for visitors who asked for reduced motion.
  setPlaying(!reducedMotion.matches);
};

document.querySelectorAll('[data-jps-carousel]').forEach(setup);
