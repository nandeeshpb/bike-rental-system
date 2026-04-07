<?php
/**
 * RideX - Admin Manage Users
 */
$pageTitle = 'Manage Users';
require_once __DIR__ . '/../config/db.php';
if (!isAdminLoggedIn()) redirect('login.php');

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    set_flash('success', 'User deleted.');
    redirect('manage_users.php');
}

$users = $pdo->query("SELECT u.*, COUNT(b.id) as booking_count, COALESCE(SUM(CASE WHEN b.booking_status != 'Cancelled' THEN b.total_price ELSE 0 END), 0) as total_spent 
    FROM users u LEFT JOIN bookings b ON u.id = b.user_id GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<?php $flash = get_flash(); if ($flash): ?>
<div class="alert alert-success"><?php echo e($flash['message']); ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header"><h3>All Users (<?php echo count($users); ?>)</h3></div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Bookings</th>
                    <th>Spent</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td>#<?php echo $u['id']; ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div class="user-avatar" style="width:36px;height:36px;font-size:0.9rem;"><?php echo strtoupper(substr($u['name'], 0, 1)); ?></div>
                            <span style="font-weight:600;"><?php echo e($u['name']); ?></span>
                        </div>
                    </td>
                    <td><?php echo e($u['email']); ?></td>
                    <td><?php echo e($u['phone'] ?? '-'); ?></td>
                    <td><?php echo $u['booking_count']; ?></td>
                    <td style="font-weight:600;">$<?php echo number_format($u['total_spent'], 2); ?></td>
                    <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="manage_users.php?delete=<?php echo $u['id']; ?>" class="action-btn delete" title="Delete" onclick="return confirm('Delete this user?');">&#128465;</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>