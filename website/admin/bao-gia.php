<?php
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/quote.php';

[$pdo, $me] = admin_gate();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check(input_str($_POST, 'csrf')) && $me['role'] === 'owner' && isset($_POST['delete'])) {
    $q = quote_find($pdo, (int)input_str($_POST, 'id'));
    if ($q) {
        admin_query($pdo, 'DELETE FROM quotes WHERE id = ?', [$q['id']]);
        admin_log($pdo, $me['username'], 'quote', 'Xoá báo giá ' . $q['number']);
    }
    admin_redirect('bao-gia.php');
}
$rows = admin_query($pdo, 'SELECT q.*, u.full_name AS author FROM quotes q LEFT JOIN admin_users u ON u.id = q.created_by ORDER BY q.id DESC')->fetchAll();

admin_head('Báo giá', 'quan-ly.css');
admin_bar($me, 'quotes');
?>
  <main class="container admin-main">
    <div class="admin-tools">
      <h1 class="admin-title">Báo giá</h1>
      <a class="btn btn-primary btn-sm" href="bao-gia-sua.php">+ Lập báo giá mới</a>
    </div>
    <?php if (!$rows): ?>
      <p class="muted">Chưa có báo giá nào. Bấm “Lập báo giá mới”, hoặc vào Yêu cầu báo giá và bấm “Lập báo giá” ở từng yêu cầu để điền sẵn thông tin khách.</p>
    <?php else: ?>
    <div class="table-wrap">
      <table class="admin-table">
        <thead><tr><th>Số</th><th>Ngày</th><th>Khách hàng</th><th>Hết hạn</th><th class="num">Tổng tiền</th><th>Người lập</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $q): $sum = quote_calc(json_decode($q['items'], true) ?: [], $q['currency']); ?>
          <tr>
            <td><a href="bao-gia-in.php?id=<?= (int)$q['id'] ?>"><strong class="nw"><?= e($q['number']) ?></strong></a></td>
            <td><?= e(date('d/m/Y', strtotime($q['quote_date']))) ?></td>
            <td><?= e($q['customer']) ?></td>
            <td><?= e(date('d/m/Y', strtotime($q['valid_until']))) ?></td>
            <td class="num"><?= $sum ? e(money($sum['total'], $q['currency'])) : '' ?></td>
            <td><?= e($q['author']) ?></td>
            <td><div class="row-actions">
              <a href="bao-gia-in.php?id=<?= (int)$q['id'] ?>">Xem / In</a>
              <?php if (quote_can_edit($q, $me)): ?><a href="bao-gia-sua.php?id=<?= (int)$q['id'] ?>">Sửa</a><?php endif; ?>
              <a href="bao-gia-sua.php?copy=<?= (int)$q['id'] ?>">Nhân bản</a>
              <?php if ($me['role'] === 'owner'): ?>
              <form method="post" onsubmit="return confirm('Xoá báo giá này?')">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
                <button class="link-danger" name="delete" value="1">Xoá</button>
              </form>
              <?php endif; ?>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </main>
</body>
</html>
