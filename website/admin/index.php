<?php
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';

[$pdo, $me] = admin_gate();
$isOwner = $me['role'] === 'owner';

$statuses = ['new' => 'Mới', 'processing' => 'Đang xử lý', 'quoted' => 'Đã báo giá', 'closed' => 'Đã đóng'];
$people = [];
foreach (admin_query($pdo, 'SELECT id, username, full_name, active FROM admin_users ORDER BY full_name') as $u) {
    $people[(int)$u['id']] = $u;
}
$filter = input_str($_GET, 'status');
if (!isset($statuses[$filter])) {
    $filter = '';
}

// Đổi trạng thái / giao người phụ trách / xoá (chỉ quản trị chính)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check(input_str($_POST, 'csrf'))) {
    $id = (int)input_str($_POST, 'id');
    $row = admin_query($pdo, 'SELECT id, status, assigned_to FROM quote_requests WHERE id = ?', [$id])->fetch();
    $new = input_str($_POST, 'status');
    $who = input_str($_POST, 'assigned');
    if ($row && isset($_POST['status']) && isset($statuses[$new]) && $new !== $row['status']) {
        admin_query($pdo, 'UPDATE quote_requests SET status = ? WHERE id = ?', [$new, $id]);
        admin_log($pdo, $me['username'], 'request', "Yêu cầu #$id: " . $statuses[$row['status']] . ' → ' . $statuses[$new]);
        if (!$row['assigned_to']) {
            // Người xử lý đầu tiên thành người phụ trách
            admin_query($pdo, 'UPDATE quote_requests SET assigned_to = ? WHERE id = ?', [$me['id'], $id]);
        }
    } elseif ($row && isset($_POST['assigned']) && $who === '' && $row['assigned_to']) {
        admin_query($pdo, 'UPDATE quote_requests SET assigned_to = NULL WHERE id = ?', [$id]);
        admin_log($pdo, $me['username'], 'request', "Yêu cầu #$id: bỏ người phụ trách");
    } elseif ($row && isset($_POST['assigned']) && !empty($people[(int)$who]['active']) && (int)$who !== (int)$row['assigned_to']) {
        admin_query($pdo, 'UPDATE quote_requests SET assigned_to = ? WHERE id = ?', [(int)$who, $id]);
        admin_log($pdo, $me['username'], 'request', "Yêu cầu #$id: giao cho " . $people[(int)$who]['full_name']);
    } elseif ($row && isset($_POST['delete']) && $isOwner) {
        admin_query($pdo, 'DELETE FROM quote_requests WHERE id = ?', [$id]);
        admin_query($pdo, 'UPDATE quotes SET request_id = NULL WHERE request_id = ?', [$id]);
        admin_log($pdo, $me['username'], 'request', "Xoá yêu cầu #$id");
    }
    admin_redirect('index.php' . ($filter ? '?status=' . $filter : ''));
}

$rows = $filter
    ? admin_query($pdo, 'SELECT * FROM quote_requests WHERE status = ? ORDER BY id DESC', [$filter])->fetchAll()
    : admin_query($pdo, 'SELECT * FROM quote_requests ORDER BY id DESC')->fetchAll();

// Xuất CSV (mở được bằng Excel)
if (isset($_GET['export'])) {
    admin_log($pdo, $me['username'], 'request', 'Xuất Excel ' . count($rows) . ' yêu cầu');
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="yeu-cau-bao-gia-' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Ngày', 'Họ tên', 'Công ty', 'Điện thoại', 'Email', 'Sản phẩm', 'Số lượng', 'Nội dung', 'Ngôn ngữ', 'Trạng thái', 'Phụ trách']);
    foreach ($rows as $r) {
        // Chặn CSV/formula injection khi mở bằng Excel
        $safe = array_map(fn($v) => preg_match('/^[=+\-@\t\r]/', (string)$v) && !preg_match('/^\+[0-9\s().-]+$/', (string)$v) ? "'" . $v : $v, [
            $r['id'], $r['created_at'], $r['full_name'], $r['company'], $r['phone'], $r['email'],
            $r['product'], $r['quantity'], $r['message'], strtoupper($r['lang'] ?? 'vi'), $statuses[$r['status']] ?? $r['status'],
            $people[(int)$r['assigned_to']]['full_name'] ?? '',
        ]);
        fputcsv($out, $safe);
    }
    exit;
}

$quotes = [];
foreach (admin_query($pdo, 'SELECT id, number, request_id FROM quotes WHERE request_id IS NOT NULL ORDER BY id') as $q) {
    $quotes[(int)$q['request_id']][] = $q;
}

admin_head('Yêu cầu báo giá');
admin_bar($me, 'requests');
?>
  <main class="container admin-main">
      <h1 class="admin-title">Yêu cầu báo giá</h1>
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
            <thead><tr><th>#</th><th>Ngày</th><th>Khách hàng</th><th>Liên hệ</th><th>Sản phẩm</th><th>Nội dung</th><th>Trạng thái</th><th>Phụ trách</th><th>Báo giá</th><?php if ($isOwner): ?><th></th><?php endif; ?></tr></thead>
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
                    <select name="status" onchange="this.form.submit()" class="status-<?= e($r['status']) ?>" aria-label="Trạng thái yêu cầu #<?= (int)$r['id'] ?>">
                      <?php foreach ($statuses as $k => $v): ?><option value="<?= e($k) ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td>
                  <form method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <select name="assigned" onchange="this.form.submit()" aria-label="Người phụ trách yêu cầu #<?= (int)$r['id'] ?>">
                      <option value="">Chưa có</option>
                      <?php foreach ($people as $pid => $u): $mine = $pid === (int)$r['assigned_to']; if (!$u['active'] && !$mine) continue; ?>
                      <option value="<?= $pid ?>" <?= $mine ? 'selected' : '' ?>><?= e($u['full_name'] . ($u['active'] ? '' : ' (đã khoá)')) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </form>
                </td>
                <td class="quote-links">
                  <?php foreach ($quotes[(int)$r['id']] ?? [] as $q): ?><a href="bao-gia-in.php?id=<?= (int)$q['id'] ?>"><?= e($q['number']) ?></a><?php endforeach; ?>
                  <a href="bao-gia-sua.php?request=<?= (int)$r['id'] ?>">+ Lập báo giá</a>
                </td>
                <?php if ($isOwner): ?>
                <td>
                  <form method="post" onsubmit="return confirm('Xoá yêu cầu này?')">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button class="link-danger" name="delete" value="1">Xoá</button>
                  </form>
                </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
  </main>
</body>
</html>
