<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

// Already logged in — redirect to dashboard
if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        try {
            $pdo  = getDB();
            $stmt = $pdo->prepare("SELECT id, email, password_hash FROM admin_users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();

            if ($admin && $password === $admin['password_hash']) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $admin['id'];
                $_SESSION['admin_email']     = $admin['email'];
                session_regenerate_id(true);
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password. Please try again.';
                // Small delay to deter brute force
                sleep(1);
            }
        } catch (Exception $e) {
            $error = 'Login system error. Please try again later.';
            error_log("Admin login error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Abacus Excellence Institute</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
  <meta name="robots" content="noindex, nofollow">
</head>
<body>

<div class="admin-login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="login-logo-icon">A</div>
      <div>
        <div class="login-logo-text">Abacus Excellence</div>
        <div style="font-size:0.72rem;color:var(--gray-500)">Institute Admin Panel</div>
      </div>
    </div>

    <div class="login-title">Welcome Back</div>
    <p class="login-sub">Sign in to access the management dashboard.</p>

    <?php if ($error): ?>
    <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="on">
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               placeholder="admin@institute.com" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <div style="position:relative">
          <input type="password" id="password" name="password" class="form-control"
                 placeholder="Enter your password" required style="padding-right:44px">
          <button type="button" onclick="togglePwd()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-400)" id="pwdToggle">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;padding:13px">
        <i class="fas fa-sign-in-alt"></i> Sign In to Dashboard
      </button>
    </form>

    <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--gray-200);text-align:center;font-size:0.8rem;color:var(--gray-400)">
      <a href="../index.php" style="color:var(--blue-600)"><i class="fas fa-arrow-left"></i> Back to Website</a>
    </div>
  </div>
</div>

<script>
function togglePwd() {
  const inp = document.getElementById('password');
  const ico = document.getElementById('pwdToggle').querySelector('i');
  if (inp.type === 'password') {
    inp.type = 'text';
    ico.className = 'fas fa-eye-slash';
  } else {
    inp.type = 'password';
    ico.className = 'fas fa-eye';
  }
}
</script>
</body>
</html>
