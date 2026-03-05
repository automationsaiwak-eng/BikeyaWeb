<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'honda_bike_db');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    
    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL for links
define('BASE_URL', 'http://localhost/BikeyaWeb/');

/**
 * Helpful functions
 */

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        redirect(BASE_URL . 'login.php');
    }
}

function checkAdmin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        redirect(BASE_URL . 'index.php');
    }
}

function validateInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>
