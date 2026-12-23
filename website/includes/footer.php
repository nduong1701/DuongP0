</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <div class="brand brand-light">
        <img src="<?= e(asset('assets/img/logo.png')) ?>" width="466" height="192" alt="R&amp;Y VINA">
        <small>Industrial Tools<br>&amp; Solutions</small>
      </div>
      <p class="footer-about"><?= e(tr(
          $C['name_vi'] . ' (' . $C['name_en'] . ') – nhập khẩu và phân phối robot, thiết bị thị giác máy và dụng cụ gia công cơ khí.',
          $C['name_en'] . ' – importer and distributor of robots, machine vision and machining tools.'
      )) ?></p>
      <p class="muted-light"><?= e(tr('Mã số thuế', 'Tax code')) ?>: <?= e($C['tax_code']) ?> – <?= e(tr('cấp ngày', 'issued')) ?> <?= e($C['founded']) ?></p>
    </div>
    <div>
      <h4><?= e(tr('Sản phẩm', 'Products')) ?></h4>
      <ul>
        <?php foreach ($CATALOG['groups'] as $gid => $g): if ($g['brand']): ?>
          <li><a href="<?= e(url('san-pham.php?hang=' . $gid)) ?>"><strong><?= e($g['title']) ?></strong></a></li>
        <?php endif; endforeach; ?>
        <?php foreach (group_cats('dung-cu') as $slug => $cat): ?>
          <li><a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>"><?= e($cat['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4><?= e(tr('Liên kết', 'Links')) ?></h4>
      <ul>
        <li><a href="<?= e(url('ung-dung.php')) ?>"><?= e(tr('Ứng dụng', 'Applications')) ?></a></li>
        <li><a href="<?= e(url('ung-dung.php#chon-robot')) ?>"><?= e(tr('Chọn robot theo tải trọng', 'Pick a robot by payload')) ?></a></li>
        <li><a href="<?= e(url('dich-vu.php')) ?>"><?= e(tr('Dịch vụ', 'Services')) ?></a></li>
        <li><a href="<?= e(url('gioi-thieu.php')) ?>"><?= e(tr('Giới thiệu', 'About us')) ?></a></li>
        <li><a href="<?= e(url('lien-he.php#bao-gia')) ?>"><?= e(tr('Yêu cầu báo giá', 'Request a quote')) ?></a></li>
        <li><a href="<?= e(url('lien-he.php')) ?>"><?= e(tr('Liên hệ', 'Contact')) ?></a></li>
      </ul>
    </div>
    <div>
      <h4><?= e(tr('Liên hệ', 'Contact')) ?></h4>
      <ul class="contact-list">
        <li><?= icon('pin', 'icon sm') ?><span><?= e($C['address']) ?></span></li>
        <?php if ($C['hotline']): ?><li><?= icon('phone', 'icon sm') ?><a href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>"><?= e($C['hotline']) ?></a></li><?php endif; ?>
        <?php if ($C['email']): ?><li><?= icon('mail', 'icon sm') ?><a href="mailto:<?= e($C['email']) ?>"><?= e($C['email']) ?></a></li><?php endif; ?>
        <?php if ($C['facebook']): ?><li><?= icon('facebook', 'icon sm') ?><a href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener"><?= e(tr('Fanpage Facebook', 'Facebook page')) ?></a></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">© <?= date('Y') ?> <?= e($C['name_en']) ?>. All rights reserved.</div>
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
