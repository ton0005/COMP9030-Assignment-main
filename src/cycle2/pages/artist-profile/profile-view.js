(function(){
  'use strict';
  var STORAGE_KEY = 'hf_profile';
  function $(id){ return document.getElementById(id); }

  document.addEventListener('DOMContentLoaded', function(){
    try {
      var data = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}') || {};
      if (data.name)    $('viewName').textContent   = data.name;
      if (data.bio)     $('viewBio').textContent    = data.bio;
      if (data.email)   $('viewEmail').textContent  = data.email;
      if (data.address) $('viewAddress').textContent= data.address;
      if (data.phone)   $('viewPhone').textContent  = data.phone;
      if (data.avatar && data.avatar.length) {
        var img = document.querySelector('.profile-picture');
        if (img) img.src = data.avatar;
      }
    } catch(e){}

    var btn = document.getElementById('btnEdit');
    if (btn) btn.addEventListener('click', function(){
      location.href = './profile-edit.html';
    });
  });
})();


/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1
Provided ideas  that aligned with html file
#-# END COMMENT BLOCK #-# */
