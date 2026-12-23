<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = tr('Dịch vụ – R&Y VINA', 'Services – R&Y VINA');
$current = 'dich-vu.php';
require __DIR__ . '/includes/header.php';
$steps = LANG === 'en' ? [
    ['Request', 'Send us tool part numbers, part drawings or a description of the operation.'],
    ['Technical review', 'Our engineers assess the material, machine, fixturing and productivity goals.'],
    ['Proposal & quote', 'Tool and cutting data recommendations with a quote within 24 business hours.'],
    ['Trial run', 'On-site trial support, measuring tool life and surface finish.'],
    ['Ongoing supply', 'Deliveries matched to your production plan with safety stock maintained.'],
] : [
    ['Tiếp nhận yêu cầu', 'Khách hàng gửi mã dao, bản vẽ chi tiết hoặc mô tả nguyên công.'],
    ['Phân tích kỹ thuật', 'Kỹ sư đánh giá vật liệu, máy, đồ gá và mục tiêu năng suất.'],
    ['Đề xuất & báo giá', 'Đề xuất dụng cụ, chế độ cắt kèm báo giá trong 24 giờ làm việc.'],
    ['Chạy thử', 'Hỗ trợ chạy thử tại xưởng, đo tuổi thọ dao và chất lượng bề mặt.'],
    ['Cung ứng định kỳ', 'Giao hàng theo kế hoạch sản xuất, duy trì tồn kho an toàn.'],
];
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <span><?= e(tr('Dịch vụ', 'Services')) ?></span></nav>
    <h1><?= e(tr('Dịch vụ & giải pháp', 'Services & Solutions')) ?></h1>
    <p><?= e(tr('Không chỉ bán dụng cụ – chúng tôi giúp bạn gia công hiệu quả hơn.', "We don't just sell tools – we help you machine more efficiently.")) ?></p>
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
      <span class="eyebrow"><?= e(tr('Quy trình', 'Process')) ?></span>
      <h2><?= e(tr('Quy trình làm việc', 'How We Work')) ?></h2>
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
    <div><h2><?= e(tr('Bắt đầu với một yêu cầu', 'Start with a request')) ?></h2><p><?= e(tr('Mô tả bài toán gia công của bạn, chúng tôi sẽ đề xuất giải pháp phù hợp.', "Describe your machining challenge and we'll propose the right solution.")) ?></p></div>
    <a class="btn btn-accent btn-lg" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Gửi yêu cầu', 'Send a Request')) ?> <?= icon('arrow', 'icon sm') ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
