<?php
/**
 * EcoSmart – Home Page
 * File: index.php
 */
require_once 'config/database.php'; // Connect to database
include 'includes/header.php';

// --- 1. FETCH LIVE STATISTICS FROM DATABASE ---
$totalQuery = $pdo->query("SELECT COUNT(*) FROM survey_responses");
$totalResponses = $totalQuery->fetchColumn();
$hasData = ($totalResponses > 0);
$safeTotal = $hasData ? $totalResponses : 1;

// Segregation
$segQuery = $pdo->query("SELECT segregates_wet_dry, COUNT(*) as count FROM survey_responses GROUP BY segregates_wet_dry");
$segData = ['Yes' => 0, 'No' => 0, 'Sometimes' => 0];
while ($row = $segQuery->fetch()) { $segData[$row['segregates_wet_dry']] = $row['count']; }
$segPercent = round(($segData['Yes'] / $safeTotal) * 100);

// Recycling
$recQuery = $pdo->query("SELECT recycles_waste, COUNT(*) as count FROM survey_responses GROUP BY recycles_waste");
$recData = ['Yes' => 0, 'No' => 0, 'Sometimes' => 0];
while ($row = $recQuery->fetch()) { $recData[$row['recycles_waste']] = $row['count']; }
$recPercent = round(($recData['Yes'] / $safeTotal) * 100);

// E-Waste
$ewQuery = $pdo->query("SELECT knows_ewaste, COUNT(*) as count FROM survey_responses GROUP BY knows_ewaste");
$ewData = ['Yes' => 0, 'No' => 0];
while ($row = $ewQuery->fetch()) { $ewData[$row['knows_ewaste']] = $row['count']; }
$ewPercent = round(($ewData['Yes'] / $safeTotal) * 100);
?>

<!-- ==================== HERO SECTION ==================== -->
<section class="eco-hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <span class="eco-hero-badge">🌍 Community Waste Awareness</span>
                <h1 class="eco-hero-title">
                    Small Actions.<br>
                    <span class="accent">Cleaner Communities.</span>
                </h1>
                <p class="eco-hero-subtitle">
                    EcoSmart helps you understand waste segregation, recycling, and responsible disposal.
                    Learn. Act. Make a difference in your neighbourhood — one small choice at a time.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="modules/waste-categories.php" class="eco-btn-primary">
                        Explore Waste Guide →
                    </a>
                    <a href="modules/community-survey.php" class="eco-btn-outline">
                        Take Community Survey
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <!-- Updated Hero Image -->
                <img src="hero.svg" alt="EcoSmart Illustration" class="eco-hero-illustration" style="max-width:100%;">
            </div>
        </div>
    </div>
</section>

<!-- ==================== WASTE CATEGORY CARDS ==================== -->
<section class="eco-section">
    <div class="container">
        <h2 class="eco-section-title">Know Your Waste</h2>
        <p class="eco-section-subtitle">
            Every item you throw away belongs to one of four categories. Sorting correctly is the
            first step toward a cleaner planet.
        </p>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="eco-card h-100">
                    <div class="eco-card-icon wet">🥬</div>
                    <h3 class="eco-card-title">Wet Waste</h3>
                    <p class="eco-card-text">Vegetable peels, fruit waste, and food leftovers. Compostable and converts into nutrient-rich manure.</p>
                    <span class="eco-card-tag">Compostable</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="eco-card h-100">
                    <div class="eco-card-icon dry">📦</div>
                    <h3 class="eco-card-title">Dry Waste</h3>
                    <p class="eco-card-text">Paper, plastic, glass, and cardboard. Recyclable and reusable with proper segregation.</p>
                    <span class="eco-card-tag">Recyclable</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="eco-card h-100">
                    <div class="eco-card-icon hazardous">⚠️</div>
                    <h3 class="eco-card-title">Hazardous Waste</h3>
                    <p class="eco-card-text">Batteries, chemicals, and paint containers. Requires special handling to protect health and environment.</p>
                    <span class="eco-card-tag">Special Disposal</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="eco-card h-100">
                    <div class="eco-card-icon ewaste">📱</div>
                    <h3 class="eco-card-title">E-Waste</h3>
                    <p class="eco-card-text">Old mobile phones, chargers, computers, and electronics. Recycle only through authorized e-waste centres.</p>
                    <span class="eco-card-tag">Authorized Only</span>
                </div>
            </div>
        </div>
        <div class="text-center mt-5">
            <a href="modules/waste-categories.php" class="eco-btn-primary">View Full Waste Guide →</a>
        </div>
    </div>
</section>

<!-- ==================== COMMUNITY STATS PREVIEW ==================== -->
<section class="eco-section eco-section-pale">
    <div class="container">
        <h2 class="eco-section-title">Our Community in Numbers</h2>
        <p class="eco-section-subtitle">
            Live statistics from community survey responses. Help us grow these numbers by taking the survey.
        </p>

        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="eco-stat-card">
                    <!-- LIVE NUMBERS HERE -->
                    <div class="eco-stat-number"><?= $hasData ? $totalResponses : 0 ?></div>
                    <div class="eco-stat-label">Survey Responses</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="eco-stat-card">
                    <div class="eco-stat-number"><?= $hasData ? $segPercent : 0 ?>%</div>
                    <div class="eco-stat-label">Practice Segregation</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="eco-stat-card">
                    <div class="eco-stat-number"><?= $hasData ? $recPercent : 0 ?>%</div>
                    <div class="eco-stat-label">Recycle Waste</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="eco-stat-card">
                    <div class="eco-stat-number"><?= $hasData ? $ewPercent : 0 ?>%</div>
                    <div class="eco-stat-label">Know E-Waste Disposal</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== CALL TO ACTION ==================== -->
<section class="eco-cta">
    <div class="container">
        <h2>Be Part of the Change</h2>
        <p>
            Your choices matter. Take the 2-minute community survey, learn your waste segregation habits,
            and help us understand how our community can do better.
        </p>
        <a href="modules/community-survey.php" class="eco-btn-light">Start the Survey →</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>