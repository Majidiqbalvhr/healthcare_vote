<?php
include '../config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    echo "Unauthorized access!";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['sme_id'], $_POST['status'])) {
    $sme_id = intval($_POST['sme_id']);
    $status = intval($_POST['status']);

    $update_sql = "UPDATE smes SET is_active = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ii", $status, $sme_id);

    if ($stmt->execute()) {
        echo "Status updated successfully!";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}
?>
