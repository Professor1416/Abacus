<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Testimonials';
$metaDesc  = 'Real stories from real families. See what parents say about Abacus Excellence Institute.';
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
      $stats = [['5000+','Families Served'],['98%','Satisfaction Rate'],['4.9/5','Average Rating'],['47+','Competition Wins']];
      foreach ($stats as $s): ?>
      <div>
        <div style="font-family:var(--font-display);font-size:2rem;color:white;font-weight:700"><?= $s[0] ?></div>
        <div style="font-size:0.82rem;color:rgba(255,255,255,.5);margin-top:4px"><?= htmlspecialchars($s[1]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="testimonials-grid">
      <?php
      $testimonials = [
        ['Meera Sharma','Parent of Arjun, 9 yrs','★★★★★','My son Arjun used to dread math homework. Six months after joining, he\'s the fastest in his class and actually begs to do extra practice. This institute changed our family\'s relationship with education.','MS'],
        ['Rajan Patel','Parent of Priya, 11 yrs','★★★★★','The level of care and attention each child gets is remarkable. Priya\'s trainer noticed she was struggling with a specific formula and gave her extra attention until she mastered it. That kind of dedication is rare.','RP'],
        ['Sunita Joshi','Parent of Rohit, 8 yrs','★★★★★','Monthly progress reports, WhatsApp updates from the trainer, parent-teacher meets — we always know exactly how Rohit is doing. Communication from this institute is exceptional.','SJ'],
        ['Anil Verma','Parent of Sneha, 12 yrs','★★★★★','Sneha won the state-level competition last year. We never imagined this was possible when she joined. The structured curriculum and dedicated coaching made it happen. We are absolutely thrilled.','AV'],
        ['Kavita Rao','Parent of Dev, 7 yrs','★★★★★','The weekend batches are lifesavers for working parents like us. Dev loves going every Saturday and Sunday. He talks about his teacher with such admiration. The teachers here genuinely love what they do.','KR'],
        ['Deepak Mehta','Parent of Pooja, 10 yrs','★★★★★','My eldest two children also completed the programme here. All three have excelled in school mathematics beyond their peers. This institute simply delivers on its promise, year after year.','DM'],
        ['Lalitha Nair','Parent of Kiran, 6 yrs','★★★★★','I was worried about enrolling such a young child. The teachers were incredibly patient and made learning feel like play. Kiran is now in Level 2 and absolutely loves coming to class.','LN'],
        ['Pratap Singh','Parent of Riya, 13 yrs','★★★★★','Riya completed all 8 levels and received her certificate last month. Watching her confidence grow over three years has been one of the most rewarding experiences of our parenting journey.','PS'],
        ['Geeta Kulkarni','Parent of Amit, 9 yrs','★★★★★','The classroom environment is safe, clean, and stimulating. Amit came home after his first class and said "Mummy, I love this school." That said everything. Worth every rupee, without doubt.','GK'],
      ];
      foreach ($testimonials as $t): ?>
      <div class="testimonial-card fade-up">
        <div class="stars"><?= $t[2] ?></div>
        <p class="testimonial-text">"<?= htmlspecialchars($t[3]) ?>"</p>
        <div class="testimonial-author">
          <div class="author-avatar"><?= $t[4] ?></div>
          <div>
            <div class="author-name"><?= htmlspecialchars($t[0]) ?></div>
            <div class="author-role"><?= htmlspecialchars($t[1]) ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-banner fade-up">
      <h2 class="cta-title">Ready to Write Your Own Success Story?</h2>
      <p class="cta-sub">Join thousands of families who have trusted us with their child's mathematical journey.</p>
      <div class="cta-actions">
        <a href="admission.php" class="btn btn-white btn-lg"><i class="fas fa-graduation-cap"></i> Enroll Today</a>
        <a href="tel:+919876543210" class="btn btn-outline-white btn-lg"><i class="fas fa-phone"></i> Ask a Question</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
