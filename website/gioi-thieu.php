<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Giới thiệu – ' . $C['name_vi'];
$current = 'gioi-thieu.php';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="index.php">Trang chủ</a> / <span>Giới thiệu</span></nav>
    <h1>Giới thiệu công ty</h1>
    <p><?= e($C['name_vi']) ?> – <?= e($C['name_en']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container split">
    <div>
      <span class="eyebrow">Câu chuyện của chúng tôi</span>
      <h2>Cung ứng dụng cụ – đồng hành cùng sản xuất</h2>
      <p><?= e($C['name_vi']) ?> được thành lập ngày <?= e($C['founded']) ?>, trụ sở tại Hà Nội. Là doanh nghiệp có vốn đầu tư nước ngoài, công ty hoạt động trong lĩnh vực thương mại tổng hợp với trọng tâm là nhập khẩu và phân phối dụng cụ cắt gọt kim loại, đồ gá và vật tư phục vụ ngành gia công cơ khí.</p>
      <p>Chúng tôi hiểu rằng mỗi phút dừng máy đều là chi phí. Vì vậy, R&amp;Y VINA tập trung vào ba giá trị: <strong>đúng sản phẩm</strong>, <strong>đúng tiến độ</strong> và <strong>hỗ trợ kỹ thuật tận nơi</strong>.</p>
    </div>
    <div class="info-card">
      <h3>Thông tin doanh nghiệp</h3>
      <dl class="info-table">
        <dt>Tên công ty</dt><dd><?= e($C['name_vi']) ?></dd>
        <dt>Tên quốc tế</dt><dd><?= e($C['name_en']) ?></dd>
        <dt>Mã số thuế</dt><dd><?= e($C['tax_code']) ?></dd>
        <dt>Ngày thành lập</dt><dd><?= e($C['founded']) ?></dd>
        <dt>Người đại diện</dt><dd><?= e($C['representative']) ?></dd>
        <dt>Loại hình</dt><dd>Công ty TNHH có vốn đầu tư nước ngoài</dd>
        <dt>Trụ sở</dt><dd><?= e($C['address']) ?></dd>
      </dl>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="value-grid">
      <div class="value"><span class="feature-icon"><?= icon('globe') ?></span><h3>Tầm nhìn</h3><p>Trở thành nhà cung cấp dụng cụ cắt gọt và giải pháp gia công được các nhà máy tại miền Bắc Việt Nam tin chọn.</p></div>
      <div class="value"><span class="feature-icon"><?= icon('gear') ?></span><h3>Sứ mệnh</h3><p>Giúp khách hàng nâng cao năng suất, giảm chi phí dụng cụ thông qua sản phẩm chất lượng và tư vấn kỹ thuật chuyên sâu.</p></div>
      <div class="value"><span class="feature-icon"><?= icon('shield') ?></span><h3>Giá trị cốt lõi</h3><p>Chính trực – Chuyên nghiệp – Tận tâm – Cam kết lâu dài với khách hàng và đối tác.</p></div>
    </div>
  </div>
</section>

<section class="cta">
  <div class="container cta-inner">
    <div><h2>Hợp tác cùng R&amp;Y VINA</h2><p>Liên hệ để nhận catalogue và bảng giá mới nhất.</p></div>
    <a class="btn btn-accent btn-lg" href="lien-he.php">Liên hệ ngay <?= icon('arrow', 'icon sm') ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
