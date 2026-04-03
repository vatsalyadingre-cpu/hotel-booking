<?php
$pageTitle = 'Register';
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) { header("Location: /index.php"); exit(); }

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email     = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone     = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm_password'];

    if (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'This email is already registered.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (full_name, email, phone, password, role) VALUES ('$full_name','$email','$phone','$hashed','customer')");
            $success = 'Account created! <a href="/login.php">Login now</a>';
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-wrap" style="padding:60px 0;">
    <div class="container">
        <div class="auth-card">
            <p class="section-label">Join LuxeStay</p>
            <h2>Create <em>Account</em></h2>
            <div class="divider-gold" style="margin:1rem 0 2rem;"></div>

            <?php if ($error): ?>
            <div class="alert-custom alert-error-custom mb-3"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
            <div class="alert-custom alert-success-custom mb-3"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="John Doe" required
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="+91 98765 43210"
                           value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                </div>
                <button type="submit" class="btn-gold w-100">Create Account</button>
            </form>
            <p style="text-align:center;margin-top:1.5rem;font-size:0.85rem;color:var(--text-light);">
                Already have an account? <a href="/login.php">Sign in</a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
