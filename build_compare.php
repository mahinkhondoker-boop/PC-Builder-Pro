<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
if (isAdmin()) { redirect('/admin/admin_dashboard.php'); }
$uid = currentUserId();

$stmt = $pdo->prepare("SELECT b.build_id, b.build_name, v.total_cost, v.estimated_power FROM PC_Builds b JOIN v_builds_full v ON b.build_id=v.build_id WHERE b.user_id=? ORDER BY b.created_at DESC");
$stmt->execute([$uid]);
$allBuilds = $stmt->fetchAll();

$b1Id = (int)($_GET['b1'] ?? 0);
$b2Id = (int)($_GET['b2'] ?? 0);
$build1 = $build2 = null;
$slots = ['CPU'=>'cpu_id','GPU'=>'gpu_id','Motherboard'=>'mboard_id','RAM'=>'ram_id','Storage'=>'storage_id','PSU'=>'psu_id','Casing'=>'casing_id','Cooler'=>'cooler_id','Monitor'=>'monitor_id','Keyboard'=>'keyboard_id','Mouse'=>'mouse_id'];

function fetchBuildFull(PDO $pdo, int $id, int $uid): ?array {
    $s = $pdo->prepare("SELECT b.*, v.total_cost, v.estimated_power FROM PC_Builds b JOIN v_builds_full v ON b.build_id=v.build_id WHERE b.build_id=? AND b.user_id=?");
    $s->execute([$id,$uid]);
    return $s->fetch()?:null;
}
function getCompName(PDO $pdo, ?int $cid): string {
    if (!$cid) return '-';
    $s=$pdo->prepare("SELECT brand,model,price FROM Component WHERE comp_id=?");
    $s->execute([$cid]);
    $r=$s->fetch();
    return $r ? htmlspecialchars($r['brand'].' '.$r['model']).' ($'.number_format($r['price'],2).')' : '-';
}

if ($b1Id) $build1 = fetchBuildFull($pdo,$b1Id,$uid);
if ($b2Id) $build2 = fetchBuildFull($pdo,$b2Id,$uid);

$pageTitle = 'Compare Builds - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <h1><i class="fa fa-code-compare"></i> Compare Builds</h1>
  <p>Select two of your saved builds to compare side-by-side.</p>
</div>

<div class="card mb-3">
  <form method="GET" class="flex gap-2 items-center flex-wrap">
    <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0">
      <label class="form-label">Build A</label>
      <select name="b1" class="form-control auto-submit">
        <option value="">Select Build…</option>
        <?php foreach ($allBuilds as $bx): ?>
          <option value="<?= $bx['build_id'] ?>" <?= $b1Id==$bx['build_id']?'selected':'' ?>><?= htmlspecialchars($bx['build_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group" style="flex:1;min-width:200px;margin-bottom:0">
      <label class="form-label">Build B</label>
      <select name="b2" class="form-control auto-submit">
        <option value="">Select Build…</option>
        <?php foreach ($allBuilds as $bx): ?>
          <option value="<?= $bx['build_id'] ?>" <?= $b2Id==$bx['build_id']?'selected':'' ?>><?= htmlspecialchars($bx['build_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary" style="margin-top:1.4rem"><i class="fa fa-code-compare"></i> Compare</button>
  </form>
</div>

<?php if ($build1 && $build2): ?>
<div class="card">
  <div class="compare-grid">
    <?php foreach ([$build1,$build2] as $idx=>$b): ?>
    <div class="compare-col">
      <div class="compare-head">
        <div class="tier-badge <?= $idx===0?'tier-High-end':'tier-Mid-end' ?>"><?= $idx===0?'Build A':'Build B' ?></div>
        <h3><?= htmlspecialchars($b['build_name']) ?></h3>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="table-wrap mt-2">
    <table>
      <thead><tr><th>Component</th><th>Build A - <?= htmlspecialchars($build1['build_name']) ?></th><th>Build B - <?= htmlspecialchars($build2['build_name']) ?></th></tr></thead>
      <tbody>
        <?php foreach ($slots as $label => $field): ?>
        <tr>
          <td class="text-muted"><strong><?= $label ?></strong></td>
          <td><?= getCompName($pdo,$build1[$field]) ?></td>
          <td><?= getCompName($pdo,$build2[$field]) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr style="background:rgba(108,99,255,0.06)">
          <td class="text-muted"><strong>Total Cost</strong></td>
          <td class="summary-total">$<?= number_format($build1['total_cost'],2) ?></td>
          <td class="summary-total">$<?= number_format($build2['total_cost'],2) ?></td>
        </tr>
        <tr>
          <td class="text-muted"><strong>Est. Power</strong></td>
          <td class="text-accent"><?= $build1['estimated_power'] ?> W</td>
          <td class="text-accent"><?= $build2['estimated_power'] ?> W</td>
        </tr>
        <tr>
          <td class="text-muted"><strong>Cost Difference</strong></td>
          <td colspan="2" style="text-align:center">
            <?php $diff = abs($build1['total_cost'] - $build2['total_cost']); $cheaper = $build1['total_cost'] < $build2['total_cost'] ? 'A' : 'B'; ?>
            Build <strong><?= $cheaper ?></strong> is cheaper by <strong>$<?= number_format($diff,2) ?></strong>
          </td>
        </tr>
        <tr>
          <td class="text-muted"><strong>Power Difference</strong></td>
          <td colspan="2" style="text-align:center">
            <?php $pdiff = abs($build1['estimated_power'] - $build2['estimated_power']); $lower = $build1['estimated_power'] < $build2['estimated_power'] ? 'A' : 'B'; ?>
            Build <strong><?= $lower ?></strong> uses <?= $pdiff ?> W less power
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
<?php elseif ($b1Id || $b2Id): ?>
  <div class="alert alert-warning"><i class="fa fa-triangle-exclamation"></i> Please select two different builds to compare.</div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
