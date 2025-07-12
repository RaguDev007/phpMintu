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

// Get current contact details
try {
    $stmt = $pdo->query("SELECT * FROM contact_details ORDER BY updated_at DESC LIMIT 1");
    $current_details = $stmt->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = 'Error loading current contact details: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = trim($_POST['company_name']);
    $contact_person = trim($_POST['contact_person']);
    $contact_number = trim($_POST['contact_number']);
    
    try {
        if ($current_details) {
            // Update existing record
            $stmt = $pdo->prepare("UPDATE contact_details SET company_name = ?, contact_person = ?, contact_number = ? WHERE id = ?");
            $stmt->execute([$company_name, $contact_person, $contact_number, $current_details['id']]);
        } else {
            // Insert new record
            $stmt = $pdo->prepare("INSERT INTO contact_details (company_name, contact_person, contact_number) VALUES (?, ?, ?)");
            $stmt->execute([$company_name, $contact_person, $contact_number]);
        }
        
        $success = 'Contact details updated successfully!';
        
        // Refresh current details
        $stmt = $pdo->query("SELECT * FROM contact_details ORDER BY updated_at DESC LIMIT 1");
        $current_details = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

$page_title = "Edit Contact Details - " . SITE_NAME;
require_once '../includes/header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Contact Details</h1>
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
            <form method="POST">
                <div class="mb-3">
                    <label for="company_name" class="form-label">Company Name</label>
                    <input type="text" class="form-control" id="company_name" name="company_name" 
                           value="<?php echo htmlspecialchars($current_details['company_name'] ?? SITE_NAME); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="contact_person" class="form-label">Contact Person</label>
                    <input type="text" class="form-control" id="contact_person" name="contact_person" 
                           value="<?php echo htmlspecialchars($current_details['contact_person'] ?? ''); ?>" required>
                </div>
                
                <div class="mb-3">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="text" class="form-control" id="contact_number" name="contact_number" 
                           value="<?php echo htmlspecialchars($current_details['contact_number'] ?? ''); ?>" required>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Update Details</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>