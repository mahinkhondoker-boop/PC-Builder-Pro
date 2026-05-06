<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['error'=>'Unauthorized']); exit; }

$data  = json_decode(file_get_contents('php://input'), true);
$cpuId = (int)($data['cpu_id'] ?? 0);
$gpuId = (int)($data['gpu_id'] ?? 0);

if (!$cpuId || !$gpuId) { echo json_encode(['error'=>'Select both CPU and GPU','pct'=>0,'side'=>'Unknown']); exit; }

$cpu = getComponent($pdo,$cpuId);
$gpu = getComponent($pdo,$gpuId);
if (!$cpu || !$gpu) { echo json_encode(['error'=>'Component not found','pct'=>0,'side'=>'Unknown']); exit; }

$bn = calculateBottleneck($cpu['perf_score'], $gpu['perf_score']);
echo json_encode([
    'pct'       => $bn['pct'],
    'side'      => $bn['side'],
    'cpu_model' => $cpu['brand'].' '.$cpu['model'],
    'gpu_model' => $gpu['brand'].' '.$gpu['model'],
    'cpu_score' => $cpu['perf_score'],
    'gpu_score' => $gpu['perf_score'],
]);
