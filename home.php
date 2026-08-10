<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$history = array_slice(load_history(), 0, 8);
$pageTitle = 'Home · Scan System';
$active = 'home';
$extraScripts = '<script src="assets/js/app.js"></script>';
require __DIR__ . '/includes/header.php';
?>

<main class="page-shell">
  <div class="section-inner">
    <section class="short-hero">
      <p class="section-kicker">Scan System</p>
      <h1 class="hero-title short">Product Scan</h1>
      <p class="page-lead">Scan a barcode or search manually to pull product data.</p>
      <div class="scan-actions">
        <a class="btn" href="scan.php">Start Scan</a>
        <a class="btn btn-ghost" href="#manual-search">Manual Search</a>
      </div>
    </section>

    <section class="compact-section" id="manual-search">
      <h2 class="compact-title">Manual barcode search</h2>
      <form class="search-box" id="lookup-form">
        <input
          id="barcode"
          name="barcode"
          type="text"
          inputmode="numeric"
          placeholder="Enter barcode number…"
          autocomplete="off"
          required
        >
        <button class="btn" type="submit">Search</button>
      </form>
      <p class="hint">
        Try:
        <code>3017620422003</code>,
        <code>5449000000996</code>,
        <code>8901030065402</code>
      </p>
      <div class="product-card" id="product-card" aria-live="polite"></div>
    </section>

    <section class="compact-section">
      <div class="compact-head">
        <h2 class="compact-title">Recent scanned products</h2>
        <a class="text-link" href="history.php">View all</a>
      </div>
      <?php if (!$history): ?>
        <div class="empty">No scans yet. Search a barcode to begin.</div>
      <?php else: ?>
        <table class="history-table">
          <thead>
            <tr>
              <th>Barcode</th>
              <th>Product name</th>
              <th>Scanned at</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($history as $row): ?>
              <tr>
                <td><?= htmlspecialchars((string)$row['barcode'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars((string)$row['scanned_at'], ENT_QUOTES, 'UTF-8') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
