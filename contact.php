<?php
require_once 'includes/config.php';
$pageTitle = 'Contact Us';
$metaDesc  = 'Get in touch with ' . SITE_NAME . '. We are here to answer all your questions about our abacus courses.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Get In Touch</span>
    <h1 class="page-header-title">We'd Love to Hear From You</h1>
    <p class="page-header-sub">Have a question about courses, batches, or fees? We're just a message away.</p>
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
        <div class="contact-info-value">
          <a href="tel:<?= SITE_PHONE ?>" style="color:var(--blue-600)"><?= SITE_PHONE ?></a><br>
          <a href="tel:<?= SITE_PHONE2 ?>" style="color:var(--blue-600)"><?= SITE_PHONE2 ?></a><br>
          <?= SITE_HOURS ?>
        </div>
      </div>
      <div class="contact-info-card">
        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
        <div class="contact-info-label">Email Us</div>
        <div class="contact-info-value">
          <a href="mailto:<?= SITE_EMAIL ?>" style="color:var(--blue-600)"><?= SITE_EMAIL ?></a><br>
          We respond within 24 hours
        </div>
      </div>
      <div class="contact-info-card">
        <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
        <div class="contact-info-label">Visit Us</div>
        <div class="contact-info-value"><?= SITE_ADDRESS ?></div>
      </div>
    </div>

    <!-- Form + Map -->
    <div class="form-section-grid">

      <div class="fade-up">
        <div class="form-card">
          <h3><i class="fas fa-envelope-open-text" style="color:var(--blue-500);margin-right:10px"></i>Send Us a Message</h3>

          <div id="contact-alert" class="form-alert" role="alert"></div>

          <form id="contact-form" novalidate>
            <div class="form-group">
              <label>Your Name <span>*</span></label>
              <input type="text" name="name" class="form-control" required
                     placeholder="Full name" maxlength="100">
            </div>
            <div class="form-row">
              <div class="form-group">
                <label>Email Address <span>*</span></label>
                <input type="email" name="email" class="form-control" required
                       placeholder="your@email.com" maxlength="150">
              </div>
              <div class="form-group">
                <label>Phone <span style="color:var(--gray-400);font-weight:400">(optional)</span></label>
                <input type="tel" name="phone" class="form-control"
                       placeholder="Mobile number" maxlength="15">
              </div>
            </div>
            <div class="form-group">
              <label>Your Message <span>*</span></label>
              <textarea name="message" class="form-control" required
                        placeholder="How can we help you?"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg" id="contact-btn">
              <i class="fas fa-paper-plane"></i> Send Message
            </button>
          </form>
        </div>
      </div>

      <div class="fade-up">
        <h2 class="form-info-title">Find Our Centre</h2>
        <p class="form-info-desc">
          We are conveniently located in the heart of the city.
          Walk-ins are welcome during office hours.
        </p>

        <!-- Quick contact shortcuts -->
        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px">
          <a href="tel:<?= SITE_PHONE ?>" class="about-feature" style="text-decoration:none">
            <div class="feature-icon" style="background:#10b981"><i class="fas fa-phone"></i></div>
            <div>
              <div class="feature-title">Call Directly</div>
              <div class="feature-desc"><?= SITE_PHONE ?> · <?= SITE_HOURS ?></div>
            </div>
          </a>
          <a href="https://wa.me/<?= preg_replace('/\D/', '', SITE_PHONE) ?>" target="_blank" class="about-feature" style="text-decoration:none">
            <div class="feature-icon" style="background:#25d366"><i class="fab fa-whatsapp"></i></div>
            <div>
              <div class="feature-title">WhatsApp Us</div>
              <div class="feature-desc">Quick reply guaranteed within the hour</div>
            </div>
          </a>
          <a href="mailto:<?= SITE_EMAIL ?>" class="about-feature" style="text-decoration:none">
            <div class="feature-icon" style="background:var(--orange-500)"><i class="fas fa-envelope"></i></div>
            <div>
              <div class="feature-title">Email Directly</div>
              <div class="feature-desc"><?= SITE_EMAIL ?></div>
            </div>
          </a>
        </div>

        <!-- Map placeholder -->
        <div class="map-placeholder">
          <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;
                      background:var(--blue-50);border-radius:var(--radius-xl);flex-direction:column;
                      gap:12px;color:var(--blue-600)">
            <i class="fas fa-map-marker-alt" style="font-size:2.5rem"></i>
            <div style="font-weight:600"><?= SITE_NAME ?></div>
            <div style="font-size:0.85rem;color:var(--gray-500);text-align:center;padding:0 16px"><?= SITE_ADDRESS ?></div>
            <a href="https://maps.google.com/?q=<?= urlencode(SITE_ADDRESS) ?>" target="_blank"
               class="btn btn-primary btn-sm" style="margin-top:6px">
              <i class="fas fa-directions"></i> Get Directions
            </a>
          </div>
          <!-- To embed real Google Maps replace the above div with:
          <iframe src="YOUR_GOOGLE_MAPS_EMBED_URL" width="100%" height="100%" allowfullscreen loading="lazy"></iframe>
          -->
        </div>
      </div>

    </div>
  </div>
</section>

<script>
(function () {
  const form    = document.getElementById('contact-form');
  const alertEl = document.getElementById('contact-alert');
  const btn     = document.getElementById('contact-btn');

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    alertEl.className = 'form-alert';
    alertEl.textContent = '';
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="loading-spinner"></span> Sending...';
    btn.disabled = true;

    try {
      const fd   = new FormData(form);
      const res  = await fetch('handlers/contact.php', { method: 'POST', body: fd });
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
