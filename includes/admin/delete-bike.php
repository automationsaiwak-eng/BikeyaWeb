<?php
require_once '../includes/config.php';
checkAdmin();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM bikes WHERE id = ?");
    if ($stmt->execute([$id])) {
        redirect('manage-bikes.php?success=1');
    } else {
        redirect('manage-bikes.php?error=1');
    }
} else {
    redirect('manage-bikes.php');
}
?>
