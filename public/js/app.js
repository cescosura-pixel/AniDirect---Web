document.addEventListener('DOMContentLoaded', () => {
  const $ = (selector, context = document) => context.querySelector(selector);
  const $$ = (selector, context = document) => [...context.querySelectorAll(selector)];

  // Responsive navigation drawer
  const side = $('#side'), scrim = $('#scrim'), burger = $('#burger');
  const closeNav = () => {
    side?.classList.remove('open'); scrim?.classList.remove('open');
    burger?.setAttribute('aria-expanded', 'false');
  };
  const toggleNav = () => {
    const opened = side?.classList.toggle('open');
    scrim?.classList.toggle('open', !!opened);
    burger?.setAttribute('aria-expanded', opened ? 'true' : 'false');
  };
  burger?.addEventListener('click', toggleNav);
  scrim?.addEventListener('click', closeNav);
  window.addEventListener('resize', () => { if (window.innerWidth > 900) closeNav(); });

  // Notification dropdowns
  $$('[data-dd]').forEach(button => button.addEventListener('click', event => {
    event.stopPropagation();
    const menu = $('#' + button.dataset.dd);
    $$('.dd-menu').forEach(other => { if (other !== menu) other.classList.remove('open'); });
    menu?.classList.toggle('open');
  }));
  document.addEventListener('click', () => $$('.dd-menu').forEach(menu => menu.classList.remove('open')));

  // Accessible modal open / close
  $$('[data-modal]').forEach(button => button.addEventListener('click', () => {
    const modal = $('#' + button.dataset.modal);
    if (modal) { modal.classList.add('open'); $('input,select,textarea,button', modal)?.focus(); }
  }));
  $$('.modal').forEach(modal => {
    modal.addEventListener('click', event => {
      if (event.target === modal || event.target.closest('[data-close]')) modal.classList.remove('open');
    });
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      $$('.modal.open').forEach(modal => modal.classList.remove('open'));
      $$('.dd-menu.open').forEach(menu => menu.classList.remove('open'));
      closeNav();
    }
  });

  // Table and card search
  $$('[data-search]').forEach(input => input.addEventListener('input', () => {
    const query = input.value.trim().toLocaleLowerCase();
    const target = $(input.dataset.search);
    if (!target) return;
    $$('tbody tr, .item', target).forEach(row => {
      row.hidden = !row.textContent.toLocaleLowerCase().includes(query);
    });
  }));

  // Table status tabs
  $$('.tabs[data-filter]').forEach(tabs => tabs.addEventListener('click', event => {
    const button = event.target.closest('button[data-val]');
    if (!button) return;
    $$('button', tabs).forEach(item => item.classList.toggle('on', item === button));
    const target = $(tabs.dataset.filter);
    if (!target) return;
    const value = button.dataset.val.toLocaleLowerCase();
    $$('tbody tr, .item', target).forEach(row => {
      row.hidden = !!value && !row.textContent.toLocaleLowerCase().includes(value);
    });
  }));

  // Category filtering for marketplace cards
  $$('[data-cards]').forEach(select => select.addEventListener('change', () => {
    const target = $(select.dataset.cards);
    if (!target) return;
    $$('.item', target).forEach(card => {
      card.hidden = !!select.value && card.dataset.cat !== select.value;
    });
  }));

  // Small inline charts from data attributes
  $$('.bars').forEach(chart => {
    if (chart.dataset.rendered) return;
    let values = [], labels = [];
    try { values = JSON.parse(chart.dataset.bars || '[]'); labels = JSON.parse(chart.dataset.labels || '[]'); }
    catch { return; }
    if (!values.length) return;
    chart.dataset.rendered = 'true';
    const max = Math.max(...values, 1);
    values.forEach((value, index) => {
      const bar = document.createElement('div');
      bar.setAttribute('role', 'img');
      bar.setAttribute('aria-label', `${labels[index] || `Period ${index + 1}`}: ${value}`);
      bar.title = `${labels[index] || ''}: ${value}`;
      bar.style.height = '4px';
      const label = document.createElement('span');
      label.textContent = labels[index] ?? '';
      bar.appendChild(label);
      chart.appendChild(bar);
      requestAnimationFrame(() => { bar.style.height = `${Math.max(5, value / max * 100)}%`; });
    });
  });

  // Confirm actions
  $$('[data-confirm]').forEach(button => button.addEventListener('click', event => {
    if (!window.confirm(button.dataset.confirm)) { event.preventDefault(); return; }
    if (button.dataset.done !== undefined) {
      const row = button.closest('tr,.list-item');
      if (row) { row.style.opacity = '.45'; button.disabled = true; }
    }
  }));
});
