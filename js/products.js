// Products page: live search + wishlist counter (saved in the browser)
document.addEventListener('DOMContentLoaded', function () {
  var search = document.getElementById('search');
  var items = document.querySelectorAll('.item');
  var empty = document.getElementById('empty');
  var countEl = document.getElementById('wishCount');
  var wishBox = document.querySelector('.wish');

  search.addEventListener('input', function () {
    var q = search.value.trim().toLowerCase();
    var visible = 0;
    items.forEach(function (it) {
      var show = it.dataset.name.indexOf(q) !== -1;
      it.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    if (empty) empty.style.display = visible ? 'none' : 'block';
  });

  var wishlist = [];
  try { wishlist = JSON.parse(localStorage.getItem('glowe_wishlist')) || []; } catch (e) {}

  function render() {
    countEl.textContent = wishlist.length;
    items.forEach(function (it) {
      var b = it.querySelector('.wish-btn');
      var on = wishlist.indexOf(it.dataset.id) !== -1;
      b.classList.toggle('added', on);
      b.textContent = on ? '♥ In Wishlist' : '♡ Add to Wishlist';
    });
  }
  items.forEach(function (it) {
    it.querySelector('.wish-btn').addEventListener('click', function () {
      var id = it.dataset.id;
      var pos = wishlist.indexOf(id);
      if (pos === -1) wishlist.push(id); else wishlist.splice(pos, 1);
      try { localStorage.setItem('glowe_wishlist', JSON.stringify(wishlist)); } catch (e) {}
      render();
      wishBox.classList.remove('bump');
      void wishBox.offsetWidth;
      wishBox.classList.add('bump');
    });
  });
  render();
});
