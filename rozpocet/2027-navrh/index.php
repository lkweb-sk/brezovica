<?php
$page_title       = 'Rozpočet obce Brezovica 2027 – Kompletný prehľad výdavkov | Spoločne za Brezovicu';
$page_description = 'Kompletná občianska a kontrolná analýza všetkých 654 riadkov návrhu výdavkového rozpočtu obce Brezovica na rok 2027 s výhľadom na roky 2028–2029.';
$page_canonical   = 'https://www.zabrezovicu.sk/rozpocet/2027-navrh/';
$active_nav       = 'rozpocet';

require dirname(__DIR__, 2) . '/includes/header.php';
?>

<header class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Drobčeková navigácia">
      <a href="/">Domov</a>
      <span aria-hidden="true">/</span>
      <a href="/rozpocet/">Rozpočet</a>
      <span aria-hidden="true">/</span>
      <span>Návrh 2027–2029</span>
    </nav>
    <div class="page-hero-top">
      <div style="display:flex; flex-wrap:wrap; gap:0.5rem;">
        <span class="pill pill-accent">Obec Brezovica &bull; Rozpočet 2027–2029</span>
        <span class="pill pill-glass">100 % dát overených (654 riadkov / 55 sekcií)</span>
      </div>
      <button type="button" class="btn btn-glass btn-sm no-print" onclick="window.print()">Vytlačiť / Uložiť PDF</button>
    </div>
    <h1>Transparentný prehľad výdavkov obce Brezovica na rok 2027</h1>
    <p class="hero-sub">
      Kompletná analýza všetkých položiek návrhu výdavkového rozpočtu na rok 2027 s výhľadom na roky 2028–2029. Porovnanie so skutočnosťou (2024–2025), 1. rozpočtom a predpokladom plnenia 2026 a prehľad otáznych výdavkov pre obecné zastupiteľstvo.
    </p>
  </div>
</header>

<nav class="sub-toc" aria-label="Navigácia po analýze">
  <div class="container sub-toc-inner">
    <a href="#prehlad">Kľúčové čísla</a>
    <a href="#kanalizacia">Prípad 3,10 mil. € investícií</a>
    <a href="#grafy">Trendy a „60-tis. bublina“</a>
    <a href="#zistenia">10 otáznych výdavkov</a>
    <a href="#tabulka">Kompletná tabuľka</a>
    <a href="#otazky">Checklist na zastupiteľstvo</a>
  </div>
</nav>

<main class="container" style="padding-top: 2rem; padding-bottom: 3.5rem;">

  <div class="callout-danger">
    <h3>Hlavné zistenie kontroly 100 % rozpočtu</h3>
    <p>
      Z <strong>3 103 000 €</strong> kapitálových výdavkov na rok 2027 je až <strong>1 308 094 € (42,2 %)</strong> v skutočnosti <strong>vratka nepoužitej dotácie z Environmentálneho fondu</strong> (riadok 440, kód 719014) a 1 661 906 € samotná stavba kanalizácie. Na všetky ostatné investície v obci mimo kanalizácie zostáva v roku 2027 len <strong>16 000 €</strong>. Súčasne bežné výdavky samotnej obce vyskočili oproti minuloročnému výhľadu o <strong>+87 824 €</strong> (na 641 312 €) — ťahané najmä mzdami úradu (+22,7 %), opravami MK/chodníkov (66 tis. €) a odvozom odpadu (+30 %).
    </p>
  </div>

  <!-- 1. KPI PREHĽAD -->
  <section id="prehlad" style="margin-bottom:2.75rem; scroll-margin-top: 130px;">
    <h2 style="margin:0 0 0.35rem; color:var(--breza-900);">Kľúčové ukazovatele rozpočtu 2027</h2>
    <p style="margin:0 0 1.25rem; color:var(--muted);">Základné čísla z kompletného výdavkového a príjmového návrhu zverejneného 23. 11. 2026.</p>

    <div class="kpi-grid">
      <div class="kpi-card">
        <div class="kpi-label">Celkové výdavky 2027</div>
        <div class="kpi-value">5 026 654 €</div>
        <span class="kpi-delta delta-info">Bežné 1,92 mil. + Kap. 3,10 mil. €</span>
        <div class="kpi-sub">Bežný prebytok klesá na tesných <strong>18 000 €</strong> (v 2028: 86 tis. €, v 2029: 123 tis. €).</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-label">Bežné výdavky – Obec</div>
        <div class="kpi-value">641 312 €</div>
        <span class="kpi-delta delta-danger">+87 824 € vs. výhľad z 10/2025</span>
        <div class="kpi-sub">+55 066 € (+9,4 %) vs. P26 &bull; +88 602 € (+16,0 %) vs. 1. rozp. 2026. V 2028 pád o -59 920 €.</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-label">Mzdy a odvody (610 + 620)</div>
        <div class="kpi-value">286 155 €</div>
        <span class="kpi-delta delta-danger">+52 897 € (+22,7 % r/r)</span>
        <div class="kpi-sub">+40,3 % oproti roku 2024. Osobné príplatky na OcÚ skáču z reálnych 31,8 tis. € na 55 000 € (+73 %).</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-label">Reálne investície mimo kanalizácie</div>
        <div class="kpi-value">16 000 €</div>
        <span class="kpi-delta delta-warn">0,5 % z kapitálového rozpočtu</span>
        <div class="kpi-sub">10 000 € nové VO &bull; 3 500 € PD ZŠ &bull; 2 500 € odpady (pozemky + PD). Rekonštrukcia ZŠ (50 tis. €) = 0 €.</div>
      </div>

      <div class="kpi-card">
        <div class="kpi-label">Čerpanie investícií v 2026</div>
        <div class="kpi-value">0,58 %</div>
        <span class="kpi-delta delta-danger">18 087 € z 3 116 300 €</span>
        <div class="kpi-sub">Na kanalizáciu sa v 2026 minulo len 618 €. Celý balík sa presúva do 2027 + vlastný RF rastie na 115 tis. €.</div>
      </div>
    </div>
  </section>

  <!-- 2. PRÍPAD INVESTÍCIÍ A KANALIZÁCIE -->
  <section id="kanalizacia" style="margin-bottom:2.75rem; scroll-margin-top: 130px;">
    <h2 style="margin:0 0 0.35rem; color:var(--breza-900);">Rozklad kapitálových výdavkov 2027 (3 103 000 €)</h2>
    <p style="margin:0 0 1.25rem; color:var(--muted);">Čo sa skutočne skrýva za trojmiliónovým číslom v kapitálovom rozpočte? Detail riadkov 421–666 ukazuje, že takmer polovica je vrátenie dotácie a vlastná spoluúčasť vyčerpá rezervný fond obce.</p>

    <div class="card">
      <h3>Štruktúra všetkých kapitálových výdavkov 2027 (100 % = 3 103 000 €)</h3>
      <p class="card-sub">Poznámka: V príjmovej časti (322 002) je 2,97 mil. € z EF mylne označených ako „rozšírenie vodovodu“, ide však o splaškovú kanalizáciu.</p>
      <div class="stacked-bar square" role="img" aria-label="Rozdelenie kapitálových výdavkov 2027: 53,6 % Stavba EF, 42,2 % Vratka EF, 3,8 % RF, 0,5 % Ostatné">
        <div class="stacked-seg" style="width:53.56%; background:var(--breza-800);" title="Splašková kanalizácia z EF: 1 661 905,69 €">53,6 % Stavba (EF)</div>
        <div class="stacked-seg" style="width:42.16%; background:var(--danger);" title="Vratka dotácie EF: 1 308 094,31 €">42,2 % Vratka EF</div>
        <div class="stacked-seg" style="width:3.77%; background:#d97706;" title="Vlastné zdroje RF + PD kanalizácie: 117 000 €">3,8 %</div>
        <div class="stacked-seg" style="width:0.51%; background:var(--breza-500);" title="Ostatné investície obce: 16 000 €"></div>
      </div>
      <div class="legend-grid">
        <div class="legend-item"><span class="legend-dot" style="background:var(--breza-800);"></span><span><strong>Stavba kanalizácie (EF, r. 436):</strong> 1 661 906 €</span></div>
        <div class="legend-item"><span class="legend-dot" style="background:var(--danger);"></span><span><strong>Vratka dotácie EF (r. 440):</strong> 1 308 094 €</span></div>
        <div class="legend-item"><span class="legend-dot" style="background:#d97706;"></span><span><strong>Rezervný fond + PD kanalizácie:</strong> 117 000 € (z toho RF 115 tis. €)</span></div>
        <div class="legend-item"><span class="legend-dot" style="background:var(--breza-500);"></span><span><strong>Všetky ostatné investície obce:</strong> 16 000 € (VO, PD ZŠ, odpady)</span></div>
      </div>
    </div>
  </section>

  <!-- 3. GRAFY A BUBLINA 630 -->
  <section id="grafy" style="margin-bottom:2.75rem; scroll-margin-top: 130px;">
    <h2 style="margin:0 0 0.35rem; color:var(--breza-900);">Vizuálne porovnanie trendov a rozklad 58,6-tisícovej „bubliny“</h2>
    <p style="margin:0 0 1.25rem; color:var(--muted);">Prečo bežné výdavky v roku 2027 vyskakujú a v roku 2028 padajú o takmer 60 tis. €? Kompletný rozklad všetkých 21 funkčných sekcií kategórie 630.</p>

    <div class="grid-2" style="gap: 1.2rem;">
      <div class="card">
        <h3>Bežné výdavky – Obec (bez ZŠ s MŠ)</h3>
        <p class="card-sub">Prudký vrchol v 2027 (+16 % vs. 1. rozp. 2026) a pokles o -59 920 € v 2028</p>
        <div class="bar-list">
          <div class="bar-row"><span class="bar-label">Plnenie 2024</span><div class="bar-track"><div class="bar-fill muted" style="width:90.6%"></div></div><span class="bar-val">580 916 €</span></div>
          <div class="bar-row"><span class="bar-label">Plnenie 2025</span><div class="bar-track"><div class="bar-fill muted" style="width:85.5%"></div></div><span class="bar-val">548 607 €</span></div>
          <div class="bar-row"><span class="bar-label">1. rozp. 2026</span><div class="bar-track"><div class="bar-fill primary" style="width:86.2%"></div></div><span class="bar-val">552 710 €</span></div>
          <div class="bar-row"><span class="bar-label">Predp. 2026</span><div class="bar-track"><div class="bar-fill warn" style="width:91.4%"></div></div><span class="bar-val">586 247 €</span></div>
          <div class="bar-row"><span class="bar-label">Návrh 2027</span><div class="bar-track"><div class="bar-fill danger" style="width:100%"></div></div><span class="bar-val">641 312 €</span></div>
          <div class="bar-row"><span class="bar-label">Výhľad 2028</span><div class="bar-track"><div class="bar-fill primary" style="width:90.7%"></div></div><span class="bar-val">581 392 €</span></div>
          <div class="bar-row"><span class="bar-label">Výhľad 2029</span><div class="bar-track"><div class="bar-fill primary" style="width:92.0%"></div></div><span class="bar-val">589 856 €</span></div>
        </div>
      </div>

      <div class="card">
        <h3>Kde vzniká -58 572 € prepad v kat. 630 (2027 &rarr; 2028)?</h3>
        <p class="card-sub">Najväčšie jednorazové „bubliny“ v prevádzkových výdavkoch roku 2027</p>
        <div class="bar-list">
          <div class="bar-row"><span class="bar-label">Cesty/chod. 04.5.1</span><div class="bar-track"><div class="bar-fill danger" style="width:100%"></div></div><span class="bar-val">-33 568 €</span></div>
          <div class="bar-row"><span class="bar-label">Úrad OcÚ 0111</span><div class="bar-track"><div class="bar-fill warn" style="width:24.7%"></div></div><span class="bar-val">-8 280 €</span></div>
          <div class="bar-row"><span class="bar-label">Kanal. súťaže 05.2</span><div class="bar-track"><div class="bar-fill warn" style="width:19.7%"></div></div><span class="bar-val">-6 600 €</span></div>
          <div class="bar-row"><span class="bar-label">CVČ súťaže 09.5</span><div class="bar-track"><div class="bar-fill danger" style="width:14.9%"></div></div><span class="bar-val">-5 000 €</span></div>
          <div class="bar-row"><span class="bar-label">Záplavy 04.2.1</span><div class="bar-track"><div class="bar-fill primary" style="width:10.4%"></div></div><span class="bar-val">-3 500 €</span></div>
          <div class="bar-row"><span class="bar-label">Hasiči 03.2.0</span><div class="bar-track"><div class="bar-fill primary" style="width:8.6%"></div></div><span class="bar-val">-2 900 €</span></div>
          <div class="bar-row"><span class="bar-label">Odpady 05.1.0</span><div class="bar-track"><div class="bar-fill purple" style="width:14.9%"></div></div><span class="bar-val">+5 000 €</span></div>
        </div>
      </div>

      <div class="card">
        <h3>Osobné príplatky OcÚ (612001) vs. realita</h3>
        <p class="card-sub">Dva roky po sebe realita ~31,8 tis. €, no návrh pýta 55–57 tis. €</p>
        <div class="bar-list">
          <div class="bar-row"><span class="bar-label">Plnenie 2024</span><div class="bar-track"><div class="bar-fill muted" style="width:45.2%"></div></div><span class="bar-val">25 778 €</span></div>
          <div class="bar-row"><span class="bar-label">Plnenie 2025</span><div class="bar-track"><div class="bar-fill muted" style="width:55.8%"></div></div><span class="bar-val">31 782 €</span></div>
          <div class="bar-row"><span class="bar-label">1. rozp. 2026</span><div class="bar-track"><div class="bar-fill warn" style="width:87.7%"></div></div><span class="bar-val">50 000 €</span></div>
          <div class="bar-row"><span class="bar-label">Predp. 2026</span><div class="bar-track"><div class="bar-fill primary" style="width:55.8%"></div></div><span class="bar-val">31 800 €</span></div>
          <div class="bar-row"><span class="bar-label">Návrh 2027</span><div class="bar-track"><div class="bar-fill danger" style="width:96.5%"></div></div><span class="bar-val">55 000 €</span></div>
          <div class="bar-row"><span class="bar-label">Výhľad 2028–29</span><div class="bar-track"><div class="bar-fill danger" style="width:100%"></div></div><span class="bar-val">57 000 €</span></div>
        </div>
      </div>

      <div class="card">
        <h3>Odpadové hospodárstvo (05.1.0 spolu)</h3>
        <p class="card-sub">Odvoz odpadu rastie o +30 % za rok (z 50 tis. € na 65 tis. € až 75 tis. €)</p>
        <div class="bar-list">
          <div class="bar-row"><span class="bar-label">Plnenie 2024</span><div class="bar-track"><div class="bar-fill muted" style="width:77.4%"></div></div><span class="bar-val">62 250 €</span></div>
          <div class="bar-row"><span class="bar-label">Plnenie 2025</span><div class="bar-track"><div class="bar-fill muted" style="width:58.3%"></div></div><span class="bar-val">46 906 €</span></div>
          <div class="bar-row"><span class="bar-label">1. rozp. 2026</span><div class="bar-track"><div class="bar-fill primary" style="width:67.4%"></div></div><span class="bar-val">54 208 €</span></div>
          <div class="bar-row"><span class="bar-label">Predp. 2026</span><div class="bar-track"><div class="bar-fill primary" style="width:70.4%"></div></div><span class="bar-val">56 651 €</span></div>
          <div class="bar-row"><span class="bar-label">Návrh 2027</span><div class="bar-track"><div class="bar-fill warn" style="width:86.9%"></div></div><span class="bar-val">69 920 €</span></div>
          <div class="bar-row"><span class="bar-label">Výhľad 2028</span><div class="bar-track"><div class="bar-fill danger" style="width:93.2%"></div></div><span class="bar-val">74 920 €</span></div>
          <div class="bar-row"><span class="bar-label">Výhľad 2029</span><div class="bar-track"><div class="bar-fill danger" style="width:100%"></div></div><span class="bar-val">80 420 €</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. 10 OTÁZNYCH VÝDAVKOV -->
  <section id="zistenia" style="margin-bottom:2.75rem; scroll-margin-top: 130px;">
    <h2 style="margin:0 0 0.35rem; color:var(--breza-900);">10 najotáznejších výdavkov pre obecné zastupiteľstvo</h2>
    <p style="margin:0 0 1.15rem; color:var(--muted);">Kompletný výber zistení zo všetkých 55 funkčných sekcií. Filtrujte podľa priority a využite konkrétne otázky priamo na rokovaní OZ.</p>

    <div class="filter-bar" role="group" aria-label="Filter závažnosti">
      <button type="button" class="filter-btn active" data-filter="all">Všetky (10)</button>
      <button type="button" class="filter-btn" data-filter="high">Vysoká priorita (5)</button>
      <button type="button" class="filter-btn" data-filter="med">Stredná priorita (4)</button>
      <button type="button" class="filter-btn" data-filter="tech">Chyby a nezrovnalosti (1)</button>
    </div>

    <div class="findings-grid" id="findingsGrid">
      <article class="finding sev-high" data-sev="high">
        <div class="finding-head">
          <h3>1. Kanalizácia: 1,31 mil. € vratka EF, 0,58 % čerpanie a 115 tis. € z rezervného fondu</h3>
          <span class="status-badge status-rejected">Vysoká priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>Stavba (r. 436):</strong> 1 661 906 €</span>
          <span><strong>Vratka EF (r. 440):</strong> 1 308 094 € (44 %)</span>
          <span><strong>RF obce (r. 438+439):</strong> 60,9 tis. &rarr; 115 tis. € (+89 %)</span>
        </div>
        <p>V roku 2026 sa z 3,116 mil. € investícií vyčerpalo len 18 087 € (0,58 %). Celá 2,97-miliónová dotácia z 12/2024 sa opäť presúva — pričom 1,31 mil. € ide na vrátenie štátu, ale spoluúčasť z obecného rezervného fondu vyskočila na 115 000 € (takmer celý RF). Zároveň je v sekcii opäť <strong>5 000 € na verejnú súťaž</strong> (r. 429), hoci sa platila už v 2025 (4 305 €).</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Prečo sa financie na kanalizáciu nevyčerpali v roku 2026, aký je záväzný termín EF, prečo rastie spoluúčasť z RF o +54 100 € a načo je ďalších 5 000 € na súťaž?</div>
      </article>

      <article class="finding sev-high" data-sev="high">
        <div class="finding-head">
          <h3>2. Mzdy a osobné príplatky OcÚ (+52 897 € / +22,7 % r/r)</h3>
          <span class="status-badge status-rejected">Vysoká priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>611 Platy:</strong> 123 tis. &rarr; 145 tis. € (+17,9 %)</span>
          <span><strong>612001 Príplatky:</strong> 31,8 tis. &rarr; 55 tis. € (+73 %)</span>
          <span><strong>642014 Stravné:</strong> 7,6 tis. &rarr; 9,38 tis. € (+23 %)</span>
        </div>
        <p>Mzdové náklady obce (610 + 620) stúpajú z 233 259 € na <strong>286 155 €</strong> (+40,3 % oproti roku 2024). Osobný príplatok bol dva roky po sebe reálne 31 800 €, napriek tomu sa v rozpočte žiada 55 000 € (v 2028–2029 až 57 000 €), čo vytvára 23-tisícovú rezervu.</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Prijíma obec nových zamestnancov, alebo ide o nadhodnotenú mzdovú rezervu?</div>
      </article>

      <article class="finding sev-high" data-sev="high">
        <div class="finding-head">
          <h3>3. Opravy ciest a chodníkov: +278 % v 2026 a 6&times; viac na materiál v 2027</h3>
          <span class="status-badge status-rejected">Vysoká priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>635006 Opravy:</strong> Plán 26: 16 tis. &rarr; P26: 60,5 tis. &rarr; 2027: 40 tis. €</span>
          <span><strong>633 Materiál:</strong> P26: 4 364 € &rarr; 2027: 26 100 € (6&times;)</span>
          <span><strong>Značenie (r. 382):</strong> 0 € &rarr; 4 000 €</span>
        </div>
        <p>Sekcia 04.5.1 (630) tvorí viac ako polovicu prevádzkovej „bubliny“ medzi 2027 (66 068 €) a 2028 (32 500 €). V roku 2026 sa opravy prečerpali o +44,5 tis. € a na rok 2027 vyskakuje materiál na 26 100 € (vrátane 4 000 € na dopravné značky pri realite 0 € v 2025–2026). Kapitálové výdavky na cesty/cyklotrasu sú pritom <strong>0 €</strong>.</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Ktoré konkrétne úseky sa opravili za 60,5 tis. € v 2026, aký materiál za 26,1 tis. € (a značky za 4 000 €) sa kupuje v 2027 a prečo nejde o kapitálový projekt?</div>
      </article>

      <article class="finding sev-high" data-sev="high">
        <div class="finding-head">
          <h3>4. Prečerpania na OcÚ v 2026: Interiér (7,5&times;), Reprezentačné (5&times;), IT (15&times;), Odmeny (2&times;)</h3>
          <span class="status-badge status-rejected">Vysoká priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>633001 Interiér:</strong> 800 &rarr; 6 000 € (P26) + 5 000 € (2027)</span>
          <span><strong>633016 Reprez.:</strong> 1 200 &rarr; 6 000 €</span>
          <span><strong>614 Odmeny:</strong> 5 000 &rarr; 10 000 €</span>
          <span><strong>633002 IT:</strong> 200 &rarr; 3 000 €</span>
        </div>
        <p>V roku 2026 došlo na obecnom úrade k sérii vysokých prečerpaní bez zjavného vysvetlenia. Celková položka materiálu na úrade (633) vyskočila z 13 184 € na 25 847 €. Navyše odmeny poslancov a komisií (r. 107) stúpli z 4 350 € (2025) na 7 300 € (P26) a trvalo na <strong>7 000 € (+61 %)</strong>.</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Predložiť faktúry za 6 000 € na reprezentačné, 6 000 € (+ ďalších 5 000 €) na interiérové vybavenie, 3 000 € na IT a zdôvodniť dvojnásobné odmeny zamestnancom.</div>
      </article>

      <article class="finding sev-high" data-sev="high">
        <div class="finding-head">
          <h3>5. Skok odvozu odpadu o +30 % (na 65 000 €) &rarr; riziko drahších smetí</h3>
          <span class="status-badge status-rejected">Vysoká priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>637004 Odvoz:</strong> 39,9 tis. (25) &rarr; 50 tis. (26) &rarr; 65 tis. € (27)</span>
          <span><strong>Výhľad 2029:</strong> 75 000 € (sekcia 80 420 €)</span>
        </div>
        <p>Náklady na odvoz komunálneho odpadu stúpajú medziročne o <strong>+15 000 €</strong> a poplatok za uloženie TKO o +20 % (na 3 000 €). V investíciách pritom chýbajú opatrenia na zníženie objemu odpadu (zberný dvor s váhou, kompostáreň — len 2 500 € na pozemky/PD).</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Na základe akého dodatku zdražuje odvoz odpadu o rovných 30 %, aké kroky obec robí na zníženie tonáže?</div>
      </article>

      <article class="finding sev-med" data-sev="med">
        <div class="finding-head">
          <h3>6. Školské zariadenia z obecnej kasy: Jedáleň (+66 %), ŠKD (+51 %), Súťaže (60&times;)</h3>
          <span class="status-badge" style="background:var(--warn-bg); color:var(--warn); border:1px solid var(--warn-border);">Stredná priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>OK ZŠS (r. 673):</strong> 43 tis. &rarr; 71,2 tis. € (+65,6 %)</span>
          <span><strong>ŠKD OK (r. 656):</strong> 29,4 tis. &rarr; 44,5 tis. € (+51,4 %)</span>
          <span><strong>Súťaže (r. 658):</strong> 100 € &rarr; 6 000 € (60&times;)</span>
        </div>
        <p>Kým štátne dotácie na ZŠ/MŠ rastú mierne, originálne kompetencie platené obcou skáču o vyše 43-tisíc eur. Položka Konkurzy a súťaže v CVČ/ŠKD je ukážkovo nafúknutá (realita 97,50 € v 2025 a 100 € v 2026 vs. plán 6 000 €). Z investícií zároveň zmizla <strong>rekonštrukcia ZŠ (50 000 € &rarr; 0 €)</strong>, hoci sa opäť platí 3 500 € za PD ZŠ (10 000 € sa platilo už v 2024).</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Požiadať vedenie ZŠ s MŠ o rozpis nárastu OK v jedálni a ŠKD, vysvetliť 6 000 € na súťaže a aký je dôvod zrušenia rekonštrukcie ZŠ.</div>
      </article>

      <article class="finding sev-med" data-sev="med">
        <div class="finding-head">
          <h3>7. Zdvojnásobená dotácia pre DHZ Brezovica (5 000 €) a skoky v Športe</h3>
          <span class="status-badge" style="background:var(--warn-bg); color:var(--warn); border:1px solid var(--warn-border);">Stredná priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>DHZ (r. 258):</strong> 0 &rarr; 1 tis. &rarr; 2,5 tis. &rarr; 5 000 € (2028: 1 tis.)</span>
          <span><strong>Futbal (r. 529):</strong> Plán 11 tis. &rarr; P26: 14,45 tis. &rarr; 27: 12 tis. €</span>
          <span><strong>Plávanie/lyž.:</strong> 3 tis. &rarr; 4,76 tis. (P26) &rarr; 4,5 tis. €</span>
        </div>
        <p>Dotácia pre DHZ Brezovica sa oproti roku 2026 zdvojnásobuje na 5 000 € (v 2028 opäť 1 000 €). V športe sa rozpočet v 2026 prečerpal o +32,6 % (futbal +3 450 €, tabuľa za 2 037 € mimo plánu). Na rok 2027 pribudlo 600 € na verejné obstarávanie ihriska pri ZŠ (r. 520), ale na samotnú stavbu (r. 534) je <strong>0 €</strong>.</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Na aký účel ide jednorazová 5-tisícová dotácia pre DHZ a prečo obec platí obstarávanie ihriska pri ZŠ bez peňazí na jeho realizáciu?</div>
      </article>

      <article class="finding sev-med" data-sev="med">
        <div class="finding-head">
          <h3>8. Traktor, vozidlá a réžia úradu (úradovňa 12 tis., členské 8 tis.)</h3>
          <span class="status-badge" style="background:var(--warn-bg); color:var(--warn); border:1px solid var(--warn-border);">Stredná priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>634 Autá+Traktor:</strong> 6,7 tis. (25) &rarr; 12,2 tis. € (27)</span>
          <span><strong>641009 Úradovňa:</strong> 5,8 tis. (24) &rarr; 12 000 €</span>
          <span><strong>642006 Členské:</strong> 3,5 tis. (24) &rarr; 8 000 € (+131 %)</span>
        </div>
        <p>Nafta pre traktor stúpa z 3 000 € na 5 000 € (do 2029 až 6 000 €), servis traktora na 2 500 € a servis áut v 2026 vyskočil 5-násobne (2 500 €). Schválený projekt nového traktora za 53 990 € (40 tis. € dotácia EF) pritom v rozpočte vôbec nie je (r. 123 = 0 €). Všeobecné služby OcÚ (revízie, pranie) rastú o +114 % na 3 000 €.</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Kde je zaúčtovaný schválený traktor, prečo prudko rastie spotreba nafty a servisu a z čoho presne sa skladá 8 000 € členských príspevkov a 12 000 € za úradovňu?</div>
      </article>

      <article class="finding sev-med" data-sev="med">
        <div class="finding-head">
          <h3>9. Verejné osvetlenie (údržba 6,7&times;), Plyn v KD (3&times;) a Cintoríny</h3>
          <span class="status-badge" style="background:var(--warn-bg); color:var(--warn); border:1px solid var(--warn-border);">Stredná priorita</span>
        </div>
        <div class="metric-strip">
          <span><strong>Údržba VO (r. 481):</strong> Plán 1,5 tis. &rarr; P26: 10 000 €</span>
          <span><strong>Plyn KD (r. 554):</strong> Plán 1 000 &rarr; P26: 3 100 &rarr; 27: 3 000 €</span>
          <span><strong>Cintorín mat. (r. 602):</strong> Plán 500 &rarr; P26: 3 300 &rarr; 27: 2 000 €</span>
        </div>
        <p>Údržba verejného osvetlenia sa po 22,6-tisícovom roku 2025 znova masívne prečerpala v roku 2026 (10 000 €) a v 2027 pribúda 10 000 € na nové stavby VO. V kultúrnom dome (08.2.0) vyskočil plyn na trojnásobok plánu a na kultúrne podujatia ide paušálne 17 000 € bez bližšieho rozpisu.</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Prečo obec platí trojnásobok za plyn v KD a opakovane 10–22 tis. € za údržbu verejného osvetlenia? Aká lokalita dostane nové VO za 10 000 €?</div>
      </article>

      <article class="finding sev-tech" data-sev="tech">
        <div class="finding-head">
          <h3>10. Priama chyba v sčítaní (r. 686) a chybný názov 2,97-mil. dotácie</h3>
          <span class="status-badge status-discussion">Chyba v dokumente</span>
        </div>
        <div class="metric-strip">
          <span><strong>10.1.2 (r. 686, P26):</strong> Uvedené 650 € vs. skutočnosť 1 150 €</span>
          <span><strong>Príjmy (322 002):</strong> „vodovod“ namiesto „kanalizácia“</span>
        </div>
        <p>V sekcii 10.1.2 (Invalidita a ŤZP) je v stĺpci predpoklad 2026 súčet <strong>650 €</strong>, hoci súčet podpoložiek 630 (600 €) + 640 (550 €, vrátane 500 € pre NO Terézia) je <strong>1 150 €</strong> (chýba 500 €). V príjmovej časti je 2,97-miliónová dotácia z EF na kanalizáciu chybne označená ako <em>„rozšírenie vodovodu“</em>. Zrejmé preklepy sú aj v r. 704 (chybný popis na súčte seniorov).</p>
        <div class="question-box"><strong>Otázka pre OZ:</strong> Pred schválením rozpočtu opraviť matematickú chybu v sekcii 10.1.2, preklepy v popisoch a nesprávny názov dotácie v príjmovej časti.</div>
      </article>
    </div>
  </section>

  <!-- 5. KOMPLETNÁ TABUĽKA -->
  <section id="tabulka" style="margin-bottom:2.75rem; scroll-margin-top: 130px;">
    <h2 style="margin:0 0 0.35rem; color:var(--breza-900);">Kompletný prehľad výdavkov (všetky overené sekcie a položky v €)</h2>
    <p style="margin:0 0 1.15rem; color:var(--muted);">Prepínajte medzi kompletným súhrnom všetkých funkčných oblastí a detailom všetkých kľúčových/otáznych položiek. Sumy sú zaokrúhlené na celé eurá.</p>

    <div class="table-controls">
      <input type="search" id="tableSearch" class="search-input" placeholder="Hľadať kód, oblasť alebo položku (napr. kanalizácia, vratky, odpad, DHZ, 612001)..." aria-label="Vyhľadávanie v tabuľke">
      <div class="tab-group" role="group" aria-label="Prepínač tabuľky">
        <button type="button" class="tab-btn active" data-view="all">Všetko</button>
        <button type="button" class="tab-btn" data-view="summary">Súhrn + Funkčné oblasti</button>
        <button type="button" class="tab-btn" data-view="flagged">Len otázne výkyvy</button>
      </div>
    </div>

    <div class="table-wrap">
      <table id="budgetTable" class="data-table">
        <thead>
          <tr>
            <th>Kód / Riadok</th>
            <th>Názov položky / Funkčnej oblasti</th>
            <th>2024</th>
            <th>2025</th>
            <th>1. rozp. 26</th>
            <th>Predp. 26</th>
            <th>Návrh 2027</th>
            <th>Výhľad 28</th>
            <th>Výhľad 29</th>
            <th>Zmena / Poznámka</th>
          </tr>
        </thead>
        <tbody>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>SPOLU</td><td>CELKOVÉ VÝDAVKY OBCE (600 + 700 + 800)</td>
            <td>1 708 444</td><td>1 974 425</td><td>4 965 036</td><td>1 845 133</td><td>5 026 654</td><td>1 981 960</td><td>1 955 590</td>
            <td><span class="tag up-high">+172,4 % vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="summary" data-flag="1">
            <td>600 – Obec</td><td>Bežné výdavky – obec bez ZŠ (610 + 620 + 630 + 640)</td>
            <td>580 916</td><td>548 607</td><td>552 710</td><td>586 247</td><td><strong>641 312</strong></td><td>581 392</td><td>589 856</td>
            <td><span class="tag up-high">+9,4 % (+16 % vs R26)</span></td>
          </tr>
          <tr class="highlight-row" data-cat="summary" data-flag="1">
            <td>610</td><td>&nbsp;&nbsp;↳ Mzdy a platy obce spolu</td>
            <td>148 723</td><td>167 998</td><td>183 960</td><td>168 930</td><td><strong>209 180</strong></td><td>211 250</td><td>213 400</td>
            <td><span class="tag up-high">+23,8 % vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="summary" data-flag="1">
            <td>620</td><td>&nbsp;&nbsp;↳ Odvody do poisťovní spolu</td>
            <td>55 235</td><td>61 910</td><td>75 189</td><td>64 329</td><td><strong>76 975</strong></td><td>77 937</td><td>79 388</td>
            <td><span class="tag up-high">+19,7 % vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="summary" data-flag="1">
            <td>630</td><td>&nbsp;&nbsp;↳ Prevádzkové výdavky (tovary a služby)</td>
            <td>323 877</td><td>275 430</td><td>233 911</td><td><strong>300 488</strong></td><td><strong>298 627</strong></td><td>240 056</td><td>243 918</td>
            <td><span class="tag up-med">+27,7 % vs R26 (-20 % v 28)</span></td>
          </tr>
          <tr data-cat="summary" data-flag="0">
            <td>640</td><td>&nbsp;&nbsp;↳ Bežné transfery spolu</td>
            <td>53 081</td><td>43 269</td><td>59 650</td><td>52 500</td><td>56 530</td><td>52 150</td><td>53 150</td>
            <td><span class="tag flat">+7,7 % vs P26</span></td>
          </tr>
          <tr data-cat="summary" data-flag="0">
            <td>600 – ZŠ</td><td>Bežné výdavky – ZŠ s MŠ, ŠJ, ŠKD spolu</td>
            <td>1 003 702</td><td>1 131 569</td><td>1 296 026</td><td>1 240 799</td><td>1 282 342</td><td>1 341 368</td><td>1 355 534</td>
            <td><span class="tag flat">+3,3 % vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="summary" data-flag="1">
            <td>700 / 710</td><td>Kapitálové výdavky spolu (vrátane vratky EF)</td>
            <td>123 826</td><td>144 249</td><td>3 116 300</td><td><strong>18 087</strong></td><td><strong>3 103 000</strong></td><td>59 200</td><td>10 200</td>
            <td><span class="tag up-high">0,58 % čerpanie v 26</span></td>
          </tr>
          <tr data-cat="summary" data-flag="0">
            <td>800</td><td>Výdavkové finančné operácie (vrátenie zábezpeky VO)</td>
            <td>0</td><td>150 000</td><td>0</td><td>0</td><td>0</td><td>0</td><td>0</td>
            <td><span class="tag flat">len v 2025</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>0111 (r. 1–125)</td><td>Správa obce – bežné spolu (+ kapitálové 0 € v 2027, 25 tis. € v 2028)</td>
            <td>328 736</td><td>304 177</td><td>346 478</td><td>330 305</td><td><strong>378 237</strong></td><td>373 511</td><td>377 519</td>
            <td><span class="tag up-med">+14,5 % vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 3 / 611</td><td>Tarifný, osobný a základný plat OcÚ (KZ 41)</td>
            <td>117 713</td><td>123 844</td><td>125 000</td><td>123 000</td><td><strong>145 000</strong></td><td>145 000</td><td>147 000</td>
            <td><span class="tag up-high">+17,9 % (+22 tis. €)</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 6 / 612001</td><td>Osobný príplatok OcÚ (KZ 41)</td>
            <td>25 778</td><td>31 782</td><td>50 000</td><td>31 800</td><td><strong>55 000</strong></td><td>57 000</td><td>57 000</td>
            <td><span class="tag up-high">+73,0 % (+23,2 tis. €)</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 9 / 614</td><td>Odmeny zamestnancom OcÚ (KZ 41)</td>
            <td>2 500</td><td>4 000</td><td>5 000</td><td><strong>10 000</strong></td><td>5 000</td><td>5 000</td><td>5 000</td>
            <td><span class="tag up-high">2&times; plán v 2026</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 58 / 633001</td><td>Interiérové vybavenie OcÚ</td>
            <td>1 482</td><td>720</td><td>800</td><td><strong>6 000</strong></td><td><strong>5 000</strong></td><td>500</td><td>500</td>
            <td><span class="tag up-high">7,5&times; v 26 / 6,3&times; v 27</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 59 / 633002</td><td>Výpočtová technika OcÚ</td>
            <td>0</td><td>29</td><td>200</td><td><strong>3 000</strong></td><td>200</td><td>200</td><td>200</td>
            <td><span class="tag up-high">15&times; plán v 2026</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 71–72 / 633016</td><td>Reprezentačné (OcÚ 6 000 € + poslanci 300 € v P26)</td>
            <td>2 288</td><td>675</td><td>1 350</td><td><strong>6 300</strong></td><td>1 350</td><td>1 350</td><td>1 350</td>
            <td><span class="tag up-high">5&times; plán v 2026</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 78 / 634002</td><td>Servis a údržba Ford, Kamiq</td>
            <td>387</td><td>628</td><td>500</td><td><strong>2 500</strong></td><td>500</td><td>500</td><td>500</td>
            <td><span class="tag up-med">5&times; plán v 2026</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 81 / 634001</td><td>Pohonné hmoty – Traktor</td>
            <td>2 099</td><td>2 735</td><td>3 500</td><td>3 000</td><td><strong>5 000</strong></td><td>5 500</td><td>6 000</td>
            <td><span class="tag up-high">+66,7 % vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 83 / 634002</td><td>Servis a údržba – Traktor</td>
            <td>37</td><td>282</td><td>2 000</td><td><strong>2 855</strong></td><td><strong>2 500</strong></td><td>1 500</td><td>1 500</td>
            <td><span class="tag up-med">9&times; vs 2025</span></td>
          </tr>
          <tr data-cat="detail" data-flag="1">
            <td>r. 92 / 635011</td><td>Údržba softvéru</td>
            <td>1 136</td><td>2 055</td><td>1 700</td><td><strong>3 400</strong></td><td>1 900</td><td>1 900</td><td>1 900</td>
            <td><span class="tag up-med">2&times; plán v 2026</span></td>
          </tr>
          <tr data-cat="detail" data-flag="0">
            <td>r. 97 / 637003</td><td>Propagácia, reklama, inzercia</td>
            <td>11 230</td><td>15 746</td><td>5 000</td><td>5 000</td><td>5 000</td><td>5 000</td><td>5 000</td>
            <td><span class="tag flat">stabilné</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 98 / 637004</td><td>Všeobecné služby OcÚ (revízie, pranie)</td>
            <td>645</td><td>974</td><td>1 400</td><td>1 400</td><td><strong>3 000</strong></td><td>2 000</td><td>2 000</td>
            <td><span class="tag up-high">+114,3 %</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 107 / 637026</td><td>Odmeny poslanci a členovia komisií</td>
            <td>4 400</td><td>4 350</td><td>5 000</td><td><strong>7 300</strong></td><td><strong>7 000</strong></td><td>7 000</td><td>7 000</td>
            <td><span class="tag up-high">+60,9 % vs 2025</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 114 / 641009</td><td>Spoločná úradovňa</td>
            <td>5 823</td><td>9 600</td><td>8 200</td><td><strong>12 000</strong></td><td><strong>12 000</strong></td><td>12 000</td><td>12 000</td>
            <td><span class="tag up-med">+46,3 % vs R26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 115 / 642006</td><td>Členské príspevky (ZMOS, ZMOHO, RVC, A-SEVER...)</td>
            <td>3 464</td><td>4 098</td><td>5 000</td><td>6 650</td><td><strong>8 000</strong></td><td>8 000</td><td>8 000</td>
            <td><span class="tag up-med">+131 % vs 2024</span></td>
          </tr>
          <tr data-cat="detail" data-flag="1">
            <td>r. 118 / 642014</td><td>Príspevok na stravovanie zamestnancov</td>
            <td>5 381</td><td>6 128</td><td>7 500</td><td>7 600</td><td><strong>9 380</strong></td><td>10 000</td><td>10 000</td>
            <td><span class="tag up-med">+23,4 %</span></td>
          </tr>
          <tr data-cat="detail" data-flag="1">
            <td>r. 123–124 / 710</td><td>Kapitálové 0111: Traktor (0 €) + PD budova 43 (25 tis. € až v 2028)</td>
            <td>0</td><td>0</td><td>8 000</td><td>0</td><td><strong>0</strong></td><td><strong>25 000</strong></td><td>0</td>
            <td><span class="tag up-med">odsunuté na 2028</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="0">
            <td>01.1.2 (r. 126)</td><td>Finančná a rozpočtová oblasť (hl. kontrolór, audit, banka)</td>
            <td>4 748</td><td>5 150</td><td>5 439</td><td>5 279</td><td>5 714</td><td>5 919</td><td>6 125</td>
            <td><span class="tag flat">+8,2 %</span></td>
          </tr>
          <tr data-cat="summary" data-flag="0">
            <td>01.6.0 (r. 173)</td><td>Voľby (štátny transfer KZ 111)</td>
            <td>3 402</td><td>0</td><td>1 000</td><td>3 132</td><td>1 581</td><td>0</td><td>0</td>
            <td><span class="tag flat">štátny transfer</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>03.2.0 (r. 223)</td><td>Požiarna ochrana – bežné spolu</td>
            <td>4 743</td><td>7 082</td><td>7 553</td><td>8 136</td><td><strong>10 403</strong></td><td><strong>3 503</strong></td><td>3 603</td>
            <td><span class="tag up-high">+27,9 % (pád -66 % v 28)</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 258 / 642001</td><td>Transfer OZ – DHZ Brezovica (dobrovoľní hasiči)</td>
            <td>0</td><td>1 000</td><td>2 500</td><td>2 500</td><td><strong>5 000</strong></td><td>1 000</td><td>1 000</td>
            <td><span class="tag up-high">+100 % (jednorazovo)</span></td>
          </tr>
          <tr data-cat="detail" data-flag="1">
            <td>r. 234 / 633005</td><td>Špeciálne stroje a technika PO (dotácia 71, 72j)</td>
            <td>0</td><td>0</td><td>0</td><td><strong>2 389</strong></td><td>0</td><td>0</td><td>0</td>
            <td><span class="tag flat">dotácia v 2026</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>04.2.1 (r. 366, 371)</td><td>Poľnohospodárstvo / záplavy (bežné + kap. odvodnenie 25 tis. € v 2028)</td>
            <td>12 595</td><td>763</td><td>5 300</td><td>2 800</td><td><strong>5 500</strong></td><td><strong>27 000</strong></td><td>2 000</td>
            <td><span class="tag up-med">+96 % vs P26</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>04.5.1 (r. 378–404)</td><td>Cestná doprava – opravy MK a chodníkov (bežné)</td>
            <td>15 472</td><td>38 792</td><td>30 495</td><td><strong>66 143</strong></td><td><strong>66 068</strong></td><td>32 500</td><td>27 600</td>
            <td><span class="tag up-high">2,2&times; vs R26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 380 / 633006</td><td>Materiál – Oprava chodníkov, MK</td>
            <td>4 812</td><td>1 959</td><td>11 395</td><td>2 364</td><td><strong>20 000</strong></td><td>15 000</td><td>10 000</td>
            <td><span class="tag up-high">8,5&times; vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 382 / 633006</td><td>Materiál – dopravné značenie</td>
            <td>139</td><td>0</td><td>1 000</td><td>0</td><td><strong>4 000</strong></td><td>500</td><td>500</td>
            <td><span class="tag up-high">nový skok (8&times; vs 28)</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 386 / 635006</td><td>Dodávateľská oprava chodníkov a MK</td>
            <td>8 710</td><td>34 802</td><td>16 000</td><td><strong>60 529</strong></td><td><strong>39 968</strong></td><td>15 000</td><td>15 000</td>
            <td><span class="tag up-high">3,8&times; R26 v 2026</span></td>
          </tr>
          <tr data-cat="summary" data-flag="1">
            <td>04.5.1 / 710</td><td>Cestná doprava – kapitálové (pozemky, stroje, cyklotrasa)</td>
            <td>96</td><td>38 976</td><td>5 000</td><td>10 518</td><td><strong>0</strong></td><td>6 000</td><td>10 000</td>
            <td><span class="tag up-med">0 € v 2027</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>05.1.0 (r. 407, 420)</td><td>Nakladanie s odpadmi – bežné (+ 2 500 € kap. pozemky/PD v 2027)</td>
            <td>62 250</td><td>46 906</td><td>54 208</td><td>56 651</td><td><strong>69 920</strong></td><td>74 920</td><td>80 420</td>
            <td><span class="tag up-high">+23,4 % vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 416 / 637004</td><td>Odvoz komunálneho odpadu</td>
            <td>49 228</td><td>39 925</td><td>50 000</td><td>50 000</td><td><strong>65 000</strong></td><td>70 000</td><td>75 000</td>
            <td><span class="tag up-high">+30,0 % (+15 tis. €)</span></td>
          </tr>
          <tr data-cat="detail" data-flag="1">
            <td>r. 417 / 637012</td><td>Poplatok za uloženie odpadu – TKO</td>
            <td>1 880</td><td>2 043</td><td>2 500</td><td>2 500</td><td><strong>3 000</strong></td><td>3 500</td><td>4 000</td>
            <td><span class="tag up-med">+20,0 %</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>05.2.0 (r. 423–441)</td><td>Nakladanie s odpadovými vodami – BEŽNÉ (súťaže + služby)</td>
            <td>3 871</td><td>5 345</td><td>6 400</td><td>0</td><td><strong>7 800</strong></td><td>1 200</td><td>1 200</td>
            <td><span class="tag up-med">5 000 € znova súťaž?</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>05.2.0 / 710</td><td>Nakladanie s odpadovými vodami – KAPITÁLOVÉ SPOLU</td>
            <td>97 196</td><td>69 028</td><td>3 032 100</td><td><strong>618</strong></td><td><strong>3 087 000</strong></td><td>200</td><td>200</td>
            <td><span class="tag up-high">99,5 % všetkých invest.</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 436 / 717001</td><td>Splašková kanalizácia – dotácia EF (KZ 45)</td>
            <td>0</td><td>0</td><td>1 661 906</td><td><strong>0</strong></td><td><strong>1 661 906</strong></td><td>0</td><td>0</td>
            <td><span class="tag up-med">presun z 2026</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 440 / 719014</td><td>Vratky – vrátenie časti dotácie EF (KZ 45)</td>
            <td>0</td><td>0</td><td>1 308 094</td><td><strong>0</strong></td><td><strong>1 308 094</strong></td><td>0</td><td>0</td>
            <td><span class="tag up-high">44 % dotácie sa vracia!</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 438–439 / 717001</td><td>Splašková kanalizácia – vlastné zdroje z Rezervného fondu (KZ 46)</td>
            <td>97 172</td><td>68 782</td><td>60 900</td><td><strong>0</strong></td><td><strong>115 000</strong></td><td>0</td><td>0</td>
            <td><span class="tag up-high">+88,8 % vs R26</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>06.2.0 (r. 445–462)</td><td>Rozvoj obcí (verejné priestranstvá, zeleň, ÚP 6 tis. € v P26)</td>
            <td>1 354</td><td>6 433</td><td>12 800</td><td>13 513</td><td>2 650</td><td>2 050</td><td>2 050</td>
            <td><span class="tag down-ok">ÚP ukončený v 26</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>06.4.0 (r. 470–489)</td><td>Verejné osvetlenie – bežné (12 500 €) + nové stavby (10 000 €)</td>
            <td>44 128</td><td>36 279</td><td>13 500</td><td><strong>20 224</strong></td><td><strong>22 500</strong></td><td>16 500</td><td>15 500</td>
            <td><span class="tag up-med">údržba 6,7&times; v 26 + nové VO</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>08.1.0 (r. 500–535)</td><td>Rekreačné a športové služby spolu</td>
            <td>14 925</td><td>24 475</td><td>22 803</td><td><strong>26 258</strong></td><td>22 675</td><td>22 075</td><td>22 075</td>
            <td><span class="tag up-med">+32,6 % prečerp. v 26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 529 / 642001</td><td>Transfer TJ – Futbalový klub</td>
            <td>10 000</td><td>11 000</td><td>11 000</td><td><strong>14 450</strong></td><td>12 000</td><td>12 000</td><td>12 000</td>
            <td><span class="tag up-med">+31,4 % v 2026</span></td>
          </tr>
          <tr data-cat="detail" data-flag="1">
            <td>r. 519–520 / 637002</td><td>Plávanie/lyžiarsky výcvik (4 500 €) + VO ihrisko pri ZŠ (600 €)</td>
            <td>859</td><td>3 049</td><td>3 000</td><td><strong>4 758</strong></td><td><strong>5 100</strong></td><td>4 500</td><td>4 500</td>
            <td><span class="tag up-med">ihrisko stavba = 0 €</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>08.2.0 (r. 536–577)</td><td>Kultúrne služby vrátane KD a knižnice (podujatia 17 tis. €, plyn 3 tis. €)</td>
            <td>29 751</td><td>34 185</td><td>31 770</td><td>29 740</td><td>30 700</td><td>30 250</td><td>30 700</td>
            <td><span class="tag flat">plyn KD 3&times; vs R26</span></td>
          </tr>
          <tr data-cat="summary" data-flag="0">
            <td>08.3.0 (r. 578–590)</td><td>Vysielacie služby (obecný rozhlas)</td>
            <td>8 240</td><td>10 536</td><td>1 864</td><td>1 091</td><td>864</td><td>864</td><td>864</td>
            <td><span class="tag down-ok">výrazná úspora</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>08.4.0 (r. 593–619)</td><td>Náboženské a spoločenské služby (cintoríny, dom smútku)</td>
            <td>9 332</td><td>34 642</td><td>2 150</td><td><strong>6 074</strong></td><td><strong>3 850</strong></td><td>2 150</td><td>2 250</td>
            <td><span class="tag up-med">mat. 6,6&times; v 26</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="0">
            <td>09.1.1.1 (r. 620)</td><td>Predškolská výchova (MŠ – prenesené kompetencie štátu + vl. príjmy)</td>
            <td>205 121</td><td>238 550</td><td>288 671</td><td>255 484</td><td>255 484</td><td>258 383</td><td>264 341</td>
            <td><span class="tag flat">0,0 % vs P26</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="0">
            <td>09.1.2.1 (r. 634)</td><td>Základné vzdelanie (ZŠ – štátna dotácia + asistenti + špec. ped.)</td>
            <td>644 074</td><td>716 715</td><td>828 128</td><td>811 612</td><td>817 150</td><td>872 194</td><td>881 524</td>
            <td><span class="tag flat">+0,7 % vs P26</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>09.5.0 (r. 653, 664)</td><td>ŠKD / CVČ – bežné (58 710 €) + kapitálové (PD ZŠ 3 500 €)</td>
            <td>34 696</td><td>30 440</td><td>93 502</td><td>35 363</td><td><strong>62 210</strong></td><td>50 956</td><td>45 724</td>
            <td><span class="tag up-high">+66 % bežné vs P26</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 656 / 584</td><td>ŠKD – Originálne kompetencie (z rozpočtu obce)</td>
            <td>18 264</td><td>23 378</td><td>30 252</td><td>29 400</td><td><strong>44 510</strong></td><td>45 506</td><td>40 274</td>
            <td><span class="tag up-high">+51,4 % (+15,1 tis. €)</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 658 / 637002</td><td>Konkurzy a súťaže v CVČ / vzdelávaní</td>
            <td>2 608</td><td>98</td><td>5 000</td><td><strong>100</strong></td><td><strong>6 000</strong></td><td>1 000</td><td>1 000</td>
            <td><span class="tag up-high">60&times; realita!</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 665–666 / 710</td><td>PD ZŠ (3 500 €) a Rekonštrukcia ZŠ (50 000 € &rarr; 0 €)</td>
            <td>10 000</td><td>0</td><td><strong>50 000</strong></td><td>0</td><td><strong>3 500</strong></td><td>0</td><td>0</td>
            <td><span class="tag up-high">rekonštrukcia zrušená</span></td>
          </tr>
          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>09.6 (r. 671, 679)</td><td>Školské stravovanie (ZŠS spolu + transfer jednotlivcovi 1 000 €)</td>
            <td>144 416</td><td>155 371</td><td>145 725</td><td>146 724</td><td><strong>158 198</strong></td><td>162 035</td><td>166 145</td>
            <td><span class="tag up-med">+13,2 % (OK +66 %)</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 673 / 584</td><td>Odvod na OK ZŠS (dotácia obce pre školskú jedáleň)</td>
            <td>50 118</td><td>42 563</td><td>58 725</td><td>43 000</td><td><strong>71 198</strong></td><td>75 035</td><td>79 145</td>
            <td><span class="tag up-high">+65,6 % (+28,2 tis. €)</span></td>
          </tr>
          <tr data-cat="detail" data-flag="1">
            <td>r. 676 / 584</td><td>Stravné ŠJ (úč. 3218MD)</td>
            <td>26 638</td><td>28 791</td><td>22 000</td><td><strong>32 300</strong></td><td>22 000</td><td>22 000</td><td>22 000</td>
            <td><span class="tag up-med">systematicky podhodn.</span></td>
          </tr>
          <tr data-cat="summary" data-flag="0">
            <td>09.8.0 (r. 682)</td><td>Vzdelávanie inde neklasifikované (školenia OcÚ)</td>
            <td>1 430</td><td>2 422</td><td>1 500</td><td>1 565</td><td>1 500</td><td>1 500</td><td>1 500</td>
            <td><span class="tag flat">stabilné</span></td>
          </tr>

          <tr class="group-row" data-cat="summary" data-flag="1">
            <td>10.1–10.7 (r. 686–722)</td><td>Sociálne zabezpečenie spolu (ŤZP, seniori, novorodenci, hmotná núdza)</td>
            <td>23 930</td><td>15 552</td><td>14 150</td><td>12 280*</td><td>14 150</td><td>13 250</td><td>14 250</td>
            <td><span class="tag up-med">chyba súčtu v 10.1.2!</span></td>
          </tr>
          <tr class="highlight-row" data-cat="detail" data-flag="1">
            <td>r. 686 / 10.1.2</td><td>Invalidita a ŤZP (P26: uvedené 650 €, reálny súčet 600 + 550 = 1 150 €)</td>
            <td>357</td><td>350</td><td>350</td><td><strong>650*</strong></td><td>350</td><td>350</td><td>350</td>
            <td><span class="tag up-high">chýba 500 € v súčte</span></td>
          </tr>
          <tr data-cat="detail" data-flag="0">
            <td>r. 701–714</td><td>Staroba (8 500 €) &bull; Rodina a deti (4 300 €) &bull; Hmotná núdza (1 000 €)</td>
            <td>23 573</td><td>15 202</td><td>13 800</td><td>11 630</td><td>13 800</td><td>12 900</td><td>13 900</td>
            <td><span class="tag flat">stabilné</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <!-- 6. INTERAKTÍVNY CHECKLIST -->
  <section id="otazky" style="margin-bottom:2rem; scroll-margin-top: 130px;">
    <h2 style="margin:0 0 0.35rem; color:var(--breza-900);">Kontrolný zoznam otázok pre obecné zastupiteľstvo</h2>
    <p style="margin:0 0 1rem; color:var(--muted);">Praktický zoznam na rokovanie zastupiteľstva. Odškrtnuté body sa automaticky ukladajú vo vašom prehliadači.</p>

    <div class="checklist-header">
      <span class="pill pill-breza" id="checkProgress">Vyriešené: 0 / 10</span>
      <button type="button" class="btn btn-outline btn-sm no-print" id="resetChecks">Vynulovať zoznam</button>
    </div>

    <div class="checklist" id="checklist">
      <label class="check-item"><input type="checkbox" data-id="q1"><span><strong>Stav 2,97 mil. € dotácie na kanalizáciu (1,31 mil. € vratka + 115 tis. € RF):</strong> Písomná správa o zmluve so zhotoviteľom, termínoch čerpania, dôvode nárastu doplatku z vlastného RF o +54 100 € a potrebe ďalších 5 000 € na verejnú súťaž.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q2"><span><strong>Nárast miezd a osobných príplatkov na OcÚ (+52,9 tis. € / +22,7 %):</strong> Predložiť personálny rozpis (prijíma sa nový zamestnanec?) a zdôvodniť 55 000 € na osobných príplatkoch pri realite 31 800 €.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q3"><span><strong>Faktúry za prečerpania OcÚ v roku 2026:</strong> Zoznam výdavkov za 6 000 € Reprezentačné (5&times; nárast), 6 000 € + 5 000 € Interiérové vybavenie, 3 000 € IT (15&times; nárast), 10 000 € Odmeny zamestnancom (2&times; nárast) a trvalý nárast odmien poslancov na 7 000 € (+61 % nárast).</span></label>
      <label class="check-item"><input type="checkbox" data-id="q4"><span><strong>Rozpis 66 tis. € na opravy ciest a chodníkov (04.5.1):</strong> Zoznam opravených úsekov v roku 2026 za 60,5 tis. € + plán použitia 26 100 € na materiál (vrátane 4 000 € na dopravné značenie) a 40 tis. € na opravy v 2027.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q5"><span><strong>Odvoz odpadu +30 % (na 65 000 €):</strong> Zmluvný dôvod zdraženia, priamy dopad na výšku poplatku za komunálny odpad pre obyvateľov v roku 2027 a plán opatrení na znižovanie objemu odpadu.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q6"><span><strong>Originálne kompetencie ZŠ s MŠ (Jedáleň +66 %, ŠKD +51 %, Súťaže 60&times;):</strong> Podrobná kalkulácia od riaditeľstva ZŠ s MŠ, prečo príspevok obce stúpa o vyše 43 tis. €, na čo je 6 000 € na súťaže a prečo vypadla rekonštrukcia ZŠ za 50 000 €.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q7"><span><strong>Dotácia 5 000 € pre DHZ Brezovica (+100 %) a Šport:</strong> Účel jednorazového zdvojnásobenia príspevku DHZ, vysvetlenie prečerpania futbalu v 2026 (14 450 €) a zmysel 600 € na VO ihriska pri ZŠ pri 0 € na výstavbu.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q8"><span><strong>Traktor, vozidlá, plyn v KD a verejné osvetlenie:</strong> Kde je v rozpočte traktor za 54 tis. €, prečo rastie nafta na 5–6 tis. € a plyn v KD 3&times; (3 000 €), čo tvorí 8 000 € členských príspevkov a kam ide 10 000 € nového VO.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q9"><span><strong>Oprava formálnych a matematických chýb pred schválením:</strong> Opraviť chybný súčet 650 € &rarr; 1 150 € v sekcii 10.1.2 (r. 686), opraviť názov dotácie „vodovod“ &rarr; „splašková kanalizácia“ v príjmoch (322 002) a preklep v r. 704.</span></label>
      <label class="check-item"><input type="checkbox" data-id="q10"><span><strong>Peniaze na nové schválené výdavky:</strong> Koľko peňazí je vyčlenených na nové výdavky, ktoré zastupiteľstvo ešte len predloží a prípadne schváli počas nasledujúceho roka (nákupy, projekty...).</span></label>
    </div>
  </section>

  <div class="card" style="font-size:0.84rem; color:var(--muted);">
    <strong style="color:var(--text-strong);">Zdroje dát (100 % pokrytie):</strong> Kompletný tabuľkový súbor <em>Návrh rozpočtu obce Brezovica na rok 2027 s výhľadom na roky 2028–2029 (VÝDAVKY)</em> – všetkých 654 riadkov a 55 funkčných sekcií; Príjmová časť a rekapitulácia (zverejnené 23. 11. 2026); Schválený rozpočet na rok 2026 (uznesenie č. 68/2025); Záverečný účet 2025 a zápisnice OZ Brezovica (2024–2026).
  </div>

</main>

<script>
(function () {
  var filterBtns = document.querySelectorAll('.filter-btn');
  var findings = document.querySelectorAll('#findingsGrid .finding');
  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var f = btn.dataset.filter;
      findings.forEach(function (card) {
        card.style.display = (f === 'all' || card.dataset.sev === f) ? 'flex' : 'none';
      });
    });
  });

  var searchInput = document.getElementById('tableSearch');
  var tabBtns = document.querySelectorAll('.tab-btn');
  var rows = document.querySelectorAll('#budgetTable tbody tr');
  var currentView = 'all';

  function filterTable() {
    var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    rows.forEach(function (row) {
      var matchesText = !q || row.innerText.toLowerCase().includes(q);
      var isSummary = row.dataset.cat === 'summary';
      var isFlagged = row.dataset.flag === '1';
      var matchesView = true;
      if (currentView === 'summary') matchesView = isSummary;
      else if (currentView === 'flagged') matchesView = isFlagged;
      row.style.display = (matchesText && matchesView) ? '' : 'none';
    });
  }

  tabBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      tabBtns.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      currentView = btn.dataset.view;
      filterTable();
    });
  });
  if (searchInput) searchInput.addEventListener('input', filterTable);

  var STORAGE_KEY = 'brezovica_rozpocet_2027_checks';
  var checkboxes = document.querySelectorAll('#checklist input[type="checkbox"]');
  var progressEl = document.getElementById('checkProgress');
  var resetBtn = document.getElementById('resetChecks');

  function updateProgress() {
    var done = Array.prototype.filter.call(checkboxes, function (cb) { return cb.checked; }).length;
    if (progressEl) progressEl.textContent = 'Vyriešené: ' + done + ' / ' + checkboxes.length;
  }

  function saveChecks() {
    var state = {};
    checkboxes.forEach(function (cb) { state[cb.dataset.id] = cb.checked; });
    try { localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); } catch (e) {}
    updateProgress();
  }

  function loadChecks() {
    try {
      var saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
      checkboxes.forEach(function (cb) {
        cb.checked = !!saved[cb.dataset.id];
        cb.closest('.check-item').classList.toggle('checked', cb.checked);
      });
    } catch (e) {}
    updateProgress();
  }

  checkboxes.forEach(function (cb) {
    cb.addEventListener('change', function () {
      cb.closest('.check-item').classList.toggle('checked', cb.checked);
      saveChecks();
    });
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      checkboxes.forEach(function (cb) {
        cb.checked = false;
        cb.closest('.check-item').classList.remove('checked');
      });
      saveChecks();
    });
  }

  loadChecks();
})();
</script>

<?php require dirname(__DIR__, 2) . '/includes/footer.php'; ?>
