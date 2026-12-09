<?php
$page_title       = 'Plat starostu (+20 % navýšenie 2026–2030) | Spoločne za Brezovicu';
$page_description = 'Prehľadný výpočet nákladov +20 % navýšenia platu starostu obce Brezovica nad rámec zákona za volebné obdobie 2026–2030 (48 mesiacov).';
$page_canonical   = 'https://www.zabrezovicu.sk/plat-starostu/';
$active_nav       = 'plat-starostu';

require dirname(__DIR__) . '/includes/header.php';
?>

<header class="page-hero">
  <div class="container-narrow">
    <nav class="breadcrumb" aria-label="Drobčeková navigácia">
      <a href="/">Domov</a>
      <span aria-hidden="true">/</span>
      <span>Plat starostu</span>
    </nav>
    <div class="page-hero-top">
      <span class="pill pill-accent">Verejný prehľad hospodárenia</span>
      <button type="button" class="btn btn-glass btn-sm no-print" onclick="window.print()">Vytlačiť / Uložiť PDF (A4)</button>
    </div>
    <h1>Koľko obec Brezovica stojí <span style="color:var(--accent-400);">+20 % navýšenie</span> platu starostu?</h1>
    <p class="hero-sub">
      Prehľadný výpočet nákladov nad rámec zákona za volebné obdobie <strong>2026 – 2030 (48 mesiacov)</strong>.
    </p>
    <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:1.1rem;">
      <span class="pill pill-glass">1 435 obyvateľov (k 31. 12. 2025)</span>
      <span class="pill pill-glass">Zákonný koeficient: 2,20</span>
      <span class="pill pill-glass">Odvody obce: 36,2 % (25,2 % SP + 11 % ZP)</span>
    </div>
  </div>
</header>

<main class="section" style="padding-top: 2rem;">
  <div class="container-narrow">
    <div class="poster-sheet">
      <div class="poster-body">

        <!-- 1. Porovnanie -->
        <section>
          <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:0.5rem; margin-bottom:1rem;">
            <div>
              <span style="font-size:0.75rem; font-weight:800; text-transform:uppercase; letter-spacing:0.05em; color:var(--breza-700);">1. Mesačné a ročné porovnanie</span>
              <h2 style="margin:0.2rem 0 0; font-size:1.45rem; color:var(--text-strong);">Zákonný plat vs. Plat s navýšením +20 %</h2>
            </div>
            <span class="pill pill-breza">Priemerná mzda v SR (2025): 1 620 €</span>
          </div>

          <div class="bar-compare-box">
            <div style="display:flex; justify-content:space-between; font-size:0.8rem; font-weight:700; color:var(--muted); margin-bottom:0.65rem;">
              <span>Vizuálne porovnanie mesačnej ceny práce pre rozpočet obce</span>
              <span style="color:var(--warn);">+20 % nárast výdavkov</span>
            </div>
            <div style="display:flex; flex-direction:column; gap:0.75rem;">
              <div>
                <div style="display:flex; justify-content:space-between; font-size:0.82rem; margin-bottom:0.25rem;">
                  <span>Zákonný plat (0 % navýšenie)</span>
                  <strong>4 854,17 € / mes.</strong>
                </div>
                <div class="progress-track">
                  <div style="width:83.33%; background:var(--breza-700);"></div>
                </div>
              </div>
              <div>
                <div style="display:flex; justify-content:space-between; font-size:0.82rem; margin-bottom:0.25rem;">
                  <span>Schválený plat (+20 % navýšenie)</span>
                  <strong style="color:var(--warn);">5 825,27 € / mes. (+971,10 € navyše)</strong>
                </div>
                <div class="progress-track">
                  <div style="width:83.33%; background:var(--breza-800);"></div>
                  <div style="width:16.67%; background:linear-gradient(90deg, #f97316, #dc2626);"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="grid-3" style="gap: 1rem;">
            <!-- Karta 1 -->
            <div class="salary-card">
              <div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.9rem;">
                  <span class="status-badge status-noted">Zákonný plat</span>
                  <span style="font-size:0.78rem; font-weight:700; color:var(--muted);">0 % navýšenie</span>
                </div>
                <div style="border-bottom:1px solid var(--border); padding-bottom:0.65rem; margin-bottom:0.65rem;">
                  <div style="font-size:0.78rem; color:var(--muted);">Hrubý plat starostu (1 620 € &times; 2,20)</div>
                  <div style="font-size:1.55rem; font-weight:900; color:var(--text-strong);">3 564 € <span style="font-size:0.78rem; font-weight:400; color:var(--muted);">/ mes.</span></div>
                </div>
                <div>
                  <div style="font-size:0.78rem; color:var(--muted);">Odvody obce (36,2 %)</div>
                  <div style="font-size:1.05rem; font-weight:800;">1 290,17 € <span style="font-size:0.78rem; font-weight:400; color:var(--muted);">/ mes.</span></div>
                </div>
              </div>
              <div class="salary-total-box">
                <div style="font-size:0.7rem; font-weight:800; text-transform:uppercase; color:var(--muted);">Celkový náklad obce</div>
                <div style="font-size:1.15rem; font-weight:900; color:var(--text-strong);">4 854,17 € / mes.</div>
                <div style="font-size:0.8rem; font-weight:700; color:var(--muted);">58 250,04 € / rok</div>
              </div>
            </div>

            <!-- Karta 2 -->
            <div class="salary-card is-breza">
              <div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.9rem;">
                  <span class="status-badge status-approved">Navýšený plat</span>
                  <span style="font-size:0.78rem; font-weight:800; color:var(--breza-800);">+20 %</span>
                </div>
                <div style="border-bottom:1px solid var(--breza-200); padding-bottom:0.65rem; margin-bottom:0.65rem;">
                  <div style="font-size:0.78rem; color:var(--muted);">Hrubý plat starostu (zaokr. nahor)</div>
                  <div style="font-size:1.55rem; font-weight:900; color:var(--breza-900);">4 277 € <span style="font-size:0.78rem; font-weight:400; color:var(--muted);">/ mes.</span></div>
                </div>
                <div>
                  <div style="font-size:0.78rem; color:var(--muted);">Odvody obce (36,2 %)</div>
                  <div style="font-size:1.05rem; font-weight:800; color:var(--breza-900);">1 548,27 € <span style="font-size:0.78rem; font-weight:400; color:var(--muted);">/ mes.</span></div>
                </div>
              </div>
              <div class="salary-total-box" style="border-color:var(--breza-200);">
                <div style="font-size:0.7rem; font-weight:800; text-transform:uppercase; color:var(--breza-700);">Celkový náklad obce</div>
                <div style="font-size:1.15rem; font-weight:900; color:var(--breza-900);">5 825,27 € / mes.</div>
                <div style="font-size:0.8rem; font-weight:700; color:var(--breza-800);">69 903,24 € / rok</div>
              </div>
            </div>

            <!-- Karta 3 -->
            <div class="salary-card is-alert">
              <div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.9rem;">
                  <span class="status-badge" style="background:#fff; color:#c2410c;">Rozdiel navyše</span>
                  <span style="font-size:0.78rem; font-weight:700; color:#ffedd5;">Čo platíme naviac</span>
                </div>
                <div style="border-bottom:1px solid rgba(255,255,255,0.22); padding-bottom:0.65rem; margin-bottom:0.65rem;">
                  <div style="font-size:0.78rem; color:#ffedd5;">Starosta v hrubom navyše</div>
                  <div style="font-size:1.55rem; font-weight:900;">+713 € <span style="font-size:0.78rem; font-weight:400;">/ mes.</span></div>
                  <div style="font-size:0.78rem; font-weight:700; color:#ffedd5;">(+8 556 € / rok)</div>
                </div>
                <div>
                  <div style="font-size:0.78rem; color:#ffedd5;">Odvody obce navyše</div>
                  <div style="font-size:1.05rem; font-weight:800;">+258,10 € <span style="font-size:0.78rem; font-weight:400;">/ mes.</span></div>
                  <div style="font-size:0.78rem; font-weight:700; color:#ffedd5;">(+3 097,20 € / rok)</div>
                </div>
              </div>
              <div class="salary-total-box">
                <div style="font-size:0.7rem; font-weight:800; text-transform:uppercase; color:#ffedd5;">Spolu z obecnej kasy navyše</div>
                <div style="font-size:1.2rem; font-weight:900;">+971,10 € / mes.</div>
                <div style="font-size:0.92rem; font-weight:800; color:#fde68a;">+11 653,20 € / rok</div>
              </div>
            </div>
          </div>
        </section>

        <!-- 2. 4-ročný výhľad -->
        <section style="background:var(--surface-alt); border:1px solid var(--border); border-radius:var(--radius); padding:1.4rem;">
          <span style="font-size:0.75rem; font-weight:800; text-transform:uppercase; letter-spacing:0.05em; color:var(--breza-700);">2. Výhľad na celé volebné obdobie (48 mesiacov)</span>
          <h2 style="margin:0.2rem 0 1rem; font-size:1.4rem; color:var(--text-strong);">Koľko zaplatí obec navyše za 4 roky (2026 – 2030)?</h2>

          <div class="grid-4" style="gap: 0.75rem;">
            <div class="card" style="padding:1rem; border-radius:var(--radius);">
              <div style="display:flex; justify-content:space-between; margin-bottom:0.35rem;">
                <span class="status-badge status-approved">1. rok</span>
                <span style="font-size:0.75rem; color:var(--muted);">12 mes.</span>
              </div>
              <div style="font-size:0.76rem; color:var(--muted);">Základ z priem. mzdy 2025</div>
              <div style="font-size:1.15rem; font-weight:900; margin:0.2rem 0;">+11 653,20 €</div>
              <div style="font-size:0.74rem; color:var(--muted);">Pevne daný zákonný základ</div>
            </div>
            <div class="card" style="padding:1rem; border-radius:var(--radius);">
              <div style="display:flex; justify-content:space-between; margin-bottom:0.35rem;">
                <span class="status-badge status-approved">2. rok</span>
                <span style="font-size:0.75rem; color:var(--muted);">12 mes.</span>
              </div>
              <div style="font-size:0.76rem; color:var(--muted);">Minimálny garantovaný základ</div>
              <div style="font-size:1.15rem; font-weight:900; margin:0.2rem 0;">min. +11 653,20 €</div>
              <div style="font-size:0.74rem; font-weight:700; color:var(--warn);">Odhad IFP (+4,5 %): +12 176,28 €</div>
            </div>
            <div class="card" style="padding:1rem; border-radius:var(--radius);">
              <div style="display:flex; justify-content:space-between; margin-bottom:0.35rem;">
                <span class="status-badge status-approved">3. rok</span>
                <span style="font-size:0.75rem; color:var(--muted);">12 mes.</span>
              </div>
              <div style="font-size:0.76rem; color:var(--muted);">Minimálny garantovaný základ</div>
              <div style="font-size:1.15rem; font-weight:900; margin:0.2rem 0;">min. +11 653,20 €</div>
              <div style="font-size:0.74rem; font-weight:700; color:var(--warn);">Odhad IFP (+4,5 %): +12 732,00 €</div>
            </div>
            <div class="card" style="padding:1rem; border-radius:var(--radius);">
              <div style="display:flex; justify-content:space-between; margin-bottom:0.35rem;">
                <span class="status-badge status-approved">4. rok</span>
                <span style="font-size:0.75rem; color:var(--muted);">12 mes.</span>
              </div>
              <div style="font-size:0.76rem; color:var(--muted);">Minimálny garantovaný základ</div>
              <div style="font-size:1.15rem; font-weight:900; margin:0.2rem 0;">min. +11 653,20 €</div>
              <div style="font-size:0.74rem; font-weight:700; color:var(--warn);">Odhad IFP (+4,5 %): +13 304,04 €</div>
            </div>
          </div>

          <div class="summary-dark-box">
            <div>
              <span class="status-badge" style="background:rgba(255,255,255,0.12); color:var(--breza-200); margin-bottom:0.5rem;">Garantované minimum (0 % rast miezd)</span>
              <div style="font-size:2.1rem; font-weight:900; line-height:1.1;">46 612,80 €</div>
              <p style="font-size:0.8rem; color:var(--breza-100); margin:0.4rem 0 0;">Garantované minimum navyše za 4 roky – aj keby priemerná mzda v SR vôbec nerástla.</p>
            </div>
            <div>
              <span class="status-badge" style="background:rgba(234,179,8,0.2); color:var(--accent-400); margin-bottom:0.5rem;">Reálny vývoj (rast miezd ~4,5 %/rok)</span>
              <div style="font-size:2.1rem; font-weight:900; line-height:1.1; color:var(--accent-400);">až ~49 866 €</div>
              <p style="font-size:0.8rem; color:var(--breza-100); margin:0.4rem 0 0;"><strong>(takmer 50 000 €)</strong> – reálny odhad za 4 roky pri každoročnom zákonnom raste priemernej mzdy v SR podľa IFP.</p>
            </div>
          </div>
        </section>

        <!-- 3. Porovnanie s investíciami -->
        <section>
          <span style="font-size:0.75rem; font-weight:800; text-transform:uppercase; letter-spacing:0.05em; color:var(--warn);">3. Porovnanie s reálnymi potrebami obce</span>
          <h2 style="margin:0.2rem 0 0.4rem; font-size:1.45rem; color:var(--text-strong);">Čo všetko sa dá v obci urobiť za vyše 46 600 €?</h2>
          <p style="font-size:0.9rem; color:var(--muted); margin:0 0 1rem;">Každá z nasledujúcich investícií ukazuje, akú konkrétnu hodnotu pre občanov Brezovice predstavuje suma platená len na +20 % navýšení platu:</p>

          <div class="grid-2" style="gap: 0.9rem;">
            <div class="invest-card">
              <div class="invest-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
              </div>
              <div>
                <h3>Kvalitná oprava ciest v časti Brezové</h3>
                <p>Pri cene cca <strong>15 €/tona</strong> doviezť <strong>1 000 ton</strong> frézovaného asfaltu, objednať finišér a valec a dokonale opraviť cesty v časti Brezové.</p>
              </div>
            </div>

            <div class="invest-card">
              <div class="invest-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
              </div>
              <div>
                <h3>Zametací stroj za traktor (cca 4 000 €)</h3>
                <p>Kúpiť kvalitný zametací stroj za obecný traktor a pravidelne čistiť cesty od blata a pieskového prachu.</p>
              </div>
            </div>

            <div class="invest-card">
              <div class="invest-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
              </div>
              <div>
                <h3>Nový asfaltový koberec (cca 220 m cesty)</h3>
                <p>Pri cene <strong>35 €/m²</strong> vybudovať približne <strong>220 metrov</strong> úplne novej asfaltovej cesty (pri šírke vozovky cca 6 m).</p>
              </div>
            </div>

            <div class="invest-card">
              <div class="invest-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
              </div>
              <div>
                <h3>3,5 km nových cestných obrubníkov</h3>
                <p>Pri cene <strong>6 €/ks</strong> zakúpiť <strong>7 666 kusov</strong> obrubníkov a vyložiť viac ako <strong>3,5 km ciest z oboch strán</strong>.</p>
              </div>
            </div>

            <div class="invest-card">
              <div class="invest-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
              </div>
              <div>
                <h3>Profesionálne projekty na eurofondy</h3>
                <p>Dať vypracovať špecializovaným firmám viacero kvalitných projektov na skvalitnenie športového a kultúrneho života v obci.</p>
              </div>
            </div>

            <div class="invest-card">
              <div class="invest-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
              </div>
              <div>
                <h3>Školské pomôcky pre všetky deti zadarmo</h3>
                <p>Nakúpiť školské pomôcky pre všetky deti v našej <strong>základnej a materskej škole zadarmo</strong>, bez doplatkov rodičov.</p>
              </div>
            </div>
          </div>
        </section>

        <!-- Metodika -->
        <div style="background:var(--surface-alt); border-top:1px solid var(--border); margin:0 -1.75rem -1.75rem; padding:1rem 1.75rem; font-size:0.78rem; color:var(--muted);">
          <strong style="color:var(--text-strong);">Metodika a právny základ výpočtu:</strong> Podľa § 3 a § 4 zákona č. 253/1994 Z. z. (obec v kategórii 1 001 – 3 000 obyvateľov, zákonný koeficient 2,20; priemerná mzda v SR za rok 2025 podľa ŠÚ SR: 1 620 €; zaokrúhlenie mesačného platu na celé euro nahor; odvody zamestnávateľa v SR v roku 2026: 25,2 % Sociálna poisťovňa + 11 % zdravotné poistenie = 36,2 %).
        </div>

      </div>
    </div>
  </div>
</main>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
