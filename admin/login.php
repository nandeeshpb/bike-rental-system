<?php
/**
 * RideX - Admin Login Page
 * FIXED: Uses correct 'admin' table (not 'admins')
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = 'Admin Login';
require_once __DIR__ . '/../config/db.php';

// Redirect if already logged in as admin
if (isAdminLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid session. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Please fill in all fields.';
        } else {
            try {
                // FIXED: Use 'admin' table instead of 'admins'
                $stmt = $pdo->prepare("SELECT id, username, password FROM admin WHERE username = ?");
                $stmt->execute([$username]);
                $admin = $stmt->fetch();

                if (!$admin) {
                    $error = 'Invalid username or password.';
                    error_log("Admin login failed: No admin found for username '$username' from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                } elseif (!password_verify($password, $admin['password'])) {
                    $error = 'Invalid username or password.';
                    error_log("Admin login failed: Wrong password for admin '$username' from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                } else {
                    session_regenerate_id(true);

                    // Set admin session variables
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];

                    // Generate new CSRF token
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    set_flash('success', 'Welcome back, ' . htmlspecialchars($admin['username']) . '!');
                    redirect('dashboard.php');
                }
            } catch (PDOException $e) {
                $error = 'Database error. Please try again later.';
                error_log("Admin login database error: " . $e->getMessage());
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - RideX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/main.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/css/admin.css">
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a3e 0%, #0a0a1a 100%);
            padding: 24px;
        }
        .auth-container {
            width: 100%;
            max-width: 420px;
            background: rgba(18, 18, 42, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(108, 99, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }
        .auth-header { text-align: center; margin-bottom: 32px; }
        .auth-header h2 { 
            font-family: 'Poppins', sans-serif; 
            font-size: 1.8rem; 
            font-weight: 700; 
            color: #fff; 
            margin-bottom: 8px; 
        }
        .auth-header p { color: #94a3b8; font-size: 0.95rem; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; color: #e2e8f0; }
        .form-control {
            width: 100%;
            padding: 14px 16px;
            background: #1a1a3e;
            border: 2px solid rgba(108, 99, 255, 0.2);
            border-radius: 12px;
            font-size: 0.95rem;
            color: #fff;
            transition: all 0.3s;
        }
        .form-control:focus { border-color: #6c63ff; box-shadow: 0 0 0 4px rgba(108,99,255,0.15); }
        .form-control::placeholder { color: #64748b; }
        .alert {
            padding: 14px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert-danger { 
            background: rgba(239, 68, 68, 0.15); 
            border: 1px solid rgba(239, 68, 68, 0.3); 
            color: #ef4444; 
        }
        .btn-primary {
            width: 100%;
            padding: 14px 28px;
            background: linear-gradient(135deg, #6c63ff, #5a52d5);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 25px rgba(108, 99, 255, 0.4); 
        }
        .form-footer { 
            text-align: center; 
            margin-top: 24px; 
            font-size: 0.9rem; 
            color: #94a3b8; 
        }
        .form-footer a { color: #6c63ff; font-weight: 600; }
        .credentials-info {
            margin-top: 20px;
            padding: 12px;
            background: rgba(108, 99, 255, 0.1);
            border-radius: 8px;
            font-size: 0.8rem;
            color: #94a3b8;
            text-align: center;
        }
        .credentials-info code { 
            background: rgba(108, 99, 255, 0.2); 
            padding: 2px 6px; 
            border-radius: 4px; 
            color: #fff; 
        }
    </style>
</head>
<body>
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-header">
            <div style="font-size:3rem;margin-bottom:8px;">&#128690;</div>
            <h2>Admin Login</h2>
            <p>Sign in to access the admin dashboard</p>
        </div>
        
        <?php if ($error): ?>
        <div class="alert alert-danger">&#9888; <?php echo e($error); ?></div>
        <?php endif; ?>
        
        <form id="adminLoginForm" action="login.php" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Enter admin username" required value="<?php echo e($username); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter admin password" required>
            </div>
            <button type="submit" class="btn btn-primary">Sign In &#10132;</button>
        </form>
        
        <div class="form-footer">
            <a href="<?php echo SITE_URL; ?>/index.php">&larr; Back to RideX Website</a>
        </div>
        
        <div class="credentials-info">
            Default credentials:<br>
            Username: <code>admin</code> | Password: <code>admin123</code>
        </div>
    </div>
</div>

</body>
</html>
