<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'R&Y VINA – Dụng cụ cắt gọt & giải pháp gia công cơ khí';
$current = 'index.php';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-grid-bg" aria-hidden="true"></div>
  <div class="container hero-inner">
    <div class="hero-copy">
      <span class="eyebrow">Nhập khẩu &amp; phân phối từ <?= e((string)$C['founded_year']) ?></span>
      <h1>Dụng cụ cắt gọt chính xác<br><span class="accent">cho nhà máy hiện đại</span></h1>
      <p class="lead"><?= e($C['name_vi']) ?> cung cấp dao phay, mũi khoan, mũi taro, dao tiện, đầu kẹp và dụng cụ đo – cùng tư vấn kỹ thuật giúp tối ưu năng suất gia công.</p>
      <div class="hero-actions">
        <a class="btn btn-accent" href="lien-he.php#bao-gia">Yêu cầu báo giá <?= icon('arrow', 'icon sm') ?></a>
        <a class="btn btn-ghost" href="san-pham.php">Xem sản phẩm</a>
      </div>
      <ul class="hero-points">
        <li><?= icon('check', 'icon sm') ?>Hàng nhập khẩu, chứng từ đầy đủ</li>
        <li><?= icon('check', 'icon sm') ?>Tư vấn chọn dao theo vật liệu</li>
        <li><?= icon('check', 'icon sm') ?>Hoá đơn VAT</li>
      </ul>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="tool-ring">
        <?php foreach (['endmill', 'drill', 'tap', 'insert', 'holder', 'caliper'] as $i => $ic): ?>
          <span class="tool-node n<?= $i ?>"><?= icon($ic) ?></span>
        <?php endforeach; ?>
        <span class="tool-core">R<span>&amp;</span>Y</span>
      </div>
    </div>
  </div>
</section>

<section class="stats">
  <div class="container stats-grid">
    <div class="stat"><strong><?= years_in_business() ?>+</strong><span>năm hoạt động</span></div>
    <div class="stat"><strong><?= count($CATALOG['categories']) ?></strong><span>nhóm sản phẩm chính</span></div>
    <div class="stat"><strong>100%</strong><span>hàng có chứng từ nhập khẩu</span></div>
    <div class="stat"><strong>24h</strong><span>phản hồi báo giá</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Sản phẩm</span>
      <h2>Danh mục sản phẩm</h2>
      <p>Đầy đủ dụng cụ cho tiện, phay, khoan, taro và kiểm tra chất lượng trên máy CNC và máy vạn năng.</p>
    </div>
    <div class="card-grid">
      <?php foreach ($CATALOG['categories'] as $slug => $cat): ?>
        <a class="cat-card" href="san-pham.php?danh-muc=<?= e($slug) ?>">
          <span class="cat-icon"><?= icon($cat['icon']) ?></span>
          <h3><?= e($cat['name']) ?></h3>
          <p><?= e($cat['intro']) ?></p>
          <span class="more">Xem chi tiết <?= icon('arrow', 'icon sm') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container split">
    <div>
      <span class="eyebrow">Về chúng tôi</span>
      <h2>Đối tác cung ứng tin cậy cho xưởng gia công</h2>
      <p><?= e($C['name_vi']) ?> (<?= e($C['name_en']) ?>) được thành lập ngày <?= e($C['founded']) ?> tại Hà Nội, là doanh nghiệp có vốn đầu tư nước ngoài hoạt động trong lĩnh vực thương mại – nhập khẩu và phân phối dụng cụ cắt gọt kim loại, đồ gá và vật tư công nghiệp.</p>
      <p>Chúng tôi đồng hành cùng các nhà máy cơ khí, linh kiện và khuôn mẫu: từ chọn đúng dụng cụ, tối ưu chế độ cắt đến cung ứng ổn định, đúng tiến độ.</p>
      <a class="btn btn-primary" href="gioi-thieu.php">Tìm hiểu thêm <?= icon('arrow', 'icon sm') ?></a>
    </div>
    <div class="feature-list">
      <?php foreach ($CATALOG['services'] as $s): ?>
        <div class="feature">
          <span class="feature-icon"><?= icon($s['icon']) ?></span>
          <div><h3><?= e($s['title']) ?></h3><p><?= e($s['text']) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Lĩnh vực phục vụ</span>
      <h2>Ngành công nghiệp chúng tôi phục vụ</h2>
    </div>
    <div class="chips">
      <?php foreach ($CATALOG['industries'] as $ind): ?><span class="chip"><?= e($ind) ?></span><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container cta-inner">
    <div>
      <h2>Cần báo giá dụng cụ cắt gọt?</h2>
      <p>Gửi mã dao, bản vẽ hoặc mô tả chi tiết gia công – kỹ sư của chúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.</p>
    </div>
    <a class="btn btn-accent btn-lg" href="lien-he.php#bao-gia">Gửi yêu cầu ngay <?= icon('arrow', 'icon sm') ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
