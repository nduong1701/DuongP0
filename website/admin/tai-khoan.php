<?php
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';

[$pdo, $me] = admin_gate();
$isOwner = $me['role'] === 'owner';
$say = function (string $type, string $text, array $temp = []): never {
    $_SESSION['admin_flash'] = [$type, $text, $temp];
    admin_redirect('tai-khoan.php');
};
$error = '';       // lỗi form thêm người
$pwError = '';     // lỗi form đổi mật khẩu

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = input_str($_POST, 'form');
    if (!csrf_check(input_str($_POST, 'csrf'))) {
        $say('error', 'Phiên đã hết hạn, vui lòng thử lại.');
    }

    if ($form === 'password') {
        $new = input_str($_POST, 'new');
        $pwError = password_verify(input_str($_POST, 'current'), $me['password_hash'])
            ? password_problem($new, input_str($_POST, 'again'))
            : 'Mật khẩu hiện tại chưa đúng.';
        if ($pwError === '') {
            admin_save_password($pdo, $me, $new);
            $say('success', 'Đã đổi mật khẩu. Các máy khác đang đăng nhập tài khoản này đã bị thoát ra.');
        }
    } elseif ($isOwner && $form === 'create') {
        $name = trim(input_str($_POST, 'full_name'));
        $username = strtolower(trim(input_str($_POST, 'username')));
        $role = input_str($_POST, 'role');
        $temp = temp_password();
        $error = admin_create($pdo, $name, $username, $temp, $role, true);
        if ($error === '') {
            admin_log($pdo, $me['username'], 'account', "Thêm tài khoản $username (" . ROLES[$role] . ')');
            $say('success', "Đã thêm tài khoản cho $name.", [$username, $temp]);
        }
    } elseif ($isOwner) {
        // Các nút trong bảng tài khoản. Không tự khoá hay tự hạ quyền mình, nên luôn còn ít nhất một quản trị chính.
        $u = admin_query($pdo, 'SELECT * FROM admin_users WHERE id = ?', [(int)input_str($_POST, 'id')])->fetch();
        if (!$u || (int)$u['id'] === (int)$me['id']) {
            $say('error', 'Không thực hiện được với tài khoản này.');
        }
        $name = $u['full_name'];
        $role = input_str($_POST, 'role');
        if ($form === 'lock') {
            admin_query($pdo, 'UPDATE admin_users SET active = 0 WHERE id = ?', [$u['id']]);
            admin_log($pdo, $me['username'], 'account', 'Khoá tài khoản ' . $u['username']);
            $left = (int)admin_query($pdo, "SELECT COUNT(*) FROM quote_requests WHERE assigned_to = ? AND status <> 'closed'", [$u['id']])->fetchColumn();
            $say('success', "Đã khoá tài khoản của $name." . ($left ? " Người này còn phụ trách $left yêu cầu chưa đóng, hãy giao cho người khác." : ''));
        } elseif ($form === 'unlock') {
            admin_query($pdo, 'UPDATE admin_users SET active = 1 WHERE id = ?', [$u['id']]);
            admin_log($pdo, $me['username'], 'account', 'Mở khoá tài khoản ' . $u['username']);
            $say('success', "Đã mở khoá tài khoản của $name.");
        } elseif ($form === 'reset') {
            $temp = temp_password();
            admin_query($pdo, 'UPDATE admin_users SET password_hash = ?, must_change = 1 WHERE id = ?', [password_hash($temp, PASSWORD_DEFAULT), $u['id']]);
            admin_log($pdo, $me['username'], 'account', 'Đặt lại mật khẩu của ' . $u['username']);
            $say('success', "Đã đặt lại mật khẩu của $name. Mật khẩu cũ không dùng được nữa.", [$u['username'], $temp]);
        } elseif ($form === 'role' && isset(ROLES[$role]) && $role !== $u['role']) {
            admin_query($pdo, 'UPDATE admin_users SET role = ? WHERE id = ?', [$role, $u['id']]);
            admin_log($pdo, $me['username'], 'account', 'Đổi quyền ' . $u['username'] . ': ' . ROLES[$role]);
            $say('success', "Đã đổi quyền của $name thành " . ROLES[$role] . '.');
        }
        admin_redirect('tai-khoan.php');
    }
}

$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']); // mật khẩu tạm chỉ hiện một lần
$users = $logs = [];
if ($isOwner) {
    $users = admin_query($pdo, 'SELECT * FROM admin_users ORDER BY active DESC, role, full_name')->fetchAll();
    $logs = admin_query($pdo, 'SELECT * FROM admin_log ORDER BY id DESC LIMIT 50')->fetchAll();
}
$csrf = '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';

admin_head('Tài khoản');
admin_bar($me, 'accounts');
?>
  <main class="container admin-main">
    <h1 class="admin-title">Tài khoản</h1>
    <?php if ($flash): [$type, $text, $temp] = $flash; ?>
    <div class="alert alert-<?= e($type) ?>" role="status">
      <div><?= e($text) ?>
        <?php if ($temp): ?>
        <p class="temp-pw">Tên đăng nhập: <code><?= e($temp[0]) ?></code> &nbsp; Mật khẩu tạm: <code><?= e($temp[1]) ?></code></p>
        <p>Gửi cho người dùng ngay, mật khẩu này chỉ hiện một lần. Khi đăng nhập, họ sẽ phải tự đặt mật khẩu mới.</p>
        <?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($isOwner): ?>
    <div class="table-wrap">
      <table class="admin-table">
        <thead><tr><th>Họ tên</th><th>Tên đăng nhập</th><th>Quyền</th><th>Trạng thái</th><th>Đăng nhập gần nhất</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): $self = (int)$u['id'] === (int)$me['id']; $id = '<input type="hidden" name="id" value="' . (int)$u['id'] . '">'; ?>
          <tr<?= $u['active'] ? '' : ' class="is-locked"' ?>>
            <td><strong><?= e($u['full_name']) ?></strong><?= $self ? ' (bạn)' : '' ?></td>
            <td><?= e($u['username']) ?></td>
            <td>
              <?php if ($self): ?><?= e(ROLES[$u['role']] ?? $u['role']) ?><?php else: ?>
              <form method="post"><?= $csrf . $id ?><input type="hidden" name="form" value="role">
                <select name="role" onchange="this.form.submit()" aria-label="Quyền của <?= e($u['full_name']) ?>">
                  <?php foreach (ROLES as $k => $v): ?><option value="<?= e($k) ?>" <?= $u['role'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
                </select>
              </form>
              <?php endif; ?>
            </td>
            <td><?= $u['active'] ? ($u['must_change'] ? 'Chưa đặt mật khẩu riêng' : 'Đang dùng') : 'Đã khoá' ?></td>
            <td><?= e($u['last_login'] ?? 'Chưa đăng nhập') ?></td>
            <td>
              <?php if (!$self): ?>
              <form method="post" class="row-actions"><?= $csrf . $id ?>
                <button class="link-btn" name="form" value="reset" onclick="return confirm('Đặt lại mật khẩu cho tài khoản này?')">Đặt lại mật khẩu</button>
                <?php if ($u['active']): ?>
                <button class="link-danger" name="form" value="lock" onclick="return confirm('Khoá tài khoản này? Người dùng sẽ bị thoát ra ngay.')">Khoá</button>
                <?php else: ?>
                <button class="link-btn" name="form" value="unlock">Mở khoá</button>
                <?php endif; ?>
              </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <div class="admin-cols">
      <?php if ($isOwner): ?>
      <form method="post" class="form-card" id="them">
        <h2>Thêm người</h2>
        <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <?= $csrf ?>

        <label>Họ tên<input type="text" name="full_name" maxlength="120" value="<?= e(input_str($_POST, 'full_name')) ?>" required autocomplete="off"></label>
        <label>Tên đăng nhập<input type="text" name="username" pattern="<?= e(USERNAME_PATTERN) ?>" title="<?= e(USERNAME_HELP) ?>" value="<?= e(input_str($_POST, 'username')) ?>" required autocapitalize="none" autocomplete="off"></label>
        <label>Quyền<select name="role">
          <option value="staff">Nhân viên: xử lý yêu cầu, lập báo giá, sửa sản phẩm</option>
          <option value="owner"<?= $error && input_str($_POST, 'role') === 'owner' ? ' selected' : '' ?>>Quản trị chính: thêm quyền xoá yêu cầu, quản lý tài khoản</option>
        </select></label>
        <button class="btn btn-primary btn-block" name="form" value="create">Thêm tài khoản</button>
      </form>
      <?php endif; ?>
      <form method="post" class="form-card" id="mat-khau">
        <h2>Đổi mật khẩu của bạn</h2>
        <?php if ($pwError): ?><div class="alert alert-error" role="alert"><?= e($pwError) ?></div><?php endif; ?>
        <?= $csrf ?>

        <input type="text" name="username" value="<?= e($me['username']) ?>" autocomplete="username" hidden>
        <label>Mật khẩu hiện tại<input type="password" name="current" required autocomplete="current-password"></label>
        <?= admin_new_password() ?>

        <button class="btn btn-primary btn-block" name="form" value="password">Đổi mật khẩu</button>
      </form>
    </div>

    <?php if ($isOwner): ?>
    <h2 class="admin-title">Hoạt động gần đây</h2>
    <div class="table-wrap">
      <table class="admin-table admin-log">
        <thead><tr><th>Lúc</th><th>Tài khoản</th><th>Việc đã làm</th><th>Địa chỉ mạng (IP)</th></tr></thead>
        <tbody>
        <?php foreach ($logs as $l): ?>
          <tr<?= $l['action'] === 'login_fail' ? ' class="is-fail"' : '' ?>>
            <td><?= e($l['created_at']) ?></td>
            <td><?= e($l['username'] === '?' ? '(không hợp lệ)' : $l['username']) ?></td>
            <td><?= e(['login' => 'Đăng nhập', 'login_fail' => 'Đăng nhập sai'][$l['action']] ?? $l['detail']) ?></td>
            <td><?= e($l['ip']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </main>
</body>
</html>
