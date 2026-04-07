<?php
/**
 * RideX - Admin Manage Bikes
 */
$pageTitle = 'Manage Bikes';
require_once __DIR__ . '/../config/db.php';
if (!isAdminLoggedIn()) redirect('login.php');

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM bikes WHERE id = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM bike_locations WHERE bike_id = ?")->execute([$id]);
    set_flash('success', 'Bike deleted.');
    redirect('manage_bikes.php');
}

$addError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_bike'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        $category = $_POST['category'] ?? '';
        $price = (float)($_POST['price'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $available = isset($_POST['available']) ? 1 : 0;
        $image = trim($_POST['image'] ?? 'https://images.unsplash.com/photo-1558980664-10e7170c3c0c?w=400');
        $lat = (float)($_POST['location_lat'] ?? 12.9716);
        $lng = (float)($_POST['location_lng'] ?? 77.5946);
        
        if (!empty($name) && !empty($category) && $price > 0) {
            $stmt = $pdo->prepare("INSERT INTO bikes (name, category, price_per_day, image, description, available) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category, $price, $image, $description, $available]);
            $bikeId = $pdo->lastInsertId();
            $pdo->prepare("INSERT INTO bike_locations (bike_id, latitude, longitude) VALUES (?, ?, ?)")->execute([$bikeId, $lat, $lng]);
            set_flash('success', 'Bike added successfully.');
            redirect('manage_bikes.php');
        } else {
            $addError = 'Please fill all required fields.';
        }
    }
}

$bikes = $pdo->query("SELECT b.*, COALESCE(AVG(r.rating), 0) as avg_rating FROM bikes b LEFT JOIN reviews r ON b.id = r.bike_id GROUP BY b.id ORDER BY b.created_at DESC")->fetchAll();

require_once __DIR__ . '/../includes/admin_header.php';
?>

<?php if ($addError): ?>
<div class="alert alert-danger"><?php echo e($addError); ?></div>
<?php endif; ?>

<?php $flash = get_flash(); if ($flash): ?>
<div class="alert alert-success"><?php echo e($flash['message']); ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="admin-card-header"><h3>&#10133; Add New Bike</h3></div>
    <div style="padding:24px;">
        <form method="POST" action="manage_bikes.php">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="add_bike" value="1">
            <div class="form-row">
                <div class="form-group">
                    <label>Bike Name *</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g., Kawasaki Ninja ZX-10R">
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" class="form-control" required>
                        <option value="">Select</option>
                        <option value="sports">Sports</option>
                        <option value="electric">Electric</option>
                        <option value="scooty">Scooty</option>
                        <option value="cruiser">Cruiser</option>
                        <option value="standard">Standard</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Price/Day ($) *</label>
                    <input type="number" name="price" class="form-control" required step="0.01" min="1">
                </div>
                <div class="form-group">
                    <label>Image URL</label>
                    <input type="url" name="image" class="form-control" placeholder="https://...">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Brief description..."></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="number" name="location_lat" class="form-control" step="0.00000001" value="12.9716">
                </div>
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="number" name="location_lng" class="form-control" step="0.00000001" value="77.5946">
                </div>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="available" checked style="width:18px;height:18px;">
                <label>Available for rent</label>
            </div>
            <button type="submit" class="btn btn-primary">Add Bike &#10003;</button>
        </form>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header"><h3>All Bikes (<?php echo count($bikes); ?>)</h3></div>
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bike</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bikes as $b): ?>
                <tr>
                    <td>#<?php echo $b['id']; ?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <span style="font-size:1.3rem;"><?php echo bikeEmoji($b['category']); ?></span>
                            <div>
                                <div style="font-weight:600;"><?php echo e($b['name']); ?></div>
                                <div style="font-size:0.8rem;color:var(--text-muted);"><?php echo e($b['category']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td><span class="status-badge status-confirmed"><?php echo ucfirst($b['category']); ?></span></td>
                    <td style="font-weight:700;color:var(--primary);">$<?php echo number_format($b['price_per_day'], 2); ?></td>
                    <td><span class="status-badge <?php echo $b['available'] ? 'status-confirmed' : 'status-cancelled'; ?>"><?php echo $b['available'] ? 'Available' : 'Unavailable'; ?></span></td>
                    <td>
                        <div class="action-btns">
                            <a href="edit_bike.php?id=<?php echo $b['id']; ?>" class="action-btn edit" title="Edit">&#9998;</a>
                            <a href="manage_bikes.php?delete=<?php echo $b['id']; ?>" class="action-btn delete" title="Delete" onclick="return confirm('Delete this bike?');">&#128465;</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>