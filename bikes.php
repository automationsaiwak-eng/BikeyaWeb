<?php
require_once 'includes/config.php';
include 'includes/header.php';

// Search and Filter Logic
$query = "SELECT * FROM bikes WHERE 1=1";
$params = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = validateInput($_GET['search']);
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if (isset($_GET['capacity']) && !empty($_GET['capacity'])) {
    $capacity = validateInput($_GET['capacity']);
    $query .= " AND capacity = ?";
    $params[] = $capacity;
}

if (isset($_GET['model']) && !empty($_GET['model'])) {
    $model = validateInput($_GET['model']);
    $query .= " AND model = ?";
    $params[] = $model;
}

if (isset($_GET['price_range']) && !empty($_GET['price_range'])) {
    if ($_GET['price_range'] == 'low') {
        $query .= " AND price < 200000";
    } elseif ($_GET['price_range'] == 'mid') {
        $query .= " AND price BETWEEN 200000 AND 400000";
    } elseif ($_GET['price_range'] == 'high') {
        $query .= " AND price > 400000";
    }
}

$stmt = $conn->prepare($query);
$stmt->execute($params);
$bikes = $stmt->fetchAll();

// Get unique capacities and models for filters
$capacities = $conn->query("SELECT DISTINCT capacity FROM bikes")->fetchAll(PDO::FETCH_COLUMN);
$models = $conn->query("SELECT DISTINCT model FROM bikes")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="bg-light py-4">
    <div class="container mt-5">
        <h2 class="fw-bold mb-4">Honda <span class="text-danger">Bikes Catalog</span></h2>
        
        <!-- Search & Filter Bar -->
        <div class="card p-4 border-0 shadow-sm mb-5">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Search Bike</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control mb-0" placeholder="e.g. CD70" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Capacity</label>
                    <select name="capacity" class="form-select border-0 bg-light p-2 rounded">
                        <option value="">All</option>
                        <?php foreach($capacities as $cap): ?>
                            <option value="<?php echo $cap; ?>" <?php echo (isset($_GET['capacity']) && $_GET['capacity'] == $cap) ? 'selected' : ''; ?>><?php echo $cap; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Model Year</label>
                    <select name="model" class="form-select border-0 bg-light p-2 rounded">
                        <option value="">All</option>
                        <?php foreach($models as $mod): ?>
                            <option value="<?php echo $mod; ?>" <?php echo (isset($_GET['model']) && $_GET['model'] == $mod) ? 'selected' : ''; ?>><?php echo $mod; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Price</label>
                    <select name="price_range" class="form-select border-0 bg-light p-2 rounded">
                        <option value="">All</option>
                        <option value="low" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == 'low') ? 'selected' : ''; ?>>Under 200k</option>
                        <option value="mid" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == 'mid') ? 'selected' : ''; ?>>200k - 400k</option>
                        <option value="high" <?php echo (isset($_GET['price_range']) && $_GET['price_range'] == 'high') ? 'selected' : ''; ?>>Above 400k</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger w-100 p-2"><i class="fas fa-filter me-1"></i> FILTER</button>
                    <a href="bikes.php" class="btn btn-outline-secondary ms-2 p-2"><i class="fas fa-sync"></i></a>
                </div>
            </form>
        </div>

        <!-- Bike Listing -->
        <div class="row g-4">
            <?php if(count($bikes) > 0): ?>
                <?php foreach($bikes as $bike): ?>
                    <div class="col-md-6 col-lg-3" data-aos="fade-up">
                        <div class="card h-100 border-0 p-3 shadow-sm">
                            <img src="https://via.placeholder.com/300x200?text=<?php echo $bike['name']; ?>" class="card-img-top rounded" alt="<?php echo $bike['name']; ?>">
                            <div class="card-body px-1">
                                <h5 class="card-title fw-bold mb-1"><?php echo $bike['name']; ?></h5>
                                <p class="small text-muted mb-2"><i class="fas fa-calendar-alt me-1"></i> Model: <?php echo $bike['model']; ?> | <i class="fas fa-bolt me-1"></i> <?php echo $bike['capacity']; ?></p>
                                <h5 class="text-danger fw-bold mb-3">Rs. <?php echo number_format($bike['price']); ?></h5>
                                <div class="d-grid gap-2">
                                    <a href="details.php?id=<?php echo $bike['id']; ?>" class="btn btn-outline-danger">VIEW DETAILS</a>
                                    <a href="cart.php?action=add&id=<?php echo $bike['id']; ?>" class="btn btn-danger">BUY NOW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-motorcycle fs-1 text-muted mb-3"></i>
                    <h3>No bikes found matching your criteria.</h3>
                    <p class="text-muted">Try adjusting your filters or search terms.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
