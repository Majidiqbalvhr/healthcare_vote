<?php
include '../config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Overall Platform Summary
$total_smes = $conn->query("SELECT COUNT(*) AS total FROM smes")->fetch_assoc()['total'];
$total_products = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$total_areas = $conn->query("SELECT COUNT(*) AS total FROM areas")->fetch_assoc()['total'];
$total_residents = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_votes = $conn->query("SELECT COUNT(*) AS total FROM votes")->fetch_assoc()['total'];

// Product Statistics
$product_by_category = $conn->query("SELECT c.name, COUNT(p.id) as count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY count DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// Recent Voting Activity
$recent_votes = $conn->query("SELECT v.created_at, p.name as product_name, u.name as user_name FROM votes v JOIN products p ON v.product_id = p.id JOIN users u ON v.user_id = u.id ORDER BY v.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

// System Analytics
$active_smes = $conn->query("SELECT COUNT(*) AS total FROM smes WHERE is_active = 1")->fetch_assoc()['total'];
$active_residents = $conn->query("SELECT COUNT(*) AS total FROM users WHERE is_active = 1")->fetch_assoc()['total'];
$available_products = $conn->query("SELECT COUNT(*) AS total FROM products WHERE is_available = 1")->fetch_assoc()['total'];

// Most Active Area
$most_active_area = $conn->query("SELECT a.name, COUNT(v.id) as vote_count 
FROM areas a 
LEFT JOIN products p ON p.area_id = a.id 
LEFT JOIN votes v ON v.product_id = p.id 
GROUP BY a.id 
ORDER BY vote_count DESC LIMIT 1")->fetch_assoc();

// Top Category
$top_category = $conn->query("SELECT c.name, COUNT(v.id) as vote_count 
FROM categories c 
LEFT JOIN products p ON p.category_id = c.id 
LEFT JOIN votes v ON v.product_id = p.id 
GROUP BY c.id 
ORDER BY vote_count DESC LIMIT 1")->fetch_assoc();

// Areas with Most Activity
$active_areas = $conn->query("SELECT a.name, COUNT(v.id) as vote_count 
FROM areas a 
LEFT JOIN products p ON p.area_id = a.id 
LEFT JOIN votes v ON v.product_id = p.id 
GROUP BY a.id 
ORDER BY vote_count DESC LIMIT 2")->fetch_all(MYSQLI_ASSOC);

// Top Voted Businesses
$top_businesses = $conn->query("SELECT s.name, COUNT(v.id) as vote_count 
FROM smes s 
LEFT JOIN products p ON p.sme_id = s.id 
LEFT JOIN votes v ON v.product_id = p.id 
GROUP BY s.id 
ORDER BY vote_count DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);


// Fetch all SMEs
$sql = "SELECT * FROM smes";
$result = $conn->query($sql);
?>
<?php
$pageTitle = 'Home';
include 'layout/header.php';
?>
<div class="content">
<div class="container mt-2">
    <h4 class="fw-bold mb-4">Dashboard</h4>
    
    <!-- Overall Platform Summary -->
    <div class="row g-4 mb-5">
        <a href="<?= path('admin/sme') ?>" class="col-md-3 text-decoration-none">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total SMEs</p>
                    <h4 class="fw-bold"><?= $total_smes ?></h4>
                </div>
            </div>
        </a>

        <a href="<?= path('admin/resident') ?>" class="col-md-3 text-decoration-none">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Residents</p>
                    <h4 class="fw-bold"><?= $total_residents ?></h4>
                </div>
            </div>
        </a>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Products</p>
                    <h4 class="fw-bold"><?= $total_products ?></h4>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Votes</p>
                    <h4 class="fw-bold"><?= $total_votes ?></h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Business Analytics -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">📊 Business Analytics</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Most Active Area:</strong> <?= $most_active_area['name'] ?? 'N/A' ?> (<?= $most_active_area['vote_count'] ?? 0 ?> votes)</p>
                            <p><strong>Top Category:</strong> <?= $top_category['name'] ?? 'N/A' ?></p>
                        </div>
                        <div class="col-md-6">
                            <canvas id="businessChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Business Overview -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">🏢 Business Overview</h5>
                    <h6>Top Voted Businesses</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Business Name</th>
                                    <th>Total Votes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($top_businesses as $business): ?>
                                    <tr>
                                        <td><?= $business['name'] ?></td>
                                        <td><?= $business['vote_count'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="<?= path('admin/sme') ?>" class="btn btn-primary mt-3">View All Businesses</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Statistics -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">📊 Product Statistics</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Products by Category</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($product_by_category as $category): ?>
                                            <tr>
                                                <td><?= $category['name'] ?></td>
                                                <td><?= $category['count'] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">🕒 Recent Voting Activity</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Product</th>
                                    <th>Voter</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_votes as $vote): ?>
                                    <tr>
                                        <td><?= date('Y-m-d H:i', strtotime($vote['created_at'])) ?></td>
                                        <td><?= $vote['product_name'] ?></td>
                                        <td><?= $vote['user_name'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Analytics -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-4">⚙️ System Analytics</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h3><?= $active_smes ?>/<?= $total_smes ?></h3>
                                <p class="text-muted">Active SMEs</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h3><?= $active_residents ?>/<?= $total_residents ?></h3>
                                <p class="text-muted">Active Residents</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h3><?= $available_products ?>/<?= $total_products ?></h3>
                                <p class="text-muted">Available Products</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<script>
    document.querySelectorAll('.status-dropdown').forEach(dropdown => {
        dropdown.addEventListener('change', function () {
            let smeId = this.getAttribute('data-sme-id');
            let newStatus = this.value;

            fetch('update_sme_status.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'sme_id=' + smeId + '&status=' + newStatus
            })
                .then(response => response.text())
                .then(data => console.log(data))
                .catch(error => console.error('Error:', error));
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Business Chart
const businessCtx = document.getElementById('businessChart');

// Category Chart
const categoryCtx = document.getElementById('categoryChart');
new Chart(categoryCtx, {
    type: 'pie',
    data: {
        labels: [<?php echo implode(',', array_map(function($cat) { return '"' . $cat['name'] . '"'; }, $product_by_category)); ?>],
        datasets: [{
            data: [<?php echo implode(',', array_map(function($cat) { return $cat['count']; }, $product_by_category)); ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgba(54, 162, 235, 0.5)',
                'rgba(255, 206, 86, 0.5)',
                'rgba(75, 192, 192, 0.5)',
                'rgba(153, 102, 255, 0.5)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'right',
            },
            title: {
                display: true,
                text: 'Products by Category'
            }
        }
    }
});

// Business Chart
const ctx = businessCtx;
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php 
            $business_labels = array_map(function($business) { 
                return '"' . addslashes($business['name']) . '"'; 
            }, $top_businesses);
            echo implode(',', $business_labels);
        ?>],
        datasets: [{
            label: 'Votes per Business',
            data: [<?php 
                $vote_counts = array_map(function($business) { 
                    return $business['vote_count']; 
                }, $top_businesses);
                echo implode(',', $vote_counts);
            ?>],
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Number of Votes'
                }
            }
        }
    }
});
</script>
<?php include 'layout/footer.php' ?>

