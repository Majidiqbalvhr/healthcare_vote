<?php
include '../../config.php';
session_start();

if (!isset($_SESSION['sme_id'])) {
    echo "Unauthorized access!";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'], $_POST['status'])) {
    $product_id = intval($_POST['product_id']);
    $status = intval($_POST['status']);

    $update_sql = "UPDATE products SET is_available = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ii", $status, $product_id);

    if ($stmt->execute()) {
        echo "Status updated successfully!";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}
?>
