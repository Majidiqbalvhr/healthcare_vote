<?php
include '../config.php';
session_start();

$error = $name = $email = $contact = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    // Check if email already exists
    $checkEmail = "SELECT * FROM councils WHERE email='$email'";
    $result = $conn->query($checkEmail);
    
    if ($result->num_rows > 0) {
        $error = "Email already exists.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO councils (name, password, email, contact) VALUES ('$name', '$hashedPassword', '$email', '$contact')";
        
        if ($conn->query($sql)) {
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Council Registration</title>
    <link href="<?= asset('css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        body {
            background: #2c3e50;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 15px;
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
    <div class="login-container my-5">
        <div class="col-6 p-4 d-flex flex-column justify-content-center align-items-center" style="background: #f8f9fa;">
            <img src="<?= asset('/images/healthcare-hero.svg') ?>" alt="Healthcare Hero" style="width: 80%; height: auto; margin-bottom: 20px;">
            <div class="text-center">
                <h3>Welcome to Healthcare Vote</h3>
                <p class="text-muted">Join as a council member to participate in healthcare decision-making.</p>
            </div>
        </div>
        <div class="col-6 p-5">
            <h2 class="mb-4">COUNCIL REGISTRATION</h2>
            <?php if (!empty($error)) : ?>
                <p class="error-message"><?= $error ?></p>
            <?php endif; ?>

            <form method="post" action="register.php" onsubmit="return validateForm()">
                <div class="mb-3 text-start">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" class="form-control"
                           id="name" placeholder="Enter your name" required>
                    <p id="nameError" class="text-danger" style="display: none;">Name is required.</p>
                </div>

                <div class="mb-3 text-start">
                    <label for="contact" class="form-label">Contact Number</label>
                    <input type="tel" name="contact" value="<?= htmlspecialchars($contact) ?>" class="form-control"
                           id="contact" placeholder="Enter your contact number" required>
                    <p id="contactError" class="text-danger" style="display: none;">Contact number is required.</p>
                </div>

                <div class="mb-3 text-start">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="form-control"
                           id="email" placeholder="Enter your email" required>
                    <p id="emailError" class="text-danger" style="display: none;">Valid email is required.</p>
                </div>

                <div class="mb-3 text-start">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" 
                           placeholder="Choose a password" required>
                    <p id="passwordError" class="text-danger" style="display: none;">Password is required.</p>
                </div>

                <button type="submit" class="btn btn-primary w-100">REGISTER</button>

                <p class="mt-2">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
                <p>
                    <a href="<?= path('') ?>" class="btn btn-md mt-2 w-100">Back to Home</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    function validateForm() {
        let isValid = true;

        ["name", "contact", "email", "password"].forEach(field => {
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

        // Validate contact number format
        let contact = document.getElementById("contact");
        let contactError = document.getElementById("contactError");
        if (contact.value.trim() && !contact.value.match(/^\d{10}$/)) {
            contactError.textContent = "Please enter a valid 10-digit contact number.";
            contactError.style.display = "block";
            isValid = false;
        }

        return isValid;
    }
</script>
</body>
</html>