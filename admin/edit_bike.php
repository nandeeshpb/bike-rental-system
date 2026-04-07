<?php
/**
 * RideX - Admin Edit Bike
 */
$pageTitle = 'Edit Bike';
require_once __DIR__ . '/../config/db.php';
if (!isAdminLoggedIn()) redirect('login.php');

$bikeId = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT b.*, bl.latitude, bl.longitude FROM bikes b LEFT JOIN bike_locations bl ON b.id = bl.bike_id WHERE b.id = ?");
$stmt->execute([$bikeId]);
$bike = $stmt->fetch();
if (!$bike) redirect('manage_bikes.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $stmt = $pdo->prepare("UPDATE bikes SET name=?, category=?, price_per_day=?, image=?, description=?, available=? WHERE id=?");
        $stmt->execute([
            trim($_POST['name'] ?? ''), $_POST['category'] ?? '',
            (float)($_POST['price'] ?? 0), trim($_POST['image'] ?? ''),
            trim($_POST['description'] ?? ''),
            isset($_POST['available']) ? 1 : 0,
            $bikeId
        ]);
        $lat = (float)($_POST['latitude'] ?? 12.9716);
        $lng = (float)($_POST['longitude'] ?? 77.5946);
        $pdo->prepare("UPDATE bike_locations SET latitude=?, longitude=? WHERE bike_id=?")->execute([$lat, $lng, $bikeId]);
        set_flash('success', 'Bike updated successfully.');
        redirect('manage_bikes.php');
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>

<div class="admin-card">
    <div class="admin-card-header"><h3>&#9998; <?php echo e($bike['name']); ?></h3></div>
    <div style="padding:24px;">
        <form method="POST" style="max-width:700px;">
            <?php echo csrf_field(); ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Bike Name *</label>
                    <input type="text" name="name" class="form-control" required value="<?php echo e($bike['name']); ?>">
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" class="form-control" required>
                        <?php foreach (['sports','electric','scooty','cruiser','standard'] as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo $bike['category'] === $cat ? 'selected' : ''; ?>><?php echo ucfirst($cat); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Price/Day *</label>
                    <input type="number" name="price" class="form-control" required step="0.01" value="<?php echo $bike['price_per_day']; ?>">
                </div>
                <div class="form-group">
                    <label>Image URL</label>
                    <input type="url" name="image" class="form-control" value="<?php echo e($bike['image']); ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo e($bike['description']); ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="number" name="latitude" class="form-control" step="0.00000001" value="<?php echo $bike['latitude'] ?? 12.9716; ?>">
                </div>
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="number" name="longitude" class="form-control" step="0.00000001" value="<?php echo $bike['longitude'] ?? 77.5946; ?>">
                </div>
            </div>
            <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="available" <?php echo $bike['available'] ? 'checked' : ''; ?> style="width:18px;height:18px;">
                <label>Available</label>
            </div>
            <div style="display:flex;gap:12px;margin-top:20px;padding-top:20px;border-top:1px solid var(--border-color);">
                <button type="submit" class="btn btn-primary">Update Bike &#10003;</button>
                <a href="manage_bikes.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>