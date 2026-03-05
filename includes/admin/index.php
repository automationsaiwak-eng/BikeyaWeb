<?php
require_once '../includes/config.php';
checkAdmin();

// Fetch statistics
$total_bikes = $conn->query("SELECT COUNT(*) FROM bikes")->fetchColumn();
$total_users = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_sales = $conn->query("SELECT SUM(total_price) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;

// Fetch recent orders
$recent_orders = $conn->query("
    SELECT o.*, u.full_name as user_name, b.name as bike_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN bikes b ON o.bike_id = b.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
")->fetchAll();

include 'header.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Bikes</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_bikes; ?></h2>
                </div>
                <div class="bg-light-danger p-3 rounded-circle" style="background: #ffe6e6;">
                    <i class="fas fa-motorcycle text-danger fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Users</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_users; ?></h2>
                </div>
                <div class="bg-light-info p-3 rounded-circle" style="background: #e6f7ff;">
                    <i class="fas fa-users text-primary fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Orders</h6>
                    <h2 class="fw-bold mb-0"><?php echo $total_orders; ?></h2>
                </div>
                <div class="bg-light-success p-3 rounded-circle" style="background: #e6fffa;">
                    <i class="fas fa-shopping-cart text-success fs-3"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card p-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-2">Total Revenue</h6>
                    <h2 class="fw-bold mb-0">Rs. <?php echo number_format($total_sales / 1000); ?>K</h2>
                </div>
                <div class="bg-light-warning p-3 rounded-circle" style="background: #fffbe6;">
                    <i class="fas fa-coins text-warning fs-3"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card p-4 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Recent <span class="text-danger">Orders</span></h5>
                <a href="manage-orders.php" class="btn btn-outline-danger btn-sm">View All Orders</a>
            </div>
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
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_orders as $order): ?>
                            <tr>
                                <td class="fw-bold">#ORD-<?php echo $order['id']; ?></td>
                                <td><?php echo $order['user_name']; ?></td>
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
                            </tr>
                        <?php endforeach; ?>
                        <?php if(count($recent_orders) == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
