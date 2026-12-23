<?php
/** Trang chi tiết một sản phẩm: chi-tiet.php?sp=dobot-cr10a */
require __DIR__ . '/includes/bootstrap.php';
$current = 'san-pham.php';
$p = $PRODUCTS[input_str($_GET, 'sp')] ?? null;

if (!$p) {
    http_response_code(404);
    $pageTitle = tr('Không tìm thấy sản phẩm', 'Product not found') . ' – R&Y VINA';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="section">
      <div class="container not-found">
        <h1><?= e(tr('Không tìm thấy sản phẩm', 'Product not found')) ?></h1>
        <p><?= e(tr('Sản phẩm có thể đã đổi tên hoặc ngừng kinh doanh.', 'The product may have been renamed or discontinued.')) ?></p>
        <a class="btn btn-primary" href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Xem tất cả sản phẩm', 'View all products')) ?></a>
      </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$cat = $CATALOG['categories'][$p['cat']];
$gid = $cat['group'];
$group = $CATALOG['groups'][$gid];
$type = $p['type'] ?? $cat['type'] ?? ($group['brand'] ? 'robot' : 'tool');
$img = product_img($p, true);
$specs = $p['specs'] + ($p['more'] ?? []);

// Ba thông số chính cạnh ảnh. Chỉ hiện biểu tượng khi cả ba đều có biểu tượng riêng
$key = array_slice($p['specs'], 0, 3, true);
$keyIcons = array_filter(array_map('spec_icon', array_keys($key)));
$showIcons = count($keyIcons) === count($key);
// Không có gì thêm ngoài ba thông số trên thì bỏ bảng thông số cho khỏi lặp
$full = count($specs) > count($key);

// Ứng dụng có gợi ý sản phẩm này
$uses = array_filter($USES, fn($u) => in_array($p['slug'], $u['products'] ?? [], true) || in_array($p['cat'], $u['cats'] ?? [], true));

// Sản phẩm liên quan: cùng danh mục trước (bắt đầu từ mẫu kế tiếp), thiếu thì lấy thêm trong cùng hãng
$same = array_values($cat['products']);
$at = array_search($p['slug'], array_column($same, 'slug'), true);
$others = array_filter($PRODUCTS, fn($r) => $r['cat'] !== $p['cat'] && $CATALOG['categories'][$r['cat']]['group'] === $gid);
$related = array_slice(array_merge(array_slice($same, $at + 1), array_slice($same, 0, $at), array_values($others)), 0, 4);

$ask = [
    'robot' => tr('Trọng lượng vật cần gắp, tính cả tay gắp|Khoảng cách xa nhất robot phải với tới|Công đoạn cần làm và thời gian mỗi chu kỳ|Ảnh hoặc sơ đồ vị trí lắp đặt',
                  'Part weight, including the gripper|The farthest point the robot must reach|The process and target cycle time|Photos or a layout of the installation area'),
    'vision' => tr('Loại mã hoặc lỗi cần phát hiện, kèm ảnh mẫu|Khoảng cách từ camera tới vật|Tốc độ băng tải hoặc số sản phẩm mỗi phút|Cách kết nối với máy hoặc PLC',
                   'Code type or defects to detect, with sample images|Distance from camera to object|Conveyor speed or parts per minute|How it should connect to your machine or PLC'),
    'edu' => tr('Số bộ thiết bị cần mua|Cấp học hoặc chương trình đào tạo|Nội dung muốn thực hành: lập trình, gắp đặt, thị giác máy, AI|Thời gian cần hàng',
                'Number of sets needed|Education level or course|Lab topics: programming, handling, machine vision, AI|When you need delivery'),
    'tool' => tr('Vật liệu gia công|Kích thước, dung sai hoặc bản vẽ|Loại máy và kiểu đầu kẹp|Số lượng và thời gian cần hàng',
                 'Workpiece material|Dimensions, tolerances or a drawing|Machine type and tool holder|Quantity and delivery date'),
][$type];

$pageTitle = $p['name'] . ' – ' . $cat['name'] . ' – R&Y VINA';
$pageDesc = trim($p['desc'] . ' ' . implode(', ', array_map(fn($k, $v) => $k . ' ' . $v, array_keys($key), $key)));
$pageImage = $img;
require __DIR__ . '/includes/header.php';
?>
<div class="crumbs">
  <nav class="container breadcrumb" aria-label="<?= e(tr('Vị trí trang', 'Breadcrumb')) ?>"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <a href="<?= e(url('san-pham.php?hang=' . $gid)) ?>"><?= e($group['name']) ?></a> / <a href="<?= e(url('san-pham.php?danh-muc=' . $p['cat'])) ?>"><?= e($cat['name']) ?></a> / <span><?= e($p['name']) ?></span></nav>
</div>

<section class="pd">
  <div class="container pd-grid">
    <div class="pd-photo<?= $img ? '' : ' is-icon' ?>">
      <?php if ($img): ?><img src="<?= e(asset($img)) ?>" width="960" height="720" alt="<?= e($p['name']) ?>"><?php else: ?><?= icon($cat['icon']) ?><?php endif; ?>
    </div>
    <div class="pd-info">
      <a class="tag" href="<?= e(url('san-pham.php?danh-muc=' . $p['cat'])) ?>"><?= e(($group['brand'] ? $group['name'] . ' · ' : '') . $cat['name']) ?></a>
      <h1><?= e($p['name']) ?></h1>
      <p class="pd-desc"><?= e($p['desc']) ?></p>
      <?php if ($key): ?>
      <dl class="key-specs">
        <?php foreach ($key as $k => $v): ?>
          <div><?= $showIcons ? icon(spec_icon($k)) : '' ?><dt><?= e($k) ?></dt><dd><?= spec_value($v) ?></dd></div>
        <?php endforeach; ?>
      </dl>
      <?php endif; ?>
      <div class="pd-actions">
        <a class="btn btn-accent btn-lg" href="<?= e(quote_url($p['name'])) ?>"><?= e(tr('Yêu cầu báo giá', 'Request a Quote')) ?> <?= icon('arrow', 'icon sm') ?></a>
        <?php if (!empty($cat['chon'])): ?>
          <a class="btn btn-outline btn-lg" href="<?= e(url('ung-dung.php#chon-robot')) ?>"><?= e(tr('So với robot khác', 'Compare robots')) ?></a>
        <?php endif; ?>
      </div>
      <ul class="pd-points">
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Có chứng từ nhập khẩu và hoá đơn VAT', 'Import documents and VAT invoice')) ?></li>
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Phản hồi trong 24 giờ làm việc', 'Reply within 24 business hours')) ?></li>
      </ul>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="pd-more<?= $full ? '' : ' is-short' ?>">
      <?php if ($full): ?>
        <div>
          <h2><?= e(tr('Thông số kỹ thuật', 'Specifications')) ?></h2>
          <table class="spec-table spec-full">
            <?php foreach ($specs as $k => $v): ?>
              <tr><th scope="row"><?= e($k) ?></th><td><?= e($v) ?></td></tr>
            <?php endforeach; ?>
          </table>
        </div>
      <?php endif; ?>
      <div class="pd-side">
        <?php if ($uses): ?>
          <div>
            <h2><?= e(tr('Phù hợp cho', 'Suitable for')) ?></h2>
            <ul class="use-links">
              <?php foreach ($uses as $id => $u): ?>
                <li><a href="<?= e(url('ung-dung.php#' . $id)) ?>"><?= icon($u['icon']) ?><span><?= e($u['name']) ?></span><?= icon('arrow', 'icon sm') ?></a></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
        <div class="ask-card">
          <h3><?= e(tr('Gửi kèm khi hỏi giá', 'Include with your request')) ?></h3>
          <ul>
            <?php foreach (explode('|', $ask) as $line): ?><li><?= icon('check', 'icon sm') ?><?= e($line) ?></li><?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
    <div class="pd-foot">
      <p><?= e($group['brand']
          ? tr('Thông số và hình ảnh theo công bố của ' . $group['name'] . ', có thể thay đổi theo phiên bản. Vui lòng xác nhận cấu hình trước khi đặt hàng.',
               'Specifications and images as published by ' . $group['name'] . '; they may change between versions. Please confirm the configuration before ordering.')
          : tr('Kích thước và lớp phủ khác vui lòng gửi yêu cầu để được kiểm tra.', 'For other sizes or coatings, please send us a request.')) ?></p>
      <?php if ($group['brand']): ?>
        <a class="btn btn-outline btn-sm" href="<?= e(quote_url('Catalogue ' . $p['name'])) ?>"><?= icon('doc', 'icon sm') ?><?= e(tr('Yêu cầu catalogue', 'Request the catalogue')) ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section">
  <div class="container">
    <div class="head-row">
      <h2><?= e(tr('Sản phẩm liên quan', 'Related products')) ?></h2>
      <a class="more" href="<?= e(url('san-pham.php?danh-muc=' . $p['cat'])) ?>"><?= e(tr('Tất cả ', 'All ') . $cat['name']) ?> <?= icon('arrow', 'icon sm') ?></a>
    </div>
    <div class="product-grid grid-4">
      <?php foreach ($related as $r) { product_card($r); } ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php cta(tr('Chưa chắc mẫu này có phù hợp?', 'Not sure this model fits?'),
          tr('Mô tả công đoạn hoặc gửi bản vẽ, chúng tôi sẽ kiểm tra và đề xuất mẫu phù hợp.', 'Describe the process or send a drawing. We will check it and suggest the right model.'),
          tr('Hỏi kỹ thuật', 'Ask our engineers'), quote_url($p['name']));
require __DIR__ . '/includes/footer.php'; ?>
