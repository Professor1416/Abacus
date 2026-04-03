<?php
// Determine base path dynamically
$base = rtrim(str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']), '/');
$isAdmin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$assetBase = $isAdmin ? '../assets' : 'assets';
$pubBase   = $isAdmin ? '../' : '';

// Page title
$pageTitle = $pageTitle ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $metaDesc ?? 'Abacus Excellence Institute — Helping children develop mental math skills through the ancient art of abacus.' ?>">
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="<?= $pageTitle ?>">
  <meta property="og:description" content="<?= $metaDesc ?? 'Abacus training for children aged 5–14. Build speed, accuracy, and mental arithmetic skills.' ?>">
  <meta property="og:type" content="website">
  <title><?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?></title>

  <!-- Preconnect -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://cdnjs.cloudflare.com">

  <!-- CSS -->
  <link rel="stylesheet" href="<?= $assetBase ?>/css/main.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAVIGATION -->
<nav class="navbar" id="navbar">
  <div class="container">
    <div class="navbar-inner">
      <a href="<?= $pubBase ?>index.php" class="navbar-brand">
        <div class="brand-icon">A</div>
        <div class="brand-text">
          <div class="brand-name">Abacus Excellence</div>
          <div class="brand-tagline">Institute of Mental Math</div>
        </div>
      </a>

      <nav class="nav-links" id="navLinks">
        <a href="<?= $pubBase ?>index.php">Home</a>
        <a href="<?= $pubBase ?>about.php">About</a>
        <a href="<?= $pubBase ?>courses.php">Courses</a>
        <a href="<?= $pubBase ?>faculty.php">Faculty</a>
        <a href="<?= $pubBase ?>gallery.php">Gallery</a>
        <a href="<?= $pubBase ?>testimonials.php">Testimonials</a>
        <a href="<?= $pubBase ?>careers.php">Careers</a>
        <a href="<?= $pubBase ?>contact.php">Contact</a>
        <a href="<?= $pubBase ?>admission.php" class="btn btn-primary">Enroll Now</a>
      </nav>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>
