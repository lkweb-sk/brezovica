<?php
$dataDir = __DIR__ . '/data';
$rawId   = isset($_GET['id']) ? (string)$_GET['id'] : '';
// Strict whitelist for slug (alphanumeric, dash, underscore) to prevent path traversal
$slug    = preg_replace('/[^a-zA-Z0-9_-]/', '', $rawId);

$files = is_dir($dataDir) ? (glob($dataDir . '/*.json') ?: []) : [];
sort($files); // chronological order for prev/next navigation
$slugs = array_map(static fn($f) => basename($f, '.json'), $files);

$sessionPath = $slug !== '' ? ($dataDir . '/' . $slug . '.json') : '';
$session     = ($sessionPath !== '' && is_file($sessionPath))
    ? json_decode((string)@file_get_contents($sessionPath), true)
    : null;

if (!is_array($session)) {
    http_response_code(404);
    $page_title       = 'Zasadnutie sa nenašlo | Spoločne za Brezovicu';
    $page_description = 'Požadovaný záznam zo zasadnutia obecného zastupiteľstva nebol nájdený.';
    $page_canonical   = 'https://www.zabrezovicu.sk/zastupitelstva/';
    $active_nav       = 'zastupitelstva';
    require dirname(__DIR__) . '/includes/header.php';
    ?>
    <main class="section">
      <div class="container-narrow">
        <div class="card" style="text-align:center; padding:3rem 1.5rem;">
          <h1 style="margin-top:0; color:var(--breza-900);">Zasadnutie sa nenašlo</h1>
          <p style="color:var(--muted); margin-bottom:1.5rem;">Záznam, ktorý hľadáte, neexistuje alebo bol presunutý.</p>
          <a href="/zastupitelstva/" class="btn btn-primary">Späť na zoznam zasadnutí</a>
        </div>
      </div>
    </main>
    <?php
    require dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$num     = $session['session_number'] ?? '?';
$dateFmt = $session['date_formatted'] ?? ($session['date'] ?? '');
$idx     = array_search($slug, $slugs, true);
$prevSlug = ($idx !== false && $idx > 0) ? $slugs[$idx - 1] : null;
$nextSlug = ($idx !== false && $idx < count($slugs) - 1) ? $slugs[$idx + 1] : null;

$page_title       = $num . '. zasadnutie OZ (' . $dateFmt . ') | Spoločne za Brezovicu';
$page_description = 'Prehľad rozhodnutí, uznesení a hlasovaní poslancov z ' . $num . '. zasadnutia obecného zastupiteľstva v Brezovici zo dňa ' . $dateFmt . '.';
$page_canonical   = 'https://www.zabrezovicu.sk/zastupitelstva/zaznam.php?id=' . rawurlencode($slug);
$active_nav       = 'zastupitelstva';

require dirname(__DIR__) . '/includes/header.php';

function statusBadgeClass(string $status): string {
    switch ($status) {
        case 'schvalene':
            return 'status-badge status-approved';
        case 'neschvalene':
            return 'status-badge status-rejected';
        case 'diskusia':
            return 'status-badge status-discussion';
        case 'procedura':
            return 'status-num';
        default:
            return 'status-badge status-noted';
    }
}
?>

<header class="page-hero">
  <div class="container-narrow">
    <nav class="breadcrumb" aria-label="Drobčeková navigácia">
      <a href="/">Domov</a>
      <span aria-hidden="true">/</span>
      <a href="/zastupitelstva/">Zasadnutia OZ</a>
      <span aria-hidden="true">/</span>
      <span><?php echo e($num); ?>. zasadnutie</span>
    </nav>
    <div class="page-hero-top">
      <span class="pill pill-accent">Záznam zo zasadnutia</span>
      <button type="button" class="btn btn-glass btn-sm no-print" onclick="window.print()">Vytlačiť / PDF</button>
    </div>
    <h1><?php echo e($num); ?>. zasadnutie Obecného zastupiteľstva</h1>
    <p class="hero-sub">Konané dňa <?php echo e($dateFmt); ?> &bull; Volebné obdobie <?php echo e($session['term'] ?? ''); ?></p>
  </div>
</header>

<main class="section" style="padding-top: 2.25rem;">
  <div class="container-narrow">

    <!-- Hlavičková karta so štatistikami -->
    <section class="session-header-card" aria-label="Súhrnné údaje zasadnutia">
      <div class="session-stats-row" style="margin-top:0;">
        <div class="session-stat-box">
          <span class="lbl">Prítomní poslanci</span>
          <span class="val"><?php echo e($session['attendance']['present'] ?? '?'); ?> / <?php echo e($session['attendance']['total'] ?? '?'); ?></span>
        </div>
        <div class="session-stat-box">
          <span class="lbl">Starosta</span>
          <span class="val"><?php echo e($session['mayor'] ?? ''); ?></span>
        </div>
      </div>

      <?php if (isset($session['initiatives'])): ?>
        <div class="initiatives-strip">
          <div>
            <span style="display:block; font-size:0.84rem; font-weight:700; color:var(--muted);">Návrhy poslancov</span>
            <span class="init-num"><?php echo e($session['initiatives']['councilors'] ?? 0); ?></span>
            <?php if (!empty($session['initiatives']['councilors_note'])): ?>
              <span class="init-note">(<?php echo e($session['initiatives']['councilors_note']); ?>)</span>
            <?php endif; ?>
          </div>
          <div>
            <span style="display:block; font-size:0.84rem; font-weight:700; color:var(--muted);">Návrhy starostu</span>
            <span class="init-num"><?php echo e($session['initiatives']['mayor'] ?? 0); ?></span>
            <?php if (!empty($session['initiatives']['mayor_note'])): ?>
              <span class="init-note">(<?php echo e($session['initiatives']['mayor_note']); ?>)</span>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </section>

    <!-- TOP 3 body -->
    <?php if (!empty($session['top_points']) && is_array($session['top_points'])): ?>
      <section class="top3-box" aria-label="Najdôležitejšie body rokovania">
        <h2>TOP <?php echo count($session['top_points']); ?> body z tohto rokovania v skratke</h2>
        <div class="grid-3" style="gap: 1rem;">
          <?php foreach ($session['top_points'] as $i => $tp): ?>
            <div class="top3-item">
              <div class="top3-num"><?php echo $i + 1; ?></div>
              <h3><?php echo e($tp['title'] ?? ''); ?></h3>
              <p><?php echo e($tp['summary'] ?? ''); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <!-- Akordeóny s hlasovaniami -->
    <section aria-label="Prehľad hlasovaní a rozhodnutí">
      <h2 style="font-size:1.35rem; color:var(--breza-900); margin:0 0 1rem;">Prehľad hlasovaní a rozhodnutí</h2>

      <div class="accordion-list">
        <?php foreach (($session['items'] ?? []) as $idxItem => $item):
          $itemId     = 'acc-' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($item['id'] ?? $idxItem));
          $status     = (string)($item['status'] ?? 'na_vedomie');
          $statusLbl  = (string)($item['status_label'] ?? 'NA VEDOMIE');
          $highlight  = !empty($item['highlight']);
          $votes      = is_array($item['votes'] ?? null) ? $item['votes'] : [];
        ?>
          <div class="accordion-item <?php echo $highlight ? 'accent-danger' : ''; ?>">
            <button type="button" class="accordion-trigger" aria-expanded="false" aria-controls="<?php echo e($itemId); ?>">
              <span class="acc-left">
                <span class="<?php echo e(statusBadgeClass($status)); ?>"><?php echo e($statusLbl); ?></span>
                <span><?php echo e($item['title'] ?? ''); ?></span>
              </span>
              <svg class="acc-chevron" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
              </svg>
            </button>

            <div id="<?php echo e($itemId); ?>" class="accordion-panel">
              <?php if (!empty($item['summary'])): ?>
                <p><?php echo e($item['summary']); ?></p>
              <?php endif; ?>

              <?php if (!empty($item['bullets']) && is_array($item['bullets'])): ?>
                <ul style="margin:0 0 0.9rem; padding-left:1.25rem;">
                  <?php foreach ($item['bullets'] as $b): ?>
                    <li style="margin-bottom:0.4rem;"><?php echo e($b); ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <?php if (!empty($votes)): ?>
                <div class="vote-box">
                  <?php if (!empty($votes['note'])): ?>
                    <p class="vote-other"><em><?php echo e($votes['note']); ?></em></p>
                  <?php endif; ?>
                  <?php if (isset($votes['for'])): ?>
                    <p><strong class="vote-yes">ZA (<?php echo e($votes['for']['count'] ?? 0); ?>):</strong> <?php echo e($votes['for']['names'] ?: '–'); ?></p>
                  <?php endif; ?>
                  <?php if (isset($votes['against'])): ?>
                    <p><strong class="vote-no">PROTI (<?php echo e($votes['against']['count'] ?? 0); ?>):</strong> <?php echo e($votes['against']['names'] ?: '–'); ?></p>
                  <?php endif; ?>
                  <?php if (!empty($votes['abstained']['count'])): ?>
                    <p class="vote-other"><strong>ZDRŽAL SA (<?php echo e($votes['abstained']['count']); ?>):</strong> <?php echo e($votes['abstained']['names'] ?? ''); ?></p>
                  <?php endif; ?>
                  <?php if (!empty($votes['did_not_vote']['count'])): ?>
                    <p class="vote-other"><strong>NEHLASOVAL (<?php echo e($votes['did_not_vote']['count']); ?>):</strong> <?php echo e($votes['did_not_vote']['names'] ?? ''); ?></p>
                  <?php endif; ?>
                  <?php if (!empty($votes['absent']['count'])): ?>
                    <p class="vote-other"><strong>NEPRÍTOMNÍ (<?php echo e($votes['absent']['count']); ?>):</strong> <?php echo e($votes['absent']['names'] ?? ''); ?></p>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <?php if (!empty($session['source_note'])): ?>
      <p style="text-align:center; font-size:0.8rem; color:var(--muted); margin-top:2rem;">
        <?php echo e($session['source_note']); ?>
      </p>
    <?php endif; ?>

    <!-- Prev / Next Session Navigation -->
    <nav class="session-pager no-print" aria-label="Navigácia medzi zasadnutiami">
      <?php if ($prevSlug !== null): ?>
        <a href="/zastupitelstva/zaznam.php?id=<?php echo e(rawurlencode($prevSlug)); ?>" class="btn btn-outline btn-sm">&larr; Staršie zasadnutie</a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>

      <a href="/zastupitelstva/" class="btn btn-outline btn-sm">Všetky zasadnutia</a>

      <?php if ($nextSlug !== null): ?>
        <a href="/zastupitelstva/zaznam.php?id=<?php echo e(rawurlencode($nextSlug)); ?>" class="btn btn-outline btn-sm">Novšie zasadnutie &rarr;</a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>
    </nav>

  </div>
</main>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
