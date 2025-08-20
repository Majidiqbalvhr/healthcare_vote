<?php
include '../../config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../login.php");
    exit();
}

// Get SME ID from URL
$sme_id = isset($_GET['sme_id']) ? intval($_GET['sme_id']) : 0;

// Fetch SME details
$sme_query = "SELECT * FROM smes WHERE id = $sme_id";
$sme_result = $conn->query($sme_query);
$sme = $sme_result->fetch_assoc();

// Fetch SME's products with area name
$product_query = "SELECT p.*, a.name AS area_name FROM products p 
                  LEFT JOIN areas a ON p.area_id = a.id 
                  WHERE p.sme_id = $sme_id";
$product_result = $conn->query($product_query);
?>
<?php
$pageTitle = htmlspecialchars($sme['name']);
include '../layout/header.php';
?>
<div class="content">
    <div class="container mt-2">
        <h2 class="text-black text-center mb-4">SME Details</h2>

        <!-- Back to Dashboard Button -->
        <a href="index.php" class="btn btn-dark mb-3">Back</a>

        <!-- SME Details -->
        <div class="sme-card mb-4">
            <h4><?= htmlspecialchars($sme['name']) ?></h4>
            <p><strong>Email:</strong> <?= htmlspecialchars($sme['email']) ?></p>
            <p><strong>Status:</strong>
                <span class="badge bg-<?= $sme['is_active'] ? 'success' : 'danger' ?>">
                <?= $sme['is_active'] ? 'Active' : 'Inactive' ?>
            </span>
            </p>
        </div>

        <h4 class="text-black">Products</h4>

        <!-- SME Products Table -->
        <table class="table table-bordered">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Certifications</th>
                <th>Area</th>
                <th>Availability</th>
                <!--            <th>Actions</th>-->
            </tr>
            </thead>
            <tbody>
            <?php while ($row = $product_result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= mb_strimwidth(htmlspecialchars($row['description']), 0, 30, "...") ?></td>
                    <td>$<?= htmlspecialchars($row['price']) ?></td>
                    <td><?= htmlspecialchars($row['certifications']) ?></td>
                    <td><?= htmlspecialchars($row['area_name']) ?></td>
                    <td>
                        <select class="form-control status-dropdown" data-product-id="<?= $row['id'] ?>">
                            <option value="1" <?= $row['is_available'] == 1 ? 'selected' : '' ?>>Available</option>
                            <option value="0" <?= $row['is_available'] == 0 ? 'selected' : '' ?>>Unavailable</option>
                        </select>
                    </td>
                    <!--                <td>-->
                    <!--                    <a href="edit.php?id=-->
                    <?php //= $row['id'] ?><!--" class="btn btn-warning btn-sm">Edit</a>-->
                    <!--                </td>-->
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    document.querySelectorAll('.status-dropdown').forEach(dropdown => {
        dropdown.addEventListener('change', function () {
            let productId = this.getAttribute('data-product-id');
            let newStatus = this.value;

            fetch('<?= path('admin/update_product_status.php')?>', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'product_id=' + productId + '&status=' + newStatus
            })
                .then(response => response.text())
                .then(data => console.log(data))
                .catch(error => console.error('Error:', error));
        });
    });
</script>

</body>
</html>
