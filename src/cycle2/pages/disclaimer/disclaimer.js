// Minimal page script: set focus to the page title for keyboard users
document.addEventListener('DOMContentLoaded', () => {
  const title = document.getElementById('page-title');
  if (title) {
    title.setAttribute('tabindex', '-1');
    title.focus();
  }
});
