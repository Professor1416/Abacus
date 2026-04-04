<?php
require_once 'includes/config.php';
$pageTitle = 'Gallery';
$metaDesc  = 'See life at ' . SITE_NAME . ' — classrooms, competitions, events, and happy students.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Photo Gallery</span>
    <h1 class="page-header-title">Life at <?= SITE_NAME ?></h1>
    <p class="page-header-sub">Classrooms, competitions, celebrations, and the joy of learning every single day.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Gallery</div>
  </div>
</div>

<section class="section">
  <div class="container">

    <!-- Filter Tabs -->
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:36px;justify-content:center" class="fade-up">
      <?php
      $tabs = [
        ['all',          'All Photos',    'fas fa-th'],
        ['classrooms',   'Classrooms',    'fas fa-chalkboard'],
        ['competitions', 'Competitions',  'fas fa-trophy'],
        ['events',       'Events',        'fas fa-calendar-star'],
        ['achievements', 'Achievements',  'fas fa-medal'],
      ];
      foreach ($tabs as $i => $tab): ?>
      <button class="btn <?= $i === 0 ? 'btn-primary' : 'btn-secondary' ?> gallery-filter"
              data-filter="<?= $tab[0] ?>"
              onclick="filterGallery(this)"
              style="font-size:0.85rem;padding:9px 18px">
        <i class="<?= $tab[2] ?>"></i> <?= htmlspecialchars($tab[1]) ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Gallery Grid -->
    <div class="gallery-grid" id="galleryGrid">
      <?php
      $items = [
        ['classrooms',   '🏫', 'Modern, well-lit learning environment'],
        ['classrooms',   '🧮', 'Students practicing on the abacus'],
        ['competitions', '🏆', 'District Championship 2023 — Winner'],
        ['classrooms',   '👩‍🏫', 'Teacher–student one-on-one session'],
        ['events',       '🎉', 'Annual Day Celebration 2023'],
        ['achievements', '🥇', 'National competition medals display'],
        ['classrooms',   '📚', 'Group study and peer-assisted learning'],
        ['events',       '🎓', 'Graduation Ceremony — Level 8 batch'],
        ['competitions', '🌟', 'State-level speed math contest'],
        ['achievements', '🏅', 'Inter-school tournament trophy'],
        ['events',       '🎊', 'Teachers\' Day celebration'],
        ['classrooms',   '✏️', 'Focused practice session in progress'],
      ];

      // ── To add your own photos:
      // Place images in assets/images/gallery/ named gallery-1.jpg, gallery-2.jpg, etc.
      // The img tag below will load them automatically.
      // If an image is missing, the emoji placeholder shows instead.

      foreach ($items as $i => $item): ?>
      <div class="gallery-item fade-up" data-category="<?= $item[0] ?>" title="<?= htmlspecialchars($item[2]) ?>">
        <img src="assets/images/gallery/gallery-<?= $i + 1 ?>.jpg"
             alt="<?= htmlspecialchars($item[2]) ?>"
             loading="lazy"
             onerror="this.style.display='none'">
        <!-- Emoji placeholder shown when no real photo is uploaded -->
        <div class="gallery-placeholder" style="display:flex;flex-direction:column;align-items:center;gap:8px;color:var(--blue-600)">
          <span style="font-size:2.5rem"><?= $item[1] ?></span>
          <span style="font-size:0.78rem;color:var(--gray-500);font-weight:500;text-transform:capitalize"><?= htmlspecialchars($item[0]) ?></span>
        </div>
        <div class="gallery-overlay">
          <i class="fas fa-expand-alt" style="color:white;font-size:1.5rem"></i>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- No results message -->
    <div id="gallery-empty" style="display:none;text-align:center;padding:48px;color:var(--gray-500)">
      <i class="fas fa-images" style="font-size:2.5rem;margin-bottom:12px;display:block;color:var(--gray-300)"></i>
      No photos in this category yet.
    </div>

    <!-- Upload note for site owner -->
    <div style="margin-top:40px;padding:20px 24px;background:var(--blue-50);border-radius:var(--radius-md);border:1px dashed var(--blue-200, #bfdbfe)" class="fade-up">
      <div style="display:flex;align-items:flex-start;gap:12px">
        <i class="fas fa-info-circle" style="color:var(--blue-500);margin-top:2px;flex-shrink:0"></i>
        <div>
          <div style="font-weight:600;color:var(--blue-900);margin-bottom:4px">Adding Real Photos</div>
          <div style="font-size:0.85rem;color:var(--blue-700)">
            Upload your photos to <code style="background:rgba(0,0,0,.06);padding:1px 6px;border-radius:4px">assets/images/gallery/</code>
            named <code style="background:rgba(0,0,0,.06);padding:1px 6px;border-radius:4px">gallery-1.jpg</code> through
            <code style="background:rgba(0,0,0,.06);padding:1px 6px;border-radius:4px">gallery-12.jpg</code>.
            They will appear automatically, replacing the placeholder icons.
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="section section-alt">
  <div class="container">
    <div class="cta-banner fade-up">
      <h2 class="cta-title">Want to See It in Person?</h2>
      <p class="cta-sub">Book a free orientation visit. Walk through our classrooms, meet the trainers, and see exactly how we teach.</p>
      <div class="cta-actions">
        <a href="admission.php"   class="btn btn-white btn-lg"><i class="fas fa-graduation-cap"></i> Book Orientation</a>
        <a href="contact.php" class="btn btn-outline-white btn-lg"><i class="fas fa-phone"></i> Call Us</a>
      </div>
    </div>
  </div>
</section>

<style>
.gallery-item            { transition: opacity 0.3s ease, transform 0.3s ease; }
.gallery-item.hidden     { opacity: 0; pointer-events: none; display: none !important; }
.gallery-item img:not([src=""]) ~ .gallery-placeholder { display: none !important; }
</style>

<script>
function filterGallery(btn) {
  // Update active button
  document.querySelectorAll('.gallery-filter').forEach(b => {
    b.className = 'btn btn-secondary gallery-filter';
    b.style.cssText = 'font-size:0.85rem;padding:9px 18px';
  });
  btn.className = 'btn btn-primary gallery-filter';
  btn.style.cssText = 'font-size:0.85rem;padding:9px 18px';

  const filter  = btn.dataset.filter;
  const items   = document.querySelectorAll('.gallery-item');
  let   visible = 0;

  items.forEach(item => {
    const match = filter === 'all' || item.dataset.category === filter;
    item.classList.toggle('hidden', !match);
    if (match) visible++;
  });

  document.getElementById('gallery-empty').style.display = visible === 0 ? 'block' : 'none';
}
</script>

<?php require_once 'includes/footer.php'; ?>
