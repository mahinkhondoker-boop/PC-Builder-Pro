<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['error'=>'Unauthorized']); exit; }

$buildId = (int)($_GET['id'] ?? 0);
$uid     = currentUserId();
if (!$buildId) { echo json_encode(['error'=>'Missing build ID']); exit; }

$build = getBuildFull($pdo, $buildId);
if (!$build || (!isAdmin() && $build['user_id'] != $uid)) {
    echo json_encode(['error'=>'Build not found']); exit;
}

$slots = ['cpu_id','gpu_id','mboard_id','ram_id','storage_id','psu_id','casing_id','cooler_id','monitor_id','keyboard_id','mouse_id'];
$components = [];
foreach ($slots as $field) {
    if ($build[$field]) {
        $components[$field] = getComponent($pdo, $build[$field]);
    }
}
echo json_encode(['build'=>$build,'components'=>$components]);
