<?php
require __DIR__ . '/includes/bootstrap.php';
$cats = $CATALOG['categories'];
$active = $_GET['danh-muc'] ?? '';
if (!isset($cats[$active])) {
    $active = '';
}
$pageTitle = ($active ? $cats[$active]['name'] . ' – ' : 'Sản phẩm – ') . 'R&Y VINA';
$current = 'san-pham.php';
require __DIR__ . '/includes/header.php';
$show = $active ? [$active => $cats[$active]] : $cats;
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="index.php">Trang chủ</a> / <a href="san-pham.php">Sản phẩm</a><?php if ($active): ?> / <span><?= e($cats[$active]['name']) ?></span><?php endif; ?></nav>
    <h1><?= $active ? e($cats[$active]['name']) : 'Sản phẩm' ?></h1>
    <p><?= $active ? e($cats[$active]['intro']) : 'Dụng cụ cắt gọt, đồ gá và dụng cụ đo cho ngành gia công cơ khí.' ?></p>
  </div>
</section>

<section class="section">
  <div class="container product-layout">
    <aside class="filter">
      <h3>Danh mục</h3>
      <a href="san-pham.php" class="<?= $active === '' ? 'active' : '' ?>">Tất cả sản phẩm</a>
      <?php foreach ($cats as $slug => $cat): ?>
        <a href="san-pham.php?danh-muc=<?= e($slug) ?>" class="<?= $active === $slug ? 'active' : '' ?>"><?= icon($cat['icon'], 'icon sm') ?><?= e($cat['name']) ?></a>
      <?php endforeach; ?>
      <div class="filter-help">
        <p>Không tìm thấy mã dao cần mua?</p>
        <a class="btn btn-accent btn-sm" href="lien-he.php#bao-gia">Gửi yêu cầu</a>
      </div>
    </aside>

    <div>
      <div class="search-box">
        <input type="search" id="product-search" placeholder="Tìm sản phẩm theo tên hoặc thông số…" aria-label="Tìm sản phẩm">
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
                  <a class="btn btn-primary btn-sm btn-block" href="lien-he.php?san-pham=<?= urlencode($p['name']) ?>#bao-gia">Yêu cầu báo giá</a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <p class="no-result" hidden>Không có sản phẩm phù hợp. Hãy <a href="lien-he.php#bao-gia">gửi yêu cầu</a> để được tư vấn.</p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
