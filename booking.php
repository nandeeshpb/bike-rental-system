<?php
/**
 * RideX - Booking Page (Upgraded)
 */
$pageTitle = 'Book Your Ride';
require_once 'config/db.php';

if (!isLoggedIn()) {
    set_flash('warning', 'Please login to book a bike.');
    redirect('login.php');
}

$bikeId = (int)($_GET['bike_id'] ?? 0);
$bike = null;

if ($bikeId > 0) {
    $stmt = $pdo->prepare("SELECT b.*, COALESCE(AVG(r.rating), 0) as avg_rating, COUNT(r.id) as total_ratings, 
        bl.latitude as lat, bl.longitude as lng
        FROM bikes b 
        LEFT JOIN reviews r ON b.id = r.bike_id 
        LEFT JOIN bike_locations bl ON b.id = bl.bike_id
        WHERE b.id = ? AND b.available = 1 GROUP BY b.id");
    $stmt->execute([$bikeId]);
    $bike = $stmt->fetch();
}

$pricePerDay = $bike['price_per_day'] ?? ($bike['price'] ?? 0);

if (!$bike) redirect('bikes.php');

// Fetch locations
$locStmt = $pdo->query("SELECT id, name, address FROM locations ORDER BY name");
$locations = $locStmt->fetchAll();

$success = isset($_GET['success']);

// Fetch reviews
$revStmt = $pdo->prepare("SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.bike_id = ? ORDER BY r.created_at DESC");
$revStmt->execute([$bikeId]);
$reviews = $revStmt->fetchAll();

require_once 'includes/header.php';
?>

<section class="booking-page">
    <div class="container">
        <div class="page-header">
            <h1>Book Your Ride</h1>
            <p style="color: var(--text-secondary);">Complete your reservation in just a few steps</p>
        </div>
        
        <div class="booking-layout">
            <!-- Left: Bike Info + Form -->
            <div>
                <!-- Bike Info -->
                <div class="booking-bike-info">
                    <div class="booking-bike-image"><?php echo bikeEmoji($bike['category']); ?></div>
                    <div class="booking-bike-details">
                        <h2><?php echo e($bike['name']); ?></h2>
                        <span class="bike-card-badge badge-<?php echo $bike['category']; ?>" style="display:inline-block;padding:4px 12px;border-radius:9999px;font-size:0.8rem;font-weight:600;margin-bottom:8px;">
                            <?php echo ucfirst($bike['category']); ?>
                        </span>
                        <div style="margin-bottom:8px;"><?php echo getRatingStars($bike['avg_rating'], '1rem'); ?> <span style="font-size:0.85rem;color:var(--text-muted);">(<?php echo $bike['total_ratings']; ?> reviews)</span></div>
                        <p style="color:var(--text-secondary);margin:8px 0;"><?php echo e($bike['description']); ?></p>
                        <div class="bike-price-large">$<?php echo number_format($pricePerDay, 2); ?> <span style="font-size:0.9rem;color:var(--text-muted);">/ day</span></div>
                    </div>
                </div>
                
                <!-- Booking Form -->
                <div class="booking-form-card">
                    <h3>&#128221; Booking Details</h3>
                    <form id="bookingForm" action="php/process_booking.php" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="bike_id" value="<?php echo $bike['id']; ?>">
                        <input type="hidden" name="user_id" value="<?php echo userId(); ?>">
                        <input type="hidden" name="price_per_day" id="pricePerDay" value="<?php echo $pricePerDay; ?>">
                        <input type="hidden" name="total_price" id="totalPriceInput" value="0">
                        <input type="hidden" name="total_days" id="totalDaysInput" value="0">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="customerName">Full Name *</label>
                                <input type="text" id="customerName" name="customer_name" class="form-control" required value="<?php echo e(userName()); ?>">
                            </div>
                            <div class="form-group">
                                <label for="customerEmail">Email *</label>
                                <input type="email" id="customerEmail" name="customer_email" class="form-control" required value="<?php echo e($_SESSION['user_email'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="customerPhone">Phone Number *</label>
                            <input type="tel" id="customerPhone" name="customer_phone" class="form-control" required placeholder="+91 XXXXX XXXXX">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="bookingDate">Pickup Date *</label>
                                <input type="text" id="bookingDate" name="booking_date" class="form-control" required placeholder="Select date" readonly>
                            </div>
                            <div class="form-group">
                                <label for="returnDate">Return Date *</label>
                                <input type="text" id="returnDate" name="return_date" class="form-control" required placeholder="Select date" readonly>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="pickupLocation">Pickup Location</label>
                                <select id="pickupLocation" name="pickup_location" class="form-control">
                                    <?php foreach ($locations as $loc): ?>
                                    <option value="<?php echo $loc['id']; ?>"><?php echo e($loc['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="dropLocation">Drop Location</label>
                                <select id="dropLocation" name="drop_location" class="form-control">
                                    <?php foreach ($locations as $loc): ?>
                                    <option value="<?php echo $loc['id']; ?>"><?php echo e($loc['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;margin-top:8px;">
                            Confirm Booking &#10003;
                        </button>
                    </form>
                </div>
                
                <!-- Reviews Section -->
                <?php if (!empty($reviews)): ?>
                <div class="reviews-section">
                    <h3 style="font-family:var(--font-display);font-size:1.3rem;font-weight:700;margin-bottom:20px;">Reviews (<?php echo count($reviews); ?>)</h3>
                    <?php foreach ($reviews as $rev): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-author">
                                <div class="review-avatar"><?php echo strtoupper(substr($rev['user_name'], 0, 1)); ?></div>
                                <div>
                                    <div class="review-name"><?php echo e($rev['user_name']); ?></div>
                                    <div class="review-date"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></div>
                                </div>
                            </div>
                            <?php echo getRatingStars($rev['rating']); ?>
                        </div>
                        <?php if ($rev['title']): ?>
                        <div class="review-title"><?php echo e($rev['title']); ?></div>
                        <?php endif; ?>
                        <div class="review-comment"><?php echo e($rev['comment']); ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Right: Price Summary + Map -->
            <div>
                <div class="price-summary">
                    <h3>&#128176; Price Summary</h3>
                    <div style="padding:16px 0;border-bottom:1px solid var(--border-color);margin-bottom:8px;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <span style="font-size:2rem;"><?php echo bikeEmoji($bike['category']); ?></span>
                            <div>
                                <div style="font-weight:600;"><?php echo e($bike['name']); ?></div>
                                <div style="font-size:0.85rem;color:var(--text-muted);"><?php echo ucfirst($bike['category']); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="price-row"><span>Price per day</span><span>$<?php echo number_format($pricePerDay, 2); ?></span></div>
                    <div class="price-row"><span>Total days</span><span id="totalDays">0</span></div>
                    <div class="price-row"><span>Subtotal</span><span>$0.00</span></div>
                    <div class="price-row total"><span>Total</span><span class="price-value" id="totalPrice">$0.00</span></div>
                    <div style="margin-top:20px;padding:12px;background:rgba(16,185,129,0.1);border-radius:8px;font-size:0.85rem;color:var(--success);">
                        &#10003; Free cancellation up to 24 hours before pickup
                    </div>
                    <div style="margin-top:12px;padding:12px;background:rgba(108,99,255,0.1);border-radius:8px;font-size:0.85rem;color:var(--primary);">
                        &#128833; Live GPS tracking included
                    </div>
                </div>
                
                <!-- Bike Location Map -->
                <div style="margin-top:24px;">
                    <h3 style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;margin-bottom:12px;">&#128205; Pickup Location</h3>
                    <?php
                    $bikeLat = !empty($bike['lat']) ? $bike['lat'] : 12.9716;
                    $bikeLng = !empty($bike['lng']) ? $bike['lng'] : 77.5946;
                    $bikeMarkers = [[
                        'lat' => (float)$bikeLat,
                        'lng' => (float)$bikeLng,
                        'name' => $bike['name'],
                        'status' => 'Available for pickup'
                    ]];
                    $mapId = 'bookingMap';
                    $mapHeight = '300px';
                    $centerLat = (float)$bikeLat;
                    $centerLng = (float)$bikeLng;
                    $zoom = 15;
                    include 'components/map-widget.php';
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Modal -->
<?php if ($success): ?>
<div class="modal-overlay active" id="successModal">
    <div class="modal">
        <div class="modal-icon" style="color:var(--success);">&#10003;</div>
        <h3>Booking Confirmed!</h3>
        <p>Your bike has been reserved successfully. You can track it live from your dashboard.</p>
        <div style="display:flex;gap:12px;justify-content:center;">
            <a href="<?php echo SITE_URL; ?>/dashboard/index.php" class="btn btn-primary">Dashboard</a>
            <a href="<?php echo SITE_URL; ?>/bikes.php" class="btn btn-secondary">Browse More</a>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
