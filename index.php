<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/header.php';

$page_title = "Home - " . SITE_NAME;
?>

<div class="container mt-4">
    <!-- Auto-scrolling Banner -->
    <div id="mainBanner" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainBanner" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://via.placeholder.com/1200x400?text=Banner+1" class="d-block w-100" alt="Banner 1">
            </div>
            <div class="carousel-item">
                <img src="https://via.placeholder.com/1200x400?text=Banner+2" class="d-block w-100" alt="Banner 2">
            </div>
            <div class="carousel-item">
                <img src="https://via.placeholder.com/1200x400?text=Banner+3" class="d-block w-100" alt="Banner 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainBanner" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainBanner" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Featured Ventures -->
    <section class="mt-5">
        <h2 class="text-center mb-4">Featured Ventures</h2>
        <div class="row">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM ventures ORDER BY created_at DESC LIMIT 3");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo '<div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <img src="' . htmlspecialchars($row['main_picture']) . '" class="card-img-top" alt="' . htmlspecialchars($row['name']) . '">
                                <div class="card-body">
                                    <h5 class="card-title">' . htmlspecialchars($row['name']) . '</h5>
                                    <p class="card-text">' . substr(htmlspecialchars($row['bio']), 0, 100) . '...</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-primary">' . htmlspecialchars($row['status']) . '</span>
                                        <span class="text-success fw-bold">$' . number_format($row['prize'], 2) . '</span>
                                    </div>
                                </div>
                            </div>
                        </div>';
                }
            } catch(PDOException $e) {
                echo '<div class="col-12"><div class="alert alert-danger">Error loading ventures: ' . $e->getMessage() . '</div></div>';
            }
            ?>
        </div>
    </section>
</div>

<?php
require_once 'includes/footer.php';
?>