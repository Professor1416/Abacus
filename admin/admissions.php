<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
//require_once 'includes/admin_header.php';
requireAdminLogin();

$pdo = getDB();

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="admissions_' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Sr No.','Student Name','Age','Parent Name','Contact','Location','Preferred Center','Status','Date']);
    $all = $pdo->query("SELECT * FROM admissions ORDER BY created_at DESC")->fetchAll();
    foreach ($all as $r) {
        fputcsv($out, [$r['id'],$r['student_name'],$r['age'],$r['parent_name'],$r['contact'],$r['location'],$r['preferred_center'],$r['status'],$r['created_at']]);
    }
    fclose($out);
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id     = (int)$_POST['id'];
    $status = in_array($_POST['status'], ['new','reviewed','enrolled']) ? $_POST['status'] : 'new';
    $stmt   = $pdo->prepare("UPDATE admissions SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $status, ':id' => $id]);
    header('Location: admissions.php?updated=1');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $id   = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM admissions WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: admissions.php?deleted=1');
    exit;
}

// Filters
$statusFilter = $_GET['status'] ?? '';
$search       = trim($_GET['search'] ?? '');
$page         = max(1, (int)($_GET['page'] ?? 1));
$perPage      = 20;
$offset       = ($page - 1) * $perPage;

$where  = [];
$params = [];
if ($statusFilter) { $where[] = "status = :status"; $params[':status'] = $statusFilter; }
if ($search) {
    $where[] = "(student_name LIKE :s OR parent_name LIKE :s2 OR contact LIKE :s3)";
    $params[':s'] = "%$search%"; $params[':s2'] = "%$search%"; $params[':s3'] = "%$search%";
}
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$total = $pdo->prepare("SELECT COUNT(*) FROM admissions $whereSQL");
$total->execute($params);
$totalRows = $total->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

$stmt = $pdo->prepare("SELECT * FROM admissions $whereSQL ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$admissions = $stmt->fetchAll();

$pageTitle = 'Admissions';
$activeNav = 'admissions';
require_once 'includes/admin_header.php';
?>

<!-- Alerts -->
<?php if (isset($_GET['updated'])): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> Status updated successfully.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-error"><i class="fas fa-trash"></i> Application deleted.</div><?php endif; ?>


<!-- Filters -->
<div class="data-card" style="margin-bottom:20px;padding:18px 22px">
  <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
    <div>
      <label style="font-size:0.78rem;font-weight:600;color:var(--gray-600);display:block;margin-bottom:4px">Search</label>
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Name or contact..." class="form-control" style="width:220px">
    </div>
    <div>
      <label style="font-size:0.78rem;font-weight:600;color:var(--gray-600);display:block;margin-bottom:4px">Status</label>
      <select name="status" class="form-control" style="width:150px">
        <option value="">All Statuses</option>
        <option value="new"      <?= $statusFilter==='new'      ?'selected':'' ?>>New</option>
        <option value="reviewed" <?= $statusFilter==='reviewed' ?'selected':'' ?>>Reviewed</option>
        <option value="enrolled" <?= $statusFilter==='enrolled' ?'selected':'' ?>>Enrolled</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="admissions.php" class="btn btn-sm" style="background:var(--gray-200);color:var(--gray-700)">Clear</a>
    <span style="margin-left:auto;font-size:0.82rem;color:var(--gray-500);align-self:center"><?= $totalRows ?> total records</span>
  </form>
</div>

<div class="data-card">
  <div class="data-card-header">
    <div>
      <div class="data-card-title">All Admission Applications</div>
      <div class="data-card-sub">Page <?= $page ?> of <?= max(1, $totalPages) ?></div>
    </div>
    <a href="admissions.php?export=csv" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-700)">
      <i class="fas fa-download"></i> Export CSV
    </a>
  </div>

  <?php if (empty($admissions)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">📋</div>
    <div class="empty-state-text">No admission applications found.</div>
  </div>
  <?php else: ?>
  <div class="table-wrapper">
    <table class="admin-table">
      <thead>
        <tr>
          <th>#</th><th>Student</th><th>Age</th><th>Parent</th>
          <th>Contact</th><th>Location</th><th>Center</th>
          <th>Received</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($admissions as $row): ?>
        <tr>
          <td style="color:var(--gray-400);font-size:0.78rem">#<?= $row['id'] ?></td>
          <td style="font-weight:600;color:var(--gray-900)"><?= htmlspecialchars($row['student_name']) ?></td>
          <td><?= $row['age'] ?></td>
          <td><?= htmlspecialchars($row['parent_name']) ?></td>
          <td><?= htmlspecialchars($row['contact']) ?></td>
          <td><?= htmlspecialchars($row['location']) ?></td>
          <td style="font-size:0.82rem"><?= htmlspecialchars($row['preferred_center']) ?></td>
          <td style="font-size:0.78rem;color:var(--gray-500)"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
          <td>
            <form method="POST" style="display:inline">
              <input type="hidden" name="id" value="<?= $row['id'] ?>">
              <input type="hidden" name="update_status" value="1">
              <select name="status" class="form-control" style="width:110px;padding:4px 8px;font-size:0.8rem"
                      onchange="this.form.submit()">
                <option value="new"      <?= $row['status']==='new'      ?'selected':'' ?>>New</option>
                <option value="reviewed" <?= $row['status']==='reviewed' ?'selected':'' ?>>Reviewed</option>
                <option value="enrolled" <?= $row['status']==='enrolled' ?'selected':'' ?>>Enrolled</option>
              </select>
            </form>
          </td>
          <td>
            <a href="admissions.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Delete this application? This cannot be undone.')">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
  <div style="display:flex;justify-content:center;gap:8px;padding:16px">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a href="?page=<?= $i ?>&status=<?= urlencode($statusFilter) ?>&search=<?= urlencode($search) ?>"
       class="btn btn-sm <?= $i === $page ? 'btn-primary' : '' ?>"
       style="<?= $i !== $page ? 'background:var(--gray-100);color:var(--gray-700)' : '' ?>">
      <?= $i ?>
    </a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>
</div>



<?php require_once 'includes/admin_footer.php'; ?>
