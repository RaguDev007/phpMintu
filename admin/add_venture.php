<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $bio = trim($_POST['bio']);
    $prize = trim($_POST['prize']);
    $status = trim($_POST['status']);
    $serve_number = trim($_POST['serve_number']);
    
    // Handle file upload
    $main_picture = '';
    if (isset($_FILES['main_picture']) && $_FILES['main_picture']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/ventures/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_name = time() . '_' . basename($_FILES['main_picture']['name']);
        $target_path = $upload_dir . $file_name;
        
        // Check if image file is a actual image
        $check = getimagesize($_FILES['main_picture']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['main_picture']['tmp_name'], $target_path)) {
                $main_picture = 'assets/images/ventures/' . $file_name;
            } else {
                $error = 'Sorry, there was an error uploading your file.';
            }
        } else {
            $error = 'File is not an image.';
        }
    }
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO ventures (name, main_picture, bio, prize, status, serve_number) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $main_picture, $bio, $prize, $status, $serve_number]);
            
            $success = 'Venture added successfully!';
        } catch(PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

$page_title = "Add Venture - " . SITE_NAME;
require_once '../includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Add New Venture</h1>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="name" class="form-label">Venture Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                
                <div class="mb-3">
                    <label for="main_picture" class="form-label">Main Picture</label>
                    <input type="file" class="form-control" id="main_picture" name="main_picture" accept="image/*" required>
                    <div class="form-text">Upload a high-quality image for this venture.</div>
                </div>
                
                <div class="mb-3">
                    <label for="bio" class="form-label">Bio/Description</label>
                    <textarea class="form-control" id="bio" name="bio" rows="5" required></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="prize" class="form-label">Prize ($)</label>
                        <input type="number" class="form-control" id="prize" name="prize" step="0.01" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Active">Active</option>
                            <option value="Coming Soon">Coming Soon</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="serve_number" class="form-label">Serve Number</label>
                    <input type="number" class="form-control" id="serve_number" name="serve_number" required>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Add Venture</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>