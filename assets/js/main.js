/* ============================================================
   ABACUS EXCELLENCE — MAIN.JS
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ── Navbar scroll effect ──
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 30);
    });
  }

  // ── Mobile nav toggle ──
  const navToggle = document.querySelector('.nav-toggle');
  const navLinks  = document.querySelector('.nav-links');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      const spans = navToggle.querySelectorAll('span');
      if (navLinks.classList.contains('open')) {
        spans[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
        spans[1].style.opacity   = '0';
        spans[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        spans.forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
      }
    });
    document.addEventListener('click', e => {
      if (!navbar.contains(e.target)) navLinks.classList.remove('open');
    });
  }

  // ── Active nav link ──
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.nav-links a').forEach(link => {
    const href = link.getAttribute('href');
    if (href && href.includes(currentPage)) link.classList.add('active');
  });

  // ── Intersection Observer (fade-up animations) ──
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // ── Counter animation for hero stats ──
  function animateCounter(el, target, duration = 1800) {
    let start = 0;
    const step = (timestamp) => {
      if (!start) start = timestamp;
      const progress = Math.min((timestamp - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(eased * target).toLocaleString() + (el.dataset.suffix || '');
      if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }

  const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const num = entry.target.dataset.count;
        if (num) animateCounter(entry.target, parseInt(num));
        statsObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });

  document.querySelectorAll('[data-count]').forEach(el => statsObserver.observe(el));

  // ── Form submission (AJAX) ──
  function setupAjaxForm(formId, action) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', async function (e) {
      e.preventDefault();
      const btn    = form.querySelector('[type="submit"]');
      const origText = btn.innerHTML;
      btn.innerHTML  = '<span class="loading-spinner"></span> Submitting...';
      btn.disabled   = true;

      const alertEl = form.querySelector('.form-alert');
      if (alertEl) { alertEl.className = 'form-alert'; alertEl.textContent = ''; }

      try {
        const formData = new FormData(form);
        formData.append('ajax', '1');
        const res  = await fetch(action, { method: 'POST', body: formData });
        const data = await res.json();

        if (alertEl) {
          alertEl.className = 'form-alert ' + (data.success ? 'success' : 'error');
          alertEl.textContent = data.message;
          alertEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
        if (data.success) form.reset();
      } catch (err) {
        if (alertEl) {
          alertEl.className = 'form-alert error';
          alertEl.textContent = 'Something went wrong. Please try again or contact us directly.';
        }
      } finally {
        btn.innerHTML = origText;
        btn.disabled  = false;
      }
    });
  }

  setupAjaxForm('admission-form', 'handlers/admission.php');
  setupAjaxForm('contact-form',   'handlers/contact.php');
  setupAjaxForm('career-form',    'handlers/career.php');

});
