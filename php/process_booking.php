<?php
/**
 * RideX - Process Booking Handler (Upgraded)
 */
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('../bikes.php');
if (!isLoggedIn()) redirect('../login.php');

// CSRF check
if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    set_flash('danger', 'Invalid session. Please try again.');
    redirect('../booking.php?bike_id=' . (int)($_POST['bike_id'] ?? 0));
}

$bikeId = (int)($_POST['bike_id'] ?? 0);
$userId = userId();
$customerName = trim($_POST['customer_name'] ?? '');
$customerEmail = trim($_POST['customer_email'] ?? '');
$customerPhone = trim($_POST['customer_phone'] ?? '');
$bookingDate = $_POST['booking_date'] ?? '';
$returnDate = $_POST['return_date'] ?? '';
$pickupLocationId = (int)($_POST['pickup_location'] ?? 1);
$dropLocationId = (int)($_POST['drop_location'] ?? 1);
$totalPrice = (float)($_POST['total_price'] ?? 0);
$totalDays = (int)($_POST['total_days'] ?? 0);

// Validation
$errors = [];
if ($bikeId <= 0) $errors[] = 'Invalid bike selected.';
if (empty($customerName) || strlen($customerName) < 2) $errors[] = 'Please enter a valid name.';
if (empty($customerEmail) || !filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email.';
if (empty($customerPhone)) $errors[] = 'Please enter a phone number.';
if (empty($bookingDate) || empty($returnDate)) $errors[] = 'Please select dates.';

$startDate = new DateTime($bookingDate);
$endDate = new DateTime($returnDate);
$today = new DateTime('today');

if ($startDate < $today) $errors[] = 'Booking date cannot be in the past.';
if ($endDate <= $startDate) $errors[] = 'Return date must be after booking date.';

$actualDays = max(1, (int)$startDate->diff($endDate)->days);

// Verify bike
$stmt = $pdo->prepare("SELECT id, price_per_day FROM bikes WHERE id = ? AND available = 1");
$stmt->execute([$bikeId]);
$bike = $stmt->fetch();

if (!$bike) {
    set_flash('danger', 'Selected bike is not available.');
    redirect('../bikes.php');
}

$actualPrice = $actualDays * $bike['price_per_day'];

if (!empty($errors)) {
    set_flash('danger', implode(' ', $errors));
    redirect('../booking.php?bike_id=' . $bikeId);
}

// Insert booking
try {
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, bike_id, start_date, end_date, pickup_location, drop_location, total_price, booking_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
    
    $stmt->execute([$userId, $bikeId, $bookingDate, $returnDate, $pickupLocationId, $dropLocationId, $actualPrice]);
    
    $bookingId = $pdo->lastInsertId();
    
    // Get bike name for email
    $bikeStmt = $pdo->prepare("SELECT name FROM bikes WHERE id = ?");
    $bikeStmt->execute([$bikeId]);
    $bikeName = $bikeStmt->fetch()['name'] ?? 'Unknown Bike';
    
    // Send confirmation email
    sendEmail($customerEmail, 'Booking Confirmed - RideX', 
        "Hi $customerName,\n\nYour booking #$bookingId has been confirmed!\n\n" .
        "Bike: " . $bikeName . "\n" .
        "Dates: $bookingDate to $returnDate\n" .
        "Total: $$actualPrice\n\n" .
        "Track your ride live on the RideX dashboard.\n\nHappy riding!");
    
    set_flash('success', 'Booking confirmed! Your ride is reserved.');
    redirect('../booking.php?bike_id=' . $bikeId . '&success=1');
    
} catch (Exception $e) {
    set_flash('danger', 'Failed to process booking. Please try again.');
    redirect('../booking.php?bike_id=' . $bikeId);
}
?>
