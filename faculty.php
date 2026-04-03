<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Our Faculty';
$metaDesc  = 'Meet the expert educators behind Abacus Excellence Institute — certified, experienced, and passionate about every child.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Our Team</span>
    <h1 class="page-header-title">Faculty Who Truly Care</h1>
    <p class="page-header-sub">Every trainer at our institute is certified, background-checked, and deeply passionate about child education.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Faculty</div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="faculty-grid">
      <?php
      $faculty = [
        ['name'=>'Mrs. Priya Sharma','role'=>'Head of Curriculum & Senior Trainer','qual'=>'M.Sc. Mathematics, B.Ed.','exp'=>'14 Years','init'=>'PS','color'=>'#1a53cc'],
        ['name'=>'Mr. Rajesh Kulkarni','role'=>'Master Trainer — Levels 5–8','qual'=>'B.Sc. Mathematics, UCMAS Certified','exp'=>'11 Years','init'=>'RK','color'=>'#0a1f44'],
        ['name'=>'Mrs. Sunita Pawar','role'=>'Junior Levels Specialist (1–4)','qual'=>'B.Ed. Primary Education, JACA Certified','exp'=>'8 Years','init'=>'SP','color'=>'#ea580c'],
        ['name'=>'Mr. Amit Desai','role'=>'Competition Coach & Trainer','qual'=>'B.Sc. Statistics, National Abacus Champion 2014','exp'=>'9 Years','init'=>'AD','color'=>'#1340a0'],
        ['name'=>'Mrs. Rekha Joshi','role'=>'Foundation Batch Trainer','qual'=>'Diploma in Early Childhood Education','exp'=>'6 Years','init'=>'RJ','color'=>'#059669'],
        ['name'=>'Mr. Suresh Nair','role'=>'Speed Math & Mental Arithmetic','qual'=>'B.Tech, Abacus International Certified','exp'=>'7 Years','init'=>'SN','color'=>'#7c3aed'],
      ];
      foreach ($faculty as $f): ?>
      <div class="faculty-card fade-up">
        <div class="faculty-photo" style="background:<?= $f['color'] ?>22">
          <img src="assets/images/faculty/<?= strtolower(str_replace(' ', '-', $f['name'])) ?>.jpg" 
               alt="<?= htmlspecialchars($f['name']) ?>"
               onerror="this.style.display='none';this.parentElement.innerHTML='<span style=font-size:3rem;font-weight:700;color:<?= $f['color'] ?>'><?= $f['init'] ?></span>'">
        </div>
        <div class="faculty-body">
          <div class="faculty-name"><?= htmlspecialchars($f['name']) ?></div>
          <div class="faculty-role"><?= htmlspecialchars($f['role']) ?></div>
          <div class="faculty-qual"><?= htmlspecialchars($f['qual']) ?></div>
          <span class="faculty-exp-badge"><i class="fas fa-star" style="color:#f59e0b;margin-right:4px"></i><?= htmlspecialchars($f['exp']) ?> Experience</span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Join the team CTA -->
<section class="section section-alt">
  <div class="container text-center fade-up">
    <span class="section-label">Join Our Team</span>
    <h2 class="section-title">Passionate About Teaching Children?</h2>
    <div class="section-divider center"></div>
    <p class="section-sub" style="margin-bottom:32px">We're always looking for dedicated educators who want to make a real difference. Check our open positions.</p>
    <a href="careers.php" class="btn btn-primary btn-lg">View Open Positions</a>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
