<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$uid = currentUserId();

$templates = $pdo->query("SELECT t.*, u.name AS admin_name FROM Template t JOIN User u ON t.user_id=u.user_id ORDER BY t.type ASC")->fetchAll();

if (!isAdmin()) {
    // log each template view on page load
    foreach ($templates as $tmpl) {
        $pdo->prepare("INSERT INTO view_template (user_id,temp_id) VALUES (?,?) ON DUPLICATE KEY UPDATE viewed_at=NOW()")->execute([$uid,$tmpl['temp_id']]);
        logHistory($pdo,$uid,'template',$tmpl['temp_id']);
    }
}

$pageTitle = 'Build Templates - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <div class="flex justify-between items-center" style="flex-wrap:wrap;gap:1rem">
    <div>
      <h1><i class="fa fa-layer-group"></i> Build Templates</h1>
      <p>Pre-configured builds - pick one to get started quickly.</p>
    </div>
    <?php if (isAdmin()): ?>
      <a href="<?= BASE_PATH ?>/admin/manage_templates.php" class="btn btn-primary"><i class="fa fa-plus"></i> Manage Templates</a>
    <?php endif; ?>
  </div>
</div>

<div class="card-grid">
<?php foreach ($templates as $tmpl):
  $items = $pdo->prepare("SELECT c.* FROM Temp_Items ti JOIN Component c ON ti.comp_id=c.comp_id WHERE ti.temp_id=? ORDER BY c.type");
  $items->execute([$tmpl['temp_id']]);
  $comps = $items->fetchAll();
?>
<div class="card template-card" data-tier="<?= $tmpl['type'] ?>">
  <span class="tier-badge tier-<?= str_replace(' ','-',$tmpl['type']) ?>"><?= $tmpl['type'] ?></span>
  <div class="comp-model" style="font-size:1.1rem"><?= $tmpl['type'] ?> Build</div>
  <div class="comp-brand mb-2">Published by <?= htmlspecialchars($tmpl['admin_name']) ?></div>
  <div class="comp-price">$<?= number_format($tmpl['total_price'],2) ?></div>
  <div class="comp-specs" style="margin:0.75rem 0;max-height:160px;overflow:auto">
    <?php foreach ($comps as $c): ?>
      <div style="display:flex;justify-content:space-between;padding:2px 0;border-bottom:1px solid var(--border)">
        <span class="text-muted"><?= $c['type'] ?></span>
        <span><?= htmlspecialchars($c['brand'].' '.$c['model']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
  <?php if (!isAdmin()): ?>
  <form method="POST" action="<?= BASE_PATH ?>/builder.php">
    <?php foreach ($comps as $c):
      $nameMap = ['CPU'=>'cpu_id','GPU'=>'gpu_id','Motherboard'=>'mboard_id','RAM'=>'ram_id','Storage'=>'storage_id','PSU'=>'psu_id','Casing'=>'casing_id','Cooler'=>'cooler_id','Monitor'=>'monitor_id','Keyboard'=>'keyboard_id','Mouse'=>'mouse_id'];
      if (isset($nameMap[$c['type']])): ?>
        <input type="hidden" name="<?= $nameMap[$c['type']] ?>" value="<?= $c['comp_id'] ?>">
      <?php endif;
    endforeach; ?>
    <input type="hidden" name="build_name" value="<?= htmlspecialchars($tmpl['type'].' Build') ?>">
    <input type="hidden" name="save_build" value="1">
    <button type="submit" class="btn btn-primary w-full mt-1"><i class="fa fa-floppy-disk"></i> Use This Template</button>
  </form>
  <?php endif; ?>
</div>
<?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

