// Basic interactivity for filtering, search, select-all and menus
(() => {
  const selectAll = document.getElementById('select-all');
  const checkboxes = () => Array.from(document.querySelectorAll('tbody input[type="checkbox"]'));

  selectAll?.addEventListener('change', e => {
    checkboxes().forEach(cb => cb.checked = e.target.checked);
  });

  // Fake search - highlights rows matching the query
  const form = document.querySelector('.filter-form');
  form?.addEventListener('submit', e => {
    e.preventDefault();
    const q = (document.getElementById('q')?.value || '').toLowerCase().trim();
    const rows = Array.from(document.querySelectorAll('#user-table tbody tr'));
    rows.forEach(r => {
      const text = r.innerText.toLowerCase();
      r.style.opacity = q && !text.includes(q) ? 0.35 : 1;
    });
  });

  // Simple per-row 'menu' toggles
  document.querySelectorAll('.menu-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('aria-controls');
      const menu = document.getElementById(id);
      const open = !(menu.hasAttribute('hidden'));
      document.querySelectorAll('menu[type="toolbar"]').forEach(m => m.setAttribute('hidden', ''));
      if (!open) {
        menu.removeAttribute('hidden');
        btn.setAttribute('aria-expanded', 'true');
      } else {
        menu.setAttribute('hidden','');
        btn.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // Bulk actions just count selected and alert (placeholder for backend)
  const bulk = {
    activate: document.getElementById('activate-all'),
    suspend: document.getElementById('suspend-all'),
    delete: document.getElementById('delete-all')
  };
  Object.entries(bulk).forEach(([k, el]) => {
    el?.addEventListener('click', () => {
      const n = checkboxes().filter(cb => cb.checked).length;
      alert(`${k.toUpperCase()} ${n || 'no'} user(s) — demo only`);
    });
  });
})();