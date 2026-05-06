<?php

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['error'=>'Unauthorized']); exit; }

$type     = $_GET['type']      ?? '';
$brand    = $_GET['brand']     ?? '';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$sort     = $_GET['sort']      ?? 'price ASC';
$search   = trim($_GET['q']    ?? '');

$allowed = ['price ASC','price DESC','release_date DESC','avg_rating DESC'];
if (!in_array($sort, $allowed)) $sort = 'price ASC';

$sql = "SELECT * FROM Component WHERE 1=1";
$params = [];
if ($type)     { $sql .= " AND type=?";   $params[] = $type; }
if ($brand)    { $sql .= " AND brand=?";  $params[] = $brand; }
if ($minPrice !== '') { $sql .= " AND price>=?"; $params[] = (float)$minPrice; }
if ($maxPrice !== '') { $sql .= " AND price<=?"; $params[] = (float)$maxPrice; }
if ($search)   { $sql .= " AND (model LIKE ? OR brand LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
$sql .= " ORDER BY $sort";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
echo json_encode($stmt->fetchAll());
