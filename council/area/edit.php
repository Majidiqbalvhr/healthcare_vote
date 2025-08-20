<?php
include '../../config.php';
session_start();

// Check if council is logged in
if (!isset($_SESSION['council_id'])) {
    header("Location: ../login.php");
    exit();
}

$error = $area_name = "";

// Check if area ID is provided
if (!isset($_GET['edit_id']) || !is_numeric($_GET['edit_id'])) {
    echo "Invalid request.";
    exit();
}

$area_id = intval($_GET['edit_id']);

// Fetch area info
$area_query = "SELECT * FROM areas WHERE id = ?";
$stmt = $conn->prepare($area_query);
$stmt->bind_param("i", $area_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Area not found.";
    exit();
}

$area = $result->fetch_assoc();
$area_name = $area['name'];

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_name = trim($_POST['name']);

    // Check if area name already exists for another ID
    $check_query = "SELECT * FROM areas WHERE name = ? AND id != ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("si", $new_name, $area_id);
    $stmt->execute();
    $check_result = $stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Area name already exists!";
    } else {
        $update_query = "UPDATE areas SET name = ? WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("si", $new_name, $area_id);
        if ($stmt->execute()) {
            echo "<script>alert('Area updated successfully!'); window.location.href='index.php';</script>";
            exit();
        } else {
            $error = "Error updating area.";
        }
    }
}
?>

<?php
$pageTitle = 'Edit Area';
include '../layout/header.php';
?>
<div class="content">
    <div class="page-container my-5  w-50 m-auto">
        <h2 class="text-black text-center mb-5">Edit Area</h2>

        <!-- Error Message -->
        <?php if (!empty($error)) : ?>
            <p class="text-danger"><?= $error ?></p>
        <?php endif; ?>

        <form method="post" onsubmit="return validateForm()" id="edit_area">
            <div class="mb-3 text-start">
                <label for="name" class="form-label">Area Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Enter area name"
                       value="<?= htmlspecialchars($area_name) ?>">
                <p id="nameError" class="text-danger" style="display: none;">Area name is required.</p>
            </div>

            <button type="submit" class="btn btn-primary w-100">Update Area</button>
            <a href="index.php" class="btn btn-secondary w-100 mt-3">Back to Area List</a>
        </form>
    </div>
</div>

<script>
    function validateForm() {
        let isValid = true;
        let input = document.getElementById('name');
        let error = document.getElementById("nameError");

        if (!input.value.trim()) {
            error.style.display = "block";
            isValid = false;
        } else {
            error.style.display = "none";
        }
        return isValid;
    }
</script>

</body>
</html>
