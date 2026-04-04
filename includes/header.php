<?php
$pageTitle = $pageTitle ?? SITE_NAME;
$metaDesc  = $metaDesc  ?? 'Abacus training for children aged 5–14. Build speed, accuracy, and mental arithmetic skills.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>">
  <meta property="og:type" content="website">
  <title><?= htmlspecialchars($pageTitle) ?> | <?= SITE_NAME ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>

<nav class="navbar" id="navbar">
  <div class="container">
    <div class="navbar-inner">

      <a href="index.php" class="navbar-brand">
        <div class="brand-icon">A</div>
        <div class="brand-text">
          <div class="brand-name"><?= SITE_NAME ?></div>
          <div class="brand-tagline"><?= SITE_TAGLINE ?></div>
        </div>
      </a>

      <nav class="nav-links" id="navLinks">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="courses.php">Courses</a>
        <a href="faculty.php">Faculty</a>
        <a href="gallery.php">Gallery</a>
        <a href="testimonials.php">Testimonials</a>
        <a href="careers.php">Careers</a>
        <a href="contact.php">Contact</a>
        <a href="admission.php" class="btn btn-primary">Enroll Now</a>
      </nav>

      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</nav>
