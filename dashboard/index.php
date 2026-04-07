<?php
/**
 * RideX - User Dashboard (Upgraded)
 */
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/db.php';

if (!isLoggedIn()) redirect('login.php');

// Handle cancel booking
if (isset($_GET['cancel'])) {
    $cancelId = (int)$_GET['cancel'];
    $stmt = $pdo->prepare("UPDATE bookings SET booking_status = 'Cancelled' WHERE id = ? AND user_id = ? AND booking_status = 'Pending'");
    $stmt->execute([$cancelId, userId()]);
    set_flash('success', 'Booking cancelled successfully.');
    redirect('dashboard/index.php#bookings');
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $bikeId = (int)$_POST['bike_id'];
        $bookingId = (int)$_POST['booking_id'];
        $rating = (int)$_POST['rating'];
        $title = trim($_POST['review_title'] ?? '');
        $comment = trim($_POST['review_comment'] ?? '');
        
        if ($rating >= 1 && $rating <= 5) {
            try {
                $stmt = $pdo->prepare("INSERT INTO reviews (user_id, bike_id, booking_id, rating, title, comment) VALUES (?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE rating = VALUES(rating), title = VALUES(title), comment = VALUES(comment)");
                $stmt->execute([userId(), $bikeId, $bookingId, $rating, $title, $comment]);
                
                // Update bike average rating
                $pdo->prepare("UPDATE bikes SET avg_rating = (SELECT AVG(rating) FROM reviews WHERE bike_id = ?), total_ratings = (SELECT COUNT(*) FROM reviews WHERE bike_id = ?) WHERE id = ?")->execute([$bikeId, $bikeId, $bikeId]);
                
                set_flash('success', 'Review submitted successfully!');
            } catch (Exception $e) {
                set_flash('danger', 'Failed to submit review.');
            }
        }
    }
    redirect('dashboard/index.php#reviews');
}

// Fetch user data
$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$userStmt->execute([userId()]);
$user = $userStmt->fetch();

// Fetch bookings
$bookStmt = $pdo->prepare("SELECT b.*, bk.name as bike_name, bk.category, bk.image, bk.price_per_day as bike_price 
    FROM bookings b JOIN bikes bk ON b.bike_id = bk.id 
    WHERE b.user_id = ? ORDER BY b.created_at DESC");
$bookStmt->execute([userId()]);
$bookings = $bookStmt->fetchAll();

// Fetch wishlist
$wishStmt = $pdo->prepare("SELECT w.*, b.name, b.category, b.price_per_day as price, b.avg_rating, b.available, b.image 
    FROM wishlist w JOIN bikes b ON w.bike_id = b.id WHERE w.user_id = ? ORDER BY w.created_at DESC");
$wishStmt->execute([userId()]);
$wishlist = $wishStmt->fetchAll();

// Stats
$totalBookings = count($bookings);
$activeBookings = count(array_filter($bookings, fn($b) => in_array($b['booking_status'], ['Approved'])));
$totalSpent = array_sum(array_map(fn($b) => (float)$b['total_price'], array_filter($bookings, fn($b) => $b['booking_status'] !== 'Cancelled')));

// Active tab
$activeTab = $_GET['tab'] ?? 'bookings';

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Dashboard Header -->
<div class="dashboard-header">
    <div class="container">
        <div class="dashboard-avatar"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></div>
        <div class="dashboard-user-info">
            <h1><?php echo e($user['name']); ?></h1>
            <p><?php echo e($user['email']); ?></p>
        </div>
    </div>
</div>

<section class="dashboard-page">
    <div class="container">
        <!-- Stats -->
        <div class="dashboard-stats">
            <div class="dash-stat-card">
                <div class="dash-stat-icon">&#128197;</div>
                <div class="dash-stat-value"><?php echo $totalBookings; ?></div>
                <div class="dash-stat-label">Total Bookings</div>
            </div>
            <div class="dash-stat-card">
                <div class="dash-stat-icon">&#128690;</div>
                <div class="dash-stat-value"><?php echo $activeBookings; ?></div>
                <div class="dash-stat-label">Active Rides</div>
            </div>
            <div class="dash-stat-card">
                <div class="dash-stat-icon">&#128176;</div>
                <div class="dash-stat-value">$<?php echo number_format($totalSpent, 0); ?></div>
                <div class="dash-stat-label">Total Spent</div>
            </div>
            <div class="dash-stat-card">
                <div class="dash-stat-icon">&#10084;</div>
                <div class="dash-stat-value"><?php echo count($wishlist); ?></div>
                <div class="dash-stat-label">Wishlist</div>
            </div>
        </div>
        
        <!-- Tabs -->
        <div class="dashboard-tabs">
            <button class="dash-tab <?php echo $activeTab === 'bookings' ? 'active' : ''; ?>" onclick="location.href='#bookings'">&#128197; Bookings</button>
            <button class="dash-tab <?php echo $activeTab === 'wishlist' ? 'active' : ''; ?>" onclick="location.href='#wishlist'">&#10084; Wishlist</button>
            <button class="dash-tab <?php echo $activeTab === 'reviews' ? 'active' : ''; ?>" onclick="location.href='#reviews'">&#9733; Reviews</button>
            <button class="dash-tab <?php echo $activeTab === 'tracking' ? 'active' : ''; ?>" onclick="location.href='#tracking'">&#128833; Live Track</button>
        </div>
        
        <!-- Bookings Tab -->
        <div id="bookings" class="dashboard-tab-content">
            <?php if (empty($bookings)): ?>
            <div style="text-align:center;padding:60px 20px;background:var(--bg-secondary);border-radius:20px;border:1px solid var(--border-color);">
                <div style="font-size:4rem;margin-bottom:16px;">&#128197;</div>
                <h3>No bookings yet</h3>
                <p style="color:var(--text-secondary);margin-bottom:24px;">Start by browsing our collection of amazing bikes</p>
                <a href="<?php echo SITE_URL; ?>/bikes.php" class="btn btn-primary">Browse Bikes &#10132;</a>
            </div>
            <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Bike</th>
                            <th>Dates</th>
                            <th>Location</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <span style="font-size:1.5rem;"><?php echo bikeEmoji($b['category']); ?></span>
                                    <div>
                                        <div style="font-weight:600;"><?php echo e($b['bike_name']); ?></div>
                                        <div style="font-size:0.8rem;color:var(--text-muted);"><?php echo ucfirst($b['category']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php echo date('M d', strtotime($b['start_date'])); ?> - <?php echo date('M d, Y', strtotime($b['end_date'])); ?>
                            </td>
                            <td style="font-size:0.85rem;">
                                <?php echo e($b['pickup_location'] ?? 'Main Office'); ?>
                            </td>
                            <td style="font-weight:700;color:var(--primary);">$<?php echo number_format($b['total_price'], 2); ?></td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                            <td><span class="status-badge status-<?php echo strtolower($b['booking_status']); ?>"><?php echo $b['booking_status']; ?></span></td>
                            <td>
                                <div class="action-btns">
                                    <?php if ($b['booking_status'] === 'Pending'): ?>
                                    <a href="<?php echo SITE_URL; ?>/dashboard/index.php?cancel=<?php echo $b['id']; ?>" class="action-btn delete" title="Cancel" onclick="return confirm('Cancel this booking?');">&#10005;</a>
                                    <?php endif; ?>
                                    <?php if ($b['booking_status'] === 'Completed'): ?>
                                    <a href="<?php echo SITE_URL; ?>/dashboard/download_invoice.php?id=<?php echo $b['id']; ?>" class="action-btn view" title="Invoice">&#128196;</a>
                                    <button class="action-btn edit" title="Review" onclick="showReviewModal(<?php echo $b['id']; ?>, <?php echo $b['bike_id']; ?>, '<?php echo addslashes($b['bike_name']); ?>')">&#9733;</button>
                                    <?php endif; ?>
                                    <?php if ($b['booking_status'] === 'Approved'): ?>
                                    <button class="action-btn view" title="Track" onclick="showTrackingModal(<?php echo $b['bike_id']; ?>, '<?php echo addslashes($b['bike_name']); ?>')">&#128833;</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Wishlist Tab -->
        <div id="wishlist" class="dashboard-tab-content">
            <?php if (empty($wishlist)): ?>
            <div style="text-align:center;padding:60px 20px;background:var(--bg-secondary);border-radius:20px;border:1px solid var(--border-color);">
                <div style="font-size:4rem;margin-bottom:16px;">&#10084;</div>
                <h3>Your wishlist is empty</h3>
                <p style="color:var(--text-secondary);">Save bikes you love by clicking the heart icon</p>
            </div>
            <?php else: ?>
            <div class="wishlist-grid">
                <?php foreach ($wishlist as $w): ?>
                <?php $bike = $w; include __DIR__ . '/../components/bike-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Reviews Tab -->
        <div id="reviews" class="dashboard-tab-content">
            <p style="color:var(--text-secondary);margin-bottom:20px;">Your reviews help other riders choose the best bike.</p>
            <?php
            $myReviews = $pdo->prepare("SELECT r.*, b.name as bike_name FROM reviews r JOIN bikes b ON r.bike_id = b.id WHERE r.user_id = ? ORDER BY r.created_at DESC");
            $myReviews->execute([userId()]);
            $userReviews = $myReviews->fetchAll();
            ?>
            <?php if (empty($userReviews)): ?>
            <div style="text-align:center;padding:40px;background:var(--bg-secondary);border-radius:16px;">
                <p style="color:var(--text-muted);">You haven't written any reviews yet. Complete a booking and leave a review!</p>
            </div>
            <?php else: ?>
            <?php foreach ($userReviews as $r): ?>
            <div class="review-card">
                <div class="review-header">
                    <div class="review-author">
                        <div style="font-size:1.5rem;"><?php echo bikeEmoji('sports'); ?></div>
                        <div>
                            <div class="review-name"><?php echo e($r['bike_name']); ?></div>
                            <div class="review-date"><?php echo date('M d, Y', strtotime($r['created_at'])); ?></div>
                        </div>
                    </div>
                    <?php echo getRatingStars($r['rating']); ?>
                </div>
                <?php if ($r['title']): ?>
                <div class="review-title"><?php echo e($r['title']); ?></div>
                <?php endif; ?>
                <div class="review-comment"><?php echo e($r['comment']); ?></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Live Tracking Tab -->
        <div id="tracking" class="dashboard-tab-content">
            <?php
            $activeRides = array_filter($bookings, fn($b) => $b['booking_status'] === 'Approved');
            if (empty($activeRides)):
            ?>
            <div style="text-align:center;padding:60px 20px;background:var(--bg-secondary);border-radius:20px;border:1px solid var(--border-color);">
                <div style="font-size:4rem;margin-bottom:16px;">&#128833;</div>
                <h3>No active rides to track</h3>
                <p style="color:var(--text-secondary);">Book a bike to see live tracking here</p>
            </div>
            <?php else: ?>
            <?php foreach ($activeRides as $ride): ?>
            <div style="margin-bottom:32px;">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                    <span style="font-size:2rem;"><?php echo bikeEmoji($ride['category']); ?></span>
                    <div>
                        <h3 style="font-weight:700;"><?php echo e($ride['bike_name']); ?></h3>
                        <span class="status-badge status-<?php echo $ride['status']; ?>"><?php echo ucfirst($ride['status']); ?></span>
                    </div>
                </div>
                <?php
                $mapId = 'trackMap_' . $ride['bike_id'];
                $mapHeight = '350px';
                $bikeMarkers = [];
                $locStmt = $pdo->prepare("SELECT latitude, longitude FROM bike_locations WHERE bike_id = ?");
                $locStmt->execute([$ride['bike_id']]);
                $loc = $locStmt->fetch();
                if ($loc) {
                    $centerLat = (float)$loc['latitude'];
                    $centerLng = (float)$loc['longitude'];
                    $bikeMarkers[] = ['lat' => $centerLat, 'lng' => $centerLng, 'name' => $ride['bike_name'], 'status' => 'Live Location'];
                } else {
                    $centerLat = 12.9716;
                    $centerLng = 77.5946;
                }
                $zoom = 15;
                $showRoute = true;
                $trackingUrl = SITE_URL . '/api/get_location.php?bike_id=' . $ride['bike_id'];
                $bikeName = $ride['bike_name'];
                include __DIR__ . '/../components/map-widget.php';
                ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Review Modal -->
<div class="modal-overlay" id="reviewModal">
    <div class="modal" style="text-align:left;max-width:500px;">
        <h3 style="margin-bottom:20px;">&#9733; Write a Review</h3>
        <form action="<?php echo SITE_URL; ?>/dashboard/index.php" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="submit_review" value="1">
            <input type="hidden" name="booking_id" id="reviewBookingId">
            <input type="hidden" name="bike_id" id="reviewBikeId">
            
            <div style="margin-bottom:16px;">
                <strong id="reviewBikeName"></strong>
            </div>
            
            <div class="form-group">
                <label>Rating *</label>
                <div class="star-rating-input">
                    <input type="radio" name="rating" value="5" id="star5"><label for="star5">&#9733;</label>
                    <input type="radio" name="rating" value="4" id="star4"><label for="star4">&#9733;</label>
                    <input type="radio" name="rating" value="3" id="star3"><label for="star3">&#9733;</label>
                    <input type="radio" name="rating" value="2" id="star2"><label for="star2">&#9733;</label>
                    <input type="radio" name="rating" value="1" id="star1"><label for="star1">&#9733;</label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="review_title" class="form-control" placeholder="Summary of your experience">
            </div>
            
            <div class="form-group">
                <label>Comment</label>
                <textarea name="review_comment" class="form-control" rows="3" placeholder="Share your experience..."></textarea>
            </div>
            
            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary">Submit Review</button>
                <button type="button" class="btn btn-secondary" onclick="hideModal('reviewModal')">Cancel</button>
            </div>
        </form>
    </div>
</div>

<!-- Tracking Modal -->
<div class="modal-overlay" id="trackingModal">
    <div class="modal" style="text-align:left;max-width:600px;">
        <h3 style="margin-bottom:16px;">&#128833; Live Tracking</h3>
        <div id="trackingMapContainer"></div>
        <div style="margin-top:16px;display:flex;justify-content:flex-end;">
            <button type="button" class="btn btn-secondary" onclick="hideModal('trackingModal')">Close</button>
        </div>
    </div>
</div>

<script>
function showReviewModal(bookingId, bikeId, bikeName) {
    document.getElementById('reviewBookingId').value = bookingId;
    document.getElementById('reviewBikeId').value = bikeId;
    document.getElementById('reviewBikeName').textContent = bikeName;
    showModal('reviewModal');
}

function showTrackingModal(bikeId, bikeName) {
    const container = document.getElementById('trackingMapContainer');
    container.innerHTML = '<div id="modalTrackMap" style="height:350px;border-radius:12px;"></div>';
    showModal('trackingModal');
    setTimeout(() => initLiveTracking(bikeId, 'modalTrackMap'), 300);
}

// Handle tab switching via hash
function switchTab() {
    const hash = window.location.hash.replace('#', '') || 'bookings';
    document.querySelectorAll('.dashboard-tab-content').forEach(el => el.style.display = 'none');
    const target = document.getElementById(hash);
    if (target) target.style.display = 'block';
    document.querySelectorAll('.dash-tab').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('onclick').includes(hash));
    });
}
window.addEventListener('hashchange', switchTab);
document.addEventListener('DOMContentLoaded', switchTab);
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
