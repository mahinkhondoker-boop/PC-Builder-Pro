<?php

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$token = trim($_GET['token'] ?? '');
if (!$token) { http_response_code(404); die('Build not found.'); }

$stmt = $pdo->prepare("SELECT b.*, v.total_cost, v.estimated_power, u.name AS owner_name FROM PC_Builds b JOIN v_builds_full v ON b.build_id=v.build_id JOIN User u ON b.user_id=u.user_id WHERE b.share_token=?");
$stmt->execute([$token]);
$build = $stmt->fetch();
if (!$build) { http_response_code(404); die('Build not found or link expired.'); }

$slots = ['CPU'=>'cpu_id','GPU'=>'gpu_id','Motherboard'=>'mboard_id','RAM'=>'ram_id','Storage'=>'storage_id','PSU'=>'psu_id','Casing'=>'casing_id','Cooler'=>'cooler_id','Monitor'=>'monitor_id','Keyboard'=>'keyboard_id','Mouse'=>'mouse_id'];
$icons = ['CPU'=>'fa-microchip','GPU'=>'fa-display','Motherboard'=>'fa-server','RAM'=>'fa-memory','Storage'=>'fa-hard-drive','PSU'=>'fa-plug','Casing'=>'fa-box','Cooler'=>'fa-fan','Monitor'=>'fa-desktop','Keyboard'=>'fa-keyboard','Mouse'=>'fa-computer-mouse'];

$pageTitle = htmlspecialchars($build['build_name']) . ' - Shared Build';
$isLoggedIn = false; // force header to show public view
require_once __DIR__ . '/../includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= $pageTitle ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<nav class="navbar">
  <a class="navbar-brand" href="<?= BASE_PATH ?>/"><i class="fa-solid fa-microchip"></i> PC Builder Pro</a>
  <div class="nav-links">
    <a href="<?= BASE_PATH ?>/login.php" class="btn-cta">Login / Register</a>
  </div>
</nav>
<main class="main-content">

<div class="card mb-2" style="text-align:center;padding:2rem">
  <div style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.25rem">Shared by <strong><?= htmlspecialchars($build['owner_name']) ?></strong></div>
  <h1 style="font-size:2rem;font-weight:800;background:var(--accent-grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent"><?= htmlspecialchars($build['build_name']) ?></h1>
  <div style="display:flex;gap:1rem;justify-content:center;margin-top:1rem;flex-wrap:wrap">
    <span class="badge" style="background:rgba(0,212,255,0.1);color:var(--accent2);border:1px solid var(--accent2);font-size:1rem;padding:0.4rem 1rem"><i class="fa fa-dollar-sign"></i> $<?= number_format($build['total_cost'],2) ?></span>
    <span class="badge" style="background:rgba(108,99,255,0.1);color:var(--accent);border:1px solid var(--accent);font-size:1rem;padding:0.4rem 1rem"><i class="fa fa-bolt"></i> <?= $build['estimated_power'] ?> W</span>
  </div>
</div>

<div class="card-grid">
<?php foreach ($slots as $label => $field):
  if (!$build[$field]) continue;
  $c = getComponent($pdo, $build[$field]);
  if (!$c) continue;
  $icon = $icons[$label];
?>
<div class="build-slot filled">
  <div class="slot-icon"><i class="fa <?= $icon ?>"></i></div>
  <div class="slot-info">
    <div class="slot-label"><?= $label ?></div>
    <div class="slot-value"><?= htmlspecialchars($c['brand'].' '.$c['model']) ?></div>
    <div class="slot-price">$<?= number_format($c['price'],2) ?><?= $c['wattage']?' · '.$c['wattage'].'W':'' ?></div>
  </div>
</div>
<?php endforeach; ?>
</div>

<div class="card mt-2" style="text-align:center">
  <p class="text-muted mb-2">Want to build this? Sign up for free!</p>
  <a href="<?= BASE_PATH ?>/register.php" class="btn btn-primary"><i class="fa fa-user-plus"></i> Create Account</a>
</div>
</main>
<footer class="site-footer"><div class="footer-inner"><span><i class="fa-solid fa-microchip"></i> <strong>PC Builder Pro</strong></span><span>© <?= date('Y') ?></span></div></footer>
</body></html>

