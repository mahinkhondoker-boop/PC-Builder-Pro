<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();

try {
    $pdo->exec("ALTER TABLE User ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
} catch (PDOException $e) {
    
}

$stats = $pdo->query("SELECT
  (SELECT COUNT(*) FROM Component)   AS total_comps,
  (SELECT COUNT(*) FROM User WHERE type='Regular') AS total_users,
  (SELECT COUNT(*) FROM PC_Builds)   AS total_builds,
  (SELECT COUNT(*) FROM Template)    AS total_templates,
  (SELECT COUNT(*) FROM User_rates_components) AS total_ratings,
  (SELECT ROUND(AVG(avg_rating),2) FROM Component) AS site_avg_rating
")->fetch();

$recentComps = $pdo->query("SELECT * FROM Component ORDER BY comp_id DESC LIMIT 5")->fetchAll();
$recentUsers = $pdo->query("SELECT * FROM User WHERE type='Regular' ORDER BY user_id DESC LIMIT 5")->fetchAll();

$pageTitle = 'Admin Dashboard - PC Builder Pro';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-banner"><i class="fa fa-shield-halved"></i><strong>Admin Panel</strong> - You have full management access.</div>

<div class="page-header">
  <h1><i class="fa fa-gauge-high"></i> Admin Dashboard</h1>
  <p>Welcome, <strong><?= htmlspecialchars(currentUserName()) ?></strong>. Manage the platform below.</p>
</div>

<div class="stat-grid">
  <div class="stat-card"><div class="stat-value"><?= $stats['total_comps'] ?></div><div class="stat-label">Components</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['total_users'] ?></div><div class="stat-label">Regular Users</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['total_builds'] ?></div><div class="stat-label">PC Builds</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['total_templates'] ?></div><div class="stat-label">Templates</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['total_ratings'] ?></div><div class="stat-label">Ratings</div></div>
  <div class="stat-card"><div class="stat-value"><?= $stats['site_avg_rating'] ?></div><div class="stat-label">Avg Rating</div></div>
</div>

<div class="card-grid-2">
  <div class="card">
    <div class="flex justify-between items-center mb-2">
      <h2 class="card-title"><i class="fa fa-puzzle-piece"></i> Recent Components</h2>
      <a href="<?= BASE_PATH ?>/admin/manage_components.php" class="btn btn-primary btn-sm"><i class="fa fa-pen"></i> Manage</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Model</th><th>Type</th><th>Price</th><th>Rating</th></tr></thead>
        <tbody>
          <?php foreach ($recentComps as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['brand'].' '.$c['model']) ?></td>
            <td><span class="type-badge" style="position:static;display:inline-block"><?= $c['type'] ?></span></td>
            <td>$<?= number_format($c['price'],2) ?></td>
            <td>⭐ <?= number_format($c['avg_rating'],1) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="flex justify-between items-center mb-2">
      <h2 class="card-title"><i class="fa fa-users"></i> Recent Users</h2>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead>
        <tbody>
          <?php foreach ($recentUsers as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td class="text-muted"><?= htmlspecialchars($u['email']) ?></td>
            <td class="text-muted"><?= isset($u['created_at']) ? date('M j, Y', strtotime($u['created_at'])) : 'Unknown' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div style="display:flex;flex-direction:column;gap:0.5rem;margin-top:1.25rem">
      <a href="<?= BASE_PATH ?>/admin/manage_components.php" class="btn btn-primary"><i class="fa fa-database"></i> Manage Components</a>
      <a href="<?= BASE_PATH ?>/admin/manage_templates.php"  class="btn btn-secondary"><i class="fa fa-layer-group"></i> Manage Templates</a>
      <a href="<?= BASE_PATH ?>/components.php"              class="btn btn-secondary"><i class="fa fa-eye"></i> View All Components</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

