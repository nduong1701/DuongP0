</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <div class="brand brand-light">
        <span class="brand-mark">R<span>&amp;</span>Y</span>
        <span class="brand-text"><strong>R&amp;Y VINA</strong><small>Industrial Tools &amp; Solutions</small></span>
      </div>
      <p class="footer-about"><?= e($C['name_vi']) ?> (<?= e($C['name_en']) ?>) – nhập khẩu và phân phối dụng cụ cắt gọt, đồ gá và vật tư cho ngành gia công cơ khí.</p>
      <p class="muted-light">Mã số thuế: <?= e($C['tax_code']) ?> – cấp ngày <?= e($C['founded']) ?></p>
    </div>
    <div>
      <h4>Sản phẩm</h4>
      <ul>
        <?php foreach ($CATALOG['categories'] as $slug => $cat): ?>
          <li><a href="<?= e(base_url('san-pham.php?danh-muc=' . $slug)) ?>"><?= e($cat['name']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <h4>Liên kết</h4>
      <ul>
        <li><a href="<?= e(base_url('gioi-thieu.php')) ?>">Giới thiệu</a></li>
        <li><a href="<?= e(base_url('dich-vu.php')) ?>">Dịch vụ</a></li>
        <li><a href="<?= e(base_url('lien-he.php#bao-gia')) ?>">Yêu cầu báo giá</a></li>
        <li><a href="<?= e(base_url('lien-he.php')) ?>">Liên hệ</a></li>
      </ul>
    </div>
    <div>
      <h4>Liên hệ</h4>
      <ul class="contact-list">
        <li><?= icon('pin', 'icon sm') ?><span><?= e($C['address']) ?></span></li>
        <?php if ($C['hotline']): ?><li><?= icon('phone', 'icon sm') ?><a href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>"><?= e($C['hotline']) ?></a></li><?php endif; ?>
        <?php if ($C['email']): ?><li><?= icon('mail', 'icon sm') ?><a href="mailto:<?= e($C['email']) ?>"><?= e($C['email']) ?></a></li><?php endif; ?>
        <?php if ($C['facebook']): ?><li><?= icon('facebook', 'icon sm') ?><a href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener">Fanpage Facebook</a></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">© <?= date('Y') ?> <?= e($C['name_en']) ?>. All rights reserved.</div>
  </div>
</footer>

<div class="float-contact">
  <?php if ($C['zalo']): ?><a class="fc zalo" href="https://zalo.me/<?= e(preg_replace('/\D/', '', $C['zalo'])) ?>" target="_blank" rel="noopener" aria-label="Chat Zalo">Zalo</a><?php endif; ?>
  <?php if ($C['hotline']): ?><a class="fc call" href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>" aria-label="Gọi hotline"><?= icon('phone') ?></a><?php endif; ?>
  <?php if ($C['facebook']): ?><a class="fc fb" href="<?= e($C['facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('facebook') ?></a><?php endif; ?>
  <a class="fc quote" href="<?= e(base_url('lien-he.php#bao-gia')) ?>" aria-label="Yêu cầu báo giá"><?= icon('doc') ?></a>
</div>
<script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
