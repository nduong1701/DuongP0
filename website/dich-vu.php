<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Dịch vụ – R&Y VINA';
$current = 'dich-vu.php';
require __DIR__ . '/includes/header.php';
$steps = [
    ['Tiếp nhận yêu cầu', 'Khách hàng gửi mã dao, bản vẽ chi tiết hoặc mô tả nguyên công.'],
    ['Phân tích kỹ thuật', 'Kỹ sư đánh giá vật liệu, máy, đồ gá và mục tiêu năng suất.'],
    ['Đề xuất & báo giá', 'Đề xuất dụng cụ, chế độ cắt kèm báo giá trong 24 giờ làm việc.'],
    ['Chạy thử', 'Hỗ trợ chạy thử tại xưởng, đo tuổi thọ dao và chất lượng bề mặt.'],
    ['Cung ứng định kỳ', 'Giao hàng theo kế hoạch sản xuất, duy trì tồn kho an toàn.'],
];
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="index.php">Trang chủ</a> / <span>Dịch vụ</span></nav>
    <h1>Dịch vụ &amp; giải pháp</h1>
    <p>Không chỉ bán dụng cụ – chúng tôi giúp bạn gia công hiệu quả hơn.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card-grid card-grid-2">
      <?php foreach ($CATALOG['services'] as $s): ?>
        <div class="service-card">
          <span class="feature-icon lg"><?= icon($s['icon']) ?></span>
          <h3><?= e($s['title']) ?></h3>
          <p><?= e($s['text']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Quy trình</span>
      <h2>Quy trình làm việc</h2>
    </div>
    <ol class="steps">
      <?php foreach ($steps as $i => [$t, $d]): ?>
        <li><span class="step-no"><?= $i + 1 ?></span><h3><?= e($t) ?></h3><p><?= e($d) ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="cta">
  <div class="container cta-inner">
    <div><h2>Bắt đầu với một yêu cầu</h2><p>Mô tả bài toán gia công của bạn, chúng tôi sẽ đề xuất giải pháp phù hợp.</p></div>
    <a class="btn btn-accent btn-lg" href="lien-he.php#bao-gia">Gửi yêu cầu <?= icon('arrow', 'icon sm') ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
