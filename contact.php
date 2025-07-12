<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

$page_title = "Contact Us - " . SITE_NAME;

// Get contact details from database
$contact_details = [];
try {
    $stmt = $pdo->query("SELECT * FROM contact_details ORDER BY updated_at DESC LIMIT 1");
    $contact_details = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // If error, use default values
    $contact_details = [
        'company_name' => SITE_NAME,
        'contact_person' => 'Support Team',
        'contact_number' => '+123 456 7890'
    ];
}
?>

<div class="container mt-4">
    <h1 class="mb-4">Contact Us</h1>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="card-title">Our Information</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-building me-2"></i>
                            <strong>Company:</strong> <?php echo htmlspecialchars($contact_details['company_name']); ?>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-user me-2"></i>
                            <strong>Contact Person:</strong> <?php echo htmlspecialchars($contact_details['contact_person']); ?>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2"></i>
                            <strong>Phone:</strong> <?php echo htmlspecialchars($contact_details['contact_number']); ?>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2"></i>
                            <strong>Email:</strong> info@example.com
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Address:</strong> 123 Main Street, City, Country
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Business Hours</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</li>
                        <li class="mb-2"><strong>Saturday:</strong> 10:00 AM - 4:00 PM</li>
                        <li><strong>Sunday:</strong> Closed</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Send Us a Message</h3>
                    <form id="contactForm">
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">Our Location</h3>
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.215209179603!2d-73.98784492416444!3d40.74844097138971!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1686754587653!5m2!1sen!2sus" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>