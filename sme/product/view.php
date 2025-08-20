<?php
include '../../config.php';
session_start();

// Check if SME is logged in
if (!isset($_SESSION['sme_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check if product ID is provided
if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product with joined area and category
$sql = "SELECT p.*, 
               a.name AS area_name, 
               c.name AS category_name,
               s.name AS sme_name,
               s.email AS sme_email
        FROM products p
        LEFT JOIN areas a ON p.area_id = a.id
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN smes s ON p.sme_id = s.id
        WHERE p.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Product not found.";
    exit();
}

$product = $result->fetch_assoc();
?>

<?php
$pageTitle = $product['name'] ?? 'View Product';
include '../layout/header.php'; ?>
<div class="content">
    <div class="container m-5">
        <h2 class="text-black text-center mb-4">Product Details</h2>

        <!-- Back to Product List Button -->
        <a href="index.php" class="btn btn-dark mb-3">Back</a>

        <div class="card p-4 shadow-sm">
            <div class="row">
                <div class="col-md-4 text-center">
                    <img src="<?= uploadPath(htmlspecialchars($product['image'])) ?>"
                         alt="Product Image"
                         class="img-fluid rounded border"
                         style="max-width: 250px;">
                </div>
                <div class="col-md-8">
                    <h4><?= htmlspecialchars($product['name']) ?></h4>
                    <p><strong>Price:</strong> $<?= htmlspecialchars($product['price']) ?></p>
                    <p><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></p>
                    <p><strong>Area:</strong> <?= htmlspecialchars($product['area_name']) ?></p>
                    <p><strong>Certifications:</strong> <?= htmlspecialchars($product['certifications']) ?: 'N/A' ?></p>
                    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?: 'N/A' ?>
                    </p>
                    <p><strong>Status:</strong>
                        <span class="badge bg-<?= $product['is_active'] ? 'success' : 'danger' ?>">
                        <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                    </p>
                    <hr>
                    <p><strong>SME:</strong> <?= htmlspecialchars($product['sme_name']) ?>
                        (<?= htmlspecialchars($product['sme_email']) ?>)</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../layout/footer.php' ?>
