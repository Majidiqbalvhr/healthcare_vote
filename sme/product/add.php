<?php
include '../../config.php';
session_start();

// Redirect if SME is not logged in
if (!isset($_SESSION['sme_id'])) {
    header("Location: ../login.php");
    exit();
}

$sme_id = $_SESSION['sme_id'];

// Fetch categories for dropdown
$category_query = "SELECT * FROM categories";
$categories_result = $conn->query($category_query);

$error = "";
$image_name = "default.png"; // Default image if no upload

// Store old values
$name = $category_id = $description = $price = $certifications = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fetch SME's area_id
    $area_stmt = $conn->prepare("SELECT area_id FROM smes WHERE id = ?");
    $area_stmt->bind_param("i", $sme_id);
    $area_stmt->execute();
    $area_result = $area_stmt->get_result();
    $sme_area = $area_result->fetch_assoc();
    $area_id = intval($sme_area['area_id']);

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
                // Move uploaded file
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    $error = "Error uploading the image.";
                } else {
                    chmod($target_file, 0644);
                }
            }
        }

        // Insert product with category_id
        if (!$error) {
            $sql = "INSERT INTO products (sme_id, name, category_id, image, description, price, certifications, area_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isissdsi", $sme_id, $name, $category_id, $image_name, $description, $price, $certifications, $area_id);

            if ($stmt->execute()) {
                echo "<script>alert('Product added successfully!'); window.location.href='index.php';</script>";
                exit();
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
}
?>
<?php
$pageTitle = 'Add Product';
include '../layout/header.php';
?>
<div class="content">
<div class="product-content m-5">
    <div class="product-container">
        <h2 class="mb-4">Add Product</h2>

        <?php if (!empty($error)) : ?>
            <p class="text-danger"><?= $error ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="mb-3 text-start">
                <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Enter product name" value="<?= htmlspecialchars($name) ?>">
                <p id="nameError" class="text-danger" style="display: none;">Product name is required.</p>
            </div>

            <div class="mb-3 text-start">
                <label for="image" class="form-label">Product Image</label>
                <input type="file" name="image" class="form-control" id="image" accept="image/*">
            </div>

            <div class="mb-3 text-start">
                <label for="price" class="form-label">Price ($) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control" id="price" placeholder="Enter product price" value="<?= htmlspecialchars($price) ?>">
                <p id="priceError" class="text-danger" style="display: none;">Please enter a valid price greater than 0.</p>
            </div>

            <div class="mb-3 text-start">
                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                <select name="category_id" class="form-control" id="category">
                    <option value="">Choose a category</option>
                    <?php while ($category = $categories_result->fetch_assoc()): ?>
                        <option value="<?= $category['id'] ?>" <?= ($category_id == $category['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <p id="categoryError" class="text-danger" style="display: none;">Please select a category.</p>
            </div>

            <div class="mb-3 text-start">
                <label for="certifications" class="form-label">Certifications (Optional)</label>
                <input type="text" name="certifications" class="form-control" id="certifications" placeholder="Enter product certifications" value="<?= htmlspecialchars($certifications) ?>">
            </div>

            <div class="mb-3 text-start">
                <label for="description" class="form-label">Description (Optional)</label>
                <textarea name="description" class="form-control" id="description" placeholder="Enter product description" rows="3"><?= htmlspecialchars($description) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Add Product</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-3">Back to Product List</a>
        </form>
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
