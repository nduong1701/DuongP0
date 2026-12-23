<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = tr('Giới thiệu – ' . $C['name_vi'], 'About Us – ' . $C['name_en']);
$current = 'gioi-thieu.php';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <span><?= e(tr('Giới thiệu', 'About')) ?></span></nav>
    <h1><?= e(tr('Giới thiệu công ty', 'About Us')) ?></h1>
    <p><?= e(tr($C['name_vi'] . ' – ' . $C['name_en'], $C['name_en'] . ' – ' . $C['name_vi'])) ?></p>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow"><?= e(tr('Câu chuyện của chúng tôi', 'Our story')) ?></span>
      <h2><?= e(tr('Robot, thị giác máy và dụng cụ cho sản xuất', 'Robots, vision and tools for production')) ?></h2>
      <p><?= e(tr(
          $C['name_vi'] . ' được thành lập ngày ' . $C['founded'] . ', trụ sở tại Hà Nội. Là doanh nghiệp có vốn đầu tư nước ngoài, công ty hoạt động trong lĩnh vực thương mại tổng hợp với trọng tâm là robot Dobot và FAIRINO, camera thông minh và máy đọc mã SmartMore, cùng dụng cụ cắt gọt kim loại và đồ gá cho ngành gia công cơ khí.',
          $C['name_en'] . ' was established on ' . $C['founded'] . ' and is headquartered in Hanoi, Vietnam. As a foreign-invested trading company, we focus on Dobot and FAIRINO robots, SmartMore smart cameras and code readers, and metal cutting tools and workholding.'
      )) ?></p>
      <p><?= tr(
          'Chúng tôi hiểu rằng mỗi phút dừng máy đều là chi phí. Vì vậy, R&amp;Y VINA tập trung vào ba giá trị: <strong>đúng sản phẩm</strong>, <strong>đúng tiến độ</strong> và <strong>hỗ trợ kỹ thuật tận nơi</strong>.',
          'We know every minute of machine downtime costs money. That is why R&amp;Y VINA focuses on three things: <strong>the right product</strong>, <strong>on-time delivery</strong> and <strong>on-site technical support</strong>.'
      ) ?></p>
    </div>
    <div class="info-card">
      <h3><?= e(tr('Thông tin doanh nghiệp', 'Company Information')) ?></h3>
      <dl class="info-table">
        <dt><?= e(tr('Tên công ty', 'Company name')) ?></dt><dd><?= e(tr($C['name_vi'], $C['name_en'])) ?></dd>
        <dt><?= e(tr('Tên quốc tế', 'Vietnamese name')) ?></dt><dd><?= e(tr($C['name_en'], $C['name_vi'])) ?></dd>
        <dt><?= e(tr('Mã số thuế', 'Tax code')) ?></dt><dd><?= e($C['tax_code']) ?></dd>
        <dt><?= e(tr('Ngày thành lập', 'Established')) ?></dt><dd><?= e($C['founded']) ?></dd>
        <dt><?= e(tr('Người đại diện', 'Legal representative')) ?></dt><dd><?= e($C['representative']) ?></dd>
        <dt><?= e(tr('Loại hình', 'Company type')) ?></dt><dd><?= e(tr('Công ty TNHH có vốn đầu tư nước ngoài', 'Foreign-invested limited liability company')) ?></dd>
        <dt><?= e(tr('Trụ sở', 'Head office')) ?></dt><dd><?= e($C['address']) ?></dd>
      </dl>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="value-grid">
      <div class="value"><span class="feature-icon"><?= icon('globe') ?></span><h3><?= e(tr('Tầm nhìn', 'Vision')) ?></h3>
        <p><?= e(tr('Trở thành nhà cung cấp robot, thị giác máy và dụng cụ gia công được các nhà máy tại miền Bắc Việt Nam tin chọn.',
                    'To be the robot, machine vision and machining tool supplier of choice for factories in Northern Vietnam.')) ?></p></div>
      <div class="value"><span class="feature-icon"><?= icon('gear') ?></span><h3><?= e(tr('Sứ mệnh', 'Mission')) ?></h3>
        <p><?= e(tr('Giúp khách hàng nâng cao năng suất, giảm chi phí sản xuất thông qua sản phẩm chất lượng và tư vấn kỹ thuật chuyên sâu.',
                    'To help customers raise productivity and lower production costs through quality products and expert technical advice.')) ?></p></div>
      <div class="value"><span class="feature-icon"><?= icon('shield') ?></span><h3><?= e(tr('Giá trị cốt lõi', 'Core Values')) ?></h3>
        <p><?= e(tr('Chính trực – Chuyên nghiệp – Tận tâm – Cam kết lâu dài với khách hàng và đối tác.',
                    'Integrity – Professionalism – Dedication – Long-term commitment to customers and partners.')) ?></p></div>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container cta-inner">
    <div><h2><?= e(tr('Hợp tác cùng R&Y VINA', 'Partner with R&Y VINA')) ?></h2><p><?= e(tr('Liên hệ để nhận catalogue và bảng giá mới nhất.', 'Contact us for our latest catalogue and price list.')) ?></p></div>
    <a class="btn btn-accent btn-lg" href="<?= e(url('lien-he.php')) ?>"><?= e(tr('Liên hệ ngay', 'Contact Us')) ?> <?= icon('arrow', 'icon sm') ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
