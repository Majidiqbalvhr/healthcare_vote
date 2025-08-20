<?php
include '../../config.php';
session_start();

// Check if council is logged in
if (!isset($_SESSION['council_id'])) {
    header("Location: ../login.php");
    exit();
}

$error = "";

// Handle Delete
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $delete_query = "DELETE FROM areas WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: index.php");
    exit();
}

// Handle Edit (Fetching Existing Data)
$edit_area = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $edit_query = "SELECT * FROM areas WHERE id = ?";
    $stmt = $conn->prepare($edit_query);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_area = $stmt->get_result()->fetch_assoc();
}

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_area'])) {
    $updated_name = trim($_POST['updated_name']);
    $area_id = intval($_POST['area_id']);

    // Check if new area name already exists
    $check_query = "SELECT * FROM areas WHERE name = ? AND id != ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("si", $updated_name, $area_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Area name already exists!";
    } else {
        // Update area name
        $update_query = "UPDATE areas SET name = ? WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("si", $updated_name, $area_id);
        $stmt->execute();
        echo "<script>alert('Product updated successfully!'); window.location.href='index.php';</script>";
        exit();
    }
}

// Fetch All Areas
$fetch_query = "SELECT * FROM areas";
$areas = $conn->query($fetch_query);
?>

<?php
$pageTitle = 'Add Area';
include '../layout/header.php';
?>
<div class="content">
    <div class="container my-5 ">
        <!-- Error Message -->
        <?php if (!empty($error)) : ?>
            <p class="error-message"><?= $error ?></p>
        <?php endif; ?>
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Manage Areas</h2>
                    <a href="add.php" class="btn btn-primary">+ Add Area</a>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <table class="table table-bordered">
                        <thead class="table-dark">
                        <tr>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = $areas->fetch_assoc()): ?>
                            <tr>
                                <!--                <td>--><?php //= $row['id'] ?><!--</td>-->
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td>
                                    <a href="edit.php?edit_id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <!--                    <a href="?delete_id=-->
                                    <?php //= $row['id'] ?><!--" class="btn btn-danger btn-sm"-->
                                    <!--                       onclick="return confirm('Are you sure you want to delete this area?');">Delete</a>-->
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../layout/footer.php' ?>

