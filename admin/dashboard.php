<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$pdo = getDB();

// Counts
$totalAdmissions  = $pdo->query("SELECT COUNT(*) FROM admissions")->fetchColumn();
$newAdmissions    = $pdo->query("SELECT COUNT(*) FROM admissions WHERE status='new'")->fetchColumn();
$totalCareers     = $pdo->query("SELECT COUNT(*) FROM careers")->fetchColumn();
$newCareers       = $pdo->query("SELECT COUNT(*) FROM careers WHERE status='new'")->fetchColumn();
$totalMessages    = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$unreadMessages   = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();

// Recent admissions (5)
$recentAdmissions = $pdo->query("SELECT * FROM admissions ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Recent messages (5)
$recentMessages   = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
require_once 'includes/admin_header.php';
?>

<!-- Stat Cards -->
<div class="stat-cards">
  <div class="stat-card blue">
    <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
    <div class="stat-label">Total Admissions</div>
    <div class="stat-value"><?= number_format($totalAdmissions) ?></div>
    <div class="stat-change new"><?= $newAdmissions ?> new &amp; unreviewed</div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
    <div class="stat-label">Career Applications</div>
    <div class="stat-value"><?= number_format($totalCareers) ?></div>
    <div class="stat-change new"><?= $newCareers ?> new &amp; unreviewed</div>
  </div>
  <div class="stat-card orange">
    <div class="stat-icon"><i class="fas fa-envelope"></i></div>
    <div class="stat-label">Contact Messages</div>
    <div class="stat-value"><?= number_format($totalMessages) ?></div>
    <div class="stat-change new"><?= $unreadMessages ?> unread</div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon"><i class="fas fa-calendar"></i></div>
    <div class="stat-label">Today's Date</div>
    <div class="stat-value" style="font-size:1.3rem"><?= date('d M') ?></div>
    <div class="stat-change"><?= date('Y') ?></div>
  </div>
</div>

<!-- Two-column layout -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

  <!-- Recent Admissions -->
  <div class="data-card">
    <div class="data-card-header">
      <div>
        <div class="data-card-title">Recent Admissions</div>
        <div class="data-card-sub">Latest 5 applications</div>
      </div>
      <a href="admissions.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <?php if (empty($recentAdmissions)): ?>
    <div class="empty-state"><div class="empty-state-icon">📋</div><div class="empty-state-text">No admissions yet.</div></div>
    <?php else: ?>
    <div class="table-wrapper">
      <table class="admin-table">
        <thead>
          <tr><th>Student</th><th>Age</th><th>Contact</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentAdmissions as $row): ?>
          <tr>
            <td>
              <div style="font-weight:600;color:var(--gray-900)"><?= htmlspecialchars($row['student_name']) ?></div>
              <div style="font-size:0.78rem;color:var(--gray-500)"><?= htmlspecialchars($row['parent_name']) ?></div>
            </td>
            <td><?= $row['age'] ?> yrs</td>
            <td><?= htmlspecialchars($row['contact']) ?></td>
            <td><span class="badge badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Recent Messages -->
  <div class="data-card">
    <div class="data-card-header">
      <div>
        <div class="data-card-title">Recent Messages</div>
        <div class="data-card-sub">Latest contact enquiries</div>
      </div>
      <a href="messages.php" class="btn btn-primary btn-sm">View All</a>
    </div>
    <?php if (empty($recentMessages)): ?>
    <div class="empty-state"><div class="empty-state-icon">✉️</div><div class="empty-state-text">No messages yet.</div></div>
    <?php else: ?>
    <div class="table-wrapper">
      <table class="admin-table">
        <thead>
          <tr><th>From</th><th>Email</th><th>Received</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($recentMessages as $row): ?>
          <tr>
            <td style="font-weight:600;color:var(--gray-900)"><?= htmlspecialchars($row['name']) ?></td>
            <td style="font-size:0.82rem"><?= htmlspecialchars($row['email']) ?></td>
            <td style="font-size:0.82rem;color:var(--gray-500)"><?= date('d M', strtotime($row['created_at'])) ?></td>
            <td><span class="badge badge-<?= $row['is_read'] ? 'read' : 'unread' ?>"><?= $row['is_read'] ? 'Read' : 'New' ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php require_once 'includes/admin_footer.php'; ?>
