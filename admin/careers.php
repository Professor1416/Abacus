<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$pdo = getDB();

// Status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id     = (int)$_POST['id'];
    $status = in_array($_POST['status'], ['new','reviewed','shortlisted','rejected']) ? $_POST['status'] : 'new';
    $stmt   = $pdo->prepare("UPDATE careers SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $status, ':id' => $id]);
    header('Location: careers.php?updated=1');
    exit;
}

// Delete
if (isset($_GET['delete'])) {
    $id   = (int)$_GET['delete'];
    // Remove resume file
    $row  = $pdo->prepare("SELECT resume_path FROM careers WHERE id = :id");
    $row->execute([':id' => $id]);
    $r    = $row->fetch();
    if ($r && file_exists('../../' . $r['resume_path'])) unlink('../../' . $r['resume_path']);
    $pdo->prepare("DELETE FROM careers WHERE id = :id")->execute([':id' => $id]);
    header('Location: careers.php?deleted=1');
    exit;
}

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset  = ($page - 1) * $perPage;
$total   = $pdo->query("SELECT COUNT(*) FROM careers")->fetchColumn();
$pages   = ceil($total / $perPage);
$careers = $pdo->query("SELECT * FROM careers ORDER BY created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();

$pageTitle = 'Career Applications';
$activeNav = 'careers';
require_once 'includes/admin_header.php';
?>

<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Status updated.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-error">Application deleted.</div><?php endif; ?>

<div class="data-card">
  <div class="data-card-header">
    <div>
      <div class="data-card-title">Career Applications</div>
      <div class="data-card-sub"><?= $total ?> total applications</div>
    </div>
  </div>

  <?php if (empty($careers)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">💼</div>
    <div class="empty-state-text">No career applications received yet.</div>
  </div>
  <?php else: ?>
  <div class="table-wrapper">
    <table class="admin-table">
      <thead>
        <tr><th>#</th><th>Applicant</th><th>Qualification</th><th>Experience</th><th>Resume</th><th>Applied</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($careers as $row): ?>
        <tr>
          <td style="color:var(--gray-400);font-size:0.78rem">#<?= $row['id'] ?></td>
          <td style="font-weight:600;color:var(--gray-900)"><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['qualification']) ?></td>
          <td><?= htmlspecialchars($row['experience']) ?></td>
          <td>
            <a href="../../<?= htmlspecialchars($row['resume_path']) ?>" target="_blank"
               class="btn btn-sm" style="background:var(--blue-50);color:var(--blue-700)">
              <i class="fas fa-file-pdf"></i> View PDF
            </a>
          </td>
          <td style="font-size:0.78rem;color:var(--gray-500)"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <input type="hidden" name="update_status" value="1">
              <select name="status" class="form-control" style="width:120px;padding:4px 8px;font-size:0.8rem"
                      onchange="this.form.submit()">
                <option value="new"         <?= $row['status']==='new'         ?'selected':'' ?>>New</option>
                <option value="reviewed"    <?= $row['status']==='reviewed'    ?'selected':'' ?>>Reviewed</option>
                <option value="shortlisted" <?= $row['status']==='shortlisted' ?'selected':'' ?>>Shortlisted</option>
                <option value="rejected"    <?= $row['status']==='rejected'    ?'selected':'' ?>>Rejected</option>
              </select>
            </form>
          </td>
          <td>
            <a href="careers.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Delete this application and resume file?')">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($pages > 1): ?>
  <div style="display:flex;justify-content:center;gap:8px;padding:16px">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>" class="btn btn-sm <?= $i===$page?'btn-primary':'' ?>"
       style="<?= $i!==$page?'background:var(--gray-100);color:var(--gray-700)':'' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
