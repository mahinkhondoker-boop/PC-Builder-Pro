<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');
if (!isLoggedIn() || isAdmin()) { echo json_encode(['error'=>'Unauthorized']); exit; }
$data   = json_decode(file_get_contents('php://input'), true);
$compId = (int)($data['comp_id'] ?? 0);
$uid    = currentUserId();
if (!$compId) { echo json_encode(['error'=>'Invalid component']); exit; }
$check = $pdo->prepare("SELECT 1 FROM add_to_favourite WHERE user_id=? AND comp_id=?");
$check->execute([$uid,$compId]);
if ($check->fetchColumn()) {
    $pdo->prepare("DELETE FROM add_to_favourite WHERE user_id=? AND comp_id=?")->execute([$uid,$compId]);
    echo json_encode(['status'=>'removed']);
} else {
    $pdo->prepare("INSERT INTO add_to_favourite (user_id,comp_id) VALUES (?,?)")->execute([$uid,$compId]);
    echo json_encode(['status'=>'added']);
}
