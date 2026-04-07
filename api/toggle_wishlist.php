<?php
/**
 * API: Toggle Wishlist
 */
require_once __DIR__ . '/../config/db.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$bikeId = (int)($input['bike_id'] ?? 0);

if ($bikeId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid bike']);
    exit;
}

try {
    // Check if exists
    $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND bike_id = ?");
    $stmt->execute([userId(), $bikeId]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND bike_id = ?");
        $stmt->execute([userId(), $bikeId]);
        echo json_encode(['success' => true, 'action' => 'removed', 'message' => 'Removed from wishlist']);
    } else {
        $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, bike_id) VALUES (?, ?)");
        $stmt->execute([userId(), $bikeId]);
        echo json_encode(['success' => true, 'action' => 'added', 'message' => 'Added to wishlist']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Operation failed']);
}
?>
