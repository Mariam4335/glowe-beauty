// Tips page: accordion + highlight the section a table-of-contents link jumps to
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.acc-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var body = btn.nextElementSibling;
      var isOpen = btn.classList.toggle('open');
      body.classList.toggle('open', isOpen);
      body.style.maxHeight = isOpen ? body.scrollHeight + 40 + 'px' : '0';
    });
  });

  document.querySelectorAll('.toc a, .center a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function () {
      var target = document.querySelector(link.getAttribute('href'));
      if (!target) return;
      target.classList.remove('flash');
      void target.offsetWidth;
      target.classList.add('flash');
    });
  });
});
