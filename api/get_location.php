<?php
/**
 * API: Get Bike Location
 */
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$bikeId = (int)($_GET['bike_id'] ?? 0);

if ($bikeId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid bike ID']);
    exit;
}

$stmt = $pdo->prepare("SELECT latitude, longitude, updated_at FROM bike_locations WHERE bike_id = ? ORDER BY updated_at DESC LIMIT 1");
$stmt->execute([$bikeId]);
$location = $stmt->fetch();

if ($location) {
    echo json_encode([
        'success' => true,
        'location' => [
            'latitude' => (float)$location['latitude'],
            'longitude' => (float)$location['longitude'],
            'updated_at' => $location['updated_at']
        ]
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Location not available']);
}
?>
