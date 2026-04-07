<?php
/**
 * RideX - Login Page (Fixed & Secured)
 * FIXED: Removed role column dependency from users table
 */
$pageTitle = 'Login';
require_once 'config/db.php';

if (isLoggedIn()) redirect('index.php');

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
                // FIXED: Don't select role - use default 'user'
                $stmt = $pdo->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if (!$user) {
                    $error = 'No account found with this email address.';
                    error_log("Login failed: No user found for email '$email' from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                } elseif (!password_verify($password, $user['password'])) {
                    $error = 'Incorrect password. Please try again.';
                    error_log("Login failed: Wrong password for email '$email' (user ID: {$user['id']}) from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                } else {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['role'] = 'user'; // Default role
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    $displayName = explode(' ', $user['name'])[0];
                    set_flash('success', 'Welcome back, ' . $displayName . '!');

                    $redirect = $_GET['redirect'] ?? 'index.php';
                    redirect($redirect);
                }
            } catch (PDOException $e) {
                $error = 'A system error occurred. Please try again later.';
                error_log("Login database error: " . $e->getMessage());
            }
        }
    }
}

require_once 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-header">
            <div style="font-size:3rem;margin-bottom:8px;">&#128690;</div>
            <h2>Welcome Back</h2>
            <p>Sign in to continue to RideX</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger">&#9888; <?php echo e($error); ?></div>
        <?php endif; ?>

        <form id="loginForm" action="login.php<?php echo isset($_GET['redirect']) ? '?redirect=' . e($_GET['redirect']) : ''; ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required value="<?php echo e($email); ?>">
                <span class="error-message">Please enter a valid email</span>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                <span class="error-message">Password is required</span>
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:0.9rem;cursor:pointer;">
                    <input type="checkbox" name="remember" style="width:16px;height:16px;"> Remember me
                </label>
                <a href="#" style="font-size:0.9rem;color:var(--primary);font-weight:600;">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Sign In &#10132;</button>
        </form>

        <div class="form-footer">
            Don't have an account? <a href="register.php">Create one</a>
        </div>

        <div style="margin-top:20px;padding:12px;background:var(--bg-tertiary);border-radius:8px;font-size:0.8rem;color:var(--text-muted);text-align:center;">
            Admin? <a href="<?php echo SITE_URL; ?>/admin/login.php" style="color:var(--primary);font-weight:600;">Click here to login</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
