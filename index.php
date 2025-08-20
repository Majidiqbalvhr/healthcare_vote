<?php 
include 'config.php';
session_start();
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Voting System</title>
    <link href="<?= asset('/css/bootstrap.min.css')?>" rel="stylesheet">
    <link href="<?= asset('/css/style.css')?>" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0066CC;
            --secondary-color: #F5F9FF;
            --accent-color: #004C99;
            --text-light: #FFFFFF;
            --text-dark: #333333;
            --card-bg: #FFFFFF;
        }

        body {
            background-color: var(--secondary-color);
            color: var(--text-dark);
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .hero-section {
            padding: 0;
            text-align: left;
            position: relative;
            min-height: 700px;
            display: flex;
            align-items: center;
            background-color: var(--primary-color);
            margin-bottom: 6rem;
            overflow: hidden;
        }

        .hero-section .text-content {
            position: relative;
            z-index: 2;
            padding: 4rem;
            max-width: 600px;
            margin-left: 10%;
        }

        .hero-section .hero-image {
            position: absolute;
            top: 0;
            right: -10%;
            width: 65%;
            height: 100%;
            z-index: 1;
            opacity: 0.9;
            object-fit: cover;
        }

        .stats-section {
            margin-top: -4rem;
            margin-bottom: 4rem;
            position: relative;
            z-index: 3;
        }

        .stats-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: var(--text-dark);
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .user-type-card {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2.5rem;
            margin: 20px 0;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            color: var(--text-dark);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .user-type-card h3 {
            margin-bottom: 1rem;
        }

        .user-type-card p {
            flex-grow: 1;
            margin-bottom: 1.5rem;
        }

        .user-type-card .btn-custom {
            margin-top: auto;
        }
        .user-type-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 102, 204, 0.7); }
            70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(0, 102, 204, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 102, 204, 0); }
        }

        .btn-custom {
            background: var(--primary-color);
            color: white !important;
            border: none;
            padding: 1.2rem 2.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 1.1rem;
            display: inline-block;
            margin-top: 2rem;
            animation: pulse 2s infinite;
            position: relative;
            overflow: hidden;
            border-color: white !important;
        }
        .btn-custom-register {
            background: var(--primary-color);
            color: black !important;
        }

        .btn-custom:hover {
            background: var(--accent-color);
            color: var(--text-light);
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 76, 153, 0.3);
            animation: none;
        }

        h1 {
            color: var(--text-light);
            font-weight: 700;
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        h2, h3, h4 {
            color: var(--text-dark);
            font-weight: 600;
        }

        .lead {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            line-height: 1.6;
        }

        .category-card, .benefit-card {
            height: 100%;
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2rem;
            transition: all 0.3s ease;
        }

        .category-card:hover, .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .category-card h4, .benefit-card h4 {
            color: var(--primary-color);
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .category-card p, .benefit-card p {
            color: #666;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 0;
        }
</style>
</head>
<body>

<?php include 'navbar.php' ?>

<div class="container-fluid px-0">
    <div class="hero-section">
        <div class="container">
            <div class="text-content">
                <h1>Take Control of Your Health Journey</h1>
                <p class="lead">Empowering communities through sustainable health and wellness solutions. Connect with local businesses, discover eco-friendly products, and make informed choices for a healthier lifestyle.</p>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="products/index.php" class="btn btn-custom">Go to Voting</a>
                <?php else: ?>
                    <a href="/register.php" class="btn btn-custom">Get Started Today</a>
                <?php endif; ?>
            </div>
        </div>
        <img src="<?= asset('/images/healthcare-hero.svg') ?>" alt="Healthcare Hero" class="hero-image">
    </div>

    <div class="container stats-section">
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php
                        $active_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE is_active = 1")->fetch_assoc()['count'];
                        echo $active_users;
                    ?></div>
                    <div class="stats-label">Active Community Members</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php
                        $verified_smes = $conn->query("SELECT COUNT(*) as count FROM smes WHERE is_active = 1")->fetch_assoc()['count'];
                        echo $verified_smes;
                    ?></div>
                    <div class="stats-label">Verified Health Providers</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stats-card">
                    <div class="stats-number"><?php
                        $available_products = $conn->query("SELECT COUNT(*) as count FROM products WHERE is_available = 1")->fetch_assoc()['count'];
                        echo $available_products;
                    ?></div>
                    <div class="stats-label">Sustainable Products</div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row my-5 py-4 g-4">
            <div class="col-12 text-center mb-4">
                <h2 class="fw-bold">Our Featured Categories</h2>
                <p class="lead">Explore our curated selection of sustainable health and wellness solutions</p>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="category-card user-type-card">
                    <h4>Healthy Eating</h4>
                    <p>Organic meal delivery, nutrition counseling, and sustainable food options</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="category-card user-type-card">
                    <h4>Fitness & Wellness</h4>
                    <p>Eco-friendly fitness gear, yoga classes, and personal training services</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="category-card user-type-card">
                    <h4>Sustainable Living</h4>
                    <p>Eco-friendly home products, organic gardening, and green cleaning solutions</p>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="category-card user-type-card">
                    <h4>Mental Wellness</h4>
                    <p>Counseling services, stress management workshops, and mindfulness programs</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container px-4 px-lg-5">
        <div class="row my-5 py-4">
            <div class="col-12 text-center mb-4">
                <h2 class="fw-bold">Why Choose Healthy Habitat Network?</h2>
            </div>
            <div class="col-md-4">
                <div class="benefit-card user-type-card">
                    <h4>Community-Driven</h4>
                    <p>Your votes shape the future of health and wellness in your community</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-card user-type-card">
                    <h4>Sustainable Impact</h4>
                    <p>Support eco-friendly businesses and contribute to environmental wellness</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="benefit-card user-type-card">
                    <h4>Local Connection</h4>
                    <p>Connect with nearby health-conscious businesses and community members</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container px-4 px-lg-5">
        <div class="row my-5 py-4">
            <div class="col-12 text-center mb-4">
                <h2 class="fw-bold">Join Our Community</h2>
                <p class="lead">Be part of the sustainable health movement</p>
            </div>
            <div class="col-md-4">
                <div class="user-type-card">
                    <h3>Residents</h3>
                    <p>Discover and vote for sustainable health products. Join our community of health-conscious individuals making positive changes.</p>
                    <a href="/register.php" class="btn btn-custom btn-custom-register">Join as Resident</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="user-type-card">
                    <h3>SMEs</h3>
                    <p>Showcase your eco-friendly health products and services. Connect with conscious consumers and grow your sustainable business.</p>
                    <a href="/sme/register.php" class="btn btn-custom btn-custom-register">Register as SME</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="user-type-card">
                    <h3>Council Members</h3>
                    <p>Guide community health initiatives and foster sustainable practices through informed decision-making.</p>
                    <a href="/council/login.php" class="btn btn-custom btn-custom-register">Council Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= asset('/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
