<?php
/** @var array $C */
$pageTitle = $pageTitle ?? $C['short'];
$pageDesc  = $pageDesc ?? tr(
    $C['name_vi'] . ' – nhập khẩu và phân phối dụng cụ cắt gọt, đồ gá và vật tư công nghiệp tại Hà Nội.',
    $C['name_en'] . ' – importer and distributor of cutting tools, workholding and industrial supplies in Hanoi, Vietnam.'
);
$current   = $current ?? '';
$nav = [
    'index.php'      => tr('Trang chủ', 'Home'),
    'gioi-thieu.php' => tr('Giới thiệu', 'About'),
    'san-pham.php'   => tr('Sản phẩm', 'Products'),
    'dich-vu.php'    => tr('Dịch vụ', 'Services'),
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
<?php foreach (array_keys(LANGS) as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= e(abs_url(current_url_for($l))) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e(abs_url(current_url_for('vi'))) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='6' fill='%230b2545'/><text x='16' y='21' font-size='12' font-family='Arial' font-weight='700' text-anchor='middle' fill='%23f26b1d'>R&amp;Y</text></svg>">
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
<body>
<div class="topbar">
  <div class="container topbar-inner">
    <span><?= icon('pin', 'icon sm') ?><?= e($C['address']) ?></span>
    <span class="topbar-right">
      <?php if ($C['email']): ?><a href="mailto:<?= e($C['email']) ?>"><?= icon('mail', 'icon sm') ?><?= e($C['email']) ?></a><?php endif; ?>
      <span><?= icon('clock', 'icon sm') ?><?= e($C['working_hours']) ?></span>
    </span>
  </div>
</div>
<header class="site-header" id="top">
  <div class="container header-inner">
    <a class="brand" href="<?= e(url('index.php')) ?>" aria-label="<?= e($C['short']) ?> – <?= e(tr('Trang chủ', 'Home')) ?>">
      <span class="brand-mark">R<span>&amp;</span>Y</span>
      <span class="brand-text"><strong>R&amp;Y VINA</strong><small>Industrial Tools &amp; Solutions</small></span>
    </a>
    <div class="header-actions">
      <div class="lang-switch lang-mobile" role="group" aria-label="<?= e(tr('Ngôn ngữ', 'Language')) ?>">
        <?php foreach (LANGS as $l => $label): ?>
          <a href="<?= e(current_url_for($l)) ?>" hreflang="<?= $l ?>" lang="<?= $l ?>" title="<?= e($label) ?>" class="<?= LANG === $l ? 'active' : '' ?>" <?= LANG === $l ? 'aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
        <?php endforeach; ?>
      </div>
      <button class="nav-toggle" aria-label="<?= e(tr('Mở menu', 'Open menu')) ?>" aria-expanded="false" aria-controls="main-nav"><?= icon('menu') ?></button>
    </div>
    <nav id="main-nav" class="main-nav">
      <?php foreach ($nav as $href => $label): ?>
        <a href="<?= e(url($href)) ?>" class="<?= $current === $href ? 'active' : '' ?>"><?= e($label) ?></a>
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
