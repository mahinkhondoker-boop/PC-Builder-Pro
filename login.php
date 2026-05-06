<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/admin_dashboard.php' : '/dashboard.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM User WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            loginUser($user);
            redirect($user['type'] === 'Admin' ? '/admin/admin_dashboard.php' : '/dashboard.php');
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
$pageTitle = 'Login - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h2><i class="fa fa-microchip"></i> Welcome Back</h2>
    <p class="sub">Login to your PC Builder Pro account</p>
    <?php if ($error): ?><div class="alert alert-danger"><i class="fa fa-circle-xmark"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary w-full"><i class="fa fa-right-to-bracket"></i> Login</button>
    </form>
    <div class="auth-footer">
      Don't have an account? <a href="<?= BASE_PATH ?>/register.php">Create one</a><br>
      <small style="display:block;margin-top:0.5rem;color:var(--text-muted)">Demo: admin@pcbuilder.com / password</small>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

