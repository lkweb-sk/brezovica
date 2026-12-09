<?php
$page_title       = 'Vízia pre Brezovicu | Program rozvoja';
$page_description = 'Iniciatíva poslancov a občianskych aktivistov pre rozvoj a transparentnosť obce Brezovica.';
$page_canonical   = 'https://www.zabrezovicu.sk/';
$active_nav       = 'home';
$extra_head       = <<<'JSONLD'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": "https://www.zabrezovicu.sk/#website",
      "url": "https://www.zabrezovicu.sk/",
      "name": "Spoločne za Brezovicu",
      "description": "Iniciatíva poslancov a občianskych aktivistov pre rozvoj obce Brezovica.",
      "inLanguage": "sk-SK"
    },
    {
      "@type": "Organization",
      "@id": "https://www.zabrezovicu.sk/#organization",
      "name": "Spoločne za Brezovicu",
      "alternateName": "Program rozvoja obce Brezovica",
      "url": "https://www.zabrezovicu.sk/",
      "logo": {
        "@type": "ImageObject",
        "url": "https://www.zabrezovicu.sk/images/za_brezovicu.jpg"
      },
      "email": "podnety@zabrezovicu.sk",
      "description": "Program rozvoja a transparentnosti obce Brezovica.",
      "member": [
        { "@type": "Person", "name": "Mário Kubášek", "jobTitle": "Spoluautor programu", "url": "https://www.zabrezovicu.sk/#kto-sme" },
        { "@type": "Person", "name": "Libor Gasper", "jobTitle": "Poslanec obecného zastupiteľstva", "url": "https://www.zabrezovicu.sk/#kto-sme" },
        { "@type": "Person", "name": "Lukáš Kanik", "jobTitle": "Spoluautor programu", "url": "https://www.zabrezovicu.sk/#kto-sme" }
      ]
    }
  ]
}
</script>
JSONLD;

require __DIR__ . '/includes/header.php';
?>

<header class="hero-home">
  <div class="hero-bg">
    <img src="/images/brezovica_obec.jpg" alt="Obec Brezovica" width="1600" height="1066" fetchpriority="high">
    <div class="hero-overlay"></div>
  </div>

  <div class="container">
    <div class="hero-content">
      <div class="pill pill-glass">
        <span class="pill-pulse-dot" aria-hidden="true"></span>
        Ďakujeme za vašu dôveru vo voľbách
      </div>
      <h1>Spoločne za rozvoj <span>Brezovice</span></h1>
      <p>Máme jasný plán a spoločný cieľ: vytvoriť z Brezovice modernú, transparentnú a prosperujúcu obec pre všetky generácie.</p>
      <div class="hero-actions">
        <a href="#vizia" class="btn btn-accent">Spoznajte náš program</a>
        <a href="/zastupitelstva/" class="btn btn-glass">Zasadnutia OZ</a>
        <a href="/rozpocet/2027-navrh/" class="btn btn-glass">Rozpočet 2027</a>
      </div>
    </div>
  </div>

  <div class="hero-wave" aria-hidden="true">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
      <path d="M0,31 L0,120 L1200,120 L1200,31 C1200,31 918.5,-40.5 600,31 C281.5,102.5 0,31 0,31 Z" fill="#f8fafc"></path>
    </svg>
  </div>
</header>

<main>
  <!-- Transparentnosť — prepojenie na všetky podstránky -->
  <section class="section" style="padding-bottom: 2rem;" aria-label="Transparentná obec">
    <div class="container">
      <div class="section-head" style="margin-bottom: 2rem;">
        <h2>Transparentná obec v praxi</h2>
        <div class="section-bar"></div>
        <p>Otvorene sledujeme rozhodnutia zastupiteľstva, hospodárenie aj nakladanie s verejnými financiami.</p>
      </div>
      <div class="grid-3">
        <a href="/zastupitelstva/" class="hub-card">
          <span class="hub-tag">Archív rokovaní</span>
          <h3>Zasadnutia OZ a hlasovania</h3>
          <p>Prehľadný archív rokovaní obecného zastupiteľstva. Zistite, aké uznesenia padli a kto ako hlasoval.</p>
          <span class="hub-cta">Zobraziť zasadnutia &rarr;</span>
        </a>
        <a href="/rozpocet/2027-navrh/" class="hub-card">
          <span class="hub-tag">Kontrola 654 riadkov</span>
          <h3>Analýza rozpočtu 2027–2029</h3>
          <p>Kompletný interaktívny prehľad návrhu výdavkového rozpočtu, 10 otáznych položiek a tabuľka s vyhľadávaním.</p>
          <span class="hub-cta">Otvoriť analýzu rozpočtu &rarr;</span>
        </a>
        <a href="/plat-starostu/" class="hub-card">
          <span class="hub-tag">Verejný prehľad</span>
          <h3>Plat starostu (+20 % navýšenie)</h3>
          <p>Výpočet reálnych nákladov na 4 roky volebného obdobia 2026–2030 a porovnanie s investíciami pre obec.</p>
          <span class="hub-cta">Pozrieť prepočet &rarr;</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Kto sme -->
  <section id="kto-sme" class="section">
    <div class="container">
      <div class="section-head">
        <h2>Náš tím pre Brezovicu</h2>
        <div class="section-bar"></div>
        <p>Sme obyvatelia tejto obce, ktorým záleží na jej budúcnosti. Do obecného zastupiteľstva neprinášame iba kritiku, ale prinášame nápady aj konkrétne riešenia.</p>
      </div>

      <div class="grid-3">
        <!-- Mário Kubášek -->
        <article class="team-card">
          <div class="team-photo-wrap">
            <img src="/images/fotka_mario.jpg" alt="Mário Kubášek" loading="lazy" decoding="async">
            <div class="team-photo-badge">Predseda FK Oravan, športový aktivista</div>
          </div>
          <div class="team-body">
            <h3>Mário Kubášek</h3>
            <p class="team-role">Spoluautor programu</p>
            <p class="team-quote">„Za mojich 34 rokov som sa naučil, že chcieť vo veľa prípadoch stačí. Aktívne sa podieľam na športe a organizácii podujatí v obci. Chcem hľadať cesty, ako zefektívniť náš rozpočet a zjednotiť komunitu.“</p>
            <button type="button" class="bio-toggle-btn" aria-expanded="false" aria-controls="bio-mario">
              <span class="bio-btn-label">Moja vízia</span>
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div id="bio-mario" class="bio-panel">
              <p>Moja priorita je <strong>mládež a šport</strong>. Deti sú naša budúcnosť a potrebujú možnosti na rozvoj – nielen vo futbale, ale aj v iných aktivitách a rekreačnom športe pre dievčatá i chlapcov.</p>
              <p>Taktiež je pre mňa dôležitá <strong>komunita</strong>. Brezovica je nádherná obec, ale musíme sa viac stretávať a spolupracovať na spoločnej vízii. Budem presadzovať koncept <em>„Otvorený obecný dom“</em>. Vidím jasné miesta, kde obec môže ušetriť peniaze a chcem získať externé zdroje z fondov, aby sme oživili našu infraštruktúru a ihriská bez zaťažovania obecnej kasy.</p>
            </div>
          </div>
        </article>

        <!-- Libor Gasper -->
        <article class="team-card">
          <div class="team-photo-wrap">
            <img src="/images/fotka_libor.jpg" alt="Libor Gasper" loading="lazy" decoding="async">
            <div class="team-photo-badge">IT &amp; Cybersecurity špecialista</div>
          </div>
          <div class="team-body">
            <h3>Libor Gasper</h3>
            <p class="team-role">Novozvolený poslanec</p>
            <p class="team-quote">„Do obecného zastupiteľstva nechcem prísť len pomenúvať problémy. Chcem prinášať konkrétne riešenia, nové projekty a moderné technológie, ktoré môžu Brezovicu posúvať dopredu.“</p>
            <button type="button" class="bio-toggle-btn" aria-expanded="false" aria-controls="bio-libor">
              <span class="bio-btn-label">Moja vízia</span>
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div id="bio-libor" class="bio-panel">
              <p>Chcem sa venovať celému spektru života v Brezovici – od našich najmenších až po seniorov. Pre mladé rodiny chcem presadzovať <strong>rozšírenie kapacít materskej školy</strong> a vytvorenie podmienok, aby mohli byť deti prijímané už v skoršom veku. Pre našich seniorov chcem podporiť <strong>vznik denného stacionára</strong>, ktorý im poskytne potrebnú starostlivosť a zároveň im umožní zostať čo najdlhšie súčasťou života v našej obci.</p>
              <p>Jednou z mojich priorít je aj <strong>moderná a digitálna Brezovica</strong>. Chcem priniesť jednoduchú obecnú aplikáciu, prostredníctvom ktorej budú mať občania dôležité informácie vždy poruke, budú môcť nahlásiť problém priamo z mobilu aj s fotografiou, sledovať jeho riešenie a zapojiť sa do ankiet či rozhodovania o dianí v obci.</p>
              <p>Rovnako chcem podporovať rozvoj cyklotrás a možností pre šport a voľný čas, <strong>založenie Rady mládeže</strong>, ktorá dá mladým ľuďom priestor prinášať vlastné nápady, a vytvorenie spoločného komunitného priestoru s amfiteátrom – miesta pre kultúru, tradície, podujatia a stretávanie všetkých generácií.</p>
            </div>
          </div>
        </article>

        <!-- Lukáš Kanik -->
        <article class="team-card">
          <div class="team-photo-wrap">
            <img src="/images/fotka_lukas.jpg" alt="Lukáš Kanik" loading="lazy" decoding="async">
            <div class="team-photo-badge">Analytik a technik kvality</div>
          </div>
          <div class="team-body">
            <h3>Lukáš Kanik</h3>
            <p class="team-role">Spoluautor programu</p>
            <p class="team-quote">„Bez investícií do modernizácie a pripravených projektov sa nepohneme z miesta. Záleží mi na hospodárnom fungovaní a získavaní prostriedkov, ktoré obci prinesú úspory a zatraktívnia ju.“</p>
            <button type="button" class="bio-toggle-btn" aria-expanded="false" aria-controls="bio-lukas">
              <span class="bio-btn-label">Moja vízia</span>
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div id="bio-lukas" class="bio-panel">
              <p>Naším „Krokom nula“ musí byť <strong>geodetické upratovanie</strong>. Ak chceme čerpať fondy, musíme vysporiadať pozemky a pripravovať projekty. Takisto sa musíme pozrieť na hospodárenie a šetrenie – nechceme platiť za niečo, za čo nemusíme.</p>
              <p>Presadzujem ofenzívu „šuplíkových projektov“ a prechod na <strong>externý projektový manažment so success fee</strong> (odmena až po schválení dotácie). Medzi moje top priority patrí <strong>energetická sebestačnosť</strong> (napr. fotovoltika so zdieľaním prebytkov a smart regulácia osvetlenia) na zrazenie výdavkov za naše budovy. Musíme pripraviť návrhy s pridanou hodnotou pre obec aj pre ľudí a spustiť modernú digitálnu obec, ktorá zjednoduší komunikáciu.</p>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Hodnoty -->
  <section id="hodnoty" class="section section-white">
    <div class="container">
      <div class="grid-2" style="align-items: center;">
        <div>
          <h2 style="font-size: clamp(1.75rem, 3vw, 2.3rem); color: var(--breza-900); margin: 0 0 0.75rem;">Čo chceme dosiahnuť</h2>
          <div class="section-bar section-bar-left"></div>
          <p style="font-size: 1.05rem; color: var(--muted);">
            Nesľubujeme nesplniteľné. Prinášame reálne riešenia. Náš program stojí na dátach, potrebách Brezovice a skúsenostiach okolitých obcí, kde podobné projekty už fungujú. Chceme využívať overené riešenia, dostupné dotácie a eurofondy a prispôsobiť ich našim podmienkam.
          </p>
          <div class="values-list">
            <div class="value-item">
              <div class="value-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
              </div>
              <div>
                <h4>Rýchlejšie riešenia</h4>
                <p>Potrebujeme nakopnúť projekty, financovanie, dotácie aj riešenie každodenných problémov občanov, na ktoré sa dnes čakalo mesiace alebo roky.</p>
              </div>
            </div>
            <div class="value-item">
              <div class="value-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
              </div>
              <div>
                <h4>Otvorená komunikácia</h4>
                <p>Aktívna prítomnosť občanov, nové komunikačné kanály, možnosť podať podnet aj s fotografiou alebo častejšia komunikácia na sociálnych sieťach.</p>
              </div>
            </div>
            <div class="value-item">
              <div class="value-icon" aria-hidden="true">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
              </div>
              <div>
                <h4>Inovácie a projekty</h4>
                <p>Maximálne využívanie externých grantov, dotácií, spoločných projektov a eurofondov. Oslovíme špecialistov na projekty a čerpanie dotácií.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="values-photo-frame">
          <img src="/images/brezovica_kostol.jpg" alt="Kostol a komunita v obci Brezovica" loading="lazy" decoding="async">
        </div>
      </div>
    </div>
  </section>

  <!-- Vízia (4 piliere) -->
  <section id="vizia" class="section section-dark">
    <div class="container">
      <div class="section-head">
        <h2>Vízia pre Brezovicu</h2>
        <div class="section-bar"></div>
        <p>Naše priority sme spojili do štyroch hlavných pilierov. Prinášame riešenia od úspor v rozpočte a zavedenia moderných technológií až po podporu rodín, komunity a športu.</p>
      </div>

      <div class="grid-2">
        <!-- Pilier 1 -->
        <div class="pillar-card">
          <div class="pillar-head">
            <div class="pillar-icon" aria-hidden="true">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <h3>Rozvoj infraštruktúry</h3>
          </div>
          <div class="accordion-list" data-accordion-single="true">
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p1-1">
                <span>1. Úsporná prevádzka verejných budov a osvetlenia</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p1-1" class="accordion-panel">
                <p>Úsporné LED osvetlenie s nočným útlmom, zavedenie smart regulácie tepla a zateplenie stropu telocvične na zníženie účtov za plyn a elektrinu. Audit všetkých tovarov a služieb a zníženie nákladov na prevádzku obce.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p1-2">
                <span>2. Energetická sebestačnosť</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p1-2" class="accordion-panel">
                <p>Vybudovanie fotovoltickej elektrárne na budove školy pre využívanie energie zo slnka a zdieľanie prebytkov do obecných budov pre okamžité zníženie účtov obce.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p1-3">
                <span>3. Vysporiadanie pozemkov a cyklotrasy</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p1-3" class="accordion-panel">
                <p>Geodetické upratovanie a vysporiadanie kľúčových pozemkov ako „krok nula“ pre čerpanie grantov, napríklad na ihrisko. Príprava projektov pre prepojenie s okolitými obcami novými cyklotrasami a turistickými chodníkmi.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Pilier 2 -->
        <div class="pillar-card">
          <div class="pillar-head">
            <div class="pillar-icon" aria-hidden="true">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L8 8h2L6 14h3L4 20h16l-5-6h3l-4-6h2L12 2z M12 20v4"></path></svg>
            </div>
            <h3>Pre rodiny, seniorov a zelenú obec</h3>
          </div>
          <div class="accordion-list" data-accordion-single="true">
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p2-1">
                <span>1. Podpora rodín a starostlivosť o seniorov</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p2-1" class="accordion-panel">
                <p>Rozvoj služieb pre najmenšie deti (podpora myšlienky jaslí) a preskúmanie možností pre vznik denného stacionára. Chceme, aby bola obec atraktívna pre mladé rodiny a postarala sa o starších.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p2-2">
                <span>2. Zberný dvor a kompostáreň</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p2-2" class="accordion-panel">
                <p>Vybudovanie moderného zberného dvora a kompostárne z dotácií. Prioritou je dlhodobé zníženie nákladov obce za odpadové hospodárstvo.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p2-3">
                <span>3. Revitalizácia verejných priestorov a vodné hospodárstvo</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p2-3" class="accordion-panel">
                <p>Údržba verejných priestorov so zapojením obyvateľov a zníženie dopadu na obecný rozpočet. Plánovanie vodozádržných opatrení s efektívnym využívaním dažďovej vody pre zavlažovanie.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Pilier 3 -->
        <div class="pillar-card">
          <div class="pillar-head">
            <div class="pillar-icon" aria-hidden="true">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h3>Komunita, kultúra a šport</h3>
          </div>
          <div class="accordion-list" data-accordion-single="true">
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p3-1">
                <span>1. Šport pre všetky deti (chlapcov aj dievčatá)</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p3-1" class="accordion-panel">
                <p>Zabezpečiť možnosti športového vyžitia nielen pre chlapcov (futbal), ale aj pre dievčatá. Zrekonštruovať staré multifunkčné ihrisko pri škole a podporovať rekreačný šport pre neregistrovanú mládež.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p3-2">
                <span>2. Silnejšia komunita a „Otvorený obecný dom“</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p3-2" class="accordion-panel">
                <p>Brezovica potrebuje priestor, kde sa ľudia môžu stretávať mimo ihriska. Chceme rozvíjať koncept „Otvoreného obecného domu“ a amfiteátra pre obecné akcie, tradície a utužovanie komunity.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p3-3">
                <span>3. Rada mládeže</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p3-3" class="accordion-panel">
                <p>Založenie Rady mládeže Brezovice. Mladí ľudia musia dostať priestor pravidelne komunikovať s vedením obce, navrhovať vlastné projekty a reálne ovplyvňovať svoje okolie.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Pilier 4 -->
        <div class="pillar-card">
          <div class="pillar-head">
            <div class="pillar-icon" aria-hidden="true">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <h3>Moderná a transparentná obec</h3>
          </div>
          <div class="accordion-list" data-accordion-single="true">
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p4-1">
                <span>1. Moderná digitálna obec (Aplikácia)</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p4-1" class="accordion-panel">
                <p>Vytvorenie obecnej aplikácie, cez ktorú bude občan dostávať aktuality, nahlasovať problémy s fotografiou, sledovať projekty a zapájať sa do ankiet, aby bol partnerom počas celého obdobia.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p4-2">
                <span>2. Participatívny rozpočet</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p4-2" class="accordion-panel">
                <p>Vyčlenenie časti rozpočtu (napr. 5 000 €), o ktorom rozhodnú priamo občania v hlasovaní. Podporíme tak komunitné menšie projekty a nápady.</p>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="p4-3">
                <span>3. Externý projektový manažment</span>
                <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
              </button>
              <div id="p4-3" class="accordion-panel">
                <p>Prechod na profesionálne čerpanie fondov. Na veľké výzvy najať agentúry so „success fee“ (odmena len po schválení) a zintenzívniť spoluprácu s MAS Horná Orava na komunitných projektoch.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Naše návrhy (Carousel) -->
  <section id="nase-navrhy" class="section section-white">
    <div class="container">
      <div class="section-head">
        <h2>Naše návrhy a riešenia</h2>
        <div class="section-bar"></div>
        <p>Pravidelne prinášame konkrétne návrhy pre rozvoj Brezovice. Kliknutím na návrh zobrazíte detailný popis.</p>
      </div>

      <div class="carousel-wrap">
        <button type="button" id="btn-prev" class="carousel-nav-btn prev" aria-label="Predchádzajúci návrh">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
        </button>

        <div class="carousel-track" id="carousel-track">
          <?php
          $navrhyDir = __DIR__ . '/navrhy';
          $images = is_dir($navrhyDir) ? glob($navrhyDir . '/*.{jpg,jpeg,webp,png}', GLOB_BRACE) : [];
          if (!empty($images)):
            sort($images);
            foreach ($images as $filePath):
              $basename = basename($filePath);
              $title    = pathinfo($basename, PATHINFO_FILENAME);
              $url      = '/navrhy/' . rawurlencode($basename);
          ?>
            <button type="button" class="proposal-card" data-modal-src="<?php echo e($url); ?>" data-modal-alt="<?php echo e($title); ?>">
              <div class="proposal-thumb">
                <img src="<?php echo e($url); ?>" alt="<?php echo e($title); ?>" loading="lazy" decoding="async">
              </div>
              <h3><?php echo e($title); ?></h3>
            </button>
          <?php
            endforeach;
          else:
          ?>
            <p style="width:100%; text-align:center; color:var(--muted);">Zatiaľ tu nie sú žiadne návrhy.</p>
          <?php endif; ?>
        </div>

        <button type="button" id="btn-next" class="carousel-nav-btn next" aria-label="Ďalší návrh">
          <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
        </button>
      </div>
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div id="image-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-label="Detail návrhu">
    <button type="button" class="modal-close" aria-label="Zatvoriť náhľad">
      <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
    <img id="modal-image" src="" alt="Detail návrhu" class="modal-img">
  </div>

  <!-- Hospodárenie 2026 -->
  <section id="hospodarenie" class="section">
    <div class="container">
      <div class="section-head">
        <h2>Hospodárenie obce (Rozpočet 2026)</h2>
        <div class="section-bar"></div>
        <p>Kľúčom k úspešnému rozvoju je reálne poznať stav našej pokladnice. Pozrite si základné čísla za rok 2026 alebo prejdite na <a href="/rozpocet/2027-navrh/" style="color:var(--breza-700); font-weight:700;">kompletnú analýzu návrhu rozpočtu 2027</a>.</p>
      </div>

      <div class="grid-4" style="margin-bottom: 1.75rem;">
        <div class="stat-card">
          <p class="stat-label">Celkový rozpočet</p>
          <p class="stat-val">4,96 mil. €</p>
          <p class="stat-sub">Plánované príjmy pre rok 2026</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Plánované investície</p>
          <p class="stat-val is-accent">3,11 mil. €</p>
          <p class="stat-sub">Kapitálové výdavky na rozvoj</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Daňové príjmy</p>
          <p class="stat-val is-breza">686 tisíc €</p>
          <p class="stat-sub">Podielové a miestne dane</p>
        </div>
        <div class="stat-card">
          <p class="stat-label">Granty a dotácie</p>
          <p class="stat-val is-breza">1,12 mil. €</p>
          <p class="stat-sub">Externé zdroje financovania</p>
        </div>
      </div>

      <div class="card">
        <h3>Štruktúra bežných výdavkov (skutočnosť r. 2025: 1,68 mil. €)</h3>
        <div class="stacked-bar" role="img" aria-label="Štruktúra bežných výdavkov: Školstvo 67 %, Tovary a služby 16 %, Ostatné 12 %, Odpady 3 %, Verejné osvetlenie 2 %">
          <div class="stacked-seg" style="width:67%; background:var(--breza-700);" title="Základná škola a MŠ: 67 %">67 %</div>
          <div class="stacked-seg" style="width:16%; background:var(--breza-500);" title="Tovary a služby: 16 %">16 %</div>
          <div class="stacked-seg" style="width:12%; background:var(--accent-600);" title="Ostatné: 12 %">12 %</div>
          <div class="stacked-seg" style="width:3%; background:var(--accent-500);" title="Odpadové hospodárstvo: 3 %"></div>
          <div class="stacked-seg" style="width:2%; background:#facc15;" title="Verejné osvetlenie: 2 %"></div>
        </div>

        <div class="legend-grid">
          <div class="legend-item"><span class="legend-dot" style="background:var(--breza-700);"></span> Školstvo (67 % | 1,13 mil. €)</div>
          <div class="legend-item"><span class="legend-dot" style="background:var(--breza-500);"></span> Tovary a služby (16 % | 275 tis. €)</div>
          <div class="legend-item"><span class="legend-dot" style="background:var(--accent-500);"></span> Odpadové hospodárstvo (3 % | 52 tis. €)</div>
          <div class="legend-item"><span class="legend-dot" style="background:#facc15;"></span> Verejné osvetlenie (2 % | 36 tis. €)</div>
          <div class="legend-item"><span class="legend-dot" style="background:var(--accent-600);"></span> Ostatné výdavky a mzdy úradu (12 %)</div>
        </div>

        <div class="callout-breza">
          <p style="margin:0 0 0.75rem;"><strong>Kde vidíme priestor na šetrenie?</strong> Z celkových bežných výdavkov obce vo výške 1,68 milióna € ide najväčšia časť na zabezpečenie chodu Základnej školy s MŠ (1,13 milióna €). Samotná obec musí fungovať zo zvyšku. Ročne nás však stojí ochrana životného prostredia a odpady 52-tisíc € a na verejné osvetlenie doplácame 36-tisíc €. Na nákup tovarov a služieb vynaložila obec 275-tisíc € – tu vidíme priestor na šetrenie.</p>
          <p style="margin:0 0 0.75rem;">Ak vybudujeme obecný <strong>zberný dvor, fotovoltickú elektráreň</strong> na školu a nastavíme útlm pre <strong>úsporné LED osvetlenie</strong>, dokážeme z týchto položiek ušetriť desiatky tisíc eur ročne. Tieto peniaze následne vrátime späť občanom v podobe nových projektov a podpory našich športových klubov.</p>
          <p style="margin:0;">Na rezervnom fonde je 106-tisíc eur, ktoré treba premeniť na projekty, dotácie a investície znižujúce prevádzkové náklady obce.</p>
        </div>

        <div style="margin-top: 1.25rem; display: flex; flex-wrap: wrap; gap: 0.75rem;">
          <a href="/rozpocet/2027-navrh/" class="btn btn-primary btn-sm">Kompletná analýza rozpočtu 2027 &rarr;</a>
          <a href="/plat-starostu/" class="btn btn-outline btn-sm">Prepočet platu starostu (+20 %) &rarr;</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Kontakt -->
  <section id="kontakt" class="section section-white">
    <div class="container">
      <div class="grid-2">
        <div>
          <h2 style="font-size: clamp(1.75rem, 3vw, 2.3rem); color: var(--breza-900); margin: 0 0 0.75rem;">Máte nápad? Zapojte sa.</h2>
          <div class="section-bar section-bar-left"></div>
          <p style="font-size: 1.05rem; color: var(--muted);">
            Brezovicu tvoríme spoločne. Zaujímajú nás vaše názory na to, čo by sa dalo v našej obci zlepšiť. Nechajte nám správu alebo podnet.
          </p>

          <div class="contact-list">
            <div class="contact-item">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
              <a href="mailto:podnety@zabrezovicu.sk">podnety@zabrezovicu.sk</a>
            </div>
            <div class="contact-item">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
              <a href="tel:+421905012959">+421 905 012 959</a>
            </div>
            <div class="contact-item">
              <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
              <a href="https://www.facebook.com/profile.php?id=61594409182765" target="_blank" rel="noopener noreferrer">Spoločne za Brezovicu</a>
            </div>
          </div>
        </div>

        <div class="form-box">
          <form id="contact-form" novalidate>
            <!-- Honeypot field against bots -->
            <div class="hp-field" aria-hidden="true">
              <label for="website">Webstránka</label>
              <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-field">
              <label for="name">Vaše meno</label>
              <input type="text" id="name" name="name" required maxlength="120" autocomplete="name">
            </div>
            <div class="form-field">
              <label for="email">Váš e-mail</label>
              <input type="email" id="email" name="email" required maxlength="180" autocomplete="email">
            </div>
            <div class="form-field">
              <label for="message">Váš nápad / podnet pre obec</label>
              <textarea id="message" name="message" rows="4" required maxlength="5000"></textarea>
            </div>
            <button type="submit" id="submit-btn" class="btn btn-primary" style="width:100%; border-radius:var(--radius-sm);">
              <span id="submit-text">Odoslať podnet</span>
            </button>
            <p id="form-result" class="form-msg" role="status" aria-live="polite"></p>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>

<div id="toast-message" class="toast" role="status" aria-live="polite">
  <strong>Ďakujeme za váš podnet!</strong> Budeme sa mu venovať.
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
