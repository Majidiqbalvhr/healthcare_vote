<?php
include '../config.php';
session_start();

$error = $email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM smes WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (!$row['is_active']) {
            $error = "Your SME account is inactive. Please contact support.";
        } elseif (password_verify($password, $row['password'])) {
            $_SESSION['sme_id'] = $row['id'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No SME account found with this email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME Login</title>
    <link href="<?= asset('/css/bootstrap.min.css')?>" rel="stylesheet">

    <style>
        body {
            background: #2c3e50;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }
        .login-container {
            background: white;
            padding: 0;
            border-radius: 10px;
            width: 100%;
            max-width: 800px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: row;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                max-width: 400px;
            }
            .login-container > div {
                width: 100%;
            }
            .col-6 {
                width: 100%;
                padding: 20px !important;
            }
        }
        .login-container > * {
            position: relative;
            z-index: 1;
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="d-flex align-items-center justify-content-center w-100">
    <div class="login-container">
        <div class="col-6 p-4 d-flex flex-column justify-content-center align-items-center" style="background: #f8f9fa;">
            <img src="<?= asset('/images/healthcare-hero.svg') ?>" alt="Healthcare Hero" style="width: 80%; height: auto; margin-bottom: 20px;">
            <div class="text-center">
                <h3>Welcome to Healthcare Vote</h3>
                <p class="text-muted">Connect with your community and make informed healthcare decisions together.</p>
            </div>
        </div>
        <div class="col-6 p-4">
    <h2 class="mb-4">SME LOGIN</h2>
    <!-- Display Error Message -->
    <?php if (!empty($error)) : ?>
        <p class="error-message"><?= $error ?></p>
    <?php endif; ?>
    <form method="post" onsubmit="return validateForm()">
        <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required value="<?= htmlspecialchars($email) ?>">
            <p id="emailError" class="text-danger" style="display: none;">Email is required.</p>
        </div>

        <div class="mb-3 text-start">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
            <p id="passwordError" class="text-danger" style="display: none;">Password is required.</p>
        </div>

        <button type="submit" class="btn btn-primary w-100">LOGIN</button>
    </form>

    <p class="mt-3">Not have an account? <a href="register.php">Sign up now</a></p>

    <p class="mt-2">
        <a href="../login.php" class="btn btn-outline-secondary btn-sm mt-2 w-100">Login as Resident</a>
        <a href="../council/login.php" class="btn btn-outline-secondary btn-sm mt-2 w-100">Login as Council</a>
        <a href="../admin/login.php" class="btn btn-outline-secondary btn-sm mt-2 w-100">Login as Admin</a>
    </p>
        </div>
    </div>

<script>
    function validateForm() {
        let isValid = true;

        // Validate required fields
        ["email", "password"].forEach(field => {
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
</body>
</html>
