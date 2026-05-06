<?php

require_once __DIR__ . '/includes/auth.php';
if (isLoggedIn()) {
    redirect(isAdmin() ? '/admin/admin_dashboard.php' : '/dashboard.php');
}
$pageTitle = 'PC Builder Pro - Build Your Dream PC';
require_once __DIR__ . '/includes/header.php';
?>
<div class="hero">
  <h1>Build Your<br>Dream PC</h1>
  <p>Compatibility checks, bottleneck detection, budget planning and real component data - all in one place.</p>
  <div class="hero-actions">
    <a href="<?= BASE_PATH ?>/register.php" class="btn btn-primary btn-lg"><i class="fa fa-rocket"></i> Get Started Free</a>
    <a href="<?= BASE_PATH ?>/login.php"    class="btn btn-secondary btn-lg"><i class="fa fa-right-to-bracket"></i> Login</a>
  </div>
</div>

<div class="features-grid">
  <?php
  $features = [
    ['fa-puzzle-piece','Component Selection','Choose from 11 part categories with real pricing data.'],
    ['fa-check-circle','Compatibility Check','Instant CPU/RAM/Motherboard compatibility detection.'],
    ['fa-gauge-high','Bottleneck Detection','See exactly where your build is being held back.'],
    ['fa-wallet','Budget Calculator','Set a budget and get an instant alert if you go over.'],
    ['fa-floppy-disk','Save & Load Builds','Save unlimited builds and reload them any time.'],
    ['fa-magnifying-glass','Search & Filter','Filter by price, brand, release date and performance.'],
    ['fa-layer-group','Build Templates','High-end, mid-range, or budget - pick a template to start.'],
    ['fa-code-compare','Build Comparison','Compare two builds side-by-side on cost and power.'],
    ['fa-heart','Favourites','Bookmark components you love for later.'],
    ['fa-star','Rating System','Rate components 1–5 stars to help the community.'],
    ['fa-share-nodes','Share Builds','Generate a unique link to share your build with friends.'],
    ['fa-clock-rotate-left','Search History','Quickly return to recently viewed components and builds.'],
  ];
  foreach ($features as [$icon, $title, $desc]):
  ?>
  <div class="card feat-card">
    <div class="feat-icon"><i class="fa fa-<?= $icon ?>"></i></div>
    <h3><?= $title ?></h3>
    <p><?= $desc ?></p>
  </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

