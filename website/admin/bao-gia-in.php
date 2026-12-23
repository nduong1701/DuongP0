<?php
// Bản in báo giá khổ A4: bấm In rồi chọn "Lưu dưới dạng PDF"
define('IN_ADMIN', true);
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/admin.php';
require __DIR__ . '/../includes/quote.php';

[$pdo, $me] = admin_gate();
$q = quote_find($pdo, (int)input_str($_GET, 'id'));
$sum = $q ? quote_calc($q['items'], $q['currency']) : null;
if (!$q || !$sum) {
    admin_redirect('bao-gia.php');
}
$set = quote_settings($pdo);
$c = $CONFIG['company'];
$l = $q['lang'];
$cur = $q['currency'];
$t = fn(string $vi, string $en): string => $l === 'en' ? $en : $vi;
$day = fn(string $d): string => date($l === 'en' ? 'd M Y' : 'd/m/Y', strtotime($d));
$from = new DateTime($q['quote_date']);
$days = $from->diff(new DateTime($q['valid_until']))->days;
$valid = $days === 0
    ? $t('Báo giá chỉ có hiệu lực trong ngày báo giá.', 'This quotation is valid on the quotation date only.')
    : $t(sprintf('Hiệu lực: %02d ngày kể từ ngày báo giá.', $days), "Validity: $days " . ($days === 1 ? 'day' : 'days') . ' from the quotation date.');
$bank = trim($cur !== 'VND' && $set['bank_fx'] !== '' ? $set['bank_fx'] : $set['bank_vnd']);
$inVnd = quote_in_vnd($sum['total'], $cur, $q['rate']);
/** Mỗi dòng chữ thành một gạch đầu dòng, in đậm phần trước dấu hai chấm */
$list = function (string $text): string {
    $out = '';
    foreach (preg_split('/\R/u', trim($text)) as $line) {
        if (trim($line) !== '') {
            $out .= '<li>' . preg_replace('/^([^:]{1,60}:)(?=\s)/u', '<b>$1</b>', e(trim($line))) . '</li>';
        }
    }
    return $out;
};
$company = $t($c['name_vi'], $c['name_en']);
$labels = array_filter([$t('Mã số thuế', 'Tax code') => $c['tax_code'], $t('Điện thoại', 'Phone') => $set['phone'], 'Email' => $set['email']]);
?><!DOCTYPE html>
<html lang="<?= e($l) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($q['number'] . ' ' . $q['customer']) ?></title>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/bao-gia.css')) ?>">
<style>@page { @bottom-left { content: "<?= e($q['number']) ?>"; } @bottom-center { content: "R\26 Y VINA"; } @bottom-right { content: "<?= $t('Trang', 'Page') ?> " counter(page) "/" counter(pages); } }</style>
</head>
<body class="admin-body">
  <div class="sheet-bar" lang="vi">
    <a href="bao-gia.php">← Danh sách báo giá</a>
    <span>
      <?php if (quote_can_edit($q, $me)): ?><a class="btn btn-outline btn-sm" href="bao-gia-sua.php?id=<?= (int)$q['id'] ?>">Sửa</a><?php endif; ?>
      <button class="btn btn-accent btn-sm" onclick="print()">In / Lưu PDF</button>
    </span>
    <small>Để lấy file PDF gửi khách: bấm nút này, ở mục Máy in chọn “Lưu dưới dạng PDF”.</small>
  </div>
  <article class="sheet">
  <!-- Bảng bao ngoài để đầu thư lặp lại ở mọi trang in -->
  <table class="s-page"><thead><tr><td>
    <header class="s-head">
      <img src="<?= e(asset('assets/img/logo.png')) ?>" width="466" height="192" alt="R&amp;Y VINA">
      <div>
        <strong><?= e($company) ?></strong>
        <p><?= e($t($c['address'], $c['address_en'])) ?></p>
        <p><?php $i = 0; foreach ($labels as $k => $v): ?><?= $i++ ? ' &nbsp;·&nbsp; ' : '' ?><span class="nw"><?= e($k) ?>: <?= e($v) ?></span><?php endforeach; ?></p>
        <?php if ($bank !== ''): ?><p><?= nl2br(e($bank)) ?></p><?php endif; ?>
      </div>
    </header>
  </td></tr></thead><tbody><tr><td>

    <h1><?= $t('BẢNG BÁO GIÁ', 'QUOTATION') ?><small><?= $t('Số', 'No.') ?>: <?= e($q['number']) ?></small></h1>

    <dl class="s-to">
      <?php foreach ([$t('Khách hàng', 'Customer') => $q['customer'], $t('Địa chỉ', 'Address') => $q['address'], $t('Mã số thuế', 'Tax code') => $q['tax_code'], $t('Người liên hệ', 'Contact') => $q['contact']] as $k => $v): if ($v === '') continue; ?>
      <div><dt><?= e($k) ?>:</dt><dd><?= e($v) ?></dd></div>
      <?php endforeach; ?>
    </dl>

    <dl class="s-info">
      <?php foreach ([$t('Ngày báo giá', 'Quotation date') => $day($q['quote_date']), $t('Ngày hết hạn', 'Valid until') => $day($q['valid_until']), $t('Bộ phận phụ trách', 'Department') => $q['department'], $t('Người lập', 'Prepared by') => $q['author'], $t('Loại tiền', 'Currency') => $cur] as $k => $v): if ((string)$v === '') continue; ?>
      <div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
      <?php endforeach; ?>
    </dl>

    <table class="s-items">
      <thead><tr><th class="c"><?= $t('STT', 'No.') ?></th><th><?= $t('Chi tiết sản phẩm', 'Description') ?></th><th class="num"><?= $t('Số lượng', 'Quantity') ?></th><th class="num"><?= $t('Đơn giá', 'Unit price') ?></th><th class="num"><?= $t('Thuế GTGT', 'VAT') ?></th><th class="num"><?= $t('Thành tiền', 'Amount') ?></th></tr></thead>
      <tbody>
      <?php foreach ($q['items'] as $i => $it): ?>
        <tr>
          <td class="c"><?= $i + 1 ?></td>
          <td><?= e($it['name']) ?><?php if ($it['note'] !== ''): ?><em><?= e($it['note']) ?></em><?php endif; ?></td>
          <td class="num"><?= e(trim(num_show($it['qty'], 2, $l, true) . ' ' . $it['unit'])) ?></td>
          <td class="num"><?= e(num_show($it['price'], currency_decimals($cur), $l)) ?></td>
          <td class="num"><?= $it['vat'] === 'x' ? $t('Không chịu thuế', 'Not subject') : e($it['vat']) . '%' ?></td>
          <td class="num"><?= e(money($sum['lines'][$i], $cur, $l)) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

    <table class="s-sum">
      <tr><th><?= $t('Số tiền trước thuế', 'Subtotal before VAT') ?></th><td><?= e(money($sum['subtotal'], $cur, $l)) ?></td></tr>
      <?php foreach ($sum['vat'] as $rate => $tax): if ($rate === 'x') continue; ?>
      <tr><th><?= $t('Thuế GTGT', 'VAT') ?> <?= (int)$rate ?>%</th><td><?= e(money($tax, $cur, $l)) ?></td></tr>
      <?php endforeach; ?>
      <tr class="s-total"><th><?= $t('Tổng', 'Total') ?></th><td><?= e(money($sum['total'], $cur, $l)) ?></td></tr>
      <?php if ($inVnd !== null): ?>
      <tr class="s-vnd"><th><?= $t('Quy đổi tham khảo', 'Approx. in VND') ?><small>1 <?= e($cur) ?> = <?= e(num_show($q['rate'], 2, $l, true)) ?> VND</small></th><td><?= e(money($inVnd, 'VND', $l)) ?></td></tr>
      <?php endif; ?>
    </table>

    <div class="s-end">
    <section class="s-terms">
      <h2><?= $t('Điều khoản báo giá', 'Terms') ?></h2>
      <ul><?= $list($valid . "\n" . $q['terms']) ?></ul>
      <?php if ($q['warranty'] !== ''): ?>
      <h2><?= $t('Chính sách bảo hành', 'Warranty') ?></h2>
      <ul><?= $list($q['warranty']) ?></ul>
      <?php endif; ?>
    </section>

    <footer class="s-sign">
      <div><p>&nbsp;</p><strong><?= $t('XÁC NHẬN CỦA KHÁCH HÀNG', 'CUSTOMER CONFIRMATION') ?></strong><small><?= $t('(Ký, ghi rõ họ tên)', '(Signature, full name)') ?></small></div>
      <div><p><?= e($t($set['place_vi'] . ', ngày ' . $from->format('d') . ' tháng ' . $from->format('m') . ' năm ' . $from->format('Y'), $set['place_en'] . ', ' . $day($q['quote_date']))) ?></p><strong><?= e($company) ?></strong><small><?= $t('(Ký tên, đóng dấu)', '(Signature, stamp)') ?></small></div>
    </footer>
    </div>
  </td></tr></tbody></table>
  </article>
</body>
</html>
