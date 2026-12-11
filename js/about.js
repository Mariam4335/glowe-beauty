// About page: animated counters when they scroll into view
document.addEventListener('DOMContentLoaded', function () {
  var nums = document.querySelectorAll('.num');
  function count(el) {
    var target = parseInt(el.dataset.target, 10);
    var current = 0;
    var step = Math.max(1, Math.ceil(target / 60));
    var timer = setInterval(function () {
      current += step;
      if (current >= target) { current = target; clearInterval(timer); }
      el.textContent = current.toLocaleString();
    }, 25);
  }
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { count(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.5 });
    nums.forEach(function (n) { io.observe(n); });
  } else {
    nums.forEach(count);
  }
});
