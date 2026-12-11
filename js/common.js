// Shared behavior: mobile menu + back-to-top button
document.addEventListener('DOMContentLoaded', function () {
  var btn = document.getElementById('menuBtn');
  var menu = document.getElementById('mainMenu');
  if (btn && menu) {
    btn.addEventListener('click', function () { menu.classList.toggle('open'); });
  }
  var top = document.getElementById('toTop');
  if (top) {
    window.addEventListener('scroll', function () {
      top.style.display = window.scrollY > 300 ? 'block' : 'none';
    });
    top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }
  // Scroll reveal for any element with class "reveal"
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('show'); io.unobserve(e.target); } });
    }, { threshold: 0.15 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('show'); });
  }
});
