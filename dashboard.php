<?php
require_once 'includes/config.php';
checkLogin();

$user_id = $_SESSION['user_id'];

// Fetch user profile
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch order history
$stmt = $conn->prepare("
    SELECT o.*, b.name as bike_name, b.image 
    FROM orders o 
    JOIN bikes b ON o.bike_id = b.id 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-lg-4" data-aos="fade-right">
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
                    <a href="dashboard.php" class="list-group-item list-group-item-action border-0 active bg-danger rounded mb-2">
                        <i class="fas fa-shopping-bag me-3"></i> My Orders
                    </a>
                    <a href="profile.php" class="list-group-item list-group-item-action border-0 rounded mb-2">
                        <i class="fas fa-user-edit me-3"></i> Edit Profile
                    </a>
                    <a href="logout.php" class="list-group-item list-group-item-action border-0 rounded text-danger">
                        <i class="fas fa-sign-out-alt me-3"></i> Logout
                    </a>
                </div>
            </div>
            
            <div class="card shadow-sm border-0 p-4 mt-4 bg-dark text-white">
                <h5 class="fw-bold mb-3">Honda Membership</h5>
                <p class="small text-muted">You are a valued member of the Honda family. Enjoy exclusive perks and priority service.</p>
                <a href="#" class="btn btn-outline-light btn-sm">VIEW BENEFITS</a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-8" data-aos="fade-left">
            <div class="card shadow-sm border-0 p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">My Recent <span class="text-danger">Orders</span></h5>
                    <span class="badge bg-danger rounded-pill"><?php echo count($orders); ?> Orders</span>
                </div>
                
                <?php if(count($orders) > 0): ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Bike</th>
                                    <th>Price</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://via.placeholder.com/60x40?text=Bike" class="rounded me-3" alt="">
                                                <div>
                                                    <h6 class="mb-0 fw-bold"><?php echo $order['bike_name']; ?></h6>
                                                    <small class="text-muted">Order #<?php echo $order['id']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-bold">Rs. <?php echo number_format($order['total_price']); ?></td>
                                        <td><?php echo date('d M, Y', strtotime($order['created_at'])); ?></td>
                                        <td>
                                            <?php if($order['status'] == 'pending'): ?>
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                            <?php elseif($order['status'] == 'completed'): ?>
                                                <span class="badge bg-success px-3 py-2 rounded-pill">Completed</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary px-3 py-2 rounded-pill">Cancelled</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fs-1 text-muted mb-3"></i>
                        <h5>No orders found.</h5>
                        <p class="text-muted">You haven't purchased any bikes yet.</p>
                        <a href="bikes.php" class="btn btn-danger mt-2">BROWSE BIKES</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 p-4 h-100">
                        <h6 class="fw-bold mb-3"><i class="fas fa-headset text-danger me-2"></i> Need Help?</h6>
                        <p class="small text-muted">If you have any issues with your order, contact our 24/7 support line.</p>
                        <a href="contact.php" class="btn btn-outline-danger btn-sm">CONTACT SUPPORT</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 p-4 h-100">
                        <h6 class="fw-bold mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i> Find Showroom</h6>
                        <p class="small text-muted">Locate the nearest Honda service center or showroom in your city.</p>
                        <a href="#" class="btn btn-outline-dark btn-sm">FIND NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
