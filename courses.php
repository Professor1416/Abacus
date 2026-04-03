<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Our Courses';
$metaDesc  = 'Explore our 8-level abacus curriculum — designed for children aged 5 to 14. Outcome-based, certified, and competition-ready.';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
  <div class="container">
    <span class="page-header-label">Our Programmes</span>
    <h1 class="page-header-title">8 Levels. One Complete Journey.</h1>
    <p class="page-header-sub">A structured curriculum taking your child from beginner to mental math expert.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Courses</div>
  </div>
</div>

<!-- Courses Detail -->
<section class="section">
  <div class="container">
    <div class="courses-grid">
      <?php
      $courses = [
        [
          'level' => 'Level 1', 'title' => 'Beginner — Single Digits',
          'age' => '5–6 years', 'duration' => '4 months', 'sessions' => '2x per week',
          'outcomes' => ['Understand abacus structure and bead values','Basic addition & subtraction within 10','Number recognition and counting fluency','Build hand-eye coordination and focus'],
        ],
        [
          'level' => 'Level 2', 'title' => 'Beginner — Double Digits',
          'age' => '6–7 years', 'duration' => '4 months', 'sessions' => '2x per week',
          'outcomes' => ['Two-digit addition and subtraction','Small friend and big friend formulas','Introduction to mental visualization','Improved concentration and memory'],
        ],
        [
          'level' => 'Level 3', 'title' => 'Intermediate — Three Digits',
          'age' => '7–9 years', 'duration' => '5 months', 'sessions' => '2x per week',
          'outcomes' => ['Three-digit operations with speed','Carrying and borrowing techniques','Introduction to multiplication tables','Timed practice for accuracy development'],
        ],
        [
          'level' => 'Level 4', 'title' => 'Intermediate — Multiplication',
          'age' => '8–10 years', 'duration' => '5 months', 'sessions' => '2x per week',
          'outcomes' => ['Multi-digit multiplication on abacus','Division fundamentals','Mental abacus (anzan) introduction','Competition preparation basics'],
        ],
        [
          'level' => 'Level 5', 'title' => 'Advanced — Speed Math',
          'age' => '9–11 years', 'duration' => '6 months', 'sessions' => '3x per week',
          'outcomes' => ['High-speed mental calculation','Complex division and remainders','Abacus-free mental visualization','District-level competition readiness'],
        ],
        [
          'level' => 'Level 6', 'title' => 'Advanced — Mental Arithmetic',
          'age' => '10–12 years', 'duration' => '6 months', 'sessions' => '3x per week',
          'outcomes' => ['Pure mental math without abacus','Decimals and fractions on abacus','Speed drills with timing benchmarks','State-level competition preparation'],
        ],
        [
          'level' => 'Level 7', 'title' => 'Expert — Mastery Track',
          'age' => '11–13 years', 'duration' => '8 months', 'sessions' => '3x per week',
          'outcomes' => ['Expert-level mental arithmetic speed','Mixed operation problem solving','Flash anzan (image calculation)','National competition standards'],
        ],
        [
          'level' => 'Level 8', 'title' => 'Expert — Championship',
          'age' => '12–14 years', 'duration' => '8 months', 'sessions' => '3x per week',
          'outcomes' => ['Championship-level computation','Speed records and benchmarking','Full certification examination','Mentorship and teaching readiness'],
        ],
      ];

      foreach ($courses as $i => $c): ?>
      <div class="course-card fade-up">
        <div class="course-header" data-level="<?= $i + 1 ?>">
          <div class="course-level-badge"><?= htmlspecialchars($c['level']) ?></div>
          <div class="course-name"><?= htmlspecialchars($c['title']) ?></div>
        </div>
        <div class="course-body">
          <div class="course-meta">
            <div class="course-meta-item"><i class="fas fa-child"></i> <?= htmlspecialchars($c['age']) ?></div>
            <div class="course-meta-item"><i class="fas fa-clock"></i> <?= htmlspecialchars($c['duration']) ?></div>
            <div class="course-meta-item"><i class="fas fa-calendar"></i> <?= htmlspecialchars($c['sessions']) ?></div>
          </div>
          <div class="course-outcomes">
            <div class="course-outcomes-title">What Your Child Will Learn</div>
            <?php foreach ($c['outcomes'] as $outcome): ?>
            <div class="course-outcome-item"><?= htmlspecialchars($outcome) ?></div>
            <?php endforeach; ?>
          </div>
          <a href="admission.php" class="btn btn-primary btn-full">Enroll in <?= htmlspecialchars($c['level']) ?></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section section-alt">
  <div class="container">
    <div class="cta-banner">
      <h2 class="cta-title">Not Sure Which Level to Start?</h2>
      <p class="cta-sub">Our team conducts a free assessment for every new student to determine the ideal starting point.</p>
      <div class="cta-actions">
        <a href="admission.php" class="btn btn-white btn-lg">Book Free Assessment</a>
        <a href="contact.php" class="btn btn-outline-white btn-lg">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
