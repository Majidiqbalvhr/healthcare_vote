<?php
include '../config.php';
session_start();

$error = $email = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM councils WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['council_id'] = $row['id'];
            header("Location: index.php");
            $error = "";
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No council member found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Council Login</title>
    <link href="<?= asset('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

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
                <p class="text-muted">Make informed healthcare decisions as a council member.</p>
            </div>
        </div>
        <div class="col-6 p-4">
            <h2 class="mb-4">COUNCIL LOGIN</h2>
            <?php if (!empty($error)) : ?>
                <p class="error-message"><?= $error ?></p>
            <?php endif; ?>

            <form method="post" action="login.php" onsubmit="return validateForm()">
                <div class="mb-3 text-start">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="form-control"
                           id="email" placeholder="Enter your email" required>
                    <p id="emailError" class="text-danger" style="display: none;">Valid email is required.</p>
                </div>

                <div class="mb-3 text-start">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" 
                           placeholder="Enter your password" required>
                    <p id="passwordError" class="text-danger" style="display: none;">Password is required.</p>
                </div>

                <button type="submit" class="btn btn-primary w-100">LOGIN</button>

                <p class="mt-3">Not have an account? <a href="register.php">Sign up now</a></p>
                <p class="mt-3">
                    <a href="<?= path('') ?>" class="btn btn-md mt-2 w-100">Back to Home</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    function validateForm() {
        let isValid = true;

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

        // Validate email format
        let email = document.getElementById("email");
        let emailError = document.getElementById("emailError");
        if (email.value.trim() && !email.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) {
            emailError.textContent = "Please enter a valid email address.";
            emailError.style.display = "block";
            isValid = false;
        }

        return isValid;
    }
</script>
</body>
</html>

