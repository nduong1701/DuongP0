</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <div class="brand brand-light">
        <span class="brand-mark">R<span>&amp;</span>Y</span>
        <span class="brand-text"><strong>R&amp;Y VINA</strong><small>Industrial Tools &amp; Solutions</small></span>
      </div>
      <p class="footer-about"><?= e(tr(
          $C['name_vi'] . ' (' . $C['name_en'] . ') – nhập khẩu và phân phối dụng cụ cắt gọt, đồ gá và vật tư cho ngành gia công cơ khí.',
          $C['name_en'] . ' – importer and distributor of cutting tools, workholding and supplies for the metalworking industry.'
      )) ?></p>
      <p class="muted-light"><?= e(tr('Mã số thuế', 'Tax code')) ?>: <?= e($C['tax_code']) ?> – <?= e(tr('cấp ngày', 'issued')) ?> <?= e($C['founded']) ?></p>
    </div>
    <div>
      <h4><?= e(tr('Sản phẩm', 'Products')) ?></h4>
      <ul>
        <?php foreach ($CATALOG['categories'] as $slug => $cat): ?>
          <li><a href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>"><?= e($cat['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4><?= e(tr('Liên kết', 'Links')) ?></h4>
      <ul>
        <li><a href="<?= e(url('gioi-thieu.php')) ?>"><?= e(tr('Giới thiệu', 'About us')) ?></a></li>
        <li><a href="<?= e(url('dich-vu.php')) ?>"><?= e(tr('Dịch vụ', 'Services')) ?></a></li>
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

<div class="float-contact">
  <?php if ($C['zalo']): ?><a class="fc zalo" href="https://zalo.me/<?= e(preg_replace('/\D/', '', $C['zalo'])) ?>" target="_blank" rel="noopener" aria-label="<?= e(tr('Chat Zalo', 'Chat on Zalo')) ?>">Zalo</a><?php endif; ?>
  <?php if ($C['hotline']): ?><a class="fc call" href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>" aria-label="<?= e(tr('Gọi hotline', 'Call hotline')) ?>"><?= icon('phone') ?></a><?php endif; ?>
  <?php if ($C['facebook']): ?><a class="fc fb" href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><?php endif; ?>
  <a class="fc quote" href="<?= e(url('lien-he.php#bao-gia')) ?>" aria-label="<?= e(tr('Yêu cầu báo giá', 'Request a quote')) ?>"><?= icon('doc') ?></a>
</div>
<script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
