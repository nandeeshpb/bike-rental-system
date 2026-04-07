<?php
/**
 * RideX - Shared Header Component
 * Glassmorphism navbar with dark mode, user menu
 */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$csrfToken = csrf_token();
$wishlistCount = 0;

if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM wishlist WHERE user_id = ?");
    $stmt->execute([userId()]);
    $wishlistCount = $stmt->fetch()['cnt'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' - ' : ''; ?>RideX</title>
    <meta name="description" content="<?php echo isset($pageDesc) ? e($pageDesc) : 'Premium bike rental service. Rent sports bikes, electric motorcycles, and scooters.'; ?>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Leaflet CSS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- Flatpickr for Calendar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/main.css">
    <?php if (isset($extraCSS)) echo $extraCSS; ?>
</head>
<body>

<!-- Preloader -->
<div class="preloader" id="preloader">
    <div class="loader-wrap">
        <div class="bike-loader">&#128690;</div>
        <div class="loader-bar"><div class="loader-progress"></div></div>
        <p>Loading RideX...</p>
    </div>
</div>

<!-- Toast Container -->
<div id="toastContainer" class="toast-container"></div>

<?php
// Display flash messages
$flash = get_flash();
if ($flash):
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    showToast('<?php echo addslashes($flash['message']); ?>', '<?php echo $flash['type']; ?>');
});
</script>
<?php endif; ?>

<!-- Navigation - Glassmorphism -->
<nav class="navbar glass-nav" id="mainNav">
    <div class="container">
        <a href="<?php echo SITE_URL; ?>/index.php" class="nav-logo">
            <span class="logo-icon">&#128690;</span>
            <span class="logo-text">Ride<span class="logo-accent">X</span></span>
        </a>
        
        <ul class="nav-links" id="navLinks">
            <li><a href="<?php echo SITE_URL; ?>/index.php" class="<?php echo $currentPage === 'index' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo SITE_URL; ?>/bikes.php" class="<?php echo $currentPage === 'bikes' ? 'active' : ''; ?>">Bikes</a></li>
            <?php if (isLoggedIn()): ?>
            <li><a href="<?php echo SITE_URL; ?>/dashboard/index.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'dashboard') !== false ? 'active' : ''; ?>">Dashboard</a></li>
            <?php endif; ?>
            <?php if (isAdminLoggedIn()): ?>
            <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'admin') !== false ? 'active' : ''; ?>">Admin</a></li>
            <?php endif; ?>
        </ul>
        
        <div class="nav-actions">
            <?php if (isLoggedIn()): ?>
            <a href="<?php echo SITE_URL; ?>/dashboard/index.php#wishlist" class="nav-icon-btn" title="Wishlist">
                <span>&#10084;</span>
                <?php if ($wishlistCount > 0): ?>
                <span class="badge-count"><?php echo $wishlistCount; ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>
            
            <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">
                <span class="toggle-sun">&#9728;</span>
                <span class="toggle-moon">&#9790;</span>
            </button>
            
            <?php if (isLoggedIn()): ?>
            <div class="user-menu" id="userMenu">
                <button class="user-menu-btn" id="userMenuBtn">
                    <div class="user-avatar-sm"><?php echo strtoupper(substr(userName(), 0, 1)); ?></div>
                    <span class="user-name-sm"><?php echo e(explode(' ', userName())[0]); ?></span>
                    <span class="dropdown-arrow">&#9662;</span>
                </button>
                <div class="user-dropdown" id="userDropdown">
                    <div class="dropdown-header">
                        <div class="dropdown-avatar"><?php echo strtoupper(substr(userName(), 0, 1)); ?></div>
                        <div>
                            <div class="dropdown-name"><?php echo e(userName()); ?></div>
                            <div class="dropdown-email"><?php echo e($_SESSION['user_email'] ?? ''); ?></div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo SITE_URL; ?>/dashboard/index.php" class="dropdown-item">&#128200; Dashboard</a>
                    <a href="<?php echo SITE_URL; ?>/dashboard/index.php#bookings" class="dropdown-item">&#128197; My Bookings</a>
                    <a href="<?php echo SITE_URL; ?>/dashboard/index.php#wishlist" class="dropdown-item">&#10084; Wishlist</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?php echo SITE_URL; ?>/php/logout.php" class="dropdown-item logout">&#128682; Logout</a>
                </div>
            </div>
            <?php else: ?>
            <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-secondary btn-sm">Login</a>
            <a href="<?php echo SITE_URL; ?>/register.php" class="btn btn-primary btn-sm">Sign Up</a>
            <?php endif; ?>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</nav>

<main class="main-content">
