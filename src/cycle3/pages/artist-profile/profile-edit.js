
(function () {
  'use strict';

  const $ = id => document.getElementById(id);
  const form        = $('profileForm');
  const nameEl      = $('name');
  const bioEl       = $('bio');
  const bioCount    = $('bioCount');
  const dropzone    = $('dropzone');
  const inputFile   = $('avatarInput');
  const preview     = $('avatarPreview');
  const placeholder = $('avatarPlaceholder');
  const btnBrowse   = $('btnBrowse');
  const btnRemove   = $('btnRemove');
  const removeFlag  = $('removeAvatarFlag');

  // --- Bio counter
  const updateCount = () => {
    const max = parseInt(bioEl?.getAttribute('maxlength') || '240', 10);
    const len = (bioEl?.value || '').length;
    if (bioCount) bioCount.textContent = `${len} / ${max}`;
  };
  bioEl?.addEventListener('input', updateCount);
  updateCount();

  // --- Avatar preview
  const setPreview = (file) => {
    if (!file) return;
    const ok = ['image/jpeg','image/png','image/webp'].includes(file.type);
    if (!ok) { alert('Avatar must be JPG/PNG/WEBP.'); return; }
    if (file.size > 2 * 1024 * 1024) { alert('Avatar max 2MB.'); return; }
    const reader = new FileReader();
    reader.onload = e => {
      if (preview) { preview.src = String(e.target?.result || ''); preview.hidden = false; }
      if (placeholder) placeholder.hidden = true;
      if (removeFlag) removeFlag.value = '0';
    };
    reader.readAsDataURL(file);
  };

  btnBrowse?.addEventListener('click', () => inputFile?.click());
  inputFile?.addEventListener('change', e => {
    const f = e.target.files?.[0]; if (f) setPreview(f);
  });
  dropzone?.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('is-drag'); });
  dropzone?.addEventListener('dragleave', e => { e.preventDefault(); dropzone.classList.remove('is-drag'); });
  dropzone?.addEventListener('drop', e => {
    e.preventDefault(); dropzone.classList.remove('is-drag');
    const f = e.dataTransfer?.files?.[0];
    if (f) { inputFile.files = e.dataTransfer.files; setPreview(f); }
  });
  dropzone?.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); btnBrowse?.click(); }
  });

  // --- Remove avatar
  btnRemove?.addEventListener('click', () => {
    if (preview) { preview.hidden = true; preview.src = ''; }
    if (placeholder) placeholder.hidden = false;
    if (inputFile) inputFile.value = '';
    if (removeFlag) removeFlag.value = '1';
  });

  // --- Light validation ONLY; do not redirect
  form?.addEventListener('submit', (e) => {
    const name = nameEl?.value.trim() || '';
    if (!name || name.length > 120) {
      e.preventDefault();
      alert('Full name is required (max 120).');
    }
    // otherwise, let the browser POST normally
  });
})();

/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1 & Link 2
Provided ideas  that aligned with html file
#-# END COMMENT BLOCK #-# */