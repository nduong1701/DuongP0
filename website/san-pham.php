<?php
require __DIR__ . '/includes/bootstrap.php';
$cats = $CATALOG['categories'];
$groups = $CATALOG['groups'];
// ?danh-muc=... : một danh mục;  ?hang=... : cả nhóm hãng (dobot, fairino, smartmore, dung-cu)
$active = input_str($_GET, 'danh-muc');
if (!isset($cats[$active])) {
    $active = '';
}
$activeGroup = $active ? $cats[$active]['group'] : input_str($_GET, 'hang');
if (!isset($groups[$activeGroup])) {
    $activeGroup = '';
}
if ($active) {
    $heading = $cats[$active]['name'];
    $intro = $cats[$active]['intro'];
} elseif ($activeGroup) {
    $heading = $groups[$activeGroup]['title'];
    $intro = $groups[$activeGroup]['intro'];
} else {
    $heading = tr('Sản phẩm', 'Products');
    $intro = tr('Robot Dobot và FAIRINO, camera thông minh và máy đọc mã SmartMore, dụng cụ gia công cơ khí.', 'Dobot and FAIRINO robots, SmartMore smart cameras and code readers, and machining tools.');
}
$pageTitle = $heading . ' – R&Y VINA';
$pageDesc = $intro;
$current = 'san-pham.php';
require __DIR__ . '/includes/header.php';
$show = $activeGroup ? [$activeGroup => $groups[$activeGroup]] : $groups;
$hasBrand = (bool)array_filter($show, fn($g) => $g['brand']);
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <a href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Sản phẩm', 'Products')) ?></a><?php if ($activeGroup): ?> / <a href="<?= e(url('san-pham.php?hang=' . $activeGroup)) ?>"><?= e($groups[$activeGroup]['name']) ?></a><?php endif; ?><?php if ($active): ?> / <span><?= e($cats[$active]['name']) ?></span><?php endif; ?></nav>
    <h1><?= e($heading) ?></h1>
    <p><?= e($intro) ?></p>
  </div>
</section>

<section class="section">
  <div class="container product-layout">
    <aside class="filter">
      <h3><?= e(tr('Danh mục', 'Categories')) ?></h3>
      <a href="<?= e(url('san-pham.php')) ?>" class="<?= $activeGroup === '' ? 'active' : '' ?>"><?= e(tr('Tất cả sản phẩm', 'All products')) ?></a>
      <?php foreach ($groups as $gid => $g): ?>
        <details<?= $activeGroup === $gid ? ' open' : '' ?>>
          <summary><?= e($g['name']) ?></summary>
          <a href="<?= e(url('san-pham.php?hang=' . $gid)) ?>" class="<?= $activeGroup === $gid && !$active ? 'active' : '' ?>"><?= e(tr('Tất cả ', 'All ') . $g['name']) ?></a>
          <?php foreach (group_cats($gid) as $slug => $cat): ?>
            <a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>" class="<?= $active === $slug ? 'active' : '' ?>"><?= icon($cat['icon'], 'icon sm') ?><?= e($cat['name']) ?></a>
          <?php endforeach; ?>
        </details>
      <?php endforeach; ?>
      <div class="filter-help">
        <p><?= e(tr('Không tìm thấy sản phẩm cần mua?', "Can't find what you need?")) ?></p>
        <a class="btn btn-accent btn-sm" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Gửi yêu cầu', 'Send a request')) ?></a>
      </div>
    </aside>

    <div>
      <div class="search-box">
        <input type="search" id="product-search" placeholder="<?= e(tr('Tìm sản phẩm theo tên hoặc thông số…', 'Search products by name or specification…')) ?>" aria-label="<?= e(tr('Tìm sản phẩm', 'Search products')) ?>">
      </div>
      <?php foreach ($show as $gid => $g): ?>
        <div class="product-brand">
          <?php if (!$activeGroup): ?><h2 class="brand-title"><?= e($g['title']) ?></h2><?php endif; ?>
          <?php foreach ($active ? [$active => $cats[$active]] : group_cats($gid) as $slug => $cat): ?>
            <div class="product-group" id="<?= e($slug) ?>">
              <?php if (!$active): ?><h3 class="group-title"><?= icon($cat['icon'], 'icon') ?><?= e($cat['name']) ?></h3><?php endif; ?>
              <div class="product-grid">
                <?php foreach ($cat['products'] as $p): ?>
                  <article class="product-card" data-search="<?= e(mb_strtolower($p['name'] . ' ' . $cat['name'] . ' ' . $p['desc'] . ' ' . implode(' ', $p['specs']))) ?>">
                    <?php if (!empty($p['image'])): ?>
                      <div class="product-thumb has-img"><img src="<?= e(asset('assets/img/products/' . $p['image'])) ?>" width="480" height="360" loading="lazy" alt="<?= e($p['name']) ?>"></div>
                    <?php else: ?>
                      <div class="product-thumb<?= $g['brand'] ? ' has-img' : '' ?>"><?= icon($cat['icon']) ?></div>
                    <?php endif; ?>
                    <div class="product-body">
                      <span class="tag"><?= e($g['brand'] ? $g['name'] : $cat['name']) ?></span>
                      <h3><?= e($p['name']) ?></h3>
                      <p><?= e($p['desc']) ?></p>
                      <table class="spec-table">
                        <?php foreach ($p['specs'] as $k => $v): ?>
                          <tr><th><?= e($k) ?></th><td><?= e($v) ?></td></tr>
                        <?php endforeach; ?>
                      </table>
                      <a class="btn btn-primary btn-sm btn-block" href="<?= e(url('lien-he.php?san-pham=' . urlencode($p['name']) . '#bao-gia')) ?>"><?= e(tr('Yêu cầu báo giá', 'Request a Quote')) ?></a>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
      <p class="no-result" hidden><?= tr('Không có sản phẩm phù hợp. Hãy', 'No matching products. Please') ?> <a href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('gửi yêu cầu', 'send us a request')) ?></a> <?= e(tr('để được tư vấn.', 'and we will help.')) ?></p>
      <?php if ($hasBrand): ?>
        <p class="source-note"><?= e(tr('Thông số robot và thiết bị thị giác theo công bố của nhà sản xuất, có thể thay đổi theo phiên bản. Hình ảnh thuộc về Dobot, FAIRINO và SmartMore. Vui lòng liên hệ để xác nhận cấu hình trước khi đặt hàng.',
            'Robot and vision specifications are as published by the manufacturers and may change between versions. Images belong to Dobot, FAIRINO and SmartMore. Please contact us to confirm the configuration before ordering.')) ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
