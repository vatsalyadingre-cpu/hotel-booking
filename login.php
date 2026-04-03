<?php
$pageTitle = 'Login';
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isLoggedIn()) { header("Location: /hotel_booking/index.php"); exit(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $redirect = ($user['role'] === 'admin') ? '/hotel_booking/admin/dashboard.php' : '/hotel_booking/index.php';
        header("Location: $redirect");
        exit();
    } else {
        $error = 'Invalid email or password.';
    }
}

include 'includes/header.php';
?>

<div class="auth-wrap">
    <div class="container">
        <div class="auth-card">
            <p class="section-label">Welcome Back</p>
            <h2>Guest <em>Login</em></h2>
            <div class="divider-gold" style="margin:1rem 0 2rem;"></div>

            <?php if ($error): ?>
            <div class="alert-custom alert-error-custom mb-3"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn-gold w-100">Sign In</button>
            </form>
            <p style="text-align:center;margin-top:1.5rem;font-size:0.85rem;color:var(--text-light);">
                New guest? <a href="/register.php">Create an account</a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
