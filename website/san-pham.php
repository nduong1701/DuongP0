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
$count = fn(string $gid): int => array_sum(array_map(fn($c) => count($c['products']), group_cats($gid)));
// Ảnh dải sản phẩm của hãng ở đầu trang: assets/img/banner/day-<hãng>.webp
$lineup = 'assets/img/banner/day-' . $activeGroup . '.webp';
$lineup = $activeGroup && is_file(__DIR__ . '/' . $lineup) ? $lineup : '';
?>
<section class="page-hero<?= $lineup ? ' has-lineup' : '' ?>">
  <div class="container">
    <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <a href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Sản phẩm', 'Products')) ?></a><?php if ($activeGroup): ?> / <a href="<?= e(url('san-pham.php?hang=' . $activeGroup)) ?>"><?= e($groups[$activeGroup]['name']) ?></a><?php endif; ?><?php if ($active): ?> / <span><?= e($cats[$active]['name']) ?></span><?php endif; ?></nav>
    <h1><?= e($heading) ?></h1>
    <p><?= e($intro) ?></p>
    <?php if ($lineup): ?><img class="lineup" src="<?= e(asset($lineup)) ?>" alt=""><?php endif; ?>
  </div>
</section>

<section class="section">
  <div class="container product-layout">
    <aside class="filter">
      <details class="filter-box" open>
      <summary><h2><?= e(tr('Danh mục', 'Categories')) ?></h2><span><?= e($active ? $cats[$active]['name'] : ($activeGroup ? $groups[$activeGroup]['name'] : tr('Tất cả', 'All'))) ?></span></summary>
      <a href="<?= e(url('san-pham.php')) ?>" class="<?= $activeGroup === '' ? 'active' : '' ?>"><?= e(tr('Tất cả sản phẩm', 'All products')) ?><small><?= count($PRODUCTS) ?></small></a>
      <?php foreach ($groups as $gid => $g): ?>
        <details class="filter-group"<?= $activeGroup === $gid ? ' open' : '' ?>>
          <summary><?= e($g['name']) ?><small><?= $count($gid) ?></small></summary>
          <a href="<?= e(url('san-pham.php?hang=' . $gid)) ?>" class="<?= $activeGroup === $gid && !$active ? 'active' : '' ?>"><?= e(tr('Tất cả ', 'All ') . $g['name']) ?></a>
          <?php foreach (group_cats($gid) as $slug => $cat): ?>
            <a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>" class="<?= $active === $slug ? 'active' : '' ?>"><?= icon($cat['icon'], 'icon sm') ?><?= e($cat['name']) ?><small><?= count($cat['products']) ?></small></a>
          <?php endforeach; ?>
        </details>
      <?php endforeach; ?>
      <div class="filter-help">
        <p><?= e(tr('Không tìm thấy sản phẩm cần mua?', "Can't find what you need?")) ?></p>
        <a class="btn btn-accent btn-sm" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Gửi yêu cầu', 'Send a request')) ?></a>
      </div>
      </details>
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
                <?php foreach ($cat['products'] as $p) { product_card($p); } ?>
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
