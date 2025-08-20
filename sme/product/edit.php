<?php
include '../../config.php';
session_start();

// Redirect if SME is not logged in
if (!isset($_SESSION['sme_id'])) {
    header("Location: sme_login.php");
    exit();
}

$sme_id = $_SESSION['sme_id'];

// Check if product ID is provided
if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$product_id = $_GET['id'];

// Fetch product details
$sql = "SELECT * FROM products WHERE id = '$product_id' AND sme_id = '$sme_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Product not found or unauthorized access.";
    exit();
}

$product = $result->fetch_assoc();
$existing_image = $product['image'] ?? 'default.png'; // Use default image if none exists

// Fetch categories for dropdown
$category_query = "SELECT * FROM categories";
$categories = $conn->query($category_query);

$error = "";
$image_name = $existing_image; // Keep old image by default

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $description = trim($_POST['description']) ?: null; // Optional
    $price = $_POST['price'];
    $certifications = trim($_POST['certifications']) ?: null; // Optional

    // Form validation
    if (empty($name)) {
        $error = "Product name is required!";
    } elseif ($category_id <= 0) {
        $error = "Please select a category!";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Please enter a valid price!";
    } else {
        // Handle Image Upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $target_dir = UPLOADS_DIR;
            $imageFileType = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $image_name = uniqid("img_", true) . "." . $imageFileType;
            $target_file = $target_dir . $image_name;

            // Allowed file types
            $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($imageFileType, $allowed_types)) {
                $error = "Only JPG, JPEG, PNG, and GIF files are allowed.";
            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) { // 2MB limit
                $error = "Image file size must be less than 2MB.";
            } else {
                // Delete old image if exists (optional)
                if ($existing_image !== 'default.png' && file_exists($target_dir . $existing_image)) {
                    unlink($target_dir . $existing_image);
                }
                // Move new file
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $error = "Error uploading the image.";
                } else {
                    chmod($target_file, 0644);
                }
            }
        }

        // If no errors, update product details
        if (empty($error)) {
            $update_sql = "UPDATE products 
               SET name = ?, category_id = ?,description = ?, price = ?, certifications = ?, image = ? 
               WHERE id = ? AND sme_id = ?";
            $stmt = $conn->prepare($update_sql);
            $stmt->bind_param("sisdssii", $name, $category_id, $description, $price, $certifications, $image_name, $product_id, $sme_id);

            if ($stmt->execute()) {
                echo "<script>alert('Product updated successfully!'); window.location.href='index.php';</script>";
            } else {
                $error = "Error updating product: " . $conn->error;
            }
        }
    }
}
?>

<?php
$pageTitle = 'Edit Product';
include '../layout/header.php'; ?>
<div class="content">
    <div class="product-content edit-product-content">
        <div class="product-container ">
            <div class="edit-container">
                <h2 class="mb-4">Edit Product</h2>

                <?php if (!empty($error)) : ?>
                    <p class="text-danger"><?= $error ?></p>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <div class="mb-3 text-start">
                        <label class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control"
                               value="<?= htmlspecialchars($product['name']) ?>">
                        <p id="nameError" class="text-danger" style="display: none;">Product name is required.</p>
                    </div>


                    <div class="mb-3 text-start">
                        <label class="form-label">Current Image</label><br>
                        <img src="/healthcare_vote_assignment/uploads/<?= htmlspecialchars($existing_image) ?>"
                             alt="Product Image" class="img-thumbnail" style="width: 150px; height: auto;">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Upload New Image (Optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Price ($) <span class="text-danger">*</span></label>
                        <input type="number" name="price" id="price" class="form-control"
                               value="<?= htmlspecialchars($product['price']) ?>">
                        <p id="priceError" class="text-danger" style="display: none;">Please enter a valid price greater
                            than 0.</p>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-control" id="category">
                            <option value="">Select a category</option>
                            <?php while ($category = $categories->fetch_assoc()): ?>
                                <option value="<?= $category['id'] ?>" <?= ($product['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <p id="categoryError" class="text-danger" style="display: none;">Please select a category.</p>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Certifications (Optional)</label>
                        <input type="text" name="certifications" class="form-control"
                               value="<?= htmlspecialchars($product['certifications'] ?? '') ?>">
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label">Description (Optional)</label>
                        <textarea name="description"
                                  class="form-control"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Update Product</button>
                </form>

                <a href="index.php" class="btn btn-secondary w-100 mt-3">Back to Product List</a>
            </div>
        </div>
    </div>
</div>

<script>
    function validateForm() {
        let isValid = true;

        // Validate required fields
        ["name", "price", "category"].forEach(field => {
            let input = document.getElementById(field);
            let error = document.getElementById(field + "Error");

            if (!input.value.trim()) {
                error.style.display = "block";
                isValid = false;
            } else {
                error.style.display = "none";
            }
        });

        return isValid;
    }
</script>

<?php include '../layout/footer.php' ?>