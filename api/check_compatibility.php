<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['error'=>'Unauthorized']); exit; }

$data    = json_decode(file_get_contents('php://input'), true);
$cpuId   = (int)($data['cpu_id']    ?? 0);
$ramId   = (int)($data['ram_id']    ?? 0);
$mbId    = (int)($data['mboard_id'] ?? 0);

if (!$mbId) { echo json_encode(['results'=>[['compatible'=>false,'message'=>'❌ No motherboard selected.']],'error'=>'No motherboard']); exit; }

$mb = getComponent($pdo, $mbId);
if (!$mb) { echo json_encode(['results'=>[['compatible'=>false,'message'=>'❌ Motherboard not found.']],'error'=>'MB not found']); exit; }

$results = [];
if ($cpuId) {
    $cpu = getComponent($pdo,$cpuId);
    if ($cpu) $results[] = checkComponentCompatibility($cpu,$mb);
}
if ($ramId) {
    $ram = getComponent($pdo,$ramId);
    if ($ram) $results[] = checkComponentCompatibility($ram,$mb);
}
if (empty($results)) $results[] = ['compatible'=>false,'message'=>'⚠️ Select CPU and RAM to check compatibility.'];
echo json_encode(['results'=>$results]);
