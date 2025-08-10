<?php
$pageTitle = 'Contact Us';
require_once 'includes/header.php';


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $subject = sanitizeInput($_POST['subject']);
    $message = sanitizeInput($_POST['message']);
    
    // Here you would typically send an email or save to database
    showAlert('Thank you for your message! We will get back to you soon.');
}
?>

<div class="container py-4">
    <div class="text-center mb-5">
        <h1 class="fw-bold">Contact Us</h1>
        <p class="text-muted fs-5">We'd love to hear from you. Get in touch with us for any queries.</p>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <h2 class="fw-bold mb-4">Get in Touch</h2>
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="contact.php">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4">Our Information</h2>
            <div class="row g-4">
                <div class="col-12">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Address</h5>
                            <p class="text-muted">123 Tech Street, Silicon Valley, CA 94000</p>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                            <i class="fas fa-envelope fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Email</h5>
                            <a href="mailto:support@hungbando.com" class="text-muted text-decoration-none">support@hungbando.com</a>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0 bg-primary bg-opacity-10 text-primary p-3 rounded-circle me-3">
                            <i class="fas fa-phone fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Phone</h5>
                            <p class="text-muted">+1 (234) 567-890</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>