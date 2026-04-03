<?php
// $pageTitle and $activeNav must be set before including this
$pageTitle  = $pageTitle  ?? 'Dashboard';
$activeNav  = $activeNav  ?? 'dashboard';
$adminEmail = $_SESSION['admin_email'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> | Admin — Abacus Excellence</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <meta name="robots" content="noindex, nofollow">
</head>
<body>

<div class="admin-wrapper">

<!-- SIDEBAR -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-brand">
    <div class="sidebar-brand-icon">A</div>
    <div>
      <div class="sidebar-brand-name">Abacus Excellence</div>
      <div class="sidebar-brand-sub">Admin Panel</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-label">Main</div>
    <a href="dashboard.php" class="<?= $activeNav === 'dashboard' ? 'active' : '' ?>">
      <i class="fas fa-tachometer-alt" style="width:16px"></i> Dashboard
    </a>

    <div class="sidebar-section-label">Applications</div>
    <a href="admissions.php" class="<?= $activeNav === 'admissions' ? 'active' : '' ?>">
      <i class="fas fa-graduation-cap" style="width:16px"></i> Admissions
    </a>
    <a href="careers.php" class="<?= $activeNav === 'careers' ? 'active' : '' ?>">
      <i class="fas fa-briefcase" style="width:16px"></i> Career Apps
    </a>
    <a href="messages.php" class="<?= $activeNav === 'messages' ? 'active' : '' ?>">
      <i class="fas fa-envelope" style="width:16px"></i> Messages
    </a>

    <div class="sidebar-section-label">Site</div>
    <a href="../index.php" target="_blank">
      <i class="fas fa-external-link-alt" style="width:16px"></i> View Website
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="logout.php">
      <i class="fas fa-sign-out-alt" style="width:16px"></i> Logout
    </a>
  </div>
</aside>

<!-- MAIN AREA -->
<main class="admin-main">

  <!-- Top Header -->
  <header class="admin-header">
    <div>
      <div class="header-title"><?= htmlspecialchars($pageTitle) ?></div>
      <div class="header-sub"><?= date('l, d F Y') ?></div>
    </div>
    <div class="header-actions">
      <div class="header-admin-badge">
        <i class="fas fa-user-circle" style="color:var(--blue-500)"></i>
        <?= htmlspecialchars($adminEmail) ?>
      </div>
    </div>
  </header>

  <!-- Content -->
  <div class="admin-content">
