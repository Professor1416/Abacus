<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'About Us';
$metaDesc  = 'Learn about Abacus Excellence Institute — our history, mission, vision, and the values that drive everything we do.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Our Story</span>
    <h1 class="page-header-title">15 Years of Building Champions</h1>
    <p class="page-header-sub">From a single classroom to a multi-branch institute that has transformed thousands of young minds.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> About Us</div>
  </div>
</div>

<!-- Story Section -->
<section class="section">
  <div class="container">
    <div class="about-grid">
      <div class="about-img-wrap fade-up">
        <div class="about-img-placeholder">
          <img src="assets/images/about-story.jpg" alt="Institute story"
               onerror="this.style.display='none';this.parentElement.innerHTML='<span style=font-size:5rem>🏫</span>'">
        </div>
        <div class="about-badge-card">
          <div class="about-badge-num">2010</div>
          <div class="about-badge-label">Year Founded</div>
        </div>
      </div>
      <div class="fade-up">
        <span class="section-label">Our Story</span>
        <h2 class="section-title">Where It All Began</h2>
        <div class="section-divider"></div>
        <p style="color:var(--gray-600);line-height:1.8;margin-bottom:16px">
          Abacus Excellence Institute was founded in 2010 by Mrs. Priya Sharma with a single batch of 
          8 students and a passionate belief that every Indian child deserves access to world-class 
          mathematical education. What started in a small rented room has grown into a respected 
          multi-branch institute with over 5,000 alumni.
        </p>
        <p style="color:var(--gray-600);line-height:1.8;margin-bottom:24px">
          Our journey has been driven by one constant: results. Year after year, our students go on 
          to top academic positions, win national competitions, and — more importantly — develop an 
          unbreakable relationship with numbers that serves them for the rest of their lives.
        </p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
          <?php
          $milestones = [
            ['2010','Founded with 1 batch of 8 students'],
            ['2013','Opened Branch 2 in East Side'],
            ['2016','First national competition winner'],
            ['2020','Launched online programme'],
          ];
          foreach ($milestones as $m): ?>
          <div style="padding:16px;background:var(--blue-50);border-radius:var(--radius-md);border:1px solid var(--blue-100)">
            <div style="font-family:var(--font-display);font-size:1.5rem;color:var(--blue-700);font-weight:700"><?= $m[0] ?></div>
            <div style="font-size:0.85rem;color:var(--gray-600);margin-top:4px"><?= htmlspecialchars($m[1]) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="section section-alt">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:56px">
      <span class="section-label">Purpose & Direction</span>
      <h2 class="section-title">Mission, Vision & Values</h2>
      <div class="section-divider center"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:28px">
      <?php
      $mvv = [
        ['🎯','Our Mission','To make world-class abacus and mental math education accessible to every child in India — building not just skills, but confidence, discipline, and a lifelong love for learning.'],
        ['🔭','Our Vision','To be India\'s most trusted abacus education institution — recognized for the quality of our outcomes, the warmth of our culture, and the success of every student who walks through our doors.'],
        ['💎','Our Values','Integrity in every interaction. Excellence in every lesson. Genuine care for every child. These are not aspirational words — they are the lived standards of every person on our team.'],
      ];
      foreach ($mvv as $v): ?>
      <div class="why-card fade-up" style="text-align:center">
        <div style="font-size:2.5rem;margin-bottom:16px"><?= $v[0] ?></div>
        <div class="why-title" style="font-size:1.15rem"><?= htmlspecialchars($v[1]) ?></div>
        <div class="why-desc" style="margin-top:10px"><?= htmlspecialchars($v[2]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Achievements -->
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:56px">
      <span class="section-label">Achievements</span>
      <h2 class="section-title">Numbers That Tell the Story</h2>
      <div class="section-divider center"></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px">
      <?php
      $stats = [
        ['5000+','Students Graduated','fas fa-user-graduate'],
        ['3','Active Branches','fas fa-building'],
        ['98%','Parent Satisfaction','fas fa-heart'],
        ['47+','Competition Medals','fas fa-medal'],
      ];
      foreach ($stats as $s): ?>
      <div class="contact-info-card fade-up">
        <div class="contact-icon"><i class="<?= $s[2] ?>"></i></div>
        <div style="font-family:var(--font-display);font-size:2rem;color:var(--blue-700);font-weight:700;margin-bottom:4px"><?= $s[0] ?></div>
        <div class="contact-info-label"><?= htmlspecialchars($s[1]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section section-alt">
  <div class="container">
    <div class="cta-banner fade-up">
      <h2 class="cta-title">Become Part of Our Story</h2>
      <p class="cta-sub">Enroll your child today and join 5,000+ families who have trusted us with their most precious investment.</p>
      <div class="cta-actions">
        <a href="admission.php" class="btn btn-white btn-lg"><i class="fas fa-graduation-cap"></i> Apply Now</a>
        <a href="tel:+919876543210" class="btn btn-outline-white btn-lg"><i class="fas fa-phone"></i> Talk to Us</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
