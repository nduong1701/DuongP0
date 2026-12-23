<?php
/** Các khối giao diện dùng lại ở nhiều trang */

/** Biểu tượng cho một dòng thông số, đoán theo tên (cả hai ngôn ngữ). Trả về '' nếu không có biểu tượng phù hợp. */
function spec_icon(string $label): string
{
    $map = [
        'weight'  => '/tải|payload/iu',
        'reach'   => '/tầm với|khoảng cách|reach|distance|phạm vi|range/iu',
        'target'  => '/lặp lại|chính xác|repeatab|accuracy|định vị/iu',
        'speed'   => '/tốc độ|speed|frame rate/iu',
        'shield'  => '/bảo vệ|protection|chịu rơi|drop/iu',
        'camera'  => '/cảm biến|camera|sensor|ống kính|lens/iu',
        'light'   => '/chiếu sáng|lighting|led/iu',
        'plug'    => '/giao tiếp|interface|kết nối|connect/iu',
        'qr'      => '/số mã|codes/iu',
        'robot'   => '/trọng lượng|^weight/iu',
    ];
    foreach ($map as $icon => $re) {
        if (preg_match($re, $label)) {
            return $icon;
        }
    }
    return '';
}

/** Giá trị thông số (đã escape), giữ phần trong ngoặc ở cuối trên cùng một dòng: "10 kg (tối đa 14 kg)" */
function spec_value(string $v): string
{
    return preg_replace('/ (\([^()]{1,18}\))$/u', ' <span class="nw">$1</span>', e($v));
}

/** Bảng danh mục có ảnh mở ra từ mục "Sản phẩm" trên menu */
function mega_menu(): void
{
    global $CATALOG, $PRODUCTS;
    ?>
    <div class="mega" id="mega">
      <div class="container mega-grid">
        <?php foreach ($CATALOG['groups'] as $gid => $g): ?>
          <div class="mega-col <?= $g['brand'] ? 'mega-brand mega-' . e($gid) : 'mega-tools' ?>">
            <a class="mega-title" href="<?= e(url('san-pham.php?hang=' . $gid)) ?>"><?= e($g['title']) ?><?= icon('arrow', 'icon sm') ?></a>
            <div class="mega-items">
              <?php foreach (group_cats($gid) as $slug => $cat): $img = $g['brand'] ? product_img($cat['products'][0] ?? []) : ''; ?>
                <a class="mega-item" href="<?= e(url('san-pham.php?danh-muc=' . $slug)) ?>">
                  <?php if ($img): ?><img src="<?= e(asset($img)) ?>" width="480" height="360" loading="lazy" alt=""><?php else: ?><?= icon($cat['icon']) ?><?php endif; ?>
                  <span><?= e($cat['name']) ?><?php if ($g['brand']): ?><small><?= count($cat['products']) ?> <?= e(tr('mẫu', 'models')) ?></small><?php endif; ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mega-foot">
        <div class="container">
          <span><?= e(tr('Chưa biết chọn mẫu nào?', 'Not sure which model?')) ?></span>
          <a href="<?= e(url('ung-dung.php#chon-robot')) ?>"><?= icon('weight', 'icon sm') ?><?= e(tr('Chọn robot theo tải trọng', 'Pick a robot by payload')) ?></a>
          <a href="<?= e(url('ung-dung.php')) ?>"><?= icon('gear', 'icon sm') ?><?= e(tr('Chọn theo ứng dụng', 'Choose by application')) ?></a>
          <a href="<?= e(url('san-pham.php')) ?>"><?= e(tr('Tất cả ', 'All ') . count($PRODUCTS) . tr(' sản phẩm', ' products')) ?> <?= icon('arrow', 'icon sm') ?></a>
        </div>
      </div>
    </div>
    <?php
}

/** Thẻ sản phẩm trong danh sách. Bấm vào đâu trên thẻ cũng mở trang chi tiết, trừ nút báo giá. */
function product_card(array $p): void
{
    global $CATALOG;
    $cat = $CATALOG['categories'][$p['cat']];
    $group = $CATALOG['groups'][$cat['group']];
    $img = product_img($p);
    $search = $p['name'] . ' ' . $cat['name'] . ' ' . $p['desc'] . ' ' . implode(' ', array_slice($p['specs'], 0, 5));
    ?>
    <article class="product-card" data-search="<?= e(mb_strtolower($search)) ?>">
      <div class="product-thumb<?= $img || $group['brand'] ? ' has-img' : '' ?>">
        <?php if ($img): ?><img src="<?= e(asset($img)) ?>" width="480" height="360" loading="lazy" alt="<?= e($p['name']) ?>"><?php else: ?><?= icon($cat['icon']) ?><?php endif; ?>
      </div>
      <div class="product-body">
        <span class="tag"><?= e($group['brand'] ? $group['name'] : $cat['name']) ?></span>
        <h3><a class="card-link" href="<?= e(product_url($p)) ?>"><?= e($p['name']) ?></a></h3>
        <p><?= e($p['desc']) ?></p>
        <table class="spec-table">
          <?php foreach (array_slice($p['specs'], 0, 3, true) as $k => $v): ?>
            <tr><th scope="row"><?= e($k) ?></th><td><?= spec_value($v) ?></td></tr>
          <?php endforeach; ?>
        </table>
        <div class="card-actions">
          <span class="more" aria-hidden="true"><?= e(tr('Chi tiết', 'Details')) ?> <?= icon('arrow', 'icon sm') ?></span>
          <a class="btn btn-primary btn-sm" href="<?= e(quote_url($p['name'])) ?>"><?= e(tr('Báo giá', 'Get a quote')) ?></a>
        </div>
      </div>
    </article>
    <?php
}

/** Dải kêu gọi liên hệ ở cuối trang */
function cta(string $title, string $text, string $button, string $href): void
{
    ?>
    <section class="cta">
      <div class="container cta-inner">
        <div class="cta-copy">
          <h2><?= e($title) ?></h2>
          <p><?= e($text) ?></p>
          <a class="btn btn-accent btn-lg" href="<?= e($href) ?>"><?= e($button) ?> <?= icon('arrow', 'icon sm') ?></a>
        </div>
        <img class="cta-robot" src="<?= e(asset('assets/img/banner/fairino-fr10.webp')) ?>" width="507" height="900" loading="lazy" alt="">
      </div>
    </section>
    <?php
}
