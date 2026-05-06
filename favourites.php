<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
if (isAdmin()) { redirect('/admin/admin_dashboard.php'); }
$uid = currentUserId();

$stmt = $pdo->prepare("SELECT c.*, f.added_at FROM add_to_favourite f JOIN Component c ON f.comp_id=c.comp_id WHERE f.user_id=? ORDER BY f.added_at DESC");
$stmt->execute([$uid]);
$favs = $stmt->fetchAll();

$pageTitle = 'Favourites - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <h1><i class="fa fa-heart"></i> Favourite Components</h1>
  <p><?= count($favs) ?> bookmarked part<?= count($favs)!=1?'s':'' ?></p>
</div>

<?php if (empty($favs)): ?>
  <div class="card" style="text-align:center;padding:3rem">
    <i class="fa fa-heart-crack" style="font-size:3rem;color:var(--text-muted)"></i>
    <p class="text-muted mt-2">No favourites yet. Browse components and click the ♥ button.</p>
    <a href="<?= BASE_PATH ?>/components.php" class="btn btn-primary mt-2"><i class="fa fa-puzzle-piece"></i> Browse Components</a>
  </div>
<?php else: ?>
<div class="card-grid">
  <?php foreach ($favs as $c):
    $typeIcons = ['CPU'=>'fa-microchip','GPU'=>'fa-display','Motherboard'=>'fa-server','RAM'=>'fa-memory','PSU'=>'fa-plug','Casing'=>'fa-box','Cooler'=>'fa-fan','Monitor'=>'fa-desktop','Mouse'=>'fa-computer-mouse','Keyboard'=>'fa-keyboard','Storage'=>'fa-hard-drive'];
    $icon = $typeIcons[$c['type']] ?? 'fa-puzzle-piece';
  ?>
  <div class="card comp-card">
    <span class="type-badge"><?= $c['type'] ?></span>
    <div style="font-size:2rem;color:var(--accent);margin-bottom:0.5rem"><i class="fa <?= $icon ?>"></i></div>
    <div class="comp-brand"><?= htmlspecialchars($c['brand']) ?></div>
    <div class="comp-model"><?= htmlspecialchars($c['model']) ?></div>
    <div class="comp-price">$<?= number_format($c['price'],2) ?></div>
    <div class="comp-specs">
      <span class="star-rating"><?= starRating($c['avg_rating']) ?></span> <?= number_format($c['avg_rating'],1) ?>
      <br><small class="text-muted">Saved: <?= date('M j, Y', strtotime($c['added_at'])) ?></small>
    </div>
    <div class="comp-actions">
      <a href="<?= BASE_PATH ?>/component_detail.php?id=<?= $c['comp_id'] ?>" class="btn btn-secondary btn-sm"><i class="fa fa-eye"></i> Details</a>
      <button class="btn btn-danger btn-sm btn-fav fav-active" data-comp="<?= $c['comp_id'] ?>"><i class="fa fa-heart"></i> Remove</button>
      <a href="<?= BASE_PATH ?>/builder.php?add_comp=<?= $c['comp_id'] ?>&add_type=<?= urlencode($c['type']) ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Add to Build</a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

