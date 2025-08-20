<?php
include '../config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: vote/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $vote = $_POST['vote'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO votes (user_id, product_id, vote) VALUES ('$user_id', '$product_id', '$vote')";
    if ($conn->query($sql) === TRUE) {
        echo "Vote submitted!";
    } else {
        echo "Error: " . $conn->error;
    }
}
