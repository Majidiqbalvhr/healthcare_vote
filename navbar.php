<?php include 'config.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Health Voting System</title>
    <link href="<?= asset('/css/bootstrap.min.css')?>" rel="stylesheet">
    <link href="<?= asset('/css/products.css')?>" rel="stylesheet">

    <style>
        :root {
            --primary-color: #006D77;
            --secondary-color: #83C5BE;
            --accent-color: #EE6C4D;
            --text-light: #FFFFFF;
            --text-dark: #2C3E50;
        }

        body {
            background-color: var(--primary-color);
            color: var(--text-light);
            min-height: 100vh;
        }

        .navbar {
            background-color: var(--secondary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            color: var(--text-dark) !important;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        #authButton {
            background-color: var(--accent-color);
            border: none;
            color: var(--text-light);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        #authButton:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(238, 108, 77, 0.3);
        }

        .container-content {
            text-align: center;
            padding-top: 150px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= path('index.php') ?>">Health Voting System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <!--                <li class="nav-item">-->
                <!--                    <a class="nav-link" href="vote/index.php">Vote</a>-->
                <!--                </li>-->
                <!--<li class="nav-item">
                    <a class="nav-link" href="results.php">Results</a>
                </li>-->
            </ul>
            <!-- Login/Logout Button -->
            <a href="<?php echo isset($_SESSION['user_id']) ? path('logout.php') : path('login.php'); ?>"
               id="authButton"
               class="btn <?php echo isset($_SESSION['user_id']) ? 'btn-danger' : 'btn-light'; ?>">
                <?php echo isset($_SESSION['user_id']) ? 'Logout' : 'Login'; ?>
            </a>
        </div>
    </div>
</nav>
