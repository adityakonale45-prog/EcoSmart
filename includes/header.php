<?php
$basePath = (strpos($_SERVER['SCRIPT_NAME'], '/modules/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoSmart – Smart Waste Management & Recycling Awareness</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS in the main folder -->
    <link rel="stylesheet" href="<?= $basePath ?>style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg eco-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $basePath ?>index.php">
            <!-- Logo in the main folder -->
            <img src="<?= $basePath ?>logo.svg" alt="EcoSmart Logo" class="eco-logo">
            <span class="eco-brand-text">Eco<span class="eco-brand-accent">Smart</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#ecoNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="ecoNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>modules/waste-categories.php">Waste Guide</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>modules/search-waste.php">Search</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>modules/recycling-tips.php">Tips</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>modules/collection-centres.php">Centres</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>modules/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $basePath ?>modules/quiz.php">Quiz</a></li>
                <li class="nav-item ms-lg-2">
                    <a class="btn eco-btn-primary" href="<?= $basePath ?>modules/community-survey.php">Take Survey</a>
                </li>
            </ul>
        </div>
    </div>
</nav>