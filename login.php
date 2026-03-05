<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        redirect('admin/index.php');
    } else {
        redirect('dashboard.php');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = validateInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            
            if ($user['role'] == 'admin') {
                redirect('admin/index.php');
            } else {
                redirect('dashboard.php');
            }
        } else {
            $error = "Invalid email or password.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="auth-card card shadow p-4 mt-5 mb-5" data-aos="zoom-in">
        <h2 class="text-center fw-bold mb-4">Welcome <span class="text-danger">Back</span></h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <div class="text-end mb-3">
                <a href="forgot-password.php" class="text-muted text-decoration-none small">Forgot Password?</a>
            </div>
            <button type="submit" name="login" class="btn btn-danger w-100 py-2">LOGIN NOW</button>
        </form>
        
        <div class="text-center mt-4">
            <p>Don't have an account? <a href="register.php" class="text-danger fw-bold text-decoration-none">Register Here</a></p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
