/**
 * JSprocket – layout "events": past dates, month calendar, day view and the visitor's view switch.
 * The server marks past dates too, but cached pages need the visitor's current date.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
const VIEWS = ['list', 'cards', 'calendar', 'day'];
const VIEW_KEY = 'jps-events-view';

const pad = (n) => String(n).padStart(2, '0');
const isoDay = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
const toDate = (iso) => new Date(Number(iso.slice(0, 4)), Number(iso.slice(5, 7)) - 1, Number(iso.slice(8, 10)));

const node = (tag, className, text) => {
  const el = document.createElement(tag);
  el.className = className;

  if (text !== undefined) {
    el.textContent = text;
  }

  return el;
};

// An event covers its start day up to its end day (multi-day events).
const covers = (ev, iso) => {
  const start = ev.dataset.date;
  const end = ev.dataset.end || start;

  return start !== '' && start <= iso && iso <= end;
};

const ended = (ev, today) => (ev.dataset.end || ev.dataset.date) < today;

function setup(box) {
  const today = isoDay(new Date());
  const all = [...box.querySelectorAll('.jps-ev')];

  all.forEach((ev) => ev.classList.toggle('is-past', ev.dataset.date !== '' && ended(ev, today)));

  const cal = box.querySelector('.jps-cal');

  if (!cal) {
    return;
  }

  const grid = cal.querySelector('.jps-cal-grid');
  const label = cal.querySelector('.jps-cal-month');
  const views = box.querySelector('[data-jps-views]');
  const dayBox = box.querySelector('.jps-day');
  const lang = document.documentElement.lang || undefined;
  const hidePast = box.classList.contains('jps-events-hidepast');
  const items = all.filter((ev) => ev.dataset.date && !(hidePast && ended(ev, today)));
  const start = (items.find((ev) => (ev.dataset.end || ev.dataset.date) >= today) || items[items.length - 1])?.dataset.date || today;
  let month = new Date(Number(start.slice(0, 4)), Number(start.slice(5, 7)) - 1, 1);
  let day = today;
  const weekday = new Intl.DateTimeFormat(lang, { weekday: 'short' });
  // 1 January 2024 was a Monday; weeks start on Monday.
  const weekdays = [0, 1, 2, 3, 4, 5, 6].map((i) => weekday.format(new Date(2024, 0, 1 + i)));
  const dayName = new Intl.DateTimeFormat(lang, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  const current = () => VIEWS.find((v) => box.classList.contains(`jps-events-${v}`)) || 'list';

  // Month view limits the list (shown below the grid on small screens) to the month, day view to one day.
  const filter = () => {
    const view = current();
    const first = isoDay(month);
    const last = isoDay(new Date(month.getFullYear(), month.getMonth() + 1, 0));

    all.forEach((ev) => {
      let off = false;

      if (view === 'calendar') {
        off = !ev.dataset.date || (ev.dataset.end || ev.dataset.date) < first || ev.dataset.date > last;
      } else if (view === 'day') {
        off = !covers(ev, day);
      }

      ev.classList.toggle('is-off', off);
    });

    if (dayBox) {
      dayBox.querySelector('.jps-day-empty').hidden = view !== 'day' || items.some((ev) => covers(ev, day));
    }
  };

  const draw = () => {
    const y = month.getFullYear();
    const m = month.getMonth();
    label.textContent = new Intl.DateTimeFormat(lang, { month: 'long', year: 'numeric' }).format(month);
    grid.replaceChildren(...weekdays.map((w) => node('div', 'jps-cal-wd', w)));
    const offset = (new Date(y, m, 1).getDay() + 6) % 7;
    const cells = Math.ceil((offset + new Date(y, m + 1, 0).getDate()) / 7) * 7;

    for (let i = 0; i < cells; i++) {
      const date = new Date(y, m, 1 - offset + i);
      const iso = isoDay(date);
      const cell = node('div', `jps-cal-day${date.getMonth() !== m ? ' is-out' : ''}${iso === today ? ' is-today' : ''}`);
      // With the view switch a day opens the day view; the number is the keyboard-reachable control.
      const num = node(views ? 'button' : 'span', 'jps-cal-num', String(date.getDate()));

      if (views) {
        num.type = 'button';
        num.setAttribute('aria-label', dayName.format(date));
        cell.dataset.openDay = iso;
      }

      cell.append(num);
      const list = items.filter((ev) => covers(ev, iso));

      list.slice(0, 3).forEach((ev) => {
        const link = ev.querySelector('.jps-ev-action a');
        const title = ev.querySelector('.jps-ev-title')?.textContent.trim() || '';
        const chip = node(link ? 'a' : 'span', `jps-cal-ev${ended(ev, today) ? ' is-past' : ''}`, title);

        if (link) {
          chip.href = link.href;
        }

        if (ev.dataset.time && ev.dataset.date === iso) {
          chip.prepend(node('small', '', ev.dataset.time));
        }

        chip.title = `${ev.dataset.time ? `${ev.dataset.time} ` : ''}${title}`;
        cell.append(chip);
      });

      if (list.length > 3) {
        cell.append(node('span', 'jps-cal-more', `+${list.length - 3}`));
      }

      grid.append(cell);
    }

    filter();
  };

  const drawDay = () => {
    if (dayBox) {
      dayBox.querySelector('.jps-day-label').textContent = dayName.format(toDate(day));
      filter();
    }
  };

  const show = (view, remember) => {
    VIEWS.forEach((v) => box.classList.toggle(`jps-events-${v}`, v === view));
    views?.querySelectorAll('[data-jps-view]').forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.jpsView === view)));
    cal.hidden = view !== 'calendar';

    if (dayBox) {
      dayBox.hidden = view !== 'day';
    }

    if (view === 'day') {
      drawDay();
    } else {
      filter();
    }

    if (remember) {
      try {
        localStorage.setItem(VIEW_KEY, view);
      } catch {
        // storage blocked
      }
    }
  };

  cal.querySelectorAll('[data-jps-cal]').forEach((button) => button.addEventListener('click', () => {
    month = new Date(month.getFullYear(), month.getMonth() + (button.dataset.jpsCal === 'prev' ? -1 : 1), 1);
    draw();
  }));

  if (views && dayBox) {
    views.addEventListener('click', (event) => {
      const button = event.target.closest('[data-jps-view]');

      if (button) {
        show(button.dataset.jpsView, true);
      }
    });

    grid.addEventListener('click', (event) => {
      const cell = event.target.closest('[data-open-day]');

      if (!cell || event.target.closest('a')) {
        return;
      }

      day = cell.dataset.openDay;
      show('day', true);
    });

    dayBox.querySelectorAll('[data-jps-day]').forEach((button) => button.addEventListener('click', () => {
      const step = button.dataset.jpsDay;

      if (step === 'today') {
        day = today;
      } else {
        const d = toDate(day);
        d.setDate(d.getDate() + (step === 'prev' ? -1 : 1));
        day = isoDay(d);
      }

      // Keep the month view in step with the day the visitor is looking at.
      month = new Date(Number(day.slice(0, 4)), Number(day.slice(5, 7)) - 1, 1);
      draw();
      drawDay();
    }));

    views.hidden = false;
  }

  box.classList.add('is-ready');
  draw();

  let view = current();

  if (views) {
    try {
      const saved = localStorage.getItem(VIEW_KEY);

      if (VIEWS.includes(saved)) {
        view = saved;
      }
    } catch {
      // storage blocked
    }
  }

  show(view, false);
}

const init = (scope = document) => {
  scope.querySelectorAll('[data-jps-events]:not(.is-init)').forEach((box) => {
    box.classList.add('is-init');
    setup(box);
  });
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => init());
} else {
  init();
}
