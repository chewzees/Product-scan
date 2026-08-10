<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'Scan · Scan System';
$active = 'scan';
$extraHead = '<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js" defer></script>';
$extraScripts = '<script src="assets/js/app.js"></script><script src="assets/js/scan.js"></script>';
require __DIR__ . '/includes/header.php';
?>

<main class="page-shell">
  <div class="section-inner">
    <p class="section-kicker">Camera</p>
    <h1 class="section-title">Live barcode scan</h1>
    <p class="page-lead">
      Allow camera access, then point at a barcode. Matched products are saved to your local history automatically.
    </p>

    <div class="scan-stage">
      <div id="reader"></div>
      <div class="scan-actions">
        <button class="btn" id="start-scan" type="button">Start camera</button>
        <button class="btn btn-ghost" id="stop-scan" type="button">Stop</button>
      </div>
      <div class="product-card is-visible" id="product-card">
        <p class="muted" style="margin:0;">Waiting for a barcode…</p>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
