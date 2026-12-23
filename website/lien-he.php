<?php
require __DIR__ . '/includes/bootstrap.php';

$errors = [];
$success = false;
$old = [
    'full_name' => '', 'company' => '', 'phone' => '', 'email' => '',
    'product' => is_string($_GET['san-pham'] ?? null) ? $_GET['san-pham'] : '', 'quantity' => '', 'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = trim(input_str($_POST, $k));
    }

    if (!csrf_check(input_str($_POST, 'csrf'))) {
        $errors[] = tr('Phiên làm việc đã hết hạn, vui lòng gửi lại.', 'Your session has expired, please submit again.');
    }
    // Honeypot chống bot: trường ẩn phải để trống
    if (!empty($_POST['website'])) {
        $errors[] = tr('Yêu cầu không hợp lệ.', 'Invalid request.');
    }
    // Chống gửi liên tục: tối thiểu 30 giây giữa 2 lần gửi
    if (!empty($_SESSION['last_quote']) && time() - $_SESSION['last_quote'] < 30) {
        $errors[] = tr('Bạn vừa gửi yêu cầu, vui lòng đợi giây lát.', 'You just sent a request, please wait a moment.');
    }
    if ($old['full_name'] === '' || mb_strlen($old['full_name']) > 120) {
        $errors[] = tr('Vui lòng nhập họ tên (tối đa 120 ký tự).', 'Please enter your name (max. 120 characters).');
    }
    if (!preg_match('/^[0-9+\s().-]{8,20}$/', $old['phone'])) {
        $errors[] = tr('Số điện thoại không hợp lệ.', 'Invalid phone number.');
    }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = tr('Email không hợp lệ.', 'Invalid email address.');
    }
    if (mb_strlen($old['message']) > 3000) {
        $errors[] = tr('Nội dung tối đa 3000 ký tự.', 'Message must be 3000 characters or fewer.');
    }
    foreach (['company' => 200, 'email' => 190, 'product' => 255, 'quantity' => 100] as $k => $max) {
        if (mb_strlen($old[$k]) > $max) {
            $errors[] = tr('Trường thông tin quá dài.', 'A field is too long.');
            break;
        }
    }

    if (!$errors) {
        $saved = false;
        if ($pdo = db()) {
            try {
                $st = $pdo->prepare('INSERT INTO quote_requests (full_name, company, phone, email, product, quantity, message, lang, ip, created_at)
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $saved = $st->execute([$old['full_name'], $old['company'], $old['phone'], $old['email'],
                                       $old['product'], $old['quantity'], $old['message'], LANG, $_SERVER['REMOTE_ADDR'] ?? '', date('Y-m-d H:i:s')]);
            } catch (PDOException $ex) {
                error_log('Saving quote request failed: ' . $ex->getMessage());
            }
        }
        if (!$saved) {
            $errors[] = tr('Hệ thống tạm thời không lưu được yêu cầu. Vui lòng liên hệ trực tiếp qua điện thoại hoặc email.',
                           'We could not save your request right now. Please contact us directly by phone or email.');
        } else {
            $_SESSION['last_quote'] = time();

            if ($CONFIG['notify_email']) {
                $body = "Yêu cầu báo giá mới từ website (ngôn ngữ: " . strtoupper(LANG) . "):\n\n";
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

$pageTitle = tr('Liên hệ & Yêu cầu báo giá – R&Y VINA', 'Contact & Request a Quote – R&Y VINA');
$current = 'lien-he.php';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <span><?= e(tr('Liên hệ', 'Contact')) ?></span></nav>
    <h1><?= e(tr('Liên hệ & yêu cầu báo giá', 'Contact & Request a Quote')) ?></h1>
    <p><?= e(tr('Chúng tôi phản hồi trong vòng 24 giờ làm việc.', 'We reply within 24 business hours.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container contact-layout">
    <div class="contact-info">
      <h2><?= e(tr('Thông tin liên hệ', 'Contact Information')) ?></h2>
      <p class="company-name"><?= e(tr($C['name_vi'], $C['name_en'])) ?></p>
      <ul class="contact-list dark">
        <li><?= icon('pin') ?><div><strong><?= e(tr('Địa chỉ', 'Address')) ?></strong><span><?= e($C['address']) ?></span></div></li>
        <?php if ($C['hotline']): ?><li><?= icon('phone') ?><div><strong>Hotline</strong><a href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>"><?= e($C['hotline']) ?></a></div></li><?php endif; ?>
        <?php if ($C['phone']): ?><li><?= icon('phone') ?><div><strong><?= e(tr('Điện thoại', 'Phone')) ?></strong><span><?= e($C['phone']) ?></span></div></li><?php endif; ?>
        <?php if ($C['email']): ?><li><?= icon('mail') ?><div><strong>Email</strong><a href="mailto:<?= e($C['email']) ?>"><?= e($C['email']) ?></a></div></li><?php endif; ?>
        <?php if ($C['facebook']): ?><li><?= icon('facebook') ?><div><strong>Facebook</strong><a href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener"><?= e(preg_replace('~^https?://(www\.)?~', '', $C['facebook'])) ?></a></div></li><?php endif; ?>
        <li><?= icon('clock') ?><div><strong><?= e(tr('Giờ làm việc', 'Business hours')) ?></strong><span><?= str_replace(' | ', '<br>', e($C['working_hours'])) ?></span></div></li>
      </ul>
      <?php if ($C['map_embed']): ?>
        <div class="map"><iframe src="<?= e($C['map_embed']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?= e(tr('Bản đồ', 'Map')) ?>"></iframe></div>
      <?php endif; ?>
    </div>

    <div class="form-card" id="bao-gia">
      <h2><?= e(tr('Yêu cầu báo giá', 'Request a Quote')) ?></h2>
      <p class="muted"><?= tr('Điền thông tin bên dưới, các trường có dấu <span class="req">*</span> là bắt buộc.', 'Fill in the form below. Fields marked <span class="req">*</span> are required.') ?></p>

      <?php if ($success): ?>
        <div class="alert alert-success"><?= icon('check', 'icon sm') ?><?= e(tr('Cảm ơn bạn! Yêu cầu đã được gửi, chúng tôi sẽ liên hệ lại sớm nhất.', 'Thank you! Your request has been sent and we will get back to you shortly.')) ?></div>
      <?php endif; ?>
      <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
      <?php endif; ?>

      <form method="post" action="<?= e(url('lien-he.php#bao-gia')) ?>" class="quote-form" novalidate>
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="form-row">
          <label><span><?= e(tr('Họ và tên', 'Full name')) ?> <span class="req">*</span></span><input type="text" name="full_name" required maxlength="120" autocomplete="name" value="<?= e($old['full_name']) ?>"></label>
          <label><?= e(tr('Công ty', 'Company')) ?><input type="text" name="company" maxlength="200" autocomplete="organization" value="<?= e($old['company']) ?>"></label>
        </div>
        <div class="form-row">
          <label><span><?= e(tr('Số điện thoại', 'Phone number')) ?> <span class="req">*</span></span><input type="tel" name="phone" required maxlength="20" autocomplete="tel" value="<?= e($old['phone']) ?>"></label>
          <label>Email<input type="email" name="email" maxlength="190" autocomplete="email" value="<?= e($old['email']) ?>"></label>
        </div>
        <div class="form-row">
          <label><?= e(tr('Sản phẩm / mã hàng', 'Product / part number')) ?>
            <input type="text" name="product" list="product-list" maxlength="255" value="<?= e($old['product']) ?>">
            <datalist id="product-list">
              <?php foreach ($CATALOG['categories'] as $cat): foreach ($cat['products'] as $p): ?>
                <option value="<?= e($p['name']) ?>">
              <?php endforeach; endforeach; ?>
            </datalist>
          </label>
          <label><?= e(tr('Số lượng', 'Quantity')) ?><input type="text" name="quantity" maxlength="100" value="<?= e($old['quantity']) ?>"></label>
        </div>
        <label><?= e(tr('Nội dung chi tiết', 'Details')) ?><textarea name="message" rows="5" maxlength="3000" placeholder="<?= e(tr('Công đoạn cần làm, tải trọng, tầm với, vật liệu, kích thước…', 'Process, payload, reach, material, dimensions…')) ?>"><?= e($old['message']) ?></textarea></label>
        <button type="submit" class="btn btn-accent btn-block"><?= e(tr('Gửi yêu cầu báo giá', 'Send Quote Request')) ?> <?= icon('arrow', 'icon sm') ?></button>
      </form>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
