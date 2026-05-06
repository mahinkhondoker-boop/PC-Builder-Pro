<?php

require_once __DIR__ . '/auth.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$bp = BASE_PATH; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="PC Builder Pro - Build your dream PC with compatibility checks, bottleneck detection and more.">
<title><?= $pageTitle ?? 'PC Builder Pro' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $bp ?>/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>window.BASE_PATH = <?= json_encode($bp) ?>;</script>
</head>
<body>
<nav class="navbar">
  <a class="navbar-brand" href="<?= $bp ?><?= isAdmin() ? '/admin/admin_dashboard.php' : '/dashboard.php' ?>">
    <i class="fa-solid fa-microchip"></i> PC Builder Pro
  </a>
  <div class="nav-links">
    <?php if (isLoggedIn()): ?>
      <a href="<?= $bp ?>/components.php"   class="<?= $currentPage==='components.php'?'active':'' ?>"><i class="fa fa-puzzle-piece"></i> Components</a>
      <?php if (!isAdmin()): ?>
        <a href="<?= $bp ?>/builder.php"    class="<?= $currentPage==='builder.php'?'active':'' ?>"><i class="fa fa-screwdriver-wrench"></i> Build PC</a>
        <a href="<?= $bp ?>/my_builds.php"  class="<?= $currentPage==='my_builds.php'?'active':'' ?>"><i class="fa fa-server"></i> My Builds</a>
        <a href="<?= $bp ?>/templates.php"  class="<?= $currentPage==='templates.php'?'active':'' ?>"><i class="fa fa-layer-group"></i> Templates</a>
        <a href="<?= $bp ?>/favourites.php" class="<?= $currentPage==='favourites.php'?'active':'' ?>"><i class="fa fa-heart"></i> Favourites</a>
        <a href="<?= $bp ?>/build_compare.php" class="<?= $currentPage==='build_compare.php'?'active':'' ?>"><i class="fa fa-code-compare"></i> Compare</a>
        <a href="<?= $bp ?>/history.php"    class="<?= $currentPage==='history.php'?'active':'' ?>"><i class="fa fa-clock-rotate-left"></i> History</a>
      <?php else: ?>
        <a href="<?= $bp ?>/admin/manage_components.php" class="<?= $currentPage==='manage_components.php'?'active':'' ?>"><i class="fa fa-database"></i> Manage Parts</a>
        <a href="<?= $bp ?>/admin/manage_templates.php"  class="<?= $currentPage==='manage_templates.php'?'active':'' ?>"><i class="fa fa-layer-group"></i> Templates</a>
      <?php endif; ?>
      <div class="nav-user">
        <span class="user-badge <?= isAdmin()?'badge-admin':'badge-user' ?>">
          <i class="fa fa-user"></i> <?= htmlspecialchars(currentUserName()) ?>
          <span class="role-tag"><?= currentUserType() ?></span>
        </span>
        <a href="<?= $bp ?>/logout.php" class="btn-logout"><i class="fa fa-right-from-bracket"></i> Logout</a>
      </div>
    <?php else: ?>
      <a href="<?= $bp ?>/login.php"    class="<?= $currentPage==='login.php'?'active':'' ?>"><i class="fa fa-right-to-bracket"></i> Login</a>
      <a href="<?= $bp ?>/register.php" class="btn-cta">Get Started</a>
    <?php endif; ?>
  </div>
</nav>
<main class="main-content">
