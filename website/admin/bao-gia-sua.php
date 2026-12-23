<?php
// Lập báo giá mới, sửa (?id=), nhân bản (?copy=) hoặc lập từ yêu cầu của khách (?request=)
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/quote.php';

[$pdo, $me] = admin_gate();
$opt = quote_options();
$set = quote_settings($pdo);
$q = quote_blank($set);
$err = [];

if ($id = (int)input_str($_GET, 'id')) {
    $q = quote_find($pdo, $id);
    if (!$q || !quote_can_edit($q, $me)) {
        admin_redirect('bao-gia.php');
    }
} elseif ($copy = quote_find($pdo, (int)input_str($_GET, 'copy'))) {
    // Giữ nội dung, lấy số mới và ngày hôm nay
    $q = array_intersect_key($copy, array_flip(['lang', 'currency', 'rate', 'department', 'customer', 'address', 'tax_code', 'contact', 'items', 'terms', 'warranty'])) + $q;
} elseif ($r = admin_query($pdo, 'SELECT * FROM quote_requests WHERE id = ?', [(int)input_str($_GET, 'request')])->fetch()) {
    $q['request_id'] = (int)$r['id'];
    $q['lang'] = $r['lang'] === 'en' ? 'en' : 'vi';
    foreach (['terms', 'warranty', 'department'] as $k) {
        $q[$k] = $set[$k . '_' . $q['lang']];
    }
    $q['customer'] = $r['company'] ?: $r['full_name'];
    $q['contact'] = implode(' – ', array_filter([$r['full_name'], $r['phone'], $r['email']]));
    if ($r['product']) {
        // "10 bộ" → số lượng 10
        $q['items'][] = ['name' => $r['product'], 'note' => '', 'qty' => preg_match('/^\s*(\d{1,6})(?![\d.,])/', (string)$r['quantity'], $m) ? $m[1] : '1',
                         'unit' => $q['lang'] === 'en' ? 'pcs' : 'Cái', 'price' => '', 'vat' => $set['vat']];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$q, $err] = quote_from_post($q);
    if (!csrf_check(input_str($_POST, 'csrf'))) {
        $err[] = 'Phiên đã hết hạn, vui lòng bấm Lưu lại.';
    }
    if (!$err) {
        admin_redirect('bao-gia-in.php?id=' . quote_save($pdo, $q, $me));
    }
}
if (!$q['items']) {
    $q['items'][] = ['name' => '', 'note' => '', 'qty' => '1', 'unit' => $q['lang'] === 'en' ? 'pcs' : 'Cái', 'price' => '', 'vat' => $set['vat']];
}

/** Một dòng sản phẩm trong form */
function quote_row(array $it, string $currency): void
{
    $show = fn(string $k, int $dec, bool $trim) => preg_match('/^\d+(\.\d+)?$/D', $it[$k]) ? num_show($it[$k], $dec, 'vi', $trim) : $it[$k];
    ?>
          <tr class="q-row">
            <td class="q-no"></td>
            <td class="q-name"><input type="text" name="name[]" value="<?= e($it['name']) ?>" maxlength="255" list="q-products" aria-label="Tên sản phẩm" placeholder="Tên sản phẩm, mã hàng">
              <input type="text" name="note[]" value="<?= e($it['note']) ?>" maxlength="1000" class="q-note" aria-label="Ghi chú sản phẩm" placeholder="Ghi chú (không bắt buộc)"></td>
            <td data-label="Số lượng"><input type="text" name="qty[]" value="<?= e($show('qty', 2, true)) ?>" inputmode="decimal" class="num" aria-label="Số lượng"></td>
            <td data-label="Đơn vị"><input type="text" name="unit[]" value="<?= e($it['unit']) ?>" maxlength="30" list="q-units" aria-label="Đơn vị tính"></td>
            <td data-label="Đơn giá"><input type="text" name="price[]" value="<?= e($show('price', currency_decimals($currency), false)) ?>" inputmode="decimal" class="num" aria-label="Đơn giá"></td>
            <td data-label="Thuế GTGT"><select name="item_vat[]" aria-label="Thuế GTGT"><?php foreach (quote_options()['vat'] as $k => $v): ?><option value="<?= e((string)$k) ?>"<?= (string)$k === (string)$it['vat'] ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></td>
            <td data-label="Thành tiền" class="num q-line"></td>
            <td class="q-del"><button type="button" class="link-danger" title="Xoá dòng" aria-label="Xoá dòng">✕</button></td>
          </tr>
<?php
}

$title = $q['number'] ? 'Sửa báo giá ' . $q['number'] : 'Lập báo giá mới';
$jsData = [
    'currencies' => array_map(fn($c) => $c[1], $opt['currencies']), 'max' => QUOTE_MAX_ROWS,
    'texts' => array_intersect_key($set, array_flip(['terms_vi', 'terms_en', 'warranty_vi', 'warranty_en', 'department_vi', 'department_en'])),
];
admin_head($title, 'quan-ly.css');
admin_bar($me, 'quotes');
?>
  <main class="container admin-main">
    <h1 class="admin-title"><?= e($title) ?></h1>
    <?php if ($err): ?><div class="alert alert-error" role="alert"><ul><?php foreach (array_slice($err, 0, 12) as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" class="quote-edit" data-quote="<?= e(json_encode($jsData, JSON_UNESCAPED_UNICODE)) ?>">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

      <section class="q-card">
        <h2>Khách hàng</h2>
        <div class="q-grid">
          <label class="w2">Tên khách hàng / công ty *<input type="text" name="customer" value="<?= e($q['customer']) ?>" maxlength="200" required></label>
          <label>Mã số thuế<input type="text" name="tax_code" value="<?= e($q['tax_code']) ?>" maxlength="30"></label>
          <label class="w2">Địa chỉ<input type="text" name="address" value="<?= e($q['address']) ?>" maxlength="255"></label>
          <label>Người liên hệ<input type="text" name="contact" value="<?= e($q['contact']) ?>" maxlength="255" placeholder="Tên – điện thoại – email"></label>
        </div>
      </section>

      <section class="q-card">
        <h2>Báo giá</h2>
        <div class="q-grid">
          <label>Ngày báo giá<input type="date" name="quote_date" value="<?= e($q['quote_date']) ?>" required></label>
          <label>Ngày hết hạn<input type="date" name="valid_until" value="<?= e($q['valid_until']) ?>" required></label>
          <label>Bộ phận phụ trách<input type="text" name="department" value="<?= e($q['department']) ?>" maxlength="120"></label>
          <label>Ngôn ngữ in<select name="lang"><option value="vi">Tiếng Việt</option><option value="en"<?= $q['lang'] === 'en' ? ' selected' : '' ?>>English</option></select></label>
          <label>Loại tiền<select name="currency"><?php foreach ($opt['currencies'] as $code => [$name]): ?><option value="<?= e($code) ?>"<?= $code === $q['currency'] ? ' selected' : '' ?>><?= e("$code – $name") ?></option><?php endforeach; ?></select></label>
          <label id="q-rate"<?= $q['currency'] === 'VND' ? ' hidden' : '' ?>><span>Tỷ giá: 1 <b class="q-cur"><?= e($q['currency']) ?></b> = ? VND</span><input type="text" name="rate" value="<?= e(preg_match('/^\d+(\.\d+)?$/D', $q['rate']) ? num_show($q['rate'], 2, 'vi', true) : $q['rate']) ?>" inputmode="decimal" placeholder="Để trống nếu không quy đổi"></label>
        </div>
        <div class="q-convert" id="q-convert" role="status" hidden>
          <span>Đơn giá trong bảng đang tính bằng <b id="q-from"></b>. Đổi theo tỷ giá: 1 <b id="q-unit"></b> =</span>
          <input type="text" id="q-convert-rate" inputmode="decimal" aria-label="Tỷ giá để đổi đơn giá"><b id="q-to"></b>
          <button type="button" class="btn btn-primary btn-sm" id="q-do">Đổi đơn giá</button>
          <button type="button" class="btn btn-outline btn-sm" id="q-keep">Giữ nguyên con số</button>
        </div>
        <p class="q-warn" id="q-warn"<?= $q['currency'] === 'VND' ? ' hidden' : '' ?>>Khách trong nước nên báo bằng VND: pháp luật ngoại hối hạn chế báo giá, ghi giá bằng ngoại tệ giữa các bên tại Việt Nam. Nếu chưa chắc, hãy hỏi kế toán trước khi gửi.</p>
      </section>

      <section class="q-card">
        <h2>Sản phẩm</h2>
        <table class="q-items">
          <thead><tr><th>STT</th><th>Chi tiết sản phẩm</th><th>Số lượng</th><th>Đơn vị</th><th>Đơn giá (<span class="q-cur"><?= e($q['currency']) ?></span>)</th><th>Thuế GTGT</th><th class="num">Thành tiền</th><th></th></tr></thead>
          <tbody id="q-rows">
<?php foreach ($q['items'] as $it) { quote_row($it, $q['currency']); } ?>
          </tbody>
        </table>
        <template id="q-new"><?php quote_row(['name' => '', 'note' => '', 'qty' => '1', 'unit' => '', 'price' => '', 'vat' => $set['vat']], $q['currency']); ?></template>
        <datalist id="q-products"><?php foreach ($PRODUCTS as $p): ?><option value="<?= e($p['name']) ?>"><?php endforeach; ?></datalist>
        <datalist id="q-units"><?php foreach ($opt['units'] as $u): ?><option value="<?= e($u) ?>"><?php endforeach; ?></datalist>
        <div class="q-under">
          <button type="button" class="btn btn-outline btn-sm" id="q-add">+ Thêm sản phẩm</button>
          <table class="q-sum" id="q-sum" aria-live="polite"></table>
        </div>
      </section>

      <section class="q-card">
        <h2>Điều khoản</h2>
        <p class="muted">Dòng “Hiệu lực: … ngày” tự tính từ hai ngày ở trên. Mỗi dòng bên dưới là một ý, phần trước dấu hai chấm được in đậm.</p>
        <div class="q-grid q-half">
          <label>Điều khoản báo giá<textarea name="terms" rows="6"><?= e($q['terms']) ?></textarea></label>
          <label>Chính sách bảo hành<textarea name="warranty" rows="6"><?= e($q['warranty']) ?></textarea></label>
        </div>
      </section>

      <div class="q-save"><button class="btn btn-accent">Lưu và xem bản in</button> <a class="btn btn-outline" href="bao-gia.php">Huỷ</a></div>
    </form>
  </main>
  <script src="<?= e(asset('assets/js/bao-gia.js')) ?>"></script>
</body>
</html>
