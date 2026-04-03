<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
$pageTitle = 'Gallery';
$metaDesc  = 'See life at Abacus Excellence Institute — classrooms, competitions, events, and happy students.';
require_once 'includes/header.php';
?>

<div class="page-header">
  <div class="container">
    <span class="page-header-label">Photo Gallery</span>
    <h1 class="page-header-title">Life at Abacus Excellence</h1>
    <p class="page-header-sub">Classrooms, competitions, celebrations, and the joy of learning every day.</p>
    <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> Gallery</div>
  </div>
</div>

<section class="section">
  <div class="container">

    <!-- Filter Tabs -->
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:36px" class="fade-up">
      <?php
      $tabs = ['All','Classrooms','Competitions','Events','Achievements'];
      foreach ($tabs as $i => $tab): ?>
      <button class="btn <?= $i === 0 ? 'btn-primary' : 'btn-secondary' ?> gallery-filter"
              data-filter="<?= strtolower($tab) ?>"
              onclick="filterGallery(this)">
        <?= htmlspecialchars($tab) ?>
      </button>
      <?php endforeach; ?>
    </div>

    <!-- Gallery Grid -->
    <div class="gallery-grid" id="galleryGrid">
      <?php
      $items = [
        ['🏫','Classrooms','Modern, well-lit learning environment'],
        ['🧮','Classrooms','Students practicing on abacus'],
        ['🏆','Competitions','District championship 2023'],
        ['👩‍🏫','Classrooms','Teacher-student one-on-one session'],
        ['🎉','Events','Annual day celebration 2023'],
        ['🥇','Achievements','National competition medals'],
        ['📚','Classrooms','Group study and peer learning'],
        ['🎓','Events','Graduation ceremony for Level 8'],
        ['🌟','Competitions','State-level speed math contest'],
      ];
      foreach ($items as $i => $item): ?>
      <div class="gallery-item" data-category="<?= strtolower($item[1]) ?>" title="<?= htmlspecialchars($item[2]) ?>">
        <img src="assets/images/gallery/gallery-<?= $i+1 ?>.jpg"
             alt="<?= htmlspecialchars($item[2]) ?>"
             onerror="this.style.display='none'">
        <div style="display:flex;flex-direction:column;align-items:center;gap:8px;color:var(--blue-600)">
          <span style="font-size:2.5rem"><?= $item[0] ?></span>
          <span style="font-size:0.8rem;color:var(--gray-500);font-weight:500"><?= htmlspecialchars($item[1]) ?></span>
        </div>
        <div class="gallery-overlay">
          <i class="fas fa-expand" style="color:white;font-size:1.5rem"></i>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<style>
.gallery-item { transition: opacity 0.3s ease, transform 0.3s ease; }
.gallery-item.hidden { opacity: 0; pointer-events: none; display: none; }
</style>
<script>
function filterGallery(btn) {
  document.querySelectorAll('.gallery-filter').forEach(b => b.className = 'btn btn-secondary gallery-filter');
  btn.className = 'btn btn-primary gallery-filter';
  const filter = btn.dataset.filter;
  document.querySelectorAll('.gallery-item').forEach(item => {
    if (filter === 'all' || item.dataset.category === filter) {
      item.classList.remove('hidden');
    } else {
      item.classList.add('hidden');
    }
  });
}
</script>

<?php require_once 'includes/footer.php'; ?>
