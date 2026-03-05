<?php
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    redirect('bikes.php');
}

$id = validateInput($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM bikes WHERE id = ?");
$stmt->execute([$id]);
$bike = $stmt->fetch();

if (!$bike) {
    redirect('bikes.php');
}

include 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row g-5">
        <!-- Bike Image Section -->
        <div class="col-lg-6" data-aos="fade-right">
            <div class="card p-4 border-0 shadow-sm rounded-4">
                <img src="https://via.placeholder.com/600x400?text=<?php echo $bike['name']; ?>" class="img-fluid rounded-4" alt="<?php echo $bike['name']; ?>">
                <div class="row mt-4">
                    <div class="col-4">
                        <img src="https://via.placeholder.com/150x100?text=Side" class="img-fluid rounded border p-1" alt="bike side">
                    </div>
                    <div class="col-4">
                        <img src="https://via.placeholder.com/150x100?text=Front" class="img-fluid rounded border p-1" alt="bike front">
                    </div>
                    <div class="col-4">
                        <img src="https://via.placeholder.com/150x100?text=Back" class="img-fluid rounded border p-1" alt="bike back">
                    </div>
                </div>
            </div>
        </div>

        <!-- Bike Details Content -->
        <div class="col-lg-6" data-aos="fade-left">
            <div class="ps-lg-4">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php" class="text-danger">Home</a></li>
                        <li class="breadcrumb-item"><a href="bikes.php" class="text-danger">Bikes</a></li>
                        <li class="breadcrumb-item active"><?php echo $bike['name']; ?></li>
                    </ol>
                </nav>
                
                <h1 class="display-5 fw-bold mb-2"><?php echo $bike['name']; ?></h1>
                <p class="text-muted fw-bold mb-4">Model: <?php echo $bike['model']; ?> | Colors: <span class="text-danger"><?php echo $bike['colors']; ?></span></p>
                
                <h3 class="text-danger fw-bold mb-4 display-6">Rs. <?php echo number_format($bike['price']); ?></h3>
                
                <p class="fs-5 mb-5 text-muted"><?php echo $bike['description']; ?></p>
                
                <!-- Quick Specs Grid -->
                <div class="row g-4 mb-5 text-center">
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <i class="fas fa-bolt text-danger mb-2 fs-4"></i>
                            <h6 class="mb-0 fw-bold"><?php echo $bike['capacity']; ?></h6>
                            <small class="text-muted">Capacity</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <i class="fas fa-tachometer-alt text-danger mb-2 fs-4"></i>
                            <h6 class="mb-0 fw-bold"><?php echo $bike['mileage']; ?></h6>
                            <small class="text-muted">Mileage</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-light rounded-3">
                            <i class="fas fa-gear text-danger mb-2 fs-4"></i>
                            <h6 class="mb-0 fw-bold">Manual</h6>
                            <small class="text-muted">Transmission</small>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-3 d-md-flex">
                    <a href="cart.php?action=add&id=<?php echo $bike['id']; ?>" class="btn btn-danger btn-lg px-5 py-3 flex-grow-1"><i class="fas fa-shopping-cart me-2"></i> ADD TO CART</a>
                    <a href="checkout.php?id=<?php echo $bike['id']; ?>" class="btn btn-outline-dark btn-lg px-5 py-3 flex-grow-1">BUY NOW</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Specifications Table -->
    <div class="mt-5 pt-5" data-aos="fade-up">
        <h3 class="fw-bold mb-4 border-bottom pb-3">Technical <span class="text-danger">Specifications</span></h3>
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr class="bg-light">
                    <th width="30%">Engine Type</th>
                    <td>4-Stroke OHC Air Cooled</td>
                </tr>
                <tr>
                    <th>Bore & Stroke</th>
                    <td>50.0 x 49.5 mm</td>
                </tr>
                <tr class="bg-light">
                    <th>Compression Ratio</th>
                    <td>8.8:1</td>
                </tr>
                <tr>
                    <th>Clutch</th>
                    <td>Multiple Wet Plates</td>
                </tr>
                <tr class="bg-light">
                    <th>Ground Clearance</th>
                    <td>135mm</td>
                </tr>
                <tr>
                    <th>Fuel Capacity</th>
                    <td>9 Liters</td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
