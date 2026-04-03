<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Contact Us';
$metaDesc  = 'Get in touch with Abacus Excellence Institute. We are here to answer all your questions.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Get In Touch</span>
    <h1 class="page-header-title">We'd Love to Hear From You</h1>
    <p class="page-header-sub">Have a question about our courses, batches, or fees? We're just a message away.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Contact</div>
  </div>
</div>

<section class="section">
  <div class="container">

    <!-- Info Cards -->
    <div class="contact-info-grid fade-up">
      <div class="contact-info-card">
        <div class="contact-icon"><i class="fas fa-phone"></i></div>
        <div class="contact-info-label">Call Us</div>
        <div class="contact-info-value">+91 98765 43210<br>+91 87654 32109<br>Mon–Sat, 9 AM – 7 PM</div>
      </div>
      <div class="contact-info-card">
        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
        <div class="contact-info-label">Email Us</div>
        <div class="contact-info-value">info@abacusexcellence.in<br>admissions@abacusexcellence.in<br>We respond within 24 hours</div>
      </div>
      <div class="contact-info-card">
        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="contact-info-label">Visit Us</div>
        <div class="contact-info-value">123 Education Street,<br>Near Central Park,<br>Your City – 411018</div>
      </div>
    </div>

    <!-- Form + Map -->
    <div class="form-section-grid">
      <div class="fade-up">
        <div class="form-card">
          <h3>Send Us a Message</h3>
          <div id="contact-alert" class="form-alert"></div>
          <form id="contact-form" novalidate>
            <div class="form-group">
              <label>Your Name <span style="color:var(--orange-500)">*</span></label>
              <input type="text" name="name" class="form-control" required placeholder="Full name">
            </div>
            <div class="form-group">
              <label>Email Address <span style="color:var(--orange-500)">*</span></label>
              <input type="email" name="email" class="form-control" required placeholder="your@email.com">
            </div>
            <div class="form-group">
              <label>Your Message <span style="color:var(--orange-500)">*</span></label>
              <textarea name="message" class="form-control" required placeholder="How can we help you?"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg">
              <i class="fas fa-paper-plane"></i> Send Message
            </button>
          </form>
        </div>
      </div>
      <div class="fade-up">
        <h2 class="form-info-title">Find Our Centre</h2>
        <p class="form-info-desc">We are conveniently located in the heart of the city. Walk-ins welcome during office hours.</p>
        <div class="map-placeholder">
          <!-- Replace with actual Google Maps embed -->
          <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--blue-50);border-radius:var(--radius-xl);flex-direction:column;gap:12px;color:var(--blue-600)">
            <i class="fas fa-map-marker-alt" style="font-size:2.5rem"></i>
            <div style="font-weight:600">Abacus Excellence Institute</div>
            <div style="font-size:0.85rem;color:var(--gray-500)">123 Education Street, Your City</div>
            <a href="https://maps.google.com" target="_blank" class="btn btn-primary btn-sm" style="margin-top:8px">
              <i class="fas fa-directions"></i> Get Directions
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<script>
document.getElementById('contact-form').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = this.querySelector('[type="submit"]');
  const alertEl = document.getElementById('contact-alert');
  const orig = btn.innerHTML;
  btn.innerHTML = '<span class="loading-spinner"></span> Sending...';
  btn.disabled = true;
  alertEl.className = 'form-alert';

  try {
    const fd = new FormData(this);
    fd.append('ajax', '1');
    const res  = await fetch('handlers/contact.php', { method: 'POST', body: fd });
    const data = await res.json();
    alertEl.className = 'form-alert ' + (data.success ? 'success' : 'error');
    alertEl.textContent = data.message;
    alertEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    if (data.success) this.reset();
  } catch(err) {
    alertEl.className = 'form-alert error';
    alertEl.textContent = 'Something went wrong. Please call or email us directly.';
  } finally {
    btn.innerHTML = orig;
    btn.disabled = false;
  }
});
</script>

<?php require_once 'includes/footer.php'; ?>
