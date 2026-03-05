<?php
require_once '../includes/config.php';
checkAdmin();

// Update status logic
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['action'];
    if (in_array($status, ['pending', 'completed', 'cancelled'])) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        redirect('manage-orders.php?success=1');
    }
}

$stmt = $conn->query("
    SELECT o.*, u.full_name as user_name, b.name as bike_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN bikes b ON o.bike_id = b.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();

include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Manage <span class="text-danger">Orders</span></h2>
    <span class="badge bg-danger rounded-pill px-3 py-2"><?php echo count($orders); ?> Total Orders</span>
</div>

<div class="card border-0 shadow-sm p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Bike</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                    <tr>
                        <td class="fw-bold">#ORD-<?php echo $order['id']; ?></td>
                        <td>
                            <h6 class="mb-0 fw-bold"><?php echo $order['user_name']; ?></h6>
                        </td>
                        <td><?php echo $order['bike_name']; ?></td>
                        <td class="fw-bold text-danger">Rs. <?php echo number_format($order['total_price']); ?></td>
                        <td>
                            <?php if($order['status'] == 'pending'): ?>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                            <?php elseif($order['status'] == 'completed'): ?>
                                <span class="badge bg-success px-3 py-2 rounded-pill">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-3 py-2 rounded-pill">Cancelled</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('d M, Y', strtotime($order['created_at'])); ?></td>
                        <td class="text-center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-outline-dark dropdown-toggle border-0" data-bs-toggle="dropdown">
                                    Update
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                    <li><a class="dropdown-item py-2" href="manage-orders.php?action=completed&id=<?php echo $order['id']; ?>"><i class="fas fa-check-circle text-success me-2"></i> Mark Completed</a></li>
                                    <li><a class="dropdown-item py-2" href="manage-orders.php?action=pending&id=<?php echo $order['id']; ?>"><i class="fas fa-clock text-warning me-2"></i> Set Pending</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-2 text-danger" href="manage-orders.php?action=cancelled&id=<?php echo $order['id']; ?>"><i class="fas fa-times-circle me-2"></i> Cancel Order</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
