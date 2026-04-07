<?php
/**
 * API: Get Bikes (JSON)
 */
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$minPrice = (float)($_GET['min_price'] ?? 0);
$maxPrice = (float)($_GET['max_price'] ?? 999999);

$sql = "SELECT b.*, bl.latitude, bl.longitude FROM bikes b LEFT JOIN bike_locations bl ON b.id = bl.bike_id WHERE 1=1";
$params = [];

if (!empty($category) && $category !== 'all') {
    $sql .= " AND b.category = ?";
    $params[] = $category;
}
if (!empty($search)) {
    $sql .= " AND (b.name LIKE ? OR b.brand LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " AND b.price >= ? AND b.price <= ?";
$params[] = $minPrice;
$params[] = $maxPrice;

$sql .= " ORDER BY b.avg_rating DESC, b.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bikes = $stmt->fetchAll();

echo json_encode(['success' => true, 'bikes' => $bikes, 'count' => count($bikes)]);
?>
