<?php
/**
 * RideX - Admin Dashboard
 * FIXED: Proper session protection and correct include paths
 */
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/db.php';

if (!isAdminLoggedIn()) {
    redirect('login.php');
}

$adminName = adminUsername();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalBikes = $pdo->query("SELECT COUNT(*) FROM bikes")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE booking_status = 'Completed'")->fetchColumn();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="welcome-card">
    <h2>Welcome back, <?php echo e($adminName); ?>! &#128075;</h2>
    <p>Here's what's happening with your bike rental business today.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card-icon">&#128101;</div>
        <div class="stat-card-label">Total Users</div>
        <div class="stat-card-value"><?php echo number_format($totalUsers); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon">&#127949;</div>
        <div class="stat-card-label">Total Bikes</div>
        <div class="stat-card-value"><?php echo number_format($totalBikes); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon">&#128197;</div>
        <div class="stat-card-label">Total Bookings</div>
        <div class="stat-card-value"><?php echo number_format($totalBookings); ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon">&#128176;</div>
        <div class="stat-card-label">Total Revenue</div>
        <div class="stat-card-value">$<?php echo number_format($totalRevenue, 2); ?></div>
    </div>
</div>

<div style="margin-top:32px;">
    <h3 style="margin-bottom:20px;font-family:'Poppins',sans-serif;">Recent Bookings</h3>
    <?php
    $recentBookings = $pdo->query("SELECT b.*, u.name as user_name, bk.name as bike_name 
        FROM bookings b 
        JOIN users u ON b.user_id = u.id 
        JOIN bikes bk ON b.bike_id = bk.id 
        ORDER BY b.created_at DESC LIMIT 5")->fetchAll();
    ?>
    <?php if (empty($recentBookings)): ?>
    <div style="text-align:center;padding:40px;background:var(--bg-secondary);border-radius:16px;">
        <p style="color:var(--text-muted);">No bookings yet</p>
    </div>
    <?php else: ?>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Bike</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentBookings as $b): ?>
                <tr>
                    <td>#<?php echo $b['id']; ?></td>
                    <td><?php echo e($b['user_name']); ?></td>
                    <td><?php echo e($b['bike_name']); ?></td>
                    <td><span class="status-badge status-<?php echo strtolower($b['booking_status']); ?>"><?php echo $b['booking_status']; ?></span></td>
                    <td style="font-weight:600;color:var(--primary);">$<?php echo number_format($b['total_price'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>