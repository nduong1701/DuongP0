<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = tr('R&Y VINA – Robot Dobot, FAIRINO, thị giác máy SmartMore & dụng cụ gia công', 'R&Y VINA – Dobot & FAIRINO Robots, SmartMore Vision & Machining Tools');
$current = 'index.php';
$brands = array_filter($CATALOG['groups'], fn($g) => $g['brand']);
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-grid-bg" aria-hidden="true"></div>
  <div class="container hero-inner">
    <div class="hero-copy">
      <span class="eyebrow"><?= e(tr('Nhập khẩu & phân phối từ ', 'Importing & distributing since ')) . e((string)$C['founded_year']) ?></span>
      <h1><?= tr('Robot & thị giác máy<br><span class="accent">cho nhà máy hiện đại</span>', 'Robots & machine vision<br><span class="accent">for modern factories</span>') ?></h1>
      <p class="lead"><?= e(tr(
          $C['name_vi'] . ' cung cấp robot Dobot và FAIRINO, camera thông minh và máy đọc mã SmartMore, cùng dụng cụ gia công cơ khí và tư vấn kỹ thuật.',
          $C['name_en'] . ' supplies Dobot and FAIRINO robots, SmartMore smart cameras and code readers, plus machining tools – backed by technical support.'
      )) ?></p>
      <div class="hero-actions">
        <a class="btn btn-accent" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Yêu cầu báo giá', 'Request a Quote')) ?> <?= icon('arrow', 'icon sm') ?></a>
        <a class="btn btn-ghost" href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Xem sản phẩm', 'View Products')) ?></a>
      </div>
      <ul class="hero-points">
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Hàng nhập khẩu, chứng từ đầy đủ', 'Imported goods, full documentation')) ?></li>
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Tư vấn chọn robot, camera, dao cụ', 'Help choosing robots, cameras and tools')) ?></li>
        <li><?= icon('check', 'icon sm') ?><?= e(tr('Hoá đơn VAT', 'VAT invoices')) ?></li>
      </ul>
    </div>
    <div class="hero-visual" aria-hidden="true">
      <div class="tool-ring">
        <?php foreach (['dobot-cr10a', 'smartmore-vn4000', 'fairino-fr5', 'dobot-mg400', 'smartmore-vs800p', 'fairino-fr20'] as $i => $im): ?>
          <span class="tool-node n<?= $i ?>"><img src="<?= e(asset('assets/img/products/' . $im . '.webp')) ?>" width="480" height="360" alt=""></span>
        <?php endforeach; ?>
        <span class="tool-core"><img src="<?= e(asset('assets/img/logo-mark.png')) ?>" alt=""></span>
      </div>
    </div>
  </div>
</section>

<section class="stats">
  <div class="container stats-grid">
    <div class="stat"><strong><?= years_in_business() ?>+</strong><span><?= e(tr('năm hoạt động', 'years in business')) ?></span></div>
    <div class="stat"><strong><?= count($brands) ?></strong><span><?= e(tr('hãng sản phẩm chủ lực', 'main product brands')) ?></span></div>
    <div class="stat"><strong>100%</strong><span><?= e(tr('hàng có chứng từ nhập khẩu', 'documented imports')) ?></span></div>
    <div class="stat"><strong>24h</strong><span><?= e(tr('phản hồi báo giá', 'quote response')) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?= e(tr('Sản phẩm', 'Products')) ?></span>
      <h2><?= e(tr('Robot & thị giác máy', 'Robots & Machine Vision')) ?></h2>
      <p><?= e(tr('Ba hãng chủ lực của R&Y VINA: robot Dobot, robot FAIRINO và thiết bị thị giác SmartMore.',
                  'Our three main brands: Dobot robots, FAIRINO robots and SmartMore vision devices.')) ?></p>
    </div>
    <div class="card-grid">
      <?php foreach ($brands as $gid => $g): ?>
        <article class="brand-card">
          <a class="brand-photo" href="<?= e(url('san-pham.php?hang=' . $gid)) ?>" aria-label="<?= e($g['title']) ?>"><img src="<?= e(asset('assets/img/products/' . $g['image'])) ?>" width="480" height="360" loading="lazy" alt=""></a>
          <div class="brand-body">
            <h3><?= e($g['title']) ?></h3>
            <p><?= e($g['intro']) ?></p>
            <ul>
              <?php foreach (group_cats($gid) as $slug => $cat): ?>
                <li><a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>"><?= icon($cat['icon'], 'icon sm') ?><?= e($cat['name']) ?></a></li>
              <?php endforeach; ?>
            </ul>
            <a class="more" href="<?= e(url('san-pham.php?hang=' . $gid)) ?>"><?= e(tr('Xem tất cả', 'View all')) ?> <?= icon('arrow', 'icon sm') ?></a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <h2><?= e(tr('Dụng cụ gia công', 'Machining Tools')) ?></h2>
      <p><?= e(tr('Dụng cụ cho tiện, phay, khoan, taro và kiểm tra chất lượng trên máy CNC và máy vạn năng.',
                  'Tools for turning, milling, drilling, tapping and inspection on CNC and conventional machines.')) ?></p>
    </div>
    <div class="card-grid">
      <?php foreach (group_cats('dung-cu') as $slug => $cat): ?>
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

<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow"><?= e(tr('Về chúng tôi', 'About us')) ?></span>
      <h2><?= e(tr('Đối tác cung ứng cho nhà máy và xưởng gia công', 'A supply partner for factories and machine shops')) ?></h2>
      <p><?= e(tr(
          $C['name_vi'] . ' (' . $C['name_en'] . ') được thành lập ngày ' . $C['founded'] . ' tại Hà Nội, là doanh nghiệp có vốn đầu tư nước ngoài hoạt động trong lĩnh vực thương mại – nhập khẩu và phân phối robot, thiết bị thị giác máy, dụng cụ cắt gọt kim loại và đồ gá.',
          $C['name_en'] . ' was established on ' . $C['founded'] . ' in Hanoi. As a foreign-invested company, we import and distribute robots, machine vision, metal cutting tools and workholding.'
      )) ?></p>
      <p><?= e(tr('Chúng tôi đồng hành cùng các nhà máy cơ khí, linh kiện và khuôn mẫu: từ chọn đúng robot, camera và dụng cụ đến cung ứng ổn định, đúng tiến độ.',
                  'We work alongside machining, component and mold-making plants – from choosing the right robot, camera and tooling to reliable, on-time supply.')) ?></p>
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

<section class="section section-alt">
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
      <h2><?= e(tr('Cần báo giá robot, camera hoặc dụng cụ?', 'Need a quote for robots, cameras or tools?')) ?></h2>
      <p><?= e(tr('Gửi mã sản phẩm, bản vẽ hoặc mô tả công đoạn cần làm – kỹ sư của chúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.',
                  'Send us part numbers, drawings or a description of the process – our engineers will reply within 24 business hours.')) ?></p>
    </div>
    <a class="btn btn-accent btn-lg" href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Gửi yêu cầu ngay', 'Send a Request')) ?> <?= icon('arrow', 'icon sm') ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
