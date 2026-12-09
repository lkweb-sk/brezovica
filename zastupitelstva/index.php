<?php
$page_title       = 'Zasadnutia OZ | Spoločne za Brezovicu';
$page_description = 'Prehľadný archív zasadnutí obecného zastupiteľstva v Brezovici. Zistite, aké rozhodnutia padli a kto ako hlasoval.';
$page_canonical   = 'https://www.zabrezovicu.sk/zastupitelstva/';
$active_nav       = 'zastupitelstva';

require dirname(__DIR__) . '/includes/header.php';

$dataDir  = __DIR__ . '/data';
$sessions = [];

if (is_dir($dataDir)) {
    $files = glob($dataDir . '/*.json') ?: [];
    rsort($files); // newest first (YYYY-MM-DD prefix)
    foreach ($files as $file) {
        $decoded = json_decode((string)@file_get_contents($file), true);
        if (is_array($decoded)) {
            $decoded['slug'] = $decoded['slug'] ?? basename($file, '.json');
            $sessions[] = $decoded;
        }
    }
}
?>

<header class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Drobčeková navigácia">
      <a href="/">Domov</a>
      <span aria-hidden="true">/</span>
      <span>Zasadnutia OZ</span>
    </nav>
    <span class="pill pill-accent">Transparentná obec</span>
    <h1>Ako hlasujú vaši poslanci?</h1>
    <p class="hero-sub">
      Prehľadný archív zasadnutí obecného zastupiteľstva v Brezovici. Zistite, aké rozhodnutia padli, aké iniciatívy zazneli a kto ako hlasoval.
    </p>
  </div>
</header>

<main class="section">
  <div class="container">
    <?php if (!empty($sessions)): ?>
      <div class="grid-3">
        <?php foreach ($sessions as $s):
          $slug     = $s['slug'];
          $num      = $s['session_number'] ?? '?';
          $dateFmt  = $s['date_formatted'] ?? ($s['date'] ?? '');
          $year     = substr((string)($s['date'] ?? ''), 0, 4);
          $present  = $s['attendance']['present'] ?? '?';
          $total    = $s['attendance']['total'] ?? '?';
          $itemsCnt = isset($s['items']) && is_array($s['items']) ? count($s['items']) : 0;
          $topPts   = isset($s['top_points']) && is_array($s['top_points']) ? array_slice($s['top_points'], 0, 3) : [];
          $href     = '/zastupitelstva/zaznam.php?id=' . rawurlencode($slug);
        ?>
          <article class="session-card">
            <div class="session-card-bar"></div>
            <div class="session-card-body">
              <div class="session-card-head">
                <h2><?php echo e($num); ?>. zasadnutie OZ</h2>
                <?php if ($year !== ''): ?>
                  <span class="year-tag"><?php echo e($year); ?></span>
                <?php endif; ?>
              </div>

              <div class="session-meta">
                <span>Dátum: <strong><?php echo e($dateFmt); ?></strong></span>
                <span>Účasť: <strong><?php echo e($present); ?>/<?php echo e($total); ?></strong></span>
                <span>Bodov: <strong><?php echo e($itemsCnt); ?></strong></span>
              </div>

              <?php if (!empty($topPts)): ?>
                <ul class="session-highlights-preview">
                  <?php foreach ($topPts as $pt): ?>
                    <li><?php echo e($pt['title'] ?? ''); ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <a href="<?php echo e($href); ?>" class="btn btn-outline btn-sm" style="width:100%; margin-top:auto;">
                Zobraziť priebeh a hlasovania &rarr;
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card" style="text-align:center; padding:3rem;">
        <p style="margin:0; color:var(--muted);">Zatiaľ nie sú zverejnené žiadne záznamy zo zasadnutí.</p>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
