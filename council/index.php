<?php
include '../config.php';
session_start();

// Check if council is logged in
if (!isset($_SESSION['council_id'])) {
    header("Location: login.php");
    exit();
}

$total_areas = $conn->query("SELECT COUNT(*) AS total FROM areas")->fetch_assoc()['total'];
?>
<?php
$pageTitle = 'Home';
include 'layout/header.php';
?>
<div class="content">

<div class="container mt-5">
    <h4 class="fw-bold">Dashboard</h4>
    <div class="row g-4">
        <a href="<?= path('council/area') ?>" class="col-md-3 text-decoration-none">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Areas</p>
                    <h4 class="fw-bold"><?= $total_areas ?></h4>
                </div>
            </div>
        </a>
    </div>
</div>
</div>
<?php include 'layout/footer.php' ?>