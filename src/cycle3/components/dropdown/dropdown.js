// Utility to close all open dropdown menus
export function closeAllDropdowns() {
  document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
  document.querySelectorAll('[role="combobox"]').forEach(c => c.setAttribute('aria-expanded', 'false'));
}

// Toggle dropdown visibility
export function toggleMenu(wrapper) {
  const menu = wrapper.querySelector('.dropdown-menu');
  const expanded = wrapper.getAttribute('aria-expanded') === 'true';
  closeAllDropdowns();
  if (!expanded) {
    menu.style.display = 'block';
    wrapper.setAttribute('aria-expanded', 'true');
    const first = menu.querySelector('[role="option"]') || menu.querySelector('li');
    first && first.focus();
  }
}

// Handle selection
export function handleSelect(wrapper, textEl, item) {
  if (textEl) textEl.textContent = item.textContent.trim();
  closeAllDropdowns();
}

// Initialize all dropdowns
export function initDropdowns() {
  document.querySelectorAll('[role="combobox"]').forEach(wrapper => {
    const label = wrapper.querySelector('.filter-dropdown__label, .dropdown__label');
    const menu = wrapper.querySelector('.dropdown-menu');

    wrapper.addEventListener('click', (e) => {
      if (e.target.closest('.dropdown-menu')) return;
      toggleMenu(wrapper);
    });

    wrapper.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        toggleMenu(wrapper);
      }
      if (e.key === 'Escape') {
        closeAllDropdowns();
        wrapper.focus();
      }
    });

    if (menu) {
      menu.querySelectorAll('li').forEach(li => {
        li.setAttribute('role', 'option');
        li.addEventListener('click', () => handleSelect(wrapper, label, li));
        li.addEventListener('keydown', (e) => {
          if (e.key === 'Enter') handleSelect(wrapper, label, li);
        });
      });
    }
  });

  // Close dropdowns on outside click
  document.addEventListener('click', (e) => {
    if (!e.target.closest('[role="combobox"]')) closeAllDropdowns();
  });
}
