<?php

require_once __DIR__ . '/db.php';

/** Calculate bottleneck between CPU and GPU */
function calculateBottleneck(int $cpuScore, int $gpuScore): array {
    if ($cpuScore === 0 || $gpuScore === 0) return ['pct'=>0,'side'=>'Unknown'];
    $maxScore = max($cpuScore, $gpuScore);
    $pct = round(abs($cpuScore - $gpuScore) / $maxScore * 100, 2);
    $side = 'Balanced';
    if ($cpuScore < $gpuScore) $side = 'CPU';
    elseif ($gpuScore < $cpuScore) $side = 'GPU';
    return ['pct' => $pct, 'side' => $side];
}

/**
 * Check CPU/Motherboard compatibility by socket_type.
 * Check RAM/Motherboard compatibility by ram_type.
 */
function checkComponentCompatibility(array $comp, array $mboard): array {
    $compatible = false;
    $message    = '';
    if ($comp['type'] === 'CPU') {
        $compatible = ($comp['socket_type'] === $mboard['socket_type']);
        $message = $compatible
            ? "✅ CPU socket ({$comp['socket_type']}) matches motherboard ({$mboard['socket_type']})."
            : "❌ CPU socket ({$comp['socket_type']}) does NOT match motherboard ({$mboard['socket_type']}).";
    } elseif ($comp['type'] === 'RAM') {
        $compatible = ($comp['ram_type'] === $mboard['ram_type']);
        $message = $compatible
            ? "✅ RAM type ({$comp['ram_type']}) is compatible with motherboard ({$mboard['ram_type']})."
            : "❌ RAM type ({$comp['ram_type']}) is NOT compatible with motherboard ({$mboard['ram_type']}).";
    }
    return ['compatible' => $compatible, 'message' => $message];
}

/** Generate a share token */
function generateShareToken(): string {
    return bin2hex(random_bytes(16));
}

/** Log search/view history */
function logHistory(PDO $pdo, int $userId, string $type, int $entityId): void {
    $stmt = $pdo->prepare("INSERT INTO Search_History (user_id, entity_type, entity_id) VALUES (?,?,?)");
    $stmt->execute([$userId, $type, $entityId]);
}

/** Fetch a single component by ID */
function getComponent(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM Component WHERE comp_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/** Get build with computed totals */
function getBuildFull(PDO $pdo, int $buildId): ?array {
    $stmt = $pdo->prepare("SELECT * FROM v_builds_full WHERE build_id = ?");
    $stmt->execute([$buildId]);
    return $stmt->fetch() ?: null;
}

/** Format price */
function formatPrice(float $p): string {
    return '$' . number_format($p, 2);
}

/** Star rating HTML */
function starRating(float $avg): string {
    $full  = floor($avg);
    $half  = ($avg - $full) >= 0.5 ? 1 : 0;
    $empty = 5 - $full - $half;
    $html  = '';
    for ($i = 0; $i < $full;  $i++) $html .= '<span class="star full">★</span>';
    if ($half)                        $html .= '<span class="star half">★</span>';
    for ($i = 0; $i < $empty; $i++) $html .= '<span class="star empty">☆</span>';
    return $html;
}

/** Get all components of a given type */
function getComponentsByType(PDO $pdo, string $type, array $filters = []): array {
    $sql    = "SELECT * FROM Component WHERE type = :type";
    $params = [':type' => $type];
    if (!empty($filters['brand'])) {
        $sql .= " AND brand = :brand";
        $params[':brand'] = $filters['brand'];
    }
    if (!empty($filters['min_price'])) {
        $sql .= " AND price >= :min_price";
        $params[':min_price'] = $filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $sql .= " AND price <= :max_price";
        $params[':max_price'] = $filters['max_price'];
    }
    if (!empty($filters['sort'])) {
        $allowed = ['price ASC','price DESC','release_date DESC','avg_rating DESC'];
        if (in_array($filters['sort'], $allowed)) {
            $sql .= " ORDER BY " . $filters['sort'];
        }
    } else {
        $sql .= " ORDER BY price ASC";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
