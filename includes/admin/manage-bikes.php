<?php
require_once '../includes/config.php';
checkAdmin();

// Toggle Bike Visibility or Delete logic could go here, but we'll focus on the list first
$stmt = $conn->query("SELECT * FROM bikes ORDER BY created_at DESC");
$bikes = $stmt->fetchAll();

$success = isset($_GET['success']) ? "Operation successful!" : "";
$error = isset($_GET['error']) ? "Something went wrong!" : "";

include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage <span class="text-danger">Bikes</span></h2>
    <a href="add-bike.php" class="btn btn-danger"><i class="fas fa-plus me-2"></i> Add New Bike</a>
</div>

<?php if($success): ?>
    <div class="alert alert-success border-0 shadow-sm mb-4"><?php echo $success; ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th width="80">Image</th>
                    <th>Bike Name</th>
                    <th>Model</th>
                    <th>Capacity</th>
                    <th>Price</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($bikes as $bike): ?>
                    <tr>
                        <td>
                            <img src="https://via.placeholder.com/60x40?text=Bike" class="rounded border" width="60" alt="">
                        </td>
                        <td>
                            <h6 class="fw-bold mb-0"><?php echo $bike['name']; ?></h6>
                            <small class="text-muted">ID: #B-<?php echo $bike['id']; ?></small>
                        </td>
                        <td><?php echo $bike['model']; ?></td>
                        <td><?php echo $bike['capacity']; ?></td>
                        <td class="fw-bold text-danger">Rs. <?php echo number_format($bike['price']); ?></td>
                        <td class="text-center">
                            <a href="edit-bike.php?id=<?php echo $bike['id']; ?>" class="btn btn-sm btn-outline-primary border-0 me-2" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="delete-bike.php?id=<?php echo $bike['id']; ?>" class="btn btn-sm btn-outline-danger border-0" title="Delete" onclick="return confirm('Are you sure you want to delete this bike?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(count($bikes) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">No bikes found in the database.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
