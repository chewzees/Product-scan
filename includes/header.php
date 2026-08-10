<?php
declare(strict_types=1);

if (!isset($active)) {
    $active = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Scan System', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,500;0,6..96,600;1,6..96,500;1,6..96,600&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body>
  <header class="site-header">
    <a class="brand" href="home.php">
      <span class="brand-mark" aria-hidden="true"></span>
      Scan System
    </a>
    <nav class="nav" aria-label="Primary">
      <a class="<?= $active === 'home' ? 'is-active' : '' ?>" href="home.php">Home</a>
      <a class="<?= $active === 'scan' ? 'is-active' : '' ?>" href="scan.php">Scan</a>
      <a class="<?= $active === 'history' ? 'is-active' : '' ?>" href="history.php">History</a>
      <a class="<?= $active === 'about' ? 'is-active' : '' ?>" href="about.php">Manual</a>
    </nav>
    <div class="header-cta">
      <a class="btn" href="scan.php">Start Scan</a>
    </div>
  </header>
