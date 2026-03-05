<?php
require_once 'includes/config.php';
include 'includes/header.php';

// Fetch featured bikes (limit 4)
$stmt = $conn->query("SELECT * FROM bikes ORDER BY created_at DESC LIMIT 4");
$featured_bikes = $stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="hero-section text-center text-white">
    <div class="container" data-aos="fade-up">
        <h1 class="display-2 fw-bold mb-4">THE POWER OF <span class="text-danger">DREAMS</span></h1>
        <p class="lead mb-5 fs-4">Experience the thrill of the ride with Honda's world-class engineering.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="bikes.php" class="btn btn-danger btn-lg px-5 py-3">EXPLORE BIKES</a>
            <a href="about.php" class="btn btn-outline-light btn-lg px-5 py-3">LEARN MORE</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-white">
    <div class="container py-5">
        <div class="row text-center">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-4">
                    <i class="fas fa-engine text-danger fs-1 mb-3"></i>
                    <h4 class="fw-bold">Powerful Engines</h4>
                    <p class="text-muted">High-performance engines designed for speed and reliability.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-4">
                    <i class="fas fa-gas-pump text-danger fs-1 mb-3"></i>
                    <h4 class="fw-bold">Fuel Efficiency</h4>
                    <p class="text-muted">Eco-friendly technology that gets you further with less fuel.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-4">
                    <i class="fas fa-shield-alt text-danger fs-1 mb-3"></i>
                    <h4 class="fw-bold">Advanced Safety</h4>
                    <p class="text-muted">Modern safety features to keep you secure on every journey.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Bikes -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold"><span class="text-danger">Featured</span> Bikes</h2>
            <p class="text-muted">Choose your favorite Honda and start your journey today.</p>
        </div>
        
        <div class="row g-4">
            <?php foreach($featured_bikes as $bike): ?>
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card h-100 border-0 p-3">
                        <img src="https://via.placeholder.com/300x200?text=<?php echo $bike['name']; ?>" class="card-img-top rounded" alt="<?php echo $bike['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?php echo $bike['name']; ?></h5>
                            <p class="card-text text-muted mb-2"><?php echo $bike['model']; ?> | <?php echo $bike['capacity']; ?></p>
                            <h5 class="text-danger fw-bold mb-3">Rs. <?php echo number_format($bike['price']); ?></h5>
                            <a href="details.php?id=<?php echo $bike['id']; ?>" class="btn btn-outline-danger w-100">VIEW DETAILS</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="bikes.php" class="btn btn-danger btn-lg px-5">VIEW ALL BIKES</a>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-5 bg-white overflow-hidden">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Customer <span class="text-danger">Reviews</span></h2>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-left">
                <div class="card p-4 h-100 border text-center">
                    <p class="text-muted">"The CD70 is truly the fuel king. I've been using it for years, and it never disappoints."</p>
                    <h6 class="fw-bold mb-0">Ahmed Ali</h6>
                    <small class="text-danger">Verified Customer</small>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up">
                <div class="card p-4 h-100 border text-center">
                    <p class="text-muted">"Honda CG125 power is unmatched. The sound and pickup are just amazing."</p>
                    <h6 class="fw-bold mb-0">Zaid Khan</h6>
                    <small class="text-danger">Verified Customer</small>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-right">
                <div class="card p-4 h-100 border text-center">
                    <p class="text-muted">"Excellent service at the showroom. The CB150F is a beast with great comfort."</p>
                    <h6 class="fw-bold mb-0">Sara Sheikh</h6>
                    <small class="text-danger">Verified Customer</small>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
