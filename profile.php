<?php
require_once 'includes/config.php';
checkLogin();

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch current user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = validateInput($_POST['full_name']);
    $phone = validateInput($_POST['phone']);
    $new_password = $_POST['new_password'];

    if (empty($full_name) || empty($phone)) {
        $error = "Full Name and Phone are required.";
    } else {
        try {
            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, password = ? WHERE id = ?");
                $stmt->execute([$full_name, $phone, $hashed_password, $user_id]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ? WHERE id = ?");
                $stmt->execute([$full_name, $phone, $user_id]);
            }
            $_SESSION['full_name'] = $full_name;
            $success = "Profile updated successfully!";
            // Update local user variable
            $user['full_name'] = $full_name;
            $user['phone'] = $phone;
        } catch (PDOException $e) {
            $error = "Update failed. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 p-4 text-center">
                <div class="mb-4">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px; font-size: 40px;">
                        <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                    </div>
                </div>
                <h4 class="fw-bold"><?php echo $user['full_name']; ?></h4>
                <p class="text-muted mb-4"><?php echo $user['email']; ?></p>
                <hr>
                <div class="list-group list-group-flush text-start">
                    <a href="dashboard.php" class="list-group-item list-group-item-action border-0 rounded mb-2">
                        <i class="fas fa-shopping-bag me-3"></i> My Orders
                    </a>
                    <a href="profile.php" class="list-group-item list-group-item-action border-0 active bg-danger rounded mb-2">
                        <i class="fas fa-user-edit me-3"></i> Edit Profile
                    </a>
                    <a href="logout.php" class="list-group-item list-group-item-action border-0 rounded text-danger">
                        <i class="fas fa-sign-out-alt me-3"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 p-4">
                <h5 class="fw-bold mb-4">Edit <span class="text-danger">Profile</span></h5>
                
                <?php if($success): ?>
                    <div class="alert alert-success border-0 rounded-3"><i class="fas fa-check-circle me-2"></i> <?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-danger border-0 rounded-3"><i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                            <small class="text-muted">Email cannot be changed.</small>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>" required>
                        </div>
                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold">New Password (Leave blank to keep current)</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Enter new password">
                        </div>
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-danger px-5 py-2">SAVE CHANGES</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
