<?php
require_once '../includes/config.php';
checkAdmin();

$stmt = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();

include 'header.php';
?>

<h2 class="fw-bold mb-4">Contact <span class="text-danger">Messages</span></h2>

<div class="row g-4">
    <?php foreach($messages as $msg): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100 p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold text-danger mb-0"><?php echo $msg['name']; ?></h6>
                    <small class="text-muted"><?php echo date('d M', strtotime($msg['created_at'])); ?></small>
                </div>
                <p class="small text-muted mb-3"><i class="fas fa-envelope me-2"></i> <?php echo $msg['email']; ?></p>
                <div class="bg-light p-3 rounded-3" style="min-height: 100px;">
                    <p class="mb-0 small"><?php echo $msg['message']; ?></p>
                </div>
                <div class="mt-3 text-end">
                    <a href="mailto:<?php echo $msg['email']; ?>" class="btn btn-sm btn-outline-dark">Reply</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    
    <?php if(count($messages) == 0): ?>
        <div class="col-12 text-center py-5">
            <i class="fas fa-envelope-open fs-1 text-muted mb-3"></i>
            <h5>No messages yet.</h5>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
