<?php
include '../../config.php';
session_start();

// Redirect if SME is not logged in
if (!isset($_SESSION['sme_id'])) {
    header("Location: sme_login.php");
    exit();
}

$sme_id = $_SESSION['sme_id'];

// Handle bulk availability update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['availability']) && isset($_POST['product_ids'])) {
    $availability = intval($_POST['availability']); // 1 = Available, 0 = Unavailable
    $product_ids = implode(',', array_map('intval', $_POST['product_ids'])); // Sanitize array

    $update_sql = "UPDATE products SET availability = $availability WHERE id IN ($product_ids) AND sme_id = $sme_id";
    $conn->query($update_sql);
}

// Fetch categories for filter dropdown
$category_query = "SELECT * FROM categories";
$categories = $conn->query($category_query);

// Get filter values
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$availability_check = isset($_GET['is_available']) ? intval($_GET['is_available']) : -1;
$min_price = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$order_by = $_GET['order_by'] ?? "desc";

// Build SQL query with filters
$sql = "SELECT p.*, 
               c.name AS category_name,
               a.name AS area_name,
               (SELECT COUNT(*) FROM votes WHERE product_id = p.id) AS score 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN areas a ON p.area_id = a.id
        WHERE sme_id = '$sme_id'";

if (!empty($search)) {
    $sql .= " AND p.name LIKE '%$search%'";
}
if ($category_id > 0) {
    $sql .= " AND category_id = $category_id";
}
if (!empty($min_price) || !empty($max_price)) {
    $sql .= " AND price BETWEEN $min_price AND $max_price";
}

if ($availability_check >= 0) {
    $sql .= " AND is_available = $availability_check";
}

$sql .= " ORDER BY score $order_by"; // Sort by votes ASC or DESC

$result = $conn->query($sql);
?>
<?php include '../layout/header.php'; ?>
<div class="content">

<div class="container mt-4">
    <div class="row">
        <!-- Filters Panel -->
        <div class="col-md-3">
            <h4 class="mb-3">Filters</h4>
            <form method="GET">
                <!-- Search Filter -->
                <div class="mb-3">
                    <label class="form-label">Search by Name</label>
                    <input type="text" name="search" class="form-control" placeholder="Enter product name"
                           value="<?= htmlspecialchars($search) ?>">
                </div>

                <!-- Category Filter -->
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="0">All Categories</option>
                        <?php while ($category = $categories->fetch_assoc()): ?>
                            <option value="<?= $category['id'] ?>" <?= ($category_id == $category['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Area Filter -->
                <!--<div class="mb-3">
                    <label class="form-label">Area</label>
                    <select name="area_id" class="form-control">
                        <option value="0">All Areas</option>
                        <?php /*while ($area = $areas->fetch_assoc()): */?>
                            <option value="<?php /*= $area['id'] */?>" <?php /*= ($area_id == $area['id']) ? 'selected' : '' */?>>
                                <?php /*= htmlspecialchars($area['name']) */?>
                            </option>
                        <?php /*endwhile; */?>
                    </select>
                </div>-->

                <!-- Price Filter -->
                <div class="mb-3">
                    <label class="form-label">Min Price</label>
                    <input type="number" name="min_price" class="form-control"
                           value="<?= htmlspecialchars($min_price) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Max Price</label>
                    <input type="number" name="max_price" class="form-control"
                           value="<?= htmlspecialchars($max_price) ?>">
                </div>

                <!-- Sort by Votes -->
                <div class="mb-3">
                    <label class="form-label">Sort by Votes</label>
                    <select name="order_by" class="form-control">
                        <option value="desc" <?= $order_by == "desc" ? "selected" : "" ?>>Highest to Lowest</option>
                        <option value="asc" <?= $order_by == "asc" ? "selected" : "" ?>>Lowest to Highest</option>
                    </select>
                </div>

                <!-- Sort by Votes -->
                <div class="mb-3">
                    <label class="form-label">By Availability</label>
                    <select name="is_available" class="form-control">
                        <option value="-1" <?= $availability_check == -1 ? "selected" : "" ?>>All</option>
                        <option value="1" <?= $availability_check == 1 ? "selected" : "" ?>>Only Available</option>
                        <option value="0" <?= $availability_check == 0 ? "selected" : "" ?>>Only Unavailable</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
            </form>
        </div>

        <!-- Products Table -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Manage Products</h2>
                <a href="add.php" class="btn btn-primary">+ Add Product</a>
            </div>

            <form method="POST">
                <!-- Bulk Update Section -->
                <div class="row" id="submit-section" style="display: none;">
                    <div class="col-7 d-flex align-items-center">
                        <select name="availability" class="form-control me-2">
                            <option value="1">Make Available</option>
                            <option value="0">Make Unavailable</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>

                <br />

                <!-- Products Table -->
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                    <tr>
                        <th><input type="checkbox" id="select-all"></th>
                        <th>Name</th>
                        <th>Price ($)</th>
                        <th>Category</th>
                        <th>Area</th>
                        <th>Votes</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><input type="checkbox" name="product_ids[]" value="<?= $row['id'] ?>"></td>
                                <td><?= mb_strimwidth(htmlspecialchars($row['name']), 0, 30, "...") ?></td>
                                <td><?= htmlspecialchars($row['price']) ?></td>
                                <td><?= htmlspecialchars($row['category_name']) ?></td>
                                <td><?= htmlspecialchars($row['area_name']) ?></td>
                                <td><?= htmlspecialchars($row['score']) ?></td>
                                <td>
                                    <select class="form-control status-dropdown" data-id="<?= $row['id'] ?>">
                                        <option value="1" <?= $row['is_available'] == 1 ? 'selected' : '' ?>>Available</option>
                                        <option value="0" <?= $row['is_available'] == 0 ? 'selected' : '' ?>>Unavailable</option>
                                    </select>
                                </td>
                                <td>
                                    <a href="view.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">View</a>
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">No products found.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>

            </form>
        </div>
    </div>
</div>
</div>
<script>
    document.querySelectorAll('.status-dropdown').forEach(dropdown => {
        dropdown.addEventListener('change', function () {
            const product_id = this.getAttribute('data-id');
            const newStatus = this.value;

            fetch('<?= path('sme/product/update_status.php')?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'product_id=' + encodeURIComponent(product_id) + '&status=' + encodeURIComponent(newStatus)
            })
                .then(response => response.text())
                .then(data => {
                    console.log("Update success:", data);
                })
                .catch(error => {
                    console.error('Error updating status:', error);
                });
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selectAllCheckbox = document.getElementById('select-all');
        const checkboxes = document.querySelectorAll('input[name="product_ids[]"]');
        const submitSection = document.getElementById('submit-section'); // The submit button section

        function toggleSubmitButton() {
            const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
            submitSection.style.display = anyChecked ? 'block' : 'none';
        }

        // Select All Checkbox Event
        selectAllCheckbox.addEventListener('click', function () {
            checkboxes.forEach(cb => cb.checked = this.checked);
            toggleSubmitButton();
        });

        // Individual Checkbox Events
        checkboxes.forEach(cb => {
            cb.addEventListener('change', toggleSubmitButton);
        });

        // Initialize submit button visibility on page load
        toggleSubmitButton();
    });
</script>

<?php include '../layout/footer.php' ?>