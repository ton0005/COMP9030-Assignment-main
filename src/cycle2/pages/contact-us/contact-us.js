

(function(){
  'use strict';

  function $(id){ return document.getElementById(id); }
  var form = $('contactForm');
  var errors = $('formErrors');

  function validEmail(v){
    v = String(v || '').trim();
    var at = v.indexOf('@');
    var dot = v.lastIndexOf('.');
    return at > 0 && dot > at + 1 && dot < v.length - 1;
  }

  if (form) {
    form.addEventListener('submit', function(e){
      e.preventDefault();

      var name = $('name').value.trim();
      var email = $('email').value.trim();
      var message = $('message').value.trim();

      var msgs = [];
      if (!name) msgs.push('Your name is required.');
      if (!validEmail(email)) msgs.push('Please enter a valid email.');
      if (!message) msgs.push('Please enter a message.');

      if (msgs.length) {
        errors.textContent = msgs.join(' ');
        return;
      }
      errors.textContent = '';

      alert('Thanks for your message!'); // Demo msg
      form.reset();
    });
  }
})();

/* #-# START COMMENT BLOCK #-#
AI Tool used
isla0107's Link 1
Provided ideas  that aligned with html file
#-# END COMMENT BLOCK #-# */