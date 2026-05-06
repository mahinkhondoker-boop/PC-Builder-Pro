<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
if (isAdmin()) { redirect('/admin/admin_dashboard.php'); }
$uid = currentUserId();

// Load existing build for editing
$loadBuildId = (int)($_GET['load'] ?? 0);
$existingBuild = null;
if ($loadBuildId) {
    $stmt = $pdo->prepare("SELECT * FROM PC_Builds WHERE build_id=? AND user_id=?");
    $stmt->execute([$loadBuildId, $uid]);
    $existingBuild = $stmt->fetch();
}

// Pre-select a component passed from components.php
$preAddComp = (int)($_GET['add_comp'] ?? 0);
$preAddType = $_GET['add_type'] ?? '';

// Fetch all components grouped by type
$types = ['CPU','GPU','Motherboard','RAM','Storage','PSU','Casing','Cooler','Monitor','Keyboard','Mouse'];
$compsByType = [];
foreach ($types as $t) {
    $st = $pdo->prepare("SELECT comp_id, brand, model, price, wattage, perf_score FROM Component WHERE type=? ORDER BY price ASC");
    $st->execute([$t]);
    $compsByType[$t] = $st->fetchAll();
}

// Save Build
$saveMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_build'])) {
    $buildName = trim($_POST['build_name'] ?? 'My Build');
    $fields = ['cpu_id','gpu_id','mboard_id','ram_id','storage_id','psu_id','casing_id','cooler_id','monitor_id','keyboard_id','mouse_id'];
    $vals = [];
    foreach ($fields as $f) $vals[$f] = !empty($_POST[$f]) ? (int)$_POST[$f] : null;

    if ($loadBuildId && $existingBuild) {
        // Update existing
        $pdo->prepare("UPDATE PC_Builds SET build_name=?,cpu_id=?,gpu_id=?,mboard_id=?,ram_id=?,storage_id=?,psu_id=?,casing_id=?,cooler_id=?,monitor_id=?,keyboard_id=?,mouse_id=? WHERE build_id=? AND user_id=?")
            ->execute([$buildName, $vals['cpu_id'],$vals['gpu_id'],$vals['mboard_id'],$vals['ram_id'],$vals['storage_id'],$vals['psu_id'],$vals['casing_id'],$vals['cooler_id'],$vals['monitor_id'],$vals['keyboard_id'],$vals['mouse_id'],$loadBuildId,$uid]);
        $buildId = $loadBuildId;
        $saveMsg = 'updated';
    } else {
        $token = generateShareToken();
        $pdo->prepare("INSERT INTO PC_Builds (user_id,build_name,cpu_id,gpu_id,mboard_id,ram_id,storage_id,psu_id,casing_id,cooler_id,monitor_id,keyboard_id,mouse_id,share_token) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$uid,$buildName,$vals['cpu_id'],$vals['gpu_id'],$vals['mboard_id'],$vals['ram_id'],$vals['storage_id'],$vals['psu_id'],$vals['casing_id'],$vals['cooler_id'],$vals['monitor_id'],$vals['keyboard_id'],$vals['mouse_id'],$token]);
        $buildId = $pdo->lastInsertId();
        $saveMsg = 'saved';
    }
    // Recalculate bottleneck
    if ($vals['cpu_id'] && $vals['gpu_id']) {
        $cpu = getComponent($pdo,$vals['cpu_id']);
        $gpu = getComponent($pdo,$vals['gpu_id']);
        $bn  = calculateBottleneck($cpu['perf_score'],$gpu['perf_score']);
        $pdo->prepare("INSERT INTO Bottleneck (build_id,cpu_id,gpu_id,bottleneck_pct,bottleneck_side) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE cpu_id=VALUES(cpu_id),gpu_id=VALUES(gpu_id),bottleneck_pct=VALUES(bottleneck_pct),bottleneck_side=VALUES(bottleneck_side)")
            ->execute([$buildId,$vals['cpu_id'],$vals['gpu_id'],$bn['pct'],$bn['side']]);
    }
    // Compatibility
    if ($vals['mboard_id']) {
        $mb = getComponent($pdo,$vals['mboard_id']);
        foreach (['cpu_id','ram_id'] as $cf) {
            if ($vals[$cf]) {
                $comp = getComponent($pdo,$vals[$cf]);
                $r = checkComponentCompatibility($comp,$mb);
                $pdo->prepare("INSERT INTO Compatibility (build_id,comp_id,mboard_id,is_compatible) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE is_compatible=VALUES(is_compatible)")
                    ->execute([$buildId,$vals[$cf],$vals['mboard_id'],$r['compatible']?1:0]);
            }
        }
    }
    
    // Sync add_components table
    $validCompIds = array_filter(array_values($vals));
    if (empty($validCompIds)) {
        $pdo->prepare("DELETE FROM add_components WHERE build_id=?")->execute([$buildId]);
    } else {
        $qmarks = str_repeat('?,', count($validCompIds) - 1) . '?';
        $params = array_merge([$buildId], $validCompIds);
        $pdo->prepare("DELETE FROM add_components WHERE build_id=? AND comp_id NOT IN ($qmarks)")->execute($params);
        
        $stmtAdd = $pdo->prepare("INSERT IGNORE INTO add_components (user_id, comp_id, build_id) VALUES (?, ?, ?)");
        foreach ($validCompIds as $cid) {
            $stmtAdd->execute([$uid, $cid, $buildId]);
        }
    }
    redirect("/build_detail.php?id=$buildId&msg=$saveMsg");
}

$typeIcons = ['CPU'=>'fa-microchip','GPU'=>'fa-display','Motherboard'=>'fa-server','RAM'=>'fa-memory','Storage'=>'fa-hard-drive','PSU'=>'fa-plug','Casing'=>'fa-box','Cooler'=>'fa-fan','Monitor'=>'fa-desktop','Keyboard'=>'fa-keyboard','Mouse'=>'fa-computer-mouse'];

$pageTitle = ($existingBuild ? 'Edit Build' : 'Build PC') . ' - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <h1><i class="fa fa-screwdriver-wrench"></i> <?= $existingBuild ? 'Edit Build' : 'Build Your PC' ?></h1>
  <p>Select components, check compatibility & bottleneck, then save your build.</p>
</div>

<form method="POST" id="builder-form">
<div style="display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start">

  <div>
    <div class="card mb-2">
      <div class="form-group">
        <label class="form-label"><i class="fa fa-tag"></i> Build Name</label>
        <input type="text" name="build_name" class="form-control" placeholder="" value="<?= htmlspecialchars($existingBuild['build_name'] ?? '') ?>" required>
      </div>
    </div>

    <div class="build-grid">
      <?php foreach ($types as $type):
        $icon = $typeIcons[$type] ?? 'fa-puzzle-piece';
        $nameMap = ['CPU'=>'cpu_id','GPU'=>'gpu_id','Motherboard'=>'mboard_id','RAM'=>'ram_id','Storage'=>'storage_id','PSU'=>'psu_id','Casing'=>'casing_id','Cooler'=>'cooler_id','Monitor'=>'monitor_id','Keyboard'=>'keyboard_id','Mouse'=>'mouse_id'];
        $fname = $nameMap[$type];
        $selectedId = $existingBuild[$fname] ?? ($preAddType===$type ? $preAddComp : 0);
      ?>
      <div class="build-slot <?= $selectedId?'filled':'' ?>" id="slot-<?= strtolower($type) ?>">
        <div class="slot-icon"><i class="fa <?= $icon ?>"></i></div>
        <div class="slot-info">
          <div class="slot-label"><?= $type ?></div>
          <select name="<?= $fname ?>" id="sel-<?= $fname ?>" class="form-control comp-slot-select" style="margin-top:4px" data-type="<?= $type ?>">
            <option value="" data-price="0" data-watt="0">- Select <?= $type ?> -</option>
            <?php foreach ($compsByType[$type] as $comp): ?>
              <option value="<?= $comp['comp_id'] ?>"
                data-price="<?= $comp['price'] ?>"
                data-watt="<?= $comp['wattage'] ?? 0 ?>"
                data-perf="<?= $comp['perf_score'] ?? 0 ?>"
                <?= $comp['comp_id']==$selectedId?'selected':'' ?>>
                <?= htmlspecialchars($comp['brand'].' '.$comp['model']) ?> - $<?= number_format($comp['price'],2) ?><?= $comp['wattage']?' ('.$comp['wattage'].'W)':'' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Summary Panel -->
  <div>
    <div class="build-summary mb-2">
      <h2 class="card-title mb-2"><i class="fa fa-receipt"></i> Build Summary</h2>
      <div class="form-group">
        <label class="form-label"><i class="fa fa-wallet"></i> Budget Limit ($)</label>
        <input type="number" id="budget-limit" class="form-control" placeholder="e.g. 1500" min="0">
      </div>
      <div id="budget-alert" class="alert alert-warning" style="display:none"></div>
      <div class="summary-row"><span class="text-muted">Total Cost</span><span id="build-total" class="summary-total">$0.00</span></div>
      <div class="summary-row"><span class="text-muted">Est. Power</span><span id="build-power" class="text-accent">0 W</span></div>
    </div>

    <div class="card mb-2">
      <h3 class="card-title mb-2"><i class="fa fa-check-circle"></i> Compatibility</h3>
      <button type="button" id="btn-check-compat" class="btn btn-secondary btn-sm w-full mb-1"><i class="fa fa-shield-halved"></i> Check Compatibility</button>
      <div id="compat-result"></div>
    </div>

    <div class="card mb-2">
      <h3 class="card-title mb-2"><i class="fa fa-gauge-high"></i> Bottleneck</h3>
      <button type="button" id="btn-check-bottleneck" class="btn btn-secondary btn-sm w-full mb-1"><i class="fa fa-chart-bar"></i> Check Bottleneck</button>
      <div id="bottleneck-result"></div>
    </div>

    <button type="submit" name="save_build" class="btn btn-primary w-full"><i class="fa fa-floppy-disk"></i> Save Build</button>
    <a href="<?= BASE_PATH ?>/my_builds.php" class="btn btn-secondary w-full mt-1">Cancel</a>
  </div>
</div>
</form>

<script>

document.querySelectorAll('.comp-slot-select').forEach(sel => {
  sel.addEventListener('change', () => {
    const slot = sel.closest('.build-slot');
    if (sel.value) slot.classList.add('filled'); else slot.classList.remove('filled');
  });
});
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

