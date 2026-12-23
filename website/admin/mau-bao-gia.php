<?php
// Thông tin in trên mọi báo giá và nội dung mặc định khi lập báo giá mới (chỉ quản trị chính)
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/quote.php';

[$pdo, $me] = admin_gate();
if ($me['role'] !== 'owner') {
    admin_redirect('bao-gia.php');
}
$set = quote_settings($pdo);
$old = $set;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($set as $k => $v) {
        $set[$k] = mb_substr(trim(input_str($_POST, $k)), 0, 4000);
    }
    if (!ctype_digit($set['valid_days']) || (int)$set['valid_days'] > 365) {
        $error = 'Số ngày hiệu lực là số từ 0 đến 365.';
    } elseif (!isset(quote_options()['vat'][$set['vat']])) {
        $error = 'Vui lòng chọn mức thuế.';
    } elseif (!csrf_check(input_str($_POST, 'csrf'))) {
        $error = 'Phiên đã hết hạn, vui lòng bấm Lưu lại.';
    } else {
        foreach ($set as $k => $v) {
            admin_query($pdo, 'REPLACE INTO admin_settings (name, value) VALUES (?, ?)', [$k, $v]);
        }
        $bank = $set['bank_vnd'] !== $old['bank_vnd'] || $set['bank_fx'] !== $old['bank_fx'];
        admin_log($pdo, $me['username'], 'quote', $bank ? 'Sửa mẫu báo giá, có đổi tài khoản ngân hàng' : 'Sửa mẫu báo giá');
        admin_redirect('mau-bao-gia.php?saved=1');
    }
}
$c = $CONFIG['company'];
$area = function (string $k, string $label, int $rows, string $hint = '') use ($set): void {
    echo '<label>' . e($label) . ($hint ? '<small>' . e($hint) . '</small>' : '') . '<textarea name="' . $k . '" rows="' . $rows . '">' . e($set[$k]) . '</textarea></label>';
};
$line = function (string $k, string $label) use ($set): void {
    echo '<label>' . e($label) . '<input type="text" name="' . $k . '" value="' . e($set[$k]) . '" maxlength="200"></label>';
};
admin_head('Mẫu báo giá', 'quan-ly.css');
admin_bar($me, 'template');
?>
  <main class="container admin-main">
    <h1 class="admin-title">Mẫu báo giá</h1>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php elseif (isset($_GET['saved'])): ?><div class="alert alert-success" role="status">Đã lưu. Liên hệ và tài khoản áp dụng cho mọi báo giá; điều khoản mới áp dụng từ báo giá lập sau.</div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <section class="q-card">
        <h2>Thông tin công ty</h2>
        <p class="muted">Địa chỉ sửa ở mục <a href="cong-ty.php">Công ty</a>. Đang in: <?= e($c['name_vi']) ?>, <?= e($c['address']) ?>, MST <?= e($c['tax_code']) ?>.</p>
        <div class="q-grid q-half"><?php $line('phone', 'Điện thoại'); $line('email', 'Email');
          $area('bank_vnd', 'Tài khoản nhận VND', 3, 'VD: Số tài khoản: … – Ngân hàng: …');
          $area('bank_fx', 'Tài khoản nhận ngoại tệ', 3, 'In trên báo giá ngoại tệ. Để trống thì dùng tài khoản VND.'); ?></div>
      </section>
      <section class="q-card">
        <h2>Mặc định khi lập báo giá</h2>
        <div class="q-grid"><?php $line('valid_days', 'Số ngày hiệu lực'); ?>
          <label>Thuế GTGT<select name="vat"><?php foreach (quote_options()['vat'] as $k => $v): ?><option value="<?= e((string)$k) ?>"<?= (string)$k === $set['vat'] ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></label></div>
        <div class="q-grid q-half"><?php
          $line('department_vi', 'Bộ phận phụ trách'); $line('department_en', 'Bộ phận phụ trách (tiếng Anh)');
          $line('place_vi', 'Nơi ký'); $line('place_en', 'Nơi ký (tiếng Anh)');
          $area('terms_vi', 'Điều khoản báo giá', 6, 'Mỗi dòng một ý'); $area('terms_en', 'Điều khoản báo giá (tiếng Anh)', 6, 'Mỗi dòng một ý');
          $area('warranty_vi', 'Chính sách bảo hành', 3); $area('warranty_en', 'Chính sách bảo hành (tiếng Anh)', 3); ?></div>
      </section>
      <div class="q-save"><button class="btn btn-accent">Lưu</button></div>
    </form>
  </main>
</body>
</html>
