<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');
if (!isLoggedIn() || isAdmin()) { echo json_encode(['error'=>'Unauthorized']); exit; }

$data   = json_decode(file_get_contents('php://input'), true);
$compId = (int)($data['comp_id'] ?? 0);
$rating = (int)($data['rating']  ?? 0);
$uid    = currentUserId();

if (!$compId || $rating < 1 || $rating > 5) {
    echo json_encode(['error'=>'Invalid input']); exit;
}
$pdo->prepare("INSERT INTO User_rates_components (user_id,comp_id,rating) VALUES (?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating), rated_at=NOW()")
    ->execute([$uid,$compId,$rating]);

$avg = $pdo->prepare("SELECT avg_rating FROM Component WHERE comp_id=?");
$avg->execute([$compId]);
echo json_encode(['status'=>'ok','avg_rating'=>round($avg->fetchColumn(),2)]);
