<?php
require_once '../includes/config.php';
require_once '../includes/db.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Admin Dashboard - " . SITE_NAME;
require_once '../includes/header.php';
?>

<div class="container mt-4">
    <h1 class="mb-4">Admin Dashboard</h1>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Ventures</h5>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM ventures");
                        $result = $stmt->fetch();
                        echo '<p class="card-text display-4">' . $result['total'] . '</p>';
                    } catch(PDOException $e) {
                        echo '<p class="card-text">Error loading data</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Active Ventures</h5>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT COUNT(*) as total FROM ventures WHERE status = 'Active'");
                        $result = $stmt->fetch();
                        echo '<p class="card-text display-4">' . $result['total'] . '</p>';
                    } catch(PDOException $e) {
                        echo '<p class="card-text">Error loading data</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Prize Value</h5>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT SUM(prize) as total FROM ventures");
                        $result = $stmt->fetch();
                        echo '<p class="card-text display-4">$' . number_format($result['total'], 2) . '</p>';
                    } catch(PDOException $e) {
                        echo '<p class="card-text">Error loading data</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Quick Actions</h5>
        </div>
        <div class="card-body">
            <div class="d-grid gap-2 d-md-flex">
                <a href="add_venture.php" class="btn btn-primary me-md-2">
                    <i class="fas fa-plus me-2"></i>Add New Venture
                </a>
                <a href="edit_contact.php" class="btn btn-secondary">
                    <i class="fas fa-edit me-2"></i>Edit Contact Details
                </a>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Recent Ventures</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Prize</th>
                            <th>Serve Number</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            $stmt = $pdo->query("SELECT * FROM ventures ORDER BY created_at DESC LIMIT 5");
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo '<tr>
                                        <td>' . htmlspecialchars($row['name']) . '</td>
                                        <td><span class="badge bg-' . ($row['status'] == 'Active' ? 'success' : 'warning') . '">' . htmlspecialchars($row['status']) . '</span></td>
                                        <td>$' . number_format($row['prize'], 2) . '</td>
                                        <td>' . htmlspecialchars($row['serve_number']) . '</td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-outline-primary">Edit</a>
                                        </td>
                                    </tr>';
                            }
                        } catch(PDOException $e) {
                            echo '<tr><td colspan="5" class="text-center">Error loading ventures</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>