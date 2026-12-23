<?php
require __DIR__ . '/includes/bootstrap.php';

$errors = [];
$success = false;
$old = [
    'full_name' => '', 'company' => '', 'phone' => '', 'email' => '',
    'product' => (string)($_GET['san-pham'] ?? ''), 'quantity' => '', 'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string)($_POST[$k] ?? ''));
    }

    if (!csrf_check($_POST['csrf'] ?? null)) {
        $errors[] = 'Phiên làm việc đã hết hạn, vui lòng gửi lại.';
    }
    // Honeypot chống bot: trường ẩn phải để trống
    if (!empty($_POST['website'])) {
        $errors[] = 'Yêu cầu không hợp lệ.';
    }
    // Chống gửi liên tục: tối thiểu 30 giây giữa 2 lần gửi
    if (!empty($_SESSION['last_quote']) && time() - $_SESSION['last_quote'] < 30) {
        $errors[] = 'Bạn vừa gửi yêu cầu, vui lòng đợi giây lát.';
    }
    if ($old['full_name'] === '' || mb_strlen($old['full_name']) > 120) {
        $errors[] = 'Vui lòng nhập họ tên (tối đa 120 ký tự).';
    }
    if (!preg_match('/^[0-9+\s().-]{8,20}$/', $old['phone'])) {
        $errors[] = 'Số điện thoại không hợp lệ.';
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if (mb_strlen($old['message']) > 3000) {
        $errors[] = 'Nội dung tối đa 3000 ký tự.';
    }
    foreach (['company' => 200, 'product' => 255, 'quantity' => 100] as $k => $max) {
        if (mb_strlen($old[$k]) > $max) {
            $errors[] = 'Trường thông tin quá dài.';
            break;
        }
    }

    if (!$errors) {
        $pdo = db();
        if (!$pdo) {
            $errors[] = 'Hệ thống tạm thời không lưu được yêu cầu. Vui lòng liên hệ trực tiếp qua điện thoại hoặc email.';
        } else {
            $st = $pdo->prepare('INSERT INTO quote_requests (full_name, company, phone, email, product, quantity, message, ip)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $st->execute([$old['full_name'], $old['company'], $old['phone'], $old['email'],
                          $old['product'], $old['quantity'], $old['message'], $_SERVER['REMOTE_ADDR'] ?? '']);
            $_SESSION['last_quote'] = time();

            if ($CONFIG['notify_email']) {
                $body = "Yêu cầu báo giá mới từ website:\n\n";
                foreach ($old as $k => $v) {
                    $body .= str_pad($k, 12) . ': ' . $v . "\n";
                }
                @mail($CONFIG['notify_email'], '=?UTF-8?B?' . base64_encode('[Website] Yêu cầu báo giá mới') . '?=',
                      $body, "Content-Type: text/plain; charset=UTF-8\r\n");
            }
            $success = true;
            $old = array_map(fn() => '', $old);
        }
    }
}

$pageTitle = 'Liên hệ & Yêu cầu báo giá – R&Y VINA';
$current = 'lien-he.php';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="index.php">Trang chủ</a> / <span>Liên hệ</span></nav>
    <h1>Liên hệ &amp; yêu cầu báo giá</h1>
    <p>Chúng tôi phản hồi trong vòng 24 giờ làm việc.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-layout">
    <div class="contact-info">
      <h2>Thông tin liên hệ</h2>
      <p class="company-name"><?= e($C['name_vi']) ?></p>
      <ul class="contact-list dark">
        <li><?= icon('pin') ?><div><strong>Địa chỉ</strong><span><?= e($C['address']) ?></span></div></li>
        <?php if ($C['hotline']): ?><li><?= icon('phone') ?><div><strong>Hotline</strong><a href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>"><?= e($C['hotline']) ?></a></div></li><?php endif; ?>
        <?php if ($C['phone']): ?><li><?= icon('phone') ?><div><strong>Điện thoại</strong><span><?= e($C['phone']) ?></span></div></li><?php endif; ?>
        <?php if ($C['email']): ?><li><?= icon('mail') ?><div><strong>Email</strong><a href="mailto:<?= e($C['email']) ?>"><?= e($C['email']) ?></a></div></li><?php endif; ?>
        <?php if ($C['facebook']): ?><li><?= icon('facebook') ?><div><strong>Facebook</strong><a href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener">facebook.com/rnyvina</a></div></li><?php endif; ?>
        <li><?= icon('clock') ?><div><strong>Giờ làm việc</strong><span><?= e($C['working_hours']) ?></span></div></li>
      </ul>
      <?php if ($C['map_embed']): ?>
        <div class="map"><iframe src="<?= e($C['map_embed']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bản đồ"></iframe></div>
      <?php endif; ?>
    </div>

    <div class="form-card" id="bao-gia">
      <h2>Yêu cầu báo giá</h2>
      <p class="muted">Điền thông tin bên dưới, các trường có dấu <span class="req">*</span> là bắt buộc.</p>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= icon('check', 'icon sm') ?>Cảm ơn bạn! Yêu cầu đã được gửi, chúng tôi sẽ liên hệ lại sớm nhất.</div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>

      <form method="post" action="lien-he.php#bao-gia" class="quote-form" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-row">
          <label><span>Họ và tên <span class="req">*</span></span><input type="text" name="full_name" required maxlength="120" value="<?= e($old['full_name']) ?>"></label>
          <label>Công ty<input type="text" name="company" maxlength="200" value="<?= e($old['company']) ?>"></label>
        </div>
        <div class="form-row">
          <label><span>Số điện thoại <span class="req">*</span></span><input type="tel" name="phone" required maxlength="20" value="<?= e($old['phone']) ?>"></label>
          <label>Email<input type="email" name="email" maxlength="190" value="<?= e($old['email']) ?>"></label>
        </div>
        <div class="form-row">
          <label>Sản phẩm / mã dao
            <input type="text" name="product" list="product-list" maxlength="255" value="<?= e($old['product']) ?>">
            <datalist id="product-list">
              <?php foreach ($CATALOG['categories'] as $cat): foreach ($cat['products'] as $p): ?>
                <option value="<?= e($p['name']) ?>">
              <?php endforeach; endforeach; ?>
            </datalist>
          </label>
          <label>Số lượng<input type="text" name="quantity" maxlength="100" value="<?= e($old['quantity']) ?>"></label>
        </div>
        <label>Nội dung chi tiết<textarea name="message" rows="5" maxlength="3000" placeholder="Vật liệu gia công, loại máy, kích thước, yêu cầu kỹ thuật…"><?= e($old['message']) ?></textarea></label>
        <button type="submit" class="btn btn-accent btn-block">Gửi yêu cầu báo giá <?= icon('arrow', 'icon sm') ?></button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
