<?php
require_once 'includes/config.php';
checkLogin();

if (empty($_SESSION['cart'])) {
    redirect('bikes.php');
}

$grand_total = 0;
foreach($_SESSION['cart'] as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    try {
        $conn->beginTransaction();
        
        $user_id = $_SESSION['user_id'];
        
        foreach($_SESSION['cart'] as $bike_id => $item) {
            $total_price = $item['price'] * $item['quantity'];
            
            $stmt = $conn->prepare("INSERT INTO orders (user_id, bike_id, total_price, status) VALUES (?, ?, ?, 'pending')");
            $stmt->execute([$user_id, $bike_id, $total_price]);
        }
        
        $conn->commit();
        $_SESSION['cart'] = [];
        $success = true;
    } catch (Exception $e) {
        $conn->rollBack();
        $error = "Failed to place order. " . $e->getMessage();
    }
}

include 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <?php if($success): ?>
        <div class="text-center py-5" data-aos="zoom-in">
            <i class="fas fa-check-circle text-success display-1 mb-4"></i>
            <h1 class="fw-bold">Order Placed Successfully!</h1>
            <p class="text-muted fs-5 mb-5">Thank you for choosing Honda. Your order has been registered and is being processed.</p>
            <a href="dashboard.php" class="btn btn-danger btn-lg px-5">VIEW MY ORDERS</a>
        </div>
    <?php else: ?>
        <h2 class="fw-bold mb-4">Check<span class="text-danger">out</span></h2>
        
        <div class="row g-4">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="card shadow-sm border-0 p-4">
                    <h5 class="fw-bold mb-4">Billing Information</h5>
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Full Name</label>
                                <input type="text" class="form-control" value="<?php echo $_SESSION['full_name']; ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="text" class="form-control" placeholder="Phone" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Shipping Address</label>
                                <textarea class="form-control" rows="3" placeholder="Enter complete address" required></textarea>
                            </div>
                        </div>
                        
                        <h5 class="fw-bold mt-4 mb-4">Payment Method</h5>
                        <div class="card p-3 border border-danger bg-light mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment" id="cod" checked>
                                <label class="form-check-label fw-bold" for="cod">
                                    Cash on Delivery (COD)
                                </label>
                                <p class="small text-muted mb-0">Pay with cash when your bike is delivered.</p>
                            </div>
                        </div>
                        
                        <button type="submit" name="place_order" class="btn btn-danger btn-lg w-100 py-3 mt-3">PLACE ORDER NOW</button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-5" data-aos="fade-left">
                <div class="card shadow-sm border-0 p-4">
                    <h5 class="fw-bold mb-4">Your Order</h5>
                    <ul class="list-group list-group-flush mb-4">
                        <?php foreach($_SESSION['cart'] as $item): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0 fw-bold"><?php echo $item['name']; ?></h6>
                                    <small class="text-muted">Quantity: <?php echo $item['quantity']; ?></small>
                                </div>
                                <span class="fw-bold">Rs. <?php echo number_format($item['price'] * $item['quantity']); ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center py-3">
                            <h5 class="fw-bold">Total</h5>
                            <h5 class="fw-bold text-danger">Rs. <?php echo number_format($grand_total); ?></h5>
                        </li>
                    </ul>
                    <div class="alert alert-info border-0 rounded-3">
                        <i class="fas fa-info-circle me-2"></i> By placing an order, you agree to Honda's Terms and Conditions.
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
