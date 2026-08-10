<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/stats.php';

$stats = project_tech_stats(__DIR__);
$pageTitle = 'User Manual · Scan System';
$active = 'about';
require __DIR__ . '/includes/header.php';
?>

<main class="page-shell">
  <div class="section-inner">
    <p class="section-kicker">Documentation</p>
    <h1 class="section-title">User manual</h1>
    <p class="page-lead">
      How to run Scan System locally, use each page, and what technologies power this project.
    </p>

    <section class="compact-section">
      <h2 class="compact-title">Quick start</h2>
      <ol class="manual-list">
        <li>Start <strong>Apache</strong> in XAMPP.</li>
        <li>Open <code>http://localhost/Product_Scan/</code> in your browser.</li>
        <li>Use <strong>Manual Search</strong> on Home, or open <strong>Scan</strong> for the camera.</li>
        <li>Check <strong>History</strong> anytime to review past lookups.</li>
      </ol>
    </section>

    <section class="compact-section">
      <h2 class="compact-title">How to use</h2>
      <div class="manual-grid">
        <article>
          <h3>Home</h3>
          <p>Enter a barcode and press Search. Product details appear below, and the scan is saved to history.</p>
        </article>
        <article>
          <h3>Scan</h3>
          <p>Click Start camera, allow permission, then point at a barcode. The app looks it up automatically.</p>
        </article>
        <article>
          <h3>History</h3>
          <p>Browse every successful scan: barcode, product name, and timestamp stored in local JSON.</p>
        </article>
        <article>
          <h3>Sample barcodes</h3>
          <p>Try <code>3017620422003</code>, <code>5449000000996</code>, or <code>8901030065402</code> if you need a quick test.</p>
        </article>
      </div>
    </section>

    <section class="compact-section">
      <h2 class="compact-title">Tech stack usage</h2>
      <p class="hint" style="margin-top:0;margin-bottom:1rem;">
        Live count from project source files
        · <?= (int)$stats['total_files'] ?> files
        · <?= number_format($stats['total_lines']) ?> lines
        · <?= htmlspecialchars(format_bytes($stats['total_bytes']), ENT_QUOTES, 'UTF-8') ?>
      </p>

      <div class="stats-grid">
        <?php foreach ($stats['by_type'] as $row): ?>
          <?php if ($row['files'] === 0) continue; ?>
          <article class="stat-card">
            <p class="stat-label"><?= htmlspecialchars($row['label'], ENT_QUOTES, 'UTF-8') ?></p>
            <p class="stat-value"><?= number_format($row['lines']) ?></p>
            <p class="stat-meta">
              <?= (int)$row['files'] ?> file<?= $row['files'] === 1 ? '' : 's' ?>
              · <?= htmlspecialchars(format_bytes($row['bytes']), ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php
              $pct = $stats['total_lines'] > 0
                ? round(($row['lines'] / $stats['total_lines']) * 100)
                : 0;
            ?>
            <div class="stat-bar" aria-hidden="true">
              <span style="width: <?= $pct ?>%;"></span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="compact-section">
      <h2 class="compact-title">Project map</h2>
      <ul class="manual-list plain">
        <li><code>home.php</code> — landing page with manual search</li>
        <li><code>scan.php</code> — camera barcode scanning</li>
        <li><code>history.php</code> — saved scan log</li>
        <li><code>api/lookup.php</code> — barcode lookup API</li>
        <li><code>includes/helpers.php</code> — history + Open Food Facts logic</li>
        <li><code>assets/css/style.css</code> — dark editorial styles</li>
        <li><code>assets/js/app.js</code> / <code>scan.js</code> — search + camera scripts</li>
        <li><code>data/history.json</code> — local scan history storage</li>
      </ul>
    </section>

    <section class="compact-section">
      <h2 class="compact-title">Notes</h2>
      <ul class="manual-list plain">
        <li>Product data comes from <strong>Open Food Facts</strong> when online; a local fallback is used if lookup fails.</li>
        <li>Camera scanning needs HTTPS or <code>localhost</code>, plus browser permission.</li>
        <li>No login is required — this build is open for local use.</li>
      </ul>
      <div class="scan-actions" style="margin-top:1.25rem;">
        <a class="btn" href="home.php">Back to Home</a>
        <a class="btn btn-ghost" href="scan.php">Open Scan</a>
      </div>
    </section>
  </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
