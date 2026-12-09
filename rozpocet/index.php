<?php
$page_title       = 'Rozpočet obce Brezovica | Spoločne za Brezovicu';
$page_description = 'Prehľad rozpočtových analýz, kontrol výdavkov a hospodárenia obce Brezovica.';
$page_canonical   = 'https://www.zabrezovicu.sk/rozpocet/';
$active_nav       = 'rozpocet';

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Drobčeková navigácia">
      <a href="/">Domov</a>
      <span aria-hidden="true">/</span>
      <span>Rozpočet obce</span>
    </nav>
    <span class="pill pill-accent">Transparentné financie</span>
    <h1>Rozpočet a hospodárenie obce Brezovica</h1>
    <p class="hero-sub">
      Archív podrobných občianskych a kontrolných analýz obecných rozpočtov. Sledujeme, kam smerujú verejné peniaze a kde môže obec šetriť.
    </p>
  </div>
</header>

<main class="section">
  <div class="container">
    <div class="grid-3">
      <a href="/rozpocet/2027-navrh/" class="hub-card">
        <span class="hub-tag">Aktuálna analýza</span>
        <h3>Návrh rozpočtu 2027–2029</h3>
        <p>Kompletná kontrola všetkých 654 riadkov výdavkového rozpočtu, rozklad 3,10 mil. € investícií, 10 otáznych položiek, vyhľadávacia tabuľka a checklist pre zastupiteľstvo.</p>
        <span class="hub-cta">Otvoriť detailnú analýzu &rarr;</span>
      </a>

      <a href="/#hospodarenie" class="hub-card">
        <span class="hub-tag">Súhrn</span>
        <h3>Rozpočet 2026 v skratke</h3>
        <p>Základné ukazovatele rozpočtu na rok 2026 (4,96 mil. €) a štruktúra bežných výdavkov s identifikáciou úspor v odpadoch, energiách a verejnom osvetlení.</p>
        <span class="hub-cta">Zobraziť prehľad 2026 &rarr;</span>
      </a>

      <a href="/plat-starostu/" class="hub-card">
        <span class="hub-tag">Súvisiaca analýza</span>
        <h3>Plat starostu (+20 % navýšenie)</h3>
        <p>Presný prepočet ceny práce a dopadu +20 % navýšenia platu starostu na obecný rozpočet za celé volebné obdobie 2026–2030.</p>
        <span class="hub-cta">Pozrieť prepočet &rarr;</span>
      </a>
    </div>
  </div>
</main>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
