<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Apply for Admission';
$metaDesc  = 'Enroll your child at Abacus Excellence Institute. Fill out our simple online admission form and we\'ll be in touch within 24 hours.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Admissions Open</span>
    <h1 class="page-header-title">Enroll Your Child Today</h1>
    <p class="page-header-sub">Fill in the form below and our team will reach out within 24 hours to confirm your batch.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Admission</div>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="form-section-grid">

      <!-- Info Side -->
      <div class="fade-up">
        <h2 class="form-info-title">Start Your Child's Maths Journey</h2>
        <p class="form-info-desc">
          Joining is simple. Fill in the form, and our admissions coordinator will reach out 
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
          <div style="font-weight:700;color:var(--blue-900);margin-bottom:8px">Need to talk first?</div>
          <div style="font-size:0.9rem;color:var(--gray-600);margin-bottom:16px">Call us directly and we'll answer all your questions.</div>
          <a href="tel:+919876543210" class="btn btn-primary">
            <i class="fas fa-phone"></i> +91 98765 43210
          </a>
        </div>
      </div>

      <!-- Form Side -->
      <div class="fade-up">
        <div class="form-card">
          <h3>Admission Application Form</h3>
          <div id="admission-alert" class="form-alert"></div>
          <form id="admission-form" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label>Student's Full Name <span>*</span></label>
                <input type="text" name="student_name" class="form-control" placeholder="e.g. Arjun Sharma" required>
              </div>
              <div class="form-group">
                <label>Student's Age <span>*</span></label>
                <input type="number" name="age" class="form-control" placeholder="e.g. 8" min="4" max="16" required>
              </div>
            </div>
            <div class="form-group">
              <label>Parent / Guardian Name <span>*</span></label>
              <input type="text" name="parent_name" class="form-control" placeholder="e.g. Mr. Rajan Sharma" required>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Contact Number <span>*</span></label>
                <input type="tel" name="contact" class="form-control" placeholder="10-digit mobile number" required>
              </div>
              <div class="form-group">
                <label>Your Location <span>*</span></label>
                <input type="text" name="location" class="form-control" placeholder="City / Area" required>
              </div>
            </div>
            <div class="form-group">
              <label>Preferred Center / Branch <span>*</span></label>
              <select name="preferred_center" class="form-control" required>
                <option value="">Select a center...</option>
                <option value="Main Branch - City Center">Main Branch – City Center</option>
                <option value="Branch 2 - East Side">Branch 2 – East Side</option>
                <option value="Branch 3 - West Colony">Branch 3 – West Colony</option>
                <option value="Online (Video Classes)">Online (Video Classes)</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg">
              <i class="fas fa-paper-plane"></i> Submit Application
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
document.getElementById('admission-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = this.querySelector('[type="submit"]');
  const alert = document.getElementById('admission-alert');
  const orig = btn.innerHTML;
  btn.innerHTML = '<span class="loading-spinner"></span> Submitting...';
  btn.disabled = true;
  alert.className = 'form-alert';

  try {
    const fd = new FormData(this);
    fd.append('ajax', '1');
    const res  = await fetch('handlers/admission.php', { method: 'POST', body: fd });
    const data = await res.json();
    alert.className = 'form-alert ' + (data.success ? 'success' : 'error');
    alert.textContent = data.message;
    alert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    if (data.success) this.reset();
  } catch(err) {
    alert.className = 'form-alert error';
    alert.textContent = 'Something went wrong. Please call us directly.';
  } finally {
    btn.innerHTML = orig;
    btn.disabled = false;
  }
});
</script>

<?php require_once 'includes/footer.php'; ?>
