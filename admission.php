<?php
require_once 'includes/config.php';
$pageTitle = 'Apply for Admission';
$metaDesc  = 'Enroll your child at ' . SITE_NAME . '. Fill out our simple online admission form and we\'ll be in touch within 24 hours.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Admissions Open</span>
    <h1 class="page-header-title">Enroll Your Child Today</h1>
    <p class="page-header-sub">Fill in the form below and our team will reach out within 24 hours to confirm your batch.</p>
    <div class="breadcrumb">
      <a href="index.php">Home</a> <span>/</span> Admission
    </div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="form-section-grid">

      <!-- Info -->
      <div class="fade-up">
        <h2 class="form-info-title">Start Your Child's Maths Journey</h2>
        <p class="form-info-desc">
          Joining is simple. Fill in the form and our admissions coordinator will reach out
          to schedule a free orientation session and ability assessment for your child.
        </p>
        <div class="form-info-list">
          <div class="form-info-item">Free orientation session for every new student</div>
          <div class="form-info-item">Ability assessment to place your child at the right level</div>
          <div class="form-info-item">Flexible batch timings including weekends</div>
          <div class="form-info-item">Small batches of maximum 12 students</div>
          <div class="form-info-item">Response guaranteed within 24 hours</div>
        </div>

        <div style="margin-top:36px;padding:24px;background:var(--blue-50);border-radius:var(--radius-lg);border:1px solid var(--blue-100)">
          <div style="font-weight:700;color:var(--blue-900);margin-bottom:6px">
            <i class="fas fa-phone-alt" style="color:var(--blue-600);margin-right:6px"></i>
            Need to talk first?
          </div>
          <div style="font-size:0.9rem;color:var(--gray-600);margin-bottom:16px">
            Call us directly and we'll answer all your questions right away.
          </div>
          <a href="tel:<?= SITE_PHONE ?>" class="btn btn-primary">
            <i class="fas fa-phone"></i> <?= SITE_PHONE ?>
          </a>
        </div>
      </div>

      <!-- Form -->
      <div class="fade-up">
        <div class="form-card">
          <h3><i class="fas fa-graduation-cap" style="color:var(--blue-500);margin-right:10px"></i>Admission Application</h3>

          <div id="form-alert" class="form-alert" role="alert"></div>

          <form id="admission-form" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label>Student's Full Name <span>*</span></label>
                <input type="text" name="student_name" class="form-control"
                       placeholder="e.g. Arjun Sharma" required maxlength="100">
              </div>
              <div class="form-group">
                <label>Student's Age <span>*</span></label>
                <input type="number" name="age" class="form-control"
                       placeholder="e.g. 8" min="4" max="16" required>
              </div>
            </div>

            <div class="form-group">
              <label>Parent / Guardian Name <span>*</span></label>
              <input type="text" name="parent_name" class="form-control"
                     placeholder="e.g. Mr. Rajan Sharma" required maxlength="100">
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>Mobile Number <span>*</span></label>
                <input type="tel" name="contact" class="form-control"
                       placeholder="10-digit mobile number" required maxlength="10">
              </div>
              <div class="form-group">
                <label>Your Location <span>*</span></label>
                <input type="text" name="location" class="form-control"
                       placeholder="City / Area" required maxlength="100">
              </div>
            </div>

            <div class="form-group">
              <label>Preferred Centre / Branch <span>*</span></label>
              <select name="preferred_center" class="form-control" required>
                <option value="">Select a centre...</option>
                <?php foreach (CENTERS as $centre): ?>
                <option value="<?= htmlspecialchars($centre) ?>"><?= htmlspecialchars($centre) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <button type="submit" class="btn btn-primary btn-full btn-lg" id="submit-btn">
              <i class="fas fa-paper-plane"></i> Submit Application
            </button>

            <p style="font-size:0.78rem;color:var(--gray-400);text-align:center;margin-top:12px">
              Your details are sent directly to our admissions team and kept confidential.
            </p>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
(function () {
  const form    = document.getElementById('admission-form');
  const alertEl = document.getElementById('form-alert');
  const btn     = document.getElementById('submit-btn');

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    alertEl.className = 'form-alert';
    alertEl.textContent = '';
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="loading-spinner"></span> Sending...';
    btn.disabled = true;

    try {
      const fd = new FormData(form);
      const res  = await fetch('handlers/admission.php', { method: 'POST', body: fd });
      const data = await res.json();
      alertEl.className = 'form-alert ' + (data.success ? 'success' : 'error');
      alertEl.textContent = data.message;
      alertEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      if (data.success) form.reset();
    } catch (err) {
      alertEl.className = 'form-alert error';
      alertEl.textContent = 'Something went wrong. Please call us at <?= SITE_PHONE ?>.';
    } finally {
      btn.innerHTML = orig;
      btn.disabled = false;
    }
  });
})();
</script>

<?php require_once 'includes/footer.php'; ?>
