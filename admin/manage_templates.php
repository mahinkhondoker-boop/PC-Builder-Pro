<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAdmin();
$uid = currentUserId();
$types_comp = ['CPU','GPU','Motherboard','RAM','Storage','PSU','Casing','Cooler','Monitor','Keyboard','Mouse'];

// DELETE

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare("DELETE FROM Template WHERE temp_id=?")->execute([(int)$_GET['delete']]);
    redirect('/admin/manage_templates.php?msg=deleted');
}

// SAVE

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_template'])) {
    $ttype = $_POST['ttype'];
    $compIds = array_filter(array_map('intval', $_POST['comp_ids'] ?? []));
    if (!empty($compIds)) {
        $pdo->prepare("INSERT INTO Template (type,total_price,user_id) VALUES (?,0,?)")->execute([$ttype,$uid]);
        $tid = $pdo->lastInsertId();
        $totalPrice = 0;
        foreach ($compIds as $cid) {
            $pdo->prepare("INSERT INTO Temp_Items (temp_id,comp_id) VALUES (?,?) ON DUPLICATE KEY UPDATE temp_id=temp_id")->execute([$tid,$cid]);
            $p = $pdo->prepare("SELECT price FROM Component WHERE comp_id=?"); $p->execute([$cid]);
            $totalPrice += (float)($p->fetchColumn() ?: 0);
        }
        $pdo->prepare("UPDATE Template SET total_price=? WHERE temp_id=?")->execute([$totalPrice,$tid]);
        redirect('/admin/manage_templates.php?msg=created');
    }
}

$templates = $pdo->query("SELECT * FROM Template ORDER BY type ASC")->fetchAll();
$compsByType = [];
foreach ($types_comp as $t) {
    $s=$pdo->prepare("SELECT comp_id,brand,model,price FROM Component WHERE type=? ORDER BY price ASC");
    $s->execute([$t]);
    $compsByType[$t] = $s->fetchAll();
}

$pageTitle = 'Manage Templates - PC Builder Pro';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-banner"><i class="fa fa-shield-halved"></i> Admin - Template Management</div>
<div class="page-header">
  <div class="flex justify-between items-center">
    <h1><i class="fa fa-layer-group"></i> Manage Templates</h1>
    <button class="btn btn-primary" data-modal-open="modal-create"><i class="fa fa-plus"></i> Create Template</button>
  </div>
</div>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-<?= $_GET['msg']==='deleted'?'danger':'success' ?>"><i class="fa fa-check"></i> Template <?= htmlspecialchars($_GET['msg']) ?>.</div>
<?php endif; ?>

<div class="card-grid">
<?php foreach ($templates as $tmpl):
  $items = $pdo->prepare("SELECT c.type,c.brand,c.model,c.price FROM Temp_Items ti JOIN Component c ON ti.comp_id=c.comp_id WHERE ti.temp_id=? ORDER BY c.type");
  $items->execute([$tmpl['temp_id']]);
  $comps = $items->fetchAll();
?>
<div class="card template-card" data-tier="<?= $tmpl['type'] ?>">
  <div class="flex justify-between items-center mb-2">
    <span class="tier-badge tier-<?= str_replace(' ','-',$tmpl['type']) ?>"><?= $tmpl['type'] ?></span>
    <a href="<?= BASE_PATH ?>/admin/manage_templates.php?delete=<?= $tmpl['temp_id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
  </div>
  <div class="comp-price">$<?= number_format($tmpl['total_price'],2) ?></div>
  <div class="comp-specs" style="margin-top:0.75rem">
    <?php foreach ($comps as $c): ?>
      <div style="display:flex;justify-content:space-between;font-size:0.8rem;padding:2px 0;border-bottom:1px solid var(--border)">
        <span class="text-muted"><?= $c['type'] ?></span>
        <span><?= htmlspecialchars($c['brand'].' '.$c['model']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endforeach; ?>
</div>

<!-- Create Template Modal -->
<div class="modal-overlay" id="modal-create">
  <div class="modal" style="max-width:680px;max-height:90vh;overflow-y:auto">
    <div class="modal-header">
      <h3>Create New Template</h3>
      <button class="btn btn-secondary btn-sm" data-modal-close="modal-create"><i class="fa fa-xmark"></i></button>
    </div>
    <form method="POST">
      <div class="form-group">
        <label class="form-label">Template Type *</label>
        <select name="ttype" class="form-control" required>
          <option value="High-end">High-end</option>
          <option value="Mid-end">Mid-end</option>
          <option value="Low-end">Low-end</option>
        </select>
      </div>
      <p class="text-muted mb-2" style="font-size:0.8rem">Select one component per type:</p>
      <?php foreach ($types_comp as $t): ?>
      <div class="form-group">
        <label class="form-label"><?= $t ?></label>
        <select name="comp_ids[]" class="form-control">
          <option value="">- Skip -</option>
          <?php foreach ($compsByType[$t] as $c): ?>
            <option value="<?= $c['comp_id'] ?>"><?= htmlspecialchars($c['brand'].' '.$c['model']) ?> - $<?= number_format($c['price'],2) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endforeach; ?>
      <div class="flex gap-1 mt-2">
        <button type="submit" name="save_template" class="btn btn-primary"><i class="fa fa-floppy-disk"></i> Create Template</button>
        <button type="button" class="btn btn-secondary" data-modal-close="modal-create">Cancel</button>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>

