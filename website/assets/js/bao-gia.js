// Form lập báo giá: thêm/xoá dòng, tính tiền khi gõ, đổi loại tiền. Cách tính giống includes/quote.php.
(function () {
  var form = document.querySelector('.quote-edit');
  var data = JSON.parse(form.dataset.quote);
  var $ = function (id) { return document.getElementById(id); };
  var rows = $('q-rows');
  var cur = form.elements.currency;
  var priceCur = cur.value; // loại tiền của các đơn giá đang có trong bảng
  var dec = function (c) { return data.currencies[c]; };

  // "1.250,50" → "1250.5"; null nếu không phải số
  function parse(s) {
    s = s.replace(/[\s₫]/g, '');
    if (!/^\d[\d.,]*$/.test(s)) return null;
    var at = Math.max(s.lastIndexOf('.'), s.lastIndexOf(','));
    if (at > 0) {
      var count = s.split(s[at]).length - 1;
      if (s.indexOf('.') >= 0 && s.indexOf(',') >= 0) { if (count > 1) return null; }
      else if (count > 1 || (s.length - at === 4 && s[0] !== '0')) at = 0;
    }
    var int = (at > 0 ? s.slice(0, at) : s).replace(/\D/g, '').replace(/^0+(?=\d)/, '');
    var frac = at > 0 ? s.slice(at + 1).replace(/0+$/, '') : '';
    return int + (frac ? '.' + frac : '');
  }
  function minor(num, d) {
    var p = num.split('.'), f = (p[1] || '').padEnd(d + 1, '0');
    if (p[0].length + d > 15) return null;
    return BigInt(p[0] + f.slice(0, d)) + (f[d] >= '5' ? 1n : 0n);
  }
  function show(n, d, trim) {
    var s = String(n).padStart(d + 1, '0'), f = d ? s.slice(-d) : '';
    if (trim) f = f.replace(/0+$/, '');
    return (d ? s.slice(0, -d) : s).replace(/\B(?=(\d{3})+$)/g, '.') + (f ? ',' + f : '');
  }
  var money = function (n, c) { return show(n, dec(c)) + '\u00a0' + (c === 'VND' ? '₫' : c); };
  var read = function (input, d) { var v = parse(input.value); return v === null ? null : minor(v, d); };
  var el = function (tr, name) { return tr.querySelector('[name="' + name + '[]"]'); };

  function calc() {
    var c = priceCur, base = {}, sub = 0n, order = ['0', '5', '8', '10', 'x'];
    Array.from(rows.children).forEach(function (tr, i) {
      tr.querySelector('.q-no').textContent = i + 1;
      var q = read(el(tr, 'qty'), 2), p = read(el(tr, 'price'), dec(c));
      var ok = q !== null && p !== null, line = ok ? (q * p + 50n) / 100n : 0n;
      tr.querySelector('.q-line').textContent = ok ? money(line, c) : '';
      var v = el(tr, 'item_vat').value;
      base[v] = (base[v] || 0n) + line;
      sub += line;
    });
    var total = sub, out = [['Số tiền trước thuế', sub]];
    Object.keys(base).sort(function (a, b) { return order.indexOf(a) - order.indexOf(b); }).forEach(function (r) {
      if (r === 'x') return;
      var tax = (base[r] * BigInt(r) + 50n) / 100n;
      out.push(['Thuế GTGT ' + r + '%', tax]);
      total += tax;
    });
    out.push(['Tổng', total]);
    var rate = c === 'VND' ? null : read(form.elements.rate, 2);
    var table = $('q-sum');
    table.textContent = '';
    out = out.map(function (x) { return [x[0], money(x[1], c)]; });
    if (rate) {
      var unit = 100n * 10n ** BigInt(dec(c));
      out.push(['Quy đổi tham khảo', money((total * rate + unit / 2n) / unit, 'VND')]);
    }
    out.forEach(function (x) {
      var tr = table.insertRow();
      if (x[0] === 'Tổng') tr.className = 'is-total';
      var th = document.createElement('th');
      th.textContent = x[0];
      tr.appendChild(th);
      tr.insertCell().textContent = x[1];
    });
  }

  // Rời ô số thì viết lại cho dễ đọc, để thấy máy hiểu con số thế nào
  function tidy(input) {
    var name = input.name, d = name === 'price[]' ? dec(priceCur) : 2;
    var n = input.value.trim() === '' ? null : read(input, d);
    input.classList.toggle('is-bad', input.value.trim() !== '' && n === null);
    if (n !== null) input.value = show(n, d, name !== 'price[]');
  }
  rows.addEventListener('input', calc);
  rows.addEventListener('change', function (e) { if (/^(qty|price)/.test(e.target.name)) tidy(e.target); calc(); });
  form.elements.rate.addEventListener('input', calc);
  form.elements.rate.addEventListener('change', function () { tidy(this); calc(); });

  $('q-add').addEventListener('click', function () {
    if (rows.children.length >= data.max) return alert('Mỗi báo giá tối đa ' + data.max + ' dòng.');
    var last = rows.lastElementChild;
    rows.appendChild($('q-new').content.cloneNode(true));
    var tr = rows.lastElementChild;
    if (last) ['unit', 'item_vat'].forEach(function (n) { el(tr, n).value = el(last, n).value; });
    el(tr, 'name').focus();
    calc();
  });
  rows.addEventListener('click', function (e) {
    if (!e.target.closest('.q-del button')) return;
    if (rows.children.length > 1) e.target.closest('tr').remove();
    else ['name', 'note', 'price'].forEach(function (n) { el(rows.firstElementChild, n).value = ''; });
    calc();
  });
  // Enter trong bảng sản phẩm không gửi form khi đang nhập dở
  rows.addEventListener('keydown', function (e) { if (e.key === 'Enter' && e.target.tagName === 'INPUT') e.preventDefault(); });

  // Đổi loại tiền: hỏi có quy đổi các đơn giá đã nhập không
  var ask = $('q-convert');
  function settle() {
    priceCur = cur.value;
    form.querySelectorAll('.q-cur').forEach(function (x) { x.textContent = priceCur; });
    ask.hidden = true;
    rows.querySelectorAll('[name="price[]"]').forEach(tidy);
    calc();
  }
  cur.addEventListener('change', function () {
    var c = cur.value;
    $('q-rate').querySelector('.q-cur').textContent = c;
    $('q-rate').hidden = $('q-warn').hidden = c === 'VND';
    var filled = Array.from(rows.querySelectorAll('[name="price[]"]')).some(function (i) { return read(i, 2); });
    if (c === priceCur || !filled) {
      if (c !== priceCur) form.elements.rate.value = '';
      return settle();
    }
    // Luôn hỏi theo cách nói quen thuộc: 1 ngoại tệ = ? VND
    var unit = priceCur === 'VND' ? c : priceCur, to = priceCur === 'VND' ? 'VND' : c;
    $('q-from').textContent = priceCur;
    $('q-unit').textContent = unit;
    $('q-to').textContent = to;
    $('q-convert-rate').value = to === 'VND' && unit === priceCur ? form.elements.rate.value : '';
    ask.hidden = false;
    $('q-convert-rate').focus();
  });
  $('q-do').addEventListener('click', function () {
    var rate = parse($('q-convert-rate').value);
    if (rate === null || !+rate) return $('q-convert-rate').focus();
    var from = priceCur, to = cur.value, d = dec(to);
    rows.querySelectorAll('[name="price[]"]').forEach(function (i) {
      var p = parse(i.value);
      if (p !== null) i.value = show(BigInt(Math.round((from === 'VND' ? p / rate : p * rate) * Math.pow(10, d))), d);
    });
    form.elements.rate.value = from === 'VND' ? show(minor(rate, 2), 2, true) : '';
    settle();
  });
  $('q-keep').addEventListener('click', function () { form.elements.rate.value = ''; settle(); });
  form.addEventListener('submit', function (e) {
    if (ask.hidden) return;
    e.preventDefault(); // chưa chọn quy đổi hay giữ nguyên, tránh lưu nhầm 425.000 VND thành 425.000 USD
    ask.scrollIntoView({ block: 'center' });
    $('q-convert-rate').focus();
  });

  // Đổi ngôn ngữ in: đổi theo đơn vị tính quen thuộc và những ô còn để nguyên nội dung mặc định
  var units = [['Cái', 'pcs'], ['Bộ', 'set'], ['Hộp', 'box'], ['Mét', 'm']];
  form.elements.lang.addEventListener('change', function () {
    var to = this.value, old = to === 'en' ? 'vi' : 'en';
    rows.querySelectorAll('[name="unit[]"]').forEach(function (i) {
      units.forEach(function (u) { if (i.value === u[to === 'en' ? 0 : 1]) i.value = u[to === 'en' ? 1 : 0]; });
    });
    var same = function (a, b) { return a.replace(/\r\n/g, '\n').trim() === b.replace(/\r\n/g, '\n').trim(); };
    ['terms', 'warranty', 'department'].forEach(function (k) {
      if (same(form.elements[k].value, data.texts[k + '_' + old])) form.elements[k].value = data.texts[k + '_' + to];
    });
  });
  // Giữ phiên đăng nhập khi soạn lâu, để bấm Lưu không bị mất nội dung
  setInterval(function () { fetch('bao-gia.php', { method: 'HEAD' }).catch(function () {}); }, 300000);
  calc();
})();
