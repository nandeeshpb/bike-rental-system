<?php
/**
 * RideX - Register Page (Upgraded)
 */
$pageTitle = 'Create Account';
require_once 'config/db.php';

if (isLoggedIn()) redirect('index.php');

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid session. Please try again.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
            $error = 'Please fill in all required fields.';
        } elseif (strlen($name) < 2) {
            $error = 'Name must be at least 2 characters.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = 'An account with this email already exists.';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                // FIXED: Remove role column - not in database schema
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
                
                if ($stmt->execute([$name, $email, $phone ?? '', $hashed])) {
                    $userId = $pdo->lastInsertId();
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['role'] = 'user';
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    
                    sendEmail($email, 'Welcome to RideX!', "Hi $name,\n\nWelcome to RideX! Your account has been created successfully.\n\nHappy riding!");
                    set_flash('success', 'Account created successfully! Welcome to RideX.');
                    redirect('index.php');
                } else {
                    $error = 'Registration failed. Please try again.';
                }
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
            <h2>Create Account</h2>
            <p>Join RideX and start your journey</p>
        </div>
        
        <?php if ($error): ?>
        <div class="alert alert-danger">&#9888; <?php echo e($error); ?></div>
        <?php endif; ?>
        
        <form id="registerForm" action="register.php" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required minlength="2" value="<?php echo e($name); ?>">
                <span class="error-message">Name is required</span>
            </div>
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" required value="<?php echo e($email); ?>">
                <span class="error-message">Please enter a valid email</span>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+91 XXXXX XXXXX">
            </div>
            <div class="form-group">
                <label for="password">Password * <small style="color:var(--text-muted);">(min 6 chars)</small></label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required minlength="6">
                <span class="error-message">Password must be at least 6 characters</span>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password *</label>
                <input type="password" id="confirmPassword" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
                <span class="error-message">Passwords do not match</span>
            </div>
            <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Create Account &#10132;</button>
        </form>
        
        <div class="form-footer">
            Already have an account? <a href="login.php">Sign in</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
