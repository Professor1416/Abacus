<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Careers';
$metaDesc  = 'Join the Abacus Excellence team. We are hiring passionate trainers and staff. View open positions and apply today.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">We're Hiring</span>
    <h1 class="page-header-title">Build a Meaningful Career</h1>
    <p class="page-header-sub">Join a team that's shaping the next generation of mathematical thinkers across India.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Careers</div>
  </div>
</div>

<section class="section">
  <div class="container">

    <!-- Why Join Us -->
    <div class="text-center fade-up" style="margin-bottom:48px">
      <span class="section-label">Why Join Us</span>
      <h2 class="section-title">More Than a Job. A Purpose.</h2>
      <div class="section-divider center"></div>
    </div>
    <div class="careers-why-grid">
      <div class="careers-why-card fade-up">
        <div class="careers-icon">📈</div>
        <div class="careers-why-title">Career Growth</div>
        <div class="careers-why-desc">Structured training programs, certification support, and clear career progression paths for every team member.</div>
      </div>
      <div class="careers-why-card fade-up">
        <div class="careers-icon">💡</div>
        <div class="careers-why-title">Meaningful Work</div>
        <div class="careers-why-desc">Watch children transform before your eyes. Your work directly shapes young minds and builds lifelong skills.</div>
      </div>
      <div class="careers-why-card fade-up">
        <div class="careers-icon">🤝</div>
        <div class="careers-why-title">Supportive Culture</div>
        <div class="careers-why-desc">A collaborative, warm, professional environment where your ideas are heard and your contributions recognized.</div>
      </div>
    </div>

    <!-- Open Positions -->
    <div class="text-center fade-up" style="margin:56px 0 32px">
      <span class="section-label">Open Positions</span>
      <h2 class="section-title">Current Openings</h2>
      <div class="section-divider center"></div>
    </div>
    <div class="job-listings">
      <?php
      $jobs = [
        ['Abacus Trainer — Beginner Levels','Full Time','All Branches','Experience 1–3 years'],
        ['Abacus Trainer — Advanced Levels','Full Time','City Center Branch','Experience 3+ years'],
        ['Centre Coordinator','Full Time','Main Branch','Administrative background'],
        ['Part-Time Weekend Trainer','Part Time','All Branches','Flexible hours'],
      ];
      foreach ($jobs as $job): ?>
      <div class="job-card fade-up">
        <div class="job-info">
          <div class="job-title"><?= htmlspecialchars($job[0]) ?></div>
          <div class="job-meta">
            <div class="job-tag"><i class="fas fa-briefcase"></i> <?= htmlspecialchars($job[1]) ?></div>
            <div class="job-tag"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job[2]) ?></div>
            <div class="job-tag"><i class="fas fa-user-tie"></i> <?= htmlspecialchars($job[3]) ?></div>
          </div>
        </div>
        <a href="#apply-form" class="btn btn-primary btn-sm" onclick="document.getElementById('position').value='<?= htmlspecialchars($job[0]) ?>'">Apply Now</a>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Application Form -->
    <div id="apply-form" style="scroll-margin-top:90px">
      <div class="form-section-grid" style="margin-top:64px">
        <div class="fade-up">
          <h2 class="form-info-title">Ready to Make a Difference?</h2>
          <p class="form-info-desc">Submit your application and our HR team will review it within 3–5 business days. If shortlisted, we'll reach out for an interview.</p>
          <div class="form-info-list">
            <div class="form-info-item">Application reviewed within 5 business days</div>
            <div class="form-info-item">Professional interview process</div>
            <div class="form-info-item">Resume must be in PDF format (max 5MB)</div>
            <div class="form-info-item">All experience levels welcome to apply</div>
          </div>
        </div>
        <div class="fade-up">
          <div class="form-card">
            <h3>Job Application Form</h3>
            <div id="career-alert" class="form-alert"></div>
            <form id="career-form" enctype="multipart/form-data" novalidate>
              <div class="form-group">
                <label>Full Name <span style="color:var(--orange-500)">*</span></label>
                <input type="text" name="name" class="form-control" required placeholder="Your full name">
              </div>
              <div class="form-group">
                <label>Position Applying For <span style="color:var(--orange-500)">*</span></label>
                <input type="text" name="position" id="position" class="form-control" required placeholder="e.g. Abacus Trainer – Beginner Levels">
              </div>
              <div class="form-group">
                <label>Highest Qualification <span style="color:var(--orange-500)">*</span></label>
                <input type="text" name="qualification" class="form-control" required placeholder="e.g. B.Ed. Mathematics">
              </div>
              <div class="form-group">
                <label>Teaching Experience <span style="color:var(--orange-500)">*</span></label>
                <input type="text" name="experience" class="form-control" required placeholder="e.g. 3 years in primary education">
              </div>
              <div class="form-group">
                <label>Upload Resume (PDF only, max 5MB) <span style="color:var(--orange-500)">*</span></label>
                <input type="file" name="resume" class="form-control" accept=".pdf" required>
              </div>
              <button type="submit" class="btn btn-primary btn-full btn-lg">
                <i class="fas fa-paper-plane"></i> Submit Application
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<script>
document.getElementById('career-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = this.querySelector('[type="submit"]');
  const alertEl = document.getElementById('career-alert');
  const orig = btn.innerHTML;
  btn.innerHTML = '<span class="loading-spinner"></span> Submitting...';
  btn.disabled = true;
  alertEl.className = 'form-alert';

  try {
    const fd = new FormData(this);
    fd.append('ajax', '1');
    const res  = await fetch('handlers/career.php', { method: 'POST', body: fd });
    const data = await res.json();
    alertEl.className = 'form-alert ' + (data.success ? 'success' : 'error');
    alertEl.textContent = data.message;
    alertEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    if (data.success) this.reset();
  } catch(err) {
    alertEl.className = 'form-alert error';
    alertEl.textContent = 'Something went wrong. Please email your resume directly.';
  } finally {
    btn.innerHTML = orig;
    btn.disabled = false;
  }
});
</script>

<?php require_once 'includes/footer.php'; ?>
