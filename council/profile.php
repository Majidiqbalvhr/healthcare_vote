<?php
include '../config.php';
session_start();

if (!isset($_SESSION['council_id'])) {
    header("Location: login.php");
    exit();
}

$council_id = $_SESSION['council_id'];
$error = $success = "";

// Fetch current council data
$stmt = $conn->prepare("SELECT name, email FROM councils WHERE id = ?");
$stmt->bind_param("i", $council_id);
$stmt->execute();
$result = $stmt->get_result();
$council = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate input
    if (empty($name) || empty($email)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // Check if email already exists for other councils
        $stmt = $conn->prepare("SELECT id FROM councils WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $council_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "This email is already registered to another council.";
        } else {
            // If password change is requested
            if (!empty($current_password)) {
                if (empty($new_password) || empty($confirm_password)) {
                    $error = "Please fill in all password fields to change your password.";
                } elseif ($new_password !== $confirm_password) {
                    $error = "New passwords do not match.";
                } else {
                    // Verify current password
                    $stmt = $conn->prepare("SELECT password FROM councils WHERE id = ?");
                    $stmt->bind_param("i", $council_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $council_data = $result->fetch_assoc();

                    if (!password_verify($current_password, $council_data['password'])) {
                        $error = "Current password is incorrect.";
                    } else {
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("UPDATE councils SET name = ?, password = ? WHERE id = ?");
                        $stmt->bind_param("ssi", $name, $hashed_password, $council_id);
                    }
                }
            } else {
                // Update without password change
                $stmt = $conn->prepare("UPDATE councils SET name = ? WHERE id = ?");
                $stmt->bind_param("si", $name, $council_id);
            }

            if (empty($error)) {
                if ($stmt->execute()) {
                    $success = "Profile updated successfully!";
                    // Update council data after successful update
                    $council['name'] = $name;
                    $council['email'] = $email;
                } else {
                    $error = "Error updating profile. Please try again.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Council Profile</title>
    <link href="<?= asset('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/products.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
</head>
<body>
    <?php include 'layout/header.php'; ?>

    <div class="content">
        <div class="page-container mt-5">
            <h2 class="text-black text-center mb-4">Update Council Profile</h2>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST" action="" class="text-start">
                <div class="mb-3">
                    <label for="name" class="form-label">Council Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($council['name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($council['email']) ?>" readonly>
                </div>

                <hr>
                <h5 class="mb-3">Change Password (Optional)</h5>

                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" class="form-control" id="current_password" name="current_password">
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="new_password" name="new_password">
                </div>

                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                </div>

                <button type="submit" class="btn btn-primary w-100">Update</button>
            </form>
        </div>
    </div>

    <script src="<?= asset('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>