</main>
<footer class="site-footer">
  <?php $tools = group_cats('dung-cu'); ?>
  <div class="container footer-grid">
    <div>
      <div class="brand brand-light">
        <img src="<?= e(asset('assets/img/logo.png')) ?>" width="466" height="192" alt="R&amp;Y VINA">
        <small>Industrial Tools<br>&amp; Solutions</small>
      </div>
      <p class="footer-name"><?= e(tr($C['name_vi'], $C['name_en'])) ?></p>
      <p class="footer-about"><?= e(tr('Nhập khẩu và phân phối robot, thiết bị thị giác máy và dụng cụ gia công cơ khí.',
                                        'Importer and distributor of robots, machine vision and machining tools.')) ?></p>
    </div>
    <div>
      <h4><?= e(tr('Robot & thị giác máy', 'Robots & vision')) ?></h4>
      <ul>
        <?php foreach ($CATALOG['groups'] as $gid => $g): if ($g['brand']): ?>
          <li><a href="<?= e(url('san-pham.php?hang=' . $gid)) ?>"><?= e($g['title']) ?></a></li>
        <?php endif; endforeach; ?>
        <li><a href="<?= e(url('ung-dung.php#chon-robot')) ?>"><?= e(tr('Bảng chọn robot', 'Robot picker')) ?></a></li>
        <li><a href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Tất cả sản phẩm', 'All products')) ?></a></li>
      </ul>
    </div>
    <?php if ($tools): ?>
    <div>
      <h4><?= e($CATALOG['groups']['dung-cu']['name']) ?></h4>
      <ul>
        <?php foreach ($tools as $slug => $cat): ?>
          <li><a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>"><?= e($cat['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>
    <div>
      <h4><?= e(tr('Công ty', 'Company')) ?></h4>
      <ul>
        <li><a href="<?= e(url('gioi-thieu.php')) ?>"><?= e(tr('Giới thiệu', 'About us')) ?></a></li>
        <li><a href="<?= e(url('ung-dung.php')) ?>"><?= e(tr('Ứng dụng', 'Applications')) ?></a></li>
        <li><a href="<?= e(url('dich-vu.php')) ?>"><?= e(tr('Dịch vụ', 'Services')) ?></a></li>
        <li><a href="<?= e(url('lien-he.php')) ?>"><?= e(tr('Liên hệ', 'Contact')) ?></a></li>
        <li><a href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Yêu cầu báo giá', 'Request a quote')) ?></a></li>
      </ul>
    </div>
    <div>
      <h4><?= e(tr('Liên hệ', 'Contact')) ?></h4>
      <ul class="contact-list">
        <li><?= icon('pin', 'icon sm') ?><span><?= e($C['address']) ?></span></li>
        <?php if ($C['hotline']): ?><li><?= icon('phone', 'icon sm') ?><a href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>"><?= e($C['hotline']) ?></a></li><?php endif; ?>
        <?php if ($C['email']): ?><li><?= icon('mail', 'icon sm') ?><a href="mailto:<?= e($C['email']) ?>"><?= e($C['email']) ?></a></li><?php endif; ?>
        <?php if ($C['working_hours']): ?><li><?= icon('clock', 'icon sm') ?><span><?= str_replace(' | ', '<br>', e($C['working_hours'])) ?></span></li><?php endif; ?>
        <?php if ($C['facebook']): ?><li><?= icon('facebook', 'icon sm') ?><a href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener"><?= e(tr('Trang Facebook', 'Facebook page')) ?></a></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container"><span>© <?= date('Y') ?> <?= e($C['name_en']) ?></span><span><?= e(tr('Mã số thuế', 'Tax code')) ?> <?= e($C['tax_code']) ?>, <?= e(tr('cấp ngày', 'issued')) ?> <?= e($C['founded']) ?></span></div>
  </div>
</footer>

<nav class="float-contact" aria-label="<?= e(tr('Liên hệ nhanh', 'Quick contact')) ?>">
  <a class="fc to-top" href="#top" aria-label="<?= e(tr('Lên đầu trang', 'Back to top')) ?>"><?= icon('up') ?></a>
  <?php if ($C['zalo']): ?><a class="fc zalo" href="https://zalo.me/<?= e(preg_replace('/\D/', '', $C['zalo'])) ?>" target="_blank" rel="noopener" aria-label="<?= e(tr('Chat Zalo', 'Chat on Zalo')) ?>">Zalo</a><?php endif; ?>
  <?php if ($C['hotline']): ?><a class="fc call" href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>" aria-label="<?= e(tr('Gọi hotline', 'Call hotline')) ?>"><?= icon('phone') ?></a><?php endif; ?>
  <?php if ($C['facebook']): ?><a class="fc fb" href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><?php endif; ?>
  <a class="fc quote" href="<?= e(url('lien-he.php#bao-gia')) ?>" aria-label="<?= e(tr('Yêu cầu báo giá', 'Request a quote')) ?>"><?= icon('doc') ?></a>
</nav>
<script src="<?= e(asset('assets/js/main.js')) ?>"></script>
</body>
</html>
