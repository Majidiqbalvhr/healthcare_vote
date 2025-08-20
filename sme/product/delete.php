<?php
include '../../config.php';
session_start();

if (!isset($_SESSION['sme_id'])) {
    header("Location: sme_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $sme_id = $_SESSION['sme_id'];

    // Delete only if the product belongs to the logged-in SME
    $sql = "DELETE FROM products WHERE id = '$product_id' AND sme_id = '$sme_id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Product deleted successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error deleting product: " . $conn->error;
    }
}

