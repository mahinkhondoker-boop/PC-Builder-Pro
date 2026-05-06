<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireLogin();
if (isAdmin()) { redirect('/admin/admin_dashboard.php'); }

$uid = currentUserId();
$stats = $pdo->prepare("SELECT
  (SELECT COUNT(*) FROM PC_Builds WHERE user_id=?) AS builds,
  (SELECT COUNT(*) FROM add_to_favourite WHERE user_id=?) AS favs,
  (SELECT COUNT(*) FROM User_rates_components WHERE user_id=?) AS ratings,
  (SELECT COUNT(*) FROM Search_History WHERE user_id=?) AS history_count");
$stats->execute([$uid,$uid,$uid,$uid]);
$s = $stats->fetch();

$recentBuilds = $pdo->prepare("SELECT b.*, IFNULL(cpu.model,'-') AS cpu_name, IFNULL(gpu.model,'-') AS gpu_name FROM PC_Builds b LEFT JOIN Component cpu ON b.cpu_id=cpu.comp_id LEFT JOIN Component gpu ON b.gpu_id=gpu.comp_id WHERE b.user_id=? ORDER BY b.created_at DESC LIMIT 3");
$recentBuilds->execute([$uid]);
$builds = $recentBuilds->fetchAll();

$pageTitle = 'Dashboard - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <h1><i class="fa fa-gauge-high"></i> Dashboard</h1>
  <p>Welcome back, <strong><?= htmlspecialchars(currentUserName()) ?></strong>! Here's your overview.</p>
</div>

<div class="stat-grid">
  <div class="stat-card"><div class="stat-value"><?= $s['builds'] ?></div><div class="stat-label">Saved Builds</div></div>
  <div class="stat-card"><div class="stat-value"><?= $s['favs'] ?></div><div class="stat-label">Favourites</div></div>
  <div class="stat-card"><div class="stat-value"><?= $s['ratings'] ?></div><div class="stat-label">Ratings Given</div></div>
  <div class="stat-card"><div class="stat-value"><?= $s['history_count'] ?></div><div class="stat-label">History Items</div></div>
</div>

<div class="card-grid-2">
  <div class="card">
    <div class="flex justify-between items-center mb-2">
      <h2 class="card-title"><i class="fa fa-server"></i> Recent Builds</h2>
      <a href="<?= BASE_PATH ?>/my_builds.php" class="btn btn-secondary btn-sm">View All</a>
    </div>
    <?php if (empty($builds)): ?>
      <p class="text-muted">No builds yet. <a href="<?= BASE_PATH ?>/builder.php" style="color:var(--accent2)">Create your first build →</a></p>
    <?php else: foreach ($builds as $b): ?>
      <div class="build-slot filled mb-1" style="margin-bottom:0.75rem">
        <div class="slot-icon"><i class="fa fa-server"></i></div>
        <div class="slot-info">
          <div class="slot-label"><?= date('M j, Y', strtotime($b['created_at'])) ?></div>
          <div class="slot-value"><?= htmlspecialchars($b['build_name']) ?></div>
          <div class="slot-price"><?= htmlspecialchars($b['cpu_name']) ?> + <?= htmlspecialchars($b['gpu_name']) ?></div>
        </div>
        <a href="<?= BASE_PATH ?>/build_detail.php?id=<?= $b['build_id'] ?>" class="btn btn-secondary btn-sm">View</a>
      </div>
    <?php endforeach; endif; ?>
    <a href="<?= BASE_PATH ?>/builder.php" class="btn btn-primary mt-2 w-full"><i class="fa fa-plus"></i> New Build</a>
  </div>

  <div class="card">
    <h2 class="card-title mb-2"><i class="fa fa-bolt"></i> Quick Actions</h2>
    <div style="display:flex;flex-direction:column;gap:0.75rem">
      <a href="<?= BASE_PATH ?>/builder.php"      class="btn btn-primary"><i class="fa fa-screwdriver-wrench"></i> Build a PC</a>
      <a href="<?= BASE_PATH ?>/components.php"   class="btn btn-secondary"><i class="fa fa-puzzle-piece"></i> Browse Components</a>
      <a href="<?= BASE_PATH ?>/templates.php"    class="btn btn-secondary"><i class="fa fa-layer-group"></i> View Templates</a>
      <a href="<?= BASE_PATH ?>/build_compare.php"class="btn btn-secondary"><i class="fa fa-code-compare"></i> Compare Builds</a>
      <a href="<?= BASE_PATH ?>/favourites.php"   class="btn btn-secondary"><i class="fa fa-heart"></i> My Favourites</a>
      <a href="<?= BASE_PATH ?>/history.php"      class="btn btn-secondary"><i class="fa fa-clock-rotate-left"></i> View History</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

