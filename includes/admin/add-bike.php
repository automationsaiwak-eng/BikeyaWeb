<?php
require_once '../includes/config.php';
checkAdmin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_bike'])) {
    $name = validateInput($_POST['name']);
    $model = validateInput($_POST['model']);
    $capacity = validateInput($_POST['capacity']);
    $mileage = validateInput($_POST['mileage']);
    $price = validateInput($_POST['price']);
    $colors = validateInput($_POST['colors']);
    $description = validateInput($_POST['description']);
    $image = "default.jpg"; // Placeholder for actual upload logic

    if (empty($name) || empty($model) || empty($price)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO bikes (name, model, capacity, mileage, price, colors, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $model, $capacity, $mileage, $price, $colors, $description, $image]);
            redirect('manage-bikes.php?success=1');
        } catch (PDOException $e) {
            $error = "Failed to add bike. " . $e->getMessage();
        }
    }
}

include 'header.php';
?>

<div class="mb-4">
    <a href="manage-bikes.php" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Back to List</a>
    <h2 class="fw-bold mt-2">Add New <span class="text-danger">Bike</span></h2>
</div>

<div class="card border-0 shadow-sm p-4">
    <?php if($error): ?>
        <div class="alert alert-danger border-0"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Bike Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Honda CD70 Dream" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Model Year *</label>
                <input type="text" name="model" class="form-control" placeholder="e.g. 2024" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Engine Capacity</label>
                <input type="text" name="capacity" class="form-control" placeholder="e.g. 70cc">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Price (PKR) *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">Rs.</span>
                    <input type="number" name="price" class="form-control border-start-0" placeholder="0.00" required>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Mileage</label>
                <input type="text" name="mileage" class="form-control" placeholder="e.g. 60 km/L">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Available Colors</label>
                <input type="text" name="colors" class="form-control" placeholder="e.g. Red, Black, Blue">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Brief details about the bike..."></textarea>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label fw-bold">Bike Image</label>
                <input type="file" class="form-control border-0 bg-light">
                <small class="text-muted">Image upload simulated in this demo.</small>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" name="add_bike" class="btn btn-danger px-5 py-2">SAVE BIKE</button>
            <a href="manage-bikes.php" class="btn btn-outline-secondary px-5 py-2 ms-2">CANCEL</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
