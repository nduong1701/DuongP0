<?php
require __DIR__ . '/includes/bootstrap.php';
$cats = $CATALOG['categories'];
$active = is_string($_GET['danh-muc'] ?? null) ? $_GET['danh-muc'] : '';
if (!isset($cats[$active])) {
    $active = '';
}
$pageTitle = ($active ? $cats[$active]['name'] . ' – ' : tr('Sản phẩm – ', 'Products – ')) . 'R&Y VINA';
$current = 'san-pham.php';
require __DIR__ . '/includes/header.php';
$show = $active ? [$active => $cats[$active]] : $cats;
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <a href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Sản phẩm', 'Products')) ?></a><?php if ($active): ?> / <span><?= e($cats[$active]['name']) ?></span><?php endif; ?></nav>
    <h1><?= $active ? e($cats[$active]['name']) : e(tr('Sản phẩm', 'Products')) ?></h1>
    <p><?= $active ? e($cats[$active]['intro']) : e(tr('Dụng cụ cắt gọt, đồ gá và dụng cụ đo cho ngành gia công cơ khí.', 'Cutting tools, workholding and measuring tools for the metalworking industry.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container product-layout">
    <aside class="filter">
      <h3><?= e(tr('Danh mục', 'Categories')) ?></h3>
      <a href="<?= e(url('san-pham.php')) ?>" class="<?= $active === '' ? 'active' : '' ?>"><?= e(tr('Tất cả sản phẩm', 'All products')) ?></a>
      <?php foreach ($cats as $slug => $cat): ?>
        <a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>" class="<?= $active === $slug ? 'active' : '' ?>"><?= icon($cat['icon'], 'icon sm') ?><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
      <div class="filter-help">
        <p><?= e(tr('Không tìm thấy mã dao cần mua?', "Can't find the tool you need?")) ?></p>
        <a class="btn btn-accent btn-sm" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Gửi yêu cầu', 'Send a request')) ?></a>
      </div>
    </aside>

    <div>
      <div class="search-box">
        <input type="search" id="product-search" placeholder="<?= e(tr('Tìm sản phẩm theo tên hoặc thông số…', 'Search products by name or specification…')) ?>" aria-label="<?= e(tr('Tìm sản phẩm', 'Search products')) ?>">
      </div>
      <?php foreach ($show as $slug => $cat): ?>
        <div class="product-group" id="<?= e($slug) ?>">
          <?php if (!$active): ?><h2 class="group-title"><?= icon($cat['icon'], 'icon') ?><?= e($cat['name']) ?></h2><?php endif; ?>
          <div class="product-grid">
            <?php foreach ($cat['products'] as $p): ?>
              <article class="product-card" data-search="<?= e(mb_strtolower($p['name'] . ' ' . $p['desc'] . ' ' . implode(' ', $p['specs']))) ?>">
                <div class="product-thumb"><?= icon($cat['icon']) ?></div>
                <div class="product-body">
                  <span class="tag"><?= e($cat['name']) ?></span>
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
      <p class="no-result" hidden><?= tr('Không có sản phẩm phù hợp. Hãy', 'No matching products. Please') ?> <a href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('gửi yêu cầu', 'send us a request')) ?></a> <?= e(tr('để được tư vấn.', 'and we will help.')) ?></p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
