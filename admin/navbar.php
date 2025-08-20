<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Health Voting System</title>
    <link href="<?= asset('/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('/css/style.css') ?>" rel="stylesheet">
    <link href="<?= asset('/css/admin.css') ?>" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom, #de4cae, #406bb9);
            color: white;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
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
        <a class="navbar-brand fw-bold" href="<?= path('admin') ?>">Health Voting System</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav ">
                <li class="nav-item">
                    <a class="nav-link" href="<?= path('admin') ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= path('admin/sme') ?>">SMEs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= path('admin/resident') ?>">Residents</a>
                </li>
            </ul>
            <!-- Login/Logout Button -->
            <a href="<?php echo isset($_SESSION['admin_id']) ? path('admin/logout.php') : 'login.php'; ?>"
               id="authButton"
               class="btn <?php echo isset($_SESSION['admin_id']) ? 'btn-danger' : 'btn-light'; ?>">
                <?php echo isset($_SESSION['admin_id']) ? 'Logout' : 'Login'; ?>
            </a>
        </div>
    </div>
</nav>
