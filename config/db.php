<?php
/**
 * RideX - Database Configuration (PDO)
 * Production-grade connection with error handling
 */

require_once __DIR__ . '/env.php';

// Database configuration with environment variable fallbacks
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASSWORD', ''));
define('DB_NAME', env('DB_NAME', 'bike_rental'));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));

// Auto-create database if not exists
try {
    $pdo_temp = new PDO("mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET, DB_USER, DB_PASS);
    $pdo_temp->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    unset($pdo_temp);
} catch (PDOException $e) {
    // Ignore - will fail later anyway
}

// Site configuration with environment fallbacks
define('SITE_NAME', env('SITE_NAME', 'RideX'));
define('SITE_URL', env('SITE_URL', 'http://localhost/bikerental'));
define('SITE_EMAIL', env('SITE_EMAIL', 'noreply@ridex.com'));

// Stripe keys - load from environment, with placeholder defaults
define('STRIPE_PUBLIC_KEY', env('STRIPE_PUBLIC_KEY', 'pk_test_your_key_here'));
define('STRIPE_SECRET_KEY', env('STRIPE_SECRET_KEY', 'sk_test_your_key_here'));

// Session configuration
define('SESSION_LIFETIME', (int)env('SESSION_LIFETIME', 7200));

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Start secure session
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly'  => true,
        'samesite'  => 'Strict'
    ]);
    session_start();
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if current user is admin (from users table)
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Check if admin is logged in (from admins table)
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Get current admin ID
 */
function adminId() {
    return $_SESSION['admin_id'] ?? null;
}

/**
 * Get current admin username
 */
function adminUsername() {
    return $_SESSION['admin_username'] ?? '';
}

/**
 * Get current user ID
 */
function userId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user name
 */
function userName() {
    return $_SESSION['user_name'] ?? '';
}

/**
 * Redirect to a URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Sanitize output for XSS
 */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate CSRF token
 */
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Generate CSRF hidden input
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/**
 * Verify CSRF token
 */
function verify_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash message
 */
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Get average rating HTML
 */
function getRatingStars($rating, $size = '1rem') {
    $html = '<div class="rating-stars" style="font-size:' . $size . '">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<span class="star filled">&#9733;</span>';
        } elseif ($i - 0.5 <= $rating) {
            $html .= '<span class="star half">&#9733;</span>';
        } else {
            $html .= '<span class="star">&#9733;</span>';
        }
    }
    $html .= '</div>';
    return $html;
}

/**
 * Get bike category emoji
 */
function bikeEmoji($category) {
    $emojis = [
        'sports' => '&#127949;',
        'electric' => '&#9889;',
        'scooty' => '&#128690;',
        'cruiser' => '&#127949;',
        'commuter' => '&#128690;'
    ];
    return $emojis[$category] ?? '&#128690;';
}

/**
 * Check if bike is in user's wishlist
 */
function isInWishlist($bikeId) {
    global $pdo;
    if (!isLoggedIn()) return false;
    $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND bike_id = ?");
    $stmt->execute([userId(), $bikeId]);
    return $stmt->fetch() ? true : false;
}

/**
 * Send email (simulated - logs to database)
 */
function sendEmail($to, $subject, $body) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO email_log (user_id, email_to, subject, body, status) VALUES (?, ?, ?, ?, 'sent')");
        $stmt->execute([userId(), $to, $subject, $body]);
        // In production, use PHPMailer or similar here
        // mail($to, $subject, $body, "From: " . SITE_EMAIL);
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
