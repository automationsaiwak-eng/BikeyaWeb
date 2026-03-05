<!-- Footer -->
<footer class="bg-black text-white pt-5 pb-4 mt-5">
    <div class="container text-center text-md-start">
        <div class="row">
            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold fw-bold text-danger">HONDA BIKE</h5>
                <p>Welcome to the official Honda Bike Showroom Management System. We provide the best quality bikes with premium service.</p>
            </div>
            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold fw-bold text-danger">Products</h5>
                <p><a href="<?php echo BASE_URL; ?>bikes.php" class="text-white text-decoration-none">CD 70</a></p>
                <p><a href="<?php echo BASE_URL; ?>bikes.php" class="text-white text-decoration-none">CG 125</a></p>
                <p><a href="<?php echo BASE_URL; ?>bikes.php" class="text-white text-decoration-none">CB 150F</a></p>
                <p><a href="<?php echo BASE_URL; ?>bikes.php" class="text-white text-decoration-none">Pridor</a></p>
            </div>
            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold fw-bold text-danger">Useful links</h5>
                <p><a href="<?php echo BASE_URL; ?>register.php" class="text-white text-decoration-none">Register</a></p>
                <p><a href="<?php echo BASE_URL; ?>login.php" class="text-white text-decoration-none">Login</a></p>
                <p><a href="<?php echo BASE_URL; ?>about.php" class="text-white text-decoration-none">About Us</a></p>
                <p><a href="<?php echo BASE_URL; ?>contact.php" class="text-white text-decoration-none">Contact</a></p>
            </div>
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold fw-bold text-danger">Contact</h5>
                <p><i class="fas fa-home me-3"></i> Karachi, Pakistan</p>
                <p><i class="fas fa-envelope me-3"></i> info@hondabike.com</p>
                <p><i class="fas fa-phone me-3"></i> +01 234 567 88</p>
            </div>
        </div>
        <hr class="mb-4">
        <div class="row align-items-center">
            <div class="col-md-7 col-lg-8">
                <p>© 2024 Copyright: <strong class="text-danger">Honda Bike Showroom</strong></p>
            </div>
            <div class="col-md-5 col-lg-4">
                <div class="text-center text-md-end">
                    <ul class="list-unstyled list-inline">
                        <li class="list-inline-item"><a href="#" class="btn-floating btn-sm text-white" style="font-size: 23px;"><i class="fab fa-facebook"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="btn-floating btn-sm text-white" style="font-size: 23px;"><i class="fab fa-twitter"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="btn-floating btn-sm text-white" style="font-size: 23px;"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS & Dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<!-- Custom JS -->
<script src="<?php echo BASE_URL; ?>js/main.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>
</body>
</html>
