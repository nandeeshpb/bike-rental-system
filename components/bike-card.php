<?php
/**
 * RideX - Bike Card Component
 * Usage: include with $bike array set
 */
$inWishlist = isInWishlist($bike['id']);
$avgRating = $bike['avg_rating'] ?? 0;
$pricePerDay = $bike['price_per_day'] ?? ($bike['price'] ?? 0);
?>
<div class="bike-card animate-on-scroll" 
     data-id="<?php echo $bike['id']; ?>"
     data-name="<?php echo e($bike['name']); ?>"
     data-category="<?php echo e($bike['category']); ?>"
     data-price="<?php echo $pricePerDay; ?>">
    <div class="bike-card-image">
        <img src="<?php echo e($bike['image']); ?>" alt="<?php echo e($bike['name']); ?>" 
             style="width:100%;height:100%;object-fit:cover;"
             onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=\'bike-emoji\'><?php echo bikeEmoji($bike['category']); ?></span>';">
        <span class="bike-card-badge badge-<?php echo $bike['category']; ?>">
            <?php echo ucfirst($bike['category']); ?>
        </span>
        <?php if (isLoggedIn()): ?>
        <button class="wishlist-btn <?php echo $inWishlist ? 'active' : ''; ?>" 
                data-bike-id="<?php echo $bike['id']; ?>"
                onclick="toggleWishlist(<?php echo $bike['id']; ?>, this)"
                title="<?php echo $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist'; ?>">
            &#10084;
        </button>
        <?php endif; ?>
        <?php if (!$bike['available']): ?>
        <div class="unavailable-overlay">Currently Unavailable</div>
        <?php endif; ?>
    </div>
    <div class="bike-card-content">
        <div class="bike-card-meta">
            <?php if ($avgRating > 0): ?>
            <span class="bike-rating-mini">&#9733; <?php echo number_format($avgRating, 1); ?></span>
            <?php endif; ?>
        </div>
        <h3 class="bike-card-name"><?php echo e($bike['name']); ?></h3>
        <p class="bike-card-desc"><?php echo e(mb_strimwidth($bike['description'] ?? '', 0, 80, '...')); ?></p>
        <div class="bike-card-footer">
            <div class="bike-price">$<?php echo number_format($pricePerDay, 2); ?> <span>/ day</span></div>
            <a href="<?php echo SITE_URL; ?>/booking.php?bike_id=<?php echo $bike['id']; ?>" 
               class="btn btn-primary btn-sm <?php echo !$bike['available'] ? 'disabled' : ''; ?>">
                <?php echo $bike['available'] ? 'Rent Now' : 'Unavailable'; ?>
            </a>
        </div>
    </div>
</div>
