<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = tr('R&Y VINA – Dụng cụ cắt gọt & giải pháp gia công cơ khí', 'R&Y VINA – Cutting Tools & Machining Solutions in Vietnam');
$current = 'index.php';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-grid-bg" aria-hidden="true"></div>
  <div class="container hero-inner">
    <div class="hero-copy">
      <span class="eyebrow"><?= e(tr('Nhập khẩu & phân phối từ ', 'Importing & distributing since ')) . e((string)$C['founded_year']) ?></span>
      <h1><?= tr('Dụng cụ cắt gọt chính xác<br><span class="accent">cho nhà máy hiện đại</span>', 'Precision cutting tools<br><span class="accent">for modern factories</span>') ?></h1>
      <p class="lead"><?= e(tr(
          $C['name_vi'] . ' cung cấp dao phay, mũi khoan, mũi taro, dao tiện, đầu kẹp và dụng cụ đo – cùng tư vấn kỹ thuật giúp tối ưu năng suất gia công.',
          $C['name_en'] . ' supplies end mills, drills, taps, turning tools, tool holders and measuring tools – backed by technical support to maximize your machining productivity.'
      )) ?></p>
      <div class="hero-actions">
        <a class="btn btn-accent" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Yêu cầu báo giá', 'Request a Quote')) ?> <?= icon('arrow', 'icon sm') ?></a>
        <a class="btn btn-ghost" href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Xem sản phẩm', 'View Products')) ?></a>
      </div>
      <ul class="hero-points">
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Hàng nhập khẩu, chứng từ đầy đủ', 'Imported goods, full documentation')) ?></li>
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Tư vấn chọn dao theo vật liệu', 'Tool selection by material')) ?></li>
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Hoá đơn VAT', 'VAT invoices')) ?></li>
      </ul>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="tool-ring">
        <?php foreach (['endmill', 'drill', 'tap', 'insert', 'holder', 'caliper'] as $i => $ic): ?>
          <span class="tool-node n<?= $i ?>"><?= icon($ic) ?></span>
        <?php endforeach; ?>
        <span class="tool-core"><img src="<?= e(asset('assets/img/logo-mark.png')) ?>" alt=""></span>
      </div>
    </div>
  </div>
</section>

<section class="stats">
  <div class="container stats-grid">
    <div class="stat"><strong><?= years_in_business() ?>+</strong><span><?= e(tr('năm hoạt động', 'years in business')) ?></span></div>
    <div class="stat"><strong><?= count($CATALOG['categories']) ?></strong><span><?= e(tr('nhóm sản phẩm chính', 'main product groups')) ?></span></div>
    <div class="stat"><strong>100%</strong><span><?= e(tr('hàng có chứng từ nhập khẩu', 'documented imports')) ?></span></div>
    <div class="stat"><strong>24h</strong><span><?= e(tr('phản hồi báo giá', 'quote response')) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?= e(tr('Sản phẩm', 'Products')) ?></span>
      <h2><?= e(tr('Danh mục sản phẩm', 'Product Categories')) ?></h2>
      <p><?= e(tr('Đầy đủ dụng cụ cho tiện, phay, khoan, taro và kiểm tra chất lượng trên máy CNC và máy vạn năng.',
                  'A complete range of tools for turning, milling, drilling, tapping and inspection on CNC and conventional machines.')) ?></p>
    </div>
    <div class="card-grid">
      <?php foreach ($CATALOG['categories'] as $slug => $cat): ?>
        <a class="cat-card" href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>">
          <span class="cat-icon"><?= icon($cat['icon']) ?></span>
          <h3><?= e($cat['name']) ?></h3>
          <p><?= e($cat['intro']) ?></p>
          <span class="more"><?= e(tr('Xem chi tiết', 'Learn more')) ?> <?= icon('arrow', 'icon sm') ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container split">
    <div>
      <span class="eyebrow"><?= e(tr('Về chúng tôi', 'About us')) ?></span>
      <h2><?= e(tr('Đối tác cung ứng tin cậy cho xưởng gia công', 'A trusted supply partner for machine shops')) ?></h2>
      <p><?= e(tr(
          $C['name_vi'] . ' (' . $C['name_en'] . ') được thành lập ngày ' . $C['founded'] . ' tại Hà Nội, là doanh nghiệp có vốn đầu tư nước ngoài hoạt động trong lĩnh vực thương mại – nhập khẩu và phân phối dụng cụ cắt gọt kim loại, đồ gá và vật tư công nghiệp.',
          $C['name_en'] . ' was established on ' . $C['founded'] . ' in Hanoi. As a foreign-invested company, we import and distribute metal cutting tools, workholding and industrial supplies.'
      )) ?></p>
      <p><?= e(tr('Chúng tôi đồng hành cùng các nhà máy cơ khí, linh kiện và khuôn mẫu: từ chọn đúng dụng cụ, tối ưu chế độ cắt đến cung ứng ổn định, đúng tiến độ.',
                  'We work alongside machining, component and mold-making plants – from choosing the right tool and optimizing cutting data to reliable, on-time supply.')) ?></p>
      <a class="btn btn-primary" href="<?= e(url('gioi-thieu.php')) ?>"><?= e(tr('Tìm hiểu thêm', 'Learn more')) ?> <?= icon('arrow', 'icon sm') ?></a>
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
      <span class="eyebrow"><?= e(tr('Lĩnh vực phục vụ', 'Industries')) ?></span>
      <h2><?= e(tr('Ngành công nghiệp chúng tôi phục vụ', 'Industries We Serve')) ?></h2>
    </div>
    <div class="chips">
      <?php foreach ($CATALOG['industries'] as $ind): ?><span class="chip"><?= e($ind) ?></span><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container cta-inner">
    <div>
      <h2><?= e(tr('Cần báo giá dụng cụ cắt gọt?', 'Need a quote for cutting tools?')) ?></h2>
      <p><?= e(tr('Gửi mã dao, bản vẽ hoặc mô tả chi tiết gia công – kỹ sư của chúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.',
                  'Send us tool part numbers, drawings or a description of your job – our engineers will reply within 24 business hours.')) ?></p>
    </div>
    <a class="btn btn-accent btn-lg" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Gửi yêu cầu ngay', 'Send a Request')) ?> <?= icon('arrow', 'icon sm') ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
