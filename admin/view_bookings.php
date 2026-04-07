<?php
/**
 * RideX - Admin View Bookings
 */
$pageTitle = 'Manage Bookings';
require_once __DIR__ . '/../config/db.php';
if (!isAdminLoggedIn()) redirect('login.php');

if (isset($_GET['status']) && isset($_GET['bid'])) {
    $newStatus = $_GET['status'];
    $bookingId = (int)$_GET['bid'];
    $valid = ['Pending', 'Approved', 'Completed', 'Cancelled'];
    if (in_array($newStatus, $valid)) {
        $pdo->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?")->execute([$newStatus, $bookingId]);
        set_flash('success', 'Booking status updated.');
    }
    redirect('view_bookings.php');
}

$filter = $_GET['filter'] ?? '';
$sql = "SELECT b.*, u.name as user_name, u.email as user_email, bk.name as bike_name, bk.category, bk.price_per_day as bike_price 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN bikes bk ON b.bike_id = bk.id 
    WHERE 1=1";
$params = [];
if (!empty($filter)) {
    $sql .= " AND b.booking_status = ?";
    $params[] = ucfirst($filter);
}
$sql .= " ORDER BY b.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<?php $flash = get_flash(); if ($flash): ?>
<div class="alert alert-success"><?php echo e($flash['message']); ?></div>
<?php endif; ?>

<div style="display:flex;gap:8px;margin-bottom:24px;">
    <a href="view_bookings.php" class="btn <?php echo empty($filter) ? 'btn-primary' : 'btn-secondary'; ?>">All</a>
    <a href="view_bookings.php?filter=pending" class="btn <?php echo $filter === 'pending' ? 'btn-primary' : 'btn-secondary'; ?>">Pending</a>
    <a href="view_bookings.php?filter=approved" class="btn <?php echo $filter === 'approved' ? 'btn-primary' : 'btn-secondary'; ?>">Approved</a>
    <a href="view_bookings.php?filter=completed" class="btn <?php echo $filter === 'completed' ? 'btn-primary' : 'btn-secondary'; ?>">Completed</a>
    <a href="view_bookings.php?filter=cancelled" class="btn <?php echo $filter === 'cancelled' ? 'btn-primary' : 'btn-secondary'; ?>">Cancelled</a>
</div>

<div class="admin-card">
    <div class="admin-card-header"><h3>Bookings (<?php echo count($bookings); ?>)</h3></div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Bike</th>
                    <th>Dates</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted);">No bookings found.</td></tr>
                <?php endif; ?>
                <?php foreach ($bookings as $b): ?>
                <?php
                    $start = strtotime($b['start_date']);
                    $end = strtotime($b['end_date']);
                    $days = max(1, ceil(($end - $start) / (60 * 60 * 24)));
                ?>
                <tr>
                    <td>#<?php echo $b['id']; ?></td>
                    <td>
                        <div style="font-weight:600;"><?php echo e($b['user_name']); ?></div>
                        <div style="font-size:0.8rem;color:var(--text-muted);"><?php echo e($b['user_email']); ?></div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span><?php echo bikeEmoji($b['category']); ?></span>
                            <span><?php echo e($b['bike_name']); ?></span>
                        </div>
                    </td>
                    <td>
                        <?php echo date('M d', $start); ?> - <?php echo date('M d, Y', $end); ?><br>
                        <small style="color:var(--text-muted);"><?php echo $days; ?> days</small>
                    </td>
                    <td style="font-weight:700;color:var(--primary);">$<?php echo number_format($b['total_price'], 2); ?></td>
                    <td><span class="status-badge status-<?php echo strtolower($b['booking_status']); ?>"><?php echo $b['booking_status']; ?></span></td>
                    <td>
                        <div class="action-btns">
                            <?php if ($b['booking_status'] === 'Pending'): ?>
                            <a href="view_bookings.php?status=Approved&bid=<?php echo $b['id']; ?>" class="action-btn view" title="Approve">&#10003;</a>
                            <a href="view_bookings.php?status=Cancelled&bid=<?php echo $b['id']; ?>" class="action-btn delete" title="Cancel" onclick="return confirm('Cancel?');">&#10005;</a>
                            <?php elseif ($b['booking_status'] === 'Approved'): ?>
                            <a href="view_bookings.php?status=Completed&bid=<?php echo $b['id']; ?>" class="action-btn edit" title="Complete">&#10003;</a>
                            <a href="view_bookings.php?status=Cancelled&bid=<?php echo $b['id']; ?>" class="action-btn delete" title="Cancel" onclick="return confirm('Cancel?');">&#10005;</a>
                            <?php else: ?>
                            <span style="font-size:0.8rem;color:var(--text-muted);">-</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>