<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$uid = currentUserId();
$id  = (int)($_GET['id'] ?? 0);
if (!$id) { redirect('/my_builds.php'); }

$stmt = $pdo->prepare("SELECT b.*, v.total_cost, v.estimated_power FROM PC_Builds b JOIN v_builds_full v ON b.build_id=v.build_id WHERE b.build_id=? AND b.user_id=?");
$stmt->execute([$id, $uid]);
$build = $stmt->fetch();
if (!$build) { redirect('/my_builds.php'); }

logHistory($pdo, $uid, 'build', $id);

// Fetch component details
$slots = [
    'CPU'         => ['cpu_id',      'fa-microchip'],
    'GPU'         => ['gpu_id',      'fa-display'],
    'Motherboard' => ['mboard_id',   'fa-server'],
    'RAM'         => ['ram_id',      'fa-memory'],
    'Storage'     => ['storage_id',  'fa-hard-drive'],
    'PSU'         => ['psu_id',      'fa-plug'],
    'Casing'      => ['casing_id',   'fa-box'],
    'Cooler'      => ['cooler_id',   'fa-fan'],
    'Monitor'     => ['monitor_id',  'fa-desktop'],
    'Keyboard'    => ['keyboard_id', 'fa-keyboard'],
    'Mouse'       => ['mouse_id',    'fa-computer-mouse'],
];
$comps = [];
foreach ($slots as $label => [$field, $icon]) {
    if ($build[$field]) {
        $c = getComponent($pdo, $build[$field]);
        $comps[$label] = array_merge($c, ['icon' => $icon]);
    } else {
        $comps[$label] = null;
    }
}

// Bottleneck
$bn = $pdo->prepare("SELECT * FROM Bottleneck WHERE build_id=?");
$bn->execute([$id]);
$bottleneck = $bn->fetch();

// Compatibility
$compat = $pdo->prepare("SELECT c.*, comp.model AS comp_name, comp.type AS comp_type FROM Compatibility c JOIN Component comp ON c.comp_id=comp.comp_id WHERE c.build_id=?");
$compat->execute([$id]);
$compatResults = $compat->fetchAll();

// Share link
$shareUrl = BASE_URL . '/api/share_build.php?token=' . $build['share_token'];

$pageTitle = htmlspecialchars($build['build_name']).' - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div style="margin-bottom:1rem"><a href="<?= BASE_PATH ?>/my_builds.php" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> My Builds</a></div>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success"><i class="fa fa-check"></i> Build <?= $_GET['msg']==='saved'?'saved':'updated' ?> successfully!</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start">
  <div>
    <div class="card mb-2">
      <div class="flex justify-between items-center">
        <h1 style="font-size:1.5rem;font-weight:800"><?= htmlspecialchars($build['build_name']) ?></h1>
        <span class="text-muted" style="font-size:0.8rem"><?= date('M j, Y', strtotime($build['created_at'])) ?></span>
      </div>
    </div>

    <div class="card-grid">
      <?php foreach ($comps as $label => $c): ?>
      <div class="build-slot <?= $c?'filled':'' ?>">
        <div class="slot-icon"><i class="fa <?= $slots[$label][1] ?>"></i></div>
        <div class="slot-info">
          <div class="slot-label"><?= $label ?></div>
          <?php if ($c): ?>
            <div class="slot-value"><?= htmlspecialchars($c['brand'].' '.$c['model']) ?></div>
            <div class="slot-price">$<?= number_format($c['price'],2) ?><?= $c['wattage']?' · '.$c['wattage'].'W':'' ?></div>
          <?php else: ?>
            <div class="slot-value text-muted">Not selected</div>
          <?php endif; ?>
        </div>
        <?php if ($c): ?><a href="<?= BASE_PATH ?>/component_detail.php?id=<?= $c['comp_id'] ?>" class="btn btn-secondary btn-sm">View</a><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div>
    <div class="build-summary mb-2">
      <h2 class="card-title mb-2"><i class="fa fa-receipt"></i> Summary</h2>
      <div class="summary-row"><span class="text-muted">Total Cost</span><span class="summary-total">$<?= number_format($build['total_cost'],2) ?></span></div>
      <div class="summary-row"><span class="text-muted">Est. Power</span><span class="text-accent"><?= $build['estimated_power'] ?> W</span></div>
    </div>

    <?php if ($bottleneck): $bnCls = $bottleneck['bottleneck_pct']>30?'bottleneck-high':($bottleneck['bottleneck_pct']>15?'bottleneck-mid':'bottleneck-low'); ?>
    <div class="card mb-2">
      <h3 class="card-title mb-1"><i class="fa fa-gauge-high"></i> Bottleneck</h3>
      <div class="bottleneck-box <?= $bnCls ?>">
        <strong><?= $bottleneck['bottleneck_side'] ?> Bottleneck: <?= $bottleneck['bottleneck_pct'] ?>%</strong>
        <?php if ($bottleneck['bottleneck_pct'] > 30): ?><br><small>Consider upgrading the <?= $bottleneck['bottleneck_side'] ?>.</small><?php endif; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($compatResults)): ?>
    <div class="card mb-2">
      <h3 class="card-title mb-1"><i class="fa fa-shield-halved"></i> Compatibility</h3>
      <?php
        
        $mbComp = $build['mboard_id'] ? getComponent($pdo, $build['mboard_id']) : null;
        foreach ($compatResults as $r):
          $reason = '';
          if ($mbComp) {
            $theComp = getComponent($pdo, $r['comp_id']);
            if ($theComp) {
              $check = checkComponentCompatibility($theComp, $mbComp);
              $reason = $check['message'];
            }
          }
      ?>
        <div class="compat-box <?= $r['is_compatible']?'compat-ok':'compat-fail' ?>" style="margin-bottom:0.4rem">
          <?= $reason ?: ($r['is_compatible']?'✅':'❌') . ' ' . htmlspecialchars($r['comp_name']) ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="card mb-2">
      <h3 class="card-title mb-1"><i class="fa fa-share-nodes"></i> Share Build</h3>
      <input type="text" id="share-link-url" class="form-control mb-1" value="<?= htmlspecialchars($shareUrl) ?>" readonly>
      <button id="copy-share-link" class="btn btn-secondary btn-sm w-full"><i class="fa fa-copy"></i> Copy Link</button>
    </div>

    <div class="flex gap-1">
      <a href="<?= BASE_PATH ?>/builder.php?load=<?= $id ?>" class="btn btn-primary" style="flex:1"><i class="fa fa-pen"></i> Edit</a>
      <a href="<?= BASE_PATH ?>/my_builds.php?delete=<?= $id ?>" class="btn btn-danger confirm-delete" style="flex:1"><i class="fa fa-trash"></i> Delete</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

