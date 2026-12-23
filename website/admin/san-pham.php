<?php
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/products.php';

[$pdo, $me] = admin_gate();
$isOwner = $me['role'] === 'owner';
$base = base_catalog('vi');
$all = all_products();
// Các mã theo danh mục, đúng thứ tự trên website, kể cả đang ẩn
$byCat = array_fill_keys(array_keys($base['categories']), []);
foreach ($all as $slug => $p) {
    if (isset($byCat[$p['cat']])) {
        $byCat[$p['cat']][] = (string)$slug;
    }
}
foreach ($byCat as $cid => $slugs) {
    $byCat[$cid] = sort_slugs($slugs, $cid);
}
$group = input_str($_GET, 'nhom');
$group = isset($base['groups'][$group]) ? $group : '';
$self = 'san-pham.php' . ($group ? '?nhom=' . $group : '');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slug = input_str($_POST, 'slug');
    $do = input_str($_POST, 'do');
    $p = $all[$slug] ?? null;
    if (!csrf_check(input_str($_POST, 'csrf'))) {
        $error = 'Phiên đã hết hạn, vui lòng thử lại.';
    } elseif ($p) {
        $log = '';
        $at = array_search($slug, $byCat[$p['cat']] ?? [], true);
        $to = $at === false ? -1 : $at + ($do === 'up' ? -1 : 1);
        if ($do === 'hide' || $do === 'show') {
            $error = store_update(function (array &$s) use ($slug, $do) {
                $s['products'][$slug]['hidden'] = $do === 'hide';
                if ($s['products'][$slug] === ['hidden' => false]) {
                    unset($s['products'][$slug]);
                }
            });
            $log = ($do === 'hide' ? 'Ẩn' : 'Hiện') . ' sản phẩm ';
        } elseif (($do === 'up' || $do === 'down') && isset($byCat[$p['cat']][$to])) {
            $order = $byCat[$p['cat']];
            [$order[$at], $order[$to]] = [$order[$to], $order[$at]];
            $error = store_update(function (array &$s) use ($p, $order) {
                $s['order'][$p['cat']] = $order;
            });
        } elseif ($p['edited'] && ($p['base'] ? $do === 'reset' : $do === 'delete' && $isOwner)) {
            // Sản phẩm gốc: bỏ phần đã sửa. Sản phẩm tự thêm: xoá hẳn.
            $error = store_update(function (array &$s) use ($slug, $p) {
                unset($s['products'][$slug]);
                if ($p['base'] && $p['hidden']) {
                    $s['products'][$slug] = ['hidden' => true];
                }
            });
            if ($error === '') {
                drop_unused_image(store_read(), $p['image']);
            }
            $log = $p['base'] ? 'Khôi phục nội dung gốc của ' : 'Xoá sản phẩm ';
        }
        if ($error === '') {
            if ($log) {
                admin_log($pdo, $me['username'], 'product', $log . $p['name']);
            }
            admin_redirect($self . ($do === 'delete' ? '' : '#p-' . $slug));
        }
    }
}

$cats = array_filter($base['categories'], fn($c) => !$group || $c['group'] === $group);
$count = fn(string $gid): int => array_sum(array_map(fn($cid) => count($byCat[$cid]), array_keys(array_filter($base['categories'], fn($c) => !$gid || $c['group'] === $gid))));
$saved = $all[input_str($_GET, 'saved')] ?? null;

admin_head('Sản phẩm', 'quan-ly.css');
admin_bar($me, 'products');
?>
  <main class="container admin-main">
    <div class="admin-tools">
      <h1 class="admin-title">Sản phẩm</h1>
      <a class="btn btn-primary btn-sm" href="san-pham-sua.php">+ Thêm sản phẩm</a>
    </div>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div>
    <?php elseif ($saved): ?><div class="alert alert-success" role="status">Đã lưu “<?= e($saved['name']) ?>”. <?php if ($saved['hidden']): ?>Sản phẩm đang ẩn, khách chưa thấy.<?php else: ?><a href="../chi-tiet.php?sp=<?= e(urlencode(input_str($_GET, 'saved'))) ?>&amp;lang=vi" target="_blank">Xem trên website</a><?php endif; ?></div><?php endif; ?>
    <div class="admin-tools">
      <div class="tabs">
        <a href="san-pham.php" class="<?= $group ? '' : 'active' ?>">Tất cả (<?= $count('') ?>)</a>
        <?php foreach ($base['groups'] as $gid => $g): ?><a href="?nhom=<?= e($gid) ?>" class="<?= $group === $gid ? 'active' : '' ?>"><?= e($g['name']) ?> (<?= $count($gid) ?>)</a><?php endforeach; ?>
      </div>
      <input type="search" id="p-search" class="p-search" placeholder="Tìm theo tên, thông số…" aria-label="Tìm sản phẩm">
    </div>
    <?php foreach ($cats as $cid => $cat): ?>
    <section class="p-cat" id="<?= e($cid) ?>">
      <h2><?= e($cat['name']) ?> <a href="san-pham-sua.php?cat=<?= e($cid) ?>">+ Thêm vào nhóm này</a></h2>
      <?php if (!$byCat[$cid]): ?><p class="muted">Chưa có sản phẩm. Nhóm trống không hiện trên website.</p><?php endif; ?>
      <?php foreach ($byCat[$cid] as $i => $slug): $p = $all[$slug]; $img = product_img($p); ?>
      <article class="p-row<?= $p['hidden'] ? ' is-hidden' : '' ?>" id="p-<?= e($slug) ?>" data-search="<?= e(mb_strtolower($p['name'] . ' ' . $p['name_en'] . ' ' . $cat['name'] . ' ' . implode(' ', array_column($p['specs'], 1)))) ?>">
        <div class="p-thumb"><?php if ($img): ?><img src="<?= e(asset($img)) ?>" width="480" height="360" loading="lazy" alt=""><?php else: ?><?= icon($cat['icon']) ?><?php endif; ?></div>
        <div class="p-info">
          <a href="san-pham-sua.php?sp=<?= e(urlencode($slug)) ?>"><strong><?= e($p['name']) ?></strong></a>
          <?php if ($p['hidden']): ?><span class="p-tag">Đang ẩn</span><?php elseif (!$p['base']): ?><span class="p-tag is-new">Tự thêm</span><?php elseif ($p['edited']): ?><span class="p-tag">Đã sửa</span><?php endif; ?>
          <small><?= e(implode(' · ', array_map(fn($s) => $s[0] . ' ' . $s[1], array_slice($p['specs'], 0, 3)))) ?></small>
        </div>
        <form method="post" action="<?= e($self) ?>" class="p-actions">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="slug" value="<?= e($slug) ?>">
          <button class="p-move" name="do" value="up" title="Đưa lên" aria-label="Đưa <?= e($p['name']) ?> lên"<?= $i === 0 ? ' disabled' : '' ?>>↑</button>
          <button class="p-move" name="do" value="down" title="Đưa xuống" aria-label="Đưa <?= e($p['name']) ?> xuống"<?= $i === count($byCat[$cid]) - 1 ? ' disabled' : '' ?>>↓</button>
          <a href="san-pham-sua.php?sp=<?= e(urlencode($slug)) ?>">Sửa</a>
          <a href="san-pham-sua.php?copy=<?= e(urlencode($slug)) ?>">Nhân bản</a>
          <button class="link-btn" name="do" value="<?= $p['hidden'] ? 'show' : 'hide' ?>"><?= $p['hidden'] ? 'Hiện' : 'Ẩn' ?></button>
          <?php if ($p['base'] && $p['edited']): ?><button class="link-danger" name="do" value="reset" onclick="return confirm('Bỏ mọi phần đã sửa của sản phẩm này và lấy lại nội dung gốc?')">Lấy lại bản gốc</button><?php endif; ?>
          <?php if (!$p['base'] && $isOwner): ?><button class="link-danger" name="do" value="delete" onclick="return confirm('Xoá hẳn sản phẩm này? Nếu chỉ tạm ngừng bán, hãy bấm Ẩn.')">Xoá</button><?php endif; ?>
        </form>
      </article>
      <?php endforeach; ?>
    </section>
    <?php endforeach; ?>
    <p class="muted" id="p-none" hidden>Không có sản phẩm nào khớp.</p>
  </main>
  <script>
  // Tìm không phân biệt hoa thường và dấu tiếng Việt
  function plain(s) { return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd'); }
  document.querySelectorAll('.p-row').forEach(function (r) { r.dataset.search = plain(r.dataset.search); });
  document.getElementById('p-search').addEventListener('input', function () {
    var words = plain(this.value).split(/\s+/).filter(Boolean), any = false;
    document.querySelectorAll('.p-cat').forEach(function (c) {
      var n = 0;
      c.querySelectorAll('.p-row').forEach(function (r) {
        r.hidden = !words.every(function (w) { return r.dataset.search.indexOf(w) >= 0; });
        n += r.hidden ? 0 : 1;
      });
      c.hidden = words.length > 0 && !n;
      any = any || n > 0;
    });
    document.getElementById('p-none').hidden = any;
  });
  </script>
</body>
</html>
