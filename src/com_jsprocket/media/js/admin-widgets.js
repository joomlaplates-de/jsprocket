/**
 * JSprocket – copy shortcode buttons in the backend.
 * (C) 2026 JoomlaPlates – GNU General Public License version 2 or later
 */
document.addEventListener('click', async (event) => {
  const button = event.target.closest('.jps-copy');

  if (!button) {
    return;
  }

  const code = button.dataset.shortcode || '';

  try {
    await navigator.clipboard.writeText(code);
  } catch {
    // Fallback for non-secure contexts (plain http on hosts other than localhost)
    const helper = document.createElement('textarea');
    helper.value = code;
    helper.setAttribute('readonly', '');
    helper.style.position = 'fixed';
    helper.style.opacity = '0';
    document.body.append(helper);
    helper.select();
    document.execCommand('copy');
    helper.remove();
  }

  Joomla.renderMessages({ message: [Joomla.Text._('COM_JSPROCKET_SHORTCODE_COPIED').replace('%s', code)] });
});

// Picture card pickers that reload the form (layout): show that something happens
document.addEventListener('change', (event) => {
  const input = event.target.closest?.('.jps-picker input[onchange]');

  if (input) {
    input.closest('.jps-picker').classList.add('is-reloading');
  }
});

// Back/forward cache: never show a picker stuck in the loading state
window.addEventListener('pageshow', () => {
  document.querySelectorAll('.jps-picker.is-reloading').forEach((picker) => picker.classList.remove('is-reloading'));
});

// Layout field: dialog with all layouts
document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-jps-dialog-open]');

  if (opener) {
    const dialog = document.getElementById(opener.dataset.jpsDialogOpen);

    if (dialog) {
      dialog.showModal();
      dialog.querySelector('input:checked')?.closest('[data-jps-search-item]')?.scrollIntoView({ block: 'nearest' });
      dialog.querySelector('[data-jps-search]')?.focus();
    }

    return;
  }

  if (event.target.closest('[data-jps-dialog-close]')) {
    event.target.closest('dialog')?.close();

    return;
  }

  // Click on the backdrop (outside the dialog box) closes it
  if (event.target instanceof HTMLDialogElement && event.target.classList.contains('jps-dialog')) {
    const box = event.target.getBoundingClientRect();
    const inside = event.clientX >= box.left && event.clientX <= box.right && event.clientY >= box.top && event.clientY <= box.bottom;

    if (!inside) {
      event.target.close();
    }
  }
});

// Search boxes: filter the cards of a picker by title and description
document.addEventListener('input', (event) => {
  const input = event.target.closest?.('[data-jps-search]');

  if (!input) {
    return;
  }

  const picker = document.getElementById(input.dataset.jpsSearch);
  const box = input.closest('.jps-search');
  const words = input.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
  let shown = 0;

  picker?.querySelectorAll('[data-jps-search-item]').forEach((card) => {
    const text = card.textContent.toLowerCase();
    const match = words.every((word) => text.includes(word));

    card.hidden = !match;
    shown += match ? 1 : 0;
  });

  box.querySelector('.jps-search-empty').hidden = shown > 0;

  const status = box.querySelector('[data-jps-search-status]');

  if (status) {
    status.textContent = (status.dataset.text || '%d').replace('%d', String(shown));
  }
});

// Enter in a search box must not submit the edit form; on the "New" page it opens the only match
document.addEventListener('keydown', (event) => {
  const input = event.target.closest?.('[data-jps-search]');

  if (!input || event.key !== 'Enter') {
    return;
  }

  event.preventDefault();

  const visible = [...(document.getElementById(input.dataset.jpsSearch)?.querySelectorAll('[data-jps-search-item]:not([hidden])') || [])];

  if (visible.length === 1) {
    visible[0].click();
  }
});
