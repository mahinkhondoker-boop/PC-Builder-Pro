<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
if (isLoggedIn()) { redirect('/dashboard.php'); }
$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm']  ?? '';
    if (!$name || !$email || !$password || !$confirm) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        $check = $pdo->prepare("SELECT user_id FROM User WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'Email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $pdo->prepare("INSERT INTO User (name, email, phone, password, type) VALUES (?,?,?,?,'Regular')");
            $ins->execute([$name, $email, $phone, $hash]);
            $success = 'Account created! You can now log in.';
        }
    }
}
$pageTitle = 'Register - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h2><i class="fa fa-user-plus"></i> Create Account</h2>
    <p class="sub">Join PC Builder Pro - it's free</p>
    <?php if ($error):   ?><div class="alert alert-danger"><i class="fa fa-circle-xmark"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><i class="fa fa-circle-check"></i> <?= htmlspecialchars($success) ?> <a href="<?= BASE_PATH ?>/login.php">Login →</a></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Full Name *</label>
        <input type="text" name="name" class="form-control" placeholder="" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email Address *</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Phone (optional)</label>
        <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Password *</label>
          <input type="password" name="password" class="form-control" placeholder="Min. 6 chars" required>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password *</label>
          <input type="password" name="confirm" class="form-control" placeholder="Repeat password" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-full"><i class="fa fa-user-plus"></i> Create Account</button>
    </form>
    <div class="auth-footer">Already have an account? <a href="<?= BASE_PATH ?>/login.php">Login</a></div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

