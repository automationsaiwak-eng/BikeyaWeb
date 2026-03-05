<?php
require_once 'includes/config.php';
checkLogin();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $bike_id = (int)$_GET['id'];
    
    // Check if bike exists
    $stmt = $conn->prepare("SELECT id, name, price FROM bikes WHERE id = ?");
    $stmt->execute([$bike_id]);
    $bike = $stmt->fetch();
    
    if ($bike) {
        if (isset($_SESSION['cart'][$bike_id])) {
            $_SESSION['cart'][$bike_id]['quantity']++;
        } else {
            $_SESSION['cart'][$bike_id] = [
                'name' => $bike['name'],
                'price' => $bike['price'],
                'quantity' => 1
            ];
        }
    }
    redirect('cart.php');
}

// Remove from cart
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $bike_id = (int)$_GET['id'];
    if (isset($_SESSION['cart'][$bike_id])) {
        unset($_SESSION['cart'][$bike_id]);
    }
    redirect('cart.php');
}

// Clear cart
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = [];
    redirect('cart.php');
}

include 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <h2 class="fw-bold mb-4">My <span class="text-danger">Shopping Cart</span></h2>
    
    <?php if(empty($_SESSION['cart'])): ?>
        <div class="card p-5 text-center shadow-sm border-0" data-aos="fade-up">
            <i class="fas fa-shopping-cart fs-1 text-muted mb-3"></i>
            <h3>Your cart is empty!</h3>
            <p class="text-muted">Browse our bikes and add them to your cart to start your journey.</p>
            <div class="mt-3">
                <a href="bikes.php" class="btn btn-danger btn-lg px-5">EXPLORE BIKES</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8" data-aos="fade-right">
                <div class="card shadow-sm border-0 p-4">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="text-muted">
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $grand_total = 0;
                                foreach($_SESSION['cart'] as $id => $item): 
                                    $item_total = $item['price'] * $item['quantity'];
                                    $grand_total += $item_total;
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://via.placeholder.com/80x50?text=Bike" class="rounded me-3" alt="">
                                                <h6 class="fw-bold mb-0"><?php echo $item['name']; ?></h6>
                                            </div>
                                        </td>
                                        <td>Rs. <?php echo number_format($item['price']); ?></td>
                                        <td>
                                            <span class="fw-bold"><?php echo $item['quantity']; ?></span>
                                        </td>
                                        <td class="fw-bold">Rs. <?php echo number_format($item_total); ?></td>
                                        <td>
                                            <a href="cart.php?action=remove&id=<?php echo $id; ?>" class="text-danger"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="bikes.php" class="btn btn-outline-dark"><i class="fas fa-arrow-left me-2"></i> CONTINUE SHOPPING</a>
                        <a href="cart.php?action=clear" class="btn btn-link text-danger text-decoration-none fw-bold">CLEAR CART</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4" data-aos="fade-left">
                <div class="card shadow-sm border-0 p-4 bg-light">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">Rs. <?php echo number_format($grand_total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="fw-bold text-success">FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold">Total</h5>
                        <h5 class="fw-bold text-danger">Rs. <?php echo number_format($grand_total); ?></h5>
                    </div>
                    <a href="checkout.php" class="btn btn-danger btn-lg w-100 py-3">PROCEED TO CHECKOUT</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
