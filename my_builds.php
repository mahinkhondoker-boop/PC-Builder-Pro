<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireLogin();
if (isAdmin()) { redirect('/admin/admin_dashboard.php'); }
$uid = currentUserId();

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $d = $pdo->prepare("DELETE FROM PC_Builds WHERE build_id=? AND user_id=?");
    $d->execute([(int)$_GET['delete'], $uid]);
    redirect('/my_builds.php?msg=deleted');
}

$stmt = $pdo->prepare("SELECT b.*, v.total_cost, v.estimated_power,
    IFNULL(cpu.model,'-') cpu_name, IFNULL(gpu.model,'-') gpu_name,
    IFNULL(mb.model,'-') mb_name, IFNULL(ram.model,'-') ram_name,
    bn.bottleneck_pct, bn.bottleneck_side
  FROM PC_Builds b
  JOIN v_builds_full v ON b.build_id=v.build_id
  LEFT JOIN Component cpu ON b.cpu_id=cpu.comp_id
  LEFT JOIN Component gpu ON b.gpu_id=gpu.comp_id
  LEFT JOIN Component mb  ON b.mboard_id=mb.comp_id
  LEFT JOIN Component ram ON b.ram_id=ram.comp_id
  LEFT JOIN Bottleneck bn ON b.build_id=bn.build_id
  WHERE b.user_id=?
  ORDER BY b.created_at DESC");
$stmt->execute([$uid]);
$builds = $stmt->fetchAll();

$pageTitle = 'My Builds - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <div class="flex justify-between items-center" style="flex-wrap:wrap;gap:1rem">
    <div>
      <h1><i class="fa fa-server"></i> My Builds</h1>
      <p><?= count($builds) ?> saved build<?= count($builds)!=1?'s':'' ?></p>
    </div>
    <a href="<?= BASE_PATH ?>/builder.php" class="btn btn-primary"><i class="fa fa-plus"></i> New Build</a>
  </div>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-<?= $_GET['msg']==='deleted'?'danger':'success' ?>">
    <i class="fa fa-<?= $_GET['msg']==='deleted'?'trash':'check' ?>"></i>
    <?= $_GET['msg']==='deleted'?'Build deleted.':($_GET['msg']==='saved'?'Build saved successfully!':'Build updated!') ?>
  </div>
<?php endif; ?>

<?php if (empty($builds)): ?>
  <div class="card" style="text-align:center;padding:3rem">
    <i class="fa fa-server" style="font-size:3rem;color:var(--text-muted)"></i>
    <p class="text-muted mt-2">You haven't saved any builds yet.</p>
    <a href="<?= BASE_PATH ?>/builder.php" class="btn btn-primary mt-2"><i class="fa fa-plus"></i> Create Your First Build</a>
  </div>
<?php else: ?>
<div class="card-grid">
  <?php foreach ($builds as $b):
    $bnCls = 'bottleneck-low';
    if ($b['bottleneck_pct'] > 15) $bnCls = 'bottleneck-mid';
    if ($b['bottleneck_pct'] > 30) $bnCls = 'bottleneck-high';
  ?>
  <div class="card comp-card">
    <div class="comp-brand"><?= date('M j, Y', strtotime($b['created_at'])) ?></div>
    <div class="comp-model"><?= htmlspecialchars($b['build_name']) ?></div>
    <div class="comp-specs" style="margin:0.75rem 0">
      <i class="fa fa-microchip"></i> <?= htmlspecialchars($b['cpu_name']) ?><br>
      <i class="fa fa-display"></i> <?= htmlspecialchars($b['gpu_name']) ?><br>
      <i class="fa fa-server"></i> <?= htmlspecialchars($b['mb_name']) ?><br>
      <i class="fa fa-memory"></i> <?= htmlspecialchars($b['ram_name']) ?>
    </div>
    <div class="flex gap-1 mb-2" style="font-size:0.85rem">
      <span class="badge" style="background:rgba(0,212,255,0.1);color:var(--accent2);border:1px solid var(--accent2)">
        <i class="fa fa-dollar-sign"></i> $<?= number_format($b['total_cost'],2) ?>
      </span>
      <span class="badge" style="background:rgba(108,99,255,0.1);color:var(--accent);border:1px solid var(--accent)">
        <i class="fa fa-bolt"></i> <?= $b['estimated_power'] ?>W
      </span>
      <?php if ($b['bottleneck_pct']): ?>
        <span class="badge <?= $bnCls ?>" style="border:1px solid currentColor">
          <i class="fa fa-gauge"></i> <?= $b['bottleneck_pct'] ?>% <?= $b['bottleneck_side'] ?>
        </span>
      <?php endif; ?>
    </div>
    <div class="comp-actions">
      <a href="<?= BASE_PATH ?>/build_detail.php?id=<?= $b['build_id'] ?>"     class="btn btn-secondary btn-sm"><i class="fa fa-eye"></i> View</a>
      <a href="<?= BASE_PATH ?>/builder.php?load=<?= $b['build_id'] ?>"         class="btn btn-secondary btn-sm"><i class="fa fa-pen"></i> Edit</a>
      <a href="<?= BASE_PATH ?>/my_builds.php?delete=<?= $b['build_id'] ?>"     class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

