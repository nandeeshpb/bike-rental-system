<?php
/**
 * RideX - Admin Login Page
 * 
 * Dedicated admin login portal. Redirects to admin/dashboard.php on success.
 * Uses the same authentication as the main login.php but with a distinct UI.
 */
require_once 'config/db.php';

if (isLoggedIn() && isAdmin()) redirect('admin/dashboard.php');
if (isLoggedIn() && !isAdmin()) redirect('index.php');

$pageTitle = 'Admin Login';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid session. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Please fill in all fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND role = 'admin'");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if (!$user) {
                    $error = 'No admin account found with this email.';
                    error_log("Admin login failed: No admin found for email '$email' from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                } elseif (!password_verify($password, $user['password'])) {
                    $error = 'Incorrect password.';
                    error_log("Admin login failed: Wrong password for admin '$email' from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                } else {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    redirect('admin/dashboard.php');
                }
            } catch (PDOException $e) {
                $error = 'A system error occurred. Please try again later.';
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
    <title>Admin Login - RideX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <style>
        .admin-login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);
            padding: 20px;
        }
        .admin-login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }
        .admin-login-card .logo {
            text-align: center;
            margin-bottom: 32px;
        }
        .admin-login-card .logo span {
            font-size: 3rem;
        }
        .admin-login-card .logo h1 {
            font-family: 'Inter', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            margin: 8px 0 4px;
        }
        .admin-login-card .logo .badge {
            display: inline-block;
            background: #4f46e5;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            letter-spacing: 1px;
        }
        .admin-login-card .form-group {
            margin-bottom: 20px;
        }
        .admin-login-card label {
            display: block;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 6px;
        }
        .admin-login-card input[type="email"],
        .admin-login-card input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 10px;
            color: #fff;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }
        .admin-login-card input:focus {
            border-color: #4f46e5;
        }
        .admin-login-card input::placeholder {
            color: rgba(255,255,255,0.3);
        }
        .admin-login-card .btn-login {
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .admin-login-card .btn-login:hover {
            background: #4338ca;
        }
        .admin-login-card .error-msg {
            background: rgba(220, 38, 38, 0.15);
            border: 1px solid rgba(220, 38, 38, 0.3);
            color: #fca5a5;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }
        .admin-login-card .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .admin-login-card .back-link a {
            color: rgba(255,255,255,0.5);
            font-size: 0.85rem;
            text-decoration: none;
        }
        .admin-login-card .back-link a:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="admin-login-page">
        <div class="admin-login-card">
            <div class="logo">
                <span>&#128690;</span>
                <h1>Ride<span style="color:#4f46e5">X</span></h1>
                <span class="badge">ADMIN PORTAL</span>
            </div>

            <?php if ($error): ?>
            <div class="error-msg">&#9888; <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="POST" action="admin_login.php">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <div class="form-group">
                    <label for="email">Admin Email</label>
                    <input type="email" id="email" name="email" placeholder="admin@ridex.com" required value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter admin password" required>
                </div>
                <button type="submit" class="btn-login">Access Admin Dashboard &#10132;</button>
            </form>

            <div class="back-link">
                <a href="index.php">&#8592; Back to Website</a>
            </div>
        </div>
    </div>
</body>
</html>
