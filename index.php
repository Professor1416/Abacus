<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Home — Abacus Excellence Institute';
$metaDesc  = 'Abacus Excellence Institute — Building mental math champions since 2010. Enroll your child today.';
require_once 'includes/header.php';
?>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero" id="home">
  <div class="container">
    <div class="hero-grid">

      <!-- Hero Content -->
      <div>
        <div class="hero-badge">Trusted by 5,000+ Families Across India</div>
        <h1 class="hero-title">
          Build Your Child's<br>
          <span>Mental Math</span><br>
          Superpower
        </h1>
        <p class="hero-desc">
          Through the ancient art of the abacus, we help children aged 5–14 develop 
          extraordinary speed, accuracy, and lifelong confidence in mathematics.
        </p>
        <div class="hero-actions">
          <a href="admission.php" class="btn btn-orange btn-lg">
            <i class="fas fa-graduation-cap"></i> Enroll Now
          </a>
          <a href="courses.php" class="btn btn-secondary btn-lg" style="background:rgba(255,255,255,.12);color:white;border-color:rgba(255,255,255,.25)">
            View Courses
          </a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="hero-stat-num" data-count="5000" data-suffix="+">0</div>
            <div class="hero-stat-label">Students Enrolled</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-num" data-count="8" data-suffix="">0</div>
            <div class="hero-stat-label">Abacus Levels</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-num" data-count="15" data-suffix="+">0</div>
            <div class="hero-stat-label">Years Experience</div>
          </div>
          <div class="hero-stat">
            <div class="hero-stat-num" data-count="98" data-suffix="%">0</div>
            <div class="hero-stat-label">Parent Satisfaction</div>
          </div>
        </div>
      </div>

      <!-- Hero Visual -->
      <div class="hero-visual">
        <div class="hero-card-stack">
          <div class="hero-main-card">
            <div class="hero-card-title">Our Programme Levels</div>
            <div class="level-list">
              <div class="level-item">
                <span>Level 1–2 · Foundation</span>
                <span class="level-badge">Ages 5–7</span>
              </div>
              <div class="level-item">
                <span>Level 3–4 · Intermediate</span>
                <span class="level-badge blue">Ages 7–10</span>
              </div>
              <div class="level-item">
                <span>Level 5–6 · Advanced</span>
                <span class="level-badge green">Ages 9–12</span>
              </div>
              <div class="level-item">
                <span>Level 7–8 · Expert</span>
                <span class="level-badge">Ages 11–14</span>
              </div>
            </div>
          </div>
          <div class="floating-pill one">
            <span class="dot"></span> 98% Pass Rate
          </div>
          <div class="floating-pill two">
            🏆 Award Winning Faculty
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================================
     ABOUT SNAPSHOT
     ============================================================ -->
<section class="section" id="about">
  <div class="container">
    <div class="about-grid">

      <!-- Image -->
      <div class="about-img-wrap fade-up">
        <div class="about-img-placeholder">
          <img src="assets/images/about-classroom.jpg" alt="Abacus classroom" onerror="this.style.display='none';this.parentElement.innerHTML='<span style=font-size:5rem>🧮</span>'">
        </div>
        <div class="about-badge-card">
          <div class="about-badge-num">15+</div>
          <div class="about-badge-label">Years of Excellence</div>
        </div>
      </div>

      <!-- Content -->
      <div class="fade-up">
        <span class="section-label">About Us</span>
        <h2 class="section-title">We Build More Than Math Skills</h2>
        <div class="section-divider"></div>
        <p style="color:var(--gray-600);line-height:1.75;margin-bottom:12px;">
          At Abacus Excellence Institute, we believe every child has the potential to excel in mathematics. 
          Through our structured, internationally-aligned curriculum, we transform how young minds 
          engage with numbers — building speed, concentration, and unshakeable confidence.
        </p>
        <p style="color:var(--gray-600);line-height:1.75;margin-bottom:24px;">
          Our programs are designed by certified educators with 15+ years of experience, 
          ensuring your child gets the best foundation for academic and lifelong success.
        </p>
        <div class="about-features">
          <div class="about-feature">
            <div class="feature-icon"><i class="fas fa-certificate"></i></div>
            <div>
              <div class="feature-title">Certified Curriculum</div>
              <div class="feature-desc">Our 8-level programme is internationally certified and outcome-driven.</div>
            </div>
          </div>
          <div class="about-feature">
            <div class="feature-icon"><i class="fas fa-users"></i></div>
            <div>
              <div class="feature-title">Small Batch Sizes</div>
              <div class="feature-desc">Maximum 12 students per batch ensures personalized attention for every child.</div>
            </div>
          </div>
          <div class="about-feature">
            <div class="feature-icon"><i class="fas fa-trophy"></i></div>
            <div>
              <div class="feature-title">Competition Ready</div>
              <div class="feature-desc">Regular inter-school competitions to build confidence and competitive spirit.</div>
            </div>
          </div>
        </div>
        <div style="margin-top:28px">
          <a href="about.php" class="btn btn-primary">Learn More About Us</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================================
     WHY CHOOSE US
     ============================================================ -->
<section class="section section-alt">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:56px">
      <span class="section-label">Why Choose Us</span>
      <h2 class="section-title">What Makes Us Different</h2>
      <div class="section-divider center"></div>
      <p class="section-sub">
        We go beyond teaching abacus. We build mental agility, confidence, 
        and a genuine love for numbers that lasts a lifetime.
      </p>
    </div>
    <div class="why-grid">
      <?php
      $whys = [
        ['01','Proven Methodology','Our 8-level curriculum has produced national champions and top academic performers across India.'],
        ['02','Expert Trainers','All our trainers are certified with minimum 3 years of teaching experience and ongoing professional development.'],
        ['03','Progress Tracking','Monthly assessments and parent progress reports so you always know exactly how your child is growing.'],
        ['04','Flexible Batches','Morning, afternoon, and weekend batches accommodate every family schedule without compromise.'],
        ['05','Safe Learning Environment','Child-friendly, stimulating classrooms designed to make learning fun, comfortable, and effective.'],
        ['06','Competition Exposure','Regular district, state, and national competitions give students real-world performance experience.'],
      ];
      foreach ($whys as $i => $why): ?>
      <div class="why-card fade-up">
        <div class="why-num"><?= $why[0] ?></div>
        <div class="why-title"><?= htmlspecialchars($why[1]) ?></div>
        <div class="why-desc"><?= htmlspecialchars($why[2]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================================================
     COURSES OVERVIEW
     ============================================================ -->
<section class="section">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:56px">
      <span class="section-label">Our Programmes</span>
      <h2 class="section-title">Courses Designed for Every Stage</h2>
      <div class="section-divider center"></div>
      <p class="section-sub">From absolute beginners to expert-level mental calculation — we have a structured path for every child.</p>
    </div>
    <div class="courses-grid">
      <?php
      $courses = [
        ['Level 1–2','Foundation','Ages 5–7','4 months','Introduction to abacus beads, basic addition and subtraction, number sense development.'],
        ['Level 3–4','Intermediate','Ages 7–10','6 months','Multi-digit operations, multiplication foundations, and speed calculation techniques.'],
        ['Level 5–6','Advanced','Ages 9–12','6 months','Complex arithmetic, mental abacus visualization, and competitive-level accuracy.'],
        ['Level 7–8','Expert','Ages 11–14','8 months','Expert-level mental math, competition preparation, and mastery certification.'],
      ];
      foreach ($courses as $i => $c): ?>
      <div class="course-card fade-up">
        <div class="course-header" data-level="<?= $i+1 ?>">
          <div class="course-level-badge"><?= htmlspecialchars($c[0]) ?></div>
          <div class="course-name"><?= htmlspecialchars($c[1]) ?></div>
        </div>
        <div class="course-body">
          <div class="course-meta">
            <div class="course-meta-item"><i class="fas fa-child"></i> <?= htmlspecialchars($c[2]) ?></div>
            <div class="course-meta-item"><i class="fas fa-clock"></i> <?= htmlspecialchars($c[3]) ?></div>
          </div>
          <div class="course-outcomes">
            <div class="course-outcomes-title">Key Outcomes</div>
            <?php foreach (explode(', ', $c[4]) as $outcome): ?>
            <div class="course-outcome-item"><?= htmlspecialchars(trim($outcome)) ?></div>
            <?php endforeach; ?>
          </div>
          <a href="admission.php" class="btn btn-primary btn-full">Enroll in this Level</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:36px">
      <a href="courses.php" class="btn btn-secondary">View Full Course Details →</a>
    </div>
  </div>
</section>

<!-- ============================================================
     TESTIMONIALS
     ============================================================ -->
<section class="section section-alt">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:56px">
      <span class="section-label">Testimonials</span>
      <h2 class="section-title">What Parents Are Saying</h2>
      <div class="section-divider center"></div>
    </div>
    <div class="testimonials-grid">
      <?php
      $testimonials = [
        ['Meera Sharma','Parent of Arjun, 9','★★★★★','My son Arjun struggled with math before joining. After just 6 months, he can calculate faster than a calculator. His confidence has completely transformed. Worth every rupee.','MS'],
        ['Rajan Patel','Parent of Priya, 11','★★★★★','The faculty is outstanding — patient, encouraging, and genuinely invested in each child. Priya won her district competition last year. We are so proud of her.','RP'],
        ['Sunita Joshi','Parent of Rohit, 8','★★★★★','Clean classrooms, small batches, and excellent communication with parents. We always know exactly where Rohit stands. This institute sets the gold standard.','SJ'],
        ['Anil Verma','Parent of Sneha, 12','★★★★★','Sneha used to fear math tests. Now she looks forward to them. The systematic approach here builds real skills, not just rote learning. Highly recommended.','AV'],
        ['Kavita Rao','Parent of Dev, 7','★★★★★','The weekend batch timings are perfect for working parents. Dev loves going to class every Saturday. The teachers make learning genuinely fun for the kids.','KR'],
        ['Deepak Mehta','Parent of Pooja, 10','★★★★★','Three of my children have gone through this institute. Each one came out with a love for mathematics. That tells you everything you need to know about the quality here.','DM'],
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

<!-- ============================================================
     CTA BANNER
     ============================================================ -->
<section class="section">
  <div class="container">
    <div class="cta-banner fade-up">
      <h2 class="cta-title">Give Your Child the Edge They Deserve</h2>
      <p class="cta-sub">Admissions open for the new batch. Limited seats available. Secure your child's spot today.</p>
      <div class="cta-actions">
        <a href="admission.php" class="btn btn-white btn-lg">
          <i class="fas fa-graduation-cap"></i> Apply for Admission
        </a>
        <a href="tel:+919876543210" class="btn btn-outline-white btn-lg">
          <i class="fas fa-phone"></i> Call Us Now
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
