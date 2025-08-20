<?php
$pageTitle = 'Dashboard | SME - Health Voting System';
include '../config.php';
session_start();

if (!isset($_SESSION['sme_id'])) {
    header("Location: login.php");
    exit();
}

$sme_id = $_SESSION['sme_id'];

// Fetch SME details
$sme_query = "SELECT name, is_active FROM smes WHERE id = ?";
$stmt = $conn->prepare($sme_query);
$stmt->bind_param('i', $sme_id);
$stmt->execute();
$sme = $stmt->get_result()->fetch_assoc();

// Fetch active products count
$active_products_query = "SELECT COUNT(*) as active_count FROM products WHERE sme_id = $sme_id AND is_available = 1";
$active_products = $conn->query($active_products_query)->fetch_assoc()['active_count'] ?? 0;

// Fetch total categories used by SME
$categories_query = "SELECT COUNT(DISTINCT category_id) as category_count FROM products WHERE sme_id = $sme_id";
$total_categories = $conn->query($categories_query)->fetch_assoc()['category_count'] ?? 0;

// Fetch recent votes (last 5)
$recent_votes_query = "SELECT v.created_at, p.name as product_name, u.name as user_name 
FROM votes v 
JOIN products p ON v.product_id = p.id 
JOIN users u ON v.user_id = u.id 
WHERE p.sme_id = $sme_id 
ORDER BY v.created_at DESC LIMIT 5";
$recent_votes = $conn->query($recent_votes_query);

// Fetch dynamic counts
$total_products = $conn->query("SELECT COUNT(*) AS total FROM products WHERE sme_id = $sme_id")->fetch_assoc()['total'];
$total_votes = $conn->query("SELECT COUNT(*) AS total FROM votes v JOIN products p ON v.product_id = p.id WHERE p.sme_id = $sme_id")->fetch_assoc()['total'];

// Fetch top area for this SME
$top_area_query = "SELECT a.name, COUNT(*) as vote_count 
FROM votes v 
JOIN products p ON v.product_id = p.id 
JOIN areas a ON p.area_id = a.id 
WHERE p.sme_id = $sme_id 
GROUP BY a.id 
ORDER BY vote_count DESC LIMIT 1";
$top_area = $conn->query($top_area_query)->fetch_assoc();

// Fetch ranked products for this SME
$sql = "SELECT * FROM ranked_products WHERE product_id IN (SELECT id FROM products WHERE sme_id = $sme_id) LIMIT 5";
$result = $conn->query($sql);

// Fetch voting trends (last 7 days)
$trend_query = "SELECT DATE(v.created_at) as vote_date, COUNT(*) as vote_count 
FROM votes v 
JOIN products p ON v.product_id = p.id 
WHERE p.sme_id = $sme_id 
-- AND v.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
GROUP BY DATE(v.created_at) 
ORDER BY vote_date";
$trend_result = $conn->query($trend_query);

// Prepare trend data for chart
$dates = [];
$counts = [];
while ($row = $trend_result->fetch_assoc()) {
    $dates[] = $row['vote_date'];
    $counts[] = $row['vote_count'];
}

// Fetch category voting data
$category_query = "SELECT c.name, COUNT(*) as vote_count 
FROM votes v 
JOIN products p ON v.product_id = p.id 
JOIN categories c ON p.category_id = c.id 
WHERE p.sme_id = $sme_id 
GROUP BY c.id, c.name 
ORDER BY vote_count DESC";
$category_result = $conn->query($category_query);

$category_data = [];
$category_labels = [];
if($category_result) {
    while ($row = $category_result->fetch_assoc()) {
        $category_labels[] = $row['name'];
        $category_data[] = $row['vote_count'];
    }
}
?>
<?php
$pageTitle = 'Dashboard';
include 'layout/header.php';
?>
<div class="content">
    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="fw-bold mb-2">Welcome, <?= htmlspecialchars($sme['name']) ?>!</h4>
                <p class="text-muted mb-0">Your business is <?= $sme['is_active'] ? '<span class="text-success">live and visible</span>' : '<span class="text-danger">currently inactive</span>' ?></p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Total Products</p>
                        <h4 class="fw-bold"><?= $total_products ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Votes Received</p>
                        <h4 class="fw-bold"><?= $total_votes ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Active Products</p>
                        <h4 class="fw-bold"><?= $active_products ?></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <p class="text-muted mb-1">Product Categories</p>
                        <h4 class="fw-bold"><?= $total_categories ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Statistics Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Top Performing Area</h5>
                        <p class="text-muted"><?= $top_area ? htmlspecialchars($top_area['name']) : 'N/A' ?></p>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Recent Votes</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Voter</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($vote = $recent_votes->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars(mb_strimwidth($vote['product_name'], 0, 20, '...')) ?></td>
                                        <td><?= htmlspecialchars(mb_strimwidth($vote['user_name'], 0, 20, '...')) ?></td>
                                        <td><?= date('M d, Y', strtotime($vote['created_at'])) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row g-4 mb-4">
            <!-- Voting Trends Chart -->
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Product Voting Trends</h5>
                        <canvas id="votingTrendsChart"></canvas>
                    </div>
                </div>
            </div>
            <!-- Demographics Chart -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Most Voted Categories</h5>
                        <canvas id="categoryPieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

         <!-- Top Products Table -->
         <div class="card shadow-sm mb-4">
             <div class="card-body">
                 <div class="d-flex justify-content-between align-items-center mb-3">
                     <h5 class="card-title fw-bold mb-0">Your Top Products</h5>
                     <div>
                         <a href="<?= path('sme/product/add.php') ?>" class="btn btn-primary btn-sm">Add Product</a>
                         <a href="<?= path('sme/product/index.php') ?>" class="btn btn-outline-primary btn-sm">Manage All</a>
                     </div>
                 </div>
                 <div class="table-responsive">
                     <table class="table table-hover table-rounded">
                         <thead class="table-light">
                         <tr>
                             <th>Rank</th>
                             <th>Product Name</th>
                             <th>Price ($)</th>
                             <th>Area</th>
                             <th>Total Votes</th>
                         </tr>
                         </thead>
                         <tbody>
                         <?php if ($result->num_rows > 0): ?>
                             <?php $rank = 1;
                             while ($row = $result->fetch_assoc()): ?>
                                 <tr>
                                     <td><span class="badge bg-secondary">#<?= $rank++ ?></span></td>
                                     <td><?= htmlspecialchars($row['product_name']) ?></td>
                                     <td><?= htmlspecialchars($row['price']) ?></td>
                                     <td><?= htmlspecialchars($row['area_name'] ?? 'N/A') ?></td>
                                     <td><span class="badge bg-primary"><?= htmlspecialchars($row['total_votes']) ?></span></td>
                                 </tr>
                             <?php endwhile; ?>
                         <?php else: ?>
                             <tr>
                                 <td colspan="5" class="text-center text-muted">No products found. Start by adding your first product!</td>
                             </tr>
                         <?php endif; ?>
                         </tbody>
                     </table>
                 </div>
             </div>
         </div>
     </div>
 </div>

 <!-- Chart.js Script -->
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 <script>
     // Voting Trends Chart
     const trendsCtx = document.getElementById('votingTrendsChart').getContext('2d');
     // Category Distribution Pie Chart
     const categoryCtx = document.getElementById('categoryPieChart').getContext('2d');
     new Chart(categoryCtx, {
         type: 'pie',
         data: {
             labels: <?= json_encode($category_labels) ?>,
             datasets: [{
                 data: <?= json_encode($category_data) ?>,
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
                     text: 'Product Distribution by Category'
                 }
             }
         }
     });

     new Chart(trendsCtx, {
         type: 'line',
         data: {
             labels: <?= json_encode($dates) ?>,
             datasets: [{
                 label: 'Votes',
                 data: <?= json_encode($counts) ?>,
                 borderColor: 'rgb(75, 192, 192)',
                 tension: 0.1
             }]
         },
         options: {
             responsive: true,
             scales: {
                 y: {
                     beginAtZero: true,
                     ticks: {
                         stepSize: 1
                     }
                 }
             }
         }
     });


 </script>

 <?php include "./layout/footer.php"; ?>
