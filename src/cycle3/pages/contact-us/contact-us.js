

// contact-us.js — keep your map code; this is just the submit bit.
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  const errorsEl = document.getElementById('formErrors');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    let errors = [];

    const name    = form.querySelector('#name')?.value.trim() ?? '';
    const email   = form.querySelector('#email')?.value.trim() ?? '';
    const subject = form.querySelector('#subject')?.value.trim() ?? '';
    const message = form.querySelector('#message')?.value.trim() ?? '';

    if (!name || name.length > 80) errors.push('Name is required (max 80).');
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) errors.push('Valid email is required.');
    if (!subject || subject.length > 120) errors.push('Subject is required (max 120).');
    if (!message || message.length > 2000) errors.push('Message is required (max 2000).');

    if (errors.length) {
      e.preventDefault();
      if (errorsEl) errorsEl.textContent = errors.join(' ');
      (form.querySelector('#name') || form.querySelector('#email') || form.querySelector('#subject') || form.querySelector('#message'))?.focus();
    } else {
      // IMPORTANT: allow normal submit so PHP receives the POST.
      if (errorsEl) errorsEl.textContent = '';
    }
  });
});


/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1
Provided ideas  that aligned with html file
#-# END COMMENT BLOCK #-# */