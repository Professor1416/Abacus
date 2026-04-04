<?php
require_once 'includes/config.php';
$pageTitle = 'Our Faculty';
$metaDesc  = 'Meet the expert educators behind ' . SITE_NAME . ' — certified, experienced, and passionate about every child.';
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

<!-- Trust Strip -->
<div style="background:var(--blue-50);border-bottom:1px solid var(--blue-100);padding:24px 0">
  <div class="container">
    <div style="display:flex;gap:32px;flex-wrap:wrap;justify-content:center;align-items:center">
      <?php
      $trust = [
        ['fas fa-certificate','All trainers are abacus-certified'],
        ['fas fa-user-check','Background verified'],
        ['fas fa-chalkboard-teacher','Minimum 3 years teaching experience'],
        ['fas fa-heart','Trained in child psychology basics'],
      ];
      foreach ($trust as $t): ?>
      <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;color:var(--blue-800);font-weight:500">
        <i class="<?= $t[0] ?>" style="color:var(--blue-600);font-size:1.1rem"></i>
        <?= htmlspecialchars($t[1]) ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Faculty Grid -->
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:56px">
      <span class="section-label">Meet The Team</span>
      <h2 class="section-title">The People Behind Every Success Story</h2>
      <div class="section-divider center"></div>
      <p class="section-sub">Our trainers don't just teach abacus — they build relationships, track progress, and genuinely invest in every child's growth.</p>
    </div>

    <div class="faculty-grid">
      <?php
      $faculty = [
        [
          'name'  => 'Mrs. Priya Sharma',
          'role'  => 'Head of Curriculum & Senior Trainer',
          'qual'  => 'M.Sc. Mathematics, B.Ed.',
          'exp'   => '14 Years',
          'init'  => 'PS',
          'color' => '#1a53cc',
          'bio'   => 'Priya founded the institute in 2010 with a vision to make quality abacus education accessible to every child. She personally designed all 8 curriculum levels.',
        ],
        [
          'name'  => 'Mr. Rajesh Kulkarni',
          'role'  => 'Master Trainer — Levels 5–8',
          'qual'  => 'B.Sc. Mathematics, UCMAS Certified',
          'exp'   => '11 Years',
          'init'  => 'RK',
          'color' => '#0a1f44',
          'bio'   => 'Rajesh specializes in advanced and expert-level students. Three of his students have won national abacus championships under his coaching.',
        ],
        [
          'name'  => 'Mrs. Sunita Pawar',
          'role'  => 'Junior Levels Specialist (1–4)',
          'qual'  => 'B.Ed. Primary Education, JACA Certified',
          'exp'   => '8 Years',
          'init'  => 'SP',
          'color' => '#ea580c',
          'bio'   => 'Sunita has a gift for making the youngest learners feel safe and excited in the classroom. Her patience and energy are unmatched.',
        ],
        [
          'name'  => 'Mr. Amit Desai',
          'role'  => 'Competition Coach & Trainer',
          'qual'  => 'B.Sc. Statistics, National Abacus Champion 2014',
          'exp'   => '9 Years',
          'init'  => 'AD',
          'color' => '#1340a0',
          'bio'   => 'A national champion himself, Amit brings first-hand competition experience to his coaching. He runs our dedicated competition preparation batches.',
        ],
        [
          'name'  => 'Mrs. Rekha Joshi',
          'role'  => 'Foundation Batch Trainer',
          'qual'  => 'Diploma in Early Childhood Education',
          'exp'   => '6 Years',
          'init'  => 'RJ',
          'color' => '#059669',
          'bio'   => 'Rekha early childhood background means she understands exactly how to engage children aged 5–7. Parents consistently praise her communication.',
        ],
        [
          'name'  => 'Mr. Suresh Nair',
          'role'  => 'Speed Math & Mental Arithmetic',
          'qual'  => 'B.Tech, Abacus International Certified',
          'exp'   => '7 Years',
          'init'  => 'SN',
          'color' => '#7c3aed',
          'bio'   => 'Suresh focuses on building raw calculation speed in Levels 5 and 6. His structured drill sessions have produced some of our fastest mental math students.',
        ],
      ];
      foreach ($faculty as $f): ?>
      <div class="faculty-card fade-up">
        <div class="faculty-photo" style="background:<?= $f['color'] ?>22">
          <img src="assets/images/faculty/<?= strtolower(preg_replace('/[^a-z0-9]/i', '-', $f['name'])) ?>.jpg"
               alt="<?= htmlspecialchars($f['name']) ?>"
               onerror="this.style.display='none';this.parentElement.innerHTML='<span style=font-size:2.8rem;font-weight:700;color:<?= $f['color'] ?>'><?= htmlspecialchars($f['init']) ?></span>'">
        </div>
        <div class="faculty-body">
          <div class="faculty-name"><?= htmlspecialchars($f['name']) ?></div>
          <div class="faculty-role"><?= htmlspecialchars($f['role']) ?></div>
          <div class="faculty-qual"><?= htmlspecialchars($f['qual']) ?></div>
          <p style="font-size:0.82rem;color:var(--gray-500);line-height:1.65;margin-bottom:12px"><?= htmlspecialchars($f['bio']) ?></p>
          <span class="faculty-exp-badge">
            <i class="fas fa-star" style="color:#f59e0b;margin-right:4px"></i>
            <?= htmlspecialchars($f['exp']) ?> Experience
          </span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Hiring CTA -->
<section class="section section-alt">
  <div class="container text-center fade-up">
    <span class="section-label">Join Our Team</span>
    <h2 class="section-title">Passionate About Teaching Children?</h2>
    <div class="section-divider center"></div>
    <p class="section-sub" style="margin-bottom:32px">
      We're always looking for dedicated educators who want to make a real difference in a child's life. View our open positions and apply today.
    </p>
    <a href="careers.php" class="btn btn-primary btn-lg">
      <i class="fas fa-briefcase"></i> View Open Positions
    </a>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
