<?php
/** Trang ứng dụng và bảng chọn robot theo tải trọng, tầm với */
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = tr('Ứng dụng robot, thị giác máy & chọn robot – R&Y VINA', 'Robot & Vision Applications, Robot Selector – R&Y VINA');
$pageDesc = tr('Cấp phôi CNC, xếp pallet, hàn, lắp ráp, đánh bóng, phun keo, kiểm tra ngoại quan, đọc mã: thiết bị phù hợp cho từng công đoạn.',
               'CNC tending, palletizing, welding, assembly, polishing, dispensing, inspection, code reading: equipment that fits each process.');
$current = 'ung-dung.php';
$robots = robot_list();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(tr('Trang chủ', 'Home')) ?></a> / <span><?= e(tr('Ứng dụng', 'Applications')) ?></span></nav>
    <h1><?= e(tr('Bạn cần làm công đoạn nào?', 'Which process do you need?')) ?></h1>
    <p><?= e(tr('Chọn theo ứng dụng, hoặc chọn robot theo tải trọng và tầm với.', 'Choose by application, or pick a robot by payload and reach.')) ?></p>
    <div class="hero-actions">
      <a class="btn btn-ghost" href="#chon-robot"><?= icon('weight', 'icon sm') ?><?= e(tr('Chọn robot theo tải trọng', 'Pick a robot by payload')) ?></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container use-grid">
    <?php foreach ($USES as $id => $u): ?>
      <article class="use-card" id="<?= e($id) ?>">
        <?php if (!empty($u['image'])): ?>
          <img class="use-photo" src="<?= e(asset('assets/img/ung-dung/' . $u['image'])) ?>" width="720" height="450" loading="lazy" alt="<?= e($u['name']) ?>">
        <?php else: ?>
          <div class="use-photo is-icons" aria-hidden="true"><?php foreach ($u['cats'] ?? [] as $c): ?><?= icon($CATALOG['categories'][$c]['icon'] ?? $u['icon']) ?><?php endforeach; ?></div>
        <?php endif; ?>
        <div class="use-body">
          <h2><?= icon($u['icon']) ?><?= e($u['name']) ?></h2>
          <p><?= e($u['text']) ?></p>
          <p class="use-info"><strong><?= e(tr('Cần cho chúng tôi biết:', 'Tell us:')) ?></strong> <?= e($u['info']) ?>.</p>
          <ul class="use-products">
            <?php foreach ($u['products'] ?? [] as $s): if (isset($PRODUCTS[$s])): ?>
              <li><a href="<?= e(product_url($PRODUCTS[$s])) ?>"><?= e($PRODUCTS[$s]['name']) ?></a></li>
            <?php endif; endforeach; ?>
            <?php foreach ($u['cats'] ?? [] as $c): if (isset($CATALOG['categories'][$c])): ?>
              <li><a href="<?= e(url('san-pham.php?danh-muc=' . $c)) ?>"><?= e($CATALOG['categories'][$c]['name']) ?></a></li>
            <?php endif; endforeach; ?>
          </ul>
          <a class="more" href="<?= e(quote_url(tr('Ứng dụng: ', 'Application: ') . $u['name'])) ?>"><?= e(tr('Hỏi thiết bị cho công đoạn này', 'Ask about this process')) ?> <?= icon('arrow', 'icon sm') ?></a>
        </div>
      </article>
    <?php endforeach; ?>
    <a class="use-card use-other" href="<?= e(quote_url(tr('Ứng dụng khác', 'Other application'))) ?>">
      <?= icon('chat') ?>
      <strong><?= e(tr('Chưa thấy công đoạn của bạn?', "Don't see your process?")) ?></strong>
      <span><?= e(tr('Mô tả ngắn hoặc gửi ảnh, chúng tôi sẽ gợi ý thiết bị phù hợp.', 'Send a short description or a photo and we will suggest suitable equipment.')) ?></span>
      <span class="btn btn-accent btn-sm"><?= e(tr('Gửi mô tả', 'Send a description')) ?></span>
    </a>
  </div>
</section>

<section class="section section-alt" id="chon-robot">
  <div class="container">
    <div class="head-row">
      <div>
        <h2><?= e(tr('Chọn robot theo tải trọng và tầm với', 'Pick a robot by payload and reach')) ?></h2>
        <p class="muted"><?= e(tr('Tải trọng tính cả vật và tay gắp. Tầm với tính từ tâm đế robot. Danh sách xếp từ nhỏ đến lớn.', 'Payload includes the part and the gripper. Reach is measured from the center of the robot base. Sorted from small to large.')) ?></p>
      </div>
    </div>
    <form class="picker" hidden>
      <label><?= e(tr('Nặng ít nhất', 'Payload at least')) ?>
        <select name="kg"><option value="0"><?= e(tr('Bất kỳ', 'Any')) ?></option><?php foreach ([1, 3, 5, 7, 10, 12, 16, 20, 30] as $n): ?><option value="<?= $n ?>"><?= $n ?> kg</option><?php endforeach; ?></select></label>
      <label><?= e(tr('Với xa ít nhất', 'Reach at least')) ?>
        <select name="mm"><option value="0"><?= e(tr('Bất kỳ', 'Any')) ?></option><?php foreach ([600, 800, 900, 1200, 1400, 1700] as $n): ?><option value="<?= $n ?>"><?= $n ?> mm</option><?php endforeach; ?></select></label>
      <label><?= e(tr('Hãng', 'Brand')) ?>
        <select name="hang"><option value=""><?= e(tr('Cả hai', 'Both')) ?></option><option value="dobot">Dobot</option><option value="fairino">FAIRINO</option></select></label>
      <p class="picker-count" role="status"><strong><?= count($robots) ?></strong> <?= e(tr('robot phù hợp', 'matching robots')) ?></p>
    </form>
    <div class="pick-grid">
      <?php foreach ($robots as $r): ?>
        <a class="pick" href="<?= e(product_url($r['p'])) ?>" data-kg="<?= $r['kg'] ?>" data-mm="<?= $r['mm'] ?>" data-hang="<?= e($r['brand']) ?>">
          <img src="<?= e(asset(product_img($r['p']))) ?>" width="480" height="360" loading="lazy" alt="">
          <span class="tag"><?= e($CATALOG['groups'][$r['brand']]['name']) ?></span>
          <strong><?= e($r['name']) ?></strong>
          <span class="pick-size"><b><?= e(rtrim(rtrim(number_format($r['kg'], 2, '.', ''), '0'), '.')) ?> kg</b><b><?= (int)$r['mm'] ?> mm</b></span>
          <?php if ($r['lap']): ?><small><?= e($r['lap']) ?></small><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="no-result" id="pick-empty" hidden><?= e(tr('Chưa có robot đạt cả hai mức này.', 'No robot meets both values.')) ?> <a href="<?= e(quote_url(tr('Tư vấn chọn robot', 'Help choosing a robot'))) ?>"><?= e(tr('Gửi yêu cầu', 'Send a request')) ?></a> <?= e(tr('để được tư vấn cách bố trí khác.', 'and we will suggest another layout.')) ?></p>
  </div>
</section>

<?php cta(tr('Gửi ảnh công đoạn, nhận đề xuất thiết bị', 'Send a photo of your process, get a proposal'),
          tr('Kỹ sư của chúng tôi phản hồi trong 24 giờ làm việc.', 'Our engineers reply within 24 business hours.'),
          tr('Gửi yêu cầu', 'Send a Request'), quote_url());
require __DIR__ . '/includes/footer.php'; ?>
