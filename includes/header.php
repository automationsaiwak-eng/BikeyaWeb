<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Honda Bike Showroom</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-black sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>">
            <img src="<?php echo BASE_URL; ?>images/logo.png" alt="Honda" width="40" class="me-2" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/7/7b/Honda_Logo.svg/1024px-Honda_Logo.svg.png'">
            <span class="fw-bold">HONDA<span class="text-danger">BIKE</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link px-3" href="<?php echo BASE_URL; ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="<?php echo BASE_URL; ?>bikes.php">Bikes</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="<?php echo BASE_URL; ?>about.php">About</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle btn btn-danger text-white px-4 ms-lg-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> Dashboard
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <?php if($_SESSION['role'] == 'admin'): ?>
                                <li><a class="dropdown-item py-2" href="<?php echo BASE_URL; ?>admin/index.php"><i class="fas fa-cog me-2"></i>Admin Panel</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item py-2" href="<?php echo BASE_URL; ?>dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>User Dashboard</a></li>
                                <li><a class="dropdown-item py-2" href="<?php echo BASE_URL; ?>cart.php"><i class="fas fa-shopping-cart me-2"></i>My Cart</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="<?php echo BASE_URL; ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3"><a class="nav-link btn btn-outline-danger px-4" href="<?php echo BASE_URL; ?>login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
