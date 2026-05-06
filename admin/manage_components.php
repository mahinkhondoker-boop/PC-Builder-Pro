<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();
$uid = currentUserId();

$types = ['CPU','GPU','Motherboard','RAM','PSU','Casing','Cooler','Monitor','Mouse','Keyboard','Storage'];
$msg = '';

//  DELETE 

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare("INSERT INTO modify_component (comp_id,user_id,action) VALUES (?,?,'Delete') ON DUPLICATE KEY UPDATE action='Delete', modified_at=CURRENT_TIMESTAMP")->execute([(int)$_GET['delete'],$uid]);
    $pdo->prepare("DELETE FROM Component WHERE comp_id=?")->execute([(int)$_GET['delete']]);
    redirect('/admin/manage_components.php?msg=deleted');
}

//  ADD / EDIT 

$editComp = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $s = $pdo->prepare("SELECT * FROM Component WHERE comp_id=?");
    $s->execute([(int)$_GET['edit']]);
    $editComp = $s->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_comp'])) {
    $f = $_POST;
    $wattage     = $f['wattage']     !== '' ? (int)$f['wattage']     : null;
    $perf_score  = $f['perf_score']  !== '' ? (int)$f['perf_score']  : 0;
    $ram_speed   = $f['ram_speed']   !== '' ? (int)$f['ram_speed']   : null;
    $release     = $f['release_date'] !== '' ? $f['release_date'] : null;
    $socket_type = $f['socket_type'] !== '' ? $f['socket_type'] : null;
    $ram_type    = $f['ram_type']    !== '' ? $f['ram_type']    : null;
    $capacity    = $f['capacity']    !== '' ? $f['capacity']    : null;
    $form_factor = $f['form_factor'] !== '' ? $f['form_factor'] : null;

    if (!empty($f['comp_id'])) {
        // Update
        $pdo->prepare("UPDATE Component SET type=?,brand=?,model=?,price=?,release_date=?,wattage=?,perf_score=?,socket_type=?,ram_type=?,ram_speed=?,capacity=?,form_factor=? WHERE comp_id=?")
            ->execute([$f['type'],$f['brand'],$f['model'],(float)$f['price'],$release,$wattage,$perf_score,$socket_type,$ram_type,$ram_speed,$capacity,$form_factor,(int)$f['comp_id']]);
        $pdo->prepare("INSERT INTO modify_component (comp_id,user_id,action) VALUES (?,?,'Edit') ON DUPLICATE KEY UPDATE action='Edit', modified_at=CURRENT_TIMESTAMP")->execute([(int)$f['comp_id'],$uid]);
        $msg = 'updated';
    } else {
        // Insert
        $pdo->prepare("INSERT INTO Component (type,brand,model,price,release_date,wattage,perf_score,socket_type,ram_type,ram_speed,capacity,form_factor) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$f['type'],$f['brand'],$f['model'],(float)$f['price'],$release,$wattage,$perf_score,$socket_type,$ram_type,$ram_speed,$capacity,$form_factor]);
        $newId = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO modify_component (comp_id,user_id,action) VALUES (?,?,'Add') ON DUPLICATE KEY UPDATE action='Add', modified_at=CURRENT_TIMESTAMP")->execute([$newId,$uid]);
        $msg = 'added';
    }
    redirect('/admin/manage_components.php?msg='.$msg);
}

// LIST 

$typeFilter = $_GET['type'] ?? '';
$search     = trim($_GET['q'] ?? '');
$sql = "SELECT * FROM Component WHERE 1=1";
$params = [];
if ($typeFilter) { $sql .= " AND type=?"; $params[] = $typeFilter; }
if ($search)     { $sql .= " AND (model LIKE ? OR brand LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY type, brand";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$components = $stmt->fetchAll();

$pageTitle = 'Manage Components - PC Builder Pro';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-banner"><i class="fa fa-shield-halved"></i> Admin - Component Management</div>
<div class="page-header">
  <div class="flex justify-between items-center" style="flex-wrap:wrap;gap:1rem">
    <h1><i class="fa fa-database"></i> Manage Components</h1>
    <button class="btn btn-primary" data-modal-open="modal-add"><i class="fa fa-plus"></i> Add Component</button>
  </div>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><i class="fa fa-check"></i> Component <?= htmlspecialchars($_GET['msg']) ?> successfully.</div>
<?php endif; ?>

<!-- Filter -->
<form method="GET" class="filter-bar">
  <div class="form-group"><label class="form-label">Search</label><input type="text" name="q" class="form-control" placeholder="Brand or model" value="<?= htmlspecialchars($search) ?>"></div>
  <div class="form-group"><label class="form-label">Type</label>
    <select name="type" class="form-control auto-submit">
      <option value="">All Types</option>
      <?php foreach ($types as $t): ?><option value="<?= $t ?>" <?= $typeFilter===$t?'selected':'' ?>><?= $t ?></option><?php endforeach; ?>
    </select>
  </div>
  <button type="submit" class="btn btn-primary"><i class="fa fa-magnifying-glass"></i> Filter</button>
  <a href="<?= BASE_PATH ?>/admin/manage_components.php" class="btn btn-secondary">Reset</a>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>ID</th><th>Type</th><th>Brand</th><th>Model</th><th>Price</th><th>Wattage</th><th>Rating</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($components as $c): ?>
      <tr>
        <td class="text-muted">#<?= $c['comp_id'] ?></td>
        <td><span class="type-badge" style="position:static;display:inline-block"><?= $c['type'] ?></span></td>
        <td><?= htmlspecialchars($c['brand']) ?></td>
        <td><?= htmlspecialchars($c['model']) ?></td>
        <td>$<?= number_format($c['price'],2) ?></td>
        <td><?= $c['wattage'] ?? '-' ?></td>
        <td>⭐ <?= number_format($c['avg_rating'],1) ?></td>
        <td>
          <div class="flex gap-1">
            <a href="<?= BASE_PATH ?>/admin/manage_components.php?edit=<?= $c['comp_id'] ?>" class="btn btn-secondary btn-sm"><i class="fa fa-pen"></i></a>
            <a href="<?= BASE_PATH ?>/admin/manage_components.php?delete=<?= $c['comp_id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Add/Edit Modal -->
<div class="modal-overlay" id="modal-add">
  <div class="modal" style="max-width:680px">
    <div class="modal-header">
      <h3><?= $editComp ? 'Edit Component' : 'Add New Component' ?></h3>
      <button class="btn btn-secondary btn-sm" data-modal-close="modal-add"><i class="fa fa-xmark"></i></button>
    </div>
    <form method="POST">
      <?php if ($editComp): ?><input type="hidden" name="comp_id" value="<?= $editComp['comp_id'] ?>"><?php endif; ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Type *</label>
          <select name="type" class="form-control" required>
            <?php foreach ($types as $t): ?><option value="<?= $t ?>" <?= ($editComp['type']??'')===$t?'selected':'' ?>><?= $t ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Brand *</label>
          <input type="text" name="brand" class="form-control" placeholder="Intel, AMD…" value="<?= htmlspecialchars($editComp['brand']??'') ?>" required>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Model *</label>
        <input type="text" name="model" class="form-control" placeholder="Core i9-13900K" value="<?= htmlspecialchars($editComp['model']??'') ?>" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Price ($) *</label>
          <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= $editComp['price']??'' ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Release Date</label>
          <input type="date" name="release_date" class="form-control" value="<?= $editComp['release_date']??'' ?>">
        </div>
      </div>
      <div class="form-row-3">
        <div class="form-group"><label class="form-label">Wattage (W)</label><input type="number" name="wattage" class="form-control" placeholder="null if N/A" value="<?= $editComp['wattage']??'' ?>"></div>
        <div class="form-group"><label class="form-label">Perf. Score</label><input type="number" name="perf_score" class="form-control" min="0" max="100" value="<?= $editComp['perf_score']??0 ?>"></div>
        <div class="form-group"><label class="form-label">Socket</label><input type="text" name="socket_type" class="form-control" placeholder="LGA1700, AM5…" value="<?= htmlspecialchars($editComp['socket_type']??'') ?>"></div>
      </div>
      <div class="form-row-3">
        <div class="form-group"><label class="form-label">RAM Type</label><input type="text" name="ram_type" class="form-control" placeholder="DDR4/DDR5" value="<?= htmlspecialchars($editComp['ram_type']??'') ?>"></div>
        <div class="form-group"><label class="form-label">RAM Speed (MHz)</label><input type="number" name="ram_speed" class="form-control" value="<?= $editComp['ram_speed']??'' ?>"></div>
        <div class="form-group"><label class="form-label">Capacity</label><input type="text" name="capacity" class="form-control" placeholder="16GB, 1TB…" value="<?= htmlspecialchars($editComp['capacity']??'') ?>"></div>
      </div>
      <div class="form-group"><label class="form-label">Form Factor</label><input type="text" name="form_factor" class="form-control" placeholder="ATX, mATX, ITX" value="<?= htmlspecialchars($editComp['form_factor']??'') ?>"></div>
      <div class="flex gap-1 mt-2">
        <button type="submit" name="save_comp" class="btn btn-primary"><i class="fa fa-floppy-disk"></i> <?= $editComp ? 'Update' : 'Add' ?> Component</button>
        <button type="button" class="btn btn-secondary" data-modal-close="modal-add">Cancel</button>
      </div>
    </form>
  </div>
</div>

<?php if ($editComp): ?>
<script>document.addEventListener('DOMContentLoaded',()=>openModal('modal-add'));</script>
<?php endif; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

