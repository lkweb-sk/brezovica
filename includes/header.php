<?php
if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

$page_title       = $page_title ?? 'Spoločne za Brezovicu | Program rozvoja';
$page_description = $page_description ?? 'Iniciatíva poslancov a občianskych aktivistov pre rozvoj a transparentnosť obce Brezovica.';
$page_canonical   = $page_canonical ?? 'https://www.zabrezovicu.sk/';
$page_og_image    = $page_og_image ?? 'https://www.zabrezovicu.sk/images/za_brezovicu.jpg';
$active_nav       = $active_nav ?? 'home';
$extra_head       = $extra_head ?? '';
$is_transparency  = in_array($active_nav, ['zastupitelstva', 'rozpocet', 'plat-starostu'], true);
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($page_title); ?></title>
  <meta name="description" content="<?php echo e($page_description); ?>">
  <link rel="canonical" href="<?php echo e($page_canonical); ?>">

  <!-- Open Graph / Social -->
  <meta property="og:title" content="<?php echo e($page_title); ?>">
  <meta property="og:description" content="<?php echo e($page_description); ?>">
  <meta property="og:image" content="<?php echo e($page_og_image); ?>">
  <meta property="og:url" content="<?php echo e($page_canonical); ?>">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" type="image/x-icon" href="/favicon.ico">
  <link rel="stylesheet" href="/assets/css/style.css?v=20261208">

  <!-- Google Consent Mode v2 (Default Denied until user consents in consent bar) -->
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('consent', 'default', {
      'ad_storage': 'denied',
      'ad_user_data': 'denied',
      'ad_personalization': 'denied',
      'analytics_storage': 'denied'
    });
  </script>
  <?php echo $extra_head; ?>
</head>
<body>

<nav class="site-nav" id="site-nav" aria-label="Hlavná navigácia">
  <div class="container nav-inner">
    <a href="/" class="brand-link" aria-label="Spoločne za Brezovicu – Domov">
      <img src="/images/erb.png" alt="Erb obce Brezovica" width="38" height="38">
      <span>Spoločne za <span class="brand-accent">Brezovicu</span></span>
    </a>

    <div class="nav-links">
      <a href="/#kto-sme" class="<?php echo $active_nav === 'home' ? 'active' : ''; ?>">Kto sme</a>
      <a href="/#vizia">Naša vízia</a>
      <a href="/#nase-navrhy">Návrhy</a>

      <div class="nav-dropdown" id="nav-dropdown">
        <button type="button" id="nav-dropdown-btn" class="nav-dropdown-btn <?php echo $is_transparency ? 'active' : ''; ?>" aria-expanded="false" aria-haspopup="true" aria-controls="nav-dropdown-menu">
          Transparentnosť
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        <div class="nav-dropdown-menu" id="nav-dropdown-menu" role="menu">
          <a href="/zastupitelstva/" role="menuitem" class="<?php echo $active_nav === 'zastupitelstva' ? 'active' : ''; ?>">
            <strong>Zasadnutia OZ</strong>
            <span class="dd-sub">Ako hlasujú poslanci a prehľad uznesení</span>
          </a>
          <a href="/rozpocet/" role="menuitem" class="<?php echo $active_nav === 'rozpocet' ? 'active' : ''; ?>">
            <strong>Rozpočet obce</strong>
            <span class="dd-sub">Analýzy a návrh rozpočtu 2027–2029</span>
          </a>
          <a href="/plat-starostu/" role="menuitem" class="<?php echo $active_nav === 'plat-starostu' ? 'active' : ''; ?>">
            <strong>Plat starostu</strong>
            <span class="dd-sub">Výpočet nákladov +20 % navýšenia</span>
          </a>
        </div>
      </div>

      <a href="/#kontakt" class="nav-cta">Kontakt</a>
    </div>

    <button type="button" id="mobile-menu-btn" class="mobile-menu-btn" aria-label="Otvoriť menu" aria-expanded="false" aria-controls="mobile-menu">
      <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
      </svg>
    </button>
  </div>
</nav>

<div id="mobile-menu" class="mobile-menu" aria-label="Mobilné menu">
  <button type="button" id="mobile-close-btn" class="mobile-close-btn" aria-label="Zatvoriť menu">
    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
    </svg>
  </button>

  <span class="mobile-menu-group">Iniciatíva</span>
  <a href="/">Domov</a>
  <a href="/#kto-sme">Kto sme</a>
  <a href="/#hodnoty">Naše hodnoty</a>
  <a href="/#vizia">Naša vízia</a>
  <a href="/#nase-navrhy">Konkrétne návrhy</a>
  <a href="/#hospodarenie">Hospodárenie 2026</a>

  <span class="mobile-menu-group">Transparentná obec</span>
  <a href="/zastupitelstva/" class="<?php echo $active_nav === 'zastupitelstva' ? 'active' : ''; ?>">Zasadnutia OZ</a>
  <a href="/rozpocet/" class="<?php echo $active_nav === 'rozpocet' ? 'active' : ''; ?>">Rozpočet obce (2027)</a>
  <a href="/plat-starostu/" class="<?php echo $active_nav === 'plat-starostu' ? 'active' : ''; ?>">Plat starostu (+20 %)</a>

  <a href="/#kontakt" class="mobile-cta">Zapojte sa / Kontakt</a>
</div>

<div class="nav-spacer" aria-hidden="true"></div>
