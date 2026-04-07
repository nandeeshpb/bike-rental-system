<?php
/**
 * API: Update Bike Location (for GPS device or simulation)
 */
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$bikeId = (int)($input['bike_id'] ?? 0);
$lat = (float)($input['latitude'] ?? 0);
$lng = (float)($input['longitude'] ?? 0);
$speed = (float)($input['speed'] ?? 0);
$heading = (float)($input['heading'] ?? 0);

if ($bikeId <= 0 || $lat === 0 || $lng === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

try {
    // Check if location exists
    $stmt = $pdo->prepare("SELECT id FROM bike_locations WHERE bike_id = ?");
    $stmt->execute([$bikeId]);
    
    if ($stmt->fetch()) {
        $stmt = $pdo->prepare("UPDATE bike_locations SET latitude = ?, longitude = ?, speed = ?, heading = ? WHERE bike_id = ?");
        $stmt->execute([$lat, $lng, $speed, $heading, $bikeId]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO bike_locations (bike_id, latitude, longitude, speed, heading) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$bikeId, $lat, $lng, $speed, $heading]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Location updated']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Update failed']);
}
?>
