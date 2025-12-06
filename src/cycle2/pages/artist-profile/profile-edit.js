
(function () {
  'use strict';

  function $(id) { return document.getElementById(id); }
  function text(el, v) { if (el) el.textContent = v; }
  var STORAGE_KEY = 'hf_profile';

  var form        = $('profileForm');
  var nameEl      = $('name');
  var bioEl       = $('bio');
  var emailEl     = $('email');
  var addressEl   = $('address');
  var phoneEl     = $('phone');
  var bioCount    = $('bioCount');
  var errName     = $('errName');
  var errEmail    = $('errEmail');

  var input       = $('avatarInput');
  var preview     = $('avatarPreview');
  var placeholder = $('avatarPlaceholder');
  var dropzone    = $('dropzone');
  var btnBrowse   = $('btnBrowse');
  var btnRemove   = $('btnRemove');
  var btnCancel   = $('btnCancel');

  function loadImageFile(file) {
    if (!file) return;
    if (file.type.indexOf('image/') !== 0) { alert('Please select an image file.'); return; }
    if (file.size / 1024 > 2048) { alert('Max image size is 2048 KB.'); return; }
    var reader = new FileReader();
    reader.onload = function (e) {
      preview.src = String(e.target.result || '');
      preview.hidden = false; placeholder.hidden = true;
    };
    reader.readAsDataURL(file);
  }

  if (btnBrowse) btnBrowse.addEventListener('click', function(){ if (input) input.click(); });
  if (input) input.addEventListener('change', function(e){ loadImageFile(e.target.files && e.target.files[0]); });

  if (dropzone) {
    dropzone.addEventListener('dragover', function (e) { e.preventDefault(); dropzone.classList.add('is-drag'); });
    dropzone.addEventListener('dragleave', function (e) { e.preventDefault(); dropzone.classList.remove('is-drag'); });
    dropzone.addEventListener('drop', function (e) {
      e.preventDefault(); dropzone.classList.remove('is-drag');
      var f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0]; loadImageFile(f);
    });
    dropzone.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); if (btnBrowse) btnBrowse.click(); }
    });
  }

  if (btnRemove) btnRemove.addEventListener('click', function(){
    if (input) input.value = '';
    preview.hidden = true; preview.src = ''; placeholder.hidden = false;
  });

  if (bioEl && bioCount) {
    var updateBioCount = function () { text(bioCount, (bioEl.value.length) + ' / 240'); };
    bioEl.addEventListener('input', updateBioCount); updateBioCount();
  }

  function validEmail(v) {
    v = String(v || '').trim(); var at = v.indexOf('@'); var dot = v.lastIndexOf('.');
    return at > 0 && dot > at + 1 && dot < v.length - 1;
  }
  function clearErrors(){ text(errName,''); text(errEmail,''); }

  // Client side validation for input fields
  (function prefill(){
    try {
      var data = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
      if (!data) return;
      if (data.name)    nameEl.value = data.name;
      if (data.bio)     bioEl.value = data.bio;
      if (data.email)   emailEl.value = data.email;
      if (data.address) addressEl.value = data.address;
      if (data.phone)   phoneEl.value = data.phone;
      if (data.avatar) { preview.src = data.avatar; preview.hidden = false; placeholder.hidden = true; }
      if (bioEl && bioCount) text(bioCount, bioEl.value.length + ' / 240');
    } catch(e){}
  })();

  if (form) {
    form.addEventListener('submit', function(e){
      e.preventDefault(); clearErrors();
      var ok = true;
      if (!nameEl.value.trim()) { text(errName,'Full Name is required.'); ok = false; }
      if (!validEmail(emailEl.value)) { text(errEmail,'Please enter a valid email.'); ok = false; }
      if (!ok) return;

      var data = {
        name: nameEl.value.trim(), bio: bioEl.value.trim(), email: emailEl.value.trim(),
        address: addressEl.value.trim(), phone: phoneEl.value.trim(),
        avatar: (!preview.hidden ? preview.src : '')
      };
      try { localStorage.setItem(STORAGE_KEY, JSON.stringify(data)); }
      catch(err){ alert('Could not save locally.'); return; }

      location.href = './profile-view.html';
    });
  }

  // Navigate to Profile View
  if (btnCancel) btnCancel.addEventListener('click', function(e){
    e.preventDefault(); location.href = './profile-view.html';
  });
})();
