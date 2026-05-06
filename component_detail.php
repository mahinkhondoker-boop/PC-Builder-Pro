<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$uid = currentUserId();
$id  = (int)($_GET['id'] ?? 0);
if (!$id) { redirect('/components.php'); }

$c = getComponent($pdo, $id);
if (!$c) { redirect('/components.php'); }

// Log history
if (!isAdmin()) logHistory($pdo, $uid, 'component', $id);

// Rating
$ratingMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rating']) && !isAdmin()) {
    $rating = (int)$_POST['rating'];
    if ($rating >= 1 && $rating <= 5) {
        $s = $pdo->prepare("INSERT INTO User_rates_components (user_id,comp_id,rating) VALUES (?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating), rated_at=NOW()");
        $s->execute([$uid, $id, $rating]);
        $ratingMsg = 'success';
        $c = getComponent($pdo, $id); // refresh avg
    }
}

// Current user rating
$myRating = 0;
if (!isAdmin()) {
    $rs = $pdo->prepare("SELECT rating FROM User_rates_components WHERE user_id=? AND comp_id=?");
    $rs->execute([$uid,$id]);
    $myRating = (int)($rs->fetchColumn() ?: 0);
}

// Favourite state
$isFav = false;
if (!isAdmin()) {
    $fs = $pdo->prepare("SELECT 1 FROM add_to_favourite WHERE user_id=? AND comp_id=?");
    $fs->execute([$uid,$id]);
    $isFav = (bool)$fs->fetchColumn();
}

// All ratings
$allRatings = $pdo->prepare("SELECT u.name, r.rating, r.rated_at FROM User_rates_components r JOIN User u ON r.user_id=u.user_id WHERE r.comp_id=? ORDER BY r.rated_at DESC LIMIT 10");
$allRatings->execute([$id]);
$ratings = $allRatings->fetchAll();

$pageTitle = htmlspecialchars($c['model']) . ' - PC Builder Pro';
require_once __DIR__ . '/includes/header.php';
?>
<div style="margin-bottom:1rem"><a href="<?= BASE_PATH ?>/components.php" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Back to Components</a></div>

<div class="card-grid-2" style="align-items:start">
  <div class="card">
    <span class="type-badge" style="position:static;display:inline-block;margin-bottom:1rem"><?= $c['type'] ?></span>
    <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:0.25rem"><?= htmlspecialchars($c['model']) ?></h1>
    <p class="text-muted mb-2"><?= htmlspecialchars($c['brand']) ?></p>
    <div style="font-size:2rem;font-weight:800;color:var(--accent2);margin-bottom:1.5rem">$<?= number_format($c['price'],2) ?></div>

    <div class="table-wrap mb-2">
      <table>
        <tbody>
          <tr><td class="text-muted">Type</td><td><?= $c['type'] ?></td></tr>
          <tr><td class="text-muted">Brand</td><td><?= htmlspecialchars($c['brand']) ?></td></tr>
          <?php if ($c['release_date']): ?><tr><td class="text-muted">Release Date</td><td><?= date('F j, Y', strtotime($c['release_date'])) ?></td></tr><?php endif; ?>
          <?php if ($c['wattage']):      ?><tr><td class="text-muted">TDP / Wattage</td><td><?= $c['wattage'] ?> W</td></tr><?php endif; ?>
          <?php if ($c['socket_type']): ?><tr><td class="text-muted">Socket</td><td><?= htmlspecialchars($c['socket_type']) ?></td></tr><?php endif; ?>
          <?php if ($c['ram_type']):    ?><tr><td class="text-muted">RAM Type</td><td><?= htmlspecialchars($c['ram_type']) ?></td></tr><?php endif; ?>
          <?php if ($c['ram_speed']):   ?><tr><td class="text-muted">Speed</td><td><?= $c['ram_speed'] ?> MHz</td></tr><?php endif; ?>
          <?php if ($c['capacity']):    ?><tr><td class="text-muted">Capacity</td><td><?= htmlspecialchars($c['capacity']) ?></td></tr><?php endif; ?>
          <?php if ($c['form_factor']): ?><tr><td class="text-muted">Form Factor</td><td><?= htmlspecialchars($c['form_factor']) ?></td></tr><?php endif; ?>
          <?php if ($c['perf_score']):  ?><tr><td class="text-muted">Perf. Score</td><td><?= $c['perf_score'] ?>/100</td></tr><?php endif; ?>
          <tr><td class="text-muted">Avg Rating</td><td><span class="star-rating"><?= starRating($c['avg_rating']) ?></span> <?= number_format($c['avg_rating'],2) ?>/5</td></tr>
        </tbody>
      </table>
    </div>

    <?php if (!isAdmin()): ?>
    <div class="flex gap-1 flex-wrap">
      <button class="btn btn-<?= $isFav?'danger':'secondary' ?> btn-fav" data-comp="<?= $c['comp_id'] ?>">
        <i class="fa<?= $isFav?' fa-heart':'-regular fa-heart' ?>"></i> <?= $isFav?'Unfavourite':'Favourite' ?>
      </button>
      <a href="<?= BASE_PATH ?>/builder.php?add_comp=<?= $c['comp_id'] ?>&add_type=<?= urlencode($c['type']) ?>" class="btn btn-success">
        <i class="fa fa-plus"></i> Add to Build
      </a>
    </div>
    <?php endif; ?>
  </div>

  <?php if (!isAdmin()): ?>
  <div>
    <div class="card mb-2">
      <h2 class="card-title mb-2"><i class="fa fa-star"></i> Rate This Component</h2>
      <?php if ($ratingMsg === 'success'): ?>
        <div class="alert alert-success"><i class="fa fa-check"></i> Rating submitted!</div>
      <?php endif; ?>
      <form method="POST">
        <input type="hidden" name="rating" id="star-input" value="<?= $myRating ?>">
        <div class="interactive-stars star-rating mb-2" data-input="star-input" style="font-size:2rem;gap:6px">
          <?php for ($i=1;$i<=5;$i++): ?>
            <span style="cursor:pointer;color:<?= $i<=$myRating?'var(--warning)':'var(--text-muted)' ?>"><?= $i<=$myRating?'★':'☆' ?></span>
          <?php endfor; ?>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-star"></i> Submit Rating</button>
      </form>
    </div>

    <div class="card">
      <h2 class="card-title mb-2"><i class="fa fa-comments"></i> User Ratings</h2>
      <?php if (empty($ratings)): ?>
        <p class="text-muted">No ratings yet. Be the first!</p>
      <?php else: foreach ($ratings as $r): ?>
        <div style="padding:0.6rem 0;border-bottom:1px solid var(--border)">
          <div class="flex justify-between items-center">
            <strong style="font-size:0.875rem"><?= htmlspecialchars($r['name']) ?></strong>
            <span class="star-rating" style="font-size:0.9rem"><?= starRating($r['rating']) ?></span>
          </div>
          <div class="text-muted" style="font-size:0.75rem"><?= date('M j, Y', strtotime($r['rated_at'])) ?></div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

