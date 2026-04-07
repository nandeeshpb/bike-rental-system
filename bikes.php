<?php
/**
 * RideX - Bikes Listing Page (Upgraded)
 */
$pageTitle = 'Our Bikes';
$pageDesc = 'Browse and rent from our collection of premium bikes.';
require_once 'config/db.php';

// Fetch bikes with ratings
$stmt = $pdo->query("SELECT b.*, COALESCE(AVG(r.rating), 0) as avg_rating, COUNT(r.id) as total_ratings 
    FROM bikes b LEFT JOIN reviews r ON b.id = r.bike_id 
    WHERE b.available = 1 GROUP BY b.id ORDER BY b.category, b.name");
$bikes = $stmt->fetchAll();

$selectedCategory = $_GET['category'] ?? 'all';

require_once 'includes/header.php';
?>

<section class="bikes-page">
    <div class="container">
        <div class="page-header">
            <h1>Our Bikes</h1>
            <p style="color: var(--text-secondary);">Find the perfect ride for your next adventure</p>
        </div>
        
        <!-- Search & Filter Bar -->
        <div class="search-filter-bar">
            <div class="search-box">
                <span class="search-icon">&#128269;</span>
                <input type="text" id="bikeSearch" placeholder="Search by name or brand...">
            </div>
            <select class="filter-select" id="categoryFilter">
                <option value="all" <?php echo $selectedCategory === 'all' ? 'selected' : ''; ?>>All Categories</option>
                <option value="sports" <?php echo $selectedCategory === 'sports' ? 'selected' : ''; ?>>Sports</option>
                <option value="electric" <?php echo $selectedCategory === 'electric' ? 'selected' : ''; ?>>Electric</option>
                <option value="scooty" <?php echo $selectedCategory === 'scooty' ? 'selected' : ''; ?>>Scooters</option>
                <option value="cruiser" <?php echo $selectedCategory === 'cruiser' ? 'selected' : ''; ?>>Cruisers</option>
                <option value="commuter" <?php echo $selectedCategory === 'commuter' ? 'selected' : ''; ?>>Commuter</option>
            </select>
            <select class="filter-select" id="priceFilter">
                <option value="all">All Prices</option>
                <option value="0-30">Under $30/day</option>
                <option value="30-80">$30 - $80/day</option>
                <option value="80-150">$80 - $150/day</option>
                <option value="150-99999">$150+/day</option>
            </select>
        </div>
        
        <!-- Bikes Grid -->
        <div class="bikes-grid">
            <?php foreach ($bikes as $bike): ?>
                <?php $b = $bike; include 'components/bike-card.php'; ?>
            <?php endforeach; ?>
        </div>
        
        <!-- No Results -->
        <div class="no-results" style="display: none;">
            <div class="no-results-icon">&#128533;</div>
            <h3>No bikes found</h3>
            <p>Try adjusting your search or filter criteria</p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
