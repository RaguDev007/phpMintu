<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

$page_title = "About Us - " . SITE_NAME;
?>

<div class="container mt-4">
    <h1 class="mb-4">About Us</h1>
    
    <div class="row">
        <div class="col-md-6">
            <img src="https://via.placeholder.com/600x400?text=About+Us" alt="About Us" class="img-fluid rounded mb-4">
        </div>
        <div class="col-md-6">
            <h2>Our Story</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam in dui mauris. Vivamus hendrerit arcu sed erat molestie vehicula. Sed auctor neque eu tellus rhoncus ut eleifend nibh porttitor.</p>
            <p>Ut in nulla enim. Phasellus molestie magna non est bibendum non venenatis nisl tempor. Suspendisse dictum feugiat nisl ut dapibus.</p>
            
            <h2 class="mt-4">Our Mission</h2>
            <p>Vestibulum auctor dapibus neque. Maecenas sed diam eget risus varius blandit sit amet non magna. Donec ullamcorper nulla non metus auctor fringilla.</p>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <h2>Our Team</h2>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <img src="https://via.placeholder.com/150?text=Team+1" class="rounded-circle mb-2" alt="Team Member">
                    <h4>John Doe</h4>
                    <p>CEO & Founder</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <img src="https://via.placeholder.com/150?text=Team+2" class="rounded-circle mb-2" alt="Team Member">
                    <h4>Jane Smith</h4>
                    <p>Marketing Director</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <img src="https://via.placeholder.com/150?text=Team+3" class="rounded-circle mb-2" alt="Team Member">
                    <h4>Mike Johnson</h4>
                    <p>Lead Developer</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>