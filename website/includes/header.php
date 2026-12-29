<?php
/** @var array $C */
$pageTitle = $pageTitle ?? $C['short'];
$pageDesc  = $pageDesc ?? tr(
    $C['name_vi'] . ' – nhập khẩu và phân phối robot Dobot, FAIRINO, thiết bị thị giác SmartMore và dụng cụ gia công tại Hà Nội.',
    $C['name_en'] . ' – importer and distributor of Dobot and FAIRINO robots, SmartMore vision and machining tools in Hanoi, Vietnam.'
);
$current   = $current ?? '';
$nav = [
    'index.php'      => tr('Trang chủ', 'Home'),
    'san-pham.php'   => tr('Sản phẩm', 'Products'),
    'ung-dung.php'   => tr('Ứng dụng', 'Applications'),
    'dich-vu.php'    => tr('Dịch vụ', 'Services'),
    'gioi-thieu.php' => tr('Giới thiệu', 'About'),
    'lien-he.php'    => tr('Liên hệ', 'Contact'),
];
?><!DOCTYPE html>
<html lang="<?= LANG ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= LANG === 'en' ? 'en_US' : 'vi_VN' ?>">
<?php if (!empty($pageImage)): ?><meta property="og:image" content="<?= e(abs_url($pageImage)) ?>">
<?php endif; ?>
<?php foreach (array_keys(LANGS) as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= e(abs_url(current_url_for($l))) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(abs_url(current_url_for('vi'))) ?>">
<?php foreach (LANG === 'en' ? ['latin'] : ['latin', 'vietnamese'] as $f): ?>
<link rel="preload" as="font" type="font/woff2" href="<?= e(base_url('assets/fonts/plex-' . $f . '.woff2')) ?>" crossorigin>
<?php endforeach; ?>
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
<link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('assets/img/apple-touch-icon.png')) ?>">
<script type="application/ld+json">
<?= json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => LANG === 'en' ? $C['name_en'] : $C['name_vi'],
    'alternateName' => LANG === 'en' ? $C['name_vi'] : $C['name_en'],
    'taxID' => $C['tax_code'],
    'foundingDate' => '2018-03-16',
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => $C['address'], 'addressLocality' => LANG === 'en' ? 'Hanoi' : 'Hà Nội', 'addressCountry' => 'VN'],
    'telephone' => $C['hotline'] ?: null,
    'email' => $C['email'] ?: null,
    'sameAs' => array_values(array_filter([$C['facebook']])),
], fn($v) => $v !== null), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
</head>
<body id="top">
<div class="topbar" role="region" aria-label="<?= e(tr('Thông tin liên hệ', 'Contact information')) ?>">
  <div class="container topbar-inner">
    <span><?= icon('pin', 'icon sm') ?><?= e($C['address']) ?></span>
    <span class="topbar-right">
      <?php if ($C['hotline']): ?><a href="tel:<?= e(preg_replace('/\s+/', '', $C['hotline'])) ?>"><?= icon('phone', 'icon sm') ?><?= e($C['hotline']) ?></a><?php endif; ?>
      <?php if ($C['email']): ?><a href="mailto:<?= e($C['email']) ?>"><?= icon('mail', 'icon sm') ?><?= e($C['email']) ?></a><?php endif; ?>
      <span class="topbar-hours"><?= icon('clock', 'icon sm') ?><?= e($C['working_hours']) ?></span>
    </span>
  </div>
</div>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="<?= e($C['short']) ?> – <?= e(tr('Trang chủ', 'Home')) ?>">
      <img src="<?= e(asset('assets/img/logo.svg')) ?>" width="615" height="148" alt="R&amp;Y VINA – Thoughts Become Things">
    </a>
    <div class="header-actions">
      <div class="lang-switch lang-mobile" role="group" aria-label="<?= e(tr('Ngôn ngữ', 'Language')) ?>">
        <?php foreach (LANGS as $l => $label): ?>
          <a href="<?= e(current_url_for($l)) ?>" hreflang="<?= $l ?>" lang="<?= $l ?>" title="<?= e($label) ?>" class="<?= LANG === $l ? 'active' : '' ?>" <?= LANG === $l ? 'aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
        <?php endforeach; ?>
      </div>
      <button class="nav-toggle" aria-label="<?= e(tr('Mở menu', 'Open menu')) ?>" aria-expanded="false" aria-controls="main-nav"><?= icon('menu') ?></button>
    </div>
    <nav id="main-nav" class="main-nav" aria-label="<?= e(tr('Menu chính', 'Main menu')) ?>">
      <?php foreach ($nav as $href => $label): ?>
        <?php if ($href !== 'san-pham.php'): ?>
          <a href="<?= e(url($href)) ?>" class="<?= $current === $href ? 'active' : '' ?>"><?= e($label) ?></a>
        <?php continue; endif; ?>
        <div class="has-mega">
          <a href="<?= e(url($href)) ?>" class="<?= $current === $href ? 'active' : '' ?>"><?= e($label) ?></a>
          <button type="button" class="mega-toggle" aria-expanded="false" aria-controls="mega" aria-label="<?= e(tr('Mở danh mục sản phẩm', 'Open product categories')) ?>"><?= icon('down', 'icon sm') ?></button>
          <?php mega_menu(); ?>
        </div>
      <?php endforeach; ?>
      <div class="lang-switch lang-desktop" role="group" aria-label="<?= e(tr('Ngôn ngữ', 'Language')) ?>">
        <?php foreach (LANGS as $l => $label): ?>
          <a href="<?= e(current_url_for($l)) ?>" hreflang="<?= $l ?>" lang="<?= $l ?>" title="<?= e($label) ?>" class="<?= LANG === $l ? 'active' : '' ?>" <?= LANG === $l ? 'aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
        <?php endforeach; ?>
      </div>
      <a href="<?= e(url('lien-he.php#bao-gia')) ?>" class="btn btn-accent btn-sm"><?= e(tr('Yêu cầu báo giá', 'Request a Quote')) ?></a>
    </nav>
  </div>
</header>
<main>
