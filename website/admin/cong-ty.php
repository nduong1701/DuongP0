<?php
// Thông tin liên hệ hiện trên website và báo giá (chỉ quản trị chính)
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/products.php';

[$pdo, $me] = admin_gate();
if ($me['role'] !== 'owner') {
    admin_redirect('index.php');
}
const COMPANY_FIELDS = [
    'hotline' => ['Hotline', 'VD: 0912 345 678. Hiện nút gọi trên mọi trang.'],
    'zalo' => ['Số Zalo', 'Hiện nút chat Zalo trên mọi trang.'],
    'phone' => ['Điện thoại bàn', ''],
    'email' => ['Email', ''],
    'facebook' => ['Trang Facebook', 'Địa chỉ đầy đủ, bắt đầu bằng https://'],
    'notify_email' => ['Email nhận yêu cầu báo giá', 'Báo khi khách gửi yêu cầu. Cần hosting hỗ trợ gửi email.'],
    'address' => ['Địa chỉ', ''],
    'address_en' => ['Địa chỉ tiếng Anh', ''],
    'working_hours' => ['Giờ làm việc', ''],
    'working_hours_en' => ['Giờ làm việc tiếng Anh', ''],
    'map_query' => ['Địa chỉ để tìm trên bản đồ', 'Như khi tìm trên Google Maps. Trống = bản đồ mặc định.'],
];
$file = require __DIR__ . '/../config.php';
$original = $file['company'] + ['notify_email' => $file['notify_email']];
$v = [];
foreach (COMPANY_FIELDS as $k => $_) {
    $v[$k] = (string)($CONFIG['company'][$k] ?? $original[$k] ?? '');
}
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) {
        $v[$k] = clean_text($_POST[$k] ?? '', 200);
    }
    foreach (['hotline', 'zalo', 'phone'] as $k) {
        if ($v[$k] !== '' && !preg_match('/^[\d\s+().\-]{8,25}$/D', $v[$k])) {
            $err[] = COMPANY_FIELDS[$k][0] . ' chưa đúng.';
        }
    }
    foreach (['email', 'notify_email'] as $k) {
        if ($v[$k] !== '' && !filter_var($v[$k], FILTER_VALIDATE_EMAIL)) {
            $err[] = COMPANY_FIELDS[$k][0] . ' chưa đúng.';
        }
    }
    if ($v['facebook'] !== '' && !preg_match('~^https://([a-z0-9-]+\.)*facebook\.com/\S+$~iD', $v['facebook'])) {
        $err[] = 'Trang Facebook cần có dạng https://www.facebook.com/tentrang';
    }
    if ($v['address'] === '') {
        $err[] = 'Vui lòng nhập địa chỉ.';
    }
    if (!csrf_check(input_str($_POST, 'csrf'))) {
        $err[] = 'Phiên đã hết hạn, vui lòng bấm Lưu lại.';
    }
    if (!$err) {
        // Chỉ lưu phần khác config.php
        $new = array_filter($v, fn($x, $k) => $x !== (string)($original[$k] ?? ''), ARRAY_FILTER_USE_BOTH);
        if ($v['map_query'] !== '') {
            $new['map_embed'] = 'https://maps.google.com/maps?q=' . rawurlencode($v['map_query']) . '&output=embed';
        }
        $fail = store_update(function (array &$s) use ($new) {
            $s['company'] = $new;
        });
        if ($fail === '') {
            admin_log($pdo, $me['username'], 'product', 'Sửa thông tin công ty');
            admin_redirect('cong-ty.php?saved=1');
        }
        $err[] = $fail;
    }
}
admin_head('Thông tin công ty', 'quan-ly.css');
admin_bar($me, 'company');
?>
  <main class="container admin-main">
    <h1 class="admin-title">Thông tin công ty</h1>
    <?php if ($err): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($err as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
    <?php elseif (isset($_GET['saved'])): ?><div class="alert alert-success" role="status">Đã lưu. <a href="../lien-he.php?lang=vi" target="_blank">Xem trang Liên hệ</a></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <section class="q-card">
        <p class="muted">Mục để trống sẽ tự ẩn khỏi website. Báo giá lấy theo các số này, trừ khi bạn đã nhập số riêng ở <a href="mau-bao-gia.php">Mẫu báo giá</a>.</p>
        <div class="q-grid q-half">
          <?php foreach (COMPANY_FIELDS as $k => [$label, $hint]): ?>
          <label><span><?= e($label) ?><?php if ($hint): ?> <small><?= e($hint) ?></small><?php endif; ?></span><input type="text" name="<?= $k ?>" value="<?= e($v[$k]) ?>" maxlength="200"></label>
          <?php endforeach; ?>
        </div>
      </section>
      <div class="q-save"><button class="btn btn-accent">Lưu</button></div>
    </form>
  </main>
</body>
</html>
