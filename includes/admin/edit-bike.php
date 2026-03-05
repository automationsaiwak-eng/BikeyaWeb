<?php
require_once '../includes/config.php';
checkAdmin();

if (!isset($_GET['id'])) {
    redirect('manage-bikes.php');
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM bikes WHERE id = ?");
$stmt->execute([$id]);
$bike = $stmt->fetch();

if (!$bike) {
    redirect('manage-bikes.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_bike'])) {
    $name = validateInput($_POST['name']);
    $model = validateInput($_POST['model']);
    $capacity = validateInput($_POST['capacity']);
    $mileage = validateInput($_POST['mileage']);
    $price = validateInput($_POST['price']);
    $colors = validateInput($_POST['colors']);
    $description = validateInput($_POST['description']);

    try {
        $stmt = $conn->prepare("UPDATE bikes SET name = ?, model = ?, capacity = ?, mileage = ?, price = ?, colors = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $model, $capacity, $mileage, $price, $colors, $description, $id]);
        redirect('manage-bikes.php?success=1');
    } catch (PDOException $e) {
        $error = "Update failed. " . $e->getMessage();
    }
}

include 'header.php';
?>

<div class="mb-4">
    <a href="manage-bikes.php" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Back to List</a>
    <h2 class="fw-bold mt-2">Edit <span class="text-danger">Bike Detail</span></h2>
</div>

<div class="card border-0 shadow-sm p-4">
    <?php if($error): ?>
        <div class="alert alert-danger border-0"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Bike Name *</label>
                <input type="text" name="name" class="form-control" value="<?php echo $bike['name']; ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Model Year *</label>
                <input type="text" name="model" class="form-control" value="<?php echo $bike['model']; ?>" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Engine Capacity</label>
                <input type="text" name="capacity" class="form-control" value="<?php echo $bike['capacity']; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Price (PKR) *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">Rs.</span>
                    <input type="number" name="price" class="form-control border-start-0" value="<?php echo $bike['price']; ?>" required>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Mileage</label>
                <input type="text" name="mileage" class="form-control" value="<?php echo $bike['mileage']; ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-bold">Available Colors</label>
                <input type="text" name="colors" class="form-control" value="<?php echo $bike['colors']; ?>">
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="4"><?php echo $bike['description']; ?></textarea>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" name="update_bike" class="btn btn-danger px-5 py-2">UPDATE BIKE</button>
            <a href="manage-bikes.php" class="btn btn-outline-secondary px-5 py-2 ms-2">CANCEL</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
