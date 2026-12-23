// Form sản phẩm: thu nhỏ ảnh ngay trên trình duyệt, thêm/xoá/xếp dòng thông số, gợi ý tiếng Anh
(function () {
  var form = document.querySelector('.p-edit');
  var labels = JSON.parse(form.dataset.labels), words = JSON.parse(form.dataset.words);
  var $ = function (id) { return document.getElementById(id); };
  var f = form.elements, rows = $('s-rows'), box = $('p-photo'), photo = box.querySelector('img');
  var dirty = false;

  /* ---------- Ảnh ---------- */
  function fail(msg) {
    $('p-error').textContent = msg || '';
    $('p-error').hidden = !msg;
  }
  // Vẽ vừa khung 4:3. Thu nhỏ dần từng nửa để ảnh lớn không bị rỗ.
  function fit(img, w, h, blend) {
    var src = img, sw = img.naturalWidth || img.width, sh = img.naturalHeight || img.height;
    var k = Math.min(w / sw, h / sh, 1);
    while (k < 0.5) {
      var half = document.createElement('canvas');
      half.width = sw = Math.max(1, Math.round(sw / 2));
      half.height = sh = Math.max(1, Math.round(sh / 2));
      half.getContext('2d').drawImage(src, 0, 0, sw, sh);
      src = half;
      k = Math.min(w / sw, h / sh, 1);
    }
    var c = document.createElement('canvas'), g = c.getContext('2d');
    c.width = w;
    c.height = h;
    g.fillStyle = '#f3f7f8'; // màu nền chung của ảnh sản phẩm trên website
    g.fillRect(0, 0, w, h);
    if (blend) g.globalCompositeOperation = 'multiply'; // nền trắng của ảnh hoà vào màu nền chung
    g.imageSmoothingQuality = 'high';
    g.drawImage(src, (w - sw * k) / 2, (h - sh * k) / 2, sw * k, sh * k);
    return c;
  }
  function encode(c) {
    var s = c.toDataURL('image/webp', 0.86);
    return s.indexOf('data:image/webp') === 0 ? s : c.toDataURL('image/jpeg', 0.88); // Safari chưa ghi được WebP
  }
  function take(file) {
    if (!file) return;
    fail('');
    var img = new Image(), url = URL.createObjectURL(file);
    img.onload = function () {
      URL.revokeObjectURL(url);
      var large = fit(img, 960, 720, true);
      f.img_lg.value = photo.src = encode(large);
      f.img.value = encode(fit(large, 480, 360));
      photo.hidden = false;
      box.classList.remove('is-empty');
      f.no_image.checked = false;
      $('p-noimg').hidden = false;
      dirty = true;
      if (img.naturalWidth < 480) fail('Ảnh hơi nhỏ (' + img.naturalWidth + ' × ' + img.naturalHeight + '), có thể bị mờ. Nên dùng ảnh rộng từ 960 trở lên.');
    };
    img.onerror = function () {
      URL.revokeObjectURL(url);
      fail('Không mở được ảnh này. Hãy dùng ảnh JPG, PNG hoặc WebP.');
    };
    img.src = url;
  }
  $('p-file').addEventListener('change', function () { take(this.files[0]); this.value = ''; });
  ['dragover', 'dragleave', 'drop'].forEach(function (t) {
    box.addEventListener(t, function (e) {
      e.preventDefault();
      box.classList.toggle('is-over', t === 'dragover');
      if (t === 'drop') take(e.dataTransfer.files[0]);
    });
  });
  f.no_image.addEventListener('change', function () {
    if (this.checked) f.img.value = f.img_lg.value = '';
    box.classList.toggle('is-off', this.checked);
  });

  /* ---------- Thông số ---------- */
  // Chữ mờ trong ô tiếng Anh là đúng chữ website sẽ dùng nếu để trống
  function hint(row) {
    var i = row.querySelectorAll('input');
    i[2].placeholder = words[i[0].value.trim()] || i[0].value.trim();
    i[3].placeholder = words[i[1].value.trim()] || i[1].value.trim();
  }
  function add(label) {
    rows.appendChild($('s-new').content.cloneNode(true));
    var row = rows.lastElementChild;
    if (label) row.querySelector('input').value = label;
    hint(row);
    return row;
  }
  Array.from(rows.children).forEach(hint);
  rows.addEventListener('input', function (e) { hint(e.target.closest('.s-row')); });
  rows.addEventListener('click', function (e) {
    var b = e.target.closest('button'), row = b && b.closest('.s-row');
    if (!row) return;
    dirty = true;
    if ('del' in b.dataset) row.remove();
    else if (row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
  });
  $('s-add').addEventListener('click', function () { add().querySelector('input').focus(); });
  // Enter trong bảng thông số: sang dòng mới, không gửi form khi đang nhập dở
  rows.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter' || e.target.tagName !== 'INPUT') return;
    e.preventDefault();
    var row = e.target.closest('.s-row');
    (row.nextElementSibling || add()).querySelector('input').focus();
  });

  /* ---------- Danh mục ---------- */
  function category() {
    $('p-robot').hidden = !f.cat.selectedOptions[0] || !('robot' in f.cat.selectedOptions[0].dataset);
  }
  f.cat.addEventListener('change', function () {
    category();
    // Chưa nhập giá trị nào thì đưa sẵn các thông số hay dùng của danh mục
    var empty = Array.from(rows.querySelectorAll('[name="v[]"]')).every(function (i) { return !i.value.trim(); });
    if (empty && labels[this.value]) {
      rows.textContent = '';
      labels[this.value].forEach(add);
    }
  });
  category();

  /* ---------- Rời trang khi chưa lưu ---------- */
  form.addEventListener('input', function () { dirty = true; });
  form.addEventListener('submit', function () { dirty = false; });
  window.addEventListener('beforeunload', function (e) { if (dirty) e.preventDefault(); });
  // Giữ phiên đăng nhập khi soạn lâu
  setInterval(function () { fetch('san-pham.php', { method: 'HEAD' }).catch(function () {}); }, 300000);
})();
