<?php
include '../../config.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['council_id'])) {
    header("Location: ../login.php");
    exit();
}

$error = $area_name = "";
// Handle Area Creation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $area_name = trim($_POST['name']);

    // Check if area name already exists
    $check_query = "SELECT * FROM areas WHERE name = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $area_name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $error = "Area name already exists!";
    } else {
        // Insert new area
        $insert_query = "INSERT INTO areas (name) VALUES (?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("s", $area_name);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error adding area.";
        }
    }
}
?>

<?php
$pageTitle = 'Add Area';
include '../layout/header.php';
?>
<div class="content">
    <div class="page-container my-5  w-50 m-auto">
        <h2 class="text-black text-center mb-5">Add Area</h2>
        <!-- Error Message -->
        <?php if (!empty($error)) : ?>
            <p class="error-message"><?= $error ?></p>
        <?php endif; ?>

        <form method="post" onsubmit="return validateForm()" id="add_area">
            <div class="mb-3 text-start">
                <label for="name" class="form-label">Area Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Enter area name"
                       value="<?= htmlspecialchars($area_name) ?>">
                <p id="nameError" class="text-danger" style="display: none;">Area name is required.</p>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Area</button>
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

<?php include '../layout/footer.php' ?>
