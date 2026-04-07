<?php
/**
 * RideX - Admin Logout Handler
 * FIXED: Proper session destruction and redirect
 */
require_once __DIR__ . '/../config/db.php';

// Clear admin-specific session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

// If no other session variables remain, destroy the session
if (empty($_SESSION['user_id']) && empty($_SESSION['role'])) {
    session_destroy();
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Redirect to admin login
header("Location: " . SITE_URL . "/admin/login.php");
exit();
?>