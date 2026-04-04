<?php
require_once 'includes/config.php';
$pageTitle = 'Our Courses';
$metaDesc  = 'Explore our 8-level abacus curriculum — designed for children aged 5 to 14. Outcome-based, certified, and competition-ready.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Our Programmes</span>
    <h1 class="page-header-title">8 Levels. One Complete Journey.</h1>
    <p class="page-header-sub">A structured curriculum taking your child from total beginner to mental math expert.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Courses</div>
  </div>
</div>

<!-- Quick Overview Bar -->
<div style="background:var(--blue-900);padding:32px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;text-align:center">
      <?php
      $overview = [
        ['8','Programme Levels','fas fa-layer-group'],
        ['5–14','Age Range (Years)','fas fa-child'],
        ['3 hrs','Per Week (Avg)','fas fa-clock'],
        ['Free','Assessment Session','fas fa-star'],
      ];
      foreach ($overview as $o): ?>
      <div>
        <div style="font-family:var(--font-display);font-size:2rem;color:white;font-weight:700;line-height:1"><?= $o[0] ?></div>
        <div style="font-size:0.8rem;color:rgba(255,255,255,.5);margin-top:6px;text-transform:uppercase;letter-spacing:0.06em"><?= htmlspecialchars($o[1]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- All 8 Course Cards -->
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:56px">
      <span class="section-label">Full Curriculum</span>
      <h2 class="section-title">Every Level, Explained</h2>
      <div class="section-divider center"></div>
      <p class="section-sub">Each level builds on the previous. Children progress at their own pace with regular assessments to confirm readiness before advancing.</p>
    </div>

    <div class="courses-grid">
      <?php
      $courses = [
        [
          'badge'    => 'Level 1',
          'title'    => 'Beginner — Single Digits',
          'age'      => '5–6 years',
          'duration' => '4 months',
          'sessions' => '2× per week',
          'outcomes' => [
            'Understand abacus structure and bead values',
            'Basic addition & subtraction within 10',
            'Number recognition and counting fluency',
            'Build hand-eye coordination and focus',
          ],
        ],
        [
          'badge'    => 'Level 2',
          'title'    => 'Beginner — Double Digits',
          'age'      => '6–7 years',
          'duration' => '4 months',
          'sessions' => '2× per week',
          'outcomes' => [
            'Two-digit addition and subtraction',
            'Small friend and big friend formulas',
            'Introduction to mental visualization',
            'Improved concentration and memory retention',
          ],
        ],
        [
          'badge'    => 'Level 3',
          'title'    => 'Intermediate — Three Digits',
          'age'      => '7–9 years',
          'duration' => '5 months',
          'sessions' => '2× per week',
          'outcomes' => [
            'Three-digit operations with speed',
            'Carrying and borrowing techniques',
            'Introduction to multiplication tables',
            'Timed practice for accuracy development',
          ],
        ],
        [
          'badge'    => 'Level 4',
          'title'    => 'Intermediate — Multiplication',
          'age'      => '8–10 years',
          'duration' => '5 months',
          'sessions' => '2× per week',
          'outcomes' => [
            'Multi-digit multiplication on abacus',
            'Division fundamentals and remainders',
            'Mental abacus (anzan) introduction',
            'Competition preparation basics',
          ],
        ],
        [
          'badge'    => 'Level 5',
          'title'    => 'Advanced — Speed Math',
          'age'      => '9–11 years',
          'duration' => '6 months',
          'sessions' => '3× per week',
          'outcomes' => [
            'High-speed mental calculation drills',
            'Complex division operations',
            'Abacus-free mental visualization',
            'District-level competition readiness',
          ],
        ],
        [
          'badge'    => 'Level 6',
          'title'    => 'Advanced — Mental Arithmetic',
          'age'      => '10–12 years',
          'duration' => '6 months',
          'sessions' => '3× per week',
          'outcomes' => [
            'Pure mental math without physical abacus',
            'Decimals and fractions on abacus',
            'Speed drills with timing benchmarks',
            'State-level competition preparation',
          ],
        ],
        [
          'badge'    => 'Level 7',
          'title'    => 'Expert — Mastery Track',
          'age'      => '11–13 years',
          'duration' => '8 months',
          'sessions' => '3× per week',
          'outcomes' => [
            'Expert-level mental arithmetic speed',
            'Mixed operation problem solving',
            'Flash anzan (image calculation) training',
            'National competition standards',
          ],
        ],
        [
          'badge'    => 'Level 8',
          'title'    => 'Expert — Championship',
          'age'      => '12–14 years',
          'duration' => '8 months',
          'sessions' => '3× per week',
          'outcomes' => [
            'Championship-level computation speed',
            'Speed records and personal benchmarking',
            'Full certification examination',
            'Mentorship and teaching readiness',
          ],
        ],
      ];

      foreach ($courses as $i => $c): ?>
      <div class="course-card fade-up">
        <div class="course-header" data-level="<?= $i + 1 ?>">
          <div class="course-level-badge"><?= htmlspecialchars($c['badge']) ?></div>
          <div class="course-name"><?= htmlspecialchars($c['title']) ?></div>
        </div>
        <div class="course-body">
          <div class="course-meta">
            <div class="course-meta-item"><i class="fas fa-child"></i> <?= htmlspecialchars($c['age']) ?></div>
            <div class="course-meta-item"><i class="fas fa-clock"></i> <?= htmlspecialchars($c['duration']) ?></div>
            <div class="course-meta-item"><i class="fas fa-calendar-check"></i> <?= htmlspecialchars($c['sessions']) ?></div>
          </div>
          <div class="course-outcomes">
            <div class="course-outcomes-title">What Your Child Will Learn</div>
            <?php foreach ($c['outcomes'] as $outcome): ?>
            <div class="course-outcome-item"><?= htmlspecialchars($outcome) ?></div>
            <?php endforeach; ?>
          </div>
          <a href="admission.php" class="btn btn-primary btn-full">Enroll in <?= htmlspecialchars($c['badge']) ?></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ Strip -->
<section class="section section-alt">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:48px">
      <span class="section-label">Common Questions</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <div class="section-divider center"></div>
    </div>

    <div style="max-width:760px;margin:0 auto;display:flex;flex-direction:column;gap:16px">
      <?php
      $faqs = [
        ['Which level should my child start at?',
         'We conduct a free ability assessment for every new student before enrollment. Based on age, math exposure, and concentration ability, our trainers recommend the ideal starting level. Most children aged 5–6 begin at Level 1, while older or more math-confident children may start at Level 2 or 3.'],
        ['How long does the full programme take?',
         'The complete 8-level journey takes approximately 3 to 4 years depending on how frequently your child attends and their individual pace of progress. Children who attend 3 sessions per week and practice at home consistently tend to progress faster.'],
        ['Do you offer online classes?',
         'Yes. We offer live online classes via video call for students who cannot attend in person. The curriculum and assessment system are identical to in-person batches.'],
        ['What is the batch size?',
         'We maintain a maximum of 12 students per batch. This ensures every child gets individual attention from the trainer during each session — something we consider non-negotiable for effective learning.'],
        ['Is there a joining fee or registration charge?',
         'Please contact our admissions team for current fee details. The orientation session and ability assessment are always free of charge, with no obligation to enroll.'],
      ];
      foreach ($faqs as $i => $faq): ?>
      <div style="background:white;border:1px solid var(--gray-200);border-radius:var(--radius-md);overflow:hidden" class="fade-up">
        <button onclick="toggleFaq(this)"
                style="width:100%;text-align:left;padding:18px 22px;background:none;border:none;
                       cursor:pointer;display:flex;justify-content:space-between;align-items:center;
                       font-weight:600;color:var(--gray-900);font-family:var(--font-body);font-size:0.95rem">
          <?= htmlspecialchars($faq[0]) ?>
          <i class="fas fa-chevron-down" style="color:var(--blue-500);transition:transform 0.25s;flex-shrink:0;margin-left:12px"></i>
        </button>
        <div style="display:none;padding:0 22px 18px;font-size:0.9rem;color:var(--gray-600);line-height:1.75">
          <?= htmlspecialchars($faq[1]) ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-banner fade-up">
      <h2 class="cta-title">Not Sure Which Level to Start?</h2>
      <p class="cta-sub">Our team conducts a free assessment for every new student to determine the ideal starting point.</p>
      <div class="cta-actions">
        <a href="admission.php" class="btn btn-white btn-lg"><i class="fas fa-graduation-cap"></i> Book Free Assessment</a>
        <a href="contact.php"   class="btn btn-outline-white btn-lg"><i class="fas fa-phone"></i> Contact Us</a>
      </div>
    </div>
  </div>
</section>

<script>
function toggleFaq(btn) {
  const content = btn.nextElementSibling;
  const icon    = btn.querySelector('i');
  const isOpen  = content.style.display !== 'none';
  content.style.display = isOpen ? 'none' : 'block';
  icon.style.transform  = isOpen ? '' : 'rotate(180deg)';
}
</script>

<?php require_once 'includes/footer.php'; ?>
