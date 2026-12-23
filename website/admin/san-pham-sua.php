<?php
// Thêm sản phẩm (?cat= danh mục chọn sẵn), sửa (?sp=mã) hoặc nhân bản (?copy=mã)
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/products.php';

[$pdo, $me] = admin_gate();
$base = base_catalog('vi');
$all = all_products();
$slug = input_str($_GET, 'sp');
$err = [];
if ($slug !== '' && !isset($all[$slug])) {
    admin_redirect('san-pham.php');
}
$copy = $all[input_str($_GET, 'copy')] ?? null;
$cat = input_str($_GET, 'cat');
$p = $slug !== '' ? $all[$slug] : ['cat' => isset($base['categories'][$cat]) ? $cat : '', 'image' => '', 'name' => '', 'name_en' => '', 'desc' => '', 'desc_en' => '', 'specs' => [], 'hidden' => false];
if ($slug === '' && $copy) {
    $p = array_intersect_key($copy, $p);
    $p['name'] .= ' (bản sao)';
    $p['hidden'] = false;
}
$oldImage = $slug !== '' ? $p['image'] : '';
$newImg = $newLg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$p, $err] = product_from_post($p);
    $newImg = input_str($_POST, 'img');
    $newLg = input_str($_POST, 'img_lg');
    if (!csrf_check(input_str($_POST, 'csrf'))) {
        $err[] = 'Phiên đã hết hạn, vui lòng bấm Lưu lại.';
    }
    if ($newImg !== '' && !(decode_image($newImg, 480, 360) && decode_image($newLg, 960, 720))) {
        $err[] = 'Ảnh chưa đọc được. Hãy chọn lại ảnh JPG, PNG hoặc WebP.';
        $newImg = $newLg = '';
    }
    if (!$err) {
        $isNew = $slug === '';
        $id = $slug;
        if ($isNew) {
            // Mã trên địa chỉ trang, cố định từ lúc tạo để đường dẫn đã gửi khách không bị hỏng
            $id = $from = slugify($p['name']);
            for ($i = 2; isset($all[$id]); $i++) {
                $id = $from . '-' . $i;
            }
        }
        $fail = '';
        if ($newImg !== '') {
            [$p['image'], $fail] = save_product_image($id, $newImg, $newLg);
        } elseif (isset($_POST['no_image'])) {
            $p['image'] = '';
        }
        if ($fail === '') {
            $row = array_intersect_key($p, array_flip(['cat', 'image', 'name', 'name_en', 'desc', 'desc_en', 'specs', 'hidden']))
                 + ['by' => $me['username'], 'at' => date('Y-m-d H:i:s')];
            $fail = store_update(function (array &$s) use (&$id, $row, $isNew) {
                while ($isNew && isset($s['products'][$id])) {
                    $id .= '-2'; // người khác vừa thêm sản phẩm trùng tên
                }
                $s['products'][$id] = $row;
            });
        }
        if ($fail === '') {
            if ($oldImage !== $p['image']) {
                drop_unused_image(store_read(), $oldImage);
            }
            admin_log($pdo, $me['username'], 'product', ($isNew ? 'Thêm' : 'Sửa') . ' sản phẩm ' . $p['name']);
            admin_redirect(isset($_POST['more']) ? 'san-pham-sua.php?cat=' . $p['cat'] . '&added=' . urlencode($id)
                                                 : 'san-pham.php?nhom=' . $base['categories'][$p['cat']]['group'] . '&saved=' . urlencode($id) . '#p-' . $id);
        }
        $err[] = $fail;
    }
}

// Tên thông số hay dùng của từng danh mục, gợi ý khi thêm sản phẩm mới
$labels = [];
foreach ($base['categories'] as $cid => $c) {
    $labels[$cid] = array_slice(array_keys($c['products'][0]['specs'] ?? []), 0, 5);
}
if (!$p['specs']) {
    $p['specs'] = array_map(fn($k) => [$k, '', '', ''], $labels[$p['cat']] ?? ['', '', '']);
}

function spec_row(array $s): void
{
    ?>
          <div class="s-row">
            <input type="text" name="k[]" value="<?= e($s[0]) ?>" maxlength="80" list="s-names" placeholder="Tên, VD: Tải trọng" aria-label="Tên thông số">
            <input type="text" name="v[]" value="<?= e($s[1]) ?>" maxlength="200" placeholder="Giá trị, VD: 10 kg" aria-label="Giá trị">
            <input type="text" name="k_en[]" value="<?= e($s[2]) ?>" maxlength="80" class="is-en" aria-label="Tên thông số tiếng Anh">
            <input type="text" name="v_en[]" value="<?= e($s[3]) ?>" maxlength="200" class="is-en" aria-label="Giá trị tiếng Anh">
            <span class="s-tools"><button type="button" class="p-move" data-up title="Đưa lên" aria-label="Đưa lên">↑</button><button type="button" class="link-danger" data-del title="Xoá dòng" aria-label="Xoá dòng">✕</button></span>
          </div>
<?php
}

$added = $all[input_str($_GET, 'added')] ?? null;
$img = $newLg !== '' ? $newLg : (product_img($p, true) ? asset(product_img($p, true)) : '');
$title = $slug !== '' ? 'Sửa sản phẩm' : 'Thêm sản phẩm';
admin_head($title, 'quan-ly.css');
admin_bar($me, 'products');
?>
  <main class="container admin-main">
    <h1 class="admin-title"><?= e($title) ?></h1>
    <?php if ($err): ?><div class="alert alert-error" role="alert"><ul><?php foreach (array_slice($err, 0, 10) as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
    <?php elseif ($added): ?><div class="alert alert-success" role="status">Đã thêm “<?= e($added['name']) ?>”. Nhập tiếp sản phẩm mới bên dưới, hoặc <a href="san-pham.php">về danh sách</a>.</div><?php endif; ?>
    <form method="post" class="p-edit" data-labels="<?= e(json_encode($labels, JSON_UNESCAPED_UNICODE)) ?>" data-words="<?= e(json_encode(spec_words(), JSON_UNESCAPED_UNICODE)) ?>">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="img" value="<?= e($newImg) ?>"><input type="hidden" name="img_lg" value="<?= e($newLg) ?>">

      <div class="p-cols">
        <section class="q-card">
          <h2>Ảnh</h2>
          <label class="p-photo<?= $img ? '' : ' is-empty' ?>" id="p-photo">
            <img src="<?= e($img) ?>" width="960" height="720" alt="Ảnh sản phẩm"<?= $img ? '' : ' hidden' ?>>
            <span>Bấm hoặc kéo ảnh vào đây</span>
            <input type="file" id="p-file" accept="image/jpeg,image/png,image/webp" aria-label="Chọn ảnh sản phẩm">
          </label>
          <p class="muted">Ảnh JPG, PNG hoặc WebP, cỡ nào cũng được. Nên dùng ảnh nền trắng hoặc trong suốt, website tự thu nhỏ và hoà nền cho đồng bộ.</p>
          <p class="p-error" id="p-error" role="alert" hidden></p>
          <label class="p-check" id="p-noimg"<?= $img ? '' : ' hidden' ?>><input type="checkbox" name="no_image" value="1"<?= isset($_POST['no_image']) ? ' checked' : '' ?>> Bỏ ảnh, dùng biểu tượng của danh mục</label>
        </section>

        <section class="q-card">
          <h2>Thông tin</h2>
          <div class="q-grid q-half">
            <label>Tên sản phẩm *<input type="text" name="name" value="<?= e($p['name']) ?>" maxlength="160" required placeholder="VD: Dobot CR10A"></label>
            <label>Tên tiếng Anh<input type="text" name="name_en" value="<?= e($p['name_en']) ?>" maxlength="160" class="is-en" placeholder="Để trống nếu giống tên trên"></label>
            <label>Mô tả ngắn<textarea name="desc" rows="4" maxlength="600" placeholder="1 – 2 câu: dùng để làm gì, hợp với ai"><?= e($p['desc']) ?></textarea></label>
            <label>Mô tả tiếng Anh<textarea name="desc_en" rows="4" maxlength="600" class="is-en" placeholder="Để trống thì bản tiếng Anh hiện mô tả tiếng Việt"><?= e($p['desc_en']) ?></textarea></label>
            <label>Danh mục *<select name="cat" required><option value="">Chọn danh mục</option><?php foreach ($base['groups'] as $gid => $g): ?><optgroup label="<?= e($g['title']) ?>"><?php foreach ($base['categories'] as $cid => $c): if ($c['group'] !== $gid) continue; ?><option value="<?= e($cid) ?>"<?= $cid === $p['cat'] ? ' selected' : '' ?><?= empty($c['chon']) ? '' : ' data-robot' ?>><?= e($c['name']) ?></option><?php endforeach; ?></optgroup><?php endforeach; ?></select></label>
          </div>
          <label class="p-check"><input type="checkbox" name="show" value="1"<?= $p['hidden'] ? '' : ' checked' ?>> Hiện trên website</label>
        </section>
      </div>

      <section class="q-card">
        <h2>Thông số</h2>
        <p class="muted">Ba dòng đầu hiện trên thẻ sản phẩm, đủ các dòng hiện ở trang chi tiết. Dòng không có giá trị được bỏ qua. Hai ô tiếng Anh có thể để trống: website dùng chữ mờ gợi ý trong ô.</p>
        <p class="q-warn" id="p-robot" hidden>Nhóm này có trong bảng chọn robot. Giữ đúng tên “Tải trọng” (kg) và “Tầm với” (mm) để khách tìm được sản phẩm trong bảng đó.</p>
        <div class="s-row s-head" aria-hidden="true"><span>Tên thông số</span><span>Giá trị</span><span>Tên tiếng Anh</span><span>Giá trị tiếng Anh</span><span></span></div>
        <div id="s-rows">
<?php foreach ($p['specs'] as $s) { spec_row($s); } ?>
        </div>
        <template id="s-new"><?php spec_row(['', '', '', '']); ?></template>
        <datalist id="s-names"><?php foreach (array_unique(array_merge(...array_values(array_map(fn($r) => array_column($r['specs'], 0), $all)))) as $k): ?><option value="<?= e($k) ?>"><?php endforeach; ?></datalist>
        <button type="button" class="btn btn-outline btn-sm" id="s-add">+ Thêm thông số</button>
      </section>

      <div class="q-save">
        <button class="btn btn-accent">Lưu</button>
        <?php if ($slug === ''): ?><button class="btn btn-primary" name="more" value="1">Lưu và thêm tiếp</button><?php endif; ?>
        <a class="btn btn-outline" href="san-pham.php">Huỷ</a>
      </div>
    </form>
  </main>
  <script src="<?= e(asset('assets/js/san-pham.js')) ?>"></script>
</body>
</html>
