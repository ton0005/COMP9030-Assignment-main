
(function () {
  const modal = document.getElementById('newCollectionModal');
  const openBtns = [document.getElementById('openNewCollection'), document.getElementById('openNewFromEmpty')].filter(Boolean);
  const closeBtn = document.getElementById('closeNewCollection');
  const xBtn = modal ? modal.querySelector('.modal__close') : null;

  openBtns.forEach(btn => btn.addEventListener('click', () => modal.classList.add('is-open')));
  if (closeBtn) closeBtn.addEventListener('click', () => modal.classList.remove('is-open'));
  if (xBtn) xBtn.addEventListener('click', () => modal.classList.remove('is-open'));
  if (modal) modal.addEventListener('click', e => { if (e.target === modal) modal.classList.remove('is-open'); });
})();


/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1
Provided ideas that aligned with html file
#-# END COMMENT BLOCK #-# */