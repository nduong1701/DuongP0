<?php
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';

$adm = $CONFIG['admin'];
$loginError = '';

// Đăng xuất
if (isset($_GET['logout'])) {
    unset($_SESSION['admin']);
    header('Location: index.php');
    exit;
}

// Đăng nhập (giới hạn 5 lần sai / 10 phút)
if (empty($_SESSION['admin']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $_SESSION['login_fail'] = array_filter($_SESSION['login_fail'] ?? [], fn($t) => $t > time() - 600);
    if (count($_SESSION['login_fail']) >= 5) {
        $loginError = 'Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau 10 phút.';
    } elseif (!csrf_check(input_str($_POST, 'csrf'))) {
        $loginError = 'Phiên đã hết hạn, vui lòng thử lại.';
    } elseif (hash_equals($adm['username'], input_str($_POST, 'username'))
              && password_verify(input_str($_POST, 'password'), $adm['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        $_SESSION['login_fail'] = [];
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['login_fail'][] = time();
        $loginError = 'Sai tên đăng nhập hoặc mật khẩu.';
    }
}

$statuses = ['new' => 'Mới', 'processing' => 'Đang xử lý', 'quoted' => 'Đã báo giá', 'closed' => 'Đã đóng'];
$pdo = !empty($_SESSION['admin']) ? db() : null;
if ($pdo) {
    try {
        $pdo->query('SELECT 1 FROM quote_requests LIMIT 1');
    } catch (PDOException $ex) {
        // Có CSDL nhưng chưa import bảng → hiện hướng dẫn thay vì lỗi kỹ thuật
        error_log('quote_requests unavailable: ' . $ex->getMessage());
        $pdo = null;
    }
}
$filter = input_str($_GET, 'status');
if (!isset($statuses[$filter])) {
    $filter = '';
}

// Cập nhật trạng thái / xoá
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check(input_str($_POST, 'csrf'))) {
    $id = (int)($_POST['id'] ?? 0);
    $newStatus = input_str($_POST, 'status');
    if (isset($statuses[$newStatus])) {
        $pdo->prepare('UPDATE quote_requests SET status = ? WHERE id = ?')->execute([$newStatus, $id]);
    } elseif (isset($_POST['delete'])) {
        $pdo->prepare('DELETE FROM quote_requests WHERE id = ?')->execute([$id]);
    }
    header('Location: index.php' . ($filter ? '?status=' . $filter : ''));
    exit;
}

$rows = [];
if ($pdo) {
    if ($filter) {
        $st = $pdo->prepare('SELECT * FROM quote_requests WHERE status = ? ORDER BY id DESC');
        $st->execute([$filter]);
    } else {
        $st = $pdo->query('SELECT * FROM quote_requests ORDER BY id DESC');
    }
    $rows = $st->fetchAll();

    // Xuất CSV (mở được bằng Excel)
    if (isset($_GET['export'])) {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="yeu-cau-bao-gia-' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['ID', 'Ngày', 'Họ tên', 'Công ty', 'Điện thoại', 'Email', 'Sản phẩm', 'Số lượng', 'Nội dung', 'Ngôn ngữ', 'Trạng thái']);
        foreach ($rows as $r) {
            // Chặn CSV/formula injection khi mở bằng Excel
            $safe = array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', (string)$v) && !preg_match('/^\+[0-9\s().-]+$/', (string)$v) ? "'" . $v : $v, [
                $r['id'], $r['created_at'], $r['full_name'], $r['company'], $r['phone'], $r['email'],
                $r['product'], $r['quantity'], $r['message'], strtoupper($r['lang'] ?? 'vi'), $statuses[$r['status']] ?? $r['status'],
            ]);
            fputcsv($out, $safe);
        }
        exit;
    }
}
$defaultPw = password_verify('RyVina@2026', $adm['password_hash']);
?><!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Quản trị – R&amp;Y VINA</title>
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
<link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>">
</head>
<body class="admin-body">
<?php if (empty($_SESSION['admin'])): ?>
  <div class="login-wrap">
    <form method="post" class="form-card login-card">
      <div class="brand"><img src="<?= e(asset('assets/img/logo.png')) ?>" width="466" height="192" alt="R&amp;Y VINA"><small>Quản trị<br>website</small></div>
      <?php if ($loginError): ?><div class="alert alert-error"><?= e($loginError) ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label>Tên đăng nhập<input type="text" name="username" required autofocus autocomplete="username"></label>
      <label>Mật khẩu<input type="password" name="password" required autocomplete="current-password"></label>
      <button class="btn btn-primary btn-block" name="login" value="1">Đăng nhập</button>
      <p class="muted"><a href="../index.php">← Về trang chủ</a></p>
    </form>
  </div>
<?php else: ?>
  <header class="admin-bar">
    <strong>R&amp;Y VINA – Yêu cầu báo giá</strong>
    <span><a href="../index.php" target="_blank">Xem website</a> · <a href="?logout=1">Đăng xuất</a></span>
  </header>
  <div class="container admin-main">
    <?php if ($defaultPw): ?>
      <div class="alert alert-error">Bạn đang dùng mật khẩu mặc định. Hãy tạo mật khẩu mới tại <a href="hash.php">admin/hash.php</a> và dán vào <code>config.php</code>.</div>
    <?php endif; ?>
    <?php if (!$pdo): ?>
      <div class="alert alert-error">Không kết nối được cơ sở dữ liệu. Kiểm tra MySQL trong XAMPP đã bật và đã import <code>database.sql</code>.</div>
    <?php else: ?>
      <div class="admin-tools">
        <nav class="tabs">
          <a href="index.php" class="<?= $filter === '' ? 'active' : '' ?>">Tất cả</a>
          <?php foreach ($statuses as $k => $v): ?><a href="?status=<?= e($k) ?>" class="<?= $filter === $k ? 'active' : '' ?>"><?= e($v) ?></a><?php endforeach; ?>
        </nav>
        <a class="btn btn-primary btn-sm" href="?export=1<?= $filter ? '&status=' . e($filter) : '' ?>">Xuất Excel (CSV)</a>
      </div>
      <?php if (!$rows): ?>
        <p class="muted">Chưa có yêu cầu nào.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table class="admin-table">
            <thead><tr><th>#</th><th>Ngày</th><th>Khách hàng</th><th>Liên hệ</th><th>Sản phẩm</th><th>Nội dung</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td><?= e($r['created_at']) ?></td>
                <td><strong><?= e($r['full_name']) ?></strong> <span class="lang-badge lang-<?= e($r['lang'] ?? 'vi') ?>"><?= e(strtoupper($r['lang'] ?? 'vi')) ?></span><br><small><?= e($r['company']) ?></small></td>
                <td><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a><br><small><?= e($r['email']) ?></small></td>
                <td><?= e($r['product']) ?><?php if ($r['quantity']): ?><br><small>SL: <?= e($r['quantity']) ?></small><?php endif; ?></td>
                <td class="msg"><?= nl2br(e($r['message'])) ?></td>
                <td>
                  <form method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <select name="status" onchange="this.form.submit()" class="status-<?= e($r['status']) ?>">
                      <?php foreach ($statuses as $k => $v): ?><option value="<?= e($k) ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td>
                  <form method="post" onsubmit="return confirm('Xoá yêu cầu này?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="link-danger" name="delete" value="1">Xoá</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
<?php endif; ?>
</body>
</html>
