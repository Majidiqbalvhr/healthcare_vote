<?php
include '../config.php';
$error = "";

// Store previous values
$name = $email = $area_id = "";

// Fetch areas for the dropdown
$areas_query = "SELECT * FROM areas";
$areas_result = $conn->query($areas_query);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $area_id = intval($_POST['area_id']);

    // Server-side validation
    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)  || empty($area_id)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match!";
    } else {
        // Hash the password securely
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Check if email already exists (Using prepared statements for security)
        $checkEmail = "SELECT id FROM smes WHERE email = ?";
        $stmt = $conn->prepare($checkEmail);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email is already registered!";
        } else {
            // Insert user data into the database
            $sql = "INSERT INTO smes (name, email, password,area_id, is_active) VALUES (?, ?, ?, ?,1)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $name, $email, $hashedPassword, $area_id);

            if ($stmt->execute()) {
                echo "<script>alert('Registration successful!'); window.location.href='login.php';</script>";
                exit();
            } else {
                $error = "Error: Something went wrong. Please try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SME Register</title>
    <link href="<?= asset('/css/bootstrap.min.css')?>" rel="stylesheet">

    <style>
        body {
            background: #2c3e50;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 15px;
        }
        .signup-container {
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
            .signup-container {
                flex-direction: column;
                max-width: 400px;
            }
            .signup-container > div {
                width: 100%;
            }
            .col-6 {
                width: 100%;
                padding: 20px !important;
            }
        }
        .signup-container > * {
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

<div class="signup-container">
        <div class="col-6 p-4 d-flex flex-column justify-content-center align-items-center" style="background: #f8f9fa;">
            <img src="<?= asset('/images/healthcare-hero.svg') ?>" alt="Healthcare Hero" style="width: 80%; height: auto; margin-bottom: 20px;">
            <div class="text-center">
                <h3>Welcome to Healthcare Vote</h3>
                <p class="text-muted">Join as an SME to contribute your expertise to the community.</p>
            </div>
        </div>
        <div class="col-6 p-4">
            <h2 class="mb-4">SME SIGN UP</h2>

            <form method="post" onsubmit="return validateForm()">
        <div class="mb-3 text-start">
            <label for="area" class="form-label">Select Your Area</label>
            <select name="area_id" class="form-control">
                <option value="">Choose an area</option>
                <?php while ($area = $areas_result->fetch_assoc()): ?>
                    <option value="<?= $area['id'] ?>" <?= $area_id == $area['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($area['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3 text-start">
            <label for="fullName" class="form-label">Company Name</label>
            <input type="text" name="name" class="form-control" id="fullName" placeholder="Enter your company name" value="<?= htmlspecialchars($name) ?>" required>
        </div>

        <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="mb-3 text-start">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Create a password" required>
            <p id="passwordLengthError" class="error-message" style="display: none;">Password must be at least 6 characters long.</p>
        </div>

        <div class="mb-3 text-start">
            <label for="confirmPassword" class="form-label">Confirm Password</label>
            <input type="password" name="confirmPassword" class="form-control" id="confirmPassword" placeholder="Confirm your password" required>
            <p id="passwordError" class="error-message" style="display: none;">Passwords do not match!</p>
        </div>

        <button type="submit" class="btn btn-primary w-100">Sign Up</button>
    </form>

    <!-- Display Error Message -->
    <?php if (!empty($error)) : ?>
        <p class="error-message"><?= $error; ?></p>
    <?php endif; ?>

    <p class="mt-3">Already have an account? <a href="login.php">Login here</a></p>
</div>

<script>
    function validateForm() {
        let password = document.getElementById("password").value;
        let confirmPassword = document.getElementById("confirmPassword").value;
        let passwordError = document.getElementById("passwordError");
        let passwordLengthError = document.getElementById("passwordLengthError");

        let isValid = true;

        if (password.length < 6) {
            passwordLengthError.style.display = "block";
            isValid = false;
        } else {
            passwordLengthError.style.display = "none";
        }

        if (password !== confirmPassword) {
            passwordError.style.display = "block";
            isValid = false;
        } else {
            passwordError.style.display = "none";
        }

        return isValid;
    }
</script>

</body>
</html>
