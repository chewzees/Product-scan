<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/helpers.php';

$history = load_history();
$pageTitle = 'History · Scan System';
$active = 'history';
require __DIR__ . '/includes/header.php';
?>

<main class="page-shell">
  <div class="section-inner">
    <p class="section-kicker">Archive</p>
    <h1 class="section-title">Scan history</h1>
    <p class="page-lead">Every successful lookup lands here — barcode, product name, and timestamp.</p>

    <?php if (!$history): ?>
      <div class="empty">No history yet.</div>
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
  </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
