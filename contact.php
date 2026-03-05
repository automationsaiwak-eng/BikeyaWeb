<?php
require_once 'includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $name = validateInput($_POST['name']);
    $email = validateInput($_POST['email']);
    $message = validateInput($_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all fields.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $success = "Your message has been sent successfully! We will get back to you soon.";
        } catch (PDOException $e) {
            $error = "Failed to send message. Please try again later.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row g-5">
        <div class="col-lg-5" data-aos="fade-right">
            <h2 class="fw-bold mb-4">Get in <span class="text-danger">Touch</span></h2>
            <p class="text-muted mb-5">Have a question or feedback? We'd love to hear from you. Fill out the form or reach us through our contact details.</p>
            
            <div class="d-flex mb-4">
                <div class="btn btn-danger btn-sm p-3 rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Our Location</h6>
                    <p class="text-muted small">Plot No. 1, Block A, City Road, Karachi, Pakistan</p>
                </div>
            </div>
            
            <div class="d-flex mb-4">
                <div class="btn btn-danger btn-sm p-3 rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-phone"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Call Us</h6>
                    <p class="text-muted small">+92 (21) 111-234-567</p>
                </div>
            </div>
            
            <div class="d-flex mb-4">
                <div class="btn btn-danger btn-sm p-3 rounded-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Email Address</h6>
                    <p class="text-muted small">support@honda.com.pk</p>
                </div>
            </div>

            <div class="mt-5 p-4 bg-light rounded-4">
                <h6 class="fw-bold mb-3">Service Hours</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Mon - Sat:</span>
                    <span class="small fw-bold">09:00 AM - 06:00 PM</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="small text-muted">Sun:</span>
                    <span class="small fw-bold">Closed</span>
                </div>
            </div>
        </div>

        <div class="col-lg-7" data-aos="fade-left">
            <div class="card shadow-sm border-0 p-4 p-md-5 rounded-4">
                <h4 class="fw-bold mb-4">Send us a <span class="text-danger">Message</span></h4>
                
                <?php if($success): ?>
                    <div class="alert alert-success border-0 rounded-3"><i class="fas fa-check-circle me-2"></i> <?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if($error): ?>
                    <div class="alert alert-danger border-0 rounded-3"><i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?></div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Your Message</label>
                        <textarea name="message" class="form-control" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn btn-danger btn-lg px-5 py-3 w-100 fw-bold">SEND MESSAGE</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
