(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  // Menu: nút ☰ trên điện thoại, nút mũi tên mở bảng danh mục sản phẩm
  var toggle = $('.nav-toggle');
  var nav = $('#main-nav');
  var mega = $('.has-mega');
  var megaBtn = $('.mega-toggle');
  var setMega = function (open) {
    mega.classList.toggle('open', open);
    megaBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
  };
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  if (mega && megaBtn) {
    megaBtn.addEventListener('click', function () {
      mega.classList.remove('shut');
      setMega(!mega.classList.contains('open'));
    });
    mega.addEventListener('mouseleave', function () { mega.classList.remove('shut'); });
    mega.addEventListener('focusout', function (e) { if (e.relatedTarget && !mega.contains(e.relatedTarget)) setMega(false); });
    document.addEventListener('click', function (e) { if (!mega.contains(e.target)) setMega(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') return;
      if (mega.classList.contains('open') && mega.contains(document.activeElement)) megaBtn.focus();
      setMega(false);
      if (mega.matches(':hover')) mega.classList.add('shut'); // đóng cả khi đang mở do rê chuột
    });
  }

  // Bóng dưới menu và nút "lên đầu trang" khi đã cuộn xuống
  var header = $('.site-header');
  var up = $('.to-top');
  var onScroll = function () {
    if (header) header.classList.toggle('scrolled', window.scrollY > 40);
    if (up) up.classList.toggle('show', window.scrollY > 700);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Banner trang chủ: tự đổi sản phẩm, dừng khi rê chuột hoặc khi khách tự chọn
  var show = $('.showcase');
  if (show) {
    var items = $$('.showcase-item', show);
    var tabs = $$('.showcase-tabs button', show);
    var now = 0;
    var timer = 0;
    var go = function (n) {
      now = n;
      items.forEach(function (el, i) { el.classList.toggle('is-active', i === n); });
      tabs.forEach(function (el, i) {
        el.classList.toggle('is-active', i === n);
        el.setAttribute('aria-pressed', i === n ? 'true' : 'false');
      });
    };
    var stop = function () { clearInterval(timer); timer = 0; };
    var play = function () {
      stop();
      if (items.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      timer = setInterval(function () {
        if (!show.isConnected) return stop();
        go((now + 1) % items.length);
      }, 5000);
    };
    if (tabs.length > 1) tabs[0].parentNode.hidden = false;
    tabs.forEach(function (el, i) {
      el.addEventListener('click', function () { go(i); play = stop; stop(); });
    });
    show.addEventListener('mouseenter', function () { stop(); });
    show.addEventListener('mouseleave', function () { play(); });
    show.addEventListener('focusin', function () { stop(); });
    show.addEventListener('focusout', function () { play(); });
    play();
  }

  // Danh mục sản phẩm: thu gọn trên màn hình nhỏ
  var box = $('.filter-box');
  if (box) {
    var small = window.matchMedia('(max-width: 860px)');
    var fit = function () { box.open = !small.matches; };
    fit();
    if (small.addEventListener) small.addEventListener('change', fit);
  }

  // Tìm kiếm sản phẩm tức thì
  var search = $('#product-search');
  if (search) {
    var cards = $$('.product-card');
    var groups = $$('.product-group, .product-brand');
    var empty = $('.no-result');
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
      groups.forEach(function (g) { g.hidden = !$('.product-card:not([hidden])', g); });
      if (empty) empty.hidden = shown !== 0;
    });
  }

  // Bảng chọn robot theo tải trọng, tầm với
  var picker = $('.picker');
  if (picker) {
    var robots = $$('.pick');
    var none = $('#pick-empty');
    var filter = function () {
      var kg = +picker.elements.kg.value;
      var mm = +picker.elements.mm.value;
      var brand = picker.elements.hang.value;
      var n = 0;
      robots.forEach(function (r) {
        var ok = +r.dataset.kg >= kg && +r.dataset.mm >= mm && (!brand || r.dataset.hang === brand);
        r.hidden = !ok;
        if (ok) n++;
      });
      $('.picker-count strong').textContent = n;
      none.hidden = n > 0;
    };
    picker.hidden = false;
    picker.addEventListener('change', filter);
    window.addEventListener('pageshow', filter); // trình duyệt giữ lựa chọn cũ khi bấm Quay lại
  }
})();
