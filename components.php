<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$uid = currentUserId();

$typeFilter  = $_GET['type']      ?? '';
$brandFilter = $_GET['brand']     ?? '';
$minPrice    = $_GET['min_price'] ?? '';
$maxPrice    = $_GET['max_price'] ?? '';
$sort        = $_GET['sort']      ?? 'price ASC';
$search      = trim($_GET['q']    ?? '');

$allowed_sorts = ['price ASC','price DESC','release_date DESC','avg_rating DESC'];
if (!in_array($sort, $allowed_sorts)) $sort = 'price ASC';

$sql    = "SELECT * FROM Component WHERE 1=1";
$params = [];
if ($typeFilter)  { $sql .= " AND type = ?";        $params[] = $typeFilter; }
if ($brandFilter) { $sql .= " AND brand = ?";       $params[] = $brandFilter; }
if ($minPrice!='') { $sql .= " AND price >= ?";     $params[] = $minPrice; }
if ($maxPrice!='') { $sql .= " AND price <= ?";     $params[] = $maxPrice; }
if ($search)      { $sql .= " AND (model LIKE ? OR brand LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY $sort";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$components = $stmt->fetchAll();

$brands = $pdo->query("SELECT DISTINCT brand FROM Component ORDER BY brand")->fetchAll(PDO::FETCH_COLUMN);
$types  = ['CPU','GPU','Motherboard','RAM','PSU','Casing','Cooler','Monitor','Mouse','Keyboard','Storage'];

// Fetch user's favourites for heart toggle state
$favs = [];
if (!isAdmin()) {
    $fstmt = $pdo->prepare("SELECT comp_id FROM add_to_favourite WHERE user_id=?");
    $fstmt->execute([$uid]);
    $favs = array_column($fstmt->fetchAll(), 'comp_id');
}

// Log search if query present
if ($search && !isAdmin()) {
    // log search in history (first result)
}

$pageTitle = 'Components - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div class="page-header">
  <div class="flex justify-between items-center" style="flex-wrap:wrap;gap:1rem">
    <div>
      <h1><i class="fa fa-puzzle-piece"></i> Components</h1>
      <p><?= count($components) ?> parts found</p>
    </div>
    <?php if (isAdmin()): ?>
      <a href="<?= BASE_PATH ?>/admin/manage_components.php" class="btn btn-primary"><i class="fa fa-plus"></i> Add Component</a>
    <?php endif; ?>
  </div>
</div>

<form method="GET" class="filter-bar">
  <div class="form-group">
    <label class="form-label">Search</label>
    <input type="text" name="q" class="form-control" placeholder="Brand or model…" value="<?= htmlspecialchars($search) ?>">
  </div>
  <div class="form-group">
    <label class="form-label">Type</label>
    <select name="type" class="form-control auto-submit">
      <option value="">All Types</option>
      <?php foreach ($types as $t): ?>
        <option value="<?= $t ?>" <?= $typeFilter===$t?'selected':'' ?>><?= $t ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group">
    <label class="form-label">Brand</label>
    <select name="brand" class="form-control auto-submit">
      <option value="">All Brands</option>
      <?php foreach ($brands as $b): ?>
        <option value="<?= htmlspecialchars($b) ?>" <?= $brandFilter===$b?'selected':'' ?>><?= htmlspecialchars($b) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group">
    <label class="form-label">Min Price ($)</label>
    <input type="number" name="min_price" class="form-control" placeholder="0" value="<?= htmlspecialchars($minPrice) ?>" min="0">
  </div>
  <div class="form-group">
    <label class="form-label">Max Price ($)</label>
    <input type="number" name="max_price" class="form-control" placeholder="9999" value="<?= htmlspecialchars($maxPrice) ?>" min="0">
  </div>
  <div class="form-group">
    <label class="form-label">Sort By</label>
    <select name="sort" class="form-control auto-submit">
      <option value="price ASC"         <?= $sort==='price ASC'?'selected':'' ?>>Price: Low to High</option>
      <option value="price DESC"        <?= $sort==='price DESC'?'selected':'' ?>>Price: High to Low</option>
      <option value="release_date DESC" <?= $sort==='release_date DESC'?'selected':'' ?>>Newest First</option>
      <option value="avg_rating DESC"   <?= $sort==='avg_rating DESC'?'selected':'' ?>>Top Rated</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary"><i class="fa fa-magnifying-glass"></i> Search</button>
  <a href="<?= BASE_PATH ?>/components.php" class="btn btn-secondary">Reset</a>
</form>

<?php if (empty($components)): ?>
  <div class="card" style="text-align:center;padding:3rem"><i class="fa fa-box-open" style="font-size:3rem;color:var(--text-muted)"></i><p class="text-muted mt-2">No components found.</p></div>
<?php else: ?>
<div class="card-grid">
  <?php foreach ($components as $c):
    $isFav = in_array($c['comp_id'], $favs);
    $typeIcons = ['CPU'=>'fa-microchip','GPU'=>'fa-display','Motherboard'=>'fa-server','RAM'=>'fa-memory','PSU'=>'fa-plug','Casing'=>'fa-box','Cooler'=>'fa-fan','Monitor'=>'fa-desktop','Mouse'=>'fa-computer-mouse','Keyboard'=>'fa-keyboard','Storage'=>'fa-hard-drive'];
    $icon = $typeIcons[$c['type']] ?? 'fa-puzzle-piece';
  ?>
  <div class="card comp-card">
    <span class="type-badge"><?= $c['type'] ?></span>
    <div style="font-size:2.5rem;color:var(--accent);margin-bottom:0.5rem"><i class="fa <?= $icon ?>"></i></div>
    <div class="comp-brand"><?= htmlspecialchars($c['brand']) ?></div>
    <div class="comp-model"><?= htmlspecialchars($c['model']) ?></div>
    <div class="comp-price"><?= '$' . number_format($c['price'],2) ?></div>
    <div class="comp-specs">
      <?php if ($c['release_date']): ?><span><i class="fa fa-calendar"></i> <?= date('Y', strtotime($c['release_date'])) ?></span> &nbsp;<?php endif; ?>
      <?php if ($c['wattage']):      ?><span><i class="fa fa-bolt"></i> <?= $c['wattage'] ?>W</span> &nbsp;<?php endif; ?>
      <?php if ($c['capacity']):     ?><span><i class="fa fa-database"></i> <?= htmlspecialchars($c['capacity']) ?></span> &nbsp;<?php endif; ?>
      <?php if ($c['ram_type']):     ?><span><?= htmlspecialchars($c['ram_type']) ?></span> &nbsp;<?php endif; ?>
      <?php if ($c['socket_type']):  ?><span><?= htmlspecialchars($c['socket_type']) ?></span><?php endif; ?>
      <br>
      <?php if (!isAdmin()): ?>
        <div class="rate-stars-ajax" data-comp="<?= $c['comp_id'] ?>" data-current="0" style="font-size:1.2rem;display:inline-flex;gap:2px;vertical-align:middle" title="Click to rate">
          <span>☆</span><span>☆</span><span>☆</span><span>☆</span><span>☆</span>
        </div>
        <span class="avg-rating-val text-muted" style="font-size:0.8rem"><?= number_format($c['avg_rating'],1) ?>★</span>
      <?php else: ?>
        <span class="star-rating"><?= starRating($c['avg_rating']) ?></span> <?= number_format($c['avg_rating'],1) ?>
      <?php endif; ?>
    </div>
    <div class="comp-actions">
      <a href="<?= BASE_PATH ?>/component_detail.php?id=<?= $c['comp_id'] ?>" class="btn btn-secondary btn-sm"><i class="fa fa-eye"></i> Details</a>
      <?php if (!isAdmin()): ?>
        <button class="btn btn-sm btn-fav <?= $isFav?'btn-danger':'btn-secondary' ?>" data-comp="<?= $c['comp_id'] ?>" title="Favourite">
          <i class="fa<?= $isFav?' fa-heart':'-regular fa-heart' ?>"></i>
        </button>
        <a href="<?= BASE_PATH ?>/builder.php?add_comp=<?= $c['comp_id'] ?>&add_type=<?= urlencode($c['type']) ?>" class="btn btn-success btn-sm"><i class="fa fa-plus"></i> Add to Build</a>
      <?php else: ?>
        <a href="<?= BASE_PATH ?>/admin/manage_components.php?edit=<?= $c['comp_id'] ?>" class="btn btn-secondary btn-sm"><i class="fa fa-pen"></i> Edit</a>
        <a href="<?= BASE_PATH ?>/admin/manage_components.php?delete=<?= $c['comp_id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

