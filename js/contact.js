// Contact page: character counter + form validation before sending
document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('contactForm');
  var message = document.getElementById('message');
  var counter = document.getElementById('counter');
  var errorBox = document.getElementById('jsError');

  function updateCounter() { counter.textContent = message.value.length + ' / 500'; }
  message.addEventListener('input', updateCounter);
  updateCounter();

  form.addEventListener('submit', function (e) {
    var problems = [];
    ['name', 'email', 'subject', 'message'].forEach(function (id) {
      document.getElementById(id).classList.remove('error');
    });
    function fail(id, text) {
      document.getElementById(id).classList.add('error');
      problems.push(text);
    }
    if (document.getElementById('name').value.trim() === '') fail('name', 'Please enter your name.');
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(document.getElementById('email').value.trim())) fail('email', 'Please enter a valid email.');
    if (document.getElementById('subject').value.trim() === '') fail('subject', 'Please enter a subject.');
    if (message.value.trim().length < 10) fail('message', 'Message must be at least 10 characters.');

    if (problems.length) {
      e.preventDefault();
      errorBox.style.display = 'block';
      errorBox.textContent = problems.join(' ');
    }
  });
});
