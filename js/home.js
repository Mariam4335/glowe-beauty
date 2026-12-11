// Home page: live date/clock + rotating tagline
document.addEventListener('DOMContentLoaded', function () {
  var dateEl = document.getElementById('liveDate');
  var clockEl = document.getElementById('liveClock');
  function tick() {
    var now = new Date();
    dateEl.textContent = now.toLocaleDateString('en-GB', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
    clockEl.textContent = now.toLocaleTimeString('en-GB');
  }
  tick();
  setInterval(tick, 1000);

  var lines = [
    'Cruelty-free makeup & skincare you will love.',
    'Radiant skin starts with the right routine.',
    'Color that celebrates you.',
    'Beauty made simple, glow made easy.'
  ];
  var i = 0;
  var tag = document.getElementById('tagline');
  setInterval(function () {
    tag.style.opacity = 0;
    setTimeout(function () {
      i = (i + 1) % lines.length;
      tag.textContent = lines[i];
      tag.style.opacity = 1;
    }, 500);
  }, 3500);
});
