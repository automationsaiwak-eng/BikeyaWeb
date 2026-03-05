<?php
require_once '../includes/config.php';
checkAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Honda Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8f9fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #000; color: #fff; transition: all 0.3s; }
        .sidebar .nav-link { color: #adb5bd; padding: 15px 25px; border-radius: 0; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #cc0000; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .stat-card { transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        @media (max-width: 992px) {
            .sidebar { margin-left: -250px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="p-4 text-center border-bottom border-secondary mb-3">
        <h4 class="fw-bold mb-0">HONDA<span class="text-danger">ADMIN</span></h4>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link active" href="index.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="manage-bikes.php"><i class="fas fa-motorcycle me-2"></i> Manage Bikes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="manage-orders.php"><i class="fas fa-shopping-cart me-2"></i> Manage Orders</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="manage-users.php"><i class="fas fa-users me-2"></i> Manage Users</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="messages.php"><i class="fas fa-envelope me-2"></i> Messages</a>
        </li>
        <li class="nav-item mt-5 pt-5">
            <a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </li>
    </ul>
</div>

<div class="main-content">
    <nav class="navbar navbar-expand-lg navbar-light bg-white rounded-3 shadow-sm mb-4 px-4">
        <div class="container-fluid">
            <button class="btn btn-light d-lg-none" id="sidebarCollapse"><i class="fas fa-bars"></i></button>
            <span class="navbar-text ms-auto fw-bold">
                Welcome, <span class="text-danger"><?php echo $_SESSION['full_name']; ?></span>
            </span>
        </div>
    </nav>
