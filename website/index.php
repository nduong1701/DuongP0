<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = tr('R&Y VINA – Robot Dobot, FAIRINO, thị giác máy SmartMore & dụng cụ gia công', 'R&Y VINA – Dobot & FAIRINO Robots, SmartMore Vision & Machining Tools');
$current = 'index.php';
$brands = array_filter($CATALOG['groups'], fn($g) => $g['brand']);
// Sản phẩm trên banner: mã sản phẩm => ảnh tách nền trong assets/img/banner/ (kèm cỡ ảnh)
$showcase = array_filter([
    'dobot-cr20a'      => ['dobot-cr20a.webp', 556, 760],
    'fairino-fr5'      => ['fairino-fr5.webp', 473, 760],
    'smartmore-vn4000' => ['smartmore-vn4000.webp', 562, 680],
], fn($slug) => isset($PRODUCTS[$slug]), ARRAY_FILTER_USE_KEY);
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
    <div class="showcase">
      <div class="showcase-stage">
        <?php foreach (array_keys($showcase) as $i => $slug): $sp = $PRODUCTS[$slug]; [$im, $w, $h] = $showcase[$slug]; ?>
          <a class="showcase-item<?= $i ? '' : ' is-active' ?>" href="<?= e(product_url($sp)) ?>">
            <span class="showcase-name" aria-hidden="true"><?= e(short_name($sp['name'])) ?></span>
            <img src="<?= e(asset('assets/img/banner/' . $im)) ?>" width="<?= $w ?>" height="<?= $h ?>" alt="<?= e($sp['name']) ?>"<?= $i ? ' loading="lazy"' : ' fetchpriority="high"' ?>>
            <span class="showcase-specs">
              <?php foreach (array_slice($sp['specs'], 0, 3, true) as $k => $v): ?><span><strong><?= e(preg_replace('/\s*\(.*$/', '', $v)) ?></strong><?= e($k) ?></span><?php endforeach; ?>
            </span>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="showcase-tabs" role="group" aria-label="<?= e(tr('Chọn sản phẩm', 'Choose a product')) ?>" hidden>
        <?php foreach (array_keys($showcase) as $i => $slug): ?>
          <button type="button" class="<?= $i ? '' : 'is-active' ?>" aria-pressed="<?= $i ? 'false' : 'true' ?>"><?= e($PRODUCTS[$slug]['name']) ?></button>
        <?php endforeach; ?>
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
    <div class="head-row">
      <div>
        <h2><?= e(tr('Robot & thị giác máy', 'Robots & Machine Vision')) ?></h2>
        <p class="muted"><?= e(tr('Ba hãng chủ lực của R&Y VINA: robot Dobot, robot FAIRINO và thiết bị thị giác SmartMore.',
                    'Our three main brands: Dobot robots, FAIRINO robots and SmartMore vision devices.')) ?></p>
      </div>
      <a class="more" href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Tất cả ', 'All ') . count($PRODUCTS) . tr(' sản phẩm', ' products')) ?> <?= icon('arrow', 'icon sm') ?></a>
    </div>
    <div class="brand-grid">
      <?php foreach ($brands as $gid => $g): ?>
        <article class="brand-card">
          <a class="brand-photo" href="<?= e(url('san-pham.php?hang=' . $gid)) ?>" aria-label="<?= e($g['title']) ?>"><img src="<?= e(asset('assets/img/products/' . $g['image'])) ?>" width="480" height="360" loading="lazy" alt=""></a>
          <div class="brand-body">
            <h3><?= e($g['title']) ?></h3>
            <p><?= e($g['intro']) ?></p>
            <ul>
              <?php foreach (group_cats($gid) as $slug => $cat): ?>
                <li><a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>"><?= icon($cat['icon'], 'icon sm') ?><?= e($cat['name']) ?><small><?= count($cat['products']) ?></small></a></li>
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
    <div class="head-row">
      <div>
        <h2><?= e(tr('Bạn cần làm công đoạn nào?', 'Which process do you need?')) ?></h2>
        <p class="muted"><?= e(tr('Chọn ứng dụng để xem thiết bị phù hợp, hoặc chọn robot theo tải trọng và tầm với.',
                    'Choose an application to see suitable equipment, or pick a robot by payload and reach.')) ?></p>
      </div>
      <a class="more" href="<?= e(url('ung-dung.php#chon-robot')) ?>"><?= e(tr('Chọn robot theo tải trọng', 'Pick a robot by payload')) ?> <?= icon('arrow', 'icon sm') ?></a>
    </div>
    <div class="app-grid">
      <?php foreach ($USES as $id => $u): ?>
        <a class="app-tile" href="<?= e(url('ung-dung.php#' . $id)) ?>"><?= icon($u['icon']) ?><strong><?= e($u['name']) ?></strong><span><?= e($u['text']) ?></span></a>
      <?php endforeach; ?>
      <a class="app-tile is-other" href="<?= e(quote_url(tr('Ứng dụng khác', 'Other application'))) ?>"><?= icon('chat') ?><strong><?= e(tr('Công đoạn khác?', 'Another process?')) ?></strong><span><?= e(tr('Mô tả ngắn hoặc gửi ảnh, chúng tôi sẽ gợi ý thiết bị phù hợp.', 'Send a short description or a photo and we will suggest suitable equipment.')) ?></span></a>
    </div>
    <div class="industries">
      <strong><?= e(tr('Ngành phục vụ', 'Industries we serve')) ?></strong>
      <div class="chips">
        <?php foreach ($CATALOG['industries'] as $ind): ?><span class="chip"><?= e($ind) ?></span><?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="head-row">
      <div>
        <h2><?= e(tr('Dụng cụ gia công', 'Machining Tools')) ?></h2>
        <p class="muted"><?= e(tr('Dụng cụ cho tiện, phay, khoan, taro và kiểm tra chất lượng trên máy CNC và máy vạn năng.',
                    'Tools for turning, milling, drilling, tapping and inspection on CNC and conventional machines.')) ?></p>
      </div>
      <a class="more" href="<?= e(url('san-pham.php?hang=dung-cu')) ?>"><?= e(tr('Tất cả dụng cụ', 'All tools')) ?> <?= icon('arrow', 'icon sm') ?></a>
    </div>
    <div class="app-grid app-grid-3">
      <?php foreach (group_cats('dung-cu') as $slug => $cat): ?>
        <a class="app-tile" href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>"><?= icon($cat['icon']) ?><strong><?= e($cat['name']) ?></strong><span><?= e($cat['intro']) ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container split split-home">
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

<?php cta(tr('Cần báo giá robot, camera hoặc dụng cụ?', 'Need a quote for robots, cameras or tools?'),
          tr('Gửi mã sản phẩm, bản vẽ hoặc mô tả công đoạn cần làm – kỹ sư của chúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.',
             'Send us part numbers, drawings or a description of the process – our engineers will reply within 24 business hours.'),
          tr('Gửi yêu cầu ngay', 'Send a Request'), quote_url()); ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
