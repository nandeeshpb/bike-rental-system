<?php
/**
 * RideX - Homepage (Upgraded)
 */
$pageTitle = 'Home';
$pageDesc = 'Premium bike rental service. Rent sports bikes, electric motorcycles, and scooters at affordable prices.';
require_once 'config/db.php';

// Fetch featured bikes with average ratings
$stmt = $pdo->query("SELECT b.*, COALESCE(AVG(r.rating), 0) as avg_rating, COUNT(r.id) as total_ratings 
    FROM bikes b LEFT JOIN reviews r ON b.id = r.bike_id 
    WHERE b.available = 1 GROUP BY b.id ORDER BY avg_rating DESC LIMIT 6");
$featuredBikes = $stmt->fetchAll();

// Category counts
$catCounts = $pdo->query("SELECT category, COUNT(*) as cnt FROM bikes WHERE available = 1 GROUP BY category")->fetchAll(PDO::FETCH_KEY_PAIR);

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="pulse-dot"></span>
                Available 24/7 Across The City
            </div>
            <h1>
                Ride Your <span class="highlight">Dream Bike</span> Today
            </h1>
            <p class="hero-description">
                Premium sports bikes, electric rides, and scooters with live tracking, instant booking, 
                and doorstep delivery. Your adventure starts here.
            </p>
            <div class="hero-buttons">
                <a href="<?php echo SITE_URL; ?>/bikes.php" class="btn btn-primary btn-lg" style="background: linear-gradient(135deg, #fff, #f0f0ff); color: #6C63FF;">
                    Book Now &#10132;
                </a>
                <a href="#categories" class="btn btn-secondary btn-lg" style="border-color: rgba(255,255,255,0.3); color: #fff;">
                    Explore Bikes
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Happy Riders</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo count($featuredBikes); ?>+</div>
                    <div class="stat-label">Premium Bikes</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">4.9&#9733;</div>
                    <div class="stat-label">User Rating</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-image-wrapper">
                <div>&#127949;</div>
                <div class="hero-float-card card-1">
                    <div class="card-icon" style="font-size:1.5rem;">&#9889;</div>
                    <div class="card-text" style="font-weight:600;">Live Tracking</div>
                    <div class="card-sub" style="font-size:0.75rem;color:var(--text-muted);">Real-time GPS</div>
                </div>
                <div class="hero-float-card card-2">
                    <div class="card-icon" style="font-size:1.5rem;">&#127793;</div>
                    <div class="card-text" style="font-weight:600;">Eco Friendly</div>
                    <div class="card-sub" style="font-size:0.75rem;color:var(--text-muted);">Electric options</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="section" id="categories">
    <div class="container">
        <h2 class="section-title animate-on-scroll">Browse by Category</h2>
        <p class="section-subtitle animate-on-scroll">Choose from our wide range of premium rides</p>
        <div class="categories-grid">
            <a href="<?php echo SITE_URL; ?>/bikes.php?category=sports" class="category-card animate-on-scroll">
                <span class="category-icon">&#127949;</span>
                <h3 class="category-name">Sports Bikes</h3>
                <p class="category-count"><?php echo $catCounts['sports'] ?? 0; ?> bikes available</p>
            </a>
            <a href="<?php echo SITE_URL; ?>/bikes.php?category=electric" class="category-card animate-on-scroll">
                <span class="category-icon">&#9889;</span>
                <h3 class="category-name">Electric Bikes</h3>
                <p class="category-count"><?php echo $catCounts['electric'] ?? 0; ?> bikes available</p>
            </a>
            <a href="<?php echo SITE_URL; ?>/bikes.php?category=scooty" class="category-card animate-on-scroll">
                <span class="category-icon">&#128690;</span>
                <h3 class="category-name">Scooters</h3>
                <p class="category-count"><?php echo $catCounts['scooty'] ?? 0; ?> bikes available</p>
            </a>
            <a href="<?php echo SITE_URL; ?>/bikes.php?category=cruiser" class="category-card animate-on-scroll">
                <span class="category-icon">&#127949;</span>
                <h3 class="category-name">Cruisers</h3>
                <p class="category-count"><?php echo $catCounts['cruiser'] ?? 0; ?> bikes available</p>
            </a>
        </div>
    </div>
</section>

<!-- Featured Bikes -->
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <h2 class="section-title animate-on-scroll">Top Rated Bikes</h2>
        <p class="section-subtitle animate-on-scroll">Handpicked premium rides loved by our community</p>
        <div class="bikes-grid">
            <?php foreach ($featuredBikes as $bike): ?>
                <?php $b = $bike; include 'components/bike-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center; margin-top:40px;">
            <a href="<?php echo SITE_URL; ?>/bikes.php" class="btn btn-secondary btn-lg animate-on-scroll">View All Bikes &#10132;</a>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="section">
    <div class="container">
        <h2 class="section-title animate-on-scroll">How It Works</h2>
        <p class="section-subtitle animate-on-scroll">Renting a bike is as easy as 1-2-3-4</p>
        <div class="steps-grid">
            <div class="step-card animate-on-scroll">
                <div class="step-number">1</div>
                <div class="step-icon">&#128269;</div>
                <h3 class="step-title">Browse & Choose</h3>
                <p class="step-desc">Explore our collection and find your perfect ride</p>
            </div>
            <div class="step-card animate-on-scroll">
                <div class="step-number">2</div>
                <div class="step-icon">&#128197;</div>
                <h3 class="step-title">Select Dates</h3>
                <p class="step-desc">Pick your booking and return dates with our calendar</p>
            </div>
            <div class="step-card animate-on-scroll">
                <div class="step-number">3</div>
                <div class="step-icon">&#128179;</div>
                <h3 class="step-title">Pay Securely</h3>
                <p class="step-desc">Complete payment via Stripe or Razorpay</p>
            </div>
            <div class="step-card animate-on-scroll">
                <div class="step-number">4</div>
                <div class="step-icon">&#128690;</div>
                <h3 class="step-title">Ride & Track</h3>
                <p class="step-desc">Pick up your bike and track it live on the map</p>
            </div>
        </div>
    </div>
</section>

<!-- Live Map Preview -->
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <h2 class="section-title animate-on-scroll">Find Bikes Near You</h2>
        <p class="section-subtitle animate-on-scroll">Live locations of available bikes in your area</p>
        <?php
        $bikeMarkers = [];
        $locStmt = $pdo->query("SELECT bl.*, b.name, b.category FROM bike_locations bl JOIN bikes b ON bl.bike_id = b.id WHERE b.available = 1");
        while ($loc = $locStmt->fetch()) {
            $bikeMarkers[] = [
                'lat' => (float)$loc['latitude'],
                'lng' => (float)$loc['longitude'],
                'name' => $loc['name'],
                'status' => ucfirst($loc['category'])
            ];
        }
        $mapId = 'homeMap';
        $mapHeight = '450px';
        $centerLat = 12.9716;
        $centerLng = 77.5946;
        $zoom = 13;
        include 'components/map-widget.php';
        ?>
    </div>
</section>

<!-- Testimonials -->
<section class="section">
    <div class="container">
        <h2 class="section-title animate-on-scroll">What Riders Say</h2>
        <p class="section-subtitle animate-on-scroll">Trusted by hundreds of happy customers</p>
        <div class="testimonials-grid">
            <?php
            $reviewStmt = $pdo->query("SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC LIMIT 3");
            $reviews = $reviewStmt->fetchAll();
            foreach ($reviews as $rev):
            ?>
            <div class="testimonial-card animate-on-scroll">
                <div class="testimonial-stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span style="color: <?php echo $i < $rev['rating'] ? 'var(--warning)' : 'var(--border-color)'; ?>;">&#9733;</span>
                    <?php endfor; ?>
                </div>
                <p class="testimonial-text">"<?php echo e($rev['comment']); ?>"</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar"><?php echo strtoupper(substr($rev['user_name'], 0, 1)); ?></div>
                    <div>
                        <div class="testimonial-name"><?php echo e($rev['user_name']); ?></div>
                        <div class="testimonial-role"><?php echo e($rev['title'] ?? 'Verified Rider'); ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <h2 class="animate-on-scroll">Ready to Hit the Road?</h2>
        <p class="animate-on-scroll">Join 500+ happy riders. Book your bike today!</p>
        <a href="<?php echo SITE_URL; ?>/bikes.php" class="btn btn-lg animate-on-scroll">Browse Bikes &#10132;</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
