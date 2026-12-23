<?php
/**
 * Công cụ tạo mã hash mật khẩu, chỉ chạy được trên máy local (XAMPP). Dùng khi:
 * - đổi mật khẩu trong config.php trước khi đưa website lên hosting;
 * - quản trị chính duy nhất quên mật khẩu: dán mã vào cột password_hash của bảng admin_users.
 */
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';

$local = is_local();
$hash = '';
if ($local && $_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check(input_str($_POST, 'csrf'))) {
    $pw = input_str($_POST, 'password');
    if (password_problem($pw, $pw) === '') {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
    }
}
?><!DOCTYPE html>
<html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex"><title>Tạo mật khẩu quản trị</title><link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
<link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>"></head>
<body class="admin-body"><div class="login-wrap"><div class="form-card login-card">
<h2>Tạo mật khẩu quản trị</h2>
<?php if (!$local): ?>
  <div class="alert alert-error">Công cụ này chỉ dùng trên máy local. Hãy xoá file admin/hash.php trên hosting.</div>
<?php else: ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Mật khẩu mới (tối thiểu 10 ký tự)<input type="password" name="password" minlength="10" required></label>
    <button class="btn btn-primary btn-block">Tạo mã hash</button>
  </form>
  <?php if ($hash): ?>
    <p>Copy dòng dưới và dán vào <code>'password_hash'</code> trong <code>config.php</code> (hoặc cột <code>password_hash</code> của bảng <code>admin_users</code> nếu quên mật khẩu):</p>
    <textarea readonly rows="3" onclick="this.select()"><?= e($hash) ?></textarea>
  <?php endif; ?>
<?php endif; ?>
<p class="muted"><a href="index.php">← Quay lại trang quản trị</a></p>
</div></div></body></html>
