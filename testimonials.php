<?php
require_once 'includes/config.php';
$pageTitle = 'Testimonials';
$metaDesc  = 'Real stories from real families. See what parents say about ' . SITE_NAME . '.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Parent Stories</span>
    <h1 class="page-header-title">Real Results. Real Families.</h1>
    <p class="page-header-sub">Don't take our word for it — hear directly from the parents who have seen their children transform.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Testimonials</div>
  </div>
</div>

<!-- Stats Bar -->
<div style="background:var(--blue-900);padding:40px 0">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;text-align:center">
      <?php
      $stats = [
        ['5,000+', 'Families Served'],
        ['98%',    'Satisfaction Rate'],
        ['4.9/5',  'Average Rating'],
        ['47+',    'Competition Wins'],
      ];
      foreach ($stats as $s): ?>
      <div>
        <div style="font-family:var(--font-display);font-size:2.2rem;color:white;font-weight:700;line-height:1"><?= $s[0] ?></div>
        <div style="font-size:0.8rem;color:rgba(255,255,255,.5);margin-top:6px;letter-spacing:0.04em"><?= htmlspecialchars($s[1]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- All Testimonials -->
<section class="section">
  <div class="container">
    <div class="testimonials-grid">
      <?php
      $testimonials = [
        [
          'name'   => 'Meera Sharma',
          'role'   => 'Parent of Arjun, 9 yrs',
          'rating' => '★★★★★',
          'init'   => 'MS',
          'text'   => 'My son Arjun used to dread math homework. Six months after joining, he\'s the fastest in his class and actually begs to do extra practice. This institute changed our family\'s relationship with education.',
        ],
        [
          'name'   => 'Rajan Patel',
          'role'   => 'Parent of Priya, 11 yrs',
          'rating' => '★★★★★',
          'init'   => 'RP',
          'text'   => 'The level of care each child gets here is remarkable. Priya\'s trainer noticed she was struggling with a specific formula and gave extra attention until she mastered it. That kind of dedication is genuinely rare.',
        ],
        [
          'name'   => 'Sunita Joshi',
          'role'   => 'Parent of Rohit, 8 yrs',
          'rating' => '★★★★★',
          'init'   => 'SJ',
          'text'   => 'Monthly progress reports, WhatsApp updates from the trainer, parent-teacher meetings — we always know exactly how Rohit is doing. Communication from this institute is exceptional.',
        ],
        [
          'name'   => 'Anil Verma',
          'role'   => 'Parent of Sneha, 12 yrs',
          'rating' => '★★★★★',
          'init'   => 'AV',
          'text'   => 'Sneha won the state-level competition last year. We never imagined this was possible when she joined as a nervous 9-year-old. The structured coaching made it happen. We are absolutely thrilled.',
        ],
        [
          'name'   => 'Kavita Rao',
          'role'   => 'Parent of Dev, 7 yrs',
          'rating' => '★★★★★',
          'init'   => 'KR',
          'text'   => 'The weekend batches are lifesavers for working parents like us. Dev loves going every Saturday and Sunday. He talks about his teacher with such admiration. These teachers genuinely love what they do.',
        ],
        [
          'name'   => 'Deepak Mehta',
          'role'   => 'Parent of Pooja, 10 yrs',
          'rating' => '★★★★★',
          'init'   => 'DM',
          'text'   => 'My eldest two children also completed the programme here. All three have excelled in school mathematics beyond their peers. This institute simply delivers on its promise, year after year.',
        ],
        [
          'name'   => 'Lalitha Nair',
          'role'   => 'Parent of Kiran, 6 yrs',
          'rating' => '★★★★★',
          'init'   => 'LN',
          'text'   => 'I was nervous about enrolling such a young child. The teachers were incredibly patient and made learning feel like play. Kiran is now in Level 2 and absolutely loves coming to class.',
        ],
        [
          'name'   => 'Pratap Singh',
          'role'   => 'Parent of Riya, 13 yrs',
          'rating' => '★★★★★',
          'init'   => 'PS',
          'text'   => 'Riya completed all 8 levels and received her certificate last month. Watching her confidence grow over three years has been one of the most rewarding experiences of our parenting journey.',
        ],
        [
          'name'   => 'Geeta Kulkarni',
          'role'   => 'Parent of Amit, 9 yrs',
          'rating' => '★★★★★',
          'init'   => 'GK',
          'text'   => 'The classroom environment is safe, clean, and stimulating. Amit came home after his first class and said "Mummy, I love this school." That said everything. Worth every rupee, without a doubt.',
        ],
        [
          'name'   => 'Rohini Iyer',
          'role'   => 'Parent of Ishaan, 10 yrs',
          'rating' => '★★★★★',
          'init'   => 'RI',
          'text'   => 'Ishaan was always distracted and restless. Three months into the abacus programme, his concentration had visibly improved — not just in math, but across all his subjects at school. Remarkable.',
        ],
        [
          'name'   => 'Sunil Borse',
          'role'   => 'Parent of Tanvi, 8 yrs',
          'rating' => '★★★★★',
          'init'   => 'SB',
          'text'   => 'The trainer gives us a detailed progress note after every month. We know exactly what Tanvi has mastered and what she\'s working toward. That transparency builds enormous trust.',
        ],
        [
          'name'   => 'Manisha Ghosh',
          'role'   => 'Parent of Aryan, 7 yrs',
          'rating' => '★★★★★',
          'init'   => 'MG',
          'text'   => 'We enrolled Aryan thinking it was just about speed calculation. We got so much more — better memory, better focus, better self-confidence. This programme develops the whole child.',
        ],
      ];
      foreach ($testimonials as $t): ?>
      <div class="testimonial-card fade-up">
        <div class="stars"><?= $t['rating'] ?></div>
        <p class="testimonial-text">"<?= htmlspecialchars($t['text']) ?>"</p>
        <div class="testimonial-author">
          <div class="author-avatar"><?= htmlspecialchars($t['init']) ?></div>
          <div>
            <div class="author-name"><?= htmlspecialchars($t['name']) ?></div>
            <div class="author-role"><?= htmlspecialchars($t['role']) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Write a Review nudge -->
<section class="section section-alt">
  <div class="container">
    <div style="max-width:640px;margin:0 auto;text-align:center" class="fade-up">
      <span class="section-label">Share Your Experience</span>
      <h2 class="section-title">Are You a <?= SITE_NAME ?> Parent?</h2>
      <div class="section-divider center"></div>
      <p style="color:var(--gray-600);margin-bottom:28px;font-size:0.95rem;line-height:1.75">
        Your review helps other parents make a confident decision for their child.
        We'd love to hear about your family's experience with us.
      </p>
      <a href="contact.php" class="btn btn-primary btn-lg">
        <i class="fas fa-star"></i> Send Us Your Feedback
      </a>
    </div>
  </div>
</section>

<!-- Final CTA -->
<section class="section">
  <div class="container">
    <div class="cta-banner fade-up">
      <h2 class="cta-title">Ready to Write Your Own Success Story?</h2>
      <p class="cta-sub">Join thousands of families who have trusted us with their child's mathematical journey.</p>
      <div class="cta-actions">
        <a href="admission.php" class="btn btn-white btn-lg"><i class="fas fa-graduation-cap"></i> Enroll Today</a>
        <a href="contact.php"   class="btn btn-outline-white btn-lg"><i class="fas fa-phone"></i> Ask a Question</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
