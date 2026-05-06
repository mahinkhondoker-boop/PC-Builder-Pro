<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
requireLogin();
if (isAdmin()) { redirect('/admin/admin_dashboard.php'); }
$uid = currentUserId();

$history = $pdo->prepare("SELECT * FROM Search_History WHERE user_id=? ORDER BY viewed_at DESC LIMIT 50");
$history->execute([$uid]);
$items = $history->fetchAll();

function resolveHistoryItem(PDO $pdo, string $type, int $entityId): array {
    $bp = BASE_PATH;
    switch ($type) {
        case 'component':
            $s=$pdo->prepare("SELECT model AS name, type AS sub, comp_id AS link_id FROM Component WHERE comp_id=?");
            $s->execute([$entityId]);
            $r=$s->fetch();
            return $r ? ['name'=>$r['name'],'sub'=>'Component: '.$r['sub'],'url'=>$bp.'/component_detail.php?id='.$r['link_id'],'icon'=>'fa-puzzle-piece'] : [];
        case 'build':
            $s=$pdo->prepare("SELECT build_name AS name, build_id AS link_id FROM PC_Builds WHERE build_id=?");
            $s->execute([$entityId]);
            $r=$s->fetch();
            return $r ? ['name'=>$r['name'],'sub'=>'PC Build','url'=>$bp.'/build_detail.php?id='.$r['link_id'],'icon'=>'fa-server'] : [];
        case 'template':
            $s=$pdo->prepare("SELECT type AS name, temp_id AS link_id FROM Template WHERE temp_id=?");
            $s->execute([$entityId]);
            $r=$s->fetch();
            return $r ? ['name'=>$r['name'].' Template','sub'=>'Template','url'=>$bp.'/templates.php','icon'=>'fa-layer-group'] : [];
        default: return [];
    }
}

$pageTitle = 'History - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <h1><i class="fa fa-clock-rotate-left"></i> Search History</h1>
  <p>Recently viewed components, builds and templates.</p>
</div>

<?php if (empty($items)): ?>
  <div class="card" style="text-align:center;padding:3rem">
    <i class="fa fa-clock-rotate-left" style="font-size:3rem;color:var(--text-muted)"></i>
    <p class="text-muted mt-2">No history yet. Start exploring components!</p>
  </div>
<?php else: ?>
<div class="card">
  <?php foreach ($items as $item):
    $info = resolveHistoryItem($pdo, $item['entity_type'], $item['entity_id']);
    if (empty($info)) continue;
  ?>
  <div style="display:flex;align-items:center;gap:1rem;padding:0.85rem 0;border-bottom:1px solid var(--border)">
    <div style="font-size:1.3rem;color:var(--accent);width:36px;text-align:center"><i class="fa <?= $info['icon'] ?>"></i></div>
    <div style="flex:1">
      <div style="font-weight:600;font-size:0.9rem"><?= htmlspecialchars($info['name']) ?></div>
      <div class="text-muted" style="font-size:0.75rem"><?= $info['sub'] ?> · <?= date('M j, Y g:i A', strtotime($item['viewed_at'])) ?></div>
    </div>
    <a href="<?= $info['url'] ?>" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-right"></i></a>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
