<?php
/**
 * Dùng chung cho các trang trong /admin: tài khoản, đăng nhập, nhật ký, khung trang.
 *
 * Tài khoản nằm trong bảng admin_users. Tài khoản ở mục 'admin' của config.php chỉ dùng
 * cho lần đăng nhập đầu tiên, khi bảng còn trống, để tạo tài khoản quản trị chính.
 */

const ROLES = ['owner' => 'Quản trị chính', 'staff' => 'Nhân viên'];
const MIN_PASSWORD = 10;
const USERNAME_PATTERN = '[A-Za-z0-9][A-Za-z0-9._\-]{2,29}';
const USERNAME_HELP = 'Tên đăng nhập dài 3 – 30 ký tự, chỉ gồm chữ không dấu, số, dấu chấm, gạch ngang.';
const DEFAULT_PASSWORD = 'RyVina@2026';

/** Trang đang mở trên chính máy chạy website (XAMPP), không phải qua mạng hay proxy */
function is_local(): bool
{
    foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_FORWARDED', 'HTTP_X_REAL_IP', 'HTTP_CF_CONNECTING_IP'] as $h) {
        if (!empty($_SERVER[$h])) {
            return false;
        }
    }
    return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
}

/** CSDL kèm các bảng quản trị; lần đầu thì tự tạo bảng. Null nếu chưa kết nối được hoặc chưa import database.sql. */
function admin_db(): ?PDO
{
    $pdo = db();
    if (!$pdo) {
        return null;
    }
    $has = function (string $sql) use ($pdo): bool {
        try {
            $pdo->query($sql);
            return true;
        } catch (PDOException) {
            return false;
        }
    };
    $tables = [
        'admin_users' => 'id ID, username VARCHAR(30) NOT NULL UNIQUE, full_name VARCHAR(120) NOT NULL, password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(10) NOT NULL, active TINYINT NOT NULL DEFAULT 1, must_change TINYINT NOT NULL DEFAULT 1,
            created_at DATETIME NOT NULL, last_login DATETIME NULL',
        'admin_log' => "id ID, created_at DATETIME NOT NULL, username VARCHAR(30) NOT NULL, ip VARCHAR(45) NOT NULL,
            action VARCHAR(20) NOT NULL, detail VARCHAR(255) NOT NULL DEFAULT ''",
        'admin_settings' => 'name VARCHAR(40) NOT NULL PRIMARY KEY, value TEXT NOT NULL',
        // Báo giá gửi khách; items là danh sách sản phẩm dạng JSON
        'quotes' => 'id ID, number VARCHAR(20) NOT NULL UNIQUE, request_id INT NULL, created_by INT NOT NULL,
            lang CHAR(2) NOT NULL, currency CHAR(3) NOT NULL, rate VARCHAR(20) NOT NULL, quote_date DATE NOT NULL, valid_until DATE NOT NULL,
            department VARCHAR(120) NOT NULL, customer VARCHAR(200) NOT NULL, address VARCHAR(255) NOT NULL, tax_code VARCHAR(30) NOT NULL,
            contact VARCHAR(255) NOT NULL, items MEDIUMTEXT NOT NULL, terms TEXT NOT NULL, warranty TEXT NOT NULL,
            created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL',
    ];
    try {
        $sqlite = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
        if (!$has('SELECT assigned_to FROM quote_requests LIMIT 1')) {
            $pdo->exec('ALTER TABLE quote_requests ADD COLUMN assigned_to INT NULL');
        }
        foreach ($tables as $table => $cols) {
            if ($has("SELECT 1 FROM $table LIMIT 1")) {
                continue;
            }
            $cols = str_replace('id ID,', 'id ' . ($sqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT,' : 'INT NOT NULL AUTO_INCREMENT PRIMARY KEY,'), $cols);
            $pdo->exec("CREATE TABLE $table ($cols)" . ($sqlite ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'));
            if ($table === 'admin_log') {
                $pdo->exec('CREATE INDEX idx_log ON admin_log (action, created_at)');
            }
        }
        return $pdo;
    } catch (PDOException $ex) {
        error_log('Admin tables unavailable: ' . $ex->getMessage());
        return null;
    }
}

function admin_query(PDO $pdo, string $sql, array $args = []): PDOStatement
{
    $st = $pdo->prepare($sql);
    $st->execute($args);
    return $st;
}

/** Ghi nhật ký: 'login', 'login_fail', 'request' (yêu cầu báo giá), 'quote' (báo giá), 'product' (sản phẩm, thông tin công ty), 'account' (tài khoản) */
function admin_log(PDO $pdo, string $username, string $action, string $detail = ''): void
{
    admin_query($pdo, 'INSERT INTO admin_log (created_at, username, ip, action, detail) VALUES (?, ?, ?, ?, ?)',
        [date('Y-m-d H:i:s'), $username, $_SERVER['REMOTE_ADDR'] ?? '', $action, mb_substr($detail, 0, 250)]);
}

/** Mật khẩu tạm dễ đọc qua điện thoại, vd. kfm7-qz2p-x9ta (không có 0, o, 1, l, i) */
function temp_password(): string
{
    $abc = 'abcdefghjkmnpqrstuvwxyz23456789';
    $out = '';
    for ($i = 0; $i < 12; $i++) {
        $out .= ($i && $i % 4 === 0 ? '-' : '') . $abc[random_int(0, strlen($abc) - 1)];
    }
    return $out;
}

/** Lỗi của mật khẩu mới, '' nếu dùng được */
function password_problem(string $new, string $again): string
{
    if (mb_strlen($new) < MIN_PASSWORD) {
        return 'Mật khẩu cần ít nhất ' . MIN_PASSWORD . ' ký tự.';
    }
    if (strlen($new) > 72) {
        return 'Mật khẩu quá dài.'; // bcrypt chỉ dùng 72 byte đầu
    }
    if ($new === DEFAULT_PASSWORD) {
        return 'Hãy chọn mật khẩu khác mật khẩu mặc định.';
    }
    return $new === $again ? '' : 'Hai lần nhập mật khẩu không giống nhau.';
}

/** Đổi mật khẩu làm dấu này đổi theo, nên các máy đang đăng nhập bằng mật khẩu cũ bị thoát ra */
function admin_mark(string $passwordHash): string
{
    return hash('sha256', $passwordHash);
}

function admin_sign_in(PDO $pdo, array $user): void
{
    session_regenerate_id(true);
    unset($_SESSION['admin_setup']);
    $_SESSION['admin_id'] = (int)$user['id'];
    $_SESSION['admin_mark'] = admin_mark($user['password_hash']);
    admin_query($pdo, 'UPDATE admin_users SET last_login = ? WHERE id = ?', [date('Y-m-d H:i:s'), $user['id']]);
    admin_log($pdo, $user['username'], 'login');
    admin_query($pdo, "DELETE FROM admin_log WHERE action = 'login_fail' AND created_at < ?", [date('Y-m-d H:i:s', strtotime('-90 days'))]);
}

/** Người đang đăng nhập. Đọc lại CSDL ở mỗi lượt xem nên khoá tài khoản có tác dụng ngay. */
function admin_current(PDO $pdo): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    $u = admin_query($pdo, 'SELECT * FROM admin_users WHERE id = ? AND active = 1', [$_SESSION['admin_id']])->fetch();
    if (!$u || !hash_equals(admin_mark($u['password_hash']), (string)($_SESSION['admin_mark'] ?? ''))) {
        unset($_SESSION['admin_id'], $_SESSION['admin_mark']);
        return null;
    }
    return $u;
}

function admin_has_users(PDO $pdo): bool
{
    return (bool)admin_query($pdo, 'SELECT 1 FROM admin_users LIMIT 1')->fetch();
}

/** Kiểm tra đăng nhập. Trả về lỗi, hoặc '' nếu thành công. */
function admin_login(PDO $pdo, string $username, string $password): string
{
    global $CONFIG;
    $typed = strtolower(trim($username));
    $username = preg_match('/^' . USERNAME_PATTERN . '$/D', $typed) ? $typed : '?';

    // Giới hạn dò mật khẩu, đếm trong CSDL nên xoá cookie hay đổi trình duyệt không né được
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $n = admin_query($pdo, "SELECT SUM(username = ? AND ip = ?) AS both_same, SUM(ip = ?) AS same_ip, SUM(username = ?) AS same_name
                            FROM admin_log WHERE action = 'login_fail' AND created_at > ?",
        [$username, $ip, $ip, $username, date('Y-m-d H:i:s', time() - 600)])->fetch();
    if ($n['both_same'] >= 5 || $n['same_ip'] >= 20 || $n['same_name'] >= 50) {
        return 'Đã nhập sai quá nhiều lần. Vui lòng thử lại sau 10 phút.';
    }
    // Ghi trước rồi mới kiểm tra mật khẩu, để gửi dồn nhiều lượt cùng lúc cũng bị đếm; đúng mật khẩu thì xoá
    admin_log($pdo, $username, 'login_fail');
    $forget = fn() => admin_query($pdo, "DELETE FROM admin_log WHERE action = 'login_fail' AND username = ? AND ip = ?", [$username, $ip]);

    if (!admin_has_users($pdo)) {
        $first = $CONFIG['admin'];
        if (!hash_equals(strtolower($first['username']), $typed) || !password_verify($password, $first['password_hash'])) {
            return 'Sai tên đăng nhập hoặc mật khẩu.';
        }
        if ($password === DEFAULT_PASSWORD && !is_local()) {
            return 'Mật khẩu mặc định chỉ dùng được trên máy chạy XAMPP. Hãy đổi mật khẩu trong config.php rồi đăng nhập lại.';
        }
        $forget();
        session_regenerate_id(true);
        $_SESSION['admin_setup'] = admin_mark($first['password_hash']);
        return '';
    }

    $u = admin_query($pdo, 'SELECT * FROM admin_users WHERE username = ?', [$username])->fetch();
    // Tên không tồn tại vẫn kiểm tra một mã giả, để thời gian trả lời không lộ tên nào có thật
    $ok = password_verify($password, $u['password_hash'] ?? '$2y$10$.BlA1uX38azAWyAjx0qem.FUTC2dXP2OtCB5/gS5FZT7JFVOy/oyu');
    if (!$u || !$ok) {
        return 'Sai tên đăng nhập hoặc mật khẩu.';
    }
    if (!$u['active']) {
        return 'Tài khoản này đã bị khoá. Hãy liên hệ quản trị chính.';
    }
    $forget();
    admin_sign_in($pdo, $u);
    return '';
}

/** Tạo tài khoản. Trả về lỗi, hoặc '' nếu thành công. */
function admin_create(PDO $pdo, string $name, string $username, string $password, string $role, bool $mustChange): string
{
    $name = trim($name);
    $username = strtolower(trim($username));
    if ($name === '' || mb_strlen($name) > 120) {
        return 'Vui lòng nhập họ tên.';
    }
    if (!preg_match('/^' . USERNAME_PATTERN . '$/D', $username)) {
        return USERNAME_HELP;
    }
    if (!isset(ROLES[$role])) {
        return 'Vui lòng chọn quyền.';
    }
    if (admin_query($pdo, 'SELECT 1 FROM admin_users WHERE username = ?', [$username])->fetch()) {
        return 'Tên đăng nhập này đã có người dùng.';
    }
    admin_query($pdo, 'INSERT INTO admin_users (username, full_name, password_hash, role, active, must_change, created_at) VALUES (?, ?, ?, ?, 1, ?, ?)',
        [$username, $name, password_hash($password, PASSWORD_DEFAULT), $role, (int)$mustChange, date('Y-m-d H:i:s')]);
    return '';
}

/** Lưu mật khẩu mới của chính người đang đăng nhập, giữ họ đăng nhập trên máy này */
function admin_save_password(PDO $pdo, array $me, string $new): void
{
    $hash = password_hash($new, PASSWORD_DEFAULT);
    admin_query($pdo, 'UPDATE admin_users SET password_hash = ?, must_change = 0 WHERE id = ?', [$hash, $me['id']]);
    session_regenerate_id(true);
    $_SESSION['admin_mark'] = admin_mark($hash);
    admin_log($pdo, $me['username'], 'account', 'Tự đổi mật khẩu');
}

function admin_redirect(string $to): never
{
    header('Location: ' . $to);
    exit;
}

/**
 * Chặn cửa: gọi ở đầu mỗi trang quản trị. Chưa đăng nhập, chưa có tài khoản nào hoặc còn dùng
 * mật khẩu tạm thì hiện form tương ứng rồi dừng. Trả về [$pdo, $me].
 */
function admin_gate(): array
{
    global $CONFIG;
    if (isset($_GET['logout'])) {
        unset($_SESSION['admin_id'], $_SESSION['admin_mark'], $_SESSION['admin_setup']);
        admin_redirect('index.php');
    }
    $pdo = admin_db();
    if (!$pdo) {
        admin_card('Chưa dùng được trang quản trị', 'Không kết nối được cơ sở dữ liệu. Kiểm tra MySQL trong XAMPP đã bật và đã import database.sql.', '');
    }
    $post = $_SERVER['REQUEST_METHOD'] === 'POST';
    $form = $post ? input_str($_POST, 'form') : '';
    $fresh = $post && csrf_check(input_str($_POST, 'csrf'));
    $expired = 'Phiên đã hết hạn, vui lòng thử lại.';
    $error = '';

    $me = admin_current($pdo);
    if (!$me) {
        $setup = !empty($_SESSION['admin_setup']) && !admin_has_users($pdo)
              && hash_equals(admin_mark($CONFIG['admin']['password_hash']), $_SESSION['admin_setup']);
        if ($setup) {
            if ($form === 'setup') {
                $new = input_str($_POST, 'new');
                $error = $fresh ? password_problem($new, input_str($_POST, 'again')) : $expired;
                $error = $error ?: admin_create($pdo, input_str($_POST, 'full_name'), input_str($_POST, 'username'), $new, 'owner', false);
                if ($error === '') {
                    $u = admin_query($pdo, 'SELECT * FROM admin_users WHERE username = ?', [strtolower(trim(input_str($_POST, 'username')))])->fetch();
                    admin_log($pdo, $u['username'], 'account', 'Tạo tài khoản quản trị chính đầu tiên');
                    admin_sign_in($pdo, $u);
                    admin_redirect('tai-khoan.php');
                }
            }
            admin_card('Tạo tài khoản của bạn', $error, '
      <p class="muted">Đây là tài khoản quản trị chính. Sau bước này, tài khoản trong config.php không dùng để đăng nhập nữa.</p>
      <label>Họ tên<input type="text" name="full_name" maxlength="120" value="' . e(input_str($_POST, 'full_name')) . '" required autofocus autocomplete="name"></label>
      <label>Tên đăng nhập<input type="text" name="username" pattern="' . e(USERNAME_PATTERN) . '" title="' . e(USERNAME_HELP) . '" value="' . e(input_str($_POST, 'username')) . '" required autocapitalize="none" autocomplete="username"></label>
      ' . admin_new_password() . '
      <button class="btn btn-primary btn-block" name="form" value="setup">Tạo tài khoản</button>');
        }
        if ($form === 'login') {
            $error = $fresh ? admin_login($pdo, input_str($_POST, 'username'), input_str($_POST, 'password')) : $expired;
            if ($error === '') {
                admin_redirect('index.php');
            }
        }
        admin_card('', $error, '
      <label>Tên đăng nhập<input type="text" name="username" value="' . e(input_str($_POST, 'username')) . '" required autofocus autocapitalize="none" autocomplete="username"></label>
      <label>Mật khẩu<input type="password" name="password" required autocomplete="current-password"></label>
      <button class="btn btn-primary btn-block" name="form" value="login">Đăng nhập</button>');
    }

    if ($me['must_change']) {
        if ($form === 'first-password') {
            $new = input_str($_POST, 'new');
            $error = $fresh ? password_problem($new, input_str($_POST, 'again')) : $expired;
            if ($error === '' && password_verify($new, $me['password_hash'])) {
                $error = 'Hãy chọn mật khẩu khác mật khẩu tạm.';
            }
            if ($error === '') {
                admin_save_password($pdo, $me, $new);
                admin_redirect('index.php');
            }
        }
        admin_card('Đặt mật khẩu riêng', $error, '
      <p class="muted">Xin chào ' . e($me['full_name']) . '. Bạn đang dùng mật khẩu tạm, hãy đặt mật khẩu chỉ mình bạn biết.</p>
      ' . admin_new_password() . '
      <button class="btn btn-primary btn-block" name="form" value="first-password">Lưu mật khẩu</button>
      <p class="muted"><a href="?logout=1">Đăng xuất</a></p>');
    }
    return [$pdo, $me];
}

function admin_new_password(): string
{
    return '<label>Mật khẩu mới (ít nhất ' . MIN_PASSWORD . ' ký tự)<input type="password" name="new" minlength="' . MIN_PASSWORD . '" required autocomplete="new-password"></label>
      <label>Nhập lại mật khẩu mới<input type="password" name="again" minlength="' . MIN_PASSWORD . '" required autocomplete="new-password"></label>';
}

/** $css: file CSS riêng của trang, trong assets/css */
function admin_head(string $title, string $css = ''): void
{
    ?><!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> – R&amp;Y VINA</title>
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
<?php if ($css): ?><link rel="stylesheet" href="<?= e(asset('assets/css/' . $css)) ?>">
<?php endif; ?>
<link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>">
</head>
<body class="admin-body">
<?php
}

/** Trang chỉ có một khung form ở giữa (đăng nhập, tạo tài khoản, đặt mật khẩu), hiện xong thì dừng */
function admin_card(string $title, string $error, string $fields): never
{
    admin_head($title ?: 'Đăng nhập quản trị');
    ?>
  <main class="login-wrap">
    <form method="post" class="form-card login-card">
      <div class="brand"><img src="<?= e(asset('assets/img/logo.svg')) ?>" width="615" height="148" alt="R&amp;Y VINA – Thoughts Become Things"><small>Quản trị<br>website</small></div>
      <?php if ($title): ?><h1><?= e($title) ?></h1><?php endif; ?>
      <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><?= $fields ?>

      <p class="muted"><a href="../index.php">← Về trang chủ</a></p>
    </form>
  </main>
</body>
</html>
<?php
    exit;
}

/** Thanh trên cùng của trang quản trị */
function admin_bar(array $me, string $current): void
{
    $links = ['requests' => ['index.php', 'Yêu cầu báo giá'], 'quotes' => ['bao-gia.php', 'Báo giá'], 'products' => ['san-pham.php', 'Sản phẩm']];
    if ($me['role'] === 'owner') {
        $links['template'] = ['mau-bao-gia.php', 'Mẫu báo giá'];
        $links['company'] = ['cong-ty.php', 'Công ty'];
    }
    $links['accounts'] = ['tai-khoan.php', 'Tài khoản'];
    ?>
  <header class="admin-bar">
    <nav>
      <strong>R&amp;Y VINA</strong>
      <?php foreach ($links as $key => [$href, $label]): ?>
      <a href="<?= e($href) ?>"<?= $current === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <span><?= e($me['full_name']) ?> (<?= e(ROLES[$me['role']] ?? $me['role']) ?>) · <a href="../index.php" target="_blank">Xem website</a> · <a href="?logout=1">Đăng xuất</a></span>
  </header>
<?php
}
