<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdminLogin();

$pdo = getDB();

// Mark read / delete
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $pdo->prepare("UPDATE contact_messages SET is_read=1 WHERE id=:id")->execute([':id'=>$id]);
    header('Location: messages.php');
    exit;
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM contact_messages WHERE id=:id")->execute([':id'=>$id]);
    header('Location: messages.php?deleted=1');
    exit;
}

// View single message (mark as read)
$viewMsg = null;
if (isset($_GET['view'])) {
    $id = (int)$_GET['view'];
    $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id=:id LIMIT 1");
    $stmt->execute([':id'=>$id]);
    $viewMsg = $stmt->fetch();
    if ($viewMsg && !$viewMsg['is_read']) {
        $pdo->prepare("UPDATE contact_messages SET is_read=1 WHERE id=:id")->execute([':id'=>$id]);
    }
}

$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
$unread   = array_filter($messages, fn($m) => !$m['is_read']);

$pageTitle = 'Contact Messages';
$activeNav = 'messages';
require_once 'includes/admin_header.php';
?>

<?php if (isset($_GET['deleted'])): ?><div class="alert alert-error">Message deleted.</div><?php endif; ?>

<?php if ($viewMsg): ?>
<!-- Message Detail View -->
<div class="data-card" style="margin-bottom:20px;padding:28px">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:20px">
    <div>
      <div style="font-weight:700;font-size:1.1rem;color:var(--gray-900)"><?= htmlspecialchars($viewMsg['name']) ?></div>
      <div style="font-size:0.85rem;color:var(--blue-600);margin-top:3px"><?= htmlspecialchars($viewMsg['email']) ?></div>
      <div style="font-size:0.78rem;color:var(--gray-400);margin-top:4px"><?= date('d M Y, h:i A', strtotime($viewMsg['created_at'])) ?></div>
    </div>
    <a href="messages.php" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-700)">
      <i class="fas fa-arrow-left"></i> Back to Messages
    </a>
  </div>
  <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:20px;border:1px solid var(--gray-200);line-height:1.75;color:var(--gray-700)">
    <?= nl2br(htmlspecialchars($viewMsg['message'])) ?>
  </div>
  <div style="margin-top:16px;display:flex;gap:10px">
    <a href="mailto:<?= htmlspecialchars($viewMsg['email']) ?>" class="btn btn-primary btn-sm">
      <i class="fas fa-reply"></i> Reply via Email
    </a>
    <a href="messages.php?delete=<?= $viewMsg['id'] ?>" class="btn btn-danger btn-sm"
       onclick="return confirm('Delete this message?')">
      <i class="fas fa-trash"></i> Delete
    </a>
  </div>
</div>
<?php endif; ?>

<div class="data-card">
  <div class="data-card-header">
    <div>
      <div class="data-card-title">All Messages</div>
      <div class="data-card-sub"><?= count($unread) ?> unread of <?= count($messages) ?> total</div>
    </div>
    <?php if (count($unread) > 0): ?>
    <a href="messages.php?mark_all_read=1" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-700)">
      Mark All Read
    </a>
    <?php endif; ?>
  </div>

  <?php if (empty($messages)): ?>
  <div class="empty-state">
    <div class="empty-state-icon">✉️</div>
    <div class="empty-state-text">No messages yet.</div>
  </div>
  <?php else: ?>
  <div class="table-wrapper">
    <table class="admin-table">
      <thead>
        <tr><th>#</th><th>From</th><th>Email</th><th>Preview</th><th>Received</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($messages as $row): ?>
        <tr style="<?= !$row['is_read'] ? 'background:var(--blue-50)' : '' ?>">
          <td style="color:var(--gray-400);font-size:0.78rem">#<?= $row['id'] ?></td>
          <td style="font-weight:<?= !$row['is_read'] ? '700' : '500' ?>;color:var(--gray-900)"><?= htmlspecialchars($row['name']) ?></td>
          <td style="font-size:0.82rem"><?= htmlspecialchars($row['email']) ?></td>
          <td style="font-size:0.82rem;color:var(--gray-500);max-width:200px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis">
            <?= htmlspecialchars(substr($row['message'], 0, 80)) ?>...
          </td>
          <td style="font-size:0.78rem;color:var(--gray-500)"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
          <td><span class="badge badge-<?= $row['is_read'] ? 'read' : 'unread' ?>"><?= $row['is_read'] ? 'Read' : 'New' ?></span></td>
          <td style="display:flex;gap:6px">
            <a href="messages.php?view=<?= $row['id'] ?>" class="btn btn-sm" style="background:var(--blue-50);color:var(--blue-700)">
              <i class="fas fa-eye"></i>
            </a>
            <a href="mailto:<?= htmlspecialchars($row['email']) ?>" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-700)">
              <i class="fas fa-reply"></i>
            </a>
            <a href="messages.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Delete this message?')">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
