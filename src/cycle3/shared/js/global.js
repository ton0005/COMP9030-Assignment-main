import { initDropdowns } from './dropdown/dropdown.js';
import { initTextareaCounter } from './textarea/textarea.js';
import { initNavbarMobile } from './navbar/navbar.js';
import { initDashboardToggle } from './dashboard/dashboard.js';

document.addEventListener("DOMContentLoaded", () => {
  initDropdowns();
  initTextareaCounter('notes', 'charCount');
  initNavbarMobile();
  initDashboardToggle();
});
