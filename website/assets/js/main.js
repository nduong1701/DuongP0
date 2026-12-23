(function () {
  // Menu mobile
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Tìm kiếm sản phẩm tức thì
  var search = document.getElementById('product-search');
  if (search) {
    var cards = Array.prototype.slice.call(document.querySelectorAll('.product-card'));
    var groups = Array.prototype.slice.call(document.querySelectorAll('.product-group, .product-brand'));
    var empty = document.querySelector('.no-result');
    var norm = function (s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd'); };
    cards.forEach(function (c) { c._s = norm(c.getAttribute('data-search') || ''); });
    search.addEventListener('input', function () {
      var q = norm(search.value.trim());
      var shown = 0;
      cards.forEach(function (c) {
        var ok = !q || c._s.indexOf(q) !== -1;
        c.hidden = !ok;
        if (ok) shown++;
      });
      groups.forEach(function (g) { g.hidden = !g.querySelector('.product-card:not([hidden])'); });
      if (empty) empty.hidden = shown !== 0;
    });
  }
})();
