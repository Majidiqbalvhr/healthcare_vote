<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= ($pageTitle ?? '').' | Health Voting System' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= asset('/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= asset('/css/style.css') ?>" rel="stylesheet">
    <link href="<?= asset('/css/admin.css') ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #f4f6f9;
        }

        .sidebar {
            height: 100vh;
            background: #2c3e50;
            padding-top: 20px;
            position: fixed;
            width: 220px;
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 10px 20px;
            transition: 0.3s;
            width: 100%;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #34495e;
            border-radius: 4px;
        }

        .topbar {
            height: 60px;
            background: white;
            border-bottom: 1px solid #ddd;
            padding: 10px 20px;
            margin-left: 220px;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }
    </style>
</head>
<body>
<div class="sidebar d-flex flex-column align-items-start position-fixed">
    <div class="text-white text-center fw-bold fs-4 m-auto mt-0 mb-4" style="letter-spacing: 1px;">
        <a href="<?= path('admin/index.php') ?>" class="text-white text-decoration-none">
            <span class="logo-text">HealthVote</span>
        </a>
    </div>
    <a href="<?= path('admin/index.php') ?>" class="nav-link fw-bold">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>
    <a href="<?= path('admin/sme') ?>" class="nav-link fw-bold">
        <i class="bi bi-bag me-2"></i> SMEs
    </a>
    <a href="<?= path('admin/resident') ?>" class="nav-link fw-bold">
        <i class="bi bi-bag me-2"></i> Residents
    </a>
</div>

<!-- Top Bar -->
<div class="topbar d-flex justify-content-between align-items-center">
    <div>
        <!--<h5 class="mb-0">Health Voting System</h5>-->
    </div>
    <div class="dropdown">
        <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" href="#" role="button"
           id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle fs-4 me-2"></i>
            <span class="fw-semibold">Admin</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
            <li><a class="dropdown-item" href="<?= path('admin/profile.php') ?>"><i class="bi bi-person me-2"></i> Profile</a>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item text-danger" href="<?= path('admin/logout.php') ?>"><i
                            class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
        </ul>
    </div>
</div>

